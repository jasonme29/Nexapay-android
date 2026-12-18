# P-15 Test Results

**Document ID:** NXP-PROT-023  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** PENDING EXACT-HEAD CI  

## Required command

```bash
python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v
```

## New test coverage

- Three-generation correction capacity; complete append-only lineage; only newest correction active.
- Replacement amount exceeding the settlement-line ceiling is rejected; existing dual-ceiling checks remain.
- Duplicate historical idempotency keys, including matching and conflicting request-equivalent payloads.
- Forged historical payload fingerprint and changed request-equivalent field with unchanged fingerprint.
- Invalid historical state blocks proposal/acceptance without mutation or replay classification.
- Exact replay after correction returns the superseded historical entry without treating it as active.
- Deterministic validation findings.

## Results

| Evidence | Result |
|---|---|
| Focused P-15 tests | Pending |
| Full repository test suite | Pending |
| GitHub Actions run ID | Pending |
| Exact tested commit SHA | Pending |
| Runner / Python version | Pending |
| Total passed / failed | Pending |

No test pass count is claimed until the exact final PR-head workflow completes successfully. A passing CI run is unit-test evidence only, not independent QA, security audit, accounting approval, provider validation, legal clearance or production readiness.
