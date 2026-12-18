# P-15 Allocation Correction and Historical Provenance Integrity — Implementation Proposal

**Document ID:** NXP-PROT-021  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** PROPOSAL ONLY — IMPLEMENTATION NOT AUTHORIZED  
**Addresses:** P14-01 and P14-02 from NXP-PROT-020  
**Baseline:** P-14 merge commit `047d829b815af34f8037418d12b5c800d6a0f88e`

## 1. Objective

Correct two bounded defects found in the P-14 adversarial review of the merged P-13 allocation engine:

1. A multi-generation correction proposal can temporarily resurrect a superseded ancestor and understate the available amount.
2. Historical allocation snapshots do not independently validate idempotency-key uniqueness and stored payload-fingerprint integrity before replay classification.

P-15 is a narrowly scoped correctness and test milestone. It does not add a new product capability, provider behavior, financial calculation or integration.

## 2. Exact proposed file scope

### Executable files permitted only after approval

1. `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
   - Correct calculation of pre-correction capacity.
   - Ensure correction capacity is computed from the active history while excluding only the active target being replaced.
   - Preserve proposal/acceptance separation and full-history post-acceptance validation.

2. `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
   - Validate uniqueness of historical idempotency keys.
   - Reconstruct the canonical request-equivalent payload for each historical allocation and validate its stored payload fingerprint.
   - Emit deterministic structural errors for duplicate keys or mismatched fingerprints before replay handling can proceed.

3. `12_SYNTHETIC_PROTOTYPE/test_allocation.py`
   - Add the regression and adversarial tests listed in Section 4.

### New evidence and documentation files permitted only after approval

4. `12_SYNTHETIC_PROTOTYPE/P15_CORRECTIVE_IMPLEMENTATION_REPORT.md`
5. `12_SYNTHETIC_PROTOTYPE/P15_TEST_RESULTS.md`

### Project-control files permitted only after approval

6. `00_PROJECT_CONTROL/DECISION_LOG.md`
7. `00_PROJECT_CONTROL/PROJECT_STATUS.md`
8. `00_PROJECT_CONTROL/CHANGE_HISTORY.md`
9. `12_SYNTHETIC_PROTOTYPE/README.md`

No other file may be changed under this proposal. In particular, `allocation_models.py`, P-01 through P-09 executable files, settlement models/validator, workflows, master blueprint and feature register are out of scope.

## 3. Required invariants and implementation design

### P15-01 — Correct multi-generation correction capacity

- A correction target must first be confirmed as a currently active allocation, as in the existing P-13 contract.
- Calculate obligation and settlement-line active totals from the original, valid snapshot.
- Exclude the active target from those active totals for the purpose of evaluating the replacement request.
- Do not construct a reduced historical snapshot by deleting the target: that can break the supersession graph and make an ancestor appear active.
- Prefer a small pure helper that computes active totals with an optional excluded active allocation ID. Use the same helper for both obligation and line ceilings to avoid divergent calculations.
- Keep the complete append-only history unchanged. The accepted correction appends a new entry whose `supersedes_allocation_id` points to the target.
- Continue validating the complete resulting snapshot after acceptance. Never weaken the dual-ceiling invariant.

Expected example (invented minor-unit values): ceiling 1,000; A-1 = 400; A-2 = 700 supersedes A-1; A-3 proposes 900 superseding A-2. A-3 must be evaluated against 1,000 available before replacement, not 600. If accepted, the complete history remains A-1 → A-2 → A-3 and only A-3 is active.

### P15-02 — Historical idempotency and payload integrity

- Every historical `AllocationEntry.idempotency_key` must be unique within the snapshot. Any duplicate is a structural error, even if both entries carry identical payload fingerprints.
- For each historical entry, reconstruct the exact canonical `AllocationRequest` represented by its stored request-equivalent fields:
  - obligation ID
  - source namespace
  - batch ID
  - line ID
  - amount in minor units
  - currency
  - evidence reference
  - allocation ID
  - idempotency key
  - superseded allocation ID
  - decision reason
- Recompute the fingerprint using the same canonical serialization and SHA-256 algorithm as the engine's request fingerprint. Avoid duplicating divergent serialization rules; use a shared helper in an already-authorized file if appropriate.
- Compare the recomputed value to `AllocationEntry.payload_fingerprint`. A mismatch is a structural error.
- Run these checks as part of `validate_snapshot()`, before `propose_allocation()` or `accept_allocation()` can classify a request as a replay.
- Do not silently repair, rewrite or normalize historical entries. Invalid history must fail closed and remain unchanged.
- Preserve current semantics: an exact replay may return the original historical decision entry, even if a later valid correction has superseded it. Document and test that the returned entry is historical evidence, not a claim that it remains active.

