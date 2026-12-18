# NEXAPAY — Provider Outreach Questionnaire and Templates

**Status:** Draft for founder review before sending.  
**Purpose:** Establish whether a lawful, merchant-authorized, read-only route exists for transaction and settlement records.  
**Not requested:** Payment initiation, fund movement, custody, acquiring, payouts, wallet issuance or customer-account scraping.

## 1. Outreach objective

NEXAPAY is researching a possible software tool that helps a merchant compare the merchant's own sales records with transaction and settlement records from payment providers. The first candidate workflow is read-only reconciliation and exception reporting.

No API access, partnership or eligibility is assumed. A public developer portal or system-level API description does not establish that an unaffiliated startup can access production or sandbox services.

## 2. Questions to ask

### A. Eligibility and operating model
1. Does your organization provide merchant transaction or settlement data to third-party software providers?
2. Which legal entity must contract with you: the merchant, NEXAPAY, a licensed payment service provider, or another participant?
3. Can an early-stage software company without a payment-service license participate in a read-only technical integration, if the merchant authorizes access?
4. Is access limited to existing contracted merchants, particular banks/acquirers, sectors or transaction channels?
5. Are there minimum volumes, fees, security reviews, certifications or other onboarding requirements?

### B. Data and access method
6. Is merchant-authorized, read-only access available for transaction history and settlement reports?
7. Is access provided by API, webhook, downloadable CSV/Excel/PDF, portal export or another method?
8. Which fields are available (for example: provider transaction reference, merchant reference, amount, currency, timestamp, status, fee, refund/reversal indicator, settlement date and batch/reference)?
9. Are pending, failed, reversed, refunded and settled states distinguishable?
10. What are the data latency, historical look-back period, rate limits and service availability commitments?
11. Is a sandbox available, and can it use synthetic test data?

### C. Authorization, privacy and security
12. How does the merchant grant, scope, renew and revoke authorization?
13. Does the merchant authorize each data source separately?
14. What personal or financial data is included, and can fields be minimized or masked?
15. Where are production data, backups, logs and disaster-recovery copies hosted?
16. Which subprocessors may access the data, and where are they located?
17. What restrictions apply to storing, analyzing, combining or sharing the data with the merchant's own authorized service provider?
18. What security controls, audits, incident notification and retention/deletion requirements apply?

### D. Commercial and legal terms
19. Please share the relevant API/developer documentation and current terms.
20. Is there a sandbox agreement, production agreement, data-processing agreement or merchant authorization form?
21. What are the onboarding, integration, certification and recurring fees?
22. Are there restrictions on displaying cross-provider comparisons or generating reconciliation reports?
23. Who should our legal counsel contact to confirm the permitted model?

## 3. Evidence discipline

For every response:
- Record the date, channel and provider representative's role.
- Save public documentation or written provider responses in the evidence folder only if permitted.
- Distinguish written provider confirmation from a verbal statement or sales conversation.
- Record exact eligibility conditions and limitations.
- Do not describe access as “available” until the provider confirms the specific legal entity, use case, data fields, authorization method, environment and commercial terms in writing.
- Do not send real merchant data during initial outreach.

## 4. Email template

**Subject:** Inquiry: merchant-authorized read-only transaction and settlement data for reconciliation research

Hello,

We are an Ethiopia-focused software research team exploring a read-only merchant reconciliation tool. The concept is to help a business compare its own sales records with transaction and settlement records from the payment providers it already uses.

At this stage, we are conducting feasibility research only. We are not requesting payment initiation, fund movement, custody, acquiring or access to customer accounts. We have not assumed that an API or partnership is available.

Could you please clarify whether your organization supports merchant-authorized access to transaction history and settlement data for an independent software provider, and if so:

- The eligible contracting party and onboarding requirements;
- Whether access is available through API, sandbox, webhook or merchant-authorized report export;
- The available transaction and settlement fields and status values;
- Merchant consent and revocation requirements;
- Data hosting, security, third-party use and retention restrictions;
- Technical, legal, certification and commercial requirements.

If this is handled by another team, we would appreciate being directed to the appropriate contact. We would be happy to provide a short, non-confidential description of the proposed read-only workflow.

Thank you.

NEXAPAY Research Team

## 5. Short professional message

Hello. We are researching a read-only reconciliation tool for merchants who use multiple payment channels. We would like to understand whether your organization supports merchant-authorized access to transaction and settlement records for third-party software, and what eligibility, data, security and commercial requirements apply. We are not seeking payment initiation or access to customer credentials. Could you direct us to the appropriate technical or partnership contact?

## 6. Follow-up template

Hello. I am following up on our inquiry about merchant-authorized, read-only transaction and settlement data for reconciliation research. We would appreciate confirmation of the appropriate contact or documentation covering eligibility, access method, available fields, authorization, hosting and commercial requirements. Thank you.

## 7. Provider-specific caution

- **EthSwitch / Premier Switch:** Ask about participant eligibility and whether the proposed startup model must work through a licensed participant. Do not infer direct startup access from system-level infrastructure or open-API descriptions.
- **ArifPay / AddisPay / PayNow / AfroPay:** Verify current legal entity, current regulatory status, merchant coverage, API scope and written third-party eligibility. Do not rely only on marketing claims or a developer portal.
- **Merchant's bank/acquirer:** Ask the merchant which provider actually settles the transaction, then identify the bank/provider and its official business contact route. Do not request account details from the merchant.

## 8. Outreach gate

Before sending:
- Founder approves the message and provider list.
- Use only official contact channels verified from provider websites or documents.
- Do not attach merchant data, credentials or identity documents.
- Do not promise volume, partnership or a launch date.
- Log each actual contact in `PROVIDER_OUTREACH_TRACKER.csv`.
- A blank tracker row means not contacted; never change it to contacted without evidence.
