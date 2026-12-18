# P-10 — Settlement Allocation Rules and Business Scenarios

**Document ID:** NXP-PROT-014  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** Documentation milestone completed; proposed domain rules only. No allocation implementation is authorized.  
**Parent documents:** P-06 (NXP-PROT-009), P-07 (NXP-PROT-010), P-08 (NXP-PROT-011/012), P-09 (NXP-PROT-013).  
**Authorization boundary:** D-023 and D-024 remain controlling. Synthetic/offline/in-memory only.

## 1. Purpose and outcome

P-10 turns the P-06 conceptual model and P-07 adversarial cases into a clearer business-rule catalogue for a future settlement-allocation proposal. It distinguishes what can be stated as a provider-independent safety invariant from what remains dependent on actual provider documentation, accounting policy or human review.

This document does not implement or authorize payment-to-settlement linking, allocation, balance calculation, fee distribution, refund linkage, accounting, imports, persistence, UI, APIs, provider connectivity or real-data processing.

## 2. Vocabulary and amount bases

These terms must not be used interchangeably:

- **Payment amount:** amount recorded for an individual payment transaction. Its meaning (authorized, captured, completed, gross, etc.) must be source-defined.
- **Eligible amount:** maximum amount against which settlement allocations may be evaluated under an explicitly approved rule. It is not universally equal to the payment's original gross amount.
- **Settlement batch:** provider-declared grouping of settlement information.
- **Settlement line:** one provider-declared component within a batch.
- **Allocation:** explicit, provenance-bearing association of an amount from a settlement line to an eligible payment or other explicitly supported item.
- **Allocated amount:** sum of accepted allocations for one defined payment/line relationship and currency.
- **Remaining eligible amount:** eligible amount less accepted allocations, but only when eligibility and allocation rules are established.
- **Unallocated amount:** amount present in a settlement line or batch for which no accepted allocation exists. It is not automatically a missing payment.
- **Fee / adjustment:** separately identified provider-reported amount. Its sign, scope and treatment must be sourced, not guessed.
- **Refund / reversal:** distinct financial events. Neither should be silently netted into the original payment or treated as a settlement allocation without a specific approved rule.

Every amount is an integer number of minor units paired with a currency. Currency syntax validation is not proof that a code is a valid ISO 4217 currency.

## 3. Provider-independent invariants

The following are candidate hard invariants for any future design:

1. **Currency isolation:** allocation and arithmetic require exact currency equality. No implicit conversion or FX rate.
2. **Integer arithmetic:** never use binary floating-point for monetary values.
3. **No inference from coincidence:** equal amount, nearby time, row order, batch total or arithmetic fit alone never proves a payment-to-line relationship.
4. **Evidence and provenance:** each accepted allocation must retain the source evidence, source scope, rule/version or human decision, actor where applicable, timestamp and correction history.
5. **Allocation ceiling:** accepted cumulative allocation must not exceed the approved eligible amount or the remaining allocatable line amount, whichever applicable constraint is reached first. Both bases must be explicitly defined before enforcement.
6. **No silent clamping:** an over-allocation proposal is rejected or held for review; never truncate it to fit.
7. **No double counting:** a source observation cannot be counted twice because it was re-imported, replayed or referenced by multiple candidate allocations.
8. **Gross/fee/adjustment/net separation:** preserve source-reported values independently; do not invent missing components or silently net them.
9. **Unknown remains unknown:** missing, delayed, pending, unallocated, disputed, reversed and failed are distinct states.
10. **Append-only corrections:** a correction supersedes or reverses a prior decision with provenance; it does not erase the original evidence.
11. **Deterministic decisions:** identical inputs, rule version and decision context produce identical results. Any manual override is explicit and auditable.
12. **No accounting implication:** an allocation is a reconciliation relationship, not a journal entry, proof of bank receipt, or statement that funds moved through NEXAPAY.

## 4. Allocation lifecycle proposal (conceptual only)

