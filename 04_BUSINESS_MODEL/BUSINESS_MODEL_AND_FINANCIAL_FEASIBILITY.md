# NEXAPAY — Preliminary Business Model & Financial Feasibility

**Date:** 18 December 2026  
**Status:** WORKING DRAFT — desk research only; not a validated business plan or forecast.

## 1. Scope and evidence limitation
The founder has directed the project to proceed without merchant interviews. This document therefore develops a provisional model using desk research and explicit assumptions. It does not establish customer demand, willingness to pay, market share, provider access, legal clearance or achievable revenue. The cross-provider reconciliation opportunity remains an unvalidated hypothesis.

## 2. Recommended initial model
Test a B2B SaaS model for small businesses that reconcile their own sales records against merchant-authorized transaction and settlement exports from multiple providers. NEXAPAY would provide software and reporting; merchants retain control of their accounts and funds, and payment providers remain responsible for processing and settlement.

Potential revenue streams, in priority order:
1. Monthly or annual subscription, tiered by locations, users and import volume.
2. Multi-branch subscription for centralized close-out and reporting.
3. Transparent onboarding/configuration fee where real setup work is required.
4. Later enterprise/API licensing only after technical, contractual and legal permission is confirmed.

Do not base the first model on custody, float, lending, FX spread, remittance, payment initiation, acquiring or transaction take rates.

## 3. Product boundary to evaluate
- Merchant-managed business and location profile.
- Manual sales entry and controlled CSV/XLSX import.
- Import of merchant-authorized provider exports.
- Matching using amount, date/time, reference and status where available.
- Exception flags: unmatched, possible duplicate, amount mismatch, fee variance, refund/reversal and pending settlement.
- Human review, resolution notes, audit trail and daily close-out export.

Exclude wallets, stored value, payment initiation/routing, acquiring, custody, escrow, payouts, remittance, FX, account login/scraping and autonomous discrepancy resolution. No real financial data in a prototype until legal, privacy and security gates are satisfied.

## 4. Customer and value hypothesis
Target businesses with cash plus at least two digital payment channels and recurring close-out work. Proposed value: reduce manual collation, expose mismatches, preserve review history and provide a consistent daily report without replacing existing provider accounts or POS tools. Do not claim quantified time savings or loss reduction without evidence.

## 5. Pricing architecture — no NEXAPAY prices asserted
| Tier | Intended customer | Possible pricing meter |
|---|---|---|
| Starter | Single-location small merchant | Locations, users, monthly import rows |
| Growth | Higher-volume merchant | Import volume, users, data history |
| Multi-location | Chain or operator | Branches, consolidated reporting, permissions |
| Enterprise | Larger operator/accounting partner | Deployment, support and integration scope |

Do not invent ETB prices for NEXAPAY. Compare against provider dashboards, POS/accounting products, spreadsheets and bookkeeping costs. Price testing or paid usage is needed to establish willingness to pay.

### 5.1 Public competitor price references (19 December 2026)

| Product | Public plan | Published price | Simple monthly equivalent | Evidence / limitation |
|---|---|---:|---:|---|
| Ethiopos | Basic | ETB 13,500/year | ETB 1,125/month | Provider-published page; plan includes one branch/three users and core POS/sales/stock. |
| Ethiopos | Standard | ETB 18,500/year | About ETB 1,542/month | Provider-published page; broader multi-branch/user and purchasing features. |
| Ethiopos | Premium | ETB 33,500/year | About ETB 2,792/month | Provider-published page; higher branch/user limits and advanced reports/exports. |
| Suke | Abol | ETB 399/month | ETB 399/month | Provider-published page; entry shop operations plan. |
| Suke | Tona | ETB 599/month | ETB 599/month | Provider-published page; adds reports/exports and staff features. |
| Suke | Bereka | ETB 960/month | ETB 960/month | Provider-published page; adds broader accounting, branch and payroll features. |
| JijigaPOS | Shop Starter | ETB 1,500/month | ETB 1,500/month | Provider-published page; shop/retail plan. |
| JijigaPOS | Basic | ETB 2,900/month | ETB 2,900/month | Provider-published page; plan scope includes POS/inventory and tax reporting. |
| JijigaPOS | Pro | ETB 7,900/month | ETB 7,900/month | Provider-published page; multi-branch and advanced restaurant/operations features. |

These are dated public display prices, not quotes or independently verified paid rates. Annual-to-monthly equivalents are arithmetic only and do not imply monthly billing. VAT, promotions, discounts, plan limits, regional eligibility and later price changes may affect the actual cost. The products are not functionally equivalent to a hypothetical reconciliation-only service. Sources: SRC-024–SRC-026.

**Pricing decision:** NEXAPAY's price remains TBD. Do not infer willingness to pay or a target price from competitor list prices.

## 6. Cost structure
Fixed/semi-fixed costs: engineering and maintenance, legal advice, security review, accounting/company administration, support, baseline hosting/monitoring/backups and sales. Variable costs: incremental hosting/storage/processing, support time, subscription collection fees, approved third-party services and onboarding.

Keep the first design capital-light. Prefer deterministic matching rules over costly AI calls for core financial reconciliation. Measure cost per active merchant and per imported row. Do not select a cloud region or process real data until Ethiopian data-protection implications have been reviewed.

