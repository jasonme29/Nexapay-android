# P-21 — Adversarial Integrity Review of the Merged P-20 Allocation Subsystem

**Document ID:** NXP-PROT-033 v0.1  
**Review date:** 19 December 2026  
**Baseline:** P-20 merge commit `d9047a2b034fad98de42d98597aca9d1ec19121c`  
**Review type:** Internal source review; documentation only  
**Files examined:** `allocation_models.py`, `allocation_validation.py`, `allocation_engine.py`, `settlement_validation.py`, `test_allocation.py`, and the P-20 reports / project controls.

## 1. Executive result

P-20 is correctly bounded to immutable, caller-supplied synthetic evidence records and exact in-snapshot reference resolution. The reviewed path preserves the major previously introduced safeguards: exact evidence binding, snapshot fingerprinting, proposal recomputation, append-only correction history, unique historical idempotency keys, payload fingerprint verification, monotonic decision sequence, and both allocation ceilings.

The P-20 implementation does **not** establish that a synthetic record is authentic, externally sourced, true, authoritative, complete, or evidence of real settlement. No such claim is made here.

The review found **two actionable robustness findings** and **two low-priority design observations**. No issue identified in this review justifies expanding the prototype beyond D-023.

## 2. Findings

### P21-01 — MEDIUM — Corrupted dataclass fields can escape controlled validation

**Affected areas:** `allocation_validation.py:validate_snapshot`; historical request reconstruction; identity counting and lookup construction.

The validator handles wrong collection types and wrong element classes, but it assumes that instances of the expected dataclasses still contain valid field values. Python frozen dataclasses can be deliberately corrupted through low-level operations such as `object.__setattr__` (the existing test suite already uses this technique to simulate malformed snapshots).

For example, a corrupted identity field that becomes an unhashable value can raise during `Counter` construction or dictionary construction. A corrupted historical entry can also raise while `validate_snapshot` reconstructs an `AllocationRequest`. Those exceptions can escape the validator instead of producing a controlled finding and a fail-closed result.

**Impact:** The normal constructors enforce their field contracts, so ordinary well-formed inputs are not affected. The gap is specifically in the adversarial/malformed-snapshot boundary that the engine otherwise claims to handle fail-closed.

**Recommended correction:** Validate the runtime type and shape of every field consumed by structural validation before hashing, sorting, reconstructing requests, or deriving relationships. Convert malformed historical objects into stable error findings; do not broadly swallow programming errors. Add adversarial tests that corrupt identity, currency, evidence assertion and fingerprint-related fields through low-level mutation, then assert that validation, proposal and acceptance return controlled rejection rather than raising.

### P21-02 — MEDIUM — Standalone settlement validator eagerly materializes arbitrary iterables

**Affected area:** `settlement_validation.py:validate_settlements`.

The validator accepts any `Iterable` and immediately materializes it as a tuple. Exception-raising generators are handled, but an infinite or excessively large iterable can block indefinitely or consume unbounded memory before validation completes.

**Impact:** This does not affect the repository's current finite tuple fixtures. It is a resource-exhaustion edge at the public function boundary, not evidence of a current production exposure; the prototype is offline and synthetic-only.

**Recommended correction:** For the synthetic prototype, make the accepted collection contract explicit and bounded. Prefer a documented finite sequence contract (or a separately approved maximum item count) over attempting to infer whether an arbitrary iterator is finite. Add tests for rejected unsupported iterable shapes and over-limit collections if a limit is approved. Do not add streaming, persistence or service behavior.

### P21-03 — LOW — Synthetic evidence kind is descriptive but unconstrained

**Affected area:** `SyntheticEvidenceRecord.evidence_kind`.

The field is required to be non-empty but accepts any string. It is currently descriptive only and does not influence matching, acceptance, allocation amount or trust. This is not an acceptance bypass today.

**Recommendation:** Keep it explicitly non-authoritative and unused for decision logic. If future behavior branches on evidence kind, introduce a finite documented vocabulary and tests before doing so. No immediate code change is necessary.

### P21-04 — LOW — Duplicate Iterable import remains in settlement validator

**Affected area:** `settlement_validation.py` imports.

The module imports `Iterable` from both `collections.abc` and `typing`. This is redundant and has no demonstrated runtime impact.

**Recommendation:** Remove the duplicate import during an authorized cleanup touching this file; do not create a separate milestone solely for this cosmetic change.

## 3. Safeguards confirmed in reviewed paths

- Synthetic evidence records are immutable dataclasses and are carried in an ordered snapshot collection.
- A current allocation assertion must resolve to exactly one record scoped by source namespace and evidence reference.
- Resolved evidence bindings must match obligation ID, obligation version, batch ID, line ID and currency.
- Historical assertions are re-resolved against the supplied snapshot.
- Snapshot fingerprints include the ordered evidence-record collection.
- Proposal fields are recomputed before acceptance; stale proposals are rejected.
- Historical idempotency keys and payload fingerprints are validated.
- Correction lineage preserves append-only history and single-successor identity rules.
- Active allocation totals are checked against both explicit ceilings.
- Arithmetic remains integer minor-unit arithmetic; no implicit amount inference or cross-currency allocation was introduced.

These confirmations are limited to internal source inspection and existing automated test evidence. They are not independent QA, security assurance, accounting approval, legal clearance or production readiness.

## 4. Verification context

P-20's exact final PR head `f5a966c273bda13f452f880950f022868cfa89ea` passed GitHub Actions run #74 (run ID `50464813995`): **161 tests passed, 0 failed**, on CPython 3.12.16. P-20 was then squash-merged as `d9047a2b034fad98de42d98597aca9d1ec19121c`.

P-21 changes documentation only. The P-20 test result remains evidence for the P-20 tested code snapshot; it does not mean the newly documented P-21 edge cases have been tested or fixed.

## 5. Recommended next milestone — P-22

Prepare a narrow corrective implementation proposal for P21-01 only:

1. Harden allocation snapshot validation against corrupted dataclass field values.
2. Ensure malformed historical entries produce deterministic validation findings rather than uncaught exceptions.
3. Ensure proposal and acceptance fail closed on those malformed snapshots without mutating the original snapshot.
4. Add adversarial tests covering corrupted identity fields, corrupted evidence assertion fields and malformed historical entries.
5. Preserve every P-13/P-15/P-20 invariant and all existing stable finding codes.

P21-02 should remain a separately scoped decision because choosing a finite input contract or maximum collection size is a behavior/API decision. P21-03 and P21-04 need no immediate implementation.

## 6. Scope boundary

P-21 made no executable code, test, workflow, API, UI, persistence, network or provider changes. D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real financial data, imports, databases, authentication, cloud, external evidence verification, provider integration, fees, accounting, payment initiation, custody, settlement, funds movement, pilot or production is authorized.

The complete NEXAPAY baseline remains **12 product systems and 136 feature IDs**. This review neither removes nor redefines that scope.


## 7. P-21 low-priority finding disposition — P-24

P-24 (NXP-PROT-039 v0.1) reviewed the merged source after P-23:

- **P21-03 — closed without code change:** `evidence_kind` remains non-empty descriptive metadata. Source inspection confirms no allocation decision logic branches on it. It remains non-authoritative; any future semantic branching requires a separate finite-vocabulary proposal and tests.
- **P21-04 — resolved in P-23:** the obsolete duplicate `Iterable` imports are absent from the merged `settlement_validation.py`.
- P21-01 was addressed by P-22 and P21-02 by P-23.

See `P24_P21_FINDING_DISPOSITION.md`. This is an internal source review, not independent assurance. D-023 remains controlling.
