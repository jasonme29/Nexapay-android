# NEXAPAY — Security Control Baseline and Secure Engineering Requirements

**Document ID:** NXP-SEC-002 | **Version:** 0.1 | **Date:** 18 December 2026  
**Status:** DRAFT REQUIREMENTS — NO CONTROLS CLAIMED IMPLEMENTED

## 1. Purpose

Define a minimum control baseline for a future merchant-reconciliation implementation and identify additional controls required by the broader NEXAPAY vision. This is not a certification, audit report or approval to implement.

## 2. Identity, authentication and sessions

- Use a reputable, maintained identity implementation; do not design custom password cryptography.
- Store passwords only as salted, adaptive password hashes using a current approved algorithm and parameters.
- Require MFA for privileged roles and strongly consider it for all users; evaluate phishing-resistant options for administrators.
- Protect enrollment, recovery, factor reset and account-linking flows at least as carefully as sign-in.
- Recovery must not rely solely on easily guessed personal questions or access to the same compromised channel.
- Rate-limit login, recovery, invitation acceptance, MFA verification and sensitive actions; use progressive controls without enabling trivial denial of service.
- Use secure, HttpOnly, SameSite cookies for browser sessions where applicable; protect against CSRF. Avoid long-lived bearer tokens in browser storage.
- Rotate session identifiers after authentication/privilege change; revoke sessions after password reset, account suspension or suspected compromise.
- Define idle and absolute session expiry based on risk; provide user-visible session/device review and logout.
- Never expose passwords, OTPs, recovery codes, access tokens or session secrets in logs, URLs, analytics or support tickets.

## 3. Authorization and tenant isolation

- Deny by default; enforce authorization on the server for every request and object.
- Resolve tenant membership from authenticated server-side identity, never trust a client-provided organization or location ID.
- Enforce organization and location scope consistently in database queries, caches, object storage, background jobs, exports and search.
- Use explicit permission checks for every action; role names alone are not sufficient.
- Separate owner/admin, cashier/operator, accountant and read-only roles according to the approved permission matrix.
- Privileged actions (role changes, bulk exports, deletion, close-out reopening, support access) require step-up or additional approval where proportionate.
- Avoid shared accounts. Provide safe invitation, suspension, revocation and offboarding.
- Test horizontal and vertical privilege escalation, IDOR, cross-tenant cache leakage and background-job tenant confusion.
- Administrative support access must be time-limited, scoped, justified and auditable.

## 4. Data protection and cryptography

- Enforce TLS for all network connections; disable obsolete protocol/cipher configurations.
- Encrypt sensitive databases, object stores, backups and portable exports at rest using managed, modern cryptographic services.
- Separate key management from application data; restrict key administration, log use, define rotation, revocation, recovery and destruction procedures.
- Do not invent or implement bespoke cryptographic algorithms.
- Use secret-management services for credentials; prohibit secrets in source control, images, CI logs and developer workstations.
- Apply field-level protection only where a documented threat and operational need justify it; document searchable-field trade-offs.
- Mask sensitive values in UI, logs, metrics, traces, crash reports and support tools.
- Use synthetic or irreversibly anonymized datasets in development and testing; never copy production data into lower environments by default.
- Review cryptographic and data-location choices with security and Ethiopian privacy counsel.

## 5. API and application security

- Validate request schemas, types, lengths, ranges and state transitions on the server.
- Apply per-user, per-tenant and per-IP rate limits, quotas and concurrency limits; define safe behavior under load.
- Use CSRF protection for cookie-authenticated state changes; use strict CORS allowlists; do not treat CORS as authorization.
- Prevent injection through parameterized database access, context-aware output encoding and safe template use.
- Protect against SSRF, open redirects, path traversal, mass assignment, unsafe deserialization and request smuggling.
- Avoid leaking stack traces, internal identifiers, secrets or personal data in error responses.
- Use idempotency keys for retryable operations such as imports and future payment commands; define key scope, retention and conflict behavior.
- For future webhooks, verify signatures over raw payloads, enforce timestamp/replay windows, store event IDs and process idempotently.
- Use explicit timeouts, bounded retries with jitter, circuit breakers and dead-letter handling; never retry money movement blindly.
- Maintain versioned APIs and safe deprecation rules.

## 6. File import, parsing and export

- Allow only required formats and validate extension, content signature and parser compatibility; MIME headers alone are untrusted.
- Set strict limits for compressed and expanded size, rows, columns, cell length, parsing time and memory.
- Parse in an isolated worker with least privilege and no unnecessary outbound network access.
- Store original uploaded artifact privately; calculate cryptographic digest; record uploader, tenant, timestamp, size and parser/rule version.
- Scan for malware where suitable services are available; quarantine suspicious files and fail closed where safety cannot be established.
- Treat cell contents as data, never executable instructions. Sanitize spreadsheet formula-leading values in generated CSV/XLSX exports.
- Protect against ZIP bombs, malformed archives, parser vulnerabilities, encoding attacks and delimiter confusion.
- Avoid exposing full source rows in application logs or exception messages.
- Make import processing idempotent; detect repeated uploads and preserve conflicts for human review.
- Exports require authorization, tenant scoping, expiry, audit and safe delivery; avoid public permanent URLs.

