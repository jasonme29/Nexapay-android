# P-02 — Synthetic Reconciliation Engine

Offline engineering experiment using invented in-memory records only.

## Requirements and tests

- Python 3.10 or newer
- Python standard library only
- Run: `python -m unittest -v`

## Record model

Each record has an invented ID, reference, integer amount in minor units, a three-letter ASCII currency label, timezone-aware timestamp, and explicit type: `sale`, `payment`, `refund`, `reversal`, `fee`, or `settlement`.

## Matching policy

- Automatic match requires one unique normalized reference on each side, equal record type, amount and currency.
- Duplicate references, exact-reference mismatches, or equal amount/currency/type/time-near candidates require human review.
- Unmatched sales/provider records are reported.
- Candidate matching is never automatic; one ambiguous provider row may be shown as a review candidate for multiple sales rows until a human resolves the ambiguity.
- Record IDs must be unique across both input collections so result references are unambiguous.
- Refunds and reversals are represented as separate positive-amount records with their own type, not negative values.
- Fees and settlements are separate records. A net settlement is not silently equated with a gross sale; a partial amount is surfaced as an exception.

This milestone does not calculate provider fee schedules, allocate partial settlements across multiple sales, infer refund linkage, or decide accounting treatment. Those require separately specified rules and review.

## Synthetic-only warning

Do not use real statements, merchant/customer records, credentials, provider exports or production data. No file import, database, authentication, tenant isolation, network access, provider integration, UI, deployment or payment functionality exists.

## P-04 adversarial test expansion

- The local synthetic suite now covers exact review-window boundaries, one-second-over-boundary exclusion, sorted and repeatable candidate lists, case-insensitive currency matching, Unicode-whitespace normalization collisions, duplicate normalized provider references, zero-second review windows and invalid calendar dates.
- P-04 execution: 36 tests passed, 0 failed in a local isolated Python run. This includes the 28 P-03 tests plus 8 additional cases.
- This is local unit-test evidence only; no CI, independent QA, real-data testing, provider semantics validation or production assurance.

## P-05 business-scenario test design

- Added six scenario tests covering multi-channel daily close, delayed exact-reference behavior, missing provider records, partial settlement review, separate fee rows and independent refund/payment matching.
- Added `P05_SCENARIO_CATALOG.md` with ten business scenarios and unresolved rules for settlement allocation, fees, refund linkage, reversals, delays and cash evidence.
- Combined test-case count is 42; P-05 exact fetched-source execution: 42 passed, 0 failed in an isolated local Python unittest run. No GitHub Actions/CI or independent QA was performed.


## P-06 conceptual settlement model

- Added `P06_SETTLEMENT_AND_FINANCIAL_EVENT_MODEL.md` defining payment events, settlement batches/lines, allocations, fees, refunds and reversals before implementation.
- P-06 is documentation-only. No engine behavior, persistence, imports, UI, provider integration or accounting calculation changed.
- P-05 exact fetched-source execution: 42 tests passed, 0 failed in an isolated local Python unittest run. No GitHub Actions/CI or independent QA was performed.


## P-07 adversarial test specification

- Added `P07_ADVERSARIAL_SETTLEMENT_TEST_SPEC.md` with 16 adversarial scenarios and property/boundary requirements.
- P-07 is documentation only; the current engine does not implement settlement batches, allocations, event lifecycle or fee/refund accounting.
- Exact-source execution of the 42-case P-05 suite remains pending. Do not claim it passed.


## P-07 adversarial test specification

- Added `P07_ADVERSARIAL_SETTLEMENT_TEST_SPEC.md` with 16 adversarial scenarios and property/boundary requirements.
- P-07 is documentation only; the current engine does not implement settlement batches, allocations, event lifecycle or fee/refund accounting.
