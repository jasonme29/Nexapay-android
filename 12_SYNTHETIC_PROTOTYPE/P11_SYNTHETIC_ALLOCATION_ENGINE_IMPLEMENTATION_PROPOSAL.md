# P-11 — Synthetic Allocation Engine Implementation Proposal

**Document ID:** NXP-PROT-015  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** PROPOSAL FOR FOUNDER REVIEW — NOT APPROVED FOR IMPLEMENTATION  
**Depends on:** D-023, D-024, D-025; P-06 through P-10  
**Proposed scope:** Offline, local, in-memory synthetic allocation engine only

## 1. Executive recommendation

Implement a small, deterministic allocation component only after this proposal receives separate explicit founder approval. Its purpose would be to test whether explicitly evidenced settlement lines can be allocated against explicitly identified synthetic payment obligations while preserving partial balances, provenance and review states.

The component must not infer payment relationships from amount/time similarity, invent provider rules, calculate fees, post accounting entries, or represent that money moved. It must be possible to reject an unsafe allocation without mutating prior accepted evidence.

**Recommendation:** approve implementation only as a separate, tightly bounded milestone after reviewing this proposal. This document itself authorizes no code.

## 2. Authorization and hard boundaries

D-023 remains the controlling boundary: local/offline, invented synthetic data, no real financial data, no network, no persistence or deployment. D-024 authorizes only the existing synthetic settlement batch/line model and validator. D-025 authorized P-10 documentation only.

If separately approved, this proposal would authorize only:
- new pure-Python, standard-library modules and tests;
- in-memory synthetic payment-obligation and allocation-decision objects;
- explicit, evidence-backed references supplied by synthetic fixtures or a human decision;
- deterministic validation and remaining-balance calculations;
- append-only correction/reversal representations within one process execution.

It would not authorize:
- changing the existing reconciliation engine or P-08 grouping behavior unless separately named in the approval;
- imports, filesystem reads/writes, databases, persistence, APIs, UI, authentication, multi-user/tenant service, cloud or network;
- provider-specific parsing, provider API calls, credentials, bank/payment account access or live integrations;
- fee schedules, tax/levy calculations, FX, cross-currency conversion or accounting postings;
- automatic payment matching based on amount/time coincidence;
- payment initiation, routing, acquiring, settlement execution, custody, wallet balances, payouts or movement of funds;
- real merchant/customer/provider data, external pilots or production.

## 3. Problem and intended behavior

P-08 can represent and validate synthetic settlement batches and lines. P-10 defines the business vocabulary and safety rules but does not implement allocation. P-11 proposes a pure in-memory layer that answers a narrower question:

> Given an explicitly identified synthetic payment obligation and an explicitly identified settlement line, is a proposed amount eligible to be allocated, and what balances remain?

The engine reports evidence and validation outcomes. It does not determine the legal or provider meaning of a record.

## 4. Proposed module layout

Add the following files only if implementation is separately approved:

| File | Responsibility |
|---|---|
| `allocation_models.py` | Immutable dataclasses/enums for payment obligations, allocation decisions, allocation entries, findings and result snapshots. |
| `allocation_validation.py` | Input validation, identity scope, amount/currency checks and eligibility checks. |
| `allocation_engine.py` | Pure deterministic proposal/acceptance calculations over supplied in-memory snapshots. |
| `test_allocation.py` | Unit, boundary, adversarial and property-style tests using invented fixtures. |
| `P11_TEST_RESULTS.md` | Exact source revision, runtime, command, count and limitations for test evidence. |

No external package is required. Keep existing `engine.py`, `settlement_models.py` and `settlement_validation.py` unchanged unless the approval explicitly permits a specific edit.

## 5. Proposed data model

All models should be immutable. Use integer minor units only; Python booleans must not be accepted as integers for monetary fields.

### 5.1 PaymentObligation

A synthetic representation of an amount that may be settled.

