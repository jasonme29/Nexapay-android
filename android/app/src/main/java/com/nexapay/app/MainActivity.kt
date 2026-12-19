package com.nexapay.app

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.*
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp

private val Navy = Color(0xFF173B63)
private val Teal = Color(0xFF147D82)
private val Canvas = Color(0xFFF5F7FA)
private val Ink = Color(0xFF17212F)
private val Muted = Color(0xFF718096)
private val Border = Color(0xFFDCE3EA)

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContent { NexaTheme { NexaApp() } }
    }
}

@Composable
private fun NexaTheme(content: @Composable () -> Unit) {
    MaterialTheme(
        colorScheme = lightColorScheme(primary = Navy, secondary = Teal, background = Canvas, surface = Color.White),
        content = content
    )
}

@Composable
private fun NexaApp() {
    var selected by remember { mutableStateOf(0) }
    var showNotice by remember { mutableStateOf(false) }
    Scaffold(
        containerColor = Canvas,
        bottomBar = {
            NavigationBar(containerColor = Color.White, tonalElevation = 8.dp) {
                listOf("Home", "Activity", "Review", "Profile").forEachIndexed { index, label ->
                    val icon = when(index) { 0 -> Icons.Default.Home; 1 -> Icons.Default.ReceiptLong; 2 -> Icons.Default.CompareArrows; else -> Icons.Default.Person }
                    NavigationBarItem(
                        selected = selected == index,
                        onClick = { selected = index },
                        icon = { Icon(icon, contentDescription = label) },
                        label = { Text(label, fontSize = 11.sp) },
                        colors = NavigationBarItemDefaults.colors(selectedIconColor = Navy, indicatorColor = Color(0xFFEAF0F6), selectedTextColor = Navy)
                    )
                }
            }
        }
    ) { padding ->
        Column(Modifier.fillMaxSize().padding(padding)) {
            when(selected) {
                0 -> HomeScreen(onAction = { showNotice = true })
                1 -> DemoActivityScreen()
                2 -> DemoReviewScreen()
                else -> ProfileScreen()
            }
        }
        if (showNotice) AlertDialog(
            onDismissRequest = { showNotice = false },
            confirmButton = { TextButton(onClick = { showNotice = false }) { Text("Got it") } },
            title = { Text("Demo environment") },
            text = { Text("This preview uses invented sample data only. No bank, wallet or payment network is connected.") }
        )
    }
}

@Composable
private fun Header(title: String, subtitle: String? = null, action: (@Composable () -> Unit)? = null) {
    Row(Modifier.fillMaxWidth().padding(horizontal = 20.dp, vertical = 16.dp), verticalAlignment = Alignment.CenterVertically) {
        Column(Modifier.weight(1f)) {
            Text(title, color = Ink, fontSize = 23.sp, fontWeight = FontWeight.Bold)
            if (subtitle != null) Text(subtitle, color = Muted, fontSize = 12.sp)
        }
        if (action != null) action()
    }
}

