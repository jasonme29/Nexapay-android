# P-12 Adversarial Review of the Synthetic Allocation Engine

**Document ID:** NXP-PROT-017  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** SOURCE REVIEW COMPLETED; CORRECTIVE IMPLEMENTATION NOT AUTHORIZED  
**Review basis:** P-11 source merged to `main` after GitHub Actions run 50402650129 passed 109 tests.

## 1. Purpose and limits

This is a focused internal adversarial source review of the P-11 allocation models, snapshot validation, proposal/acceptance engine and tests. It is not independent QA, a security audit, accounting approval, provider validation or production readiness assessment.

The review inspected:
- `allocation_models.py`
- `allocation_validation.py`
- `allocation_engine.py`
- `test_allocation.py`
- P-08 settlement model and validation interfaces used by P-11.

The review is deliberately stricter than the passing unit-test result. Passing tests establish that the tested cases pass; they do not prove that all malformed or adversarial inputs are safe.

## 2. Verified baseline

- P-11 CI run: **50402650129 — success**.
- Tested PR head: `b16cc2921d6c5f898ffc04e77f919fe59c38af5a`.
- Complete test command: `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`.
- Result: **109 tests passed, 0 failed**.
- PR #4 squash merge to `main`: `79c700daaa24a4058a79319524dd9bacda27e692`.

The CI result is valid evidence for that tested source snapshot. The findings below identify additional cases not covered by the current tests.

## 3. Findings

### P12-01 — HIGH: acceptance trusts caller-supplied proposal metadata

**Location:** `allocation_engine.py`, `accept_allocation()`.

Acceptance checks the proposal's snapshot fingerprint, then recalculates a fresh proposal from the request. However, when constructing the accepted `AllocationEntry`, it stores `proposal.payload_fingerprint` from the caller-supplied proposal rather than the freshly recalculated fingerprint. It also does not require the supplied proposal's payload fingerprint or findings to match the refreshed proposal.

Because `AllocationProposal` is a public dataclass, a caller can construct or alter a proposal object while retaining a current snapshot fingerprint. The engine may accept a request while recording a forged payload fingerprint or ignoring caller-visible proposal findings. The current implementation recomputes substantive request findings, which limits the impact, but the stored provenance is not guaranteed to describe the accepted request.

**Required correction:** acceptance must derive all persisted metadata from a freshly recomputed proposal; compare request/payload fingerprints; never trust caller-supplied findings or payload metadata. Add forged-proposal tests.

### P12-02 — HIGH: supersession graph is not validated for cycles and lineage consistency

**Location:** `allocation_validation.py`, `validate_snapshot()` and `active_allocations()`.

The validator checks whether a supersession target exists and whether a target is referenced more than once. It does not reject self-reference, cycles, or a supersession edge that changes obligation, line, batch, namespace or currency in pre-existing snapshot history. A cycle can cause multiple entries to be marked superseded, leaving no active allocation for that lineage without a valid correction chain.

**Required correction:** validate the supersession graph as an acyclic, single-successor lineage; reject self-links and identity/currency changes; define and enforce sequence ordering; preserve deterministic findings. Add self-cycle, multi-node cycle, cross-identity and duplicate-successor tests.

### P12-03 — MEDIUM: malformed evidence values can raise runtime exceptions

**Location:** `allocation_models.py`, `AllocationRequest.__post_init__`; `allocation_engine.py`, `_base_findings()`.

The request model does not validate `evidence_reference` as a string. The engine later calls `.strip()`. Values such as `None` or a non-string object can raise `AttributeError` rather than returning a controlled validation finding or rejecting the model at construction.

**Required correction:** define the model contract for evidence (string required, empty allowed only to produce a review finding if that remains intentional); reject non-string values deterministically. Add null and non-string tests.

### P12-04 — MEDIUM: malformed snapshot collections can fail before validation is surfaced

**Location:** `allocation_engine.py`, `snapshot_fingerprint()` and `propose_allocation()`.

`validate_snapshot()` can identify non-model objects in snapshot collections, but the proposal flow subsequently fingerprints and sorts the raw collections using model attributes and `dataclasses.asdict()`. A malformed object can therefore raise an exception before a structured error result is returned. This weakens the advertised fail-closed behavior for untrusted or corrupted snapshots.

**Required correction:** validate snapshot object types before fingerprinting or sorting; ensure invalid snapshots return a deterministic rejected/review result without invoking unsafe attribute access. Add malformed-object tests for every collection.

### P12-05 — MEDIUM: historical allocation sequence and amount invariants are incomplete

**Location:** `allocation_validation.py`, `validate_snapshot()`.

The current snapshot validator checks references and some namespace/currency relationships, while proposal-time calculations check aggregate ceilings. It does not fully validate decision-sequence uniqueness/ordering or the complete correction history as a coherent append-only log. A snapshot containing inconsistent historical ordering can still be treated as structurally acceptable.

**Required correction:** define sequence semantics, validate uniqueness and monotonicity, and validate that each superseding decision follows its target. Add adversarial history-order and duplicate-sequence tests.

### P12-06 — LOW: public API contract and outcome taxonomy need sharper definition

The engine returns proposal findings as a sorted tuple and acceptance outcomes such as `rejected` and `review_required`, but the contract should explicitly define whether every structural error prevents proposal generation, whether review-only findings always prevent acceptance, and how idempotent replay differs from conflicting replay. Current behavior is conservative in the tested paths, but the public contract should be explicit.

**Required correction:** document the outcome matrix and add table-driven tests for combinations of errors, review findings, replay and stale proposals.

## 4. Existing strengths retained

- Integer minor-unit arithmetic rejects booleans and floats.
- Obligation and settlement-line ceilings are independent.
- Amount/time coincidence is not used as allocation evidence.
- Currency, source namespace and line type are checked.
- Proposal and acceptance are separate operations.
- Snapshot fingerprints protect against stale proposals.
- Corrections append a new entry rather than deleting the prior entry.
- Existing tests cover partial allocations, ceilings, duplicate IDs, replay, stale proposals, corrections and large integer arithmetic.

## 5. Recommended corrective sequence

1. Fix proposal authenticity/provenance (P12-01).
2. Validate supersession graph and lineage (P12-02).
3. Harden evidence input contracts (P12-03).
4. Make malformed snapshot handling fail closed (P12-04).
5. Define and validate decision-sequence history (P12-05).
6. Clarify outcome semantics and add table-driven coverage (P12-06).
7. Run the entire repository suite in GitHub Actions on the exact corrected commit.
8. Re-review the resulting diff and test evidence before closing P-12.

## 6. Authorization boundary

This document is a review artifact only. It does not authorize corrective code changes. Any P-12 implementation must be separately proposed and explicitly approved by the founder, with exact files, invariants, tests and exclusions.

D-023 remains controlling: offline, local, in-memory, synthetic-only. No real data, file imports, persistence, database, API, UI, authentication, network, provider integration, fee calculation, accounting, payment initiation, funds movement, external pilot or production is authorized. P-11's 109 passing tests do not close legal, privacy, security, provider, accounting or operational readiness gates.
