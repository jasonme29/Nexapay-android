package com.nexapay.app

import android.content.Context
import androidx.security.crypto.EncryptedSharedPreferences
import androidx.security.crypto.MasterKey
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import okhttp3.MediaType.Companion.toMediaType
import okhttp3.OkHttpClient
import okhttp3.Request
import okhttp3.RequestBody.Companion.toRequestBody
import org.json.JSONObject
import java.io.IOException
import java.net.ConnectException
import java.net.SocketTimeoutException
import java.net.UnknownHostException
import java.util.UUID
import java.util.concurrent.TimeUnit

internal class SessionStore(context: Context) {
    private val preferences = EncryptedSharedPreferences.create(
        context,
        "nexapay_secure_session",
        MasterKey.Builder(context).setKeyScheme(MasterKey.KeyScheme.AES256_GCM).build(),
        EncryptedSharedPreferences.PrefKeyEncryptionScheme.AES256_SIV,
        EncryptedSharedPreferences.PrefValueEncryptionScheme.AES256_GCM
    )
    fun token(): String? = preferences.getString("access_token", null)
    fun save(token: String) { preferences.edit().putString("access_token", token).apply() }
    fun clear() { preferences.edit().remove("access_token").apply() }
}

internal class ApiEndpointStore(context: Context) {
    private val preferences = context.getSharedPreferences("nexapay_api_endpoint", Context.MODE_PRIVATE)
    fun load(defaultValue: String): String = preferences.getString("base_url", defaultValue) ?: defaultValue
    fun save(value: String) { preferences.edit().putString("base_url", value).apply() }
}

internal class ApiHttpException(val statusCode: Int, message: String) : IOException(message)

internal data class ProviderStatus(val code: String, val enabled: Boolean, val configured: Boolean, val mode: String, val status: String)
internal data class PaymentCheckout(val id: String, val status: String, val checkoutUrl: String?)
internal data class StaffMember(val id: String, val name: String, val email: String, val role: String, val status: String)
internal data class StaffInvitation(val email: String, val role: String, val token: String, val expiresAt: String)

internal class NexaApi(baseUrl: String) {
    private val base = baseUrl.trim().trimEnd('/') + "/"
    private val host = runCatching { java.net.URI(base).host ?: "unknown host" }.getOrDefault("unknown host")
    private val client = OkHttpClient.Builder()
        .connectTimeout(12, TimeUnit.SECONDS)
        .readTimeout(20, TimeUnit.SECONDS)
        .writeTimeout(20, TimeUnit.SECONDS)
        .build()
    private val jsonType = "application/json; charset=utf-8".toMediaType()

    suspend fun health(): String = request {
        val status = getPublic("health").optString("status")
        if (status != "operational") throw IOException("NEXAPAY API responded, but its health status is '$status'.")
        status
    }

    suspend fun login(email: String, password: String): Pair<String, AccountProfile> = request {
        val body = JSONObject().put("email", email.trim()).put("password", password).put("device_name", "NEXAPAY Android").toString()
        val result = post("auth/login", body)
        result.getString("token") to profile(result.getJSONObject("user"))
    }

    suspend fun register(name: String, display: String, legal: String, email: String, password: String, confirmation: String): Pair<String, AccountProfile> = request {
        val organization = JSONObject().put("display_name", display.trim()).put("legal_name", legal.trim())
        val body = JSONObject().put("organization", organization).put("name", name.trim())
            .put("email", email.trim()).put("password", password).put("password_confirmation", confirmation).toString()
        val result = post("auth/register", body)
        result.getString("token") to profile(result.getJSONObject("user"))
    }

    suspend fun me(token: String): AccountProfile = request {
        profile(get("auth/me", token).getJSONObject("user"))
    }

    suspend fun logout(token: String) { request { post("auth/logout", "{}", token); Unit } }

    suspend fun providers(token: String): List<ProviderStatus> = request {
        val response = get("providers", token).getJSONArray("providers")
        (0 until response.length()).map { index ->
            val item = response.getJSONObject(index)
            ProviderStatus(item.getString("code"), item.optBoolean("enabled"), item.optBoolean("configured"), item.optString("mode"), item.optString("status"))
        }
    }

    suspend fun staff(token: String): List<StaffMember> = request {
        val response = get("staff", token).getJSONArray("staff")
        (0 until response.length()).map { index ->
            val item = response.getJSONObject(index)
            StaffMember(item.optString("id"), item.optString("name"), item.optString("email"), item.optString("role"), item.optString("status"))
        }
    }

