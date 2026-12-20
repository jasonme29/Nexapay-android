# NEXAPAY — The Financial Operating System

NEXAPAY is an Ethiopia-first financial operating system in active development, designed to connect individuals, families, businesses, banks and payment providers through one secure financial experience.

> **Current authorization: D-093.** Full application engineering is authorized across all 12 product systems and 136 permanent feature IDs. D-093 supersedes the earlier blanket restriction on UI, backend, persistence and merchant-facing application development. The full product scope is preserved; the current implementation is only a foundation, not the finished product.

## Current implementation

Merged and verified on `main`:

- **Laravel backend:** organization and staff administration, Sanctum sessions, owner-issued single-use device activation codes, 90-day revocable device tokens, tenant-scoped receivables ledger, double-entry ledger APIs, payment intents and Chapa test checkout.
- **Android app:** Kotlin/Jetpack Compose 0.8.0; no demo profiles or fabricated financial data; no visible password login/registration; owner-managed staff onboarding and one-time device activation; encrypted session storage; configurable API URL and health check for LAN/HTTPS access; organization dashboard; MerchantOS sales, inventory, receivables and signed internal merchant QR generation/scanning; Chapa test checkout; ledger, Universal Money, SafePay, SmartPay, FamilyBank, savings, conditional-payment and notification workspaces.
- **Local device testing:** Windows PowerShell launcher starts a local SQLite development API and prints the computer's LAN IP for a physical Android phone on the same Wi-Fi.
- **Provider integration:** Chapa API v2 hosted checkout is test-mode only. telebirr, M-PESA, AddisPay, Fayda, Firebase FCM, SMS and FX services have disabled configuration placeholders where merchant credentials, partner onboarding or verified API contracts are unavailable.

**Current Android target:** 0.8.0. PR #133 is merged. Owner-issued device activation replaces the Android password screens; activation codes expire after 10 minutes and are single-use, while device tokens are revocable and expire after 90 days. Backend CI passed 87 tests (378 assertions), and the merged-main Android 0.8.0 debug APK built successfully. The APK is a debug build, not a production-signed release.

**Not yet deployed:** There is no public/cloud API host. The phone must reach the Laravel API over the local network or a deployed HTTPS host before activation and live data access. Use [Local Android API setup](docs/deployment/LOCAL_ANDROID_API_SETUP.md) and [Android app setup](android/README.md).

## Verification and current work

- PR #83: Chapa test checkout/backend provider adapter — merged.
- PR #84: Fayda/FCM/SMS/FX configuration placeholders — merged.
- PR #85: Android API connectivity and authentication setup — merged; backend and Android CI passed.
- PR #86: Android staff management and local API launcher — merged; backend and Android CI passed.
- PR #87: D-093 project status reconciliation — merged.
- PR #88: Android staff invitation acceptance — merged; backend and Android CI passed.
- PR #90: Android ledger workspace — merged; backend and Android CI passed on exact head.
- PR #93: Offline demo authentication — merged; backend and Android CI passed.
- PR #94: Persistent offline demo financial workspace — historical milestone, now superseded by demo removal.
- PR #133: Remove demo/password onboarding; add secure device activation, owner-managed staff creation and MerchantOS receivables — merged; backend and Android CI passed; Android 0.8.0 debug APK artifact generated.
- PR #134: Add signed internal merchant QR generation/resolution and Android QR display — merged. QR scanner UI and QR-specific automated verification are being finalized.

CI evidence is automated test/build evidence only. It is not independent QA, penetration testing, security certification, accounting approval, provider certification, legal clearance or production readiness.

## Full product scope

All 12 systems and all 136 permanent feature IDs remain in scope:

1. Universal Money (UM)
2. SmartPay AI (AI)
3. SafePay & Scam Shield (SP)
4. Conditional Payments (CP)
5. Global QR (QR)
6. FamilyBank (FB)
7. MerchantOS / NEXAPAY Business (MO)
8. TapPay (TP)
9. Smart Savings (SS)
10. NEXAPAY Global (NG)
11. Supporting Features (EX)
12. Financial Autopilot (FA)

Feature IDs are not marked complete by inference from shared foundation code. Each ID must be mapped to its exact blueprint acceptance criteria, implementation, security controls and passing tests before being called complete.

## Product, architecture and governance sources

- [Master project blueprint](MASTER_PROJECT_BLUEPRINT.md)
- [Project status and stage dashboard](00_PROJECT_CONTROL/PROJECT_STATUS.md)
- [Master feature register — all 136 IDs](00_PROJECT_CONTROL/MASTER_FEATURE_REGISTER.md)
- [Decision log, including D-093](00_PROJECT_CONTROL/DECISION_LOG.md)
- [Risk register](00_PROJECT_CONTROL/RISK_REGISTER.md)
- [Open questions](00_PROJECT_CONTROL/OPEN_QUESTIONS.md)
- [Android application README](android/README.md)
- [Local Android API setup for Windows](docs/deployment/LOCAL_ANDROID_API_SETUP.md)
- [Provider integration register](docs/integrations/PROVIDER_INTEGRATION_REGISTER.md)
- [Pre-implementation readiness review](11_READINESS_REVIEW/PRE_IMPLEMENTATION_READINESS_REVIEW.md)
- [Ethiopian legal/privacy counsel brief](03_REGULATORY_FEASIBILITY/ETHIOPIAN_LEGAL_AND_PRIVACY_COUNSEL_BRIEF.md)

Historical P-01–P-78 prototype and research milestones remain preserved in the project-control and prototype records. They describe the earlier synthetic-prototype phase and do not override D-093.

## Safety and release gates

- Synthetic data remains the default for development and CI. Never commit production keys, private keys or real customer financial records.
- Chapa is test-mode only. Provider placeholders do not mean an API is connected.
- A provider-confirmed payment is not proof of settlement or a NEXAPAY ledger posting.
- No real-money payment execution, custody, safeguarding, settlement, production provider connection, customer financial-data processing or public financial production release without applicable Ethiopian legal/regulatory clearance, provider agreements/credentials, certification and independent security/accounting review.
- Do not collect customer bank passwords, PINs or OTPs as a substitute for authorized provider APIs.
- The local SQLite launcher is for synthetic development only. Production requires hardened PostgreSQL hosting, HTTPS, secrets management, backups, monitoring, incident response and tested recovery.

## Next engineering sequence

1. Complete automated tests and physical-device verification for one-time device activation, token revocation and LAN/HTTPS connectivity.
2. Finish the Android ledger workspace and its end-to-end verification.
3. Continue the 12-system roadmap in dependency order, including account/transaction views, merchant workflows, QR, family, savings, AI and global services.
4. Build web/admin and iOS surfaces, then expand provider integrations only through authorized partner access.
5. Complete legal, security, accounting, operational and production-readiness gates before live use.
