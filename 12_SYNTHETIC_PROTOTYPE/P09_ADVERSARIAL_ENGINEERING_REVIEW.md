# P-09 — Adversarial Engineering Review and Corrective Actions

**Document ID:** NXP-PROT-013  
**Date:** 19 December 2026  
**Status:** REVIEW COMPLETED; CORRECTIVE PATCHES COMMITTED; POST-PATCH TEST EXECUTION PENDING  
**Review type:** Assistant-performed source inspection and adversarial reasoning; not independent third-party QA.

## 1. Scope and evidence examined

Reviewed the current `main` versions of:
- `engine.py` and `test_engine.py` (P-01 through P-05 reconciliation baseline);
- `settlement_models.py`, `settlement_validation.py`, and `test_settlement.py` (P-08);
- P-06 settlement/event model, P-07 adversarial test specification and P-08 implementation/test documentation;
- project status and risk register.

The review used source inspection and adversarial scenario reasoning. No test runner, CI workflow, provider sandbox, production data or external security-testing environment was available in this review. Therefore this document does not claim a post-patch test pass.

## 2. Findings and corrective actions

### P09-01 — Duplicate line observations could crash batch-list validation
- **Severity:** HIGH (correctness defect in P-08).
- **Evidence:** The validator built `line_lookup` as a mapping from line ID to a list of observations, but later treated the returned list as one `SettlementLine` and accessed `line.batch_id`. A batch listing a line ID could therefore raise `AttributeError` instead of returning validation findings.
- **Impact:** Duplicate line observations, and some listed-line relationship checks, could crash validation.
- **Correction:** Updated listed-line validation to inspect all observations for the listed ID, preserving them and reporting parent mismatch deterministically.
- **Regression tests added:** duplicate internal line observations remain preserved and reported; listed line with wrong parent is reported without crashing.
- **Verification:** Patch and tests committed; post-patch execution pending.

### P09-02 — “is_valid” did not distinguish review-required records
- **Severity:** MEDIUM (API clarity / downstream misuse risk).
- **Evidence:** `is_valid` returned true whenever no severity=`error` finding existed, even if unresolved severity=`review` findings existed.
- **Impact:** A caller could interpret a structurally non-failing result as fully cleared despite a currency conflict or duplicate source observation.
- **Correction:** Added explicit `has_errors` and `requires_review` properties. `is_valid` is retained and documented as “no structural errors”; callers must also check `requires_review` before treating a result as cleared.
- **Regression test added:** a currency conflict is structurally error-free but explicitly requires review.
- **Verification:** Patch and test committed; post-patch execution pending.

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

- Historical P-05 exact-source verification: 42 passed, 0 failed on the source snapshot fetched on 19 December 2026.
- Historical P-08 focused local harness: 31 passed, 0 failed before the P-09 corrective patches.
- P-09 added four regression/contract tests, taking the P-08 focused test file from 31 to 35 test methods.
- **Post-P-09 test execution has not yet been performed.** Do not treat the historical 31/31 result as verification of the current patched source.
- No combined 77-test repository run, GitHub Actions run, independent QA, security audit or production assurance is claimed.

Python's standard-library `unittest` supports test discovery via `python -m unittest discover`; the repository's actual package layout and import paths must be checked before choosing the final invocation.

## 6. P-09 conclusion

The source review found one high-severity P-08 validator defect and two medium-severity determinism/API-clarity issues. Corrective patches and regression tests have been committed. The code should remain in synthetic-only status until the current exact `main` snapshot is executed as a combined test suite and the outcomes are recorded.

## 7. Next gate

1. Fetch the exact current `main` snapshot for all prototype source and test files.
2. Execute the 42 engine tests and 35 P-08 tests together from that same snapshot.
3. Fix any failures within the already authorized synthetic-only boundary and rerun.
4. Record exact commit, command, Python version, test count and results.
5. Do not proceed to payment allocation, provider-specific semantics, import, persistence, UI, APIs or backend implementation without a new proposal and separate approval.

D-023 remains in force. Legal/privacy review remains deferred, not waived, and mandatory before real-data processing, provider integration, external pilot, regulated activity or public release. The 12-system/136-feature master scope remains unchanged.
