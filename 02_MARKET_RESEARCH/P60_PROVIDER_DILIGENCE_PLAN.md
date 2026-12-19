# P-60 — Provider Diligence Plan and Outreach Pack Refresh

**Document ID:** NXP-MKT-002 v0.1  
**Date:** 19 December 2026  
**Status:** Prepared for future controlled outreach; no provider contacted.

## 1. Purpose

Convert P-58's current NBE register and EthioPay findings into a disciplined provider-diligence order and update the questionnaire/tracker. This is preparation only; no outreach is authorized or claimed.

## 2. Priority order

### Tier 1 — EthSwitch
NBE's register lists EthSwitch as a commercialized National Switch Operator. EthSwitch's FY 2025/26 statements report 387 million interoperable transactions and a completed P2P migration to EthioPay IPS. ENA reports an Interoperable Merchant Portal and National Payment Gateway rollout.

Ask first whether the Merchant Portal is operational or still rolling out, what merchant functions it provides, whether it supports transaction/settlement exports and exception handling, and whether a third-party read-only integration is permitted. Confirm the exact participant/sponsor and commercial model.

### Tier 2 — Commercialized payment gateways / PSOs
ArifPay, Chapa, SantimPay, AddisPay, YagoutPay, FenanPay and StarPay are displayed as commercialized in the NBE register snapshot. Verify exact legal entity, current status, merchant coverage, statement/export functions, API scope, third-party authorization, data location, security, fees, SLA and onboarding.

### Tier 3 — Commercialized payment instrument issuers
Telebirr, Kacha, M-PESA and Yaya are displayed as commercialized PIIs. Ask whether merchants can download transaction and settlement records and whether they permit merchant-authorized third-party read-only processing.

### Tier 4 — Premier Switch
NBE lists Premier Switch as a commercialized switch operator. Clarify its participant model and whether it provides merchant reporting/data access relevant to the proposed use case.

### Deprioritized / status clarification
- AfroPay is displayed as pilot phase, not commercialized.
- Other pilot-phase entities are not treated as production-ready integration candidates.
- PayNow was not located by name in the NBE register snapshot dated 19 December 2026. Verify its exact legal entity and current classification before relying on public marketing claims. Absence from the page is not a finding of unlicensed activity.

## 3. Questions added to outreach pack

- Is the EthSwitch Interoperable Merchant Portal live, in rollout or planned?
- Which merchants, banks, wallets and channels does it cover?
- Does it provide transaction-level data, settlement reports, fees, refunds/reversals, exceptions and downloadable exports?
- Is there an API, webhook or merchant-authorized export for third-party read-only software?
- What role must NEXAPAY occupy: software vendor, outsourced service provider, licensed participant, or merchant's contracted processor?
- What consent/authorization, revocation, data minimization, hosting, backup, cross-border, security, audit and retention conditions apply?
- What are current fees, minimum volumes, certification, SLA, support and onboarding timelines?

## 4. Tracker controls

The provider tracker now includes NBE register category, displayed status and snapshot date. All providers remain **Not contacted**. A register status is not proof of operational readiness, API availability, merchant data rights, third-party eligibility or partnership.

## 5. Governance and limitations

No provider was contacted. No email, call, API request, sandbox application, fee negotiation, data transfer or partnership representation was made. No legal advice or regulator guidance was obtained. Any external outreach requires a separate founder decision and must use official contact channels only.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, provider integration, payment initiation, custody, settlement execution, funds movement, pilot or production.


## P-72 — Public API documentation does not close read-only data diligence

P-72 reviewed public AddisPay and Chapa documentation. The visible endpoints primarily concern payment creation/initiation, customer withdrawal, refunds, reversals and transaction status/details. These do not establish an authorized merchant statement/export feed or third-party read-only access for reconciliation.

For EthSwitch, public statements describe the Interoperable Merchant Portal as a strategic initiative/discussion/rollout; general availability, eligible merchant groups, export features and third-party access remain unverified.

Keep the existing provider questions unchanged. No provider has been contacted, no endpoint called and no sandbox accessed. The tracker remains Not contacted.
