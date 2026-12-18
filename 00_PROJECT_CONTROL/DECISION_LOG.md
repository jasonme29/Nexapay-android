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

## D-012 boundaries
- Approval is to investigate this segment and problem, not to commit to building the proposed product.
- First-round target: 10–15 qualitative interviews across varied business types and roles.
- Research must capture contradictory evidence and current alternatives.
- No payment initiation, custody, wallet issuance, acquiring, settlement, credential scraping, or autonomous fund movement is authorized by this decision.
- Review the evidence before deciding whether to continue, narrow, or pivot.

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

| D-013 | Founder directs the team to skip merchant interviews and proceed with desk-based business-model and financial-feasibility work. | Owner instruction | APPLIED; primary customer validation waived for now |

## D-013 boundaries
- This changes the immediate work sequence; it does not establish that the merchant problem or demand is validated.
- The cross-provider reconciliation opportunity remains a hypothesis.
- Continue with desk research, provider documentation/outreach preparation, legal issue mapping and business-model analysis.
- No real merchant data, production payment functions, live integrations or implementation are authorized.
- Reopen customer validation if documentary evidence cannot resolve material uncertainty or before significant capital is committed.


| D-014 | Prepare a draft PRD for the proposed merchant reconciliation first-product wedge, while preserving all 12 long-term product systems and keeping implementation unauthorized. | Process milestone | DRAFT PREPARED; founder approval pending |

## D-014 boundaries
- The PRD is a proposal, not an approved product scope or build authorization.
- Customer demand and willingness to pay remain unvalidated because interviews were waived under D-013.
- Only synthetic-data prototyping may be considered after separate explicit founder approval.
- No real financial data, live integrations, money movement or production deployment is authorized.
