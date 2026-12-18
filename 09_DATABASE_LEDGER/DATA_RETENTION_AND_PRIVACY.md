# NEXAPAY — Data Retention, Archival and Privacy Controls

**Document ID:** NXP-DATA-005 | **Version:** 0.1 | **Date:** 18 December 2026  
**Status:** DRAFT POLICY FRAMEWORK — RETENTION PERIODS NOT SET

## 1. Purpose

Define data lifecycle decisions required for database design. This is not a legal retention schedule or a claim of compliance. Exact periods and deletion exceptions must be determined by qualified Ethiopian counsel and applicable contractual, regulatory, accounting and operational requirements.

## 2. Data lifecycle

For each data class, define purpose and lawful basis; data owner/controller and processor roles; collection source and minimization; storage locations, replicas, backups and subprocessors; access roles and encryption; retention trigger and period; archival format and retrieval controls; deletion/anonymization method; legal-hold and dispute exceptions; and evidence that actions occurred.

## 3. Candidate data classes

| Data class | Examples | Policy questions |
|---|---|---|
| Account/access | User identity reference, membership, security events | What is needed to administer access and investigate security events? |
| Business workspace | Organization/location configuration | What is needed during contract and after closure? |
| Imported source files | Merchant-authorized statements/exports | Is original-file retention necessary after parsing and dispute window? |
| Normalized operational records | Parsed transaction and sales rows | What duration is justified for reconciliation and audit? |
| Reconciliation outputs | Matches, exceptions, close-out versions | How long must reports remain reproducible? |
| Audit/security logs | Actor, action, timestamp, outcome | What retention is required without excessive payload? |
| Payment/ledger records (future) | Authorizations, journal entries, settlement evidence | Which obligations apply to the actual licensed role? |
| Support/communications | Tickets and notifications | Minimize copied financial/personal data; define retention by purpose. |
| Backups/archives | Encrypted snapshots and archived files | How do deletion requests propagate through backup expiry and legal holds? |

No numerical retention period is approved.

## 4. Privacy and minimization controls

Collect only fields needed for documented purposes. Do not request bank/wallet passwords, PINs, OTPs, full card data or unnecessary identity documents. Classify identifiable transaction data as personal data where applicable; do not automatically label every financial record as statutory sensitive personal data without legal analysis. Separate identifiers from analytics where feasible. Mask or synthesize data in development/test. Redact sensitive values from logs, traces, crash reports, AI prompts and support tickets. Restrict exports and record requester, scope, time and reason. Provide governed access, correction, export, objection and deletion request workflows where applicable. Preserve evidence under a documented legal hold when deletion is lawfully suspended.

## 5. Ethiopia data-location and cross-border assessment

Before processing real personal data, qualified Ethiopian counsel must assess Proclamation No. 1321/2024 against the complete data flow, including primary databases, replicas, backups, disaster recovery, logs, analytics, identity, messaging, support, AI services and subprocessors.

Do not assume a cloud region alone resolves all obligations; do not assume all personal data is categorically barred from any cross-border transfer; do not assume a vendor's generic compliance badge establishes Ethiopian compliance; and do not assume deletion from the primary database erases all copies and backups.

Maintain a data-location and subprocessor register with contract, access, transfer and retention details.

## 6. Deletion and archival behavior

Deletion requests are identity-verified and evaluated against legal/contractual retention obligations. Soft-delete is a workflow state, not proof of erasure. Define hard-delete/anonymization for primary stores, object storage, search indexes, caches, analytics and subprocessors. Backups expire under a documented schedule; restores must reapply deletion tombstones and legal-hold state before data becomes accessible. Immutable financial journal records, if ever required, are subject to applicable accounting/legal retention and correction by compensating entries; do not promise arbitrary deletion. Retain only minimal evidence needed to demonstrate compliance with a request.

## 7. Approval gate

Retention periods, controller/processor roles, legal bases, data residency, cross-border transfers and deletion exceptions require qualified legal/privacy review before schema freeze or real-data processing.
