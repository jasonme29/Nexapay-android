# P-38 — Snapshot and Proposal-Entrypoint Runtime Contract Corrective Proposal

**Document ID:** NXP-PROT-062 v0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED, VERIFIED AND MERGED  
**Sources:** P37-01 and P37-02, NXP-PROT-061 v0.1  
**Baseline:** P-35 merge commit `5618961866541fa09e0640e989d5b4842abe7825`

## 1. Objective

Close the two P-37 findings by ensuring malformed snapshot objects, nested records and proposal-generation request inputs cannot execute hostile subclass, descriptor, iterator or string behavior before controlled validation.

## 2. Exact executable scope

Only:
1. `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
2. `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
3. `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

Related documentation only: this proposal, implementation report, test results, project status and decision log. No model, settlement validator, dependency, workflow, API, UI, persistence, network or other product-system changes.

## 3. Required snapshot runtime contract

- `validate_snapshot` accepts only exact `AllocationSnapshot`; subclasses and unrelated objects return existing `ALLOC-030` without reading instance attributes.
- Every stored snapshot collection must be an exact built-in `tuple`. The model normalizes supported constructor tuple/list inputs into exact tuples, so stored tuple subclasses are unsupported. Reject malformed collections with existing `ALLOC-030` before traversal.
- Each record must be the exact expected model type before any field access: `PaymentObligation`, `SettlementBatch`, `SettlementLine`, `LineEligibility`, `SyntheticEvidenceRecord`, or `AllocationEntry`.
- Preserve stable diagnostics: malformed expected-model records/subclasses use existing `ALLOC-045`; unrelated record values retain existing `ALLOC-020` disposition. Do not add new public finding codes.
- An `AllocationEntry.evidence_assertion` must be exact `EvidenceAssertion` before nested field reads.
- `SettlementBatch.line_ids` must be exact built-in `tuple`.
- Snapshot text and currency fields must be exact built-in `str`; do not invoke methods on string subclasses. `SettlementLine.line_type` and `EvidenceAssertion.assertion_basis` must be exact built-in strings.
- Preserve `AllocationEntry.decision_reason` compatibility for exact built-in `str` and the exact `AllocationDecisionReason.EXPLICIT_EVIDENCE` enum member; reject hostile string subclasses.
- Preserve exact integer validation, including bool exclusion.
- Replace remaining instance-based type checks in validation/active-history helpers where untrusted instances are involved with safe exact type or class-type checks.
- No hostile instance `__class__`, attribute, descriptor, equality, hash, string or iteration behavior may be invoked before rejection.

## 4. Required proposal-entrypoint correction

- In `propose_allocation`, remove the initial `isinstance(request, AllocationRequest)` check.
- Use `type(request)` dispatch before any instance-sensitive operation.
- Exact `AllocationRequest` continues to P-28 request/assertion preflight.
- AllocationRequest subclasses retain existing invalid-request proposal behavior and `ALLOC-047`, without subclass attribute access.
- Unrelated non-request values retain the existing public `TypeError("request must be an AllocationRequest")` behavior without consulting their `__class__` property.
- In `accept_allocation`, replace the invalid-proposal snapshot fallback's `isinstance(snapshot, AllocationSnapshot)` with an exact type check so hostile snapshot values cannot execute `__class__` behavior there.

## 5. Required adversarial tests

1. AllocationSnapshot subclass overriding `__getattribute__`: controlled `ALLOC-030`, zero hostile reads.
2. Hostile subclasses for all six snapshot record classes: controlled malformed-record findings, zero hostile reads.
3. Exact AllocationEntry containing hostile EvidenceAssertion subclass: controlled `ALLOC-045`, zero hostile reads.
4. Tuple subclass with hostile `__iter__` in a snapshot collection and in SettlementBatch.line_ids: controlled rejection before iteration.
5. Hostile str subclass overriding `strip`/currency methods in exact snapshot records: controlled `ALLOC-045`, zero hostile calls.
6. Exact and enum decision-reason compatibility retained; hostile str subclass rejected.
7. Hostile unrelated request with raising `__class__` passed to `propose_allocation`: existing TypeError, zero hostile calls.
8. Request subclass with hostile `__getattribute__` passed to `propose_allocation`: `ALLOC-047`, zero hostile reads.
9. Hostile snapshot passed to `accept_allocation` with wrong proposal type: controlled rejection and no `__class__` property access.
10. Existing snapshot corruption, P-28/P-30/P-32/P-35, settlement bounds, evidence binding, replay, correction lineage, historical fingerprint and dual-ceiling tests remain green.

Run focused allocation tests and the complete synthetic-prototype suite. Verify exact final PR-head CI, then post-merge CI. Perform second-pass source/diff review and record exact SHAs, run IDs, test totals and changed-file list.

## 6. Compatibility and exclusions

Preserve all existing allocation/settlement semantics and stable finding codes. No financial calculations, evidence authority, settlement determinations, external provider behavior, real data, imports, database, persistence, APIs, UI, authentication, network, cloud, payment initiation, custody, settlement, funds movement, pilot or production.

Preserve all 12 product systems and 136 feature IDs. D-023 remains controlling. P-39 / PR #36 implements this proposal and is merged. Exact PR-head and post-merge CI each passed 206/206. D-054 authorizes routine implementation, testing, documentation, review and verified merge without repeated approval.