A future allocation workflow should distinguish these states:

| State | Meaning | Permitted interpretation |
|---|---|---|
| Unlinked | No accepted relationship exists | No payment/line relationship established |
| Candidate | Evidence suggests a possible relationship | Review suggestion only; not counted |
| Proposed | A deterministic rule or reviewer has prepared an allocation | Not accepted until validations pass |
| Accepted | All required evidence and constraints pass | Count only within the defined reconciliation view |
| Partially allocated | Some, but not all, eligible amount is allocated | Remaining amount shown only if eligibility is authoritative |
| Fully allocated | Approved eligible amount is allocated | Does not prove accounting settlement beyond source semantics |
| Rejected | Proposal failed a rule or was declined | Preserve reason; do not count |
| Reversed | Previously accepted allocation was explicitly reversed | Preserve both original and reversal history |
| Superseded | A newer correction replaces a prior decision | Preserve full decision lineage |
| Review required | Conflicting, incomplete or unsupported evidence exists | No automatic acceptance |

A candidate must never be displayed as an accepted allocation. Rejected or reversed proposals must not silently disappear.

## 5. Rule catalogue

### R-A01 — Explicit reference evidence
An exact source reference may support a candidate relationship only within a defined provider, merchant/account, reference namespace and event type. Exact reference alone is not enough if duplicates, currency conflict, amount conflict or contradictory source semantics exist.

**Default:** candidate or review, not automatic acceptance, until provider-specific reference uniqueness and meaning are documented.

### R-A02 — Amount and currency
The proposed allocation amount must be a positive integer minor-unit value unless a separately approved source rule explicitly permits zero-value events. Payment, line and allocation currencies must match.

**Failure:** reject/hold; never convert implicitly.

### R-A03 — Payment eligible amount
The eligible basis must be selected from documented source semantics (for example, a provider-defined captured amount) and versioned. Original gross is not a universal default.

**Unresolved:** authorization/capture distinctions, adjustments, disputes, chargebacks, reserves and prior reversals may change eligibility.

### R-A04 — Settlement-line allocatable amount
The line's allocatable amount must be source-defined. A batch net total, gross total or fee-inclusive total must not be substituted for a component line amount.

**Unresolved:** whether each provider line represents gross payment, net payout, fee, refund, adjustment or another event.

### R-A05 — Partial allocations
Multiple accepted allocations may be represented only when source semantics permit them. Each allocation is separately traceable. Remaining eligible amount is computed only from an approved eligible basis and accepted allocations.

### R-A06 — Allocation ceilings
Before acceptance, check both the payment-side remaining eligible amount and line-side remaining allocatable amount where those limits are meaningful and documented.

**Failure:** do not clamp, auto-split, or push excess to another payment. Create a review exception.

### R-A07 — Multiple payments in one batch
A batch is a container, not a payment. Each line is evaluated independently. A batch-level total cannot be assigned to individual payments by proportion or amount coincidence.

### R-A08 — One payment across multiple batches
Keep each batch and line distinct. Multiple partial settlements may contribute to one payment only when explicit evidence and provider rules support the relationship.

### R-A09 — Fees
Keep reported fees separate from payment allocations. Do not spread a batch fee pro rata, equally or by transaction amount without documented provider fee scope and approved accounting treatment.

### R-A10 — Adjustments, reserves and withholding
Preserve each item as its own typed source observation. Do not treat it as a payment, fee or settlement allocation until the source defines its meaning.

### R-A11 — Refunds
Keep each refund event distinct. Link to an original payment only with explicit source evidence or documented human confirmation. Multiple partial refunds must remain individually traceable.

### R-A12 — Reversals and chargebacks
Do not treat reversal, refund, chargeback and dispute as synonyms. Their impact on eligible amount and prior allocations requires provider-specific lifecycle rules.

### R-A13 — Duplicate and replay protection
Identity must be scoped to provider/source, merchant/account, event namespace and the provider's documented identifier semantics. A payload fingerprint is supporting evidence, not universal proof of duplicate meaning.

