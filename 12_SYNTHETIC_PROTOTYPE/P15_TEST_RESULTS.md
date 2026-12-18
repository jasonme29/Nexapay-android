# P-15 Test Results

**Document ID:** NXP-PROT-023  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** FULL-SUITE CI PASSED ON FINAL PR HEAD; FOUNDER MERGE APPROVAL PENDING  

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
| Focused P-15 tests | Included in full suite; passed |
| Full repository test suite | Passed |
| GitHub Actions run ID | 50407485670 (run #39) |
| Exact tested PR head SHA | aca6cdfb70bde95d9c83ceabfaf5f3bad2705810 |
| Runner / Python version | Ubuntu 26.04.1 / CPython 3.12.16 |
| Total passed / failed | 135 passed / 0 failed |

The exact PR-head workflow completed successfully. A later documentation-only status refresh is being rechecked separately. A passing CI run is unit-test evidence only, not independent QA, security audit, accounting approval, provider validation, legal clearance or production readiness.


Run #39 was triggered by the pull_request event for PR #9 and completed successfully. The workflow job's test step completed successfully; the log reports 135 tests in 0.032 seconds and CPython 3.12.16. Final-head rerun: GitHub Actions run #40 (50407601244) passed on PR head ac854379d91ee4fbbf6dfd6d3da7b9c2e5820910 with the same Ubuntu 26.04.1 / CPython 3.12.16 environment and 135 passed / 0 failed. The current commit is a subsequent documentation-only status refresh; its exact-head CI rerun is tracked in the PR conversation.
