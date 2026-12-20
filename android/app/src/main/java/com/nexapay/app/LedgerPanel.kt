package com.nexapay.app

import androidx.compose.foundation.layout.*
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import java.math.BigDecimal
import kotlinx.coroutines.launch

@Composable
internal fun LedgerPanel(api: NexaApi, token: String, profile: AccountProfile) {
    var accounts by remember { mutableStateOf<List<LedgerAccount>>(emptyList()) }
    var balances by remember { mutableStateOf<List<LedgerBalance>>(emptyList()) }
    var transactions by remember { mutableStateOf<List<LedgerTransaction>>(emptyList()) }
    var loading by remember { mutableStateOf(true) }
    var creatingAccount by remember { mutableStateOf(false) }
    var postingJournal by remember { mutableStateOf(false) }
    var message by remember { mutableStateOf<String?>(null) }
    var accountCode by remember { mutableStateOf("") }
    var accountName by remember { mutableStateOf("") }
    var accountType by remember { mutableStateOf("asset") }
    var reference by remember { mutableStateOf("") }
    var description by remember { mutableStateOf("") }
    var amount by remember { mutableStateOf("10.00") }
    var debitAccountId by remember { mutableStateOf("") }
    var creditAccountId by remember { mutableStateOf("") }
    val scope = rememberCoroutineScope()
    val canWrite = profile.role == "owner" || profile.role == "accountant"
    val currency = profile.currency

    suspend fun reloadLedger() {
        accounts = api.ledgerAccounts(token)
        balances = api.ledgerBalances(token)
        transactions = api.ledgerTransactions(token)
    }

    LaunchedEffect(token) {
        try { reloadLedger() }
        catch (e: Exception) { message = e.message ?: "Could not load the ledger." }
        finally { loading = false }
    }
    LaunchedEffect(accounts) {
        if (debitAccountId.isBlank()) debitAccountId = accounts.firstOrNull()?.id.orEmpty()
        if (creditAccountId.isBlank()) creditAccountId = accounts.getOrNull(1)?.id.orEmpty()
    }

    Spacer(Modifier.height(28.dp))
    Row(verticalAlignment = Alignment.CenterVertically) {
        Column(Modifier.weight(1f)) {
            Text("Ledger & balances", color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 18.sp)
            Text("Double-entry account balances and journal history.", color = Color(0xFF718096), fontSize = 11.sp)
        }
        TextButton(onClick = {
            scope.launch {
                loading = true
                try { reloadLedger(); message = null }
                catch (e: Exception) { message = e.message ?: "Ledger refresh failed." }
                finally { loading = false }
            }
        }) { Text("Refresh") }
    }
    if (loading) LinearProgressIndicator(Modifier.fillMaxWidth())

    if (canWrite) {
        Spacer(Modifier.height(12.dp))
        Card(Modifier.fillMaxWidth(), colors = CardDefaults.cardColors(containerColor = Color.White)) {
            Column(Modifier.padding(14.dp)) {
                Text("Create ledger account", color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 14.sp)
                Spacer(Modifier.height(8.dp))
                OutlinedTextField(accountCode, { accountCode = it }, label = { Text("Account code") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(8.dp))
                OutlinedTextField(accountName, { accountName = it }, label = { Text("Account name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(8.dp))
                Text("Account type", color = Color(0xFF718096), fontSize = 11.sp)
                Row(horizontalArrangement = Arrangement.spacedBy(5.dp)) {
                    listOf("asset", "liability", "equity").forEach { option ->
                        FilterChip(selected = accountType == option, onClick = { accountType = option }, label = { Text(option.replaceFirstChar { it.uppercase() }) })
                    }
                }
                Row(horizontalArrangement = Arrangement.spacedBy(5.dp)) {
                    listOf("income", "expense").forEach { option ->
                        FilterChip(selected = accountType == option, onClick = { accountType = option }, label = { Text(option.replaceFirstChar { it.uppercase() }) })
                    }
                }
                Text("Currency: $currency", color = Color(0xFF718096), fontSize = 11.sp)
                Spacer(Modifier.height(8.dp))
                Button(onClick = {
                    creatingAccount = true
                    message = null
                    scope.launch {
                        try {
                            api.createLedgerAccount(token, accountCode, accountName, accountType, currency)
                            accountCode = ""; accountName = ""
                            reloadLedger()
                            message = "Ledger account created."
                        } catch (e: Exception) { message = e.message ?: "Could not create ledger account." }
                        finally { creatingAccount = false }
                    }
                }, enabled = !creatingAccount && accountCode.isNotBlank() && accountName.isNotBlank(), modifier = Modifier.fillMaxWidth()) {
                    if (creatingAccount) CircularProgressIndicator(Modifier.size(18.dp), color = Color.White, strokeWidth = 2.dp) else Text("Create account")
                }
            }
        }

        Spacer(Modifier.height(12.dp))
        Card(Modifier.fillMaxWidth(), colors = CardDefaults.cardColors(containerColor = Color.White)) {
            Column(Modifier.padding(14.dp)) {
                Text("Post a balanced journal", color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 14.sp)
                Text("This form posts one debit and one equal credit in $currency.", color = Color(0xFF718096), fontSize = 10.sp)
                Spacer(Modifier.height(8.dp))
                OutlinedTextField(reference, { reference = it }, label = { Text("Journal reference") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(8.dp))
                OutlinedTextField(description, { description = it }, label = { Text("Description") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(8.dp))
                LedgerAccountPicker("Debit account", accounts.filter { it.currency == currency }, debitAccountId) { debitAccountId = it }
                Spacer(Modifier.height(8.dp))
                LedgerAccountPicker("Credit account", accounts.filter { it.currency == currency }, creditAccountId) { creditAccountId = it }
                Spacer(Modifier.height(8.dp))
                OutlinedTextField(amount, { amount = it }, label = { Text("Amount ($currency)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(8.dp))
                Button(onClick = {
                    val minor = runCatching { BigDecimal(amount).movePointRight(2).longValueExact() }.getOrNull()
                    when {
                        minor == null || minor < 1L -> message = "Enter a valid positive amount with up to two decimal places."
                        reference.isBlank() || description.isBlank() -> message = "Enter a journal reference and description."
                        debitAccountId.isBlank() || creditAccountId.isBlank() -> message = "Select both debit and credit accounts."
                        debitAccountId == creditAccountId -> message = "Debit and credit accounts must be different."
                        else -> {
                            postingJournal = true
                            message = null
                            scope.launch {
                                try {
                                    api.postJournal(token, reference, description, currency, debitAccountId, creditAccountId, minor)
                                    reference = ""; description = ""
                                    reloadLedger()
                                    message = "Journal posted successfully."
                                } catch (e: Exception) { message = e.message ?: "Journal could not be posted." }
                                finally { postingJournal = false }
                            }
                        }
                    }
                }, enabled = !postingJournal && accounts.size >= 2, modifier = Modifier.fillMaxWidth()) {
                    if (postingJournal) CircularProgressIndicator(Modifier.size(18.dp), color = Color.White, strokeWidth = 2.dp) else Text("Post journal")
                }
            }
        }
    } else {
        Spacer(Modifier.height(8.dp))
        Text("Read-only ledger access for your role.", color = Color(0xFF718096), fontSize = 11.sp)
    }

    Spacer(Modifier.height(16.dp))
    Text("Accounts & balances", color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 14.sp)
    val balanceByCode = balances.associateBy { "${it.code}|${it.currency}" }
    if (accounts.isEmpty() && !loading) Text("No ledger accounts yet.", color = Color(0xFF718096), fontSize = 12.sp)
    accounts.forEach { account ->
        val balance = balanceByCode["${account.code}|${account.currency}"]
        Card(Modifier.fillMaxWidth().padding(vertical = 4.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
            Column(Modifier.padding(12.dp)) {
                Row(verticalAlignment = Alignment.CenterVertically) {
                    Text(account.code, color = Color(0xFF173B63), fontWeight = FontWeight.Bold, fontSize = 13.sp)
                    Spacer(Modifier.width(8.dp))
                    Text(account.name, color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 13.sp, modifier = Modifier.weight(1f))
                    Text(account.currency, color = Color(0xFF718096), fontSize = 10.sp)
                }
                Text("${account.type.uppercase()} • ${if (account.active) "ACTIVE" else "INACTIVE"}", color = Color(0xFF718096), fontSize = 10.sp)
                Spacer(Modifier.height(5.dp))
                Text("Debits ${formatMinor(balance?.debitMinor ?: 0L)}  |  Credits ${formatMinor(balance?.creditMinor ?: 0L)} ${account.currency}", color = Color(0xFF526174), fontSize = 11.sp)
            }
        }
    }

    Spacer(Modifier.height(16.dp))
    Text("Recent journals", color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 14.sp)
    if (transactions.isEmpty() && !loading) Text("No posted journals yet.", color = Color(0xFF718096), fontSize = 12.sp)
    transactions.forEach { journal ->
        Card(Modifier.fillMaxWidth().padding(vertical = 4.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
            Column(Modifier.padding(12.dp)) {
                Row(verticalAlignment = Alignment.CenterVertically) {
                    Text(journal.reference, color = Color(0xFF173B63), fontWeight = FontWeight.SemiBold, fontSize = 12.sp, modifier = Modifier.weight(1f))
                    Text(journal.status.uppercase(), color = Color(0xFF17633D), fontSize = 9.sp)
                }
                Text(journal.description, color = Color(0xFF17212F), fontSize = 11.sp)
                Text("${journal.postedAt} • ${journal.currency}", color = Color(0xFF718096), fontSize = 9.sp)
                journal.entries.forEach { entry ->
                    Text("${entry.side.uppercase()}  ${entry.accountCode} ${entry.accountName}  ${formatMinor(entry.amountMinor)} ${entry.currency}", color = Color(0xFF526174), fontSize = 10.sp)
                }
            }
        }
    }
    if (message != null) {
        Spacer(Modifier.height(8.dp))
        Text(message!!, color = if (message!!.contains("created") || message!!.contains("posted")) Color(0xFF17633D) else MaterialTheme.colorScheme.error, fontSize = 11.sp)
    }
}

@Composable
private fun LedgerAccountPicker(label: String, accounts: List<LedgerAccount>, selectedId: String, onSelect: (String) -> Unit) {
    var expanded by remember { mutableStateOf(false) }
    val selected = accounts.firstOrNull { it.id == selectedId }
    Box(Modifier.fillMaxWidth()) {
        OutlinedButton(onClick = { expanded = true }, modifier = Modifier.fillMaxWidth(), enabled = accounts.isNotEmpty()) {
            Text("$label: ${selected?.let { "${it.code} • ${it.name}" } ?: "Select account"}")
        }
        DropdownMenu(expanded = expanded, onDismissRequest = { expanded = false }) {
            accounts.forEach { account ->
                DropdownMenuItem(text = { Text("${account.code} • ${account.name}") }, onClick = { onSelect(account.id); expanded = false })
            }
        }
    }
}

private fun formatMinor(value: Long): String = BigDecimal.valueOf(value, 2).toPlainString()
