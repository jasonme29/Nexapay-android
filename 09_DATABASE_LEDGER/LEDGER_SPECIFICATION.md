# NEXAPAY — Financial Ledger Specification (Conceptual)

**Document ID:** NXP-DATA-003 | **Version:** 0.1 | **Date:** 18 December 2026  
**Status:** CONCEPTUAL DESIGN ONLY — NOT AN APPROVED LEDGER, ACCOUNTING POLICY OR IMPLEMENTATION AUTHORIZATION

## 1. Critical distinction

The proposed merchant-reconciliation first release does not receive, hold, safeguard, pool, transmit or settle funds. It compares merchant-entered records with merchant-authorized source records. Therefore:
- Sales records and provider transaction records are operational evidence, not NEXAPAY ledger postings.
- A reconciliation match does not create a financial journal entry.
- A provider-reported balance is not automatically a NEXAPAY liability or asset.
- A close-out report is not a bank statement, settlement confirmation or statutory accounting ledger.
- The first wedge can be delivered without a customer-money ledger.

This conceptual specification preserves a future design path for features that may require financial books. Activation depends on the actual legal entity, regulated role, partner contracts and approved accounting policy.

## 2. Double-entry invariants

If a future NEXAPAY-operated book is lawfully required and approved:
1. Every posted journal entry has at least two journal lines.
2. For each currency independently, total debits equal total credits.
3. Each line has one positive debit amount or one positive credit amount, never both.
4. Posted journal entries and lines are immutable.
5. Corrections use linked compensating/reversal entries; never edit or delete posted history.
6. Posting is atomic: either all lines and the posted state commit, or none do.
7. Idempotency prevents the same source event posting twice within its defined scope.
8. Account, currency, period and posting-rule validity are checked inside the posting transaction.
9. A derived balance can always be rebuilt from posted journal lines.
10. Journal source references and audit evidence are retained under approved policy.

A balanced journal does not by itself prove that a transaction was legally authorized, economically valid or settled.

## 3. Conceptual posting model

LedgerBook: legal entity and accounting basis. LedgerAccount: chart-of-accounts node. JournalEntry: immutable posting header and source event. JournalLine: account, currency, debit/credit minor units and dimensions. PostingRuleVersion: approved event-to-account mapping. LedgerPeriod: period state and close controls. ReversalLink: original entry to compensating entry. BalanceProjection: rebuildable read model. PostingOutbox: transactional event publication where needed.

## 4. Posting lifecycle

RECEIVED_EVENT → VALIDATED → READY_TO_POST → POSTED

Failure branches:
- REJECTED — invalid source, account mapping, currency, period or policy.
- DUPLICATE — idempotency scope already processed.
- PENDING_REVIEW — accounting/operations exception; no posting occurs.
- REVERSED_BY_COMPENSATING_ENTRY — original remains posted and a new linked entry offsets it.

Do not create POSTED until the complete balanced journal transaction commits.

## 5. Example only — not NEXAPAY accounting policy

Illustrative provider-independent example for a hypothetical business receiving a 100.00 ETB payment with a 2.00 ETB fee and 98.00 ETB net settlement:

| Account | Debit ETB | Credit ETB |
|---|---:|---:|
| Provider settlement receivable | 98.00 | — |
| Processing fee expense | 2.00 | — |
| Merchant payment clearing / receivable | — | 100.00 |
| **Totals** | **100.00** | **100.00** |

This is an accounting illustration only. Actual accounts, timing, recognition, principal/agent treatment, tax, fees and settlement accounting depend on contracts, legal role and professional accounting advice. It is not a proposed first-wedge posting.

## 6. Currency and precision

Use currency-qualified integer minor units or fixed-precision decimal with versioned currency exponent. Do not hard-code two decimal places for every currency. Do not use IEEE binary floating point for amounts or balances. Define rounding mode and point of rounding for FX, fees, tax and proportional allocation. Never balance unlike currencies against each other in one currency total. Future FX posting must preserve source/destination amounts, currency pair, rate, rate source/time, rounding and gain/loss/clearing treatment.

## 7. Balances and concurrency

Journal lines are the source of truth; account balances are derived projections. Posting transactions must serialize conflicting account/period updates where required. Use database constraints plus transactional validation; do not rely only on application checks. Define sequence ordering and snapshot consistency for projections. Rebuild and compare projections against the journal during recovery. A cache or client-calculated balance must never authorize a payment.

## 8. Fees, refunds, reversals and partial settlement

Fees are separately identified from gross transaction amount. Refunds and reversals are distinct linked events; they do not erase original entries. Partial refunds create separate amounts and references, bounded by refundable amount and provider policy. Partial settlements allocate against original obligations and preserve outstanding amounts. Chargebacks/disputes require their own states and accounting treatment. A requested refund is not a completed refund; provider evidence is required. Accounting treatment must be approved by the responsible finance/accounting function.

## 9. Reconciliation controls

Compare independent sources: approved NEXAPAY operational/payment records (if a future payment role exists), provider transaction records, provider settlement reports and internal posted journal entries. Differences become cases with source references, as-of times, amounts/currency and assigned owner. Never force-balance by altering source evidence or posting an unexplained plug entry.

## 10. Required invariants before implementation

Debits equal credits per currency for every posted journal; no posted journal with fewer than two lines; no zero/negative/dual-sided line; no duplicate posting for one idempotency scope; concurrent retries cannot double-post; invalid/closed periods reject posting; reversal leaves original immutable and creates linked compensating entry; partial refund/settlement cannot exceed approved remaining amount; rebuilt balances equal persisted projections; failure cannot commit a partial journal; all journal actions are auditable.

## 11. Activation gate

No operational ledger may be finalized or implemented until legal entity and role are defined; required licenses/partner arrangements are confirmed in writing; accounting policies and chart of accounts are approved by qualified professionals; currency, fee, FX, refund, reversal and settlement rules are specified; independent fintech ledger review is complete; security, privacy, data-residency and operational controls are approved; and the project owner explicitly authorizes implementation.

Until then, this is a conceptual reference only.
