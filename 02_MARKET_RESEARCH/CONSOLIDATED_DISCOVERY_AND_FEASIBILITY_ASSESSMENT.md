# NEXAPAY — Consolidated Discovery and Feasibility Assessment

**Assessment date:** 18 December 2026  
**Stage:** Stage 1 — Product Discovery / market and regulatory feasibility  
**Purpose:** Reconcile the available merchant-market research, regulatory/provider research, existing project decisions and a focused verification of primary legal sources.  
**Status:** Working assessment for founder review. NOT customer validation, legal advice, regulator guidance, provider approval or authorization to launch.

---

## 1. Executive decision

### Recommended direction

**Continue merchant-first discovery, but narrow the problem hypothesis to independent, cross-provider reconciliation and exception handling for small businesses that use multiple digital payment channels. Do not build a generic POS, wallet, gateway or payment app as the first product.**

This is the strongest hypothesis currently supported by the combined desk research, but it remains unvalidated. Under D-013, merchant interviews are waived for now; no interviews or workflow observations have been conducted. Competitor products have not been tested, providers have not been contacted and no API access is confirmed.

The practical sequence is:

1. Continue desk-based evidence reconciliation only; the D-013 interview waiver remains active.
2. Keep the proposed 10–15 merchant sample and interview guide dormant; do not recruit or interview unless the founder separately lifts the waiver.
3. Keep provider diligence materials prepared but do not contact providers, request APIs/sandboxes or exchange data without a separate explicit founder decision.
4. Prepare the counsel engagement package; no counsel outreach or engagement occurs without separate founder approval.
5. Maintain the current NO-GO for a merchant-facing application prototype, real-data processing, provider integration, pilot and production.
6. Reassess only when new attributable evidence or a separate founder decision changes a gate.

### Current go/no-go

| Workstream | Current position | Decision |
|---|---|---|
| Merchant problem | Plausible but unvalidated; interviews waived under D-013. | GO — desk research only |
| Generic POS / sales ledger | Crowded and weakly differentiated. | NO-GO as initial product |
| Cross-provider reconciliation | Potential gap; no direct customer evidence yet. | TEST — do not assume demand |
| Merchant-facing synthetic application prototype | Distinct from completed P-11 engine; not authorized. | NO-GO pending separate explicit founder scope decision |
| Real merchant financial data | Privacy and legal design unresolved. | NO-GO |
| Provider APIs / live payments | No NEXAPAY contract, credentials or confirmed access. | NO-GO |
| Wallet, custody, acquiring, payouts, escrow, remittance/FX | Separate regulated business models. | NO-GO pending legal/partner clearance |

---

## 2. Evidence base and provenance correction

The repository currently contains two substantial research documents:
- The merchant-market report stored under `GEMINI_MERCHANT_MARKET_RESEARCH.md`.
- The regulatory/provider report stored under `CHATGPT_REGULATORY_AND_PROVIDER_FEASIBILITY.md`.

**Important provenance correction:** The merchant-market report's own header says it was prepared by ChatGPT in place of the Gemini assignment. It is therefore not a Gemini-authored report. Its filename was misleading. A correctly named ChatGPT copy is being added, and the old file should be treated as a legacy alias, not independent corroboration.

Likewise, the regulatory report is ChatGPT's independent desk research, not Claude's work. Claude's report has not been received.

This means we do **not** have two independent AI agents corroborating one another. We have two research workstreams prepared by ChatGPT, plus existing project notes. The reports should not be counted as independent sources.

### Evidence classes

| Class | Examples | What it can support |
|---|---|---|
| Primary legal/regulatory source | NBE directives/register; Federal Negarit Gazette; EthSwitch System Rules | What the document/register actually says, subject to currentness and interpretation |
| Provider statement | Provider website, API docs, app listing | What a provider publicly claims or documents; not independent proof of availability or contract eligibility |
| Secondary research | CEPR, Research ICT Africa, Visa-commissioned study, UNESCO, World Bank | Context within each study's sample, date and method |
| Desk-research inference | Potential cross-provider gap; likely partner route | Hypotheses to test, not established facts |
| Primary customer evidence | Merchant interview, workflow observation, artifact review | Actual local workflow and pain for that participant; not national prevalence |

