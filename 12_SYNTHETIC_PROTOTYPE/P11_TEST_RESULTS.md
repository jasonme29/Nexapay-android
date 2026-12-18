# P-11 Synthetic Allocation Engine — Test Results

**Document ID:** NXP-PROT-016  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTATION COMMITTED; CI VERIFICATION PENDING

## Scope under test

P-11 adds an offline, in-memory, standard-library allocation component:
- immutable payment-obligation, line-eligibility, allocation-entry, request, proposal, result and snapshot models;
- explicit eligibility and relationship-evidence requirements;
- integer minor-unit arithmetic;
- exact currency matching;
- partial allocations with independent obligation and line ceilings;
- separate proposal and acceptance operations;
- deterministic snapshot and request fingerprints;
- duplicate allocation-ID and idempotency-key handling;
- stale-proposal rejection;
- append-only correction/supersession with active-balance recomputation;
- settlement structure validation reused from P-08.

## Test suite

File: `test_allocation.py`

The suite covers model input validation, accepted allocations, partial allocation totals, both ceilings, missing evidence and eligibility, currency and line-type restrictions, input immutability, duplicate IDs, idempotent replay, idempotency conflicts, stale proposals, namespace isolation, deterministic fingerprints, corrections, large integer arithmetic, empty snapshots and duplicate eligibility declarations.

The complete repository test command remains:

```bash
python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v
```

## Verification status

- Implementation files have been committed to `main`.
- Exact-source GitHub Actions execution is required before marking this milestone verified.
- **CI result: PENDING at the time this document was prepared.**
- No test count or pass claim is made until the workflow run for the implementation snapshot is inspected.

## Limitations

Even after tests pass, this remains a synthetic algorithm experiment. It is not provider validation, accounting policy, legal clearance, security assurance, independent QA, evidence of funds movement or production readiness. No real data, imports, persistence, network, API, UI, provider integration, payment initiation or money movement is included.
