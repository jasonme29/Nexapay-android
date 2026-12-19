# NEXAPAY Decision Log

| ID | Decision / position | Classification | Status |
|---|---|---|---|
| D-001 | NEXAPAY is the working product name. | Provisional | OWNER REVIEW REQUIRED |
| D-002 | Initial target market is Ethiopia. | Strategic direction | OWNER REVIEW REQUIRED |
| D-003 | Long-term ambition is international expansion. | Strategic direction | OWNER REVIEW REQUIRED |
| D-004 | Product vision is “The Financial Operating System.” | Draft positioning | OWNER REVIEW REQUIRED |
| D-005 | All 12 systems and 136 feature IDs remain in full product scope. | Scope baseline | BASELINED IN SOURCE |
| D-006 | Begin with discovery and feasibility before implementation. | Process rule | BASELINED |
| D-007 | Initially investigate a partner-led model for regulated functions. | Hypothesis | NOT LEGALLY VALIDATED |
| D-008 | Android-first is the initial platform hypothesis; web merchant/operations tools also matter. | Provisional | OWNER REVIEW REQUIRED |
| D-009 | Native Kotlin/Swift, Next.js, Laravel or NestJS, PostgreSQL and supporting tools are candidates, not final decisions. | Provisional | NOT DECIDED |
| D-010 | Use staged modular architecture unless evidence justifies greater complexity. | Architecture principle | PROVISIONAL |
| D-011 | Use the existing Nexapay-android repository as the initial project-control workspace. | Operational setup | APPLIED; rename remains open |
| D-012 | Investigate micro-merchants/small businesses and daily sales close-out/reconciliation pain. | Discovery direction | APPROVED; HYPOTHESIS NOT VALIDATED |
| D-013 | Skip merchant interviews for now and proceed with desk-based business-model and feasibility work. | Owner instruction | APPLIED; demand remains unvalidated |
| D-014 | Prepare a draft PRD for the proposed merchant reconciliation wedge, preserving all 12 systems and keeping implementation unauthorized. | Process milestone | PRD v0.1 DRAFTED |
| D-015 | Progress using PRD v0.1 as proposed scope for Stage 6 service design. | Owner approval | APPROVED FOR STAGE 6 DESIGN ONLY |
| D-016 | Progress to Stage 7 UX/UI and design-system drafting. | Owner approval | APPROVED FOR DESIGN DOCUMENTATION ONLY |
| D-017 | Proceed to Stage 8 architecture documentation; retain options and trade-offs; no implementation or technology selection. | Owner instruction / process milestone | DRAFTS PREPARED; REVIEW PENDING |
| D-018 | Proceed to Stage 9 logical database and financial-ledger design documentation; do not implement schema or activate a ledger. | Owner instruction / process milestone | DRAFTS PREPARED; REVIEW PENDING |
| D-019 | Proceed to Stage 10 security, privacy and operational-risk design documentation only; preserve implementation and real-data gates. | Owner instruction / process milestone | DRAFTS PREPARED; REVIEW PENDING |
| D-020 | Conduct cross-stage pre-implementation readiness review and record blockers; no implementation or prototype authorization. | Process milestone | INTERNAL REVIEW COMPLETED; EXTERNAL REVIEW PENDING |

## D-012 boundaries
- Approval was to investigate, not commit to building the proposed product.
- Customer demand and willingness to pay remain unvalidated.
- No payment initiation, custody, wallet issuance, acquiring, settlement, credential scraping or autonomous fund movement is authorized.

## D-013 boundaries
- Interviews are waived for now; this does not validate the problem or demand.
- Cross-provider reconciliation remains a hypothesis.
- No real merchant data, production payment functions, live integrations or implementation are authorized.

## D-014 boundaries
- PRD is a proposal, not implementation authorization.
- Synthetic-data prototyping requires separate explicit founder approval.
- No real financial data, live integrations, money movement or production deployment is authorized.

## D-015 and D-016 boundaries
- Authorize Stage 6 and Stage 7 documentation only, respectively.
- Do not authorize code, synthetic prototype, real data, provider integration, payment initiation, money movement or production.
- Stage 7 palette and layouts remain draft.

## D-017 boundaries
- Authorizes architecture documentation only.
- Does not authorize framework/cloud/provider selection, implementation, prototype, real-data processing, provider integration, payment initiation, money movement or production.
- Architecture recommendations remain provisional until founder and specialist review.
- Data residency and cross-border processing require qualified Ethiopian legal review.

## D-018 boundaries
- Authorizes Stage 9 logical data-model and ledger-design documentation only.
- Does not authorize physical database schema, SQL migrations, application code, prototype, real-data processing, provider integration, payment initiation, money movement or production.
- The first merchant-reconciliation wedge does not require a customer-money ledger.
- Future ledger activation depends on legal role, licenses/partner arrangements where applicable, approved accounting policy and independent specialist review.
- Preserve all 12 systems and 136 feature IDs.

## D-019 boundaries
- Authorizes Stage 10 security, privacy and operational-risk documentation only.
- Does not authorize application code, infrastructure deployment, security testing against live systems, synthetic prototype, real-data processing, provider integration, payment initiation, money movement or production.
- Stage 10 artifacts are drafts, not evidence that controls are implemented, tested or certified.
- Independent security review and qualified Ethiopian legal/privacy review remain required.
- Preserve all 12 systems and 136 feature IDs.

## D-020 boundaries
- Records completion of an internal cross-document readiness review and creation of NXP-REV-001.
- Does not constitute an independent security audit, legal opinion, accounting opinion or customer validation.
- Does not authorize backend/mobile/web code, database migrations, synthetic prototype, real-data processing, live provider integration, payment initiation, money movement or production.
- Architecture, database, security and privacy drafts remain pending founder and specialist review.
- The next request for approval must identify a strictly synthetic prototype's exact scope and exclusions; prototype authorization must be separate and explicit.
- Preserve all 12 systems and 136 feature IDs.

## D-024 — P-08 synthetic settlement grouping and validation approval
- **Date:** 19 December 2026
- **Question:** May the exact P-08 proposal be implemented?
- **Decision:** YES. The founder explicitly instructed: “Proceed and continue,” approving the previously presented P-08 proposal exactly as written.
- **Classification:** APPROVED FOUNDER DECISION — LIMITED SCOPE.
- **Owner approval:** YES.
- **Authorized scope:** Local/offline/in-memory synthetic `SettlementBatch` and `SettlementLine` models; integer minor-unit validation; explicit synthetic source namespaces; duplicate and parent/line integrity findings; currency consistency checks; deterministic side-effect-free validation; and arithmetic checks only when a synthetic fixture explicitly declares component signs and all required values.
- **Implementation:** `settlement_models.py`, `settlement_validation.py`, and `test_settlement.py`; results recorded in `P08_TEST_RESULTS.md`.
- **Verification:** 30 focused P-08 tests passed in an isolated local test harness. This is not a GitHub Actions/CI run or independent QA. The previous P-05 42-test result remains separately recorded. The original `engine.py` and `test_engine.py` were not modified.
- **Boundaries:** No payment linking, allocation, fee calculation, accounting, provider semantics, imports, persistence, UI, API, backend service, authentication, network, cloud, real data, payment initiation, funds movement, external pilot or production.
- **No implied approval:** This decision does not authorize any other NEXAPAY system, changes to the 12-system/136-feature scope, or closure of NXP-CLP-001 blockers. D-023 remains in force.
- **Related artifacts:** `12_SYNTHETIC_PROTOTYPE/P08_SYNTHETIC_SETTLEMENT_GROUPING_IMPLEMENTATION_PROPOSAL.md`; `12_SYNTHETIC_PROTOTYPE/P08_TEST_RESULTS.md`.
- **Next gate:** Any scope expansion requires a new proposal and separate founder approval.

## New decision template
- ID / date:
- Question and context:
- Options considered:
- Decision:
- Classification: FACT / ASSUMPTION / HYPOTHESIS / RECOMMENDATION / APPROVED DECISION
- Rationale and evidence:
- Scope, cost, risk and dependency impact:
- Owner approval: YES / NO / PENDING
- Related artifacts:


## D-021 — Closure checklist and specialist review packet
- **Date:** 18 December 2026
- **Decision:** Prepare and use NXP-CLP-001 to organize founder, legal/privacy and independent specialist reviews and evidence-backed closure of the pre-implementation blockers.
- **Classification:** Process milestone / review planning.
- **Status:** DOCUMENT CREATED; REVIEWS NOT YET COMPLETED.
- **Rationale:** NXP-REV-001 identified critical design and evidence gaps. A prioritized register and bounded review scopes are needed before a responsible prototype decision.
- **Boundaries:** This authorizes documentation and review planning only. It does not authorize implementation, a synthetic prototype, real-data processing, provider integration, payment initiation, money movement or production.
- **Required reviewers:** Qualified Ethiopian legal/privacy counsel; independent backend/database specialist; independent application-security reviewer; operations/reliability reviewer; fintech accounting specialist.
- **Related artifact:** `11_READINESS_REVIEW/CLOSURE_CHECKLIST_AND_SPECIALIST_REVIEW_PACKET.md`.
- **Next decision:** After evidence-backed review, present a separate founder decision memo. Preserve all 12 systems and 136 feature IDs.


## D-022 — Ethiopian legal/privacy counsel brief
- **Date:** 18 December 2026
- **Decision:** Prepare NXP-LGL-001, a focused written-legal-review brief covering the proposed merchant reconciliation workflow, NBE payment-system classification, personal-data roles and lawful basis, local storage, cross-border data flows, contracting and staged approval requirements.
- **Classification:** Desk-research deliverable / engagement preparation.
- **Status:** BRIEF CREATED; COUNSEL NOT YET ENGAGED; NO LEGAL OPINION OBTAINED.
- **Rationale:** The internal readiness review identified legal classification and data-location questions as P0 blockers. These must be answered against the actual workflow and data flows by qualified Ethiopian counsel.
- **Boundaries:** This does not determine that the workflow is regulated or exempt, and does not authorize implementation, synthetic prototype, real-data processing, provider integration, payment initiation, money movement or production.
- **Related artifact:** `03_REGULATORY_FEASIBILITY/ETHIOPIAN_LEGAL_AND_PRIVACY_COUNSEL_BRIEF.md`.
- **Next action:** Founder to identify and engage qualified Ethiopian counsel for a written opinion. Preserve all 12 systems and 136 feature IDs.