---

## 3. What the market research says

### 3.1 The broad POS idea is not differentiated

The merchant landscape already includes:
- Wallet and merchant apps with transaction histories, statements and money-in/money-out views.
- Gateway and merchant platforms advertising settlement reports, dashboards, refunds, webhooks and reconciliation.
- POS products offering sales, inventory, expenses, cashier closing, reports and exports.
- Accounting, ERP and fiscal/e-invoicing systems.
- Manual notebooks, spreadsheets and provider-specific dashboards.

The merchant-market report specifically identifies Ethiopos, Arif Merchant, M-PESA Business, AfroPay, AddisPay, PayNow, Suke, Kanz, Mekfeya Merchant, JijigaPOS, Yegna POS, LeHisab, MirachPOS and Zoorya as products or providers to investigate. These are desk-research leads; features, current availability, pricing, adoption and quality must be tested.

**P-73 public-source update:** Arif Merchant advertises downloadable transaction logs and settlement reports; M-PESA Business advertises transaction statements and money-in/money-out views; Ethiopos, Suke, JijigaPOS and Yegna POS advertise POS, multi-method payments, reports, cash-up or business-management workflows. Public feature/pricing claims are recorded in SRC-022–SRC-027; none has been independently tested.

**Conclusion:** NEXAPAY should not build another generic POS or claim that merchant sales reporting, payment-method totals or provider-specific statements are an empty category.

### 3.2 A narrower opportunity may exist

The candidate problem is not simply “record sales.” It is:

> A business accepts payments through multiple independent channels, but its owner or cashier cannot easily verify that the sales recorded in the POS/notebook match the money actually received and settled across providers.

Potential friction points to investigate:
- One daily total must be checked against multiple wallet/bank/gateway statements.
- Staff record a payment as received before settlement is confirmed.
- Fees, refunds, reversals, duplicate entries or delayed settlements create differences.
- Owner cannot tell which discrepancy is a real missing payment versus a timing or reference mismatch.
- Existing POS and provider dashboards do not produce one trustworthy cross-provider close-out.

This remains a hypothesis. Arif Merchant and M-PESA Business publicly advertise transaction histories/statements and settlement or money-in/out reporting within their respective ecosystems. Local POS/business tools also advertise payment-method reports and end-of-day cash-up. NEXAPAY's only plausible differentiation would need to be neutral, merchant-controlled, transaction-level reconciliation across at least two independent provider systems, including explainable fees/refunds/reversals/settlement evidence and exception resolution—not merely another dashboard. No evidence currently proves that gap is unsolved.

### 3.3 Segment choice

Keep the approved merchant-first direction, but prioritize businesses with real payment complexity rather than only cash-based micro-merchants.

Suggested qualitative sample:
- 4–5 micro businesses, including some that accept multiple digital methods;
- 4–5 small businesses accepting at least two digital channels;
- 2–3 cafes/restaurants or shift-based businesses;
- 1–2 multi-branch or larger merchants if accessible.

If D-013 is separately lifted, interview the person who actually closes the till, not only the owner. A sample of 10–15 would support workflow discovery and contradiction-finding only; it cannot estimate national demand.

---

## 4. Market evidence: do not overstate what the studies prove

The merchant-market report summarizes several studies with materially different samples and dates:
- CEPR research on 800 Addis Ababa MSMEs.
- Research ICT Africa microenterprise survey data from 2022.
- A Visa-commissioned 2024 study of 259 Ethiopian business owners/managers.
- NBE's draft NDPS 2026–2030 materials.
- UNESCO internet-development context.

