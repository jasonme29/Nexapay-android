# NEXAPAY — Threat Model and Attack-Surface Assessment

**Document ID:** NXP-SEC-001 | **Version:** 0.1 | **Date:** 18 December 2026  
**Status:** DRAFT FOR FOUNDER AND SPECIALIST REVIEW — NOT A SECURITY CERTIFICATION  
**Scope:** Proposed merchant-reconciliation wedge plus security implications for the preserved long-term NEXAPAY vision.

## 1. Purpose and boundaries

This document identifies assets, trust boundaries, plausible adversaries, abuse cases and security design requirements. It is a desk-based threat model, not a penetration test, formal risk acceptance, architecture approval or proof of control effectiveness.

The current proposed first wedge is a merchant-controlled reconciliation workflow using merchant-entered or lawfully supplied files. It does not initiate payments, hold funds, access bank credentials, issue wallets or move money. Threats for future payment, wallet, AI and cross-border features are recorded as future-facing and must be reassessed before those features are designed or activated.

No real personal or financial data, live provider integration, synthetic prototype, production deployment or security testing against live systems is authorized by this document.

## 2. Security objectives

1. Confidentiality: only authorized people and services can access tenant, user, business, transaction and operational data.
2. Integrity: imported records, normalized values, matches, exception decisions, reports and audit events cannot be silently altered.
3. Availability: authorized merchants can access the service within approved recovery objectives; abuse and outages are contained.
4. Accountability: privileged and sensitive actions are attributable, timestamped and reviewable.
5. Tenant isolation: one organization cannot discover or access another organization's records, files, reports or metadata.
6. Privacy: collect the minimum necessary data, explain its purpose, restrict retention and honor lawful data-subject rights.
7. Financial-state correctness: distinguish merchant sales, provider transaction evidence, settlement evidence and any future accounting journal.
8. Safe evolution: no future regulated or money-moving capability is activated without separate legal, partner, security and product gates.

## 3. Assets and security classification

| Asset | Examples | Classification / protection expectation |
|---|---|---|
| Identity and access | User identifiers, password verifiers, MFA factors, sessions, recovery events | Restricted; strong access controls; never log secrets |
| Merchant business data | Organizations, branches, staff roles, sales records | Confidential; tenant isolated |
| Provider source evidence | Uploaded statements, transaction exports, settlement files | Restricted/confidential; minimize fields; encrypted; tightly scoped |
| Reconciliation outputs | Match decisions, exceptions, close-out reports | Confidential; integrity and provenance required |
| Audit and security events | Login, role changes, exports, administrative access | Restricted; tamper resistance; minimized payload |
| Application secrets | Signing keys, API credentials, database credentials | Secret; vault/KMS, rotation and strict access |
| Infrastructure | Cloud accounts, deployment pipeline, backups, DNS | Critical; privileged access and change control |
| Future payment artifacts | Payment instructions, tokens, webhook events, ledger journals | Critical; inactive until separate approval |
| AI context (future) | User prompts, transaction summaries, language inputs | Restricted; purpose-limited; no uncontrolled model disclosure |

Do not collect card security codes, PINs, OTPs, online-banking passwords or unrelated identity data for the reconciliation wedge.

## 4. Trust boundaries and data-flow checkpoints

A future implementation must explicitly document and test each boundary:

- TB-1: User device/browser ↔ public application/API. Assume hostile networks, rooted/compromised devices, browser extensions and session theft are possible.
- TB-2: Public edge/API gateway ↔ application services. Validate identity, authorization, schema, size, rate and request origin; do not trust client-supplied tenant IDs or roles.
- TB-3: Application services ↔ relational database/cache/queue. Use workload identities, least-privilege credentials and network segmentation.
- TB-4: User-uploaded files ↔ import parser/normalization pipeline. Treat every byte and spreadsheet cell as hostile.
- TB-5: Application ↔ object storage/export delivery. Enforce tenant-scoped object authorization, private buckets, short-lived access and export controls.
- TB-6: Operations/support personnel ↔ production data and administrative tooling. Require just-in-time access, MFA, reason, approval and audit.
- TB-7: Application ↔ external provider or partner (future). Authenticate both directions, verify signatures, constrain scopes and protect against replay/duplicate events.
- TB-8: Application ↔ AI/model provider (future). No sensitive data transfer until legal, privacy, security, vendor and data-residency reviews pass.
- TB-9: Primary systems ↔ backups/analytics/logging/DR/subprocessors. Data location, access, retention and deletion behavior must be mapped end-to-end.

