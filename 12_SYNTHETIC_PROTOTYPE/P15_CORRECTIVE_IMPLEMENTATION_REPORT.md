# P-15 Corrective Implementation Report

**Document ID:** NXP-PROT-022  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED; FULL-SUITE CI PASSED; FOUNDER MERGE APPROVAL PENDING  
**Authorization:** D-029; exact proposal NXP-PROT-021 v0.1  

## Scope delivered

### P15-01 — multi-generation correction capacity
- Replaced temporary history reconstruction/deletion with active-total calculation over the original validated snapshot.
- The totals helper accepts an optional allocation ID to exclude from active totals.
- Only the active correction target is excluded for the replacement calculation; all historical entries and supersession links remain intact.
- The complete append-only snapshot is still validated after acceptance, preserving obligation and settlement-line ceilings.

### P15-02 — historical idempotency and payload integrity
- Added a shared canonical SHA-256 request fingerprint helper used by new requests and historical validation.
- Snapshot validation rejects duplicate historical idempotency keys with structural error ALLOC-036.
- Each historical allocation is reconstructed as an AllocationRequest; its stored fingerprint is recomputed and checked. Mismatch is structural error ALLOC-037.
- These checks occur inside validate_snapshot, before proposal or replay handling. Invalid history fails closed and is not mutated.

### Replay contract
- Exact replay remains idempotent and does not append history.
- Replaying a historical request after a later correction may return its original superseded entry. That entry is historical evidence, not active allocation.

## Changed executable files

- 12_SYNTHETIC_PROTOTYPE/allocation_engine.py
- 12_SYNTHETIC_PROTOTYPE/allocation_validation.py
- 12_SYNTHETIC_PROTOTYPE/test_allocation.py

No model files, P-01–P-09 executable files, settlement interfaces, workflows, master blueprint or feature register are changed.

## Verification status

GitHub Actions run 50407485670 (run #39) passed the full repository suite on PR head aca6cdfb70bde95d9c83ceabfaf5f3bad2705810: Ubuntu 26.04.1, CPython 3.12.16, 135 tests passed and 0 failed. A subsequent documentation-only update to the test-results record triggers a final-head CI rerun; see P15_TEST_RESULTS.md and the PR conversation for that final-head run.

## Limitations and boundaries

This is an internal synthetic engineering correction, not independent QA, security assurance, accounting approval, provider validation, legal clearance or production readiness. D-023 remains controlling: offline, local, in-memory, Python standard library and invented synthetic data only. No real-data handling, persistence, database, API, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, funds movement, external pilot or production is authorized. Merge requires a separate explicit founder approval.
