# P-17 Test Results

**Artifact:** NXP-PROT-027  
**Final PR head:** `4b27183f9fa88b078a38bdeb6cf3561b3f6418f7`  
**GitHub Actions:** Run #52 / `50411836804`  
**Status:** PASS

## Full-suite result

- Runner: Ubuntu 26.04.1
- Python: CPython 3.12.16
- Command: `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`
- Tests run: 148
- Passed: 148
- Failed: 0
- Errors: 0
- CI job conclusion: success

The pull-request workflow checked merge commit `49a439d56d7c7435c12f7fe86bc37b991119535b`, which contains PR head `4b27183f9fa88b078a38bdeb6cf3561b3f6418f7` merged into base `e973f9e9673f37dfd0ef9a5a65b2e79c83f2b476`.

## Added/updated adversarial coverage

- Exact evidence assertion binding across obligation, batch, line, namespace, currency and obligation version.
- Unsupported assertion basis and malformed/empty evidence reference rejection.
- Unknown/free-text allocation decision reason rejection.
- Accepted obligation record version retained and bound to the evidence assertion.
- Historical obligation version mismatch and impossible future version rejected.
- Snapshot fingerprint changes when obligation record version changes.
- Standalone settlement validator handles null, scalar, string, mapping, malformed elements and malformed equation collections with structured findings.
- Direct active-allocation helper call rejects invalid history.

## Regression coverage retained

All existing tests passed, including P-15 multi-generation correction, active amount ceilings, historical idempotency-key uniqueness, historical payload fingerprint integrity, replay behavior, and original P-01 through P-09 test coverage.

## Intermediate run

Run #51 (ID `50411752546`) failed because one newly added test was initially placed in a test class without its fixture helper. The test was corrected. Run #52 is the final successful run on the final PR head; no failure is concealed or counted as a pass.

## Scope of evidence

This is automated unit-test evidence only. It is not independent QA, security certification, accounting/legal validation or evidence of production readiness.