These sources do not measure the same population or question. A finding about digital payment adoption among surveyed SMEs cannot be generalized to every microenterprise; cash dominance in an older microenterprise sample does not prove that Addis Ababa SMEs have no digital reconciliation problem.

**Assessment:** Keep all contradictory findings visible. Do not cite one survey as a definitive national adoption rate. Verify exact sample, geography, field dates, question wording, sponsor and limitations before using statistics in a pitch or business plan.

---

## 5. Regulatory synthesis — activity matters, not product labels

The legal research supports a cautious distinction:

### Lower-risk candidate for legal review
- Merchant enters its own cash and digital sales records.
- Merchant uploads a report it is authorized to share.
- NEXAPAY compares the merchant's sales ledger with the uploaded data.
- NEXAPAY flags differences and produces reports.
- NEXAPAY does not initiate, route, receive, hold, pool, settle, refund or pay out funds.
- NEXAPAY does not log into bank/wallet accounts or scrape apps.

This is a candidate software model, **not a confirmed exemption**. Ethiopian counsel must classify the exact workflow, contracts and data flows.

### Higher-risk activities to keep outside the first release
- Direct account aggregation and balance access.
- Payment instruction transmission or initiation.
- Payment acceptance, gateway routing and acquiring.
- Wallet issuance or stored value.
- Custody, escrow, conditional payments and settlement.
- Payouts, remittance and FX.
- Autonomous payment execution.

These activities require separate legal classification, licensed-partner analysis and written approvals where applicable. A provider's license does not automatically authorize NEXAPAY.

### PII capital threshold

The ETB 100 million minimum capital cited in ONPS/10/2025 is a PII-regime requirement, not a universal capital requirement for every software startup. The actual legal role must be determined from what NEXAPAY does, not from the words “technology company” or “software-only.”

### Important framework gap

ONPS/10/2025 is an amendment to the PII framework; it is not the entire payment-system rulebook. The PSO regime, including ONPS/02/2020 and relevant amendments, also needs to be reviewed in its current consolidated form. The project must not rely on a single directive excerpt as a full legal analysis.

---

## 6. Data protection — confirmed text and necessary caution

The Personal Data Protection Proclamation No. 1321/2024 is listed as in force by the Ministry of Justice. The official Federal Negarit Gazette text includes:

- Article 21: safeguards prior to cross-border transfer; the Authority may require evidence of effective safeguards/compelling legitimate interests and may prohibit, suspend or condition transfers.
- Article 22(1): a controller or processor must ensure locally collected or obtained personal data is stored on a server or data centre located in Ethiopia.
- Article 22(2): the Authority is to prescribe categories of critical personal data that must only be processed on servers/data centres in Ethiopia.
- Article 22(3): cross-border transfer of sensitive personal data requires prior approval of the Authority.

**Important nuance:** Do not describe Article 22 as a blanket rule that all personal data may never leave Ethiopia. Article 22(1) establishes a local-storage requirement for locally collected/obtained personal data; Article 21 addresses cross-border safeguards; Article 22(3) specifically requires prior approval for cross-border transfer of sensitive personal data. The interaction of these provisions, exceptions, implementation and cloud/subprocessor scenarios requires Ethiopian legal advice.

**Another important nuance:** Transaction records identifying an individual are personal data. However, do not automatically label every financial transaction record “sensitive personal data” unless it falls within the statutory sensitive categories or the Authority has designated it. The proclamation's definition of sensitive personal data includes specified categories such as ethnic origin, genetic/biometric data, health, political opinions, professional association membership, religious beliefs, criminal matters and communications data, plus categories the Authority may designate. Financial/economic identity information can be personal data without automatically being sensitive under that list.

**Architecture consequence:** Before processing real records, map every system that stores, backs up, views, analyzes or transmits personal data: primary cloud region, disaster recovery, logs, analytics, customer support, email, AI APIs and subprocessors. Obtain a written Article 21/22 assessment. Until then, use synthetic data.

---

## 7. Provider and infrastructure synthesis

### 7.1 What the NBE register can establish

