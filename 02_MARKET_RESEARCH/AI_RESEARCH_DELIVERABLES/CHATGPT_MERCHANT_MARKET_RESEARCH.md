# ChatGPT Merchant Market Research — Ethiopia

**Project:** NEXAPAY  
**Research snapshot:** 18 December 2026  
**Status:** Independent desk research prepared by ChatGPT. This is not a Gemini-authored report.  
**Method:** Public-source review only. No merchant interviews, provider outreach, product demos, sandbox tests or API calls were conducted.  
**Important:** This is not customer validation, legal advice, a market-size study or proof of commercial viability.

## 1. Executive summary

### Main conclusion

The Ethiopian merchant technology market is more developed than the initial hypothesis suggests. Merchants can already find mobile-money business apps, payment-provider dashboards, payment gateways, POS products, inventory/accounting systems, fiscal/e-invoicing solutions and merchant settlement/reporting features. Several providers publicly advertise transaction history, settlement visibility, downloadable statements, payment notifications, automated reconciliation or daily close-out functions.

Therefore, NEXAPAY should not assume that a simple daily sales close-out app is a new or unserved category. A generic POS, sales ledger, inventory system or merchant dashboard would enter an existing and increasingly crowded field.

A plausible narrower opportunity remains: **independent cross-provider reconciliation and exception handling** for merchants who use multiple payment channels and whose existing POS/accounting tools do not reliably reconcile expected sales with actual settlement records. This review did not find conclusive evidence of a widely available neutral product that reconciles a merchant's cash book, POS sales, multiple wallets, bank transfers and gateway settlements in one independent workspace. Absence from this desk search is not proof that such a product does not exist.

### What the evidence supports

- NBE's March 2025 announcement says mobile-money accounts exceeded 128.5 million by 31 December 2024 and digital transactions reached ETB 9.7 trillion in FY 2023/24. These are account and transaction-volume indicators, not unique active users or proof that small merchants routinely accept digital payments. Source: https://nbe.gov.et/nbe_news/ethiopia-launches-phase-two-of-national-digital-payments-strategy-building-on-strong-momentum-from-phase-one/
- NBE's draft NDPS 2026–2030 document describes a merchant-acceptance gap: 14,030 POS terminals as of June 2024, with 77% concentrated in Addis Ababa, against an estimated 2 million MSMEs. It also reports low active use of mobile-money accounts. The document is marked DRAFT, so retain that qualification. Source: https://nbe.gov.et/wp-content/uploads/2025/12/NATIONAL_DIGITAL_PAYMENT_STRATEGY_2026-2030_Draft_Document.pdf
- A CEPR research note based on 800 MSMEs in Addis Ababa found weak business use of digital payment technologies and broader technology platforms, despite owners' personal adoption of digital payments. Access to finance was the most critical constraint in its sample. Source: https://cepr.org/publications/rn-9537
- Research ICT Africa's microenterprise report, using 2022 survey data, found cash remained predominant among surveyed microenterprises, with limited use of mobile banking/mobile money and no reported use of QR/POS in the relevant payment question. These are older data, not a current national estimate. Source: https://researchictafrica.net/wp-content/uploads/2024/12/Digital-technology-adoption-Ethiopia-microenterprises_Report_AA_2411.pdf
- A Visa-commissioned 2024 study of 259 Ethiopian business owners/managers reported substantial digital-payment adoption and high satisfaction among surveyed digital-payment users. Its sample and sponsor matter; it is not directly comparable to the CEPR or RIA studies. Source: https://africa.visa.com/content/dam/VCOM/regional/cemea/genericafrica/run-your-business/value-of-acceptance/voa-designed-generic-report-ethiopia.pdf
- Merchant tools already cover parts of the proposed workflow: M-PESA Business offers statements and money-in/money-out filtering; Arif Merchant advertises transaction history and settlement reports; AfroPay advertises merchant dashboards for payments, settlements and reconciliation; POS/accounting products advertise cashier closing, sales reports and expenses.

### Recommendation

**Keep merchant-first discovery, but revise the hypothesis before building.** Investigate independent multi-channel reconciliation and exception handling, not general POS or sales recording.

