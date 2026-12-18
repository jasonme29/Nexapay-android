# NEXAPAY Project Status

**Last updated:** 18 December 2026  
**Current stage:** Stage 10 — Security, privacy and operational risk (design v0.1 prepared; founder and specialist review pending)  
**Next gate:** Review threat model, security control baseline, privacy/data-flow assessment and incident-response plan; obtain independent security review and qualified Ethiopian legal/privacy review before any real-data processing  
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
| Retention/privacy | FRAMEWORK DRAFT | No retention periods or legal conclusions approved. |
| Backup/recovery | DESIGN DRAFT | No infrastructure selected, deployed or tested. |
| Security threat model | DRAFT v0.1 | Desk-based STRIDE-oriented assessment; not independently validated. |
| Security controls | REQUIREMENTS DRAFT | No controls claimed implemented or tested. |
| Privacy impact/data flow | PRELIMINARY SCREENING | Legal basis, roles, locations, transfers and retention remain open. |
| Incident response | PLAN DRAFT | No team, notification process, recovery objective or exercise established. |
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
| 10 | Security, privacy and operational risk | DESIGN v0.1 PREPARED; founder and specialist review pending |
| 11 | Backend development | NOT STARTED |
| 12 | Android application | NOT STARTED |
| 13 | iOS application | NOT STARTED |
| 14 | Web dashboards and administration | NOT STARTED |
| 15 | External integrations and partner certification | NOT STARTED |
| 16 | Quality assurance and testing | NOT STARTED |
| 17 | Deployment and production operations | NOT STARTED |
| 18 | Pilot, launch and continuous improvement | NOT STARTED |

## Stage 10 deliverables

- [x] Threat model and attack-surface assessment, including trust boundaries and STRIDE-oriented threats.
- [x] Security control baseline for identity, authorization, tenant isolation, cryptography, APIs, imports/exports, audit and secure SDLC.
- [x] Preliminary privacy impact and data-flow assessment with Ethiopia-specific legal review questions.
- [x] Incident response and operational resilience plan.
- [ ] Founder review of scope, priorities and residual-risk appetite.
- [ ] Independent security review of threat model and proposed controls.
- [ ] Qualified Ethiopian legal/privacy review of data roles, local storage, transfers, subprocessors and retention.
- [ ] Assign accountable security, privacy, engineering and incident-response owners.
- [ ] Reconcile control requirements against final architecture and record evidence before any pilot gate.

## Non-negotiable guardrails

- Stage 10 documents are requirements and planning artifacts, not implemented security controls, audit evidence or certification.
- No real merchant/customer financial data, live integrations, payment initiation, money movement, synthetic prototype or production deployment is authorized.
- No customer credentials, PINs, OTPs or unnecessary identity data may be collected.
- Tenant isolation, server-side authorization, secure import/export, audit integrity, key management and incident readiness are critical before real-data use.
- Ethiopian data-location and cross-border obligations require counsel review against the complete vendor and data-flow map.
- The first merchant-reconciliation wedge does not hold or move funds and does not require a customer-money ledger.
- Preserve all 12 long-term systems and 136 feature IDs.

## Next gate

Founder and independent specialist review of Stage 10 artifacts, together with unresolved Stage 8 and Stage 9 reviews. Close critical design gaps and obtain legal/privacy advice before considering a synthetic prototype or real-data pilot. Backend, mobile, web implementation and all production activity remain separate decisions and are not authorized.
