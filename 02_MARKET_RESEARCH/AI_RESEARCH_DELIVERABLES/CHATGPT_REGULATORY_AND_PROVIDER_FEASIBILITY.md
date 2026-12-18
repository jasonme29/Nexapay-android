# NEXAPAY — Ethiopian Regulatory Perimeter and Provider Access Feasibility

**Research snapshot:** 18 December 2026  
**Prepared by:** Independent desk research by ChatGPT for the NEXAPAY project (this is not a Claude deliverable).  
**Status:** Preliminary regulatory and partner-feasibility analysis — NOT legal advice, a legal opinion, NBE guidance, a license determination, or evidence of partner approval.  
**Decision relevance:** Stage 1 discovery only. This report does not authorize product launch, live integrations, handling customer financial data, or money movement.

---

## 1. Executive summary

### Bottom line

NEXAPAY can investigate a narrow merchant operations product without starting as a payment institution: a merchant-entered sales ledger and close-out tool that helps a business compare its own recorded sales with records it has lawfully obtained and manually uploaded. But **“software-only” is not a magic exemption**. The legal boundary depends on what NEXAPAY actually does, what data it accesses, whether it provides payment processing or account information, who contracts with the merchant, and whether it controls or handles funds.

The lowest-risk initial model to take to Ethiopian counsel is:

- Merchant enters cash and digital sales totals and transaction references.
- Merchant manually uploads a redacted statement/export that the merchant is authorized to share, or enters a settlement report.
- NEXAPAY compares the merchant's own sales ledger with those records and highlights unmatched, duplicate, delayed, refunded, or fee-adjusted entries.
- NEXAPAY produces reports and exports.
- NEXAPAY does **not** initiate, receive, route, hold, pool, safeguard, settle, refund, or pay out money.
- NEXAPAY does **not** access bank/wallet accounts directly, collect credentials, scrape apps, issue a wallet, or represent that it is connected to every provider.

Even this model needs privacy/data-protection review because transaction records may identify individuals and reveal financial behavior. The Personal Data Protection Proclamation No. 1321/2024 is in force, and its Article 22 contains an Ethiopia-local storage rule for personal data collected or obtained locally; sensitive personal-data transfers across borders require prior approval of the Authority. The team must treat cloud hosting location and external AI tools as design gates, not late-stage details.

### Main findings

1. **Payment regulation is activity-based.** The National Payment System Proclamation No. 718/2011, as amended by Proclamation No. 1282/2023, and NBE directives govern payment-system actors. NBE's March 2026 Financial Stability Report lists ONPS/02/2020 (PSO), ONPS/09/2023 (PII), and ONPS/10/2025 (PII amendment) among the active framework. ONPS/10/2025 is therefore not the whole framework and does not replace the PSO rules.

2. **The ETB 100 million PII capital figure must not be misapplied.** ONPS/10/2025 amends the PII regime. It does not establish that every software startup needs ETB 100 million. Conversely, a company cannot avoid regulation merely by calling itself a software provider if its real activities fall within a regulated payment role.

3. **The PSO perimeter matters for NEXAPAY's future payment ambitions.** NBE's official register identifies multiple commercialized POS/payment gateway operators and also providers still in pilot phase. This shows the market already has licensed payment infrastructure providers. It does not prove that a provider will accept NEXAPAY as a customer, reseller, agent, indirect participant, or technology vendor.

4. **EthSwitch is not an open public API for any app developer.** Its published System Rules define eligible participants to include financial institutions, switching companies, third-party payment service providers, and other NBE-licensed operators engaged in e-payment services. The rules describe application, assessment, participant agreements, sponsorship/settlement arrangements and operational controls. The World Bank's “open access APIs: yes” field is a system-level descriptor, not proof that an unlicensed startup can connect directly. A licensed provider/participant route is the prudent assumption until EthSwitch confirms otherwise in writing.

5. **Provider APIs are not partner approval.** AddisPay publishes a developer portal, UAT environment, API references and a production-access review process. AfroPay publishes developer documentation describing APIs, webhooks and sandbox testing. These public materials prove that developer-facing materials exist; they do not establish NEXAPAY eligibility, contract terms, API permissions, pricing, production approval, or an API for read-only merchant reconciliation.

6. **The current NBE register is especially important for AfroPay.** NBE lists AfroPay Digital Financial Technology S.C as a Payment Gateway Operator, license NPS-PSO/017/2025, dated 29 October 2025, with status **Pilot Phase**. AfroPay's website says it is licensed and markets a broad platform, but NBE's published status is the authoritative status signal found in this research. Do not describe it as commercialized based on its marketing page.

7. **Privacy and data residency are material architecture constraints.** Article 22(1) of Proclamation 1321/2024 says controllers and processors must ensure personal data collected or obtained locally is stored on a server or data centre located in Ethiopia. Article 22(3) says cross-border transfer of sensitive personal data requires prior Authority approval. The proclamation also contains cross-border transfer safeguards. Counsel must assess the precise data categories, any exemptions, the meaning of sensitive personal data, the Authority's current implementation, and whether cloud subprocessors create a transfer.

8. **AML/CFT obligations must be allocated to the right entity.** The Ministry of Justice lists the Prevention and Suppression of Money Laundering and Financing of Terrorism (Amendment) Proclamation No. 1387/2025, dated 29 December 2025. NEXAPAY should not assume it becomes a reporting entity merely by storing a merchant ledger, nor assume that a future payment, remittance, wallet, or payout role is outside AML/CFT. Counsel must map each proposed role and contract chain.

### Recommendation

Continue discovery and prototype only with synthetic data. Prioritize interviews about merchant close-out and exceptions, not payment initiation. In parallel, obtain a written Ethiopian counsel memorandum and direct written responses from at least two licensed PSOs on a tightly scoped, non-transactional reconciliation use case. Do not build live integrations or handle real customer financial data until the legal, privacy, security, and provider gates are closed.

