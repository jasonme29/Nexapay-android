# NEXAPAY — Closure Checklist and Independent Review Packet

**Document ID:** NXP-CLP-001  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** HISTORICAL PRE-PROTOTYPE CLOSURE PACKET — P-57 ADDENDUM APPLIES  
**Related:** NXP-REV-001; Stages 5–10; D-020  
**Authorization at issue date:** Review and planning only. Subsequent D-027/D-054 decisions authorized a bounded synthetic-only prototype; no real-data processing, live integration or production is authorized.

## 1. Purpose

This packet converts the internal pre-implementation readiness review into an actionable closure sequence. It is intended to help the founder obtain focused written reviews from qualified Ethiopian legal/privacy counsel and independent specialists in backend/database engineering, application security, operations/reliability and fintech accounting.

This is not a legal opinion, audit, certification, accounting opinion, penetration test or evidence of customer demand. Reviewers must state their scope, assumptions, exclusions, conflicts and evidence inspected.

## 2. Current gate decision

**Current disposition: NO-GO for implementation.**

The internal desk review is complete, but critical design and evidence gaps remain. The only activity authorized by this packet is review, clarification and documentation. A future synthetic-data prototype must be considered through a separate, explicit founder decision after closure evidence is assessed.

## 3. Priority closure register

Priority definitions:
- **P0 — Gate blocker:** must be closed or explicitly accepted with documented rationale before any prototype approval.
- **P1 — Required design closure:** must be resolved before a prototype is considered complete or before any later real-data decision.
- **P2 — Later-stage gate:** not needed for a strictly local synthetic prototype if fully isolated, but mandatory before the affected capability is activated.

| ID | Priority | Closure item | Required evidence / output | Accountable reviewer |
|---|---|---|---|---|
| C-01 | P0 | Ethiopian legal/privacy classification | Written advice on proposed merchant reconciliation workflow, controller/processor roles, lawful basis, notices/consent if applicable, data-subject rights, local storage, transfers, subprocessors, retention, breach duties and whether any proposed activity is regulated. | Ethiopian technology/privacy counsel |
| C-02 | P0 | Hosting and data-location map | End-to-end inventory of primary data, backups, logs, telemetry, email, support tools, error reporting, analytics, remote access and subprocessors; country/region and access path for each. | Architect + counsel |
| C-03 | P0 | Identity and tenant authorization | Reviewed trust boundaries, tenant membership model, role/permission matrix, authentication/session/recovery approach, privileged access and authorization enforcement points. | Security + backend specialist |
| C-04 | P0 | Physical database integrity | Proposed schema-level constraints for tenant-safe relationships, unique/idempotency keys, foreign keys, concurrency, immutable source records, versioning and monetary precision; threat/failure cases. | Database specialist |
| C-05 | P0 | Import/export safety | Documented file type/size limits, parser isolation, malformed-file handling, malware scanning decision, formula injection prevention, output encoding, quarantine, retention and abuse controls. | AppSec + backend specialist |
| C-06 | P0 | Audit and correction semantics | Tamper-resistance approach, actor attribution, timestamp/time-zone policy, source provenance, append-only event model, correction/reversal semantics, retention and log redaction. | Security + accounting |
| C-07 | P0 | Backup, restore and deletion | Proposed RTO/RPO, backup locations, encryption/key recovery, restore test plan, deletion/retention interaction and proof of restore verification. | SRE/operations + counsel |
| C-08 | P0 | Incident ownership | Named role owners, escalation path, decision authority, communication and notification responsibilities, evidence preservation and tabletop exercise plan. | Founder + security/operations |
| C-09 | P0 | Independent security review | Written review of threat model and baseline, prioritized findings, severity rationale, remediation evidence expectations and explicit residual risks. | Independent application-security reviewer |
| C-10 | P1 | Deterministic reconciliation specification | Versioned matching rules, exact-reference precedence, tolerance policy if any, duplicate handling, ambiguous candidate behavior, reproducibility and test vectors. | Product + backend + accounting |
| C-11 | P1 | Data minimization | Field-by-field justification for every imported and retained field; reject unnecessary identifiers, credentials, PINs, OTPs and unrelated statement content. | Product + privacy counsel |
| C-12 | P1 | Money and currency semantics | Currency-specific precision, rounding, timezone/date handling, fee/refund/reversal treatment and explicit separation of transaction state from settlement state. | Fintech accountant + backend |
| C-13 | P1 | Operational boundaries | Confirm no funds custody, payment initiation, settlement, wallet, remittance, FX, lending, investment or tax filing in the proposed first wedge. | Founder + counsel |
| C-14 | P1 | Traceability and scope control | PRD requirements mapped to exact existing feature IDs; no deletion, renaming or invention of the 12 systems / 136 IDs. | Product owner |
| C-15 | P2 | Provider integration feasibility | Written provider evidence for API access, participant/partner eligibility, certification, commercial terms, support and permitted data use before any integration proposal. | Partnerships + counsel |
| C-16 | P2 | Future ledger activation | Accounting policy, legal role, authorization, reconciliation with regulated provider records, independent ledger review and explicit scope decision. | Fintech accountant + counsel |
| C-17 | P2 | Real-data pilot gate | Separate privacy impact assessment, lawful basis, notices/consents where required, data-processing agreements, security validation, support readiness and written founder approval. | Founder + counsel + security |
| C-18 | P2 | Production gate | Independent testing, operational readiness, disaster recovery evidence, monitoring, support, release controls, partner approvals and applicable regulatory authorization. | Founder + all specialists |

