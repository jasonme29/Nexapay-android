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
import java.time.LocalDate
import java.util.Locale
import kotlin.math.roundToLong

@OptIn(ExperimentalMaterial3Api::class)
@Composable
internal fun BudgetPanel(api: NexaApi, token: String, role: String) {
    var plans by remember { mutableStateOf<List<BudgetPlan>>(emptyList()) }
    var expenseAccounts by remember { mutableStateOf<List<LedgerAccount>>(emptyList()) }
    var name by remember { mutableStateOf("Monthly budget") }
    var amount by remember { mutableStateOf("") }
    var start by remember { mutableStateOf(LocalDate.now().withDayOfMonth(1).toString()) }
    var end by remember { mutableStateOf(LocalDate.now().withDayOfMonth(LocalDate.now().lengthOfMonth()).toString()) }
    var selectedId by remember { mutableStateOf("") }
    var expanded by remember { mutableStateOf(false) }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    var notice by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()
    val formatter = remember { NumberFormat.getNumberInstance(Locale.US).apply { minimumFractionDigits = 2; maximumFractionDigits = 2 } }

    fun refresh() {
        scope.launch {
            busy = true
            try {
                plans = api.budgets(token)
                expenseAccounts = api.ledgerAccounts(token).filter { it.type == "expense" && it.active && it.currency == "ETB" }
                if (selectedId.isBlank()) selectedId = expenseAccounts.firstOrNull()?.id.orEmpty()
            } catch (e: Exception) { error = e.message ?: "Unable to load budgets." }
            finally { busy = false }
        }
    }
    LaunchedEffect(api, token) { refresh() }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Text("BUDGET PLANNING", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                TextButton(onClick = { refresh() }, enabled = !busy) { Text("Refresh") }
            }
            if (role in listOf("owner", "accountant")) {
                Text("Create an expense budget", fontWeight = FontWeight.SemiBold)
                OutlinedTextField(name, { name = it }, label = { Text("Budget name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(6.dp))
                if (expenseAccounts.isNotEmpty()) {
                    ExposedDropdownMenuBox(expanded = expanded, onExpandedChange = { expanded = !expanded }) {
                        OutlinedTextField(
                            value = expenseAccounts.firstOrNull { it.id == selectedId }?.name ?: "Choose expense category",
                            onValueChange = {}, readOnly = true, label = { Text("Expense category") },
                            modifier = Modifier.fillMaxWidth().menuAnchor()
                        )
                        ExposedDropdownMenu(expanded = expanded, onDismissRequest = { expanded = false }) {
                            expenseAccounts.forEach { account ->
                                DropdownMenuItem(text = { Text(account.name) }, onClick = { selectedId = account.id; expanded = false })
                            }
                        }
                    }
                } else {
                    Text("Create an active ETB expense account in the ledger before setting a budget.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                }
                Spacer(Modifier.height(6.dp))
                OutlinedTextField(amount, { amount = it }, label = { Text("Budget amount (ETB)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(6.dp))
                OutlinedTextField(start, { start = it }, label = { Text("Period start (YYYY-MM-DD)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(6.dp))
                OutlinedTextField(end, { end = it }, label = { Text("Period end (YYYY-MM-DD)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(8.dp))
                Button(
                    enabled = !busy && selectedId.isNotBlank() && name.isNotBlank() && (amount.toDoubleOrNull() ?: 0.0) > 0,
                    onClick = {
                        scope.launch {
                            busy = true; error = null; notice = null
                            try {
                                val value = amount.toDoubleOrNull() ?: throw IllegalArgumentException("Enter a valid amount.")
                                api.createBudget(token, name, "ETB", start, end, selectedId, (value * 100).roundToLong())
                                notice = "Budget saved."
                                amount = ""
                                plans = api.budgets(token)
                            } catch (e: Exception) { error = e.message ?: "Unable to save budget." }
                            finally { busy = false }
                        }
                    },
                    modifier = Modifier.fillMaxWidth()
                ) { Text(if (busy) "Please wait…" else "Save budget") }
            }
            if (notice != null) Text(notice!!, color = Color(0xFF17633D), style = MaterialTheme.typography.bodySmall)
            if (error != null) Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            Spacer(Modifier.height(14.dp))
            Text("Your budgets", fontWeight = FontWeight.SemiBold)
            if (plans.isEmpty()) Text("No budgets created yet.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            plans.forEach { plan ->
                HorizontalDivider(color = Color(0xFFE5EAF0))
                Column(Modifier.padding(vertical = 9.dp)) {
                    Text(plan.name, fontWeight = FontWeight.SemiBold)
                    Text("${plan.currency} · ${plan.start} to ${plan.end}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    plan.lines.forEach { line ->
                        val progress = if (line.budgetMinor > 0) (line.actualMinor.toFloat() / line.budgetMinor).coerceIn(0f, 1f) else 0f
                        Spacer(Modifier.height(6.dp))
                        Text(line.category, fontWeight = FontWeight.Medium, style = MaterialTheme.typography.bodySmall)
                        LinearProgressIndicator(progress = { progress }, modifier = Modifier.fillMaxWidth())
                        Text("Spent ${formatter.format(line.actualMinor / 100.0)} / ${formatter.format(line.budgetMinor / 100.0)} · Remaining ${formatter.format(line.remainingMinor / 100.0)}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    }
                }
            }
            Text("Actuals are calculated from posted ledger entries only. Pending and unlinked provider activity is excluded.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
