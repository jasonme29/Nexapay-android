# NEXAPAY — The Financial Operating System

NEXAPAY is an Ethiopia-first fintech initiative with a long-term ambition to build a secure, intelligent and interoperable financial experience connecting people, businesses, banks and payment providers.

> **Current phase: P-01 strictly synthetic local prototype authorized; readiness blockers for real-world use remain open.**
> **PRD, service-design, UX/UI, architecture, database/ledger and security artifacts remain drafts.**
> **Only the isolated synthetic engine is authorized. No real-data processing, live integration, public deployment or production activity is authorized.**

## Source of truth
- [Master project blueprint](MASTER_PROJECT_BLUEPRINT.md)
- [Project status](00_PROJECT_CONTROL/PROJECT_STATUS.md)
- [Decision log](00_PROJECT_CONTROL/DECISION_LOG.md)
- [Risk register](00_PROJECT_CONTROL/RISK_REGISTER.md)
- [Open questions](00_PROJECT_CONTROL/OPEN_QUESTIONS.md)
- [Consolidated discovery and feasibility assessment](02_MARKET_RESEARCH/CONSOLIDATED_DISCOVERY_AND_FEASIBILITY_ASSESSMENT.md)
- [PRD v0.1 — merchant reconciliation proposal](05_PRODUCT_REQUIREMENTS/PRD_V0.1_MERCHANT_RECONCILIATION.md)
- [Pre-implementation readiness review](11_READINESS_REVIEW/PRE_IMPLEMENTATION_READINESS_REVIEW.md)

## Stage 6 — Service design
- [User journeys and service flows](06_SERVICE_DESIGN/USER_JOURNEYS_AND_FLOWS.md)
- [Screen inventory and interaction states](06_SERVICE_DESIGN/SCREEN_INVENTORY_AND_STATES.md)
- [Role, permission and exception matrix](06_SERVICE_DESIGN/ROLE_PERMISSION_AND_EXCEPTION_MATRIX.md)

## Stage 7 — UX/UI and design system
- [Design system foundation](07_UX_UI/DESIGN_SYSTEM_FOUNDATION.md)
- [Desktop merchant dashboard wireframe](07_UX_UI/DESKTOP_DASHBOARD_WIREFRAME.md)
- [Core workflow screen specifications](07_UX_UI/CORE_WORKFLOW_SCREEN_SPECIFICATIONS.md)
- [Mobile, responsive and accessibility specification](07_UX_UI/MOBILE_RESPONSIVE_AND_ACCESSIBILITY.md)

## Stage 8 — System architecture
- [Architecture overview](08_SYSTEM_ARCHITECTURE/ARCHITECTURE_OVERVIEW.md)
- [System context, trust boundaries and data flows](08_SYSTEM_ARCHITECTURE/CONTEXT_AND_DATA_FLOW.md)
- [Architecture decision register](08_SYSTEM_ARCHITECTURE/ARCHITECTURE_DECISION_REGISTER.md)

## Stage 9 — Database and financial ledger engineering
- [Logical ERD and data model](09_DATABASE_LEDGER/ERD_AND_DATA_MODEL.md)
- [Data dictionary](09_DATABASE_LEDGER/DATA_DICTIONARY.md)
- [Conceptual financial ledger specification](09_DATABASE_LEDGER/LEDGER_SPECIFICATION.md)
- [Transaction and reconciliation state models](09_DATABASE_LEDGER/TRANSACTION_STATE_MODEL.md)
- [Data retention and privacy framework](09_DATABASE_LEDGER/DATA_RETENTION_AND_PRIVACY.md)
- [Backup, restore and recovery plan](09_DATABASE_LEDGER/BACKUP_AND_RESTORE.md)

## Stage 10 — Security, privacy and operational risk
- [Threat model and attack-surface assessment](10_SECURITY_PRIVACY_RISK/THREAT_MODEL_AND_ATTACK_SURFACE.md)
- [Security control baseline](10_SECURITY_PRIVACY_RISK/SECURITY_CONTROL_BASELINE.md)
- [Privacy impact and data-flow assessment](10_SECURITY_PRIVACY_RISK/PRIVACY_IMPACT_AND_DATA_FLOW.md)
- [Incident response and operational resilience plan](10_SECURITY_PRIVACY_RISK/INCIDENT_RESPONSE_AND_OPERATIONAL_RESILIENCE.md)

## Stage 12 — Strictly synthetic prototype
- [Prototype charter and boundaries](12_SYNTHETIC_PROTOTYPE/PROTOTYPE_CHARTER.md)
- [P-01 synthetic reconciliation engine](12_SYNTHETIC_PROTOTYPE/README.md)
- [P-01 initial test results](12_SYNTHETIC_PROTOTYPE/P01_TEST_RESULTS.md)
- [P-02 expanded test results](12_SYNTHETIC_PROTOTYPE/P02_EXPANDED_TEST_RESULTS.md)

## Stage 10A — Pre-implementation readiness review
- [Cross-stage readiness review and blockers](11_READINESS_REVIEW/PRE_IMPLEMENTATION_READINESS_REVIEW.md)

## Product and governance boundaries
1. Preserve all 12 long-term product systems and 136 feature IDs.
2. Merchant reconciliation is a proposed first wedge, not a replacement for the full NEXAPAY vision.
3. Customer demand and willingness to pay remain unvalidated; interviews were waived for now under D-013.
4. Do not claim provider access, partner agreements, licenses, regulatory approvals or customer validation without evidence.
5. No production payment code before discovery, legal feasibility, requirements, architecture, security and approval gates.
6. Only the bounded P-01 local synthetic prototype is approved under D-023; any expanded scope requires separate approval.
7. Never collect customer passwords, PINs, OTPs or unnecessary sensitive information.

## Next gate
Verify the P-01 synthetic engine and unit tests. Ethiopian legal/privacy review remains mandatory before real-data processing, external pilot, provider integration, regulated activity or public release. The P-01 approval does not authorize a backend service, database, hosting, real-data pilot or production.
