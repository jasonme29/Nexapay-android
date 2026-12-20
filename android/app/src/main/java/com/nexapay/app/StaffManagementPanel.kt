package com.nexapay.app

import android.content.ClipData
import android.content.ClipboardManager
import android.content.Context
import androidx.compose.foundation.layout.*
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import kotlinx.coroutines.launch

@Composable
internal fun StaffManagementPanel(api: NexaApi, token: String) {
    var members by remember { mutableStateOf<List<StaffMember>>(emptyList()) }
    var loading by remember { mutableStateOf(true) }
    var working by remember { mutableStateOf(false) }
    var email by remember { mutableStateOf("") }
    var role by remember { mutableStateOf("cashier") }
    var invitationToken by remember { mutableStateOf<String?>(null) }
    var activationCode by remember { mutableStateOf<DeviceActivationCode?>(null) }
    var message by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()
    val context = LocalContext.current
    var activationWorkingId by remember { mutableStateOf<String?>(null) }

    LaunchedEffect(token) {
        try { members = api.staff(token) }
        catch (e: Exception) { message = e.message ?: "Could not load staff." }
        finally { loading = false }
    }

    Spacer(Modifier.height(26.dp))
    Text("Team access", color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 18.sp)
    Text("Invite and manage organization staff.", color = Color(0xFF718096), fontSize = 11.sp)
    Spacer(Modifier.height(12.dp))
    Card(Modifier.fillMaxWidth(), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(14.dp)) {
            Text("Invite a team member", color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 14.sp)
            Spacer(Modifier.height(8.dp))
            OutlinedTextField(email, { email = it; message = null }, label = { Text("Staff email") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(8.dp))
            Text("Role", color = Color(0xFF718096), fontSize = 11.sp)
            Row(horizontalArrangement = Arrangement.spacedBy(6.dp), modifier = Modifier.fillMaxWidth()) {
                listOf("cashier", "accountant", "auditor").forEach { option ->
                    FilterChip(selected = role == option, onClick = { role = option }, label = { Text(option.replaceFirstChar { it.uppercase() }) })
                }
            }
            Button(
                onClick = {
                    working = true
                    message = null
                    invitationToken = null
                    scope.launch {
                        try {
                            val invitation = api.inviteStaff(token, email, role)
                            invitationToken = invitation.token
                            message = "Invitation created. It expires at ${invitation.expiresAt}. Share the token securely; it can be used once."
                            members = api.staff(token)
                            email = ""
                        } catch (e: Exception) { message = e.message ?: "Could not create invitation." }
                        finally { working = false }
                    }
                },
                enabled = !working && email.contains("@"),
                modifier = Modifier.fillMaxWidth()
            ) {
                if (working) CircularProgressIndicator(Modifier.size(18.dp), color = Color.White, strokeWidth = 2.dp)
                else Text("Create invitation")
            }
            if (invitationToken != null) {
                Spacer(Modifier.height(10.dp))
                Text("One-time invitation token", color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 12.sp)
                Surface(color = Color(0xFFF2F6FA), shape = MaterialTheme.shapes.small, modifier = Modifier.fillMaxWidth()) {
                    Text(invitationToken!!, modifier = Modifier.padding(10.dp), color = Color(0xFF173B63), fontSize = 12.sp)
                }
                OutlinedButton(
                    onClick = {
                        val clipboard = context.getSystemService(Context.CLIPBOARD_SERVICE) as ClipboardManager
                        clipboard.setPrimaryClip(ClipData.newPlainText("NEXAPAY invitation token", invitationToken))
                        message = "Invitation token copied to clipboard."
                    },
                    modifier = Modifier.fillMaxWidth()
                ) { Text("Copy invitation token") }
            }
        }
    }

    Spacer(Modifier.height(16.dp))
    Row(verticalAlignment = Alignment.CenterVertically) {
        Text("Organization members", color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 14.sp, modifier = Modifier.weight(1f))
        TextButton(onClick = {
            scope.launch {
                loading = true
                try { members = api.staff(token); message = null }
                catch (e: Exception) { message = e.message ?: "Could not refresh staff." }
                finally { loading = false }
            }
        }) { Text("Refresh") }
    }
    if (loading) {
        LinearProgressIndicator(Modifier.fillMaxWidth())
    } else if (members.isEmpty()) {
        Text("No team members found.", color = Color(0xFF718096), fontSize = 12.sp)
    } else {
        members.forEach { member ->
            Card(Modifier.fillMaxWidth().padding(vertical = 4.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
                Row(Modifier.fillMaxWidth().padding(12.dp), verticalAlignment = Alignment.CenterVertically) {
                    Column(Modifier.weight(1f)) {
                        Text(member.name, color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 13.sp)
                        Text(member.email, color = Color(0xFF718096), fontSize = 10.sp)
                        Text("${member.role.uppercase()} • ${member.status.uppercase()}", color = Color(0xFF718096), fontSize = 10.sp)
                    }
                    if (member.status == "active") {
                        TextButton(
                            enabled = !working,
                            onClick = {
                                activationWorkingId = member.id
                                working = true
                                message = null
                                scope.launch {
                                    try {
                                        activationCode = api.issueDeviceActivationCode(
                                            token,
                                            member.id,
                                            "NEXAPAY Android - ${member.name}".take(100)
                                        )
                                        message = "One-time activation code created for ${member.name}."
                                    } catch (e: Exception) {
                                        message = e.message ?: "Could not create device activation code."
                                    } finally {
                                        working = false
                                        activationWorkingId = null
                                    }
                                }
                            }
                        ) { Text("Activate device", fontSize = 10.sp) }
                    }
                    if (member.role != "owner") {
                        TextButton(
                            onClick = {
                                working = true
                                scope.launch {
                                    try {
                                        api.updateStaffStatus(token, member.id, if (member.status == "active") "suspended" else "active")
                                        members = api.staff(token)
                                        message = "Staff access updated."
                                    } catch (e: Exception) { message = e.message ?: "Could not update staff access." }
                                    finally { working = false }
                                }
                            },
                            enabled = !working
                        ) { Text(if (member.status == "active") "Suspend" else "Reactivate") }
                    }
                }
            }
        }
    }
    if (activationCode != null) {
        val code = activationCode!!
        AlertDialog(
            onDismissRequest = { activationCode = null },
            title = { Text("Device activation code") },
            text = {
                Column(verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text("For ${code.memberName} · ${code.memberEmail}", fontSize = 12.sp)
                    Surface(color = Color(0xFFF2F6FA), shape = MaterialTheme.shapes.small) {
                        Text(code.code, modifier = Modifier.padding(12.dp), color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                    }
                    Text("Expires: ${code.expiresAt}", fontSize = 11.sp, color = Color(0xFF718096))
                    Text("Share privately. This code can be used once and expires after 10 minutes.", fontSize = 11.sp, color = Color(0xFF718096))
                }
            },
            confirmButton = {
                TextButton(onClick = {
                    val clipboard = context.getSystemService(Context.CLIPBOARD_SERVICE) as ClipboardManager
                    clipboard.setPrimaryClip(ClipData.newPlainText("NEXAPAY device activation code", code.code))
                    activationCode = null
                    message = "Activation code copied. Share it privately before it expires."
                }) { Text("Copy code") }
            },
            dismissButton = { TextButton(onClick = { activationCode = null }) { Text("Close") } }
        )
    }

    if (message != null) {
        Spacer(Modifier.height(8.dp))
        Text(message!!, color = if (message!!.contains("created") || message!!.contains("copied") || message!!.contains("updated")) Color(0xFF17633D) else MaterialTheme.colorScheme.error, fontSize = 11.sp)
    }
}