Required fields:
- `obligation_id`: unique within the synthetic fixture namespace;
- `source_namespace`: explicit synthetic source identity;
- `currency`: three ASCII letters, syntax only (not proof of ISO assignment);
- `original_amount_minor`: nonnegative integer;
- `eligible_amount_minor`: nonnegative integer no greater than original amount;
- `explicit_reference`: optional opaque reference, preserved as evidence, not globally unique by assumption;
- `evidence_status`: explicit fixture/human evidence status;
- `record_version`: positive integer for in-memory correction lineage.

The engine must not derive eligible amount from a fee, provider label or guessed net amount. If eligibility is not explicitly supplied, the obligation is not allocatable and requires review.

### 5.2 AllocationEntry

An accepted synthetic allocation decision:
- `allocation_id`: unique identifier;
- `obligation_id`;
- `settlement_batch_id`;
- `settlement_line_id`;
- `source_namespace`;
- `amount_minor`: positive integer;
- `currency`;
- `evidence_reference`: explicit evidence token or human decision reference;
- `decision_sequence`: monotonically increasing within the supplied snapshot;
- `supersedes_allocation_id`: optional link for correction lineage;
- `decision_reason`: controlled reason code, not free-form sensitive data.

An allocation entry records a software decision in a synthetic model. It is not a journal entry, settlement instruction or proof of funds receipt.

### 5.3 AllocationProposal

A non-mutating request to allocate a positive amount:
- obligation ID;
- batch and line IDs;
- requested amount in minor units;
- explicit evidence reference;
- optional expected snapshot/version identifiers.

Proposal creation must not change balances or accepted allocations.

### 5.4 AllocationFinding and AllocationResult

Findings have stable codes, severity (`ERROR` or `REVIEW`), affected IDs and concise machine-readable details. Result includes:
- accepted/rejected/review-required outcome;
- proposed allocation if valid;
- allocated amount before and after;
- remaining obligation and line amounts;
- findings in deterministic order;
- input snapshot fingerprint or version tuple sufficient to detect stale proposals in-memory.

Do not include personal data in findings.

## 6. Eligibility and amount rules

The engine must distinguish three quantities:

1. **Original obligation amount:** supplied synthetic source amount.
2. **Eligible amount:** explicitly declared amount that may be settled under a documented synthetic rule.
3. **Remaining eligible amount:** eligible amount less accepted, non-superseded allocations.

For a settlement line:

1. **Line amount:** supplied gross/allocatable line amount as represented by the P-08 fixture.
2. **Allocatable line amount:** an explicit synthetic amount approved for allocation by the fixture/human decision.
3. **Remaining line amount:** allocatable line amount less accepted, non-superseded allocations.

No formula may silently equate gross, net, eligible or allocatable amounts. Fees, adjustments and net amounts remain separate fields and are not deducted or added by this engine.

A line without an explicit allocatable amount must be non-allocatable and produce a review finding. The engine must not infer it from gross minus fee or from a batch equation.

## 7. Allocation invariants

Every accepted allocation must satisfy all of the following:

1. Amount is a positive integer minor-unit value; reject bool, float, decimal and string inputs.
2. Currency matches exactly after the agreed ASCII case normalization; no cross-currency allocation.
3. Obligation and line exist exactly once in their declared namespaces.
4. Explicit evidence identifies the proposed relationship; amount/time similarity is not relationship evidence.
5. Obligation evidence status is eligible for allocation under an explicit allowlist.
6. Eligible amount and allocatable line amount are explicit, valid and nonnegative.
7. Sum of active allocations for an obligation never exceeds its eligible amount.
8. Sum of active allocations for a line never exceeds its allocatable amount.
9. Zero and negative allocation requests are rejected.
10. No silent clamping, rounding, truncation, netting or balance correction.
11. Duplicate allocation IDs and duplicate decision submissions are rejected or surfaced for review; they must never double count.
12. Input order does not change results; outputs use stable ordering.
13. Previously accepted entries are not overwritten or deleted by a correction.
14. A stale proposal must be rejected for re-evaluation, not accepted against outdated balances.
15. A review finding is not equivalent to an error-free or accepted allocation.
16. Allocation does not imply accounting recognition, provider confirmation, settlement finality or funds movement.

