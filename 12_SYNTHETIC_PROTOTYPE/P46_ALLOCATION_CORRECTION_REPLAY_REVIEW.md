# P-46 — Allocation Correction, Replay and History Integrity Review

**Document ID:** NXP-PROT-072 v0.1  
**Date:** 19 December 2026  
**Review type:** Internal source and test review; documentation-only  
**Baseline:** Current `main`, including P-39 merge `0999fca2527af9622a1c27e9a878b9b70339fbdb` and P-43 merge `e21adbacaa467c40f4f67920932f3cc8c202ba8a`.

## 1. Executive result

No new finding identified in the reviewed allocation correction, replay and historical-integrity paths.

## 2. Review observations

- `validate_snapshot` verifies historical entry payload fingerprints from request-equivalent fields, bound evidence assertion versions and source-record resolution before history is used.
- Idempotency keys are unique across the historical snapshot; reuse with a different payload is rejected, while exact replay is explicitly distinguished.
- Decision sequence values must be unique and strictly increasing in append order.
- Each supersession target must exist, cannot be self-referential, can have only one direct successor, and must precede its successor in decision sequence.
- Correction identity fields preserve obligation, line, batch, source namespace and currency.
- `active_allocations` validates the full snapshot before deriving active history; superseded ancestors are excluded without deleting historical records.
- `_totals` uses active allocations and excludes only the active correction target for replacement calculations. Three-generation tests demonstrate no ancestor resurrection.
- `accept_allocation` recomputes the proposal, compares all supplied metadata, appends a new immutable entry, validates the resulting snapshot, and returns the original snapshot if the post-acceptance invariant fails.
- Exact replay after correction returns the original historical entry without reactivating it.

## 3. Test coverage examined

Relevant tests include three-generation correction and ceiling rejection, correction target identity, unknown target rejection, sequence uniqueness/order, forged historical fingerprints, exact replay after correction, direct invalid-history rejection by `active_allocations`, deterministic validation and snapshot fingerprint behavior.

## 4. Limitations

This is an internal source/test review, not independent QA, security certification, accounting approval, legal clearance, provider validation or production readiness. No executable code or tests were changed and no new CI run was triggered.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only.
