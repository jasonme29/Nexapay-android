package com.nexapay.app

import android.app.Activity
import android.content.Intent
import android.speech.RecognizerIntent
import androidx.activity.compose.rememberLauncherForActivityResult
import androidx.activity.result.contract.ActivityResultContracts
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import kotlinx.coroutines.launch
import java.util.Locale

@Composable
internal fun SmartPayAssistantPanel(api: NexaApi, token: String) {
    var language by remember { mutableStateOf("en") }
    var message by remember { mutableStateOf("") }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    val conversation = remember { mutableStateListOf<Pair<String, String>>() }
    val scope = rememberCoroutineScope()
    val localeTag = when (language) { "am" -> "am-ET"; "om" -> "om-ET"; "ti" -> "ti-ET"; else -> "en-US" }

    val speechLauncher = rememberLauncherForActivityResult(ActivityResultContracts.StartActivityForResult()) { result ->
        if (result.resultCode == Activity.RESULT_OK) {
            val spoken = result.data?.getStringArrayListExtra(RecognizerIntent.EXTRA_RESULTS)?.firstOrNull()
            if (!spoken.isNullOrBlank()) message = spoken
        }
    }

    fun send() {
        val prompt = message.trim()
        if (prompt.isEmpty() || busy) return
        scope.launch {
            busy = true
            error = null
            message = ""
            try {
                val reply = api.smartPayAssistant(token, prompt, language)
                conversation.add(prompt to reply.response)
            } catch (e: Exception) {
                error = e.message ?: "SmartPay could not process the request."
                conversation.add(prompt to "Request failed. No financial action was taken.")
            } finally { busy = false }
        }
    }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Text("SMARTPAY ASSISTANT", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
            Text("Ask about posted spending and saved budgets. Voice input uses your Android speech-recognition service.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            Spacer(Modifier.height(8.dp))
            Row(horizontalArrangement = Arrangement.spacedBy(6.dp)) {
                FilterChip(selected = language == "en", onClick = { language = "en" }, label = { Text("English") })
                FilterChip(selected = language == "am", onClick = { language = "am" }, label = { Text("አማርኛ") })
                FilterChip(selected = language == "om", onClick = { language = "om" }, label = { Text("Afaan Oromo") })
                FilterChip(selected = language == "ti", onClick = { language = "ti" }, label = { Text("ትግርኛ") })
            }
            if (conversation.isEmpty()) {
                Text("Try: “How much did I spend this month?” or ask about your budget.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            }
            conversation.takeLast(8).forEach { (question, answer) ->
                Surface(color = Color(0xFFF1F5F9), shape = RoundedCornerShape(12.dp), modifier = Modifier.fillMaxWidth().padding(vertical = 4.dp)) {
                    Column(Modifier.padding(10.dp)) {
                        Text("YOU", color = Color(0xFF718096), style = MaterialTheme.typography.labelSmall, fontWeight = FontWeight.Bold)
                        Text(question, color = Color(0xFF17212F), style = MaterialTheme.typography.bodyMedium)
                        Spacer(Modifier.height(6.dp))
                        Text("SMARTPAY", color = Color(0xFF147D82), style = MaterialTheme.typography.labelSmall, fontWeight = FontWeight.Bold)
                        Text(answer, color = Color(0xFF17212F), style = MaterialTheme.typography.bodyMedium)
                    }
                }
            }
            Spacer(Modifier.height(8.dp))
            OutlinedTextField(
                value = message,
                onValueChange = { message = it },
                label = { Text("Ask SmartPay") },
                modifier = Modifier.fillMaxWidth(),
                minLines = 2,
                maxLines = 4
            )
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                OutlinedButton(enabled = !busy, onClick = {
                    val intent = Intent(RecognizerIntent.ACTION_RECOGNIZE_SPEECH).apply {
                        putExtra(RecognizerIntent.EXTRA_LANGUAGE_MODEL, RecognizerIntent.LANGUAGE_MODEL_FREE_FORM)
                        putExtra(RecognizerIntent.EXTRA_LANGUAGE, localeTag)
                        putExtra(RecognizerIntent.EXTRA_LANGUAGE_PREFERENCE, localeTag)
                        putExtra(RecognizerIntent.EXTRA_PROMPT, "Speak to SmartPay")
                    }
                    try { speechLauncher.launch(intent) }
                    catch (_: Exception) { error = "Speech recognition is not available on this device." }
                }, modifier = Modifier.weight(1f)) { Text("🎙 Voice input") }
                Button(enabled = !busy && message.isNotBlank(), onClick = { send() }, modifier = Modifier.weight(1f)) {
                    Text(if (busy) "Thinking…" else "Send")
                }
            }
            if (error != null) Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            Text("Engine: deterministic rules. No generative AI model is connected yet. It cannot initiate transfers or payments; balances and spending are based only on posted NEXAPAY ledger entries.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
