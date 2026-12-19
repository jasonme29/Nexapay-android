# P-32 — Allocation Proposal Metadata Runtime Contract Implementation Report

**Document ID:** NXP-PROT-054 v0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED, VERIFIED AND MERGED  
**Approval:** Founder approval of NXP-PROT-053 v0.1 received 19 December 2026.

## Implementation
- Added exact-type preflight for every AllocationProposal field before snapshot fingerprint comparison or proposal metadata comparisons.
- Requires exact AllocationRequest, exact built-in strings, exact non-negative built-in integers or None, exact built-in tuple, exact AllocationFinding entries and exact built-in strings in every finding field.
- Uses safe base-class attribute access after exact outer-container validation; malformed fields are rejected without invoking custom comparison, hashing, formatting or iteration behavior.
- Malformed metadata returns exactly one fixed ALLOC-035 finding with entity proposal; preserves original snapshot identity and returns no proposal, entry or remaining balances.
- Retains P-28 request preflight and its ALLOC-046/ALLOC-047 classifications, plus the P-30 exact outer-container guard.
- Added focused adversarial coverage for hostile scalar values, hostile finding fields, malformed findings containers, invalid nested request type, stale/forged metadata and valid acceptance.

## Scope
Executable changes are limited to allocation_engine.py and test_allocation.py. No model, validation, dependency, workflow, API, UI, persistence, network or other product-system changes are included.

## Verification
Exact final PR-head CI run #161 passed 193/193 tests on 0eee2197e8cf318fdd8b448426620fbf72364a78. Squash merge commit: 37bd68b9de287529202b05aecd850f4b2c955257. Merge-tree CI run #162 (50492565989) passed 193/193 tests. Second-pass compare confirmed exactly two executable files changed plus five directly related documentation/project-control files.

## Boundary
D-023 remains controlling: offline, local, in-memory, invented synthetic data only. This is not evidence of real-world financial validity, security certification, provider acceptance, legal/accounting compliance or production readiness.
