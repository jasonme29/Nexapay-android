package com.nexapay.app

import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.material3.Button
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.runtime.setValue
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import kotlinx.coroutines.launch
import java.text.NumberFormat
import java.util.Locale

@Composable
internal fun MerchantDashboardPanel(api: NexaApi, token: String) {
    var data by remember { mutableStateOf<MerchantDashboard?>(null) }
    var loading by remember { mutableStateOf(true) }
    var error by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()

    fun refresh() {
        scope.launch {
            loading = true
            error = null
            try { data = api.merchantDashboard(token) }
            catch (e: Exception) { error = e.message ?: "Unable to load live business metrics." }
            finally { loading = false }
        }
    }

    LaunchedEffect(token) { refresh() }

    Column(verticalArrangement = Arrangement.spacedBy(12.dp)) {
        Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
            Column {
                Text("Business overview", fontSize = 18.sp, fontWeight = FontWeight.Bold, color = Color(0xFF17212F))
                Text("Live records from your organization", fontSize = 11.sp, color = Color(0xFF718096))
            }
            Button(onClick = ::refresh, enabled = !loading) { Text("Refresh") }
        }
        if (loading && data == null) {
            Card(Modifier.fillMaxWidth()) { CircularProgressIndicator(Modifier.padding(20.dp)) }
        }
        error?.let {
            Card(Modifier.fillMaxWidth(), colors = CardDefaults.cardColors(containerColor = Color(0xFFFFF0EF))) {
                Column(Modifier.padding(14.dp)) {
                    Text("Dashboard unavailable", fontWeight = FontWeight.SemiBold, color = MaterialTheme.colorScheme.error)
                    Text(it, fontSize = 12.sp, color = Color(0xFF17212F))
                    Spacer(Modifier.height(8.dp))
                    Button(onClick = ::refresh) { Text("Retry") }
                }
            }
        }
        data?.let { d ->
            Row(horizontalArrangement = Arrangement.spacedBy(8.dp), modifier = Modifier.fillMaxWidth()) {
                MetricCard("Orders today", d.ordersToday.toString(), Modifier.weight(1f))
                MetricCard("All orders", d.ordersTotal.toString(), Modifier.weight(1f))
            }
            Row(horizontalArrangement = Arrangement.spacedBy(8.dp), modifier = Modifier.fillMaxWidth()) {
                MetricCard("Draft", d.draftOrders.toString(), Modifier.weight(1f))
                MetricCard("Awaiting payment", d.awaitingPayment.toString(), Modifier.weight(1f))
            }
            Row(horizontalArrangement = Arrangement.spacedBy(8.dp), modifier = Modifier.fillMaxWidth()) {
                MetricCard("Products", d.activeProducts.toString(), Modifier.weight(1f))
                MetricCard("Low stock", d.lowStock.toString(), Modifier.weight(1f))
                MetricCard("Out of stock", d.outOfStock.toString(), Modifier.weight(1f))
            }
            Row(horizontalArrangement = Arrangement.spacedBy(8.dp), modifier = Modifier.fillMaxWidth()) {
                MetricCard("Customers", d.customers.toString(), Modifier.weight(1f))
                MetricCard("Suppliers", d.suppliers.toString(), Modifier.weight(1f))
            }
            Text("Recent orders", fontWeight = FontWeight.SemiBold, fontSize = 15.sp, color = Color(0xFF17212F))
            if (d.recentOrders.isEmpty()) {
                Text("No sales orders have been recorded yet.", color = Color(0xFF718096), fontSize = 12.sp)
            } else {
                d.recentOrders.forEach { order ->
                    Card(Modifier.fillMaxWidth()) {
                        Column(Modifier.padding(12.dp)) {
                            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                                Text(order.number, fontWeight = FontWeight.SemiBold, fontSize = 13.sp)
                                Text(order.status.replace('_', ' '), color = Color(0xFF147D82), fontSize = 11.sp)
                            }
                            Text(order.customer, fontSize = 12.sp, color = Color(0xFF718096))
                            Text("${order.currency} ${formatMinor(order.totalMinor)}", fontWeight = FontWeight.Medium, fontSize = 13.sp)
                        }
                    }
                }
            }
            Text("Updated: ${d.asOf}", color = Color(0xFF718096), fontSize = 10.sp)
        }
    }
}

@Composable
private fun MetricCard(label: String, value: String, modifier: Modifier = Modifier) {
    Card(modifier) {
        Column(Modifier.padding(12.dp)) {
            Text(value, fontWeight = FontWeight.Bold, fontSize = 22.sp, color = Color(0xFF173B63))
            Text(label, fontSize = 10.sp, color = Color(0xFF718096))
        }
    }
}

private fun formatMinor(value: Long): String = NumberFormat.getNumberInstance(Locale.US).format(value / 100.0)
