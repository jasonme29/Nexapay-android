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
import java.util.Locale
import kotlin.math.roundToLong

@Composable
internal fun MerchantInventoryPanel(api: NexaApi, token: String, role: String) {
    var products by remember { mutableStateOf<List<MerchantProduct>>(emptyList()) }
    var sku by remember { mutableStateOf("") }
    var name by remember { mutableStateOf("") }
    var price by remember { mutableStateOf("") }
    var opening by remember { mutableStateOf("0") }
    val movementInputs = remember { mutableStateMapOf<String, String>() }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    var notice by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()
    val formatter = remember { NumberFormat.getNumberInstance(Locale.US).apply { minimumFractionDigits = 2; maximumFractionDigits = 2 } }
    val canWrite = role in listOf("owner", "accountant", "cashier")

    fun refresh() {
        scope.launch {
            busy = true
            try { products = api.merchantProducts(token) }
            catch (e: Exception) { error = e.message ?: "Unable to load inventory." }
            finally { busy = false }
        }
    }
    LaunchedEffect(api, token) { refresh() }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Text("MERCHANTOS · INVENTORY", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                TextButton(onClick = { refresh() }, enabled = !busy) { Text("Refresh") }
            }
            Text("Product catalog and auditable stock movements.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            if (canWrite) {
                Spacer(Modifier.height(12.dp))
                Text("Add product", fontWeight = FontWeight.SemiBold)
                OutlinedTextField(sku, { sku = it }, label = { Text("SKU") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(6.dp))
                OutlinedTextField(name, { name = it }, label = { Text("Product name") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(6.dp))
                OutlinedTextField(price, { price = it }, label = { Text("Unit price (ETB)") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(6.dp))
                OutlinedTextField(opening, { opening = it }, label = { Text("Opening quantity") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                Spacer(Modifier.height(8.dp))
                Button(
                    enabled = !busy && sku.isNotBlank() && name.isNotBlank() && (price.toDoubleOrNull() ?: -1.0) >= 0 && (opening.toLongOrNull() ?: -1L) >= 0,
                    onClick = {
                        scope.launch {
                            busy = true; error = null; notice = null
                            try {
                                val p = price.toDoubleOrNull() ?: throw IllegalArgumentException("Enter a valid price.")
                                val q = opening.toLongOrNull() ?: throw IllegalArgumentException("Enter a valid opening quantity.")
                                api.createMerchantProduct(token, sku, name, (p * 100).roundToLong(), q)
                                sku = ""; name = ""; price = ""; opening = "0"
                                notice = "Product created."
                                products = api.merchantProducts(token)
                            } catch (e: Exception) { error = e.message ?: "Unable to create product." }
                            finally { busy = false }
                        }
                    },
                    modifier = Modifier.fillMaxWidth()
                ) { Text("Save product") }
            }
            if (notice != null) Text(notice!!, color = Color(0xFF17633D), style = MaterialTheme.typography.bodySmall)
            if (error != null) Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            Spacer(Modifier.height(14.dp))
            Text("Products", fontWeight = FontWeight.SemiBold)
            if (products.isEmpty()) Text("No products yet.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            products.forEach { product ->
                HorizontalDivider(color = Color(0xFFE5EAF0))
                Column(Modifier.padding(vertical = 10.dp)) {
                    Text(product.name, fontWeight = FontWeight.SemiBold)
                    Text("SKU ${product.sku} · ${formatter.format(product.unitPriceMinor / 100.0)} ${product.currency}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                    Text("Stock: ${product.quantity} · ${product.stockStatus.replace('_', ' ')}", color = if (product.stockStatus == "low_stock") Color(0xFF9A6500) else Color(0xFF17633D), style = MaterialTheme.typography.bodySmall)
                    if (canWrite) {
                        OutlinedTextField(
                            value = movementInputs[product.id].orEmpty(),
                            onValueChange = { movementInputs[product.id] = it },
                            label = { Text("Quantity") }, modifier = Modifier.fillMaxWidth(), singleLine = true
                        )
                        Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                            OutlinedButton(
                                enabled = !busy && (movementInputs[product.id]?.toLongOrNull() ?: 0L) > 0,
                                onClick = {
                                    scope.launch {
                                        busy = true; error = null
                                        try {
                                            val qty = movementInputs[product.id]?.toLongOrNull() ?: 0L
                                            api.moveMerchantStock(token, product.id, "receive", qty)
                                            movementInputs[product.id] = ""
                                            products = api.merchantProducts(token)
                                            notice = "Stock received."
                                        } catch (e: Exception) { error = e.message ?: "Unable to receive stock." }
                                        finally { busy = false }
                                    }
                                },
                                modifier = Modifier.weight(1f)
                            ) { Text("Receive") }
                            Button(
                                enabled = !busy && (movementInputs[product.id]?.toLongOrNull() ?: 0L) > 0,
                                onClick = {
                                    scope.launch {
                                        busy = true; error = null
                                        try {
                                            val qty = movementInputs[product.id]?.toLongOrNull() ?: 0L
                                            api.moveMerchantStock(token, product.id, "sale", qty)
                                            movementInputs[product.id] = ""
                                            products = api.merchantProducts(token)
                                            notice = "Sale stock movement recorded."
                                        } catch (e: Exception) { error = e.message ?: "Unable to record sale movement." }
                                        finally { busy = false }
                                    }
                                },
                                modifier = Modifier.weight(1f)
                            ) { Text("Record sale") }
                        }
                    }
                }
            }
            Text("Inventory movements are internal records only. Recording a sale here does not charge a customer or confirm a payment.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
