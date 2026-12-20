package com.nexapay.app

import androidx.compose.foundation.layout.*
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.platform.LocalUriHandler
import kotlinx.coroutines.launch
import java.math.BigDecimal

@OptIn(ExperimentalMaterial3Api::class)
@Composable
internal fun FxQuotePanel(api: NexaApi, token: String) {
    val currencies = listOf("ETB", "USD", "EUR", "GBP", "KES", "AED", "SAR", "CAD", "AUD", "JPY")
    var base by remember { mutableStateOf("ETB") }
    var quoteCurrency by remember { mutableStateOf("USD") }
    var amount by remember { mutableStateOf("100.00") }
    var baseExpanded by remember { mutableStateOf(false) }
    var quoteExpanded by remember { mutableStateOf(false) }
    var result by remember { mutableStateOf<FxQuote?>(null) }
    var busy by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    val scope = rememberCoroutineScope()
    val uriHandler = LocalUriHandler.current

    fun decimals(currency: String): Int = when (currency) {
        "JPY" -> 0
        "BHD", "IQD", "JOD", "KWD", "LYD", "OMR", "TND" -> 3
        else -> 2
    }

    Card(Modifier.fillMaxWidth(), shape = RoundedCornerShape(20.dp), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp)) {
            Text("INDICATIVE FX CONVERTER", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
            Text("Daily reference rates · no API key required", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
            Spacer(Modifier.height(10.dp))
            OutlinedTextField(amount, { amount = it }, label = { Text("Amount") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
            Spacer(Modifier.height(8.dp))
            Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                ExposedDropdownMenuBox(expanded = baseExpanded, onExpandedChange = { baseExpanded = !baseExpanded }, modifier = Modifier.weight(1f)) {
                    OutlinedTextField(base, {}, readOnly = true, label = { Text("From") }, modifier = Modifier.fillMaxWidth().menuAnchor())
                    ExposedDropdownMenu(expanded = baseExpanded, onDismissRequest = { baseExpanded = false }) {
                        currencies.forEach { code -> DropdownMenuItem(text = { Text(code) }, onClick = { base = code; baseExpanded = false; result = null }) }
                    }
                }
                ExposedDropdownMenuBox(expanded = quoteExpanded, onExpandedChange = { quoteExpanded = !quoteExpanded }, modifier = Modifier.weight(1f)) {
                    OutlinedTextField(quoteCurrency, {}, readOnly = true, label = { Text("To") }, modifier = Modifier.fillMaxWidth().menuAnchor())
                    ExposedDropdownMenu(expanded = quoteExpanded, onDismissRequest = { quoteExpanded = false }) {
                        currencies.forEach { code -> DropdownMenuItem(text = { Text(code) }, onClick = { quoteCurrency = code; quoteExpanded = false; result = null }) }
                    }
                }
            }
            Spacer(Modifier.height(8.dp))
            Button(enabled = !busy && base != quoteCurrency && (amount.toBigDecimalOrNull() ?: BigDecimal.ZERO) > BigDecimal.ZERO,
                onClick = {
                    scope.launch {
                        busy = true
                        error = null
                        result = null
                        try {
                            val minor = BigDecimal(amount).movePointRight(decimals(base)).longValueExact()
                            result = api.indicativeFxQuote(token, base, quoteCurrency, minor)
                        } catch (e: Exception) { error = e.message ?: "FX quote unavailable." }
                        finally { busy = false }
                    }
                }, modifier = Modifier.fillMaxWidth()) {
                Text(if (busy) "Loading rate…" else "Convert")
            }
            if (result != null) {
                HorizontalDivider(Modifier.padding(vertical = 10.dp), color = Color(0xFFE5EAF0))
                Text("${result!!.baseAmount} ${result!!.baseCurrency} = ${result!!.quoteAmount} ${result!!.quoteCurrency}",
                    color = Color(0xFF173B63), fontWeight = FontWeight.Bold, style = MaterialTheme.typography.titleMedium)
                Text("1 ${result!!.baseCurrency} = ${result!!.rate} ${result!!.quoteCurrency}", color = Color(0xFF526174), style = MaterialTheme.typography.bodySmall)
                Text("Updated: ${result!!.asOf}", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
                if (result!!.stale) Text("Rate snapshot is stale; refresh later before relying on it.", color = Color(0xFFB3261E), style = MaterialTheme.typography.bodySmall)
                TextButton(onClick = { uriHandler.openUri(result!!.attributionUrl) }) { Text("Rates by ExchangeRate-API") }
            }
            if (error != null) Text(error!!, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodySmall)
            Text("Indicative daily reference only — not a bank quote, remittance rate, trading price or executable FX offer. It does not move money. Rates update about once per day and may be stale.", color = Color(0xFF718096), style = MaterialTheme.typography.bodySmall)
        }
    }
}