---

## 2. Scope, method and confidence limits

This report addresses the distinction between:

- **Model A — software-only merchant operations:** sales entry, merchant-controlled uploads, reconciliation, exception tracking, reporting.
- **Model B — regulated or potentially regulated payment functions:** account aggregation, payment initiation, payment acceptance/acquiring, wallet issuance, custody, settlement, escrow, remittance and FX.

Research used public NBE, Ministry of Justice, EthSwitch, official provider/developer pages, and a World Bank payment-systems profile. Access date for sources below: **18 December 2026**, unless otherwise stated.

Confidence labels:
- **High:** directly stated in an official primary source that was accessible.
- **Medium:** primary source establishes part of the point, but legal application or practical access remains unclear.
- **Low / unresolved:** marketing statements, secondary summaries, incomplete source access, or matters requiring direct confirmation.

No Ethiopian lawyer was consulted. No NBE or EthSwitch official was contacted. No provider onboarding was completed. No contract, sandbox credential, API key, or production access was tested. Provider marketing statements are not treated as independent proof.

---

## 3. Current legal and regulatory instruments

### 3.1 National Payment System framework

**National Payment System Proclamation No. 718/2011**, as amended by **Proclamation No. 1282/2023**. NBE's ONPS/09/2023 directive cites the Proclamation as amended by 1282/2023. The amendment is published on NBE's official website.

**NBE Directive No. ONPS/02/2020 — Licensing and Authorization of Payment System Operators.** This is the PSO framework. NBE's official archive lists it alongside later payment-system instruments. The Ministry of Justice's legal register lists Directive No. 313/2020 and a related PSO amendment, Directive No. 868/2022. The NBE page uses ONPS/02/2020 as its title. Counsel should confirm the current consolidated text and amendment history before relying on a particular clause.

**NBE Directive No. ONPS/09/2023 — Licensing and Authorization of Payment Instrument Issuers**, amended by **ONPS/10/2025**. The original directive defines “authorization” as NBE approval for a financial institution already licensed by NBE to become a PII, and defines an agent as a person contracted by a financial institution to facilitate agency business in its name and on its behalf.

**ONPS/10/2025 — Licensing and Authorization of Payment Instrument Issuer (Amendment) Directive.** NBE's official PDF identifies the instrument as ONPS/10/2025 and says it amends ONPS/09/2023. NBE's 2026 Financial Stability Report refers to ONPS/10/2025 as part of the active payment-system framework. It is not a comprehensive standalone code for all fintech activity.

**Important:** This research did not locate a publicly accessible consolidated version combining ONPS/09/2023 and all amendments. Counsel should obtain the latest official consolidated texts and confirm whether any later circulars or directives apply as at the date of the proposed launch.

### 3.2 What ONPS/10/2025 does — and does not — establish

The amendment addresses PII requirements and payment-instrument/instant-payment ecosystem matters. The official text and NBE's published summary identify, among other matters:

- ETB 100 million minimum paid-up capital for a PII, subject to the exact provision and transitional application.
- Electronic-money transaction authentication and limits, including 2FA for transactions above ETB 5,000.
- Level 2 electronic-account daily balance and transaction limits.
- Wallet-to-wallet interoperability through the national switch or another licensed switch operator.
- Use of the Ethiopian Interoperable Payment QR standard by QR issuers, with interoperability through the National Switch.
- Participation in the instant payment system by financial institutions, as specified in the directive.
- Controls for bank-to-wallet and wallet-to-bank services, including 2FA, real-time KYC validation and recipient identity visibility.
- Periodic security-audit requirements for PII systems.

The directive's limits and duties apply to the entities and services within its scope. They must not be copied into a NEXAPAY software-only product specification as if every figure applies to every merchant or software vendor.

**Capital conclusion:** ETB 100 million is not a general fintech-startup minimum. It is associated with the PII regime. Whether NEXAPAY requires PII, PSO or another authorization depends on its actual service model and legal role. A software-only label is not conclusive.

### 3.3 Other legal areas to include in counsel review

| Instrument / area | What public source establishes | NEXAPAY implication | Confidence / gap |
|---|---|---|---|
| Personal Data Protection Proclamation No. 1321/2024 | Ministry of Justice lists it as in force; official Gazette PDF is available. | Applies to processing of personal data; map controller/processor roles, legal basis, transparency, data-subject rights, security, retention and transfers. | High on existence/status; detailed application needs counsel. |
| Prevention and Suppression of Money Laundering and Financing of Terrorism Proclamation No. 780/2013, as amended by Proclamation No. 1387/2025 | Ministry of Justice lists the 2025 amendment, dated 29 Dec 2025. | Map AML/CFT obligations to any payment, remittance, agency, onboarding, payout or other covered role; do not assume all duties attach to a pure software vendor. | High on existence of amendment; activity-specific duties unresolved. |
| Computer Crime Proclamation No. 958/2016 | Ministry of Justice lists it as in force. | Security controls, access management, logs, incident handling and lawful access are essential; counsel/security review should identify specific duties. | High on existence; detailed controls not mapped here. |
| Information Technology Products Security Clearance and Control Proclamation No. 1310/2023 | Ministry of Justice lists it as in force. | Check whether any imported/used IT products or security products in NEXAPAY's deployment require clearance; likely more relevant to product procurement than merchant workflow software. | Medium; scope must be assessed for actual infrastructure/products. |
| Consumer protection and financial consumer protection rules | NBE identifies consumer protection as a regulatory topic; payment directives include consumer-protection purposes. | Clear fees, receipts, complaint routing, error correction, dispute ownership and marketing claims must be designed with licensed partner roles. | Medium; exact applicable instruments must be identified by counsel. |
| Outsourcing / agency / third-party service arrangements | Payment-system rules and provider contracts may allocate responsibilities; NBE's PII directive defines agent in a financial-institution context. | A technology vendor contract may require approval, notification, audit, access, continuity, subcontracting and data controls. | Unresolved; request NBE/counsel interpretation and partner contracts. |

