# P-05 Synthetic Scenario Test Results

**Document ID:** NXP-PROT-008  
**Date:** 19 December 2026  
**Status:** Six added scenario behaviors checked; full repository suite execution remains pending.  
**Scope:** Offline synthetic-only scenario tests.

## Added coverage

1. Daily close with multiple payment channels and unique exact references.
2. Delayed provider row with an exact reference (records current behavior: it matches without a timestamp guard).
3. Missing provider record produces an unmatched sales result.
4. Partial settlement amount mismatch remains review-only and is not allocated.
5. Separate fee row is not silently deducted from the matched payment; it remains unmatched without a corresponding fee-side record.
6. Refund and original payment can match independently, without proving a relationship between them.

## Validation record

- P-04 baseline: 36 tests were previously reported passing in a local isolated run.
- P-05 additions: six scenario assertions were checked in an isolated Python session against a faithful transcription of the fetched engine behavior: **6 passed, 0 failed**.
- This was not execution of the repository's exact `engine.py` and `test_engine.py` files. The complete 42-test repository suite therefore remains **not yet executed/verified**.
- Do not represent the 42-case suite as passing. Exact-source execution remains the next verification task.

## Important scenario findings

- Exact-reference matches currently ignore timestamp distance. A delayed exact-reference transaction therefore matches; whether a large time gap should be a warning/review condition requires a source-specific business rule.
- The engine does not allocate partial settlements, aggregate multiple payments into a settlement batch, calculate fee schedules or net settlement amounts.
- Refunds and reversals are typed independent records; original-transaction linkage and event lifecycle are not modeled.
- Unmatched rows do not explain whether the cause is delay, missing export, failed transaction, omission or provider outage.

See `P05_SCENARIO_CATALOG.md` for ten scenario definitions and the unresolved business-rule decisions.

No real data, provider integration, accounting calculation, database, UI, network or deployment was introduced.