@Composable
private fun HomeScreen(onAction: () -> Unit) {
    LazyColumn(Modifier.fillMaxSize(), contentPadding = PaddingValues(bottom = 20.dp)) {
        item {
            Header("NEXAPAY", "Your business money workspace") {
                Surface(shape = CircleShape, color = Color(0xFFEAF2FB), modifier = Modifier.size(42.dp).clickable { onAction() }) {
                    Box(contentAlignment = Alignment.Center) { Icon(Icons.Default.NotificationsNone, null, tint = Navy) }
                }
            }
        }
        item {
            Column(Modifier.padding(horizontal = 20.dp).fillMaxWidth().background(Navy, RoundedCornerShape(22.dp)).padding(20.dp)) {
                Row(verticalAlignment = Alignment.CenterVertically) {
                    Text("SAMPLE BUSINESS", color = Color(0xFFB9CDE0), fontSize = 10.sp, fontWeight = FontWeight.SemiBold, letterSpacing = 1.2.sp)
                    Spacer(Modifier.weight(1f))
                    Surface(color = Color(0xFF31577A), shape = RoundedCornerShape(20.dp)) { Text("DEMO", color = Color.White, fontSize = 10.sp, modifier = Modifier.padding(horizontal = 10.dp, vertical = 5.dp)) }
                }
                Spacer(Modifier.height(18.dp))
                Text("Today's recorded sales", color = Color(0xFFD6E3EF), fontSize = 13.sp)
                Spacer(Modifier.height(4.dp))
                Text("ETB 128,450.00", color = Color.White, fontSize = 29.sp, fontWeight = FontWeight.Bold)
                Spacer(Modifier.height(18.dp))
                Row(verticalAlignment = Alignment.CenterVertically) {
                    Icon(Icons.Default.TrendingUp, null, tint = Color(0xFF7ED6C2), modifier = Modifier.size(18.dp))
                    Spacer(Modifier.width(6.dp))
                    Text("Illustrative figures • not live account data", color = Color(0xFFD6E3EF), fontSize = 11.sp)
                }
            }
        }
        item { Spacer(Modifier.height(20.dp)); SectionTitle("Daily overview") }
        item {
            Row(Modifier.padding(horizontal = 20.dp), horizontalArrangement = Arrangement.spacedBy(12.dp)) {
                MetricCard("Matched", "ETB 96,200", "74 records", Color(0xFFE8F5EE), Color(0xFF17633D), Modifier.weight(1f))
                MetricCard("Needs review", "ETB 8,750", "6 records", Color(0xFFFFF4DB), Color(0xFF805500), Modifier.weight(1f))
            }
        }
        item {
            Row(Modifier.padding(horizontal = 20.dp, vertical = 12.dp), horizontalArrangement = Arrangement.spacedBy(12.dp)) {
                MetricCard("Unmatched", "ETB 23,500", "12 records", Color(0xFFEAF2FB), Color(0xFF234F7D), Modifier.weight(1f))
                MetricCard("Close-out", "In progress", "Today • Dec 19", Color(0xFFEEF2F6), Navy, Modifier.weight(1f))
            }
        }
        item { SectionTitle("Quick actions") }
        item {
            Row(Modifier.padding(horizontal = 20.dp), horizontalArrangement = Arrangement.spacedBy(10.dp)) {
                QuickAction("Sales", Icons.Default.PointOfSale, Modifier.weight(1f)) { onAction() }
                QuickAction("Reconcile", Icons.Default.CompareArrows, Modifier.weight(1f)) { onAction() }
                QuickAction("Reports", Icons.Default.Assessment, Modifier.weight(1f)) { onAction() }
            }
        }
        item { SectionTitle("Recent activity") }
        item {
            Column(Modifier.padding(horizontal = 20.dp).background(Color.White, RoundedCornerShape(16.dp))) {
                ActivityRow("Sales batch imported", "Today, 10:42 AM", "74 records", Icons.Default.UploadFile)
                HorizontalDivider(color = Border, modifier = Modifier.padding(start = 56.dp))
                ActivityRow("Reconciliation completed", "Today, 10:18 AM", "6 items need review", Icons.Default.CompareArrows)
                HorizontalDivider(color = Border, modifier = Modifier.padding(start = 56.dp))
                ActivityRow("Close-out report prepared", "Yesterday, 5:30 PM", "Draft report", Icons.Default.Description)
            }
        }
        item { Text("Synthetic test environment • No real money or accounts", color = Muted, fontSize = 10.sp, modifier = Modifier.fillMaxWidth().padding(22.dp)) }
    }
}

@Composable
private fun SectionTitle(text: String) {
    Text(text, color = Ink, fontWeight = FontWeight.SemiBold, fontSize = 16.sp, modifier = Modifier.padding(start = 20.dp, end = 20.dp, top = 22.dp, bottom = 12.dp))
}

@Composable
private fun MetricCard(label: String, value: String, detail: String, bg: Color, fg: Color, modifier: Modifier = Modifier) {
    Column(modifier.background(Color.White, RoundedCornerShape(16.dp)).padding(14.dp)) {
        Text(label, color = Muted, fontSize = 11.sp)
        Spacer(Modifier.height(10.dp))
        Text(value, color = fg, fontSize = 17.sp, fontWeight = FontWeight.Bold)
        Spacer(Modifier.height(5.dp))
        Text(detail, color = Muted, fontSize = 10.sp)
    }
}

@Composable
private fun QuickAction(label: String, icon: androidx.compose.ui.graphics.vector.ImageVector, modifier: Modifier = Modifier, onClick: () -> Unit) {
    Column(modifier.background(Color.White, RoundedCornerShape(15.dp)).clickable(onClick = onClick).padding(vertical = 16.dp), horizontalAlignment = Alignment.CenterHorizontally) {
        Icon(icon, null, tint = Teal, modifier = Modifier.size(23.dp))
        Spacer(Modifier.height(7.dp))
        Text(label, color = Ink, fontSize = 11.sp, fontWeight = FontWeight.Medium)
    }
}

