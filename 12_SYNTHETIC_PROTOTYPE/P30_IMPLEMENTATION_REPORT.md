# P-30 Implementation Report — Allocation Proposal Container Runtime Hardening

**Document ID:** NXP-PROT-050 v0.1  
**Date:** 19 December 2026  
**Source proposal:** NXP-PROT-049 v0.1 (founder-approved)  
**PR:** #26  
**Status:** IMPLEMENTED; AUTOMATED TESTS PASSED; SECOND-PASS REVIEW COMPLETE; MERGE PENDING SEPARATE AUTHORIZATION

## 1. Implemented change

At the beginning of `accept_allocation`, the engine now checks `type(proposal) is AllocationProposal` before reading any proposal attribute. Unsupported types, including subclasses, return the existing rejected `ALLOC-035` result. The existing request-level `ALLOC-046` and `ALLOC-047` paths remain unchanged for exact proposal containers.

## 2. Exact executable scope

Only the two authorized executable files changed:
- `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
- `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

The engine change is a preflight guard and explanatory comment. Tests add hostile `__getattribute__`, hostile `request` property descriptor, and ordinary wrong-type coverage. No dependencies, workflow files, models, validation rules, APIs, UI, persistence, network or unrelated product files changed.

## 3. Adversarial behavior covered

- A proposal subclass overriding `__getattribute__` is rejected without invoking it.
- A proposal subclass overriding the `request` field with a hostile property is rejected without invoking the descriptor.
- Both return `outcome="rejected"`, exactly one `ALLOC-035` finding, no proposal payload, and the exact original snapshot object.
- Access counters remain zero.
- Ordinary non-proposal inputs retain the existing `ALLOC-035` contract.
- Existing request/assertion `ALLOC-046`/`ALLOC-047`, stale proposal, forged metadata, replay, correction lineage, evidence binding and amount ceiling tests remain in the complete suite.

## 4. Verification status

- PR-head code commit `e366bc83351566b9fcd399ea8bba6f3fc5e8b3f2` passed GitHub Actions run #145 (`50487347421`): **185 tests, 185 passed, 0 failures, 0 errors**, Ubuntu / CPython 3.12.16.
- An earlier run #144 failed at test-module import because the new test class omitted the `AllocationProposal` import. This was corrected in the authorized test file; run #145 passed.
- GitHub Actions run #147 (`50487469809`) passed **185/185** on exact PR head `817233157865646796c0a0c8510d489ddfe234e5`, including the implementation, tests, reports and project-control updates. The verification-record refresh in this commit is documentation-only; a final CI run will verify the updated final PR head before merge authorization is requested.

## 5. Second-pass review

The compare against `main` shows exactly two changed files, both in the authorized scope. The runtime check precedes all reads from `proposal`. Exact base-class proposals continue into existing request validation; unsupported proposal subclasses cannot invoke custom attribute behavior. No allocation decision rules or existing findings were changed.

## 6. Boundaries and limitations

This is an internal runtime-hardening change in the strictly synthetic prototype. It is not an independent security audit, legal/accounting opinion, provider validation or production certification. D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real financial data, persistence, network, integrations, payment initiation, custody, settlement, funds movement, external pilot or production. Preserve all 12 product systems and 136 feature IDs.
