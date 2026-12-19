# P-32 — Allocation Proposal Metadata Runtime Contract Proposal

**Document ID:** NXP-PROT-053 v0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED, VERIFIED AND MERGED — FOLLOW-UP REVIEW FINDING RECORDED  
**Source:** P31-01, NXP-PROT-052 v0.1  
**Baseline:** P-30 merge commit `d4477ead3c97f8adcd828d2c0d2dcc0290d3e341`

## 1. Objective

Close P31-01 by validating every field of an exact `AllocationProposal` before any field value can participate in comparison, equality, serialization, hashing, formatting or business logic. Malformed proposal metadata must produce a deterministic controlled rejection rather than an uncaught exception.

This is a narrow runtime-integrity correction. It does not change allocation policy or the meaning of a valid proposal.

## 2. Authorized implementation scope requested

**Executable files (only):**
1. `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
2. `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

**Related documentation:** implementation report, test results, this proposal, decision log and project status only.

No changes to models, validation rules, dependencies, workflows, APIs, UI, persistence, network or other product systems.

## 3. Required runtime contract

Before any proposal metadata comparison or other behavior-sensitive operation, acceptance must establish all of the following using exact runtime-type checks:

| Field | Required runtime contract |
|---|---|
| Outer container | `type(proposal) is AllocationProposal` |
| `request` | `type(value) is AllocationRequest`; then apply existing P-28 request runtime preflight |
| `snapshot_fingerprint` | exact built-in `str` |
| `payload_fingerprint` | exact built-in `str` |
| `obligation_remaining_before_minor` | exact built-in non-negative `int`, excluding `bool`, or `None` |
| `line_remaining_before_minor` | exact built-in non-negative `int`, excluding `bool`, or `None` |
| `findings` | exact built-in `tuple`; every element exact `AllocationFinding`; each finding field (`severity`, `code`, `entity_id`, `message`) exact built-in `str` |

No custom `isinstance`-based acceptance of subclasses for these fields. The contract must not invoke a malformed value's `__eq__`, `__ne__`, `__hash__`, `__str__`, iteration or descriptor behavior while checking it.

After the metadata contract passes, retain the existing P-28 request preflight and all existing proposal recomputation and acceptance rules. Do not over-constrain fingerprint contents beyond exact string type; existing equality with internally recomputed fingerprints remains the integrity check.

## 4. Rejection behavior

- Return `outcome="rejected"` with exactly one `ALLOC-035` error finding for malformed proposal metadata.
- Use constant entity identifier `"proposal"` and a fixed message; do not read an untrusted request identifier to construct the rejection.
- Preserve the exact original snapshot object by identity.
- Return `proposal=None` and `entry=None`; remaining balances are `None`.
- Do not broadly catch exceptions. Prevent unsafe operations by validating first.
- Preserve P-30's exact outer-container check and all existing behavior for valid exact proposals.
- Preserve P-28 `ALLOC-046` and `ALLOC-047` request behavior for valid proposal containers with malformed request fields.

## 5. Required adversarial tests

Add focused tests that construct an exact base-class `AllocationProposal`, then use low-level field replacement to inject hostile values. Hostile values must count and raise if comparison, equality, hashing, string conversion or iteration is invoked.

Cover independently:
1. Hostile object in `snapshot_fingerprint`.
2. Hostile object in `payload_fingerprint`.
3. Hostile object in each remaining-balance field.
4. Non-tuple `findings`, tuple subclasses, non-`AllocationFinding` entries and hostile field values inside an exact `AllocationFinding`.
5. Non-exact request container inside an exact proposal, while retaining the existing P-28 malformed-request regression coverage.
6. Ordinary well-formed proposal still accepted; stale proposal and forged but well-typed metadata retain existing controlled outcomes.
7. Every malformed metadata case returns exactly one `ALLOC-035`, does not invoke hostile behavior, and preserves the exact original snapshot identity.

Run the focused allocation tests and full repository test suite. Verify exact final PR-head CI. Perform a second-pass source/diff review confirming only the two authorized executable files changed and all other changes are directly related documentation.

## 6. Compatibility and non-goals

No changes to:
- Allocation amounts, currencies, eligibility, evidence semantics or evidence authority.
- Snapshot validation, dual ceilings, idempotency, replay or correction lineage.
- Finding meanings other than reusing `ALLOC-035` for malformed proposal metadata.
- Settlement semantics, financial calculations, product scope or any of the 12 systems / 136 feature IDs.

No real financial data, external records, provider integrations, authentication, APIs, database, persistence, network, cloud, payment initiation, custody, settlement, funds movement, pilot or production.

## 7. Approval boundary

This document records the approved implementation scope. Founder explicitly approved NXP-PROT-053 v0.1 on 19 December 2026. Implementation is authorized only within the files, runtime contract, rejection behavior and tests above. Implementation PR #29 was verified and squash-merged. Standing founder delegation D-054 now authorizes routine in-scope implementation and verified merges without repeated approvals.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No claims of real-world financial validity, security assurance, provider acceptance, legal/accounting compliance or production readiness.
