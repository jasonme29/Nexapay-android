# NEXAPAY Risk Register

| ID | Risk | Initial severity | Mitigation / control | Status |
|---|---|---|---|---|
| R-001 | Regulatory model does not permit a planned activity. | CRITICAL | Feature-by-feature activity map; qualified local legal advice; written regulator/partner guidance; do not launch blocked activity. | OPEN |
| R-002 | No usable partner API or commercial access. | HIGH | Provider discovery, written capability confirmation, sandbox/certification plan; design graceful exclusions. | OPEN |
| R-003 | Unauthorized access or disclosure of financial/identity data. | CRITICAL | Privacy-by-design, least privilege, encryption, threat modeling, secure development and independent review. | OPEN |
| R-004 | Incorrect balance, duplicate payment or inconsistent transaction state. | CRITICAL | Authoritative provider status, idempotency, immutable audit history, reconciliation and deterministic state machine. | OPEN |
| R-005 | Fraud, impersonation or mistaken recipient causes customer loss. | HIGH | Recipient verification where supported, risk controls, clear previews, user confirmation and dispute process. | OPEN |
| R-006 | AI misunderstands a financial instruction. | HIGH | Separate language model from payment engine; ambiguity clarification; explicit confirmation; strong authentication. | OPEN |
| R-007 | Customer funds are held or represented without legal authority. | CRITICAL | No custody or deposit-taking absent documented legal authorization and approved partner structure. | OPEN |
| R-008 | Poor local-language AI quality causes financial harm. | HIGH | Native-speaker evaluation, confidence thresholds, confirmation and non-AI fallback. | OPEN |
| R-009 | Provider outage or delayed callback disrupts service. | HIGH | Resilient integration, transparent pending states, reconciliation and operational escalation. | OPEN |
| R-010 | FX/remittance restrictions block international features. | HIGH | Country/corridor-specific legal and partner assessment. | OPEN |
| R-011 | Contactless/NFC unsupported by payment ecosystem. | HIGH | Validate issuer/network/tokenization/terminal requirements before investment. | OPEN |
| R-012 | Funding and operating costs exceed available resources. | HIGH | Costed roadmap, partner strategy, staged financing and go/no-go gates. | OPEN |
| R-013 | Merchant tax/reporting feature is inaccurate or misrepresented. | HIGH | Qualified tax review; never claim certification without evidence. | OPEN |
| R-014 | Cross-tenant authorization defect exposes merchant records or files. | CRITICAL | Server-side tenant scoping on every request, object, cache and job; negative authorization tests; independent review. | OPEN |
| R-015 | Malicious or malformed import file compromises parser or causes resource exhaustion. | HIGH | Isolated parsing, allowlisted formats, strict size/row/resource limits, safe exports and security testing. | OPEN |
| R-016 | Credentials, signing keys or deployment secrets are exposed. | CRITICAL | Managed secret/key storage, least privilege, rotation, secret scanning and incident runbook. | OPEN |
| R-017 | Personal data is stored, backed up or remotely accessed contrary to applicable Ethiopian requirements. | CRITICAL | End-to-end data-location/subprocessor map and qualified legal review before vendor/region selection or real-data use. | OPEN |
| R-018 | Logs, analytics, support tools or AI vendors receive excessive personal/financial data. | HIGH | Data minimization, redaction, vendor review, transfer assessment and restricted access. | OPEN |
| R-019 | Incident response or restore capability is inadequate when compromise occurs. | HIGH | Named incident roles, escalation tree, tested restore, tabletop exercise and corrective-action tracking. | OPEN |
| R-020 | Audit or reconciliation evidence can be silently altered or repudiated. | HIGH | Append-only event history, provenance hashes, versioned rules, protected audit access and integrity checks. | OPEN |
| R-021 | Supply-chain or CI/CD compromise introduces malicious code. | HIGH | Protected branches, peer review, dependency/secret scanning, release controls and build provenance. | OPEN |
| R-022 | Future AI tool access or prompt injection exposes data or initiates unauthorized actions. | CRITICAL (future capability) | No model authority over funds or policy; tool isolation, minimized context, deterministic authorization and explicit user confirmation. | OPEN |

Every risk needs an owner, probability, impact, mitigation, contingency and review date before it can be considered managed. Stage 10 risk ratings are preliminary desk assessments, not quantified residual-risk acceptance.

| R-023 | Allocation relationship evidence is represented by an unverified caller-supplied string; false obligation-to-line relationships may be accepted if a future caller is not trusted. | HIGH before real-data use | Define evidence authority or machine-verifiable evidence binding; preserve explicit caller assertion boundary; negative tests for wrong relationship, namespace and record version. | MITIGATED FOR SYNTHETIC SNAPSHOT BINDING ONLY; OPEN BEFORE REAL-DATA USE — P16-01 |
| R-024 | Allocation decision reason accepts arbitrary free text despite controlled reason-code requirement, risking sensitive or inconsistent history if reused beyond synthetic fixtures. | MEDIUM | Introduce a non-sensitive allowlist/enum; reject arbitrary text; test all allowed and rejected values. | MITIGATED IN SYNTHETIC ENGINE; OPEN FOR FUTURE SCOPE EXPANSION — P16-02 |
| R-025 | Accepted allocation history does not retain the obligation record version used for the decision, weakening historical provenance after source-record changes. | MEDIUM | Bind accepted decisions to source-record and eligibility versions; validate and fingerprint the version references. | MITIGATED IN SYNTHETIC HISTORY; OPEN FOR FUTURE SOURCE TYPES — P16-03 |
| R-026 | Standalone settlement validator can throw on malformed collection or element inputs rather than returning a controlled failure. | MEDIUM | Validate iterable and element types before attribute access; add null, non-iterable and wrong-type tests. | MITIGATED IN STANDALONE SYNTHETIC VALIDATOR — P16-04 |
| R-027 | Active-allocation helper can return plausible results for invalid history when called directly without prior snapshot validation. | LOW | Make helper private with explicit precondition or validate before returning; add invalid-lineage direct-call tests. | MITIGATED IN SYNTHETIC HELPER — P16-05 |
