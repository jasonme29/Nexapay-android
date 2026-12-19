# P-35 — Hostile Request-Class Dispatch Test Results

**Document ID:** NXP-PROT-059 v0.1  
**Date:** 19 December 2026  
**Status:** VERIFIED AND MERGED

## Required checks
- Focused allocation test module.
- Complete synthetic-prototype test suite.
- Exact final PR-head GitHub Actions run and test totals.
- Second-pass source/diff review confirming only the two approved executable files changed plus directly related documentation.
- Verify P-28 `ALLOC-046`/`ALLOC-047`, P-30 exact proposal guard and P-32 metadata behavior remain unchanged.

## Verified result
- GitHub Actions run #168 (`50493018231`) passed on exact PR head `7802eaf2bf01fb8f7743f37465ac57d2e1842354`.
- Complete synthetic-prototype suite: **195 tests, 0 failures, 0 errors**, Ubuntu / CPython 3.12.16.
- New hostile `__class__` property regression and plain unrelated-value regression passed.
- Existing request-subclass `ALLOC-047` regression passed; P-28/P-30/P-32 coverage remained green.
- Second-pass compare confirms exactly seven changed files: two authorized executable files and five directly related documentation/project-control files. No other executable paths changed.

## Final verification
- Exact final PR-head run #170 (`50493127213`): **195/195 passed** on `c5897f0d4783cd42174a5a32de96c91c5cbe13d1`.
- Post-merge run #171 (`50493183586`): **195/195 passed** on merge commit `5618961866541fa09e0640e989d5b4842abe7825`.
- Runtime: Ubuntu / CPython 3.12.16; 0 failures, 0 errors.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only.
