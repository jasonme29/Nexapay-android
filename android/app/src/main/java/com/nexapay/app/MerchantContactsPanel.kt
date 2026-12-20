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
internal fun MerchantContactsPanel(api: NexaApi, token: String, role: String) {
    var contacts by remember { mutableStateOf<List<MerchantContact>>(emptyList()) }
    var type by remember { mutableStateOf("customer") }
    var name by remember { mutableStateOf("") }
    var email by remember { mutableStateOf("") }
    var phone by remember { mutableStateOf("") }
    var city by remember { mutableStateOf("") }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    var notice by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()
    val canWrite = role in listOf("owner", "accountant")

    fun refresh() {
        scope.launch {
            busy = true
            error = null
            try { contacts = api.merchantContacts(token, type) }
            catch (e: Exception) { error = e.message ?: "Unable to load contacts." }
            finally { busy = false }
        }
    }
    LaunchedEffect(api, token, type) { refresh() }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Text("MERCHANTOS · CUSTOMERS & SUPPLIERS", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                TextButton(onClick = { refresh() }, enabled = !busy) { Text("Refresh") }
            }
            Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                FilterChip(selected = type == "customer", onClick = { type = "customer" }, label = { Text("Customers") })
                FilterChip(selected = type == "supplier", onClick = { type = "supplier" }, label = { Text("Suppliers") })
            }
            if (canWrite) {
                Text("Add ${type}", fontWeight = FontWeight.SemiBold)
                OutlinedTextField(name, { name = it }, label = { Text("Name *") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                OutlinedTextField(email, { email = it }, label = { Text("Email") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                OutlinedTextField(phone, { phone = it }, label = { Text("Phone") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                OutlinedTextField(city, { city = it }, label = { Text("City") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(8.dp))
                Button(enabled = !busy && name.isNotBlank(), modifier = Modifier.fillMaxWidth(), onClick = {
                    scope.launch {
                        busy = true; error = null; notice = null
                        try {
                            api.createMerchantContact(token, type, name, email, phone, city)
                            name = ""; email = ""; phone = ""; city = ""
                            notice = "${type.replaceFirstChar { it.uppercase() }} saved."
                            contacts = api.merchantContacts(token, type)
                        } catch (e: Exception) { error = e.message ?: "Unable to save contact." }
                        finally { busy = false }
                    }
                }) { Text("Save ${type}") }
            }
            notice?.let { Text(it, color = Color(0xFF17633D), style = MaterialTheme.typography.bodySmall) }
            error?.let { Text(it, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall) }
            Spacer(Modifier.height(12.dp))
            if (contacts.isEmpty() && !busy) Text("No active ${type}s recorded.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            contacts.forEach { contact ->
                HorizontalDivider(color = Color(0xFFE5EAF0))
                Row(Modifier.fillMaxWidth().padding(vertical = 10.dp), horizontalArrangement = Arrangement.SpaceBetween) {
                    Column(Modifier.weight(1f)) {
                        Text(contact.name, fontWeight = FontWeight.SemiBold)
                        Text(listOfNotNull(contact.email, contact.phone, contact.city).joinToString(" · "), color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    }
                    if (canWrite) TextButton(enabled = !busy, onClick = {
                        scope.launch {
                            busy = true; error = null
                            try {
                                api.deactivateMerchantContact(token, contact.id)
                                contacts = api.merchantContacts(token, type)
                                notice = "Contact deactivated."
                            } catch (e: Exception) { error = e.message ?: "Unable to deactivate contact." }
                            finally { busy = false }
                        }
                    }) { Text("Archive") }
                }
            }
            Text("Customer and supplier records are organization-scoped and audit logged.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
