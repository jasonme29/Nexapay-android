# P-28 — Allocation Request Runtime Subclass Hardening Implementation Proposal

**Document ID:** NXP-PROT-045 v0.1  
**Date:** 19 December 2026  
**Source review:** P-27 / NXP-PROT-044 v0.1  
**Finding:** P27-01 — MEDIUM  
**Status:** PROPOSAL ONLY — FOUNDER APPROVAL REQUIRED BEFORE EXECUTABLE CHANGES

## 1. Objective

Close P27-01 by preventing subclass-controlled runtime behavior from escaping the allocation request preflight. Unsupported request/model subclasses and adversarial string subclasses must be rejected before their overridden attribute access, equality, hashing, lookup or serialization behavior can execute.

This is a narrow continuation of P-26. It does not change allocation policy, evidence authority, amount semantics, settlement semantics or any product-system scope.

## 2. Exact proposed runtime contract

### 2.1 Model instances

- The request accepted by the allocation engine must have exact runtime type `AllocationRequest` (`type(request) is AllocationRequest`).
- The nested assertion must have exact runtime type `EvidenceAssertion` (`type(assertion) is EvidenceAssertion`).
- Subclasses of either model are unsupported at this trust boundary, even if they inherit the dataclass fields.
- Check the outer request's exact type before reading any request attribute. For an exact base request, read the nested assertion and check its exact type before reading assertion fields.
- Do not invoke user-defined getters, descriptors, equality or hash methods to decide whether a subclass is acceptable.
- Preserve the existing public behavior for non-`AllocationRequest` inputs and malformed ordinary field values unless a test demonstrates the existing behavior itself is unsafe.

### 2.2 Text values

- Required and optional identifier/reference text fields must be exact built-in `str` values, not subclasses.
- This includes request identifiers, source namespace, batch/line/allocation IDs, idempotency key, optional supersession ID, nested assertion identifiers/reference, currency and assertion basis.
- Existing text validity rules remain: required strings must be non-empty after whitespace stripping; optional supersession is either `None` or a valid non-empty exact string; currency remains exactly three uppercase ASCII letters.
- A string subclass in a request/assertion field is an unsupported runtime type and produces `ALLOC-047`; a non-string malformed value such as list, mapping, `None` where required, or whitespace-only built-in string remains a malformed field and produces `ALLOC-046`.

### 2.3 Decision-reason compatibility

Preserve the currently tested compatibility for the one supported string enum:
- exact built-in string `"explicit_evidence"`; or
- exact enum member `AllocationDecisionReason.EXPLICIT_EVIDENCE`.

Do not accept arbitrary `str` subclasses or other enum classes. Avoid equality/hash operations on unsupported values; establish exact type first. The serialized canonical payload for the supported enum must remain compatible with the existing canonical fingerprint contract.

## 3. Stable rejection behavior

Introduce finding code **`ALLOC-047`** for unsupported/adversarial request runtime types:
- `AllocationRequest` subclass;
- nested `EvidenceAssertion` subclass;
- string subclass in any request/assertion text field, including decision reason or assertion basis.

For `propose_allocation`:
- Return one deterministic error finding `ALLOC-047` for the unsupported runtime type.
- Set `snapshot_fingerprint="INVALID_REQUEST"` and `payload_fingerprint="INVALID_REQUEST"`.
- Keep remaining-balance fields `None`.
- Do not inspect/fingerprint the snapshot or serialize the request first.

For malformed ordinary fields, preserve P-26 behavior: one deterministic `ALLOC-046`, both invalid-request markers, and no remaining-balance values.

For `accept_allocation`:
- Reject `ALLOC-047` before snapshot validation/fingerprinting, proposal recomputation, equality comparisons or entry construction.
- Return the exact original snapshot object unchanged, with no entry and no balances.
- Preserve `ALLOC-046` behavior for ordinary malformed fields and preserve existing `ALLOC-035` behavior for invalid proposal/request shapes outside this finding.

For direct `request_payload_fingerprint`:
- Reject unsupported runtime types with controlled `ValueError` before `dataclasses.asdict`, JSON serialization or hashing.
- Preserve canonical fingerprints for valid base-class requests and the supported enum member.

Do not broadly catch arbitrary exceptions. The design must make unsupported types fail at the type boundary before invoking their custom behavior.

