# P-28 — Allocation Request Runtime Subclass Hardening Implementation Report

**Document ID:** NXP-PROT-046 v0.1  
**Date:** 19 December 2026  
**Authorization:** Founder approval of NXP-PROT-045 v0.1; recorded as D-045  
**Status:** MERGED TO MAIN; AUTOMATED VERIFICATION AND SECOND-PASS REVIEW COMPLETE

## Scope delivered

P-28 implements the approved P27-01 correction in exactly three executable files:
- `allocation_validation.py`
- `allocation_engine.py`
- `test_allocation.py`

The request preflight now classifies exact runtime types before field access. `AllocationRequest` and nested `EvidenceAssertion` subclasses are rejected as unsupported. Text subclasses in request/assertion fields, including currency, assertion basis and decision reason, are rejected before equality or hashing. The exact supported `AllocationDecisionReason.EXPLICIT_EVIDENCE` enum member and exact built-in `"explicit_evidence"` string remain supported.

Unsupported runtime types map to deterministic `ALLOC-047`; malformed ordinary built-in values retain `ALLOC-046`. Proposal rejection retains both `INVALID_REQUEST` markers and no balance values. Acceptance rejects before snapshot work and preserves the original snapshot object. Direct fingerprinting raises controlled `ValueError` before dataclass serialization.

## Verification and merge closure

- Final reconciled PR head: `7ec5af11972b4c02af3c7ee11b8ae1cc102e2188`.
- GitHub Actions run #137 (`50486501198`) passed on reconciled merge-tree commit `8ace74557a3a891beb489ed381b82efc8fa2b75d`: **182 passed, 0 failed, 0 errors**, Ubuntu / CPython 3.12.16.
- The subsequent PR-head change to `7ec5af11972b4c02af3c7ee11b8ae1cc102e2188` was project-status documentation only; all three executable files were unchanged from the passing run.
- Second-pass review confirmed the three authorized executable files plus directly related decision-log and project-status documentation. No dependencies, workflows or unrelated product files changed.
- **Merge authorization:** Founder explicitly authorized squash-merge on 19 December 2026.
- **Merge:** PR #25 was squash-merged and closed on 19 December 2026. Merge commit: `d65aaeed72aea6679e9b4daa9d1b3a3ed5857289`.
- GitHub PR metadata confirms `state=closed`, `merged=true`, and merge commit `d65aaeed72aea6679e9b4daa9d1b3a3ed5857289`.
- No separate push-triggered workflow run was returned for the squash merge commit; the verified CI evidence remains run #137 on the reconciled merge-tree commit, with the executable tree unchanged afterward.

## Exclusions and boundary

No allocation policy, evidence authority, amount, settlement, correction, replay or product-system behavior changed. No dependencies, workflows, APIs, UI, persistence, network or integrations were added. D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, payment initiation, custody, settlement, funds movement, pilot or production.
