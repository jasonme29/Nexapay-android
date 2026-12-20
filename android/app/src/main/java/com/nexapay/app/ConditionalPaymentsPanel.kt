package com.nexapay.app

import androidx.compose.foundation.layout.*
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.foundation.text.selection.SelectionContainer
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import kotlinx.coroutines.launch
import java.math.BigDecimal
import java.util.Locale

@Composable
internal fun ConditionalPaymentsPanel(api: NexaApi, token: String, profile: AccountProfile) {
    var agreements by remember { mutableStateOf<List<ConditionalAgreement>>(emptyList()) }
    var sellerEmail by remember { mutableStateOf("") }
    var title by remember { mutableStateOf("") }
    var description by remember { mutableStateOf("") }
    var amount by remember { mutableStateOf("") }
    var termsText by remember { mutableStateOf("Seller delivers the agreed goods or service.\nBuyer inspects the delivery before confirming completion.") }
    var invitationToken by remember { mutableStateOf("") }
    var createdToken by remember { mutableStateOf<String?>(null) }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    var notice by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()

    fun refresh() {
        scope.launch {
            busy = true
            error = null
            try { agreements = api.conditionalAgreements(token) }
            catch (e: Exception) { error = e.message ?: "Unable to load agreements." }
            finally { busy = false }
        }
    }
    LaunchedEffect(api, token) { refresh() }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Text("CONDITIONAL PAYMENT AGREEMENTS", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                TextButton(onClick = { refresh() }, enabled = !busy) { Text("Refresh") }
            }
            Surface(color = Color(0xFFFFF4D6), shape = RoundedCornerShape(10.dp), modifier = Modifier.fillMaxWidth()) {
                Text("AGREEMENT RECORDS ONLY — NEXAPAY does not hold, safeguard, release or refund funds. An authorized escrow/payment partner is not connected.", color = Color(0xFF76520A), style = MaterialTheme.typography.bodySmall, modifier = Modifier.padding(10.dp))
            }
            Spacer(Modifier.height(12.dp))
            Text("Create agreement draft", fontWeight = FontWeight.SemiBold)
            OutlinedTextField(sellerEmail, { sellerEmail = it }, label = { Text("Seller account email") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(6.dp))
            OutlinedTextField(title, { title = it }, label = { Text("Transaction title") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(6.dp))
            OutlinedTextField(description, { description = it }, label = { Text("Description (optional)") }, modifier = Modifier.fillMaxWidth())
            Spacer(Modifier.height(6.dp))
            OutlinedTextField(amount, { amount = it }, label = { Text("Amount (ETB)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(6.dp))
            OutlinedTextField(termsText, { termsText = it }, label = { Text("Terms (one per line)") }, modifier = Modifier.fillMaxWidth(), minLines = 3)
            Spacer(Modifier.height(8.dp))
            Button(enabled = !busy && sellerEmail.contains("@") && title.isNotBlank() && (amount.toBigDecimalOrNull() ?: BigDecimal.ZERO) > BigDecimal.ZERO,
                onClick = {
                    scope.launch {
                        busy = true; error = null; notice = null; createdToken = null
                        try {
                            val minor = BigDecimal(amount).movePointRight(2).longValueExact()
                            val terms = termsText.lines().map { it.trim() }.filter { it.length >= 3 }
                            val created = api.createConditionalAgreement(token, sellerEmail, title, description, minor, "ETB", terms)
                            createdToken = created.second
                            notice = "Agreement draft created. Share the one-time seller token securely."
                            sellerEmail = ""; title = ""; description = ""; amount = ""
                            refresh()
                        } catch (e: Exception) { error = e.message ?: "Unable to create agreement." }
                        finally { busy = false }
                    }
                }, modifier = Modifier.fillMaxWidth()) { Text(if (busy) "Please wait…" else "Create agreement") }

            if (createdToken != null) {
                Surface(color = Color(0xFFEAF0F8), shape = RoundedCornerShape(10.dp), modifier = Modifier.fillMaxWidth()) {
                    Column(Modifier.padding(10.dp)) {
                        Text("Seller invitation token · expires in 7 days", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                        SelectionContainer { Text(createdToken!!, color = Color(0xFF173B63), style = MaterialTheme.typography.bodySmall) }
                    }
                }
            }

            Spacer(Modifier.height(14.dp))
            Text("Accept seller invitation", fontWeight = FontWeight.SemiBold)
            OutlinedTextField(invitationToken, { invitationToken = it.trim() }, label = { Text("64-character invitation token") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Button(enabled = !busy && invitationToken.length == 64, onClick = {
                scope.launch {
                    busy = true; error = null; notice = null
                    try {
                        api.acceptConditionalAgreement(token, invitationToken)
                        invitationToken = ""; notice = "Terms accepted. Funds are still not held or protected."
                        refresh()
                    } catch (e: Exception) { error = e.message ?: "Invitation could not be accepted." }
                    finally { busy = false }
                }
            }, modifier = Modifier.fillMaxWidth()) { Text("Accept terms") }

            Spacer(Modifier.height(16.dp))
            Text("Your agreements", fontWeight = FontWeight.SemiBold)
            if (agreements.isEmpty() && !busy) Text("No conditional payment agreements yet.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            agreements.forEach { agreement ->
                HorizontalDivider(color = Color(0xFFE5EAF0))
                Column(Modifier.padding(vertical = 10.dp)) {
                    Text(agreement.title, color = Color(0xFF173B63), fontWeight = FontWeight.SemiBold)
                    Text("${String.format(Locale.US, "%,.2f", agreement.amountMinor / 100.0)} ${agreement.currency} · ${agreement.status.replace('_', ' ')}", fontWeight = FontWeight.Medium)
                    Text("Seller: ${agreement.sellerEmail}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    Text("Partner funding: ${agreement.partnerFundingStatus.replace('_', ' ')}", color = Color(0xFF805500), style = MaterialTheme.typography.bodySmall)
                    agreement.terms.forEach { term -> Text("• $term", color = Color(0xFF526174), style = MaterialTheme.typography.bodySmall) }
                    if (profile.email != agreement.sellerEmail && agreement.status in listOf("awaiting_seller_acceptance", "awaiting_authorized_partner")) {
                        TextButton(onClick = {
                            scope.launch {
                                busy = true
                                try { api.cancelConditionalAgreement(token, agreement.id); notice = "Agreement cancelled."; refresh() }
                                catch (e: Exception) { error = e.message ?: "Unable to cancel agreement." }
                                finally { busy = false }
                            }
                        }) { Text("Cancel draft", color = MaterialTheme.colorScheme.error) }
                    }
                }
            }
            if (notice != null) Text(notice!!, color = Color(0xFF17633D), style = MaterialTheme.typography.bodySmall)
            if (error != null) Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            Text("Completion confirmation, disputes, refunds and release remain unavailable until an authorized partner, approved legal structure and verified provider events are integrated. Agreement acceptance alone is not escrow.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
