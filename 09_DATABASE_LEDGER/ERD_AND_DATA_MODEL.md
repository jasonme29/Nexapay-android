# NEXAPAY — Logical ERD and Data Model

**Document ID:** NXP-DATA-001 | **Version:** 0.1 | **Date:** 18 December 2026  
**Status:** DRAFT FOR FOUNDER / DATA / FINTECH ENGINEERING REVIEW — NOT APPROVED FOR IMPLEMENTATION

## 1. Purpose and boundary

This proposes a logical data model for the merchant-reconciliation wedge and identifies future financial-platform entities. It is not executable SQL, a production schema, final accounting policy or permission to process real data or move funds.

The first reconciliation product compares merchant-entered records with merchant-authorized source records. It does not create customer deposit accounts, hold funds, initiate payments, represent provider balances as NEXAPAY liabilities, or post money to a customer ledger. A future double-entry ledger is a separate subsystem that can be activated only after the legal operating model, partner structure, accounting policy and specialist review are approved.

All 12 product systems and 136 feature IDs remain in the master blueprint.

## 2. Modeling principles

1. Immutable internal UUID/ULID identifiers; provider references are external attributes, never primary keys.
2. Tenant ownership is explicit on every tenant-owned aggregate and verified in every query and write.
3. Original imported facts are preserved; normalization and corrections create new versioned records.
4. Transaction status, settlement status, reconciliation status and ledger-posting status are separate concepts.
5. Monetary values are exact, currency-qualified and never binary floating point.
6. Imports, jobs, callbacks and commands are idempotent.
7. Material actions and state transitions are auditable.
8. Posted journal entries are immutable; corrections use linked compensating entries.
9. A source record is not an accounting journal entry.
10. Deletion, retention and legal holds are explicit policies.

## 3. Logical entity groups

### A. Tenant, identity and access
- Organization — merchant/customer entity using the workspace.
- BusinessLocation — location/branch belonging to an organization.
- User — authenticated human identity; credential handling belongs at the approved identity boundary.
- OrganizationMembership — relationship between user and organization, with lifecycle state.
- Role, Permission and RoleAssignment — permission model, optionally scoped to a location.
- ConsentRecord — future consent/authorization evidence where lawful access or a financial instruction requires it; not a substitute for provider mandate or regulatory approval.
- SessionSecurityEvent — security events and revocations; never store raw session secrets.

### B. Source intake and reconciliation (first-wedge domain)
- SourceDefinition — merchant-entered source/provider label, source type and supported schema.
- ImportBatch — import attempt, uploader, tenant, location, file fingerprint, parser version, date range, status and counts.
- SourceArtifact — retained original-file reference, cryptographic hash, storage metadata and retention classification.
- SourceRecord — immutable parsed record preserving raw fields and source identifiers.
- NormalizedRecord — normalized interpretation linked to a source record and normalization version.
- SalesBatch and SalesRecord — merchant-recorded expected sales, with original and normalized values.
- ReconciliationPolicyVersion — immutable matching configuration and version.
- ReconciliationRun — run referencing exact source batches, policy version, initiator, timestamps and result.
- MatchGroup and MatchLink — explainable relationship among records and rule used; ambiguous candidates remain candidates, not confirmed matches.
- ExceptionCase — unmatched, duplicate, fee, refund/reversal, mismatch or pending-status issue linked to evidence.
- ExceptionEvent — append-only assignment, note, reason and resolution history.
- CloseoutReport and ReportVersion — immutable snapshot of inputs, totals, as-of timestamps, policy and unresolved exceptions.
- ExportJob — authorized report export, destination, expiry, requester and audit reference.

