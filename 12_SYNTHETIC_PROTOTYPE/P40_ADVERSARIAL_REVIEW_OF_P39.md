# P-40 — Adversarial Review of Merged P-39 Snapshot Runtime Hardening

**Document ID:** NXP-PROT-065 v0.1  
**Date:** 19 December 2026  
**Baseline:** P-39 squash merge commit `0999fca2527af9622a1c27e9a878b9b70339fbdb`  
**Review type:** Internal source/diff review; documentation only  
**Files examined:** `allocation_validation.py`, `allocation_engine.py`, `allocation_models.py`, `settlement_models.py`, `test_allocation.py`, P-37 through P-39 artifacts.

## 1. Executive result

P-39 closes both P-37 findings in the approved scope. Snapshot validation now establishes exact snapshot, record and nested evidence types before field access; stored collections and text fields are exact built-in types; and proposal generation uses safe request-type dispatch. The invalid-proposal acceptance fallback also no longer uses `isinstance` on an untrusted snapshot.

## 2. Review results

- Exact AllocationSnapshot is required before reading snapshot fields; subclasses return ALLOC-030.
- Stored snapshot collections and SettlementBatch.line_ids require exact tuples; tuple subclasses are rejected before iteration.
- All six snapshot record categories require their exact model class; malformed subclasses are classified with ALLOC-045 without attribute reads.
- AllocationEntry evidence assertions require exact EvidenceAssertion.
- Snapshot text/currency, line type and assertion basis require exact built-in strings; hostile string subclasses are rejected before their methods or comparisons execute.
- AllocationEntry decision reason accepts exact built-in string or exact AllocationDecisionReason enum member; existing enum compatibility is preserved.
- Malformed unrelated records retain ALLOC-020 behavior; expected-model malformed records retain ALLOC-045; malformed snapshot containers retain ALLOC-030.
- propose_allocation now rejects unrelated request objects with the existing TypeError without consulting __class__; request subclasses retain ALLOC-047 without attribute access.
- accept_allocation's invalid-proposal path uses exact snapshot type dispatch.
- Existing P-28/P-30/P-32/P-35 behavior and settlement bounds remain covered.

## 3. Adversarial tests and CI

All 11 new P-39 adversarial tests passed. Exact PR-head run #180 and post-merge run #181 each passed the full suite: **206 tests, 0 failures, 0 errors**, Ubuntu / CPython 3.12.16.

## 4. Findings

**No new finding identified in the P-39 implementation or its directly affected validation paths.** P37-01 and P37-02 are considered closed within the documented synthetic runtime boundary. This is not independent security certification or proof against all possible Python runtime manipulation.

## 5. Scope

P-40 is documentation-only. P-39 changed only `allocation_validation.py`, `allocation_engine.py` and `test_allocation.py` as executable files, plus directly related reports/project-control records. No model, settlement validator, dependency, workflow, API, UI, persistence, network or other product-system changes were included.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs. No real financial data, external integrations, authentication, APIs, database, persistence, network, cloud, payment initiation, custody, settlement, funds movement, pilot or production.