    suspend fun inviteStaff(token: String, email: String, role: String): StaffInvitation = request {
        val body = JSONObject().put("email", email.trim()).put("role", role).toString()
        val result = post("staff/invitations", body, token)
        val invitation = result.getJSONObject("invitation")
        StaffInvitation(invitation.getString("email"), invitation.getString("role"), result.getString("invitation_token"), invitation.optString("expires_at"))
    }

    suspend fun acceptStaffInvitation(invitationToken: String, name: String, password: String, confirmation: String): String = request {
        val body = JSONObject().put("token", invitationToken.trim()).put("name", name.trim())
            .put("password", password).put("password_confirmation", confirmation).toString()
        post("staff/invitations/accept", body).getString("token")
    }

    suspend fun updateStaffStatus(token: String, userId: String, status: String): StaffMember = request {
        val body = JSONObject().put("status", status).toString()
        val item = patch("staff/$userId/status", body, token).getJSONObject("staff")
        StaffMember(item.optString("id"), item.optString("name"), item.optString("email"), item.optString("role"), item.optString("status"))
    }

    suspend fun createCheckout(token: String, amountMinor: Long, firstName: String, lastName: String, email: String): PaymentCheckout = request {
        val customer = JSONObject().put("first_name", firstName.trim()).put("last_name", lastName.trim()).put("email", email.trim())
        val body = JSONObject().put("amount_minor", amountMinor).put("currency", "ETB").put("customer", customer)
            .put("description", "NEXAPAY Android test checkout").put("idempotency_key", UUID.randomUUID().toString()).toString()
        val payment = post("payments/checkout", body, token).getJSONObject("payment")
        PaymentCheckout(payment.getString("id"), payment.getString("status"), payment.optString("checkout_url").takeIf { it.startsWith("https://") })
    }

    suspend fun paymentStatus(token: String, paymentId: String): PaymentCheckout = request {
        val payment = get("payments/$paymentId", token).getJSONObject("payment")
        PaymentCheckout(payment.getString("id"), payment.getString("status"), payment.optString("checkout_url").takeIf { it.startsWith("https://") })
    }

    private suspend fun <T> request(block: () -> T): T = withContext(Dispatchers.IO) {
        try { block() }
        catch (error: UnknownHostException) { throw IOException("Cannot find API server '$host'. Check the API address and your internet connection.", error) }
        catch (error: ConnectException) { throw IOException("Cannot connect to '$host'. The Laravel API may be stopped, blocked by a firewall, or unreachable from this phone.", error) }
        catch (error: SocketTimeoutException) { throw IOException("Connection to '$host' timed out. Check the server and network, then test the API address again.", error) }
    }

    private fun getPublic(path: String): JSONObject = execute(Request.Builder().url(base + path).get().build())
    private fun get(path: String, token: String): JSONObject = execute(Request.Builder().url(base + path).header("Authorization", "Bearer $token").get().build())

    private fun post(path: String, body: String, token: String? = null): JSONObject {
        val builder = Request.Builder().url(base + path).post(body.toRequestBody(jsonType))
        if (token != null) builder.header("Authorization", "Bearer $token")
        return execute(builder.build())
    }

    private fun patch(path: String, body: String, token: String): JSONObject {
        val request = Request.Builder().url(base + path)
            .header("Authorization", "Bearer $token")
            .patch(body.toRequestBody(jsonType))
            .build()
        return execute(request)
    }

    private fun execute(request: Request): JSONObject {
        client.newCall(request).execute().use { response ->
            val text = response.body?.string().orEmpty()
            val payload = try { JSONObject(text) } catch (_: Exception) { JSONObject() }
            if (!response.isSuccessful) {
                val errors = payload.optJSONObject("errors")
                val first = errors?.keys()?.asSequence()?.mapNotNull { errors.optJSONArray(it)?.optString(0) }?.firstOrNull()
                throw ApiHttpException(response.code, first ?: payload.optString("message").ifBlank { "Server request failed (${response.code})." })
            }
            return payload
        }
    }

    private fun profile(user: JSONObject): AccountProfile {
        val org = user.getJSONObject("organization")
        return AccountProfile(user.getString("name"), user.getString("email"), user.getString("role"), org.getString("display_name"), org.getString("default_currency"))
    }
}
