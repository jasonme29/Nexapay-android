package com.nexapay.app

import android.content.Context
import androidx.work.Constraints
import androidx.work.CoroutineWorker
import androidx.work.ExistingPeriodicWorkPolicy
import androidx.work.ExistingWorkPolicy
import androidx.work.NetworkType
import androidx.work.OneTimeWorkRequestBuilder
import androidx.work.PeriodicWorkRequestBuilder
import androidx.work.WorkManager
import androidx.work.WorkerParameters
import androidx.work.workDataOf
import java.io.IOException
import java.util.concurrent.TimeUnit

internal object OfflineSyncScheduler {
    private fun periodicName(userId: String, organizationId: String) = "nexapay-financial-sync-$userId-$organizationId"
    private fun immediateName(userId: String, organizationId: String) = "nexapay-financial-sync-now-$userId-$organizationId"

    fun schedule(context: Context, userId: String, organizationId: String) {
        if (userId.isBlank() || organizationId.isBlank()) return
        val constraints = Constraints.Builder()
            .setRequiredNetworkType(NetworkType.CONNECTED)
            .setRequiresBatteryNotLow(true)
            .build()
        val data = workDataOf("user_id" to userId, "organization_id" to organizationId)
        val periodic = PeriodicWorkRequestBuilder<FinancialSyncWorker>(6, TimeUnit.HOURS)
            .setConstraints(constraints)
            .setInputData(data)
            .build()
        val immediate = OneTimeWorkRequestBuilder<FinancialSyncWorker>()
            .setConstraints(constraints)
            .setInputData(data)
            .build()
        WorkManager.getInstance(context).enqueueUniquePeriodicWork(
            periodicName(userId, organizationId),
            ExistingPeriodicWorkPolicy.UPDATE,
            periodic
        )
        WorkManager.getInstance(context).enqueueUniqueWork(
            immediateName(userId, organizationId),
            ExistingWorkPolicy.KEEP,
            immediate
        )
    }

    fun cancel(context: Context, userId: String, organizationId: String) {
        WorkManager.getInstance(context).cancelUniqueWork(periodicName(userId, organizationId))
        WorkManager.getInstance(context).cancelUniqueWork(immediateName(userId, organizationId))
    }
}

internal class FinancialSyncWorker(
    context: Context,
    parameters: WorkerParameters
) : CoroutineWorker(context, parameters) {
    override suspend fun doWork(): Result {
        val userId = inputData.getString("user_id") ?: return Result.failure()
        val organizationId = inputData.getString("organization_id") ?: return Result.failure()
        val sessions = SessionStore(applicationContext)
        val token = sessions.token() ?: return Result.failure()
        if (sessions.userId() != userId || sessions.organizationId() != organizationId) return Result.failure()

        val endpoint = ApiEndpointStore(applicationContext).load(BuildConfig.API_BASE_URL)
        if (endpoint.isBlank()) return Result.failure()

        val api = NexaApi(endpoint)
        api.configureOfflineCache(applicationContext, userId, organizationId)
        return try {
            val synced = api.syncSnapshots(token, userId, organizationId) { sessions.token() == token && sessions.userId() == userId && sessions.organizationId() == organizationId }
            if (synced > 0) Result.success() else Result.retry()
        } catch (error: ApiHttpException) {
            if (error.statusCode == 401) Result.failure() else Result.retry()
        } catch (_: IOException) {
            Result.retry()
        } catch (_: Exception) {
            Result.retry()
        }
    }
}