NBE's public register lists legal entity names, categories, license numbers/dates and statuses for PIIs and PSOs. It currently identifies EthSwitch as the National Switch Operator and lists various payment gateway/POS operators and wallet issuers.

The register must be rechecked immediately before any partnership decision. A register entry does not prove:
- that a provider offers the API NEXAPAY needs;
- that a merchant can authorize third-party access;
- that the provider accepts startups as technology vendors;
- that a sandbox is available;
- that NEXAPAY has production permission;
- that all marketed features are within the provider's approved scope.

### 7.2 Provider shortlist for future diligence — no outreach authorized

The following shortlist and the “why contact” descriptions are preparation only. No provider may be contacted, and no API/sandbox request or data exchange may be made, without a separate explicit founder decision.

| Priority | Provider / ecosystem | Potential diligence relevance if authorized | Main unresolved questions |
|---|---|---|---|
| 1 | AddisPay | Public developer portal and gateway documentation. | Read-only transaction/settlement data? Merchant export? Third-party vendor access? Pricing and production approval? |
| 2 | ArifPay | NBE-listed commercialized POS/gateway operator; merchant app advertises transaction and settlement views. | Export/API fields, fees, merchant authorization, reconciliation data, partner terms? |
| 3 | Chapa | NBE-listed commercialized gateway operator. | Merchant reports, settlement records, API access and vendor onboarding? |
| 4 | Telebirr Business | Important wallet merchant ecosystem. | Merchant statement/export and third-party read-only access? |
| 5 | M-PESA Business | Merchant app advertises transaction statements and business views. | Export formats, merchant consent and integration access? |
| 6 | AfroPay | Public docs advertise APIs/webhooks and merchant capabilities. | NBE register lists the entity as Pilot Phase in the reviewed register; confirm current permitted scope and commercial availability before relying on claims. |
| 7 | EthSwitch | Clarify system-level data and access model. | Can a software vendor receive merchant-authorized read-only data through a licensed participant? |

### 7.3 EthSwitch

Do not interpret “open access APIs” in a World Bank system profile as unrestricted API access for any startup. EthSwitch System Rules describe eligible participants, application/assessment and participant arrangements. The working assumption should be that NEXAPAY requires an eligible licensed participant/partner route unless EthSwitch and counsel confirm otherwise in writing.

### 7.4 API distinction

A payment gateway API for creating a payment is not the same thing as a read-only reconciliation feed. For this product, ask specifically for:
- merchant transaction history;
- gross amount, fees, net settlement;
- transaction and settlement references;
- timestamp, status, reversal/refund/dispute states;
- downloadable merchant statement/export;
- read-only scoped credentials;
- webhook event types and replay/retention rules;
- merchant consent and third-party vendor contract.

Do not request or integrate payment-creation endpoints for the reconciliation MVP.

---

## 8. Reconciled product hypothesis and MVP boundary

### Hypothesis to test

“Small businesses in Ethiopia that accept at least two digital payment channels plus cash experience recurring, costly manual work reconciling recorded sales with provider transaction and settlement records, and existing tools do not solve the cross-provider workflow well enough.”

### MVP concept only if evidence supports it

A merchant-controlled daily close-out workspace:
1. Record expected sales by channel.
2. Enter cash counted and cash expenses.
3. Import merchant-authorized CSV/Excel/PDF reports.
4. Match by amount, timestamp, reference and status.
5. Display unmatched, duplicate, fee, refund, reversal and pending-settlement exceptions.
6. Show source evidence and a clear confidence/status for each match.
7. Produce daily close-out report and export.

### Explicit exclusions
- No wallet or balance held by NEXAPAY.
- No payment initiation or execution.
- No payment acceptance/acquiring or QR issuance.
- No direct bank/wallet login or scraping.
- No collection of credentials, PINs, OTPs or unnecessary payer identity data.
- No escrow, conditional payment, payout, remittance or FX.
- No automatic tax filing or claim of tax certification.
- No use of real financial data until counsel/privacy gates are closed.

