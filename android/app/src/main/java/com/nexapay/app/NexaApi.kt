package com.nexapay.app

import android.content.Context
import androidx.security.crypto.EncryptedSharedPreferences
import androidx.security.crypto.MasterKey
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import kotlinx.coroutines.flow.MutableStateFlow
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
    fun userId(): String? = preferences.getString("user_id", null)
    fun organizationId(): String? = preferences.getString("organization_id", null)
    fun save(token: String, userId: String? = null, organizationId: String? = null) {
        preferences.edit()
            .putString("access_token", token)
            .putString("user_id", userId)
            .putString("organization_id", organizationId)
            .apply()
    }
    fun clear() {
        preferences.edit().remove("access_token").remove("user_id").remove("organization_id").apply()
    }
}

internal class ApiEndpointStore(context: Context) {
    private val preferences = context.getSharedPreferences("nexapay_api_endpoint", Context.MODE_PRIVATE)
    fun load(defaultValue: String): String = preferences.getString("base_url", defaultValue) ?: defaultValue
    fun save(value: String) { preferences.edit().putString("base_url", value).apply() }
}

internal class ApiHttpException(val statusCode: Int, message: String) : IOException(message)

internal data class ProviderStatus(val code: String, val enabled: Boolean, val configured: Boolean, val mode: String, val status: String)
internal data class PaymentCheckout(val id: String, val status: String, val checkoutUrl: String?)
internal data class PaymentHistoryItem(val id: String, val reference: String, val amountMinor: Long, val currency: String, val status: String, val createdAt: String)
internal data class StaffMember(val id: String, val name: String, val email: String, val role: String, val status: String)
internal data class StaffInvitation(val email: String, val role: String, val token: String, val expiresAt: String)
internal data class LedgerAccount(val id: String, val code: String, val name: String, val type: String, val currency: String, val active: Boolean)
internal data class LedgerBalance(val code: String, val name: String, val type: String, val currency: String, val debitMinor: Long, val creditMinor: Long)
internal data class AuditEvent(val id: String, val actorUserId: String?, val eventType: String, val entityType: String, val entityId: String?, val requestId: String?, val ipAddress: String?, val createdAt: String, val metadata: String)
internal data class FxQuote(val baseCurrency: String, val quoteCurrency: String, val rate: String, val baseAmount: String, val quoteAmount: String, val asOf: String, val nextUpdate: String, val stale: Boolean, val provider: String, val attributionUrl: String, val disclaimer: String)
internal data class LedgerEntry(val side: String, val amountMinor: Long, val currency: String, val accountCode: String, val accountName: String)
internal data class LedgerTransaction(val id: String, val reference: String, val description: String, val currency: String, val status: String, val postedAt: String, val entries: List<LedgerEntry>)
internal data class LinkedProvider(val code: String, val name: String, val integrationStatus: String)
internal data class LinkedFinancialAccount(val id: String, val providerCode: String, val providerName: String, val label: String, val maskedIdentifier: String?, val status: String, val balanceStatus: String, val balanceMinor: Long?, val currency: String, val lastSyncedAt: String?)
internal data class UniversalMoneyCurrencySummary(val currency: String, val currentBalanceMinor: Long, val currentCount: Int, val delayedCount: Int, val estimatedCount: Int, val unavailableCount: Int, val latestCurrentAt: String?)
internal data class UniversalMoneySummary(val accountCount: Int, val currencies: List<UniversalMoneyCurrencySummary>, val notice: String, val providerAccess: String)
internal data class SpendingCategory(val name: String, val amountMinor: Long)
internal data class SpendingSummary(val currency: String, val incomeMinor: Long, val expensesMinor: Long, val netMinor: Long, val categories: List<SpendingCategory>, val from: String, val to: String)
internal data class SmartPayAssistantReply(val intent: String, val response: String, val engine: String, val moneyMovementExecuted: Boolean)
internal data class BudgetLine(val category: String, val budgetMinor: Long, val actualMinor: Long, val remainingMinor: Long)
internal data class BudgetPlan(val id: String, val name: String, val currency: String, val start: String, val end: String, val lines: List<BudgetLine>)
internal data class SavingsGoal(val id: String, val name: String, val category: String, val targetMinor: Long, val currentMinor: Long, val remainingMinor: Long, val currency: String, val targetDate: String?, val estimatedDate: String?)
internal data class MerchantProduct(val id: String, val sku: String, val name: String, val unitPriceMinor: Long, val currency: String, val quantity: Long, val lowStockThreshold: Long, val stockStatus: String)
internal data class MerchantSalesOrder(val id: String, val number: String, val customerName: String, val customerEmail: String?, val currency: String, val totalMinor: Long, val status: String, val items: List<String>)
internal data class DeviceSession(val id: String, val deviceName: String, val createdAt: String, val lastUsedAt: String?, val current: Boolean)
internal data class SafePayAssessment(val id: String, val score: Int, val level: String, val signals: List<String>, val recipientVerification: String, val explanation: String, val nextStep: String)
internal data class NexaNotification(val id: String, val title: String, val message: String, val createdAt: String, val read: Boolean, val category: String)
internal data class ConditionalAgreement(val id: String, val title: String, val sellerEmail: String, val amountMinor: Long, val currency: String, val status: String, val partnerFundingStatus: String, val terms: List<String>, val createdAt: String)
internal data class FamilyBudget(val id: String, val name: String, val category: String, val amountMinor: Long, val currency: String, val start: String, val end: String)
internal data class FamilyMember(val email: String, val role: String, val userId: String?)
internal data class FamilySpace(val id: String, val name: String, val currency: String, val myRole: String, val members: List<FamilyMember>, val budgets: List<FamilyBudget>)

