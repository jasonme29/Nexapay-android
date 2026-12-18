# P-06 Settlement and Financial-Event Conceptual Model

**Document ID:** NXP-PROT-009  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** Conceptual design for review; no engine implementation authorized by this document.  
**Scope:** Synthetic-only domain modeling. No real provider semantics, accounting policy or legal classification is asserted.

## 1. Purpose

P-05 exposed a structural limitation: a single flat record-to-record matcher cannot safely represent settlement batches, multiple allocations, fees, refunds and reversals. P-06 defines the concepts and invariants before any allocation behavior is coded.

The model separates:
- the underlying customer payment transaction;
- provider-reported financial events;
- settlement batches and their component lines;
- explicit allocation relationships;
- fee assessments;
- refund and reversal events;
- reconciliation decisions and their evidence.

A settlement is not automatically the same thing as a payment. A payment can be captured/authorized without being settled; one settlement batch can contain many payments; one payment can be settled in multiple parts.

## 2. Conceptual entities

### 2.1 PaymentTransaction
Represents the merchant-side or provider-side representation of an original payment.

Candidate attributes:
- internal immutable ID;
- merchant/business and source account scope (future persistent design only);
- source/provider identifier and source transaction reference;
- gross transaction amount in integer minor units;
- currency;
- event occurrence time and source observation/import time;
- transaction lifecycle state as reported by source;
- source provenance and raw-record reference (future import design).

The same payment may have several provider events. Do not overwrite its history with the latest status.

### 2.2 ProviderEvent
An immutable observation from a source, such as payment accepted, payment failed, refund initiated, refund completed, reversal posted, settlement created or fee assessed.

Candidate attributes:
- internal event ID;
- provider/source event ID when supplied;
- event type and source status;
- related transaction reference when explicitly supplied;
- amount and currency where applicable;
- event time, source posting time and observation time;
- source file/batch identity and row locator;
- payload fingerprint for duplicate investigation.

Provider event IDs may not be globally unique. Any future idempotency key must be scoped by provider, merchant/account, source and event namespace, and must be validated against actual source behavior. A fingerprint is evidence for duplicate review, not proof that two events are identical in meaning.

### 2.3 SettlementBatch
Represents a provider-declared settlement/payout batch, not the movement of money by NEXAPAY.

Candidate attributes:
- internal batch ID;
- provider and merchant/account scope;
- provider batch reference;
- declared gross, fees, adjustments and net amounts, each separately nullable when not supplied;
- currency;
- settlement period and provider-reported settlement date;
- source provenance and status.

Do not calculate a missing gross, fee or net figure by assumption.

### 2.4 SettlementLine
Represents a provider-declared component of a settlement batch. It may reference a payment, refund, fee, adjustment or an unresolved source item.

A batch can contain many lines. A line may refer to a transaction explicitly, or remain unlinked for human review. Do not infer linkage solely from equal amounts or close timestamps.

### 2.5 SettlementAllocation
Represents an explicit, reviewable relationship between a payment amount and one or more settlement lines.

A payment can have multiple allocations across separate batches (partial settlement). A batch can allocate to multiple payments. Allocation is not a journal entry and does not itself move money.

Required provenance for any future allocation:
- source evidence supporting the relationship;
- allocation amount and currency;
- reviewer or deterministic rule identity;
- decision time and rule version;
- correction/reversal history.

No allocation should be silently created from a net batch total.

### 2.6 FeeAssessment
Represents a fee reported by a source or calculated under a separately approved, provider-specific fee schedule.

Keep distinct:
- provider-reported fee;
- independently calculated expected fee;
- unexplained fee variance.

A fee calculation requires a verified schedule, effective dates, fee basis, tax/levy treatment, rounding rule, channel, transaction class and jurisdiction. None are assumed in P-06.

### 2.7 RefundEvent and ReversalEvent
Both are separate events linked to an original payment only when explicit source evidence or a human-confirmed relationship exists.

A refund is not automatically a reversal. A reversal may have a different lifecycle and source meaning. Preserve the original event and append subsequent events; never mutate history to make the latest state appear as if earlier events did not occur.

Partial and multiple refunds must be representable without assuming that one refund equals the full original payment.

## 3. Relationships

- One PaymentTransaction may have many ProviderEvents.
- One SettlementBatch contains many SettlementLines.
- One SettlementLine may be linked to zero or one PaymentTransaction unless a provider's documented semantics establish otherwise.
- One PaymentTransaction may be allocated across many SettlementLines and many SettlementBatches.
- One FeeAssessment may relate to a transaction, a batch or a provider-defined fee scope; the scope must come from source evidence.
- One PaymentTransaction may have multiple RefundEvents and ReversalEvents.
- A RefundEvent or ReversalEvent may remain unlinked when original-payment evidence is absent or ambiguous.

These are conceptual relationships, not an approved physical schema.

## 4. Core invariants for later engineering