## 8. Proposed deterministic workflow

1. Validate all supplied model objects and identifiers.
2. Build namespace-scoped indexes; reject ambiguous duplicate identities.
3. Validate obligation and line references and explicit evidence.
4. Calculate current active allocation totals from the supplied immutable snapshot.
5. Compute remaining eligible obligation amount and remaining allocatable line amount using integer arithmetic.
6. Validate the requested amount against both remaining ceilings.
7. Check currency, evidence status, correction/version preconditions and duplicate decision identity.
8. Return a proposal/result with findings; do not mutate inputs.
9. A separate explicit acceptance operation creates a new immutable allocation entry and returns a new snapshot.
10. Recompute all totals from the new snapshot and verify both ceilings before returning success.

No implicit auto-acceptance. Proposal and acceptance must be separate calls even in synthetic tests.

### 8.1 Pseudocode

```text
propose(snapshot, request):
    validate_snapshot(snapshot)
    validate_request_shape(request)
    resolve_exactly_one_obligation(request.obligation_id, request.namespace)
    resolve_exactly_one_line(request.batch_id, request.line_id, request.namespace)
    require_explicit_evidence(request.evidence_reference)
    require_explicit_eligibility(obligation, line)
    require_same_currency(obligation, line)
    totals = sum_active_allocations(snapshot)
    obligation_remaining = obligation.eligible - totals.for_obligation
    line_remaining = line.allocatable - totals.for_line
    require request.amount > 0
    require request.amount <= obligation_remaining
    require request.amount <= line_remaining
    return immutable_proposal_and_findings

accept(snapshot, proposal):
    require proposal has no ERROR or REVIEW findings
    require proposal snapshot/version still current
    re-run all validation and ceiling calculations
    reject duplicate decision/allocation identity
    append immutable allocation entry to a new snapshot
    recompute totals and assert both ceilings
    return new snapshot and accepted result
```

If any rule is unknown or evidence is incomplete, return review-required. Do not guess.

## 9. Partial allocation and remaining balances

Partial allocations are permitted only when the explicit eligible and allocatable amounts exist and the requested amount is within both remaining ceilings.

Example using invented values:
- Obligation eligible amount: 10,000 minor units.
- Settlement line allocatable amount: 6,000 minor units.
- First accepted allocation: 4,000.
- Remaining obligation: 6,000.
- Remaining line: 2,000.
- A second allocation of 2,000 may be proposed if evidence and snapshot are valid.
- A further allocation of 1 minor unit against that line must be rejected because the line has no remaining capacity.

This example is arithmetic only; it does not define a provider settlement rule.

The engine must not assume an underpaid obligation is overdue, lost or failed. It remains partially allocated/unallocated in the synthetic model.

## 10. Multiple-to-multiple relationships

The model should allow:
- one batch containing multiple lines;
- one obligation allocated across multiple settlement lines;
- one settlement line allocated across multiple obligations;
- one obligation receiving partial allocations from multiple batches.

Every allocation remains an explicit edge between one obligation and one settlement line. The engine must not create an edge from batch-level total similarity.

## 11. Duplicate, replay and idempotency behavior

- Allocation IDs are unique in the complete snapshot.
- A repeated request with the same idempotency/decision key and identical payload returns a deterministic duplicate/replay finding; it must not append a second allocation.
- Reuse of the same key with a different payload is a conflict requiring review/error.
- Duplicate source line identities are handled according to P-08 namespace rules; ambiguous identities cannot be allocated.
- Same amount and currency do not make two records duplicates.
- Row position, input ordering or timestamp proximity must not be used as identity.

This is in-memory duplicate protection only, not distributed idempotency or database concurrency control.

## 12. Refunds, reversals and corrections

P-11 should not implement provider refund/reversal interpretation or lifecycle semantics. It may define a narrow correction mechanism for synthetic allocation decisions:

