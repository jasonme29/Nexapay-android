# P-16 Adversarial Review of the Combined Synthetic Allocation Subsystem

**Document ID:** NXP-PROT-024  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** INTERNAL ADVERSARIAL SOURCE REVIEW COMPLETED — CORRECTIVE CODE NOT AUTHORIZED  
**Review authorization:** Founder instruction “Yeah go” following the P-16 review recommendation  
**Baseline:** P-15 merged to `main`; merge commit `14094657ae931db827ca97058d9450f2e74c905f`  
**Previous automated verification:** GitHub Actions run #40 (`50407601244`), 135 passed / 0 failed on executable/test head `ac854379d91ee4fbbf6dfd6d3da7b9c2e5820910`; subsequent changes through merge were documentation-only.

## 1. Purpose and limits

This review challenges the combined P-08 settlement representation and validation, P-11 allocation models and engine, and P-13/P-15 corrective validation and history controls. It looks for cross-module inconsistencies, unsafe assumptions, untested edge cases and gaps between the written proposal and the implementation.

This is an internal adversarial source review by the project assistant. It is **not** an independent third-party QA assessment, security audit, accounting opinion, provider validation, legal opinion or production-readiness certification. No live system or real data was accessed. No new executable test run was performed as part of the source review itself; the prior P-15 CI evidence is recorded above.

## 2. Files reviewed

- `settlement_models.py`
- `settlement_validation.py`
- `test_settlement.py`
- `allocation_models.py`
- `allocation_validation.py`
- `allocation_engine.py`
- `test_allocation.py`
- P-08 implementation proposal and test evidence
- P-11 implementation proposal and test evidence
- P-12 and P-14 adversarial review records
- P-13 corrective implementation report
- P-15 corrective implementation report and test results
- `.github/workflows/synthetic-prototype-tests.yml`

The review considered the complete combined suite baseline of 135 tests. Passing tests demonstrate the cases actually exercised; they do not prove that every caller, malformed input, evidence state or future integration is safe.

## 3. Executive conclusion

The P-13 and P-15 corrections address the previously documented proposal-provenance, correction-lineage, active-capacity and historical-idempotency weaknesses. The current engine also preserves the core safeguards visible in the reviewed paths:

- integer minor-unit arithmetic; booleans and floats rejected for amounts;
- separate explicit obligation and settlement-line ceilings;
- no automatic allocation based on amount/time similarity;
- separate proposal and acceptance operations;
- stale-snapshot checks and proposal recomputation at acceptance;
- immutable append-only allocation history and validated correction lineage;
- duplicate historical idempotency-key and payload-fingerprint checks;
- review findings block acceptance;
- P-08 source observations are retained rather than silently merged.

However, the review identified important gaps in the meaning and provenance of the evidence used to authorize an allocation, plus several API-contract and auditability weaknesses. These do not authorize changes to the synthetic prototype and do not make it suitable for real financial use.

**Recommendation:** retain the current implementation as a bounded synthetic engineering experiment. Do not treat an accepted allocation as independently verified payment evidence, and do not reuse this component in a real-data or production workflow until the findings below are resolved under separate approval and specialist review.

## 4. Findings

### P16-01 — HIGH / PRE-REAL-DATA BLOCKER: relationship evidence is only a non-empty caller-supplied string

**Locations:** `allocation_models.py` (`AllocationRequest.evidence_reference`); `allocation_engine.py` (`_base_findings`).

The engine checks that `evidence_reference` is a string and that it is not blank. It does not resolve the reference to an evidence object, validate who supplied or approved it, or establish that it supports the exact obligation-to-line relationship. The `PaymentObligation.explicit_reference` and `SettlementLine.transaction_reference` values are retained by the models but are not checked by the allocation engine.

Consequently, any non-empty token can satisfy the current evidence-presence check for any otherwise eligible obligation/line pair. The implementation's actual trust boundary is therefore: **the caller asserts that the relationship is evidenced**. The engine does not independently verify that assertion.

This is narrower than saying the engine infers a match: it does not infer one. But it also does not validate the evidence's truth, provenance or authority. That distinction must be explicit because the P-11 proposal describes explicit evidence as identifying the relationship.

**Required future resolution:**
- Decide whether an allocation is based on an authorized human assertion or machine-verifiable evidence.
- If human assertion is intended, define the decision actor/authority and a controlled decision reference; the current prototype has no identity or authorization layer.
- If machine-verifiable evidence is intended, define an immutable evidence object and exact binding rules for obligation, settlement line, source namespace, currency and relevant record versions.
- Add negative tests where a valid-looking evidence token is reused for the wrong obligation, line, namespace or version.
- Until resolved, describe accepted results as accepted synthetic decisions based on caller-supplied assertions, not verified payment relationships.

**Impact:** A future caller could create a false allocation while all current arithmetic and lineage checks pass. This is a blocker before any real-data use or external pilot; it is not an assertion that the offline synthetic prototype has processed real transactions.

### P16-02 — MEDIUM: decision reason is free-form despite the controlled-reason contract

**Locations:** `allocation_models.py` (`AllocationRequest.decision_reason`, `AllocationEntry.decision_reason`).

The P-11 proposal specifies a controlled reason code and expressly says it should not be free-form sensitive data. The current models accept any non-empty string. This permits arbitrary notes or sensitive content to be stored in an allocation history entry if the component is later reused with real data.

**Required future resolution:** define a small allowlist/enum of non-sensitive reason codes, reject unknown values, and test the allowed and rejected values. Do not add free-text notes to this model.

### P16-03 — MEDIUM: obligation record version is not retained with the allocation decision