Prioritize merchants that:
1. accept at least two digital channels plus cash, or use multiple payment providers;
2. manually compare sales records with provider balances or settlements;
3. can describe recent mismatches, delayed settlements, fees, refunds or time-consuming close-out;
4. are not already satisfied by their POS/provider dashboards; and
5. can use a software-only workflow based on merchant-entered or properly authorized exported records.

The planned 10–15 merchant qualitative sample can discover workflows and contradictions, but cannot estimate national demand. Stage 1 remains incomplete until primary research is done.

## 2. Current merchant payment and operations landscape

### 2.1 Payment methods

| Channel | What public evidence indicates | Caveat |
|---|---|---|
| Cash | Still a major method, especially among microenterprises in older survey evidence. | Prevalence varies by sector, location and business size. |
| Bank transfers | Banks and gateways advertise bank-transfer acceptance; national payment infrastructure supports interoperable payments. | A receipt is not the same as a verified settlement record available to a third party. |
| Mobile money | Telebirr, M-PESA and other NBE-listed issuers have merchant-facing services. | Merchant statements and API access vary by provider. |
| QR | NBE publishes an Ethiopian Interoperable Payment QR Code standard; banks/providers advertise QR acceptance. | NEXAPAY should not create a parallel domestic QR rail. |
| POS/card | Banks, payment operators and merchant solutions advertise POS/mPOS/card acceptance. | Coverage and active use are uneven; acquiring terms vary. |
| Payment links/gateways | AddisPay, AfroPay and PayNow advertise online payment acceptance products. | Marketing is not independent proof of licensing, rail coverage, fees or NEXAPAY eligibility. |
| Customer credit/debt records | POS tools advertise customer credit/debt bookkeeping. | Bookkeeping is not necessarily regulated lending. |

Relevant official sources:
- NBE PII/PSO register: https://nbe.gov.et/payment-instrument-issuers-system-operators/
- NBE interoperable QR page: https://nbe.gov.et/eipqrc/

### 2.2 Merchant tools already in the market

The ecosystem includes wallet/provider business apps, gateways and payment infrastructure, POS/retail management, accounting/ERP, fiscal/e-invoicing products and manual notebooks/spreadsheets. These categories overlap, but no single product should be assumed to solve every merchant's workflow.

Research on merchant constraints is mixed:
- NBE's draft strategy identifies limited acceptance infrastructure and affordability/value-proposition barriers.
- CEPR's 2024 study of 800 Addis Ababa MSMEs reports low business technology adoption.
- Research ICT Africa's older microenterprise data show cash dominance in its sample.
- Visa's 2024 study of 259 business owners/managers reports strong adoption and satisfaction among its surveyed SMEs.
- UNESCO's 2025 Ethiopia internet-development summary identifies a gap between mobile broadband coverage and regular internet use, as well as digital-literacy challenges: https://www.unesco.org/en/articles/assessing-internet-development-ethiopia

These findings need not be mutually exclusive. They differ in date, sample, business size, geography and method. A digitally active Addis Ababa SME may have very different needs from a cash-dependent microenterprise in a smaller town.

## 3. Competitor and provider matrix

Confidence refers to public evidence of a described feature, not independent validation of product quality or operational performance.

