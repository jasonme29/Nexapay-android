# NEXAPAY Project Status

**Last updated:** 19 December 2026  
**Current phase:** P-07 adversarial settlement/event test specification (documentation only); production readiness and external reviews remain open  
**Next gate:** Prepare a narrowly scoped P-08 implementation proposal based on P-06/P-07, with explicit exclusions and a separate founder approval gate. No settlement/allocation code may be changed before that approval. All real-data, provider, hosting, public-release and regulated-activity gates remain closed  
**Implementation authorization:** LIMITED TO THE OFFLINE SYNTHETIC RECONCILIATION ENGINE; NO UI, DATABASE, NETWORK OR REAL DATA

## Verified baseline

| Area | Status | Note |
|---|---|---|
| Product name | DRAFT | NEXAPAY is a working name; legal/trademark/domain clearance not verified. |
| Initial market | PROPOSED | Ethiopia-first. |
| Full feature scope | BASELINED IN SOURCE | Twelve product systems and 136 feature IDs remain preserved in the master blueprint. |
| Customer discovery | INTERVIEWS WAIVED FOR NOW | Demand, prevalence, usability and willingness to pay remain unvalidated. |
| Provider research | INITIAL DESK RESEARCH | No provider contact, partner agreement or API access is confirmed. |
| Legal/regulatory assessment | INITIAL ISSUE-SPOTTING | Qualified Ethiopian legal opinion still required. |
| Business model | DRAFT | Desk-based B2B SaaS hypothesis; not validated or forecast. |
| PRD / first-release scope | DRAFT v0.1 | Proposed merchant reconciliation wedge; not approved for implementation. |
| Service design | DRAFT v0.1 | Review pending. |
| UX/UI | DRAFT v0.1 | Palette/layouts remain provisional. |
| System architecture | DRAFT v0.1 | Options and recommendations remain provisional; ADRs unresolved. |
| Logical database model | DRAFT v0.1 | ERD and dictionary prepared; not an executable or approved schema. |
| Financial ledger | CONCEPTUAL ONLY | First wedge does not require a customer-money ledger; future ledger activation is legally/accountingly gated. |
| Retention/privacy | FRAMEWORK DRAFT | No retention periods or legal conclusions approved. |
| Backup/recovery | DESIGN DRAFT | No infrastructure selected, deployed or tested. |
| Security threat model | DRAFT v0.1 | Desk-based assessment; not independently validated. |
| Security controls | REQUIREMENTS DRAFT | No controls claimed implemented or tested. |
| Privacy impact/data flow | PRELIMINARY SCREENING | Legal basis, roles, locations, transfers and retention remain open. |
| Incident response | PLAN DRAFT | No team, notification process, recovery objective or exercise established. |
| Cross-stage readiness review | INTERNAL DESK REVIEW COMPLETED | NXP-REV-001 identifies blockers and required evidence; not an independent audit. |
| Implementation | LIMITED PROTOTYPE ONLY | Isolated offline Python reconciliation engine and unit tests under `12_SYNTHETIC_PROTOTYPE/`; not production code. |
| Integrations/testing | NOT STARTED | No live integration or test evidence. |
| Production deployment | NOT STARTED | No production service. |
| Licenses/approvals | NONE CONFIRMED | Must not be represented as obtained. |

## Stage dashboard