**Locations:** `allocation_models.py` (`PaymentObligation.record_version`, `AllocationEntry`); `allocation_validation.py`; `allocation_engine.py`.

`PaymentObligation.record_version` is validated and participates in the proposal snapshot fingerprint, so a changed snapshot makes an outstanding proposal stale. However, the accepted `AllocationEntry` does not store the obligation record version used when the decision was accepted. The historical allocation therefore cannot independently identify which version of the obligation it relied on. The current history records the obligation ID and amount but not the source-record version.

**Required future resolution:** define version semantics for obligation and eligibility evidence, include the relevant version identifiers in the accepted decision provenance and canonical payload, and validate them against the referenced snapshot. Add tests for a source-record version change before proposal, between proposal and acceptance, and after a historical decision.

### P16-04 — MEDIUM: standalone P-08 validator can raise on malformed collections or elements

**Location:** `settlement_validation.py`, `validate_settlements()`.

The public validator immediately materializes its arguments and then reads attributes such as `batch_id` and `line_id`. It does not check that the supplied collections are iterable or that every item is a `SettlementBatch`, `SettlementLine` or `DeclaredBatchEquation`. Inputs such as `None` for a collection or an arbitrary object inside a collection can raise a runtime exception rather than returning a controlled validation result.

The allocation path reduces this exposure because `validate_snapshot()` type-checks its collections before calling `validate_settlements()`. The standalone P-08 API does not provide the same fail-closed contract.

**Required future resolution:** define and enforce runtime collection/element type contracts, return deterministic structural findings or raise a documented input exception before any attribute access, and add tests for null collections, non-iterables, wrong item types and malformed equation entries.

### P16-05 — LOW: active-allocation helper assumes prior snapshot validation

**Location:** `allocation_validation.py`, `active_allocations()`.

The helper computes active entries from supersession references but does not validate the snapshot itself. The current proposal/acceptance engine validates before using it, which is the safe internal path. A direct caller of the helper, however, can receive a plausible active set from a snapshot containing duplicate successors, malformed history or other structural errors.

**Required future resolution:** make the helper explicitly private/internal and document the precondition, or have it reject structurally invalid snapshots. Add a direct-call test proving invalid lineage cannot be presented as a trusted active set.

## 5. Additional observations — not separate findings

1. **P-15 correction capacity:** the current implementation excludes only the active correction target from active totals while retaining the complete history. This addresses the P-14 multi-generation ancestor-resurrection defect.
2. **Historical replay:** P-15 verifies historical key uniqueness and recomputes each historical payload fingerprint before replay classification. The documented behavior that a replay may return a superseded historical entry is consistent with the tests; callers must not interpret that entry as currently active.
3. **Proposal acceptance:** P-13 recomputes proposal data and compares request, fingerprints, findings and balance metadata before accepting. This materially reduces caller-supplied proposal tampering risk.
4. **Lineage:** unique increasing decision sequences, earlier-target constraints, single-successor checks and identity-preserving corrections are enforced in snapshot validation.
5. **P-08 currency syntax:** the three-letter ASCII check is syntax validation only, not ISO 4217 validation. This is already a documented limitation and must not be described as currency-code certification.
6. **Provider semantics:** batch/line identities, status meaning, fee treatment, settlement finality, reversals and partial-settlement behavior remain synthetic abstractions. No provider behavior has been validated.
7. **No concurrency guarantee:** in-memory snapshot fingerprints protect stale proposals in the current single-process model. They do not provide distributed idempotency, locking or concurrency safety for a future multi-user service.

## 6. Review outcome by area

| Area | Review outcome | Remaining condition |
|---|---|---|
| P-08 batch/line structure | Core invariants present | Harden standalone validator input contract |
| P-11 dual ceilings and integer arithmetic | Core invariants present | No provider/accounting interpretation |
| Relationship evidence | **Not independently verified** | Resolve P16-01 |
| Proposal authenticity and stale checks | P-13 controls present | Keep acceptance recomputation mandatory |
| Correction lineage and active totals | P-13/P-15 controls present | Preserve regression tests |
| Historical idempotency/provenance | P-15 controls present | Keep snapshot validation mandatory |
| Decision reason | **Contract mismatch** | Resolve P16-02 |
| Source-record version provenance | **Incomplete** | Resolve P16-03 |
| Standalone settlement validator | **Input hardening needed** | Resolve P16-04 |
| Active-allocation helper | Safe only after validation | Resolve P16-05 or formalize private precondition |

## 7. Recommended next milestone

Prepare a narrow **P-17 proposal** covering the five findings above. The proposal should separate:
- evidence-authority and relationship semantics (P16-01);
- controlled reason codes (P16-02);
- source-version provenance (P16-03);
- fail-closed standalone settlement validation (P16-04);
- safe active-allocation helper contract (P16-05).

The P-17 proposal must identify exact files, data contracts, compatibility impact, tests and exclusions. No code changes are authorized by this P-16 review. Any P-17 implementation requires a separate explicit founder approval.

## 8. Authorization and operating boundary

P-16 is a review/documentation milestone only. No executable files, tests, workflow or product behavior were changed.

D-023 remains controlling: local/offline, in-memory, invented synthetic data only. No real financial data, imports, persistence, database, API, UI, authentication, multi-user service, network, cloud, provider integration, fee calculation, accounting, payment initiation, funds movement, external pilot or production is authorized.

The complete 12-system / 136-feature master blueprint remains unchanged. Legal/privacy review, independent security/backend/database review, accounting review, provider validation and operational readiness remain open gates before their relevant future capabilities.