## D-023 — Bounded synthetic prototype authorization
- **Date:** 18 December 2026
- **Question:** May the project begin a technical prototype while paid Ethiopian legal engagement is deferred?
- **Decision:** YES, for P-01 only: a strictly local, offline, synthetic-data reconciliation engine using invented in-memory records and Python standard library.
- **Classification:** APPROVED FOUNDER DECISION — LIMITED SCOPE.
- **Owner approval:** YES — founder instruction to proceed with the technical prototype after agreeing that formal legal engagement can be deferred until before publication.
- **Rationale:** Validate the core deterministic reconciliation concept without real financial data, provider connectivity, funds movement, hosting or customer exposure.
- **Authorized scope:** Exact-reference matching; explicit amount/currency mismatches; duplicate/ambiguous cases routed to human review; unmatched records; deterministic unit tests.
- **Deferred, not waived:** Qualified Ethiopian legal/privacy review remains mandatory before real-data processing, external pilot, provider integration, regulated activity or public release. Hosting/data-location review, independent security/backend/database review, operations/reliability and accounting reviews remain mandatory before their relevant capabilities are activated.
- **Prohibited:** Real merchant/customer/bank/provider data; statement imports; credentials/PINs/OTPs; database or cloud deployment; network calls; provider APIs; authentication or multi-tenant service; payment initiation, custody, settlement or money movement; public deployment or merchant use.
- **No implied approval:** This decision does not approve production technology selection, backend service development, UI deployment, any other NEXAPAY system, or closure of NXP-CLP-001 blockers.
- **Related artifact:** `12_SYNTHETIC_PROTOTYPE/PROTOTYPE_CHARTER.md`.
- **Next gate:** Verify P-01 tests and review results, then request a separate decision for any expanded prototype scope. Preserve all 12 systems and 136 feature IDs.

## D-025 — P-10 settlement allocation rules documentation milestone
- **Date:** 19 December 2026
- **Decision / instruction:** Proceed with the next planned milestone after P-09: prepare settlement allocation rules and business scenarios as documentation only.
- **Classification:** Founder instruction / documentation process milestone.
- **Status:** COMPLETED — NXP-PROT-014 created.
- **Authorized scope:** Conceptual vocabulary, provider-independent safety invariants, proposed allocation lifecycle, rule catalogue, synthetic scenarios, exception taxonomy, unresolved decisions and future implementation acceptance criteria.
- **Boundaries:** No allocation implementation, payment linking, fee calculation, accounting, imports, persistence, UI, APIs, backend service, network, provider integration, real data, payment initiation, funds movement, external pilot or production. D-023 and D-024 remain unchanged.
- **Related artifact:** `12_SYNTHETIC_PROTOTYPE/P10_SETTLEMENT_ALLOCATION_RULES_AND_SCENARIOS.md`.
- **Next gate:** Review P-10 unresolved business rules and prepare a separate narrow implementation proposal only if appropriate; any code change requires explicit founder approval. Preserve all 12 systems and 136 feature IDs.


## DRAFT D-026 — P-11 synthetic allocation engine implementation proposal
- **Date:** 19 December 2026
- **Status:** PROPOSAL PREPARED; NOT APPROVED FOR IMPLEMENTATION.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P11_SYNTHETIC_ALLOCATION_ENGINE_IMPLEMENTATION_PROPOSAL.md` (NXP-PROT-015 v0.1).
- **Purpose:** Define a narrow offline/in-memory synthetic allocation component for explicitly evidenced obligation-to-settlement-line allocation, partial balances, dual ceilings, duplicate/replay protection, deterministic results and optional correction lineage.
- **Decision requested:** Founder must explicitly approve the exact proposal before any P-11 code is written.
- **Boundaries:** D-023/D-024/D-025 remain unchanged. No allocation code, provider semantics, fee calculation, accounting, imports, persistence, UI, APIs, network, real data, payment initiation, funds movement, external pilot or production is authorized.
- **Preserved scope:** All 12 NEXAPAY systems and 136 feature IDs remain in the master blueprint.


## D-027 — P-11 synthetic allocation engine implementation approval
- **Date:** 19 December 2026
- **Question:** May the exact bounded P-11 proposal NXP-PROT-015 v0.1 be implemented?
- **Decision:** YES. The founder explicitly approved the P-11 proposal and emphasized that implementation must be handled with high confidence and care.
- **Classification:** APPROVED FOUNDER DECISION — LIMITED SCOPE.
- **Authorized scope:** Implement only the offline, local, in-memory, Python-standard-library synthetic allocation component and tests described in NXP-PROT-015, including immutable models, explicit evidence, eligible/allocatable amount declarations, partial allocations, dual ceilings, deterministic proposal/acceptance, duplicate/replay controls, stale-snapshot protection and append-only correction/supersession where safely testable.
- **Required engineering standard:** No inference from amount/time coincidence; no implicit amount derivation; no clamping, rounding, netting or cross-currency allocation; no mutation of prior snapshots; fail closed on ambiguity; separate structural errors from review findings; test every accepted invariant and adversarial boundary; run the complete existing and new suite in CI on the exact commit reported.
- **Authorized files:** `allocation_models.py`, `allocation_validation.py`, `allocation_engine.py`, `test_allocation.py`, `P11_TEST_RESULTS.md`, plus project control/README updates. Existing P-01–P-09 implementation files must remain unchanged.
- **Boundaries:** D-023 remains in force. No real data, imports, filesystem persistence, database, API, UI, authentication, multi-user service, network, cloud, provider integration, provider semantics, fee calculation, accounting, payment initiation, funds movement, external pilot or production. No change to the 12-system/136-feature baseline.
- **Verification gate:** Implementation is not considered complete until exact-source full-suite CI passes and the resulting commit and limitations are recorded. Test success is not independent QA or production assurance.
- **Related artifact:** `12_SYNTHETIC_PROTOTYPE/P11_SYNTHETIC_ALLOCATION_ENGINE_IMPLEMENTATION_PROPOSAL.md` (NXP-PROT-015 v0.1).


## D-028 — P-13 allocation engine corrective implementation approval
- **Date:** 19 December 2026
- **Question:** May the exact bounded NXP-PROT-018 v0.1 P-13 proposal be implemented?
- **Decision:** YES. The founder explicitly instructed “Proceed” after the exact proposal and its approval gate were presented.
- **Classification:** APPROVED FOUNDER DECISION — LIMITED SCOPE.
- **Authorized scope:** Correct allocation proposal provenance verification; enforce acyclic, single-successor, identity-preserving supersession lineage; validate evidence-reference types; fail closed on malformed snapshots; enforce append-only decision sequence and active amount ceilings; clarify proposal, rejection, review and idempotent replay outcomes. Add adversarial regression tests and exact-commit CI verification.
- **Authorized files:** allocation_models.py, allocation_validation.py, allocation_engine.py, test_allocation.py, P-13 test/results and implementation report, decision log, project status, change history, prototype README and root README only if necessary.
- **Required safeguards:** Recompute proposal metadata internally; persist only refreshed metadata; never trust caller findings; preserve immutable history; no cycles/self-links/multiple successors; preserve obligation/line/batch/namespace/currency identity; sequence strictly increases in append order; active totals remain within both explicit ceilings; malformed inputs fail closed; no implicit inference or amount derivation.
- **Verification gate:** Run the complete repository suite in GitHub Actions on the exact PR head, inspect CI and perform a focused second-pass review. Do not merge until results and remaining limitations are reported.
- **Boundaries:** D-023 remains in force. Offline, local, in-memory, invented synthetic data only. No imports, persistence, database, API, UI, authentication, network, cloud, provider integration, fee calculation, accounting, payment initiation, funds movement, external pilot or production. Preserve the 12-system/136-feature baseline.
- **Related artifact:** 12_SYNTHETIC_PROTOTYPE/P13_ALLOCATION_CORRECTIONS_IMPLEMENTATION_PROPOSAL.md (NXP-PROT-018 v0.1).


## D-029 — P-15 corrective implementation approval

- **Founder decision:** Approved NXP-PROT-021 v0.1 exactly as written on 19 December 2026.
- **Authorized milestone:** P-15 implementation of multi-generation correction-capacity calculation and historical idempotency/payload-fingerprint integrity checks.
- **Exact executable scope:** 12_SYNTHETIC_PROTOTYPE/allocation_engine.py, allocation_validation.py, and test_allocation.py.
- **Permitted evidence/control files:** P-15 implementation report and test results; this decision log; project status; change history; prototype README.
- **Required safeguards:** preserve full append-only history; exclude only the active correction target from active totals; validate unique historical idempotency keys; recompute historical payload fingerprints; fail closed on invalid history; preserve both amount ceilings and historical replay semantics.
- **Verification gate:** focused and full test suite; GitHub Actions on exact final PR head; changed-file scope review and source review. Merge requires a separate explicit founder approval.
- **Boundaries:** D-023 remains controlling. Offline, local, in-memory, Python standard library, invented synthetic data only. No real data, imports, persistence, database, API, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, funds movement, external pilot or production. Preserve the 12-system/136-feature baseline.
- **Related proposal:** 12_SYNTHETIC_PROTOTYPE/P15_ALLOCATION_CORRECTION_AND_PROVENANCE_IMPLEMENTATION_PROPOSAL.md (NXP-PROT-021 v0.1).
- **Status:** IMPLEMENTATION AND MERGE COMPLETED. PR #9 squash-merged on 19 December 2026 as `14094657ae931db827ca97058d9450f2e74c905f` after separate founder approval.


## D-030 — P-16 combined synthetic allocation subsystem adversarial review

- **Date:** 19 December 2026
- **Founder instruction:** “Yeah go” in response to the P-16 adversarial review recommendation.
- **Classification:** APPROVED REVIEW / DOCUMENTATION MILESTONE ONLY.
- **Status:** INTERNAL SOURCE REVIEW COMPLETED; FIVE FINDINGS RECORDED; DOCUMENTATION PR #10 SQUASH-MERGED to `main` as `ff39211ec7aae541e8228c943796aa1a220f0fd7`; NO CODE CHANGES AUTHORIZED.
- **Scope reviewed:** P-08 settlement models/validator/tests; P-11 allocation models/validator/engine/tests; P-13 and P-15 corrective implementation; related proposals, reports, CI workflow and test evidence.
- **Review artifact:** `12_SYNTHETIC_PROTOTYPE/P16_ADVERSARIAL_REVIEW_OF_COMBINED_ALLOCATION_SUBSYSTEM.md` (NXP-PROT-024 v0.1).
- **Key findings:** P16-01 evidence-reference trust boundary; P16-02 free-form decision reason; P16-03 missing obligation-version provenance in allocation history; P16-04 standalone settlement-validator malformed-input handling; P16-05 active-allocation helper assumes prior validation.
- **Recommendation:** prepare a narrow P-17 corrective proposal; do not modify executable code until separately approved.
- **Boundaries:** D-023 remains in force. Offline, local, in-memory, invented synthetic data only. No real data, imports, persistence, database, API, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, funds movement, external pilot or production. Preserve all 12 systems and 136 feature IDs.


## D-031 — P-17 corrective implementation approval

- **Date:** 19 December 2026
- **Question:** May the exact NXP-PROT-025 v0.1 P-17 proposal be implemented?
- **Decision:** YES. The founder explicitly approved the proposal with: “Yes proceed.”
- **Classification:** APPROVED FOUNDER DECISION — LIMITED SCOPE.
- **Authorized scope:** Implement the five P-16 corrections exactly within NXP-PROT-025: bound synthetic evidence assertions to obligation/line/source attributes while preserving the caller-assertion limitation; introduce controlled allocation decision reason codes; preserve obligation record-version provenance in accepted allocation history and fingerprints; make standalone settlement validation fail closed on malformed inputs; and prevent active-allocation history helpers from bypassing validation.
- **Authorized implementation surface:** `allocation_models.py`, `allocation_validation.py`, `allocation_engine.py`, `settlement_validation.py`, `test_allocation.py`, `test_settlement.py`, and directly related P-17 results/report and project-control documentation only.
- **Required safeguards:** Preserve P-15 multi-generation correction capacity, historical idempotency-key uniqueness and payload fingerprint verification. No legacy string-only evidence path may bypass assertion binding. Use only source versions that exist in current models. Keep reason codes finite and non-sensitive. Fail closed on malformed data. Add adversarial regression tests and run the complete suite in CI on the exact final PR head.
- **Verification gate:** Implementation is not complete until focused and full tests pass, exact-head GitHub Actions is inspected, and a second-pass source/diff review confirms the approved scope. Merge requires separate explicit founder approval.
- **Boundaries:** D-023 remains controlling. Offline, local, in-memory, Python standard library, invented synthetic data only. No real data, imports, persistence, database, API, UI, authentication, multi-user service, network, cloud, provider integration, external evidence verification, fees, accounting, payment initiation, funds movement, external pilot or production. Preserve the 12-system/136-feature baseline.
- **Related proposal:** `12_SYNTHETIC_PROTOTYPE/P17_CORRECTIVE_IMPLEMENTATION_PROPOSAL.md` (NXP-PROT-025 v0.1), PR #11.
- **Status:** IMPLEMENTED AND VERIFIED on PR #12 head 4b27183f9fa88b078a38bdeb6cf3561b3f6418f7; GitHub Actions run #52 (50411836804) passed 148/148 tests. Merge requires separate explicit founder approval.


## D-032 — P-20 synthetic evidence record resolution
- **Date:** 19 December 2026
- **Status:** APPROVED — LIMITED IMPLEMENTATION AUTHORIZATION.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P20_SYNTHETIC_EVIDENCE_RECORD_RESOLUTION_PROPOSAL.md` (NXP-PROT-030 v0.1).
- **Purpose:** Define a narrow synthetic-only typed evidence-record model and exact in-memory reference resolution for allocation assertions.
- **Proposed safeguards:** Immutable records; unique identities; exact namespace/reference resolution; exact obligation/batch/line/currency/version binding; fail-closed missing/duplicate/mismatched evidence; complete snapshot fingerprinting; historical validation; stale-proposal rejection; preserved idempotency, correction lineage and amount ceilings.
- **Trust boundary:** Evidence records remain caller-supplied invented fixtures. Resolution proves only referential consistency inside a synthetic snapshot, not authenticity, truth, authority, external evidence existence or real-world settlement.
- **Founder instruction:** “Okay proceed” on 19 December 2026, following presentation of the exact NXP-PROT-030 v0.1 proposal.
- **Authorized scope:** Implement immutable SyntheticEvidenceRecord fixtures, exact source-namespace/reference resolution, exact obligation/batch/line/currency/version binding, fail-closed missing/duplicate/mismatch handling, ordered snapshot fingerprinting and historical resolution checks. Limit executable changes to allocation models, validation, engine only as needed for fingerprints/snapshot preservation, and allocation tests.
- **Required verification:** Focused adversarial tests, full repository CI on exact final PR head, and second-pass source/diff review. Preserve all P-13/P-15 safeguards.
- **Merge:** Requires a separate explicit founder decision after verification.
- **Boundaries:** D-023 remains controlling: offline/local/in-memory invented synthetic data only. No real data, imports, persistence, APIs, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, funds movement, pilot or production.


