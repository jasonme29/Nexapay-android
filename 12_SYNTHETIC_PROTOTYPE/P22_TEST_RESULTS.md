# P-22 — Test Results

**Artifact:** NXP-PROT-035  
**Pull request:** #18  
**Status:** EXACT-HEAD FULL-SUITE CI PASSED

## Final verification

| Item | Result |
|---|---|
| Tested PR head | `79e52c2ea3d98fe57094e0ed572312be92e6eca6` |
| GitHub Actions workflow | Synthetic prototype tests |
| Run number / run ID | #80 / `50466635927` |
| Conclusion | **SUCCESS** |
| Runner | Ubuntu GitHub-hosted runner |
| Python | CPython 3.12.16 |
| Command | `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v` |
| Tests | **164 passed, 0 failed** |

The job log reports `Ran 164 tests` and `OK`.

## P-22 regression coverage

- Corrupted obligation identity and field values.
- Corrupted batch identity.
- Corrupted settlement-line amount type.
- Corrupted eligibility currency.
- Corrupted synthetic evidence-record identity.
- Corrupted historical allocation identity fields.
- Corrupted nested historical evidence assertion reference.
- Deterministic repeated findings.
- Invalid proposal marker and fail-closed acceptance.
- Exact preservation of the original snapshot on rejection.

## Intermediate failure disclosure

Run #78 (`50466563362`) failed on an intermediate head because the new preflight helper was not present at the referenced definition point. The helper and required import were added. Run #80 is the successful full-suite result on the later tested head above. The earlier failure is retained as part of the verification history.

## Scope and limitations

Only automated tests are evidenced. No independent QA, security certification, accounting/legal review, provider validation, real-evidence verification or production readiness is implied. D-023 remains controlling: offline/local/in-memory invented synthetic data only.
