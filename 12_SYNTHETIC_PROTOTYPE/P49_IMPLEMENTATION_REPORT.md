# P-49 — Model Constructor Runtime Hardening Implementation Report

**Document ID:** NXP-PROT-075 v0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED; INITIAL EXACT-HEAD CI PASSED; FINAL DOCUMENTATION-REFRESH CI PENDING  
**Source:** P-48 / NXP-PROT-074 v0.1; P47-01/P47-02/P47-03 / NXP-PROT-073 v0.1.

## Implementation
- Settlement model text helpers require exact built-in strings before calling built-in string operations.
- Currency normalization still uppercases valid exact built-in strings.
- Minor-unit and equation-sign fields require exact built-in integers; bool and integer subclasses are rejected before comparisons.
- SettlementBatch line IDs accept exact built-in tuple/list only and normalize to tuple.
- SettlementLine line type is exact built-in text before allowlist membership.
- AllocationSnapshot accepts exact built-in tuple/list collections only and normalizes exact lists to tuples.
- AllocationRequest and AllocationEntry require exact EvidenceAssertion instances.
- EvidenceAssertion assertion_basis requires exact built-in text before comparison.
- Decision reason accepts exact built-in string or exact AllocationDecisionReason enum without hashing or comparing untrusted objects.

## Adversarial tests
Added coverage for hostile string and integer subclasses, hostile list/tuple iteration, hostile nested EvidenceAssertion class spoofing, hostile decision-reason hash/equality, hostile assertion basis and line type. Compatibility tests preserve list normalization, lowercase currency normalization and enum/string decision reasons.

## Scope
Executable changes are limited to settlement_models.py, allocation_models.py, test_settlement.py and test_allocation.py. No validators, engines, dependencies, workflows, APIs, UI, persistence, network or other product-system files changed.

## Verification
GitHub Actions run #200 (`50496983798`) passed on exact code/test head `ca1bb486b935948ec276dbe39f9f4303a22d77fe`: **224 tests, 0 failures, 0 errors**, Ubuntu / CPython 3.12.16. The second-pass compare confirms exactly nine changed files: the four authorized executable files and five directly related documentation/project-control files. No validators, engines, dependencies, workflows or other executable paths changed. A documentation-only verification-record refresh remains to be checked on its final exact PR head.

## Boundary
D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs. No real data, external integrations, payment initiation, custody, settlement, funds movement, pilot or production.
