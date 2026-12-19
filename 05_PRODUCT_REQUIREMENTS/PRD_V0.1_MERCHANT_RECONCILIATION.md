# NEXAPAY — Product Requirements Document (PRD)
 
**Document ID:** NXP-PRD-001  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** DRAFT FOR FOUNDER REVIEW — NOT APPROVED FOR MERCHANT-FACING PRODUCT IMPLEMENTATION  
**Product scope:** Proposed merchant reconciliation software wedge  
**Market context:** Ethiopia-first  
**Controlling source:** `MASTER_PROJECT_BLUEPRINT.md` and the project control registers

---

## 1. Document purpose

This PRD translates the current, unvalidated product hypothesis into testable product requirements. It defines a candidate first-release scope for a merchant reconciliation product while preserving the full NEXAPAY long-term vision and all feature IDs in the master blueprint.

This is not approval to build the merchant-facing product, process real financial data, connect to payment providers or launch a financial service. D-027 separately approved only the bounded synthetic P-11 allocation-engine component; it did not approve this PRD's organization/user/import/reconciliation application prototype. The founder has waived merchant interviews for now under D-013. Therefore customer demand, usability, willingness to pay and the problem's prevalence remain unvalidated.

## 2. Product summary

### 2.1 Proposed product

A business-facing software tool that helps a merchant compare its own recorded sales with transaction and settlement records that the merchant is lawfully entitled to provide. It identifies likely matches and exceptions, supports human review, and produces a traceable daily close-out report.

### 2.2 Product promise to test

"See what was recorded as sold, what payment records show, and what still needs checking — across supported payment channels, in one merchant-controlled close-out workflow."

Do not claim that NEXAPAY guarantees settlement, prevents all fraud, detects every missing payment or replaces a bank/provider's authoritative records.

### 2.3 Primary users

- **Owner / business administrator:** configures the business, locations and access; reviews close-out results.
- **Cashier / shift operator:** records expected sales or imports sales records; reviews assigned exceptions.
- **Accountant / bookkeeper:** imports records, investigates variances and exports reports.
- **Read-only manager / auditor:** views approved reports and audit history without changing source records.

One person may hold multiple roles in a small business. Permissions must be assigned explicitly.

## 3. Goals and non-goals

### 3.1 Goals

1. Let an authorized merchant create a business and one or more locations.
2. Record or import expected sales totals/transactions.
3. Import supported merchant-authorized transaction/settlement files.
4. Normalize records without silently changing source values.
5. Match records deterministically using configurable, explainable rules.
6. Show unmatched, duplicate-suspected, amount-mismatch, fee, refund/reversal and pending-settlement exceptions.
7. Let an authorized human investigate and record a resolution.
8. Produce a daily close-out summary and downloadable report.
9. Maintain role-based access and an auditable history of material actions.
10. Support synthetic-data testing before any real-data pilot is considered.

### 3.2 Non-goals for this proposed release

- Wallet or stored-value account.
- Holding, safeguarding, pooling or transmitting customer funds.
- Payment initiation, routing, acceptance, acquiring or settlement.
- Payouts, escrow, remittance, FX, lending, savings or investment products.
- Direct bank/wallet login, password collection, credential scraping or OTP handling.
- Automated account aggregation unless a separately approved provider-authorized model exists.
- Tax filing, fiscal invoicing or accounting-ledger replacement.
- Automated financial dispute submission or autonomous correction of source records.
- Consumer mobile wallet or the full 12-system NEXAPAY suite.
- AI making final decisions about whether a payment is genuine, settled or fraudulent.

## 4. Scope and release boundary

### 4.1 Candidate MVP capabilities

