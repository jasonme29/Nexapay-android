# P-43 — Settlement Element Runtime Hardening Test Results

**Document ID:** NXP-PROT-069 v0.1  
**Date:** 19 December 2026  
**Status:** VERIFIED AND MERGED

## Required checks
- Focused settlement test module and complete synthetic-prototype suite.
- Exact final PR-head GitHub Actions result and test totals.
- Post-merge CI on squash merge commit.
- Second-pass diff review confirming only `settlement_validation.py` and `test_settlement.py` as executable changes, plus directly related documentation.
- Preserve P-23 exact outer tuple/list input contract, 10,000-element cap, invalid_input_collection/input_collection_too_large/invalid_input_element behavior, duplicate preservation, deterministic sorting and explicit equation semantics.

## Initial verified result
- GitHub Actions run #188 (`50494747438`) passed on exact code PR head `965c4dd0a3852a1f3f6a493c8dead4e00e2372e0`.
- Full synthetic-prototype suite: **212 tests, 0 failures, 0 errors**, Ubuntu / CPython 3.12.16.
- All six P-43 adversarial tests passed, covering hostile `__class__`, hostile model subclasses, corrupted exact records, inner tuple subclasses and hostile strings.
- Second-pass compare confirms exactly seven changed files: two authorized executable files and five directly related documentation/project-control files; no other executable paths changed.

## Final verification
- Exact final PR-head run #189 (`50494851157`): **212/212 passed** on `47ae13002839eeecc010adddbbf2c720870f3079`.
- Post-merge run #190 (`50494904493`): **212/212 passed** on merge commit `e21adbacaa467c40f4f67920932f3cc8c202ba8a`.
- Runtime: Ubuntu / CPython 3.12.16; 0 failures, 0 errors.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only.
