# P-33 — Adversarial Review of Merged P-32 Proposal Metadata Runtime Contract

**Document ID:** NXP-PROT-056 v0.1  
**Date:** 19 December 2026  
**Baseline:** P-32 squash merge commit `37bd68b9de287529202b05aecd850f4b2c955257`  
**Review type:** Internal adversarial source review; documentation only  
**Files examined:** `allocation_engine.py`, `allocation_models.py`, `allocation_validation.py`, `test_allocation.py`, P-28 through P-32 reports/reviews, and project-control records.

## 1. Executive result

P-32 closes P31-01 for the proposal's scalar metadata and nested finding fields. Exact strings, exact non-negative integer-or-None balances, exact tuple findings, exact finding instances and exact finding text fields are checked before fingerprint comparisons. The final P-32 PR head passed 193/193 tests; post-merge run #162 also passed 193/193.

The review identified one additional medium-priority gap at the `AllocationProposal.request` field boundary. The implementation uses `isinstance(proposal.request, AllocationRequest)` before the existing P-28 exact runtime preflight. For an arbitrary non-model object placed in that field, Python's `isinstance` may consult the object's `__class__` attribute. A hostile `__class__` property can therefore execute and raise before P-28's `type(request)`-based guard is reached. The existing P-32 tests cover an AllocationRequest subclass, but not an unrelated object with a hostile `__class__` property.

This is an in-process synthetic robustness gap. It does not demonstrate an external attack path or compromise of ordinary proposals.

## 2. Finding

### P33-01 — MEDIUM — Request-container isinstance check can invoke hostile __class__ behavior before exact-type preflight

**Affected area:** `allocation_engine.py:accept_allocation`; `test_allocation.py`.

**Source observations:**
1. P-32 validates every proposal metadata field except that the request field is deferred to the next branch.
2. The next branch calls `isinstance(proposal.request, AllocationRequest)`.
3. Python permits an object's `__class__` attribute to influence `isinstance`; a property on an unrelated hostile object can raise during this check.
4. P-28's `request_runtime_issue` uses `type(request)` and is safe against this spoofing, but it is reached only after the unsafe `isinstance` call.
5. Existing P-32 request-subclass coverage confirms the `ALLOC-047` classification must remain intact.

**Impact:** An exact proposal containing a malformed non-request object can escape the controlled rejection contract through an uncaught exception. The P-32 promise that request metadata is type-checked before behavior-sensitive operations is not fully met.

**Required correction:**
- Retrieve the request field from the already exact proposal using base-object attribute access.
- Use `type(request_value) is AllocationRequest` as the positive acceptance test; do not use `isinstance` on untrusted request values.
- Preserve existing compatibility: AllocationRequest subclasses must continue to produce `ALLOC-047`; unrelated non-request values must retain the established `ALLOC-035` proposal rejection.
- Do not invoke the malformed object's `__class__`, comparison, hashing, string, iteration or descriptor behavior.
- Add a hostile `__class__` property regression test asserting one deterministic `ALLOC-035`, no hostile invocation, and exact original snapshot identity.
- Retain P-28 `ALLOC-046`/`ALLOC-047`, P-30 exact proposal-container protection and all P-32 metadata checks.

## 3. Areas reviewed with no new finding

- P-30 exact outer proposal-container guard occurs before proposal attribute access.
- P-32 validates fingerprints, remaining balances, findings container and all nested finding text fields before comparisons.
- Hostile values in P-32 covered scalar/finding fields are rejected without invoking their custom methods.
- P-28 request runtime preflight remains intact and detects request/assertion subclasses and hostile string subclasses.
- Stale, forged, valid proposal, replay, correction-lineage and dual-ceiling paths remain present.
- No other issue was found in the narrow P-32 diff during this review.

These are internal source-review observations, not independent QA, security certification, legal/accounting approval, provider validation or production readiness.

## 4. Recommended next milestone — P-34

Prepare a narrow corrective implementation proposal for P33-01, limited to `allocation_engine.py` and `test_allocation.py`, then implement, test, review and merge under standing founder delegation D-054. Preserve the 12 product systems and 136 feature IDs.

## 5. Boundary

P-33 is documentation-only. No executable code, tests, workflows, dependencies, APIs, UI, persistence, network or product behavior changed.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real financial data, external integrations, authentication, APIs, database, persistence, network, cloud, payment initiation, custody, settlement, funds movement, pilot or production.
