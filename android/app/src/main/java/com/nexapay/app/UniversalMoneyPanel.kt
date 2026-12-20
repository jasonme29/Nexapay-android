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

@OptIn(ExperimentalMaterial3Api::class)
@Composable
internal fun UniversalMoneyPanel(api: NexaApi, token: String) {
    var accounts by remember { mutableStateOf<List<LinkedFinancialAccount>>(emptyList()) }
    var summary by remember { mutableStateOf<UniversalMoneySummary?>(null) }
    var providers by remember { mutableStateOf<List<LinkedProvider>>(emptyList()) }
    var label by remember { mutableStateOf("") }
    var selectedProvider by remember { mutableStateOf("cbe") }
    var maskedId by remember { mutableStateOf("") }
    var busy by remember { mutableStateOf(false) }
    var message by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()

    fun refresh() {
        scope.launch {
            busy = true
            try {
                accounts = api.linkedAccounts(token)
                providers = api.linkedProviders(token)
                summary = api.universalMoneySummary(token)
            } catch (error: Exception) {
                message = error.message ?: "Unable to load connected account requests."
            } finally { busy = false }
        }
    }
    LaunchedEffect(api, token) { refresh() }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Text("UNIVERSAL MONEY", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
            Text("Manage connections to your bank and mobile-money accounts.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            Spacer(Modifier.height(12.dp))
            Text("Request an account connection", fontWeight = FontWeight.SemiBold)
            if (providers.isEmpty()) {
                Text("Loading provider directory…", color = Color(0xFF718096))
            } else {
                var expanded by remember { mutableStateOf(false) }
                ExposedDropdownMenuBox(expanded = expanded, onExpandedChange = { expanded = !expanded }) {
                    OutlinedTextField(
                        value = providers.firstOrNull { it.code == selectedProvider }?.name ?: selectedProvider,
                        onValueChange = {}, readOnly = true, label = { Text("Financial provider") },
                        modifier = Modifier.fillMaxWidth().menuAnchor()
                    )
                    ExposedDropdownMenu(expanded = expanded, onDismissRequest = { expanded = false }) {
                        providers.forEach { provider ->
                            DropdownMenuItem(text = { Text(provider.name) }, onClick = { selectedProvider = provider.code; expanded = false })
                        }
                    }
                }
                Spacer(Modifier.height(8.dp))
                OutlinedTextField(label, { label = it }, label = { Text("Account nickname") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(8.dp))
                OutlinedTextField(maskedId, { maskedId = it }, label = { Text("Masked account identifier (optional)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(10.dp))
                Button(
                    enabled = !busy && label.isNotBlank(),
                    onClick = {
                        scope.launch {
                            busy = true
                            message = null
                            try {
                                api.requestAccountLink(token, selectedProvider, label, maskedId.takeIf { it.isNotBlank() })
                                label = ""; maskedId = ""
                                message = "Request saved. Live provider authorization is not yet available; no balance or transactions were fetched."
                                accounts = api.linkedAccounts(token)
                            } catch (error: Exception) {
                                message = error.message ?: "Unable to save the request."
                            } finally { busy = false }
                        }
                    },
                    modifier = Modifier.fillMaxWidth()
                ) { Text(if (busy) "Please wait…" else "Request connection") }
            }
            Spacer(Modifier.height(8.dp))
            Text("Your consent allows the requested data categories only. Provider authorization and a certified API integration are required before NEXAPAY can access account data.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            if (message != null) {
                Spacer(Modifier.height(8.dp))
                Text(message!!, color = Color(0xFF17633D), style = MaterialTheme.typography.bodySmall)
            }
            Spacer(Modifier.height(16.dp))
            Text("Confirmed balance overview", fontWeight = FontWeight.SemiBold)
            if (summary == null) {
                Text("Loading provider balance coverage…", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            } else if (summary!!.currencies.isEmpty()) {
                Text("No provider balances are available. Connection requests do not create or imply a live balance.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            } else {
                summary!!.currencies.forEach { currency ->
                    Card(Modifier.fillMaxWidth().padding(vertical = 4.dp), colors = CardDefaults.cardColors(containerColor = Color(0xFFF5F7FA))) {
                        Column(Modifier.padding(12.dp)) {
                            Text(currency.currency, color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                            Text("Current confirmed: ${String.format(java.util.Locale.US, "%,.2f", currency.currentBalanceMinor / 100.0)} ${currency.currency}", fontWeight = FontWeight.SemiBold)
                            Text("Current ${currency.currentCount} · Delayed ${currency.delayedCount} · Estimated ${currency.estimatedCount} · Unavailable ${currency.unavailableCount}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                            Text("Latest current data: ${currency.latestCurrentAt ?: "not available"}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                        }
                    }
                }
            }
            if (summary != null) {
                Text(summary!!.notice, color = Color(0xFF173B63), style = MaterialTheme.typography.bodySmall)
            }
            Spacer(Modifier.height(16.dp))
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Text("Account connections", fontWeight = FontWeight.SemiBold)
                TextButton(onClick = { refresh() }) { Text("Refresh") }
            }
            if (accounts.isEmpty()) {
                Text("No account connection requests yet.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            } else {
                accounts.forEach { account ->
                    HorizontalDivider(color = Color(0xFFE5EAF0))
                    Column(Modifier.padding(vertical = 10.dp)) {
                        Text(account.label, fontWeight = FontWeight.SemiBold)
                        Text("${account.providerName} · ${account.maskedIdentifier ?: "Identifier not supplied"}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                        Text("Status: ${account.status.replace('_', ' ')}", color = Color(0xFF9A6500), style = MaterialTheme.typography.bodySmall)
                        val currentBalance = account.balanceMinor
                        if (account.balanceStatus == "current" && currentBalance != null && account.lastSyncedAt != null) {
                            Text("Confirmed balance: ${String.format(java.util.Locale.US, "%,.2f", currentBalance / 100.0)} ${account.currency}", color = Color(0xFF17633D), style = MaterialTheme.typography.bodySmall)
                            Text("Updated: ${account.lastSyncedAt}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                        } else {
                            Text("Balance: ${account.balanceStatus.replace('_', ' ')} — excluded from confirmed totals", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                        }
                        if (account.status != "revoked") {
                            TextButton(onClick = {
                                scope.launch {
                                    try {
                                        api.revokeLinkedAccount(token, account.id)
                                        accounts = api.linkedAccounts(token)
                                    } catch (error: Exception) { message = error.message ?: "Unable to revoke request." }
                                }
                            }) { Text("Revoke request", color = MaterialTheme.colorScheme.error) }
                        }
                    }
                }
            }
            Spacer(Modifier.height(8.dp))
            Text("Balances are not pooled or held by NEXAPAY. Only provider-confirmed data may be displayed as current.", color = Color(0xFF173B63), style = MaterialTheme.typography.bodySmall, fontWeight = FontWeight.Medium)
        }
    }
}
