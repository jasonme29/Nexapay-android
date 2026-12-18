# P-08 — Synthetic Settlement Grouping and Validation Implementation Proposal

**Document ID:** NXP-PROT-011  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** APPROVED AND IMPLEMENTED WITHIN SCOPE — see NXP-PROT-012  
**Parent artifacts:** NXP-PROT-009 (P-06) and NXP-PROT-010 (P-07)  
**Authorization basis:** D-023, strictly local/offline/synthetic prototype boundary

## 1. Executive recommendation

Implement one deliberately small extension to the existing Python prototype: an in-memory settlement-batch and settlement-line grouping/validation layer. The layer should preserve source observations and detect structural integrity problems without allocating settlement amounts to payments.

This is the safest useful next increment because P-06 defines the concepts and P-07 identifies failure cases, while actual provider semantics, eligible-payment rules, fee policies and accounting treatment remain unknown.

**Decision:** the founder approved this exact scope on 19 December 2026 (D-024). Implementation is recorded in NXP-PROT-012. The approval did not expand any exclusion in Section 6.

## 2. Problem addressed

The current flat reconciliation engine can compare individual records but cannot represent a settlement batch containing multiple component lines. It also cannot safely distinguish a repeated source observation from a genuinely distinct line when identifiers have different namespaces.

P-08 will establish the minimum structure needed to represent synthetic batches and validate their internal references and arithmetic inputs. It will not claim that a batch proves payment settlement or that a line belongs to a particular payment.

## 3. Proposed scope

### 3.1 In-memory data concepts

Introduce immutable, validated value objects (or equivalently immutable data structures):

**SettlementBatch**
- synthetic internal batch ID;
- source namespace ID (explicit synthetic label);
- source batch reference;
- currency code using the existing prototype's three-letter ASCII syntax;
- optional reported gross, fee, adjustment and net amounts, each as integer minor units;
- a collection of settlement-line IDs;
- no inferred dates, provider identity or real account scope.

**SettlementLine**
- synthetic internal line ID;
- parent batch ID;
- source namespace ID;
- source line reference;
- line type from a small explicit allowlist: payment, refund, fee, adjustment, or unknown;
- integer minor-unit amount;
- currency;
- optional explicit transaction reference supplied by the synthetic fixture;
- no automatic link to an existing sale/payment record.

All identifiers are opaque strings. Namespace scoping is mandatory: a bare source line reference is not globally unique.

### 3.2 Validation behavior

The proposed validator may:
1. Reject malformed required fields and invalid amount types (including bool and float).
2. Require nonnegative integer minor-unit amounts for this milestone.
3. Require exact currency equality between a batch and each of its lines.
4. Detect duplicate internal IDs.
5. Detect duplicate source batch identities only within the declared source namespace and flag them as duplicate candidates rather than deleting either observation.
6. Detect duplicate source line identities within the explicitly declared namespace and parent-batch scope; cross-batch collisions remain reviewable, not automatically merged.
7. Verify every listed line references an existing batch and every line's parent exists.
8. Check optional reported totals only when the synthetic fixture explicitly declares the equation and component signs. Otherwise preserve values and report “not evaluated.”
9. Return deterministic, stable validation results independent of input order.
10. Preserve both conflicting observations and identify the reason for review.

### 3.3 Explicit-reference handling

A line's optional transaction reference is retained as evidence only. P-08 must not resolve it to a payment, create an allocation, or treat it as proof of settlement. No amount/time matching or heuristic linking is permitted.

## 4. Proposed acceptance criteria

The implementation is acceptable only if tests demonstrate:

| ID | Test | Expected result |
|---|---|---|
| P08-01 | One batch with multiple valid lines | One batch and all lines preserved independently |
| P08-02 | Same line reference in different namespaces | Both accepted as distinct identities |
| P08-03 | Same line identity repeated in same declared scope | Duplicate candidate/integrity finding; neither silently discarded |
| P08-04 | Same batch reference in different namespaces | Both preserved |
| P08-05 | Duplicate batch identity in same namespace | Duplicate candidate/integrity finding |
| P08-06 | Line references nonexistent batch | Validation failure |
| P08-07 | Batch currency differs from line currency | Currency-conflict finding; no arithmetic |
| P08-08 | Bool or float supplied as amount | Input rejected |
| P08-09 | Negative amount supplied | Input rejected for P-08 scope |
| P08-10 | Optional gross/fee/adjustment/net with no declared equation | Values preserved; arithmetic marked not evaluated |
| P08-11 | Explicit fixture equation balances | Fixture-specific arithmetic check passes |
| P08-12 | Explicit fixture equation does not balance | Variance finding; no correction or balancing entry |
| P08-13 | Same data supplied in different input orders | Identical normalized result ordering and findings |
| P08-14 | Explicit transaction reference present | Reference retained, but no payment link/allocation created |
| P08-15 | Empty batch and empty line collections | Valid empty result, unless an explicit invalid relationship is present |
| P08-16 | Large integer minor-unit amount | Preserved exactly without float conversion |