1. **Currency isolation:** amounts in different currencies are never added, compared or allocated without an explicit, evidenced conversion record and separately approved FX rules.
2. **Integer minor units:** monetary amounts use integer minor units; decimal floating-point arithmetic is prohibited.
3. **Gross/fee/net separation:** preserve source-reported gross, fees, adjustments and net independently. Do not silently net fees against gross.
4. **Batch balance is conditional:** only test a gross-minus-fees-plus/minus-adjustments-equals-net equation when the provider's documented batch semantics establish the exact components and signs. Otherwise report an unverified variance, not an accounting conclusion.
5. **Allocation ceiling:** cumulative allocations against a payment cannot exceed its eligible amount under an approved source-specific rule. The eligible amount is not universally assumed to equal the original gross amount.
6. **No unsupported allocation:** amount/time similarity alone can create a review candidate, never an automatic settlement allocation.
7. **Partial settlement visibility:** show settled, remaining and unresolved amounts only when source semantics and allocation evidence support those calculations. Otherwise expose raw amounts and the unresolved relationship.
8. **Refund/reversal separation:** refund and reversal events remain distinct and link to an original payment only with evidence.
9. **Append-only history:** corrections create superseding/corrective events with actor, reason, timestamp and provenance; prior evidence is not erased.
10. **Duplicate safety:** repeated imports or repeated provider events must not silently double-count. Duplicate detection and idempotency scope must be source-specific.
11. **Time provenance:** retain event time, provider posting time and observation/import time separately; do not substitute one for another.
12. **No false certainty:** unknown, pending, delayed, failed, omitted and not-yet-reported are distinct hypotheses until source evidence resolves them.

## 5. Scenario matrix and expected safe behavior

| Scenario | Safe expected behavior | Automatic accounting/allocation? |
|---|---|---|
| One batch covers many payments | Show batch and its individual lines; link only explicit references | No inferred allocation |
| One payment receives multiple partial settlements | Represent multiple evidenced allocations and remaining eligible amount | Only after source rules and allocation controls are approved |
| Gross, fee and net supplied | Preserve all three and test only documented arithmetic | No fee schedule inference |
| Refund linked to original payment | Preserve original payment plus refund event and explicit link | No netting by default |
| Reversal after payment | Append reversal event and retain event order | No state overwrite |
| Delayed settlement row | Distinguish event/posting/observation times; mark unresolved timing | No assumption of missing funds |
| Duplicate settlement row | Flag duplicate candidate using scoped source identity and provenance | Never count twice automatically |
| Partial/multiple refunds | Preserve each refund and cumulative amount; flag over-refund only against approved eligible basis | No assumed refund policy |
| Fee row without known scope | Keep fee unallocated and unresolved | No spread across payments |
| Batch total differs from component lines | Report source-level variance and evidence | No plug/adjustment entry |

## 6. Event ordering and state

Do not impose a universal linear payment lifecycle. Provider states differ. Store source-reported event type/status and timestamps, then apply a provider-specific, versioned interpretation map only after documentation is available.

A late-arriving event must not be rejected merely because its event time is earlier than an already observed event. Preserve both event time and ingestion/observation time. Conflicting or out-of-order events should be reviewable.

## 7. Decisions intentionally left open

- Provider-specific definitions of authorization, capture, payment, settlement, payout, refund and reversal.
- Whether provider batch references are unique, and within what scope.
- Whether a settlement line can reference multiple transactions.
- Fee schedules, tax/levy rules, fee basis and rounding.
- Eligible amount for partial settlement and refund calculations.
- Treatment of chargebacks, disputes, reserves, withholding, adjustments and failed payouts.
- Event replay, duplicate windows and source-specific idempotency keys.
- Time-zone, posting-date and business-day semantics.
- Cash evidence and whether cash belongs in settlement modeling at all.
- Accounting recognition, chart of accounts and journal treatment.

These require provider documentation, qualified accounting review and, before real-data/provider activity, Ethiopian legal/privacy review.

## 8. P-06 acceptance criteria for any future implementation proposal

Before code is proposed:
- each supported provider event and batch field has a source-defined meaning;
- every automatic link/allocation rule is deterministic, versioned and testable;
- partial allocation and remaining-balance rules are explicitly approved;
- duplicate/replay behavior is specified;
- corrections and event ordering are specified;
- gross/fee/net calculations have provider evidence and accounting review;
- adversarial tests cover over-allocation, cross-currency allocation, duplicate batches, duplicate lines, late events, multiple partial settlements, multiple refunds, reversals and contradictory provider states;
- the founder separately authorizes any implementation expansion.

## 9. Scope and authorization boundary

P-06 is documentation only. It does not modify the engine, add tests, add persistence, import files, create UI, connect to providers, calculate fees, allocate settlements, create accounting entries or move funds. D-023 remains in force: offline synthetic/in-memory prototype only. Legal engagement remains deferred, not waived, and is mandatory before real-data processing, external pilot, provider integration, regulated activity or public release.

