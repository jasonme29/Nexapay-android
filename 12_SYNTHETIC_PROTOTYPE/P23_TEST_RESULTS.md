# P-23 Test Results

**Document ID:** NXP-PROT-038  
**Date:** 19 December 2026  
**Status:** CLOSED — final PR-head full-suite CI passed; PR #19 merged to `main`  
**Proposal:** NXP-PROT-036 v0.1  
**Authorization:** D-037

## Automated verification

- Workflow: GitHub Actions — Synthetic prototype tests
- Run: #96
- Run ID: `50467404286`
- Tested commit: `c30dadfef70cb219fa839c2b04a575e64fd434e4`
- Environment: Ubuntu / CPython 3.12.16
- Command: `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`
- Result: **171 tests passed, 0 failed**

The run includes the P-23 boundary and adversarial tests. Documentation-updated exact-head run #99 (`50467532847`) also passed **171 tests, 0 failures** on commit `4f56f9b4c21fcf6a9333b60f3c8036d1691acb26`. Final report/control-head run #102 (`50467590198`) and final PR-head run #104 (`50467642796`) each passed **171 tests, 0 failures**. Final PR head: `df7f1faf14da697110972c0fe35204d379e58642`.

## Added test coverage

- Empty tuple/list and one-element tuple/list acceptance.
- Exact 10,000-element boundary for each of the three collections.
- 10,001-element rejection for each collection without partial processing.
- Rejection of generators, iterators, sets, mappings, strings, bytes, bytearrays, custom iterables and container subclasses.
- Unsupported custom iterables are rejected without calling their iterator.
- Stable oversized finding behavior.
- Existing mixed valid/invalid element, duplicate and deterministic-order tests remain in the complete suite.

## Limitations

CI proves automated unit tests passed on the recorded commit; it is not independent QA, security assurance, legal review or production readiness. D-023 remains in force. PR #19 was squash-merged after separate explicit founder approval. Merge commit: `17bf695848bbfe7d285296c2b6bff133ae47bf64`.