## 4. Review sequence

Do not ask all reviewers to approve the whole project. Give each reviewer a bounded scope and require written findings.

### Step 1 — Founder scope confirmation
Founder confirms that the proposed first wedge remains a read-only reconciliation and reporting workflow, with no movement or custody of funds. Founder also confirms that the long-term 12-system / 136-feature blueprint remains intact.

**Output:** signed or recorded scope note; unresolved business assumptions clearly marked.

### Step 2 — Ethiopian legal and privacy review
Provide the lawyer with the workflow, data-flow diagrams, proposed data dictionary, retention framework, hosting assumptions and list of excluded functions.

Request written answers to:
1. What legal classification applies to the exact reconciliation-only workflow?
2. What roles would NEXAPAY and the merchant/provider occupy for each data flow?
3. What lawful basis, notices, consent, contract terms and data-subject processes are required?
4. How do local-storage and cross-border-transfer requirements apply to primary systems, backups, logs, support access, telemetry, email and subprocessors?
5. What retention/deletion and breach-notification requirements apply?
6. Does the proposed workflow itself, or any adjacent planned feature, trigger NBE licensing/authorization or another regulatory regime?
7. Which activities must remain excluded unless conducted by or with a licensed participant?
8. What agreements and clauses are required before any real-data pilot?

**Required output:** dated written opinion or memorandum, assumptions, sources, open questions and a clear list of permitted/prohibited activities. Do not treat informal verbal comments as legal clearance.

### Step 3 — Backend and database review
Request review of:
- Tenant isolation across database queries, APIs, caches, files, background jobs, exports and logs.
- Entity relationships, keys, constraints, concurrency and idempotency.
- Import pipeline and parser isolation.
- Deterministic reconciliation, reproducibility and rule versioning.
- Audit event integrity and correction model.
- Exact currency arithmetic and transaction/settlement state separation.

**Required output:** annotated design review, proposed constraints and failure cases, P0/P1 findings, and a testable acceptance checklist. Reviewer must not implement code as part of this review.

### Step 4 — Independent application-security review
Request a threat-led review of authentication, authorization, tenant isolation, file handling, exports, secrets, encryption, logging, privileged access, dependency/supply-chain controls and incident response.

**Required output:** prioritized findings with severity, attack preconditions, impact, recommended mitigation and evidence required for closure. State clearly that this is a design review unless actual testing is separately scoped and authorized.

### Step 5 — Operations/reliability review
Request review of hosting topology, data locations, backup and key recovery, restore procedures, RTO/RPO, monitoring, alerting, incident ownership, deployment separation and support access.

**Required output:** proposed operating model, recovery objectives with rationale, restore test plan and named role responsibilities.

### Step 6 — Fintech accounting review
Request review of reconciliation semantics, source-of-truth assumptions, fees, refunds, reversals, settlement timing, rounding, currency precision, auditability and report wording.

**Required output:** accounting assumptions register, edge-case treatment, sample synthetic test vectors and explicit statement of whether a customer-money ledger is unnecessary for the initial wedge.

### Step 7 — Consolidated closure decision
Record every finding in the closure register with owner, severity, evidence, disposition and date. No critical issue may be marked closed solely because a document was written; closure requires the evidence specified by the reviewer.

**Output:** updated NXP-REV-001, ADRs, risk register, open questions and a separate founder decision request.

## 5. Materials to provide reviewers

