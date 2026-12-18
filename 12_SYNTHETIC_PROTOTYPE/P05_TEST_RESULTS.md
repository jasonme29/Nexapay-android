# P-05 Synthetic Scenario Test Results

**Document ID:** NXP-PROT-008  
**Date:** 19 December 2026  
**Status:** VERIFIED — exact fetched repository source executed successfully in an isolated local test directory.  
**Scope:** Offline synthetic-only scenario tests.

## Added coverage

1. Daily close with multiple payment channels and unique exact references.
2. Delayed provider row with an exact reference (records current behavior: it matches without a timestamp guard).
3. Missing provider record produces an unmatched sales result.
4. Partial settlement amount mismatch remains review-only and is not allocated.
5. Separate fee row is not silently deducted from the matched payment; it remains unmatched without a corresponding fee-side record.
6. Refund and original payment can match independently, without proving a relationship between them.

## Exact-source validation

- The current `engine.py` and `test_engine.py` contents were fetched from the repository's `main` branch and copied without intentional edits into an isolated temporary directory.
- Executed with Python's standard-library unittest runner: `python -m unittest -v`.
- **Result: 42 tests passed, 0 failed.**
- The 42 cases include the P-04 baseline and all six P-05 scenario tests.
- No GitHub Actions/CI run or independent QA was performed. This is local unit-test evidence for the fetched source snapshot, not production assurance.

## Important scenario findings

- Exact-reference matches currently ignore timestamp distance. A delayed exact-reference transaction therefore matches; whether a large time gap should be a warning/review condition requires a source-specific business rule.
- The engine does not allocate partial settlements, aggregate multiple payments into a settlement batch, calculate fee schedules or net settlement amounts.
- Refunds and reversals are typed independent records; original-transaction linkage and event lifecycle are not modeled.
- Unmatched rows do not explain whether the cause is delay, missing export, failed transaction, omission or provider outage.

See `P05_SCENARIO_CATALOG.md` for ten scenario definitions and unresolved business-rule decisions.

No real data, provider integration, accounting calculation, database, UI, network or deployment was introduced.
