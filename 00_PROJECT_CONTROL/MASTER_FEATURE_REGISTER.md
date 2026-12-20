# NEXAPAY Master Feature Register

**Baseline:** Supplied Master Project Blueprint v1.0, 17 December 2026  
**Status:** Full scope retained. The repository now contains application foundations (authentication, organization/staff APIs, ledger/payment foundations, Android connectivity and provider test checkout), but feature-level completion is NOT claimed until each permanent ID is explicitly mapped to its blueprint acceptance criteria, implementation, security controls and passing tests.

| System | Prefix | Feature IDs | Count | Status |
|---|---|---:|---:|---|
| Universal Money | UM | UM-001–UM-008 | 8 | NOT STARTED |
| SmartPay AI | AI | AI-001–AI-014 | 14 | NOT STARTED |
| SafePay & Scam Shield | SP | SP-001–SP-012 | 12 | NOT STARTED |
| Conditional Payments | CP | CP-001–CP-009 | 9 | NOT STARTED |
| Global QR | QR | QR-001–QR-010 | 10 | NOT STARTED |
| FamilyBank | FB | FB-001–FB-011 | 11 | NOT STARTED |
| MerchantOS / NEXAPAY Business | MO | MO-001–MO-022 | 22 | NOT STARTED |
| TapPay | TP | TP-001–TP-007 | 7 | NOT STARTED |
| Smart Savings | SS | SS-001–SS-009 | 9 | NOT STARTED |
| NEXAPAY Global | NG | NG-001–NG-009 | 9 | NOT STARTED |
| Supporting Features | EX | EX-001–EX-012 | 12 | NOT STARTED |
| Financial Autopilot | FA | FA-001–FA-013 | 13 | NOT STARTED |

**Total: 136 feature IDs across 12 systems.**

## Traceability
For every feature, future artifacts must capture its exact ID and source description, user problem/evidence, requirements, legal and partner dependencies, UX journey and failure states, security/privacy controls, acceptance criteria, test evidence, release generation and status.

## Critical boundaries
- Universal Money aggregation does not mean NEXAPAY holds or pools funds.
- AI may interpret, explain and prepare instructions; deterministic services enforce authorization and limits.
- Conditional Payments cannot hold funds without a legally authorized partner or approved structure.
- Global QR must align with applicable national scheme/provider rules.
- Smart Savings goal tracking is distinct from accepting deposits.
- TapPay requires issuer/network/tokenization/terminal ecosystem approval.
- Financial Autopilot is a permission-controlled workflow engine, not an unconstrained agent with access to money.
- International transfers and FX are jurisdiction- and partner-dependent.

The supplied master blueprint remains the detailed description source for every ID. This index does not replace those specifications.

## D-093 implementation tracking rule

Foundation components may support multiple feature IDs, but do not mark a feature complete by inference. Update each ID only when its exact blueprint definition, user journey, dependencies, security/privacy controls, acceptance tests and release evidence are traceable. Current foundations do not reduce the 12-system / 136-ID scope.
