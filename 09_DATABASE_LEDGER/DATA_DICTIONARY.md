# NEXAPAY — Data Dictionary (Logical v0.1)

**Document ID:** NXP-DATA-002 | **Version:** 0.1 | **Date:** 18 December 2026  
**Status:** DRAFT — NOT AN IMPLEMENTATION SCHEMA

This dictionary defines logical fields and constraints for review. Exact SQL types, indexes, partitioning, naming and migrations remain undecided. Primary keys are immutable UUID/ULID candidates. Timestamps are UTC with source offset/time zone retained when supplied. Tenant scope is mandatory for tenant-owned data.

## 1. Shared conventions

| Concept | Logical representation | Rule |
|---|---|---|
| Internal ID | UUID/ULID | Never use external provider reference as primary key |
| Tenant ID | Organization ID | Resolve from authenticated membership, not client input |
| Amount | Exact integer minor units or fixed-precision decimal | Explicit currency and exponent; never float |
| Currency | ISO 4217 code plus versioned exponent metadata | Do not assume every currency has two decimals |
| Timestamp | UTC instant | Retain original source timestamp, offset and zone where known |
| Business date | Date plus business timezone/calendar policy | Separate from UTC timestamp |
| Status | Controlled state machine | Preserve original provider status separately |
| Version | Immutable version identifier | Rules, parsers, schemas and reports are reproducible |
| Provenance | Source batch/record reference | Every normalized fact links to source evidence |

## 2. First-wedge entities

### Organization
Fields: id, display_name, optional legal_name, status, default_currency, created_at, updated_at. Collect legal identity details only when an approved lawful purpose requires them.

### BusinessLocation
Fields: id, organization_id, name, tenant-unique location_code, IANA timezone, business_day_cutoff, status, created_at, updated_at.

### User / OrganizationMembership / RoleAssignment
Membership fields: organization_id, user_id, status, joined_at, revoked_at. Role assignment fields: role, optional location scope, granted_by, granted_at, expires_at, revoked_at. Identity credentials may be delegated to an approved identity service. Never store plaintext passwords, PINs, OTPs, access tokens or provider credentials.

### ImportBatch
Fields: id, organization_id, optional location_id, source_definition_id, uploaded_by_user_id, sanitized file display name, file SHA-256, storage object reference, parser_version_id, schema_version, declared_from/to, received_at, processed_at, status, row_count, accepted_count, rejected_count, idempotency_key, optional duplicate_of_import_batch_id.

### SourceRecord
Fields: id, organization_id, import_batch_id, optional source_record_reference, minimized raw-field payload/reference, original source status, original source timestamp/timezone, source_row_number, record_fingerprint, created_at. External references are not assumed unique.

### NormalizedRecord
Fields: id, organization_id, source_record_id, normalization_version_id, normalized_amount_minor, currency_code, normalized_event_at_utc, normalized transaction status, normalized settlement status, normalized reference, warnings, created_at. New normalization versions create new output, never overwrite historical interpretation.

### SalesBatch / SalesRecord
Batch: tenant/location, business date, shift label, creator, source/import reference, status and version. Record: internal ID, batch ID, tenant-local sale reference, amount minor units, currency, occurred_at, channel, optional receipt reference, provenance and correction linkage. Corrections create new adjustment/version records with reason and actor.

### ReconciliationPolicyVersion / ReconciliationRun
Policy: immutable version, matching criteria, time windows, allowed currency/channel rules, effective dates and approver. Run: tenant, location, business date, source batch IDs, policy version, requester, idempotency key, start/end time, status, result counts and deterministic input digest.

### MatchGroup / MatchLink
Group: run ID, match classification, rule ID/version, decision status and review requirement. Link: source/sales record ID, role (sale/payment/fee/refund), optional allocation amount. Ambiguous candidates remain candidates, not confirmed matches.

### ExceptionCase / ExceptionEvent
Case: tenant, run, type, severity, status, source links, assigned user, opened_at, resolved_at. Event: case ID, actor, action, controlled reason code, note, evidence reference and timestamp. Resolution notes never alter imported source status or provider records.

### CloseoutReport / ReportVersion / ExportJob
Report: tenant/location/business date and report identity. Version: source batch IDs, reconciliation run, policy version, as-of timestamps, totals by currency, unresolved exception snapshot, generated_at and report digest. Export job: requester, format, access scope, expiry, status and audit event.

## 3. Future payment entities (inactive / conceptual)

PaymentIntent: internal ID, tenant/customer reference, amount, currency, recipient reference, purpose, expiry, request channel and status. It does not imply authorization or provider acceptance.

PaymentAuthorization: intent ID, authorizing user, authentication assurance/context reference, authorized amount/currency/recipient digest, policy version, authorized_at, expires_at and revoked_at. Authorization binds to exact displayed details; changes require fresh authorization.

ProviderSubmission: intent ID, provider adapter/version, idempotency key, request digest, attempt number, submitted_at, provider reference and response classification.

ProviderEvent: provider event ID, provider reference, signature verification result, received_at, provider event time, payload digest, schema version and processing state. Store minimum necessary payload under approved retention and encryption controls.

SettlementBatch/SettlementLine: provider-reported settlement references, gross, fee, net, currency, effective date and source provenance.

Refund/Reversal/Dispute: separate linked records with their own status history; support partial amounts and multiple events.

## 4. Future ledger entities (inactive / conceptual)

LedgerBook: legal entity, accounting basis, reporting currency policy, status and effective period.

LedgerAccount: account code, name, account type, normal balance, currency restriction, parent account, status and effective dates.

JournalEntry: book ID, source event type/ID, posting rule version, effective date, created_at, posted_at, status, idempotency key and reversal reference. Posted entries are immutable.

JournalLine: entry ID, account ID, currency code, debit minor units, credit minor units, dimensions and memo. Exactly one debit or credit is positive per line; both cannot be positive; neither cannot be positive. Posted entry balances per currency.

BalanceProjection: account/currency/period and derived balance with last journal sequence. Rebuildable from posted journal lines; never authoritative on its own.

## 5. AuditEvent

Fields: actor type/ID, tenant scope, action, target type/ID, timestamp, outcome, correlation ID, reason code and minimal metadata. No passwords, OTPs, tokens, full card credentials or unnecessary raw financial payloads. Append-only application semantics with restricted administrative access.

## 6. Constraints requiring detailed review

Foreign keys and tenant-consistent composite constraints; unique idempotency scope and expiry; decimal scale and rounding policy by currency; time zone, Ethiopian/Gregorian calendar presentation and business-day boundaries; source-payload minimization, encryption, retention and deletion; indexing/partitioning only after workload measurement. No schema should be implemented until model, legal classification and migration/recovery review are approved.
