# P-36 — Adversarial Review of Merged P-35 Request-Class Dispatch Hardening

**Document ID:** NXP-PROT-060 v0.1  
**Date:** 19 December 2026  
**Baseline:** P-35 squash merge commit `5618961866541fa09e0640e989d5b4842abe7825`  
**Review type:** Internal adversarial source review; documentation only  
**Files examined:** `allocation_engine.py`, `allocation_models.py`, `allocation_validation.py`, `test_allocation.py`, P-28 through P-35 artifacts and project-control records.

## 1. Executive result

P-35 closes P33-01. The acceptance path now reads the request value from an already exact `AllocationProposal` using `object.__getattribute__`, obtains its actual runtime class with `type()`, and never calls `isinstance` on the untrusted request value.

The dispatch preserves the prior classifications:
- Exact `AllocationRequest` proceeds to P-28's request/assertion runtime preflight.
- An `AllocationRequest` subclass is rejected as `ALLOC-047` without reading subclass attributes.
- An unrelated value is rejected as proposal-level `ALLOC-035` without consulting its `__class__` property.

The hostile `__class__` property test, plain unrelated-object test, existing subclass regression, and complete suite all pass. Exact PR-head run #170 and post-merge run #171 each passed 195/195 tests.

## 2. Review of P33-01 closure

1. Exact outer `AllocationProposal` type is established before any proposal field read.
2. P-32 metadata preflight validates the scalar metadata and nested findings before comparisons.
3. Request retrieval uses base-object attribute access on the exact proposal instance.
4. The request's actual runtime class is obtained using `type(request_value)`; no user-defined `__class__` property is consulted.
5. The subclass classification uses `issubclass(request_type, AllocationRequest)`, where the right-hand model class uses the ordinary `type` metaclass. It does not execute behavior on the request instance.
6. Request subclasses take the `ALLOC-047` branch before any request field access.
7. Unrelated objects take fixed proposal-level `ALLOC-035` with no request identifier read and no proposal payload returned.
8. Exact requests continue into the P-28 runtime checks and retain `ALLOC-046`/`ALLOC-047` semantics for malformed request/assertion fields.

## 3. Adversarial test coverage

- Hostile unrelated object whose `__class__` property increments a counter and raises: rejected with exactly one `ALLOC-035`; counter remains zero; original snapshot identity preserved; proposal, entry and balances are absent.
- Plain unrelated object: retains `ALLOC-035`.
- AllocationRequest subclass: retains `ALLOC-047`.
- Existing hostile request subclass and nested assertion tests remain present.
- P-32 hostile scalar/finding metadata tests, malformed findings containers, forged/stale proposal tests and valid acceptance tests remain present.
- Full synthetic-prototype suite: 195 tests, 0 failures, 0 errors.

## 4. Findings

**No new finding identified in the reviewed P-35 change.** P33-01 is considered closed for the request-field dispatch boundary. This conclusion is limited to the reviewed synthetic source and tests; it is not independent security certification or proof against all possible runtime manipulation.

## 5. Verification

- Exact final PR-head run #170 (`50493127213`) passed on `c5897f0d4783cd42174a5a32de96c91c5cbe13d1`: 195/195, Ubuntu / CPython 3.12.16.
- Post-merge run #171 (`50493183586`) passed 195/195 on merge commit `5618961866541fa09e0640e989d5b4842abe7825`.
- Second-pass compare confirmed only the two authorized executable files and five directly related documentation/project-control files changed.

## 6. Disposition and boundary

P-36 is documentation-only. No executable code, tests, workflows, dependencies, APIs, UI, persistence, network or product behavior changed.

P-33-01 is closed. Continue the existing synthetic-prototype roadmap with the next bounded review task; no scope expansion is implied.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs. No real financial data, external integrations, authentication, APIs, database, persistence, network, cloud, payment initiation, custody, settlement, funds movement, pilot or production.
