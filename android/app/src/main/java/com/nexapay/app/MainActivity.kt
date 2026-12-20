package com.nexapay.app

import android.os.Bundle
import android.content.Intent
import android.net.Uri
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.verticalScroll
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.AccountBalance
import androidx.compose.material.icons.filled.Lock
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.input.PasswordVisualTransformation
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import kotlinx.coroutines.launch

private val Navy = Color(0xFF173B63)
private val Teal = Color(0xFF147D82)
private val Canvas = Color(0xFFF5F7FA)
private val Ink = Color(0xFF17212F)
private val Muted = Color(0xFF718096)

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        val sessions = SessionStore(this)
        val endpointStore = ApiEndpointStore(this)
        setContent {
            var apiBaseUrl by remember { mutableStateOf(endpointStore.load(BuildConfig.API_BASE_URL)) }
            val api = remember(apiBaseUrl) { NexaApi(apiBaseUrl) }
            MaterialTheme(colorScheme = lightColorScheme(primary = Navy, secondary = Teal, background = Canvas)) {
                NexaRoot(api, sessions, apiBaseUrl) { newUrl ->
                    endpointStore.save(newUrl)
                    apiBaseUrl = newUrl
                }
            }
        }
    }
}

internal data class AccountProfile(val name: String, val email: String, val role: String, val organization: String, val currency: String, val isDemo: Boolean = false, val id: String = "", val organizationId: String = "")

@Composable
private fun NexaRoot(api: NexaApi, sessions: SessionStore, apiBaseUrl: String, onApiBaseUrlChanged: (String) -> Unit) {
    var profile by remember { mutableStateOf<AccountProfile?>(null) }
    var loading by remember { mutableStateOf(true) }
    var message by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()
    val context = LocalContext.current
    val demoStore = remember(context) { DemoProfileStore(context) }

    LaunchedEffect(api) {
        loading = true
        val savedDemo = demoStore.load()
        if (savedDemo != null) {
            profile = savedDemo
        } else {
            val token = sessions.token()
            val savedUserId = sessions.userId()
            val savedOrganizationId = sessions.organizationId()
            if (token != null) {
                if (!savedUserId.isNullOrBlank() && !savedOrganizationId.isNullOrBlank()) {
                    api.configureOfflineCache(context, savedUserId, savedOrganizationId)
                }
                try {
                    val loaded = api.me(token)
                    if (loaded.id.isNotBlank() && loaded.organizationId.isNotBlank()) {
                        sessions.save(token, loaded.id, loaded.organizationId)
                        api.configureOfflineCache(context, loaded.id, loaded.organizationId)
                        OfflineSyncScheduler.schedule(context, loaded.id, loaded.organizationId)
                    }
                    profile = loaded
                } catch (e: Exception) {
                    if (e is ApiHttpException && e.statusCode == 401) {
                        if (!savedUserId.isNullOrBlank() && !savedOrganizationId.isNullOrBlank()) {
                            api.clearOfflineCache(savedUserId, savedOrganizationId)
                            OfflineSyncScheduler.cancel(context, savedUserId, savedOrganizationId)
                        }
                        sessions.clear()
                    }
                    profile = null
                    message = e.message ?: "Unable to load your account. Check the API connection and try again."
                }
            }
        }
        loading = false
    }

    if (loading) {
        Box(Modifier.fillMaxSize(), contentAlignment = Alignment.Center) { CircularProgressIndicator() }
    } else if (profile == null) {
        AuthScreen(api, sessions, apiBaseUrl, onApiBaseUrlChanged, onAuthenticated = {
            if (it.isDemo) {
                demoStore.save(it)
            } else {
                demoStore.clear()
                if (it.id.isNotBlank() && it.organizationId.isNotBlank()) {
                    api.configureOfflineCache(context, it.id, it.organizationId)
                    OfflineSyncScheduler.schedule(context, it.id, it.organizationId)
                }
            }
            profile = it
        }, initialMessage = message)
    } else {
        Dashboard(profile!!, api, sessions.token().orEmpty(), onLogout = {
            scope.launch {
                val current = profile
                val token = sessions.token()
                if (current != null && !current.isDemo) {
                    try { if (token != null) api.logout(token) } catch (_: Exception) { }
                    if (current.id.isNotBlank() && current.organizationId.isNotBlank()) {
                        api.clearOfflineCache(current.id, current.organizationId)
                        OfflineSyncScheduler.cancel(context, current.id, current.organizationId)
                    }
                }
                sessions.clear()
                demoStore.clear()
                profile = null
            }
        })
    }
}