## D-033 — P-20 synthetic evidence record resolution implementation
- **Date:** 19 December 2026
- **Founder instruction:** “Okay proceed” after the exact NXP-PROT-030 v0.1 proposal was presented.
- **Classification:** APPROVED FOUNDER DECISION — LIMITED SCOPE.
- **Authorized implementation:** Add immutable typed SyntheticEvidenceRecord fixtures and require each allocation evidence assertion to resolve to exactly one matching record within the source namespace and supplied in-memory snapshot. Match obligation ID/version, batch ID, line ID and currency exactly. Missing, duplicate, ambiguous or mismatched references fail closed.
- **Fingerprint/history requirements:** Include the complete ordered evidence-record collection in snapshot fingerprints; validate historical allocation assertions against the current snapshot's evidence records; stale proposals must be rejected. Preserve existing payload fingerprints, idempotency, correction lineage, decision sequencing, dual amount ceilings and integer minor-unit arithmetic.
- **Authorized files:** allocation_models.py, allocation_validation.py, allocation_engine.py only for evidence resolution/fingerprinting/snapshot preservation, test_allocation.py, and directly related P-20 reports and project-control documentation.
- **Trust boundary:** Records are invented caller-supplied fixtures. Resolution proves referential consistency only; it does not establish authenticity, truth, external existence, authority, provider recognition, real settlement or funds movement.
- **Boundaries:** D-023 remains controlling: offline/local/in-memory invented synthetic data only. No real data/imports/persistence/database/API/UI/authentication/network/cloud/provider integration/fees/accounting/payment initiation/custody/settlement/funds movement/external pilot/production. Preserve the 12-system/136-feature baseline.
- **Implementation status:** Implemented on PR #16. Exact-head CI run #69 (`50464626005`) passed 161/161 tests on `0bb4505c931a56bbd3f3bf2717442b5e283ae2d1`; documentation-updated PR head `47d096908597c80eb1eb2d3a53c85382b36e6d83` also passed run #72 (`50464736194`): 161/161 tests.
- **Review:** Internal second-pass source/diff review completed; no out-of-scope executable files or trust claims identified.
- **Reports:** `12_SYNTHETIC_PROTOTYPE/P20_IMPLEMENTATION_REPORT.md` and `P20_TEST_RESULTS.md`.
- **Verification gate:** No merge until exact-head full CI succeeds on the final PR head and final changed-file/source review is complete. Merge requires separate explicit founder approval.

## D-034 — P-21 adversarial integrity review

- **Date:** 19 December 2026
- **Founder instruction:** Proceed according to the established NEXAPAY roadmap without repeated routine confirmation requests.
- **Classification:** REVIEW / DOCUMENTATION MILESTONE.
- **Status:** COMPLETED; no executable code or tests changed.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P21_ADVERSARIAL_INTEGRITY_REVIEW.md` (NXP-PROT-033 v0.1).
- **Baseline:** P-20 merge commit `d9047a2b034fad98de42d98597aca9d1ec19121c`; exact-head CI run #74 passed 161/161.
- **Findings:** P21-01 malformed dataclass field corruption can escape controlled validation; P21-02 arbitrary iterable materialization is unbounded; P21-03 synthetic evidence kind is descriptive and unconstrained; P21-04 redundant Iterable import.
- **Decision:** Prepare a narrow P-22 proposal for P21-01. Do not change executable code under this review decision.
- **Boundaries:** D-023 remains controlling. Offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs.

## D-035 — P-22 malformed allocation snapshot field hardening

- **Date:** 19 December 2026
- **Founder instruction:** Continue the roadmap and implement P-22; the founder explicitly directed the next step as P-22 implementation after the exact NXP-PROT-034 v0.1 proposal was documented.
- **Classification:** APPROVED FOUNDER DECISION — LIMITED SCOPE.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P22_MALFORMED_SNAPSHOT_HARDENING_PROPOSAL.md` (NXP-PROT-034 v0.1).
- **Authorized executable files:** `12_SYNTHETIC_PROTOTYPE/allocation_validation.py` and `12_SYNTHETIC_PROTOTYPE/test_allocation.py` only.
- **Authorized behavior:** Validate runtime field types and shapes for all snapshot record classes and nested historical evidence assertions before hashing, sorting, lookup construction, counters or historical request reconstruction. Emit deterministic structural findings for malformed expected-class records. Ensure proposal generation fails closed and acceptance rejects without mutating the original snapshot.
- **Required safeguards:** Preserve P-13/P-15/P-20 evidence, fingerprint, replay, correction-lineage, sequence and dual-ceiling invariants. Do not broadly swallow programming errors. Preserve stable finding codes; add `ALLOC-045` for malformed expected-class record fields.
- **Deferred:** P21-02 iterable contract/resource bounds remain excluded as a separate API/behavior decision. P21-03 and P21-04 remain observations without immediate changes.
- **Verification:** PR #18 head `62c3b6b7bde509a4119e8ba0ecae0de0e1bb5634`; GitHub Actions run #86 (`50466749823`) passed the full suite: 164 passed, 0 failed, Ubuntu / CPython 3.12.16.
- **Reports:** `12_SYNTHETIC_PROTOTYPE/P22_IMPLEMENTATION_REPORT.md` and `P22_TEST_RESULTS.md`.
- **Boundaries:** D-023 remains controlling. Offline, local, in-memory, invented synthetic data only. No real data, imports, persistence, database, API, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, custody, settlement, funds movement, pilot or production. Preserve all 12 systems and 136 feature IDs.


## D-036 — P-23 bounded settlement validator input contract

