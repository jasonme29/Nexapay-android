# P-48 — Model Constructor Runtime-Contract Corrective Proposal

**Document ID:** NXP-PROT-074 v0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED; INITIAL EXACT-HEAD CI PASSED; FINAL DOCUMENTATION-REFRESH CI PENDING  
**Source:** P47-01, P47-02 and P47-03 / NXP-PROT-073 v0.1.

## 1. Objective

Close constructor-time runtime-boundary gaps so hostile subclasses cannot execute custom methods, comparisons, hashing, class spoofing or iteration before the exact-type validators are reached.

## 2. Exact executable scope

Only:
1. `12_SYNTHETIC_PROTOTYPE/settlement_models.py`
2. `12_SYNTHETIC_PROTOTYPE/allocation_models.py`
3. `12_SYNTHETIC_PROTOTYPE/test_settlement.py`
4. `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

Related documentation only: this proposal, implementation report, test results, decision log and project status. No validators, engines, dependencies, workflows, APIs, UI, persistence, network or other product-system files.

## 3. Required implementation

### 3.1 Shared settlement model helpers
- Require `type(value) is str` before text or currency operations.
- After exact string validation, use built-in `str` operations; preserve non-empty checks and lowercase-to-uppercase currency normalization.
- Require `type(value) is int` for minor-unit values, excluding bool and all integer subclasses, before comparisons.
- Preserve existing exception categories for malformed constructor inputs where practical: text/currency/value errors remain ValueError; numeric wrong types remain TypeError.

### 3.2 Settlement models
- `SettlementBatch.line_ids` accepts only exact built-in tuple or list, then safely normalizes exact lists to immutable tuples. Reject tuple/list subclasses before traversal.
- `SettlementLine.line_type` must be exact built-in str before allowlist membership.
- Reported amount fields continue to allow exact non-negative int or None.
- Preserve all current valid batch/line/equation construction behavior.

### 3.3 Allocation models
- Use the hardened exact scalar helpers for all text, currency and integer fields.
- `AllocationSnapshot` accepts only exact built-in tuple/list for each collection; normalize exact lists to tuples; reject subclasses before iteration.
- `AllocationRequest` and `AllocationEntry` require exact `EvidenceAssertion` instances; do not use `isinstance` on caller-supplied nested values.
- `EvidenceAssertion.assertion_basis` must be exact built-in str before comparison.
- `decision_reason` accepts only exact built-in str with the existing allowlisted value or the exact supported `AllocationDecisionReason.EXPLICIT_EVIDENCE` enum. Do not perform set membership, hashing or equality on an untrusted object.
- Preserve enum/string fingerprint equivalence and current valid request/entry behavior.

## 4. Required adversarial tests

- Hostile str subclass overriding `strip`, `upper`, `isascii`, `isalpha`, equality and hashing is rejected without any override being invoked.
- Hostile int subclass overriding comparisons is rejected without comparison.
- Hostile tuple/list subclasses overriding iteration are rejected before iteration for SettlementBatch.line_ids and every AllocationSnapshot collection.
- Hostile EvidenceAssertion subclass with hostile `__class__` behavior is rejected without property access in AllocationRequest and AllocationEntry.
- Hostile decision-reason object with raising `__hash__`/`__eq__` is rejected without invocation.
- Hostile assertion-basis and line-type values are rejected without equality or membership behavior.
- Preserve exact built-in tuple/list acceptance, list-to-tuple normalization, lowercase currency normalization, bool rejection, exact enum compatibility and all existing model/engine behavior.

Run focused settlement and allocation test modules, then the complete synthetic-prototype suite. Verify exact final PR-head CI, inspect workflow logs and perform a second-pass diff review confirming only the four authorized executable files plus directly related documentation changed.

## 5. Compatibility and exclusions

No changes to model meaning, field names, allocation arithmetic, correction/replay semantics, settlement findings, evidence semantics, validator behavior or other product systems. Preserve all 12 systems and 136 feature IDs.

No real financial data, external integrations, authentication, APIs, database, persistence, network, cloud, payment initiation, custody, settlement, funds movement, pilot or production.

## 6. Governance

D-054 standing founder delegation authorizes routine in-scope implementation, testing, source review and verified PR merge without repeated approvals. P-49 implements this proposal. Runs #200 and #201 passed 224/224; final test-results/report refresh is pending its exact-head CI run. D-023 remains controlling.
