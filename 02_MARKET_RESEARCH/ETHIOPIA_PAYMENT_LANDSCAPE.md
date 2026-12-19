# Ethiopia Payment Landscape — Initial Desk Research

**Initial research snapshot:** 17 December 2026; **P-58 primary-source refresh:** 19 December 2026  
**Status:** Preliminary desk research; not a legal opinion, partner confirmation or exhaustive market map.  
**Primary sources:** National Bank of Ethiopia (NBE), Ethiopian News Agency (ENA), World Bank.

## 1. Executive findings

1. Ethiopia already has national payment interoperability infrastructure. NEXAPAY must not be positioned as inventing wallet interoperability or national interoperable QR.
2. NBE's official public register identifies licensed payment instrument issuers and payment system operators. It lists major wallet providers, switch operators and payment gateways, with some entities marked commercialized and others pilot phase.
3. NBE's ONPS/10/2025 amendment establishes explicit wallet-to-wallet interoperability, interoperable QR and instant-payment participation obligations for payment instrument issuers and relevant financial institutions.
4. A payment-instrument-issuer route carries significant regulatory and capital requirements. The amendment specifies minimum paid-up capital of ETB 100 million for a PII; this is not automatically a requirement for every software company or technology vendor. The exact activity classification must be assessed by Ethiopian counsel and NBE.
5. The strongest initial product hypothesis is therefore not “build another wallet/switch.” It is to investigate customer-facing orchestration, merchant operations, reconciliation, consented financial insights and safer payment workflows using properly authorized partners—only where customer evidence and partner access support it.
6. NBE's strategy materials point toward deeper interoperability, merchant acceptance, trust/resilience, inclusion and innovation beyond payments. This is an opportunity signal, not proof that any NEXAPAY feature will be commercially viable.

## 2. National strategy and infrastructure

### National Digital Payments Strategy
- NBE's current NDPS page describes BRIDGE 2030 / NDPS 2026–2030 and labels the document as a **draft**.
- ENA reported that the NDPS 2026–2030 strategy and Instant Payment System were launched on 9 December 2025.
- These official pages are inconsistent about the strategy's formal document status. Until NBE publishes a clearly final instrument or confirms status, record NDPS 2026–2030 as **announced/launched, but formal final-document status requires confirmation**.
- NBE describes strategic pillars including robust interoperable infrastructure, reaching all Ethiopians, deeper usage, human capacity, trust/resilience and innovation beyond payments.

Sources:
- NBE NDPS page: https://nbe.gov.et/ndps/
- ENA report (9 Dec 2025): https://www.ena.et/web/eng/w/eng_7884567
- NBE NDPS 2.0 launch news (28 Mar 2025): https://nbe.gov.et/nbe_news/ethiopia-launches-phase-two-of-national-digital-payments-strategy-building-on-strong-momentum-from-phase-one/

### National switch and instant payments
- NBE's PII/PSO public register identifies EthSwitch S.C. as the National Switch Operator.
- ENA reported the launch of Ethiopay, an instant payment system developed by EthSwitch, for interoperable P2P transfers, QR payments, bulk payments and cross-border transactions.
- The World Bank's Project FASTT profile describes EthSwitch as the operator of Ethiopia's national switch infrastructure and reports open access APIs at the system level. This does **not** establish that a startup has direct access, eligibility or an integration contract.
- NEXAPAY must investigate participation and access routes through licensed financial institutions and the switch operator; do not assume direct technical access.

Sources:
- NBE payment instrument issuers/system operators: https://nbe.gov.et/payment-instrument-issuers-system-operators/
- ENA (9 Dec 2025): https://www.ena.et/web/eng/w/eng_7884567
- World Bank FASTT — EthSwitch: https://fastpayments.worldbank.org/node/457

### Interoperable QR
NBE publishes an Ethiopian Interoperable Payment QR Code standard page. It describes a unified standard, interoperability across participating banks/providers, static and dynamic QR use cases, and alignment with EMVCo. The 2025 ONPS/10/2025 amendment further requires relevant financial institutions issuing QR codes to use the Ethiopian standard and ensure interoperability through the national switch.

**Product implication:** Global QR cannot be scoped as a proprietary Ethiopian QR rail that bypasses national rules. NEXAPAY should investigate a compliant merchant/customer experience layered over participating institutions and the national scheme. International QR functionality is a separate corridor/scheme question.

Source: https://nbe.gov.et/eipqrc/

## 3. Licensed ecosystem — initial sample from NBE's register

The NBE register page includes the following entries (the page should be rechecked before any commercial outreach or partner decision):