---

## 4. Activity-by-activity regulatory matrix

This is a preliminary issue map, not a legal classification.

| NEXAPAY activity | Preliminary risk / issue | Evidence and confidence | Interim restriction | Question for Ethiopian counsel |
|---|---|---|---|---|
| Manual entry of merchant cash sales | Likely lowest payment-regulatory exposure; still data protection, consumer and tax-record implications. | Inference from activity not itself moving funds; no explicit exemption located. Medium. | Allowed for discovery/prototype; synthetic data only until privacy review. | Is this ordinary business software under the proposed terms and data flows? |
| Manual entry of digital sales totals / references | Lower risk if merchant records its own sales and NEXAPAY does not transmit or process payments. Personal data may be present. | Inference. Medium. | No credentials, PINs, OTPs or full account numbers. | Do transaction references or payer details create regulated data-access issues? |
| Merchant uploads own statements/export | Could be lower-risk if merchant is authorized and file is manually provided; still personal data and confidentiality concerns. | PDPA applies to personal-data processing; no direct account access. High on privacy issue, medium on payment perimeter. | Redaction, purpose limitation, encryption, short retention, no third-party account scraping. | Does processing statements on merchant instruction require any additional authorization or provider consent? |
| Read-only bank/wallet account aggregation | Potentially crosses into account-information or payment-system service, depending on access method and function. No Ethiopian open-banking exemption or startup access rule was verified. | No specific public rule conclusively classifying NEXAPAY found. Low/medium. | Do not connect accounts, collect credentials, scrape apps or market universal aggregation. | Is read-only access a regulated payment service? Which legal basis and provider approvals are required? |
| Displaying aggregated balances | Risk rises if NEXAPAY obtains account information directly or presents itself as an account aggregation service. | Inference; no confirmed classification. Low/medium. | Exclude from MVP. | Does balance aggregation require a PSO/PII authorization, bank outsourcing arrangement, or other approval? |
| Preparing a payment instruction for user to execute elsewhere | Boundary unclear: merely generating a memo/reference differs from transmitting an instruction to a provider. | No definitive classification found. Low. | No instruction transmission or execution. | At what point does preparation become payment initiation or agency? |
| Initiating a payment / transmitting payment order | High risk of regulated payment activity and provider/scheme requirements. | Payment-system framework and NBE-licensed PSO/PII categories. High that this requires formal classification; exact route counsel. | Prohibited until written legal and partner approval. | Which license/partner/outsourcing approval is required, and who authenticates and bears liability? |
| QR payment acceptance / merchant acquiring | High risk of PSO/gateway/acquiring role; QR scheme standard and interoperability requirements apply to issuers/operators. | ONPS/10/2025 and NBE register of POS/gateway operators. High. | No NEXAPAY-issued QR or direct collection. Use licensed partner only after approval. | Can NEXAPAY act as a technology vendor to a licensed PSO? Does it need registration or approval? |
| Gateway routing, collections, payouts, refunds | High risk; provider/operator function and settlement obligations. | NBE register identifies licensed PSOs; AddisPay docs include order, payment, withdrawal, refund and reversal endpoints. High. | Do not route or settle funds. | Is NEXAPAY an agent, PSP, outsourced processor, sub-merchant platform or other regulated participant? |
| Holding funds, stored value or wallet balance | Very high; likely PII/e-money, safeguarding, capital and governance implications. | ONPS/09/2023 and ONPS/10/2025. High that PII framework is relevant. | Never hold or represent customer funds as NEXAPAY funds. | What exact PII requirements, capital, safeguarding, governance, audit and authorization apply? |
| Escrow / conditional payment | Very high; custody, escrow, deposit-taking, payment and trust/agency questions. | No specific escrow classification verified in this review. Low/medium. | Exclude. Do not hold funds. | Is this permissible only through a bank/authorized escrow provider? What license and contract structure? |
| Remittance / cross-border collection / FX | Very high; foreign exchange, remittance, AML/CFT and payment authorization. | NBE financial-sector oversight and AML/CFT framework; no corridor analysis completed. High on need for separate legal review. | Exclude from MVP. | Which authorized institutions may provide each corridor and what role may NEXAPAY perform? |
| AI categorization / cash-flow insights | Lower payment risk if limited to user-provided data and informational output; privacy and consumer-protection issues remain. | PDPA. Medium/high. | No personalized regulated financial advice or autonomous action; human review and correction. | When do recommendations become financial/investment advice or a regulated service? |
| Automated payment / Financial Autopilot | High risk because mandates, authentication, execution, cancellation, fraud and liability arise. | Payment-system and consumer-protection framework; exact rules not resolved. High that counsel/partner review is necessary. | No autonomous movement of funds. | What mandate, authentication, consent, cancellation, transaction monitoring and liability rules apply? |

---

## 5. Data protection, privacy, cybersecurity and outsourcing

### 5.1 Personal Data Protection Proclamation No. 1321/2024

The Ministry of Justice law record identifies Proclamation No. 1321/2024, dated 24 July 2024, as **In Force**. The official Gazette text is available from the Ethiopian Communications Authority's data-protection portal.

Particularly important for NEXAPAY:

- **Article 22(1) — Data Sovereignty:** every data controller or data processor must ensure storage, on a server or data centre located in Ethiopia, of personal data collected or obtained locally.
- **Article 22(2):** the Authority is to prescribe categories of critical personal data that must only be processed on servers/data centres in Ethiopia.
- **Article 22(3):** cross-border transfer of sensitive personal data requires prior approval of the Authority.
- **Article 21 — Safeguards Prior to Cross-Border Transfer:** the Authority may require demonstration of effective security safeguards and compelling legitimate interests and may prohibit, suspend or condition transfers.
- The proclamation establishes rights and obligations concerning collection and processing of personal data; exact lawful basis, notices, controller/processor roles and rights workflows must be mapped against the complete text.

