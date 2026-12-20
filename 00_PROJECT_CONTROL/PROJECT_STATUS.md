# NEXAPAY Project Status

**Last updated:** 20 December 2026  
**Current phase:** D-093 full application implementation in progress. PRs #108–#118 are merged (device-session security, notification inbox, Universal Money balance summary, payment history, FamilyBank, conditional agreement records, merchant sales orders with Chapa test checkout, and multilingual SmartPay assistant). PR #119 adds Docker deployment infrastructure and is in CI. All 136 blueprint feature IDs remain open until individually mapped to acceptance criteria and verified.
**Verified implementation now on main:**
- Laravel API: organization registration/login; device-session listing/revocation; staff invitations and access controls; tenant-scoped double-entry ledger; Chapa test checkout, payment history and webhook verification; SafePay heuristic screening; SmartPay ledger spending, budgets and deterministic four-language assistant intents; savings goals; merchant inventory, sales orders and stock reserve/release; linked-account consent/revocation requests and freshness-aware balance aggregation; FamilyBank spaces/invitations/shared budgets; conditional-payment agreement records; in-app notifications.
- Android: Kotlin/Compose dashboard with Money, Safety, Plan, Business and Alerts workspaces; sign-in/registration, encrypted sessions, API URL/health configuration, ledger, payment checkout/history, Universal Money, SafePay, SmartPay spending and assistant (English/Amharic/Afaan Oromo/Tigrinya with speech-to-text), budgets, savings goals, FamilyBank, conditional agreements, merchant inventory/orders, device-session controls and notification inbox. Version name remains 0.7.0 until the next release build.
- Conditional Payments records agreements only. FamilyBank records household membership/budgets only. Merchant orders reserve stock and can use Chapa test checkout; tax, PDF invoices, refunds and settlement accounting are not yet complete.
- Universal Money totals only provider-confirmed current balances and keeps currencies separate. No live bank/mobile-money adapter is connected.
- External services: Chapa is test-mode only. telebirr, M-PESA, AddisPay, Fayda, FCM, SMS and FX remain disabled until authorized access, credentials and verified contracts exist.
- Local phone testing: a Windows PowerShell local API launcher is included but has not been executed on the founder's computer. No cloud API host is deployed.
- CI evidence: backend tests and Android debug builds passed for merged PRs #108–#118. These are automated tests/builds, not independent QA or security certification.
**Next execution gate:** complete Docker configuration/image validation, then bump Android version and generate a fresh installable APK from merged main. Live login still requires a reachable deployed API host; the local launcher has not been run on the founder's device.
**Implementation authorization:** D-093 authorizes full application development across all 12 systems and 136 feature IDs, superseding D-023's blanket internal restriction on UI, backend and persistence. External legal, regulatory, provider, security, accounting and production-funds gates remain in force.

## Current delivery boundaries (20 December 2026)

- The Android client is still an incrementally implemented application, not a complete release of all 12 systems. Passing CI proves only the tested code paths and build, not production readiness.
- Bank/mobile-money provider APIs are not connected. Universal Money connection requests do not access accounts or return real balances; the summary correctly remains empty until authorized provider sync supplies verified data.
- Chapa is configured as a test-mode adapter only. No production credentials, provider contract, settlement certification or live money movement is available.
- SmartPay provides deterministic ledger reporting, budgets and rule-based English/Amharic/Afaan Oromo/Tigrinya intents with speech-to-text. No generative AI model or TTS is connected.
- SafePay is heuristic screening, not recipient verification or a guarantee against fraud.
- Conditional Payments stores agreement records only; no escrow, custody, funds release/refund or dispute adjudication is enabled.
- FamilyBank provides household membership and budgets only; no deposits or money transfers are enabled.
- Merchant sales orders reserve stock and can use Chapa test checkout; taxes, PDF invoices, refunds/returns and settlement reconciliation are incomplete.
- Notifications currently provide an in-app inbox. FCM/SMS/email delivery is not configured.
- No production API host, signed production APK, iOS app, web/admin portal or independent security/accounting certification is complete.

## Verified implementation baseline

| Area | Status | Note |
|---|---|---|
| Product name | DRAFT | NEXAPAY is a working name; legal/trademark/domain clearance not verified. |
| Initial market | PROPOSED | Ethiopia-first. |
| Full feature scope | BASELINED IN SOURCE | Twelve product systems and 136 permanent feature IDs remain preserved in the master blueprint. |
| Customer discovery | UNVALIDATED | D-013 interview waiver remains; demand, usability and willingness to pay are not validated. |
| Provider research | DESK RESEARCH + LIMITED TEST ADAPTER | Official docs researched; Chapa test adapter implemented. No provider contract, production credentials or partner access confirmed. |
| Legal/regulatory assessment | INITIAL ISSUE-SPOTTING | Qualified Ethiopian legal opinion still required. |
| Business model | DRAFT | Desk-based hypothesis; not validated or forecast. |
| System architecture | IMPLEMENTATION BASELINE | Laravel API, PostgreSQL target, Android Kotlin/Compose and external service adapters; further ADR/security review remains. |
| Database and financial ledger | PARTIALLY IMPLEMENTED | Tenant-scoped ledger foundation, accounts, journal posting and read APIs exist; accounting, reconciliation and operational controls require further review. |
| Backend/API | IN PROGRESS | Auth, organization, staff, ledger and payment-provider API surfaces implemented with automated tests. |
| Android application | IN PROGRESS | Auth, API configuration/health, dashboard, provider checkout, staff invitation/management and initial ledger workspace. Not the complete product. |
| Web/admin application | NOT STARTED | Remains in D-093 scope. |
| External integrations | PARTIAL / TEST ONLY | Chapa test adapter; other provider/service configs disabled pending credentials, onboarding and verified contracts. |
| Local development API | PREPARED, NOT RUN ON FOUNDER DEVICE | Windows PowerShell launcher and setup guide merged. |
| Production deployment | NOT STARTED | No deployed production API, domain, managed database, backups or operations environment. |
| CI evidence | PASSED | Backend tests and Android debug APK builds pass in GitHub Actions. No independent QA or security certification. |
| Licenses/approvals | NONE CONFIRMED | Must not be represented as obtained. |

## Stage dashboard

| Stage | Name | Status |
|---:|---|---|
| 0 | Project initialization and governance | BASELINE ESTABLISHED |
| 1 | Product discovery | OPEN — demand and willingness to pay unvalidated |
| 2 | Market and competitor research | PARTIAL — desk evidence only; no provider outreach or hands-on competitor validation |
| 3 | Regulatory/legal/compliance feasibility | OPEN — counsel opinion and regulator clarification outstanding |
| 4 | Business model and financial feasibility | PRELIMINARY DESK-BASED MODEL |
| 5 | Product requirements and scope | FULL 12-SYSTEM / 136-ID SCOPE PRESERVED; implementation traceability continues |
| 6 | User journeys and service design | DRAFTS; validation pending |
| 7 | UX/UI and design system | IMPLEMENTATION IN PROGRESS; full design review pending |
| 8 | System architecture | IMPLEMENTATION BASELINE; specialist review pending |
| 9 | Database and financial ledger engineering | PARTIALLY IMPLEMENTED; further schema/accounting review required |
| 10 | Security, privacy and operational risk | REQUIREMENTS AND IMPLEMENTATION IN PROGRESS; independent review pending |
| 10A | Cross-stage readiness review | INTERNAL DESK REVIEW COMPLETED; external reviews pending |
| 11 | Backend development | IN PROGRESS — auth, staff, ledger and payment API foundations |
| 12 | Android application | IN PROGRESS — auth, connectivity, checkout and staff management |
| 13 | iOS application | NOT STARTED |
| 14 | Web dashboards and administration | NOT STARTED |
| 15 | External integrations and partner certification | PARTIAL — Chapa test adapter; other providers gated/placeholders |
| 16 | Quality assurance and testing | AUTOMATED BACKEND/ANDROID CI PASSES; independent QA pending |
| 17 | Deployment and production operations | LOCAL DEVELOPMENT SETUP PREPARED; production not started |
| 18 | Pilot, launch and continuous improvement | NOT STARTED |

**Historical record note:** P-01–P-78 below document the earlier synthetic-prototype and research phase. Their former D-023 restrictions are superseded by D-093 for internal application engineering only. Their external legal, provider, security, accounting and production safeguards remain active.

## Readiness review findings

The internal cross-document review is recorded in [Pre-Implementation Readiness Review](../11_READINESS_REVIEW/PRE_IMPLEMENTATION_READINESS_REVIEW.md). It is not a legal opinion, independent security audit, accounting opinion or customer validation.

Critical closure items include:
1. Ethiopian legal/privacy assessment of actual data roles, lawful basis, local storage, transfers, vendors, retention and any regulated activity.
2. Complete hosting, backup, logging, support and subprocessor data-location map.
3. Identity, session, recovery and tenant authorization design.
4. Physical database constraints, idempotency, concurrency and audit integrity.
5. Safe import/export pipeline and deterministic matching acceptance criteria.
6. Backup/restore objectives and tested recovery.
7. Named incident owners and tabletop exercise.
8. Independent security, backend/database and specialist accounting review.

## Prototype milestone record

- **P-01–P-05:** bounded local synthetic reconciliation engine and adversarial/scenario tests.
- **P-05 exact-source verification:** fetched current `engine.py` and `test_engine.py` from `main`, copied without intentional edits into an isolated temporary directory and ran `python -m unittest -v`; **42 passed, 0 failed**. No GitHub Actions/CI or independent QA was performed.
- **P-06:** conceptual payment, provider-event, settlement-batch, settlement-line, allocation, fee, refund and reversal model. Documentation only.
- **P-07:** 16 adversarial settlement/event scenarios plus property/boundary requirements. Documentation only.
- **P-08:** approved under D-024 and implemented as immutable in-memory settlement batch/line models, deterministic structural validation and explicitly declared synthetic equation checks. Historical pre-P-09 focused harness: 31 passed, 0 failed; this does not verify the later patched snapshot.
- **P-09 verification closure:** GitHub Actions run 50398892476 executed commit `d0ec15a785fc531be7643e6b5c9b4bd9f1c56044` with CPython 3.12.16 using `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`; **78 passed, 0 failed** (43 engine + 35 settlement tests). This is unit-test evidence, not independent QA.

