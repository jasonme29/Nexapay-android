# NEXAPAY — Pre-Implementation Readiness Review

**Document ID:** NXP-REV-001  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** HISTORICAL PRE-PROTOTYPE DESK REVIEW — P-57 AND P-68 ADDENDA APPLY  
**Review scope:** PRD v0.1, Stage 8 architecture, Stage 9 logical database/ledger, Stage 10 security/privacy/operations, and controlling master blueprint  
**Review type:** Cross-document consistency and readiness assessment; not an audit, legal opinion, security assessment, accounting opinion or implementation approval.

## 1. Executive conclusion

**Decision recommendation: NO-GO for backend implementation, real-data processing, provider integration or production.**

The documentation is a useful planning baseline, but it is not yet an implementation-ready specification. Several material decisions remain open: product and data boundaries, identity and tenant authorization model, hosting/data location, database constraints, import safety, audit immutability, recovery objectives, operational ownership and legal classification.

**Limited next activity recommended:** close the design questions in this report, obtain qualified Ethiopian legal/privacy advice and independent technical review, then present a separate, explicit founder decision on whether to authorize a strictly synthetic-data prototype.

This review does not narrow or replace the full NEXAPAY vision. All 12 long-term systems and 136 feature IDs remain in scope in the master blueprint. The merchant reconciliation wedge remains a proposed first product, not validated demand.

## 2. What is sufficiently established to carry forward

1. The first-wedge concept is a merchant-controlled reconciliation workflow, not a wallet or payment service.
2. The first wedge must not hold, move, initiate, acquire or settle customer funds.
3. Merchant sales records, provider transaction evidence, provider settlement evidence, reconciliation results and any future accounting journal are separate concepts.
4. Matching should be deterministic and explainable; ambiguous records remain for human review.
5. Original source evidence, normalization versions, matching-rule versions and resolution history need provenance.
6. Tenant isolation and server-side authorization are foundational requirements.
7. External provider access, legal permissions, cloud region and AI vendor use are not confirmed.
8. The first wedge does not need a customer-money ledger or generative AI to perform its core matching task.
9. All proposed architecture, database, security and operational documents remain drafts. None proves implemented or tested controls.

## 3. Critical blockers before any real-data pilot

| ID | Blocker | Why it matters | Required closure evidence | Owner/reviewer |
|---|---|---|---|---|
| G-01 | Ethiopian legal and privacy assessment | Data roles, local storage, cross-border access, lawful basis, notices, retention and any payment-related classification remain unresolved. | Written counsel memo against actual field-level data map, vendors, regions, backup and support flows. | Qualified Ethiopian counsel |
| G-02 | Data hosting and subprocessor topology | Primary storage alone is insufficient; backups, logs, telemetry, email, support and remote access also matter. | Selected topology and complete data-location/subprocessor register, reviewed by counsel. | Architecture lead + counsel |
| G-03 | Identity and authorization design | Architecture ADR-007 is open; tenant and role boundaries are security-critical. | Chosen identity pattern, permission enforcement design, recovery/session rules and reviewed abuse cases. | Backend/security reviewer |
| G-04 | Physical data integrity constraints | Logical ERD and dictionary do not yet settle unique keys, foreign keys, concurrency, idempotency, versioning or tenant-safe constraints. | Reviewed physical-schema proposal with invariants and migration strategy; still no deployment until separately approved. | Senior database engineer |
| G-05 | Import pipeline threat controls | Merchant-uploaded files are untrusted and can contain malicious payloads, huge archives, formula injection or ambiguous data. | Format/size/resource policy, isolated parsing design, safe export rules and test plan. | Backend/security reviewer |
| G-06 | Audit integrity and correction semantics | Reconciliation decisions and close-out reports must be traceable and reproducible. | Event catalog, append-only design, actor/tenant scope, rule/input versioning, correction/reopen semantics and tamper controls. | Backend/security reviewer |
| G-07 | Backup, restore and deletion interaction | RTO/RPO, key recovery, restore verification and deletion tombstones are not yet operationally defined. | Approved objectives, location-compliant backup design, tested restore and post-restore privacy-control runbook. | Operations/security + counsel |
| G-08 | Incident ownership and readiness | The response plan has no named roles, escalation tree, counsel contact or exercises. | Named primary/backup roles, response contacts, tabletop evidence and decision authority. | Founder/operations |
| G-09 | Independent security review | Threat model and controls are desk drafts, not verified against implementation or tested. | Independent review report, prioritized findings, remediation evidence and explicit residual-risk decisions. | Independent security reviewer |