@Composable
private fun AuthScreen(
    api: NexaApi,
    sessions: SessionStore,
    apiBaseUrl: String,
    onApiBaseUrlChanged: (String) -> Unit,
    onAuthenticated: (AccountProfile) -> Unit,
    initialMessage: String?
) {
    var registering by remember { mutableStateOf(false) }
    var demoMode by remember { mutableStateOf(false) }
    var acceptingInvitation by remember { mutableStateOf(false) }
    var invitationToken by remember { mutableStateOf("") }
    var name by remember { mutableStateOf("") }
    var organization by remember { mutableStateOf("") }
    var legalName by remember { mutableStateOf("") }
    var email by remember { mutableStateOf("") }
    var password by remember { mutableStateOf("") }
    var confirmation by remember { mutableStateOf("") }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf(initialMessage) }
    var apiAddress by remember(apiBaseUrl) { mutableStateOf(apiBaseUrl) }
    var connectionMessage by remember { mutableStateOf<String?>(null) }
    var checkingConnection by remember { mutableStateOf(false) }
    val scope = rememberCoroutineScope()

    Column(Modifier.fillMaxSize().verticalScroll(rememberScrollState()).padding(horizontal = 24.dp, vertical = 30.dp), horizontalAlignment = Alignment.CenterHorizontally) {
        Surface(color = Navy, shape = MaterialTheme.shapes.extraLarge, modifier = Modifier.size(64.dp)) {
            Box(contentAlignment = Alignment.Center) { Icon(Icons.Default.AccountBalance, null, tint = Color.White, modifier = Modifier.size(32.dp)) }
        }
        Spacer(Modifier.height(16.dp))
        Text("NEXAPAY", color = Navy, fontSize = 27.sp, fontWeight = FontWeight.Bold)
        Text("Your financial workspace", color = Muted, fontSize = 13.sp)
        Spacer(Modifier.height(22.dp))

        Card(Modifier.fillMaxWidth(), colors = CardDefaults.cardColors(containerColor = Color.White)) {
            Column(Modifier.padding(14.dp)) {
                Text("API connection", color = Ink, fontWeight = FontWeight.SemiBold, fontSize = 14.sp)
                Spacer(Modifier.height(5.dp))
                Text("Set the address of the NEXAPAY server. The address is saved on this phone.", color = Muted, fontSize = 11.sp)
                Spacer(Modifier.height(8.dp))
                OutlinedTextField(
                    value = apiAddress,
                    onValueChange = { apiAddress = it; connectionMessage = null },
                    label = { Text("API base URL") },
                    placeholder = { Text("https://api.example.com/api/v1/") },
                    modifier = Modifier.fillMaxWidth(),
                    singleLine = true
                )
                Spacer(Modifier.height(5.dp))
                Text(
                    "Physical phone: 10.0.2.2 works only in the Android emulator. Use your computer's LAN IP (same Wi-Fi) or a deployed HTTPS API URL.",
                    color = Muted,
                    fontSize = 10.sp
                )
                Spacer(Modifier.height(8.dp))
                Row(horizontalArrangement = Arrangement.spacedBy(8.dp), modifier = Modifier.fillMaxWidth()) {
                    OutlinedButton(
                        onClick = {
                            val normalized = normalizeApiBaseUrl(apiAddress)
                            if (normalized == null) connectionMessage = "Enter a valid http:// or https:// server address."
                            else {
                                onApiBaseUrlChanged(normalized)
                                apiAddress = normalized
                                connectionMessage = "API address saved. Test the connection before signing in."
                            }
                        },
                        modifier = Modifier.weight(1f)
                    ) { Text("Save address") }
                    Button(
                        onClick = {
                            val normalized = normalizeApiBaseUrl(apiAddress)
                            if (normalized == null) {
                                connectionMessage = "Enter a valid http:// or https:// server address."
                            } else {
                                checkingConnection = true
                                connectionMessage = null
                                scope.launch {
                                    try {
                                        val status = NexaApi(normalized).health()
                                        onApiBaseUrlChanged(normalized)
                                        apiAddress = normalized
                                        connectionMessage = "Connected successfully. API status: $status"
                                    } catch (e: Exception) {
                                        connectionMessage = e.message ?: "Cannot reach the API. Check the address and server."
                                    } finally {
                                        checkingConnection = false
                                    }
                                }
                            }
                        },
                        enabled = !checkingConnection,
                        modifier = Modifier.weight(1f)
                    ) {
                        if (checkingConnection) CircularProgressIndicator(Modifier.size(16.dp), color = Color.White, strokeWidth = 2.dp)
                        else Text("Test connection")
                    }
                }
                if (connectionMessage != null) {
                    Spacer(Modifier.height(6.dp))
                    Text(connectionMessage!!, color = if (connectionMessage!!.startsWith("Connected")) Color(0xFF17633D) else MaterialTheme.colorScheme.error, fontSize = 11.sp)
                }
            }
        }

        Spacer(Modifier.height(10.dp))
        Card(Modifier.fillMaxWidth(), colors = CardDefaults.cardColors(containerColor = if (demoMode) Color(0xFFEAF5F1) else Color(0xFFEAF0F8))) {
            Column(Modifier.padding(12.dp)) {
                Text(if (demoMode) "DEMO MODE — no server required" else "LIVE API MODE", color = if (demoMode) Color(0xFF17633D) else Navy, fontWeight = FontWeight.Bold, fontSize = 12.sp)
                Text(if (demoMode) "Explore with a local sample account. No real account is created and no money or payment is moved." else "Sign in or register against your configured Laravel API. The phone must be able to reach that server.", color = Ink, fontSize = 11.sp)
                TextButton(onClick = { demoMode = !demoMode; error = null }) {
                    Text(if (demoMode) "Switch to live API authentication" else "Switch to offline demo authentication")
                }
            }
        }
        Spacer(Modifier.height(12.dp))
        Text(
            when {
                acceptingInvitation -> "Join your organization"
                registering -> "Create your business account"
                else -> "Welcome back"
            },
            color = Ink, fontSize = 21.sp, fontWeight = FontWeight.SemiBold
        )
        Text(
            when {
                acceptingInvitation -> "Enter the one-time invitation token shared by your organization owner."
                registering -> "Register your organization to get started."
                else -> "Sign in to your organization workspace."
            },
            color = Muted, fontSize = 12.sp
        )
        Spacer(Modifier.height(16.dp))

        if (registering || acceptingInvitation) {
            OutlinedTextField(name, { name = it }, label = { Text("Your full name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(10.dp))
            if (registering) {
                OutlinedTextField(organization, { organization = it }, label = { Text("Organization display name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(10.dp))
                OutlinedTextField(legalName, { legalName = it }, label = { Text("Legal organization name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(10.dp))
            } else {
                OutlinedTextField(invitationToken, { invitationToken = it.trim(); error = null }, label = { Text("64-character invitation token") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(10.dp))
            }
        }
        if (!acceptingInvitation) {
            OutlinedTextField(email, { email = it }, label = { Text("Email address") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(10.dp))
        }
        OutlinedTextField(password, { password = it }, label = { Text("Password (minimum 12 characters)") }, modifier = Modifier.fillMaxWidth(), singleLine = true, visualTransformation = PasswordVisualTransformation())
        if (registering || acceptingInvitation) {
            Spacer(Modifier.height(10.dp))
            OutlinedTextField(confirmation, { confirmation = it }, label = { Text("Confirm password") }, modifier = Modifier.fillMaxWidth(), singleLine = true, visualTransformation = PasswordVisualTransformation())
        }
        if (error != null) {
            Spacer(Modifier.height(12.dp))
            Text(error!!, color = MaterialTheme.colorScheme.error, fontSize = 12.sp)
        }
        Spacer(Modifier.height(20.dp))
        Button(
            onClick = {
                busy = true
                error = null
                scope.launch {
                    try {
                        if ((registering || acceptingInvitation) && password.length < 12) throw IllegalArgumentException("Password must contain at least 12 characters.")
                        if ((registering || acceptingInvitation) && password != confirmation) throw IllegalArgumentException("Passwords do not match.")
                        if (demoMode) {
                            if (acceptingInvitation) throw IllegalArgumentException("Invitation acceptance requires live API mode.")
                            val demoName = if (registering) name.trim() else email.substringBefore("@").replace(".", " ").replaceFirstChar { it.uppercase() }.ifBlank { "Demo User" }
                            val demoOrganization = if (registering) organization.trim() else "NEXAPAY Demo Workspace"
                            onAuthenticated(AccountProfile(demoName, email.trim(), "owner", demoOrganization, "ETB", isDemo = true))
                        } else {
                            val result = when {
                                acceptingInvitation -> {
                                    if (invitationToken.length != 64) throw IllegalArgumentException("Enter the complete 64-character invitation token.")
                                    val staffToken = api.acceptStaffInvitation(invitationToken, name, password, confirmation)
                                    staffToken to api.me(staffToken)
                                }
                                registering -> api.register(name, organization, legalName, email, password, confirmation)
                                else -> api.login(email, password)
                            }
                            sessions.save(result.first, result.second.id, result.second.organizationId)
                            onAuthenticated(result.second)
                        }
                    } catch (e: Exception) { error = e.message ?: "Unable to connect. Test the API address and try again." }
                    finally { busy = false }
                }
            },
            enabled = !busy && password.isNotBlank() && when {
                acceptingInvitation -> name.isNotBlank() && invitationToken.length == 64 && confirmation.isNotBlank()
                registering -> email.isNotBlank() && name.isNotBlank() && organization.isNotBlank() && legalName.isNotBlank() && confirmation.isNotBlank()
                else -> email.isNotBlank()
            },
            modifier = Modifier.fillMaxWidth().height(50.dp)
        ) {
            if (busy) CircularProgressIndicator(modifier = Modifier.size(20.dp), color = Color.White, strokeWidth = 2.dp)
            else Text(when { acceptingInvitation -> "Accept invitation"; demoMode && registering -> "Create demo account"; demoMode -> "Enter demo workspace"; registering -> "Create account"; else -> "Sign in" })
        }
        if (acceptingInvitation) {
            TextButton(onClick = { acceptingInvitation = false; error = null }) { Text("Back to sign in") }
        } else {
            TextButton(onClick = { registering = !registering; error = null }) {
                Text(if (registering) "Already registered? Sign in" else "Create a business account")
            }
            TextButton(onClick = { acceptingInvitation = true; registering = false; error = null }) {
                Text("Have an invitation? Accept it")
            }
        }
        Spacer(Modifier.height(18.dp))
        Row(verticalAlignment = Alignment.CenterVertically) {
            Icon(Icons.Default.Lock, null, tint = Muted, modifier = Modifier.size(14.dp))
            Spacer(Modifier.width(6.dp))
            Text("Session credentials are stored using Android encryption.", color = Muted, fontSize = 10.sp)
        }
    }
}

private fun normalizeApiBaseUrl(input: String): String? {
    val uri = runCatching { Uri.parse(input.trim()) }.getOrNull() ?: return null
    val scheme = uri.scheme?.lowercase()
    val authority = uri.encodedAuthority
    val host = uri.host
    if (scheme !in listOf("http", "https") || authority.isNullOrBlank() || host.isNullOrBlank()) return null
    if (!uri.query.isNullOrBlank() || !uri.fragment.isNullOrBlank()) return null
    val path = uri.path.orEmpty().trimEnd('/')
    val apiPath = if (path.endsWith("/api/v1")) path else "${path}/api/v1"
    return "${scheme}://${authority}${apiPath}/"
}

@Composable
private fun Dashboard(profile: AccountProfile, api: NexaApi, token: String, onLogout: () -> Unit) {
    val context = LocalContext.current
    var selectedTab by remember { mutableStateOf(0) }
    val offlineStatus by api.offlineStatus.collectAsState()
    val labels = listOf("Home", "Money", "Safety", "Plan", "Business", "Alerts")
    val symbols = listOf("⌂", "↔", "✓", "◷", "▦", "♧")

    Column(Modifier.fillMaxSize()) {
        Row(
            Modifier.fillMaxWidth().padding(horizontal = 20.dp, vertical = 12.dp),
            verticalAlignment = Alignment.CenterVertically
        ) {
            Column(Modifier.weight(1f)) {
                Text("NEXAPAY", color = Navy, fontWeight = FontWeight.Bold, fontSize = 22.sp)
                Text(profile.organization, color = Muted, fontSize = 11.sp)
            }
            Text(profile.name, color = Ink, fontSize = 12.sp, fontWeight = FontWeight.Medium)
            TextButton(onClick = onLogout) { Text("Sign out") }
        }
        HorizontalDivider(color = Color(0xFFE5EAF0))
        if (offlineStatus != null) {
            val lastUpdated = java.text.DateFormat.getDateTimeInstance().format(java.util.Date(offlineStatus!!.fetchedAt))
            Surface(color = Color(0xFFFFF3D6), modifier = Modifier.fillMaxWidth()) {
                Column(Modifier.padding(horizontal = 16.dp, vertical = 9.dp)) {
                    Text("OFFLINE · SAVED FINANCIAL DATA", color = Color(0xFF805500), fontWeight = FontWeight.Bold, fontSize = 11.sp)
                    Text("Showing cached ${offlineStatus!!.path} · last updated $lastUpdated. Money-moving actions still require a live connection.",
                        color = Color(0xFF76520A), fontSize = 10.sp)
                }
            }
        }

        Column(
            Modifier.weight(1f).fillMaxWidth().verticalScroll(rememberScrollState()).padding(18.dp)
        ) {
            when (selectedTab) {
                0 -> {
                    Surface(color = Navy, shape = MaterialTheme.shapes.extraLarge, modifier = Modifier.fillMaxWidth()) {
                        Column(Modifier.padding(22.dp)) {
                            Text(profile.organization.uppercase(), color = Color(0xFFB9CDE0), fontSize = 11.sp, fontWeight = FontWeight.SemiBold)
                            Spacer(Modifier.height(12.dp))
                            Text("Welcome, ${profile.name}", color = Color.White, fontSize = 23.sp, fontWeight = FontWeight.Bold)
                            Spacer(Modifier.height(8.dp))
                            Text("Your financial workspace · ${profile.currency}", color = Color(0xFFD6E3EF), fontSize = 13.sp)
                        }
                    }
                    Spacer(Modifier.height(18.dp))
                    Text("Account profile", color = Ink, fontWeight = FontWeight.SemiBold, fontSize = 17.sp)
                    Spacer(Modifier.height(8.dp))
                    ProfileLine("Email", profile.email)
                    ProfileLine("Role", profile.role.replaceFirstChar { it.uppercase() })
                    ProfileLine("Organization", profile.organization)
                    if (!profile.isDemo) {
                        Spacer(Modifier.height(14.dp))
                        SessionSecurityPanel(api, token)
                    }
                    if (profile.isDemo) {
                        Spacer(Modifier.height(14.dp))
                        Surface(color = Color(0xFFFFF4D6), shape = MaterialTheme.shapes.medium, modifier = Modifier.fillMaxWidth()) {
                            Text("DEMO DATA ONLY · Local sample data. No real account, payment or server sync is active.", color = Color(0xFF76520A), fontSize = 12.sp, modifier = Modifier.padding(12.dp))
                        }
                        Spacer(Modifier.height(14.dp))
                        DemoWorkspacePanel(profile)
                    } else {
                        Spacer(Modifier.height(14.dp))
                        Text("Use the navigation below to open each financial workspace.", color = Muted, fontSize = 13.sp)
                    }
                }
                1 -> {
                    if (profile.isDemo) DemoFeatureNotice("Money tools require a live NEXAPAY API connection.")
                    else {
                        UniversalMoneyPanel(api, token)
                        Spacer(Modifier.height(14.dp))
                        FxQuotePanel(api, token)
                        Spacer(Modifier.height(14.dp))
                        PaymentProviderPanel(api, token, profile, onOpenCheckout = { url ->
                            context.startActivity(Intent(Intent.ACTION_VIEW, Uri.parse(url)))
                        })
                        Spacer(Modifier.height(14.dp))
                        ConditionalPaymentsPanel(api, token, profile)
                        if (profile.role in listOf("owner", "accountant", "auditor")) {
                            Spacer(Modifier.height(14.dp))
                            LedgerPanel(api, token, profile)
                            Spacer(Modifier.height(14.dp))
                            AuditPanel(api, token)
                        }
                    }
                }
                2 -> if (profile.isDemo) DemoFeatureNotice("SafePay checks are available in live API mode.") else SafePayPanel(api, token)
                3 -> {
                    if (profile.isDemo) DemoFeatureNotice("Financial planning and FamilyBank require a live NEXAPAY API connection.")
                    else {
                        if (profile.role in listOf("owner", "accountant", "auditor")) {
                            SmartPayPanel(api, token)
                            Spacer(Modifier.height(14.dp))
                            SmartPayAssistantPanel(api, token)
                            Spacer(Modifier.height(14.dp))
                            BudgetPanel(api, token, profile.role)
                            Spacer(Modifier.height(14.dp))
                            SavingsGoalsPanel(api, token)
                        } else {
                            Text("Organization financial insights are restricted for your role.", color = Muted)
                        }
                        Spacer(Modifier.height(18.dp))
                        FamilyBankPanel(api, token)
                    }
                }
                4 -> {
                    if (profile.isDemo) DemoFeatureNotice("Business management requires a live NEXAPAY API connection.")
                    else {
                        MerchantInventoryPanel(api, token, profile.role)
                        Spacer(Modifier.height(14.dp))
                        MerchantSalesOrderPanel(api, token, profile, onOpenCheckout = { url ->
                            context.startActivity(Intent(Intent.ACTION_VIEW, Uri.parse(url)))
                        })
                        if (profile.role == "owner") {
                            Spacer(Modifier.height(14.dp))
                            StaffManagementPanel(api, token)
                        }
                    }
                }
                5 -> if (profile.isDemo) DemoFeatureNotice("Notifications require a live NEXAPAY API connection.") else NotificationCenterPanel(api, token)
            }
        }

        NavigationBar(containerColor = Color.White) {
            labels.forEachIndexed { index, label ->
                NavigationBarItem(
                    selected = selectedTab == index,
                    onClick = { selectedTab = index },
                    icon = { Text(symbols[index], fontSize = 18.sp) },
                    label = { Text(label, fontSize = 10.sp) }
                )
            }
        }
    }
}

@Composable
private fun DemoFeatureNotice(message: String) {
    Surface(color = Color(0xFFEAF0F8), shape = MaterialTheme.shapes.large, modifier = Modifier.fillMaxWidth()) {
        Column(Modifier.padding(18.dp)) {
            Text("LIVE API REQUIRED", color = Navy, fontWeight = FontWeight.Bold)
            Spacer(Modifier.height(6.dp))
            Text(message, color = Ink, fontSize = 13.sp)
            Spacer(Modifier.height(6.dp))
            Text("Switch to Live API Mode on the sign-in screen and connect a reachable NEXAPAY backend to use these functions.", color = Muted, fontSize = 12.sp)
        }
    }
}

@Composable
private fun ProfileLine(label: String, value: String) {
    Row(Modifier.fillMaxWidth().padding(vertical = 9.dp), verticalAlignment = Alignment.CenterVertically) {
        Text(label, color = Muted, fontSize = 12.sp, modifier = Modifier.weight(1f))
        Text(value, color = Ink, fontSize = 13.sp, fontWeight = FontWeight.Medium)
    }
    HorizontalDivider(color = Color(0xFFDCE3EA))
}