| ID | Capability | MVP status | Notes |
|---|---|---|---|
| PR-001 | Business and location setup | Candidate | Single business, multiple locations |
| PR-002 | User accounts and role permissions | Candidate | Owner, operator, accountant, read-only |
| PR-003 | Sales record entry/import | Candidate | Manual entry and documented CSV template |
| PR-004 | Provider statement import | Conditional | Only synthetic files until provider/legal gates pass |
| PR-005 | Source data normalization | Candidate | Preserve original values and import provenance |
| PR-006 | Reconciliation matching | Candidate | Explainable deterministic rules |
| PR-007 | Exception queue | Candidate | Human review required |
| PR-008 | Close-out report | Candidate | Daily summary and export |
| PR-009 | Audit trail | Candidate | Append-only event history for material actions |
| PR-010 | Data export/deletion controls | Candidate | Subject to retention/legal requirements |
| PR-011 | Multi-provider connectors | Deferred | No API or provider access assumed |
| PR-012 | AI-assisted explanations | Deferred | Not required for core matching |

### 4.2 Release stages and terminology

The following terms describe distinct work products and gates; they must not be treated as interchangeable:

- **P-11 synthetic allocation engine:** separately approved and completed under D-027. This is a limited offline/in-memory engine and test artifact, not a merchant-facing application.
- **Merchant-facing synthetic application prototype:** not approved or implemented. If separately authorized, it must use invented synthetic data only, without real merchant records, production credentials, persistence or live provider connections.
- **Controlled real-data pilot:** not authorized. It requires written legal classification, lawful data authority, provider permissions, privacy/security review, contracts, operational safeguards and explicit founder approval.
- **Production:** not authorized. It is a separate release gate requiring pilot evidence, operational readiness, independent security review, support, incident response, backups, monitoring and applicable regulatory/partner approvals.

“MVP” is not used as an authorization term in this PRD. It may describe a later agreed product scope only after the founder approves that scope.

## 5. Core user journeys

### Journey A — Set up business
1. Owner creates an organization profile.
2. Owner adds one or more business locations and time-zone/business-day settings.
3. Owner invites team members or creates permitted accounts.
4. Owner assigns least-privilege roles.
5. System records setup and permission changes in the audit history.

### Journey B — Record expected sales
1. Operator selects business location and business date/shift.
2. Operator enters totals or imports a supported sales file.
3. System validates required columns, date formats, currency and numeric values.
4. System previews errors and row counts before import.
5. Operator confirms import.
6. System stores an immutable source snapshot or source hash and import metadata; corrections are made through a new version or adjustment, not silent overwrite.

### Journey C — Import payment records
1. Authorized user chooses a supported provider/file format.
2. User uploads a file they are authorized to use.
3. System validates file type, size, schema and duplicate upload risk.
4. System previews record counts and parsing warnings.
5. User confirms import.
6. System preserves original source values, records source and upload metadata, and normalizes fields for matching.
7. Until legal and provider gates are satisfied, only synthetic sample files may be used in any prototype.

### Journey D — Reconcile
1. User chooses business, location, date range and relevant source datasets.
2. System applies documented matching rules.
3. Each candidate match shows the rule/reason and source references.
4. Ambiguous cases remain unmatched or require human review; the system must not force a match.
5. System calculates totals by source and displays unmatched/exception counts and amounts.
6. User opens an exception to inspect the relevant records and permitted metadata.

### Journey E — Resolve exception
1. Authorized user opens an exception.
2. User selects a reason code, adds a note and links supporting internal reference if appropriate.
3. User chooses a resolution state such as resolved, acknowledged, pending external confirmation or not an issue.
4. System records actor, timestamp, prior state, new state and reason.
5. Resolution does not alter the original imported financial record.

### Journey F — Close the day
1. Owner/accountant reviews matched totals, unmatched totals, fees, refunds/reversals and unresolved items.
2. System displays clear distinction between recorded sales, provider-reported transaction status and settlement status.
3. User confirms close-out or leaves it open with outstanding exceptions.
4. System generates a dated report with filters, source provenance and unresolved items.
5. A closed report remains traceable; later changes create a new version/event rather than erasing history.

## 6. Functional requirements

Priority meanings within the proposed product requirements only: **P0** highest functional priority, **P1** required before a future controlled pilot, and **P2** later enhancement. These labels do not define or authorize a delivery stage. No merchant-facing prototype is currently authorized. Any synthetic merchant-facing application prototype requires a separate explicit founder scope decision; a real-data pilot and production each require their own later approvals.

