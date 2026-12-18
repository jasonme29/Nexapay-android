# P-09 — Adversarial Engineering Review and Corrective Actions

**Document ID:** NXP-PROT-013  
**Date:** 19 December 2026  
**Status:** REVIEW AND POST-PATCH VERIFICATION COMPLETED  
**Review type:** Assistant-performed source inspection and adversarial reasoning; not independent third-party QA.

## 1. Scope and evidence examined

Reviewed the current `main` versions of:
- `engine.py` and `test_engine.py` (P-01 through P-05 reconciliation baseline);
- `settlement_models.py`, `settlement_validation.py`, and `test_settlement.py` (P-08);
- P-06 settlement/event model, P-07 adversarial test specification and P-08 implementation/test documentation;
- project status and risk register.

The source review used inspection and adversarial scenario reasoning. A GitHub Actions workflow was subsequently added to execute the exact committed repository snapshot; the CI result is recorded below. No provider sandbox, production data or external security-testing environment was used.

## 2. Findings and corrective actions

### P09-01 — Duplicate line observations could crash batch-list validation
- **Severity:** HIGH (correctness defect in P-08).
- **Evidence:** The validator built `line_lookup` as a mapping from line ID to a list of observations, but later treated the returned list as one `SettlementLine` and accessed `line.batch_id`. A batch listing a line ID could therefore raise `AttributeError` instead of returning validation findings.
- **Impact:** Duplicate line observations, and some listed-line relationship checks, could crash validation.
- **Correction:** Updated listed-line validation to inspect all observations for the listed ID, preserving them and reporting parent mismatch deterministically.
- **Regression tests added:** duplicate internal line observations remain preserved and reported; listed line with wrong parent is reported without crashing.
- **Verification:** Patch and regression tests committed; post-patch CI execution passed.

### P09-02 — “is_valid” did not distinguish review-required records
- **Severity:** MEDIUM (API clarity / downstream misuse risk).
- **Evidence:** `is_valid` returned true whenever no severity=`error` finding existed, even if unresolved severity=`review` findings existed.
- **Impact:** A caller could interpret a structurally non-failing result as fully cleared despite a currency conflict or duplicate source observation.
- **Correction:** Added explicit `has_errors` and `requires_review` properties. `is_valid` is retained and documented as “no structural errors”; callers must also check `requires_review` before treating a result as cleared.
- **Regression test added:** a currency conflict is structurally error-free but explicitly requires review.
- **Verification:** Patch and regression test committed; post-patch CI execution passed.

### P09-03 — Unordered batch line-ID inputs could undermine deterministic normalization
- **Severity:** MEDIUM.
- **Evidence:** The constructor previously accepted any iterable for `line_ids`, including sets whose iteration order is not a stable input contract.
- **Impact:** Equivalent unordered inputs could produce different tuple ordering and therefore different normalized output ordering.
- **Correction:** The model now accepts ordered tuples or lists only and normalizes them to a tuple.
- **Regression test added:** set-based line-ID input is rejected.
- **Verification:** Patch and test committed; post-patch execution pending.

## 3. Existing engine limitations confirmed by inspection

These are known constraints or follow-up design issues, not claims of newly discovered production vulnerabilities:

1. **Reference normalization:** `engine.py` removes all whitespace and case-folds references. Distinct source references can therefore collapse to one normalized key. Existing duplicate handling generally routes collisions to review, but the normalization policy must eventually be source-specific and validated against actual provider formats.
2. **Currency validation:** Three-letter ASCII syntax is not full ISO 4217 membership validation. The prototype deliberately does not claim that it is.
3. **Timestamp semantics:** The engine requires timezone-aware ISO timestamps, but it does not model provider-specific event time, posting time and observation time separately. P-06 documents this future distinction.
4. **No event lifecycle:** Replay, out-of-order events, reversals, refund linkage and provider status precedence are not implemented.
5. **No partial settlement allocation:** The engine cannot calculate remaining balances or assign portions of a settlement line to a payment.
6. **No durable integrity controls:** No database constraints, audit history, idempotency store, concurrency control, tenant isolation, import boundary or access control exists.

The existing engine was not modified during P-09.

## 4. P-08 corrected implementation boundary

P-09 corrective changes remain inside the previously approved synthetic-only P-08 scope:
- list-aware duplicate observation validation;
- explicit result-state properties;
- ordered line-ID input requirement.

No payment linking, allocation, fee calculation, accounting, provider semantics, import, persistence, UI, API, authentication, network, cloud, real data or funds movement was introduced.

## 5. Test and verification status

- - GitHub Actions run **50398892476** executed commit `d0ec15a785fc531be7643e6b5c9b4bd9f1c56044` on `main`.
- Environment: Ubuntu 26.04 runner; CPython **3.12.16**.
- Exact command: `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`.
- Result: **78 tests passed, 0 failed** (43 reconciliation-engine tests and 35 settlement-model/validator tests).
- Workflow conclusion: **success**. All four workflow steps completed successfully.
- The workflow checks out the commit under test, so the result covers the committed P-09 patches and both test modules from the same repository snapshot.
- This is automated unit-test evidence only; it is not independent QA, provider validation, security audit or production assurance.

## 6. P-09 conclusion

The source review found one high-severity P-08 validator defect and two medium-severity determinism/API-clarity issues. Corrective patches and regression tests have been committed, and the combined current suite passed 78/78 in GitHub Actions. The code remains strictly synthetic-only.

## 7. Next gate

1. Treat P-09 verification closure as complete; preserve the passing CI workflow for future changes.
2. Next proposed milestone: P-10 settlement allocation rules and business scenarios, documentation only, with no implementation or scope expansion.
3. Do not proceed to payment allocation code, provider-specific semantics, import, persistence, UI, APIs or backend implementation without a new proposal and separate approval.

D-023 remains in force. Legal/privacy review remains deferred, not waived, and mandatory before real-data processing, provider integration, external pilot, regulated activity or public release. The 12-system/136-feature master scope remains unchanged.
