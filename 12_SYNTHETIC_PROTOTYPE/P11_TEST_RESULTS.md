# P-11 Synthetic Allocation Engine — Test Results

**Document ID:** NXP-PROT-016  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** VERIFIED BY GITHUB ACTIONS UNIT TESTS; INDEPENDENT REVIEW PENDING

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

- The implementation was merged into `main` through PR #4 after the corrected implementation branch passed CI.
- **Result: 109 tests passed, 0 failed.**
- GitHub Actions run: [50402650129](https://github.com/jasonme29/Nexapay-android/actions/runs/50402650129).
- Tested head commit: `b16cc2921d6c5f898ffc04e77f919fe59c38af5a` (PR branch); PR #4 was squash-merged to `main` as `79c700daaa24a4058a79319524dd9bacda27e692`.
- Workflow: `.github/workflows/synthetic-prototype-tests.yml`; command: `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`.
- The workflow job completed successfully. This establishes automated test evidence for the tested PR head snapshot; it is not independent QA or a security/provider/accounting review.

## Limitations

Even after tests pass, this remains a synthetic algorithm experiment. It is not provider validation, accounting policy, legal clearance, security assurance, independent QA, evidence of funds movement or production readiness. No real data, imports, persistence, network, API, UI, provider integration, payment initiation or money movement is included.