---

## 9. Dormant primary discovery plan — D-013 waiver active

**Current disposition:** The founder has waived merchant interviews for now under D-013. This section preserves preparation material only. Do not recruit, schedule, contact or interview merchants until the founder separately lifts the waiver. Demand and willingness to pay remain unvalidated.


### 9.1 Future interview objective (inactive unless D-013 is lifted)

Establish whether the workflow exists, how often it happens, how it is currently solved, what the consequences are, and whether the merchant would change/pay for a better solution.

### 9.2 Core interview sequence (prepared for future use only)

1. “Walk me through how you closed your last completed business day.”
2. “Which payment methods did customers use that day?”
3. “Where did you record each sale?”
4. “How did you confirm the money actually arrived?”
5. “Show me how you compare your sales records with your wallet, bank, POS or gateway records.” (Only observe safely; do not photograph or retain sensitive records.)
6. “Tell me about the most recent mismatch, delay, refund or fee you had to investigate.”
7. “How long did resolving it take, and who did the work?”
8. “What happens if the numbers do not match?”
9. “Which apps, POS tools, spreadsheets or notebooks do you already use?”
10. “What do those tools do well? What do they fail to do?”
11. “Have you tried another solution? Why did you stop or continue?”
12. “What would make you trust a tool that summarizes these records?”
13. “Would this be used by the cashier, owner, accountant or someone else?”
14. “What would need to be true before you paid for it?”

Avoid leading questions such as “Would you use our app?” Ask about past behavior and real examples before discussing a prototype.

### 9.3 Evidence to record if interviews are later authorized

For each interview:
- anonymized merchant ID, sector, size band and role interviewed;
- payment channels actually used;
- existing tools and records;
- exact steps in last close-out;
- time spent and people involved;
- recent concrete mismatch/exception examples;
- frequency and financial/operational consequence;
- current workaround;
- why current tools are insufficient or sufficient;
- trust, connectivity, language and device constraints;
- evidence strength and contradictory observations.

Do not collect credentials, PINs, OTPs, Fayda/national ID, full account numbers, full payer phone numbers or unredacted statements. If a merchant voluntarily shows a screen, observe without retaining personal details.

### 9.4 Decision thresholds if interviews are later authorized

Only after a separate founder decision lifts D-013 and 10–15 interviews are actually completed, do not use a simple majority alone. Assess:
- How many participants actually use 2+ digital channels?
- How many reconcile across more than one provider?
- How many describe a recent, specific mismatch or manual reconciliation burden?
- How frequent is the problem?
- What is the time/cost/error impact?
- Do existing tools already solve it?
- Is the pain concentrated in one sector or business size?
- Can a non-custodial, merchant-authorized data workflow solve it?
- Is there a realistic buyer and budget?

If the problem is rare, low-cost, already solved or impossible to access data for, pivot rather than force the idea.

---

## 10. Questions and verification workstreams

### Legal counsel — required before real-data pilot
1. Does manual-entry and merchant-upload reconciliation require any NBE license, registration, approval or notification?
2. What changes if the file contains third-party payer information?
3. Does read-only account aggregation require a regulated role or provider authorization?
4. What is the current consolidated PSO/PII framework, including amendments and circulars after ONPS/10/2025?
5. What is the exact application of Articles 21 and 22 of Proclamation 1321/2024 to hosting, backup, support access, analytics and AI subprocessors?
6. Which records count as sensitive personal data, and what Authority approval/registration or DPO/DPIA requirements apply?
7. Which AML/CFT, outsourcing, cybersecurity, consumer-protection and breach duties attach to each proposed model?
8. What contract and disclosures are required for a software vendor working with a licensed PSO/PII?

