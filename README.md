# NEXAPAY — The Financial Operating System

NEXAPAY is an Ethiopia-first fintech initiative with a long-term ambition to build a secure, intelligent and interoperable financial experience connecting people, businesses, banks and payment providers.

> **Current phase: bounded offline synthetic engine (P-01 through P-05) plus P-08 settlement grouping/validation; P-09 source review and corrective patches committed. Post-patch combined tests pending.**
> **The exact fetched-source P-05 suite passed 42/42 locally. This is not CI, independent QA or production assurance.**
> **No real-data processing, provider integration, database, hosting, public deployment, funds movement or production activity is authorized.**

## Source of truth
- [Master project blueprint](MASTER_PROJECT_BLUEPRINT.md)
- [Project status](00_PROJECT_CONTROL/PROJECT_STATUS.md)
- [Decision log](00_PROJECT_CONTROL/DECISION_LOG.md)
- [Risk register](00_PROJECT_CONTROL/RISK_REGISTER.md)
- [Open questions](00_PROJECT_CONTROL/OPEN_QUESTIONS.md)
- [Consolidated discovery and feasibility assessment](02_MARKET_RESEARCH/CONSOLIDATED_DISCOVERY_AND_FEASIBILITY_ASSESSMENT.md)
- [PRD v0.1 — merchant reconciliation proposal](05_PRODUCT_REQUIREMENTS/PRD_V0.1_MERCHANT_RECONCILIATION.md)
- [Pre-implementation readiness review](11_READINESS_REVIEW/PRE_IMPLEMENTATION_READINESS_REVIEW.md)

## Product design artifacts
- [Stage 6 — service design](06_SERVICE_DESIGN/USER_JOURNEYS_AND_FLOWS.md)
- [Stage 7 — UX/UI foundation](07_UX_UI/DESIGN_SYSTEM_FOUNDATION.md)
- [Stage 8 — architecture overview](08_SYSTEM_ARCHITECTURE/ARCHITECTURE_OVERVIEW.md)
- [Stage 9 — logical data model](09_DATABASE_LEDGER/ERD_AND_DATA_MODEL.md)
- [Stage 10 — security and privacy threat model](10_SECURITY_PRIVACY_RISK/THREAT_MODEL_AND_ATTACK_SURFACE.md)
- [Pre-implementation readiness review](11_READINESS_REVIEW/PRE_IMPLEMENTATION_READINESS_REVIEW.md)
- [Ethiopian legal/privacy counsel brief](03_REGULATORY_FEASIBILITY/ETHIOPIAN_LEGAL_AND_PRIVACY_COUNSEL_BRIEF.md)

## Synthetic prototype
- [Prototype charter](12_SYNTHETIC_PROTOTYPE/PROTOTYPE_CHARTER.md)
- [Prototype README and current test instructions](12_SYNTHETIC_PROTOTYPE/README.md)
- [P-05 scenario catalog](12_SYNTHETIC_PROTOTYPE/P05_SCENARIO_CATALOG.md)
- [P-05 exact-source test results](12_SYNTHETIC_PROTOTYPE/P05_TEST_RESULTS.md)
- [P-06 conceptual settlement/event model](12_SYNTHETIC_PROTOTYPE/P06_SETTLEMENT_AND_FINANCIAL_EVENT_MODEL.md)
- [P-07 adversarial test specification](12_SYNTHETIC_PROTOTYPE/P07_ADVERSARIAL_SETTLEMENT_TEST_SPEC.md)
- [P-08 approved implementation specification](12_SYNTHETIC_PROTOTYPE/P08_SYNTHETIC_SETTLEMENT_GROUPING_IMPLEMENTATION_PROPOSAL.md)
- [P-08 implementation and historical test results](12_SYNTHETIC_PROTOTYPE/P08_TEST_RESULTS.md)
- [P-09 adversarial engineering review](12_SYNTHETIC_PROTOTYPE/P09_ADVERSARIAL_ENGINEERING_REVIEW.md)

## Product and governance boundaries
1. Preserve all 12 long-term product systems and 136 feature IDs in the master blueprint.
2. Merchant reconciliation is a proposed first wedge, not a replacement for the full NEXAPAY vision.
3. Customer demand and willingness to pay remain unvalidated; merchant interviews were waived for now under D-013.
4. Do not claim provider access, partner agreements, licenses, regulatory approvals or customer validation without evidence.
5. P-01 through P-05 authorize the bounded offline synthetic engine. P-06 and P-07 are documentation/specification only. D-024 authorizes P-08 only for offline synthetic in-memory settlement batch/line grouping and validation.
6. No real data, imports, persistence, UI, backend, network, provider integration, payment initiation, funds movement, external pilot or production is authorized.
7. Ethiopian legal/privacy review is deferred, not waived; it remains mandatory before real-data processing, external pilot, provider integration, regulated activity or public release.
8. Never collect customer passwords, PINs, OTPs or unnecessary sensitive information.

## Next gate
Execute the current combined 77-test prototype suite from one exact fetched `main` snapshot and record the outcome. Any expansion beyond the D-024 synthetic-only scope requires a new proposal and separate approval.
