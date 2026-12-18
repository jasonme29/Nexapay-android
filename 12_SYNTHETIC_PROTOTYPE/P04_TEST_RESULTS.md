# P-04 Synthetic Reconciliation Test Results

**Document ID:** NXP-PROT-006  
**Date:** 19 December 2026  
**Status:** 36 passed, 0 failed in a local isolated Python run.  
**Scope:** Offline synthetic-only reconciliation engine.

## Execution summary

- P-03 suite: 28 passed, 0 failed.
- P-04 added eight adversarial tests.
- Combined suite: **36 passed, 0 failed**.
- Runtime: approximately 0.002 seconds in the local test subprocess.
- No CI or independent QA was used.

## P-04 additional coverage

1. Candidate exactly at the configured review-window boundary is included as review-only.
2. Candidate one second beyond the boundary is excluded.
3. Candidate IDs are sorted and results remain stable when provider input order changes.
4. Currency code case differences do not prevent matching.
5. Unicode whitespace normalization collisions are surfaced for human review, not auto-matched.
6. Duplicate normalized provider references never auto-match.
7. A zero-second review window accepts only timestamps representing the same instant.
8. Invalid calendar dates are rejected.

## Test correction during development

An initial assertion for the Unicode-whitespace candidate test expected an unmatched result. The engine correctly returned a review-only candidate because the records had equal amount, type and nearby timestamps. The assertion was corrected to verify the intended safety property: both ambiguous provider rows are surfaced for review and neither is automatically assigned. The final 36-test run passed.

## Review interpretation

The tests support the narrow deterministic behavior covered by the synthetic fixtures. They do not establish correctness for real provider exports, settlement allocation, fee calculations, accounting, refunds linked to original payments, reversal lifecycles, concurrency, persistence, authorization, tenant isolation, security, regulatory compliance or production use.

No UI, database, network, provider API, credentials, real financial data, cloud deployment or payment functionality was added.