internal data class OfflineStatus(val path: String, val fetchedAt: Long)

internal class NexaApi(baseUrl: String) {
    private var offlineStore: OfflineSnapshotStore? = null
    private var cacheUserId: String? = null
    private var cacheOrganizationId: String? = null
    val offlineStatus = MutableStateFlow<OfflineStatus?>(null)

    fun configureOfflineCache(context: Context, userId: String, organizationId: String) {
        if (userId.isBlank() || organizationId.isBlank()) return
        if (cacheUserId != userId || cacheOrganizationId != organizationId) offlineStatus.value = null
        offlineStore = OfflineSnapshotStore(context.applicationContext)
        cacheUserId = userId
        cacheOrganizationId = organizationId
    }

    fun clearOfflineCache(userId: String, organizationId: String) {
        offlineStore?.clearUser(userId, organizationId)
        offlineStatus.value = null
    }

    suspend fun syncSnapshots(token: String, expectedUserId: String, expectedOrganizationId: String, sessionStillValid: () -> Boolean = { true }): Int = request {
        if (!sessionStillValid()) throw IOException("Session ended before offline synchronization.")
        val currentUser = get("auth/me", token, allowCacheFallback = false).getJSONObject("user")
        val currentOrganization = currentUser.getJSONObject("organization")
        if (currentUser.optString("id") != expectedUserId || currentOrganization.optString("id") != expectedOrganizationId) {
            throw IOException("The signed-in account changed. Offline sync was stopped to protect tenant data.")
        }
        var synced = 0
        CACHEABLE_PATHS.filter { it != "auth/me" }.forEach { path ->
            if (!sessionStillValid()) throw IOException("Session ended during offline synchronization.")
            try {
                get(path, token, allowCacheFallback = false)
                synced++
            } catch (error: ApiHttpException) {
                if (error.statusCode == 401) throw error
                if (error.statusCode != 403 && error.statusCode != 404) throw error
            }
        }
        if (synced > 0) offlineStatus.value = null
        synced
    }

