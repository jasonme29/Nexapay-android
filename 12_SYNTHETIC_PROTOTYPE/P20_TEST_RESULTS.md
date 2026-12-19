# P-20 — Synthetic Evidence Record Resolution Test Results

**Document ID:** NXP-PROT-032  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** EXACT-HEAD FULL-SUITE CI PASSED  
**Pull request:** #16 — P-20: implement synthetic evidence record resolution

## Final verification

| Item | Result |
|---|---|
| Exact tested PR head | `0bb4505c931a56bbd3f3bf2717442b5e283ae2d1` |
| GitHub Actions workflow | Synthetic prototype tests |
| Run number / run ID | #69 / `50464626005` |
| Run conclusion | **SUCCESS** |
| Environment | Ubuntu GitHub-hosted runner; CPython 3.12.16 |
| Command | `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v` |
| Tests | **161 passed, 0 failed** |

The log reports: `Ran 161 tests` and `OK`. The run was associated with PR #16 and the exact head SHA above.

## P-20 adversarial coverage

- Unique evidence-record identity.
- Duplicate namespace-scoped reference rejection.
- Missing and ambiguous reference fail-closed behavior.
- Cross-namespace reference isolation.
- Exact obligation, obligation-version, batch, line and currency binding.
- Malformed evidence-record element rejection.
- Immutable record behavior.
- Evidence-record state and ordering included in snapshot fingerprints.
- Historical assertion resolution and historical binding-tampering detection.
- Existing full-suite regression coverage for proposal integrity, replay/idempotency, correction lineage, dual ceilings, minor-unit arithmetic and settlement validation.

## Verification correction history

Earlier intermediate exact-head runs exposed issues before final verification:
- Runs #66 and #67 failed because of a syntax error in a new historical-binding test.
- Run #68 exposed an incorrect test expectation for duplicate-reference handling: the validator correctly rejects the snapshot at structural validation before request-level resolution.
- Both issues were corrected. Final run #69 on the latest exact PR head passed all 161 tests.

These failures were not hidden or counted as passing verification.

## Scope and limitations

This is automated unit-test evidence for the synthetic prototype only. It is not independent QA, penetration/security testing, accounting/legal review, provider validation, real-evidence verification or production-readiness certification.

D-023 remains controlling: offline/local/in-memory invented synthetic data only. No real data/imports/persistence/database/API/UI/authentication/network/cloud/provider integration/fees/accounting/payment initiation/custody/settlement/funds movement/external pilot/production is authorized.


## Final documentation-head regression

After the implementation report, README and project-control documentation were added, GitHub Actions run #72 (`50464736194`) passed on the exact then-current PR head `47d096908597c80eb1eb2d3a53c85382b36e6d83`: **161 passed, 0 failed**. This confirms the documentation-updated tree did not regress the executable/test suite. The PR remains subject to the final review and separate merge approval.
