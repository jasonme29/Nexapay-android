# P-18 — Adversarial Review of the Merged P-17 Allocation Corrections

**Document ID:** NXP-PROT-028  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** INTERNAL SOURCE REVIEW COMPLETED — DOCUMENTATION ONLY  
**Baseline:** P-17 squash-merged to `main` as `606b847ac17eb9e17cd6ef241d273c5dfbad18f7`  
**Reviewed scope:** P-17 allocation models, allocation validator, allocation engine, settlement validator, tests, implementation report and test results.

## 1. Purpose and limits

This is a second-pass internal adversarial review of the P-17 implementation after merge. It checks whether the five P-16 corrections are present in the merged source, whether the documented trust boundary is accurate, and whether the changes appear to weaken prior P-13/P-15 safeguards.

This is not independent QA, a security audit, accounting opinion, legal opinion, provider validation or production-readiness certification. No real data or external systems were used. No executable code or tests were changed by this review.

## 2. Executive conclusion

The merged source contains the intended P-17 controls:

- Evidence assertions are immutable and bound to obligation, batch, line, namespace, currency and the existing obligation record version.
- Allocation decision reasons are constrained to the current finite `explicit_evidence` value.
- Accepted entries retain the obligation record version, and historical validation checks version consistency and relationship binding.
- The standalone settlement validator checks collection and element types before accessing model attributes.
- `active_allocations()` invokes snapshot validation and rejects snapshots with structural errors.
- The allocation engine continues to recompute proposals before acceptance, validate historical fingerprints and lineage, preserve append-only correction history, and calculate active totals without deleting superseded ancestors.

The review did not identify a regression in the P-15 multi-generation correction, historical idempotency-key uniqueness, or historical payload-fingerprint checks in the reviewed code paths.

**Conclusion:** P-17 is correctly merged as a bounded synthetic prototype improvement. Its evidence model remains a caller-assertion mechanism, not independent verification of source evidence. That limitation is intentional and must remain visible in every description of the prototype.

## 3. Findings and observations

### P18-01 — MEDIUM / SEMANTIC LIMITATION: evidence reference remains opaque to the engine

**Locations:** `allocation_models.py` (`EvidenceAssertion.evidence_reference`); `allocation_engine.py` (`_base_findings`); `allocation_validation.py` (historical assertion checks).

The engine verifies that the assertion's obligation, batch, line, namespace, currency and obligation version match the selected synthetic records. It does not resolve `evidence_reference` to a separately modelled evidence object, nor compare it to `PaymentObligation.explicit_reference` or `SettlementLine.transaction_reference`.

This is consistent with the P-17 report's explicit statement that the assertion is caller-supplied and that the engine does not verify whether the cited evidence exists, is authentic, truthful or authorized. However, the name “evidence assertion” can still be misunderstood as corroboration unless the interface and future documentation keep the limitation prominent.

**Disposition:** No P-17 code defect is asserted. Treat this as a retained design limitation. Before any future real-data use, define an evidence object or authorized human decision record, its provenance/authority, and exact binding rules. Until then, accepted outcomes mean only “synthetic allocation accepted based on a caller-supplied assertion.”

### P18-02 — LOW / MAINTENANCE: duplicate Iterable import in settlement validator

**Location:** `settlement_validation.py`.

The module imports `Iterable` from both `collections.abc` and `typing`. The second import shadows the first. The current runtime behavior and tested collection checks are not changed by this duplication, but the import is redundant and should be cleaned up during a separately approved maintenance change.

**Disposition:** Non-blocking cleanup; no correction is authorized by this review.

### P18-03 — LOW / CONTRACT CLARITY: controlled decision vocabulary currently has one value

**Location:** `allocation_models.py`, `AllocationDecisionReason`.

The allowlist is finite and currently permits only `explicit_evidence`, satisfying the P-17 scope. This is safe and conservative for the current prototype, but it does not yet represent multiple decision pathways or actor/authority distinctions.

**Disposition:** Not a defect. Do not expand the enum until a future approved proposal defines each reason's semantics and tests. Do not add free-form notes.

## 4. Regression and scope review

The reviewed source retains the key safeguards:

| Control | P-18 review result |
|---|---|
| Evidence assertion relationship binding | Present; caller-trust limitation remains |
| Obligation record-version provenance | Present in accepted history and fingerprinted request data |
| Historical assertion/version consistency | Present |
| Malformed standalone settlement input handling | Present |
| Active-history helper validation | Present; structural errors raise |
| Proposal recomputation before acceptance | Present |
| Historical idempotency-key uniqueness | Present |
| Historical payload-fingerprint verification | Present |
| Append-only correction lineage and multi-generation capacity | Preserved in reviewed paths |
| Dual allocation ceilings and integer minor-unit arithmetic | Preserved in reviewed paths |
| Synthetic-only scope | Unchanged |

No changes to the 12-system / 136-feature baseline are proposed or made.

## 5. Recommendation

P-18 review is complete. The next engineering milestone should be a **documentation-only P-19 contract clarification** that defines exactly what the synthetic evidence assertion means, distinguishes a caller assertion from verified evidence, documents the one-value decision-reason vocabulary, and records the remaining pre-real-data requirements. No new executable code is recommended until that contract is agreed.

D-023 remains controlling: offline/local/in-memory invented synthetic data only. No real data, imports, persistence, database, API, UI, authentication, multi-user service, network, cloud, provider integration, external evidence verification, fees, accounting, payment initiation, funds movement, external pilot or production is authorized.