**Architecture consequence:** Do not assume a foreign-hosted SaaS stack, foreign support access, analytics tool, crash-reporting service, AI model endpoint, email vendor, or backup region is automatically acceptable. Counsel and a privacy specialist must assess whether the data is personal/sensitive, whether data leaves Ethiopia, whether an exception or approval applies, and how Article 22 applies to each service provider and backup copy.

**Recommended minimum controls for a future real-data pilot, subject to counsel approval:**
- Collect only merchant and transaction fields strictly needed for reconciliation.
- Avoid payer names, full phone numbers, account numbers, national IDs and unnecessary free-text notes.
- Use merchant-level roles and least-privilege access.
- Encrypt data in transit and at rest; separately protect uploaded files and backups.
- Document purpose, lawful basis, retention, deletion, access, correction and complaint procedures.
- Maintain access logs and incident response procedures.
- Have written processor/subprocessor agreements and review data location.
- Do not send identifiable financial records to public AI tools.
- Use synthetic or irreversibly anonymized data for AI development and demonstrations.

### 5.2 AML/CFT

The Ministry of Justice record for **Proclamation No. 1387/2025** states it amends the Prevention and Suppression of Money Laundering and Financing of Terrorism Proclamation No. 780/2013 and is dated 29 December 2025. The full amended text and the exact obligations applicable to a specific NEXAPAY role must be reviewed by counsel.

The team must not casually claim either:
- “NEXAPAY has no AML obligations because it is software”; or
- “NEXAPAY must perform the same KYC/STR duties as a bank.”

The answer depends on the legal category and actual service. If a licensed partner provides the payment service, the contract must allocate onboarding, KYC, sanctions screening, transaction monitoring, suspicious-activity escalation, recordkeeping, complaints and regulator access. Contractual allocation does not necessarily remove statutory obligations from a party that is itself covered.

### 5.3 Cybersecurity and operational resilience

Computer Crime Proclamation No. 958/2016 is listed by the Ministry of Justice as in force. The NBE payment rules also impose security and operational obligations on regulated participants. For any future integration, NEXAPAY should expect provider due diligence around:
- secure development lifecycle and vulnerability management;
- penetration testing and remediation evidence;
- secrets management, key rotation and access controls;
- encryption and network segmentation;
- logging, monitoring and fraud/abuse response;
- backup, disaster recovery and business continuity;
- incident notification and cooperation;
- subcontractor controls and audit rights.

These are prudent baseline controls, not a claim that every listed control is a standalone statutory duty on a software-only NEXAPAY entity. Provider contracts and counsel must define the binding requirements.

### 5.4 Outsourcing and agency

A technology company contracted by a bank, PII or PSO may be treated differently from a provider that independently offers payment services. The precise requirements may depend on NBE rules, the regulated institution's outsourcing policy, the contract, access to customer data, operational criticality and whether NEXAPAY performs a regulated function.

Do not assume a partner's license automatically “covers” NEXAPAY. A partner agreement should state:
- the regulated entity and its license scope;
- NEXAPAY's exact technical and commercial role;
- who owns the customer relationship;
- whether NEXAPAY is an agent, sub-agent, outsourced provider, merchant technology vendor or other category;
- any NBE approval/notification required before deployment;
- data-controller/processor roles and permitted processing;
- payment authorization, settlement, refunds, disputes and complaints ownership;
- security, audit, continuity, incident and subcontractor obligations;
- use of trademarks and permitted marketing statements;
- termination, data return/deletion and transition assistance.

---

## 6. Provider-by-provider legal identity and API evidence

**Critical distinction:** NBE register status, public API documentation, sandbox availability and NEXAPAY's contractual access are four different facts. The table keeps them separate.

