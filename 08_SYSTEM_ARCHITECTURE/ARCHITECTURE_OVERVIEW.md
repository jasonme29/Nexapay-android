# NEXAPAY — Stage 8 System Architecture Overview

**Document ID:** NXP-ARCH-001  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** DRAFT FOR FOUNDER / ENGINEERING / SECURITY REVIEW — NOT APPROVED FOR IMPLEMENTATION  
**Scope:** Architecture planning for the full NEXAPAY platform, with a bounded merchant-reconciliation first-release hypothesis  
**Controlling sources:** `MASTER_PROJECT_BLUEPRINT.md`, `00_PROJECT_CONTROL/MASTER_FEATURE_REGISTER.md`, PRD NXP-PRD-001, Stage 6 service design and Stage 7 UX/UI artifacts.

---

## 1. Purpose and decision boundary

This document establishes a technology-neutral target architecture and records options, constraints, risks and unresolved decisions. It is not a final technology selection, implementation plan, security certification, legal opinion, provider agreement or authorization to write application code.

Stage 8 is architecture documentation only. It does not authorize:
- frontend, backend, mobile or infrastructure implementation;
- the merchant-facing synthetic application prototype (the separately approved P-11 synthetic allocation engine is a distinct, completed offline/in-memory component);
- real merchant/customer data processing;
- provider API access, live integrations or credential collection;
- payment initiation, custody, settlement, money movement or production deployment.

The complete long-term vision remains in scope: all 12 product systems and 136 feature IDs. The merchant reconciliation wedge is only a proposed initial product hypothesis and does not replace the full vision.

## 2. Architecture principles

1. **Modular monolith first, not microservices by default.** Keep domain boundaries explicit while avoiding distributed-system complexity before scale and team needs justify it.
2. **Domain ownership.** Each business capability owns its rules and data contracts; avoid cross-module writes into another module's tables.
3. **No money movement in the first wedge.** The candidate reconciliation workspace is read/compare/report software, not a payment service.
4. **AI is advisory.** AI can explain, summarize and prepare suggestions; deterministic policy and authorization services control consequential actions.
5. **Provider neutrality.** Integrations are isolated behind provider adapters and explicit contracts; no provider access is assumed.
6. **Security and privacy by design.** Least privilege, tenant isolation, data minimization, encryption, auditability and retention controls are baseline requirements.
7. **Correctness before convenience.** Idempotency, immutable source provenance, explicit state machines, exact monetary arithmetic and reconciliation explainability.
8. **Graceful failure.** Provider outages, duplicate callbacks, delayed records, partial imports and retries must not corrupt business state.
9. **Ethiopia-first, not Ethiopia-hardcoded.** ETB and local requirements are first-class; jurisdiction, currency, language and provider rules must be configurable.
10. **Observable and operable.** Correlation IDs, structured logs, metrics, traces, alerting, backup and tested recovery are design requirements.
11. **Accessible and low-bandwidth.** Support Android-first realities, responsive web workflows, localization and resumable operations.
12. **Progressive authorization.** Each later stage requires its own explicit approval and evidence.

## 3. System context and actors

### External actors
- Individual customers and authorized representatives (future product families).
- Merchants, owners, operators, accountants and read-only auditors.
- Banks, mobile-money operators, payment instrument issuers, payment system operators, national switches and QR schemes.
- Identity/KYC providers, notification providers and other approved service providers.
- Regulators, auditors, legal counsel and internal operations/support staff.

### External systems
- Provider systems and merchant-authorized statement/export sources.
- Identity and authentication services.
- Email/SMS/push delivery providers.
- Approved cloud, hosting, backup and security-monitoring services.
- Future licensed/authorized partner systems for regulated services, if approved.

### Trust boundaries
1. Public client ↔ NEXAPAY edge.
2. Authenticated client ↔ application services.
3. Application services ↔ tenant data stores.
4. NEXAPAY ↔ external provider/partner.
5. Production runtime ↔ operations/support plane.
6. Personal data ↔ analytics, AI, logs, backups and subprocessors.
7. Synthetic/test environment ↔ any future real-data environment.

Every boundary requires explicit identity, authorization, validation, encryption, logging and failure behavior. External provider data is untrusted input even when received through an authorized channel.

