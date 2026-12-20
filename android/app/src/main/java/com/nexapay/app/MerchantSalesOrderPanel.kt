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
import java.util.Locale

@OptIn(ExperimentalMaterial3Api::class)
@Composable
internal fun MerchantSalesOrderPanel(
    api: NexaApi,
    token: String,
    profile: AccountProfile,
    onOpenCheckout: (String) -> Unit
) {
    var products by remember { mutableStateOf<List<MerchantProduct>>(emptyList()) }
    var orders by remember { mutableStateOf<List<MerchantSalesOrder>>(emptyList()) }
    var providers by remember { mutableStateOf<List<ProviderStatus>>(emptyList()) }
    var customerName by remember { mutableStateOf("") }
    var customerEmail by remember { mutableStateOf("") }
    var selectedProductId by remember { mutableStateOf("") }
    var quantity by remember { mutableStateOf("1") }
    var expanded by remember { mutableStateOf(false) }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    var notice by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()
    val canWrite = profile.role in listOf("owner", "accountant", "cashier")
    val chapaReady = providers.firstOrNull { it.code == "chapa" }?.let { it.enabled && it.mode == "test" } == true

    fun refresh() {
        scope.launch {
            busy = true
            error = null
            try {
                products = api.merchantProducts(token)
                orders = api.merchantSalesOrders(token)
                providers = api.providers(token)
                if (products.none { it.id == selectedProductId }) selectedProductId = products.firstOrNull()?.id.orEmpty()
            } catch (e: Exception) { error = e.message ?: "Unable to load merchant orders." }
            finally { busy = false }
        }
    }
    LaunchedEffect(api, token) { refresh() }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Text("SALES ORDERS", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                TextButton(onClick = { refresh() }, enabled = !busy) { Text("Refresh") }
            }
            Text("Orders reserve stock only after confirmation. Payment is recorded only after verified provider confirmation.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            if (canWrite) {
                Spacer(Modifier.height(10.dp))
                Text("Create sales order", fontWeight = FontWeight.SemiBold)
                OutlinedTextField(customerName, { customerName = it }, label = { Text("Customer name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(6.dp))
                OutlinedTextField(customerEmail, { customerEmail = it }, label = { Text("Customer email (required for online checkout)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(6.dp))
                ExposedDropdownMenuBox(expanded = expanded, onExpandedChange = { expanded = !expanded }) {
                    OutlinedTextField(
                        value = products.firstOrNull { it.id == selectedProductId }?.let { "${it.sku} · ${it.name}" } ?: "No product selected",
                        onValueChange = {}, readOnly = true, label = { Text("Product") },
                        modifier = Modifier.fillMaxWidth().menuAnchor()
                    )
                    ExposedDropdownMenu(expanded = expanded, onDismissRequest = { expanded = false }) {
                        products.forEach { product ->
                            DropdownMenuItem(text = { Text("${product.sku} · ${product.name} (${product.quantity} in stock)") },
                                onClick = { selectedProductId = product.id; expanded = false })
                        }
                    }
                }
                Spacer(Modifier.height(6.dp))
                OutlinedTextField(quantity, { quantity = it }, label = { Text("Quantity") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Button(enabled = !busy && customerName.isNotBlank() && selectedProductId.isNotBlank() && (quantity.toLongOrNull() ?: 0L) > 0,
                    onClick = {
                        scope.launch {
                            busy = true; error = null; notice = null
                            try {
                                api.createMerchantSalesOrder(token, customerName, customerEmail, selectedProductId, quantity.toLong())
                                customerName = ""; customerEmail = ""; quantity = "1"
                                notice = "Sales order draft created."
                                refresh()
                            } catch (e: Exception) { error = e.message ?: "Unable to create order." }
                            finally { busy = false }
                        }
                    }, modifier = Modifier.fillMaxWidth()) { Text("Create draft order") }
            }
            Spacer(Modifier.height(14.dp))
            Text("Recent orders", fontWeight = FontWeight.SemiBold)
            if (orders.isEmpty() && !busy) Text("No sales orders yet.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            orders.forEach { order ->
                HorizontalDivider(color = Color(0xFFE5EAF0))
                Column(Modifier.padding(vertical = 10.dp)) {
                    Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                        Text(order.number, color = Color(0xFF173B63), fontWeight = FontWeight.SemiBold)
                        Text(order.status.replace('_', ' ').uppercase(), color = when (order.status) {
                            "payment_confirmed" -> Color(0xFF17633D)
                            "cancelled" -> Color(0xFF718096)
                            else -> Color(0xFF805500)
                        }, style = MaterialTheme.typography.labelSmall, fontWeight = FontWeight.Bold)
                    }
                    Text(order.customerName, fontWeight = FontWeight.Medium)
                    Text(order.items.joinToString(" · "), color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    Text(String.format(Locale.US, "%,.2f %s", order.totalMinor / 100.0, order.currency), color = Color(0xFF17212F), fontWeight = FontWeight.Bold)
                    if (canWrite && order.status == "draft") {
                        Button(enabled = !busy, onClick = {
                            scope.launch {
                                busy = true
                                try { api.confirmMerchantSalesOrder(token, order.id); notice = "Stock reserved. Payment is pending."; refresh() }
                                catch (e: Exception) { error = e.message ?: "Unable to confirm order." }
                                finally { busy = false }
                            }
                        }) { Text("Confirm & reserve stock") }
                    }
                    if (canWrite && order.status == "confirmed_unpaid") {
                        if (chapaReady && !order.customerEmail.isNullOrBlank()) {
                            Button(enabled = !busy, onClick = {
                                scope.launch {
                                    busy = true; error = null
                                    try {
                                        val first = order.customerName.substringBefore(" ").ifBlank { "Customer" }
                                        val last = order.customerName.substringAfter(" ", "").ifBlank { "Customer" }
                                        val checkout = api.createOrderCheckout(token, order.id, order.totalMinor, order.currency, first, last, order.customerEmail!!)
                                        if (checkout.checkoutUrl != null) onOpenCheckout(checkout.checkoutUrl)
                                        else error = "Checkout created but the provider did not return a checkout URL."
                                    } catch (e: Exception) { error = e.message ?: "Checkout could not be started." }
                                    finally { busy = false; refresh() }
                                }
                            }) { Text("Pay with Chapa test checkout") }
                        } else {
                            Text("Online payment unavailable: configure Chapa test credentials and a customer email.", color = Color(0xFF805500), style = MaterialTheme.typography.bodySmall)
                        }
                    }
                    if (canWrite && order.status in listOf("draft", "confirmed_unpaid")) {
                        TextButton(onClick = {
                            scope.launch {
                                busy = true
                                try { api.cancelMerchantSalesOrder(token, order.id); notice = "Order cancelled."; refresh() }
                                catch (e: Exception) { error = e.message ?: "Unable to cancel order." }
                                finally { busy = false }
                            }
                        }) { Text("Cancel order", color = MaterialTheme.colorScheme.error) }
                    }
                    if (order.status == "payment_confirmed") {
                        Text("Provider confirmed the payment. Settlement and ledger reconciliation remain separate.", color = Color(0xFF17633D), style = MaterialTheme.typography.bodySmall)
                    }
                }
            }
            if (notice != null) Text(notice!!, color = Color(0xFF17633D), style = MaterialTheme.typography.bodySmall)
            if (error != null) Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            Text("This sales-order flow has no tax calculation, PDF invoice, refunds, returns or settlement reconciliation yet. A provider-confirmed payment is not proof of bank settlement.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
