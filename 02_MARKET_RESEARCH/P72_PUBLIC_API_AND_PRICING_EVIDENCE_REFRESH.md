# P-72 — Public API Scope and Pricing Evidence Refresh

**Document ID:** NXP-MKT-005  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** PUBLIC-SOURCE DESK RESEARCH — NO API TEST OR PROVIDER CONTACT  
**Scope:** Official AddisPay, Chapa and EthSwitch public materials relevant to merchant payment and reconciliation diligence.

## 1. Findings

| Finding | Priority | Public evidence | NEXAPAY implication |
|---|---|---|---|
| P72-01 | HIGH | AddisPay's public API reference lists order creation, payment initiation, customer withdrawal, refunds, reversals, order/receipt details and payment-status checks. Chapa's public documentation describes transaction initialization, direct charges and split payments. | These public materials establish payment-processing API documentation, not an API right for NEXAPAY to retrieve merchant-authorized read-only transaction/settlement datasets across providers. Do not treat payment-status endpoints as statement/export access. |
| P72-02 | MEDIUM | Chapa's public pricing page displays 2% per successful domestic transaction and 1% per successful international transaction, with caveats for changes and special large-volume pricing. | Record as a dated public display only. It is a payment-acceptance price, not a NEXAPAY integration fee, read-only data fee, negotiated offer or guaranteed current merchant rate. |
| P72-03 | MEDIUM | EthSwitch's 23 October 2026 article describes discussions with CBE about advancing EthioPay use cases including an Interoperable Merchant Portal. ENA's 11 December 2026 report describes the portal and National Payment Gateway as initiatives being rolled out. | Public sources show strategic activity, but do not establish that the portal is generally live, which merchants can access it, its actual reconciliation features, exports or third-party access model. Status remains UNKNOWN pending direct confirmation. |

## 2. Evidence classification

- AddisPay developer documentation: public provider documentation exists; API scope is visibly payment-oriented. No credentials were used and no endpoint was called.
- Chapa developer documentation: public provider documentation exists; the reviewed endpoints are payment initiation/direct charge/split-payment flows. No credentials were used and no endpoint was called.
- Chapa pricing: provider-published public rate display, subject to provider terms and change; not independently verified by a quote or transaction.
- EthSwitch merchant portal: public statements report discussions/rollout; operational availability and third-party access remain unverified.

## 3. Required diligence questions retained

For each provider, separately verify:
1. Merchant transaction and settlement statement availability.
2. Read-only export/API/webhook access and supported fields.
3. Merchant authorization and third-party software-vendor eligibility.
4. Refund/reversal/fee/settlement semantics and source freshness.
5. Data hosting, subprocessors, retention and security requirements.
6. Commercial fees, minimum volumes, SLA and onboarding.
7. Whether the proposed reconciliation-only use is contractually permitted.

## 4. Boundary

This refresh uses public documentation only. No account was created, credentials requested, API endpoint called, sandbox accessed, provider contacted or transaction initiated. No legal classification or partnership eligibility is inferred.

D-013 and D-023 remain controlling. Provider outreach requires a separate explicit founder decision; no real-data processing, integration, payment initiation, pilot or production is authorized.
