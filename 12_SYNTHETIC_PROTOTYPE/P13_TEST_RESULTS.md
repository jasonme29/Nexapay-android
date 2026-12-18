# P-13 Test Results

**Document ID:** NXP-PROT-020  
**Version:** 0.2  
**Date:** 19 December 2026  
**Status:** AUTOMATED CI PASSED

## Verification evidence
- Workflow: `.github/workflows/synthetic-prototype-tests.yml`
- GitHub Actions run: **50405175553** (run #31)
- Exact tested PR head: `bf76fe2e20b3747d8fec9e6954d3f8f577e5ed1a`
- Runner: Ubuntu 26.04.1
- Python: CPython 3.12.16
- Command: `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`
- Result: **126 tests passed; 0 failed**
- Conclusion: `success`; tested SHA exactly matches the successful PR run.

A preceding run on commit `4030f7bd8c120a909c66796be5095e46ad5bc73e` failed because newly added tests lacked an import of `validate_snapshot`. The import was added in the next commit. Run #31 verifies the corrected exact head.

## Limitations
Passing tests are not independent QA, security assurance, accounting approval, provider validation, legal clearance or production readiness. D-023 remains in force: offline, local, in-memory, invented synthetic data only.