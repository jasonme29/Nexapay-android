# P-29 — Adversarial Review of Merged P-28 Runtime Hardening

**Document ID:** NXP-PROT-048 v0.1  
**Date:** 19 December 2026  
**Baseline:** P-28 squash merge commit `d65aaeed72aea6679e9b4daa9d1b3a3ed5857289`  
**Review type:** Internal adversarial source review; documentation only  
**Files examined:** `allocation_validation.py`, `allocation_engine.py`, `allocation_models.py`, `test_allocation.py`, P-26/P-27/P-28 reports, and project-control records.

## 1. Executive result

P-28 closes P27-01 for the request boundary: exact `AllocationRequest` and `EvidenceAssertion` model types are checked before their fields are read; string subclasses are rejected before custom equality/hash behavior; unsupported runtime types produce deterministic `ALLOC-047`; and malformed ordinary request values retain `ALLOC-046`. The reviewed adversarial tests cover hostile request/assertion subclasses, property access, hostile string subclasses, proposal rejection, acceptance rejection, fingerprint failure and original snapshot identity.

The review found one additional medium-priority gap in the adjacent acceptance boundary. `accept_allocation` uses `isinstance` for `AllocationProposal` and reads `proposal.request` before establishing an exact proposal runtime type. A proposal subclass can override `__getattribute__` or provide a hostile `request` descriptor, causing an exception to escape before the request-level P-28 guard runs.

No executable changes are made or authorized by this review. P-28 remains merged and its verification result is not invalidated.

## 2. Finding

### P29-01 — MEDIUM — Proposal subclass behavior can escape acceptance preflight

**Affected area:** `allocation_engine.py:accept_allocation`; `allocation_models.py:AllocationProposal`; `test_allocation.py`.

**Source observations:**

1. The initial acceptance guard checks `isinstance(proposal, AllocationProposal)`, then immediately evaluates `proposal.request` in the same condition.
2. `AllocationProposal` is a frozen dataclass, but that does not prevent a subclass from overriding `__getattribute__` or defining an overriding descriptor/property.
3. Such a subclass passes the `isinstance` check and can raise during the first access to `proposal.request`. The function therefore exits by exception rather than returning the existing controlled `ALLOC-035` invalid-proposal result or a dedicated unsupported-runtime finding.
4. P-28 hardens the nested request and evidence assertion after the proposal's request has been reached; it does not harden the outer proposal container.
5. The current P-28 adversarial suite does not include an `AllocationProposal` subclass with hostile attribute access or a hostile `request` descriptor.

**Impact:** The acceptance API's fail-closed behavior is incomplete for subclassed proposal containers. This is an in-process synthetic-prototype robustness issue; it is not evidence of external exploitation or a defect in ordinary base-class proposals.

**Recommended correction:** Prepare a narrow proposal that:
- Defines an exact runtime-type contract for `AllocationProposal` at the acceptance boundary, unless a specific compatibility subclass is required and safely supported.
- Rejects unsupported proposal subclasses before reading any proposal fields.
- Preserves existing `ALLOC-035` behavior for ordinary malformed/non-proposal inputs, or introduces a stable dedicated finding only if the public result contract requires it.
- Adds adversarial tests for `AllocationProposal` subclasses overriding `__getattribute__` and an overriding `request` descriptor.
- Confirms rejection preserves the exact original snapshot object and does not evaluate hostile proposal fields.
- Preserves P-13/P-15/P-20/P-22/P-26/P-28 invariants, including request `ALLOC-046`/`ALLOC-047` handling, stale-proposal checks, replay, correction lineage, evidence binding, sequence and dual-ceiling validation.
- Avoids broad exception swallowing.

## 3. Areas reviewed with no new finding

- P-28 exact request/assertion runtime checks occur before request field validation and fingerprint serialization.
- Exact built-in string and exact supported enum decision-reason compatibility remains explicit.
- Unsupported request/assertion subclasses and string subclasses are rejected with deterministic `ALLOC-047` in the tested proposal and acceptance paths.
- Malformed ordinary request fields retain `ALLOC-046`.
- Acceptance of a corrupted request carried by an otherwise ordinary proposal returns a rejected result and preserves snapshot identity in the covered tests.
- The P-28 CI evidence remains 182/182 on the reconciled merge-tree commit; the later PR-head change was documentation-only and the executable files were unchanged.
- D-023 synthetic-only boundaries remain unchanged.

These are internal source-review observations, not independent QA, security assurance, legal/accounting approval, provider validation or production readiness.

## 4. Recommended next milestone — P-30

Prepare a narrow implementation proposal for P29-01 only. The proposal should specify exact runtime compatibility, deterministic rejection behavior, authorized files and adversarial tests. No executable code changes are authorized by P-29.

## 5. Scope boundary

P-29 is documentation-only. No executable code, tests, workflows, dependencies, APIs, UI, persistence, network or product behavior changed.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real financial data, imports, databases, authentication, cloud, provider integration, fees, accounting, payment initiation, custody, settlement, funds movement, pilot or production is authorized. Preserve all 12 product systems and 136 feature IDs.
