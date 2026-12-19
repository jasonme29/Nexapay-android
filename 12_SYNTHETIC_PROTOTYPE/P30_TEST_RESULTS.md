# P-30 Test Results — Allocation Proposal Container Runtime Hardening

**Document ID:** NXP-PROT-051 v0.1  
**Date:** 19 December 2026  
**PR:** #26  
**Test command:** `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`

## GitHub Actions evidence

| Run | Commit | Result | Disposition |
|---|---|---|---|
| #144 / `50487307186` | `103e5173a6de0a110b25627525884895296c3677` | Import error; 91 tests discovered, allocation test module failed to import | Corrected missing `AllocationProposal` test import |
| #145 / `50487347421` | `e366bc83351566b9fcd399ea8bba6f3fc5e8b3f2` | **185 passed, 0 failed, 0 errors** | PASS |

- Environment: GitHub-hosted Ubuntu 26.04 runner, CPython 3.12.16.
- Run #145 completed successfully on the PR code head.
- Exact final PR-head CI will be run after documentation and project-control updates.

## Added P-30 tests

1. Hostile `AllocationProposal` subclass overriding `__getattribute__`.
2. Hostile `AllocationProposal.request` property descriptor.
3. Ordinary non-proposal object retains `ALLOC-035`.

The adversarial subclass cases assert zero hostile attribute/descriptor accesses, rejected outcome, exactly `ALLOC-035`, and identity preservation of the original snapshot.

## Scope

The complete repository suite includes all existing reconciliation, settlement, allocation, correction, evidence, replay, malformed-snapshot and P-28 adversarial tests. No production behavior is exercised; all data are invented synthetic fixtures.

D-023 remains controlling. Passing tests are not independent QA, security certification, legal/accounting approval or production readiness.


## Exact PR-head verification

- GitHub Actions run #147 (`50487469809`) passed on PR head `817233157865646796c0a0c8510d489ddfe234e5`.
- Result: **185 tests, 185 passed, 0 failures, 0 errors**; Ubuntu / CPython 3.12.16.
- A documentation-only verification-record refresh follows; a final run will verify the updated PR head.
