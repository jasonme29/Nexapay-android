package com.nexapay.app

import android.graphics.Bitmap
import android.graphics.Color as AndroidColor
import androidx.activity.compose.rememberLauncherForActivityResult
import com.journeyapps.barcodescanner.ScanContract
import com.journeyapps.barcodescanner.ScanOptions
import androidx.compose.foundation.Image
import androidx.compose.foundation.layout.*
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.graphics.asImageBitmap
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import com.google.zxing.BarcodeFormat
import com.google.zxing.qrcode.QRCodeWriter
import kotlinx.coroutines.launch
import java.math.BigDecimal
import java.text.NumberFormat
import java.util.Locale

@Composable
internal fun MerchantQrPanel(api: NexaApi, token: String, role: String) {
    var rows by remember { mutableStateOf<List<MerchantQrCode>>(emptyList()) }
    var amount by remember { mutableStateOf("") }
    var reference by remember { mutableStateOf("") }
    var description by remember { mutableStateOf("") }
    var loading by remember { mutableStateOf(false) }
    var error by remember { mutableStateOf<String?>(null) }
    var notice by remember { mutableStateOf<String?>(null) }
    var resolved by remember { mutableStateOf<ResolvedMerchantQr?>(null) }
    val scope = rememberCoroutineScope()
    val canWrite = role in listOf("owner", "accountant")

    fun refresh() {
        scope.launch {
            loading = true
            error = null
            try { rows = api.merchantQrCodes(token) }
            catch (e: Exception) { error = e.message ?: "Unable to load merchant QR requests." }
            finally { loading = false }
        }
    }

    val scanner = rememberLauncherForActivityResult(ScanContract()) { result ->
        val payload = result.contents
        if (!payload.isNullOrBlank()) {
            scope.launch {
                loading = true
                error = null
                resolved = null
                try { resolved = api.resolveMerchantQr(token, payload) }
                catch (e: Exception) { error = e.message ?: "This QR could not be resolved." }
                finally { loading = false }
            }
        }
    }

    LaunchedEffect(token) { refresh() }

    Card(Modifier.fillMaxWidth(), colors = CardDefaults.cardColors(containerColor = Color.White)) {
        Column(Modifier.padding(16.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Column {
                    Text("GLOBAL QR", color = Color(0xFF173B63), fontWeight = FontWeight.Bold)
                    Text("Signed NEXAPAY merchant request codes", color = Color(0xFF718096), fontSize = 11.sp)
                }
                TextButton(onClick = ::refresh, enabled = !loading) { Text("Refresh") }
            }
            OutlinedButton(
                enabled = !loading,
                onClick = {
                    val options = ScanOptions()
                    options.setDesiredBarcodeFormats(ScanOptions.QR_CODE)
                    options.setPrompt("Scan a NEXAPAY merchant request QR")
                    options.setBeepEnabled(false)
                    options.setOrientationLocked(false)
                    scanner.launch(options)
                },
                modifier = Modifier.fillMaxWidth()
            ) { Text("Scan merchant QR") }
            resolved?.let { item ->
                Card(colors = CardDefaults.cardColors(containerColor = Color(0xFFEFF6F5))) {
                    Column(Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(5.dp)) {
                        Text("QR request resolved", color = Color(0xFF17633D), fontWeight = FontWeight.SemiBold)
                        Text(item.merchantName, color = Color(0xFF17212F), fontWeight = FontWeight.Bold)
                        Text(
                            if (item.amountMinor == null) "Variable amount · ${item.currency}"
                            else "${item.currency} ${NumberFormat.getNumberInstance(Locale.US).format(item.amountMinor / 100.0)}",
                            color = Color(0xFF17212F)
                        )
                        item.description?.let { Text(it, color = Color(0xFF718096), fontSize = 12.sp) }
                        item.reference?.let { Text("Reference: $it", color = Color(0xFF718096), fontSize = 11.sp) }
                        Text(item.notice, color = Color(0xFF8A5A1F), fontSize = 10.sp)
                        Text("No payment was initiated.", color = Color(0xFF8A5A1F), fontWeight = FontWeight.SemiBold, fontSize = 11.sp)
                    }
                }
            }
            if (canWrite) {
                OutlinedTextField(
                    value = amount,
                    onValueChange = { amount = it.filter { ch -> ch.isDigit() || ch == '.' } },
                    label = { Text("Fixed amount in ETB (optional)") },
                    modifier = Modifier.fillMaxWidth(),
                    singleLine = true
                )
                OutlinedTextField(
                    value = reference,
                    onValueChange = { reference = it },
                    label = { Text("Invoice/reference (optional)") },
                    modifier = Modifier.fillMaxWidth(),
                    singleLine = true
                )
                OutlinedTextField(
                    value = description,
                    onValueChange = { description = it },
                    label = { Text("Description (optional)") },
                    modifier = Modifier.fillMaxWidth(),
                    singleLine = true
                )
                Button(
                    enabled = !loading,
                    onClick = {
                        val minor = if (amount.isBlank()) null else runCatching {
                            BigDecimal(amount).movePointRight(2).longValueExact().also { require(it > 0) }
                        }.getOrNull()
                        if (amount.isNotBlank() && minor == null) {
                            error = "Enter a valid positive ETB amount with up to two decimal places."
                            return@Button
                        }
                        scope.launch {
                            loading = true
                            error = null
                            notice = null
                            try {
                                api.createMerchantQrCode(token, minor, "ETB", reference, description)
                                amount = ""; reference = ""; description = ""
                                notice = "Merchant QR request created."
                                rows = api.merchantQrCodes(token)
                            } catch (e: Exception) {
                                error = e.message ?: "Unable to create merchant QR request."
                            } finally { loading = false }
                        }
                    },
                    modifier = Modifier.fillMaxWidth()
                ) { Text("Generate merchant QR") }
            } else {
                Text("Read-only QR access for your organization role.", color = Color(0xFF718096), fontSize = 11.sp)
            }
            error?.let { Text(it, color = MaterialTheme.colorScheme.error, fontSize = 12.sp) }
            notice?.let { Text(it, color = Color(0xFF17633D), fontSize = 12.sp) }
            if (loading && rows.isEmpty()) CircularProgressIndicator()
            if (!loading && rows.isEmpty()) Text("No merchant QR requests created.", color = Color(0xFF718096), fontSize = 12.sp)
            rows.forEach { item ->
                HorizontalDivider(color = Color(0xFFE5EAF0))
                Column(verticalArrangement = Arrangement.spacedBy(6.dp)) {
                    Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                        Text(item.codeReference, color = Color(0xFF17212F), fontWeight = FontWeight.SemiBold)
                        Text(item.status.uppercase(), color = if (item.status == "active") Color(0xFF17633D) else Color(0xFF9A5B12), fontSize = 10.sp)
                    }
                    if (item.description != null) Text(item.description, color = Color(0xFF718096), fontSize = 12.sp)
                    Text(
                        if (item.amountMinor == null) "Variable amount · ${item.currency}"
                        else "${item.currency} ${NumberFormat.getNumberInstance(Locale.US).format(item.amountMinor / 100.0)}",
                        color = Color(0xFF17212F), fontWeight = FontWeight.Medium, fontSize = 13.sp
                    )
                    item.reference?.let { Text("Reference: $it", color = Color(0xFF718096), fontSize = 11.sp) }
                    QrCodeImage(item.payload)
                    Text("Scans: ${item.scanCount}", color = Color(0xFF718096), fontSize = 10.sp)
                    if (canWrite && item.status == "active") {
                        OutlinedButton(
                            enabled = !loading,
                            onClick = {
                                scope.launch {
                                    loading = true
                                    error = null
                                    try {
                                        api.revokeMerchantQrCode(token, item.id)
                                        notice = "QR request revoked."
                                        rows = api.merchantQrCodes(token)
                                    } catch (e: Exception) {
                                        error = e.message ?: "Unable to revoke QR request."
                                    } finally { loading = false }
                                }
                            },
                            modifier = Modifier.fillMaxWidth()
                        ) { Text("Revoke QR request") }
                    }
                }
            }
            Text(
                "Important: this is an internal NEXAPAY request QR, not Ethiopia's national interoperable QR. Scanning it does not initiate or execute a payment.",
                color = Color(0xFF8A5A1F), fontSize = 10.sp
            )
        }
    }
}

@Composable
private fun QrCodeImage(payload: String) {
    val bitmap = remember(payload) {
        runCatching {
            val matrix = QRCodeWriter().encode(payload, BarcodeFormat.QR_CODE, 480, 480)
            val pixels = IntArray(matrix.width * matrix.height)
            for (y in 0 until matrix.height) {
                for (x in 0 until matrix.width) {
                    pixels[y * matrix.width + x] = if (matrix[x, y]) AndroidColor.BLACK else AndroidColor.WHITE
                }
            }
            Bitmap.createBitmap(matrix.width, matrix.height, Bitmap.Config.ARGB_8888).apply {
                setPixels(pixels, 0, matrix.width, 0, 0, matrix.width, matrix.height)
            }
        }.getOrNull()
    }
    if (bitmap != null) {
        Image(
            bitmap = bitmap.asImageBitmap(),
            contentDescription = "NEXAPAY merchant QR code",
            modifier = Modifier.fillMaxWidth().height(190.dp),
            contentScale = ContentScale.Fit
        )
    } else {
        Text("Unable to render this QR code.", color = MaterialTheme.colorScheme.error, fontSize = 11.sp)
    }
}
