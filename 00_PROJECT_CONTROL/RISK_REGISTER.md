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

Every risk needs an owner, probability, impact, mitigation, contingency and review date before it can be considered managed.