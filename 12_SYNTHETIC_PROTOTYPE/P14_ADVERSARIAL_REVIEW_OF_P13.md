# P-14 Adversarial Review of the Merged P-13 Allocation Engine

**Document ID:** NXP-PROT-020  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** SOURCE REVIEW COMPLETED; CORRECTIVE IMPLEMENTATION NOT AUTHORIZED  
**Review baseline:** `main` at `60521cc7b9e95c63c3f68927ead80fcb95a3c5c2`  
**P-13 implementation:** PR #6 merge commit `2e90055538bfa3575ba2568d3650bd5eb7d33b00`

## 1. Purpose and limits

This is a focused internal adversarial review of the merged P-13 allocation implementation. The review examined the current `main` versions of:

- `allocation_models.py`
- `allocation_validation.py`
- `allocation_engine.py`
- `test_allocation.py`
- `settlement_models.py` and `settlement_validation.py`

The review specifically challenged correction chains, amount-ceiling calculations, historical idempotency/provenance, malformed inputs, deterministic behavior and the claims made by P-13. It is not independent QA, a security audit, accounting approval, provider validation, legal clearance or production-readiness assessment.

No executable files were changed during P-14.

## 2. Verified baseline

- P-13 was merged to `main` as `2e90055538bfa3575ba2568d3650bd5eb7d33b00`.
- The exact P-13 PR head `3381adc54f900b969128df84ca744be5257e7562` passed GitHub Actions run `50405344196` (and run `50405311356`).
- The full suite reported **126 passed, 0 failed** on the tested PR head.
- The current `main` control-document head at the start of P-14 was `60521cc7b9e95c63c3f68927ead80fcb95a3c5c2`.

Passing tests are useful evidence for the tested cases; they do not prove untested correction-history and corrupted-snapshot cases are safe.

## 3. Findings

### P14-01 — MEDIUM: multi-generation correction chains understate available capacity during proposal

**Location:** `allocation_engine.py`, `propose_allocation()`, the `balance_snapshot` construction for `supersedes_allocation_id`.

The correction path removes only the directly superseded target entry from a temporary snapshot:

```python
allocations=tuple(
    x for x in snapshot.allocations
    if x.allocation_id != request.supersedes_allocation_id
)
```

This breaks the historical supersession chain while calculating the pre-correction balance.

Example using invented amounts and one obligation/line with a ceiling of 1,000 minor units:

1. A-1 allocates 400.
2. A-2 allocates 700 and supersedes A-1. The active allocation is 700.
3. A-3 is proposed to supersede A-2 with an amount of 900.

When A-3 is proposed, the temporary snapshot removes A-2 but leaves A-1. Because A-2 was the record marking A-1 as superseded, A-1 becomes active in the temporary snapshot. The engine therefore calculates only 600 remaining instead of 1,000 and can reject the valid 900 correction.

The final full history would correctly mark A-1 and A-2 as superseded by the chain A-1 → A-2 → A-3. The defect is in the intermediate balance calculation, not evidence that the final dual-ceiling validator permits an over-allocation.

**Impact:** A valid correction after one or more prior corrections can be incorrectly blocked. This is a functional correctness defect in a core supported workflow.

**Required correction:**
- Calculate correction capacity from the active allocation set while excluding the active target, without resurrecting superseded ancestors.
- Prefer a single well-defined helper for “active totals excluding the allocation being replaced,” and use it for both obligation and line ceilings.
- Add a three-generation correction regression test where A-1 is superseded by A-2 and A-3 supersedes A-2.
- Test both obligation and line remaining balances, plus a correction amount that should fit the full capacity but exceeds the incorrectly reduced capacity.
- Retain post-acceptance validation against the complete immutable history.

### P14-02 — MEDIUM: historical idempotency and payload provenance are not validated

**Location:** `allocation_validation.py`, `validate_snapshot()`; `allocation_engine.py`, `propose_allocation()` and `accept_allocation()`.

P-13 prevents the normal engine path from accepting the same idempotency key twice and recomputes the incoming proposal before acceptance. However, validation of an existing snapshot does not currently enforce either of these historical invariants:

1. Each idempotency key belongs to at most one historical allocation entry.
2. Each stored `payload_fingerprint` equals the fingerprint recomputed from that entry's own request-equivalent fields.

The replay branch trusts the stored `payload_fingerprint` when it searches historical entries. Consequently, a manually constructed or corrupted snapshot can contain duplicate idempotency keys, or an entry whose stored fingerprint does not describe its own obligation, line, amount, currency, evidence and correction fields. Such a snapshot can pass the current allocation-history checks if its other references and amount ceilings are valid. A later request can then be reported as `idempotent_replay` based on misleading historical metadata.

This does not show that the normal, tested acceptance path creates such a snapshot. It shows that the snapshot validator does not independently establish the historical replay/provenance invariants that the acceptance path relies on.

**Impact:** Ambiguous or false replay classification when a snapshot is malformed, manually assembled or corrupted. The reported replay entry may not represent the incoming request.

**Required correction:**
- Validate uniqueness of historical idempotency keys; any duplicate should be a structural error, even if payloads match.
- Reconstruct the canonical request-equivalent payload from every historical `AllocationEntry` and verify its stored fingerprint.
- Reject malformed historical provenance before proposal or replay handling.
- Add tests for duplicate keys with same payload, duplicate keys with conflicting payloads, and a forged fingerprint attached to an otherwise valid entry.
- Keep exact replay idempotent only when the validated historical entry matches the complete canonical request.

## 4. Additional observations (not separate findings)

- P-13's proposal recomputation, stale-snapshot check, evidence string contract, sequence monotonicity, correction identity checks and post-acceptance dual-ceiling validation are present in the reviewed source.
- `validate_snapshot()` correctly checks many malformed collection and element-type cases before fingerprinting. P-14 did not find a new failure in those tested-by-inspection paths.
- An exact replay after a later correction can return the original historical entry, which may now be superseded. This may be appropriate as a replay of the original decision, but the API contract should explicitly say that `idempotent_replay` returns the historical result, not necessarily the currently active allocation.
- The review did not independently execute a new CI run. The 126/126 result remains evidence for the exact P-13 PR head recorded above, not a fresh P-14 test result.

## 5. Recommended next step

Prepare a narrow P-15 corrective implementation proposal for P14-01 and P14-02. The proposal should identify exact files, invariants, tests and exclusions. No executable changes should be made until the founder separately approves that proposal.

## 6. Authorization boundary

P-14 is documentation/review only. It does not authorize code changes.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, imports, filesystem persistence, database, API, UI, authentication, network, cloud, provider integration, fee calculation, accounting, payment initiation, funds movement, external pilot or production is authorized. The complete 12-system / 136-feature master blueprint remains unchanged.

P-14 does not close legal, privacy, security, provider, accounting, operational or production-readiness gates.
