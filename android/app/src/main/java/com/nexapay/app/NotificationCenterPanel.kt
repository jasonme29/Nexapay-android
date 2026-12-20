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
internal fun NotificationCenterPanel(api: NexaApi, token: String) {
    var unread by remember { mutableIntStateOf(0) }
    var items by remember { mutableStateOf<List<NexaNotification>>(emptyList()) }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()

    fun refresh() {
        scope.launch {
            busy = true
            error = null
            try {
                val result = api.notifications(token)
                unread = result.first
                items = result.second
            } catch (e: Exception) {
                error = e.message ?: "Unable to load notifications."
            } finally { busy = false }
        }
    }
    LaunchedEffect(api, token) { refresh() }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Column {
                    Text("NOTIFICATION CENTER", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                    Text("$unread unread notifications", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                }
                Row {
                    TextButton(onClick = { refresh() }, enabled = !busy) { Text("Refresh") }
                    TextButton(onClick = {
                        scope.launch {
                            busy = true
                            try { api.markAllNotificationsRead(token); refresh() }
                            catch (e: Exception) { error = e.message ?: "Unable to update notifications." }
                            finally { busy = false }
                        }
                    }, enabled = !busy && unread > 0) { Text("Read all") }
                }
            }
            if (busy && items.isEmpty()) CircularProgressIndicator(Modifier.size(22.dp), strokeWidth = 2.dp)
            if (error != null) Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            if (!busy && items.isEmpty()) Text("No notifications yet. Payment status and security updates will appear here.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            items.forEach { item ->
                HorizontalDivider(color = Color(0xFFE5EAF0))
                Column(Modifier.padding(vertical = 9.dp)) {
                    Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                        Text(item.title, fontWeight = if (item.read) FontWeight.Medium else FontWeight.Bold, color = Color(0xFF173B63), modifier = Modifier.weight(1f))
                        if (!item.read) Text("NEW", color = Color(0xFF147D82), style = MaterialTheme.typography.labelSmall, fontWeight = FontWeight.Bold)
                    }
                    Spacer(Modifier.height(3.dp))
                    Text(item.message, color = Color(0xFF4A5568), style = MaterialTheme.typography.bodySmall)
                    Text(item.createdAt, color = Color(0xFF718096), style = MaterialTheme.typography.labelSmall)
                    if (!item.read) {
                        TextButton(onClick = {
                            scope.launch {
                                try {
                                    api.markNotificationRead(token, item.id)
                                    refresh()
                                } catch (e: Exception) { error = e.message ?: "Unable to mark notification as read." }
                            }
                        }) { Text("Mark as read") }
                    }
                }
            }
            Text("In-app notifications are available. Device push delivery is not enabled until a push provider and credentials are configured.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
