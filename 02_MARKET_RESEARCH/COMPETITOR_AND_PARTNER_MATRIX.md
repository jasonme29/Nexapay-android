# Ethiopia Competitor and Partner Matrix — Initial

**Initial baseline snapshot:** 17 December 2026  
**P-58 register/interoperability refresh:** 19 December 2026  
**Status:** Desk research leads only. No outreach, demo, API test, pricing verification or partnership is claimed.

| Organization / product | Publicly evidenced category or claim | Potential relevance | What must be verified |
|---|---|---|---|
| Ethio telecom / Telebirr | NBE lists as commercialized payment instrument issuer. | Wallet and merchant/payment ecosystem participant. | APIs, merchant flows, partner eligibility, fees, settlement, consent and technical docs. |
| Safaricom Ethiopia / M-PESA | NBE lists as commercialized payment instrument issuer. | Wallet ecosystem and possible merchant/provider connection. | APIs, use cases, partner requirements, fees, limits and data access. |
| Kacha DFS | NBE lists as commercialized payment instrument issuer. | Wallet ecosystem participant. | Integration availability, commercial terms, supported flows and sandbox. |
| Yaya Payment Instrument Issuer | NBE lists as commercialized payment instrument issuer. | Wallet ecosystem participant. | Integration availability and exact product capabilities. |
| EthSwitch | NBE lists as National Switch Operator; World Bank profile describes national switch infrastructure. | National interoperability / instant payment infrastructure. | Access model for fintechs, participant sponsorship, scheme rules, API availability and certification. |
| Premier Switch Solution | NBE lists as switch operator. | Payment switching ecosystem. | Current service scope, licensing boundaries and NEXAPAY eligibility. |
| ArifPay | NBE lists as POS & payment gateway operator. | Merchant payment acceptance and gateway integration lead. | Exact services, license scope, API docs, sandbox, payout and settlement. |
| Chapa | NBE lists as a commercialized PSO; public developer docs describe transaction initialization, direct charges and split payments. | Merchant payment-acceptance provider; potentially relevant as a source system only if merchant exports/read-only access are available. | Exact merchant statement/export fields, read-only access, third-party authorization, pricing terms, settlement evidence, refunds/reversals and onboarding. Public payment APIs do not prove read-only reconciliation access. |
| StarPay | NBE lists as payment gateway operator. | Merchant gateway lead. | Exact services, APIs, partner onboarding, pricing and settlement. |
| AddisPay | Public API v2 reference lists order creation, payment initiation, customer withdrawal, refund, reversal, order/receipt details and payment-status checks. | Merchant payment-acceptance provider; possible source system only if read-only transaction/settlement exports and merchant authorization are confirmed. | Legal entity/license, merchant statement/export fields, third-party read-only access, source freshness, contract, sandbox, security and settlement. Payment endpoints are not proof of a reconciliation-data API. |
| AfroPay | Public website advertises collection, payouts, merchant tools and developer APIs; site states it is NBE licensed. | Potential merchant and payout integration lead. | Confirm exact legal entity and NBE license record; verify every advertised flow, API, sandbox and partner eligibility. |
| PayNow | Public website advertises a unified payment API and claims NBE licensing. | Potential checkout integration lead. | Confirm legal entity/license/category in NBE primary register; validate payment methods, fees, settlement, API and service reliability. |

## P-73 additional merchant-software evidence

| Arif Merchant | ArifPay's official merchant app page advertises transaction log download, settlement reports, sales dashboard, multi-store and employee permissions. | Strong provider-specific substitute for ArifPay merchants. | Determine whether data is limited to ArifPay, whether cross-provider statements can be imported, export formats and third-party rights. |
| M-PESA Business Ethiopia | Official app listing advertises money-in/money-out statements, business trends, multiple business numbers and employee profiles. | Strong provider-specific visibility for M-PESA merchants. | Confirm statement export formats, settlement semantics and whether any third-party access is permitted; no cross-provider access inferred. |
| Ethiopos | Official product page advertises POS, inventory, expenses, branches, multi-method payments, cashier close, reports and exports. Published plans: ETB 13,500–33,500/year. | Broad local POS/accounting substitute. | Verify actual provider integrations and cross-provider transaction/settlement matching; prices and plan limits may change. |
| Suke | Official product page advertises offline-first POS/business management, QR linked to merchant bank/Telebirr, reports/exports, multi-branch and accounting. Published plans: ETB 399–960/month. | Broad local business OS and QR substitute. | Verify provider coverage, statement access and whether it matches transactions across independent providers. |
| JijigaPOS | Official pricing page advertises POS, inventory, Telebirr/cash, tax reports, expenses, staff and multi-location. Published plans: ETB 1,500–7,900/month. | Broad local POS/business-management substitute. | Verify provider coverage, data export and cross-provider reconciliation; prices and plan limits may change. |
| Yegna POS | Official feature page advertises POS, e-invoicing, returns, shifts/cash-up, mixed payments and payment-method reports. | Strong local end-of-day/payment-method reporting substitute. | Verify whether it supports transaction-level evidence from independent providers, not only totals recorded at checkout. |

## Initial market interpretation

- Domestic wallet interoperability and QR standardization are already part of Ethiopia's regulated payment ecosystem. NEXAPAY should build on authorized infrastructure rather than claim to replace it.
- Payment gateways may simplify merchant checkout but do not necessarily provide account aggregation, universal balance access, payment initiation across all banks, or a full financial operating system.
- A differentiated product may emerge in user experience, merchant reconciliation, consented insights, workflow automation and customer protection—but only after customer discovery proves the problem and partner diligence proves feasibility.
- The market is active. The project must validate its differentiation against existing wallets, bank apps, gateways and merchant systems rather than assume the category is empty.

