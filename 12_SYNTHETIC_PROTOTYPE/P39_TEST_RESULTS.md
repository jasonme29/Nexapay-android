# P-39 — Exact Snapshot and Proposal-Entrypoint Runtime Hardening Test Results

**Document ID:** NXP-PROT-064 v0.1  
**Date:** 19 December 2026  
**Status:** VERIFICATION PENDING

## Required verification
- Focused allocation test module and full synthetic-prototype suite.
- Exact final PR-head GitHub Actions result and test totals.
- Post-merge CI on the squash merge commit.
- Second-pass diff review: only allocation_validation.py, allocation_engine.py and test_allocation.py as executable files, plus directly related documentation/project-control records.
- Preserve ALLOC-030/020/045, ALLOC-046/047, AllocationDecisionReason enum compatibility, P-23 settlement input bounds, evidence binding, replay, correction lineage, historical fingerprints and dual ceilings.

No passing result is claimed until the exact PR-head workflow completes successfully.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only.