| Stage | Name | Status |
|---:|---|---|
| 0 | Project initialization and governance | BASELINE ESTABLISHED; owner review open |
| 1 | Product discovery | DESK RESEARCH ONLY — interviews waived; hypothesis unvalidated |
| 2 | Market and competitor research | INITIAL DESK RESEARCH; primary verification pending |
| 3 | Regulatory/legal/compliance feasibility | INITIAL ISSUE-SPOTTING; validation pending |
| 4 | Business model and financial feasibility | PRELIMINARY DESK-BASED MODEL DRAFTED |
| 5 | Product requirements and scope | PRD v0.1 DRAFTED; implementation not authorized |
| 6 | User journeys and service design | DRAFT v0.1 PREPARED; review pending |
| 7 | UX/UI and design system | DRAFT v0.1 PREPARED; review pending |
| 8 | System architecture | DRAFT v0.1 PREPARED; specialist review pending |
| 9 | Database and financial ledger engineering | LOGICAL DESIGN v0.1 PREPARED; specialist review pending |
| 10 | Security, privacy and operational risk | DESIGN v0.1 PREPARED; specialist/legal review pending |
| 10A | Cross-stage pre-implementation readiness review | INTERNAL DESK REVIEW COMPLETED; external reviews pending |
| 11 | Backend development | NOT AUTHORIZED; P-01 ISOLATED ENGINE ONLY |
| 12 | Android application | NOT STARTED |
| 13 | iOS application | NOT STARTED |
| 14 | Web dashboards and administration | NOT STARTED |
| 15 | External integrations and partner certification | NOT STARTED |
| 16 | Quality assurance and testing | NOT STARTED |
| 17 | Deployment and production operations | NOT STARTED |
| 18 | Pilot, launch and continuous improvement | NOT STARTED |

## Readiness review findings

The cross-document review is recorded in [Pre-Implementation Readiness Review](../11_READINESS_REVIEW/PRE_IMPLEMENTATION_READINESS_REVIEW.md).

Critical closure items include:
1. Ethiopian legal/privacy assessment of actual data roles, lawful basis, local storage, transfers, vendors, retention and any regulated activity.
2. Complete hosting, backup, logging, support and subprocessor data-location map.
3. Identity, session, recovery and tenant authorization design.
4. Physical database constraints, idempotency, concurrency and audit integrity.
5. Safe import/export pipeline and deterministic matching acceptance criteria.
6. Backup/restore objectives and tested recovery.
7. Named incident owners and tabletop exercise.
8. Independent security, backend/database and specialist accounting review.

## Non-negotiable guardrails

- Review documents are drafts and do not prove controls are implemented, tested or certified.
- Only the isolated offline synthetic reconciliation engine and tests within the bounded P-01 through P-05 scope are authorized. P-06 and P-07 are documentation/test-specification milestones only; they do not authorize settlement allocation or financial-event implementation. No backend service, database, infrastructure deployment, real merchant/customer financial data, live integrations, payment initiation, money movement, external pilot or production is authorized.
- No customer credentials, PINs, OTPs or unnecessary identity data may be collected.
- The first merchant-reconciliation wedge does not hold or move funds and does not require a customer-money ledger.
- Future ledger, wallet, payment and other regulated functions require separate legal, partner, accounting, security and founder gates.
- Preserve all 12 long-term systems and 136 feature IDs.

## Next gate

P-04 strictly synthetic local reconciliation-engine suite executed: 36 passed, 0 failed. P-05 adds six scenario tests (42 total) and a scenario catalog; P-05 execution is pending. See `12_SYNTHETIC_PROTOTYPE/P05_SCENARIO_CATALOG.md` and `P05_TEST_RESULTS.md`. Legal engagement is deferred by founder decision, not waived; qualified Ethiopian legal/privacy review remains mandatory before real-data processing, external pilot, provider integration, regulated activity or public release. Independent engineering, security, operations and accounting reviews remain required before any persistent multi-user service or operational use. No P-01 work closes the P0/P1/P2 items in NXP-CLP-001.

## Closure packet milestone

- `11_READINESS_REVIEW/CLOSURE_CHECKLIST_AND_SPECIALIST_REVIEW_PACKET.md` created (NXP-CLP-001 v0.1).
- P0/P1/P2 closure items prioritized and assigned to reviewer disciplines.
- Review sequence, reviewer questions, evidence expectations, document packet, response template, stop conditions and future synthetic-prototype boundary documented.
- Founder and external reviews remain pending; no P0 closure evidence has been established.
- `03_REGULATORY_FEASIBILITY/ETHIOPIAN_LEGAL_AND_PRIVACY_COUNSEL_BRIEF.md` created (NXP-LGL-001 v0.1) to define the written Ethiopian legal/privacy engagement.
- Official legal-source desk research completed for the brief; this is not a legal opinion and does not close any legal blocker.


