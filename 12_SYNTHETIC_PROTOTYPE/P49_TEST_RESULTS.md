# P-49 — Model Constructor Runtime Hardening Test Results

**Document ID:** NXP-PROT-076 v0.1  
**Date:** 19 December 2026  
**Status:** VERIFIED AND MERGED

## Required checks
- Focused test_settlement.py.
- Focused test_allocation.py.
- Complete synthetic-prototype test suite.
- Exact final PR-head GitHub Actions run, including interpreter and test totals.
- Second-pass diff review confirming only four authorized executable files and directly related documentation changed.
- Verify P-39/P-43 runtime validator compatibility, existing model behavior, list normalization, lowercase currency normalization and AllocationDecisionReason enum support.

## Verified result
- GitHub Actions run #200 (`50496983798`) passed on exact code/test head `ca1bb486b935948ec276dbe39f9f4303a22d77fe`.
- Complete synthetic-prototype suite: **224 tests, 0 failures, 0 errors**, Ubuntu / CPython 3.12.16.
- The run includes the new P-49 constructor adversarial tests and all existing P-28/P-32/P-39/P-43 regression coverage.
- Run #199 initially failed because a cleanup edit accidentally removed the existing P-32 hostile-class fixture. The fixture was restored; run #200 passed 224/224. No product-code defect caused that failure.
- Second-pass diff review confirms exactly nine changed files: four authorized executable files and five directly related documentation/project-control files. No other executable paths changed.

- Final exact PR-head run #203 (`50497191506`): **224/224 passed** on `bae6d51f30c96d9a09311671e256a14addce3cd4`.
- Post-merge run #204 (`50497261718`): **224/224 passed** on merge commit `a27cef07d47667f2dee944e1e1a867ad80642ba3`.
- PR #46 was squash-merged after exact-head CI and second-pass review.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only.
