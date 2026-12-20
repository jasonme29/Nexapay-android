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
internal fun SavingsGoalsPanel(api: NexaApi, token: String) {
    var goals by remember { mutableStateOf<List<SavingsGoal>>(emptyList()) }
    var name by remember { mutableStateOf("") }
    var category by remember { mutableStateOf("general") }
    var target by remember { mutableStateOf("") }
    var targetDate by remember { mutableStateOf("") }
    var expanded by remember { mutableStateOf(false) }
    val contributionInputs = remember { mutableStateMapOf<String, String>() }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    var notice by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()
    val formatter = remember { NumberFormat.getNumberInstance(Locale.US).apply { minimumFractionDigits = 2; maximumFractionDigits = 2 } }
    val categories = listOf("general", "emergency", "education", "home", "business", "travel")

    fun refresh() {
        scope.launch {
            busy = true
            try { goals = api.savingsGoals(token) }
            catch (e: Exception) { error = e.message ?: "Unable to load savings goals." }
            finally { busy = false }
        }
    }
    LaunchedEffect(api, token) { refresh() }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Text("SMART SAVINGS GOALS", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
            Text("Plan targets and record your own progress.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            Spacer(Modifier.height(10.dp))
            OutlinedTextField(name, { name = it }, label = { Text("Goal name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(6.dp))
            ExposedDropdownMenuBox(expanded = expanded, onExpandedChange = { expanded = !expanded }) {
                OutlinedTextField(category, {}, readOnly = true, label = { Text("Goal category") }, modifier = Modifier.fillMaxWidth().menuAnchor())
                ExposedDropdownMenu(expanded = expanded, onDismissRequest = { expanded = false }) {
                    categories.forEach { item -> DropdownMenuItem(text = { Text(item.replaceFirstChar { it.uppercase() }) }, onClick = { category = item; expanded = false }) }
                }
            }
            Spacer(Modifier.height(6.dp))
            OutlinedTextField(target, { target = it }, label = { Text("Target amount (ETB)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(6.dp))
            OutlinedTextField(targetDate, { targetDate = it }, label = { Text("Target date (YYYY-MM-DD, optional)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(8.dp))
            Button(
                enabled = !busy && name.isNotBlank() && (target.toDoubleOrNull() ?: 0.0) > 0,
                onClick = {
                    scope.launch {
                        busy = true; error = null; notice = null
                        try {
                            val value = target.toDoubleOrNull() ?: throw IllegalArgumentException("Enter a valid target amount.")
                            api.createSavingsGoal(token, name, category, (value * 100).roundToLong(), "ETB", targetDate.takeIf { it.isNotBlank() })
                            name = ""; target = ""; targetDate = ""; notice = "Goal created."
                            goals = api.savingsGoals(token)
                        } catch (e: Exception) { error = e.message ?: "Unable to create goal." }
                        finally { busy = false }
                    }
                },
                modifier = Modifier.fillMaxWidth()
            ) { Text("Create savings goal") }
            if (notice != null) Text(notice!!, color = Color(0xFF17633D), style = MaterialTheme.typography.bodySmall)
            if (error != null) Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            Spacer(Modifier.height(14.dp))
            Text("Your goals", fontWeight = FontWeight.SemiBold)
            if (goals.isEmpty()) Text("No savings goals yet.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            goals.forEach { goal ->
                HorizontalDivider(color = Color(0xFFE5EAF0))
                Column(Modifier.padding(vertical = 10.dp)) {
                    Text(goal.name, fontWeight = FontWeight.SemiBold)
                    Text("${goal.category.replaceFirstChar { it.uppercase() }} · ${goal.currency}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    val progress = if (goal.targetMinor > 0) (goal.currentMinor.toFloat() / goal.targetMinor).coerceIn(0f, 1f) else 0f
                    LinearProgressIndicator(progress = { progress }, modifier = Modifier.fillMaxWidth())
                    Text("Recorded ${formatter.format(goal.currentMinor / 100.0)} / ${formatter.format(goal.targetMinor / 100.0)} · Remaining ${formatter.format(goal.remainingMinor / 100.0)}", style = MaterialTheme.typography.bodySmall)
                    Text("Target date: ${goal.targetDate ?: "Not set"} · Estimated: ${goal.estimatedDate ?: "Insufficient history"}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    OutlinedTextField(
                        value = contributionInputs[goal.id].orEmpty(),
                        onValueChange = { contributionInputs[goal.id] = it },
                        label = { Text("Record your savings progress (ETB)") },
                        modifier = Modifier.fillMaxWidth(), singleLine = true
                    )
                    TextButton(
                        enabled = !busy && (contributionInputs[goal.id]?.toDoubleOrNull() ?: 0.0) > 0,
                        onClick = {
                            scope.launch {
                                busy = true; error = null
                                try {
                                    val amount = contributionInputs[goal.id]?.toDoubleOrNull() ?: throw IllegalArgumentException("Enter a valid amount.")
                                    api.addSavingsEntry(token, goal.id, (amount * 100).roundToLong(), LocalDate.now().toString(), "User-entered progress")
                                    contributionInputs[goal.id] = ""
                                    goals = api.savingsGoals(token)
                                    notice = "Progress recorded. No money was transferred."
                                } catch (e: Exception) { error = e.message ?: "Unable to record progress." }
                                finally { busy = false }
                            }
                        }
                    ) { Text("Record progress") }
                }
            }
            Text("Important: these are self-reported planning records only. NEXAPAY does not receive, hold, deposit or transfer savings. Estimates are simple extrapolations, not guarantees.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
