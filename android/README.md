# NEXAPAY Android demo

Native Android app built with Kotlin and Jetpack Compose.

## Build
Requires JDK 17 and Gradle 8.9.

```bash
cd android
gradle assembleDebug
```

APK: `app/build/outputs/apk/debug/app-debug.apk`

## Current boundary
Version 0.1.0 is an offline visual prototype. All displayed business names, transactions, dates and amounts are invented demo fixtures. It has no authentication, backend, persistence, bank/wallet/provider integration, payment initiation, custody or money movement. Do not use it for real financial operations.

The GitHub Actions workflow builds and uploads the debug APK as an artifact on relevant pushes, pull requests and manual runs.


Build note: CI compilation exposed and corrected a Compose layout-scope issue in the quick-action row. The corrected source is on this branch; CI is being rerun against the updated pull request head before any APK is called installable.