## P-08 implemented boundary

D-024 approved and implementation added only:
- immutable in-memory synthetic settlement batch and line concepts;
- integer minor-unit amount validation;
- explicit synthetic source namespace and scoped duplicate findings;
- batch/line parent and currency consistency validation;
- fixture-declared arithmetic checks only;
- deterministic, side-effect-free validation results and focused tests.

It does not implement payment linking, allocation, allocation ceilings, fee calculations, accounting, provider event lifecycle, imports, persistence, UI, APIs, network, provider integrations or real-data handling. See the complete proposal for acceptance criteria and exclusions.

## Non-negotiable guardrails

- D-093 authorizes full internal application development across all 12 systems and 136 feature IDs, including UI, backend/API, database/persistence, web/admin, security, testing and deployment engineering.
- Synthetic data remains the default for development and CI. Never commit real credentials, private keys or fabricated real-person financial records.
- No live money movement, custody, safeguarding, settlement execution, production provider connection, customer financial-data processing or public financial production release without applicable Ethiopian legal/regulatory clearance, provider agreements and credentials, certification, and independent security/accounting review.
- A provider documentation page or disabled environment placeholder does not mean an API is connected.
- A provider-confirmed payment state is not proof of settlement or a ledger posting.
- Never collect customer bank passwords, PINs or OTPs as a substitute for authorized provider APIs.
- Local SQLite/API tooling is for synthetic development only; production requires hardened PostgreSQL hosting, HTTPS, secrets management, backups, monitoring, incident response and tested recovery.
- Preserve all 12 long-term systems and 136 feature IDs. Do not silently narrow the product scope.
- Do not report a feature, deployment, connection or test as complete without verifiable evidence.
- Legal/privacy, independent engineering/security, accounting and operational reviews remain mandatory before real-data processing, regulated activity, external pilot or production.
## Legal and external-review gate

Founder deferred legal engagement; it was not waived. Qualified Ethiopian legal/privacy review remains mandatory before real-data processing, external pilot, provider integration, regulated activity or public release. Independent engineering, security, operations and accounting reviews remain required before any persistent multi-user service or operational use. No prototype milestone closes the P0/P1/P2 items in NXP-CLP-001.

## Historical P-10 next-decision record

This was the next decision at the end of the earlier P-10 prototype phase. It is preserved for audit history and is superseded for current application engineering by D-093.

## P-10 milestone — settlement allocation rules and scenarios
- **Status:** DOCUMENTATION COMPLETED; NO IMPLEMENTATION AUTHORIZED.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P10_SETTLEMENT_ALLOCATION_RULES_AND_SCENARIOS.md` (NXP-PROT-014 v0.1).
- **Contents:** precise amount vocabulary; provider-independent invariants; conceptual allocation lifecycle; 16 allocation/refund/reversal/duplicate/correction scenarios; exception taxonomy; unresolved provider and accounting decisions; acceptance criteria for any future proposal.
- **Key controls:** no allocation from amount/time coincidence; currency isolation; integer minor units; payment-side and line-side ceilings; no silent clamping; preserve gross/fees/adjustments/net separately; append-only corrections; allocation is not an accounting entry or proof that NEXAPAY moved funds.
- **Next gate:** Any implementation proposal must first define source-specific eligible and allocatable amounts, evidence/identity scope, partial allocation behavior, refund/reversal semantics and review/override rules. A separate founder approval is required before code.
- **Boundary:** D-023/D-024 unchanged. No allocation code, payment linking, fees, accounting, imports, persistence, UI, APIs, provider integration, real data, payment initiation, funds movement, pilot or production.


## P-11 milestone — synthetic allocation engine implementation proposal
- **Status:** PROPOSAL PREPARED; FOUNDER APPROVAL REQUIRED BEFORE CODE.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P11_SYNTHETIC_ALLOCATION_ENGINE_IMPLEMENTATION_PROPOSAL.md` (NXP-PROT-015 v0.1).
- **Proposed scope:** Pure-Python, offline, in-memory synthetic allocation model; explicit evidence-based obligation-to-line links; partial allocations; separate obligation and settlement-line ceilings; deterministic balances; duplicate/replay protection; append-only correction semantics only if explicitly included in approval; adversarial tests.
- **Critical safeguards:** No amount/time-only inference; no implicit eligible/allocatable amount derivation; no clamping, rounding or netting; no cross-currency allocations; proposal and acceptance are separate; accepted allocations cannot exceed either ceiling.
- **Next gate:** Founder must explicitly approve this exact bounded proposal and a new decision must be recorded before implementation.
- **Boundary:** D-023/D-024/D-025 unchanged. No P-11 code, payment linking based on inference, fee calculation, accounting, imports, persistence, UI, APIs, provider integration, real data, payment initiation, funds movement, external pilot or production.


## P-11 implementation — verification pending
- **Founder authorization:** D-027 approved exact NXP-PROT-015 v0.1 implementation scope.
- **Implemented files on main:** `allocation_models.py`, `allocation_validation.py`, `allocation_engine.py`, `test_allocation.py`.
- **Implemented behavior:** immutable synthetic allocation models; explicit eligible/allocatable declarations; explicit evidence; positive integer minor-unit amounts; currency checks; partial allocations; dual ceilings; proposal/acceptance separation; snapshot fingerprint/stale proposal rejection; duplicate IDs/idempotency handling; append-only supersession/correction; P-08 settlement structure validation.
- **Verification:** Full GitHub Actions run for the P-11 implementation snapshot has not yet been retrieved. Do not mark P-11 verified or claim a passing test count until CI is confirmed.
- **Open verification PR:** #4, created to trigger the complete suite; status/checks must be inspected before closure.
- **Next gate:** Fix any CI or review findings, rerun the full suite on the exact final commit, then record actual test count and commit SHA.
- **Boundary:** D-023 remains in force. No real data, imports, persistence, database, API, UI, authentication, network, provider integration, fee calculation, accounting, payment initiation, funds movement, pilot or production. D-023/D-024/D-025 remain unchanged.


## P-11 verification closure — 19 December 2026
- **Status:** VERIFIED BY AUTOMATED CI; independent adversarial review remains the next engineering activity.
- GitHub Actions run **50402650129** passed on tested PR head `b16cc2921d6c5f898ffc04e77f919fe59c38af5a`.
- Complete command: `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`.
- **109 tests passed; 0 failed.**
- PR #4 was squash-merged to `main` as `79c700daaa24a4058a79319524dd9bacda27e692`.
- The test result verifies the tested PR head snapshot. It does not constitute independent QA, provider validation, accounting approval, security assurance, legal clearance or production readiness.
- P-11 remains within D-027 and D-023: offline, local, in-memory, synthetic-only. No imports, persistence, database, network, API, UI, authentication, provider integration, real data, payment initiation, funds movement, pilot or production.

## P-12 next milestone — adversarial review of P-11
- **Scope:** documentation-only source review of allocation models, validation, engine and tests; identify correctness, robustness, determinism and test-coverage gaps.
- **No code changes are authorized by this milestone.** Any corrective implementation beyond D-027 requires a narrowly scoped proposal and separate founder approval.
- See `12_SYNTHETIC_PROTOTYPE/P12_ADVERSARIAL_ALLOCATION_ENGINE_REVIEW.md`.

## P-12 adversarial source review — completed, documentation only
- Artifact: `12_SYNTHETIC_PROTOTYPE/P12_ADVERSARIAL_ALLOCATION_ENGINE_REVIEW.md` (NXP-PROT-017 v0.1).
- Review identified six findings: proposal metadata/provenance trust (HIGH); supersession graph and lineage validation (HIGH); malformed evidence input (MEDIUM); malformed snapshot fail-closed handling (MEDIUM); decision-sequence/history invariants (MEDIUM); outcome taxonomy and public API contract (LOW).
- P-12 review does not authorize code changes. Corrective implementation requires a separate founder approval.
- **Next gate:** prepare a narrow corrective implementation proposal addressing P12-01 through P12-06; do not modify executable code until approved.


## P-13 — allocation engine corrective implementation
- **Founder authorization:** D-028 approves exact NXP-PROT-018 v0.1.
- **Implementation:** In progress on branch p13-allocation-corrections.
- **Authorized corrections:** Internal proposal/provenance recomputation; acyclic single-successor correction lineage with identity preservation; strict evidence-reference types; fail-closed malformed snapshot handling; append-only sequence validation; active allocation dual-ceiling checks; explicit idempotent replay outcome.
- **Tests added:** Provenance tampering, evidence types, malformed snapshots, self/cyclic/multiple-successor lineage, identity changes, sequence ordering, historical ceilings and correction-chain behavior.
- **Verification:** Pending full-suite CI on the exact P-13 pull-request head. Do not claim P-13 verified until the run is inspected.
- **Boundary:** D-023/D-028 only. Offline, local, in-memory, invented synthetic data. No imports, persistence, database, API, UI, authentication, network, provider integration, fees, accounting, payment initiation, funds movement, external pilot or production.


