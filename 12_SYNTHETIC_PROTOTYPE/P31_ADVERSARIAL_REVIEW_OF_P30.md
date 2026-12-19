# P-31 — Adversarial Review of Merged P-30 Proposal Runtime Hardening

**Document ID:** NXP-PROT-052 v0.1  
**Date:** 19 December 2026  
**Baseline:** P-30 squash merge commit `d4477ead3c97f8adcd828d2c0d2dcc0290d3e341`  
**Review type:** Internal adversarial source review; documentation only  
**Files examined:** `allocation_engine.py`, `allocation_models.py`, `allocation_validation.py`, `test_allocation.py`, P-26 through P-30 reports/reviews, and project-control records.

## 1. Executive result

P-30 closes P29-01 for the outer proposal-container boundary: `accept_allocation` now requires the exact `AllocationProposal` runtime type before reading proposal attributes. Hostile subclasses overriding `__getattribute__` or the `request` descriptor are rejected with `ALLOC-035`; the regression tests confirm zero hostile reads and preservation of the exact original snapshot object.

The review identified one additional medium-priority gap in the fields of an otherwise exact `AllocationProposal`. The dataclass is frozen but does not enforce field runtime types. An exact base-class proposal can therefore be deliberately corrupted (for example with `object.__setattr__`) so a metadata field contains an object with hostile comparison behavior. Acceptance compares `proposal.snapshot_fingerprint` with the current fingerprint before validating the proposal metadata field contract. A hostile `__eq__`/`__ne__` can raise instead of returning a controlled result. Similar unsafe comparisons exist for payload fingerprint, findings and remaining-balance fields during metadata recomputation.

This is a synthetic in-process robustness finding, not evidence of external exploitation. P-30 remains merged and its 185/185 CI evidence remains valid for the tested PR head.

## 2. Finding

### P31-01 — MEDIUM — Exact proposal containers can carry malformed metadata fields that execute custom comparison behavior

**Affected area:** `allocation_engine.py:accept_allocation`; `allocation_models.py:AllocationProposal`; `test_allocation.py`.

**Source observations:**

1. `AllocationProposal` is declared as a frozen dataclass with fields `request`, `snapshot_fingerprint`, `payload_fingerprint`, two optional remaining-balance fields, and `findings`. The class declaration has no runtime field-contract validation.
2. Frozen dataclasses prevent ordinary attribute assignment but do not make field values immutable or type-safe against deliberate low-level mutation or malformed construction.
3. P-30's exact outer-type guard correctly prevents subclass attribute overrides, but it does not validate the field types of an exact `AllocationProposal`.
4. After the nested request preflight, `accept_allocation` evaluates `proposal.snapshot_fingerprint != current_fingerprint` before proposal metadata fields have been validated. A malformed value with custom comparison behavior can raise at this point.
5. Later metadata comparisons evaluate `proposal.request`, `payload_fingerprint`, `snapshot_fingerprint`, `findings`, and remaining-balance fields against recomputed values. Those comparisons also require a validated, constrained field contract.
6. Existing P-30 hostile-subclass tests exercise the outer container boundary, but do not exercise malformed fields stored inside an exact base-class proposal.

**Impact:** The acceptance boundary is protected against hostile proposal subclasses but is not fully fail-closed for malformed metadata inside an exact proposal instance. An exception may escape before the engine can return a deterministic rejection. This is a synthetic-prototype robustness issue; it does not demonstrate an external attack path or compromise of ordinary proposals.

**Recommended correction:** Prepare a narrow P-32 proposal that:
- Defines exact runtime contracts for every `AllocationProposal` field before any comparison, hashing, formatting or other behavior-sensitive operation.
- Requires the intended exact string type for fingerprints, an exact tuple for findings, and exact supported integer/None forms for remaining-balance values; retain and explicitly validate the exact `AllocationRequest` contract.
- Returns a stable controlled finding for malformed proposal metadata (reuse `ALLOC-035` unless a new public code is demonstrably necessary).
- Preserves current behavior for well-formed base-class proposals, stale proposals, forged metadata, idempotent replay, correction lineage, evidence binding and dual ceilings.
- Adds adversarial tests using malformed exact-base-class proposals with hostile comparison objects in each relevant field, asserting no hostile comparison is invoked, deterministic rejection and exact original snapshot identity.
- Avoids broad exception swallowing and does not weaken the P-28/P-30 exact runtime-type guards.

## 3. Areas reviewed with no new finding

- P-30 exact `AllocationProposal` type check occurs before proposal attribute access.
- Hostile `__getattribute__` and `request` property subclasses are rejected with exactly one `ALLOC-035`; test counters remain zero.
- The ordinary wrong-type path retains `ALLOC-035` and preserves the original valid snapshot object.
- Exact request/assertion runtime preflight remains before request-field processing and retains P-28 `ALLOC-046`/`ALLOC-047` behavior.
- Existing proposal metadata recomputation, stale-proposal, replay, correction lineage, evidence record binding, decision-sequence and dual-ceiling paths remain present in the reviewed source.
- P-30 changed only its two authorized executable files; its documentation and CI records are directly related.
- P-30 exact PR head `3c605438404cc5881a36b542fcd29a6962ab0038` passed GitHub Actions run #149: 185 passed, 0 failed, 0 errors, Ubuntu / CPython 3.12.16.

These are internal source-review observations, not independent QA, security assurance, legal/accounting approval, provider validation or production readiness.

## 4. Recommended next milestone — P-32

Prepare a narrow implementation proposal for P31-01 only. Specify the exact proposal-field contract, stable rejection behavior, authorized files and hostile-value regression tests. No executable code changes are authorized by P-31.

## 5. Scope boundary

P-31 is documentation-only. No executable code, tests, workflows, dependencies, APIs, UI, persistence, network or product behavior changed.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real financial data, imports, databases, authentication, cloud, provider integration, fees, accounting, payment initiation, custody, settlement, funds movement, pilot or production is authorized. Preserve all 12 product systems and 136 feature IDs.
