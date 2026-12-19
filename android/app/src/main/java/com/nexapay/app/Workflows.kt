package com.nexapay.app

import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Search
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp

private data class DemoTransaction(
    val id: String,
    val description: String,
    val date: String,
    val amount: String,
    val status: String
)

private val DemoTransactions = listOf(
    DemoTransaction("NX-DEMO-1042", "Customer payment", "Today • 10:42 AM", "ETB 2,450.00", "Needs review"),
    DemoTransaction("NX-DEMO-1041", "Retail sale", "Today • 10:28 AM", "ETB 1,250.00", "Matched"),
    DemoTransaction("NX-DEMO-1038", "Supplier transfer record", "Today • 10:18 AM", "ETB 1,800.00", "Unmatched"),
    DemoTransaction("NX-DEMO-1035", "Customer payment", "Today • 09:54 AM", "ETB 3,600.00", "Matched"),
    DemoTransaction("NX-DEMO-1029", "Bulk payment record", "Yesterday • 4:16 PM", "ETB 4,500.00", "Needs review"),
    DemoTransaction("NX-DEMO-1024", "Retail sale", "Yesterday • 2:05 PM", "ETB 980.00", "Matched")
)

@Composable
internal fun DemoActivityScreen() {
    var query by remember { mutableStateOf("") }
    var selectedFilter by remember { mutableStateOf("All") }
    val filters = listOf("All", "Matched", "Needs review", "Unmatched")
    val visible = DemoTransactions.filter {
        (selectedFilter == "All" || it.status == selectedFilter) &&
            (query.isBlank() || it.id.contains(query, true) ||
                it.description.contains(query, true) || it.amount.contains(query, true))
    }

    Column(Modifier.fillMaxSize().background(Color(0xFFF5F7FA))) {
        Column(Modifier.padding(horizontal = 20.dp, vertical = 16.dp)) {
            Text("Transactions", color = Color(0xFF17212F), fontSize = 23.sp, fontWeight = FontWeight.Bold)
            Text("Search and filter invented sample records", color = Color(0xFF718096), fontSize = 12.sp)
            Spacer(Modifier.height(14.dp))
            OutlinedTextField(
                value = query,
                onValueChange = { query = it },
                modifier = Modifier.fillMaxWidth(),
                singleLine = true,
                leadingIcon = { Icon(Icons.Default.Search, contentDescription = "Search transactions") },
                placeholder = { Text("Search ID, description or amount") },
                shape = RoundedCornerShape(14.dp)
            )
            Spacer(Modifier.height(10.dp))
            Row(horizontalArrangement = Arrangement.spacedBy(7.dp)) {
                filters.forEach { filter ->
                    FilterChip(
                        selected = selectedFilter == filter,
                        onClick = { selectedFilter = filter },
                        label = { Text(filter, fontSize = 10.sp) }
                    )
                }
            }
        }
        Text("${visible.size} sample records", color = Color(0xFF718096), fontSize = 11.sp,
            modifier = Modifier.padding(horizontal = 20.dp, vertical = 4.dp))
        LazyColumn(contentPadding = PaddingValues(start = 20.dp, end = 20.dp, bottom = 20.dp)) {
            items(visible, key = { it.id }) { transaction ->
                Column(Modifier.fillMaxWidth().padding(vertical = 5.dp)
                    .background(Color.White, RoundedCornerShape(14.dp)).padding(15.dp)) {
                    Row(verticalAlignment = Alignment.CenterVertically) {
                        Text(transaction.description, color = Color(0xFF17212F),
                            fontSize = 13.sp, fontWeight = FontWeight.SemiBold,
                            modifier = Modifier.weight(1f))
                        Text(transaction.amount, color = Color(0xFF173B63),
                            fontSize = 12.sp, fontWeight = FontWeight.Bold)
                    }
                    Spacer(Modifier.height(5.dp))
                    Text(transaction.id, color = Color(0xFF718096), fontSize = 10.sp)
                    Row(Modifier.fillMaxWidth(), verticalAlignment = Alignment.CenterVertically) {
                        Text(transaction.date, color = Color(0xFF718096), fontSize = 10.sp,
                            modifier = Modifier.weight(1f))
                        StatusPill(transaction.status)
                    }
                }
            }
            if (visible.isEmpty()) item {
                Text("No matching sample records.", color = Color(0xFF718096),
                    modifier = Modifier.padding(24.dp))
            }
        }
    }
}