## 4. Exact executable file authorization requested

Only these three existing files may change:

1. `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
   - Add a safe unsupported-runtime-type classifier.
   - Tighten request and assertion validation to exact model types and exact built-in strings.
   - Explicitly preserve the supported decision-reason enum member.
   - Keep the validator's checks ordered so type rejection precedes unsafe field operations.

2. `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
   - Map unsupported runtime types to deterministic `ALLOC-047` in proposal and acceptance paths.
   - Preserve P-26 markers, one-finding behavior and exact snapshot identity on rejection.
   - Keep the request-type boundary before snapshot work, recomputation and comparisons.

3. `12_SYNTHETIC_PROTOTYPE/test_allocation.py`
   - Add adversarial tests and regression tests listed below.

No other executable file, dependency, workflow, API, UI, persistence, network or product behavior is in scope. Documentation and project-control records may be updated to record the approved implementation and evidence.

## 5. Required adversarial and regression tests

### A. Model subclass attacks
- `AllocationRequest` subclass overriding `__getattribute__` to raise; construction must be bypassed safely in the test fixture so the preflight itself is exercised.
- `EvidenceAssertion` subclass overriding `__getattribute__` to raise, embedded in an exact base request.
- Subclass with an overriding property/descriptor for a request or assertion field.
- Verify no overridden method/property is invoked by proposal, acceptance or direct fingerprint validation.

### B. String subclass attacks
- A `str` subclass overriding `__eq__` and `__hash__` to raise.
- Place it separately in each relevant request/assertion text field, including currency, assertion basis and decision reason.
- Confirm type rejection occurs without invoking custom equality/hash methods.

### C. Outcome contracts
- Proposal returns exactly one `ALLOC-047`, both `INVALID_REQUEST` markers, and `None` balances.
- Acceptance returns exactly one `ALLOC-047`, outcome `rejected`, the same original snapshot object (`is` identity), and no entry/balances.
- Direct fingerprinting raises the documented controlled `ValueError` before serialization.
- Repeated calls produce identical findings.

### D. Regression contracts
- Existing P-26 malformed built-in field cases continue to return `ALLOC-046`.
- Valid exact base-class requests retain their canonical SHA-256 fingerprint.
- Exact `AllocationDecisionReason.EXPLICIT_EVIDENCE` remains valid and fingerprint-compatible with its existing behavior.
- Existing proposal/acceptance, dual-ceiling, idempotency, correction-history and snapshot-preservation tests continue to pass.
- Full synthetic prototype suite passes on the exact final PR head.

## 6. Acceptance criteria

P-28 is complete only when all of the following are verified:

1. Unsupported subclasses are rejected before custom attribute/equality/hash behavior executes.
2. `ALLOC-047` is deterministic and distinct from `ALLOC-046`.
3. Proposal markers remain `INVALID_REQUEST`, distinct from `INVALID_SNAPSHOT`.
4. Acceptance preserves exact original snapshot identity and contents.
5. Direct fingerprinting fails safely before serialization.
6. Valid base model instances and the approved string enum retain canonical behavior.
7. All existing and new tests pass in GitHub Actions on the exact PR head.
8. Second-pass diff review confirms only the three authorized executable files changed.
9. No D-023 boundary or any of the 12 product systems / 136 feature IDs is changed.

## 7. Explicit exclusions

- No change to obligation eligibility, evidence authority or truth, settlement-line meaning, amount/fee calculations, allocation ceilings, replay policy, correction semantics or outcome policy beyond the new unsupported-runtime-type finding.
- No new finding taxonomy beyond `ALLOC-047` for this issue.
- No persistence, database, filesystem storage, imports, APIs, UI, authentication, network, cloud, provider integration, real financial data, payment initiation, custody, settlement, funds movement, pilot or production.
- No independent security certification, legal/accounting opinion or production-readiness claim.

## 8. Verification and merge gates

- Implementation must be performed only after explicit founder approval of this exact proposal.
- Run focused adversarial tests and the complete suite.
- Inspect final PR diff and exact-head CI logs; report the exact commit, run ID and test count.
- Merge requires separate explicit founder authorization, consistent with the established PR workflow.

## 9. Scope boundary

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs. This proposal authorizes no executable changes until approved.
