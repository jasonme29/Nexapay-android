# P-35 — Hostile Request-Class Dispatch Implementation Report

**Document ID:** NXP-PROT-058 v0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED; EXACT PR-HEAD CI PASSED; FINAL DOCUMENTATION-REFRESH CI PENDING  
**Source:** P-34 / NXP-PROT-057 v0.1; P33-01 / NXP-PROT-056 v0.1.

## Implementation
- Removed `isinstance(proposal.request, AllocationRequest)` from the untrusted request-field path.
- Retrieves the request value from the already exact AllocationProposal using `object.__getattribute__`.
- Uses exact `type(request_value) is AllocationRequest` for the normal path.
- Uses safe runtime class dispatch to preserve `ALLOC-047` for AllocationRequest subclasses.
- Preserves proposal-level `ALLOC-035` for unrelated non-request values, without consulting their `__class__` property.
- Retains P-28 request/assertion preflight and P-30/P-32 proposal guards.

## Adversarial tests
- Added an unrelated request object with a hostile `__class__` property that raises and counts access; acceptance rejects it without invoking the property.
- Added a plain unrelated object regression preserving `ALLOC-035`.
- Retained request-subclass `ALLOC-047`, hostile request-subclass, P-32 metadata, valid, stale and forged proposal tests.

## Scope
Only `allocation_engine.py` and `test_allocation.py` are executable changes. No model, validation, dependency, workflow, API, UI, persistence, network or other product-system files changed.

## Verification
GitHub Actions run #168 (`50493018231`) passed the complete suite on exact PR head `7802eaf2bf01fb8f7743f37465ac57d2e1842354`: **195 tests, 0 failures, 0 errors**, Ubuntu / CPython 3.12.16. The second-pass diff review confirms exactly seven changed files: the two authorized executable files and five directly related documentation/project-control files. No other executable paths changed. A documentation-only verification-record refresh will receive a final exact-head CI run.

## Boundary
D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 systems and 136 feature IDs. No real data, external integrations, payment initiation, custody, settlement, funds movement, pilot or production.
