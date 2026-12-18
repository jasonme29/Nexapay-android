# P-07 Adversarial Settlement and Financial-Event Test Specification

**Document ID:** NXP-PROT-010  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** Test specification only; no executable settlement/allocation behavior is authorized or implemented.  
**Parent design:** `P06_SETTLEMENT_AND_FINANCIAL_EVENT_MODEL.md` (NXP-PROT-009)  
**Test data:** Invented synthetic fixtures only.

## 1. Objective

P-07 translates the P-06 conceptual model into adversarial acceptance cases. Its purpose is to expose unsafe assumptions before any settlement, allocation, refund-linkage or event-lifecycle code is considered.

The current flat reconciliation engine does not implement settlement batches, settlement lines, allocations, event sourcing or provider-specific lifecycle semantics. These cases are future design requirements, not claims about current engine capability.

## 2. Global safety assertions

Every future implementation must preserve these assertions:

1. No amount is added, compared or allocated across currencies.
2. Monetary arithmetic uses integer minor units; booleans and floating-point values are not accepted as amounts.
3. A source row is never silently counted twice.
4. Duplicate suspicion is not equivalent to proven duplication; preserve both source records and route ambiguity to review.
5. No allocation is inferred solely from equal amounts, totals, timestamps or ordering.
6. Cumulative allocations cannot exceed the approved eligible amount for the relevant payment under an explicit source-specific rule.
7. Gross, provider-reported fees, adjustments and net amounts remain separate facts.
8. No fee is spread across payments without explicit source evidence and an approved allocation rule.
9. Refund and reversal are distinct event types; neither overwrites the original payment.
10. Late-arriving events remain observable; event time and observation time are distinct.
11. Corrections append provenance-bearing history; they do not erase the prior decision or evidence.
12. Unknown, delayed, pending, missing, failed, duplicated and contradictory states are not collapsed into a single “failed” or “unpaid” conclusion.

## 3. Adversarial scenario catalogue

### P07-01 — One settlement batch covers several payments
**Fixture:** One synthetic batch with three component lines, each carrying a different explicit payment reference and amount.  
**Expected:** The batch is represented once; each line remains independently traceable. Explicit references may be presented as link candidates.  
**Must not happen:** Treat the batch total as a single payment or match the batch total to one sale.  
**Evidence:** Batch ID, line IDs, source references and provenance remain distinct.

### P07-02 — One payment receives multiple partial settlements
**Fixture:** One payment with two settlement lines in separate batches, each explicitly referencing the payment.  
**Expected:** Preserve two separate settlement observations. A future allocation view may show both only after source semantics and allocation rules are approved.  
**Must not happen:** Treat the first partial settlement as final, discard the second, or assume remaining balance without an approved eligible-amount rule.  
**Evidence:** Each line and its source batch remain independently traceable.

### P07-03 — Allocation exceeds eligible amount
**Fixture:** Synthetic eligible amount of 10,000 minor units; proposed explicit allocations total 10,001.  
**Expected:** Reject or block the proposed allocation and create a reviewable integrity exception.  
**Must not happen:** Clamp, silently truncate, net, or accept the over-allocation.  
**Open dependency:** Definition of eligible amount and treatment of adjustments must be approved per source.

### P07-04 — Cross-currency allocation attempt
**Fixture:** Payment in currency AAA and settlement line in currency BBB with the same reference and numeric amount.  
**Expected:** No allocation or arithmetic comparison. Route to a currency-conflict exception.  
**Must not happen:** Treat numeric equality as equivalence or apply an implicit exchange rate.  
**Evidence:** Currency values and source records remain unchanged.

### P07-05 — Gross, fee, adjustment and net disagreement
**Fixture:** Batch reports gross 10,000, fee 300, adjustment 100 and net 9,650, while the documented synthetic equation for the test fixture would yield 9,800.  
**Expected:** Preserve all source-reported figures and surface a batch arithmetic variance.  
**Must not happen:** Rewrite a reported figure, invent a balancing adjustment, or silently accept the mismatch.  
**Important:** This fixture tests arithmetic transparency only; the signs and equation are explicitly fixture-defined, not a universal provider rule.

### P07-06 — Duplicate settlement batch import
**Fixture:** Same provider, merchant scope, batch reference and source event identity observed twice; include a second near-duplicate with a different source identity.  
**Expected:** Exact identity collision is flagged as a duplicate/replay candidate within its declared scope. Near-duplicate remains a distinct review case unless source evidence proves duplication.  
**Must not happen:** Count an exact replay twice or delete the near-duplicate automatically.  
**Evidence:** Preserve both observations, source provenance and duplicate-decision reason.

### P07-07 — Duplicate settlement line within and across batches
**Fixture:** Repeated line ID within one batch, then a repeated provider line reference in a different batch.  
**Expected:** Enforce uniqueness only within a source-defined namespace. Cross-batch collision is reviewed unless provider documentation establishes global uniqueness.  
**Must not happen:** Assume all providers use globally unique line IDs or merge distinct lines based on a bare ID.

### P07-08 — Multiple partial refunds
**Fixture:** One original payment and two explicitly linked partial refund events. Include a third proposed refund that would exceed the approved refundable basis.  
**Expected:** Preserve each refund as its own event. Flag the over-limit proposal only after refundable basis and refund semantics are approved.  
**Must not happen:** Replace the original payment amount with a net figure, assume one refund per payment, or infer the refundable basis from an undocumented field.