### R-A14 — Late and out-of-order events
Preserve event time, posting time and observation time. Late events may require recomputation of a proposed view under a versioned rule, but must not erase earlier decisions.

### R-A15 — Manual override
A reviewer may not bypass currency isolation, amount integrity or duplicate safety. Any permitted override requires a reason, actor, timestamp, evidence and before/after values. Which business rules may be overridden remains a founder/accounting decision.

### R-A16 — Corrections
Never mutate historical evidence. Record a reversal/correction/superseding decision linked to the original allocation and preserve both states.

## 6. Worked synthetic scenarios

All numbers below are invented minor-unit examples, not provider fee schedules or ETB assumptions.

### S-01 — One batch, three payment lines
A synthetic batch contains three distinct lines with explicit references to payments P1, P2 and P3.

**Expected:** preserve one batch and three separate lines; evaluate each line independently.  
**Do not:** allocate the batch total to one payment or infer relationships from totals.

### S-02 — One payment, two partial batches
Payment P1 has an approved synthetic eligible basis of 10,000 units. Two source-evidenced lines are each proposed at 4,000 units.

**Expected:** if both source links and all constraints pass, accepted allocations total 8,000 and remaining eligible amount is 2,000.  
**Caveat:** this result is valid only because the scenario explicitly declares the eligible basis and allocation semantics.

### S-03 — Over-allocation
P1 has 10,000 eligible units; proposed accepted allocations would total 10,001.

**Expected:** block the new proposal and raise an over-allocation exception.  
**Do not:** clamp to 10,000 or silently reduce the last allocation.

### S-04 — Line amount ceiling exceeded
A line has 7,000 allocatable units; proposals total 7,500.

**Expected:** block the excess. Keep the line's source value unchanged and route the discrepancy for review.

### S-05 — Same reference, different currency
A payment is in currency AAA and a settlement line is in BBB, despite identical reference and numeric amount.

**Expected:** currency conflict; no allocation and no arithmetic comparison.

### S-06 — Ambiguous same-amount candidates
Two payments have the same amount and close timestamps; one settlement line has no explicit reference.

**Expected:** unlinked or review candidate. No automatic allocation.

### S-07 — Fee with unknown scope
A batch includes a fee amount but no evidence whether it is per-payment, per-batch or another basis.

**Expected:** preserve fee separately as unallocated/unresolved. Do not distribute it.

### S-08 — Batch arithmetic mismatch
A provider-declared batch gross, fee, adjustment and net do not reconcile under a documented equation.

**Expected:** show the four source facts and variance. Do not invent a balancing item or alter allocations to force balance.

### S-09 — Multiple partial refunds
One payment has two source-linked partial refund events.

**Expected:** preserve each event and cumulative observed amount. Do not overwrite original payment or infer a refundable limit until policy/source basis is approved.

### S-10 — Refund with no original reference
A refund amount equals a nearby payment amount but carries no original reference.

**Expected:** remain unlinked; amount/time similarity can support human investigation only.

### S-11 — Duplicate line observation
The same source line identity is observed twice in one import or across repeated imports.

**Expected:** preserve observations and flag duplicate/replay according to scoped identity rules. Count no duplicate twice pending resolution.

### S-12 — Late settlement event
A settlement line arrives after a later-observed status event but has an earlier provider event time.

**Expected:** preserve both event and observation order. Re-evaluate only under a versioned provider-specific rule; no silent history rewrite.

### S-13 — Reversal after accepted allocation
A provider reports a reversal after an allocation was accepted.

**Expected:** preserve the original allocation and append a reversal/review decision. Do not delete the original allocation or assume a universal reversal effect.

### S-14 — Correction after manual review
A reviewer discovers the wrong payment was linked.

**Expected:** reverse/supersede the prior decision, record reason and evidence, then create a new proposal. Maintain a complete audit lineage.