### 6.1 Organization and access

- **FR-001 (P0):** The system shall support creation of an organization with a unique internal identifier.
- **FR-002 (P0):** The system shall support one or more locations under an organization.
- **FR-003 (P0):** Every business record shall be scoped to an organization and, where relevant, a location.
- **FR-004 (P0):** The system shall support owner, operator, accountant and read-only permission profiles.
- **FR-005 (P0):** The system shall enforce server-side authorization on every protected operation.
- **FR-006 (P1):** The system shall support invitation, revocation and role changes with audit events.
- **FR-007 (P1):** The system shall support secure account recovery and strong authentication appropriate to risk; exact method is a security-design decision.

### 6.2 Sales records and imports

- **FR-010 (P0):** The system shall allow an authorized user to create a sales batch for a location and business date/shift.
- **FR-011 (P0):** The system shall support manual entry of expected sales records or totals using a documented schema.
- **FR-012 (P0):** The system shall provide a downloadable CSV template and import preview.
- **FR-013 (P0):** The system shall validate mandatory fields, currency, decimal precision, date/time and invalid numeric values before import.
- **FR-014 (P0):** The system shall report rejected rows with row number and actionable reason.
- **FR-015 (P0):** The system shall detect likely duplicate uploads using file hash and import metadata.
- **FR-016 (P0):** The system shall preserve the original imported values and record normalized values separately.
- **FR-017 (P1):** The system shall support versioned re-import/correction without silently overwriting previously imported source records.

### 6.3 Provider record import

- **FR-020 (P0):** Prototype provider data shall be synthetic and clearly labelled as test data.
- **FR-021 (P1):** A pilot may import only files that the merchant is authorized to provide and whose processing is permitted by provider terms and legal review.
- **FR-022 (P1):** Each import shall record source provider label, file name, file hash, uploader, timestamp, declared date range, row count and parser/schema version.
- **FR-023 (P1):** The system shall validate supported schemas and reject unknown formats rather than guessing silently.
- **FR-024 (P1):** The system shall distinguish transaction date, posting date and settlement date when the source provides them.
- **FR-025 (P1):** The system shall preserve source status labels and map them to normalized statuses without discarding the original label.

### 6.4 Matching and reconciliation

- **FR-030 (P0):** The system shall match sales/payment records only when configured deterministic criteria are met.
- **FR-031 (P0):** Matching criteria may include amount, currency, time window, reference, channel and status where available.
- **FR-032 (P0):** Every match shall display the criteria used and source record identifiers.
- **FR-033 (P0):** The system shall support exact-reference matching where references are present and unique within the relevant scope.
- **FR-034 (P0):** The system shall support amount-and-time candidate matching only as a reviewable candidate when no unique reference exists.
- **FR-035 (P0):** The system shall not silently merge multiple possible candidates or mark ambiguous records as definitively matched.
- **FR-036 (P0):** The system shall flag unmatched sales, unmatched provider records and possible duplicate records separately.
- **FR-037 (P0):** The system shall distinguish gross amount, fee, net amount, refund, reversal and settlement amount when available.
- **FR-038 (P0):** The system shall distinguish payment transaction status from settlement status.
- **FR-039 (P1):** The system shall support configurable time windows and matching tolerances with versioned rule configuration.
- **FR-040 (P1):** Re-running reconciliation shall be deterministic for the same source data and rule version.

### 6.5 Exception management

- **FR-050 (P0):** The system shall provide a filterable exception queue.
- **FR-051 (P0):** Exception types shall include unmatched, possible duplicate, amount mismatch, fee variance, refund/reversal and pending/unknown settlement.
- **FR-052 (P0):** An exception shall link to source records and show why it was raised.
- **FR-053 (P0):** Authorized users shall add notes and select controlled reason codes.
- **FR-054 (P0):** Exception state changes shall be auditable.
- **FR-055 (P0):** The system shall not change a provider's transaction or settlement state based on a user's note.
- **FR-056 (P1):** The system shall support assignment to a permitted user and escalation age indicators.

