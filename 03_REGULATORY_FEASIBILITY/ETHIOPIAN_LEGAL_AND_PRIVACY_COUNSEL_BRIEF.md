# NEXAPAY — Ethiopian Legal and Privacy Counsel Brief

**Document ID:** NXP-LGL-001  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** UPDATED AFTER P-58 SOURCE REFRESH — DRAFT FOR QUALIFIED ETHIOPIAN COUNSEL; NOT A LEGAL OPINION  
**Related:** NXP-REV-001; NXP-CLP-001; D-020; D-021  
**Authorization:** Desk research and counsel-question preparation only. The bounded offline synthetic P-11 prototype was separately approved under D-027 and completed. No real-data processing, live provider integration, payment initiation, custody, settlement execution, pilot or production is authorized.

## 1. Purpose and requested engagement

This brief defines a narrow legal review engagement for the proposed NEXAPAY first product wedge: a merchant-facing software tool that records expected sales, accepts merchant-supplied transaction/settlement exports, compares records, identifies discrepancies and produces reconciliation reports.

The bounded synthetic P-11 prototype is already authorized and completed under D-027. The founder needs a written, reasoned Ethiopian legal/privacy assessment before any real-data pilot, provider integration, regulated activity or production decision. This document is a question brief, not a conclusion about NEXAPAY's legal status.

**Requested deliverable:** a dated written memorandum from qualified Ethiopian counsel, identifying applicable laws and current amendments, legal classification of each proposed activity, conditions and approvals, data-protection obligations, unresolved facts, and a clear go / conditional-go / no-go recommendation for the exact workflow described below.

Counsel should independently verify the current consolidated legal position as of the date of the opinion. The links below are starting points, not an exhaustive legal register.

## 2. Proposed first-wedge workflow for classification

The following is a proposed future real-data workflow for legal classification; it is not currently authorized for operation. The separately approved synthetic prototype does not ingest real merchant or provider data.

The current product hypothesis is deliberately narrow:

1. A merchant creates a business workspace and records sales totals or individual sale records.
2. The merchant manually uploads a supported CSV export from its own records or a payment provider, or enters records manually.
3. NEXAPAY parses and normalizes those records.
4. A deterministic rules engine compares merchant-recorded sales with uploaded transaction/settlement records.
5. The system flags possible unmatched, duplicate, amount-mismatched, fee, refund, reversal or pending-settlement items.
6. A merchant-authorized user reviews and resolves exceptions.
7. The system produces a reconciliation / close-out report and allows export.

### Intended first-wedge exclusions

The proposed tool does not:
- Initiate, authorize, route, process, clear or settle a payment.
- Accept payments from a payer on behalf of a merchant.
- Acquire merchants or deploy payment terminals.
- Hold, pool, safeguard, transfer or control customer or merchant funds.
- Issue a wallet, stored value, payment instrument or account.
- Provide remittance, foreign exchange, lending, savings or investment services.
- Log in to bank or wallet accounts, scrape credentials or bypass provider access controls.
- Connect to a live provider API in the first proposed prototype.
- Make autonomous financial decisions or move money.
- File taxes or represent itself as a tax/accounting authority.

These are product design intentions, not a legal conclusion. Counsel must assess actual functionality, user experience, contracts, data flows, marketing, integrations and commercial arrangements—not just the labels used in this brief.

## 3. Questions requiring written legal analysis

### A. National payment system / NBE classification

1. Does the exact read-only, merchant-operated reconciliation workflow described in Section 2 fall outside the definition or licensing perimeter of a payment system operator (PSO), payment instrument issuer (PII), payment gateway, payment aggregator, payment processor or other regulated payment activity?
2. In particular, how should the breadth of ONPS/02/2020 Article 4.2—covering payment processing, merchant acquiring, POS deployment, payment aggregation and “payment applications or solutions services”—be interpreted for software that only imports merchant-authorized records and generates reports?
3. Does the answer change if the software:
   - Connects to a provider API using a merchant-granted authorization?
   - Receives transaction notifications/webhooks?
   - Displays balances or settlement status?
   - Initiates a payment or refund instruction?
   - Selects or routes among payment providers?
   - Calculates or collects a fee based on transactions?
   - Reconciles transactions for a licensed provider rather than for the merchant?