## 7. Audit, monitoring and alerting

- Record security-relevant events: authentication outcomes, MFA/recovery changes, role grants/revocations, data imports, exports, sensitive reads, exception resolutions, close-out changes, support access and configuration changes.
- Include actor/service identity, tenant, action, target, timestamp, outcome, reason/correlation ID and source context appropriate to privacy.
- Do not log credentials, tokens, OTPs, full account identifiers, unnecessary row-level financial data or unredacted uploaded content.
- Protect audit events from ordinary application-user modification; define tamper detection, retention and access controls.
- Alert on unusual failed logins, impossible/high-risk access patterns, privilege changes, unusual export volume, repeated tenant-boundary failures and administrative access anomalies.
- Establish alert ownership, severity, escalation and false-positive review.
- Synchronize system clocks and preserve reliable timestamps.
- Separate security logs from business analytics and restrict access to both.

## 8. Secure development lifecycle

Before implementation:
- Approve architecture, threat model, data classification and legal data-flow assessment.
- Establish protected branches, mandatory review, least-privilege repository access and release approvals.
- Select supported dependencies and define update/vulnerability response windows.
- Use automated secret, dependency, static and infrastructure configuration scanning as appropriate.
- Produce software bill of materials (SBOM) for releases where feasible.
- Build reproducibly where practical; protect signing keys and CI/CD credentials.
- Separate development, test, staging and production identities and data.
- Require peer review for authentication, authorization, cryptography, imports, exports, reconciliation and any future money-related logic.
- Maintain security test cases, defect severity rules and remediation evidence.
- Do not deploy unreviewed AI-generated code or assume generated code is secure.

## 9. Vulnerability and change management

- Maintain an inventory of applications, dependencies, services, data stores, domains, secrets and owners.
- Triage vulnerabilities by exploitability, exposure, impact and available mitigations; set documented remediation SLAs before launch.
- Provide a controlled security-reporting contact/process before public release.
- Rotate exposed credentials immediately; investigate scope and persistence, not only the initial leak.
- Changes to matching rules, permissions, data flows, providers, cloud regions, AI vendors or retention must trigger impact review.
- Emergency changes require post-change review and evidence.
- Do not conduct intrusive security testing against third-party or production systems without written authorization and a defined scope.

## 10. Future payment and AI controls

Not active for the first wedge:
- A future payment command must have unique intent, authenticated user authorization, transaction preview, amount/currency/recipient validation, limits, idempotency, expiry and authoritative outcome reconciliation.
- A model must not possess direct credentials or unrestricted tools to transfer funds, change limits, add recipients or bypass policy.
- Separate AI interpretation from deterministic policy evaluation and payment execution.
- Treat imported documents, messages and provider metadata as untrusted prompt content; prevent prompt injection from changing tool permissions or exposing other tenants.
- Require explicit confirmation for consequential financial actions and step-up authentication where required.
- Preserve evidence of AI proposal, policy decision, user confirmation and provider outcome without retaining unnecessary prompt content.
- Risk scores are advisory signals, not proof of fraud or safety.

## 11. Control verification matrix

| Control domain | Required evidence before pilot | Current state |
|---|---|---|
| Authentication/MFA/recovery | Design review, configuration evidence, test results | NOT IMPLEMENTED |
| Tenant isolation/authorization | Permission tests, cross-tenant negative tests | NOT IMPLEMENTED |
| Encryption/key management | Architecture, key ownership/rotation and access evidence | NOT SELECTED |
| Import/export safety | Parser threat review, malicious-file tests, formula tests | NOT IMPLEMENTED |
| API security | Abuse/rate-limit/authz tests and review | NOT IMPLEMENTED |
| Audit/monitoring | Event catalog, redaction tests, alert runbook | NOT IMPLEMENTED |
| Secure SDLC | Branch/review/scanning/release controls | NOT ESTABLISHED |
| Backup/restore | Encrypted backup design and successful restore evidence | NOT TESTED |
| Incident response | Named roles, contact tree, tabletop exercise | NOT ESTABLISHED |
| Privacy/data location | Counsel-reviewed data map and contracts | PENDING |
| Independent review | Findings and closure/risk acceptance | NOT DONE |

## 12. Minimum security exit criteria

No real-data pilot until all critical controls have implementation evidence, independent review has been completed, high-severity findings are resolved or formally risk-accepted, restore has been tested, incident roles are named, and qualified counsel has cleared the data flow and applicable obligations. A pilot gate is separate from production approval.