### S-15 — Cross-batch line identity collision
Two batches contain the same bare line reference, but provider documentation does not establish global uniqueness.

**Expected:** treat as ambiguous within source scope; do not merge automatically.

### S-16 — Settlement line references multiple payments
A source line appears to aggregate multiple payments but does not provide component amounts.

**Expected:** do not split proportionally. Keep it unallocated pending provider documentation or explicit human-supported evidence.

## 7. Exception taxonomy and recommended handling

| Exception | Safe handling | Allocation effect |
|---|---|---|
| Missing payment reference | Unlinked/review | None |
| Duplicate source identity | Duplicate investigation | Hold affected proposal |
| Conflicting reference | Review | None |
| Currency mismatch | Integrity error | Reject |
| Payment eligible basis unknown | Review | Cannot calculate ceiling |
| Line allocatable basis unknown | Review | Cannot calculate ceiling |
| Payment over-allocation | Integrity error | Reject excess |
| Line over-allocation | Integrity error | Reject excess |
| Partial settlement | Show only evidenced accepted portions | Remaining only if basis approved |
| Fee scope unknown | Unallocated fee | No spread |
| Batch arithmetic variance | Show variance | Do not force allocation |
| Refund linkage ambiguous | Unlinked refund | No netting |
| Reversal lifecycle unknown | Review | No automatic allocation reversal |
| Late/out-of-order event | Preserve chronology and provenance | Re-evaluate under approved rule |
| Manual correction | Append correction lineage | Supersede, never erase |
| Cross-currency record | Currency conflict | No allocation |

## 8. Decisions that remain unresolved

These must be resolved with provider documentation, qualified accounting review and founder approval before an implementation proposal:

1. What source event establishes payment eligibility: authorization, capture, completion, or another provider-specific state?
2. Which amount defines the eligible payment basis?
3. Which settlement-line field defines the allocatable amount?
4. Can a line represent multiple payments, and if so, are component amounts supplied?
5. Are partial allocations permitted, and can accepted allocations later be amended?
6. What source identity is unique, and at what namespace/scope?
7. How are fees, taxes, levies, reserves, withholding and adjustments scoped and signed?
8. What are refund, reversal, chargeback and dispute semantics and their effect on eligibility?
9. How are failed payouts, returned settlements and late corrections represented?
10. What business-day/time-zone rules apply?
11. Which exceptions may be manually overridden, by whom and with what evidence?
12. What accounting presentation, if any, is appropriate? Reconciliation allocation is not a journal-entry policy.

No provider behavior, fee schedule, accounting policy, ETB amount or legal classification is assumed in this document.

## 9. Future implementation acceptance criteria

A separate proposal must identify a narrow supported subset and demonstrate:

- provider-independent invariants separated from source-specific rules;
- explicit, versioned eligible-amount and allocatable-line definitions;
- deterministic evidence requirements and review-only ambiguity;
- payment-side and line-side allocation ceilings;
- partial allocation and remaining-balance behavior;
- currency isolation and integer arithmetic;
- duplicate/replay scoping and safe import identity (if imports are later authorized);
- fee, refund, reversal and adjustment non-netting rules;
- append-only correction and decision provenance;
- adversarial tests for all relevant P-07/P-10 scenarios;
- no accounting, legal, provider or production claims beyond reviewed evidence.

Implementation requires a new proposal and separate founder authorization. P-10 itself grants none.

## 10. Scope and control statement

P-10 is a documentation-only milestone. It changes no executable source or test behavior. It does not authorize settlement allocation code, payment linking, fee calculation, accounting entries, imports, persistence, UI, APIs, backend services, authentication, networking, cloud deployment, provider integration, real data, payment initiation, custody, funds movement, external pilot or production.

D-023 remains in force. Legal engagement is deferred, not waived, and remains mandatory before real-data processing, provider integration, external pilot, regulated activity or public release. The full 12-system / 136-feature NEXAPAY vision remains unchanged.
