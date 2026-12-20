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
import kotlinx.coroutines.launch

@Composable
internal fun PaymentProviderPanel(
    api: NexaApi,
    token: String,
    profile: AccountProfile,
    onOpenCheckout: (String) -> Unit
) {
    var providers by remember { mutableStateOf<List<ProviderStatus>>(emptyList()) }
    var payments by remember { mutableStateOf<List<PaymentHistoryItem>>(emptyList()) }
    var historyLoading by remember { mutableStateOf(false) }
    var loading by remember { mutableStateOf(true) }
    var amount by remember { mutableStateOf("10.00") }
    var firstName by remember { mutableStateOf(profile.name.substringBefore(" ").ifBlank { profile.name }) }
    var lastName by remember { mutableStateOf(profile.name.substringAfter(" ", "").ifBlank { "Customer" }) }
    var email by remember { mutableStateOf(profile.email) }
    var busy by remember { mutableStateOf(false) }
    var message by remember { mutableStateOf<String?>(null) }
    var lastPaymentId by remember { mutableStateOf<String?>(null) }
    var lastPaymentStatus by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()
    val chapaReady = providers.firstOrNull { it.code == "chapa" }?.let { it.enabled && it.mode == "test" } == true

    LaunchedEffect(token) {
        try {
            providers = api.providers(token)
            payments = api.paymentHistory(token)
        } catch (e: Exception) {
            message = e.message ?: "Could not load payment provider status."
        } finally {
            loading = false
        }
    }

    Spacer(Modifier.height(24.dp))
    Text("Payment providers", color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 18.sp)
    Text("Connected services and credential status", color = Color(0xFF718096), fontSize = 11.sp)
    Spacer(Modifier.height(10.dp))
    if (loading) {
        LinearProgressIndicator(Modifier.fillMaxWidth())
    } else if (providers.isEmpty()) {
        Text("Provider status unavailable. Check the API connection.", color = Color(0xFF718096), fontSize = 12.sp)
    } else {
        providers.forEach { provider ->
            Row(Modifier.fillMaxWidth().padding(vertical = 7.dp), verticalAlignment = Alignment.CenterVertically) {
                Column(Modifier.weight(1f)) {
                    Text(provider.code.uppercase(), color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 13.sp)
                    Text(
                        if (provider.configured) provider.mode.uppercase() else "Credentials / partner access required",
                        color = Color(0xFF718096),
                        fontSize = 10.sp
                    )
                }
                Surface(
                    color = if (provider.enabled) Color(0xFFE8F5EE) else Color(0xFFFFF4DB),
                    shape = MaterialTheme.shapes.small
                ) {
                    Text(
                        if (provider.enabled) "READY" else "NOT CONNECTED",
                        color = if (provider.enabled) Color(0xFF17633D) else Color(0xFF805500),
                        fontSize = 9.sp,
                        modifier = Modifier.padding(horizontal = 8.dp, vertical = 5.dp)
                    )
                }
            }
            HorizontalDivider(color = Color(0xFFDCE3EA))
        }
    }

    Spacer(Modifier.height(20.dp))
    Text("Chapa hosted checkout • test mode", color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 16.sp)
    Text(
        "No real funds move in test mode. Checkout activates only after server credentials are configured.",
        color = Color(0xFF718096),
        fontSize = 11.sp
    )
    Spacer(Modifier.height(10.dp))
    OutlinedTextField(amount, { amount = it }, label = { Text("Amount (ETB)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
    Spacer(Modifier.height(8.dp))
    OutlinedTextField(firstName, { firstName = it }, label = { Text("Customer first name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
    Spacer(Modifier.height(8.dp))
    OutlinedTextField(lastName, { lastName = it }, label = { Text("Customer last name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
    Spacer(Modifier.height(8.dp))
    OutlinedTextField(email, { email = it }, label = { Text("Customer email") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
    if (message != null) {
        Spacer(Modifier.height(8.dp))
        Text(message!!, color = MaterialTheme.colorScheme.error, fontSize = 11.sp)
    }
    Spacer(Modifier.height(10.dp))
    if (lastPaymentId != null) {
        Spacer(Modifier.height(12.dp))
        Text("Payment status: " + (lastPaymentStatus ?: "unknown"), color = Color(0xFF173B63), fontSize = 12.sp, fontWeight = FontWeight.SemiBold)
        OutlinedButton(
            onClick = {
                scope.launch {
                    try {
                        val latest = api.paymentStatus(token, lastPaymentId!!)
                        lastPaymentStatus = latest.status
                        message = "Payment status refreshed."
                    } catch (e: Exception) {
                        message = e.message ?: "Unable to refresh payment status."
                    }
                }
            },
            modifier = Modifier.fillMaxWidth()
        ) { Text("Refresh payment status") }
    }
    Spacer(Modifier.height(18.dp))
    Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween, verticalAlignment = Alignment.CenterVertically) {
        Text("Payment history & records", color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold, fontSize = 15.sp)
        TextButton(onClick = {
            scope.launch {
                historyLoading = true
                try { payments = api.paymentHistory(token) }
                catch (e: Exception) { message = e.message ?: "Could not refresh payment history." }
                finally { historyLoading = false }
            }
        }, enabled = !historyLoading) { Text("Refresh") }
    }
    if (historyLoading) LinearProgressIndicator(Modifier.fillMaxWidth())
    if (payments.isEmpty() && !historyLoading) {
        Text("No payment records yet.", color = Color(0xFF718096), fontSize = 11.sp)
    }
    payments.forEach { payment ->
        Card(Modifier.fillMaxWidth().padding(vertical = 4.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
            Column(Modifier.padding(12.dp)) {
                Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                    Text(payment.reference, color = Color(0xFF173B63), fontWeight = FontWeight.SemiBold, fontSize = 11.sp, modifier = Modifier.weight(1f))
                    Text(payment.status.replace('_', ' ').uppercase(), color = if (payment.status == "provider_confirmed") Color(0xFF17633D) else Color(0xFF805500), fontSize = 9.sp)
                }
                Text(String.format(java.util.Locale.US, "%,.2f %s", payment.amountMinor / 100.0, payment.currency), color = Color(0xFF17212F), fontWeight = FontWeight.Bold, fontSize = 14.sp)
                Text("Created: ${payment.createdAt}", color = Color(0xFF718096), fontSize = 10.sp)
                Text("Reference: ${payment.reference}", color = Color(0xFF718096), fontSize = 10.sp)
            }
        }
    }
    Text("These are payment-intent records. A provider-confirmed status is not a settlement certificate or tax invoice.", color = Color(0xFF718096), fontSize = 10.sp)

    Button(
        onClick = {
            val minor = try { amount.toBigDecimal().movePointRight(2).longValueExact() } catch (_: Exception) { null }
            if (minor == null || minor < 100L) {
                message = "Enter a valid amount of at least ETB 1.00."
            } else {
                busy = true
                message = null
                scope.launch {
                    try {
                        val checkout = api.createCheckout(token, minor, firstName, lastName, email)
                        lastPaymentId = checkout.id
                        lastPaymentStatus = checkout.status
                        if (checkout.checkoutUrl != null) onOpenCheckout(checkout.checkoutUrl)
                        else message = "Checkout created (${checkout.status}); waiting for provider checkout URL."
                    } catch (e: Exception) {
                        message = e.message ?: "Checkout could not be started."
                    } finally {
                        busy = false
                    }
                }
            }
        },
        enabled = chapaReady && !busy && firstName.isNotBlank() && lastName.isNotBlank() && email.contains("@"),
        modifier = Modifier.fillMaxWidth()
    ) {
        if (busy) CircularProgressIndicator(Modifier.size(18.dp), color = Color.White, strokeWidth = 2.dp)
        else Text(if (chapaReady) "Continue to secure checkout" else "Waiting for Chapa test credentials")
    }
}
