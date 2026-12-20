package com.nexapay.app

import androidx.compose.foundation.layout.*
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import kotlinx.coroutines.launch

@Composable
internal fun SessionSecurityPanel(api: NexaApi, token: String) {
    var sessions by remember { mutableStateOf<List<DeviceSession>>(emptyList()) }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    var notice by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()

    fun refresh() {
        scope.launch {
            busy = true; error = null
            try { sessions = api.deviceSessions(token) }
            catch (e: Exception) { error = e.message ?: "Unable to load device sessions." }
            finally { busy = false }
        }
    }
    LaunchedEffect(api, token) { refresh() }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Text("ACCOUNT SECURITY", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                TextButton(onClick = { refresh() }, enabled = !busy) { Text("Refresh") }
            }
            Text("Review signed-in devices and revoke sessions you no longer trust.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            Spacer(Modifier.height(8.dp))
            OutlinedButton(
                enabled = !busy && sessions.any { !it.current },
                onClick = {
                    scope.launch {
                        busy = true; error = null
                        try {
                            api.revokeOtherDeviceSessions(token)
                            notice = "All other device sessions were revoked."
                            sessions = api.deviceSessions(token)
                        } catch (e: Exception) { error = e.message ?: "Unable to revoke other sessions." }
                        finally { busy = false }
                    }
                },
                modifier = Modifier.fillMaxWidth()
            ) { Text("Sign out other devices") }
            if (notice != null) Text(notice!!, color = Color(0xFF17633D), style = MaterialTheme.typography.bodySmall)
            if (error != null) Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            if (sessions.isEmpty()) Text("No active sessions found.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            sessions.forEach { session ->
                HorizontalDivider(color = Color(0xFFE5EAF0))
                Column(Modifier.padding(vertical = 8.dp)) {
                    Text(session.deviceName, fontWeight = FontWeight.SemiBold)
                    Text(if (session.current) "This device" else "Other device", color = if (session.current) Color(0xFF17633D) else Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    Text("Created: ${session.createdAt}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    Text("Last used: ${session.lastUsedAt ?: "Not recorded"}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    if (!session.current) {
                        TextButton(
                            enabled = !busy,
                            onClick = {
                                scope.launch {
                                    busy = true; error = null
                                    try {
                                        api.revokeDeviceSession(token, session.id)
                                        sessions = api.deviceSessions(token)
                                        notice = "Device session revoked."
                                    } catch (e: Exception) { error = e.message ?: "Unable to revoke session." }
                                    finally { busy = false }
                                }
                            }
                        ) { Text("Revoke this device", color = MaterialTheme.colorScheme.error) }
                    }
                }
            }
            Text("Session revocation invalidates the selected API token. This does not replace MFA, device attestation or account recovery controls.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