- **Date:** 19 December 2026
- **Status:** APPROVED FOR LIMITED IMPLEMENTATION following explicit founder approval on 19 December 2026.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P23_BOUNDED_SETTLEMENT_INPUT_CONTRACT_PROPOSAL.md` (NXP-PROT-036 v0.1).
- **Source:** P21-02 in NXP-PROT-033: arbitrary iterable inputs are eagerly materialized and may be infinite or excessively large.
- **Approved input contract:** Exact built-in tuple/list containers only; reject arbitrary iterables, iterators, sets, mappings, strings/bytes, and subclasses; enforce maximum 10,000 elements independently for batches, lines and declared equations before traversal; reject oversized collections whole with stable `input_collection_too_large`; retain `invalid_input_collection` for unsupported types.
- **Proposed executable files:** `12_SYNTHETIC_PROTOTYPE/settlement_validation.py` and `test_settlement.py` only, plus directly related docs/reports.
- **Safeguards:** Preserve current bounded-input diagnostics, valid-element preservation, duplicate retention, deterministic output and all existing finding codes. No broad exception swallowing.
- **Founder decision:** YES. The founder approved NXP-PROT-036 v0.1 exactly as proposed on 19 December 2026. This authorizes only the bounded contract and file scope recorded above; merge still requires separate explicit approval.
- **Boundary:** D-023 remains controlling; offline, local, in-memory, invented synthetic data only. No real data, persistence, APIs, network, provider integration, payment initiation, custody, settlement, funds movement, pilot or production.


## D-037 — P-23 bounded settlement validator implementation authorization

- **Date:** 19 December 2026
- **Founder instruction:** “Yes I approve” in response to the exact NXP-PROT-036 v0.1 proposal and its 10,000-element finite-input contract.
- **Classification:** APPROVED FOUNDER DECISION — LIMITED SCOPE.
- **Authorized executable files:** `12_SYNTHETIC_PROTOTYPE/settlement_validation.py` and `12_SYNTHETIC_PROTOTYPE/test_settlement.py` only.
- **Authorized contract:** Exact built-in tuple/list containers only for batches, lines and declared equations; reject subclasses and arbitrary iterables without probing or traversal; check each collection length before traversal; reject more than 10,000 elements as a whole with stable `input_collection_too_large`; preserve `invalid_input_collection` for unsupported types; preserve accepted-input diagnostics, duplicates and deterministic outputs.
- **Required verification:** Boundary and adversarial tests; full repository suite on exact final PR head; second-pass source/diff review confirming only the authorized executable files changed. Merge requires separate explicit founder approval.
- **Boundaries:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, imports, persistence, APIs, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, custody, settlement, funds movement, pilot or production. Preserve all 12 product systems and 136 feature IDs.
- **Related artifact:** `12_SYNTHETIC_PROTOTYPE/P23_BOUNDED_SETTLEMENT_INPUT_CONTRACT_PROPOSAL.md` (NXP-PROT-036 v0.1).


## D-038 — P-24 P-21 low-priority finding disposition

- **Date:** 19 December 2026
- **Classification:** DOCUMENTATION-ONLY SOURCE REVIEW.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P24_P21_FINDING_DISPOSITION.md` (NXP-PROT-039 v0.1).
- **P21-03 disposition:** No code change. `evidence_kind` remains non-empty descriptive, non-authoritative metadata. Inspection confirms the engine does not branch on it or use it to determine trust, matching, amount or acceptance. A future semantic use requires a separately reviewed finite vocabulary and test proposal.
- **P21-04 disposition:** Resolved incidentally in P-23; the redundant `Iterable` imports are absent from merged `settlement_validation.py`.
- **P21-01/P21-02:** Addressed in P-22/P-23 respectively.
- **Executable scope:** None. No runtime code, tests, workflows, dependencies or product behavior changed.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs.


## D-039 — P-25 allocation request runtime integrity review

- **Date:** 19 December 2026
- **Classification:** INTERNAL ADVERSARIAL SOURCE REVIEW; DOCUMENTATION ONLY.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P25_ALLOCATION_REQUEST_RUNTIME_INTEGRITY_REVIEW.md` (NXP-PROT-040 v0.1).
- **Finding:** P25-01 — MEDIUM. `propose_allocation` checks only that the request is an `AllocationRequest` instance; it does not preflight its runtime fields. A deliberately corrupted frozen dataclass request can reach unsafe field access/serialization/comparison, and a bool amount can reach `AllocationEntry` construction where the strict constructor may raise.
- **Recommended correction:** P-26 proposal NXP-PROT-041 v0.1 adds a defensive request and nested assertion field-contract check, controlled `ALLOC-046` findings, fail-closed proposal/acceptance and adversarial tests.
- **Executable status:** No code or tests changed. P-26 implementation is not authorized pending founder decision on exact proposal and scope.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs.


## D-040 — P-26 allocation request runtime integrity implementation authorization

- **Date:** 19 December 2026
- **Founder decision:** Approved NXP-PROT-041 v0.1 exactly as proposed.
- **Source finding:** P25-01 (medium), documented in NXP-PROT-040 v0.1.
- **Authorized executable files:** `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`, `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`, and `12_SYNTHETIC_PROTOTYPE/test_allocation.py` only.
- **Required contract:** Preflight AllocationRequest and nested EvidenceAssertion runtime fields before hashing, comparisons, lookup or proposal/acceptance logic; malformed requests return deterministic `ALLOC-046`; proposal markers are `INVALID_REQUEST` distinct from `INVALID_SNAPSHOT`; acceptance rejects before recomputation/entry construction and returns the exact original snapshot unchanged.
- **Exclusions:** No change to allocation policy, evidence trust, decision vocabulary, amount semantics, settlement semantics, integrations, persistence, APIs, network, custody, settlement, funds movement, pilot or production.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs.


## D-041 — P-26 implementation and verification result

- **Date:** 19 December 2026
- **Authorization:** D-040; founder approved NXP-PROT-041 v0.1 exactly as proposed.
- **Implementation:** P-26 completed in PR #22. Malformed expected-class allocation requests and nested assertions now fail closed with deterministic `ALLOC-046`; `INVALID_REQUEST` is distinct from `INVALID_SNAPSHOT`; acceptance preserves the original snapshot object.
- **Executable scope:** Only `allocation_validation.py`, `allocation_engine.py`, and `test_allocation.py` changed.
- **Verification:** GitHub Actions run #116 (`50469080143`) passed **177/177** on implementation source commit `ebba7cae4b71abe0af72e033a918c7a1cf58bfdf`, Ubuntu / CPython 3.12.16.
- **Review:** Second-pass diff review confirms only the three authorized executable files changed; remaining changes are related documentation/project controls.
- **Merge:** PR #22 awaits separate founder merge approval; not merged.
- **Boundary:** D-023 remains controlling. Offline, local, in-memory, invented synthetic data only; preserve all 12 systems and 136 feature IDs.


## D-042 — P-26 merge authorization and closure

- **Date:** 19 December 2026
- **Founder decision:** Explicit approval to squash-merge PR #22.
- **Merge:** PR #22 merged to `main`; merge commit `c25b61d118ba3a905e09175463ef2a56c61c1028`; tested PR head `8c70ce9a0f2c8963086d698dfe3f658c4e0a6880`.
- **Verification:** Exact PR-head GitHub Actions run #120 (`50469233414`) passed the complete synthetic prototype suite: 177 passed, 0 failed, 0 errors, Ubuntu / CPython 3.12.16.
- **Scope review:** Only the three D-040-authorized executable files changed; remaining changes were directly related documentation and project-control updates.
- **Disposition:** P-26 closed and merged. This does not constitute independent security certification, legal/accounting approval, provider validation or production readiness.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs; no real data, persistence, APIs, network, provider integration, payment initiation, custody, settlement, funds movement, pilot or production.


## D-045 — P-28 allocation request runtime subclass hardening authorization

- **Date:** 19 December 2026
- **Founder decision:** Approved NXP-PROT-045 v0.1 exactly as proposed; implementation authorized.
- **Source finding:** P27-01 (medium), documented in NXP-PROT-044 v0.1.
- **Authorized executable files:** `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`, `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`, and `12_SYNTHETIC_PROTOTYPE/test_allocation.py` only.
- **Required contract:** Exact `AllocationRequest` and `EvidenceAssertion` runtime types; reject model subclasses and string subclasses before custom attribute/equality/hash behavior; preserve exact built-in `"explicit_evidence"` and exact `AllocationDecisionReason.EXPLICIT_EVIDENCE`; map unsupported types to deterministic `ALLOC-047`; retain `ALLOC-046` for malformed ordinary fields; preserve invalid-request markers, controlled direct-fingerprint failure and exact snapshot identity on acceptance rejection.
- **Exclusions:** No allocation policy, evidence authority, settlement, amount, correction, replay or product-system scope change. No dependencies, workflows, APIs, UI, persistence, network, provider integrations, payment initiation, custody, settlement, funds movement, pilot or production.
- **Merge:** Implementation approval does not authorize merging the implementation PR; separate founder approval remains required.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.


## D-046 — P-28 implementation and exact-head verification

- **Date:** 19 December 2026
- **Authorization:** D-045; founder approved NXP-PROT-045 v0.1 exactly.
- **Implementation PR:** #25, branch `p28-allocation-request-subclass-hardening`; executable/test snapshot `27eb819dd146f113a9b2da5d7550b8523937e29c`; documentation-updated PR head tested by run #134 `3e92557f3a1e3fffa93cd9c6338972a657fa67d8`.
- **P27-01 correction:** Exact request/assertion model types are checked before field access. String subclasses are rejected before custom equality/hash behavior. Exact built-in `"explicit_evidence"` and exact `AllocationDecisionReason.EXPLICIT_EVIDENCE` remain compatible. Unsupported types produce deterministic `ALLOC-047`; malformed ordinary values retain `ALLOC-046`.
- **Tests:** Adversarial coverage includes request/assertion subclasses overriding attribute access, an overriding property descriptor, hostile string subclasses across request/assertion fields (including currency, assertion basis and decision reason), repeated deterministic findings, proposal/acceptance rejection, snapshot identity and direct fingerprint failure.
- **Verification:** GitHub Actions run #134 (`50473115026`) passed the full suite on PR head `3e92557f3a1e3fffa93cd9c6338972a657fa67d8`: **182 passed, 0 failed, 0 errors**, Ubuntu / CPython 3.12.16. Subsequent commits, if any, are documentation-only.
- **Second-pass scope review:** PR #25 changes exactly six files: the three D-045-authorized executable files, decision log, project status and implementation report. No other executable files, dependencies, workflows or product scope changed.
- **Merge:** PR #25 remains open and mergeable. Separate founder merge authorization is required; implementation approval did not authorize merge.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs; no real data, persistence, network, integrations, payment initiation, custody, settlement, funds movement, pilot or production.


## D-047 — P-28 squash-merge authorization and closure

- **Date:** 19 December 2026
- **Founder decision:** Explicit “Yes” authorizing squash-merge of verified PR #25.
- **Merge:** PR #25 successfully squash-merged to `main`; merge commit `d65aaeed72aea6679e9b4daa9d1b3a3ed5857289`.
- **GitHub confirmation:** PR #25 is closed with `merged=true`; merge timestamp recorded by GitHub.
- **Verification basis:** GitHub Actions run #137 (`50486501198`) passed 182/182 on reconciled merge-tree commit `8ace74557a3a891beb489ed381b82efc8fa2b75d`. Final PR head `7ec5af11972b4c02af3c7ee11b8ae1cc102e2188` differed only by a project-status documentation update; all three executable files were unchanged.
- **CI precision:** No separate push-triggered workflow run was returned for the squash merge commit. Run #137 is not represented as having executed on the merge commit.
- **Disposition:** P-28 implementation and merge gate closed. This does not constitute independent security certification, legal/accounting approval, provider validation or production readiness.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs; no real data, persistence, network, integrations, payment initiation, custody, settlement, funds movement, pilot or production.



## D-048 — P-29 adversarial review of P-28

- **Date:** 19 December 2026
- **Classification:** INTERNAL ADVERSARIAL SOURCE REVIEW; DOCUMENTATION ONLY.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P29_ADVERSARIAL_REVIEW_OF_P28.md` (NXP-PROT-048 v0.1).
- **Baseline:** P-28 squash merge commit `d65aaeed72aea6679e9b4daa9d1b3a3ed5857289`.
- **Finding:** P29-01 — MEDIUM. `accept_allocation` checks `isinstance(proposal, AllocationProposal)` and reads `proposal.request` before establishing an exact proposal runtime type. A subclass can override attribute access or a request descriptor and raise before the P-28 request preflight executes.
- **Disposition:** P-29 is documentation-only. No executable code, tests, workflows, dependencies or product behavior changed.
- **Next:** Prepare P-30 narrow corrective implementation proposal for P29-01 only. No code changes until separately authorized.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs; no real data, persistence, APIs, network, provider integration, payment initiation, custody, settlement, funds movement, pilot or production.