@Composable
internal fun DemoReviewScreen() {
    var reviewed by remember { mutableStateOf(setOf<String>()) }
    val reviewItems = listOf(
        Triple("NX-DEMO-1042", "Amount mismatch", "ETB 2,450.00"),
        Triple("NX-DEMO-1038", "Provider record not matched", "ETB 1,800.00"),
        Triple("NX-DEMO-1029", "Multiple possible matches", "ETB 4,500.00")
    )
    Column(Modifier.fillMaxSize().background(Color(0xFFF5F7FA))) {
        Column(Modifier.padding(horizontal = 20.dp, vertical = 16.dp)) {
            Text("Reconciliation", color = Color(0xFF17212F), fontSize = 23.sp, fontWeight = FontWeight.Bold)
            Text("Review queue • synthetic examples only", color = Color(0xFF718096), fontSize = 12.sp)
            Spacer(Modifier.height(14.dp))
            Surface(color = Color(0xFFEAF2FB), shape = RoundedCornerShape(14.dp)) {
                Text("Actions only update this screen's temporary demo state. Nothing is sent or settled.",
                    color = Color(0xFF173B63), fontSize = 11.sp, modifier = Modifier.padding(13.dp))
            }
            Spacer(Modifier.height(16.dp))
            Text("${reviewItems.size - reviewed.size} items remaining",
                color = Color(0xFF17212F), fontSize = 15.sp, fontWeight = FontWeight.SemiBold)
        }
        LazyColumn(contentPadding = PaddingValues(horizontal = 20.dp, vertical = 4.dp)) {
            items(reviewItems, key = { it.first }) { item ->
                val isReviewed = item.first in reviewed
                Column(Modifier.fillMaxWidth().padding(vertical = 6.dp)
                    .background(Color.White, RoundedCornerShape(14.dp)).padding(15.dp)) {
                    Row(verticalAlignment = Alignment.CenterVertically) {
                        Text(item.first, color = Color(0xFF173B63), fontWeight = FontWeight.SemiBold,
                            fontSize = 12.sp, modifier = Modifier.weight(1f))
                        Text(item.third, color = Color(0xFF17212F), fontWeight = FontWeight.Bold, fontSize = 12.sp)
                    }
                    Spacer(Modifier.height(7.dp))
                    Text(item.second, color = if (isReviewed) Color(0xFF17633D) else Color(0xFF805500), fontSize = 11.sp)
                    Spacer(Modifier.height(10.dp))
                    if (isReviewed) {
                        Text("Marked reviewed in this demo", color = Color(0xFF17633D), fontSize = 11.sp)
                    } else {
                        Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                            OutlinedButton(onClick = { reviewed = reviewed + item.first }) {
                                Text("Mark reviewed", fontSize = 11.sp)
                            }
                            TextButton(onClick = { reviewed = reviewed - item.first }) {
                                Text("Keep open", fontSize = 11.sp)
                            }
                        }
                    }
                }
            }
        }
    }
}

@Composable
private fun StatusPill(status: String) {
    val color = when (status) {
        "Matched" -> Color(0xFF17633D)
        "Unmatched" -> Color(0xFF234F7D)
        else -> Color(0xFF805500)
    }
    Surface(color = color.copy(alpha = 0.10f), shape = RoundedCornerShape(20.dp)) {
        Text(status, color = color, fontSize = 9.sp,
            modifier = Modifier.padding(horizontal = 9.dp, vertical = 5.dp))
    }
}
