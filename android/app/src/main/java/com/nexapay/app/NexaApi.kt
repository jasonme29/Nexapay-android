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

internal class NexaApi(baseUrl: String) {
    private val base = baseUrl.trimEnd('/') + "/"
    private val client = OkHttpClient.Builder()
        .connectTimeout(15, TimeUnit.SECONDS)
        .readTimeout(20, TimeUnit.SECONDS)
        .writeTimeout(20, TimeUnit.SECONDS)
        .build()
    private val jsonType = "application/json; charset=utf-8".toMediaType()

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

    private suspend fun <T> request(block: () -> T): T = withContext(Dispatchers.IO) { block() }

    private fun get(path: String, token: String): JSONObject = execute(
        Request.Builder().url(base + path).header("Authorization", "Bearer $token").get().build()
    )

    private fun post(path: String, body: String, token: String? = null): JSONObject {
        val builder = Request.Builder().url(base + path).post(body.toRequestBody(jsonType))
        if (token != null) builder.header("Authorization", "Bearer $token")
        return execute(builder.build())
    }

    private fun execute(request: Request): JSONObject {
        client.newCall(request).execute().use { response ->
            val text = response.body?.string().orEmpty()
            val payload = try { JSONObject(text) } catch (_: Exception) { JSONObject() }
            if (!response.isSuccessful) {
                val errors = payload.optJSONObject("errors")
                val first = errors?.keys()?.asSequence()?.mapNotNull { errors.optJSONArray(it)?.optString(0) }?.firstOrNull()
                val message = first ?: payload.optString("message").ifBlank { "Server request failed (${response.code})." }
                throw IOException(message)
            }
            return payload
        }
    }

    private fun profile(user: JSONObject): AccountProfile {
        val org = user.getJSONObject("organization")
        return AccountProfile(
            name = user.getString("name"),
            email = user.getString("email"),
            role = user.getString("role"),
            organization = org.getString("display_name"),
            currency = org.getString("default_currency")
        )
    }
}