### 6.6 Reports and close-out

- **FR-060 (P0):** The system shall produce a daily close-out report by organization, location and business date.
- **FR-061 (P0):** The report shall show expected sales, imported provider totals, matched totals, unmatched totals, fees, refunds/reversals and unresolved exceptions where data supports them.
- **FR-062 (P0):** The report shall show the source and as-of time for imported provider data.
- **FR-063 (P0):** The report shall clearly label missing or unavailable data and shall not imply that imported records are real-time.
- **FR-064 (P0):** The system shall export reports in CSV; PDF is a later requirement unless explicitly approved.
- **FR-065 (P1):** The system shall support versioned close-out and reopening with an auditable reason.

### 6.7 Audit, privacy and data lifecycle

- **FR-070 (P0):** The system shall record actor, action, timestamp, organization, target record and relevant before/after state for material events.
- **FR-071 (P0):** Audit events shall not be editable through normal application workflows.
- **FR-072 (P1):** The system shall provide data export and deletion workflows consistent with legal retention obligations.
- **FR-073 (P1):** The system shall enforce a documented retention schedule and deletion verification.
- **FR-074 (P1):** The system shall avoid collecting customer credentials, PINs, OTPs, national identity numbers or unrelated personal data.
- **FR-075 (P1):** Data access, hosting, backups, logs, analytics, support and subprocessors shall be documented and reviewed before real data is processed.

## 7. Data model — conceptual only

No production schema is approved by this PRD. Candidate logical entities:

- Organization
- BusinessLocation
- User
- OrganizationMembership / RoleAssignment
- SalesBatch
- SalesRecord
- ProviderSource
- ProviderImport
- ProviderRecord
- ReconciliationRun
- MatchingRuleVersion
- Match
- Exception
- ExceptionNote / ResolutionEvent
- CloseoutReport
- AuditEvent

### Data integrity rules
1. Use immutable internal IDs; never use provider reference as the sole primary key.
2. Preserve source record values and provenance.
3. Store monetary values as integer minor units or fixed-precision decimal with explicit currency; never binary floating point.
4. Store timestamps in UTC plus original source timezone/offset where known; retain business date separately.
5. Enforce tenant isolation at the database and service layers.
6. Keep provider transaction status and settlement status as distinct dimensions.
7. Make imports and reconciliation runs idempotent.
8. Record rule versions used to generate every match.
9. Never delete or rewrite audit history to hide a correction.

## 8. Matching policy and calculation semantics

The matching engine is deterministic software, not AI. It should prefer precision over recall: a false match can conceal a real discrepancy, so ambiguous records must remain reviewable.

Candidate matching order:
1. Exact unique provider reference + compatible amount/currency + valid status/date constraints.
2. Exact reference with explainable amount difference → amount mismatch exception, not a successful match.
3. No reference: amount + bounded time window + channel/location context → candidate only, requiring review unless uniqueness and confidence policy are separately approved.
4. Multiple candidate records → ambiguous exception; do not auto-select.
5. Refund/reversal records must be represented as separate linked events where source data supports linkage.

The system must not label a transaction "settled" unless the authoritative imported source explicitly reports settlement or an approved partner source confirms it. A successful payment transaction and a settled merchant payout are not interchangeable.

## 9. Non-functional requirements

These are proposed minimum targets for design and testing, not claims of existing performance.