### Error behavior

- New findings must have stable, documented error codes, distinct from existing codes. Suggested codes: `ALLOC-036` for duplicate historical idempotency keys and `ALLOC-037` for historical payload-fingerprint mismatch. Confirm no collision in source before implementation.
- Structural history errors block proposal/acceptance and must never be downgraded to review-only findings.
- No exception should escape for ordinary malformed-but-constructible snapshot contents in the new validation paths.
- Finding ordering and output must remain deterministic.

## 4. Required tests

### Multi-generation correction regression

1. Accept A-1 for 400.
2. Accept A-2 for 700 superseding A-1.
3. Propose A-3 for 900 superseding A-2.
4. Assert the proposal's obligation and line remaining balances reflect the active total excluding A-2, not the resurrected A-1.
5. Accept A-3 and assert the complete history is preserved, supersession links are correct, only A-3 is active, and both amount ceilings hold.
6. Add a negative boundary case where a replacement truly exceeds either the obligation ceiling or line ceiling and is rejected.

### Historical idempotency tests

7. Snapshot with two distinct allocation IDs but the same idempotency key and same payload: structural error.
8. Snapshot with two distinct allocation IDs but the same idempotency key and conflicting payloads: structural error.
9. Snapshot with a valid entry but forged payload fingerprint: structural error.
10. Snapshot with a changed request-equivalent field but unchanged fingerprint: structural error.
11. Confirm `propose_allocation()` and `accept_allocation()` fail closed on each invalid historical snapshot; no replay outcome and no history mutation.

### Replay contract and regression

12. Exact replay against a valid, unmodified snapshot returns `idempotent_replay` and does not append history.
13. Exact replay of an original historical request after a later correction returns the original historical entry, while tests explicitly assert that the returned entry is superseded and is not counted as active.
14. Same idempotency key with a different canonical request remains a conflict/rejection, never a replay.

### General regression

15. Run all existing allocation, settlement and reconciliation tests unchanged in expected behavior.
16. Confirm deterministic results for repeated runs and input snapshots.
17. Confirm no changes to the P-01–P-09 executable files or settlement interfaces.

## 5. Verification and merge gates

Implementation is not complete until all of the following are evidenced:

1. Focused tests for the new correction and history-integrity cases pass.
2. The entire repository suite passes using:
   `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`
3. GitHub Actions runs on the exact final PR head and reports success. Record run ID, tested head SHA, Python version, runner and exact test count.
4. Changed-file list is checked against Section 2; no out-of-scope file is modified.
5. Source review confirms:
   - no target deletion that breaks the supersession chain;
   - no active ancestor resurrection;
   - no duplicate historical idempotency key accepted;
   - no stored payload fingerprint trusted without recomputation;
   - no weakening of post-acceptance ceilings or append-only history.
6. PR diff and CI evidence are presented for founder review. Merge requires separate explicit founder approval.

A passing CI run is test evidence only; it is not independent QA, accounting approval, provider validation, security assurance, legal clearance or production readiness.

## 6. Explicit exclusions

P-15 does not authorize:

- Real customer, merchant, bank, wallet, provider or transaction data.
- File imports, exports, filesystem persistence, databases or hosted services.
- APIs, backend services, UI, authentication, multi-user operation or tenant deployment.
- Network access, cloud, external integrations or provider-specific semantics.
- Fee calculation, tax/levy treatment, accounting postings, FX or cross-currency arithmetic.
- Payment initiation, routing, acquiring, settlement execution, custody, funds movement or customer-money handling.
- External pilots, public release or production.
- Changes to the 12-system / 136-feature master blueprint.

D-023 remains controlling. Work, if approved, must remain offline, local, in-memory, Python-standard-library and based exclusively on invented synthetic data.

## 7. Founder decision required

**Requested decision:** Approve or reject NXP-PROT-021 v0.1 exactly as scoped.

Approval would authorize only the files and invariants in Sections 2–5. It would not authorize merge: completed implementation, exact-head CI evidence and a separate merge decision remain required.

Until explicit approval is recorded, this document is a proposal only. No executable code or tests are authorized to change.