## Source links
- NBE PII/PSO register: https://nbe.gov.et/payment-instrument-issuers-system-operators/
- World Bank EthSwitch profile: https://fastpayments.worldbank.org/node/457
- AddisPay developer portal: https://devportal.addispay.et/
- AfroPay: https://afropays.co/
- PayNow: https://www.paynow.et/

## Due diligence scorecard (complete per provider)
- Legal entity and exact NBE license/category:
- Product(s) and supported payment methods:
- API documentation and version:
- Sandbox access:
- Account information access (yes/no/unknown):
- Payment initiation (yes/no/unknown):
- Collection / payout / refund / reversal:
- Settlement account and timing:
- Authentication / consent model:
- Data processing / retention:
- Security audit / certifications:
- Fees / limits / minimum volume:
- SLA / support / incident handling:
- Contract / onboarding / approval:
- Evidence date and reviewer:
- Decision / next action:


## P-58 — NBE register and interoperability refresh (19 December 2026)

The live NBE register snapshot lists the following relevant entities and displayed statuses:

| Register category | Commercialized | Pilot phase | Revoked |
|---|---|---|---|
| Payment instrument issuers | Telebirr; Kacha; M-PESA; Yaya | Vitabirr; ToloPay | — |
| Payment system operators | EthSwitch; Premier Switch; ArifPay; Chapa; SantimPay; AddisPay; YagoutPay; FenanPay; StarPay | PawaPay; Cashflow; LakiPay; BirrLink; KisPay; Timeless Pay; AfroPay; Beqelal; EPay; FinPay; AdmasPay | Sunpay |

NBE's live page places FinPay and AdmasPay under the PSO heading but shows license numbers with the `NPS-PII` prefix; clarify with NBE/counsel before relying on category. Status is copied from the regulator's live page as accessed 19 December 2026; it does not prove actual service availability, API access, third-party data rights, partnership eligibility, fees or SLA.

EthSwitch's published FY 2025/26 results report 387 million interoperable transactions worth ETB 1.26 trillion, including 3.9 million POS and 551.5 thousand ETHQR transactions. The network's P2P migration to EthioPay IPS is reported complete. ENA separately reports the EthioPay rollout and strategic initiatives including an Interoperable Merchant Portal and National Payment Gateway. Treat these as network/provider-level developments, not evidence that NEXAPAY can connect or that merchant-side cross-provider reconciliation is unsolved.

**Updated competitive implication:** The possible NEXAPAY wedge is not payment interoperability itself. It would need to prove a distinct merchant-controlled cross-provider reconciliation/exception workflow that complements, rather than duplicates, provider and national-switch reporting. Customer interviews remain waived for now and demand is unvalidated; no provider outreach or API test is claimed.


## P-60 — Provider diligence priority after P-58 register refresh

The following is a research order, not a partner endorsement or contact authorization:

1. **EthSwitch (commercialized National Switch Operator):** first diligence target because its public statements describe EthioPay IPS, an Interoperable Merchant Portal and a National Payment Gateway rollout. Establish what is live, who can use it, whether transaction/settlement exports exist, and whether independent read-only access is permitted.
2. **Commercialized payment gateways/PSOs:** ArifPay, Chapa, SantimPay, AddisPay, YagoutPay, FenanPay and StarPay. Confirm exact legal entity, product scope, data fields, merchant export options, third-party rights, fees and onboarding requirements.
3. **Commercialized PIIs:** Telebirr, Kacha, M-PESA and Yaya. Ask whether merchants can obtain transaction/settlement statements and authorize a third-party read-only workflow.
4. **Premier Switch:** assess participant/sponsor model and whether its services add relevant merchant reporting beyond EthSwitch's national infrastructure.
5. **Pilot-phase entities:** AfroPay and others shown as pilot phase are not prioritized for production dependency until current status and permitted activity are verified.
6. **PayNow:** not located by name in the NBE live register snapshot dated 19 Dec 2026. Verify exact legal entity and regulatory category before relying on public claims; absence from this page is not a finding of unlicensed activity.

No provider has been contacted. The tracker records only regulator-page status and all entries remain `Not contacted`. Do not send outreach, share data or request credentials until the founder authorizes external contact and legal/privacy controls are confirmed.


## P-72 public API and pricing evidence refresh — 19 December 2026

- AddisPay's public API reference was checked. It exposes payment-oriented operations and transaction details/status endpoints. No endpoint was called and no credentials were used.
- Chapa's public developer documentation was checked for transaction initialization/direct charge/split-payment flows. Its pricing page displays 2% domestic and 1% international per successful transaction, subject to change and special-volume terms. This is not a NEXAPAY data-access price or quote.
- EthSwitch's 23 October 2026 CBE discussion and ENA's 11 December 2026 report support that the Interoperable Merchant Portal is an initiative being discussed/rolled out. Current operational availability and third-party access remain unknown.
- Source IDs SRC-018–SRC-021 are in SOURCE_REGISTER.md. No provider contact, sandbox use, API call or data exchange occurred.


## P-73 competitor evidence update — 19 December 2026

Arif Merchant and M-PESA Business publicly advertise provider-specific transaction statements/logs and settlement reporting. Ethiopos, Suke, JijigaPOS and Yegna POS publicly advertise broad POS, reporting, payment-method and/or close-out features. See SRC-022–SRC-027.

This materially raises the differentiation bar. A generic merchant dashboard, POS, end-of-day cash-up, payment-method totals or provider-specific statement viewer is not a sufficient NEXAPAY wedge. A neutral transaction-level workflow across at least two independent provider systems remains only a hypothesis; no evidence yet establishes that it is unsolved or commercially valuable.
