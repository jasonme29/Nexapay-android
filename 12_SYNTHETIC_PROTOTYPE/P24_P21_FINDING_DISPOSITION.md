# P-24 — P-21 Low-Priority Finding Disposition

**Document ID:** NXP-PROT-039 v0.1  
**Date:** 19 December 2026  
**Review baseline:** P-23 merge commit `17bf695848bbfe7d285296c2b6bff133ae47bf64`  
**Status:** DOCUMENTATION-ONLY REVIEW COMPLETED

## 1. Purpose

Close the two low-priority observations recorded in P-21 after inspecting the current `main` source following P-23. This review does not change runtime behavior.

## 2. P21-03 — Synthetic evidence kind is descriptive but unconstrained

**Disposition: RETAIN AS DESCRIPTIVE, NON-AUTHORITATIVE METADATA; NO CODE CHANGE.**

Inspection of `allocation_models.py`, `allocation_validation.py`, `allocation_engine.py` and `test_allocation.py` confirms:

- `SyntheticEvidenceRecord.evidence_kind` is required to be a non-empty string at model construction and is checked as a non-empty text field by snapshot runtime-shape validation.
- The allocation engine does not branch on `evidence_kind`; the value does not select trust, matching, amount, acceptance, or allocation behavior.
- The existing test that varies `evidence_kind` verifies snapshot fingerprint sensitivity, which is appropriate because the field is part of the caller-supplied synthetic record state.
- There is no current need to invent a finite vocabulary or impose unsupported semantic meaning.

**Control:** Keep this field explicitly descriptive and non-authoritative. Before any future code branches on evidence kind, require a separate proposal defining a finite vocabulary, semantics, compatibility behavior and adversarial tests. Such a proposal must not imply external authenticity or authority.

## 3. P21-04 — Duplicate Iterable import

**Disposition: RESOLVED INCIDENTALLY IN P-23; NO FURTHER CODE CHANGE.**

Inspection of the merged `settlement_validation.py` import block confirms the redundant `Iterable` imports are absent. P-23 removed the obsolete imports while replacing the unbounded iterable interface with exact built-in tuple/list inputs. No additional cleanup is necessary.

## 4. Overall P-21 disposition

| Finding | Original priority | Disposition | Closure basis |
|---|---|---|---|
| P21-01 | Medium | Addressed in P-22 | Runtime field-contract preflight and fail-closed tests |
| P21-02 | Medium | Addressed in P-23 | Exact tuple/list contract and pre-traversal 10,000-element bounds |
| P21-03 | Low | No code change; retained as non-authoritative descriptive metadata | Source inspection confirms no decision logic uses the field |
| P21-04 | Low | Resolved in P-23 | Redundant imports absent from merged validator |

## 5. Scope and limitations

This is an internal source review and documentation disposition, not independent QA, security assurance, legal/accounting approval or production readiness. No executable files, tests, workflows, dependencies or product behavior are changed by P-24.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, imports, persistence, database, API, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, custody, settlement, funds movement, pilot or production is authorized. Preserve all 12 product systems and 136 feature IDs.

## 6. Next

P-21 findings are dispositioned. Continue with a new bounded adversarial review of the merged synthetic prototype, prioritizing cross-component invariants and test gaps. Any executable correction must have a separately documented scope and authorization where it changes an interface or behavior contract.