4. Which activities require an NBE license, authorization, approval, no-objection, or a licensed partner? Which activities may be provided as ordinary business software?
5. Does a partner arrangement change NEXAPAY's own classification, or could NEXAPAY still be deemed to perform a regulated function?
6. Which current versions, amendments, circulars, directives, guidelines and interpretations govern the proposed activity? Confirm whether ONPS/02/2020 has been amended, superseded or supplemented.
7. What restrictions apply to marketing language? May the product describe itself as “payment reconciliation software” or “financial management software” without implying that it processes payments?
8. What written NBE clarification or pre-application engagement should be sought before moving beyond a purely synthetic local prototype?

**Required conclusion:** a function-by-function regulatory perimeter table. Avoid a blanket statement that “software is unregulated.”

### B. Personal data protection

The proposed workflow may contain personal data even if the customer is a business. For example, transaction exports may contain a payer/payee name, phone number, account reference, staff identifier, transaction reference or other information relating to an identifiable natural person.

Counsel should address:

1. Which data fields in the proposed workflow constitute personal data and which, if any, qualify as sensitive personal data under the applicable law?
2. For each data flow, is NEXAPAY a controller, processor, joint controller or another role? Is the merchant, bank, wallet issuer or payment provider a controller or processor? Identify role changes by purpose and activity.
3. What lawful basis is available for each processing purpose? Is consent required, or could another lawful basis apply? What information must be provided to merchants, employees, payers and other data subjects?
4. What data-subject rights, access/correction/deletion procedures, objection mechanisms and response deadlines apply?
5. What processor/controller contract terms, records of processing, security measures, privacy notices and internal governance are required?
6. How should the product handle data relating to merchant employees, cashiers, bookkeepers and customers who are not direct NEXAPAY account holders?
7. What retention periods are legally required or defensible for raw uploads, normalized records, matching results, audit events, exports, backups and support records? Which records may be deleted, anonymized or retained under a legal obligation?
8. What breach assessment, notification, cooperation and recordkeeping duties apply, and to whom must notification be made?

### C. Local storage and cross-border data flows

The Personal Data Protection Proclamation contains distinct provisions addressing cross-border transfer and data sovereignty. Counsel must interpret their interaction for the actual technical architecture.

Please specifically analyze:
1. Articles 18–20: the principle and statutory conditions governing transfer to a third-party jurisdiction; counsel must verify the current text and exact sub-article requirements.
2. Article 21: safeguards prior to cross-border transfer and the Authority's power to request evidence or restrict a transfer.
3. Article 22(1): local storage of personal data collected or obtained locally.
4. Article 22(2): categories of critical personal data that may be designated for local-only processing.
5. Article 22(3): prior approval for cross-border transfer of sensitive personal data.
6. Whether storage, replication, backups, logs, telemetry, error monitoring, analytics, customer support, email delivery, remote administrator access or AI services constitute storage, processing or transfer for these purposes.
7. Whether a foreign cloud control plane, foreign support engineer, overseas subprocessor or foreign key-management service changes the legal analysis even when the primary database is in Ethiopia.
8. Whether any applicable regulations, directives, Authority decisions or implementation guidance clarify the technical meaning of local storage, processing and transfer.

**Required output:** a written interpretation and a data-location/transfer matrix for every proposed service, including country, data categories, access roles, purpose, safeguards, legal mechanism and approval status.

Do not assume that hosting the primary database in Ethiopia automatically resolves all cross-border issues. Do not assume that all personal data is categorically prohibited from any cross-border transfer. The precise statutory conditions and actual architecture must be analyzed.

### D. Other legal and business obligations

Counsel should identify any applicable requirements relating to:
- Company form, foreign ownership or investment restrictions, trade licensing and business activity codes.
- Consumer protection, unfair terms, electronic transactions and electronic records.
- Cybersecurity, cybercrime, evidence preservation and lawful access.
- AML/CFT obligations, including whether any proposed service makes NEXAPAY an accountable or reporting entity.
- Outsourcing, cloud services and third-party risk where a licensed financial institution is a customer or partner.
- Intellectual property, provider terms, confidentiality and use of transaction data.
- Tax and invoicing obligations for a SaaS service.
- Employment and access-control implications for merchant staff.
- Dispute handling and allocation of responsibility for incorrect reports.

