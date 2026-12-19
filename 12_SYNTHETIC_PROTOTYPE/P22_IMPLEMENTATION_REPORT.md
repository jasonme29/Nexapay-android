# P-22 — Malformed Allocation Snapshot Field Hardening

**Document ID:** NXP-PROT-035  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED AND VERIFIED ON PR #18  
**Proposal:** NXP-PROT-034 v0.1  
**Baseline:** P-20 merge commit `d9047a2b034fad98de42d98597aca9d1ec19121c`

## Objective

Close P21-01 by ensuring malformed or internally corrupted expected-class snapshot objects are rejected through deterministic structural findings before any unsafe hashing, sorting, lookup construction, counter use or historical request reconstruction.

## Implementation

- Added runtime field-contract preflight checks for obligations, settlement batches, settlement lines, line eligibilities, synthetic evidence records and historical allocation entries.
- Validated identity and lookup strings, currency shape, integer minor-unit amounts, versions and decision sequences, optional references, batch line-ID collections, finite decision reason, and nested evidence assertion fields.
- Reject malformed expected-class records with stable structural finding code `ALLOC-045`; existing finding codes remain unchanged.
- Excluded malformed records from downstream processing after recording the structural error. This prevents unhashable identities and malformed historical fields from reaching `Counter`, dictionaries, sorting or `asdict` request fingerprint reconstruction.
- Existing proposal behavior returns `INVALID_SNAPSHOT` for invalid snapshots. Acceptance rejects the malformed snapshot and returns the exact original snapshot object without mutation.
- No broad exception handler was added; unexpected programming defects remain visible.

## Adversarial coverage

Added tests corrupting obligation, batch, line, eligibility and evidence-record fields, plus historical allocation identity and nested evidence assertion fields. Tests verify controlled findings, deterministic repeated validation, invalid-proposal marker, fail-closed acceptance and preservation of original snapshot state.

## Scope review

Only the two executable files authorized by NXP-PROT-034 v0.1 changed:
- `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
- `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

No changes were made to settlement iterable semantics (P21-02), models, engine behavior, APIs, persistence, workflows, integrations or other product systems.

## Verification

- PR: #18
- Tested head: `79e52c2ea3d98fe57094e0ed572312be92e6eca6`
- GitHub Actions run: #80 / `50466635927`
- Environment: Ubuntu GitHub-hosted runner; CPython 3.12.16
- Command: `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`
- Result: **164 passed, 0 failed**

An earlier run #78 failed because the first implementation commit omitted the helper definition/import placement. That defect was corrected; run #80 passed on the later exact head. The failure is recorded, not counted as passing verification.

## Limitations

This is automated unit-test evidence and internal source/diff review only. It is not independent QA, penetration testing, security certification, accounting approval, legal clearance, external evidence verification or production readiness.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, imports, persistence, database, API, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, custody, settlement, funds movement, pilot or production is authorized. Preserve all 12 NEXAPAY systems and 136 feature IDs.
