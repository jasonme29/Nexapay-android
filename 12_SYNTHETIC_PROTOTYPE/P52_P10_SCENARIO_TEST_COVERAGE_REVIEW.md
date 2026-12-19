# P-52 — P-10 Scenario-to-Test Coverage Review

**Document ID:** NXP-PROT-079 v0.1  
**Date:** 19 December 2026  
**Review type:** Internal requirements/test traceability review; documentation-only  
**Baseline:** P-49 merge commit `a27cef07d47667f2dee944e1e1a867ad80642ba3`.

## 1. Executive result

The implemented synthetic prototype covers the principal safety invariants, but two positive allocation topologies from P-10 lack dedicated end-to-end engine tests.

## 2. Findings

### P52-01 — MEDIUM — P-10 S-02 multi-batch partial allocation lacks end-to-end test

P-10 S-02 describes one obligation settled through two separately evidenced lines in two different batches. Existing partial-allocation tests exercise repeated allocations against the same batch/line, not the cross-batch topology.

**Risk:** A regression in namespace, batch/line identity, evidence binding or obligation-side cumulative totals across distinct batches could escape the current scenario suite.

**Expected test:** Build one synthetic obligation, two batches, two distinct payment lines, two unique evidence records and two explicit line ceilings. Accept two partial allocations against the same obligation across the two batches. Assert both entries remain in history, the obligation total is exact, and each line ceiling is independent and respected.

### P52-02 — LOW — P-10 S-01 multi-obligation/multi-line allocation topology lacks end-to-end test

Settlement validation preserves multiple lines in one batch, but the allocation engine has no dedicated test proving that two different obligations can be independently allocated to two distinct lines in the same batch without cross-linking.

**Expected test:** Build one batch with two lines, two distinct obligations, two unique evidence records and separate explicit eligibility declarations. Accept each allocation independently and assert exact obligation/line identities and balances.

## 3. Existing coverage and explicit exclusions

The current suite already covers over-allocation, both ceilings, currency mismatch, fee/refund line review, batch equation variance, duplicate observations, stale proposals, replay, corrections and historical evidence binding.

The following P-10 scenarios remain intentionally unsupported rather than silently inferred: fee distribution, refund linkage, reversal lifecycle, late/out-of-order event chronology, manual override and splitting one aggregate line across multiple payments without source-defined component amounts. These require additional source semantics and separate scope; P-52 does not authorize them.

## 4. Recommended next milestone — P-53

Add only the two missing end-to-end tests to `test_allocation.py`. No engine/model/validator behavior change is needed or authorized by these findings.

## 5. Boundary

P-52 is documentation-only. D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No provider semantics, real data, integrations, persistence, network, payment initiation, custody, settlement, funds movement, pilot or production.