## 7. Unit economics framework
Let P = average monthly subscription revenue per paying merchant; V = variable monthly service cost per merchant; F = monthly fixed operating cost; N = paying merchants; CAC = fully loaded acquisition cost; c = monthly churn rate.

- Monthly recurring revenue = N × P.
- Gross contribution per merchant = P − V.
- Gross margin = (P − V) / P, when P is positive.
- Operating result before tax/financing = N × (P − V) − F.
- Break-even merchant count = F / (P − V), when P > V.
- CAC payback months = CAC / (P − V), when contribution is positive.
- Simple lifetime-value approximation = (P − V) / c, only after churn is measured and stable.

| Input/output | Conservative | Base | Upside | Evidence needed |
|---|---:|---:|---:|---|
| Paying merchants | TBD | TBD | TBD | Actual pipeline/conversion |
| Monthly price (ETB) | TBD | TBD | TBD | Price test / paid pilot |
| Variable cost per merchant | TBD | TBD | TBD | Hosting and support measurement |
| Monthly fixed cost | TBD | TBD | TBD | Supplier quotes and staffing plan |
| CAC | TBD | TBD | TBD | Actual acquisition spend/conversion |
| Monthly churn | TBD | TBD | TBD | Cohort retention |
| MRR | Formula | Formula | Formula | Paying merchants × price |
| Break-even merchants | Formula | Formula | Formula | Fixed cost / contribution |

Numerical forecasts are intentionally omitted because reliable inputs do not exist yet.

## 8. Go-to-market hypotheses
Potential channels: founder-led outreach to bookkeeping/accounting firms; referrals from POS and IT implementers; merchant associations; and educational content using synthetic examples. These are channels to evaluate, not existing partnerships. Do not imply endorsement by banks, providers or regulators.

## 9. Competitive test
Compare provider-specific histories and settlement reports, POS/accounting tools, spreadsheets, bookkeepers and custom internal reports. The differentiation hypothesis is neutral multi-provider exception management. If existing tools solve this workflow adequately, the opportunity may not justify a standalone product.

## 10. Assumptions and stop signals
| Assumption | Documentary test | Stop/pivot signal |
|---|---|---|
| Usable merchant exports exist | Official docs and written provider clarification | No lawful practical access to usable records |
| Exports contain matching fields | Public documentation/sample files or synthetic schemas | Fields insufficient for reliable matching |
| Competitor gap exists | Hands-on competitor review and current product docs | Existing products already solve it well |
| Subscription economics work | Public price benchmarks, cost quotes, later paid test | Plausible price cannot cover support and infrastructure |
| Software-only model is viable | Written Ethiopian counsel opinion | Required permissions/obligations infeasible for available resources |

Desk research cannot establish willingness to pay. If documentary evidence cannot resolve a material uncertainty, customer validation may need to be reopened before significant capital is committed.

## 11. Legal and data dependencies
Before real merchant data: obtain Ethiopian counsel's written classification of the exact activity and contracts; map data purposes, roles, retention and deletion; assess local-storage and cross-border transfer implications across hosting, backups, logs, analytics, support and subprocessors; verify merchant authority and provider terms; complete threat modelling, access controls, encryption, audit and incident response design. Calling a service software-only does not itself prove exemption.

## 12. Capital strategy
Keep spending low: founder-led research, synthetic-data workflow planning, no large team, office or paid acquisition at this stage. Obtain written legal and hosting quotes before budgeting. Do not borrow or raise significant capital on the basis of this unvalidated concept.

## 13. Decision gates
A. Documentary feasibility: competitor review, provider responses and counsel issue list.  
B. Owner scope approval: approve a narrowly scoped software-only PRD and separately authorize a merchant-facing synthetic-data prototype. D-027's P-11 allocation-engine approval does not satisfy this product-prototype gate.  
C. Real-data readiness: legal opinion, provider permissions, privacy/security controls and contracts.  
D. Commercial validation: paid usage, retention, support cost and measured unit economics.

**Current decision:** No production or merchant-facing PRD implementation. D-027 separately approved the bounded P-11 synthetic allocation engine only; that is not the merchant-facing product prototype described by this business model. A separate explicit founder decision after Gate A is required before implementing that product prototype.

## 14. Founder review
1. Is B2B subscription software an acceptable first commercial model while preserving the wider 12-system vision?
2. Should initial product scope remain merchant reconciliation only until feasibility is clearer?
3. Should written legal and provider feasibility be mandatory before a real-data pilot?

---
Unknown values are intentionally marked TBD. Do not present this as a validated investor forecast.


## P-61 authorization clarification — 19 December 2026

D-027's approved P-11 work is a bounded synthetic allocation-engine component and its tests. It is not the merchant-facing reconciliation product prototype described in this business-model document. This document still does not authorize building the merchant-facing prototype, implementing the PRD, processing real data or connecting to providers. A separate owner scope decision is required for the merchant-facing prototype after documentary feasibility and the PRD review gates are satisfied.


## P-75 price benchmark addendum — 19 December 2026

P-73's public price scan has been incorporated into Section 5. It supplies reference points only for broad POS/business software. No NEXAPAY price, tier, revenue forecast, customer conversion, CAC or churn assumption is approved or inferred. The merchant reconciliation problem remains unvalidated under D-013, and the merchant-facing prototype remains separately unapproved.
