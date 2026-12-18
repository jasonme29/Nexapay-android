# NEXAPAY — The Financial Operating System

NEXAPAY is an Ethiopia-first fintech initiative with a long-term ambition to build a secure, intelligent and interoperable financial experience connecting people, businesses, banks and payment providers.

> **Current phase: Stage 8 — System architecture (draft v0.1; review pending).**
> **PRD, service-design, UX/UI and architecture artifacts remain drafts.**
> **No implementation, synthetic prototype, real-data processing, live integration or production activity is authorized.**

## Source of truth
- [Master project blueprint](MASTER_PROJECT_BLUEPRINT.md) — controlling scope, feature IDs, constraints, roadmap and AI handoff rules.
- [Project status](00_PROJECT_CONTROL/PROJECT_STATUS.md)
- [Master feature register](00_PROJECT_CONTROL/MASTER_FEATURE_REGISTER.md)
- [Decision log](00_PROJECT_CONTROL/DECISION_LOG.md)
- [Open questions](00_PROJECT_CONTROL/OPEN_QUESTIONS.md)
- [Consolidated discovery and feasibility assessment](02_MARKET_RESEARCH/CONSOLIDATED_DISCOVERY_AND_FEASIBILITY_ASSESSMENT.md)
- [PRD v0.1 — merchant reconciliation proposal](05_PRODUCT_REQUIREMENTS/PRD_V0.1_MERCHANT_RECONCILIATION.md)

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

## Product and governance boundaries
1. Preserve all 12 long-term product systems and 136 feature IDs in the master blueprint.
2. Treat merchant reconciliation as a proposed first wedge, not a replacement for the full NEXAPAY vision.
3. Customer demand and willingness to pay remain unvalidated; interviews were waived for now under D-013.
4. Do not claim provider access, partner agreements, licenses, regulatory approvals or customer validation without evidence.
5. No production payment code before discovery, legal feasibility, requirements, architecture, security and approval gates.
6. Synthetic-data prototype requires separate explicit founder approval.
7. Never collect customer passwords, PINs, OTPs or unnecessary sensitive information.

## Next gate
Founder and specialist review of Stage 8 architecture drafts. Revise and baseline architecture before Stage 9 database and financial-ledger design; implementation remains unauthorized.