## 4. High-priority design decisions to close

### 4.1 Product and data boundary
- Confirm the minimum necessary fields for the reconciliation workflow.
- Prefer merchant-entered data and synthetic provider-like files for an initial prototype.
- Do not require customer names, phone numbers, full account identifiers or identity documents if reference/amount/currency/date/status are sufficient.
- Define whether the prototype supports only CSV initially. Avoid broad XLSX/PDF support until parsing and security justification are ready.
- Distinguish a merchant's sales record from a payment transaction record and from provider settlement evidence in every screen and report.

### 4.2 Matching correctness
- Define exact-reference matching, amount/currency constraints, time-window policy, duplicate handling and split/combined payment behavior.
- Version every matching policy and record the version on each run.
- Preserve unmatched and ambiguous candidates; never silently force a match.
- Define fee, refund, reversal, partial settlement and chargeback treatment as separate evidence types.
- Make reruns idempotent and reproducible; a rerun must not silently rewrite a previously reviewed close-out.
- Require an auditable correction event when a human reopens or resolves a case.

### 4.3 Tenant, roles and identity
- Decide the identity provider/authentication approach only after evaluating maintenance, recovery, MFA and hosting implications.
- Resolve organization membership, location scoping, role assignment and permission revocation.
- Define whether a user can belong to multiple organizations and how context switching is secured.
- Enforce tenant scope on every API, query, cache, object-storage object, export, search result and background job.
- Specify privileged support access as time-limited, justified, approved and audited.

### 4.4 Data model and ledger boundary
- Keep the future payment orchestration and financial ledger entities inactive and out of first-wedge implementation scope.
- Do not build customer-money accounts, payment instructions, wallets, balances or ledger posting in the reconciliation prototype.
- Define unique constraints and idempotency scopes for imports, source records, sales records, reconciliation runs and exports.
- Define monetary storage using currency-aware integer minor units or approved fixed precision; never binary floating point.
- Resolve time-zone/business-day handling and preserve source timestamp/offset where available.
- Define immutable source artifact handling, hashes, parser version, normalized record lineage and retention.
- Obtain an accounting specialist's review of future ledger design before any future activation; it is not a dependency for the first reconciliation prototype.

### 4.5 Security and operations
- Define password/MFA/session/recovery policy, secrets and key ownership, encryption and rotation.
- Define upload quarantine, parser isolation, file-size/row/decompression limits, export formula neutralization and download expiry.
- Define audit event schema, log redaction, monitoring signals and alert ownership.
- Set backup RTO/RPO based on realistic service needs and cost, not invented targets.
- Name incident roles and conduct tabletop exercises before any real-data pilot.

## 5. Architecture decision register — proposed disposition

