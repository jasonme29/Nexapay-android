package com.nexapay.app

import androidx.compose.foundation.layout.*
import androidx.compose.foundation.text.selection.SelectionContainer
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import kotlinx.coroutines.launch
import java.math.BigDecimal
import java.time.LocalDate

@Composable
internal fun FamilyBankPanel(api: NexaApi, token: String) {
    var spaces by remember { mutableStateOf<List<FamilySpace>>(emptyList()) }
    var selectedId by remember { mutableStateOf("") }
    var familyName by remember { mutableStateOf("") }
    var inviteEmail by remember { mutableStateOf("") }
    var inviteRole by remember { mutableStateOf("adult") }
    var inviteToken by remember { mutableStateOf<String?>(null) }
    var acceptToken by remember { mutableStateOf("") }
    var budgetName by remember { mutableStateOf("") }
    var budgetCategory by remember { mutableStateOf("") }
    var budgetAmount by remember { mutableStateOf("") }
    var start by remember { mutableStateOf(LocalDate.now().withDayOfMonth(1).toString()) }
    var end by remember { mutableStateOf(LocalDate.now().withDayOfMonth(LocalDate.now().lengthOfMonth()).toString()) }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    var notice by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()
    val selected = spaces.firstOrNull { it.id == selectedId } ?: spaces.firstOrNull()

    fun refresh() {
        scope.launch {
            busy = true
            error = null
            try {
                spaces = api.familySpaces(token)
                if (spaces.none { it.id == selectedId }) selectedId = spaces.firstOrNull()?.id.orEmpty()
            } catch (e: Exception) { error = e.message ?: "Unable to load family spaces." }
            finally { busy = false }
        }
    }
    LaunchedEffect(api, token) { refresh() }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Text("FAMILYBANK", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                TextButton(onClick = { refresh() }, enabled = !busy) { Text("Refresh") }
            }
            Text("Shared household spaces, membership and budgets. No money is held or transferred by this module.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            Spacer(Modifier.height(12.dp))
            Text("Create a family space", fontWeight = FontWeight.SemiBold)
            OutlinedTextField(familyName, { familyName = it }, label = { Text("Household name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(6.dp))
            Button(enabled = !busy && familyName.isNotBlank(), onClick = {
                scope.launch {
                    busy = true; error = null; notice = null
                    try {
                        api.createFamilySpace(token, familyName, "ETB")
                        familyName = ""; notice = "Family space created."; refresh()
                    } catch (e: Exception) { error = e.message ?: "Unable to create family space." }
                    finally { busy = false }
                }
            }, modifier = Modifier.fillMaxWidth()) { Text("Create space") }

            Spacer(Modifier.height(14.dp))
            Text("Join with invitation token", fontWeight = FontWeight.SemiBold)
            OutlinedTextField(acceptToken, { acceptToken = it.trim() }, label = { Text("64-character invitation token") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Button(enabled = !busy && acceptToken.length == 64, onClick = {
                scope.launch {
                    busy = true; error = null; notice = null
                    try {
                        api.acceptFamilyInvitation(token, acceptToken)
                        acceptToken = ""; notice = "You joined the family space."; refresh()
                    } catch (e: Exception) { error = e.message ?: "Invitation could not be accepted." }
                    finally { busy = false }
                }
            }, modifier = Modifier.fillMaxWidth()) { Text("Accept invitation") }

            if (spaces.isNotEmpty()) {
                Spacer(Modifier.height(16.dp))
                Text("Your family spaces", fontWeight = FontWeight.SemiBold)
                spaces.forEach { space ->
                    FilterChip(
                        selected = space.id == (selected?.id ?: selectedId),
                        onClick = { selectedId = space.id; inviteToken = null },
                        label = { Text(space.name) }
                    )
                }
                val activeSpace = spaces.firstOrNull { it.id == selectedId } ?: selected
                if (activeSpace != null) {
                    Spacer(Modifier.height(8.dp))
                    Text("${activeSpace.name} · ${activeSpace.currency} · Your role: ${activeSpace.myRole}", color = Color(0xFF173B63), fontWeight = FontWeight.SemiBold)
                    Text("Members", fontWeight = FontWeight.Medium)
                    activeSpace.members.forEach { member ->
                        Text("• ${member.email} — ${member.role}", color = Color(0xFF526174), style = MaterialTheme.typography.bodySmall)
                    }
                    if (activeSpace.myRole == "owner") {
                        Spacer(Modifier.height(10.dp))
                        Text("Invite a family member", fontWeight = FontWeight.SemiBold)
                        OutlinedTextField(inviteEmail, { inviteEmail = it }, label = { Text("Member email") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                        Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                            FilterChip(selected = inviteRole == "adult", onClick = { inviteRole = "adult" }, label = { Text("Adult") })
                            FilterChip(selected = inviteRole == "child", onClick = { inviteRole = "child" }, label = { Text("Child") })
                        }
                        Button(enabled = !busy && inviteEmail.contains("@"), onClick = {
                            scope.launch {
                                busy = true; error = null; notice = null
                                try {
                                    inviteToken = api.inviteFamilyMember(token, activeSpace.id, inviteEmail, inviteRole)
                                    inviteEmail = ""
                                    notice = "Invitation created. Share the one-time token securely; it expires in seven days."
                                    refresh()
                                } catch (e: Exception) { error = e.message ?: "Unable to create invitation." }
                                finally { busy = false }
                            }
                        }, modifier = Modifier.fillMaxWidth()) { Text("Create invitation") }
                        if (inviteToken != null) {
                            Surface(color = Color(0xFFFFF4D6), shape = RoundedCornerShape(10.dp), modifier = Modifier.fillMaxWidth()) {
                                Column(Modifier.padding(10.dp)) {
                                    Text("One-time invitation token", fontWeight = FontWeight.Bold, color = Color(0xFF76520A))
                                    SelectionContainer { Text(inviteToken!!, color = Color(0xFF76520A), style = MaterialTheme.typography.bodySmall) }
                                }
                            }
                        }
                    }

                    if (activeSpace.myRole in listOf("owner", "adult")) {
                        Spacer(Modifier.height(12.dp))
                        Text("Create shared budget", fontWeight = FontWeight.SemiBold)
                        OutlinedTextField(budgetName, { budgetName = it }, label = { Text("Budget name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                        Spacer(Modifier.height(6.dp))
                        OutlinedTextField(budgetCategory, { budgetCategory = it }, label = { Text("Category") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                        Spacer(Modifier.height(6.dp))
                        OutlinedTextField(budgetAmount, { budgetAmount = it }, label = { Text("Budget amount (${activeSpace.currency})") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                        Spacer(Modifier.height(6.dp))
                        OutlinedTextField(start, { start = it }, label = { Text("Start date (YYYY-MM-DD)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                        Spacer(Modifier.height(6.dp))
                        OutlinedTextField(end, { end = it }, label = { Text("End date (YYYY-MM-DD)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                        Button(enabled = !busy && budgetName.isNotBlank() && budgetCategory.isNotBlank() && (budgetAmount.toBigDecimalOrNull() ?: BigDecimal.ZERO) > BigDecimal.ZERO, onClick = {
                            scope.launch {
                                busy = true; error = null; notice = null
                                try {
                                    val minor = BigDecimal(budgetAmount).movePointRight(2).longValueExact()
                                    api.createFamilyBudget(token, activeSpace.id, budgetName, budgetCategory, minor, start, end)
                                    budgetName = ""; budgetCategory = ""; budgetAmount = ""
                                    notice = "Shared budget created."; refresh()
                                } catch (e: Exception) { error = e.message ?: "Unable to create shared budget." }
                                finally { busy = false }
                            }
                        }, modifier = Modifier.fillMaxWidth()) { Text("Save shared budget") }
                    }
                    Spacer(Modifier.height(12.dp))
                    Text("Shared budgets", fontWeight = FontWeight.SemiBold)
                    if (activeSpace.budgets.isEmpty()) Text("No shared budgets yet.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    activeSpace.budgets.forEach { budget ->
                        HorizontalDivider(color = Color(0xFFE5EAF0))
                        Column(Modifier.padding(vertical = 7.dp)) {
                            Text(budget.name, fontWeight = FontWeight.Medium)
                            Text("${budget.category} · ${String.format(java.util.Locale.US, "%,.2f", budget.amountMinor / 100.0)} ${budget.currency}", color = Color(0xFF526174), style = MaterialTheme.typography.bodySmall)
                            Text("${budget.start} to ${budget.end}", color = Color(0xFF718096), style = MaterialTheme.typography.labelSmall)
                        }
                    }
                }
            } else if (!busy) {
                Text("No family spaces yet. Create one or accept an invitation.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            }
            if (notice != null) Text(notice!!, color = Color(0xFF17633D), style = MaterialTheme.typography.bodySmall)
            if (error != null) Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            Spacer(Modifier.height(8.dp))
            Text("This module tracks household membership and budgets only. It does not open deposit accounts, hold funds, execute transfers or verify the invited person's identity independently.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