| Entity | NBE register category | Publicly shown status | What this proves | What it does not prove |
|---|---|---|---|---|
| Ethio telecom / Telebirr | Payment instrument issuer | Commercialized | NBE lists it in the PII register. | That NEXAPAY has an API, contract or wallet access. |
| Kacha Digital Financial Services | Payment instrument issuer | Commercialized | NBE lists it in the PII register. | That external account aggregation or payment APIs are available. |
| Safaricom Ethiopia / M-PESA | Payment instrument issuer | Commercialized | NBE lists it in the PII register. | That NEXAPAY can initiate transactions or access customer data. |
| Yaya Payment Instrument Issuer | Payment instrument issuer | Commercialized | NBE lists it in the PII register. | That a partnership or integration exists. |
| EthSwitch S.C. | National switch operator | Commercialized | NBE lists it as national switch operator. | Direct fintech participation rights or open API access for NEXAPAY. |
| Premier Switch Solution S.C. | Switch operator | Commercialized | NBE lists it as a switch operator. | That it is a substitute for national-switch interoperability obligations. |
| Arif pay Financial Technology | POS & payment gateway operator | Commercialized | NBE lists it in the PSO register. | That all advertised products/API functions are approved for our use case. |
| StarPay Financial Service | Payment gateway operator | Commercialized | NBE lists it in the PSO register. | NEXAPAY partner access, reliability or feature coverage. |
| LakiPay Financial Technologies | Payment gateway operator | Pilot phase | NBE register shows a pilot-phase entry. | Production readiness or commercial integration eligibility. |
| BirrLink Financial Technologies | Payment gateway operator | Pilot phase | NBE register shows a pilot-phase entry. | Production readiness or commercial integration eligibility. |

The NBE register also shows other pilot-phase and commercialized entities. This table is a sample, not a complete list. Licensing category and current status must be rechecked directly with NBE before reliance.

Source: https://nbe.gov.et/payment-instrument-issuers-system-operators/

## 4. Gateway/API claims require independent diligence

Some Ethiopian gateway providers publicly advertise developer APIs, SDKs, hosted checkout, webhooks or payout APIs. Their own marketing pages are leads for diligence, not evidence that NEXAPAY can access bank/wallet account information or initiate every type of payment.

Initial leads for verification:
- AddisPay developer portal: https://devportal.addispay.et/
- AfroPay: https://afropays.co/
- PayNow: https://www.paynow.et/

For each, request written answers on: legal entity and NBE license/category; exact licensed activity; supported payment methods; collection vs payout; whether bank/wallet payment initiation is supported; settlement destination/timing; refunds/reversals; API documentation; sandbox; onboarding; KYC; transaction limits; pricing; security audits; uptime/support; data processing; subcontractors; and contract terms.

**No partnership or API access is confirmed.** A payment checkout gateway is not equivalent to open banking, multi-bank account aggregation or a universal wallet.

## 5. NEXAPAY product implications

| NEXAPAY system | Initial implication | Key validation gate |
|---|---|---|
| Universal Money | Potentially useful aggregation/transaction view, but API/data access is unproven. | Provider consented access, legal basis, data accuracy, contracts and customer demand. |
| SmartPay AI | Could help users understand transactions and prepare actions. | Data quality, language accuracy, safe UX and deterministic confirmation. |
| SafePay & Scam Shield | Could add recipient context and risk warnings around partner payment journeys. | Verified data sources, false-positive/negative performance and liability allocation. |
| Conditional Payments | High legal/custody risk if NEXAPAY controls funds. | Do not hold funds; assess licensed escrow/regulated partner models. |
| Global QR | Integrate compliant QR experience; do not invent a parallel domestic scheme. | NBE standard, national switch participation, provider support and scheme approval. |
| FamilyBank | Family budgeting/visibility may be possible without custody. | Consent, guardianship/minor rules, privacy and account permissions. |
| MerchantOS | Reconciliation, sales operations and reporting are promising research areas. | Merchant interviews, provider transaction feeds, accounting/tax accuracy. |
| TapPay | NFC alone does not grant payment acceptance/credential tokenization. | Issuer, network, tokenization, terminal and scheme approval. |
| Smart Savings | Goal tracking is distinct from deposit-taking or investment products. | Partner product, suitability, disclosure and regulatory boundaries. |
| NEXAPAY Global | Cross-border/FX capability requires corridor-specific approvals and partners. | FX, remittance, sanctions, AML/CFT and partner feasibility. |
| Supporting Features | Notifications, support, analytics and accessibility remain cross-cutting. | Privacy, security, service operations and measurable user value. |
| Financial Autopilot | Could automate reminders and prepare user-approved tasks, not autonomously control money. | Granular consent, revocation, limits, authentication and auditability. |

## 6. Research gaps / next actions