Share only the minimum necessary project documents:
1. `MASTER_PROJECT_BLUEPRINT.md` — long-term scope and feature inventory.
2. `05_PRODUCT_REQUIREMENTS/PRD_V0.1_MERCHANT_RECONCILIATION.md` — proposed first wedge and explicit exclusions.
3. `06_SERVICE_DESIGN/USER_JOURNEYS_AND_FLOWS.md` and `ROLE_PERMISSION_AND_EXCEPTION_MATRIX.md`.
4. `08_SYSTEM_ARCHITECTURE/ARCHITECTURE_OVERVIEW.md`, `CONTEXT_AND_DATA_FLOW.md` and `ARCHITECTURE_DECISION_REGISTER.md`.
5. `09_DATABASE_LEDGER/ERD_AND_DATA_MODEL.md`, `DATA_DICTIONARY.md`, `LEDGER_SPECIFICATION.md`, `TRANSACTION_STATE_MODEL.md`, `DATA_RETENTION_AND_PRIVACY.md` and `BACKUP_AND_RESTORE.md`.
6. All four files under `10_SECURITY_PRIVACY_RISK/`.
7. `11_READINESS_REVIEW/PRE_IMPLEMENTATION_READINESS_REVIEW.md`.
8. This closure checklist and packet.

Do not provide real merchant statements, personal data, account credentials, PINs, OTPs or production secrets. Review can and should begin with architecture and synthetic examples.

## 6. Reviewer response template

For each finding, request:
- Finding ID:
- Artifact and section:
- Finding / concern:
- Severity: Critical / High / Medium / Low / Informational:
- Evidence and rationale:
- Required remediation:
- Acceptance evidence:
- Dependencies:
- Residual risk:
- Reviewer name/qualification/organization:
- Review date:
- Scope and exclusions:
- Conflict-of-interest disclosure:

## 7. Synthetic prototype boundary — proposal only

If and only if the founder later approves a separate prototype gate, the candidate prototype should be limited to:
- Isolated development environment.
- Synthetic merchant, sales and provider-like records only.
- Narrow documented CSV import format.
- Deterministic matching and reviewable exception queue.
- Synthetic daily close-out report, visibly marked as synthetic.
- No external users or public deployment.
- No real personal or financial data.
- No bank/wallet logins, credentials, account scraping or live APIs.
- No payment initiation, custody, wallet, settlement, ledger posting or movement of money.
- No generative AI or external AI data processing.
- No production secrets or production infrastructure.

This proposal is not an approval. Even synthetic data must not be sent to third-party services without a separate review and explicit approval.

## 8. Explicit stop conditions

Stop and return to founder/legal review if:
- The proposed workflow is classified as a regulated activity or requires authorization not yet obtained.
- Required local storage or transfer safeguards cannot be demonstrated.
- Tenant isolation or source-record integrity cannot be enforced.
- Imports can expose data across tenants or execute unsafe content.
- Audit history can be silently altered or matching results cannot be reproduced.
- Backup recovery or deletion obligations conflict without a resolved policy.
- An independent reviewer identifies an unresolved critical security or accounting defect.
- The proposed scope expands into funds movement, custody, wallet, payment initiation, remittance, FX, lending or investment.

## 9. Acceptance criteria for the next founder gate

The next gate may be presented only when:
1. All P0 items have evidence-backed dispositions.
2. Legal/privacy advice is written and specific to the actual proposed workflow and data flows.
3. Critical security findings are remediated or explicitly rejected with a documented rationale and compensating controls.
4. Database, import, audit and reconciliation designs have independent review outcomes.
5. Data locations, backups, support access and subprocessors are mapped.
6. RTO/RPO and incident ownership are defined at a level appropriate to the proposed prototype.
7. The PRD and designs are consistent and traceable to the master blueprint.
8. The founder receives a concise options memo: proceed with bounded synthetic prototype, revise scope, or stop.

Even if these criteria are met, only a separate explicit founder decision can authorize a synthetic prototype. Real-data pilot and production remain separate later gates.

## 10. Current status

- Internal desk review: complete.
- Founder review of this packet: pending.
- Ethiopian legal/privacy review: not obtained.
- Independent backend/database review: not obtained.
- Independent security review: not obtained.
- Operations/reliability review: not obtained.
- Fintech accounting review: not obtained.
- P0 closure evidence: not yet established.
- Synthetic prototype authorization at the time this packet was issued: NOT GRANTED; subsequently superseded for the bounded synthetic P-11 scope by D-027.
- Production backend implementation authorization: NOT GRANTED.


## Addendum — 19 December 2026 (P-57 / NXP-REV-002)

This packet predates founder decision D-027 and is retained as the historical pre-prototype specialist-review checklist. D-027 later approved only the bounded offline, local, in-memory synthetic P-11 engine; D-054 authorized routine in-scope implementation, verification and merging. P-49 and P-54 are merged and verified, with the P-54 exact-head and post-merge test suites passing 226/226.

Accordingly, the packet's statements that synthetic-prototype authorization was not granted are historical and superseded only for that bounded synthetic scope. The checklist's P0/P1/P2 requirements remain relevant to any real-data handling, external provider integration, regulated activity, production deployment or scope expansion. None of those capabilities is authorized by D-027 or D-054. No legal opinion, independent security review, accounting sign-off, provider approval or production readiness is implied.
