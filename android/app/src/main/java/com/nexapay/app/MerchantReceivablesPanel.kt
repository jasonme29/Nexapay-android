package com.nexapay.app

import androidx.compose.foundation.layout.*
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import kotlinx.coroutines.launch
import java.math.BigDecimal
import java.text.NumberFormat
import java.util.Locale

@Composable
internal fun MerchantReceivablesPanel(api: NexaApi, token: String, role: String) {
    var rows by remember { mutableStateOf<List<MerchantReceivable>>(emptyList()) }
    var amount by remember { mutableStateOf("") }
    var reference by remember { mutableStateOf("") }
    var description by remember { mutableStateOf("") }
    var loading by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    var notice by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()
    val canWrite = role in listOf("owner", "accountant")

    fun refresh() {
        scope.launch {
            loading = true
            error = null
            try { rows = api.merchantReceivables(token) }
            catch (e: Exception) { error = e.message ?: "Unable to load customer balances." }
            finally { loading = false }
        }
    }

    LaunchedEffect(token) { refresh() }

    Card(Modifier.fillMaxWidth(), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Text("CUSTOMER RECEIVABLES", fontWeight = FontWeight.Bold, color = Color(0xFF173B63))
                TextButton(onClick = ::refresh, enabled = !loading) { Text("Refresh") }
            }
            Text("Balances are calculated from recorded customer charges minus recorded payments.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            if (canWrite) {
                OutlinedTextField(amount, { amount = it }, label = { Text("Amount (ETB)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                OutlinedTextField(reference, { reference = it }, label = { Text("Reference (optional)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                OutlinedTextField(description, { description = it }, label = { Text("Description (optional)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            }
            error?.let { Text(it, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall) }
            notice?.let { Text(it, color = Color(0xFF17633D), style = MaterialTheme.typography.bodySmall) }
            if (loading && rows.isEmpty()) CircularProgressIndicator()
            if (!loading && rows.isEmpty()) Text("No customer receivables recorded.", color = Color(0xFF718096))
            rows.forEach { customer ->
                HorizontalDivider(color = Color(0xFFE5EAF0))
                Column(Modifier.fillMaxWidth().padding(vertical = 6.dp)) {
                    Text(customer.customerName, fontWeight = FontWeight.SemiBold)
                    Text(listOfNotNull(customer.phone, customer.email).joinToString(" · "), color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    Text("${customer.currency} ${NumberFormat.getNumberInstance(Locale.US).format(customer.balanceMinor / 100.0)}", fontWeight = FontWeight.Bold, color = if (customer.balanceMinor > 0) Color(0xFF9A5B12) else Color(0xFF17633D))
                    if (canWrite) {
                        Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                            Button(enabled = !loading && amount.isNotBlank(), onClick = {
                                val minor = runCatching { BigDecimal(amount.trim()).movePointRight(2).longValueExact() }.getOrNull()
                                if (minor == null || minor <= 0) { error = "Enter a valid positive amount with up to two decimal places."; return@Button }
                                scope.launch {
                                    loading = true; error = null; notice = null
                                    try {
                                        api.recordMerchantCredit(token, customer.contactId, "charge", minor, reference, description)
                                        amount = ""; reference = ""; description = ""
                                        notice = "Customer charge recorded."
                                        rows = api.merchantReceivables(token)
                                    } catch (e: Exception) { error = e.message ?: "Unable to record charge." }
                                    finally { loading = false }
                                }
                            }, modifier = Modifier.weight(1f)) { Text("Add charge") }
                            OutlinedButton(enabled = !loading && amount.isNotBlank(), onClick = {
                                val minor = runCatching { BigDecimal(amount.trim()).movePointRight(2).longValueExact() }.getOrNull()
                                if (minor == null || minor <= 0) { error = "Enter a valid positive amount with up to two decimal places."; return@OutlinedButton }
                                scope.launch {
                                    loading = true; error = null; notice = null
                                    try {
                                        api.recordMerchantCredit(token, customer.contactId, "payment", minor, reference, description)
                                        amount = ""; reference = ""; description = ""
                                        notice = "Customer payment recorded."
                                        rows = api.merchantReceivables(token)
                                    } catch (e: Exception) { error = e.message ?: "Unable to record payment." }
                                    finally { loading = false }
                                }
                            }, modifier = Modifier.weight(1f)) { Text("Record payment") }
                        }
                    }
                }
            }
            if (!canWrite) Text("Read-only access for your organization role.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
