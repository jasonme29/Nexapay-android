# P-13 Corrective Implementation Report

**Document ID:** NXP-PROT-019  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED — AUTOMATED CI PASSED  
**Authorization:** D-028 / NXP-PROT-018 v0.1  
**Branch:** p13-allocation-corrections

## 1. Scope delivered

P-13 implements the six approved correction areas from P-12 without changing product scope or the D-023 operating boundary.

### P13-01 — proposal provenance
- Acceptance recomputes a fresh proposal from the current snapshot and original request.
- Supplied request, snapshot fingerprint, payload fingerprint, findings and balance metadata must exactly match the recomputed proposal.
- Accepted entry provenance is populated only from the refreshed proposal.
- Forged or altered proposal metadata is rejected with ALLOC-035.

### P13-02 — correction lineage
- Self-supersession is rejected.
- Each historical allocation may have only one direct successor.
- A correction must preserve obligation, line, batch, namespace and currency identity.
- Supersession must point to an earlier decision sequence.
- Tuple order is append order; decision sequences must be unique and strictly increasing.
- Full history remains immutable and active balances are recomputed excluding superseded entries.
- Earlier-target ordering prevents valid cycles; a defensive lineage walk also checks for cycles.

### P13-03 — evidence types
- AllocationRequest and AllocationEntry reject non-string evidence references at construction.
- Empty/whitespace strings remain review findings rather than being silently coerced.

### P13-04 — malformed snapshots
- Snapshot and collection structure/type checks run before fingerprinting, sorting or model serialization.
- Wrong snapshot types, malformed collection containers and wrong element types produce controlled findings and block proposal/acceptance.
- No malformed item is silently discarded for a successful decision.

### P13-05 — history and amount invariants
- History sequence uniqueness and append-order monotonicity are validated.
- Supersession target order and lineage identity are validated.
- Active allocation totals are recomputed from history.
- Both explicit obligation eligibility and settlement-line allocatable ceilings are checked against active totals.

### P13-06 — outcome taxonomy
- Structural errors block proposal acceptance.
- Review findings block acceptance.
- Exact same-key/same-payload replay returns outcome idempotent_replay without adding history.
- Reuse of an idempotency key with a different payload remains a conflict.
- Proposal acceptance returns only accepted, rejected, review_required or idempotent_replay outcomes.

## 2. Files changed

- 12_SYNTHETIC_PROTOTYPE/allocation_models.py
- 12_SYNTHETIC_PROTOTYPE/allocation_validation.py
- 12_SYNTHETIC_PROTOTYPE/allocation_engine.py
- 12_SYNTHETIC_PROTOTYPE/test_allocation.py
- 12_SYNTHETIC_PROTOTYPE/P13_CORRECTIVE_IMPLEMENTATION_REPORT.md
- 12_SYNTHETIC_PROTOTYPE/P13_TEST_RESULTS.md
- 00_PROJECT_CONTROL/DECISION_LOG.md
- 00_PROJECT_CONTROL/PROJECT_STATUS.md
- 00_PROJECT_CONTROL/CHANGE_HISTORY.md
- 12_SYNTHETIC_PROTOTYPE/README.md

No P-01 through P-09 implementation files were intentionally changed.

## 3. Verification

- GitHub Actions workflow run: **50405175553** (run #31)
- Tested PR head SHA: `bf76fe2e20b3747d8fec9e6954d3f8f577e5ed1a`
- Runner: Ubuntu 26.04.1
- Python: CPython 3.12.16
- Command: `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`
- Result: **126 tests passed, 0 failed**
- Conclusion: `success`; tested SHA exactly matches the successful PR head.

A preceding run failed because a newly added test import was missing. The import was corrected, and the subsequent exact-head run passed.

## 4. Limitations and non-claims

This is an internal corrective implementation, not independent QA, security assurance, accounting approval, provider validation, legal clearance or production readiness. The prototype remains offline, local, in-memory and synthetic-only. No real data, imports, persistence, database, API, UI, authentication, network, cloud, provider integration, fee calculation, accounting, payment initiation, funds movement, external pilot or production is authorized.

D-023 and the complete 12-system / 136-feature master blueprint remain unchanged.
