# P-53 — P-10 Multi-Batch and Multi-Line Allocation Scenario Test Proposal

**Document ID:** NXP-PROT-080 v0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED; INITIAL EXACT-HEAD CI PASSED; FINAL DOCUMENTATION-REFRESH CI PENDING  
**Source:** P52-01 and P52-02 / NXP-PROT-079 v0.1.

## 1. Objective

Close the two P-10 scenario coverage gaps using end-to-end synthetic allocation tests only.

## 2. Exact executable scope

Only:
- `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

Related documentation only: this proposal, implementation report, test results, decision log and project status. No models, validators, engines, dependencies, workflows, APIs, UI, persistence, network or other product-system files.

## 3. Required tests

### P53-T01 — One obligation across two batches (P-10 S-02)
- Build one synthetic obligation with an explicit eligible amount.
- Build two separate batches and two distinct payment lines, each with an explicit allocatable amount.
- Add two unique synthetic evidence records bound to the same obligation and the respective batch/line identities.
- Accept two partial allocations with distinct allocation IDs and idempotency keys, one per batch/line.
- Assert both allocations are retained in append-only history, the same obligation is linked twice through explicit evidence, each line is independently bounded, and final obligation remaining amount is exact.
- Assert no cross-batch identity or currency leakage.

### P53-T02 — Two obligations on separate lines in one batch (P-10 S-01)
- Build one batch containing two distinct line IDs.
- Build two separate obligations and line eligibility declarations.
- Add one unique synthetic evidence record per obligation/line pair.
- Accept each allocation independently.
- Assert each entry maps only to its declared obligation and line, both remain in history, and all obligation/line balances are exact.

## 4. Invariants and exclusions

- Use only exact built-in models and explicit synthetic evidence.
- Preserve positive integer minor units, currency isolation, unique identities, payload fingerprints, idempotency, dual ceilings, immutable snapshots and deterministic results.
- Do not infer relationships from amount/time coincidence.
- Do not add support for fees, refunds, reversals, late events, manual overrides or aggregate-line splitting.
- No production code or behavior changes.

## 5. Verification and governance

Run the focused allocation test module and full synthetic-prototype suite. Verify exact final PR-head CI, test totals and CPython version. Perform a second-pass diff review confirming only test_allocation.py plus directly related documentation/project-control files changed.

D-054 standing founder delegation authorizes implementation, testing, review and verified merge without further routine approval. D-023 remains controlling.
