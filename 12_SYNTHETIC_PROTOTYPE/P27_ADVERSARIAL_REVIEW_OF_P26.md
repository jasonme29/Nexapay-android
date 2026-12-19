# P-27 — Independent Adversarial Review of P-26 Request Runtime Hardening

**Document ID:** NXP-PROT-044 v0.1  
**Date:** 19 December 2026  
**Baseline:** P-26 squash merge commit `c25b61d118ba3a905e09175463ef2a56c61c1028`; current `main` source reviewed at the P-26 implementation blobs.  
**Review type:** Internal adversarial source review; documentation only  
**Files examined:** `allocation_models.py`, `allocation_validation.py`, `allocation_engine.py`, `test_allocation.py`, P-26 implementation and test reports, and relevant project-control records.

## 1. Executive result

P-26 materially improves request integrity: it preflights expected-class `AllocationRequest` instances and nested `EvidenceAssertion` values before proposal fingerprinting and acceptance logic; malformed ordinary instances fail closed with `ALLOC-046`. The final P-26 PR head passed 177/177 tests, and the post-merge `main` CI run also passed 177/177.

This independent follow-up review identified one additional medium-priority boundary gap: the preflight uses `isinstance` for the request and nested assertion and then reads their attributes. Python subclasses can override attribute access, so a subclass can raise during preflight rather than produce the promised deterministic fail-closed result. String subclasses can also override equality/hash behavior where the current preflight accepts them.

No executable changes are made or authorized by this review. P-26 remains merged and its verified result is not invalidated; this is a newly identified adversarial edge case outside the existing test coverage.

## 2. Finding

### P27-01 — MEDIUM — Subclass-controlled runtime behavior can escape request preflight

**Affected areas:** `allocation_validation.py:_well_formed_request` and `request_payload_fingerprint`; `allocation_engine.py:propose_allocation` and `accept_allocation`; `allocation_models.py:AllocationRequest` and `EvidenceAssertion`; `test_allocation.py`.

**Source observations:**

1. `_well_formed_request` accepts `isinstance(request, AllocationRequest)` and `isinstance(assertion, EvidenceAssertion)`, rather than restricting these boundaries to the concrete model classes or an explicitly enumerated safe compatibility type set.
2. The validator then reads fields through normal attribute access (`getattr` and direct attribute reads). A subclass may override `__getattribute__` or expose an overriding descriptor/property that raises or returns adversarial values.
3. `propose_allocation` and `accept_allocation` call this preflight directly. They do not convert an exception raised by subclass-controlled attribute access into `ALLOC-046`; such an exception can escape the public API.
4. The request text helper accepts `str` subclasses, and decision-reason/assertion-basis checks also accept general `str` subclasses. A custom subclass can override equality or hashing behavior, so passing a superficial text check does not guarantee ordinary immutable string semantics during later comparisons, dictionary/set operations or fingerprinting.
5. Existing P-26 tests deliberately corrupt ordinary frozen dataclass instances with `object.__setattr__`, but do not cover model subclasses or adversarial string subclasses.

**Impact:** The deterministic malformed-request rejection guarantee is incomplete for subclass instances. This is an in-process robustness issue in the synthetic prototype, not evidence of external exploitation or a defect in ordinary correctly constructed base-class requests.

**Recommended correction:** Prepare a narrow implementation proposal that:
- Defines the accepted runtime type contract for `AllocationRequest` and `EvidenceAssertion` (prefer concrete exact model types unless a specific compatibility subclass is demonstrably required).
- Uses exact built-in `str` values for identifier/reference fields and the assertion basis; explicitly preserve only the known `AllocationDecisionReason` string-enum compatibility if that is required.
- Ensures unsupported subclasses are rejected deterministically before field access, hashing, equality, lookup or serialization.
- Adds adversarial tests for request and assertion subclasses overriding `__getattribute__`, property/descriptor access, and string subclasses with hostile equality/hash behavior.
- Preserves all P-26 guarantees: `ALLOC-046`, distinct `INVALID_REQUEST` markers, canonical valid fingerprints, fail-closed acceptance, and exact original-snapshot preservation.
- Avoids broad exception swallowing; only reject unsupported runtime types at the boundary.

**Proposed finding code:** Reserve `ALLOC-047` for unsupported/adversarial request runtime types, subject to proposal review.

## 3. Areas reviewed with no new finding

- Ordinary malformed request fields covered by P-26 return one deterministic `ALLOC-046` finding.
- Direct request fingerprinting validates before dataclass serialization for the covered base-class request shape.
- Acceptance preflights the request before snapshot validation/fingerprinting and preserves the supplied snapshot on the tested malformed-request path.
- The exact P-26 PR head passed 177/177 tests; the post-merge `main` workflow also passed 177/177.
- D-023 synthetic-only boundaries remain unchanged.

These are internal source-review observations, not independent QA, security assurance, legal/accounting approval or production readiness.

## 4. Recommended next milestone — P-28

Prepare a narrow corrective implementation proposal for P27-01 only. The proposal should state the accepted type compatibility contract, exact files, stable finding behavior and adversarial test matrix. Do not modify executable code until the proposal is explicitly approved by the founder.

## 5. Scope boundary

P-27 is documentation-only. No executable code, tests, workflows, dependencies, APIs, UI, persistence, network or product behavior changed.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real financial data, imports, databases, authentication, cloud, provider integration, fees, accounting, payment initiation, custody, settlement, funds movement, pilot or production is authorized. Preserve all 12 product systems and 136 feature IDs.