### Providers and EthSwitch — prepared questions only; outreach not authorized
1. Do you provide read-only merchant transaction and settlement data?
2. Can a merchant authorize an independent software vendor to receive it?
3. Is access by CSV export, API, webhook or scheduled report?
4. Which fields, status codes, fees, reversals, refunds and settlement references are available?
5. Is the access permitted for a reconciliation-only product?
6. What legal entity and NBE license/status cover the service?
7. What approvals, contracts, onboarding, security audit and certification are required?
8. What are pricing, limits, support and service-level commitments?
9. Where is data stored and which subprocessors access it?
10. Can you provide a redacted sample export and standard contract for counsel review?

---

## 11. Updated risk view

| Risk | Current assessment | Required control / gate |
|---|---|---|
| Market need is not real or not costly | HIGH | Merchant workflow interviews and observed close-out, only if D-013 is separately lifted |
| Existing tools already solve it | HIGH | Competitor demos and merchant comparison |
| No read-only provider data access | HIGH | Written provider responses; manual export fallback |
| Software role classified as regulated | CRITICAL | Written Ethiopian counsel memo before launch |
| Personal-data localization/transfer non-compliance | CRITICAL | Data-flow map and Article 21/22 counsel assessment |
| Incorrect matching creates false reconciliation result | HIGH | Source traceability, explainable match rules, user review |
| Merchants will not pay | HIGH | Paid pilot evidence or price test after problem validation |
| Build scope expands into payments too early | CRITICAL | Preserve explicit MVP exclusions and owner decision gates |

---

## 12. Next permissible work — no external contact

| Workstream | Permissible current action | Output / gate |
|---|---|---|
| Desk evidence | Reconcile dated primary sources, limitations and open contradictions. | Updated source register; no unsupported market claims. |
| Competitor evidence | Prepare comparison criteria; do not claim hands-on validation. | Test plan only; product demos remain outstanding. |
| Merchant discovery | Preserve interview guide/sample as dormant preparation. | No recruitment or interviews unless D-013 is separately lifted. |
| Provider diligence | Maintain questions and tracker; no calls, emails, API/sandbox requests or data exchange. | Separate explicit founder decision required before outreach. |
| Counsel engagement | Maintain brief and candidate comparison pack. | Separate founder approval required before sending an RFP or engaging counsel. |
| Product scope | Keep merchant-facing prototype, real-data pilot and production gates closed. | Separate decisions required for each later stage. |

This is a current work boundary, not a time-based commitment. No interviews, provider outreach or counsel engagement are authorized.

---

## 13. Source verification notes

Primary sources rechecked for this assessment:
- Ministry of Justice law record for Personal Data Protection Proclamation No. 1321/2024, marked In Force: https://justice.gov.et/en/law/personal-data-protection-proclamation/
- Official Federal Negarit Gazette text of Proclamation No. 1321/2024: https://pdp.eca.et/files/pdfs/pdp-proclamation/pdp_personal_data_protection_proclamation_No_1321_2024.pdf
- NBE PII/PSO register: https://nbe.gov.et/payment-instrument-issuers-system-operators/
- EthSwitch System Rules: https://ethswitch.com/wp-content/uploads/2025/01/EthSwitch-System-Rules.pdf
- NBE ONPS/10/2025 official PDF: https://nbe.gov.et/wp-content/uploads/2025/05/ONPS102025-Oversight-of-the-Natioanl-Payment-System-Licensing-and-Authorization-of-Payment-Instrument-Issuer-Amendment-Directive.pdf

The legal source verification confirms the existence and wording of the cited documents; it does not settle their application to NEXAPAY. The merchant competitor matrix remains a desk-research lead list and should be validated by current product testing and merchant interviews.

---

## 14. Final decision requested from founder

**Recommended decision:** Continue Stage 1 discovery under the narrowed cross-provider reconciliation hypothesis. Do not authorize production payment functionality or real financial-data processing.

This report does not itself change D-012 or approve a build. The founder must review the evidence after fieldwork and decide whether to continue, narrow, pivot or stop.


## P-58 — Primary-source refresh addendum (19 December 2026)

