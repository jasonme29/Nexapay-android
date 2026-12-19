# P-25 — Adversarial Review of Allocation Request Runtime Integrity

**Document ID:** NXP-PROT-040 v0.1  
**Date:** 19 December 2026  
**Baseline:** P-23 merge commit `17bf695848bbfe7d285296c2b6bff133ae47bf64`, with P-24 documentation disposition merged as `73c9793ff105493882d592531b831a72d43ed31d`  
**Review type:** Internal source review; documentation only  
**Files examined:** `allocation_models.py`, `allocation_validation.py`, `allocation_engine.py`, `settlement_models.py`, `settlement_validation.py`, `test_allocation.py`, `test_settlement.py`, and related project controls.

## 1. Executive result

The merged allocation subsystem validates malformed snapshot dataclass fields before downstream structural operations (P-22), and the standalone settlement validator now has an explicit finite collection contract (P-23). The P-21 low-priority observations are dispositioned by P-24.

This review identified one additional medium-priority fail-closed gap at the allocation request boundary. Normal `AllocationRequest` construction validates fields, but the public proposal/acceptance path checks only the dataclass instance type and does not revalidate its runtime fields. The snapshot hardening added in P-22 does not cover caller-supplied request objects.

No executable changes are made or authorized by this review.

## 2. Finding

### P25-01 — MEDIUM — Corrupted AllocationRequest fields can escape controlled proposal/acceptance handling

**Affected areas:** `allocation_models.py:AllocationRequest`; `allocation_engine.py:propose_allocation` and `accept_allocation`; `allocation_validation.py:request_payload_fingerprint`.

**Source observations:**

1. `AllocationRequest.__post_init__` enforces positive integer amounts, non-empty identifiers, a typed `EvidenceAssertion`, supported decision reason and currency normalization for ordinary construction.
2. `propose_allocation` checks `isinstance(request, AllocationRequest)`, but does not preflight the runtime field values before fingerprinting or reading nested assertion fields.
3. `accept_allocation` validates the snapshot and recomputes the proposal, but relies on the request's constructor having remained authoritative after construction.
4. Python frozen dataclasses can still be deliberately corrupted with low-level mutation. This threat model is already explicitly exercised for snapshots in P-22 tests.
5. A corrupted `amount_minor=True` can pass numeric comparisons in proposal calculations because `bool` is an `int` subclass. If the proposal otherwise reaches acceptance, constructing the resulting `AllocationEntry` invokes the strict amount constructor and can raise rather than return a controlled rejection.
6. A corrupted nested `evidence_assertion` or identifier can also cause attribute access, comparison, or serialization behavior outside the intended structured-finding path.

**Impact:** A malformed expected-class request can cause an uncaught exception or bypass the proposal's intended field contract before the final allocation-entry constructor rejects it. This does not affect ordinary correctly constructed immutable request objects; it is an adversarial runtime-integrity gap.

**Recommended correction:** Prepare a narrow implementation proposal to:
- Add an explicit runtime field-contract validator for `AllocationRequest` and its nested `EvidenceAssertion`.
- Validate exact field types and semantic constraints before fingerprinting, comparisons, lookup or proposal generation.
- Return deterministic controlled findings for malformed expected-class requests; do not broadly catch programming errors.
- Ensure both `propose_allocation` and `accept_allocation` fail closed without mutating the supplied snapshot.
- Preserve all existing request fingerprints, proposal recomputation, idempotency, evidence binding, correction lineage, sequence and dual-ceiling invariants.
- Add adversarial tests for bool/float/negative/zero amounts, unhashable or non-text identifiers, corrupted nested assertion fields, unsupported decision reason, malformed optional supersession ID and malformed request fingerprint serialization.

**Proposed finding code:** Reserve `ALLOC-046` for malformed runtime request fields, subject to proposal review. Preserve existing `ALLOC-035` for forged proposal metadata and all other stable codes.

## 3. Areas reviewed with no new finding

- Snapshot field preflight and fail-closed proposal/acceptance behavior remain present from P-22.
- Settlement input containers are restricted to exact built-in tuple/list with independent 10,000-element bounds from P-23.
- Synthetic evidence kind remains descriptive and unused by decision logic, as dispositioned in P-24.
- Redundant settlement `Iterable` imports are absent.
- Existing tests cover forged proposal metadata, forged well-formed request substitution, malformed snapshot records, historical fingerprints, correction chains, replay, ceilings and settlement input boundaries.

These are internal source observations, not independent QA or security assurance.

## 4. Recommended next milestone — P-26

Prepare a narrow corrective implementation proposal for P25-01 only. Proposed executable scope:
- `12_SYNTHETIC_PROTOTYPE/allocation_models.py` only if a shared validator or model helper is needed;
- `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`;
- `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`;
- `12_SYNTHETIC_PROTOTYPE/test_allocation.py).

Prefer the smallest scope that ensures runtime request fields are validated before any unsafe operation. Do not change allocation semantics or introduce new data sources, persistence, APIs, services or integrations.

A separate founder decision is required before executable implementation because this changes the malformed-request handling contract and adds a stable finding code.

## 5. Scope boundary

P-25 is documentation-only. No executable code, tests, workflows, dependencies, APIs, UI, persistence, network or product behavior changed.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real financial data, imports, databases, authentication, cloud, provider integration, fees, accounting, payment initiation, custody, settlement, funds movement, pilot or production is authorized. Preserve all 12 product systems and 136 feature IDs.