@Composable
private fun ActivityRow(title: String, time: String, detail: String, icon: androidx.compose.ui.graphics.vector.ImageVector) {
    Row(Modifier.fillMaxWidth().padding(14.dp), verticalAlignment = Alignment.CenterVertically) {
        Surface(shape = RoundedCornerShape(12.dp), color = Color(0xFFEAF2FB), modifier = Modifier.size(38.dp)) {
            Box(contentAlignment = Alignment.Center) { Icon(icon, null, tint = Navy, modifier = Modifier.size(19.dp)) }
        }
        Spacer(Modifier.width(12.dp))
        Column(Modifier.weight(1f)) {
            Text(title, color = Ink, fontWeight = FontWeight.SemiBold, fontSize = 12.sp)
            Text(time, color = Muted, fontSize = 10.sp)
        }
        Text(detail, color = Muted, fontSize = 10.sp)
    }
}

@Composable
private fun ActivityScreen() {
    Header("Activity", "Recent workspace events")
    Column(Modifier.fillMaxSize().padding(horizontal = 20.dp)) {
        listOf(
            Triple("Sales batch imported", "Today • 10:42 AM", "74 synthetic records"),
            Triple("Reconciliation completed", "Today • 10:18 AM", "6 items need review"),
            Triple("Close-out report prepared", "Yesterday • 5:30 PM", "Draft report"),
            Triple("Team access updated", "Dec 17 • 2:15 PM", "Owner action")
        ).forEachIndexed { i, row ->
            ActivityRow(row.first, row.second, row.third, if(i == 0) Icons.Default.UploadFile else Icons.Default.History)
            HorizontalDivider(color = Border)
        }
    }
}

@Composable
private fun ReviewScreen() {
    Header("Reconciliation", "Sample records • Dec 19, 2026")
    Column(Modifier.fillMaxSize().padding(horizontal = 20.dp)) {
        Surface(color = Color(0xFFEAF2FB), shape = RoundedCornerShape(14.dp)) {
            Row(Modifier.padding(14.dp), verticalAlignment = Alignment.CenterVertically) {
                Icon(Icons.Default.Info, null, tint = Navy)
                Spacer(Modifier.width(10.dp))
                Text("This preview uses fixed synthetic examples. No provider is connected.", color = Navy, fontSize = 12.sp)
            }
        }
        Spacer(Modifier.height(18.dp))
        Text("Items requiring review", color = Ink, fontWeight = FontWeight.Bold, fontSize = 17.sp)
        Spacer(Modifier.height(10.dp))
        listOf(
            Triple("TXN-DEMO-1042", "Amount mismatch", "ETB 2,450.00"),
            Triple("TXN-DEMO-1038", "Provider record not matched", "ETB 1,800.00"),
            Triple("TXN-DEMO-1029", "Multiple possible matches", "ETB 4,500.00")
        ).forEach { item ->
            Column(Modifier.fillMaxWidth().padding(vertical = 8.dp).background(Color.White, RoundedCornerShape(14.dp)).padding(15.dp)) {
                Row(verticalAlignment = Alignment.CenterVertically) {
                    Text(item.first, color = Navy, fontWeight = FontWeight.SemiBold, fontSize = 12.sp)
                    Spacer(Modifier.weight(1f))
                    Text(item.third, color = Ink, fontWeight = FontWeight.Bold, fontSize = 12.sp)
                }
                Spacer(Modifier.height(7.dp))
                Text(item.second, color = Color(0xFF805500), fontSize = 11.sp)
                Text("Internal review only", color = Muted, fontSize = 10.sp)
            }
        }
    }
}

@Composable
private fun ProfileScreen() {
    Header("Profile", "Demo workspace settings")
    Column(Modifier.fillMaxSize().padding(20.dp)) {
        Surface(color = Color.White, shape = RoundedCornerShape(18.dp)) {
            Column(Modifier.padding(18.dp)) {
                Text("Sample Business", color = Ink, fontWeight = FontWeight.Bold, fontSize = 18.sp)
                Text("Owner • Demo account", color = Muted, fontSize = 12.sp)
                Spacer(Modifier.height(16.dp))
                HorizontalDivider(color = Border)
                listOf("Language: English", "Currency display: ETB", "Environment: Synthetic demo", "Version: 0.1.0").forEach {
                    Text(it, color = Ink, fontSize = 13.sp, modifier = Modifier.padding(vertical = 12.dp))
                    HorizontalDivider(color = Border)
                }
            }
        }
        Spacer(Modifier.height(16.dp))
        Text("No login, bank connection, payment, or live-data feature is enabled in this prototype.", color = Muted, fontSize = 12.sp)
    }
}
