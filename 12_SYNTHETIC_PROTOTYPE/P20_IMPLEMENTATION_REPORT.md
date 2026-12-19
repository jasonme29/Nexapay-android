# P-20 — Synthetic Evidence Record Resolution Implementation Report

**Document ID:** NXP-PROT-031  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED; EXACT-HEAD CI VERIFIED; MERGE APPROVAL PENDING  
**Authorization:** D-033; exact proposal NXP-PROT-030 v0.1  
**Controlling boundary:** D-023

## 1. Outcome

Implemented the approved offline, in-memory synthetic evidence-record resolution improvement. Allocation assertions no longer rely solely on an opaque reference: the reference must resolve to exactly one immutable typed synthetic evidence record in the supplied snapshot, scoped by source namespace.

This establishes referential consistency among invented fixture objects only. It does not establish that an external document exists or is authentic, true, complete, current, legally admissible, authorized, provider-recognized, or evidence of a real settlement.

## 2. Implemented changes

- Added frozen `SyntheticEvidenceRecord` with stable fixture ID, source namespace, reference, fixture kind, obligation ID/version, batch ID, line ID and currency.
- Added ordered `evidence_records` to `AllocationSnapshot`; existing positional fields remain in their prior order.
- Added fail-closed snapshot validation for wrong element types, duplicate record IDs and duplicate source-namespace/reference pairs.
- Added exact resolution for allocation requests. Missing or ambiguous references produce stable findings; resolved records must match obligation ID/version, batch ID, line ID, namespace and currency.
- Added historical validation: every stored allocation assertion must continue to resolve to exactly one record and retain matching bindings.
- Included the complete ordered evidence-record collection in the snapshot fingerprint. Reordering, adding, removing or changing a record changes the fingerprint.
- Preserved evidence records when acceptance returns a new immutable snapshot.
- Updated synthetic fixtures and added adversarial tests for missing, duplicate, cross-namespace, malformed, misbound and historically tampered records; immutability and ordered fingerprint behavior are covered.

## 3. Stable findings added

- `ALLOC-042`: evidence reference does not resolve to exactly one record.
- `ALLOC-043`: resolved record bindings differ from the assertion/obligation/batch/line snapshot.
- `ALLOC-044`: duplicate reference within a source namespace.

Existing duplicate evidence-record IDs are rejected through the snapshot's duplicate-identity validation.

## 4. Preserved invariants

The full existing test suite passed, including regression coverage for P-13/P-15 proposal provenance, payload fingerprints, idempotency and exact replay, append-only multi-generation correction lineage, decision sequence, both amount ceilings, integer minor-unit arithmetic, and settlement validation.

No decision reason was added. No amount field, external evidence object, actor identity, signature, provider verification or trust claim was introduced.

## 5. Changed executable/test surface

- `12_SYNTHETIC_PROTOTYPE/allocation_models.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
- `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

Related project-control records and P-20 evidence documents are updated in the implementation PR.

## 6. Verification

See `P20_TEST_RESULTS.md` for exact commit, workflow run, environment, test count and correction history.

## 7. Limitations and exclusions

- Synthetic fixtures remain caller-supplied and invented.
- Resolution proves only that a reference identifies one matching record in the current in-memory snapshot.
- No authenticity, integrity, truth, completeness, freshness, external existence, legal admissibility, creator identity/authority, provider recognition, real settlement or funds movement is verified.
- No real data/imports, persistence/database, API/service, UI, authentication, multi-user operation, network/cloud, provider/partner integration, fees/accounting, payment initiation/custody/settlement/funds movement, external pilot or production is authorized.
- Passing unit tests are not independent QA, security certification, legal/accounting approval or production-readiness evidence.

D-023 remains controlling. Preserve the 12-system / 136-feature product baseline.
