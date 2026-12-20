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
internal fun SafePayPanel(api: NexaApi, token: String) {
    var recipient by remember { mutableStateOf("") }
    var destination by remember { mutableStateOf("") }
    var messageText by remember { mutableStateOf("") }
    var isNew by remember { mutableStateOf(true) }
    var busy by remember { mutableStateOf(false) }
    var result by remember { mutableStateOf<SafePayAssessment?>(null) }
    var history by remember { mutableStateOf<List<SafePayAssessment>>(emptyList()) }
    var error by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()

    fun refresh() {
        scope.launch { runCatching { api.safePayHistory(token) }.onSuccess { history = it }.onFailure { error = it.message } }
    }
    LaunchedEffect(api, token) { refresh() }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Text("SAFEPAY · SCAM SHIELD", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
            Text("Preliminary scam-signal screening before you act.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            Spacer(Modifier.height(12.dp))
            OutlinedTextField(recipient, { recipient = it }, label = { Text("Recipient / merchant name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(8.dp))
            OutlinedTextField(destination, { destination = it }, label = { Text("Account / phone / destination") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(8.dp))
            OutlinedTextField(messageText, { messageText = it }, label = { Text("Paste suspicious message (optional)") }, modifier = Modifier.fillMaxWidth(), minLines = 3)
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Text("First time paying this recipient", style = MaterialTheme.typography.bodySmall)
                Switch(checked = isNew, onCheckedChange = { isNew = it })
            }
            Button(
                enabled = !busy && (recipient.isNotBlank() || destination.isNotBlank() || messageText.isNotBlank()),
                onClick = {
                    scope.launch {
                        busy = true; error = null; result = null
                        try {
                            result = api.assessSafePay(token, recipient, destination, messageText, isNew)
                            refresh()
                        } catch (e: Exception) { error = e.message ?: "Assessment failed." }
                        finally { busy = false }
                    }
                },
                modifier = Modifier.fillMaxWidth()
            ) { Text(if (busy) "Checking…" else "Check for scam signals") }
            if (error != null) {
                Spacer(Modifier.height(8.dp))
                Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            }
            result?.let { assessment ->
                Spacer(Modifier.height(12.dp))
                val riskColor = when (assessment.level) {
                    "high" -> Color(0xFFB3261E)
                    "elevated" -> Color(0xFF9A6500)
                    else -> Color(0xFF17633D)
                }
                Surface(color = riskColor.copy(alpha = 0.09f), shape = RoundedCornerShape(12.dp), modifier = Modifier.fillMaxWidth()) {
                    Column(Modifier.padding(12.dp)) {
                        Text("Risk: ${assessment.level.uppercase()} · ${assessment.score}/100", color = riskColor, fontWeight = FontWeight.Bold)
                        Text("Signals: ${assessment.signals.joinToString { it.replace('_', ' ') }}", color = Color(0xFF344054), style = MaterialTheme.typography.bodySmall)
                        Text("Recipient status: NOT VERIFIED", color = riskColor, fontWeight = FontWeight.SemiBold, style = MaterialTheme.typography.bodySmall)
                        Spacer(Modifier.height(6.dp))
                        Text(assessment.explanation, style = MaterialTheme.typography.bodySmall)
                        Spacer(Modifier.height(6.dp))
                        Text(assessment.nextStep, fontWeight = FontWeight.Medium, style = MaterialTheme.typography.bodySmall)
                    }
                }
            }
            Spacer(Modifier.height(12.dp))
            Text("Recent checks", fontWeight = FontWeight.SemiBold)
            if (history.isEmpty()) Text("No previous assessments.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            else history.take(5).forEach {
                HorizontalDivider(color = Color(0xFFE5EAF0))
                Text("${it.level.uppercase()} · ${it.score}/100 · recipient not verified", color = Color(0xFF344054), style = MaterialTheme.typography.bodySmall, modifier = Modifier.padding(vertical = 7.dp))
            }
            Text("This is a rule-based warning tool, not a fraud verdict. A low score does not prove safety. NEXAPAY does not verify recipient identity through this screen.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
