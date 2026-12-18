# NEXAPAY — Backup, Restore and Database Recovery Plan

**Document ID:** NXP-DATA-006 | **Version:** 0.1 | **Date:** 18 December 2026  
**Status:** DRAFT DESIGN — NO INFRASTRUCTURE SELECTED OR DEPLOYED

## 1. Objectives

Protect confidentiality, integrity and availability of approved data; recover from accidental deletion, corruption, infrastructure failure, ransomware and operator error. This is a planning framework, not evidence that backups exist.

## 2. Data to protect

Primary relational database and schema/migration history; approved source artifacts and generated reports in object storage; encryption keys and secrets metadata through separately protected key management; audit/security records and required event history; configuration, deployment manifests and infrastructure definitions; and future ledger journals/reconciliation evidence if a financial role is approved.

Do not back up unnecessary secrets or copy production datasets into development/test.

## 3. Candidate backup layers

1. Encrypted database snapshots at a cadence determined by recovery objectives.
2. Point-in-time recovery using transaction logs/WAL where supported.
3. Versioned, encrypted object storage with lifecycle and deletion controls.
4. Separate credentials and access boundary for backup administration.
5. Independent failure-domain copies only where legally permitted after data-location review.
6. Offline or immutable backup protection against destructive administrator/ransomware actions.
7. Infrastructure/configuration backup sufficient to rebuild a clean environment.

No provider, region, cadence or retention period is selected.

## 4. Recovery objectives

RPO (maximum tolerable data loss) and RTO (maximum tolerable service downtime) must be defined by business impact, legal obligations, partner requirements and affordable operations. No numerical RPO/RTO or SLA is promised.

Define separate objectives for authentication/access; merchant imports and reconciliation; report/export availability; future payment orchestration; and future ledger posting/financial history.

## 5. Candidate restore procedure

1. Declare incident and appoint incident commander.
2. Isolate compromised systems and preserve forensic evidence.
3. Select a known-good recovery point; verify backup integrity and provenance.
4. Provision a clean isolated environment with controlled credentials.
5. Restore database and object artifacts; verify schema and migration compatibility.
6. Reapply required deletion tombstones, legal holds and privacy restrictions.
7. Reconcile database references with object-storage artifacts.
8. Run integrity checks: foreign keys, tenant constraints, import hashes, audit continuity and report digests.
9. If a future ledger exists, independently recompute journal balance invariants and rebuild balance projections from posted journal lines.
10. Reconcile provider event/settlement evidence and idempotency records before resuming any future payment processing.
11. Security reviewer validates access, keys, logs and environment isolation.
12. Business owner approves service restoration; communicate status and known data gaps.

## 6. Backup security

Encrypt backups in transit and at rest. Restrict backup access to dedicated roles with MFA and separate credentials. Log backup creation, access, export, deletion and restore operations. Protect keys separately; document rotation and recovery procedures. Test resistance to deletion/tampering and unauthorized restore. Do not expose snapshots through public URLs. Ensure backup location and cross-border handling pass legal review.

## 7. Restore testing

Before a pilot, run documented restore exercises covering full database loss; accidental tenant-data deletion; corrupted import/report data; object-storage loss; compromised administrator credentials; point-in-time recovery; and ledger journal/projection rebuild if a future ledger is approved.

Record test date, environment, recovery point, measured RPO/RTO, integrity results, gaps, corrective actions and reviewer sign-off.

## 8. Approval gate

A production backup plan requires selected infrastructure, legal data-location review, approved RPO/RTO, documented runbooks, key-management controls and successful restore tests. None are claimed complete by this draft.