Every flow needs a data owner, purpose, classification, authorization rule, retention rule, location and failure behavior.

## 5. Adversaries and abuse cases

| Actor / condition | Motivation or capability | Priority scenarios |
|---|---|---|
| External opportunist | Credential stuffing, scanning, common exploits | Account takeover, API abuse, exposed files |
| Targeted fraudster | Social engineering, impersonation | Fake merchant support, account recovery abuse, malicious imports |
| Malicious or careless tenant user | Legitimate access within one merchant | Unauthorized export, role escalation, falsified reconciliation |
| Malicious insider | Privileged access | Cross-tenant browsing, data theft, audit tampering |
| Compromised supplier | Dependency, build or service compromise | Malicious package, stolen deployment token |
| Compromised device | Malware, shared device, stolen session | Session reuse, local file disclosure |
| Automated attacker | High-volume scripts | Enumeration, scraping, denial of service |
| Data-poisoning source | Malformed or deceptive files/events | Parser exploit, false matching, spreadsheet formula injection |
| Future payment attacker | API/webhook/replay manipulation | Duplicate instruction, forged callback, altered recipient/amount |
| AI manipulation (future) | Prompt injection, adversarial content | Data exfiltration, unsafe tool call, false financial advice |

## 6. STRIDE-oriented threat register

| ID | Threat | Example | Required design response |
|---|---|---|---|
| T-001 Spoofing | Attacker impersonates merchant user | Phishing or credential stuffing | MFA, secure sessions, rate limits, risk-based step-up and recovery controls |
| T-002 Tampering | User alters import or reconciliation evidence | Modify file after upload or alter a match | Immutable original artifact hash, versioned normalized records/rules, append-only resolution history |
| T-003 Repudiation | User denies exporting or resolving an exception | No attributable audit event | Reliable actor/time/action/object audit with protected retention |
| T-004 Information disclosure | IDOR exposes another tenant's records | Guessable record ID in API | Server-side tenant scoping on every query and object access; negative authorization tests |
| T-005 Denial of service | Oversized file or request flood | Parser exhaustion | Limits, quotas, streaming, timeouts, queue isolation, rate controls and circuit breakers |
| T-006 Elevation of privilege | Cashier grants self owner rights | Weak role checks | Server-side permission matrix, deny-by-default, separation of duties and audited role changes |
| T-007 File parser compromise | Crafted CSV/XLSX/PDF exploits parser | Malformed archive or formula payload | Isolated parsing, allowlisted formats, malware scanning where available, resource limits and safe output |
| T-008 Data exfiltration | Support user downloads all merchant data | Broad admin capability | Just-in-time access, approval, scoped support tooling, alerting and export audit |
| T-009 Supply-chain compromise | Dependency or CI token compromised | Malicious package release | Dependency pinning, provenance, secret scanning, protected branches and signed/reproducible release practices |
| T-010 Future webhook forgery/replay | Fake provider status event | Forged callback or replay | Signature verification, timestamp/nonce window, idempotency and reconciliation with authoritative provider state |
| T-011 Future AI prompt injection | Uploaded note instructs model to reveal data | Model follows untrusted content | Treat source text as data, isolate tools, no authority from prompt, minimize context and require human confirmation |
| T-012 Backup compromise | Backup exposed or destroyed | Stolen backup credentials | Separate identity boundary, encryption, immutable/offline copy where lawful, restore drills |

## 7. First-wedge attack surface and required controls

- Authentication: account registration/invitation, sign-in, MFA enrollment/recovery, session refresh/termination.
- Authorization: organization membership, location scope, role assignment, record-level ownership and export permissions.
- Import: upload endpoint, MIME/type detection, file decompression, parser libraries, encoding, delimiter and formula handling.
- Reconciliation: matching rules, manual overrides, ambiguous matches, duplicate submissions and concurrent resolution.
- Reports: generation, download, sharing, email delivery and cached previews.
- Administration: support access, user suspension, permission changes, audit review and tenant configuration.
- Operations: logs, metrics, traces, backups, CI/CD, secrets, dependency updates and cloud control plane.

## 8. Abuse cases and product safeguards