- **NFR-001 Security:** TLS in transit; strong encryption at rest; managed secrets; no secrets in source code or logs.
- **NFR-002 Tenant isolation:** Automated tests must prove one organization cannot access another organization's records.
- **NFR-003 Authorization:** Deny by default; server-side permission checks; least privilege.
- **NFR-004 Auditability:** Material actions traceable to an authenticated actor and timestamp.
- **NFR-005 Reliability:** Import/reconciliation operations idempotent; retries must not duplicate records.
- **NFR-006 Data integrity:** Monetary arithmetic uses exact decimal/integer representation and explicit currency.
- **NFR-007 Performance:** Provisional performance hypothesis for a future, separately authorized synthetic application prototype: common list/report screens under 2 seconds at the 95th percentile for a test dataset of 100,000 records. This is not an approved delivery commitment or acceptance threshold. Before testing, document hardware, runtime, dataset shape, concurrency, query mix and measurement method; establish a measured baseline and revise the target through an approved architecture decision.
- **NFR-008 Scale:** Initial design should support multiple organizations and locations without assuming national-scale throughput.
- **NFR-009 Availability:** No production SLA is promised at PRD stage. Pilot targets require an operations plan.
- **NFR-010 Accessibility:** Responsive web UI, keyboard navigation, readable contrast and plain-language labels.
- **NFR-011 Localization:** Architecture should allow Amharic, Afaan Oromo and English labels; initial prototype language decision remains open. Tigrinya remains in the broader blueprint.
- **NFR-012 Low bandwidth:** Avoid unnecessarily large assets; handle interrupted uploads safely.
- **NFR-013 Observability:** Structured logs and metrics must exclude sensitive transaction payloads and secrets.
- **NFR-014 Backup/recovery:** Define backup, restore tests, RPO and RTO before pilot.
- **NFR-015 Privacy:** Data minimization, purpose limitation, retention and deletion controls; no real data until legal/data-location assessment.
- **NFR-016 Compatibility:** Define supported browser/device matrix before pilot; no native mobile app is required for the proposed first wedge.

## 10. UX and content principles

- Show the source, date range and freshness of every imported dataset.
- Use clear labels: "merchant-recorded", "provider-reported", "matched", "unmatched", "pending" and "settlement confirmed".
- Do not use green/red alone to convey financial status; include text and icons.
- Explain why an item is flagged and what evidence is missing.
- Make manual review the default for ambiguous matches.
- Provide preview-before-import and explicit confirmation.
- Prevent accidental double import and destructive edits.
- Design for owner/accountant desktop use while remaining responsive on Android phones.
- Do not use dark UI by default without a user-approved design decision.

## 11. Error and edge-case requirements

The product must explicitly handle:
- Duplicate file upload.
- Partial/failed upload and retry.
- Malformed or changed provider file schema.
- Missing transaction reference.
- Duplicate provider references.
- Different timezone/date formats.
- Transactions crossing midnight or business-day boundaries.
- Partial refunds, reversals and chargebacks where source supports them.
- Fees deducted from gross settlement.
- Delayed settlement and records arriving after close-out.
- Currency mismatch.
- Multiple sales candidates for one payment.
- Multiple payment records for one sale.
- Negative/zero amounts and invalid precision.
- User permission revoked during a workflow.
- Re-imported source files and corrections.
- Provider status vocabulary changes.

## 12. Acceptance criteria for the future merchant-facing synthetic prototype

These criteria apply to the merchant-facing application described by this PRD. They are not satisfied by the separate P-11 allocation-engine component. The merchant-facing prototype remains unapproved and unimplemented.

A future prototype can be considered functionally reviewable only when all of the following are demonstrated with synthetic fixtures:

1. An organization can create two locations and assign users different roles.
2. A sales CSV can be previewed, validated and imported.
3. A synthetic provider CSV can be previewed and imported.
4. Invalid rows are rejected with row-level explanations.
5. Duplicate upload is detected without duplicating records.
6. Exact-reference matches are produced with visible rationale.
7. Amount mismatches and unmatched records appear in distinct exception categories.
8. Ambiguous amount/time candidates are not silently auto-matched.
9. Pending transaction and settlement states are visibly distinct.
10. Users can add a resolution note without changing source financial data.
11. A close-out report shows source totals and unresolved exceptions.
12. Audit history records import, reconciliation, role and resolution events.
13. Automated tenant-isolation and role-permission tests pass.
14. Re-running the same reconciliation with the same rule version produces the same results.
15. No live payment, real provider API or real financial data is involved.

