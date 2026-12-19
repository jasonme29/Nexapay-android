# P-39 — Exact Snapshot and Proposal-Entrypoint Runtime Hardening Report

**Document ID:** NXP-PROT-063 v0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED; INITIAL EXACT-HEAD CI PASSED; FINAL DOCUMENTATION-REFRESH CI PENDING  
**Source:** P-38 / NXP-PROT-062 v0.1; P37-01 and P37-02 / NXP-PROT-061 v0.1.

## Implementation
- Snapshot validation now requires exact AllocationSnapshot, exact expected record classes and exact nested EvidenceAssertion.
- Stored snapshot collections and SettlementBatch.line_ids require exact built-in tuples.
- Snapshot text/currency fields, SettlementLine.line_type and EvidenceAssertion.assertion_basis require exact built-in strings.
- AllocationEntry decision_reason preserves exact built-in string and exact AllocationDecisionReason enum compatibility.
- Existing ALLOC-030, ALLOC-020 and ALLOC-045 dispositions remain; invalid expected-model subclasses are distinguished using their actual runtime class without consulting instance __class__.
- propose_allocation no longer uses isinstance on an untrusted request value: unrelated values retain TypeError, request subclasses retain ALLOC-047.
- accept_allocation invalid-proposal snapshot fallback uses exact type dispatch.

## Adversarial tests
- Hostile AllocationSnapshot subclass and all six hostile record subclasses.
- Nested EvidenceAssertion subclass, hostile tuple iteration in snapshot collections and line IDs.
- Hostile string methods in identifiers, currency, line type, assertion basis and decision reason.
- Exact AllocationDecisionReason enum compatibility.
- Hostile request __class__ in propose_allocation; request-subclass ALLOC-047; hostile snapshot in invalid-proposal acceptance fallback.

## Scope
Executable changes are limited to allocation_validation.py, allocation_engine.py and test_allocation.py. No models, settlement validator, dependencies, workflows, APIs, UI, persistence, network or other product-system files changed.

## Verification
GitHub Actions run #178 (`50494070147`) passed on exact code PR head `6ce07e9a71a4cf56980cd3053d5a35cc5dafdc21`: **206 tests, 0 failures, 0 errors**, Ubuntu / CPython 3.12.16. All 11 new P-39 adversarial tests passed. Second-pass diff review confirms exactly eight changed files: three authorized executable files and five directly related documentation/project-control files. No other executable paths changed. A final documentation-only refresh will receive exact-head CI before merge.

## Boundary
D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs. No real data, external integrations, payment initiation, custody, settlement, funds movement, pilot or production.
