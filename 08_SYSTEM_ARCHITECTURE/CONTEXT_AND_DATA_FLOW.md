# NEXAPAY — System Context, Trust Boundaries and Data Flows

**Document ID:** NXP-ARCH-002  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** DRAFT FOR REVIEW — NOT APPROVED FOR IMPLEMENTATION

## 1. Purpose

Describe who/what interacts with NEXAPAY, the trust boundaries, the candidate merchant-reconciliation data lifecycle and the controls required at each boundary. This is a logical design, not a deployed topology or permission to process data.

## 2. Context map

| Actor / system | Interaction | Trust assumption |
|---|---|---|
| Merchant owner | Manages organization, users, imports and close-out | Authenticated; permissions scoped to tenant |
| Cashier / operator | Enters sales and reviews assigned exceptions | Least privilege; cannot administer all settings by default |
| Accountant / bookkeeper | Imports records, reconciles, exports reports | Access limited to assigned organizations/locations |
| Manager / auditor | Views reports and audit history | Read-only unless separately authorized |
| NEXAPAY web/mobile clients | Use public application APIs | Untrusted device and network; no database access |
| Identity service | Authenticates users and issues identity/session assertions | Trusted only after configuration, issuer and token validation |
| External provider | Supplies files/API responses in a future approved model | External source; data and schema must be validated |
| Object storage | Stores approved source files and exports | Private by default; scoped, time-limited access |
| Operations/support | Monitors service and assists users | Privileged access is restricted, justified and audited |
| AI service (future, optional) | Produces explanations/summaries | Untrusted advisory output; never an authorization authority |

## 3. Trust boundaries and required controls

### TB-01: Client device to edge/API
Threats: stolen sessions, replay, request tampering, oversized uploads, automation abuse.
Controls: TLS, secure session lifecycle, CSRF controls where applicable, rate limits, request validation, upload size limits, device/session revocation, correlation IDs, no secrets in client code.

### TB-02: Edge/API to application services
Threats: broken object-level authorization, privilege escalation, tenant spoofing, mass assignment.
Controls: server-side tenant resolution, default-deny authorization, schema allowlists, explicit service methods, authorization tests on every resource/action.

### TB-03: Application services to data stores
Threats: SQL injection, cross-tenant reads, excessive privileges, data corruption.
Controls: parameterized queries/ORM safeguards, least-privilege database identities, tenant-scoped constraints, transactions, backups, migration review, optional row-level security after specialist review.

### TB-04: Application to object storage
Threats: public exposure, path traversal, malicious files, leaked signed URLs.
Controls: private buckets, generated object keys, short-lived scoped access, file quarantine/scanning, content validation, encryption, retention lifecycle and access audit.

### TB-05: NEXAPAY to external provider
Threats: spoofed callbacks, compromised credentials, schema drift, duplicate/out-of-order events, outages.
Controls: only approved contracts and endpoints, authenticated channel, signature verification, replay protection, idempotency, schema versioning, timeouts, rate limits, circuit breaking, reconciliation and operator alerts. This boundary remains inactive until partner/legal approval.

### TB-06: Production data to observability/support/AI
Threats: PII leakage, secrets in logs, excessive staff access, cross-border transfer.
Controls: data minimization, field redaction, role-scoped access, retention, audit, transfer assessment and explicit approval. No real data may be sent to an external AI service without a separate legal/privacy/security gate.

## 4. Candidate merchant-reconciliation data flow

1. User signs in; identity and membership are validated.
2. Server resolves tenant and location permissions.
3. User submits a sales CSV or manual sales records.
4. Upload is quarantined and validated for size, type, encoding, schema and malicious content.
5. System creates an import batch with uploader, timestamp, source label, file fingerprint and parser version.
6. Original values are preserved; normalized values are stored separately with provenance.
7. A reconciliation run references immutable source batches and a versioned matching policy.
8. Exact matches are recorded with rule and source references; ambiguous or conflicting candidates are sent to human review.
9. Exception resolution creates a new event; it does not rewrite imported source facts.
10. Close-out report snapshots the selected source batches, run ID, policy version and unresolved exceptions.
11. Export is generated through an authorized, time-limited path and recorded in the audit trail.

For any early prototype that might later be approved, all inputs and outputs must be synthetic and visibly labelled as synthetic. This document does not grant that approval.

## 5. Data classification (provisional)

| Class | Examples | Baseline handling |
|---|---|---|
| Public | Published help text, public marketing content | Integrity and availability controls |
| Internal | Non-sensitive product configuration | Authenticated staff access |
| Confidential business | Merchant sales records, operational reports | Tenant isolation, encryption, restricted export |
| Personal data | Names, contact details, identifiable transaction references | Minimize, document purpose/legal basis, access and retention controls |
| Sensitive personal data | Only data within statutory/designated sensitive categories | Stronger legal assessment and controls; do not assume all transaction data is automatically sensitive |
| Secrets | Password hashes, API keys, signing keys, tokens | Managed secret storage, rotation, never log or expose |

Classification must be confirmed by privacy/legal review. Avoid collecting data not required for the stated purpose.

## 6. Data residency and cross-border review

Before any real-data pilot, create a complete data-location register for:
- primary database and replicas;
- file/object storage;
- backups and disaster recovery;
- logs, traces, crash reports and analytics;
- support/ticketing and email systems;
- identity, messaging and fraud services;
- AI APIs and model telemetry;
- subprocessors and remote support access.

Assess Ethiopian Personal Data Protection Proclamation No. 1321/2024, including local storage and cross-border transfer requirements, with qualified Ethiopian counsel. Do not reduce this to a simplistic “one cloud region solves compliance” rule. No real data is authorized in the current stage.

## 7. Audit events

Candidate audit events include:
- sign-in/security events and session revocation;
- organization/location creation and changes;
- role/permission changes;
- import creation, validation, rejection and confirmation;
- reconciliation run start/completion/failure;
- exception assignment, review and resolution;
- close-out generation, reopen and export;
- privileged support access and configuration changes.

Audit events should capture actor, tenant, action, target, timestamp, correlation ID, outcome and reason where appropriate. Do not store passwords, OTPs, access tokens or unnecessary source data in audit payloads.

## 8. Failure and recovery flows

| Failure | Required behavior |
|---|---|
| Upload interrupted | Resume safely or restart without duplicate import |
| Invalid file/schema | Reject with row/column-level explanation; preserve safe diagnostic metadata |
| Duplicate upload | Detect fingerprint/semantic duplicate; require explicit user decision |
| Worker/job failure | Bounded retry; idempotent processing; visible failed state |
| Ambiguous match | Keep unresolved; never force a match |
| Stale provider source | Display exact freshness/as-of status; no false “current” claim |
| Provider unavailable | Do not silently substitute data; queue/retry only under approved contract |
| Export link expires | User requests a new authorized export; old link remains invalid |
| Tenant authorization failure | Deny access and record security event |
| Backup restore | Validate integrity and reconcile recovery point before declaring service restored |

## 9. Open items

- Confirm exact data fields and retention by purpose.
- Define source-file retention and deletion behavior.
- Define export authorization and expiration.
- Select data residency topology only after legal review.
- Define operational support and privileged-access model.
- Threat-model all trust boundaries before implementation.