## P-13 — automated verification closure
- **Status:** Full-suite automated CI passed on 19 December 2026; founder review of the completed diff remains open.
- GitHub Actions run **50405175553** (run #31), tested head `bf76fe2e20b3747d8fec9e6954d3f8f577e5ed1a`.
- Ubuntu 26.04.1 / CPython 3.12.16.
- Command: `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`.
- **126 tests passed; 0 failed.**
- This is automated unit-test evidence, not independent QA, security assurance, accounting approval, provider validation, legal clearance or production readiness.
- **Next gate:** Founder review of PR #6 diff and verification evidence. Do not merge until that review decision is made.
- D-023/D-028 remain in force; offline, local, in-memory, invented synthetic data only.


## P-13 — merge completed
- **Status:** MERGED to main on 19 December 2026.
- Pull request: #6; squash merge commit: `2e90055538bfa3575ba2568d3650bd5eb7d33b00`.
- Tested PR head: `3381adc54f900b969128df84ca744be5257e7562`.
- GitHub Actions run #33 (`50405344196`) and run #32 (`50405311356`) both completed successfully for the exact PR head. Full suite: 126 passed, 0 failed.
- PR #6 is closed and merged. No unresolved inline review threads were present at merge time.
- This closes the P-13 implementation gate only. It does not close legal, provider, security, accounting, operational or production-readiness gates.
- D-023 remains in force: offline, local, in-memory, invented synthetic data only.


## P-14 — adversarial review of merged P-13

- **Status:** SOURCE REVIEW COMPLETED; DOCUMENTATION ONLY.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P14_ADVERSARIAL_REVIEW_OF_P13.md` (NXP-PROT-020 v0.1).
- Reviewed the merged P-13 allocation models, validator, engine, tests and P-08 settlement interfaces on `main`.
- **P14-01 — MEDIUM:** a multi-generation correction can resurrect a superseded ancestor in the temporary balance snapshot, understating available capacity and incorrectly rejecting a valid correction.
- **P14-02 — MEDIUM:** historical snapshot validation does not enforce idempotency-key uniqueness or verify stored allocation payload fingerprints against the entry's own request-equivalent fields. Corrupted/manually assembled history can therefore cause ambiguous or false replay classification.
- P-14 made no executable code or test changes and did not run a new CI job. The 126/126 CI result remains tied to the exact P-13 PR head, not this review.
- **Next gate:** prepare a narrow P-15 corrective implementation proposal with exact files, invariants, adversarial tests and exclusions. Separate explicit founder approval is required before code.
- **Boundary:** D-023 unchanged. Offline, local, in-memory, invented synthetic data only; no real data, imports, persistence, database, API, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, funds movement, external pilot or production.


## P-15 — allocation correction and historical provenance integrity

- **Founder authorization:** D-029 approves NXP-PROT-021 v0.1 exactly as scoped. Implementation is authorized; merge is not.
- **P15-01 implementation:** allocation totals are calculated from active history while excluding only the active correction target. The historical snapshot is never rebuilt by deleting a correction node, preventing ancestor resurrection.
- **P15-02 implementation:** snapshot validation checks historical idempotency-key uniqueness (ALLOC-036) and reconstructs each historical request to verify its SHA-256 payload fingerprint (ALLOC-037). Invalid history blocks proposal and acceptance without mutation.
- **Replay contract:** exact replay after a later correction may return the original superseded entry as historical evidence; it is not counted as active.
- **Tests:** regression coverage added for three-generation corrections, dual-ceiling rejection, duplicate keys, forged/altered historical payloads, fail-closed behavior, historical replay and deterministic findings.
- **Verification:** GitHub Actions run #39 (50407485670) passed on PR head aca6cdfb70bde95d9c83ceabfaf5f3bad2705810: Ubuntu 26.04.1, CPython 3.12.16, 135 passed, 0 failed. Final-head rerun #40 (50407601244) also passed on PR head ac854379d91ee4fbbf6dfd6d3da7b9c2e5820910: Ubuntu 26.04.1, CPython 3.12.16, 135 passed, 0 failed. The later current-branch changes were documentation-only; the final tested executable/test snapshot remains the same.
- **Merge:** founder separately approved merge; PR #9 squash-merged on 19 December 2026 as `14094657ae931db827ca97058d9450f2e74c905f`.
- **Boundary:** D-023 remains in force. Offline, local, in-memory, invented synthetic data only; no real data, imports, persistence, database, APIs, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, funds movement, external pilot or production.


## P-15 — merge closure

- **Status:** MERGED TO MAIN on 19 December 2026 after separate founder approval.
- **Pull request:** #9, squash merge.
- **Merge commit:** `14094657ae931db827ca97058d9450f2e74c905f`.
- **Verified CI:** GitHub Actions run #40 (50407601244), Ubuntu 26.04.1 / CPython 3.12.16, **135 passed / 0 failed** on executable/test head `ac854379d91ee4fbbf6dfd6d3da7b9c2e5820910`. Subsequent differences were documentation-only.
- **Scope:** P-15 authorized allocation engine, validator and tests plus evidence/control documentation only.
- **Boundary:** D-023 remains in force. No real data, imports, persistence, database, APIs, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, funds movement, external pilot or production is authorized.


## P-16 — combined synthetic allocation subsystem adversarial review

- **Status:** INTERNAL SOURCE REVIEW COMPLETED; DOCUMENTATION PR #10 MERGED to `main` as `ff39211ec7aae541e8228c943796aa1a220f0fd7`.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P16_ADVERSARIAL_REVIEW_OF_COMBINED_ALLOCATION_SUBSYSTEM.md` (NXP-PROT-024 v0.1).
- **Baseline:** P-15 merge commit `14094657ae931db827ca97058d9450f2e74c905f`; P-16 PR #10 head CI run #45 (`50409046895`) passed the complete 135-test suite, 0 failed (Ubuntu GitHub-hosted runner, CPython 3.12.16). The PR changed documentation only; this is a regression check, not independent validation of findings.
- **Findings:** P16-01 evidence reference is only a caller-supplied non-empty string and is not verified against source records or an evidence authority; P16-02 decision reason is free-form despite P-11's controlled-code requirement; P16-03 accepted allocation history does not retain the obligation record version; P16-04 standalone P-08 validator can raise on malformed inputs; P16-05 active-allocation helper assumes prior snapshot validation.
- **No code changes:** No executable files, tests, workflows or product behavior changed.
- **Next:** Prepare P-17 proposal with exact scope, tests and exclusions. P-17 implementation requires separate explicit founder approval.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, persistence, APIs, provider integration, payment initiation, funds movement, pilot or production.


## P-17 milestone — corrective implementation for P-16 findings

- **Founder approval:** D-031 approves exact proposal NXP-PROT-025 v0.1 for bounded synthetic implementation.
- **Implementation PR:** #12, squash-merged to `main` as `606b847ac17eb9e17cd6ef241d273c5dfbad18f7`.
- **P16-01:** Added immutable EvidenceAssertion binding obligation, batch, line, namespace, currency and obligation record version. It remains a caller assertion; external evidence authenticity/truth/authority is not verified. No settlement-line source version exists in the current model.
- **P16-02:** Added a controlled reason-code allowlist; only explicit_evidence is currently permitted.
- **P16-03:** Accepted allocation entries preserve obligation record version; fingerprints and historical validation bind it to the evidence assertion.
- **P16-04:** Standalone settlement validator now returns structured error findings for malformed collections and elements.
- **P16-05:** active_allocations() validates snapshot history and fails closed on structural errors.
- **Verification:** GitHub Actions run #52 (50411836804) on PR head 4b27183f9fa88b078a38bdeb6cf3561b3f6418f7: Ubuntu 26.04.1, CPython 3.12.16, **148 passed, 0 failed**. CI pull-request merge commit: 49a439d56d7c7435c12f7fe86bc37b991119535b.
- **Review:** Changed-file scope is limited to six synthetic prototype files plus the decision log; no inline review threads. This is internal source review and automated unit-test evidence, not independent QA or production assurance.
- **Artifacts:** P17_CORRECTIVE_IMPLEMENTATION_PROPOSAL.md, P17_IMPLEMENTATION_REPORT.md, P17_TEST_RESULTS.md.
- **Boundary:** D-023 unchanged. No real data, persistence, external evidence verification, network, provider integration, API/UI/service, authentication, fees, accounting, payment initiation, funds movement, external pilot or production.


## P-18 — adversarial review of merged P-17

- **Status:** INTERNAL SOURCE REVIEW COMPLETED; documentation only.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P18_ADVERSARIAL_REVIEW_OF_P17.md` (NXP-PROT-028 v0.1).
- **Baseline:** P-17 merge commit `606b847ac17eb9e17cd6ef241d273c5dfbad18f7`.
- **Outcome:** Confirmed the five P-17 corrections and preservation of P-13/P-15 safeguards in reviewed paths. No P-17 regression was identified.
- **Residual limitations:** Evidence reference remains opaque to the engine and caller-asserted, not independently verified; redundant Iterable import; controlled decision vocabulary currently contains one value. No code changes authorized or made.
- **Next:** P-19 documentation-only contract clarification of synthetic evidence assertions and decision-reason semantics.
- **Boundary:** D-023 unchanged. No real data, persistence, external evidence verification, network, provider integration, payment initiation, funds movement, pilot or production.


## P-18 merge closure and P-19 contract clarification

- **P-18 PR:** #13, squash-merged to `main` as `e7a0a35f3cf37587d3651a6f610a177151e03628` on 19 December 2026 after exact-head GitHub Actions run #59 succeeded.
- **P-18 artifact:** `12_SYNTHETIC_PROTOTYPE/P18_ADVERSARIAL_REVIEW_OF_P17.md` (NXP-PROT-028 v0.1).
- **P-19 status:** Documentation-only contract clarification prepared on branch `p19-evidence-contract-clarification`; PR #14 open; exact-head CI run #61 passed on head 519ce5fff7afeb96b546657d5e44c61152c0f7e2.
- **P-19 artifact:** `12_SYNTHETIC_PROTOTYPE/P19_SYNTHETIC_EVIDENCE_ASSERTION_CONTRACT.md` (NXP-PROT-029 v0.1).
- **Contract:** Defines accepted evidence as a caller-supplied synthetic assertion with modeled bindings; explicitly states that the opaque evidence reference is not independently resolved or verified; documents the sole current reason code `explicit_evidence`; lists future real-data provenance, authority, integrity, lifecycle, audit, privacy, legal and independent-review prerequisites.
- **No runtime changes:** No executable code or tests changed. P-19 does not add evidence objects, reason codes, actor identities, integrations, persistence, or external verification.
- **Boundary:** D-023 remains controlling: offline/local/in-memory invented synthetic data only. No real data, imports, persistence, APIs, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, funds movement, pilot or production.


## P-19 — synthetic evidence assertion contract clarification — CLOSED
- **Status:** MERGED to `main` as documentation-only PR #14.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P19_SYNTHETIC_EVIDENCE_ASSERTION_CONTRACT.md` (NXP-PROT-029 v0.1).
- **Merge commit:** `20933a66da145c40ecfa4dace5b46177922fc788`.
- **Verification:** Exact PR-head GitHub Actions run #62 (50463167837) succeeded on `11dbe3b9ef10c075c89cd3ff0c8ceb565e059303`.
- **Outcome:** Caller-supplied assertion semantics, opaque reference limitation, single current reason code and future prerequisites are explicitly documented. No executable code or tests changed.
- **Boundary:** D-023 remains controlling; synthetic/offline/in-memory only.

## P-20 — synthetic evidence record resolution proposal
- **Status:** IMPLEMENTATION AUTHORIZED under D-033; verification and merge gates remain open.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P20_SYNTHETIC_EVIDENCE_RECORD_RESOLUTION_PROPOSAL.md` (NXP-PROT-030 v0.1).
- **Purpose:** Propose typed, immutable synthetic evidence records and deterministic reference resolution inside the in-memory snapshot, to replace opaque-reference-only validation with referential integrity.
- **Trust limitation:** A synthetic record is still caller-supplied invented fixture data. Resolution does not establish authenticity, truth, authority, external existence, provider verification or real-world settlement.
- **Proposed executable surface:** allocation models, allocation validation, allocation engine only if needed for complete fingerprinting, and allocation tests.
- **Implementation:** Immutable typed synthetic evidence records, exact namespace/reference resolution, fail-closed binding validation, ordered snapshot fingerprints and historical assertion resolution.
- **Verification:** Exact PR head `0bb4505c931a56bbd3f3bf2717442b5e283ae2d1`; GitHub Actions run #69 (`50464626005`) succeeded: 161 passed, 0 failed on Ubuntu / CPython 3.12.16. Documentation-updated head also passed run #72 (`50464736194`): 161 passed, 0 failed.
- **Reports:** `12_SYNTHETIC_PROTOTYPE/P20_IMPLEMENTATION_REPORT.md` and `P20_TEST_RESULTS.md`.
- **Review:** Second-pass source/diff review completed; no scope expansion identified. Merge remains pending separate founder approval.
- **Merge:** Separate explicit founder approval required.
- **Boundary:** D-023 unchanged. No real data, imports, persistence, APIs, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, funds movement, pilot or production.

## P-20 merge closure, P-21 review and P-22 implementation

- **P-20:** PR #16 squash-merged to `main` as `d9047a2b034fad98de42d98597aca9d1ec19121c`; final exact-head CI run #74 passed 161/161.
- **P-21:** Internal adversarial source review completed in NXP-PROT-033 v0.1. Findings: P21-01 medium — corrupted dataclass field values can escape controlled validation; P21-02 medium — arbitrary settlement iterable materialization is unbounded; P21-03 low — descriptive evidence kind is unconstrained but unused in decisions; P21-04 low — redundant import.
- **P-22 authorization:** Founder directed implementation of the exact NXP-PROT-034 v0.1 proposal. Recorded as D-035.
- **P-22 implementation:** PR #18 changes only `allocation_validation.py` and `test_allocation.py`. Added field-contract preflight validation and deterministic `ALLOC-045` findings for malformed expected-class records; proposal/acceptance paths fail closed and preserve the original snapshot.
- **P-22 verification:** Exact tested head `62c3b6b7bde509a4119e8ba0ecae0de0e1bb5634`; GitHub Actions run #86 (`50466749823`) passed **164/164** on Ubuntu / CPython 3.12.16.
- **P-22 reports:** `12_SYNTHETIC_PROTOTYPE/P22_IMPLEMENTATION_REPORT.md` and `P22_TEST_RESULTS.md`.
- **Scope boundary:** P21-02 iterable semantics remain deferred. P21-03/P21-04 were not changed. D-023 remains controlling; synthetic/offline/in-memory only.
- **Next gate:** Separate founder merge decision for verified PR #18; the exact changed-file scope and second-pass source/diff review are complete.


## P-22 merge closure and P-23 proposal

- **P-22:** PR #18 squash-merged to `main` as `80286cd6d8ed8bcee6cc199530b34621419b4833` after founder approval.
- **P-22 final verification:** Final PR head `ec968415b3b5d89a494a7eee2ec7fcdd925541fa`; GitHub Actions run #90 (`50466839677`) passed **164/164** tests on Ubuntu / CPython 3.12.16.
- **P-22 scope:** Only `allocation_validation.py` and `test_allocation.py` changed as executable files; reports and project controls were updated. D-023 retained.
- **P-23:** NXP-PROT-036 v0.1 proposal created for P21-02, the unbounded arbitrary-iterable input issue in the P-08 settlement validator.
- **Proposed contract:** exact built-in tuple/list inputs only; maximum 10,000 elements per each of batches, lines and declared equations; reject unsupported and oversized collections before traversal; retain current valid-element diagnostic behavior within the bound.
- **Proposed executable scope:** `settlement_validation.py` and `test_settlement.py` only.
- **Status:** CLOSED — PR #19 squash-merged to `main` as `17bf695848bbfe7d285296c2b6bff133ae47bf64` after explicit founder approval.
- **Final PR-head verification:** GitHub Actions run #104 (`50467642796`) passed **171/171** on `df7f1faf14da697110972c0fe35204d379e58642`; second-pass source/diff review completed; only the two approved executable files changed.
- **Next:** Continue roadmap with remaining review items P21-03 and P21-04, without broadening D-023. D-023 remains controlling.


## P-23 implementation authorization

- Founder approved NXP-PROT-036 v0.1 exactly as proposed on 19 December 2026; recorded as D-037.
- Authorized executable scope: `settlement_validation.py` and `test_settlement.py` only.
- Contract: exact built-in tuple/list inputs; 10,000 elements maximum per collection; pre-traversal size check; stable whole-collection rejection; preserve existing behavior for accepted bounded inputs.
- Implementation and second-pass review completed. Final PR-head run #104 passed 171/171. PR #19 was squash-merged to `main` as `17bf695848bbfe7d285296c2b6bff133ae47bf64` after separate founder approval.


## P-26 — merge and closure

- PR #22 squash-merged to `main` on 19 December 2026; merge commit `c25b61d118ba3a905e09175463ef2a56c61c1028`.
- Exact PR head `8c70ce9a0f2c8963086d698dfe3f658c4e0a6880` passed GitHub Actions run #120 (`50469233414`): 177 passed, 0 failed, 0 errors; Ubuntu / CPython 3.12.16.
- P-26 implementation, documentation, second-pass scope review and exact-head CI are complete. Only the three D-040-authorized executable files changed.
- D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, persistence, integrations, payment initiation, custody, settlement, funds movement, pilot or production.


## P-27 — independent adversarial review of P-26

- **Status:** SOURCE REVIEW COMPLETED; DOCUMENTATION ONLY.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P27_ADVERSARIAL_REVIEW_OF_P26.md` (NXP-PROT-044 v0.1).
- Reviewed the merged P-26 request preflight, request fingerprint helper, proposal/acceptance boundaries, model runtime types and adversarial tests.
- **P27-01 — MEDIUM:** `isinstance` permits subclasses of `AllocationRequest` and `EvidenceAssertion`; overridden attribute access can raise during preflight instead of returning deterministic `ALLOC-046`. Accepted string subclasses may also override equality/hash behavior.
- No executable code or tests were changed. P-26's 177/177 CI result remains valid for its tested commit; this review identifies a new uncovered edge case.
- **Next gate:** Prepare P-28 proposal for P27-01 only. Do not modify executable code until explicitly approved.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, persistence, API/UI, network, cloud, provider integration, payment initiation, custody, settlement, funds movement, pilot or production.


## P-28 — allocation request runtime subclass hardening — CLOSED

- **Status:** IMPLEMENTED, VERIFIED BY AUTOMATED CI, SECOND-PASS REVIEWED AND MERGED TO `main`.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P28_IMPLEMENTATION_REPORT.md` (NXP-PROT-046 v0.1); `P28_TEST_RESULTS.md` (NXP-PROT-047 v0.1).
- **PR:** #25, squash-merged on 19 December 2026; merge commit `d65aaeed72aea6679e9b4daa9d1b3a3ed5857289`.
- **Verification:** GitHub Actions run #137 (`50486501198`) passed **182/182** on reconciled merge-tree commit `8ace74557a3a891beb489ed381b82efc8fa2b75d`, Ubuntu / CPython 3.12.16. The final PR-head update was project-status documentation-only; all three executable files were unchanged from the passing run. No separate push-triggered workflow run was returned for the squash merge commit.
- **Scope:** Exactly three authorized executable files changed: `allocation_validation.py`, `allocation_engine.py`, and `test_allocation.py`, plus directly related project-control and report documentation.
- **Outcome:** P27-01 closed. Exact request/assertion runtime types and supported text types are enforced before unsafe custom behavior; unsupported types produce deterministic `ALLOC-047`; malformed ordinary values retain `ALLOC-046`.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, persistence, APIs, network, provider integration, payment initiation, custody, settlement, funds movement, pilot or production.

## Next milestone

- **P-29:** Documentation-only adversarial source review of the merged P-28 runtime hardening and its interaction with prior P-13/P-15/P-20/P-22/P-26 invariants.
- Review scope: exact-type preflight, all affected request/assertion text fields, proposal and acceptance fail-closed behavior, fingerprint behavior, deterministic findings, snapshot identity, and regression-test adequacy.
- No executable changes are authorized by the review. Any finding requiring code changes must receive a narrow proposal and separate founder approval.
- D-023 remains controlling; preserve all 12 product systems and 136 feature IDs.


## P-29 — adversarial review of merged P-28 — COMPLETED

- **Status:** INTERNAL SOURCE REVIEW COMPLETED; DOCUMENTATION ONLY.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P29_ADVERSARIAL_REVIEW_OF_P28.md` (NXP-PROT-048 v0.1).
- **Baseline:** P-28 merge commit `d65aaeed72aea6679e9b4daa9d1b3a3ed5857289`.
- **Finding:** P29-01 — MEDIUM. The outer `AllocationProposal` object is accepted using `isinstance` and its `request` attribute is read before exact proposal runtime type is established. A hostile proposal subclass can raise during acceptance preflight.
- **Code changes:** None. P-29 does not authorize implementation.
- **Next milestone:** P-30 — prepare a narrow corrective implementation proposal for P29-01 only, with exact file scope, stable rejection contract and adversarial tests. Separate founder approval is required before code.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs; no real data, persistence, APIs, network, provider integration, payment initiation, custody, settlement, funds movement, pilot or production.


## P-30 — allocation proposal container runtime hardening

- **Status:** PROPOSAL PREPARED; FOUNDER APPROVAL REQUIRED BEFORE IMPLEMENTATION.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P30_ALLOCATION_PROPOSAL_CONTAINER_RUNTIME_HARDENING_PROPOSAL.md` (NXP-PROT-049 v0.1).
- **Source finding:** P29-01 — medium; hostile `AllocationProposal` subclasses can execute custom attribute behavior before acceptance preflight.
- **Requested executable scope:** `allocation_engine.py` and `test_allocation.py` only.
- **Requested contract:** Require the exact `AllocationProposal` runtime type before reading proposal fields; reject unsupported subclasses with existing `ALLOC-035`; preserve P-28 request-level `ALLOC-046`/`ALLOC-047` behavior and exact original-snapshot identity.
- **Next gate:** Founder approval of NXP-PROT-049 v0.1 exactly as written. Implementation approval will not authorize merge.
- **Boundary:** D-023 remains controlling; offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.


## P-30 — allocation proposal container runtime hardening — IMPLEMENTED; VERIFICATION IN PROGRESS

- **Status:** IMPLEMENTED ON PR BRANCH; EXACT PR-HEAD RUN #147 PASSED; FINAL DOCUMENTATION-REFRESH CI PENDING.
- **Founder approval:** NXP-PROT-049 v0.1 approved exactly as written on 19 December 2026; D-049.
- **PR:** #26 — `p30-allocation-proposal-runtime-hardening`.
- **Implementation:** Exact `AllocationProposal` runtime type is required before any proposal attribute access in `accept_allocation`; unsupported subclasses are rejected with existing `ALLOC-035`.
- **Executable scope:** Exactly `allocation_engine.py` and `test_allocation.py`.
- **Tests:** Added hostile `__getattribute__`, hostile request-property descriptor, and wrong-type regression tests. Rejections preserve the exact original snapshot object.
- **CI:** Run #145 (`50487347421`) passed **185/185** on code commit `e366bc83351566b9fcd399ea8bba6f3fc5e8b3f2`. Exact PR-head run #147 (`50487469809`) passed **185/185** on `817233157865646796c0a0c8510d489ddfe234e5`, Ubuntu / CPython 3.12.16. Earlier run #144 exposed a missing test import; it was corrected before the passing runs.
- **Reports:** `12_SYNTHETIC_PROTOTYPE/P30_IMPLEMENTATION_REPORT.md` (NXP-PROT-050 v0.1); `P30_TEST_RESULTS.md` (NXP-PROT-051 v0.1).
- **Merge gate:** Separate explicit founder merge authorization remains required after exact final PR-head CI passes.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs; no real data, persistence, APIs, network, provider integration, payment initiation, custody, settlement, funds movement, pilot or production.


## P-30 — merge and closure

- **Status:** IMPLEMENTED, VERIFIED BY AUTOMATED CI, SECOND-PASS REVIEWED AND MERGED TO `main`.
- **PR:** #26, squash-merged on 19 December 2026; merge commit `d4477ead3c97f8adcd828d2c0d2dcc0290d3e341`.
- **Exact-head verification:** GitHub Actions run #149 (`50487539782`) passed on PR head `3c605438404cc5881a36b542fcd29a6962ab0038`: **185 passed, 0 failed, 0 errors**, Ubuntu / CPython 3.12.16.
- **Scope:** Two authorized executable files changed: `allocation_engine.py` and `test_allocation.py`; five directly related documents updated. P-30 closes P29-01.
- **Disposition:** P-30 implementation and merge gate closed. This is not independent security certification, legal/accounting approval, provider validation or production readiness.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only.

## P-31 — adversarial review of merged P-30 — COMPLETED

- **Status:** INTERNAL SOURCE REVIEW COMPLETED; DOCUMENTATION ONLY.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P31_ADVERSARIAL_REVIEW_OF_P30.md` (NXP-PROT-052 v0.1).
- **Baseline:** P-30 squash merge commit `d4477ead3c97f8adcd828d2c0d2dcc0290d3e341`.
- **Finding:** P31-01 — MEDIUM. An exact `AllocationProposal` instance can contain malformed metadata field values. Acceptance compares the snapshot fingerprint before validating the proposal-field contract; hostile comparison methods can raise before controlled rejection.
- **Code changes:** None. P-31 is documentation-only.
- **Next milestone:** P-32 — prepare a narrow proposal to validate all proposal metadata field types before any comparison or other behavior-sensitive operation. No code changes until separately approved.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs; no real data, persistence, APIs, network, provider integration, payment initiation, custody, settlement, funds movement, pilot or production.


## P-32 — allocation proposal metadata runtime contract

- **Status:** IMPLEMENTED, VERIFIED AND MERGED; FOLLOW-UP ADVERSARIAL REVIEW IN PROGRESS.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P32_ALLOCATION_PROPOSAL_METADATA_RUNTIME_CONTRACT_PROPOSAL.md` (NXP-PROT-053 v0.1).
- **Source:** P31-01, medium-priority finding from P-31.
- **Scope requested:** Only `allocation_engine.py` and `test_allocation.py` as executable files; directly related documentation/project-control records only.
- **Required correction:** Validate exact runtime types of every `AllocationProposal` field and nested finding fields before any comparison or behavior-sensitive operation. Malformed metadata returns controlled `ALLOC-035`, preserves exact snapshot identity and does not invoke hostile methods.
- **Approval:** Founder approved implementation and subsequently authorized squash-merge of PR #29. Standing execution delegation is recorded in D-054.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs.

- **Implementation report:** 12_SYNTHETIC_PROTOTYPE/P32_IMPLEMENTATION_REPORT.md (NXP-PROT-054 v0.1).
- **Test record:** 12_SYNTHETIC_PROTOTYPE/P32_TEST_RESULTS.md (NXP-PROT-055 v0.1); exact final PR-head CI run #161 and post-merge run #162 both passed 193/193.
- **PR:** #29 squash-merged; merge commit `37bd68b9de287529202b05aecd850f4b2c955257`.

## P-33 — adversarial review of merged P-32 — COMPLETED

- **Review type:** Internal source review; documentation-only.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P36_ADVERSARIAL_REVIEW_OF_P35.md` (NXP-PROT-060 v0.1).
- **Result:** No new finding; P33-01 closed.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P33_ADVERSARIAL_REVIEW_OF_P32.md` (NXP-PROT-056 v0.1).
- **PR:** #30 documentation updates squash-merged as `e6a722024e2d32deb483daa2b7b5f2e835092e22`.
- **Baseline:** P-32 merge commit `37bd68b9de287529202b05aecd850f4b2c955257`.
- **Finding:** P33-01 — MEDIUM. `isinstance(proposal.request, AllocationRequest)` may execute a hostile non-model object's `__class__` property before the existing exact-type request preflight. This can raise instead of returning a controlled rejection.
- **Next:** Narrow corrective implementation proposal for request-field exact-type dispatch; preserve P-28 `ALLOC-047` classification for request subclasses and P-30/P-32 guards.
- **Boundary:** D-023 remains controlling; synthetic-only scope unchanged.


## P-34 — request-field exact runtime-type corrective proposal — COMPLETED

- **Status:** Implemented, verified and merged through PR #32.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P34_REQUEST_FIELD_EXACT_TYPE_PROPOSAL.md` (NXP-PROT-057 v0.1).
- **Source:** P33-01, unsafe `isinstance` dispatch on an untrusted request field.
- **Executable scope:** `12_SYNTHETIC_PROTOTYPE/allocation_engine.py` and `12_SYNTHETIC_PROTOTYPE/test_allocation.py` only.
- **Correction:** Replace `isinstance` on the untrusted request value with exact `type()` dispatch; preserve `ALLOC-047` for AllocationRequest subclasses and existing `ALLOC-035` for unrelated values; preserve P-28/P-30/P-32 behavior.
- **Verification:** Hostile `__class__` property regression, focused and full test suites, exact-head CI, second-pass diff review. D-054 authorizes routine implementation and verified merge without further approval.
- **Boundary:** D-023 remains controlling; synthetic-only scope unchanged.


## P-35 — hostile request-class dispatch hardening — COMPLETED

- **Source:** P33-01 / NXP-PROT-056 v0.1; scope defined in P-34 / NXP-PROT-057 v0.1.
- **Executable changes:** Only `allocation_engine.py` and `test_allocation.py`.
- **Correction:** Removed `isinstance` from the untrusted request-field dispatch. Exact `type()` dispatch now rejects unrelated values with `ALLOC-035` and preserves `ALLOC-047` for AllocationRequest subclasses.
- **Tests added:** Hostile `__class__` property and plain unrelated request value; existing P-28/P-30/P-32 adversarial tests retained.
- **PR:** #32 squash-merged as `5618961866541fa09e0640e989d5b4842abe7825`.
- **Verification:** Exact PR-head run #170 and post-merge run #171 both passed 195/195, 0 failures, 0 errors, Ubuntu / CPython 3.12.16.
- **Second-pass review:** Exactly two authorized executable files and five directly related documentation/project-control files changed.
- **Boundary:** D-023 and D-054 remain controlling.


## P-36 — adversarial review of merged P-35 — COMPLETED

- **Review type:** Internal source review; documentation-only.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P36_ADVERSARIAL_REVIEW_OF_P35.md` (NXP-PROT-060 v0.1).
- **Result:** No new finding; P33-01 closed.
- **Baseline:** P-35 squash merge commit `5618961866541fa09e0640e989d5b4842abe7825`.
- **Review focus:** Request-value dispatch, hostile `__class__` behavior, subclass `ALLOC-047` preservation, unrelated-value `ALLOC-035`, P-28 request/assertion preflight, P-30/P-32 guards and regression adequacy.
- **Boundary:** D-023 remains controlling; D-054 standing execution delegation applies.


## P-37 — cross-component adversarial review of the allocation snapshot validation boundary — IN PROGRESS

- **Review type:** Internal source review; documentation-only.
- **Baseline:** Current `main` after P-35 merge.
- **Review focus:** P-22 snapshot hardening, exact runtime type boundaries for snapshot containers and nested records, hostile subclasses/descriptors, tuple/list traversal bounds, text-field behavior, historical allocation reconstruction and preservation of P-13/P-15/P-20/P-22/P-23/P-26 invariants.
- **Boundary:** D-023 remains controlling; D-054 standing execution delegation applies.


## P-37 — cross-component adversarial review of allocation snapshot validation — COMPLETED

- **Status:** Internal source review completed; documentation-only.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P37_CROSS_COMPONENT_ALLOCATION_VALIDATION_REVIEW.md` (NXP-PROT-061 v0.1).
- **Findings:** P37-01 MEDIUM — snapshot validation accepts subclasses and dynamic field/container behavior before safe rejection; P37-02 MEDIUM — `propose_allocation` still uses `isinstance` on untrusted requests before P-28 runtime preflight.
- **Next:** P-38 narrow corrective proposal for exact snapshot/record/container/text contracts and safe request dispatch in `propose_allocation`.
- **Boundary:** D-023 remains controlling; D-054 standing execution delegation applies.


## P-38 — snapshot and proposal-entrypoint runtime contract corrective proposal — COMPLETED

- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P38_SNAPSHOT_RUNTIME_CONTRACT_PROPOSAL.md` (NXP-PROT-062 v0.1).
- **Sources:** P37-01 and P37-02 from NXP-PROT-061 v0.1.
- **Executable scope:** `allocation_validation.py`, `allocation_engine.py`, and `test_allocation.py` only.
- **Correction:** Exact runtime-type preflight for snapshots, stored record models, nested evidence assertions, tuple collections and built-in text fields; safe request dispatch in `propose_allocation`; safe snapshot fallback in `accept_allocation`.
- **Compatibility:** Preserve ALLOC-030/020/045 classifications, ALLOC-046/047 request behavior, AllocationDecisionReason enum compatibility, settlement input contract and all allocation invariants.
- **Execution:** D-054 authorizes implementation, tests, review and verified merge without another routine approval.
- **Boundary:** D-023 remains controlling; synthetic-only scope unchanged.


## P-39 — exact snapshot and proposal-entrypoint runtime hardening — COMPLETED

- **Source:** P37-01/P37-02, NXP-PROT-061 v0.1; scope P-38/NXP-PROT-062 v0.1.
- **Executable changes:** Only `allocation_validation.py`, `allocation_engine.py`, and `test_allocation.py`.
- **Correction:** Exact snapshot/record/nested assertion types, exact stored tuple/text contracts, safe `propose_allocation` request dispatch, and exact-type snapshot fallback in `accept_allocation`.
- **Tests:** Hostile snapshot/record subclasses, nested assertion subclass, tuple iterator, hostile text methods, enum compatibility, hostile request `__class__`, request-subclass `ALLOC-047`, and invalid-proposal snapshot fallback.
- **PR:** #36 branch `p39-exact-snapshot-runtime-hardening`; initial exact-head run #178 passed 206/206; second-pass review confirms three authorized executable files and five directly related documentation files. Final documentation-refresh CI pending.
- **Boundary:** D-023/D-054 remain controlling.


## P-40 — adversarial review of merged P-39 — COMPLETED

- **Review type:** Internal source/diff review; documentation-only.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P40_ADVERSARIAL_REVIEW_OF_P39.md` (NXP-PROT-065 v0.1).
- **Result:** No new finding; P37-01 and P37-02 closed.
- **Baseline:** P-39 squash merge commit `0999fca2527af9622a1c27e9a878b9b70339fbdb`.
- **Review focus:** Exact snapshot/record checks, nested evidence assertion, tuple/text validation, stable finding-code compatibility, proposal request dispatch, invalid-proposal snapshot fallback, enum compatibility and regression coverage.
- **Boundary:** D-023 remains controlling; D-054 standing delegation applies.


## P-41 — adversarial review of settlement validator element runtime contracts — COMPLETED

- **Status:** Internal source review completed; documentation-only.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P41_SETTLEMENT_VALIDATION_RUNTIME_REVIEW.md` (NXP-PROT-066 v0.1).
- **Finding:** P41-01 MEDIUM — `validate_settlements` accepts model subclasses through `isinstance` and assumes model constructor validation remains authoritative; hostile subclasses or corrupted exact records can raise during dictionary, comparison or sorting operations.
- **Next:** P-42 narrow proposal for exact settlement record types and runtime field validation, limited to `settlement_validation.py` and `test_settlement.py`.
- **Boundary:** D-023 remains controlling; D-054 standing execution delegation applies.


## P-42 — settlement element runtime-contract corrective proposal — COMPLETED

- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P42_SETTLEMENT_ELEMENT_RUNTIME_PROPOSAL.md` (NXP-PROT-067 v0.1).
- **Source:** P41-01, NXP-PROT-066 v0.1.
- **Executable scope:** `settlement_validation.py` and `test_settlement.py` only.
- **Correction:** Exact model type dispatch and runtime field preflight for SettlementBatch, SettlementLine and DeclaredBatchEquation before hashing, traversal, arithmetic, comparisons or sorting.
- **Compatibility:** Preserve P-23 exact tuple/list inputs, 10,000 cap, invalid_input_element behavior, duplicate preservation, deterministic sorting and existing settlement findings.
- **Execution:** D-054 authorizes implementation, tests, review and verified merge without repeated approval.
- **Boundary:** D-023 remains controlling; synthetic-only scope unchanged.


## P-43 — settlement element runtime hardening — COMPLETED

- **Source:** P41-01 / NXP-PROT-066 v0.1; scope P-42 / NXP-PROT-067 v0.1.
- **Executable changes:** Only `settlement_validation.py` and `test_settlement.py`.
- **Correction:** Exact SettlementBatch, SettlementLine and DeclaredBatchEquation types; exact field preflight before downstream operations; P-23 outer tuple/list and 10,000-element bounds unchanged.
- **Tests:** Hostile `__class__`, hostile model subclasses, corrupted batch/line/equation fields, inner tuple subclass and hostile strings.
- **PR:** #40 branch `p43-settlement-element-runtime-hardening`; initial exact-head run #188 passed 212/212; second-pass review confirms two authorized executable files and five directly related documentation files. Final documentation-refresh CI pending.
- **Boundary:** D-023/D-054 remain controlling.


## P-44 — adversarial review of merged P-43 settlement validation — COMPLETED

- **Review type:** Internal source/diff review; documentation-only.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P44_ADVERSARIAL_REVIEW_OF_P43.md` (NXP-PROT-070 v0.1).
- **Result:** No new finding; P41-01 closed.
- **Baseline:** P-43 squash merge commit `e21adbacaa467c40f4f67920932f3cc8c202ba8a`.
- **Review focus:** Exact element dispatch, field contracts, hostile class/string/tuple behavior, P-23 outer collection bounds, invalid element findings, duplicate preservation and equation semantics.
- **Boundary:** D-023 remains controlling; D-054 standing execution delegation applies.


## P-45 — settlement/allocation validator integration review — COMPLETED

- **Review type:** Internal cross-component source review; documentation-only.
- **Baseline:** P-39 merge `0999fca2527af9622a1c27e9a878b9b70339fbdb` and P-43 merge `e21adbacaa467c40f4f67920932f3cc8c202ba8a`.
- **Review focus:** Allocation snapshot record preflight, P-43 settlement element contract, list handoff between validators, ALLOC-025 mapping, P-23 10,000-element cap interaction, and valid settlement/allocation semantics.
- **Boundary:** D-023 remains controlling; D-054 standing execution delegation applies.


## P-46 — allocation correction, replay and history integrity review — COMPLETED

- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P46_ALLOCATION_CORRECTION_REPLAY_REVIEW.md` (NXP-PROT-072 v0.1).
- **Result:** No new finding. Correction lineage, active-history totals, idempotent replay, sequence ordering, historical fingerprints and post-acceptance validation are consistent with existing invariants.

## P-47 — model-constructor runtime-boundary review — COMPLETED

- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P47_MODEL_CONSTRUCTOR_RUNTIME_REVIEW.md` (NXP-PROT-073 v0.1).
- **Findings:** P47-01 MEDIUM — string/integer subclasses can execute methods or comparisons during construction; P47-02 MEDIUM — tuple/list subclasses can execute iteration during normalization; P47-03 MEDIUM — nested-model `isinstance` and decision-reason set membership can invoke hostile behavior.
- **Next:** P-48 proposal to align constructor-time checks with P-39/P-43 exact runtime contracts.

## P-48 — model-constructor runtime-contract corrective proposal — COMPLETED; VERIFIED AND MERGED

- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P48_MODEL_CONSTRUCTOR_RUNTIME_CONTRACT_PROPOSAL.md` (NXP-PROT-074 v0.1).
- **Executable scope:** `settlement_models.py`, `allocation_models.py`, `test_settlement.py`, `test_allocation.py` only.
- **Correction:** Exact built-in scalar/container checks before operations; exact nested EvidenceAssertion checks; safe exact string/enum decision-reason validation.
- **Compatibility:** Preserve exact built-in list/tuple acceptance and list-to-tuple normalization, lowercase currency normalization, AllocationDecisionReason enum support, existing invalid-value exception categories and valid fixtures.
- **Execution:** D-054 authorizes implementation, tests, review and verified merge without further routine approval.
- **Boundary:** D-023 remains controlling; synthetic-only scope unchanged.


## P-49 — model-constructor runtime hardening — COMPLETED; VERIFIED AND MERGED

- Source: P47-01/P47-02/P47-03; scope NXP-PROT-074 v0.1.
- Executable changes: only settlement_models.py, allocation_models.py, test_settlement.py and test_allocation.py.
- Correction: exact built-in scalar/container checks before methods, comparisons, hashing or iteration; exact nested EvidenceAssertion; safe string/enum decision-reason validation.
- Tests added: hostile string/integer/list/tuple subclasses, hostile nested assertion class spoofing, hostile decision reason and assertion basis; built-in list normalization, lowercase currency normalization and enum compatibility retained.
- PR: #46 squash-merged as a27cef07d47667f2dee944e1e1a867ad80642ba3.
- Exact final PR-head CI: run #203 (50497191506) passed 224/224 on bae6d51f30c96d9a09311671e256a14addce3cd4, Ubuntu / CPython 3.12.16.
- Post-merge CI: run #204 (50497261718) passed 224/224 on merge commit a27cef07d47667f2dee944e1e1a867ad80642ba3.
- Second-pass review confirmed exactly four authorized executable files plus five directly related documentation/project-control files; no other executable paths changed.
- Boundary: D-023 and D-054 remain controlling.

## P-50 — adversarial review of merged P-49 model constructors — COMPLETED

- Review type: Internal source/diff review; documentation-only.
- Artifact: 12_SYNTHETIC_PROTOTYPE/P50_ADVERSARIAL_REVIEW_OF_P49.md (NXP-PROT-077 v0.1).
- Result: No new finding; P47-01/P47-02/P47-03 closed.
- Review focus: exact scalar/container checks, nested EvidenceAssertion type dispatch, decision-reason allowlist safety, constructor exception compatibility, list normalization, currency normalization and enum support.
- Boundary: D-023 remains controlling; D-054 applies.


## P-51 — model, validator and engine boundary integration review — COMPLETED

- Review type: Internal cross-component source/test review; documentation-only.
- Artifact: 12_SYNTHETIC_PROTOTYPE/P51_MODEL_VALIDATOR_ENGINE_INTEGRATION_REVIEW.md (NXP-PROT-078 v0.1).
- Baseline: P-49 merge commit a27cef07d47667f2dee944e1e1a867ad80642ba3.
- Result: No new finding. Constructor exact-type contracts, snapshot/settlement validators, request/proposal preflights and allocation acceptance/replay paths compose consistently.
- Verification basis: P-49 exact PR-head run #203 and post-merge run #204 each passed 224/224.
- Boundary: D-023 remains controlling; D-054 applies.


## P-52 — P-10 scenario-to-test coverage review — COMPLETED

- **Review type:** Internal requirements/test traceability review; documentation-only.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P52_P10_SCENARIO_TEST_COVERAGE_REVIEW.md` (NXP-PROT-079 v0.1).
- **Findings:** P52-01 MEDIUM — no end-to-end test for one obligation receiving evidenced partial allocations across multiple batches (P-10 S-02). P52-02 LOW — no end-to-end allocation test for multiple distinct obligations/lines in one batch (P-10 S-01).
- **Intentional exclusions:** Fee distribution, refunds/reversals, late/out-of-order events, manual overrides and aggregate-line splitting remain unsupported; no provider-specific semantics are inferred.
- **Disposition:** P-53/P-54 closed both coverage gaps; no production code changed.
- **Boundary:** D-023 remains controlling; D-054 applies.


## P-53 — P-10 multi-batch/multi-line scenario test proposal — IMPLEMENTED

- Artifact: 12_SYNTHETIC_PROTOTYPE/P53_P10_SCENARIO_TEST_PROPOSAL.md (NXP-PROT-080 v0.1).
- Scope: test-only addition in test_allocation.py.
- P-54 adds end-to-end coverage for P-10 S-02 and S-01; no production code changed.

## P-54 — P-10 scenario coverage tests — COMPLETED; VERIFIED AND MERGED

- PR #50 squash-merged as b7f4e4f965abe6c0b77693593ab9d132a61240cf.
- Exact final PR-head run #214 (50498087305) passed 226/226 on 86f18643b2c364a276c81e9190158da6f89fb09b, Ubuntu / CPython 3.12.16.
- Post-merge run #215 (50498175084) passed 226/226 on the merge commit.
- Second-pass review confirms one authorized executable file and five directly related documentation/project-control files only; no production code changed.

## P-55 — adversarial review of P-54 scenario coverage — COMPLETED

- Review type: Internal source/test review; documentation-only.
- Artifact: 12_SYNTHETIC_PROTOTYPE/P55_ADVERSARIAL_REVIEW_OF_P54.md (NXP-PROT-083 v0.1).
- Result: No new finding. Both new tests use exact synthetic evidence bindings, separate line ceilings, and preserve existing obligation/line accounting invariants.
- Boundary: D-023 remains controlling; D-054 applies.


## P-56 — P-11 approved-scope invariant coverage review — COMPLETED

- Review type: Internal requirements/test traceability review; documentation-only.
- Artifact: 12_SYNTHETIC_PROTOTYPE/P56_P11_APPROVED_SCOPE_COVERAGE_REVIEW.md (NXP-PROT-084 v0.1).
- Baseline: P-54 merge commit b7f4e4f965abe6c0b77693593ab9d132a61240cf.
- Result: No new finding in the currently approved P-11 core scope. P-54 closes the remaining multi-batch/multi-line scenario gaps; exact-head and post-merge CI each passed 226/226.
- Intentional exclusions remain unchanged: provider-specific semantics, fees, accounting, refunds/reversals, late-event processing, manual override, persistence, network and integrations.
- Boundary: D-023 remains controlling; D-054 applies.


## P-57 — post-prototype stage-gate and status reconciliation — COMPLETED

- **Artifact:** `11_READINESS_REVIEW/P57_POST_PROTOTYPE_STAGE_GATE_RECONCILIATION.md` (NXP-REV-002 v0.1).
- **Purpose:** Reconcile the historical pre-prototype readiness documents with the later founder decisions D-027 and D-054, and the verified P-49/P-54 implementation evidence.
- **Result:** The synthetic-only prototype is authorized and complete within its narrow scope; the older NXP-REV-001/NXP-CLP-001 statements that no synthetic prototype was authorized are historical and superseded only to that extent. Their real-data, legal, security, provider and production blockers remain open.
- **Current next work:** Stage 1 customer discovery remains unvalidated (interviews waived for now under D-013); Stage 2 is desk research only; Stage 3 requires qualified Ethiopian legal/privacy review. No further P-11 core code expansion is justified by the current P-56 review.
- **Verification:** Documentation-only; no executable changes. P-54 exact-head and post-merge CI each passed 226/226.
- **Boundary:** D-023 and D-054 remain controlling.


## P-58 — Ethiopia payment ecosystem primary-source refresh — COMPLETED

- **Artifact:** `02_MARKET_RESEARCH/P58_ETHIOPIA_PAYMENT_ECOSYSTEM_PRIMARY_SOURCE_REFRESH.md` (NXP-MKT-001 v0.1).
- **Sources refreshed:** NBE live PII/PSO register; EthSwitch FY 2025/26 published results; ENA 11 Dec 2026 ecosystem report; NBE NDPS page; ENA NDPS/IPS launch report; Ministry of Justice PDP law listing; Federal Negarit Gazette PDP Proclamation 1321/2024.
- **Key result:** The current NBE register displays 6 PIIs and 21 PSOs, including pilot and revoked entries. EthSwitch reports 387m interoperable transactions / ETB 1.26tn for FY 2025/26. NBE's NDPS page still labels BRIDGE 2030 as draft despite ENA's launch report. PDP Proclamation 1321/2024 is listed in force and includes local-storage / cross-border transfer provisions requiring counsel interpretation.
- **Product implication:** Do not position NEXAPAY as creating wallet interoperability, instant payments or national QR. Any merchant reconciliation wedge must prove a distinct cross-provider workflow beyond existing network/provider capabilities.
- **Limitations:** No interviews, provider outreach, API tests, price checks, legal advice or regulator guidance. Demand and NEXAPAY access remain unverified.
- **Verification:** Documentation/research only; no executable changes. Sources and limitations recorded in SRC-011–SRC-017.
- **Boundary:** D-023 remains controlling; no real data, integrations, payment initiation, custody, settlement execution, funds movement, pilot or production.


## P-59 — Ethiopian legal/privacy counsel brief refresh — COMPLETED

- **Artifact:** `03_REGULATORY_FEASIBILITY/P59_COUNSEL_BRIEF_SOURCE_UPDATE.md` (NXP-LGL-003 v0.1).
- **Updated documents:** NXP-LGL-001 counsel brief and initial regulatory issues map, using P-58 source IDs SRC-011–SRC-017.
- **Correction:** The bounded synthetic P-11 prototype is already approved and completed under D-027. Counsel review is required before real-data processing, provider integration, regulated activity or production; prior pre-prototype wording was clarified.
- **Key legal questions:** PDP Proclamation 1321/2024 data localization and cross-border transfer; current NBE PII/PSO classification; boundary between read-only merchant reconciliation and regulated payment activity; EthioPay/network/outsourcing implications.
- **Limitations:** No lawyer or firm contacted/retained; no fee approved; no legal opinion or regulator guidance obtained. No external outreach performed.
- **Verification:** Documentation-only; no executable changes.
- **Boundary:** D-023 remains controlling.


## P-60 — Provider diligence pack refresh — COMPLETED

- **Artifact:** `02_MARKET_RESEARCH/P60_PROVIDER_DILIGENCE_PLAN.md` (NXP-MKT-002 v0.1).
- **Updated:** provider questionnaire, NBE-status tracker and competitor/partner matrix.
- **Priority:** EthSwitch portal/gateway capabilities first; then commercialized PSOs and PIIs; pilot-phase providers and unlisted entities require status/category verification before any dependency.
- **Status:** No outreach sent; all tracker rows remain `Not contacted`. No provider API, merchant data right, fee, SLA or partnership is confirmed.
- **Verification:** Documentation-only; no executable changes.
- **Boundary:** D-023 remains controlling. No real data, live integration, payment initiation, custody, settlement execution, funds movement, pilot or production.


## P-61 — Business-model and PRD authorization-boundary reconciliation — COMPLETED

- **Artifact:** `05_PRODUCT_REQUIREMENTS/P61_PRD_PROTOTYPE_AUTHORIZATION_BOUNDARY_REVIEW.md` (NXP-PRD-002 v0.1).
- **Finding:** The business model and PRD could be read as conflating D-027's completed P-11 synthetic allocation-engine component with the separate merchant-facing reconciliation application prototype.
- **Correction:** Both documents now explicitly distinguish the approved P-11 engine from the unapproved merchant-facing PRD prototype. The PRD remains a draft; its P0/P1/P2 labels do not authorize implementation.
- **Boundary:** No merchant-facing UI, API, backend, imports, real data, provider integration, payment initiation, custody, settlement execution, pilot or production is authorized by P-11/D-027.
- **Verification:** Documentation-only; no executable changes.
- **D-023 remains controlling.**


## P-62/P-63 — Merchant-facing PRD review and clarification

- **P-62:** NXP-PRD-003 v0.1 completed and merged in PR #58. Internal review recorded two medium and two low documentation findings; no implementation authorization or new product scope.
- **P-63:** NXP-PRD-001 updated under D-082 to clarify requirement priorities versus authorization, distinguish the P-11 engine from the unapproved merchant-facing prototype/pilot/production stages, qualify the performance hypothesis and correct Stage 6–7 sequencing.
- **Status:** PRD remains a draft. Merchant-facing synthetic application prototype, real-data pilot and production remain unauthorized. Existing Stage 6–7 artifacts are drafts only.
- **Boundary:** D-023 remains controlling; preserve all 12 systems and 136 feature IDs. No real data, persistence, provider integration, payment initiation, custody, settlement execution, funds movement, pilot or production.


## P-64/P-65 — Stage 6–8 design consistency and corrections

- **P-64:** NXP-DES-002 v0.1 completed and merged in PR #60; two medium and two low documentation findings recorded.
- **P-65:** Stage 6 now makes the synthetic-provider journey dormant pending separate authorization and qualifies import/storage as future target behavior. Stage 7 displays each record's actual currency code. Stage 8 explicitly distinguishes the completed P-11 engine from the unapproved merchant-facing application prototype.
- **Status:** Documentation/design drafts only. No merchant-facing prototype or implementation is authorized. Accessibility and localization acceptance checks remain unverified.
- **Boundary:** D-023 remains controlling; preserve all 12 systems and 136 feature IDs. No real data, persistence, provider integration, payment initiation, custody, settlement execution, funds movement, pilot or production.


## P-66/P-67 — Stage 8–10 architecture, data and security

- **P-66:** NXP-ARCH-SEC-002 v0.1 completed and merged in PR #62; one high, three medium and one low documentation finding recorded.
- **P-67:** Stage 8 now requires complete data-copy inventory and evidence-based control states. Stage 9 adds tenant-consistent database constraints and a data lifecycle/retention matrix with unresolved periods left TBD. Stage 10 adds a per-threat risk/ownership/evidence register; no risk ratings or owners were invented.
- **Status:** Architecture, data model and threat model remain drafts. No implementation, real-data processing, persistence, security certification or pilot is authorized.
- **Boundary:** D-023 remains controlling; preserve all 12 systems and 136 feature IDs. No provider integration, payment initiation, custody, settlement execution, funds movement, pilot or production.


## P-68 — Readiness and source-of-truth reconciliation

- Reconciled the root README's milestone and current-gate statements with merged P-62–P-67 work.
- Added NXP-REV-003 to the historical readiness review without erasing the original findings or P-57 history.
- Confirmed Stage 5–10 artifacts remain drafts; P-67 controls are design requirements, not implemented or verified controls.
- Confirmed the next gate remains Stage 1–3 evidence and feasibility closure; interviews remain waived under D-013 and demand remains unvalidated.
- No product scope, implementation authorization or release gate changed. D-023 remains controlling.


## P-69 — Stage 1–3 research evidence and tracker QA

- Added NXP-MKT-003 review and corrected provider tracker status alignment for all 17 entries.
- Clarified research-plan completion: P-58/P-60 desk outputs exist, but customer, pricing, provider/API and commercial verification remain outstanding.
- Updated source-register and competitor-matrix chronology to distinguish the 17 December baseline from the 19 December P-58 refresh.
- No provider or counsel outreach occurred. All provider statuses remain Not contacted. No legal opinion or customer validation exists.
- D-013 and D-023 remain controlling.


## P-70 — Discovery and external-outreach gate alignment

- NXP-MKT-004 identified stale active interview/provider-contact instructions that conflicted with D-013 and P-60.
- Consolidated discovery assessment now marks interviews as dormant preparation, provider/counsel questions as preparation only, and the merchant-facing synthetic application prototype as not authorized.
- No merchant recruitment, interviews, provider outreach, API/sandbox requests or counsel RFP/engagement were initiated.
- D-013 and D-023 remain controlling; separate founder decisions are required to lift interview/outreach gates.


## P-71 — Counsel candidate public-source refresh

- Refreshed public roles/practice/contact routes for DABLO, Aman & Partners and Million Alemu & Partners.
- Corrected Tilahun Weldie's role to Partner and distinguished direct directory contact details from official firm contact channels.
- No firm contacted; no RFP sent; no conflict check, engagement, fee quote or legal opinion exists.
- Counsel outreach/engagement still requires separate founder approval. D-023/D-087 remain controlling.


## P-72 — Public API and pricing evidence refresh

- Added SRC-018–SRC-021 for public AddisPay API documentation, Chapa API documentation/pricing and EthSwitch merchant-portal statements.
- Clarified that payment initiation/status endpoints do not establish read-only merchant statement access or third-party reconciliation rights.
- Chapa's displayed 2% domestic / 1% international rates are public payment-acceptance rates only, subject to change; not a NEXAPAY fee or quote.
- EthSwitch merchant-portal operational status and third-party access remain unverified.
- No API call, sandbox access, provider contact or data exchange occurred. D-013/D-023 remain controlling.


## P-73 — Merchant competitor evidence refresh

- Added SRC-022–SRC-027 for Arif Merchant, M-PESA Business Ethiopia, Ethiopos, Suke, JijigaPOS and Yegna POS.
- Updated competitor matrix and consolidated assessment: provider-specific transaction statements/settlement reports and broad POS/payment-method/cash-up tools already exist.
- Public prices recorded for Ethiopos, Suke and JijigaPOS; all are provider-published displays, not quotes or independent verification.
- The only remaining plausible differentiation is neutral transaction-level reconciliation across independent providers; it remains unvalidated.
- No demos, trials, interviews or provider contact. D-013/D-023 remain controlling.


## P-74 — README/source-of-truth refresh

- Reconciled README milestone, current-gate and research links with merged P-69–P-73 work.
- Preserved the current Stage 1–3 gate: D-013 interview waiver active; provider/counsel outreach requires separate founder approval; merchant-facing prototype remains unapproved.
- No project scope, authorization or technical status changed.


## P-75 — Business model and public price benchmark update

- Added dated public price references for Ethiopos, Suke and JijigaPOS to the business-model draft.
- Calculated simple monthly equivalents for annual Ethiopos plans; clearly labelled as arithmetic, not monthly billing.
- NEXAPAY pricing, customer demand, conversion, CAC, churn, costs and revenue forecasts remain TBD.
- No price or financial forecast was approved. D-013/D-023 remain controlling.


## P-76 — Stage 1–3 evidence and feasibility gate assessment

- NXP-REV-004 confirms Stage 1 is an unvalidated hypothesis, Stage 2 is partial desk research, and Stage 3 remains open pending qualified counsel opinion.
- D-013 interviews remain waived; P-60 provider outreach and counsel RFP/engagement remain behind separate founder-approval gates.
- Public competitor evidence raises the differentiation bar; cross-provider transaction-level reconciliation remains unvalidated.
- No merchant-facing prototype or implementation gate is opened. D-023 remains controlling.


## P-77 — Superseded proposal PR cleanup

- Closed stale proposal-only PRs #5 (P-13), #8 (P-15), #11 (P-17) and #24 (P-28) after verifying their corresponding implementation PRs #6, #9, #12 and #25 were merged.
- Closure notes preserve the original proposal records and link each to its completed implementation.
- No source code, tests, project scope or decisions changed.


## P-78 — Full product scope and repository/governance reconciliation

- Confirmed the master blueprint retains all 12 product systems and 136 permanent feature IDs; the full product vision is not reduced to the merchant-reconciliation wedge or the current codebase.
- Recorded PR #78 and its passing post-merge CI as repository facts, while distinguishing them from project authorization and production readiness.
- Identified the mismatch between merged merchant-facing/backend application code and D-023/P-63/P-76 restrictions. No retroactive authorization or rollback is inferred.
- No feature IDs were removed or redefined. No real-data, provider, payment, custody, settlement, pilot or production gate was opened.
- See `P78_FULL_SCOPE_AND_GOVERNANCE_RECONCILIATION.md`. Documentation-only; no code changes.


## D-093 — Full application implementation authorization

- Founder explicitly authorized complete NEXAPAY application development across all 12 systems and 136 feature IDs.
- D-093 supersedes D-023's blanket internal restriction on UI, backend, persistence and merchant-facing application development. Full Android, backend/API, web/admin, database, financial-domain, security, test and deployment engineering are now in scope.
- External gates remain: no live money movement, custody, production provider connection, customer financial-data processing or public financial production release without applicable Ethiopian legal/regulatory clearance, provider agreements/credentials, certifications and independent security/accounting review.
- Synthetic data remains the default for development and CI. No fabricated real-person records or live credentials in source control.
- Work proceeds by feature traceability and dependency-aware milestones; all 136 IDs remain preserved. Do not label work complete without test evidence.
- Next execution: inspect the current Android/backend foundations, define the implementation baseline and build the next vertical feature slice with tests and CI.
