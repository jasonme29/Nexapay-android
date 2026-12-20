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
import java.text.NumberFormat
import java.util.Locale

@Composable
internal fun SmartPayPanel(api: NexaApi, token: String) {
    var summaries by remember { mutableStateOf<List<SpendingSummary>>(emptyList()) }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()
    fun refresh() {
        scope.launch {
            busy = true
            error = null
            try { summaries = api.smartPaySpending(token) }
            catch (e: Exception) { error = e.message ?: "Unable to load financial insights." }
            finally { busy = false }
        }
    }
    LaunchedEffect(api, token) { refresh() }
    val formatter = remember { NumberFormat.getNumberInstance(Locale.US).apply { minimumFractionDigits = 2; maximumFractionDigits = 2 } }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Column {
                    Text("SMARTPAY · SPENDING INSIGHTS", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                    Text("Posted ledger activity · current month", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                }
                TextButton(onClick = { refresh() }, enabled = !busy) { Text("Refresh") }
            }
            if (busy) {
                CircularProgressIndicator(Modifier.size(22.dp), strokeWidth = 2.dp)
            } else if (error != null) {
                Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            } else if (summaries.isEmpty()) {
                Text("No posted ledger activity is available for this period.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            } else {
                summaries.forEach { summary ->
                    Spacer(Modifier.height(10.dp))
                    Text("${summary.currency} · ${summary.from} to ${summary.to}", fontWeight = FontWeight.SemiBold)
                    Text("Income: ${formatter.format(summary.incomeMinor / 100.0)}", color = Color(0xFF17633D))
                    Text("Expenses: ${formatter.format(summary.expensesMinor / 100.0)}", color = Color(0xFFB3261E))
                    Text("Net: ${formatter.format(summary.netMinor / 100.0)}", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                    Spacer(Modifier.height(8.dp))
                    Text("Expense categories", fontWeight = FontWeight.SemiBold, style = MaterialTheme.typography.bodySmall)
                    if (summary.categories.isEmpty()) Text("No expense categories recorded.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    summary.categories.forEach { category ->
                        Row(Modifier.fillMaxWidth().padding(vertical = 4.dp), horizontalArrangement = Arrangement.SpaceBetween) {
                            Text(category.name, style = MaterialTheme.typography.bodySmall)
                            Text(formatter.format(category.amountMinor / 100.0), style = MaterialTheme.typography.bodySmall, fontWeight = FontWeight.Medium)
                        }
                    }
                }
            }
            Spacer(Modifier.height(8.dp))
            Text("Coverage: only posted NEXAPAY ledger entries. Unlinked bank/wallet accounts and pending entries are excluded. This is not a complete statement or forecast.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