### E. Contracting and liability

1. What agreements are required between NEXAPAY and a merchant?
2. What data processing clauses and security schedules should be included?
3. What representations may NEXAPAY safely make about report accuracy, matching and settlement status?
4. How should the product distinguish source data, inferred matches, user-confirmed corrections and provider-confirmed settlement?
5. What limitations of liability, disclaimers, service levels, support commitments and dispute processes are appropriate and enforceable?
6. What contracts or permissions would be required before importing provider-generated records or using provider marks, formats or APIs?

## 4. Technical and operational facts counsel must be given

The legal opinion must be based on an accurate system description. The current architecture is provisional and must not be represented as deployed.

Counsel should receive a data-flow map that covers:
- Merchant browser/mobile device.
- NEXAPAY application and API.
- Primary database and object/file storage.
- Background jobs and queues.
- Application, security and audit logs.
- Backups and disaster recovery.
- Email, notifications and support systems.
- Monitoring, telemetry and error reporting.
- Customer support and administrator access.
- Any third-party hosting, identity, analytics, security, AI or developer services.

For every component, record:
- Provider and service name (if selected).
- Contracting entity.
- Physical data location and backup locations.
- Whether data is stored, processed, viewed or remotely accessed.
- Data categories and purpose.
- Encryption and key custody.
- Subprocessors.
- Retention and deletion behavior.
- Contractual and legal transfer mechanism, if applicable.

No provider or hosting region has been selected or approved at this stage.

## 5. Legal source register — starting points

1. **Personal Data Protection Proclamation No. 1321/2024 — Ministry of Justice record**  
   https://justice.gov.et/en/law/personal-data-protection-proclamation/  
   The Ministry of Justice record identifies the proclamation as in force. Counsel must verify the current official text and any subsequent instruments.

2. **Personal Data Protection Proclamation No. 1321/2024 — official ECA-hosted PDF**  
   https://pdp.eca.et/files/pdfs/pdp-proclamation/pdp_personal_data_protection_proclamation_No_1321_2024.pdf  
   Relevant provisions include processing principles, lawful basis, transparency, purpose limitation, data-subject rights, cross-border transfer and data sovereignty. In particular, Articles 20–22 require careful interpretation for the proposed data flows.

3. **Licensing and Authorization of Payment System Operators Directive No. ONPS/02/2020 — National Bank of Ethiopia**  
   https://nbe.gov.et/files/licensing-and-authorization-of-payment-system-operators-directive-no-onps-02l2020/  
   The official NBE document includes definitions and Article 4 licensing conditions. Article 4.2 expressly refers to payment processing, merchant acquiring, POS deployment, payment aggregation and payment applications or solutions services. Counsel must determine the current legal status and application to the exact workflow.

4. **National Payment System (Amendment) Proclamation No. 1282/2023 — NBE-hosted official PDF**  
   https://nbe.gov.et/wp-content/uploads/2023/04/National-Payment-SystemAmendement-Proclamation-No.1282-2023.pdf  
   This amended the National Payment System Proclamation. Counsel should review it together with the principal proclamation and all subsequent amendments.

5. **Licensing and Authorization of Payment Instrument Issuer (Amendment) Directive No. ONPS/10/2025 — NBE**  
   https://nbe.gov.et/files/onps-10-2025-oversight-of-the-natioanl-payment-system-licensing-and-authorization-of-payment-instrument-issuer-amendment-directive/  
   This 2025 amendment concerns the PII directive. It must not be treated as a complete statement of PSO requirements or as a universal capital requirement for all software companies.

6. **NBE payment-system directive archive**  
   https://nbe.gov.et/directives/poyment-system/  
   Use this to identify subsequent directives and amendments. Verify the current consolidated position directly with counsel and, where appropriate, the NBE.

7. **NBE licensed Payment Instrument Issuers and System Operators register**  
   https://nbe.gov.et/payment-instrument-issuers-system-operators/  
   Registry listings can help identify regulated participants; a listing does not establish API availability, partnership eligibility or permission for NEXAPAY to perform a regulated activity.

## 6. Important interpretation cautions

