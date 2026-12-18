# P-17 — Corrective Implementation Report

**Artifact:** NXP-PROT-026  
**Date:** 19 December 2026  
**Status:** IMPLEMENTATION COMPLETED; FULL CI PASSED; MERGE APPROVAL PENDING  
**Approval:** D-031 — founder approved NXP-PROT-025 v0.1  
**Implementation PR:** #12

## 1. Outcome

The five P-16 findings were addressed within the approved synthetic-only boundary.

| Finding | Implementation | Result |
|---|---|---|
| P16-01 | Immutable `EvidenceAssertion` binds obligation ID, batch ID, line ID, namespace, currency, obligation record version, reference and a single supported synthetic assertion basis. Engine rejects mismatched bindings. | Addressed within caller-assertion limitation |
| P16-02 | `AllocationDecisionReason` allowlist currently permits only `explicit_evidence`; request and entry reject free text/unknown values. | Addressed |
| P16-03 | Accepted `AllocationEntry` stores `obligation_record_version`; version is also embedded in the evidence assertion included in canonical request payload fingerprints. Historical validation checks equality, relationship binding and impossible future versions. | Addressed |
| P16-04 | Standalone settlement validator checks collection types and each element before attribute access; malformed inputs yield deterministic `invalid_input_collection` / `invalid_input_element` error findings. | Addressed |
| P16-05 | `active_allocations()` validates the snapshot and raises a deliberate `ValueError` rather than returning results from structurally invalid history. | Addressed |

## 2. Trust boundary — important limitation

The evidence assertion is still supplied by the caller. The engine verifies that the assertion is internally bound to the exact synthetic obligation/line snapshot and the obligation version. It does **not** verify that the cited evidence exists, is authentic, is truthful, or was supplied by an authorized person.

The current `SettlementLine` model has no source record-version field. P-17 therefore did not invent one; line identity, parent batch, namespace and currency are bound, while only the existing obligation record version is version-bound. External evidence verification, identity, signatures, provider access and human authorization remain out of scope.

## 3. Files changed

- `12_SYNTHETIC_PROTOTYPE/allocation_models.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
- `12_SYNTHETIC_PROTOTYPE/settlement_validation.py`
- `12_SYNTHETIC_PROTOTYPE/test_allocation.py`
- `12_SYNTHETIC_PROTOTYPE/test_settlement.py`
- `00_PROJECT_CONTROL/DECISION_LOG.md`

No master blueprint, feature register, unrelated product system, settlement model or original P-01 engine file was changed.

## 4. Verification

- **Final PR head:** `4b27183f9fa88b078a38bdeb6cf3561b3f6418f7`
- **GitHub Actions run:** #52, ID `50411836804`
- **Workflow:** Synthetic prototype tests
- **Job:** `unittest`
- **Runner:** Ubuntu 26.04.1
- **Python:** CPython 3.12.16
- **Command:** `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`
- **Result:** 148 tests passed; 0 failed.
- **CI test merge commit:** `49a439d56d7c7435c12f7fe86bc37b991119535b` (PR head merged into base for pull-request validation).

An earlier intermediate CI run #51 exposed a test-fixture placement error. That error was corrected, and the final exact PR head was tested successfully in run #52. The intermediate failure is not represented as a passing run.

## 5. Regression protection

The full suite includes existing P-15 tests for multi-generation correction capacity, historical idempotency-key uniqueness and payload-fingerprint verification. These passed in the final 148-test run. New tests cover evidence binding dimensions, unsupported assertion basis, controlled reason codes, accepted obligation version provenance, historical version integrity, malformed settlement collections/elements and direct active-history helper calls.

## 6. Remaining limitations

- This is internal code/test evidence, not independent QA, security audit, accounting opinion, legal opinion or production certification.
- The caller-provided assertion cannot prove external evidence authenticity or authority.
- No source version exists on `SettlementLine`; no such version is asserted.
- The controlled reason-code vocabulary is intentionally minimal.
- No real-data use, persistence, imports, APIs, UI, service, authentication, network, cloud, provider integration, payment initiation, funds movement, pilot or production is authorized.
- Qualified Ethiopian legal/privacy review and the other relevant specialist reviews remain mandatory before their respective gates.

## 7. Closure state

P-17 implementation and full CI verification are complete on PR #12. A focused second-pass review found the changed-file set limited to the approved six prototype files and the decision log; no review threads were present. **The PR has not been merged. A separate founder approval is required before merge.**
