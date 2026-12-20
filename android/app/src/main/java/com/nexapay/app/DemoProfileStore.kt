package com.nexapay.app

import android.content.Context

internal class DemoProfileStore(context: Context) {
    private val preferences = context.getSharedPreferences("nexapay_demo_profile", Context.MODE_PRIVATE)

    fun save(profile: AccountProfile) {
        preferences.edit()
            .putString("name", profile.name)
            .putString("email", profile.email)
            .putString("role", profile.role)
            .putString("organization", profile.organization)
            .putString("currency", profile.currency)
            .putBoolean("enabled", true)
            .apply()
    }

    fun load(): AccountProfile? {
        if (!preferences.getBoolean("enabled", false)) return null
        return AccountProfile(
            name = preferences.getString("name", "Demo User").orEmpty(),
            email = preferences.getString("email", "").orEmpty(),
            role = preferences.getString("role", "owner").orEmpty(),
            organization = preferences.getString("organization", "NEXAPAY Demo Workspace").orEmpty(),
            currency = preferences.getString("currency", "ETB").orEmpty(),
            isDemo = true
        )
    }

    fun clear() {
        preferences.edit().clear().apply()
    }
}
