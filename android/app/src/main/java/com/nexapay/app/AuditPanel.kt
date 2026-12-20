package com.nexapay.app

import androidx.compose.foundation.layout.*
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.style.TextOverflow
import androidx.compose.ui.unit.dp
import kotlinx.coroutines.launch

@Composable
internal fun AuditPanel(api: NexaApi, token: String) {
    var events by remember { mutableStateOf<List<AuditEvent>>(emptyList()) }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()

    fun refresh() {
        scope.launch {
            busy = true
            error = null
            try { events = api.auditEvents(token) }
            catch (e: Exception) { error = e.message ?: "Unable to load audit history." }
            finally { busy = false }
        }
    }
    LaunchedEffect(api, token) { refresh() }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Column {
                    Text("IMMUTABLE AUDIT TRAIL", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                    Text("Organization-scoped · read only", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                }
                TextButton(enabled = !busy, onClick = { refresh() }) { Text("Refresh") }
            }
            if (busy) {
                CircularProgressIndicator(Modifier.size(22.dp), strokeWidth = 2.dp)
            } else if (error != null) {
                Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            } else if (events.isEmpty()) {
                Text("No audit events recorded yet.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            } else {
                events.take(15).forEach { event ->
                    HorizontalDivider(Modifier.padding(vertical = 8.dp), color = Color(0xFFE8EDF3))
                    Text(event.eventType.replace('_', ' '), color = Color(0xFF173B63), fontWeight = FontWeight.SemiBold)
                    Text("${event.entityType} · ${event.entityId ?: "—"}", color = Color(0xFF526174), style = MaterialTheme.typography.bodySmall)
                    Text(event.createdAt, color = Color(0xFF718096), style = MaterialTheme.typography.labelSmall)
                    if (event.metadata != "{}") {
                        Text(event.metadata, color = Color(0xFF718096), style = MaterialTheme.typography.labelSmall,
                            maxLines = 2, overflow = TextOverflow.Ellipsis)
                    }
                }
            }
            Spacer(Modifier.height(8.dp))
            Text("Audit events cannot be edited or deleted through NEXAPAY. Credentials and sensitive payload fields are redacted.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