## 13. Dependencies and external gates

### Required before merchant-facing PRD prototype implementation
- Founder review and explicit approval of this PRD's scope.
- Separate explicit approval for the merchant-facing synthetic-data prototype.
- Architecture and security design review.
- Synthetic data fixtures and test cases.
- Technology stack decision with documented rationale.

D-027's P-11 allocation-engine approval is not approval for this application prototype.

### Required before real-data pilot
- Written Ethiopian counsel classification of exact workflow and data flows.
- Confirmed lawful basis/authority for merchant data processing.
- Provider terms and written confirmation of permitted export/use where applicable.
- Data protection assessment, including local storage and cross-border transfers.
- Hosting and subprocessor review.
- Security threat model, access control, incident response and backup/recovery.
- Contracts, privacy notices, retention schedule and support procedures.
- Explicit founder pilot approval.

### Required before production
- All pilot gates plus tested operational controls, monitoring, independent security testing, disaster recovery, support readiness and any applicable regulatory/partner approvals.

## 14. Risks and open decisions

| ID | Open question / risk | Owner decision or evidence needed |
|---|---|---|
| OQ-PRD-01 | Is B2B reconciliation the approved first product direction? | Founder approval |
| OQ-PRD-02 | Which exact sales/provider file schemas are first supported? | Public documentation and synthetic samples |
| OQ-PRD-03 | Is manual upload sufficient to create value? | Must remain an assumption until tested |
| OQ-PRD-04 | Which matching tolerances and business-day rules apply? | Define from verified provider semantics |
| OQ-PRD-05 | Which Ethiopian hosting/data architecture is compliant? | Qualified counsel and security review |
| OQ-PRD-06 | Which language is required for initial operator experience? | Founder/product decision |
| OQ-PRD-07 | Which browser/device combinations are supported? | Product/QA decision |
| OQ-PRD-08 | Is PDF reporting needed for the first release? | Defer until required |
| OQ-PRD-09 | What legal role does NEXAPAY assume when importing merchant data? | Written Ethiopian legal opinion |
| OQ-PRD-10 | Can provider records lawfully be used by third-party software? | Provider terms and written response |

## 15. Traceability to the master blueprint

This PRD defines only a proposed first wedge. It does not delete, rename or supersede any of the 12 systems or 136 feature IDs in the master blueprint. Before implementation, each included requirement must be mapped to the exact existing blueprint feature IDs in a controlled traceability matrix. Where a capability does not map cleanly, record it as a proposed supporting requirement and obtain owner approval rather than inventing or altering permanent feature IDs.

All other long-term product families — Universal Money, consumer payments, SmartPay AI, SafePay, QR, transfers, savings/investments, remittance/FX, automation and other blueprint systems — remain in the long-term vision and are not part of this proposed first release.

## 16. Approval record

| Review | Status |
|---|---|
| Founder scope approval | PENDING |
| Product requirements review | PENDING |
| Legal review | NOT STARTED |
| Security architecture review | NOT STARTED |
| Engineering feasibility review | NOT STARTED |
| Synthetic prototype authorization | NOT GRANTED |
| Real-data pilot authorization | NOT GRANTED |
| Production authorization | NOT GRANTED |

**Next documentation step:** review and reconcile the existing Stage 6 user-journey/service-design and Stage 7 UX/UI/design-system drafts against any later founder-approved product scope. These drafts already exist and their review does not authorize implementation. Do not start merchant-facing implementation merely because this PRD or related design artifacts exist.


## P-61 authorization-boundary clarification — 19 December 2026

The P-11 synthetic allocation engine and this merchant-facing reconciliation PRD are separate work products. P-11 is implemented and verified within D-027's narrow offline/in-memory scope. This PRD's proposed organization, user roles, imports, exception queue, audit history and report workflows remain draft requirements; the merchant-facing prototype has not been authorized or built. No PRD priority label (P0/P1/P2) authorizes implementation. Real-data pilot and production remain separate, unapproved gates.