## 4. Logical architecture

The proposed logical layers are:

### 4.1 Client and presentation layer
- Merchant web workspace and administration experience.
- Android application for future consumer-facing systems.
- Future iOS application, subject to platform and product approval.
- Responsive design system and localization resources.
- Clients call documented application APIs; they do not connect directly to databases or hold provider secrets.

### 4.2 Edge and identity layer
- TLS termination, request-size limits, rate limiting and abuse controls.
- Authentication, session lifecycle, MFA and recovery.
- Authorization policy evaluation and tenant/context resolution.
- API versioning, request validation and correlation IDs.
- No collection of bank/wallet passwords, PINs or OTPs by NEXAPAY.

### 4.3 Application/domain layer
For a first bounded release, candidate modules:
- Organization and location management.
- User, role and permission management.
- Sales record intake.
- Provider-file intake (synthetic only until gates pass).
- Source normalization and provenance.
- Reconciliation orchestration and deterministic matching.
- Exception investigation and resolution.
- Close-out reporting.
- Audit and privacy controls.

Long-term modules remain separately identified in the master blueprint: Universal Money, SmartPay AI, SafePay & Scam Shield, Conditional Payments, Global QR, FamilyBank, MerchantOS / NEXAPAY Business, TapPay, Smart Savings, NEXAPAY Global, Supporting Features and Financial Autopilot.

### 4.4 Integration layer
- Provider-specific adapters behind a stable internal interface.
- Separate inbound file and API ingestion paths.
- Webhook receiver only when a provider-authorized integration is approved.
- Signature verification, replay protection, idempotency and schema/version validation.
- Provider credentials, if ever authorized, held in a managed secrets facility and never exposed to clients or logs.
- No direct connection to national switches or regulated rails is presumed.

### 4.5 Data layer
Candidate storage responsibilities:
- Relational transactional store for tenant, user, business and reconciliation records.
- Object storage for approved source files and generated exports, with encryption and retention policy.
- Cache only for derived, non-authoritative data.
- Queue/event transport for asynchronous, retryable work when justified.
- Separate analytics/read models only when operational need and privacy basis are established.
- Backups and disaster-recovery copies governed by Ethiopian data-protection requirements and counsel's interpretation.

No technology or hosting region is selected in this draft.

## 5. Candidate deployment topology options

| Option | Description | Advantages | Risks / trade-offs | Current position |
|---|---|---|---|---|
| A. Single deployable modular monolith | One application deployment with strict internal modules; managed relational database and object storage | Lowest operational complexity; coherent transactions; suitable for small team | Scaling/deployment coupling; requires disciplined module boundaries | Preferred starting hypothesis for bounded SaaS, subject to review |
| B. Modular monolith plus worker process | Web/API application plus separately scaled background worker using a queue | Handles imports/reconciliation/report generation without blocking requests | Queue operations, retries and observability add complexity | Plausible evolution if asynchronous workload warrants it |
| C. Distributed microservices | Independently deployed domain services with event contracts | Independent scaling and team ownership at larger scale | Distributed transactions, network failure, observability and staffing burden | Not recommended initially without evidence |

A modular monolith can still use separate runtime processes for workers. “Modular” does not mean every module must be a microservice.

## 6. Candidate technology choices — explicitly undecided

| Concern | Candidates from project context | Selection criteria |
|---|---|---|
| Backend | Laravel / PHP; NestJS / Node.js | Team capability, security ecosystem, maintainability, background jobs, partner SDKs |
| Web frontend | React / TypeScript; Next.js or Vite-based SPA | UX needs, SEO relevance, deployment simplicity, localization |
| Android | Native Kotlin; Flutter | Device support, performance, accessibility, team capability |
| Relational database | PostgreSQL | Transaction integrity, constraints, indexing, operational support |
| Cache / queue | Redis or managed queue | Only introduce when workload and failure model justify it |
| Object storage | S3-compatible or jurisdiction-compliant managed storage | Data residency, encryption, lifecycle, access controls |
| Identity | Managed identity provider or carefully scoped application identity | MFA, recovery, audit, tenant-aware authorization, data location |
| Hosting | Ethiopia-based or other legally assessed deployment options | Proclamation 1321/2024, latency, availability, support, cost, backup location |
| Observability | OpenTelemetry-compatible logs/metrics/traces | Data minimization, access controls, retention, operational fit |