### C. Future payment orchestration (inactive for first wedge)
- FinancialAccountReference — token/reference to an account held at a licensed provider; not necessarily an account or liability on NEXAPAY books.
- FundingSourceMandate — provider-issued mandate/consent reference, scope, expiry and revocation state.
- PaymentIntent — user-requested instruction before provider submission.
- PaymentAuthorization — explicit user authorization evidence and policy context.
- ProviderSubmission — outbound attempt and provider reference, request fingerprint, response and idempotency key.
- ProviderEvent — authenticated inbound event/callback, source, signature-verification result and received time.
- PaymentStateTransition — append-only transition record with actor/source, prior/new state and evidence.
- Refund, Reversal and Dispute — separate linked lifecycle records.
- SettlementBatch and SettlementLine — provider-reported settlement evidence and allocation to transaction references.

These entities remain conceptual until legal, provider and product gates are met.

### D. Future accounting ledger (inactive for first wedge)
- LedgerBook — accounting book, legal entity and accounting basis.
- LedgerAccount — chart-of-accounts node, account type, currency policy and active dates.
- JournalEntry — immutable posting header, effective date, source event, status and posting policy version.
- JournalLine — debit or credit line, account, currency, exact minor-unit amount and dimensions.
- PostingRuleVersion — approved mapping from a business event to journal lines.
- LedgerPeriod — open/closed accounting period and close controls.
- LedgerReversalLink — explicit linkage between original and compensating journal entries.
- BalanceProjection — rebuildable derived balance view; never the sole source of truth.
- ReconciliationControl — comparison between internal books and external authoritative statements.

No ledger account or journal entry should be created for third-party customer funds merely because NEXAPAY displays an aggregated balance.

### E. Governance and platform
- AuditEvent — append-only material action/security event.
- DataSubjectRequest — privacy request workflow, identity verification and response evidence.
- RetentionPolicyVersion and LegalHold — retention, archival, deletion and preservation controls.
- OutboxEvent and IdempotencyRecord — reliable event publication and deduplication.
- SchemaVersion and ParserVersion — reproducibility metadata.

## 4. Relationship outline

- Organization 1-to-many BusinessLocation.
- User many-to-many Organization through OrganizationMembership.
- OrganizationMembership 1-to-many RoleAssignment.
- Organization 1-to-many ImportBatch, SalesBatch, ReconciliationRun, ExceptionCase and CloseoutReport.
- ImportBatch 1-to-many SourceRecord; SourceRecord 1-to-many NormalizedRecord versions.
- SalesBatch 1-to-many SalesRecord.
- ReconciliationRun references one immutable ReconciliationPolicyVersion and multiple source batches.
- ReconciliationRun 1-to-many MatchGroup and ExceptionCase.
- MatchGroup links multiple source/sales records through MatchLink.
- ExceptionCase 1-to-many ExceptionEvent.
- CloseoutReport references one ReconciliationRun and exact input versions.
- PaymentIntent 1-to-many ProviderSubmission and state transitions; refund/reversal/dispute records link to the original payment.
- LedgerBook 1-to-many LedgerAccount and JournalEntry.
- JournalEntry 1-to-many JournalLine; every posted entry balances per currency.
- Corrections link to a compensating JournalEntry; original posting remains unchanged.

## 5. Data ownership and write boundaries

| Domain | Owns | Must not do |
|---|---|---|
| Identity/access | Users, memberships, roles, sessions | Decide financial posting or mutate provider records |
| Source intake | Source artifacts, imports, raw records | Rewrite original source facts |
| Reconciliation | Rules, runs, matches, exceptions | Declare provider settlement without authoritative evidence |
| Reporting | Versioned close-out snapshots and exports | Invent missing totals or silently refresh historical reports |
| Payment orchestration (future) | Intents, authorization, provider attempts/events | Treat client confirmation as provider success |
| Ledger (future) | Books, accounts, immutable journals | Store mutable balances as source of truth |
| Audit/privacy | Events, requests, retention and legal holds | Store secrets or unnecessary financial payloads |

## 6. Tenant isolation and integrity