| Provider/product | Category | Publicly described features | Overlap with NEXAPAY | Evidence and unknowns |
|---|---|---|---|---|
| M-PESA Business Ethiopia | Wallet merchant app | Transaction statements; money-in/money-out filters; multiple business numbers; employee profiles; business-growth visualization. | Already provides transaction review and account-level reporting within M-PESA. | Google Play listing updated 31 May 2026: https://play.google.com/store/apps/details?id=et.safaricom.mpesa.business. API, cross-provider reconciliation, fees and exports unknown. |
| Arif Merchant / ArifPay | Gateway and merchant tools | QR acceptance, searchable/filterable transaction history, downloadable transaction logs, settlement reports, multi-store management. | Direct overlap with transaction review and settlement reporting. | Provider page: https://arifpay.net/MerchantApp. Verify current app, legal scope, rails, fees, exports and APIs. |
| AfroPay | Payment infrastructure / merchant platform | Collections across cards, wallets, bank transfers and QR; payouts; dashboard; invoices, settlements, reporting, team access, automated reconciliation, APIs, webhooks and sandbox. | Strong direct overlap: reconciliation and settlement visibility are explicitly marketed. | Provider claims: https://afropays.co/. Exact legal entity/license, cross-provider scope, fees, API and onboarding unverified. |
| AddisPay | Payment gateway / developer platform | Cards, mobile money and bank transfers; hosted checkout; webhooks; dashboard; sandbox; published order, payment, refund, reversal, status and order-detail endpoints. | Could supply digital payment events, but a gateway is not universal account aggregation. | Docs: https://devportal.addispay.et/ and https://devportal.addispay.et/api-reference. Legal entity/license, fees, production access and settlement details need verification. |
| PayNow | Payment infrastructure / gateway | One API for Telebirr, CBE Birr, banks and cards; webhooks; sandbox; transaction tracking; automated reconciliation and bulk payouts. | Potential integration/provider competitor. | Provider claims: https://www.paynow.et/. Legal entity/NBE status, exact reconciliation scope, fees, rails and uptime unverified. |
| Ethiopos | POS/accounting | Sales, inventory, customers, suppliers, expenses, branches, cash/mobile/bank/card/credit/mixed payments, cashier closing, P&L and exports. Public prices: ETB 13,500/year, 18,500/year and 33,500/year. | Strong substitute for generic sales entry, cashier closing and reporting. | Official site: https://ethiopos.et/. Adoption, import/export formats and settlement matching unverified. |
| Kanz | POS/inventory | Mobile-first sales, inventory, staff, debt tracking, analytics and offline-first operation. | Competes for micro-retail workflow. | https://www.kanz.et/; site uses “Request Early Access.” Pricing, availability, integrations and adoption unknown. |
| Mekfeya Merchant | POS/business accounting | Sales, receipts, cash/Telebirr/manual payment recording, summaries, inventory, expenses and offline use. | Covers manual sales recording and basic reporting. | Google Play: https://play.google.com/store/apps/details?id=com.mekfeya.fintracker. Actual integrations and adoption unknown. |
| Suke | POS/business management | Offline sales, stock, expenses, staff, reports, PDF/Excel exports; advertised pricing from ETB 399/month. | Low-cost substitute for basic shop records. | https://www.suke.et/. Payment verification, multi-provider reconciliation and API unknown. |
| JijigaPOS | POS/retail/restaurant | Cash and Telebirr, inventory, sales analytics, tax reports, offline operation; advertised shop plan from ETB 1,500/month. | Covers POS and daily sales reports. | https://jijigapos.com/. Independent validation and settlement reconciliation unknown. |
| Yegna POS | POS/fiscal invoicing | Cash registers, fiscal printers, e-invoicing and POS systems. | Competes in sales capture and compliance records. | https://www.yegnapos.et/. Verify certifications and integrations. |
| LeHisab | E-invoicing/ERP/accounting | POS billing, e-invoicing, Telebirr/bank payments, inventory, expenses, receivables/payables and 40+ reports. | Broad overlap with merchant bookkeeping and reporting. | https://lehisab.com/. API/reconciliation scope and adoption unknown. |
| MirachPOS | POS/ERP | Retail/restaurant POS, inventory, invoicing, accounting, payroll and payment integration; annual plans advertised at ETB 40,000 and ETB 65,000. | Competes for SMEs needing integrated reports. | https://mirachpos.com/. Exact payment integration and costs need validation. |
| Zoorya | POS/ERP/fiscalization | POS, payment, ERP, fiscalization, inventory, finance, CRM, offline/online mode and reporting. | Potentially addresses much merchant operations management. | https://zoorya.et/. Current commercial terms and reconciliation scope unknown. |
| Oromia Bank merchant services | Bank merchant service | QR and mPOS merchant/agent banking services. | Shows banks bundle merchant acceptance and related services. | https://oromiabank.com/merchant-services/. Reporting, pricing and APIs not established. |