- ONPS/02/2020 Article 4.2 is broad enough that the proposed software's exact function and operating model require legal analysis. The exclusions in Section 2 are not, by themselves, proof that no license is needed.
- The ETB 100 million minimum paid-up capital in ONPS/10/2025 is an amendment to the payment instrument issuer directive. Do not apply it indiscriminately to a general software company or assume it is the relevant PSO capital requirement.
- The 2020 PSO directive includes its own licensing categories and capital requirements. Counsel must verify all amendments and the current regime before relying on historic figures.
- The Personal Data Protection Proclamation's local-storage, cross-border-transfer and sensitive-data provisions are distinct. Do not reduce them to “all personal data can never leave Ethiopia” or to “foreign cloud is automatically fine.”
- Data that identifies an individual in a merchant transaction record may be personal data. Do not automatically label every financial transaction field as sensitive personal data without applying the statutory categories and any Authority designations.
- A licensed partner does not automatically shield a software vendor from obligations arising from the vendor's own functions, representations, data processing or control of funds.
- This brief is not a legal opinion and cannot substitute for advice from qualified Ethiopian counsel.

## 7. Required form of counsel's conclusion

Please provide:
1. Executive conclusion: GO / CONDITIONAL GO / NO-GO for the exact reconciliation-only workflow.
2. Activity-by-activity regulatory classification table.
3. Applicable laws and current consolidated instruments, with exact provisions.
4. Controller/processor role and lawful-basis matrix.
5. Data-location and cross-border transfer analysis.
6. Required registrations, licenses, approvals, notices, contracts and policies.
7. Conditions that must be met before synthetic prototype, real-data pilot, provider integration and production—separately.
8. Unresolved facts and assumptions.
9. Recommended written questions or engagement with NBE or the Personal Data Protection Authority.
10. Counsel's name, qualification, firm, date, scope, limitations and signature.

## 8. Current project decision

No legal opinion has been obtained. No regulatory classification is confirmed. No cloud region, hosting vendor, identity provider, analytics service, AI vendor or payment provider has been selected. No P0 legal/privacy blocker is closed.

Until a written review is received and assessed:
- Do not process real merchant or customer transaction records.
- Do not connect to provider APIs or bank/wallet accounts.
- Do not initiate, route or execute payments, or hold/custody funds.
- Do not claim that NEXAPAY is licensed, approved, exempt or compliant.
- Do not expand the synthetic prototype into a production backend, persistence, network, live integration or any excluded financial functionality.

**Next action:** obtain a fixed-scope written proposal from qualified Ethiopian counsel. No firm has been contacted or retained, no fee has been approved, and no engagement or payment is authorized by this brief.


## P-58 source update — 19 December 2026

The following official-source observations must be incorporated into counsel's analysis:

1. **PDP Proclamation No. 1321/2024:** the Ministry of Justice law listing identifies the proclamation as in force. The Federal Negarit Gazette text includes Articles 18–20 on data transfer, Article 21 on safeguards before cross-border transfer, and Article 22 on data sovereignty. Article 22(1) states that locally collected or obtained personal data must be stored on a server/data centre in Ethiopia; Article 22(3) requires prior Authority approval for cross-border transfer of sensitive personal data. Counsel must interpret scope, definitions, exceptions and actual technical flows.
2. **NBE live PII/PSO register:** as accessed 19 December 2026, the register displayed 6 PIIs and 21 PSOs, including commercialized, pilot-phase and revoked entries. FinPay and AdmasPay appear under the PSO heading while their displayed license numbers use the `NPS-PII` prefix; clarify the apparent category discrepancy with NBE rather than infer classification.
3. **EthioPay / interoperability:** EthSwitch reports completion of P2P migration to EthioPay IPS and 387 million interoperable transactions worth ETB 1.26 trillion in FY 2025/26. Counsel should distinguish NEXAPAY's proposed read-only merchant recordkeeping/reconciliation from participation in payment rails, payment initiation, merchant acquiring, switching, settlement and regulated outsourcing.
4. **NDPS formal status:** NBE's current BRIDGE 2030 page labels the 2026–2030 strategy as a draft, while ENA reported its launch in December 2025. Counsel should identify the operative legal/policy instruments rather than assume the launch announcement is the final instrument.

These are source observations, not legal conclusions. Source IDs SRC-011–SRC-017 are in the project source register. The counsel engagement should require counsel to verify current consolidated law, amendments, Authority decisions and regulator interpretations as of the opinion date.
