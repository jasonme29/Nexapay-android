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
        val api = NexaApi(BuildConfig.API_BASE_URL)
        setContent {
            MaterialTheme(colorScheme = lightColorScheme(primary = Navy, secondary = Teal, background = Canvas)) {
                NexaRoot(api, sessions)
            }
        }
    }
}

internal data class AccountProfile(val name: String, val email: String, val role: String, val organization: String, val currency: String)

@Composable
private fun NexaRoot(api: NexaApi, sessions: SessionStore) {
    var profile by remember { mutableStateOf<AccountProfile?>(null) }
    var loading by remember { mutableStateOf(true) }
    var message by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()

    LaunchedEffect(Unit) {
        val token = sessions.token()
        if (token != null) {
            try { profile = api.me(token) } catch (e: Exception) {
                sessions.clear()
                message = e.message ?: "Your session expired. Please sign in again."
            }
        }
        loading = false
    }

    if (loading) {
        Box(Modifier.fillMaxSize(), contentAlignment = Alignment.Center) { CircularProgressIndicator() }
    } else if (profile == null) {
        AuthScreen(api, sessions, onAuthenticated = { profile = it }, initialMessage = message)
    } else {
        Dashboard(profile!!, api, sessions.token().orEmpty(), onLogout = {
            scope.launch {
                val token = sessions.token()
                try { if (token != null) api.logout(token) } catch (_: Exception) { }
                sessions.clear()
                profile = null
            }
        })
    }
}

@Composable
private fun AuthScreen(api: NexaApi, sessions: SessionStore, onAuthenticated: (AccountProfile) -> Unit, initialMessage: String?) {
    var registering by remember { mutableStateOf(false) }
    var name by remember { mutableStateOf("") }
    var organization by remember { mutableStateOf("") }
    var legalName by remember { mutableStateOf("") }
    var email by remember { mutableStateOf("") }
    var password by remember { mutableStateOf("") }
    var confirmation by remember { mutableStateOf("") }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf(initialMessage) }
    val scope = rememberCoroutineScope()

    Column(Modifier.fillMaxSize().verticalScroll(rememberScrollState()).padding(horizontal = 24.dp, vertical = 36.dp), horizontalAlignment = Alignment.CenterHorizontally) {
        Surface(color = Navy, shape = MaterialTheme.shapes.extraLarge, modifier = Modifier.size(64.dp)) {
            Box(contentAlignment = Alignment.Center) { Icon(Icons.Default.AccountBalance, null, tint = Color.White, modifier = Modifier.size(32.dp)) }
        }
        Spacer(Modifier.height(16.dp))
        Text("NEXAPAY", color = Navy, fontSize = 27.sp, fontWeight = FontWeight.Bold)
        Text("Your financial workspace", color = Muted, fontSize = 13.sp)
        Spacer(Modifier.height(28.dp))
        Text(if (registering) "Create your business account" else "Welcome back", color = Ink, fontSize = 21.sp, fontWeight = FontWeight.SemiBold)
        Text(if (registering) "Register your organization to get started." else "Sign in to your organization workspace.", color = Muted, fontSize = 12.sp)
        Spacer(Modifier.height(20.dp))

        if (registering) {
            OutlinedTextField(name, { name = it }, label = { Text("Your full name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(10.dp))
            OutlinedTextField(organization, { organization = it }, label = { Text("Organization display name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(10.dp))
            OutlinedTextField(legalName, { legalName = it }, label = { Text("Legal organization name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(10.dp))
        }
        OutlinedTextField(email, { email = it }, label = { Text("Email address") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
        Spacer(Modifier.height(10.dp))
        OutlinedTextField(password, { password = it }, label = { Text("Password") }, modifier = Modifier.fillMaxWidth(), singleLine = true, visualTransformation = PasswordVisualTransformation())
        if (registering) {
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
                        val result = if (registering) api.register(name, organization, legalName, email, password, confirmation)
                            else api.login(email, password)
                        sessions.save(result.first)
                        onAuthenticated(result.second)
                    } catch (e: Exception) { error = e.message ?: "Unable to connect. Check the API address and try again." }
                    finally { busy = false }
                }
            },
            enabled = !busy && email.isNotBlank() && password.isNotBlank() &&
                (!registering || (name.isNotBlank() && organization.isNotBlank() && legalName.isNotBlank() && confirmation.isNotBlank())),
            modifier = Modifier.fillMaxWidth().height(50.dp)
        ) {
            if (busy) CircularProgressIndicator(modifier = Modifier.size(20.dp), color = Color.White, strokeWidth = 2.dp)
            else Text(if (registering) "Create account" else "Sign in")
        }
        TextButton(onClick = { registering = !registering; error = null }) {
            Text(if (registering) "Already registered? Sign in" else "Create a business account")
        }
        Spacer(Modifier.height(18.dp))
        Row(verticalAlignment = Alignment.CenterVertically) {
            Icon(Icons.Default.Lock, null, tint = Muted, modifier = Modifier.size(14.dp))
            Spacer(Modifier.width(6.dp))
            Text("Session credentials are stored using Android encryption.", color = Muted, fontSize = 10.sp)
        }
    }
}

@Composable
private fun Dashboard(profile: AccountProfile, api: NexaApi, token: String, onLogout: () -> Unit) {
    val context = LocalContext.current
    Column(Modifier.fillMaxSize().verticalScroll(rememberScrollState()).padding(22.dp)) {
        Row(verticalAlignment = Alignment.CenterVertically) {
            Column(Modifier.weight(1f)) {
                Text("NEXAPAY", color = Navy, fontWeight = FontWeight.Bold, fontSize = 23.sp)
                Text("Connected organization workspace", color = Muted, fontSize = 12.sp)
            }
            TextButton(onClick = onLogout) { Text("Sign out") }
        }
        Spacer(Modifier.height(24.dp))
        Surface(color = Navy, shape = MaterialTheme.shapes.extraLarge, modifier = Modifier.fillMaxWidth()) {
            Column(Modifier.padding(22.dp)) {
                Text(profile.organization.uppercase(), color = Color(0xFFB9CDE0), fontSize = 11.sp, fontWeight = FontWeight.SemiBold)
                Spacer(Modifier.height(12.dp))
                Text("Welcome, ${profile.name}", color = Color.White, fontSize = 23.sp, fontWeight = FontWeight.Bold)
                Spacer(Modifier.height(8.dp))
                Text("Organization currency: ${profile.currency}", color = Color(0xFFD6E3EF), fontSize = 13.sp)
            }
        }
        Spacer(Modifier.height(18.dp))
        Text("Account profile", color = Ink, fontWeight = FontWeight.SemiBold, fontSize = 17.sp)
        Spacer(Modifier.height(10.dp))
        ProfileLine("Email", profile.email)
        ProfileLine("Role", profile.role.replaceFirstChar { it.uppercase() })
        ProfileLine("Organization", profile.organization)
        Spacer(Modifier.height(18.dp))
        PaymentProviderPanel(api, token, profile, onOpenCheckout = { url ->
            context.startActivity(Intent(Intent.ACTION_VIEW, Uri.parse(url)))
        })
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