### Competitive interpretation

1. Basic sales recording is not a strong differentiation by itself.
2. Daily reporting and cashier closing are not empty categories: Ethiopos advertises cashier closing; Arif Merchant advertises settlement reports; wallet apps provide transaction statements.
3. Provider-level reconciliation is already marketed by AfroPay and PayNow. Their claims require hands-on validation, but NEXAPAY cannot claim to be the first Ethiopian reconciliation product.
4. The possible gap is independent cross-provider reconciliation across POS, multiple wallets, bank transfers, gateway settlements and cash. This is unvalidated.
5. Public API documentation does not prove that a startup can access production rails or account information.

## 4. What existing tools already solve well

Published features already cover:
- Cash and digital sales recording.
- Product catalogue, stock control and alerts.
- Receipts, invoices and returns.
- Daily/weekly/monthly sales summaries.
- Expenses, profit/loss and basic cash-flow views.
- Staff accounts, roles and multiple business numbers.
- Transaction history and money-in/money-out filtering.
- Merchant settlement reports and transaction exports in some services.
- Payment status webhooks and gateway transaction details in some platforms.
- Offline sales capture and later synchronization in several POS products.
- Fiscal/e-invoicing and tax-related reporting in specialist systems.

NEXAPAY should not rebuild these functions without proving a meaningful unmet need. In every interview, ask the merchant to demonstrate their existing process. If current tools already allow a quick and trusted close-out, the opportunity may not exist.

## 5. Gaps and unmet-need hypotheses

| Hypothesis | Supporting evidence | Evidence against / alternative | Confidence now | How to test |
|---|---|---|---|---|
| Merchants using multiple providers spend time manually reconciling sales and settlements. | Multiple separate wallet, bank, POS and gateway ecosystems exist. | No primary evidence quantifies pain; some gateways claim automated reconciliation. | Low | Observe the last real close-out and time each step. |
| POS sales records do not reliably verify funds received. | POS products list manual payment types and sales reports; provider apps separately show transactions. | Gateways and merchant platforms advertise settlement reports and reconciliation. | Low | Compare a POS close-out with actual provider records. |
| Fees, refunds, reversals, delays and duplicates create material work. | Provider products expose these operational states. | Frequency and cost for target merchants are unknown. | Low | Ask for recent specific incidents and resolution time. |
| Micro-merchants need a simpler tool than full POS/ERP. | Several products market simplified mobile/offline experiences. | These products may already satisfy the need at low prices. | Low | Ask why existing tools are not used or sufficient. |
| Connectivity and digital literacy require offline/local-language workflows. | CEPR, UNESCO and NBE strategy materials identify access and literacy constraints; local products market offline support. | Requirements vary by geography and segment. | Medium for broad constraint; low for exact product requirement | Observe device/connectivity and preferred language during fieldwork. |
| Merchants will pay separately for reconciliation. | Merchants pay for broader POS/business software. | No willingness-to-pay evidence for this narrow product. | Very low | Test after a demonstrated prototype/report; seek paid pilot evidence, not hypothetical interest. |

### Most promising gap to test

A neutral daily close-out and exception workspace that sits above existing tools rather than replacing them.

Potential workflow, only if validated:
- Import POS sales close-out and provider statements through merchant-selected, properly authorized files.
- Record cash counted and cash expenses separately.
- Match transaction references, amounts, dates and statuses.
- Flag unmatched sales, unmatched incoming payments, duplicates, refunds, fees and pending settlements.
- Show explainable results with source and timestamp.
- Export a daily report for owner/accountant.

The first experiment could use manual entry and CSV/Excel imports. It should not initiate payments, hold funds, use banking passwords, scrape apps or claim a transaction is settled without authoritative source evidence.

## 6. Segment comparison and recommendation

