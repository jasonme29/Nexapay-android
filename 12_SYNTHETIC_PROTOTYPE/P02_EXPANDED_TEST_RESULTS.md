# P-02 Expanded Synthetic Test Results

**Document ID:** NXP-PROT-003  
**Date:** 18 December 2026  
**Status:** 24 tests passed in a local isolated Python run; no CI or independent QA  
**Scope:** Synthetic-only reconciliation-engine edge cases

## Test execution

The expanded Python standard-library unit suite was run locally against the P-02 engine and test suite.

**Result: 24 passed, 0 failed.**

Coverage includes:
- Exact unique-reference match and deterministic ordering.
- Duplicate references, unmatched records and amount/currency mismatches.
- Review-only candidate matching and time-window boundaries.
- Timezone-equivalent timestamps.
- Reference whitespace/case normalization.
- Integer minor-unit validation, including rejection of booleans and negative amounts.
- Duplicate record IDs and review-window validation.
- Explicit sale, payment, refund, reversal, fee and settlement record types.
- Refund and reversal exact matches.
- Payment/refund type mismatch.
- Gross/net amount discrepancy and partial settlement discrepancy.

## Deliberate limitations

P-02 does not calculate fee schedules, allocate partial settlements across multiple transactions, infer refund-to-original-payment linkage, implement reversal lifecycle state machines, interpret provider-specific semantics, or make accounting postings. Fees and settlement records can be represented as separate typed records, but no net-settlement calculation or accounting treatment is implemented.

No file import, persistence, authentication, network, provider integration, UI, hosting or payment capability exists.

## Disposition

P-02 passes its current narrow synthetic unit-test suite. It is not independent code review, CI verification, security validation, accounting validation, market evidence or production readiness. Next engineering step should be a focused code review and additional adversarial test vectors before any UI work. Any expansion beyond this isolated engine requires a separate founder decision.