| Provider / entity | NBE register evidence found | Public developer/API evidence | What remains unknown |
|---|---|---|---|
| **EthSwitch S.C.** | National Switch Operator; PSO/002/2014; Commercialized. | Official System Rules describe participant eligibility, application, indirect participation and participant agreements. | Whether NEXAPAY could qualify directly; which product/service access is available; fees, technical onboarding, sponsorship and approval route. |
| **Premier Switch Solution S.C.** | Switch Operator; PSO/001/2013; Commercialized. | No startup API/onboarding evidence verified in this research. | Whether it accepts third-party technology providers and what licensed-participant route applies. |
| **Arif Pay Financial Technology S.C.** | POS & Payment Gateway Operator; NPS/PSO/003/2021; Commercialized. | Official developer API scope not verified in this research. | API docs, sandbox, pricing, settlement, webhooks, partner onboarding and reconciliation data access. |
| **Chapa Financial Technology S.C.** | POS & Payment Gateway Operator; NPS/PSO/005/2022; Commercialized. | Public provider site exists; detailed read-only reconciliation API scope not verified here. | API permissions, statement/report exports, fees, settlement timing, webhooks, refund/dispute process and contract. |
| **Santim Pay Financial Technology S.C.** | POS & Payment Gateway Operator; NPS/PSO/006/2022; Commercialized. | Detailed developer documentation not verified here. | API and merchant-reporting scope, onboarding, fees and contractual restrictions. |
| **Addis Pay Financial Technology S.C.** | POS & Payment Gateway Operator; NPS/PSO/007/2022; Commercialized. | Developer portal describes API v2, hosted checkout, UAT, API keys, payment initiation, withdrawals, refunds, reversals, status checks and production-access review. | No evidence that NEXAPAY has credentials or approval. Public docs focus on payment processing, not a neutral read-only reconciliation API. Pricing, settlement SLA, data exports, webhooks, liability and contract remain unverified. |
| **Yagout Pay Financial Technology S.C.** | POS & Payment Gateway Operator; NPS/PSO/008/2023; Commercialized. | No developer documentation verified here. | API access, sandbox, merchant dashboard exports, settlement, fees and integration terms. |
| **Fenanpay Solutions S.C.** | Payment Gateway Operator; NPS-PSO/009/2024; Commercialized. | No developer documentation verified here. | Same questions: API, onboarding, settlement, fees, reporting, webhooks and partner eligibility. |
| **PawaPay Digital Financial Services S.C.** | Payment Gateway Operator; NPS-PSO/010/2024; Pilot Phase. | No Ethiopia-specific public API scope validated here. | Current operational status, exact Ethiopia entity, local product scope, production availability and partner onboarding. |
| **Cashflow Financial Technologies S.C.** | Payment Gateway Operator; NPS-PSO/011/2024; Pilot Phase. | No public technical scope verified here. | Current pilot status, API and settlement capability, customer eligibility. |
| **AfroPay Digital Financial Technology S.C.** | Payment Gateway Operator; NPS-PSO/017/2025; **Pilot Phase** in NBE register. | Public site and docs describe a unified API, merchant app/dashboard, payment collections, payouts, webhooks, SDKs and sandbox. | NBE's pilot status must be reconciled with the website's broad “licensed” marketing. Is the exact proposed product live for general merchants? Is production API access available? Are payouts/remittance/FX in scope of the pilot approval? What data/report endpoints and terms exist? |
| **Telebirr / Ethiotelecom** | PII NPS PII/01/2021; Commercialized. | NBE register lists developer portal URL. | API eligibility, permissions, merchant reconciliation exports, fees, contracts and whether a third-party reconciliation vendor can access transaction records. |
| **Kacha Digital Financial Services S.C.** | PII NPS/PII/002/2022; Commercialized. | No API scope verified. | Merchant transaction exports, API, sandbox, access rights and commercial model. |
| **Safaricom Ethiopia PLC / M-PESA** | PII NPS/PII/003/2023; Commercialized. | NBE register provides M-PESA site and merchant contact. | API, merchant statement access, reconciliation integration, pricing, onboarding and permissions. |
| **Yaya Payment Instrument Issuer S.C.** | PII NPS/PII/004/2023; Commercialized. | No API scope verified. | Same access and commercial questions. |
| **ToloPay Financial Technology S.C.** | PII NPS-PII/005/2025; Pilot Phase. | No public API scope verified. | Pilot boundaries and commercial availability. |
| **Vitabirr Financial Services S.C.** | PII NPS-PII/006/2025; Pilot Phase. | No public API scope verified. | Pilot boundaries and commercial availability. |

### Provider conclusions