| Segment | Potential problem | Considerations | Priority |
|---|---|---|---|
| Micro-merchants | Cash plus one or more wallets; notebook records; limited connectivity; staff/cash accountability. | High price sensitivity and onboarding burden; may not have enough digital channels for reconciliation to matter. | Include, but do not make the whole sample cash-only. |
| Small businesses/SMEs | Multiple channels, employees, branches, refunds, suppliers and accounting workflows. | More transaction complexity and possible ability to pay; may already use POS/accounting tools. | **Primary segment to investigate**, especially those using 2+ digital channels. |
| Larger merchants/chains | High volume, multi-branch settlement, roles, exceptions and ERP integrations. | Higher contract value but longer sales cycle and stronger incumbents. | Secondary; interview 1–2 if accessible. |
| Individuals | Unified account visibility, categorization, budgeting and safer transfers. | Account access, trust and regulation/partner dependence unresolved. | Separate future discovery track. |
| Households | Shared bills and family financial coordination. | Distinct consent, privacy and roles problem. | Not this sprint. |
| Financial institutions/providers | Merchant analytics, exception handling and support efficiency. | Could provide distribution but requires enterprise contracts and access. | Explore later as partner/distribution interviews. |

### Recommended qualitative sample

Continue merchant-first discovery, but include businesses with actual payment-channel complexity:
- 4–5 micro-retail or service businesses;
- 4–5 small businesses accepting at least two digital methods;
- 2–3 cafés/restaurants or other shift-based businesses;
- 1–2 larger or multi-branch merchants if accessible.

Include different sectors and interview the person who actually closes the till. This is a purposive qualitative sample, not a representative survey.

## 7. Implications for a reconciliation-only product

### Do not build
- Another generic POS or inventory application.
- Another wallet or payment gateway.
- A dashboard that merely duplicates a provider's transaction list.
- An account aggregation feature without authorized access.
- A system that asks for passwords, PINs or OTPs.
- A product that automatically moves funds or holds customer money.

### Potential differentiation, if validated
1. Neutral cross-provider reconciliation.
2. Exception-first workflow rather than another chart dashboard.
3. Evidence traceability: source file, reference, timestamp and matching rule.
4. Cash plus digital close-out.
5. Low-friction import before API integrations.
6. Offline-tolerant cash capture, without pretending to access provider balances offline.
7. Clear owner/accountant handoff report.

### Critical financial-state distinction

Keep separate:
- **Sales recorded:** what the POS/cashier says was sold.
- **Payment received/authorized:** what the payment provider reports as a transaction event.
- **Settlement credited:** what the merchant's bank/wallet account actually received.

A successful checkout notification is not automatically proof of final settlement.

Use synthetic data for any early prototype. A safe initial data model could include merchant-entered sales close-out, cash count, merchant-uploaded statements, source provider/file timestamp, transaction reference/amount, source payment status, fees/refunds/reversals, matching result and audited user adjustments. This is a research implication, not implementation authorization.

## 8. Questions for merchant interviews

Use the existing FIELDWORK_PROTOCOL.md and INTERVIEW_NOTES_TEMPLATE.md. Do not lead respondents.

1. Walk me through how you closed yesterday's business, from the last sale to the final daily total.
2. Who records sales and who checks that the money was received?
3. Which payment channels did you actually use in the last seven days?
4. How do you combine cash, wallet, bank transfer, QR, POS/card and credit sales in one daily figure?
5. Tell me about the last time your sales record did not match the money you expected.
6. What did you do, how long did it take and was money lost or delayed?
7. How do you identify fees, refunds, reversals, duplicates and pending settlements?
8. Which reports/statements can you download today? How do you use them?
9. Which POS, accounting, notebook, spreadsheet or provider apps do you already use?
10. What do they do well, and what remains manual?
11. If the current process disappeared tomorrow, what would happen?
12. Have you paid for software or bookkeeping support to solve this? What did you pay and what result did you get?

Ask for a recent example, not “Would you use an app?” Observe the existing process with consent and redacted/synthetic data. Never collect passwords, PINs, OTPs, identity numbers, account numbers or unredacted statements.

## 9. Source register

Sources were accessed on 18 December 2026 unless otherwise stated. Provider pages are self-published product claims unless identified as official regulatory sources or independent research.