| ADR | Current state | Review recommendation |
|---|---|---|
| ADR-001 Application decomposition | Proposed modular monolith | Retain as the simplest candidate; approve only after engineering review and explicit module boundaries. |
| ADR-002 Backend framework | Open | Do not select based only on familiarity. Compare maintainability, security support, transaction/queue needs, hosting and team capacity. |
| ADR-003 Web frontend | Open | Decide against merchant workflow, accessibility, localization, low-bandwidth and maintainability requirements. |
| ADR-004 Android client | Open | Not required to validate the first web-based reconciliation wedge unless a validated workflow requires it. |
| ADR-005 Primary datastore | Open | Relational database remains a strong candidate; hosting/location cannot be selected before legal assessment. |
| ADR-006 Async processing | Open | Start with the simplest safe model; isolate parsing/report work asynchronously when limits or responsiveness require it. |
| ADR-007 Identity/authorization | Open | Critical blocker; close before schema freeze or implementation. |
| ADR-008 Hosting/data residency | Blocked | Remain blocked pending written Ethiopian legal/privacy assessment of complete data flows. |
| ADR-009 Provider integration | Blocked | Exclude from first prototype; require written partner/API and legal evidence before future work. |
| ADR-010 Monetary/reconciliation correctness | Draft principles | Convert into testable invariants and matching acceptance cases before implementation. |
| ADR-011 AI service placement | Advisory principle | Keep generative AI out of the first wedge; revisit only with demonstrated need and privacy/legal clearance. |
| ADR-012 Environments/release topology | Proposed | Define isolated development/test environments and synthetic-only data before any prototype. |

No ADR is marked approved by this review. Owner approval and entry in the decision log are required.

## 6. Proposed bounded synthetic prototype — future approval request

If the founder later approves it explicitly, a first prototype should be limited to:
- A local or otherwise legally reviewed development environment.
- Synthetic merchant, sales and provider-like records generated for testing.
- One business and a small number of synthetic locations/users.
- A narrow CSV import format with documented columns.
- Deterministic matching and an exception review queue.
- A daily close-out report clearly labelled "SYNTHETIC DEMONSTRATION — NOT REAL PAYMENT OR SETTLEMENT EVIDENCE."
- No real merchant names, accounts, statements, personal data or credentials.
- No live provider API, bank/wallet connection, payment initiation, wallet, ledger, AI vendor or money movement.
- No public deployment or external customer onboarding unless separately approved.

This is a recommendation only. **Synthetic prototype authorization remains NOT GRANTED.**

## 7. Prototype exit criteria (if separately authorized)

- [ ] All data is generated synthetic data; provenance and labels are visible.
- [ ] Tenant and role boundaries are defined and covered by negative tests.
- [ ] Import schema, limits, duplicate behavior and safe export behavior are specified.
- [ ] Amounts use currency-aware exact arithmetic; no floating-point financial calculations.
- [ ] Matching rules are versioned, deterministic and reproducible.
- [ ] Ambiguous matches require human review.
- [ ] Reconciliation and settlement statuses are clearly distinct.
- [ ] Corrections/reopens create audit events; source evidence is not overwritten.
- [ ] No payment initiation, customer-money ledger, provider integration or external AI processing exists.
- [ ] Security review findings are documented; no critical unresolved finding is accepted silently.
- [ ] The founder reviews the working prototype and explicitly decides whether any further stage is authorized.

Passing prototype criteria does not authorize real-data pilot or production.

## 8. Required specialist review package

Provide reviewers with the master blueprint and relevant PRD, architecture, database, ledger, security, privacy and backup documents. Ask for written comments on:
- Senior backend/database engineering: schema constraints, transaction boundaries, idempotency, tenant scoping, import processing and audit.
- Fintech accounting specialist: future ledger invariants and the explicit boundary that the first wedge is not a ledger product.
- Independent application security reviewer: threat model, authorization, parser risks, key management, CI/CD and test plan.
- Qualified Ethiopian privacy/fintech counsel: data roles, lawful basis, local storage, cross-border transfers, retention, notices, provider activity classification and contracts.
- Operations/reliability reviewer: backup topology, restore, monitoring, incident roles and affordable operational readiness.

AI-generated review comments may help prepare questions but are not substitutes for independent professional review.

## 9. Decision record and current gate

**Recommended decision:** Accept this document as an internal review baseline only. Do not authorize implementation, synthetic prototype, real-data processing, live integration or production.

**Current gate status:**
- Stage 8 architecture: draft; specialist and founder review pending.
- Stage 9 logical database/ledger: draft; specialist and founder review pending.
- Stage 10 security/privacy/operations: draft; specialist and founder review pending.
- Legal/privacy feasibility: unresolved.
- Synthetic prototype: not authorized.
- Backend implementation: not authorized.

