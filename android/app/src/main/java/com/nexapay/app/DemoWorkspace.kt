package com.nexapay.app

import androidx.compose.foundation.layout.*
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp

private val DemoNavy = Color(0xFF173B63)
private val DemoTeal = Color(0xFF147D82)
private val DemoInk = Color(0xFF17212F)
private val DemoMuted = Color(0xFF718096)

private data class SampleTransaction(val name: String, val detail: String, val amount: String, val incoming: Boolean)

@Composable
internal fun DemoWorkspacePanel(profile: AccountProfile) {
    var tab by remember { mutableStateOf("Overview") }
    val items = listOf(
        SampleTransaction("Client payment", "Bole Trading · Today, 09:42", "+ ETB 24,500.00", true),
        SampleTransaction("Office rent", "Commercial Bank · Yesterday", "− ETB 12,000.00", false),
        SampleTransaction("Software subscription", "Online services · 18 Dec", "− ETB 2,450.00", false),
        SampleTransaction("Consulting income", "Abebe Consulting · 17 Dec", "+ ETB 8,750.00", true),
        SampleTransaction("Supplier payment", "Mekdes Supplies · 16 Dec", "− ETB 6,300.00", false)
    )
    Column(Modifier.fillMaxWidth()) {
        Text("Demo financial workspace", color = DemoInk, fontWeight = FontWeight.SemiBold, fontSize = 18.sp)
        Text("Fictional sample figures · no bank or provider connection", color = DemoMuted, fontSize = 11.sp)
        Spacer(Modifier.height(12.dp))
        Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.spacedBy(8.dp)) {
            MetricCard("Available balance", "ETB 184,250", Modifier.weight(1f))
            MetricCard("Income this month", "ETB 96,400", Modifier.weight(1f))
        }
        Spacer(Modifier.height(8.dp))
        Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.spacedBy(8.dp)) {
            MetricCard("Expenses this month", "ETB 42,780", Modifier.weight(1f))
            MetricCard("Pending items", "2", Modifier.weight(1f))
        }
        Spacer(Modifier.height(12.dp))
        Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceEvenly) {
            listOf("Overview", "Transactions", "Accounts", "Budgets").forEach {
                TextButton(onClick = { tab = it }, contentPadding = PaddingValues(horizontal = 4.dp)) {
                    Text(it, color = if (tab == it) DemoNavy else DemoMuted, fontSize = 10.sp, fontWeight = if (tab == it) FontWeight.Bold else FontWeight.Normal)
                }
            }
        }
        HorizontalDivider(color = Color(0xFFDCE3EA))
        Spacer(Modifier.height(12.dp))
        when (tab) {
            "Transactions" -> {
                Text("Recent transactions", color = DemoInk, fontWeight = FontWeight.SemiBold)
                items.forEach { TransactionRow(it) }
            }
            "Accounts" -> {
                Text("Connected sample accounts", color = DemoInk, fontWeight = FontWeight.SemiBold)
                AccountRow("Operating account", "Commercial Bank · ••4821", "ETB 126,500.00")
                AccountRow("Business wallet", "NEXAPAY sample wallet", "ETB 38,750.00")
                AccountRow("Savings reserve", "Goal account · ••1190", "ETB 19,000.00")
            }
            "Budgets" -> {
                Text("Monthly budgets", color = DemoInk, fontWeight = FontWeight.SemiBold)
                BudgetRow("Operations", "ETB 18,500 of 30,000", .62f)
                BudgetRow("Transport", "ETB 4,200 of 8,000", .525f)
                BudgetRow("Software", "ETB 6,080 of 7,000", .87f)
                BudgetRow("Marketing", "ETB 2,000 of 10,000", .2f)
            }
            else -> {
                Text("Cash flow", color = DemoInk, fontWeight = FontWeight.SemiBold)
                BudgetRow("Income", "ETB 96,400", .72f)
                BudgetRow("Expenses", "ETB 42,780", .36f)
                Spacer(Modifier.height(8.dp))
                Text("Recent activity", color = DemoInk, fontWeight = FontWeight.SemiBold)
                items.take(3).forEach { TransactionRow(it) }
                TextButton(onClick = { tab = "Transactions" }) { Text("View all transactions") }
            }
        }
        Spacer(Modifier.height(12.dp))
        Surface(color = Color(0xFFEAF0F8), shape = RoundedCornerShape(12.dp), modifier = Modifier.fillMaxWidth()) {
            Text("Demo only: sending money, withdrawals, real bank linking, provider settlement and server synchronization are disabled. Nothing here represents real funds.", color = DemoMuted, fontSize = 11.sp, modifier = Modifier.padding(12.dp))
        }
    }
}

@Composable
private fun MetricCard(label: String, value: String, modifier: Modifier) {
    Surface(modifier, color = Color(0xFFF3F6F9), shape = RoundedCornerShape(12.dp)) {
        Column(Modifier.padding(12.dp)) {
            Text(label, color = DemoMuted, fontSize = 10.sp)
            Spacer(Modifier.height(5.dp))
            Text(value, color = DemoInk, fontWeight = FontWeight.Bold, fontSize = 14.sp)
        }
    }
}

@Composable
private fun TransactionRow(item: SampleTransaction) {
    Row(Modifier.fillMaxWidth().padding(vertical = 10.dp), verticalAlignment = Alignment.CenterVertically) {
        Text(if (item.incoming) "↓" else "↑", color = if (item.incoming) Color(0xFF187447) else Color(0xFFB54B3D), fontSize = 20.sp)
        Spacer(Modifier.width(10.dp))
        Column(Modifier.weight(1f)) {
            Text(item.name, color = DemoInk, fontWeight = FontWeight.SemiBold, fontSize = 12.sp)
            Text(item.detail, color = DemoMuted, fontSize = 10.sp)
        }
        Text(item.amount, color = if (item.incoming) Color(0xFF187447) else DemoInk, fontWeight = FontWeight.SemiBold, fontSize = 11.sp)
    }
    HorizontalDivider(color = Color(0xFFE7ECF1))
}

@Composable
private fun AccountRow(name: String, detail: String, balance: String) {
    Row(Modifier.fillMaxWidth().padding(vertical = 12.dp), verticalAlignment = Alignment.CenterVertically) {
        Column(Modifier.weight(1f)) {
            Text(name, color = DemoInk, fontWeight = FontWeight.SemiBold, fontSize = 12.sp)
            Text(detail, color = DemoMuted, fontSize = 10.sp)
        }
        Text(balance, color = DemoNavy, fontWeight = FontWeight.Bold, fontSize = 11.sp)
    }
    HorizontalDivider(color = Color(0xFFE7ECF1))
}

@Composable
private fun BudgetRow(label: String, detail: String, progress: Float) {
    Column(Modifier.fillMaxWidth().padding(vertical = 9.dp)) {
        Row {
            Text(label, color = DemoInk, fontWeight = FontWeight.SemiBold, fontSize = 12.sp, modifier = Modifier.weight(1f))
            Text(detail, color = DemoMuted, fontSize = 10.sp)
        }
        Spacer(Modifier.height(6.dp))
        LinearProgressIndicator(progress = { progress }, modifier = Modifier.fillMaxWidth().height(7.dp), color = DemoTeal, trackColor = Color(0xFFE5EAF0))
    }
}