| ID | Source / date | Claim used | URL | Limitation |
|---|---|---|---|---|
| MKT-001 | NBE NDPS 2.0 announcement, 28 Mar 2025 | Mobile-money accounts and digital transaction growth; strategy priorities. | https://nbe.gov.et/nbe_news/ethiopia-launches-phase-two-of-national-digital-payments-strategy-building-on-strong-momentum-from-phase-one/ | Accounts are not unique active users. |
| MKT-002 | NBE NDPS 2026–2030 draft | POS count, concentration, estimated MSMEs and usage constraints. | https://nbe.gov.et/wp-content/uploads/2025/12/NATIONAL_DIGITAL_PAYMENT_STRATEGY_2026-2030_Draft_Document.pdf | Official draft, not final regulation or definitive census. |
| MKT-003 | NBE PII/PSO register, live page | Participant categories/statuses. | https://nbe.gov.et/payment-instrument-issuers-system-operators/ | Recheck current status; no API proof. |
| MKT-004 | NBE interoperable QR page | Domestic interoperable QR framework. | https://nbe.gov.et/eipqrc/ | Obtain current technical standard and scheme documentation. |
| MKT-005 | CEPR/PEDL, 31 Oct 2024 | 800 Addis Ababa MSMEs; weak business digital payment/platform adoption; access-to-finance constraint. | https://cepr.org/publications/rn-9537 | Addis Ababa exploratory sample, not national estimate. |
| MKT-006 | Research ICT Africa report, 2024; payment data include 2022 | Cash dominance and limited digital payment use in surveyed microenterprises. | https://researchictafrica.net/wp-content/uploads/2024/12/Digital-technology-adoption-Ethiopia-microenterprises_Report_AA_2411.pdf | Older data; verify methodology before quoting prevalence. |
| MKT-007 | Visa, Value of Acceptance: Ethiopia, 2024 | Survey of 259 owners/managers; adoption and satisfaction among respondents. | https://africa.visa.com/content/dam/VCOM/regional/cemea/genericafrica/run-your-business/value-of-acceptance/voa-designed-generic-report-ethiopia.pdf | Visa-commissioned; sample/sponsorship matter. |
| MKT-008 | UNESCO, 13 Aug 2025; updated 18 Aug 2025 | Connectivity and digital literacy constraints. | https://www.unesco.org/en/articles/assessing-internet-development-ethiopia | Consult full report and original data for precise methodology. |
| MKT-009 | M-PESA Business Google Play listing, updated 31 May 2026 | Statements, money-in/out filters, multiple business numbers, employee profiles. | https://play.google.com/store/apps/details?id=et.safaricom.mpesa.business | Developer-supplied feature description; no API claim. |
| MKT-010 | Arif Merchant official page | QR, transaction history, downloadable logs, settlement reports. | https://arifpay.net/MerchantApp | Provider-published; live test and legal/API checks needed. |
| MKT-011 | AfroPay official site | Merchant dashboard, settlements, reconciliation, APIs and webhooks. | https://afropays.co/ | Provider claims; legal entity/license and features unverified. |
| MKT-012 | AddisPay developer portal | API, hosted checkout, webhooks, sandbox. | https://devportal.addispay.et/ | Does not prove production eligibility or account aggregation. |
| MKT-013 | AddisPay API reference | Published order/payment/refund/reversal/status endpoints. | https://devportal.addispay.et/api-reference | Docs do not prove production access or licensed scope. |
| MKT-014 | PayNow official site | Unified API, webhooks, sandbox, tracking, reconciliation and payouts. | https://www.paynow.et/ | Provider claims; legal entity, fees and scope unverified. |
| MKT-015 | Ethiopos official site | POS, inventory, expenses, mixed payments, cashier closing, reports and prices. | https://ethiopos.et/ | Product/pricing claims; adoption and integrations unverified. |
| MKT-016 | Kanz official site | Offline-first POS, sales, inventory, staff and debt features. | https://www.kanz.et/ | Early-access language; availability/adoption unknown. |
| MKT-017 | Mekfeya Merchant Google Play listing | Sales, expenses, inventory, cash/Telebirr/manual payments, offline claims. | https://play.google.com/store/apps/details?id=com.mekfeya.fintracker | Developer-supplied description. |
| MKT-018 | Suke official site | Offline sales, stock, expenses, reports and prices. | https://www.suke.et/ | Adoption/integration unverified. |
| MKT-019 | JijigaPOS official site | Cash/Telebirr, offline POS, inventory, reporting and prices. | https://jijigapos.com/ | Provider claims; independent validation required. |
| MKT-020 | Yegna POS official site | Fiscal printers, cash registers and e-invoice POS. | https://www.yegnapos.et/ | Verify certifications and integrations. |
| MKT-021 | LeHisab official site | E-invoicing, POS, inventory, accounting and reports. | https://lehisab.com/ | Verify API/reconciliation scope. |
| MKT-022 | MirachPOS official site | POS, accounting, inventory, payment integration and prices. | https://mirachpos.com/ | Verify actual payment scope and costs. |
| MKT-023 | Zoorya official site | POS/ERP, fiscalization, payments and reporting. | https://zoorya.et/ | Verify certifications and functionality. |
| MKT-024 | Oromia Bank merchant services | QR and mPOS merchant services. | https://oromiabank.com/merchant-services/ | Reporting, pricing and API access not established. |