Tenant scope must be derived from authenticated membership and checked server-side. Tenant-owned tables require organization scope or an enforceable parent path. Background jobs and object-storage keys must carry and verify tenant scope. Cross-tenant tests must cover lists, detail views, search, imports, exports, async jobs and support tools.

Candidate constraints:
- Unique membership per organization/user.
- Unique import idempotency key per organization and operation scope.
- Provider references are unique only where the provider guarantees stable uniqueness; otherwise duplicates remain evidence.
- A source record cannot belong to conflicting confirmed match groups unless an explicitly approved allocation policy allows it.
- A journal line has exactly one positive debit or credit amount, never both.
- A posted journal has at least two lines and debits equal credits separately for each currency.
- Posted journal entries and lines cannot be updated/deleted.
- Reversal entries reference the original and follow approved accounting policy.

### 6.1 Tenant-consistent relational constraints

For every tenant-owned relationship, the eventual relational schema must enforce that the parent and child belong to the same tenant. Use tenant-scoped composite foreign keys and unique constraints, or an equivalent database-enforced mechanism; do not rely only on application-layer checks. Apply this to MatchLink and its source/sales records, ExceptionCase and evidence references, ReconciliationRun inputs, CloseoutReport inputs, ExportJob/report references, and any other cross-aggregate link. Global reference data may omit tenant scope only when explicitly classified as global and read-only or otherwise governed by a documented ownership rule.

Negative tests must attempt cross-tenant links through direct writes, joins, background jobs, imports, exports, object-storage references and support tooling. The database must reject invalid relationships even if an application authorization check is accidentally bypassed.

### 6.2 Data lifecycle and retention inventory

Maintain a lifecycle matrix for each data class and every copy/derivative. Retention periods and lawful bases are intentionally unresolved until qualified Ethiopian legal/privacy review; do not invent durations.

| Data class / copy | Owner and purpose | Location / recipients | Retention trigger | Deletion / legal-hold behavior | Evidence |
|---|---|---|---|---|---|
| Original source artifacts and uploaded files | TBD | Primary object store, replicas and backups TBD | TBD | Define deletion of originals and backup expiry; preserve only under documented lawful hold | TBD |
| Raw parsed records and normalized derivatives | TBD | Transaction store, caches and derived stores TBD | TBD | Define lineage-aware deletion, including dependent normalized versions and derived indexes | TBD |
| Reconciliation runs, exceptions and close-out reports | TBD | Transaction store and report/export stores TBD | TBD | Define treatment of immutable audit references and corrected/superseded report versions | TBD |
| Exports and temporary download copies | TBD | Object store, user device and delivery channel TBD | TBD | Expiry/revocation and downstream-copy limits TBD | TBD |
| Audit/security events and support records | TBD | Logging/SIEM/support systems TBD | TBD | Define restricted access, minimization, retention and lawful preservation | TBD |
| Replicas, backups, analytics and disaster-recovery copies | TBD | Each region/provider/location TBD | TBD | Define backup expiry, restore-time deletion replay and processor deletion evidence | TBD |

A legal hold must identify scope, authority, owner, start/release event and affected copies. A hold must not silently convert into indefinite retention for unrelated data. Deletion completion must account for replicas, caches, exports and backup expiry; record any technically delayed deletion and its reason.

## 7. Open design questions

1. What legal entity, if any, would operate a future ledger?
2. Would NEXAPAY be principal, agent, technical service provider or merely display partner-held account data?
3. Which features require a ledger, and which only require immutable operational records?
4. What accounting basis, chart of accounts and treatment of fees/FX/refunds apply?
5. What currency exponent and rounding policy will be authoritative?
6. What retention periods and deletion exceptions apply?
7. Which database hosting and backup topology passes Ethiopian legal review?

## 8. Review gate

Requires review by a senior database engineer, fintech ledger/accounting specialist, security reviewer and qualified Ethiopian counsel before implementation or real-data processing. Draft design artifact only.