No framework, cloud vendor, region, database topology, queue technology or identity provider is approved by this document.

## 7. First-wedge request and data flow

Candidate flow, using synthetic records only if a later prototype is separately approved:

1. User authenticates and selects an organization/location/business date.
2. Client submits a sales file or manual sales entries through a validated API.
3. Intake service validates file type, schema, size and duplicate-upload fingerprint.
4. Original source snapshot and import metadata are preserved; parsing produces normalized records without overwriting source values.
5. If authorized source data is later permitted, a provider adapter or approved file parser ingests it as a distinct source type.
6. Reconciliation service runs a versioned, deterministic matching policy.
7. Exact-reference matches are recorded with rule/version provenance; ambiguous candidates remain unresolved for human review.
8. Exception service records unmatched, duplicate-suspected, amount mismatch, fee, refund/reversal and settlement-state differences.
9. Authorized user records a resolution with reason and evidence reference.
10. Reporting service generates a close-out report that distinguishes merchant-recorded sales, provider-reported transactions and provider-reported settlement.
11. Audit service records material actions; export is authorized and logged.

No step initiates a payment, changes a provider record, confirms actual settlement independently, or moves funds.

## 8. Core correctness controls

- Use decimal/fixed-precision or integer minor-unit representations with explicit currency and scale; never binary floating point for monetary calculations.
- Preserve original source values and source-file provenance.
- Use immutable import batches and versioned normalization/matching rules.
- Enforce idempotency for import submissions, jobs and future webhook events.
- Model transaction state separately from settlement state.
- Use explicit state transitions; reject illegal transitions.
- Never force ambiguous matches; require human review.
- Keep audit events append-only at the application level and restrict mutation paths.
- Use database constraints for tenant ownership, uniqueness and referential integrity.
- Treat timestamps, business dates and time zones as separate concepts.
- Make retry behavior safe; retries must not create duplicate records or reports.
- Reconciliation output must be reproducible from retained inputs and rule versions, subject to approved retention policy.

## 9. Tenant isolation and authorization

Candidate approach:
- Every tenant-owned record carries an organization/tenant identifier.
- Resolve tenant context from authenticated membership, not a client-supplied organization ID alone.
- Enforce authorization at the service boundary and, where supported and reviewed, database row-level controls.
- Scope role assignments to organization and optionally location.
- Default-deny access; least privilege by action and data scope.
- Verify object ownership on every read/write/export path to prevent insecure direct object reference.
- Separate support access from customer access; privileged support access must be time-bound, justified and audited.
- Test cross-tenant isolation explicitly, including background jobs, exports, object storage and cache keys.

## 10. Security, privacy and data residency architecture

Security controls to design and validate in later stages:
- TLS in transit and encryption at rest, including backups and object storage.
- Strong password/session controls, MFA for privileged roles and secure recovery.
- Secrets manager; no secrets in source control, client bundles, logs or support tickets.
- File upload quarantine, malware scanning, strict parser limits and content-type verification.
- Rate limiting, abuse detection, CSRF protection where relevant, secure headers and dependency scanning.
- Append-only security/audit records with restricted access and monitored administrative actions.
- Data classification, minimization, retention/deletion schedules and export controls.
- Incident response, vulnerability management, backup restoration tests and disaster-recovery exercises.
- Redaction of personal/financial data in telemetry and support tooling.

**Ethiopian data-protection gate:** Proclamation No. 1321/2024 must be assessed by qualified Ethiopian counsel for the actual data flows. Architecture must map primary storage, replicas, backups, disaster recovery, logs, analytics, support tools, email, AI services and subprocessors. Do not assume that choosing a cloud region alone resolves compliance. No real personal or financial data may be processed until legal and security gates are passed.

## 11. AI boundary

AI components are not required for deterministic reconciliation. If introduced later:
- AI receives only the minimum approved context.
- AI output is advisory and clearly labelled.
- AI cannot create a confirmed match, alter source records, resolve an exception, approve access or move money autonomously.
- Any proposed action must be validated by deterministic policy services and explicitly authorized by an authenticated user.
- Sensitive data must not be sent to external AI services without documented legal basis, data-processing terms, transfer assessment and owner approval.
- Prompt injection, data leakage, hallucination, model drift and output logging require threat analysis.
- Preserve a non-AI workflow for critical operations.

