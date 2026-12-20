# NEXAPAY Master Feature Register

**Baseline:** Supplied Master Project Blueprint v1.0, 17 December 2026  
**Status:** Full scope retained. The repository now contains application foundations (authentication, organization/staff APIs, ledger/payment foundations, Android connectivity and provider test checkout), but feature-level completion is NOT claimed until each permanent ID is explicitly mapped to its blueprint acceptance criteria, implementation, security controls and passing tests.

| System | Prefix | Feature IDs | Count | Status |
|---|---|---:|---:|---|
| Universal Money | UM | UM-001–UM-008 | 8 | PARTIAL FOUNDATION — linked-account consent/revocation and freshness-aware aggregation; no live provider sync |
| SmartPay AI | AI | AI-001–AI-014 | 14 | PARTIAL FOUNDATION — ledger insights, budgets and deterministic four-language assistant with speech-to-text; no generative model or TTS |
| SafePay & Scam Shield | SP | SP-001–SP-012 | 12 | PARTIAL FOUNDATION — heuristic risk signals; no authoritative recipient verification or external threat intelligence |
| Conditional Payments | CP | CP-001–CP-009 | 9 | PARTIAL FOUNDATION — agreement records and hashed seller invitations; no escrow/custody/funds release |
| Global QR | QR | QR-001–QR-010 | 10 | PARTIAL FOUNDATION — signed internal merchant request QR generation, scanning and server resolution; national QR scheme interoperability and payment initiation not implemented |
| FamilyBank | FB | FB-001–FB-011 | 11 | PARTIAL FOUNDATION — household spaces, adult/child memberships and shared budgets; no deposit accounts/transfers |
| MerchantOS / NEXAPAY Business | MO | MO-001–MO-022 | 22 | PARTIAL FOUNDATION — inventory, staff, sales orders, stock reservation/release, customer receivables ledger and Chapa test checkout; POS/accounting incomplete |
| TapPay | TP | TP-001–TP-007 | 7 | NOT STARTED |
| Smart Savings | SS | SS-001–SS-009 | 9 | PARTIAL FOUNDATION — goal tracking and self-reported progress; no deposit-taking or automated funding |
| NEXAPAY Global | NG | NG-001–NG-009 | 9 | NOT STARTED |
| Supporting Features | EX | EX-001–EX-012 | 12 | PARTIAL FOUNDATION — ledger/payment test core, payment history, owner-issued device activation, revocable 90-day sessions and in-app notifications; admin/compliance/operations incomplete |
| Financial Autopilot | FA | FA-001–FA-013 | 13 | NOT STARTED |

**Total: 136 feature IDs across 12 systems.**


## Current implementation evidence (20 December 2026)

These are component-level implementation notes, **not completed feature-ID claims**. Every permanent ID remains open until its own blueprint acceptance criteria and evidence are mapped.

| Area | Implemented component evidence | Explicitly not yet delivered |
|---|---|---|
| Universal Money | `LinkedAccountController`, `linked_financial_accounts`, Android `UniversalMoneyPanel`; connection-request lifecycle, consent scopes, revocation, freshness-aware balance summary | Certified CBE/telebirr/M-PESA/bank API adapters, customer-authorized OAuth/consent handshakes, live sync, transaction aggregation, payment initiation and intelligent routing |
| SmartPay | `SmartPayController`, `BudgetController`, Android `SmartPayPanel`, `BudgetPanel`, `SmartPayAssistantPanel`; English/Amharic/Afaan Oromo/Tigrinya rule-based queries and Android speech-to-text | Generative AI model, TTS, broad natural-language understanding, AI tool orchestration, reminders, forecasts and external-account analysis |
| SafePay | `SafePayController` and Android `SafePayPanel`; heuristic urgency/credential/scam-signal screening | Trusted recipient directory, verified identity/payment destination, live fraud intelligence, model governance and independent efficacy testing |
| Conditional Payments | `ConditionalPaymentController`; immutable agreement terms, hashed one-time seller invitation, acceptance/cancellation audit; Android agreement workspace | Authorized escrow/custody partner, funds held/released/refunded, delivery confirmation, dispute adjudication and buyer-protection guarantees |
| Global QR | `MerchantQrController`, `merchant_qr_codes`; organization-scoped signed NEXAPAY merchant request QR, expiry/revocation, scan counter, authenticated resolution; Android ZXing generation and scanner flow | Ethiopian national interoperable QR specification/participant integration, scheme certification, payment initiation/confirmation, refunds, settlement reconciliation and national-scheme compliance |
| FamilyBank | `FamilyBankController`; household spaces, owner/adult/child roles, email-bound invitation tokens, shared budgets; Android FamilyBank panel | Deposit accounts, allowances with actual money movement, bank-linked funding, identity verification and regulated family accounts |
| MerchantOS | `MerchantInventoryController`, `MerchantSalesOrderController`, `MerchantCreditController`; stock movement, draft orders, stock reserve/release, organization-scoped receivables charge/payment entries with audit logging and Chapa test checkout; Android inventory/order/receivables panels | Complete POS, tax and discount engine, PDF invoices, refunds/returns, accounting postings, customer/supplier CRM, multi-branch controls and full reporting |
| Smart Savings | `SavingsGoalController` and Android `SavingsGoalsPanel`; self-reported progress | Regulated deposit account, bank-linked funding, automated transfers and provider-backed balances |
| Supporting features | Ledger posting service, Chapa test checkout, payment history, owner-issued one-time device activation (10-minute expiry, SHA-256 hash, single-use), revocable 90-day Sanctum device sessions, in-app notifications and Docker deployment foundation | Production payment processing, settlement/reconciliation controls, FCM/SMS/email delivery, compliance case management, production web admin and independent certification |

**External integration truth:** bank/mobile-money account access is unavailable until providers authorize NEXAPAY and credentials/certification exist. Chapa remains test-mode only. Push notifications are not enabled. Conditional Payments stores agreement records only; no escrow funds are accepted. FamilyBank stores household budgets only; no deposits or transfers are performed. Do not replace these boundaries with fabricated balances, payments or status claims.

## Traceability
For every feature, future artifacts must capture its exact ID and source description, user problem/evidence, requirements, legal and partner dependencies, UX journey and failure states, security/privacy controls, acceptance criteria, test evidence, release generation and status.

## Critical boundaries
- Universal Money aggregation does not mean NEXAPAY holds or pools funds.
- AI may interpret, explain and prepare instructions; deterministic services enforce authorization and limits.
- Conditional Payments cannot hold funds without a legally authorized partner or approved structure.
- Global QR must align with applicable national scheme/provider rules.
- Smart Savings goal tracking is distinct from accepting deposits.
- TapPay requires issuer/network/tokenization/terminal ecosystem approval.
- Financial Autopilot is a permission-controlled workflow engine, not an unconstrained agent with access to money.
- International transfers and FX are jurisdiction- and partner-dependent.

The supplied master blueprint remains the detailed description source for every ID. This index does not replace those specifications.

## D-093 implementation tracking rule

Foundation components may support multiple feature IDs, but do not mark a feature complete by inference. Update each ID only when its exact blueprint definition, user journey, dependencies, security/privacy controls, acceptance tests and release evidence are traceable. Current foundations do not reduce the 12-system / 136-ID scope.
