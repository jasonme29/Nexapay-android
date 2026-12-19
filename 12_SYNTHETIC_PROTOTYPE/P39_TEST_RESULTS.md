# P-39 — Exact Snapshot and Proposal-Entrypoint Runtime Hardening Test Results

**Document ID:** NXP-PROT-064 v0.1  
**Date:** 19 December 2026  
**Status:** INITIAL EXACT-HEAD CI PASSED; FINAL DOCUMENTATION-REFRESH CI PENDING

## Required verification
- Focused allocation test module and full synthetic-prototype suite.
- Exact final PR-head GitHub Actions result and test totals.
- Post-merge CI on the squash merge commit.
- Second-pass diff review: only allocation_validation.py, allocation_engine.py and test_allocation.py as executable files, plus directly related documentation/project-control records.
- Preserve ALLOC-030/020/045, ALLOC-046/047, AllocationDecisionReason enum compatibility, P-23 settlement input bounds, evidence binding, replay, correction lineage, historical fingerprints and dual ceilings.

## Initial verified result
- GitHub Actions run #178 (`50494070147`) passed on exact code PR head `6ce07e9a71a4cf56980cd3053d5a35cc5dafdc21`.
- Full synthetic-prototype suite: **206 tests, 0 failures, 0 errors**, Ubuntu / CPython 3.12.16.
- All 11 P-39 adversarial tests passed, including hostile snapshot/record subclasses, nested assertion, hostile tuple/string behavior, request `__class__` spoofing and request-subclass `ALLOC-047`.
- Second-pass compare confirms exactly eight changed files: three authorized executable files and five directly related documentation/project-control files; no other executable paths changed.

The final documentation-only refresh still requires exact-head CI before merge.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only.
