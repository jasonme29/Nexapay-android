# P-05 Synthetic Business-Scenario Catalog

**Document ID:** NXP-PROT-007  
**Date:** 19 December 2026  
**Scope:** Scenario-level examination of current offline engine behavior using invented records only.  
**Status:** Test vectors added; full-suite execution evidence pending.

## Scenario matrix

| ID | Synthetic business situation | Current expected behavior | Interpretation / gap |
|---|---|---|---|
| P05-01 | Daily close with cash, Telebirr-like and card/payment-channel records, each with unique exact references | Each exact record pair matches independently | Demonstrates multi-channel exact-reference matching, not real provider compatibility. |
| P05-02 | Provider record arrives one day after the sales record but shares an exact reference | Current engine matches it | Timestamp is not checked for exact-reference matches. Whether a delay should trigger review is an unresolved business rule; do not change without a provider-specific policy. |
| P05-03 | Sale exists but no provider record is present | Sale is unmatched | Appropriate exception signal; does not determine whether payment was cash, delayed or missing. |
| P05-04 | Settlement expected 10,000 minor units; provider row reports 4,000 under same reference | Amount mismatch requires review | No partial allocation or remaining-balance tracking is performed. |
| P05-05 | Payment 10,000 and separate fee 300 | Payment can match; fee remains unmatched without a corresponding fee-side record | No fee schedule, net settlement calculation or fee attribution is implemented. |
| P05-06 | Original payment and refund have distinct references and record types | Both can match independently | There is no explicit refund-to-original-payment relationship or lifecycle validation. |
| P05-07 | Two or more settlement rows cover multiple payments | Not supported as an allocation workflow | Duplicate references may trigger review; the engine does not split or aggregate settlement amounts. |
| P05-08 | One payment is reversed after initial matching | Reversal can only be matched as a separate typed record | No state transition, original-payment linkage or net exposure calculation. |
| P05-09 | A transaction is absent from one side | Unmatched record is reported | The engine cannot distinguish delayed export, failed payment, omitted row or provider outage. |
| P05-10 | Duplicate provider transaction rows | Duplicate reference is review-only | No deduplication or source-row provenance workflow exists. |

## Business-rule decisions still required

1. **Settlement grouping:** Define whether settlement batches have a unique batch ID, and how multiple payment rows map to a batch. Never infer allocation solely from equal totals.
2. **Partial settlement:** Define permitted partials, outstanding balance, split/merge rules, rounding and settlement finality. Until specified, retain human review.
3. **Fees:** Define gross amount, fee amount, fee basis, tax/levy treatment, rounding and whether fee rows are per transaction or per batch. No net amount should be inferred.
4. **Refund linkage:** Require an explicit original transaction reference and define full/partial/multiple refunds, timing and reversal interactions.
5. **Reversals:** Define event ordering, duplicate/replayed reversals, whether a reversal supersedes or compensates the original event, and how later settlement affects it.
6. **Delayed records:** Define source-specific time windows and whether an exact reference with a large timestamp difference is a match, a warning or review-only.
7. **Cash:** Define expected cash evidence and reconciliation source; the current engine compares record pairs and does not count physical cash.
8. **Provider semantics:** Channel labels in tests are fictional placeholders. No provider export format or API semantics have been verified.

## Safety boundary

This catalog is a requirements and test-design artifact, not an accounting policy. All values and records are invented. It does not calculate merchant balances, accounting entries, fees, tax, settlement allocations or money movement. No file import, persistence, UI, network, provider API, credentials, real financial data or deployment is added.