## D-049 — P-30 allocation proposal container runtime hardening implementation

- **Date:** 19 December 2026
- **Founder decision:** Explicit approval of NXP-PROT-049 v0.1 exactly as written, authorizing implementation in `allocation_engine.py` and `test_allocation.py` only.
- **Implementation:** PR #26, branch `p30-allocation-proposal-runtime-hardening`.
- **Contract:** `accept_allocation` now requires exact `AllocationProposal` runtime type before reading proposal fields; unsupported proposal subclasses return existing `ALLOC-035` without invoking custom attribute behavior.
- **Regression tests:** Hostile `__getattribute__`, hostile `request` descriptor, and ordinary wrong-type input. Rejection preserves exact original snapshot identity.
- **Verification:** GitHub Actions run #145 (`50487347421`) passed 185/185 on code commit `e366bc83351566b9fcd399ea8bba6f3fc5e8b3f2`. Exact PR-head run #147 (`50487469809`) also passed **185/185** on `817233157865646796c0a0c8510d489ddfe234e5`, Ubuntu / CPython 3.12.16. Run #144 exposed a missing test import; it was corrected before the passing runs. A final run will verify the documentation-only verification-record refresh.
- **Review:** Compare against main confirms exactly two changed executable files, both explicitly authorized. Second-pass review confirms the exact-type guard occurs before any proposal attribute access.
- **Merge:** Not authorized by implementation approval. Separate explicit founder authorization is required.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs; no real data, persistence, APIs, network, provider integration, payment initiation, custody, settlement, funds movement, pilot or production.


## D-050 — P-30 squash-merge authorization and closure

- **Date:** 19 December 2026
- **Founder decision:** Explicit “Yes” authorizing squash-merge of verified PR #26.
- **Merge:** PR #26 successfully squash-merged to `main`; merge commit `d4477ead3c97f8adcd828d2c0d2dcc0290d3e341`.
- **GitHub confirmation:** PR #26 is closed with `merged=true`; merge timestamp recorded by GitHub.
- **Verification basis:** Exact final PR-head GitHub Actions run #149 (`50487539782`) passed **185/185**, 0 failures, 0 errors, Ubuntu / CPython 3.12.16 on `3c605438404cc5881a36b542fcd29a6962ab0038`.
- **Disposition:** P-30 implementation and merge gate closed. This does not constitute independent security certification, legal/accounting approval, provider validation or production readiness.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.

## D-051 — P-31 adversarial review of P-30

