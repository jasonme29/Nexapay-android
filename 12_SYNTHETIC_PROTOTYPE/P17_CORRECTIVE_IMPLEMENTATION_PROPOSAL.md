# P-17 — Corrective Implementation Proposal for P-16 Findings

**Artifact:** NXP-PROT-025  
**Version:** 0.1  
**Status:** PROPOSAL ONLY — FOUNDER APPROVAL REQUIRED BEFORE EXECUTABLE CHANGES  
**Target branch:** `main`  
**Proposed work branch:** `p17-corrective-implementation-proposal`  
**Scope basis:** P-16 combined adversarial review (NXP-PROT-024), findings P16-01 through P16-05.

## 1. Purpose

P-17 proposes a narrow, test-led correction of five concrete weaknesses identified in the existing offline, in-memory synthetic settlement/allocation subsystem. It does not authorize implementation. Its purpose is to make the trust boundary, decision reason, source-version provenance and malformed-input behavior explicit before any further use of the synthetic engine.

The proposal does not claim that these changes would make the engine suitable for real financial data or production.

## 2. Controlling constraints

D-023 and the existing prototype boundary remain unchanged. If separately approved, implementation must remain:

- Python standard library only;
- local, offline, deterministic and in-memory;
- synthetic invented records only;
- no filesystem or database persistence;
- no network, API, cloud, provider or external evidence access;
- no authentication, user accounts, multi-tenant service or UI;
- no real merchant, customer, bank or provider data;
- no payment initiation, custody, settlement execution, funds movement, fees, accounting or production use.

No change to the master blueprint, the 12-system scope or 136 feature IDs is proposed. No legal, accounting, security or independent QA gate is satisfied by P-17.

## 3. Proposed corrections

### P17-01 / P16-01 — Explicit, bound evidence assertions

**Problem:** The current allocation request accepts a non-empty caller-supplied evidence-reference string. The engine does not establish that the referenced evidence supports the exact obligation-to-settlement-line relationship.

**Proposal:**
1. Replace the bare evidence string at the allocation boundary with a small immutable synthetic evidence-assertion value object.
2. The assertion must bind, at minimum:
   - exact obligation identifier;
   - exact settlement-line identifier;
   - source namespace;
   - currency;
   - obligation record version;
   - settlement-line/source record version where the current model exposes one;
   - a non-empty synthetic evidence reference;
   - a controlled assertion basis/type.
3. The allocation engine must compare every bound field against the actual obligation and settlement line in the validated snapshot. Any mismatch, missing value or unsupported assertion type must fail closed.
4. The model and documentation must state plainly that the assertion is a caller-provided synthetic claim. The engine can verify internal binding and consistency, but cannot prove that an external document exists, is authentic, or is truthful.
5. Do not introduce a real evidence repository, file import, document parsing, identity system, signature service, external authority lookup or human-review workflow.

**Acceptance tests:** correct binding accepted; wrong obligation rejected; wrong line rejected; namespace mismatch rejected; currency mismatch rejected; stale/mismatched source version rejected; missing/malformed reference rejected; unsupported assertion basis rejected. Tests must demonstrate that a syntactically valid but incorrectly bound assertion cannot authorize a different relationship.

**Compatibility:** Existing synthetic fixtures and callers using a plain string will need explicit fixture updates. Do not silently reinterpret a legacy string as a verified assertion. If a temporary compatibility adapter is considered necessary, it must preserve an explicitly unverified status and must not bypass binding checks; preferred approach is a clear breaking change within the synthetic prototype.

### P17-02 / P16-02 — Controlled allocation decision reason codes

**Problem:** The current reason field accepts arbitrary non-empty text, contrary to the controlled-reason-code contract.

**Proposal:**
1. Introduce a finite allowlist/enum of non-sensitive reason codes supported by the current synthetic allocation lifecycle.
2. Validate codes at model/request boundaries and reject unknown values.
3. Do not store free-form explanations in the allocation decision record.
4. Keep the initial code set minimal and tied to existing implemented behavior; do not invent provider-specific or accounting meanings.

**Acceptance tests:** each allowed code accepted; unknown, empty, whitespace-only, wrong-type and free-text values rejected; deterministic serialization/fingerprinting of codes verified.

**Compatibility:** Existing test fixtures must be migrated to explicit supported codes. No persisted-data migration is needed because the prototype is in-memory only.

### P17-03 / P16-03 — Preserve source record version in accepted history

**Problem:** The obligation record version contributes to snapshot freshness/fingerprinting, but accepted allocation history does not retain the exact version used.

**Proposal:**
1. Add the obligation record version used to each accepted allocation entry (or the narrowest equivalent immutable provenance structure).
2. Include it in canonical payload/fingerprint generation and all relevant history validation.
3. Ensure proposal acceptance records the version from the validated snapshot, not a later caller-supplied value.
4. Historical replay and correction/supersession validation must preserve and compare the original version.
5. Where the settlement-line model already has a source version, preserve it consistently in evidence binding; do not invent a provider version when none exists.

**Acceptance tests:** accepted entry retains the snapshot version; altered version changes canonical fingerprint; mismatched historical version is rejected; stale proposal remains rejected; correction lineage preserves source-version provenance; replay with altered provenance cannot pass as the original payload.

