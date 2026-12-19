# NEXAPAY — Initial Ethiopian Regulatory Issues Map

**Status:** Preliminary issue-spotting only — NOT legal advice, legal opinion, license determination or regulator guidance.  
**Initial research date:** 17 December 2026; **P-58 source refresh:** 19 December 2026  
**Required reviewer:** Qualified Ethiopian financial-services counsel; regulator/provider confirmation where needed.

## 1. Why this workstream is a hard gate

NEXAPAY's blueprint includes account aggregation, payment instructions, wallet-like features, merchant acquiring, conditional payments, savings, remittance/FX, QR and automated financial actions. These activities may be treated differently under Ethiopian law. Calling the product a “technology platform” does not determine its legal classification. The actual flow of funds, contractual role, custody, control, data access, marketing and operational responsibilities matter.

## 2. Primary regulatory source identified

### ONPS/10/2025 — Payment Instrument Issuer Amendment
NBE's official PDF states the amendment entered into force on 12 May 2025 and amends the PII directive ONPS/09/2023.

Key provisions visible in the official text include:
- Minimum paid-up capital of ETB 100 million for a payment instrument issuer (PII), subject to the directive's exact scope and transitional provisions.
- Electronic-money transactions greater than ETB 5,000 require two-factor authentication.
- Level 2 account daily electronic balance limit: ETB 150,000.
- Level 2 aggregate daily transaction limit: ETB 300,000, including P2P payments.
- Level 2 daily P2P transfer limit: ETB 75,000.
- Person-to-merchant daily electronic-account payment limit, including mobile banking through standardized Ethiopian QR: ETB 250,000.
- Wallet-to-wallet interoperability through the national switch or another licensed switch operator.
- QR issuers must use the Ethiopian Interoperable Payment QR standard and ensure interoperability through the National Switch.
- Financial institutions providing payment and digital financial services must participate in the instant payment system operated by the national switch.
- Bank-to-wallet and wallet-to-bank transfer services require risk controls including two-factor authentication, real-time KYC validation (including recipient full name), recipient identity visibility and risk-based transaction limits.
- Payment instrument issuers must conduct a system security audit every six months by the relevant government authority and submit results to NBE.

**Critical interpretation caution:** These are provisions of a directive governing payment instrument issuers and specified financial institutions. They must not be indiscriminately applied to every software vendor, nor should NEXAPAY assume it is outside scope. A qualified legal analysis must classify each activity and entity role.

Official source: https://nbe.gov.et/wp-content/uploads/2025/05/ONPS102025-Oversight-of-the-Natioanl-Payment-System-Licensing-and-Authorization-of-Payment-Instrument-Issuer-Amendment-Directive.pdf

## 3. Activity-by-activity questions for counsel

| Proposed activity | Regulatory question | Safe design posture pending advice |
|---|---|---|
| Display balances from multiple institutions | Does accessing, aggregating or displaying account information require authorization, provider agreement or a particular legal basis? | No scraping, credential sharing or unauthorized access. Do not promise universal connectivity. |
| Prepare payment instructions | At what point does NEXAPAY become a payment initiator, agent, PSP or outsourced service provider? | User confirmation; route only through authorized provider channels. |
| Execute transfers | Which licensed entity must initiate, process, clear and settle the payment? | Do not hold or settle funds. No live execution until written legal and partner clearance. |
| Store value / issue wallet balance | Would this constitute issuance of a payment instrument/e-money? | Do not issue stored value or imply a NEXAPAY wallet until licensed model is approved. |
| Conditional/escrow payments | Does the feature constitute custody, escrow, deposit-taking or another regulated activity? | NEXAPAY must not hold customer funds; investigate authorized third-party arrangements. |
| QR payment acceptance | Which scheme, participant and technical requirements apply? | Use the Ethiopian interoperable QR standard through approved participants. |
| Merchant gateway / acquiring | What license/partner role is required for acquiring, payment gateway, collection, payout and settlement? | Integrate only with appropriately licensed providers and clearly disclose roles. |
| Transaction categorization / AI insights | What privacy, consent, data protection, outsourcing and automated-decision obligations apply? | Minimize data; transparent purpose; human review and correction; no sensitive data collection without need. |
| Savings and investment access | Does the feature cross into deposit-taking, investment advice, securities distribution or capital-market activity? | Start with budgeting/goals only; regulated products only via authorized partners after advice. |
| Cross-border remittance / FX | What foreign-exchange, remittance, AML/CFT, sanctions and corridor approvals apply? | Exclude live cross-border money movement until country/corridor clearance. |
| Family/minor accounts | What guardianship, consent, privacy and consumer-protection rules apply? | No minor financial accounts until counsel confirms rules. |
| Financial Autopilot | What rules govern mandates, recurring instructions, authentication, cancellation, liability and records? | No autonomous transfer execution; granular mandate and user confirmation for each action until approved. |