## D-023 — Synthetic prototype authorization

- Founder authorized only the bounded P-01 local synthetic reconciliation engine.
- Prototype uses invented in-memory records and Python standard library; no database, network, real data, provider integration, credentials, payment initiation, money movement, public deployment or customer use.
- Legal counsel engagement is deferred, not waived. Qualified Ethiopian legal/privacy review remains a mandatory gate before real-data processing, external pilot, provider integration, regulated activity or public release.
- All 12 systems and 136 feature IDs remain preserved. The merchant reconciliation wedge remains a hypothesis, not validated demand.
- Prototype code and tests are exploratory and are not production-ready.


## P-01 initial test milestone

- Standalone engine and ten unit-test cases added under `12_SYNTHETIC_PROTOTYPE/`.
- Initial local unit-test run: 10 passed, 0 failed; see `12_SYNTHETIC_PROTOTYPE/P01_TEST_RESULTS.md`.
- This is not independent QA, CI verification, security review or production evidence.
- Next: code review and expanded synthetic test vectors. No expansion to UI, persistence, hosting or external use is implied.


## P-02 expanded synthetic test milestone

- Engine now models explicit `sale`, `payment`, `refund`, `reversal`, `fee` and `settlement` record types.
- Automatic matching requires a unique normalized reference plus equal record type, amount and currency.
- Fees are not silently netted from gross amounts; partial amount differences are surfaced for review.
- Expanded local unit tests: 24 passed, 0 failed; see `12_SYNTHETIC_PROTOTYPE/P02_EXPANDED_TEST_RESULTS.md`.
- No CI, independent code review, security/accounting review, persistence, UI, provider integration or real-data testing has occurred.
- P-03 review found and corrected two input-integrity gaps: non-ASCII currency labels were accepted, and record IDs were checked only within each input side.
- Added adversarial coverage for cross-side ID collisions, non-ASCII currency labels, shared ambiguous candidates and empty inputs. See the P-03 engineering review and test-results records.
- UI, persistence, hosting, real-data import and provider integration remain unauthorized.


## P-06 settlement/event modeling milestone

- `12_SYNTHETIC_PROTOTYPE/P06_SETTLEMENT_AND_FINANCIAL_EVENT_MODEL.md` defines conceptual payment, provider-event, settlement-batch, settlement-line, allocation, fee, refund and reversal concepts plus safety invariants.
- No settlement allocation, fee calculation, accounting policy or engine change was implemented.
- P-05: six added scenario assertions checked against a faithful transcription of fetched engine behavior (6/6); exact execution of repository `engine.py` and full `test_engine.py` (42 cases) remains pending. Do not claim the full suite passed.


## P-07 adversarial specification milestone

- `12_SYNTHETIC_PROTOTYPE/P07_ADVERSARIAL_SETTLEMENT_TEST_SPEC.md` defines 16 adversarial scenarios plus property/boundary tests for settlement batches, partial allocations, over-allocation, cross-currency attempts, gross/fee/net variances, duplicate/replayed events, refunds, reversals, late events and corrections.
- P-07 is a test specification only. No engine, schema, persistence, import, UI, provider integration or accounting behavior changed.
- P-05 exact fetched-source test execution completed: 42 passed, 0 failed in an isolated local Python unittest run. No CI or independent QA was performed.


## P-05 exact-source verification update

- Fetched `engine.py` and `test_engine.py` from `main`, copied the fetched contents without intentional edits into an isolated temporary directory, and ran `python -m unittest -v`.
- Result: **42 passed, 0 failed**. No GitHub Actions/CI or independent QA run was performed.
- P-06 and P-07 remain documentation/specification only. Settlement allocation, event lifecycle and accounting behavior are not implemented.

## P-08 next milestone

- Prepare an implementation proposal only, based on the P-06 conceptual model and P-07 adversarial cases.
- The proposal must define a narrow synthetic-only scope, acceptance tests, known limitations and explicit exclusions. No engine change is authorized until the founder separately approves that exact scope.
