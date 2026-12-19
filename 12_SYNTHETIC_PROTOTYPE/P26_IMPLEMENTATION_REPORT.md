# P-26 — Allocation Request Runtime Integrity Implementation Report

**Document ID:** NXP-PROT-042 v0.1  
**Date:** 19 December 2026  
**Authorization:** D-040  
**Proposal:** NXP-PROT-041 v0.1  
**Pull request:** #22 — P-26: harden allocation request runtime validation  
**Implementation head:** `ebba7cae4b71abe0af72e033a918c7a1cf58bfdf`  
**Status:** IMPLEMENTED; EXACT-HEAD CI PASSED; MERGED TO MAIN

## 1. Summary

P-26 closes P25-01 by validating the runtime field contract of expected-class `AllocationRequest` instances and nested `EvidenceAssertion` objects before request fingerprinting, snapshot work, comparisons, lookups or allocation decision logic.

Malformed requests now fail closed with deterministic `ALLOC-046`. Proposal invalidity uses `INVALID_REQUEST` for both request and payload fingerprints, distinct from `INVALID_SNAPSHOT`. Acceptance rejects malformed requests before recomputation or entry construction and returns the exact original snapshot object unchanged.

## 2. Implementation

### Shared request preflight

Added `_well_formed_request` in `allocation_validation.py`. It validates:
- Required request identifiers and keys are non-empty text.
- Amount is an exact positive integer; Boolean and floating-point values are rejected.
- Currency is a normalized three-character uppercase ASCII alphabetic string.
- Optional supersession identifier is either `None` or non-empty text.
- Decision reason is the currently supported `explicit_evidence` value.
- Nested assertion is an `EvidenceAssertion` with valid non-empty identifiers/reference, normalized currency, exact positive integer obligation version and supported assertion basis.
- Existing supported string-enum decision-reason values remain valid.

The public request fingerprint helper now rejects malformed requests with a controlled `ValueError` before dataclass serialization.

### Proposal boundary

`propose_allocation` performs request preflight before snapshot validation or any request fingerprinting and returns a deterministic invalid proposal with:
- `snapshot_fingerprint = "INVALID_REQUEST"`
- `payload_fingerprint = "INVALID_REQUEST"`
- No remaining-balance values
- Exactly one `ALLOC-046` error finding

### Acceptance boundary

`accept_allocation` performs the same preflight before snapshot fingerprinting, proposal recomputation, lookups or entry construction. A malformed request returns a rejected result with `ALLOC-046` and the exact original snapshot object.

## 3. Tests

Added adversarial tests for malformed numeric fields, every required request and nested assertion text field (empty, whitespace, null, list and mapping), malformed currencies, invalid optional supersession IDs, unsupported decision reason and assertion basis, wrong nested assertion type, malformed version, deterministic proposal findings, acceptance fail-closed behavior, original snapshot identity preservation, direct fingerprint rejection and canonical valid fingerprints.

The complete repository synthetic prototype suite passed **177/177** on GitHub Actions run #116 (run ID `50469080143`), Ubuntu / CPython 3.12.16, against implementation source commit `ebba7cae4b71abe0af72e033a918c7a1cf58bfdf`.

## 4. Scope review

Only the three authorized executable files changed:
1. `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
2. `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
3. `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

Other changes are directly related project-control and documentation updates. No model file, allocation policy, evidence trust rule, settlement behavior, dependency, workflow, persistence, API, UI, authentication, network, provider integration or product scope was changed.

## 5. Preserved invariants and boundaries

- Existing valid request fingerprints remain canonical.
- Existing supported string-enum decision reason remains accepted.
- Existing `ALLOC-035` forged proposal metadata behavior remains covered.
- Snapshot structural validation, historical lineage, replay, correction, amount ceilings and evidence-record binding remain covered by the full suite.
- D-023 remains controlling: offline, local, in-memory, invented synthetic data only.
- No real data, external integrations, persistence, payment initiation, custody, settlement, funds movement, pilot or production is authorized.
- Preserve all 12 product systems and 136 feature IDs.

## 6. Review and merge

The PR diff was reviewed against D-040. The three executable files match the authorized scope. The final PR head `8c70ce9a0f2c8963086d698dfe3f658c4e0a6880` passed GitHub Actions run #120 (`50469233414`): 177 passed, 0 failed, 0 errors, Ubuntu / CPython 3.12.16. Second-pass scope review confirmed only the three authorized executable files changed. PR #22 was squash-merged to `main` as `c25b61d118ba3a905e09175463ef2a56c61c1028` after separate founder approval. P-26 is closed.