1. Obtain the current consolidated National Payment System Proclamation and all applicable current directives, including amendments after ONPS/10/2025.
2. Confirm formal legal status and final text of NDPS 2026–2030 with NBE.
3. Request written provider/API capability and eligibility information from a small shortlist.
4. Map exact legal activities for each proposed feature with qualified Ethiopian counsel.
5. Conduct customer interviews to establish which problem merits a first product.
6. Build a dated competitor comparison from actual product testing and published fee schedules.

## 7. Confidence and limitations

This is a desk-research snapshot using public sources available on 17 December 2026. Public register entries and web pages may change. The research does not establish NEXAPAY's eligibility, partner access, legal status, product demand, pricing, or commercial viability. No provider has been contacted as part of this research and no customer interviews have been conducted.

## P-58 — Primary-source refresh (19 December 2026)

### National Bank of Ethiopia register — current page snapshot
The NBE public register was rechecked on 19 December 2026. It displayed 6 payment instrument issuers and 21 payment system operators:

**Payment instrument issuers (PIIs):**
- Commercialized: Ethiotelecom / Telebirr; Kacha Digital Financial Services; Safaricom Ethiopia / M-PESA; Yaya Payment Instrument Issuer.
- Pilot phase: Vitabirr Financial Services; ToloPay Financial Technology.

**Payment system operators (PSOs):**
- Commercialized: EthSwitch; Premier Switch Solution; ArifPay; Chapa; SantimPay; AddisPay; YagoutPay; FenanPay; StarPay.
- Pilot phase: PawaPay; Cashflow; LakiPay; BirrLink; KisPay; Timeless Pay; AfroPay; Beqelal; EPay; FinPay; AdmasPay.
- License revoked: Sunpay Financial Solutions.

This is a transcription of the live NBE page, not independent verification of operating status, current product capabilities, commercial terms or partner eligibility. The NBE page places FinPay and AdmasPay under the PSO heading while their displayed license numbers carry the `NPS-PII` prefix. Treat that as a classification discrepancy to clarify directly with NBE/counsel; do not silently reclassify them.

### Interoperability and market structure
EthSwitch's FY 2025/26 company-published results report 387 million interoperable transactions worth ETB 1.26 trillion. Its reported channel breakdown is 242.6 million P2P, 131.5 million ATM, 3.9 million POS and 551.5 thousand ETHQR transactions. EthSwitch also reports completing migration of financial institutions' P2P traffic onto EthioPay IPS and describes the EthioPay brand as launched. ENA independently reported the annual aggregate and the rollout of an Interoperable Merchant Portal and National Payment Gateway as strategic initiatives. These are network/provider-level statements; they do not prove NEXAPAY access or a merchant-facing reconciliation gap.

### Strategy document status
NBE's current NDPS page still labels BRIDGE 2030 / NDPS 2026–2030 as a draft, while ENA reported the strategy and instant payment system launch on 9 December 2025. Preserve the distinction: launch announcement is verified; formal final-document status remains unclear from the NBE page.

### Privacy law — high-priority architecture constraint
The Ministry of Justice lists Personal Data Protection Proclamation No. 1321/2024 as in force. The Federal Negarit Gazette text states in Article 22(1) that controllers/processors must ensure locally collected or obtained personal data is stored on a server/data centre in Ethiopia; Article 22(3) requires prior Authority approval for cross-border transfer of sensitive personal data. Articles 18 and 21 address transfer conditions and safeguards. This is a source summary, not a legal opinion; qualified Ethiopian counsel must assess scope, definitions, exceptions, transfer scenarios, backups, support access and implementation before any real-data design or vendor selection.

### Product and strategy implications
1. Do not position NEXAPAY as creating wallet interoperability, national instant payments or national interoperable QR; those capabilities already exist in the regulated ecosystem.
2. A generic payment gateway, wallet or POS is not a defensible wedge based on this evidence.
3. Any reconciliation opportunity must be tested narrowly: whether merchants need a neutral cross-provider workflow that joins their own sales/records with authorized evidence from multiple channels, beyond provider/network-level reconciliation and existing merchant portals.
4. No evidence found here proves API access, third-party data rights, merchant authorization method, fees, SLA, sandbox availability or commercial eligibility for NEXAPAY. Direct provider diligence remains open.
5. The PDP data-localization and cross-border provisions make the full data-flow/subprocessor map a precondition to any real-data architecture or vendor choice.

### Evidence limitations
No customer interviews, provider outreach, sandbox tests, pricing verification, legal advice or regulator guidance were performed in this refresh. All provider status and volume figures are time-stamped public-source observations and must be rechecked before commercial decisions.

Sources: NBE PII/PSO register; EthSwitch FY 2025/26 results; ENA report of 11 December 2026; NBE NDPS page; ENA 9 December 2025 launch report; Ministry of Justice law listing; Federal Negarit Gazette PDP Proclamation No. 1321/2024.