Additional property/boundary tests should cover duplicate namespace boundaries, repeated execution determinism, malformed IDs, empty strings, zero amounts, missing optional values, and preservation of conflicting observations.

## 5. Proposed module boundary

Suggested implementation shape (names are provisional):
- `settlement_models.py`: immutable batch/line structures and input validation;
- `settlement_validation.py`: pure deterministic validation functions;
- `test_settlement_models.py`: construction and validation tests;
- `test_settlement_validation.py`: adversarial and property-style tests.

The existing `engine.py` and its 42 tests should remain unchanged in this milestone. If shared validation helpers are genuinely needed, propose the smallest change separately and preserve backward compatibility. No dependency beyond the Python standard library.

## 6. Out of scope — expressly prohibited in P-08

- Settlement allocation, allocation ceilings or remaining-balance calculations.
- Payment matching, transaction linking or refund-to-payment linkage.
- Fee calculation, fee schedules, tax/levy logic or fee spreading.
- Accounting entries, double-entry ledger or financial statements.
- Provider-specific event lifecycle, status precedence, replay handling or idempotency claims.
- File uploads/imports, CSV/PDF parsing or exports.
- Database, filesystem persistence, migrations or local storage.
- UI, API, backend service, authentication, users, roles or tenant isolation.
- Network access, provider APIs, bank/wallet connectivity, cloud, hosting or telemetry.
- Real merchant, customer, bank or provider data.
- Credentials, PINs, OTPs or personal information.
- Payment initiation, routing, acquiring, custody, settlement execution or movement of funds.
- Changes to the other 11 product systems or the 136-feature long-term scope.

## 7. Safety and correctness rules

1. Keep all amounts in integer minor units; never use binary floating point.
2. Never combine or compare amounts across currencies.
3. Preserve source-reported gross, fee, adjustment and net values independently.
4. Never invent missing values or balancing adjustments.
5. Duplicate suspicion is a review finding, not permission to delete or merge.
6. A transaction reference is not an allocation.
7. Validation must be deterministic and side-effect free.
8. No source semantics may be inferred from the synthetic examples.
9. Keep the current P-01 through P-05 engine behavior and its 42-test baseline intact.
10. Clearly label all fixtures as invented synthetic data.

## 8. Verification plan

If approved:
1. Fetch and inspect the current `main` branch source before editing.
2. Add the proposed modules and focused tests only.
3. Run the entire existing suite plus new tests using Python's standard-library unittest runner.
4. Confirm the original 42 tests still pass.
5. Record exact command, test count, pass/fail totals and source commit.
6. Review the diff for accidental scope expansion.
7. Do not claim CI, independent QA, provider validation or production readiness unless separately evidenced.

Proposed minimum exit criterion: all existing tests and all P-08 tests pass locally, no test uses real data or network access, and a scope review confirms every exclusion remains true.

## 9. Known limitations and unresolved questions

- No real provider's batch/line identifiers or semantics have been validated.
- The source namespace is synthetic and does not establish the correct future uniqueness scope.
- The allowed line types are a prototype vocabulary, not a provider taxonomy.
- Negative adjustments, reversals and sign conventions are intentionally unsupported; they need a separately reviewed representation.
- The arithmetic equation is checked only when explicitly supplied by a synthetic fixture; no universal gross-to-net equation is assumed.
- No allocation, payment settlement status or remaining balance can be inferred.
- No accounting, legal, security or privacy conclusion follows from this prototype.

## 10. Approval record and stop conditions

**Founder decision:** APPROVED on 19 December 2026 under D-024, exactly for Sections 3–9.

The approval authorized only the local, offline, in-memory synthetic batch/line models and deterministic validation tests described above. It did not authorize any out-of-scope capability listed in Section 6.

If implementation requires payment linking, allocations, provider-specific semantics, imports, persistence, UI, network access, real data or any other excluded capability, stop and submit a new scope proposal for separate approval.

D-023 remains in force. Ethiopian legal/privacy counsel is deferred, not waived, and remains mandatory before real-data processing, external pilot, provider integration, regulated activity or public release. All 12 product systems and 136 feature IDs remain preserved.