## 4. PII capital threshold — avoid a misleading conclusion

The ETB 100 million minimum paid-up capital in ONPS/10/2025 is a PII requirement. It does **not** establish that a software-only vendor or every technology startup must have ETB 100 million capital. Conversely, describing a service as software does not exempt an entity if its actual activities fall within regulated categories. The operating model must be mapped to the relevant laws and directives.

## 5. Questions requiring formal written answers

1. Which activities in the NEXAPAY blueprint fall within PII, payment system operator, payment gateway, payment agent, financial institution outsourcing or other regulated categories?
2. Can NEXAPAY operate as a non-custodial technology provider under a written contract with licensed institutions? What approval/notification/outsourcing conditions apply?
3. Can it lawfully obtain account information, transaction history or balances from banks and wallet issuers? Through which channels and consents?
4. Which party is legally responsible for payment initiation, customer authentication, settlement, refunds, complaints and dispute handling?
5. What licensing/approval route applies to conditional payment/escrow?
6. What requirements apply to merchant acceptance, QR, acquiring and payout?
7. What data protection, localization, retention, cross-border transfer, cybersecurity and incident reporting rules apply?
8. What AML/CFT, KYC, sanctions screening and suspicious-transaction obligations apply to each entity role?
9. What requirements apply to financial advice, savings, investment and cross-border FX/remittance features?
10. What regulatory approvals, audits, capital, governance, fit-and-proper, business-continuity and consumer-protection rules apply?

## 6. Interim product restrictions

Until legal advice and partner confirmation are documented:
- No customer funds are held, pooled, safeguarded or represented as held by NEXAPAY.
- No live payment initiation, wallet issuance, acquiring, escrow, remittance or FX service is launched.
- No bank/wallet credentials are collected or stored.
- No production API integration is attempted without provider authorization.
- No claim is made that NEXAPAY is licensed, approved, certified or partnered.
- Prototype and test data must be synthetic; no real customer financial data.
- All money movement remains under the control of the appropriately authorized provider.

## 7. Evidence needed to close this workstream

- Written legal memorandum mapping each feature/activity to applicable law and required authorization.
- Current consolidated legislation/directive register.
- Written NBE clarification where interpretation remains uncertain.
- Written partner role, API scope and outsourcing/approval confirmation.
- Approved customer disclosures, terms, complaints and dispute model.
- Documented compliance, security and operational controls.

This document is an issue list for counsel, not a substitute for legal review.

## P-58 source refresh — 19 December 2026

- The Ministry of Justice lists Personal Data Protection Proclamation No. 1321/2024 as **In Force**. The Federal Negarit Gazette text includes Article 22(1) local-storage requirements for locally collected/obtained personal data and Article 22(3) prior Authority approval for cross-border transfer of sensitive personal data; Articles 18–21 address transfer conditions and safeguards. Qualified counsel must interpret application to NEXAPAY's actual roles, data categories, backups, logs, support access and subprocessors.
- The current NBE live register displays 6 PIIs and 21 PSOs. The displayed categories include commercialized, pilot-phase and revoked entries. This is a time-stamped public-register observation, not confirmation of API access or NEXAPAY eligibility. FinPay and AdmasPay appear under the PSO heading with license numbers prefixed NPS-PII; clarify directly rather than infer their classification.
- EthSwitch reports 387 million interoperable transactions worth ETB 1.26 trillion for FY 2025/26 and completed P2P migration to EthioPay IPS. National interoperability and QR should not be presented as NEXAPAY-created capabilities.
- NBE's current NDPS page labels BRIDGE 2030 / NDPS 2026–2030 as draft despite ENA's launch announcement in December 2025; formal status remains to be confirmed.

**Updated gate:** The bounded synthetic P-11 prototype is separately approved and completed under D-027. This does not authorize real data, provider integration, payment initiation, custody, settlement execution, production backend, pilot or production. No legal opinion or NBE clarification has been obtained.
