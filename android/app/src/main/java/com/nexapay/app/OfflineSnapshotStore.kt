package com.nexapay.app

import android.content.Context
import android.security.keystore.KeyGenParameterSpec
import android.security.keystore.KeyProperties
import org.json.JSONObject
import java.io.File
import java.io.FileOutputStream
import java.security.KeyStore
import java.security.MessageDigest
import javax.crypto.Cipher
import javax.crypto.KeyGenerator
import javax.crypto.SecretKey
import javax.crypto.spec.GCMParameterSpec
import java.util.UUID

internal data class OfflineSnapshot(val payload: String, val fetchedAt: Long)

internal class OfflineSnapshotStore(context: Context) {
    private val appContext = context.applicationContext
    private val root = File(appContext.filesDir, "nexapay_offline_cache")
    private val keyAlias = "nexapay_offline_snapshot_aes_v1"
    private val maxStaleAgeMs = 7L * 24 * 60 * 60 * 1000
    private val magic = byteArrayOf(0x4E, 0x58, 0x50, 0x31) // NXP1

    @Synchronized
    fun save(baseUrl: String, userId: String, organizationId: String, path: String, payload: String): Long {
        val fetchedAt = System.currentTimeMillis()
        val envelope = JSONObject()
            .put("base_url", baseUrl)
            .put("user_id", userId)
            .put("organization_id", organizationId)
            .put("path", path)
            .put("fetched_at", fetchedAt)
            .put("payload", payload)
            .toString()
            .toByteArray(Charsets.UTF_8)

        val cipher = Cipher.getInstance("AES/GCM/NoPadding")
        cipher.init(Cipher.ENCRYPT_MODE, secretKey())
        val encrypted = cipher.doFinal(envelope)
        val iv = cipher.iv
        val file = snapshotFile(userId, organizationId, baseUrl, path)
        file.parentFile?.mkdirs()
        val temporary = File(file.parentFile, file.name + "." + UUID.randomUUID().toString() + ".tmp")
        FileOutputStream(temporary).use { output ->
            output.write(magic)
            output.write(iv.size)
            output.write(iv)
            output.write(encrypted)
            output.fd.sync()
        }
        if (!temporary.renameTo(file)) {
            file.delete()
            if (!temporary.renameTo(file)) {
                temporary.delete()
                throw java.io.IOException("Unable to commit encrypted offline snapshot.")
            }
        }
        return fetchedAt
    }

    @Synchronized
    fun read(baseUrl: String, userId: String, organizationId: String, path: String): OfflineSnapshot? {
        val file = snapshotFile(userId, organizationId, baseUrl, path)
        if (!file.isFile) return null
        return try {
            val bytes = file.readBytes()
            if (bytes.size < magic.size + 1 + 12 + 16 || !bytes.copyOfRange(0, magic.size).contentEquals(magic)) {
                file.delete()
                return null
            }
            val ivSize = bytes[magic.size].toInt() and 0xFF
            val ivStart = magic.size + 1
            val encryptedStart = ivStart + ivSize
            if (ivSize !in 12..16 || encryptedStart >= bytes.size) {
                file.delete()
                return null
            }
            val iv = bytes.copyOfRange(ivStart, encryptedStart)
            val encrypted = bytes.copyOfRange(encryptedStart, bytes.size)
            val cipher = Cipher.getInstance("AES/GCM/NoPadding")
            cipher.init(Cipher.DECRYPT_MODE, secretKey(), GCMParameterSpec(128, iv))
            val json = JSONObject(String(cipher.doFinal(encrypted), Charsets.UTF_8))
            if (json.optString("base_url") != baseUrl
                || json.optString("user_id") != userId
                || json.optString("organization_id") != organizationId
                || json.optString("path") != path) {
                file.delete()
                return null
            }
            val fetchedAt = json.optLong("fetched_at")
            if (fetchedAt <= 0L || System.currentTimeMillis() - fetchedAt > maxStaleAgeMs) {
                file.delete()
                return null
            }
            OfflineSnapshot(json.getString("payload"), fetchedAt)
        } catch (_: Exception) {
            file.delete()
            null
        }
    }

    @Synchronized
    fun clearUser(userId: String, organizationId: String) {
        directory(userId, organizationId).deleteRecursively()
    }

    private fun snapshotFile(userId: String, organizationId: String, baseUrl: String, path: String): File {
        val name = digest("$baseUrl|$path") + ".bin"
        return File(directory(userId, organizationId), name)
    }

    private fun directory(userId: String, organizationId: String): File =
        File(root, digest("$userId|$organizationId"))

    private fun digest(value: String): String =
        MessageDigest.getInstance("SHA-256").digest(value.toByteArray(Charsets.UTF_8))
            .joinToString("") { "%02x".format(it) }

    private fun secretKey(): SecretKey {
        val keyStore = KeyStore.getInstance("AndroidKeyStore").apply { load(null) }
        (keyStore.getKey(keyAlias, null) as? SecretKey)?.let { return it }

        val generator = KeyGenerator.getInstance(KeyProperties.KEY_ALGORITHM_AES, "AndroidKeyStore")
        generator.init(
            KeyGenParameterSpec.Builder(
                keyAlias,
                KeyProperties.PURPOSE_ENCRYPT or KeyProperties.PURPOSE_DECRYPT
            )
                .setBlockModes(KeyProperties.BLOCK_MODE_GCM)
                .setEncryptionPaddings(KeyProperties.ENCRYPTION_PADDING_NONE)
                .setKeySize(256)
                .setRandomizedEncryptionRequired(true)
                .build()
        )
        return generator.generateKey()
    }
}
