# P-26 — Allocation Request Runtime Integrity Hardening Proposal

**Document ID:** NXP-PROT-041 v0.1  
**Date:** 19 December 2026  
**Source finding:** P25-01 in NXP-PROT-040 v0.1  
**Status:** APPROVED BY FOUNDER; IMPLEMENTED IN PR #22; MERGE APPROVAL PENDING

## 1. Objective

Close P25-01 by validating the runtime field contract of caller-supplied `AllocationRequest` instances and nested `EvidenceAssertion` objects before fingerprinting, comparisons, lookups or allocation proposal/acceptance logic.

The normal dataclass constructors remain the primary validation boundary. This proposal adds a defensive boundary for deliberately corrupted expected-class instances, consistent with the P-22 snapshot hardening approach.

## 2. Proposed contract

- A request must be an `AllocationRequest` instance with all required fields of their declared semantic types.
- Text identifiers and idempotency/allocation keys must be non-empty strings; optional supersession ID must be either `None` or non-empty string.
- Amount must be an exact integer (not bool), strictly greater than zero.
- Currency must be a three-character ASCII alphabetic string in the normalized uppercase form produced by the model.
- Evidence assertion must be an `EvidenceAssertion` instance with valid non-empty string identifiers/reference, valid normalized currency, exact positive integer obligation version and the supported assertion basis.
- Decision reason must equal the currently supported `explicit_evidence` value.
- Invalid expected-class request fields must produce a deterministic `ALLOC-046` error finding, not an uncaught exception.
- `propose_allocation` must return a deterministic invalid proposal with `snapshot_fingerprint="INVALID_REQUEST"`, `payload_fingerprint="INVALID_REQUEST"`, no remaining-balance values and exactly the controlled `ALLOC-046` finding. This keeps request invalidity distinct from the existing `INVALID_SNAPSHOT` marker.
- `accept_allocation` must preflight the proposal request before snapshot fingerprinting/recomputation or entry construction. A malformed request must be rejected with `ALLOC-046` and return the exact original snapshot unchanged.
- Do not broadly catch exceptions or conceal programming errors.

## 3. Authorized implementation scope requested

Proposed executable files:
1. `12_SYNTHETIC_PROTOTYPE/allocation_validation.py` — shared runtime request/evidence assertion field validator.
2. `12_SYNTHETIC_PROTOTYPE/allocation_engine.py` — preflight calls at proposal and acceptance boundaries.
3. `12_SYNTHETIC_PROTOTYPE/test_allocation.py` — adversarial tests.

Do not change `allocation_models.py` unless implementation review demonstrates it is strictly necessary; if so, stop and revise this proposal before touching that file.

Directly related report, test-results, README and project-control documentation may be updated.

## 4. Required tests

- Ordinary valid requests retain byte-for-byte equivalent canonical fingerprints and existing proposal/acceptance behavior.
- Corrupt `amount_minor` with bool, float, zero and negative values; reject deterministically without raising.
- Corrupt each required text field with empty, whitespace, non-string and unhashable values.
- Corrupt currency with malformed, non-ASCII, wrong-length and non-normalized values.
- Replace nested assertion with wrong type; corrupt each assertion field, version and basis.
- Corrupt decision reason and optional supersession ID.
- Exercise both `propose_allocation` and `accept_allocation`; assert stable `ALLOC-046`, deterministic findings and exact snapshot identity/content preservation.
- Ensure malformed requests are rejected before `asdict`, JSON serialization, hashing, sorting, lookup or `AllocationEntry` construction can raise.
- Preserve forged proposal metadata detection (`ALLOC-035`), exact replay, correction history, both amount ceilings, evidence-record resolution and all existing finding codes.
- Run the complete repository test suite on the exact final PR head.

## 5. Acceptance criteria

- No malformed expected-class request escapes as an uncaught exception.
- Proposal generation and acceptance both fail closed with deterministic findings.
- Original snapshot remains unchanged and is returned by identity on acceptance rejection.
- Existing valid request behavior, canonical fingerprints, replay, correction and allocation invariants remain unchanged.
- No new dependency, workflow, persistence, API, service, network, provider integration or external data path.
- Full CI passes; second-pass source/diff review confirms exact approved scope.

## 6. Explicit exclusions

No changes to allocation policy, eligible/allocatable amount semantics, evidence trust, decision vocabulary, currency handling beyond runtime validation, settlement semantics, correction semantics, financial accounting, payment initiation, custody, settlement, funds movement, APIs, databases, UI, authentication, networking, cloud or production architecture.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs.

## 7. Founder decision requested

Approve or decline NXP-PROT-041 v0.1 exactly as written, including the `ALLOC-046` malformed-request finding and the three-file executable scope above. No executable changes are authorized until this decision is recorded.
