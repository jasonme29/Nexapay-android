# NEXAPAY Android application

Native Android application built with Kotlin and Jetpack Compose.

## Authentication
- Offline demo authentication is enabled by default on the sign-in/registration screen. It creates a clearly labelled local sample workspace without contacting Laravel.
- Switch to live API authentication to use real Laravel registration, sign-in and invitation acceptance. Demo mode never creates a server account, stores a bearer token, or executes payments/ledger/staff actions.

- Organization registration and sign-in against the Laravel API.
- Authenticated profile retrieval and session logout.
- Bearer tokens persisted using Android encrypted preferences.
- Owner-only staff management: list members, create one-time invitation tokens, copy/share tokens securely, suspend and reactivate staff.
- Client-side password confirmation and minimum-length validation.
- API validation and network failures are shown with actionable messages.

## API address setup on the phone
Open NEXAPAY's sign-in screen and use the **API connection** panel:
1. Enter the reachable API base URL. The app adds `/api/v1/` when it is missing.
2. Tap **Test connection**. The API must respond from `GET /api/v1/health`.
3. Once the status reports connected, sign in or register.

Important networking rules:
- `10.0.2.2` is a special Android Emulator alias for the development computer's loopback interface. It does not work as the API address on a physical Android phone.
- For a phone and development computer on the same Wi-Fi, use the computer's LAN IPv4 address, e.g. `http://192.168.1.20:8000/api/v1/`. Laravel must listen on `0.0.0.0:8000`, and the computer firewall must allow the port.
- For access from mobile data or other networks, deploy the Laravel API to a reachable HTTPS host and enter that URL.
- The API URL is saved on the device, so it does not need to be entered every launch.
- HTTP cleartext is permitted only in debug builds for local development. Release builds require HTTPS.

The default debug URL is intentionally blank, so a physical phone never silently tries an emulator or localhost address. Enter the API server address reachable from your phone in the API connection panel. Override it during a build with:
```bash
gradle -PNEXAPAY_API_BASE_URL=https://your-api-host/api/v1/ assembleDebug
```

## Build
Requires JDK 17 and Gradle 8.9.
```bash
cd android
gradle assembleDebug
```
APK: `app/build/outputs/apk/debug/app-debug.apk`.

## Ledger workspace
- Owners and accountants can create ledger accounts and post a simple balanced two-account journal.
- Owners, accountants and auditors can read account debit/credit totals and recent journal entries; cashier access is denied by the API.
- Amounts are sent as integer minor units. The server enforces tenant ownership, currency consistency, account roles and debit/credit balance.
- The first Android journal form handles one debit and one equal credit. It is a starting workflow, not a complete accounting package or independently reviewed accounting system.

## Staff invitation behavior
- The owner creates an invitation for a cashier, accountant or auditor.
- The API returns a one-time token valid for 48 hours. The app displays it for copying; the owner must share it through a secure channel.
- Invitees can accept a token from the sign-in screen, set their password, and join the invited organization.
- The current backend does not send invitation email/SMS. Delivery is not claimed as connected.

## Local Windows API for physical-device testing
Run `scripts/start-local-api.ps1` from PowerShell at the repository root. It starts a local SQLite development API on port 8000 and prints the computer's LAN address. See `docs/deployment/LOCAL_ANDROID_API_SETUP.md`. Use synthetic data only; this is not a production deployment.

## Current product boundary
This build provides API-backed authentication, profile/session management and the current payment-provider test checkout surface. It is not yet the complete 12-system NEXAPAY product. Real-money movement, custody, settlement and production provider access remain gated by legal, partner, security and operational approvals.

GitHub Actions builds and uploads the installable debug APK.


## Offline demo workspace (0.7.0)

- Demo profile is stored locally so the demo session survives app restarts until the user signs out.
- Sample dashboard includes synthetic balance and cash-flow cards, recent transactions, account summaries and monthly budget progress.
- Demo figures are fictional; money movement, real account linking, provider settlement and server synchronization remain disabled in demo mode.
- Switch to live API authentication to use the Laravel backend when the phone can reach it.


## Demo-free production behavior

The Android client does not create offline demo users, local demo profiles, simulated transactions, or sample dashboard balances. Registration and sign-in require the configured NEXAPAY API. Dashboard figures are fetched from organization-scoped backend records; empty organizations display zero records. External bank and payment rails remain unavailable until their regulated provider integrations, credentials, and production deployment are configured.
