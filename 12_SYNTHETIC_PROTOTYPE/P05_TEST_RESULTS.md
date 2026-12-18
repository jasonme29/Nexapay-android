# P-05 Synthetic Scenario Test Results

**Document ID:** NXP-PROT-008  
**Date:** 19 December 2026  
**Status:** Test cases added; execution pending.  
**Scope:** Offline synthetic-only scenario tests.

## Added coverage

1. Daily close with multiple payment channels and unique exact references.
2. Delayed provider row with an exact reference (records current behavior: it matches without a timestamp guard).
3. Missing provider record produces an unmatched sales result.
4. Partial settlement amount mismatch remains review-only and is not allocated.
5. Separate fee row is not silently deducted from the matched payment; it remains unmatched without a corresponding fee-side record.
6. Refund and original payment can match independently, without proving a relationship between them.

## Test count

- P-04 baseline: 36 passing tests.
- P-05 additions: 6 tests.
- Combined suite: 42 test cases defined.
- **Execution status: pending.** No claim is made that 42 tests have passed.

## Important scenario findings

- Exact-reference matches currently ignore timestamp distance. A delayed exact-reference transaction therefore matches; whether a large time gap should be a warning/review condition requires a source-specific business rule.
- The engine does not allocate partial settlements, aggregate multiple payments into a settlement batch, calculate fee schedules or net settlement amounts.
- Refunds and reversals are typed independent records; original-transaction linkage and event lifecycle are not modeled.
- Unmatched rows do not explain whether the cause is delay, missing export, failed transaction, omission or provider outage.

See `P05_SCENARIO_CATALOG.md` for ten scenario definitions and the unresolved business-rule decisions.

No real data, provider integration, accounting calculation, database, UI, network or deployment was introduced.