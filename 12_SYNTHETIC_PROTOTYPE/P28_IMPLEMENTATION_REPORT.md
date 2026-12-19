# P-28 — Allocation Request Runtime Subclass Hardening Implementation Report

**Document ID:** NXP-PROT-046 v0.1  
**Date:** 19 December 2026  
**Authorization:** Founder approval of NXP-PROT-045 v0.1; recorded as D-045  
**Status:** IMPLEMENTED ON PULL REQUEST BRANCH; EXACT-HEAD VERIFICATION PENDING

## Scope delivered

P-28 implements the approved P27-01 correction in exactly three executable files:
- `allocation_validation.py`
- `allocation_engine.py`
- `test_allocation.py`

The request preflight now classifies exact runtime types before field access. `AllocationRequest` and nested `EvidenceAssertion` subclasses are rejected as unsupported. Text subclasses in request/assertion fields, including currency, assertion basis and decision reason, are rejected before equality or hashing. The exact supported `AllocationDecisionReason.EXPLICIT_EVIDENCE` enum member and exact built-in `"explicit_evidence"` string remain supported.

Unsupported runtime types map to deterministic `ALLOC-047`; malformed ordinary built-in values retain `ALLOC-046`. Proposal rejection retains both `INVALID_REQUEST` markers and no balance values. Acceptance rejects before snapshot work and preserves the original snapshot object. Direct fingerprinting raises controlled `ValueError` before dataclass serialization.

## Verification status

- Focused adversarial tests and full suite: pending exact-head GitHub Actions.
- Second-pass source/diff review: pending final PR snapshot.
- Merge: not authorized by this implementation approval; separate founder approval remains required.

## Exclusions and boundary

No allocation policy, evidence authority, amount, settlement, correction, replay or product-system behavior changed. No dependencies, workflows, APIs, UI, persistence, network or integrations were added. D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, payment initiation, custody, settlement, funds movement, pilot or production.
