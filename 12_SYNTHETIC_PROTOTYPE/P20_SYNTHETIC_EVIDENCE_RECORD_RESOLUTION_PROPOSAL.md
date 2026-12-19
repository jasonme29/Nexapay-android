# P-20 — Synthetic Evidence Record Resolution Implementation Proposal

**Document ID:** NXP-PROT-030  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** PROPOSAL ONLY — FOUNDER APPROVAL REQUIRED BEFORE IMPLEMENTATION  
**Baseline:** P-17 merged allocation engine; P-18 adversarial review; P-19 evidence assertion contract  
**Decision boundary:** D-023 remains controlling.

## 1. Purpose

P-18 identified that `EvidenceAssertion.evidence_reference` is opaque: the engine validates its type and relationship bindings but does not resolve it to a separately modeled object. P-19 accurately documented that limitation.

P-20 proposes a narrowly bounded, offline synthetic-only improvement: represent the referenced item as an immutable, typed synthetic evidence record and require an assertion to resolve to exactly one such record inside the supplied in-memory snapshot.

The goal is referential integrity and deterministic validation inside invented fixtures—not evidence authenticity, truth, independent corroboration, actor authority, or proof that any real transaction occurred.

## 2. Proposed behavior

Add an immutable `SyntheticEvidenceRecord` value object and an ordered `evidence_records` collection to `AllocationSnapshot`.

The proposed record should contain only the minimum fields needed for deterministic resolution:
- stable synthetic evidence-record ID;
- source namespace;
- evidence reference;
- synthetic evidence kind / fixture classification;
- obligation ID and obligation record version;
- settlement batch ID and line ID; and
- currency.

The existing `EvidenceAssertion` remains an assertion supplied by the caller. Its reference must resolve to exactly one record in the snapshot, and all modeled binding fields must agree across the assertion, evidence record, obligation, batch and line. Missing, duplicate or mismatched records must fail closed with stable findings.

P-20 must not infer relationships from amount, timestamp, text similarity, or proximity. No amount field is proposed for the evidence record because P-20 is not defining provider amount semantics or a new allocation ceiling.

## 3. Trust boundary — non-negotiable

A `SyntheticEvidenceRecord` is itself an invented, caller-supplied fixture object. Resolving an assertion to it proves only that the assertion references one matching object in the current synthetic snapshot.

It does **not** prove:
- that an external document or source record exists;
- authenticity, integrity, truth, completeness, freshness or legal admissibility;
- who created or supplied the fixture, or whether they had authority;
- that a bank, wallet, provider or institution recognizes the reference;
- that a payment settled or funds moved; or
- that any real-world evidence was independently verified.

No UI, external lookup, signature, actor identity, role, approval workflow, network access, provider integration, cryptographic trust claim or real-data processing is included.

## 4. Exact proposed implementation surface

Subject to founder approval, limit executable changes to:
- `12_SYNTHETIC_PROTOTYPE/allocation_models.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_engine.py` only if required to preserve complete snapshot fingerprinting and proposal/acceptance consistency
- `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

Documentation and test evidence may be added to:
- `12_SYNTHETIC_PROTOTYPE/P20_IMPLEMENTATION_REPORT.md`
- `12_SYNTHETIC_PROTOTYPE/P20_TEST_RESULTS.md`
- project status, decision log, change history and prototype README.

Do not modify settlement models/validators, unrelated product systems, the master blueprint, or the 12-system / 136-feature baseline.

## 5. Required invariants and adversarial tests

1. Evidence-record IDs are unique within a snapshot.
2. A reference resolves to exactly one record within the declared source namespace; duplicate matches are an error, not first-match-wins.
3. Assertion, evidence record, obligation, batch and line bindings agree exactly, including obligation record version and currency.
4. Missing evidence records, wrong types, malformed collections, duplicate identities and mismatched bindings fail closed.
5. Snapshot fingerprints include the complete ordered evidence-record state; changing, adding, removing or reordering records cannot silently preserve a stale proposal.
6. Historical allocation validation verifies that each stored assertion still resolves under the snapshot's evidence-record collection.
7. Request payload fingerprints continue to cover all assertion fields; any new persisted reference field must be included deterministically.
8. Exact replay, idempotency-key uniqueness, append-only correction lineage, P-15 multi-generation correction behavior, both amount ceilings and integer minor-unit arithmetic remain unchanged.
9. Evidence records cannot be mutated after construction.
10. Findings remain deterministic and contain no real personal or financial data.

Tests must include missing, duplicate, ambiguous, cross-namespace, cross-obligation, cross-batch, cross-line, currency-mismatch, stale-version, malformed-element, duplicate-ID, tampered-history, stale-proposal and exact-replay cases, plus all existing regression tests.

## 6. Migration and compatibility

The proposal must explicitly decide how existing synthetic fixtures and historical allocations acquire matching evidence records without weakening validation. No implicit auto-generation from arbitrary references is allowed. The preferred implementation is to update only synthetic test fixtures and constructors in the approved files, with deterministic invented record IDs and explicit fixture declarations.

If safe backward compatibility cannot be achieved without accepting unresolved references, reject the compatibility path and document a deliberate synthetic fixture migration. Do not silently grandfather unresolved historical assertions.

## 7. Verification gate

Before merge:
- run focused evidence-resolution tests;
- run the complete repository suite in GitHub Actions on the exact final PR head;
- inspect the exact-head run and job conclusion;
- perform a second-pass source and changed-file review;
- verify that prior P-13/P-15 invariants and P-17 controls remain intact;
- report exact commit SHA, run ID, test count and limitations.

Passing unit tests are not independent QA, security certification, legal/accounting approval or production-readiness evidence.

## 8. Explicit exclusions

P-20 does not authorize:
- real customer, merchant, bank, wallet, provider or payment data;
- imports, uploads, scraping, external evidence lookup or verification;
- persistence, database, filesystem storage, API, service, UI, authentication or multi-user operation;
- network, cloud, provider or partner integrations;
- actor identities, signatures, human approvals or expanded decision reasons;
- fee calculation, accounting, payment initiation, custody, settlement or funds movement;
- external pilot, public release or production deployment.

D-023 remains controlling: offline/local/in-memory invented synthetic data only.

## 9. Decision requested

Approve or reject this exact NXP-PROT-030 v0.1 proposal. No executable changes may begin until explicit founder approval is recorded in the decision log. If approved, implementation remains limited to the files and invariants above; any material scope change requires a revised proposal and renewed approval.