1. A user uploads a file containing another merchant's data: warn about data ownership, minimize accepted columns, restrict access and provide deletion workflow.
2. A malicious file exhausts parser resources: enforce file size, row count, decompressed size, CPU/time and memory ceilings; process asynchronously in isolation.
3. CSV export triggers spreadsheet formula execution: neutralize formula-leading cells on export and document that exports are untrusted data.
4. A cashier changes a completed close-out: preserve original state and append a correction event with actor, reason and timestamp.
5. A user enumerates report IDs: use opaque identifiers as defense-in-depth but rely on server-side authorization, not obscurity.
6. A support operator accesses tenant data: require a ticket/reason, explicit scope, time-limited grant and audit; default to metadata-only support.
7. Repeated imports create duplicates: content fingerprints and idempotent batch handling; never silently merge conflicting records.
8. Ambiguous payment-like records are auto-matched: retain human-review state; do not force a match solely on amount/time.

## 9. Future-system security constraints

These controls are requirements for later design, not current capabilities:
- Payment initiation: explicit transaction preview/confirmation, strong authentication, authorization expiry, limits, idempotency and authoritative status handling.
- Wallet/custody: legal authorization, segregation/safeguarding model, independent ledger review, operational controls and reconciliation.
- SmartPay AI: AI proposes/explains; deterministic policy and authorized services enforce permissions; user confirms any consequential action.
- SafePay: risk signals must disclose uncertainty and cannot guarantee safety or block due process without review/appeal.
- Remittance/FX/investment/credit: jurisdiction, licensing, partner, consumer-protection and security assessment per product and corridor.
- Biometrics/contactless: sensitive-data minimization, device/network certification, spoofing/liveness and fallback review before adoption.

## 10. Prioritization and ownership

Critical before any real-data pilot: tenant isolation, authentication/recovery, server-side authorization, secure import pipeline, encryption/key management, audit integrity, backup access controls, privacy/data-location review and incident response readiness.

High before any pilot: rate limiting, export controls, monitoring/alerting, dependency/CI security, support-access controls, restore exercise and independent application-security review.

Owner roles to assign: product owner, security lead, engineering lead, privacy/legal counsel, operations incident commander and independent reviewer. No individual assignment is assumed.

### 10.1 Threat risk assessment and control-evidence register

The STRIDE threat IDs below are not yet risk-rated. Do not infer likelihood, impact or residual risk from their ordering or from the words “Critical” and “High” in the pilot-gate summary. The accountable owner, ratings and risk acceptance remain TBD until assigned and reviewed.

| Threat ID | Accountable owner role | Inherent likelihood | Inherent impact | Control status | Residual risk | Risk decision |
|---|---|---|---|---|---|---|
| T-001 | TBD | TBD | TBD | Proposed only; not implemented or verified | TBD | Open |
| T-002 | TBD | TBD | TBD | Proposed only; not implemented or verified | TBD | Open |
| T-003 | TBD | TBD | TBD | Proposed only; not implemented or verified | TBD | Open |
| T-004 | TBD | TBD | TBD | Proposed only; not implemented or verified | TBD | Open |
| T-005 | TBD | TBD | TBD | Proposed only; not implemented or verified | TBD | Open |
| T-006 | TBD | TBD | TBD | Proposed only; not implemented or verified | TBD | Open |
| T-007 | TBD | TBD | TBD | Proposed only; not implemented or verified | TBD | Open |
| T-008 | TBD | TBD | TBD | Proposed only; not implemented or verified | TBD | Open |
| T-009 | TBD | TBD | TBD | Proposed only; not implemented or verified | TBD | Open |
| T-010 | TBD | TBD | TBD | Proposed only; not implemented or verified | TBD | Open |
| T-011 | TBD | TBD | TBD | Proposed only; not implemented or verified | TBD | Open |
| T-012 | TBD | TBD | TBD | Proposed only; not implemented or verified | TBD | Open |

Control states must use these meanings: **proposed** = design intent only; **implemented/unverified** = implementation exists but effectiveness has not been evidenced; **verified** = dated test/evidence reference, scope, result and reviewer are recorded. Risk acceptance requires the authorized owner and a documented rationale; no risk is accepted by this draft. Assigning an owner role does not itself establish control effectiveness.

## 11. Review and acceptance

This threat model is accepted only when:
- Data-flow and trust-boundary diagrams are reconciled with the architecture and actual implementation.
- Threats are assigned owners, likelihood, impact, control status and residual risk.
- Abuse cases have testable security requirements.
- Qualified security reviewer challenges assumptions and identifies missing threats.
- All critical findings are resolved or explicitly risk-accepted by the authorized owner.
- Scope changes trigger threat-model updates.

**Current status:** Draft only. No security control has been implemented or independently tested by this document.