### P07-09 — Refund without original-payment evidence
**Fixture:** Refund row has no original reference; another payment has the same amount and a nearby timestamp.  
**Expected:** Keep refund unlinked and create a review candidate if useful.  
**Must not happen:** Auto-link by amount/time similarity.

### P07-10 — Reversal arrives before the original event
**Fixture:** Reversal event is observed first; original payment event arrives later with an earlier event timestamp.  
**Expected:** Preserve observation order and source event times separately; make both events available for provider-specific interpretation.  
**Must not happen:** Reject the late original event, erase the reversal, or invent a universal lifecycle state.

### P07-11 — Conflicting and out-of-order provider statuses
**Fixture:** Same transaction reference has provider events such as pending, completed and failed with inconsistent event/posting/observation order.  
**Expected:** Preserve all source observations and flag conflict for provider-specific interpretation.  
**Must not happen:** Let arrival order alone overwrite prior state or impose a universal status precedence.

### P07-12 — Delayed settlement and missing settlement are indistinguishable
**Fixture:** Payment has no settlement row at initial observation; a matching settlement row appears in a later synthetic observation batch.  
**Expected:** First observation is “not yet observed/unresolved,” not proof of failure or loss. Later evidence updates the reconciliation view while preserving the earlier snapshot/history.  
**Must not happen:** Permanently classify as failed, or erase the earlier “not observed” result.

### P07-13 — Replayed event with changed payload
**Fixture:** Same scoped provider event identity is received twice, but amount or currency differs.  
**Expected:** Flag identity/payload conflict for review; retain both payload observations and provenance.  
**Must not happen:** Treat the second row as a harmless retry or overwrite the first payload.

### P07-14 — Fee with unknown scope
**Fixture:** Batch-level fee is reported but no transaction-level fee mapping exists.  
**Expected:** Keep fee at batch/unallocated scope.  
**Must not happen:** Spread the fee pro rata or equally across payments without an approved rule.

### P07-15 — Late correction after a human allocation decision
**Fixture:** Reviewer has accepted an allocation; a later source correction changes the referenced settlement line.  
**Expected:** Preserve original decision, append correction evidence, mark affected allocation for re-evaluation.  
**Must not happen:** Mutate history invisibly or silently recalculate a historical close-out.

### P07-16 — Same source line appears in two imports with different row positions
**Fixture:** One source event is exported twice, with row order changed and harmless whitespace differences.  
**Expected:** Use only a source-specific, documented identity/normalization rule; otherwise flag as possible duplicate.  
**Must not happen:** Use row number as the sole identity or over-normalize fields such that distinct source references collapse.

## 4. Required property and boundary tests

Before implementation can be proposed, executable tests must also cover:

- Allocation sum exactly equals eligible amount: accepted only when source rule is explicit.
- Allocation sum one minor unit above eligible amount: blocked.
- Allocation sum below eligible amount: remaining amount shown only when eligible basis is approved.
- Zero-value line, zero-value fee and zero-value refund: handled according to explicit type rules, not silently discarded.
- Very large integer amounts: no overflow or float conversion.
- Empty batch and batch with no component lines: remain visible as incomplete/unresolved.
- Same provider event ID in two different merchant scopes: must not collide if scope is part of the documented identity namespace.
- Same event ID in same scope with conflicting content: review exception.
- Late event with earlier event time but later observation time: retained.
- Duplicate import with changed row order: deterministic output.
- Correction/reversal of an allocation: prior version remains auditable.
- Mixed currencies within one batch: reject aggregate arithmetic unless the source explicitly defines separate currency sub-batches.

## 5. Test data contract

All future fixtures must be synthetic and clearly labeled. Each fixture should include:
- stable invented IDs;
- provider namespace label such as `SYNTH_PROVIDER_A` (not a real integration);
- merchant scope label such as `SYNTH_MERCHANT_01`;
- source batch and row IDs;
- event type;
- integer amount and currency;
- event, posting and observation timestamps with explicit offsets;
- explicit relationship references where present;
- expected result and the reason for any review.

Never copy actual merchant statements, payment exports, account identifiers, customer information, credentials or provider payloads into these tests.

## 6. Implementation gate

P-07 does not authorize implementation. Before any future settlement/allocation code is proposed:
1. Execute and verify the existing exact-source 42-test P-05 suite.
2. Resolve the relevant P-06 domain decisions with evidence, not assumptions.
3. Select a deliberately narrow subset of P-07 scenarios for a separate implementation proposal.
4. Define provider-independent invariants separately from provider-specific rules.
5. Obtain qualified accounting review for fee, gross/net, refund and settlement treatment.
6. Obtain qualified Ethiopian legal/privacy review before any real-data processing, provider integration, external pilot, regulated activity or public release.
7. Obtain separate founder authorization for the exact code change.

## 7. Current limitations and stop conditions

- The current engine remains a flat exact-reference record matcher; it does not implement this model.
- No physical schema, event store, persistence, import parser, user interface, network, provider API, authentication, tenant model, fee calculator, accounting ledger or money movement is included.
- If a scenario cannot be resolved without undocumented provider semantics, it must remain unresolved/review-only rather than guessed.
- A green synthetic test suite would demonstrate only that the coded synthetic rules behave as specified; it would not establish provider compatibility, accounting correctness, legal clearance, security assurance or customer demand.

**P-07 outcome:** adversarial acceptance criteria prepared. No code or authorization boundary changed.
