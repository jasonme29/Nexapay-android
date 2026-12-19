# P-34 — Request Field Exact Runtime-Type Corrective Implementation Proposal

**Document ID:** NXP-PROT-057 v0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED ON P-35 PR BRANCH — VERIFICATION PENDING  
**Source:** P33-01, NXP-PROT-056 v0.1  
**Baseline:** P-32 merge commit `37bd68b9de287529202b05aecd850f4b2c955257`

## 1. Objective

Close P33-01 by removing the `isinstance` operation on the untrusted `AllocationProposal.request` value. A hostile unrelated object must not be able to execute a spoofed `__class__` property during acceptance preflight.

## 2. Exact executable scope

Only:
1. `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
2. `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

Related documentation only: this proposal, implementation report, test results, project status and decision log. No models, validation, dependencies, workflows, APIs, UI, persistence, network or other product-system files.

## 3. Required implementation

- The outer exact `AllocationProposal` guard remains first.
- Retrieve the request field from the exact proposal using `object.__getattribute__`.
- Do not call `isinstance` on the untrusted request value.
- Require `type(request_value) is AllocationRequest` for the normal request path.
- For an AllocationRequest subclass, preserve P-28's `ALLOC-047` classification without invoking subclass attribute behavior.
- For an unrelated non-AllocationRequest value, preserve the established proposal-level `ALLOC-035` rejection with constant entity `proposal` and fixed message.
- Preserve P-28 request and nested assertion `ALLOC-046`/`ALLOC-047` behavior for exact request containers.
- Preserve all P-30 and P-32 guards, valid proposal behavior, stale/forged outcomes, replay, correction lineage, evidence binding, snapshot identity and dual ceilings.
- Do not broadly catch exceptions or introduce generic exception handling.

## 4. Required adversarial tests

1. Inject an unrelated object with a `__class__` property that increments a counter and raises. Acceptance must not invoke it.
2. Assert exactly one fixed `ALLOC-035`, entity `proposal`, original snapshot identity, and no proposal, entry or remaining balances.
3. Preserve existing request-subclass `ALLOC-047` test and hostile request-subclass no-access tests.
4. Add/retain a plain unrelated object test to confirm the existing `ALLOC-035` classification.
5. Confirm ordinary exact requests still accept and all P-28/P-30/P-32 regressions remain green.

Run the focused allocation test module and complete synthetic-prototype suite. Verify exact final PR-head CI and perform a second-pass diff review. Record exact SHA, workflow run, test count, interpreter and changed-file list.

## 5. Compatibility and exclusions

No allocation policy, financial arithmetic, evidence semantics, finding vocabulary, snapshot validation, idempotency, replay, correction lineage, dual-ceiling or product-system changes. Preserve all 12 systems and 136 feature IDs.

No real financial data, external records, integrations, authentication, APIs, database, persistence, network, cloud, payment initiation, custody, settlement, funds movement, pilot or production.

## 6. Governance

D-054 is the standing founder delegation for routine in-scope implementation and verified merges; no repeated approval is required. P-35 implements this proposal; the resulting PR remains subject to exact-head CI and second-pass review. D-023 remains controlling and no scope expansion is authorized.
