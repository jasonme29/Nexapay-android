# NEXAPAY — Privacy Impact and Data-Flow Assessment

**Document ID:** NXP-SEC-003 | **Version:** 0.1 | **Date:** 18 December 2026  
**Status:** PRELIMINARY SCREENING — NOT A LEGAL OPINION OR COMPLETED DPIA

## 1. Purpose and scope

This preliminary assessment identifies personal-data processing likely to arise in the proposed merchant-reconciliation wedge and flags obligations requiring qualified Ethiopian privacy counsel. It also records future NEXAPAY data categories without treating them as approved for collection.

No actual data inventory, vendor contract, hosting location, transfer mechanism, lawful basis or retention schedule has been approved. No real personal data may be processed on the strength of this draft.

## 2. Proposed first-wedge data map

| Data category | Potential fields | Purpose | Minimize / control |
|---|---|---|---|
| Account identity | Name, business email/phone, authentication identifier | Access and accountability | Collect only needed fields; protect recovery data |
| Organization and access | Business name, branch, role, invitation status | Tenant and permission management | Avoid unnecessary owner identity documents |
| Sales records | Amount, currency, timestamp, internal reference, channel | Compare merchant records | Avoid customer names/contact details unless strictly necessary |
| Provider records | Transaction reference, amount, currency, status, fee, settlement reference/time | Reconciliation | Mask account identifiers; accept minimum columns |
| Import metadata | File name, digest, uploader, timestamp, parser version | Provenance and duplicate handling | Avoid storing full file longer than necessary |
| Exception and close-out | Match status, reason, resolution actor/time, report | Review and accountability | Restrict access; preserve correction history |
| Security/audit | Login, role change, export, support action, event time | Security and compliance | No secrets or unnecessary transaction payloads |
| Support records | Ticket, error details, authorized access reason | Support | Redact files and personal data by default |

The first wedge should not require payment card data, PINs, OTPs, banking passwords, full national identity numbers, biometric data, health data, religious/political data or customer-level personal information.

## 3. Data-flow inventory required before implementation

For every field and artifact, document:
- Source and collection method (direct entry, user upload, authorized provider feed).
- Whether the individual is identifiable and whether data is personal or sensitive under applicable law.
- Controller, processor, joint-controller or other role; do not assume contractual labels settle legal status.
- Purpose, lawful basis, necessity and proportionality.
- Recipients, subprocessors, support access and disclosure conditions.
- Primary storage, replicas, backups, logs, analytics, observability, email, messaging, AI and disaster-recovery locations.
- Retention, archival, deletion, legal hold and backup-expiry behavior.
- Security controls, access roles, encryption and audit.
- Cross-border transfer mechanism and approvals, if any.

A data-flow diagram and register must be maintained as architecture changes.

## 4. Ethiopia legal review checklist

Qualified Ethiopian counsel must review Personal Data Protection Proclamation No. 1321/2024 and any implementing rules, guidance, designations or subsequent amendments in force at the time of processing. Specific issues include:

1. Determine controller/processor roles and obligations for merchant, staff and provider-sourced data.
2. Identify applicable lawful bases, notices, consent requirements (where relevant), purpose limitation and data minimization.
3. Assess data-subject rights and operational workflows for access, correction, objection, restriction, portability/deletion where applicable.
4. Review security, breach notification, records of processing, processor contracts and accountability requirements.
5. Assess Article 22 local storage requirements and any applicable categories of critical personal data.
6. Assess Article 21 safeguards and conditions for cross-border transfers, and Article 22(3) prior approval requirements for cross-border transfers of sensitive personal data.
7. Map all transfers and remote access, including support, backups, logs, telemetry, analytics, email, AI services and subprocessors.
8. Determine whether a formal data protection impact assessment, registration, prior consultation or other regulatory engagement is required.
9. Confirm applicable retention duties and lawful holds.
10. Confirm whether the proposed hosting and backup topology is permissible before selecting a cloud region.

Do not simplify the law into a claim that all personal data can never leave Ethiopia. Do not infer that a foreign cloud region is permitted. Article interpretation, exceptions and current Authority practice require counsel.

## 5. Data minimization requirements

- Design import templates around only the fields needed to match merchant records.
- Reject or drop unnecessary columns where possible; clearly tell users what is processed.
- Avoid customer-level identifiers if amount/reference/status matching is sufficient.
- Mask account and provider identifiers in ordinary screens and logs.
- Avoid copying source documents into support tickets or AI prompts.
- Separate account identity from business transaction data where practical.
- Use synthetic data for development and demonstrations.
- Make optional data truly optional; do not condition basic functionality on unrelated data collection.
- Define deletion and export workflows before onboarding real users.

## 6. Data-subject and merchant rights operations

Design operational workflows to receive, verify, route, respond to and evidence lawful requests. Requests may include access, correction, objection, restriction or deletion, subject to applicable legal conditions and retention obligations. A request must not automatically erase evidence subject to a lawful hold or required accounting record retention.

For deletion:
- Identify primary database, object storage, caches, search indexes, analytics, exports, subprocessors and backups.
- Delete or anonymize where lawful and technically feasible.
- Preserve only justified evidence of request handling.
- Reapply deletion tombstones and legal-hold state after restore.
- Explain backup expiry and legal exceptions accurately.

## 7. AI and analytics boundary

No personal or financial data may be sent to a generative AI provider, analytics vendor or external model for this product until:
- A specific purpose and necessity are approved.
- Data classification and minimization are complete.
- Provider contract, subprocessor list, access controls and retention are reviewed.
- Hosting, transfer and Article 21/22 implications are cleared by counsel.
- Training use, retention, human access and deletion behavior are understood.
- A safe fallback exists if the vendor is unavailable or not permitted.

The first reconciliation wedge does not need generative AI to perform deterministic matching. Do not add AI processing without a demonstrated need.

## 8. Preliminary privacy risks

| ID | Risk | Initial rating | Required response |
|---|---|---|---|
| P-001 | Merchant uploads excessive personal data | HIGH | Data minimization, column guidance, validation and deletion |
| P-002 | Data stored or backed up outside permitted location | CRITICAL | Full location map and counsel approval before vendor selection |
| P-003 | Vendor/AI subprocessors receive data without lawful basis | CRITICAL | Vendor due diligence, contracts, transfer review and opt-in gate where applicable |
| P-004 | Tenant staff can view unnecessary customer details | HIGH | Minimize fields and enforce role/record scope |
| P-005 | Logs or support tickets expose transaction data | HIGH | Redaction, access restrictions and safe diagnostics |
| P-006 | Deletion does not reach replicas/backups/subprocessors | HIGH | End-to-end deletion map, tombstones and restore controls |
| P-007 | Unclear controller/processor responsibilities | HIGH | Counsel-reviewed role analysis and contracts |
| P-008 | Retention period is excessive or undefined | HIGH | Purpose-based schedule approved by counsel |

## 9. Required evidence before real-data processing

- Approved data inventory and data-flow map.
- Counsel-reviewed legal basis, notices, controller/processor roles and contracts.
- Written data-location and cross-border assessment.
- Approved retention and deletion schedule.
- Security architecture and access-control evidence.
- Vendor and subprocessor due diligence.
- Breach response and rights-request procedures.
- Independent privacy/security review and documented residual-risk acceptance.

**Current conclusion:** Privacy feasibility remains open. No data residency, cloud vendor, AI provider, retention duration or legal basis is approved.