The current NBE register snapshot now shows 6 PIIs and 21 PSOs, including commercialized, pilot-phase and revoked entries. This reinforces that the ecosystem is more developed than a generic “unserved payments” narrative suggests. The register does not establish that any listed provider offers NEXAPAY a third-party API, merchant-authorized read-only data access, sandbox or commercial partnership.

EthSwitch's FY 2025/26 results report 387 million interoperable transactions worth ETB 1.26 trillion; EthSwitch says P2P migration to EthioPay IPS was completed. ENA also reports the rollout of an Interoperable Merchant Portal and National Payment Gateway. Accordingly, the initial wedge must be tested against existing network/provider reconciliation and merchant portals. The only plausible differentiator to investigate is a neutral cross-provider merchant close-out and exception workflow, not payment interoperability or another generic POS/gateway.

The Ministry of Justice lists PDP Proclamation No. 1321/2024 as in force. The Gazette text includes local-storage and cross-border transfer provisions in Articles 18, 21 and 22. No hosting, vendor or real-data architecture decision should be made until qualified Ethiopian counsel interprets these provisions against the complete data flow, including backups, logs, support access and subprocessors.

The NBE NDPS page still labels BRIDGE 2030 / NDPS 2026–2030 as draft, although ENA reported a launch in December 2025. Formal final-document status remains unresolved. No customer interviews, provider outreach, API tests, pricing verification or legal advice were completed by this refresh. Stage 1 demand remains unvalidated.

See `P58_ETHIOPIA_PAYMENT_ECOSYSTEM_PRIMARY_SOURCE_REFRESH.md` and source-register entries SRC-011 through SRC-017.


## P-70 gate-alignment addendum — 19 December 2026

D-013 remains active: merchant interviews are waived for now. The interview objective, questions, sample and thresholds in Section 9 are retained as dormant preparation only. No recruitment or interviews may be scheduled or conducted unless the founder separately lifts the waiver.

P-60 remains controlling for provider diligence: no provider contact, API request, sandbox application or data exchange is authorized. The provider questions in Section 10 are preparation only. Counsel candidate research and the P-59 brief do not authorize an RFP, engagement or payment; separate founder approval remains required.

The merchant-facing synthetic application prototype is not authorized. The completed P-11 synthetic allocation engine is a distinct component and does not change this gate. Real-data processing, provider integration, payment initiation, custody, settlement execution, funds movement, pilot and production remain NO-GO.

This addendum supersedes any conflicting active-sequence wording in this assessment; it does not change D-013, P-60 or D-023.


## P-73 competitor evidence addendum — 19 December 2026

The public-source scan in NXP-MKT-006 and SRC-022–SRC-027 materially raises the differentiation bar:
- Arif Merchant and M-PESA Business already advertise provider-specific transaction history/statements and settlement or money-in/out reporting.
- Ethiopos, Suke, JijigaPOS and Yegna POS advertise broad merchant operations, reporting, payment-method and/or end-of-day workflows.
- Public prices are visible for some products, but are not independently quoted and may change.

This does not establish that any product solves neutral cross-provider transaction-level reconciliation. It does establish that NEXAPAY cannot claim a general merchant reporting or cash-up gap from desk research alone. D-013 interviews remain waived; no demos or provider contacts have occurred. The cross-provider wedge remains unvalidated and no merchant-facing prototype is authorized.


## P-76 Stage 1–3 gate assessment addendum — 19 December 2026

NXP-REV-004 confirms:
- Stage 1 remains OPEN: no interviews under D-013; customer demand and willingness to pay unvalidated.
- Stage 2 remains PARTIAL: public-source desk research exists, but no hands-on competitor tests, provider contact, API verification or read-only data-rights evidence.
- Stage 3 remains OPEN: counsel brief and candidate shortlist exist, but no counsel engagement, legal opinion or regulator clarification.

No merchant-facing prototype or implementation is authorized. External interviews/outreach remain subject to their separate decision gates. D-023 remains controlling.