## 12. Resilience and operational design

- Define service-level objectives only after workload and business criticality are measured.
- Health checks distinguish liveness from readiness and dependency health.
- Background jobs use bounded retries, exponential backoff, dead-letter handling and operator-visible failure states.
- External calls use timeouts, circuit breakers where appropriate and provider-specific rate limits.
- Do not represent stale provider data as current; display source freshness and as-of timestamps.
- Backups require periodic restore tests; backup success alone is not recovery evidence.
- Define incident severity, escalation, customer communications and evidence preservation before pilot.
- Maintain separate development, test, staging and production environments; production data must never be copied into lower environments without an approved masking process.

## 13. Architecture quality attributes and acceptance criteria

Before architecture baseline, reviewers must verify:
- [ ] All 12 systems / 136 feature IDs remain preserved and traceable.
- [ ] First-wedge boundaries match PRD NXP-PRD-001.
- [ ] No unapproved regulated activity is introduced.
- [ ] Trust boundaries and data flows are documented.
- [ ] Tenant isolation strategy is testable.
- [ ] Monetary precision, provenance, idempotency and audit controls are specified.
- [ ] Privacy/data-residency implications cover all data stores and subprocessors.
- [ ] A data-flow inventory maps each data category through primary storage, replicas, backups, logs, analytics, support tools, AI services and subprocessors, including location, access, retention and deletion behavior.
- [ ] Every security control is labelled proposed, implemented-but-unverified, or verified with an evidence reference; design prose alone is never proof of effectiveness.
- [ ] Failure, retry, stale-data and recovery behavior are documented.
- [ ] Technology and hosting decisions include evidence and trade-offs.
- [ ] Architecture review includes experienced backend, security, privacy and Ethiopian legal input.
- [ ] No implementation authorization is inferred.

### 13.1 Data-copy and control-evidence inventory

Before any real-data gate, maintain a data-flow inventory for each data category and each copy or downstream processor. At minimum record: data owner, purpose, classification, lawful-basis decision owner, system/processor, storage and backup location, access roles, transfer path, retention trigger, deletion/hold behavior and evidence reference. Include primary stores, replicas, backups, logs, analytics, support tools, exports, AI services and subprocessors. Unknown locations, periods or legal conclusions remain explicitly TBD pending qualified review.

For every security control, distinguish **proposed/not implemented**, **implemented but not verified**, and **verified**. A verified status requires a dated evidence reference, test scope, result and reviewer; architecture documentation alone cannot establish it.

## 14. Open architecture questions

1. Is the merchant reconciliation wedge still the preferred first product after founder review of Stage 7?
2. Which exact PRD requirements map to which master feature IDs? A traceability mapping is required before implementation.
3. Which hosting and backup locations can satisfy the applicable data-protection requirements?
4. Is a modular monolith sufficient for the first operating scale and team?
5. Which backend/frontend/mobile technologies best match the available team and support horizon?
6. What identity model and MFA/recovery approach are suitable?
7. What retention periods apply to source files, normalized records, audit events and exports?
8. Which provider file formats or authorized APIs, if any, can be used lawfully?
9. What is the expected import volume, file size, concurrent users and reporting latency?
10. Which threat model and independent review scope are required before a pilot?
11. What operational support hours, incident response and recovery objectives are affordable?
12. Which features require a licensed/authorized partner or regulatory approval in each intended market?

## 15. Approval record

| Review | Owner | Status |
|---|---|---|
| Founder / product scope | Project owner | PENDING |
| Backend architecture | Experienced reviewer | PENDING |
| Security architecture | Security reviewer | PENDING |
| Privacy / data residency | Qualified Ethiopian counsel and privacy reviewer | PENDING |
| Provider / regulated boundary | Qualified counsel and relevant providers/authorities | PENDING |

**Current decision:** Architecture overview v0.1 is a draft for review only. The bounded P-11 synthetic allocation engine is separately approved and implemented under D-027. This architecture document does not authorize the distinct merchant-facing synthetic application prototype, real-data processing, persistence, provider integration or production activity.
