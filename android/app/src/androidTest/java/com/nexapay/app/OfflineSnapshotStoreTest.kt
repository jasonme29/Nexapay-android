package com.nexapay.app

import android.content.Context
import androidx.test.core.app.ApplicationProvider
import androidx.test.ext.junit.runners.AndroidJUnit4
import org.junit.Assert.assertEquals
import org.junit.Assert.assertFalse
import org.junit.Assert.assertNull
import org.junit.Test
import org.junit.runner.RunWith
import java.util.UUID

@RunWith(AndroidJUnit4::class)
class OfflineSnapshotStoreTest {
    @Test
    fun encryptedSnapshotRoundTripsAndIsolatedByUserOrganizationAndApiHost() {
        val context = ApplicationProvider.getApplicationContext<Context>()
        val store = OfflineSnapshotStore(context)
        val userId = UUID.randomUUID().toString()
        val organizationId = UUID.randomUUID().toString()
        val otherUserId = UUID.randomUUID().toString()
        val api = "https://api.example.test/api/v1/"
        val payload = """{"balances":[{"currency":"ETB","amount_minor":125000}]}"""
        store.clearUser(userId, organizationId)

        val savedAt = store.save(api, userId, organizationId, "ledger/balances", payload)

        val restored = store.read(api, userId, organizationId, "ledger/balances")
        assertEquals(payload, restored?.payload)
        assertEquals(savedAt, restored?.fetchedAt)
        val cacheRoot = java.io.File(context.filesDir, "nexapay_offline_cache")
        val storedBytes = cacheRoot.walkTopDown().filter { it.isFile }.flatMap { it.readBytes().asSequence() }.toList().toByteArray()
        assertFalse(String(storedBytes, Charsets.UTF_8).contains(payload))
        assertNull(store.read(api, otherUserId, organizationId, "ledger/balances"))
        assertNull(store.read("https://another-api.example.test/api/v1/", userId, organizationId, "ledger/balances"))
        assertNull(store.read(api, userId, UUID.randomUUID().toString(), "ledger/balances"))

        store.clearUser(userId, organizationId)
        assertNull(store.read(api, userId, organizationId, "ledger/balances"))
    }
}
