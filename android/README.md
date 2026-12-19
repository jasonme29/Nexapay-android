# NEXAPAY Android application

Native Android application built with Kotlin and Jetpack Compose.

## Authentication milestone
- Organization registration and sign-in against the Laravel API.
- Authenticated profile retrieval and session logout.
- Bearer token persisted with Android encrypted shared preferences.
- API errors from Laravel validation are surfaced in the UI.
- Provider availability is loaded from the authenticated API; Chapa test checkout can be started from the Android workspace when test credentials are configured.
- telebirr, M-PESA and AddisPay remain visibly marked as not connected until their merchant credentials and access are supplied.

## API configuration
The default debug API URL is `http://10.0.2.2:8000/api/v1/` for the Android emulator. For a physical device, set the Gradle property `NEXAPAY_API_BASE_URL` to the reachable API URL, for example `https://your-api-host/api/v1/`:

```bash
gradle -PNEXAPAY_API_BASE_URL=https://your-api-host/api/v1/ assembleDebug
```

Do not use an HTTP endpoint outside local development. Release builds do not enable cleartext traffic.

## Build
Requires JDK 17 and Gradle 8.9.

```bash
cd android
gradle assembleDebug
```

APK: `app/build/outputs/apk/debug/app-debug.apk`

## Current boundary
This milestone provides real API-backed authentication and profile/session management. It does not yet implement the complete financial product, payment execution, bank/wallet integrations, custody or movement of real money. Those modules will be implemented and verified separately; real-money features remain gated by legal, provider, security and operational approvals.

GitHub Actions builds the debug APK and uploads it as a workflow artifact.