- Never mutate or delete an accepted allocation entry.
- A correction creates a new decision that explicitly supersedes the prior allocation decision.
- The new snapshot excludes the superseded entry from active totals while preserving it in history.
- Supersession must reference an existing active decision exactly once.
- A reversal/correction cannot cause negative remaining balances or exceed ceilings.
- A refund or reversal event is not automatically an allocation reversal. It requires a separate explicit evidence-backed decision, and provider semantics remain unresolved.
- Conflicting, out-of-order or ambiguous events produce review findings; no automatic reordering or inference.

If this correction behavior proves too broad for the first implementation, defer it and implement allocation acceptance only. Do not improvise a partial lifecycle.

## 13. Error and review taxonomy

Suggested stable codes:

| Code | Severity | Meaning |
|---|---|---|
| ALLOC-001 | ERROR | Unknown obligation |
| ALLOC-002 | ERROR | Unknown batch or settlement line |
| ALLOC-003 | REVIEW | Ambiguous source identity |
| ALLOC-004 | ERROR | Invalid amount type or value |
| ALLOC-005 | ERROR | Currency mismatch |
| ALLOC-006 | REVIEW | Eligible amount not explicitly established |
| ALLOC-007 | REVIEW | Allocatable line amount not explicitly established |
| ALLOC-008 | ERROR | Obligation ceiling exceeded |
| ALLOC-009 | ERROR | Settlement-line ceiling exceeded |
| ALLOC-010 | REVIEW | Missing or insufficient relationship evidence |
| ALLOC-011 | REVIEW | Duplicate/replayed decision |
| ALLOC-012 | ERROR | Idempotency key reused with conflicting payload |
| ALLOC-013 | REVIEW | Stale proposal/snapshot |
| ALLOC-014 | ERROR | Duplicate allocation identity |
| ALLOC-015 | REVIEW | Supersession target missing or already superseded |
| ALLOC-016 | REVIEW | Refund/reversal semantics unresolved |
| ALLOC-017 | ERROR | Invalid correction would violate an allocation ceiling |

The result contract must expose `has_errors` and `requires_review` separately. A result is accepted only when neither is true and all acceptance preconditions pass. Structural validity alone is not allocation approval.

## 14. Adversarial test plan

Tests must map to P-07/P-10 and include at least:

| Test | Expected outcome |
|---|---|
| Exact evidenced allocation within both ceilings | Accepted |
| Partial allocation leaves exact balances | Accepted; balances deterministic |
| Amount exceeds obligation remaining by one minor unit | Error; no mutation |
| Amount exceeds line remaining by one minor unit | Error; no mutation |
| Same amount but no relationship evidence | Review; no allocation |
| Same currency but ambiguous duplicate line ID | Review/error; no allocation |
| Currency mismatch | Error |
| Cross-currency request | Error |
| Zero or negative amount | Error |
| bool, float, string or decimal amount | Error |
| Allocation total exactly equals both ceilings | Accepted |
| Second allocation after ceiling reached | Error |
| Multiple obligations share one line within line ceiling | Accepted only with separate explicit evidence |
| One obligation spans multiple lines | Accepted only with separate explicit evidence |
| Duplicate decision key and identical payload | Duplicate/replay; no double count |
| Same key with changed payload | Conflict |
| Input permutation | Identical normalized result |
| Stale proposal after another allocation accepted | Review/error; no stale acceptance |
| Missing eligible amount | Review |
| Missing allocatable line amount | Review |
| Gross/fee/net values disagree | No inferred amount; review unless explicit allocatable amount supplied |
| Refund arrives without original allocation link | Review |
| Reversal event arrives before original | Review; no automatic mutation |
| Correction supersedes active allocation | History retained; active totals recomputed |
| Correction attempts to exceed a ceiling | Rejected; original history retained |
| Correction supersedes same decision twice | Rejected/review |
| Large integer amounts | Exact integer arithmetic |
| Empty snapshot/request | Deterministic empty/validation result |
| Duplicate allocation IDs | Rejected |
| Namespace collision across unrelated sources | No cross-namespace linking |
| No mutation of input snapshot on any outcome | Verified |

