# P-43 — Settlement Element Runtime Hardening Report

**Document ID:** NXP-PROT-068 v0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED; INITIAL EXACT-HEAD CI PASSED; FINAL DOCUMENTATION-REFRESH CI PENDING  
**Source:** P-42 / NXP-PROT-067 v0.1; P41-01 / NXP-PROT-066 v0.1.

## Implementation
- Added exact runtime type and field preflight for SettlementBatch, SettlementLine and DeclaredBatchEquation before any downstream operations.
- Rejected unrelated values and model subclasses with existing `invalid_input_element` without invoking instance `__class__` or attribute behavior.
- Validated exact built-in non-empty strings, currency text, optional references, exact tuples for batch line IDs, exact non-negative integer amounts/components excluding bool, and exact equation signs in {-1, 1}.
- Preserved P-23 exact outer tuple/list contract and 10,000-element pre-traversal cap.
- Valid exact records continue through existing duplicate, relationship, explicit-equation, deterministic finding and sorting logic.

## Adversarial tests
- Hostile unrelated element with raising `__class__` property across all three input collections.
- Hostile subclasses of all three model classes overriding `__getattribute__`.
- Corrupted exact batch/line/equation records with invalid identifiers, currency, inner line IDs, amounts, references and signs.
- Hostile string methods and inner tuple subclass iteration.
- Existing P-23 bounds, duplicate preservation and valid settlement scenarios retained.

## Scope
Only `settlement_validation.py` and `test_settlement.py` are executable changes. No settlement models, allocation files, dependencies, workflows, APIs, UI, persistence, network or other product-system files changed.

## Verification
GitHub Actions run #188 (`50494747438`) passed on exact code PR head `965c4dd0a3852a1f3f6a493c8dead4e00e2372e0`: **212 tests, 0 failures, 0 errors**, Ubuntu / CPython 3.12.16. All six new P-43 adversarial tests passed. Second-pass diff review confirms exactly seven changed files: two authorized executable files and five directly related documentation/project-control files. No other executable paths changed. A final documentation-only refresh will receive exact-head CI before merge.

## Boundary
D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs. No real data, provider integrations, payment initiation, custody, settlement, funds movement, pilot or production.
