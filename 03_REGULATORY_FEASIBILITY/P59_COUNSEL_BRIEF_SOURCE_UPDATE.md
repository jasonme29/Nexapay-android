# P-59 — Ethiopian Counsel Brief and Regulatory Issue-Map Refresh

**Document ID:** NXP-LGL-003 v0.1  
**Date:** 19 December 2026  
**Status:** Completed document preparation; no counsel engagement or legal opinion.

## 1. Purpose

Update the counsel engagement materials after P-58's official-source refresh and reconcile older pre-prototype wording with D-027. This is not legal advice and does not determine NEXAPAY's regulatory classification.

## 2. Controlling factual baseline

- D-027 separately approved a bounded offline, local, in-memory synthetic P-11 allocation prototype. That prototype is complete and verified within its scope.
- No real merchant/customer financial data, provider API, bank/wallet access, payment initiation, custody, settlement execution, production backend, pilot or production is authorized.
- Stage 1 customer demand remains unvalidated; merchant interviews are waived for now under D-013.
- No Ethiopian lawyer or firm has been contacted or retained. No fee, engagement or regulator outreach has been approved.

## 3. P-58 legal-source observations for counsel

### Personal Data Protection Proclamation No. 1321/2024
- Ministry of Justice lists the proclamation as in force.
- Federal Negarit Gazette text: Articles 18–20 concern data-transfer principles/conditions; Article 21 addresses safeguards before cross-border transfer; Article 22 addresses data sovereignty.
- Article 22(1) states locally collected/obtained personal data must be stored on a server/data centre located in Ethiopia.
- Article 22(3) requires prior Authority approval for cross-border transfer of sensitive personal data.

Counsel must verify current consolidated text and interpret definitions, roles, lawful bases, exceptions, data categories, transfer routes, backups, telemetry, support access, subprocessors and Authority requirements.

### NBE register
- Current live-page snapshot: 6 PIIs and 21 PSOs.
- Displayed statuses include commercialized, pilot phase and revoked.
- FinPay and AdmasPay appear under the PSO heading but show license numbers with an NPS-PII prefix; request clarification rather than assume classification.
- A register entry does not establish API access, partnership eligibility, permission for NEXAPAY to process data or scope of a provider's license.

### EthioPay / National Payment System
EthSwitch reports 387 million interoperable transactions worth ETB 1.26 trillion in FY 2025/26 and completion of P2P migration to EthioPay IPS. This supports a market fact: interoperability is an established national ecosystem capability. It does not prove NEXAPAY access or determine whether a merchant-facing read-only reconciliation tool is regulated.

### NDPS status discrepancy
NBE's current BRIDGE 2030 page labels NDPS 2026–2030 as draft, while ENA reported a launch in December 2025. Counsel should identify the operative legal instruments and distinguish a policy launch from binding legal requirements.

## 4. Required additions to counsel's written scope

1. Provide a current consolidated legal register and identify later amendments, directives, Authority decisions and binding guidance.
2. Analyze NEXAPAY's proposed read-only ingestion, normalization, matching, exception reporting and export workflow under the current PSO/PII definitions and ONPS/02/2020, ONPS/10/2025 and other applicable instruments.
3. Distinguish ordinary software, payment application/solution services, payment processing, merchant acquiring, aggregation, outsourcing and participation in payment rails.
4. Determine whether provider-export ingestion, merchant-authorized API access, webhook receipt, balance display, payment/refund instructions or provider-facing reconciliation each changes the classification.
5. Provide a field-level controller/processor and lawful-basis matrix for merchant, employee, payer, payee and provider data.
6. Interpret PDP Articles 18–22 against primary storage, backups, logs, analytics, telemetry, email, AI services, remote support and foreign control-plane access.
7. Identify the exact conditions for lawful cross-border transfer, including sensitive data and any Authority approval.
8. Identify required NBE engagement, licensed-partner arrangements, outsourcing approvals, provider contracts and security obligations.
9. Provide separate go/conditional-go/no-go conclusions for (a) synthetic prototype (historically approved under D-027), (b) manual handling of real merchant data, (c) provider integration, (d) regulated financial activity and (e) production.
10. Explain the legal consequences of the current NBE register classification discrepancy for FinPay and AdmasPay, if relevant to any potential diligence.

## 5. Engagement controls

- Candidate shortlist remains desk research only.
- No firm has been contacted; no conflict check or fee quote exists.
- Do not share real data, credentials, API keys or confidential provider records.
- No engagement, payment or instruction to contact NBE/providers is authorized by this document.
- The founder should compare a fixed-fee written proposal and approve the selected engagement separately.

## 6. Limitations and boundary

This is an internal document-preparation artifact, not a legal opinion, regulator determination, compliance certification or evidence of counsel engagement. P-58 public-source findings are dated observations and require counsel verification.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, provider integration, payment initiation, custody, settlement execution, funds movement, pilot or production.
