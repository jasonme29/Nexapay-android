# P-28 — Allocation Request Runtime Subclass Hardening Implementation Report

**Document ID:** NXP-PROT-046 v0.1  
**Date:** 19 December 2026  
**Authorization:** Founder approval of NXP-PROT-045 v0.1; recorded as D-045  
**Status:** IMPLEMENTED AND VERIFIED ON EXACT PULL-REQUEST HEAD; MERGE PENDING

## Scope delivered

P-28 implements the approved P27-01 correction in exactly three executable files:
- `allocation_validation.py`
- `allocation_engine.py`
- `test_allocation.py`

The request preflight now classifies exact runtime types before field access. `AllocationRequest` and nested `EvidenceAssertion` subclasses are rejected as unsupported. Text subclasses in request/assertion fields, including currency, assertion basis and decision reason, are rejected before equality or hashing. The exact supported `AllocationDecisionReason.EXPLICIT_EVIDENCE` enum member and exact built-in `"explicit_evidence"` string remain supported.

Unsupported runtime types map to deterministic `ALLOC-047`; malformed ordinary built-in values retain `ALLOC-046`. Proposal rejection retains both `INVALID_REQUEST` markers and no balance values. Acceptance rejects before snapshot work and preserves the original snapshot object. Direct fingerprinting raises controlled `ValueError` before dataclass serialization.

## Verification status

- Final executable/test snapshot: `27eb819dd146f113a9b2da5d7550b8523937e29c`; documentation-updated PR head tested in run #134: `3e92557f3a1e3fffa93cd9c6338972a657fa67d8`.
- GitHub Actions run #134 (`50473115026`) on PR head `3e92557f3a1e3fffa93cd9c6338972a657fa67d8`: **182 passed, 0 failed, 0 errors**; Ubuntu / CPython 3.12.16. The executable/test snapshot is `27eb819dd146f113a9b2da5d7550b8523937e29c`; commits after that point are documentation-only.
- Second-pass diff review: exactly three executable files changed, matching D-045; the only other changes are the decision log, project status and this report. No dependencies, workflows or unrelated files changed.
- Merge: not authorized by this implementation approval; separate founder approval remains required.

## Exclusions and boundary

No allocation policy, evidence authority, amount, settlement, correction, replay or product-system behavior changed. No dependencies, workflows, APIs, UI, persistence, network or integrations were added. D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, payment initiation, custody, settlement, funds movement, pilot or production.