### P17-04 / P16-04 — Fail-closed standalone settlement validation

**Problem:** The standalone settlement validator can encounter malformed collection or element types before it can return controlled validation findings.

**Proposal:**
1. Define the public input contract for the settlement collection.
2. Validate collection shape/iterability and each element's expected model type before accessing attributes.
3. Return deterministic, structured validation findings for malformed input where consistent with the existing result model; otherwise raise only a documented, deliberate input-contract exception. Do not allow incidental AttributeError/TypeError leakage.
4. Keep allocation snapshot validation and standalone validator behavior consistent.

**Acceptance tests:** None/null input; scalar/non-iterable input; string and mapping input; collection containing null; collection containing wrong object types; mixed valid/invalid elements; empty valid collection; ordinary valid fixtures. Verify deterministic outcomes and no incidental runtime exceptions.

### P17-05 / P16-05 — Safe active-allocation history helper

**Problem:** The active-allocation helper can return plausible results when called directly with invalid history, bypassing the snapshot-validation precondition.

**Proposal:**
1. Inspect all call sites and choose one explicit design:
   - make the helper private/internal and enforce/document a validated-snapshot precondition at every call site; or
   - make the public helper validate the required history/lineage before returning any active set.
2. Prefer the smallest change that prevents an unvalidated public path. Do not duplicate expensive or inconsistent validation unnecessarily.
3. Ensure invalid correction/supersession lineage never produces a plausible active allocation result.

**Acceptance tests:** valid history returns the expected active set; invalid lineage fails closed; malformed history fails in a controlled manner; all engine call sites use the validated path; no public helper silently bypasses validation.

## 4. Cross-cutting implementation requirements

- Review current source and all call sites before editing; preserve P-15 multi-generation correction capacity and historical idempotency/payload provenance safeguards.
- Add focused regression tests and adversarial tests for every acceptance criterion above.
- Run the complete existing unittest suite, not only new focused tests.
- Do not weaken, delete or skip existing tests to obtain a pass.
- Keep deterministic behavior, immutable value objects and integer minor-unit semantics.
- Update only the directly affected prototype documentation and test/implementation files, plus the required project-control records after approval.
- Record exact commands, Python version, commit SHA, CI run ID and test totals. Distinguish local tests from GitHub Actions and from independent QA.
- If a proposed change reveals a new semantic ambiguity, stop and document it rather than guessing.

## 5. Candidate files

Expected implementation surface, subject to source inspection:

- `12_SYNTHETIC_PROTOTYPE/allocation_models.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
- `12_SYNTHETIC_PROTOTYPE/settlement_validation.py`
- `12_SYNTHETIC_PROTOTYPE/test_allocation.py`
- `12_SYNTHETIC_PROTOTYPE/test_settlement.py`

Potentially affected synthetic fixtures and directly related documentation may also be updated. No unrelated modules or product systems are in scope.

## 6. Explicit exclusions

P-17 does not include:

- real or external evidence verification, document ingestion or provider integrations;
- authentication, authorization, actor identity verification or human approval workflow;
- database, persistence, filesystem access, APIs, UI, backend service, cloud or networking;
- fee calculation, tax, accounting, ledger posting or provider-specific settlement semantics;
- payment initiation, money movement, custody, wallet, acquiring or payment processing;
- merchant/customer research, external pilot, public release or production readiness;
- legal, privacy, security, accounting or independent third-party certification.

## 7. Risks and unresolved design choices

1. **Evidence trust boundary:** A bound assertion prevents accidental or malicious cross-linking inside the supplied synthetic snapshot, but it does not establish external truth or authority. This limitation must remain visible in code comments and documentation.
2. **Assertion basis:** The exact minimal enum must be selected from current model semantics; do not imply a verified human identity or authorization system.
3. **Source versions:** The implementation must use versions that actually exist in the current models. If settlement-line versioning is absent, do not fabricate it; explicitly document the narrower guarantee.
4. **Reason codes:** Keep the allowlist narrow. Any expansion requires a documented semantic reason and tests.
5. **API compatibility:** A breaking change to synthetic test callers is acceptable and preferable to silently preserving an unsafe string-only path.

## 8. Definition of done

P-17 may be proposed for closure only when:
- all five findings have a corresponding implemented correction or a documented reason why a finding cannot be safely resolved within scope;
- every acceptance test above is present and passing;
- the complete test suite passes on the exact proposed code head;
- GitHub Actions results are checked and tied to that exact head;
- P-15 correction, idempotency and historical provenance protections remain covered and passing;
- changed files and behavior are reviewed against D-023;
- decision log, status, change history, risk register and prototype documentation accurately reflect the outcome;
- no claim of independent QA, external evidence verification or production readiness is made.

## 9. Approval requested

**Requested founder decision:** Approve or reject this exact P-17 proposal (NXP-PROT-025 v0.1) as the scope for a separate implementation milestone.

Approval would authorize only the bounded synthetic code and test changes described above, within D-023. It would not authorize real data, persistence, integrations, UI/API/service work, payment functionality, external use or production. If the founder approves, implementation should begin on a separate implementation branch and the exact approval should be recorded in a new decision-log entry before code changes.

**Current status: NOT APPROVED FOR IMPLEMENTATION.**
