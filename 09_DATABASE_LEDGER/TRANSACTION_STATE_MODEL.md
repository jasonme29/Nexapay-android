# NEXAPAY — Transaction and Reconciliation State Models

**Document ID:** NXP-DATA-004 | **Version:** 0.1 | **Date:** 18 December 2026  
**Status:** DRAFT — LOGICAL STATE MODEL ONLY

## 1. Keep independent state dimensions

NEXAPAY must represent distinct state dimensions:
- Import state: whether source data was received and validated.
- Payment transaction state: what happened to a payment instruction/transaction according to the authoritative source.
- Settlement state: whether funds were reported as settled to the relevant merchant/beneficiary.
- Reconciliation state: whether source records were matched or require review.
- Ledger posting state: whether an approved accounting event was posted to an applicable book.

A payment may be successful while settlement is pending. A reconciliation match does not establish settlement. A settlement report may arrive after business-day close. Ledger posting is not a substitute for provider confirmation.

## 2. First-wedge import state model

Candidate states:
RECEIVED → QUARANTINED → VALIDATING → VALIDATED → PROCESSING → COMPLETED

Alternative outcomes: PARTIALLY_ACCEPTED, REJECTED, FAILED_RETRYABLE, FAILED_FINAL, CANCELLED.

Rules:
- Uploaded files are untrusted until validation completes.
- Invalid rows are reported with stable row references.
- Reprocessing is idempotent and tied to parser/schema version.
- A corrected file is a new import/version, not a silent mutation.
- Retryable failure resumes safely; final failure preserves diagnostics and source evidence under approved retention.

## 3. First-wedge reconciliation state model

Run states: REQUESTED → QUEUED → RUNNING → COMPLETED. Alternative terminal states: FAILED_RETRYABLE, FAILED_FINAL, CANCELLED.

Match classification is separate:
- EXACT_REFERENCE
- EXACT_COMPOSITE
- CANDIDATE_REQUIRES_REVIEW
- AMBIGUOUS
- AMOUNT_MISMATCH
- NO_MATCH

Human review state: OPEN → ASSIGNED → UNDER_REVIEW → RESOLVED. REOPENED is allowed only through a new audited event.

A resolved exception does not rewrite source records. It records reviewer, reason, evidence reference and timestamp.

## 4. Future payment transaction state model (inactive)

Candidate lifecycle:
DRAFT → REQUIRES_REVIEW → AWAITING_USER_AUTHORIZATION → AUTHORIZED → SUBMITTED → PENDING_PROVIDER → SUCCEEDED

Alternative outcomes:
FAILED, EXPIRED, CANCELLED, UNKNOWN_OUTCOME, REVERSED, PARTIALLY_REFUNDED, REFUNDED, DISPUTED.

Important:
- Provider-specific states map through a versioned adapter mapping; not every provider supports every state.
- Client-side success UI is not authoritative.
- A timeout after submission is UNKNOWN_OUTCOME, not automatically FAILED. Query/reconcile through the authorized provider process before retrying.
- Retry uses the same idempotency identity for the same logical instruction.
- Changed recipient, amount, currency, fees or funding source invalidates prior user authorization and requires fresh confirmation.
- SUCCEEDED and SETTLED are separate facts. Settlement is modeled independently.

## 5. Future settlement state model (inactive)

Candidate states: NOT_EXPECTED, EXPECTED, PENDING, PARTIALLY_SETTLED, SETTLED, DELAYED, FAILED, REVERSED, UNKNOWN.

Each state carries source, provider, as-of time, effective date and evidence reference. Never infer SETTLED from transaction success.

## 6. Future ledger posting state model (inactive)

RECEIVED_EVENT → VALIDATED → READY_TO_POST → POSTED

Exception states: REJECTED, DUPLICATE, PENDING_REVIEW.

A posted journal is immutable. Correction requires a new compensating entry with explicit linkage. Posting state is not payment transaction state.

## 7. Transition control record

Every transition records aggregate ID and state dimension; prior/new state; actor type and ID (user, provider, system job); event/source reference and provider mapping version; reason code and minimal evidence digest; event time, received time and correlation ID; idempotency identity where relevant.

Transitions are validated server-side against an explicit transition table. Out-of-order provider events are preserved and reconciled; they must not blindly regress a terminal state.

## 8. Review checklist

- [ ] Import, payment, settlement, reconciliation and ledger states remain independent.
- [ ] Unknown outcome is represented after ambiguous timeouts.
- [ ] Duplicate/out-of-order callbacks are safe.
- [ ] Provider mappings are versioned and preserve original provider status.
- [ ] Human resolution is auditable and cannot rewrite source facts.
- [ ] Partial refunds and settlements are represented.
- [ ] Terminal-state reopening requires explicit compensating/review event.
- [ ] State transitions are covered by invariant and failure tests.