- **Date:** 19 December 2026
- **Classification:** INTERNAL ADVERSARIAL SOURCE REVIEW; DOCUMENTATION ONLY.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P31_ADVERSARIAL_REVIEW_OF_P30.md` (NXP-PROT-052 v0.1).
- **Baseline:** P-30 squash merge commit `d4477ead3c97f8adcd828d2c0d2dcc0290d3e341`.
- **Finding:** P31-01 — MEDIUM. Exact `AllocationProposal` containers do not yet have a complete runtime field contract. Malformed metadata values can execute custom comparison behavior before controlled rejection.
- **Disposition:** P-31 is documentation-only; no executable code or tests changed.
- **Next:** Prepare a narrow P-32 implementation proposal for P31-01 only. Implementation requires separate explicit founder approval.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs.


## D-052 — P-32 allocation proposal metadata runtime contract proposal

- **Date:** 19 December 2026
- **Classification:** PROPOSAL ONLY; NOT IMPLEMENTED.
- **Artifact:** `12_SYNTHETIC_PROTOTYPE/P32_ALLOCATION_PROPOSAL_METADATA_RUNTIME_CONTRACT_PROPOSAL.md` (NXP-PROT-053 v0.1).
- **Source:** P31-01, documented in NXP-PROT-052 v0.1.
- **Proposed executable files:** `12_SYNTHETIC_PROTOTYPE/allocation_engine.py` and `12_SYNTHETIC_PROTOTYPE/test_allocation.py` only.
- **Required contract:** Exact runtime validation of every `AllocationProposal` field and nested `AllocationFinding` fields before comparisons or other behavior-sensitive operations; deterministic `ALLOC-035` rejection for malformed proposal metadata; exact original snapshot identity preserved; no hostile methods invoked.
- **Approval boundary:** No implementation until explicit founder approval of NXP-PROT-053 v0.1. A later implementation PR requires separate explicit merge authorization.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs; no real data, persistence, APIs, network, provider integration, payment initiation, custody, settlement, funds movement, pilot or production.


## D-053 — P-32 allocation proposal metadata runtime contract implementation approval

- **Date:** 19 December 2026
- **Founder decision:** Explicit approval of NXP-PROT-053 v0.1, authorizing implementation strictly within the proposal's stated executable files, metadata runtime contract, rejection behavior and tests.
- **Implementation branch:** p32-allocation-proposal-metadata-contract.
- **Merge boundary:** This approval authorizes implementation only. The resulting PR must pass exact-head CI and second-pass review; a separate explicit founder authorization is required before merge.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs; no real data, persistence, APIs, network, provider integration, payment initiation, custody, settlement, funds movement, pilot or production.


## D-054 — Standing founder delegation for routine NEXAPAY engineering execution and verified merges

- **Date:** 19 December 2026
- **Founder instruction:** Proceed autonomously through the approved technical roadmap. Do not repeatedly request routine implementation or merge approvals. Take responsibility for implementation, documentation, testing, CI, source/diff review, GitHub operations and merging verified in-scope PRs.
- **Operational authority:** This standing instruction authorizes routine in-scope engineering changes and squash-merging PRs after exact-head CI passes and second-pass scope review. Do not pause for a separate approval at each ordinary technical milestone.
- **Continuing limits:** Do not treat this as authorization for real financial data, external provider connections, authentication, APIs, persistence, cloud/network activity, payment initiation, custody, settlement, funds movement, external pilots, production deployment, legal/regulatory representations or any action outside the synthetic-only D-023 boundary. Escalate only if a genuinely consequential external authorization or a material scope expansion is required.
- **P-32 closure:** Founder approved merge of PR #29. It was squash-merged to `main` as `37bd68b9de287529202b05aecd850f4b2c955257`. Exact PR-head run #161 and post-merge run #162 each passed 193/193 tests.
- **Execution rule:** Continue sequentially without repeated routine approval requests; document material decisions and verify every claimed result.
- **Boundary:** D-023 remains controlling. Preserve all 12 product systems and 136 feature IDs.


## D-055 — P-33 adversarial review finding and P-34 corrective scope

- **Date:** 19 December 2026
- **Review:** P-33 / NXP-PROT-056 v0.1, documentation-only review of P-32 merge commit `37bd68b9de287529202b05aecd850f4b2c955257`.
- **Finding:** P33-01 — MEDIUM. An untrusted non-AllocationRequest value can execute a hostile `__class__` property through `isinstance` before P-28's exact-type request guard.
- **Correction:** P-34 / NXP-PROT-057 v0.1 limits executable changes to `allocation_engine.py` and `test_allocation.py`; exact type dispatch must preserve ALLOC-047 for request subclasses and ALLOC-035 for unrelated values.
- **Execution:** D-054 standing founder delegation applies; implement, test, review and merge without another routine approval.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.


## D-056 — P-35 implementation of P-34 request-field exact-type correction

- **Date:** 19 December 2026
- **Source:** P33-01, reviewed in NXP-PROT-056 v0.1; scope specified in NXP-PROT-057 v0.1.
- **Implementation:** Removed the `isinstance` check on untrusted `AllocationProposal.request` values. Exact `type()` dispatch now safely distinguishes exact requests, AllocationRequest subclasses (`ALLOC-047`) and unrelated objects (`ALLOC-035`).
- **Tests:** Added hostile `__class__` property and plain unrelated-object regression coverage. Existing P-28/P-30/P-32 protections remain in scope.
- **Executable scope:** Only `12_SYNTHETIC_PROTOTYPE/allocation_engine.py` and `12_SYNTHETIC_PROTOTYPE/test_allocation.py`.
- **Execution:** Per D-054, proceed through CI, second-pass review and verified merge without another routine approval.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.


## D-057 — P-35 verified implementation and merge closure

- **Date:** 19 December 2026
- **PR:** #32, squash-merged to `main` as `5618961866541fa09e0640e989d5b4842abe7825`.
- **Exact PR-head CI:** Run #170 (`50493127213`) passed 195/195 tests on `c5897f0d4783cd42174a5a32de96c91c5cbe13d1`.
- **Post-merge CI:** Run #171 (`50493183586`) passed 195/195 on the merge commit.
- **Scope review:** Exactly two authorized executable files and five directly related documentation/project-control files changed.
- **Disposition:** P33-01 closed by P-35. Continue with P-36 adversarial review under standing delegation D-054.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.


## D-058 — P-36 review closure and P-37 cross-component review

- **Date:** 19 December 2026
- **P-36:** NXP-PROT-060 v0.1 reviewed P-35 merge commit `5618961866541fa09e0640e989d5b4842abe7825`; no new finding. P33-01 is closed for the request-field dispatch boundary.
- **P-35 verification:** Exact PR-head run #170 and post-merge run #171 each passed 195/195 tests.
- **Next:** P-37 broad adversarial review of P-22 snapshot validation and cross-component allocation invariants. Documentation-only review first; any necessary code correction will be narrowly scoped and executed under D-054.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs.


## D-059 — P-37 cross-component allocation validation findings

- **Date:** 19 December 2026
- **Review:** P-37 / NXP-PROT-061 v0.1, source review of merged allocation snapshot validation and request proposal entrypoints.
- **P37-01 — MEDIUM:** `validate_snapshot` and `_well_formed_record` use `isinstance`, dynamic attribute reads, tuple-subclass traversal and string-subclass operations for snapshot containers and nested records. Hostile subclasses can raise before stable ALLOC-030/ALLOC-045 findings.
- **P37-02 — MEDIUM:** `propose_allocation` still uses `isinstance(request, AllocationRequest)` before P-28's exact runtime preflight; an unrelated object can execute a hostile `__class__` property.
- **Next:** P-38 proposal limited to `allocation_validation.py`, `allocation_engine.py` and `test_allocation.py`, preserving existing finding codes, enum compatibility, snapshot invariants and proposal semantics.
- **Execution:** D-054 standing founder delegation authorizes implementation, verification and merge of the bounded correction without repeated approvals.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.


## D-060 — P-38 snapshot runtime contract corrective scope

- **Date:** 19 December 2026
- **Sources:** P37-01 and P37-02, documented in NXP-PROT-061 v0.1.
- **Scope:** P-38 / NXP-PROT-062 v0.1 authorizes a narrow correction limited to `allocation_validation.py`, `allocation_engine.py` and `test_allocation.py`.
- **Required controls:** Exact AllocationSnapshot and record model types; exact built-in tuple and text contracts; exact nested EvidenceAssertion; safe request dispatch in `propose_allocation`; safe snapshot fallback in `accept_allocation`.
- **Compatibility:** Preserve stable ALLOC-030/020/045, ALLOC-046/047, AllocationDecisionReason enum compatibility, settlement bounds, all allocation semantics and all 12 systems / 136 feature IDs.
- **Execution:** D-054 standing delegation applies; implement, verify and merge without another routine approval.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, external integrations, persistence, APIs, network, payment initiation, custody, settlement, funds movement, pilot or production.


## D-061 — P-39 exact snapshot and proposal-entrypoint runtime hardening

- **Date:** 19 December 2026
- **Source:** P37-01/P37-02, documented in NXP-PROT-061 v0.1; implementation scope NXP-PROT-062 v0.1.
- **Implementation:** Exact snapshot and record type preflight; exact nested EvidenceAssertion; exact stored tuple and built-in text contracts; safe request dispatch in `propose_allocation`; exact-type snapshot fallback in `accept_allocation`.
- **Compatibility:** Preserve ALLOC-030/020/045, ALLOC-046/047, AllocationDecisionReason enum compatibility, settlement input bounds and allocation invariants.
- **Executable scope:** Only `allocation_validation.py`, `allocation_engine.py` and `test_allocation.py`.
- **Tests:** Adversarial coverage for hostile snapshot/record subclasses, nested assertion, tuple iteration, string methods, hostile request `__class__`, request subclasses and snapshot fallback.
- **Execution:** D-054 standing delegation applies through CI, second-pass review and verified merge.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.


## D-062 — P-39 verified implementation and merge closure

- **Date:** 19 December 2026
- **PR:** #36 squash-merged as `0999fca2527af9622a1c27e9a878b9b70339fbdb`.
- **Exact PR-head CI:** Run #180 (`50494157939`) passed 206/206 on `c135656b83921f8f7c3608d57d3f8e9c6dd66cd1`.
- **Post-merge CI:** Run #181 (`50494214132`) passed 206/206 on the merge commit.
- **Scope:** Three authorized executable files and five directly related documentation/project-control files; second-pass review confirmed no unrelated executable changes.
- **Disposition:** P37-01 and P37-02 closed. P-40 adversarial review proceeds under D-054.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.


## D-063 — P-41 settlement validator runtime-integrity finding

- **Date:** 19 December 2026
- **Review:** P-41 / NXP-PROT-066 v0.1, documentation-only source review of `settlement_validation.py`, `settlement_models.py` and `test_settlement.py`.
- **Finding:** P41-01 — MEDIUM. `collect()` uses `isinstance(item, expected)` and retains subclasses; later logic assumes constructor-validated fields and uses them in hashing, dictionaries, comparisons and sorting. A hostile subclass or corrupted exact record can escape the controlled `invalid_input_element` path.
- **Required correction:** Safe exact runtime type dispatch and preflight of SettlementBatch, SettlementLine and DeclaredBatchEquation fields before any downstream operations; preserve exact tuple/list input contract, 10,000 cap and existing findings.
- **Next:** P-42 proposal limited to `settlement_validation.py` and `test_settlement.py`; implement and merge under D-054.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.


## D-064 — P-42 settlement element runtime-contract corrective scope

- **Date:** 19 December 2026
- **Source:** P41-01, documented in NXP-PROT-066 v0.1.
- **Scope:** P-42 / NXP-PROT-067 v0.1 authorizes executable changes only to `settlement_validation.py` and `test_settlement.py`.
- **Required correction:** Exact SettlementBatch, SettlementLine and DeclaredBatchEquation types; preflight exact built-in text/currency/integer/tuple fields before any hashing, dictionary/set operations, comparisons, arithmetic, traversal or sorting.
- **Compatibility:** Preserve P-23 exact built-in tuple/list outer containers, 10,000 cap, invalid_input_element, valid observation preservation, duplicate semantics, deterministic findings and all existing settlement behavior.
- **Execution:** D-054 standing delegation applies through implementation, CI, second-pass review and verified merge.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs; no real data, integrations, payment initiation, custody, settlement, funds movement, pilot or production.


## D-065 — P-43 settlement element runtime hardening

- **Date:** 19 December 2026
- **Source:** P41-01 / NXP-PROT-066 v0.1; implementation scope P-42 / NXP-PROT-067 v0.1.
- **Implementation:** Exact model types and runtime field preflight for SettlementBatch, SettlementLine and DeclaredBatchEquation before any dictionary, set, comparison, arithmetic, inner traversal or sorting operations.
- **Compatibility:** Preserve P-23 exact outer tuple/list contract, 10,000-element cap, invalid_input_element, valid observation/duplicate preservation and deterministic settlement findings.
- **Executable scope:** Only `settlement_validation.py` and `test_settlement.py`.
- **Tests:** Hostile class spoofing, hostile model subclasses, corrupted exact records, hostile text methods and inner tuple iteration.
- **Execution:** D-054 standing delegation applies through CI, second-pass review and verified merge.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.


## D-066 — P-43 verified settlement runtime hardening and merge closure

- **Date:** 19 December 2026
- **PR:** #40 squash-merged as `e21adbacaa467c40f4f67920932f3cc8c202ba8a`.
- **Exact PR-head CI:** Run #189 (`50494851157`) passed 212/212 on `47ae13002839eeecc010adddbbf2c720870f3079`.
- **Post-merge CI:** Run #190 (`50494904493`) passed 212/212 on the merge commit.
- **Scope:** Exactly two executable files and five directly related documentation/project-control files changed; second-pass review confirmed no unrelated paths.
- **Disposition:** P41-01 closed. P-44 adversarial review proceeds under D-054.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.


## D-067 — P-45 settlement/allocation validator integration review

- **Date:** 19 December 2026
- **Baseline:** P-39 merge `0999fca2527af9622a1c27e9a878b9b70339fbdb`; P-43 merge `e21adbacaa467c40f4f67920932f3cc8c202ba8a`.
- **Review scope:** Cross-component compatibility between allocation snapshot validation and settlement validation, including exact record contracts, list handoff, ALLOC-025 mapping, outer 10,000-element bounds and preserved business invariants.
- **Classification:** Internal documentation-only review; no executable changes authorized or required by this review.
- **Execution:** D-054 standing delegation applies; continue without repeated routine approvals.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs.


## D-068 — P-45 integration review closure and P-46 correction/replay review

- **Date:** 19 December 2026
- **P-45:** NXP-PROT-071 v0.1 completed. Allocation snapshot validation and settlement validation compose as intended: validated records are handed off in built-in lists accepted by the settlement validator; ALLOC-025 mapping and the P-23 10,000-element outer cap remain compatible. No integration finding.
- **P-46:** NXP-PROT-072 v0.1 completed, documentation-only review of correction lineage, replay, idempotency, history validation, fingerprint recomputation and post-acceptance invariants. No new finding. Existing three-generation correction and exact replay tests support the reviewed invariants.
- **Boundary:** D-023 remains controlling; D-054 standing execution delegation applies.


## D-069 — P-47 model-constructor runtime-boundary findings and P-48 corrective scope

- **Date:** 19 December 2026
- **Review:** P-47 / NXP-PROT-073 v0.1, documentation-only review of settlement/allocation model constructors and tests.
- **Findings:** P47-01 — MEDIUM, string/integer subclasses may invoke overridden behavior during construction; P47-02 — MEDIUM, tuple/list subclasses may execute iteration during normalization; P47-03 — MEDIUM, nested `isinstance` and decision-reason set membership may invoke hostile class/hash/equality behavior.
- **Proposal:** P-48 / NXP-PROT-074 v0.1 limits executable changes to `settlement_models.py`, `allocation_models.py`, `test_settlement.py` and `test_allocation.py`.
- **Required behavior:** Exact built-in scalar checks before methods/comparisons; exact built-in containers before iteration; exact EvidenceAssertion type; exact built-in string or supported exact enum decision reason. Preserve documented valid built-in inputs, list normalization, currency normalization and enum compatibility.
- **Execution:** D-054 applies through implementation, verification, review and verified merge without further routine approval.
- **Boundary:** D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs.


## D-070 — P-49 model-constructor runtime hardening implementation

- Date: 19 December 2026.
- Source: P47-01/P47-02/P47-03, reviewed in NXP-PROT-073 v0.1; scope P-48 / NXP-PROT-074 v0.1.
- Implementation: Settlement/allocation constructors require exact built-in text and integer types before invoking methods or comparisons; exact tuple/list containers before normalization; exact nested EvidenceAssertion; exact string or exact supported decision-reason enum.
- Compatibility: Preserve exact built-in list/tuple inputs, list-to-tuple normalization, lowercase currency normalization, bool rejection, existing invalid-value exception categories and enum/string support.
- Executable scope: only settlement_models.py, allocation_models.py, test_settlement.py and test_allocation.py.
- Execution: D-054 applies through focused/full tests, exact-head CI, second-pass review and verified merge without further routine approval.
- Boundary: D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs.


## D-071 — P-49 verified merge closure and P-50 review

- Date: 19 December 2026.
- PR: #46 squash-merged as a27cef07d47667f2dee944e1e1a867ad80642ba3.
- Exact PR-head CI: run #203 (50497191506) passed 224/224 on bae6d51f30c96d9a09311671e256a14addce3cd4.
- Post-merge CI: run #204 (50497261718) passed 224/224 on the merge commit.
- Scope: four authorized executable files and five related documentation/project-control files; second-pass review found no out-of-scope paths.
- P-50: NXP-PROT-077 v0.1 completed; no new finding. P47-01/P47-02/P47-03 closed.
- Boundary: D-023 remains controlling; D-054 standing delegation applies.


## D-072 — P-50/P-51 constructor and integration review closure

- Date: 19 December 2026.
- P-50: NXP-PROT-077 v0.1 completed; no new finding after P-49. P47-01/P47-02/P47-03 closed.
- P-51: NXP-PROT-078 v0.1 completed, documentation-only cross-component review of model constructors, snapshot/settlement validators, proposal/request preflights, acceptance, correction and replay paths. No new finding.
- P-49 evidence: exact PR-head run #203 (50497191506) passed 224/224; post-merge run #204 (50497261718) passed 224/224.
- Boundary: D-023 remains controlling; D-054 standing delegation applies.


## D-073 — P-52 P-10 scenario coverage findings and P-53 test-only scope

- **Date:** 19 December 2026
- **Review:** P-52 / NXP-PROT-079 v0.1, requirements-to-test traceability review of P-10 scenarios against the current synthetic settlement/allocation suite.
- **Findings:** P52-01 — MEDIUM, missing end-to-end coverage for one obligation receiving explicit partial allocations across multiple batches (S-02). P52-02 — LOW, missing end-to-end coverage for multiple obligations allocated independently across distinct lines in one batch (S-01).
- **Proposal:** P-53 / NXP-PROT-080 v0.1, test-only addition limited to test_allocation.py; no production code changes.
- **Compatibility:** Use only explicit synthetic evidence and declared eligible/allocatable amounts. Preserve currency isolation, dual ceilings, immutable history and deterministic acceptance.
- **Execution:** D-054 applies through tests, CI, review and verified merge without further routine approval.
- **Boundary:** D-023 remains controlling; no real data, integrations, persistence, network, payment initiation, custody, settlement, funds movement, pilot or production.


## D-074 — P-54 P-10 scenario coverage tests

- Date: 19 December 2026.
- Source: P52-01/P52-02; proposal P-53 / NXP-PROT-080 v0.1.
- Implementation: Added two end-to-end synthetic allocation tests for one obligation across two batches (S-02) and two obligations across distinct lines in one batch (S-01).
- Executable scope: only test_allocation.py; no production code changed.
- Execution: D-054 applies through exact-head CI, second-pass review and verified merge without further routine approval.
- Boundary: D-023 remains controlling; no provider-specific behavior, real data, integrations, persistence, network or funds movement.


## D-075 — P-54 verified merge closure and P-55 review

- Date: 19 December 2026.
- PR #50 squash-merged as b7f4e4f965abe6c0b77693593ab9d132a61240cf.
- Exact PR-head CI run #214 (50498087305) passed 226/226 on 86f18643b2c364a276c81e9190158da6f89fb09b.
- Post-merge CI run #215 (50498175084) passed 226/226 on the merge commit.
- Scope: only test_allocation.py changed as executable code plus five directly related documentation/project-control files.
- P-55 / NXP-PROT-083 v0.1 completed; no new finding.
- Boundary: D-023 remains controlling; D-054 standing delegation applies.


## D-076 — P-56 P-11 approved-scope coverage review

- Date: 19 December 2026.
- Review: P-56 / NXP-PROT-084 v0.1, requirements-to-test traceability review against D-027 and P-10/P-11 approved synthetic scope.
- Result: No new finding. The current 226-test suite covers the approved core invariants: immutable synthetic models, explicit evidence binding, declared eligible/allocatable amounts, partial allocations, dual ceilings, proposal/acceptance separation, stale snapshot rejection, idempotency/replay, append-only correction lineage, deterministic outputs, settlement structure and adversarial runtime boundaries.
- P-54 closes the two missing positive scenario topologies: one obligation across multiple batches and multiple obligations/lines within one batch.
- Intentional exclusions remain out of scope and require separate provider/accounting decisions before any future implementation.
- Boundary: D-023 remains controlling; D-054 standing delegation applies. Preserve all 12 systems and 136 feature IDs.


## D-077 — P-57 post-prototype stage-gate reconciliation

- **Date:** 19 December 2026.
- **Review:** P-57 / NXP-REV-002 v0.1, documentation-only reconciliation of the pre-prototype readiness review, closure packet, current status, D-027/D-054 and P-49/P-54/P-56 evidence.
- **Decision record:** D-027 approved only the bounded synthetic P-11 scope; D-054 later authorized routine in-scope implementation, tests, review and verified merges. P-49 and P-54 are merged and verified; P-54 exact-head and post-merge CI each passed 226/226.
- **Correction:** NXP-REV-001 and NXP-CLP-001 remain valid historical reviews, but their statements that no synthetic prototype was authorized are superseded by D-027. Their restrictions on real-data use, provider integration, production, legal/privacy clearance and independent specialist reviews remain unchanged.
- **Next-stage disposition:** P-11 approved synthetic core has no outstanding P-56 coverage finding. Customer discovery remains unvalidated; interviews remain waived for now under D-013. Stage 2 is desk research only; Stage 3 legal/privacy review remains open. No real data, integrations, payment initiation, custody, settlement execution, funds movement, pilot or production is authorized.
- **Boundary:** D-023 remains controlling; preserve all 12 systems and 136 feature IDs.


## D-078 — P-58 Ethiopia payment ecosystem primary-source refresh

- **Date:** 19 December 2026.
- **Review:** P-58 / NXP-MKT-001 v0.1, dated refresh of official NBE, EthSwitch, ENA and Ministry of Justice / Federal Negarit Gazette sources.
- **Verified source observations:** NBE's live register displays 6 PIIs and 21 PSOs with commercialized, pilot and revoked statuses; EthSwitch reports 387 million interoperable transactions worth ETB 1.26 trillion in FY 2025/26; Ministry of Justice lists PDP Proclamation 1321/2024 as in force; the Gazette text contains data-localization and cross-border transfer provisions. NBE's NDPS page continues to label BRIDGE 2030 as draft despite ENA's launch report.
- **Product interpretation:** National wallet interoperability, instant payment and QR are established ecosystem capabilities. Do not claim NEXAPAY creates them. A neutral cross-provider merchant close-out/exception workflow remains only a hypothesis and must be tested against provider/network reconciliation tools.
- **Open evidence:** No customer interviews, provider outreach, API access, pricing verification, counsel opinion or regulator guidance was obtained. Provider status is a live-page snapshot and must be rechecked.
- **Boundary:** D-023 remains controlling. No real data, provider integrations, payment initiation, custody, settlement execution, funds movement, pilot or production.


## D-079 — P-59 Ethiopian counsel brief and regulatory issue-map refresh

- **Date:** 19 December 2026.
- **Source:** P-58 / NXP-MKT-001 v0.1 and source-register entries SRC-011–SRC-017.
- **Update:** NXP-LGL-001 and the initial regulatory issues map now reflect the current MoJ listing of PDP Proclamation 1321/2024 as in force, the Article 18–22 data-transfer/data-sovereignty provisions, the current NBE PII/PSO register snapshot, and the reported EthioPay IPS rollout.
- **Governance correction:** D-027 approved and the project completed a bounded synthetic P-11 prototype. This does not authorize real-data processing, provider integration, payment initiation, custody, settlement execution, production backend, pilot or production. The counsel brief now requests legal review for future real-data and regulated activities, not retroactive authorization for the synthetic prototype.
- **Open items:** No counsel contacted or retained, no fee authorized, no legal opinion, no NBE clarification and no provider agreement obtained.
- **Boundary:** D-023 remains controlling; no real data, integrations or funds movement.


## D-080 — P-60 provider diligence pack refresh

- **Date:** 19 December 2026.
- **Source:** P-58 / NXP-MKT-001 v0.1 and current NBE PII/PSO register snapshot.
- **Update:** Provider outreach questionnaire now includes EthSwitch Interoperable Merchant Portal and National Payment Gateway questions. Tracker now records NBE register category/status as of 19 December 2026 for current candidate providers and remains `Not contacted` for every row.
- **Priority:** EthSwitch first for portal/participant model; commercialized PSOs and PIIs next; pilot-phase providers not treated as production-ready; PayNow not located in the NBE snapshot but absence is not treated as proof of unlicensed status.
- **Governance:** No external contact, fee commitment, data sharing, API request or partnership representation was made. External outreach remains unperformed.
- **Boundary:** D-023 remains controlling; no real data, integrations, payment initiation, custody, settlement execution, funds movement, pilot or production.


## D-081 — P-61 business-model / PRD authorization-boundary clarification

- **Date:** 19 December 2026.
- **Finding:** P-61 / NXP-PRD-002 v0.1 identified potential ambiguity between D-027's approved P-11 synthetic allocation-engine component and the separate merchant-facing reconciliation product prototype described in NXP-PRD-001.
- **Correction:** D-027 authorizes only the bounded P-11 engine and tests. It does not authorize the merchant-facing PRD prototype, UI, application, imports, backend, or real-data workflow. The PRD remains a draft; P0/P1/P2 labels are requirement priorities, not implementation authorization.
- **Business model:** The merchant-facing prototype still requires separate scope approval after documentary feasibility; real-data pilot and production remain separate gates.
- **Boundary:** D-023 remains controlling; no real data, provider integration, payment initiation, custody, settlement execution, funds movement, pilot or production.


## D-082 — P-63 PRD terminology, priority and stage-gate clarification

- **Date:** 19 December 2026.
- **Source:** P-62 / NXP-PRD-003 v0.1, internal consistency and testability review.
- **Changes:** NXP-PRD-001 now defines P0/P1/P2 as relative requirement priorities only; distinguishes the completed P-11 engine, unapproved merchant-facing synthetic application prototype, unapproved real-data pilot and unapproved production; removes “MVP” as an authorization term; reframes NFR-007 as a provisional performance hypothesis requiring a documented workload and baseline; and corrects the stale Stage 6–7 sequencing statement to refer to existing draft artifacts.
- **Disposition:** Documentation-only clarification. No product scope or implementation is approved. P-11 remains separate from the merchant-facing PRD. D-023, D-027, D-054 and D-081 remain controlling.


## D-083 — P-65 Stage 6–8 design clarification

- **Date:** 19 December 2026.
- **Source:** P-64 / NXP-DES-002 v0.1.
- **Changes:** Stage 6 now labels synthetic provider import as dormant until separate merchant-facing prototype authorization and qualifies import/storage behavior as a future target only. Stage 7 requires the actual source currency code rather than hardcoding ETB. Stage 8 explicitly distinguishes the completed D-027 P-11 synthetic engine from the unapproved merchant-facing application prototype.
- **Disposition:** Documentation-only. No application, UI, backend, schema, persistence or prototype scope is authorized. D-023, D-027, D-081 and D-082 remain controlling.


## D-084 — P-67 Stage 8–10 data integrity and security evidence clarifications

- **Date:** 19 December 2026.
- **Source:** P-66 / NXP-ARCH-SEC-002 v0.1.
- **Changes:** Stage 8 now requires an end-to-end data-copy inventory and explicit control-evidence states. Stage 9 specifies tenant-consistent database-enforced relationships and a lifecycle/retention matrix without inventing legal retention periods. Stage 10 adds per-threat ownership/risk fields and distinguishes proposed, unverified and verified controls.
- **Disposition:** Documentation-only. No schema, code, persistence, real-data handling, prototype, security testing or implementation is authorized. D-023, D-027, D-081, D-082 and D-083 remain controlling.


## D-085 — P-68 readiness and source-of-truth reconciliation

- **Date:** 19 December 2026.
- **Source:** P-68 review of README, project status and NXP-REV-001 after P-62–P-67.
- **Decision:** Reconcile current milestone and next-gate wording; preserve historical readiness findings and add a dated P-68 status addendum. Stage 5–10 artifacts remain drafts, P-67 controls remain design requirements only, and the next gate remains Stage 1–3 evidence/feasibility closure.
- **Boundary:** No change to product scope or implementation authority. D-023, D-027 and D-054 remain controlling; no real data, persistence, provider integration, payments, custody, settlement execution, pilot or production.


## D-086 — P-69 research evidence and tracker integrity corrections

- **Date:** 19 December 2026.
- **Source:** P-69 / NXP-MKT-003.
- **Changes:** Corrected provider tracker status-column alignment for P-001–P-008; clarified that the research plan is partially completed rather than wholly incomplete; separated completed P-58/P-60 desk work from outstanding customer, pricing, provider/API and legal verification; made the source-register and competitor-matrix snapshot chronology explicit.
- **Disposition:** Recordkeeping and documentation only. No provider or counsel outreach, API test, customer validation, legal opinion or implementation authorization.
- **Boundary:** D-013 interview waiver and D-023 synthetic-only boundary remain controlling.


## D-087 — P-70 discovery and external-outreach gate alignment

- **Date:** 19 December 2026.
- **Source:** P-70 / NXP-MKT-004.
- **Decision:** Treat the merchant interview guide/sample and provider/counsel question packs as dormant preparation only. D-013 interview waiver remains active. P-60 external provider outreach remains unauthorized without a separate explicit founder decision. Counsel RFP/engagement also requires separate founder approval. Merchant-facing synthetic application prototype remains separately unapproved under P-63.
- **Boundary:** No external contact or implementation authorized. D-023 remains controlling.


## D-088 — P-71 counsel candidate public-source refresh

- **Date:** 19 December 2026.
- **Source:** P-71 / NXP-LGL-004 and current public firm/practitioner pages.
- **Changes:** Updated DABLO's public role title and contact route; updated Tilahun Weldie's status at Aman & Partners from Principal Associate to Partner; distinguished directory-listed direct contact from official firm contact routes; refreshed Million Alemu & Partners' official fintech-practice and contact references.
- **Disposition:** Public-source research only. No RFP, email, call, conflict check, engagement, fee negotiation or legal opinion.
- **Boundary:** D-023 and D-087 remain controlling; counsel outreach still requires separate founder approval.


## D-089 — P-72 public API and pricing evidence refresh

- **Date:** 19 December 2026.
- **Source:** P-72 / NXP-MKT-005; official AddisPay, Chapa and EthSwitch public materials.
- **Changes:** Added source-register entries SRC-018–SRC-021; distinguished payment-initiation APIs from read-only merchant reconciliation data; recorded Chapa's public displayed pricing with caveats; left EthSwitch portal availability and third-party access UNKNOWN.
- **Disposition:** Public-source desk research only. No API call, sandbox access, provider contact, partnership or commercial offer verified.
- **Boundary:** D-013 and D-023 remain controlling; provider outreach requires separate explicit founder approval.


## D-090 — P-73 merchant competitor evidence refresh

- **Date:** 19 December 2026.
- **Source:** P-73 / NXP-MKT-006 and official product/app pages.
- **Changes:** Added SRC-022–SRC-027 for Arif Merchant, M-PESA Business Ethiopia, Ethiopos, Suke, JijigaPOS and Yegna POS. Updated the competitor matrix and consolidated assessment to reflect provider-specific statements/settlement reports, payment-method reporting, close-out and public subscription prices.
- **Disposition:** Public-source desk research only. No product demo, trial, customer interview, provider contact or independent feature verification.
- **Boundary:** D-013 interview waiver and D-023 synthetic-only boundary remain controlling. No merchant-facing prototype authorization.


## D-091 — P-75 public competitor price benchmark treatment

- **Date:** 19 December 2026.
- **Source:** P-75 / NXP-BIZ-001 and P-73 source-register entries SRC-024–SRC-026.
- **Decision:** Record Ethiopos, Suke and JijigaPOS published prices as dated market references only. Keep NEXAPAY pricing and all forecast/unit-economics inputs TBD. Do not infer willingness to pay or set a NEXAPAY price from non-equivalent competitor plans.
- **Boundary:** Desk research only. D-013 interview waiver and D-023 synthetic-only boundary remain controlling; no merchant-facing prototype or real-data workflow is authorized.


## D-092 — P-76 Stage 1–3 evidence gate status

- **Date:** 19 December 2026.
- **Source:** P-76 / NXP-REV-004, P-69–P-75 research updates and current project records.
- **Decision:** Stage 1 remains OPEN (demand unvalidated; interviews waived under D-013); Stage 2 remains PARTIAL (desk research only; provider/API and hands-on competitor evidence outstanding); Stage 3 remains OPEN (qualified counsel opinion and regulator clarification outstanding).
- **Boundary:** No merchant-facing prototype or implementation gate is opened. D-013, P-60, P-63 and D-023 remain controlling.


## D-093 — Founder authorization for complete NEXAPAY application development

- **Date:** 19 December 2026.
- **Authority:** Explicit founder instruction in the project conversation: “I approve fully for all. Do it.” This responds to the request to supersede the prior synthetic-only restriction and proceed with the complete application.
- **Scope authorized:** Full implementation of the NEXAPAY product vision as defined by all 12 systems and 136 feature IDs in the master blueprint. This includes merchant-facing and consumer-facing Android application work, backend/API services, web/admin surfaces, persistent database design and implementation, authentication/authorization, financial-domain services, ledger and reconciliation engineering, automated tests, CI, documentation, deployment engineering, and complete synthetic workflows. Features may be sequenced by dependency and risk, but none are removed from the product scope.
- **Supersession:** D-093 supersedes D-023's blanket prohibition on application UI, backend implementation, persistence and merchant-facing application development. D-023 remains historical context for the earlier synthetic-only phase and is no longer the active internal implementation boundary for those activities.
- **External and legal boundary:** Founder authorization does not create a license, regulator approval, provider agreement, API credential, certification, banking relationship, or permission to handle third-party/customer funds. Real-money payment initiation, custody/safeguarding, settlement execution, live account aggregation, production provider connections, customer financial-data processing and public production release remain blocked until the exact operating model is reviewed by qualified Ethiopian counsel and the required NBE/other approvals, provider contracts, technical access, security assurance and certifications are obtained. Sandbox integrations may be implemented only where provider terms and credentials permit, and must be isolated from production funds and real customer data.
- **Data rule:** Development and CI use invented synthetic data by default. No personal or financial data from real people is to be fabricated, imported or used as test fixtures. Production-grade data protection, consent, retention, residency, encryption, access control and deletion controls must be implemented and independently reviewed before any lawful real-data pilot.
- **Engineering rule:** Do not describe a feature as complete until implemented and verified against acceptance criteria. Distinguish implemented, locally tested, CI-passed, sandbox-certified, legally cleared and production-enabled states. Do not claim an APK exists until a build artifact is generated and install-tested.
- **Operating instruction:** Continue the roadmap autonomously through design, implementation, tests, code review and verified PR merges. Do not repeatedly request routine approvals. Ask only when a material product choice, external expenditure/contract, legal representation, or irreversible action genuinely requires founder input.
- **Preservation:** All 12 product systems and 136 feature IDs remain mandatory scope. Merchant reconciliation is not the whole product; it may be sequenced as an initial commercial wedge without reducing the long-term platform.

