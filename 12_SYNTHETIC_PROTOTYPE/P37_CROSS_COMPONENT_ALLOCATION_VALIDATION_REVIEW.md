# P-37 — Cross-Component Adversarial Review of Allocation Snapshot Validation

**Document ID:** NXP-PROT-061 v0.1  
**Date:** 19 December 2026  
**Baseline:** P-35 merge commit `5618961866541fa09e0640e989d5b4842abe7825`  
**Review type:** Internal source review; documentation only  
**Files examined:** `allocation_validation.py`, `allocation_engine.py`, `allocation_models.py`, `settlement_models.py`, `test_allocation.py`, P-22 through P-36 artifacts.

## 1. Executive result

The review confirmed two remaining fail-closed gaps in the allocation validation boundary. Both are in-process synthetic robustness issues; neither demonstrates external exploitation or a defect in ordinary correctly constructed records.

- Snapshot validation still relies on subclass-friendly checks and dynamic field/container behavior.
- The proposal-generation entrypoint still performs an unsafe `isinstance` request check before P-28's exact-type preflight, even though P-35 corrected the acceptance entrypoint.

## 2. Findings

### P37-01 — MEDIUM — Snapshot validator can execute hostile subclass and field behavior before controlled rejection

**Affected area:** `allocation_validation.py:validate_snapshot`, `_well_formed_record`, `_valid_text`, `_valid_currency`.

**Source observations:**
1. `validate_snapshot` uses `isinstance(snapshot, AllocationSnapshot)`; an AllocationSnapshot subclass can pass and override attribute access before snapshot collections are read.
2. `_well_formed_record` uses `isinstance(item, expected)` and then normal `getattr`/attribute reads. A hostile subclass of PaymentObligation, SettlementBatch, SettlementLine, LineEligibility, SyntheticEvidenceRecord or AllocationEntry can raise during validation.
3. Nested AllocationEntry evidence uses `isinstance(assertion, EvidenceAssertion)` followed by dynamic field reads; a hostile EvidenceAssertion subclass can raise.
4. Snapshot collections and SettlementBatch.line_ids use `isinstance(..., tuple)`, admitting tuple subclasses whose overridden iteration can execute.
5. `_valid_text` and `_valid_currency` admit str subclasses and call methods such as `strip`, `isascii` and `isalpha`; hostile overrides can execute before the validator returns findings.
6. The models normalize accepted list/tuple inputs to built-in tuples during ordinary construction, so exact tuple checks at the stored snapshot boundary do not remove a documented need for subclass compatibility.

**Impact:** A deliberately corrupted or adversarial snapshot can escape P-22's intended deterministic ALLOC-030/ALLOC-045 rejection path with an uncaught exception or custom behavior during validation.

**Recommended correction:** Require the exact AllocationSnapshot and exact record model types before field access; require exact built-in tuple containers for stored collections and line IDs; require exact built-in strings for snapshot text/currency fields; require exact EvidenceAssertion within AllocationEntry; preserve exact integer checks, existing enum compatibility for AllocationDecisionReason, and existing ALLOC-030/ALLOC-045/ALLOC-020 dispositions. Use safe class-type checks to distinguish malformed expected-model subclasses from unrelated values without consulting instance `__class__` properties.

### P37-02 — MEDIUM — propose_allocation still invokes isinstance on an untrusted request value

**Affected area:** `allocation_engine.py:propose_allocation`.

**Source observations:**
1. The first operation is `isinstance(request, AllocationRequest)`.
2. Python may consult an unrelated object's `__class__` property during `isinstance`; a hostile property can raise.
3. The safe P-28 `request_runtime_issue` exact-type preflight is called only after this check.
4. P-35 fixed the corresponding acceptance path but did not change proposal generation.

**Impact:** A malformed request supplied to the public proposal-generation entrypoint can execute custom behavior or raise before the established TypeError/ALLOC-047 behavior is reached.

**Recommended correction:** Use `type(request)` dispatch before any instance operation. Preserve the current public contract: unrelated non-request values raise the existing TypeError; AllocationRequest subclasses produce the existing invalid-request proposal with `ALLOC-047`; exact requests continue into P-28 `ALLOC-046`/`ALLOC-047` preflight. Add hostile `__class__` property coverage for `propose_allocation`.

## 3. Areas reviewed with no new finding

- P-28 request/assertion exact-type preflight and P-35 acceptance dispatch remain present.
- P-32 proposal metadata preflight remains ahead of fingerprint comparisons.
- P-22 integer minor-unit validation uses exact built-in integers and excludes bool.
- P-23 settlement iterable inputs remain bounded to exact built-in tuple/list with pre-traversal limits at the settlement API boundary.
- Existing evidence binding, historical fingerprint, idempotency, correction lineage, decision sequence and dual-ceiling logic remain present.

## 4. Recommended next milestone — P-38

Prepare one narrow corrective proposal with executable scope limited to:
- `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
- `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

Specify exact runtime contracts, stable finding behavior, enum compatibility and adversarial tests for both findings. Implement, test, review and merge under standing delegation D-054.

## 5. Scope and limitations

P-37 is documentation-only. No executable files, tests, workflows, dependencies, APIs, UI, persistence, network or product behavior changed.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs. No real data, external integrations, authentication, APIs, database, persistence, network, cloud, payment initiation, custody, settlement, funds movement, pilot or production.