**Next action:** close design issues and obtain specialist/legal review, then ask the founder for a separate explicit decision on a synthetic-only prototype.

## 10. Review log

| Reviewer | Role | Date | Findings / conditions | Status |
|---|---|---|---|---|
| ChatGPT | Cross-document desk review | 18 Dec 2026 | This report; no independent assurance | COMPLETED — INTERNAL ONLY |
| Founder | Project owner | Pending |  | PENDING |
| Backend/database specialist | Independent reviewer | Pending |  | PENDING |
| Security specialist | Independent reviewer | Pending |  | PENDING |
| Ethiopian legal/privacy counsel | Qualified counsel | Pending |  | PENDING |
| Fintech accounting specialist | Specialist reviewer | Pending |  | PENDING |


## Addendum — 19 December 2026 (P-57 / NXP-REV-002)

This review was prepared before the founder's later decision D-027. Its statements that a synthetic prototype was not authorized and that a future synthetic prototype required a separate approval are historical and are superseded only as follows:

- D-027 subsequently authorized the narrowly defined P-11 offline, local, in-memory synthetic allocation engine and tests.
- D-054 subsequently authorized routine in-scope implementation, testing, review and verified PR merges.
- P-49 and P-54 are implemented, merged and verified. P-54 exact-head and post-merge GitHub Actions runs each passed 226/226 on CPython 3.12.16.

This later authorization does **not** close any real-data, provider, legal/privacy, independent security, accounting, hosting, deployment, pilot or production gate. The original NO-GO recommendation for real-data processing, live integration and production remains in force. The synthetic prototype is not an implementation-ready production backend and does not establish independent assurance.


## Addendum — 19 December 2026 (P-68 / NXP-REV-003)

This addendum reconciles the original readiness review with the later documentation milestones. It does not replace the historical findings or convert design requirements into verified controls.

- **P-62 / PR #58:** reviewed merchant PRD consistency and testability; documentation-only.
- **P-63 / PR #59:** clarified requirement priorities, product-stage terminology, provisional performance target and Stage 6–7 references; documentation-only.
- **P-64 / PR #60:** reviewed Stage 6–8 design consistency; documentation-only.
- **P-65 / PR #61:** clarified dormant synthetic-provider journey, future-only import/storage behavior, actual source currency display and P-11 separation; documentation-only.
- **P-66 / PR #62:** reviewed Stage 8–10 architecture/data/security consistency; documentation-only.
- **P-67 / PR #63:** specified tenant-consistent database-enforced relationships, a data lifecycle/retention matrix, end-to-end data-copy inventory and per-threat risk/control-evidence register; documentation-only.

### Current readiness interpretation

1. The Stage 5–10 documents are more internally consistent, but remain drafts and have not received independent specialist approval.
2. The P-67 tenant constraints, lifecycle controls and threat register are requirements only. No database schema, application, security control, privacy process or operational capability is thereby implemented or verified.
3. The risk and retention fields intentionally remain TBD pending accountable owners and qualified legal/security review. No retention periods, threat ratings, control effectiveness or residual-risk acceptance are inferred.
4. The separate P-11 offline/in-memory synthetic allocation engine remains implemented and verified within D-027. It does not authorize the merchant-facing application prototype or real-data workflows.
5. The original NO-GO for real-data processing, provider integration, payment initiation, custody, settlement execution, funds movement, pilot and production remains unchanged.

**Current next gate:** continue Stage 1–3 evidence and feasibility closure within existing decisions. Merchant interviews remain waived for now under D-013; consequently demand and willingness to pay remain unvalidated. Refresh market/provider claims only with attributable dated evidence, and obtain qualified Ethiopian legal/privacy advice before any real-data or provider activity. Do not start the merchant-facing application or expand D-023 without a separate scope decision.

This addendum is an internal documentation reconciliation, not an independent audit, legal opinion, security assessment, customer validation or implementation approval.
