# P-66 — Architecture, Data Model and Security Consistency Review

**Document ID:** NXP-ARCH-SEC-002  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** INTERNAL DOCUMENTATION REVIEW — NO IMPLEMENTATION AUTHORIZATION  
**Reviewed artifacts:** NXP-ARCH-001 (Stage 8), NXP-DATA-001 (Stage 9), NXP-SEC-001 (Stage 10)  
**Controlling decisions:** D-023, D-027, D-081, D-082 and D-083

## 1. Purpose and boundary

This desk review checks whether the Stage 8 architecture, Stage 9 logical data model and Stage 10 threat model provide consistent, testable requirements for a future merchant-reconciliation product. It is not an architecture approval, database design sign-off, penetration test, security certification, privacy assessment, legal opinion or authorization to implement.

P-11 remains the separately approved offline/in-memory synthetic allocation engine. The merchant-facing application prototype, real-data processing, persistence, provider integration, payment initiation, custody, settlement execution, funds movement, pilot and production remain unauthorized.

## 2. Findings

| Finding | Priority | Observation | Recommended disposition |
|---|---|---|---|
| P66-01 | HIGH | Stage 8 and Stage 9 require tenant identifiers and server-side tenant checks, but the logical relationship outline and candidate constraints do not explicitly require tenant-scoped composite foreign keys/uniqueness for cross-aggregate links such as MatchLink, ExceptionCase evidence, reports and exports. Application checks alone can be bypassed by a defective query, background job or future write path. | Specify tenant-consistent relational constraints for every tenant-owned relationship, including composite foreign keys or equivalent enforceable constraints. Define a documented exception for genuinely global reference data. Require negative cross-tenant tests for direct writes, joins, background jobs, exports and object references. |
| P66-02 | MEDIUM | Stage 9 identifies SourceArtifact, ExportJob, AuditEvent, RetentionPolicyVersion and LegalHold, while Stage 8/10 require retention, deletion and data-location controls. The documents do not yet define a lifecycle map connecting originals, parsed/normalized derivatives, reports, exports, caches, logs, replicas and backups, including what deletion can and cannot remove under a legal hold. | Add a data-lifecycle/retention matrix by data class and copy/location. Identify owner, purpose, lawful basis decision owner, retention trigger, deletion/hold behavior, backup expiry and evidence of completion. Keep retention periods unresolved until qualified legal review. |
| P66-03 | MEDIUM | Stage 10's acceptance criteria require each threat to have an owner, likelihood, impact, control status and residual risk. The current STRIDE register lists threats and responses but has no per-threat risk assessment, accountable owner, control status or residual-risk record. The document therefore does not yet meet its own stated acceptance criteria. | Add a risk-assessment register with explicit TBD values rather than invented ratings. Assign accountable roles only after the project owner confirms them. Record inherent risk, existing/proposed control distinction, residual risk and risk-acceptance authority. |
| P66-04 | MEDIUM | Stage 8 and Stage 10 describe security controls as design requirements but do not consistently distinguish proposed controls from verified controls at the individual control level. Stage 10's overall disclaimer is clear, yet tables and lists can be copied into implementation plans as if controls already exist. | Label each control as proposed/not implemented until supported by evidence. For future verification, record test/evidence reference, date, scope and reviewer; do not mark a control effective solely because it appears in a design document. |
| P66-05 | LOW | Stage 8 describes backup, analytics, logging and subprocessors as trust-boundary concerns, but its architecture quality checklist does not explicitly require a complete data-flow inventory for each copy and downstream processor. | Add an explicit deliverable mapping data categories across primary storage, replicas, backups, logs, analytics, support tools, AI services and subprocessors, including location, access, retention and deletion behavior. |

## 3. Positive controls confirmed

The drafts appropriately:
- separate operational source records from accounting journal entries;
- preserve raw source facts and version normalized interpretations;
- distinguish transaction, settlement, reconciliation and ledger-posting states;
- require tenant-aware authorization and explicit negative isolation tests;
- prohibit binary floating-point monetary calculations;
- keep future payment orchestration and double-entry ledger entities inactive pending separate gates;
- identify hostile-file parsing, spreadsheet formula injection, replay, support access and supply-chain threats;
- state that no security control is implemented or independently tested by the threat-model document.

These are design-level observations, not evidence of implementation or effectiveness.

## 4. Recommended next action

Apply the five bounded documentation corrections to Stage 8–10 and the project-control records. Then perform a second-pass check of cross-tenant relationship integrity, lifecycle coverage, threat-risk traceability and control-evidence status.

No code, SQL, database, persistence, UI, API, live data, provider integration, penetration testing against live systems or operational environment is authorized.

D-023, D-027, D-081, D-082 and D-083 remain controlling. No later product stage is authorized by this review.
