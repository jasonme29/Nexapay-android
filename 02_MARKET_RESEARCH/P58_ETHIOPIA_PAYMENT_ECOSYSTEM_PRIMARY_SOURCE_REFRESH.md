# P-58 — Ethiopia Payment Ecosystem Primary-Source Refresh

**Document ID:** NXP-MKT-001 v0.1  
**Date:** 19 December 2026  
**Stage:** Stage 2 market research / Stage 3 legal-source issue spotting  
**Status:** Completed desk research; no outreach or legal opinion.

## 1. Executive summary

A refresh of official and primary sources confirms that Ethiopia's payment ecosystem has advanced materially. NBE's live register displays 6 payment instrument issuers and 21 payment system operators. EthSwitch reports 387 million interoperable transactions worth ETB 1.26 trillion in FY 2025/26, and the migration of P2P transfers to EthioPay IPS is reported complete. The Ministry of Justice lists the Personal Data Protection Proclamation No. 1321/2024 as in force.

These facts weaken any positioning that NEXAPAY is creating wallet interoperability, instant payments or national QR. They do not prove that the merchant reconciliation problem is solved, nor that NEXAPAY can access provider data.

## 2. NBE live register snapshot

As accessed 19 December 2026, the NBE page displayed:

### Payment instrument issuers
| Status | Entities |
|---|---|
| Commercialized | Ethiotelecom / Telebirr; Kacha Digital Financial Services; Safaricom Ethiopia / M-PESA; Yaya Payment Instrument Issuer |
| Pilot phase | Vitabirr Financial Services; ToloPay Financial Technology |

### Payment system operators
| Status | Entities |
|---|---|
| Commercialized | EthSwitch; Premier Switch Solution; ArifPay; Chapa; SantimPay; AddisPay; YagoutPay; FenanPay; StarPay |
| Pilot phase | PawaPay; Cashflow; LakiPay; BirrLink; KisPay; Timeless Pay; AfroPay; Beqelal; EPay; FinPay; AdmasPay |
| License revoked | Sunpay Financial Solutions |

**Register caveat:** The NBE page places FinPay and AdmasPay beneath the PSO heading but displays license numbers prefixed `NPS-PII`. This apparent category discrepancy requires direct NBE/counsel clarification. The snapshot is a regulator webpage observation, not verification of operational activity, current product features or API availability.

## 3. Interoperability and payment volume

EthSwitch's FY 2025/26 published results report:
- 387 million interoperable transactions;
- ETB 1.26 trillion combined value;
- P2P: 242.6 million transactions / ETB 1.06 trillion;
- ATM: 131.5 million / ETB 189.2 billion;
- POS: 3.9 million / ETB 10.7 billion;
- ETHQR: 551.5 thousand / ETB 6.8 billion.

EthSwitch also reports that financial institutions' P2P traffic was migrated onto EthioPay IPS and that the EthioPay brand was officially launched. ENA's 11 December 2026 report separately describes an Interoperable Merchant Portal and National Payment Gateway as initiatives being rolled out. These statements are attributed to EthSwitch/ENA; they do not establish NEXAPAY participation, open API rights, direct access or commercial eligibility.

## 4. Strategy status discrepancy

NBE's live BRIDGE 2030 page still labels the 2026–2030 National Digital Payments Strategy as a draft. ENA reported that the NDPS 2026–2030 and IPS launched on 9 December 2025. Record the launch announcement as reported, but do not state that NBE has published a final strategy instrument until the formal status is clarified.

## 5. Personal Data Protection Proclamation

The Ministry of Justice law listing identifies Proclamation No. 1321/2024 and marks it **In Force**. The Federal Negarit Gazette text includes:
- Article 18: principle and conditions for data transfer;
- Article 21: safeguards prior to cross-border transfer;
- Article 22(1): controllers/processors must ensure locally collected or obtained personal data is stored on a server/data centre in Ethiopia;
- Article 22(3): prior Authority approval is required for cross-border transfer of sensitive personal data.

This is a source summary, not legal advice. Qualified Ethiopian counsel must interpret definitions, scope, lawful bases, exceptions, controller/processor roles, sensitive data, backups, subprocessors, remote support access and transfer conditions against NEXAPAY's actual data flows.

## 6. NEXAPAY implications

1. Do not describe wallet interoperability, national instant payments or Ethiopian interoperable QR as NEXAPAY inventions.
2. Do not build another generic wallet, payment gateway or POS on the assumption that the market is empty.
3. Keep the only plausible initial merchant hypothesis narrow: a neutral, merchant-controlled cross-provider close-out and exception workflow that connects merchant sales records with authorized evidence from multiple channels.
4. Test whether this workflow adds value beyond existing provider dashboards, national-switch reconciliation and merchant portal initiatives.
5. Do not claim any provider offers NEXAPAY API access, read-only account/settlement data, sandbox, merchant authorization or commercial partnership. No outreach or API test has been performed.
6. Treat data localization and transfer rules as material design constraints before selecting hosting, backup, analytics, support, email or AI vendors.

## 7. Open questions

- Which exact merchant systems and provider dashboards already produce consolidated reports?
- Can merchants obtain consistent, exportable transaction and settlement evidence from each provider?
- What merchant authorization and third-party access models are permitted by each institution?
- Does EthSwitch's Interoperable Merchant Portal provide reconciliation, exception handling or reporting relevant to the proposed wedge?
- What are the current fees, settlement timing, export formats, support SLAs and commercial onboarding requirements?
- How does PDP 1321/2024 apply to each data category, storage location, backup, remote support and subprocessor flow?
- What is the final formal status and operative version of NDPS 2026–2030?

## 8. Evidence and limitations

Sources SRC-011–SRC-017 are recorded in `SOURCE_REGISTER.md`. The refresh did not include customer interviews, merchant observations, provider outreach, API tests, pricing checks, legal advice or regulator guidance. It does not establish customer demand, provider eligibility, legal classification or launch feasibility.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs. No real data, integrations, payment initiation, custody, settlement execution, funds movement, pilot or production.