Property-style tests should assert for every accepted snapshot:
- all active allocation amounts are positive integers;
- each obligation active total is less than or equal to eligible amount;
- each line active total is less than or equal to allocatable amount;
- each allocation references exactly one unique obligation and one unique line;
- no cross-currency allocation exists;
- totals are invariant under input permutation;
- corrections preserve historical entries and do not double count superseded entries.

## 15. Implementation sequence if separately approved

1. Freeze the accepted P-11 specification and exact permitted files.
2. Implement immutable models and validation helpers.
3. Implement pure proposal calculation with no mutation.
4. Implement explicit acceptance returning a new snapshot.
5. Add duplicate/replay protection and deterministic result ordering.
6. Add correction/supersession only if the founder approval includes it; otherwise defer.
7. Add the complete adversarial/property-style test suite.
8. Run the full existing prototype suite and new tests in GitHub Actions.
9. Review code and test evidence; document limitations and any deferred cases.
10. Stop. Do not add persistence, imports, APIs, UI, provider integrations or production behavior.

## 16. Acceptance criteria for a future implementation

A separately approved implementation is complete only if:
- all P-11 models and contracts are documented and covered by tests;
- no existing P-01–P-09 behavior regresses;
- no amount/time-only inference is possible;
- no allocation can exceed either eligible obligation or allocatable line ceiling;
- partial allocations and remaining balances are exact;
- proposal does not mutate; acceptance is explicit and returns a new snapshot;
- duplicates/replays cannot double count;
- ambiguous or incomplete evidence requires review;
- corrections preserve history and are deterministic, if correction scope is approved;
- all test cases pass in CI on the same commit being reported;
- exact source revision, runtime, test count and known limitations are recorded.

Passing tests would not validate provider semantics, accounting treatment, legal classification, security, demand or production readiness.

## 17. Unresolved decisions — do not guess

1. Which evidence types can establish an obligation-to-line relationship for any actual provider?
2. Who is authorized to declare an obligation's eligible amount?
3. Who is authorized to declare a line's allocatable amount?
4. Which provider event states indicate provisional versus final settlement?
5. How should provider-specific deductions, taxes, levies and adjustments be classified?
6. What does a refund or reversal do to a previously settled allocation for each provider?
7. Are partial allocations operationally valid for each provider and merchant contract?
8. What is the human review/approval role and required audit evidence in a future service?
9. What correction and dispute process is required?
10. What accounting policy, if any, should consume the allocation output?
11. What retention, privacy and data-location requirements apply to actual records?
12. What exact source identity and idempotency guarantees can each provider support?

These require provider documentation, specialist accounting input, user research and qualified legal/privacy review. The synthetic prototype must not resolve them by assumption.

## 18. Risks and mitigations

| Risk | Mitigation |
|---|---|
| False allocation creates misleading reconciliation | Require explicit relationship evidence; no amount/time inference; review ambiguous cases. |
| Over-allocation or double counting | Enforce both ceilings from the full active snapshot; immutable entries; duplicate protection. |
| Unknown provider semantics are encoded as universal rules | Keep eligibility/allocatable values explicit; provider adapter is out of scope. |
| Correction destroys history | Append-only supersession; retain original entries and decision sequence. |
| Test success mistaken for production readiness | State limitations prominently; preserve legal/security/operations/accounting gates. |
| Scope creep into payment processing | Keep offline-only files and prohibited capability list; require separate founder decision. |

## 19. Decision requested

The founder is asked to decide whether to authorize **only** the implementation sequence in Section 15, limited to the files in Section 4 and the synthetic/offline constraints in Section 2.

- **YES:** approve this exact bounded P-11 implementation scope. Record a new decision ID before coding.
- **NO / DEFER:** retain this document as a proposal; no code changes.
- **CHANGES REQUESTED:** revise this proposal and return for approval.

Silence, “continue” before this proposal is presented, or approval of P-10 does not constitute approval of P-11 implementation.

## 20. Current status

P-11 proposal drafted. No P-11 code or tests have been added. D-023, D-024 and D-025 remain unchanged. All 12 NEXAPAY systems and 136 feature IDs remain preserved in the master blueprint.
