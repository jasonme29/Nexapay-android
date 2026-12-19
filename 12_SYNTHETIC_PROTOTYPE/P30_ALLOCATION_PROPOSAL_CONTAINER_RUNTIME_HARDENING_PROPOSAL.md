# P-30 — Allocation Proposal Container Runtime Hardening Proposal

**Document ID:** NXP-PROT-049 v0.1  
**Date:** 19 December 2026  
**Source:** P29-01 in NXP-PROT-048 v0.1  
**Status:** APPROVED AND IMPLEMENTED ON PR #26 — MERGE PENDING SEPARATE AUTHORIZATION

## 1. Problem

P-29 identified that `accept_allocation` checks `isinstance(proposal, AllocationProposal)` and reads `proposal.request` before establishing the exact runtime type of the outer proposal. A subclass can override `__getattribute__` or expose a hostile `request` property, causing an exception to escape before the P-28 request preflight.

## 2. Objective

Make the outer acceptance-proposal boundary deterministic for unsupported proposal subclasses without changing allocation policy, valid proposal semantics, or existing finding codes.

## 3. Exact authorized implementation scope requested

**Executable files:**
1. `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
2. `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

**Related documentation only:** this proposal, implementation report, test-results report, decision log and project status.

No other executable files, dependencies, workflows, APIs, UI, persistence, network, integrations or product systems are in scope.

## 4. Required behavior

1. At the start of `accept_allocation`, establish `type(proposal) is AllocationProposal` before reading any proposal attribute.
2. If the proposal is not the exact supported model type—including any subclass—return the existing controlled rejected result with `ALLOC-035`, without accessing proposal attributes.
3. For an exact `AllocationProposal`, preserve the current invalid-request handling: a non-`AllocationRequest` request remains `ALLOC-035`; P-28 unsupported request/assertion runtime types remain `ALLOC-047`; malformed ordinary request fields remain `ALLOC-046`.
4. Preserve the exact original snapshot object on every rejection path.
5. Do not add a new finding code unless implementation review proves the existing `ALLOC-035` contract cannot represent this invalid proposal shape.
6. Do not add broad exception handling. Reject unsupported runtime types before invoking subclass behavior.

## 5. Required adversarial tests

- An `AllocationProposal` subclass whose `__getattribute__` raises for every attribute.
- An `AllocationProposal` subclass with a hostile `request` property/descriptor.
- Confirm both cases return `rejected`, produce exactly the existing `ALLOC-035` finding, and preserve exact snapshot identity.
- Confirm hostile subclass access counters remain zero.
- Retain existing tests for wrong proposal types, malformed requests, P-28 request/assertion subclasses, hostile strings, stale proposals, forged metadata, idempotent replay and accepted allocation behavior.

## 6. Preserved invariants

The implementation must preserve:
- P-13/P-15 correction lineage, append-only history and sequence ordering.
- P-20 synthetic evidence record resolution and historical binding.
- P-22 malformed snapshot field checks.
- P-23 bounded settlement-validator input contract.
- P-26 `ALLOC-046` request behavior.
- P-28 `ALLOC-047` unsupported request/assertion runtime behavior.
- Snapshot and request fingerprint canonicalization, stale-proposal checks, replay/idempotency, dual amount ceilings and exact original-snapshot identity on rejection.

## 7. Verification and merge gates

Before requesting merge:
1. Run focused adversarial tests.
2. Run the complete repository synthetic prototype suite on the exact final PR head.
3. Confirm exact test count and zero failures/errors from GitHub Actions.
4. Perform a second-pass source/diff review confirming only the two authorized executable files changed.
5. Update implementation/test reports and project controls with exact commit and CI evidence.
6. Obtain separate explicit founder authorization before squash-merge. Implementation approval alone does not authorize merge.

## 8. Explicit exclusions

No changes to allocation rules, evidence authority, evidence semantics, amounts, currencies, settlement behavior, correction/replay policy, decision vocabulary, provider semantics, fees, accounting, APIs, UI, database, persistence, imports, authentication, network, cloud, real data, payment initiation, custody, settlement, funds movement, external pilot or production.

## 9. Trust and safety boundary

D-023 remains controlling: strictly local, offline, in-memory, invented synthetic data only. Synthetic fixtures prove only modeled consistency; they do not prove authenticity, truth, authority, provider recognition or real-world settlement.

All 12 product systems and 136 feature IDs must remain preserved.

## 10. Founder decision requested

Approve or reject **NXP-PROT-049 v0.1 exactly as written** for the two-file executable scope above. If approved, implementation may begin; merging still requires a separate explicit founder decision.


## 11. Implementation record

- Founder approved this exact proposal on 19 December 2026; implementation decision D-049.
- Implementation is on PR #26, limited to the two authorized executable files.
- Reports: `P30_IMPLEMENTATION_REPORT.md` and `P30_TEST_RESULTS.md`.
- GitHub Actions run #145 passed 185/185 on code commit `e366bc83351566b9fcd399ea8bba6f3fc5e8b3f2`; exact final PR-head verification is pending.
- Implementation approval does not authorize merge. Separate explicit founder authorization is required.
