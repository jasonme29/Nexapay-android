# NEXAPAY Decision Log

| ID | Decision / position | Classification | Status |
|---|---|---|---|
| D-001 | NEXAPAY is the working product name. | Provisional | OWNER REVIEW REQUIRED |
| D-002 | Initial target market is Ethiopia. | Strategic direction | OWNER REVIEW REQUIRED |
| D-003 | Long-term ambition is international expansion. | Strategic direction | OWNER REVIEW REQUIRED |
| D-004 | Product vision is “The Financial Operating System.” | Draft positioning | OWNER REVIEW REQUIRED |
| D-005 | All 12 systems and 136 feature IDs remain in full product scope. | Scope baseline | BASELINED IN SOURCE |
| D-006 | Begin with discovery and feasibility before implementation. | Process rule | BASELINED |
| D-007 | Initially investigate a partner-led model for regulated functions. | Hypothesis | NOT LEGALLY VALIDATED |
| D-008 | Android-first is the initial platform hypothesis; web merchant/operations tools also matter. | Provisional | OWNER REVIEW REQUIRED |
| D-009 | Native Kotlin/Swift, Next.js, Laravel or NestJS, PostgreSQL and supporting tools are candidates, not final selections. | Provisional | NOT DECIDED |
| D-010 | Use staged modular architecture unless evidence justifies greater complexity. | Architecture principle | PROVISIONAL |
| D-011 | Use the existing Nexapay-android repository as the initial project-control workspace. | Operational setup | APPLIED; rename remains open |
| D-012 | Begin first-round customer discovery with micro-merchants and small businesses, focusing on daily sales close-out and reconciliation pain. | APPROVED DISCOVERY DIRECTION | APPROVED BY OWNER; HYPOTHESIS NOT YET VALIDATED |
| D-013 | Skip merchant interviews for now and proceed with desk-based business-model and feasibility work. | Owner instruction | APPLIED; primary customer validation waived for now |
| D-014 | Prepare a draft PRD for the proposed merchant reconciliation first-product wedge, preserving all 12 long-term systems and keeping implementation unauthorized. | Process milestone | PRD v0.1 DRAFTED |
| D-015 | Founder approves progression using PRD v0.1 as the proposed first-release scope for Stage 6 user journeys and service design. | Owner approval | APPROVED FOR STAGE 6 DESIGN ONLY |
| D-016 | Founder approves progression to Stage 7 UX/UI and design-system drafting based on the Stage 6 service-design direction. | Owner approval | APPROVED FOR DESIGN DOCUMENTATION ONLY |
| D-017 | Proceed to Stage 8 system architecture documentation, retaining options and trade-offs; no implementation or technology selection is authorized. | Owner instruction / process milestone | STAGE 8 DRAFTS PREPARED; REVIEW PENDING |

## D-012 boundaries
- Approval is to investigate this segment and problem, not to commit to building the proposed product.
- First-round target was 10–15 qualitative interviews across varied business types and roles.
- Research must capture contradictory evidence and current alternatives.
- No payment initiation, custody, wallet issuance, acquiring, settlement, credential scraping, or autonomous fund movement is authorized by this decision.

## D-013 boundaries
- This changes the immediate work sequence; it does not establish that the merchant problem or demand is validated.
- The cross-provider reconciliation opportunity remains a hypothesis.
- Continue with desk research, provider documentation/outreach preparation, legal issue mapping and business-model analysis.
- No real merchant data, production payment functions, live integrations or implementation are authorized.
- Reopen customer validation if documentary evidence cannot resolve material uncertainty or before significant capital is committed.

## D-014 boundaries
- The PRD is a proposal, not an implementation authorization.
- Customer demand and willingness to pay remain unvalidated because interviews were waived under D-013.
- Synthetic-data prototyping requires separate explicit founder approval.
- No real financial data, live integrations, money movement or production deployment is authorized.

## D-015 boundaries
- Approval authorizes Stage 6 user-journey and service-design documentation only.
- It does not authorize code, synthetic prototype, real data, provider integration, payment initiation, money movement or production.

## D-016 boundaries
- Approval authorizes Stage 7 design documentation and visual specification only.
- It does not authorize frontend code, a functioning prototype, synthetic-data processing, real financial data, provider integration, payment initiation, money movement or production.
- Palette, typography and layouts remain draft until founder review.
- Preserve the master blueprint's complete 12-system / 136-feature scope.

## D-017 boundaries
- Proceeding to Stage 8 authorizes architecture documentation only.
- It does not authorize framework/cloud/provider selection, implementation, synthetic prototype, real-data processing, provider integration, payment initiation, money movement or production.
- Architecture recommendations remain provisional until founder and specialist review.
- Data residency, cross-border processing and regulatory classifications require qualified Ethiopian legal review.
- Preserve all 12 systems and 136 feature IDs.

## New decision template
- ID / date:
- Question and context:
- Options considered:
- Decision:
- Classification: FACT / ASSUMPTION / HYPOTHESIS / RECOMMENDATION / APPROVED DECISION
- Rationale and evidence:
- Scope, cost, risk and dependency impact:
- Owner approval: YES / NO / PENDING
- Related artifacts:
