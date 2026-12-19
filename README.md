# NEXAPAY — The Financial Operating System

NEXAPAY is an Ethiopia-first fintech initiative with a long-term ambition to build a secure, intelligent and interoperable financial experience connecting people, businesses, banks and payment providers.

> **Current phase: P-76 Stage 1–3 evidence and feasibility gate assessment. P-75 business-model price benchmarks and P-71–P-73 research updates are merged. P-74 README/source-of-truth refresh. P-73 merchant competitor evidence, P-72 public API/pricing evidence, P-71 counsel candidate source refresh and P-69–P-70 Stage 1–3 gate corrections are merged. The bounded offline, in-memory synthetic settlement/allocation prototype remains implemented and verified; the current verified executable suite is 226/226.**
> **This is synthetic unit-test evidence only—not customer validation, independent QA, legal/accounting approval, provider certification, security assurance or production readiness.**
> **D-023 remains controlling: no real data, persistence, provider integration, payment initiation, custody, settlement execution, funds movement, pilot or production.**

## Source of truth
- [Master project blueprint](MASTER_PROJECT_BLUEPRINT.md)
- [Project status](00_PROJECT_CONTROL/PROJECT_STATUS.md)
- [Decision log](00_PROJECT_CONTROL/DECISION_LOG.md)
- [Risk register](00_PROJECT_CONTROL/RISK_REGISTER.md)
- [Open questions](00_PROJECT_CONTROL/OPEN_QUESTIONS.md)
- [Consolidated discovery and feasibility assessment](02_MARKET_RESEARCH/CONSOLIDATED_DISCOVERY_AND_FEASIBILITY_ASSESSMENT.md)
- [PRD v0.1 — merchant reconciliation proposal](05_PRODUCT_REQUIREMENTS/PRD_V0.1_MERCHANT_RECONCILIATION.md)
- [Pre-implementation readiness review](11_READINESS_REVIEW/PRE_IMPLEMENTATION_READINESS_REVIEW.md) — P-57 and P-68 addenda apply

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
5. P-01 through P-05, P-08 and the separately approved P-11 scope authorize only the bounded offline synthetic prototype. P-06 and P-07 are documentation/specification only.
6. No real data, data-import pipeline, persistence, UI, production backend, network, provider integration, payment initiation, custody, settlement execution, funds movement, external pilot or production is authorized.
7. Ethiopian legal/privacy review is deferred, not waived; it remains mandatory before real-data processing, external pilot, provider integration, regulated activity or public release.
8. Never collect customer passwords, PINs, OTPs or unnecessary sensitive information.

## Current gate
P-56 confirmed that the approved P-11 synthetic core had no outstanding coverage finding. P-62–P-67 completed documentation-only PRD/design/architecture/data/security reviews. P-69 corrected the provider tracker; P-70 aligned discovery and outreach instructions with D-013/P-60; P-71 refreshed counsel candidate public sources; P-72 recorded public API/pricing evidence; P-73 refreshed merchant competitor evidence. These are desk-research and documentation outputs, not customer validation, provider access, legal advice or implemented controls. P-76 confirms Stage 1 is an unvalidated hypothesis, Stage 2 is partial desk research, and Stage 3 remains open pending qualified counsel opinion. Merchant interviews remain waived under D-013; provider and counsel outreach require separate founder approval; the merchant-facing prototype remains unapproved. Any expansion beyond D-023 requires a separate scope decision.


## Latest verified prototype milestones
- P-49 constructor runtime hardening: PR #46 merged; exact-head and post-merge CI each passed 224/224.
- P-54 approved P-10 scenario coverage: PR #50 merged; exact-head and post-merge CI each passed 226/226.
- P-56 P-11 approved-scope coverage review: completed; no new finding.
- Current verified executable test baseline: 226/226 on P-54 post-merge commit. Later P-55/P-56 changes were documentation-only.
- See `00_PROJECT_CONTROL/PROJECT_STATUS.md` for the full milestone and evidence record.


## Latest documentation milestones
- P-62 / PR #58: merchant PRD consistency review — merged.
- P-63 / PR #59: PRD priority, terminology and authorization-gate clarifications — merged.
- P-64 / PR #60: Stage 6–8 design consistency review — merged.
- P-65 / PR #61: Stage 6–8 design boundary and currency corrections — merged.
- P-66 / PR #62: Stage 8–10 architecture/data/security consistency review — merged.
- P-67 / PR #63: tenant-consistent data constraints, lifecycle/retention matrix and threat/control evidence register — merged.
- P-68: reconciled this README and the readiness review with the current P-62–P-67 state; documentation only.

- P-69 / PR #65: Stage 1–3 research evidence and tracker QA — merged.
- P-70: aligned discovery/interview and provider/counsel outreach plans with D-013 and P-60; no external contact authorized.

- [P-70 — discovery and outreach gate alignment](02_MARKET_RESEARCH/P70_DISCOVERY_AND_OUTREACH_GATE_ALIGNMENT_REVIEW.md)
- [P-71 — counsel candidate public-source refresh](03_REGULATORY_FEASIBILITY/P71_COUNSEL_CANDIDATE_PUBLIC_SOURCE_REFRESH.md)
- [P-72 — public API and pricing evidence refresh](02_MARKET_RESEARCH/P72_PUBLIC_API_AND_PRICING_EVIDENCE_REFRESH.md)
- [P-73 — merchant competitor evidence refresh](02_MARKET_RESEARCH/P73_MERCHANT_COMPETITOR_EVIDENCE_REFRESH.md)

- [P-76 — Stage 1–3 evidence and feasibility gate assessment](11_READINESS_REVIEW/P76_STAGE1_TO_STAGE3_EVIDENCE_GATE_ASSESSMENT.md)


## Full product scope and governance reconciliation

- **All 12 product systems and 136 feature IDs remain in scope.** NEXAPAY is the complete Financial Operating System vision; merchant reconciliation is only a proposed initial commercial wedge.
- [P-78 — full scope and repository/governance reconciliation](00_PROJECT_CONTROL/P78_FULL_SCOPE_AND_GOVERNANCE_RECONCILIATION.md) records the permanent feature inventory and distinguishes merged code/CI evidence from project authorization and production readiness.


## Founder authorization — D-093

The founder has authorized full NEXAPAY application development across all 12 product systems and 136 feature IDs, including Android, backend/API, web/admin, persistence, financial-domain services, testing and deployment engineering. D-093 supersedes the earlier synthetic-only implementation restriction. Live payment execution, custody, production provider connections, customer financial-data processing and public production release remain subject to applicable legal/regulatory clearance, provider agreements and credentials, certifications and independent assurance. See [D-093](00_PROJECT_CONTROL/DECISION_LOG.md) and [project status](00_PROJECT_CONTROL/PROJECT_STATUS.md).