    private val base = baseUrl.trim().let { if (it.isBlank()) "" else it.trimEnd('/') + "/" }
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
        val body = JSONObject().put("email", email.trim()).put("password", password).put("device_name", "NEXAPAY Android - ${android.os.Build.MANUFACTURER} ${android.os.Build.MODEL}").toString()
        val result = post("auth/login", body)
        result.getString("token") to profile(result.getJSONObject("user"))
    }

    suspend fun register(name: String, display: String, legal: String, email: String, password: String, confirmation: String): Pair<String, AccountProfile> = request {
        val organization = JSONObject().put("display_name", display.trim()).put("legal_name", legal.trim())
        val body = JSONObject().put("organization", organization).put("name", name.trim())
            .put("email", email.trim()).put("password", password).put("password_confirmation", confirmation)
            .put("device_name", "NEXAPAY Android - ${android.os.Build.MANUFACTURER} ${android.os.Build.MODEL}").toString()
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

    suspend fun ledgerAccounts(token: String): List<LedgerAccount> = request {
        val rows = get("ledger/accounts", token).getJSONArray("accounts")
        (0 until rows.length()).map { ledgerAccount(rows.getJSONObject(it)) }
    }

    suspend fun ledgerBalances(token: String): List<LedgerBalance> = request {
        val rows = get("ledger/balances", token).getJSONArray("balances")
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            LedgerBalance(item.optString("account_code"), item.optString("name"), item.optString("account_type"), item.optString("currency"), item.optLong("debit_minor"), item.optLong("credit_minor"))
        }
    }

    suspend fun indicativeFxQuote(token: String, baseCurrency: String, quoteCurrency: String, amountMinor: Long): FxQuote = request {
        val result = get("fx/quote?base_currency=$baseCurrency&quote_currency=$quoteCurrency&amount_minor=$amountMinor", token)
            .getJSONObject("quote")
        FxQuote(result.optString("base_currency"), result.optString("quote_currency"), result.optString("rate"),
            result.optString("base_amount"), result.optString("quote_amount"), result.optString("as_of"),
            result.optString("next_update"), result.optBoolean("stale"), result.optString("provider"),
            result.optString("attribution_url"), result.optString("disclaimer"))
    }

    suspend fun auditEvents(token: String): List<AuditEvent> = request {
        val page = get("audit/events", token).getJSONObject("events")
        val rows = page.optJSONArray("data") ?: org.json.JSONArray()
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            val metadata = item.optJSONObject("metadata")?.toString() ?: "{}"
            AuditEvent(
                item.optString("id"),
                if (item.isNull("actor_user_id")) null else item.optString("actor_user_id"),
                item.optString("event_type"),
                item.optString("entity_type"),
                if (item.isNull("entity_id")) null else item.optString("entity_id"),
                if (item.isNull("request_id")) null else item.optString("request_id"),
                if (item.isNull("ip_address")) null else item.optString("ip_address"),
                item.optString("created_at"),
                metadata
            )
        }
    }

    suspend fun ledgerTransactions(token: String): List<LedgerTransaction> = request {
        val page = get("ledger/transactions", token).getJSONObject("transactions")
        val rows = page.optJSONArray("data") ?: org.json.JSONArray()
        (0 until rows.length()).map { ledgerTransaction(rows.getJSONObject(it)) }
    }

    suspend fun createLedgerAccount(token: String, code: String, name: String, type: String, currency: String): LedgerAccount = request {
        val body = JSONObject().put("account_code", code.trim()).put("name", name.trim()).put("account_type", type).put("currency", currency).toString()
        ledgerAccount(post("ledger/accounts", body, token).getJSONObject("account"))
    }

    suspend fun postJournal(token: String, reference: String, description: String, currency: String, debitAccountId: String, creditAccountId: String, amountMinor: Long): LedgerTransaction = request {
        val entries = org.json.JSONArray()
            .put(JSONObject().put("account_id", debitAccountId).put("side", "debit").put("amount_minor", amountMinor))
            .put(JSONObject().put("account_id", creditAccountId).put("side", "credit").put("amount_minor", amountMinor))
        val body = JSONObject().put("reference", reference.trim()).put("description", description.trim()).put("currency", currency).put("entries", entries).toString()
        ledgerTransaction(post("ledger/journals", body, token).getJSONObject("journal"))
    }

    suspend fun linkedProviders(token: String): List<LinkedProvider> = request {
        val rows = get("universal-money/providers", token).getJSONArray("providers")
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            LinkedProvider(item.optString("code"), item.optString("name"), item.optString("integration_status"))
        }
    }

    suspend fun universalMoneySummary(token: String): UniversalMoneySummary = request {
        val response = get("universal-money/summary", token)
        val rows = response.optJSONArray("currencies") ?: org.json.JSONArray()
        val currencies = (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            UniversalMoneyCurrencySummary(
                item.optString("currency"),
                item.optLong("current_balance_minor"),
                item.optInt("current_account_count"),
                item.optInt("delayed_account_count"),
                item.optInt("estimated_account_count"),
                item.optInt("unavailable_account_count"),
                item.optString("latest_current_balance_at").takeIf { it.isNotBlank() && it != "null" }
            )
        }
        UniversalMoneySummary(response.optInt("account_count"), currencies,
            response.optString("aggregation_notice"), response.optString("provider_data_access"))
    }

    suspend fun linkedAccounts(token: String): List<LinkedFinancialAccount> = request {
        val rows = get("universal-money/accounts", token).getJSONArray("accounts")
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            val provider = item.optString("provider_code")
            val providerName = when (provider) {
                "cbe" -> "Commercial Bank of Ethiopia"
                "telebirr" -> "telebirr"
                "mpesa" -> "M-PESA"
                "awash" -> "Awash Bank"
                "dashen" -> "Dashen Bank"
                else -> provider.uppercase()
            }
            LinkedFinancialAccount(item.optString("id"), provider, providerName, item.optString("account_label"),
                item.optString("masked_identifier").takeIf { it.isNotBlank() && it != "null" },
                item.optString("status"), item.optString("balance_status"),
                if (item.isNull("balance_minor")) null else item.optLong("balance_minor"),
                item.optString("currency", "ETB"),
                item.optString("last_synced_at").takeIf { it.isNotBlank() && it != "null" })
        }
    }

    suspend fun requestAccountLink(token: String, providerCode: String, label: String, maskedIdentifier: String?) = request {
        val scopes = org.json.JSONArray().put("account_profile").put("balance_read").put("transaction_read")
        val body = JSONObject().put("provider_code", providerCode).put("account_label", label.trim())
            .put("masked_identifier", maskedIdentifier).put("consent_scopes", scopes).toString()
        post("universal-money/accounts", body, token)
    }

    suspend fun revokeLinkedAccount(token: String, accountId: String) = request {
        val request = Request.Builder().url(base + "universal-money/accounts/" + accountId)
            .header("Authorization", "Bearer $token").delete().build()
        execute(request)
        Unit
    }

    suspend fun assessSafePay(token: String, recipient: String, destination: String, message: String, isNew: Boolean): SafePayAssessment = request {
        val body = JSONObject().put("recipient_name", recipient.trim())
            .put("destination_identifier", destination.trim())
            .put("message_text", message.trim())
            .put("is_new_recipient", isNew).toString()
        val item = post("safepay/assessments", body, token).getJSONObject("assessment")
        val signals = item.optJSONArray("risk_signals") ?: org.json.JSONArray()
        SafePayAssessment(item.optString("id"), item.optInt("risk_score"), item.optString("risk_level"),
            (0 until signals.length()).map { signals.optString(it) }, item.optString("recipient_verification"),
            item.optString("explanation"), item.optString("next_step"))
    }

    suspend fun safePayHistory(token: String): List<SafePayAssessment> = request {
        val rows = get("safepay/assessments", token).getJSONArray("assessments")
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            val signals = item.optJSONArray("risk_signals") ?: org.json.JSONArray()
            SafePayAssessment(item.optString("id"), item.optInt("risk_score"), item.optString("risk_level"),
                (0 until signals.length()).map { signals.optString(it) }, item.optString("recipient_verification"),
                "Stored preliminary assessment.", "Verify the recipient independently before paying.")
        }
    }

    suspend fun familySpaces(token: String): List<FamilySpace> = request {
        val rows = get("family/spaces", token).getJSONArray("family_spaces")
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            val memberRows = item.optJSONArray("members") ?: org.json.JSONArray()
            val members = (0 until memberRows.length()).map { n ->
                val member = memberRows.getJSONObject(n)
                FamilyMember(member.optString("invited_email"), member.optString("role"), member.optString("user_id").takeIf { it.isNotBlank() && it != "null" })
            }
            val budgetRows = item.optJSONArray("budgets") ?: org.json.JSONArray()
            val budgets = (0 until budgetRows.length()).map { n ->
                val budget = budgetRows.getJSONObject(n)
                FamilyBudget(budget.optString("id"), budget.optString("name"), budget.optString("category"),
                    budget.optLong("budget_amount_minor"), budget.optString("currency"),
                    budget.optString("period_start"), budget.optString("period_end"))
            }
            FamilySpace(item.optString("id"), item.optString("name"), item.optString("currency"), item.optString("my_role"), members, budgets)
        }
    }

    suspend fun createFamilySpace(token: String, name: String, currency: String) = request {
        post("family/spaces", JSONObject().put("name", name.trim()).put("currency", currency).toString(), token)
    }

    suspend fun inviteFamilyMember(token: String, familyId: String, email: String, role: String): String = request {
        val result = post("family/spaces/$familyId/invitations",
            JSONObject().put("email", email.trim()).put("role", role).toString(), token)
        result.getJSONObject("invitation").getString("token")
    }

    suspend fun acceptFamilyInvitation(token: String, inviteToken: String) = request {
        post("family/invitations/accept", JSONObject().put("token", inviteToken.trim()).toString(), token)
    }

    suspend fun createFamilyBudget(token: String, familyId: String, name: String, category: String, amountMinor: Long, start: String, end: String) = request {
        val body = JSONObject().put("name", name.trim()).put("category", category.trim())
            .put("budget_amount_minor", amountMinor).put("period_start", start).put("period_end", end).toString()
        post("family/spaces/$familyId/budgets", body, token)
    }

    suspend fun conditionalAgreements(token: String): List<ConditionalAgreement> = request {
        val rows = get("conditional-payments", token).getJSONObject("transactions").optJSONArray("data") ?: org.json.JSONArray()
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            val termsJson = item.optJSONArray("terms") ?: org.json.JSONArray()
            val terms = (0 until termsJson.length()).map { termsJson.optString(it) }
            ConditionalAgreement(item.optString("id"), item.optString("title"), item.optString("seller_email"),
                item.optLong("amount_minor"), item.optString("currency"), item.optString("status"),
                item.optString("partner_funding_status"), terms, item.optString("created_at"))
        }
    }

    suspend fun createConditionalAgreement(token: String, sellerEmail: String, title: String, description: String,
        amountMinor: Long, currency: String, terms: List<String>): Pair<String, String> = request {
        val termsJson = org.json.JSONArray()
        terms.forEach { termsJson.put(it.trim()) }
        val body = JSONObject().put("seller_email", sellerEmail.trim()).put("title", title.trim())
            .put("description", description.trim()).put("amount_minor", amountMinor).put("currency", currency)
            .put("terms", termsJson).toString()
        val result = post("conditional-payments", body, token)
        result.getString("transaction_id") to result.getJSONObject("seller_invitation").getString("token")
    }

    suspend fun acceptConditionalAgreement(token: String, invitationToken: String) = request {
        post("conditional-payments/accept-seller", JSONObject().put("token", invitationToken.trim()).toString(), token)
    }

    suspend fun cancelConditionalAgreement(token: String, agreementId: String) = request {
        post("conditional-payments/$agreementId/cancel", "{}", token)
    }

    suspend fun notifications(token: String): Pair<Int, List<NexaNotification>> = request {
        val result = get("notifications", token)
        val rows = result.getJSONObject("notifications").optJSONArray("data") ?: org.json.JSONArray()
        val items = (0 until rows.length()).map { index ->
            val row = rows.getJSONObject(index)
            val data = row.optJSONObject("data") ?: JSONObject()
            NexaNotification(
                row.optString("id"),
                data.optString("title", "NEXAPAY notification"),
                data.optString("message", "You have a new account update."),
                row.optString("created_at"),
                !row.isNull("read_at"),
                row.optString("type", "general")
            )
        }
        result.optInt("unread_count") to items
    }

    suspend fun markNotificationRead(token: String, id: String) = request {
        patch("notifications/$id/read", "{}", token)
        Unit
    }

    suspend fun markAllNotificationsRead(token: String) = request {
        post("notifications/read-all", "{}", token)
        Unit
    }

    suspend fun smartPayAssistant(token: String, message: String, language: String): SmartPayAssistantReply = request {
        val body = JSONObject().put("message", message.trim()).put("language", language).toString()
        val result = post("smartpay/assistant", body, token)
        SmartPayAssistantReply(result.optString("intent"), result.optString("response"),
            result.optString("engine", "deterministic_rule_based_v1"), result.optBoolean("money_movement_executed"))
    }

    suspend fun smartPaySpending(token: String): List<SpendingSummary> = request {
        val response = get("smartpay/spending", token)
        val period = response.getJSONObject("period")
        val rows = response.getJSONArray("currencies")
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            val categoryRows = item.optJSONArray("expense_categories") ?: org.json.JSONArray()
            val categories = (0 until categoryRows.length()).map { n ->
                val category = categoryRows.getJSONObject(n)
                SpendingCategory(category.optString("category"), category.optLong("amount_minor"))
            }
            SpendingSummary(item.optString("currency"), item.optLong("income_minor"), item.optLong("expenses_minor"),
                item.optLong("net_minor"), categories, period.optString("from"), period.optString("to"))
        }
    }

    suspend fun budgets(token: String): List<BudgetPlan> = request {
        val rows = get("budgets", token).getJSONArray("budgets")
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            val lineRows = item.optJSONArray("lines") ?: org.json.JSONArray()
            val lines = (0 until lineRows.length()).map { n ->
                val line = lineRows.getJSONObject(n)
                BudgetLine(line.optString("category"), line.optLong("budget_amount_minor"), line.optLong("actual_amount_minor"), line.optLong("remaining_minor"))
            }
            BudgetPlan(item.optString("id"), item.optString("name"), item.optString("currency"),
                item.optString("period_start"), item.optString("period_end"), lines)
        }
    }

    suspend fun createBudget(token: String, name: String, currency: String, start: String, end: String, accountId: String, amountMinor: Long) = request {
        val lines = org.json.JSONArray().put(JSONObject().put("ledger_account_id", accountId).put("budget_amount_minor", amountMinor))
        val body = JSONObject().put("name", name.trim()).put("currency", currency)
            .put("period_start", start).put("period_end", end).put("lines", lines).toString()
        post("budgets", body, token)
    }

    suspend fun savingsGoals(token: String): List<SavingsGoal> = request {
        val rows = get("savings/goals", token).getJSONArray("goals")
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            SavingsGoal(item.optString("id"), item.optString("name"), item.optString("category"),
                item.optLong("target_amount_minor"), item.optLong("current_amount_minor"), item.optLong("remaining_minor"),
                item.optString("currency"), item.optString("target_date").takeIf { it.isNotBlank() && it != "null" },
                item.optString("estimated_completion_date").takeIf { it.isNotBlank() && it != "null" })
        }
    }

    suspend fun createSavingsGoal(token: String, name: String, category: String, targetMinor: Long, currency: String, targetDate: String?) = request {
        val body = JSONObject().put("name", name.trim()).put("category", category)
            .put("target_amount_minor", targetMinor).put("currency", currency).put("target_date", targetDate).toString()
        post("savings/goals", body, token)
    }

    suspend fun addSavingsEntry(token: String, goalId: String, amountMinor: Long, date: String, note: String) = request {
        val body = JSONObject().put("amount_minor", amountMinor).put("entry_date", date).put("note", note.trim()).toString()
        post("savings/goals/$goalId/entries", body, token)
    }

    suspend fun merchantSalesOrders(token: String): List<MerchantSalesOrder> = request {
        val rows = get("merchant/orders", token).getJSONArray("orders")
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            val itemRows = item.optJSONArray("items") ?: org.json.JSONArray()
            val descriptions = (0 until itemRows.length()).map { n ->
                val line = itemRows.getJSONObject(n)
                "${line.optLong("quantity")} × ${line.optString("name")}"
            }
            MerchantSalesOrder(item.optString("id"), item.optString("order_number"),
                item.optString("customer_name"), item.optString("customer_email").takeIf { it.isNotBlank() && it != "null" },
                item.optString("currency"), item.optLong("total_minor"), item.optString("status"), descriptions)
        }
    }

    suspend fun createMerchantSalesOrder(token: String, customerName: String, customerEmail: String, productId: String, quantity: Long) = request {
        val items = org.json.JSONArray().put(JSONObject().put("product_id", productId).put("quantity", quantity))
        val body = JSONObject().put("customer_name", customerName.trim()).put("customer_email", customerEmail.trim())
            .put("items", items).toString()
        post("merchant/orders", body, token)
    }

    suspend fun confirmMerchantSalesOrder(token: String, orderId: String) = request {
        post("merchant/orders/$orderId/confirm", "{}", token)
    }

    suspend fun cancelMerchantSalesOrder(token: String, orderId: String) = request {
        post("merchant/orders/$orderId/cancel", "{}", token)
    }

    suspend fun createOrderCheckout(token: String, orderId: String, amountMinor: Long, currency: String,
        firstName: String, lastName: String, email: String): PaymentCheckout = request {
        val customer = JSONObject().put("first_name", firstName.trim()).put("last_name", lastName.trim()).put("email", email.trim())
        val body = JSONObject().put("amount_minor", amountMinor).put("currency", currency).put("customer", customer)
            .put("description", "NEXAPAY sales order checkout").put("sales_order_id", orderId)
            .put("idempotency_key", UUID.randomUUID().toString()).toString()
        val payment = post("payments/checkout", body, token).getJSONObject("payment")
        PaymentCheckout(payment.getString("id"), payment.getString("status"), payment.optString("checkout_url").takeIf { it.startsWith("https://") })
    }

    suspend fun merchantProducts(token: String): List<MerchantProduct> = request {
        val rows = get("merchant/products", token).getJSONArray("products")
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            MerchantProduct(item.optString("id"), item.optString("sku"), item.optString("name"),
                item.optLong("unit_price_minor"), item.optString("currency"), item.optLong("quantity_on_hand"),
                item.optLong("low_stock_threshold"), item.optString("stock_status"))
        }
    }

    suspend fun createMerchantProduct(token: String, sku: String, name: String, priceMinor: Long, openingQuantity: Long) = request {
        val body = JSONObject().put("sku", sku.trim()).put("name", name.trim()).put("unit_price_minor", priceMinor)
            .put("currency", "ETB").put("opening_quantity", openingQuantity).toString()
        post("merchant/products", body, token)
    }

    suspend fun moveMerchantStock(token: String, productId: String, movementType: String, quantity: Long) = request {
        val body = JSONObject().put("movement_type", movementType).put("quantity", quantity).toString()
        post("merchant/products/$productId/movements", body, token)
    }

    suspend fun deviceSessions(token: String): List<DeviceSession> = request {
        val rows = get("auth/sessions", token).getJSONArray("sessions")
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            DeviceSession(item.optString("id"), item.optString("device_name"), item.optString("created_at"),
                item.optString("last_used_at").takeIf { it.isNotBlank() && it != "null" }, item.optBoolean("is_current"))
        }
    }

    suspend fun revokeDeviceSession(token: String, sessionId: String) = request {
        val request = Request.Builder().url(base + "auth/sessions/" + sessionId)
            .header("Authorization", "Bearer $token").delete().build()
        execute(request)
        Unit
    }

    suspend fun revokeOtherDeviceSessions(token: String) = request {
        post("auth/sessions/revoke-others", "{}", token)
    }

    suspend fun paymentHistory(token: String): List<PaymentHistoryItem> = request {
        val rows = get("payments", token).getJSONObject("payments").optJSONArray("data") ?: org.json.JSONArray()
        (0 until rows.length()).map { index ->
            val item = rows.getJSONObject(index)
            PaymentHistoryItem(
                item.optString("id"),
                item.optString("merchant_reference"),
                item.optLong("amount_minor"),
                item.optString("currency"),
                item.optString("status"),
                item.optString("created_at")
            )
        }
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

    private fun requireConfigured() {
        val uri = runCatching { java.net.URI(base) }.getOrNull()
        if (uri == null || uri.host.isNullOrBlank() || uri.scheme !in setOf("http", "https")) {
            throw IOException("NEXAPAY API address is not configured. Enter a reachable server URL in API connection settings.")
        }
        if (!BuildConfig.DEBUG && uri.scheme != "https") {
            throw IOException("Production NEXAPAY connections require HTTPS.")
        }
    }

    private fun getPublic(path: String): JSONObject {
        requireConfigured()
        return execute(Request.Builder().url(base + path).get().build())
    }
    private fun get(path: String, token: String, allowCacheFallback: Boolean = true): JSONObject {
        val cacheable = path in CACHEABLE_PATHS
        try {
            requireConfigured()
            val result = execute(Request.Builder().url(base + path).header("Authorization", "Bearer $token").get().build())
            if (cacheable) {
                val userId = cacheUserId
                val organizationId = cacheOrganizationId
                if (userId != null && organizationId != null) {
                    runCatching { offlineStore?.save(base, userId, organizationId, path, result.toString()) }
                    if (offlineStatus.value?.path == path) offlineStatus.value = null
                }
            }
            return result
        } catch (error: ApiHttpException) {
            if (allowCacheFallback && cacheable && error.statusCode >= 500) return cachedSnapshot(path, error)
            throw error
        } catch (error: IOException) {
            if (allowCacheFallback && cacheable) return cachedSnapshot(path, error)
            throw error
        }
    }

    private fun cachedSnapshot(path: String, originalError: IOException): JSONObject {
        val userId = cacheUserId
        val organizationId = cacheOrganizationId
        val snapshot = if (userId != null && organizationId != null) {
            offlineStore?.read(base, userId, organizationId, path)
        } else null
        if (snapshot != null) {
            offlineStatus.value = OfflineStatus(path, snapshot.fetchedAt)
            return try { JSONObject(snapshot.payload) } catch (_: Exception) { throw originalError }
        }
        throw originalError
    }

    private companion object {
        val CACHEABLE_PATHS = setOf(
            "auth/me", "providers", "staff",
            "ledger/accounts", "ledger/balances", "ledger/transactions",
            "payments", "merchant/products", "merchant/orders",
            "budgets", "savings/goals", "notifications",
            "universal-money/accounts", "universal-money/summary",
            "family/spaces", "conditional-payments",
            "safepay/assessments", "smartpay/spending", "audit/events"
        )
    }

    private fun post(path: String, body: String, token: String? = null): JSONObject {
        requireConfigured()
        val builder = Request.Builder().url(base + path).post(body.toRequestBody(jsonType))
        if (token != null) builder.header("Authorization", "Bearer $token")
        return execute(builder.build())
    }

    private fun patch(path: String, body: String, token: String): JSONObject {
        requireConfigured()
        val request = Request.Builder().url(base + path)
            .header("Authorization", "Bearer $token")
            .patch(body.toRequestBody(jsonType))
            .build()
        return execute(request)
    }

    private fun execute(request: Request): JSONObject {
        requireConfigured()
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

    private fun ledgerAccount(item: JSONObject): LedgerAccount = LedgerAccount(
        item.optString("id"), item.optString("account_code"), item.optString("name"), item.optString("account_type"), item.optString("currency"), item.optBoolean("is_active")
    )

    private fun ledgerTransaction(item: JSONObject): LedgerTransaction {
        val rows = item.optJSONArray("entries") ?: org.json.JSONArray()
        val entries = (0 until rows.length()).map { index ->
            val entry = rows.getJSONObject(index)
            LedgerEntry(entry.optString("side"), entry.optLong("amount_minor"), entry.optString("currency"), entry.optString("account_code"), entry.optString("account_name"))
        }
        return LedgerTransaction(item.optString("id"), item.optString("reference"), item.optString("description"), item.optString("currency"), item.optString("status"), item.optString("posted_at"), entries)
    }

    private fun profile(user: JSONObject): AccountProfile {
        val org = user.getJSONObject("organization")
        return AccountProfile(user.getString("name"), user.getString("email"), user.getString("role"), org.getString("display_name"), org.getString("default_currency"), id = user.optString("id"), organizationId = org.optString("id"))
    }
}
