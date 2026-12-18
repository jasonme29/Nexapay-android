# NEXAPAY Project Status

**Last updated:** 18 December 2026  
**Current stage:** Stage 9 — Database and financial ledger engineering (logical design v0.1 prepared; founder and specialist review pending)  
**Next gate:** Review logical ERD, data dictionary, ledger boundaries/invariants, state models, retention and recovery controls; obtain database, fintech accounting, security and Ethiopian legal review before schema freeze  
**Implementation authorization:** NOT GRANTED

## Verified baseline

| Area | Status | Note |
|---|---|---|
| Product name | DRAFT | NEXAPAY is a working name; legal/trademark/domain clearance not verified. |
| Initial market | PROPOSED | Ethiopia-first. |
| Full feature scope | BASELINED IN SOURCE | Twelve product systems and 136 feature IDs remain preserved. |
| Customer discovery | INTERVIEWS WAIVED FOR NOW | Demand, prevalence, usability and willingness to pay remain unvalidated. |
| Provider research | INITIAL DESK RESEARCH | No provider contact, partner agreement or API access is confirmed. |
| Legal/regulatory assessment | INITIAL ISSUE-SPOTTING | Qualified Ethiopian legal opinion still required. |
| Business model | DRAFT | Desk-based B2B SaaS hypothesis; not validated or forecast. |
| PRD / first-release scope | DRAFT v0.1 | Proposed merchant reconciliation wedge; not approved for implementation. |
| Service design | DRAFT v0.1 | Review pending. |
| UX/UI | DRAFT v0.1 | Palette/layouts remain provisional. |
| System architecture | DRAFT v0.1 | Options and recommendations remain provisional; specialist review pending. |
| Logical database model | DRAFT v0.1 | ERD and dictionary prepared; not an executable or approved schema. |
| Financial ledger | CONCEPTUAL ONLY | First wedge does not require a customer-money ledger; future ledger activation is legally/accountingly gated. |
| Transaction/reconciliation states | DRAFT v0.1 | Separate import, payment, settlement, reconciliation and ledger states. |
| Retention/privacy | FRAMEWORK DRAFT | No retention periods or legal conclusions approved. |
| Backup/recovery | DESIGN DRAFT | No infrastructure selected, deployed or tested. |
| Implementation | NOT STARTED | No product code, database migrations or functioning prototype. |
| Integrations/testing | NOT STARTED | No live integration or test evidence. |
| Production deployment | NOT STARTED | No production service. |
| Licenses/approvals | NONE CONFIRMED | Must not be represented as obtained. |

## Stage dashboard

| Stage | Name | Status |
|---:|---|---|
| 0 | Project initialization and governance | BASELINE ESTABLISHED; owner review open |
| 1 | Product discovery | DESK RESEARCH ONLY — interviews waived; hypothesis unvalidated |
| 2 | Market and competitor research | INITIAL DESK RESEARCH; primary verification pending |
| 3 | Regulatory/legal/compliance feasibility | INITIAL ISSUE-SPOTTING; validation pending |
| 4 | Business model and financial feasibility | PRELIMINARY DESK-BASED MODEL DRAFTED |
| 5 | Product requirements and scope | PRD v0.1 DRAFTED; implementation not authorized |
| 6 | User journeys and service design | DRAFT v0.1 PREPARED; review pending |
| 7 | UX/UI and design system | DRAFT v0.1 PREPARED; review pending |
| 8 | System architecture | DRAFT v0.1 PREPARED; review pending |
| 9 | Database and financial ledger engineering | LOGICAL DESIGN v0.1 PREPARED; review pending |
| 10 | Security, privacy and operational risk | NOT STARTED |
| 11 | Backend development | NOT STARTED |
| 12 | Android application | NOT STARTED |
| 13 | iOS application | NOT STARTED |
| 14 | Web dashboards and administration | NOT STARTED |
| 15 | External integrations and partner certification | NOT STARTED |
| 16 | Quality assurance and testing | NOT STARTED |
| 17 | Deployment and production operations | NOT STARTED |
| 18 | Pilot, launch and continuous improvement | NOT STARTED |

## Stage 9 deliverables

- [x] Logical ERD and data model.
- [x] Logical data dictionary.
- [x] Conceptual double-entry ledger specification and activation boundary.
- [x] Separate import, reconciliation, payment, settlement and ledger state models.
- [x] Data retention, archival and privacy framework.
- [x] Backup, restore and recovery design.
- [ ] Founder review of model and scope boundaries.
- [ ] Database engineer review of constraints, tenant isolation and schema design.
- [ ] Fintech accounting/ledger specialist review of future ledger invariants.
- [ ] Security and qualified Ethiopian legal/privacy review.
- [ ] Revise and baseline logical design before any physical schema/migration proposal.

## Non-negotiable guardrails

- Stage 9 documents are logical design artifacts, not SQL migrations or implementation authorization.
- The first merchant-reconciliation wedge does not hold or move funds and does not need a customer-money ledger.
- Operational source records, payment states, settlement states, reconciliation matches and accounting journals must not be conflated.
- No floating-point arithmetic for money; exact currency-aware representation is mandatory.
- Posted future journal entries must be immutable and corrected through linked compensating entries.
- No synthetic prototype until separate explicit founder authorization.
- No real merchant/customer financial data, live integrations, money movement or production deployment.
- Preserve all 12 long-term systems and 136 feature IDs.

## Next gate

Founder and specialist review of Stage 9 logical database and ledger documents. After review, revise and baseline the design. Physical SQL schema, migrations, database implementation and ledger activation remain separate decisions and are not authorized.