- **Best first contact for reconciliation discovery:** AddisPay, ArifPay, Chapa, and AfroPay (with special care to confirm AfroPay's pilot scope). They are relevant because the NBE register identifies them as gateway/POS operators, and at least AddisPay/AfroPay publish developer-facing materials.
- **Best first contact for wallet transaction records:** Telebirr and M-PESA merchant teams, followed by Kacha/Yaya if merchants in interviews actually use them.
- **Do not choose a provider solely because its website says “API.”** Ask for a merchant statement export, settlement report, refund/fee fields, webhook event catalogue, API read permissions and a sample redacted payload.
- **Do not integrate payment creation endpoints for a reconciliation MVP.** The fact that an endpoint exists does not mean NEXAPAY needs or should use it.

---

## 7. EthSwitch, QR and instant payment access

### 7.1 What the rules say

The published EthSwitch System Rules identify eligible participants as:
- financial institutions;
- switching companies;
- third-party payment service providers; and
- other institutions licensed as an operator by NBE and engaged in e-payment services.

The rules describe an application process and board decision. They distinguish direct and indirect participation. The rules state that an indirect participant's agreement with its settlement bank must be submitted by the settlement bank, and EthSwitch assesses the indirect participant before accepting it. The direct participant agreement requires the direct participant to provide EthSwitch with lists of merchants, agents, indirect participants and PSPs using the system, and to provide settlement services for obligations connected with system use.

The rules define a third-party PSP as a non-bank/third-party business entity licensed as an operator by NBE to provide payment-processing services to member financial institutions, merchants and other businesses.

### 7.2 Interpretation for NEXAPAY

The World Bank FASTT profile marks EthSwitch's system as having “Open access APIs: yes.” That is a system-level field and must not be read as a public promise of API access for any software startup. The EthSwitch System Rules give a more precise picture: participation is tied to legal-entity eligibility, regulated status for PSP categories, membership application, assessment, agreements, and participant/settlement arrangements.

**Working assumption:** NEXAPAY should not plan on direct EthSwitch participation as an ordinary software startup. A licensed PSP or bank partner route may be possible, but the exact status of a technology-only vendor and any sponsored/indirect participation route must be confirmed by EthSwitch and counsel.

### 7.3 QR

ONPS/10/2025 ties QR issuance to the Ethiopian Interoperable Payment QR standard and interoperability through the National Switch. NEXAPAY should not invent a competing QR payment scheme or market a NEXAPAY QR as if it independently settles payments. If QR is later needed, it should be implemented through a properly authorized participant and scheme-compliant partner arrangement.

### 7.4 Questions to EthSwitch

1. Can a software-only merchant reconciliation vendor access any transaction data or APIs without becoming a PSP or participant?
2. Can a licensed PSO sponsor a technology vendor for a limited read-only data service? What written approval is required?
3. Are there indirect-participant routes for a technology provider, or only for regulated payment participants with settlement-bank sponsorship?
4. What current system rules, API specifications, participation criteria and technical/security assessments apply?
5. Is there a sandbox or certification environment for a technology vendor?
6. What data can be exposed to a merchant or its authorized service provider: transaction status, merchant ID, amount, timestamp, fees, settlement reference, refund/reversal, payer data?
7. What consent, merchant authorization, data minimization and audit requirements apply?
8. Who owns settlement, reconciliation, dispute handling, and incident response?
9. What are application fees, certification costs, recurring fees and minimum technical requirements?
10. Which QR and instant-payment interfaces are available to a licensed partner versus a third-party software vendor?

---

## 8. Recommended lower-risk operating model

### Phase 0 — discovery (now)

- Interview 10–15 merchants using the approved research protocol.
- Observe how each merchant closes the last completed business day.
- Ask to see the merchant's actual process, not their abstract opinion.
- Do not collect bank/wallet passwords, PINs, OTPs, full account numbers, Fayda/national ID, or unredacted customer statements.
- Record only anonymized process observations.
- Continue synthetic-data prototype design only.

### Phase 1 — manual reconciliation workspace (subject to counsel/privacy approval)

Possible features:
- merchant-created cash and digital sales entries;
- manual import of merchant-authorized, redacted CSV/PDF exports;
- matching by amount, date/time, merchant reference and provider reference;
- exception queues for unmatched, duplicate, delayed, refunded or fee-adjusted transactions;
- daily close-out report and audit trail;
- export to spreadsheet/PDF.

Explicit exclusions:
- no payment acceptance;
- no payment initiation;
- no wallet or balance;
- no direct bank/wallet login;
- no scraping;
- no custody, settlement, payout, escrow, FX or remittance;
- no automatic tax filing;
- no claim of official integration with a provider.

### Phase 2 — partner-supported data import

Only after written counsel review and provider approval:
- merchant authorizes a specific data-sharing arrangement;
- licensed provider or bank supplies a scoped data feed or export;
- NEXAPAY acts only in the documented technology role;
- no payment initiation or funds handling;
- provider confirms permitted fields, refresh frequency, retention, security, consent revocation and support responsibilities;
- any NBE outsourcing/notification/approval requirement is satisfied.

### Phase 3 — regulated payment features (separate business case)

Any future gateway, collection, payout, QR acceptance, account aggregation, wallet, stored value, remittance, FX or automated execution requires a separate legal and commercial decision. NEXAPAY must compare:
- becoming licensed itself;
- partnering with a licensed PSO/PII/bank;
- operating as a documented technology vendor/agent where legally permitted;
- not offering the feature.

No feature should move into production until its legal classification, responsible licensed entity, customer disclosures, funds flow, data roles, security controls and dispute/liability allocation are documented.

---

## 9. Questions for Ethiopian counsel

Ask counsel to answer in writing, citing exact articles and current instruments:

1. Under the National Payment System Proclamation No. 718/2011 as amended by No. 1282/2023, ONPS/02/2020 and ONPS/09/2023 as amended by ONPS/10/2025, does the proposed manual-entry and merchant-upload reconciliation service require any NBE license, authorization, registration or notification?
2. Does read-only aggregation of bank/wallet transaction data constitute a regulated payment-system service, payment initiation, outsourcing, or another regulated activity?
3. Does the answer change if records are manually uploaded by the merchant, supplied by a licensed PSP, or accessed through an API using merchant consent?
4. What legal tests distinguish a technology vendor from a PSO, PII, agent, payment gateway, payment service provider, or outsourced service provider?
5. Can a licensed PSO contract with NEXAPAY for reconciliation software, and does NBE approval/notification apply before the contract or production deployment?
6. What does the current consolidated PSO directive require, including any amendments to ONPS/02/2020?
7. Which NBE register categories and license scopes apply to each provider we may integrate with?
8. Does NEXAPAY need a separate license if it handles merchant data but never receives, controls, routes or settles funds?
9. What exact requirements apply under Personal Data Protection Proclamation No. 1321/2024 to merchant transaction data, payer details, uploaded statements, logs, backups, analytics and support access?
10. How should Article 22 local-storage and sensitive-data cross-border approval requirements be applied to cloud hosting, backups, support teams, AI APIs, email, crash analytics and subprocessors?
11. Which data fields are sensitive personal data under the proclamation and its current implementing rules?
12. What consent, notice, lawful basis, retention, deletion, correction, access and breach-notification duties apply?
13. Which AML/CFT duties under Proclamation No. 780/2013 as amended by No. 1387/2025 attach to each potential NEXAPAY role?
14. What consumer-protection, complaint, refund, dispute and error-resolution rules apply to a software vendor and to a partner?
15. Are there sector-specific cybersecurity, penetration-test, audit, hosting, business-continuity or incident-reporting rules applicable to NEXAPAY as a vendor to a bank/PSO/PII?
16. What restrictions apply to use of external AI models on financial records?
17. What disclaimers and contract terms are necessary to avoid misleading merchants about account connectivity, payment execution, settlement guarantees or NBE approval?
18. What approvals would be required for later QR, merchant acquiring, payout, escrow, remittance, FX, savings/investment and autopilot functions?

---

## 10. Questions for providers and EthSwitch

Send a consistent written questionnaire to AddisPay, ArifPay, Chapa, AfroPay, Telebirr, M-PESA and any provider merchants actually use:

### Legal and onboarding
1. What is the exact contracting legal entity and its current NBE license number/category/status?
2. Is the proposed service commercially available to Ethiopian businesses now, or in pilot only?
3. Do you contract with software vendors who provide reconciliation/reporting to your merchants?
4. Does such a vendor require NBE approval, provider approval, registration as an agent, or an outsourcing agreement?
5. Can the merchant authorize NEXAPAY to receive a copy of transaction data? What form must that authorization take?

### Technical data access
6. Do you offer a **read-only** API or scheduled report export for merchant transactions?
7. Can the merchant download CSV, Excel, PDF or statement exports from the dashboard?
8. Which fields are included: provider transaction ID, merchant reference, amount, currency, timestamp, status, fee, tax, net settlement, settlement batch/reference, refund, reversal, chargeback/dispute?
9. Are webhooks available for transaction state changes? What are the retry, signature verification and event-retention rules?
10. Is a sandbox available? Can it simulate settlement, fees, refunds, reversals, delayed settlement and failed payments?
11. Are API keys scoped by merchant and read-only permissions? Can access be revoked without affecting payment acceptance?

### Commercial, operational and data terms
12. What are onboarding fees, transaction fees, monthly fees, minimum volume, settlement fees and support charges?
13. What are settlement schedules, cut-off times, holidays, reversals and dispute timelines?
14. Where is merchant data stored and backed up? Are any subprocessors or support teams outside Ethiopia?
15. What are the retention, deletion, breach-notification, audit and business-continuity terms?
16. Who handles merchant support, disputes, complaints, refunds and erroneous transaction matching?
17. Can you provide a sample redacted statement/export, API specification and standard agreement for legal review?

**Do not request production credentials or real customer data during discovery.**

---

## 11. Unknowns, contradictions and next verification actions

### Material unknowns

- Whether NBE has issued later circulars or amendments after the publicly located instruments, and whether the accessible PSO directive text is fully consolidated.
- The exact legal classification of manual statement upload, read-only account aggregation, and third-party reconciliation software.
- Current NBE approval/notification requirements for a regulated institution outsourcing reconciliation or data processing.
- The precise local-hosting and cross-border interpretation for each proposed cloud provider and subprocessor under Article 22.
- Which provider APIs expose merchant settlement and fee data rather than only payment creation/status.
- Whether providers permit read-only access by a third-party software vendor.
- Whether AfroPay's pilot approval permits each advertised collection, payout, merchant-app and remittance function.
- EthSwitch's current API access model and whether any read-only technology vendor route exists.
- Actual fees, commercial terms, sandbox conditions, production SLAs and support response times.

### Contradictions to preserve

1. **AfroPay marketing versus NBE status:** AfroPay's public website markets itself as licensed and describes broad payment/payout/remittance functionality. NBE's register lists AfroPay as NPS-PSO/017/2025, Payment Gateway Operator, **Pilot Phase**. Treat the NBE status as the official register position found; ask AfroPay and NBE to clarify the permitted pilot scope and current commercialization status. Do not infer that every marketed feature is approved or generally available.
2. **EthSwitch “open APIs” versus participant rules:** World Bank FASTT labels the system as having open access APIs, but EthSwitch System Rules define eligibility and formal participation. Do not interpret “open” as unrestricted public API access.
3. **Provider API versus reconciliation integration:** AddisPay and AfroPay publish API material, but the documented endpoints are primarily payment operations, checkout, collections, payouts or status notifications. That is not proof of a read-only merchant ledger/settlement feed suitable for NEXAPAY's initial use case.
4. **Software-only versus exempt:** no blanket software-vendor exemption was identified. The correct conclusion is unresolved pending activity-by-activity counsel review, not “unregulated.”

### Prioritized next actions

| Priority | Action | Owner | Evidence required to close |
|---|---|---|---|
| P0 | Obtain a written Ethiopian fintech legal memo for Model A and Model B activities. | Founder + Ethiopian counsel | Signed memo with citations and clear assumptions. |
| P0 | Confirm PDPA hosting/data-flow design before any real data. | Technical lead + privacy counsel | Data map, hosting/subprocessor map, lawful-basis and Article 22 analysis. |
| P0 | Keep prototype synthetic-data only. | Product/engineering | Test dataset contains no real merchant/customer identifiers. |
| P1 | Contact AddisPay, ArifPay, Chapa and AfroPay with the provider questionnaire. | Partnerships | Written answers, sample export/API docs, exact legal entity and current status. |
| P1 | Contact EthSwitch for current system rules and vendor access route. | Partnerships + counsel | Written response on eligibility, sponsorship, API and approval. |
| P1 | Verify the latest consolidated ONPS/02/2020 and ONPS/09/2023/10/2025 texts. | Counsel | Official copies and amendment register as of launch date. |
| P1 | Interview merchants to establish which payment channels and records they actually use. | Discovery team | 10–15 documented interviews; no sensitive data collected. |
| P2 | Design a read-only data contract and threat model only after partner/counsel responses. | Engineering + security | Approved data schema, permissions, retention and incident controls. |
| P2 | Reassess product scope and go/no-go decision. | Founder | Decision-log entry approved by owner. |

---

## 12. Source register

Access date for all URLs below: **18 December 2026**. Where a publication/update date is unavailable on the page, it is marked “not stated / page accessed 18 Dec 2026.”

### Primary legal and regulatory sources

1. **National Payment System Proclamation No. 718/2011, as amended by Proclamation No. 1282/2023** — National Bank of Ethiopia, official page for the amendment.  
   URL: https://nbe.gov.et/files/national-payment-systemamendment-proclamation-no-1282-2023/  
   Establishes: the amendment text and the legislative basis cited in NBE payment directives.

2. **Licensing and Authorization of Payment Instrument Issuers Directive No. ONPS/09/2023** — National Bank of Ethiopia, PDF.  
   URL: https://nbe.gov.et/wp-content/uploads/2023/12/Payment-Instrument-Issuer-Amendment-Directive-No.ONPS_09_2023.pdf  
   Establishes: original PII framework and definitions; amended by ONPS/10/2025.

3. **Licensing and Authorization of Payment Instrument Issuer (Amendment) Directive No. ONPS/10/2025** — National Bank of Ethiopia, official PDF.  
   URL: https://nbe.gov.et/wp-content/uploads/2025/05/ONPS102025-Oversight-of-the-Natioanl-Payment-System-Licensing-and-Authorization-of-Payment-Instrument-Issuer-Amendment-Directive.pdf  
   Establishes: PII amendment provisions; document identifies itself as ONPS/10/2025.

4. **Licensing and Authorization of Payment System Operators Directive No. ONPS/02/2020** — National Bank of Ethiopia.  
   URL: https://nbe.gov.et/files/licensing-and-authorization-of-payment-system-operators-directive-no-onps-02l2020/  
   Establishes: official NBE listing of the PSO directive. Download and review the full current text with counsel.

5. **Payment System directives archive** — National Bank of Ethiopia.  
   URL: https://nbe.gov.et/directives/poyment-system/  
   Establishes: NBE archive lists ONPS/10/2025, ONPS/09/2023, ONPS/08/2022, ONPS/07/2022, ONPS/06/2022 and ONPS/02/2020.

6. **Financial Stability Report, March 2026** — National Bank of Ethiopia.  
   URL: https://nbe.gov.et/wp-content/uploads/2026/03/FInancial-Stability-Report_MARCH_2026.pdf  
   Establishes: NBE's description of the active national payment system framework, including Proclamation 718/2011, amendment 1282/2023, ONPS/02/2020, ONPS/09/2023 and ONPS/10/2025.

7. **Payment Instrument Issuers/System Operators register** — National Bank of Ethiopia.  
   URL: https://nbe.gov.et/payment-instrument-issuers-system-operators/  
   Establishes: NBE-published legal entity names, license numbers, license dates, categories and current statuses. Dynamic register; recheck immediately before contracting.

8. **Personal Data Protection Proclamation No. 1321/2024** — Ministry of Justice law record.  
   URL: https://justice.gov.et/en/law/personal-data-protection-proclamation/  
   Date shown: 24 July 2024; status shown: In Force. Establishes: official law record.

9. **Personal Data Protection Proclamation No. 1321/2024** — official Federal Negarit Gazette PDF hosted by ECA data-protection portal.  
   URL: https://pdp.eca.et/files/pdfs/pdp-proclamation/pdp_personal_data_protection_proclamation_No_1321_2024.pdf  
   Establishes: full proclamation text, including Article 21 and Article 22.

10. **Prevention and Suppression of Money Laundering and Financing of Terrorism (Amendment) Proclamation No. 1387/2025** — Ministry of Justice.  
    URL: https://justice.gov.et/en/law/a-proclamation-to-amend-the-prevention-and-suppression-of-money-laundering-and-financing-of-terrorism-proclamation-no/  
    Date shown: 29 December 2025. Establishes: amendment to Proclamation No. 780/2013; full text should be reviewed by counsel.

11. **Computer Crime Proclamation No. 958/2016** — Ministry of Justice.  
    URL: https://justice.gov.et/en/law/a-proclamation-to-provide-for-computer-crime/  
    Establishes: official law record and in-force status.

12. **Information Technology Products Security Clearance and Control Proclamation No. 1310/2023** — Ministry of Justice.  
    URL: https://justice.gov.et/en/law/information-technology-products-security-clearance-and-control-proclamation/  
    Establishes: official law record and in-force status.

13. **Licensing and Authorization of Payment System Operators Directive No. 313/2020** — Ministry of Justice legal register.  
    URL: https://justice.gov.et/en/directives/licensing-and-authorization-of-payment-system-operators-directive-no-313-2020/  
    Establishes: legal register record and related PSO amendment entry (Directive No. 868/2022). Counsel should reconcile the numbering with NBE's ONPS/02/2020 title.

### EthSwitch and infrastructure

14. **System Rules of the National e-Payment Switch of Ethiopia** — EthSwitch S.C., PDF.  
    URL: https://ethswitch.com/wp-content/uploads/2025/01/EthSwitch-System-Rules.pdf  
    Document cover identifies rules dated 27 April 2016; currently published PDF path includes 2025. Establishes: participant eligibility, application, indirect participant sponsorship, system obligations and participant agreements. Confirm current amended version with EthSwitch.

15. **EthSwitch S.C. — official website**.  
    URL: https://ethswitch.com/  
    Establishes: EthSwitch describes itself as shared payment infrastructure for financial service providers and explains its role.

16. **EthSwitch profile — World Bank Project FASTT**.  
    URL: https://fastpayments.worldbank.org/node/457  
    Establishes: system-level profile including “Open access APIs: yes”; not individual startup eligibility.

### Provider technical sources

17. **AddisPay Developer Portal**.  
    URL: https://devportal.addispay.et/  
    Establishes: public developer portal and API v2 marketing/documentation entry point.

18. **AddisPay Quick Start Guide**.  
    URL: https://devportal.addispay.et/docs/get-started/quick-start  
    Establishes: merchant account signup, UAT dashboard, API credentials, test environment and production-access review workflow.

19. **AddisPay API Reference**.  
    URL: https://devportal.addispay.et/api-reference  
    Establishes: public endpoint documentation for order creation, payment initiation, withdrawal, refunds, reversals, order details and status checks.

20. **AfroPay developer documentation**.  
    URL: https://doc.afropays.co/docs  
    Establishes: public docs describe a unified payment gateway API, webhooks, transaction tracking and sandbox. These are provider statements, not independent confirmation of operational readiness.

21. **AfroPay official website**.  
    URL: https://afropays.co/  
    Establishes: provider's own description of merchant platform, collections, payouts, API, sandbox and claimed NBE license. Compare claims with the NBE register, which lists Pilot Phase.

---

## 13. Final recommendation and decision gate

**Recommendation: Continue Stage 1 discovery. Do not launch or code regulated payment flows.**

The strongest path remains to validate whether merchants have a recurring reconciliation problem that existing provider dashboards, POS tools and spreadsheets do not solve. If interviews support the problem, build a synthetic-data prototype of manual sales close-out and exception management. In parallel, ask Ethiopian counsel to classify the exact Model A workflow and ask licensed PSOs whether they can supply read-only merchant records under a properly approved arrangement.

**Do not advance to real merchant financial data or provider API integration until all of the following are documented:**
1. written counsel classification of the exact data and money flows;
2. PDPA Article 22 hosting and transfer assessment;
3. confirmed provider license/status and written API/contract permission;
4. partner allocation of authentication, settlement, refunds, disputes, complaints and liability;
5. security, privacy, retention, incident and business-continuity controls;
6. owner-approved decision-log entry.

This report is a research input to the NEXAPAY project, not legal clearance.