## 10. Unknowns, contradictions and next actions

### Unknowns
1. How many target merchants accept two or more digital payment channels?
2. How many compare POS sales with actual provider settlements each day?
3. How much time does this take, and how often are mismatches material?
4. Which POS/provider apps are commonly used in the selected sectors and locations?
5. Can merchants export CSV/Excel/PDF statements, or only view in-app records?
6. Do provider APIs expose the data needed, and can a third-party software company obtain access?
7. Does advertised automated reconciliation cover multiple providers or only transactions routed through that gateway?
8. What fees, settlement times, refund/reversal processes and support levels apply to small merchants?
9. Are advertised products active and supported outside Addis Ababa?
10. Will merchants pay separately for reconciliation, or expect it bundled with POS/gateway service?

### Contradictions to preserve
- Visa's survey reports strong adoption/satisfaction among its surveyed SMEs; CEPR reports weak business adoption in its Addis Ababa MSME sample; RIA's microenterprise data show cash dominance. Do not average these results or select only the convenient one.
- NBE draft figures show an acceptance-infrastructure gap while providers advertise QR/mPOS. Product availability does not prove broad deployment or active use.
- AfroPay and PayNow advertise reconciliation. Any NEXAPAY gap must be cross-provider/independent, not “reconciliation does not exist.”
- Mobile broadband coverage is not equivalent to affordable, reliable internet use at a merchant's point of sale.

### Next verification actions
1. Complete the planned 10–15 interviews, focusing on recent actual close-out examples.
2. Recruit merchants already using at least two digital channels; include cash-heavy merchants as comparison.
3. Observe existing POS/provider apps and reports with consent; never request credentials or OTPs.
4. Obtain anonymized sample exports from at least three providers and two POS systems, if voluntarily offered.
5. Ask ArifPay, AfroPay, AddisPay and PayNow identical questions about legal entity, NBE category, dashboard, exports, settlement reports, API scope, webhooks, cross-provider reconciliation, fees, sandbox and onboarding.
6. Test products in demos/trials before claiming a feature is absent.
7. Update the competitor matrix with evidence date, document/screenshot, reviewer and confidence.
8. Keep provider outreach/legal classification in the separate Claude workstream.
9. Do not authorize production code until Stage 1 and regulatory gates are reviewed.

## 11. Overall decision

**Recommendation: CONTINUE DISCOVERY — NARROW THE HYPOTHESIS.**

The evidence supports investigating merchant financial close-out, but it does not validate a standalone reconciliation product. Existing tools cover basic POS, reporting, statements, settlement visibility and some automated reconciliation. The potentially differentiated job is reconciling across independent systems and resolving exceptions for merchants using multiple channels.

The decisive evidence must come from real merchant workflows and hands-on comparison of existing tools. If merchants are already well served, pivot rather than build a duplicate. If the pain is recurring and measurable, and a lawful low-risk data-import model is feasible, prepare narrow product requirements only after the discovery and regulatory gates are satisfied.
