# P-19 — Synthetic Evidence Assertion Contract Clarification

**Document ID:** NXP-PROT-029  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** DOCUMENTATION MILESTONE — CONTRACT CLARIFICATION  
**Baseline:** P-18 review, NXP-PROT-028 v0.1; P-17 merged implementation  
**Scope:** Clarify the meaning and limits of synthetic allocation evidence assertions and the current decision-reason contract. No executable changes.

## 1. Purpose

P-19 resolves a documentation ambiguity identified by P-18: the current allocation engine binds a caller-supplied assertion to selected synthetic records, but it does not independently verify the evidence referred to by that assertion. This document defines what current acceptance does and does not mean, records the current decision vocabulary, and lists the prerequisites that would have to be addressed before any future real-data evidence workflow could be considered.

This is a contract clarification for the existing synthetic prototype. It does not change the data model, runtime behavior, accepted outcomes, or authorization boundary.

## 2. Normative meaning of the current assertion

For the current prototype, an `EvidenceAssertion` is a caller-supplied synthetic declaration used to express an asserted relationship between a particular obligation and settlement line within a selected synthetic snapshot.

The current engine checks the assertion's modeled bindings against the selected synthetic records, including:
- obligation identifier;
- settlement batch identifier;
- settlement line identifier;
- source namespace;
- currency;
- the existing obligation record version; and
- the supported assertion basis and reference field types as enforced by the current implementation.

The exact enforced fields are those represented and validated by the merged P-17 implementation. This document does not imply that a settlement-line source record version exists; the current model has no such field.

**An accepted result means only:** “The synthetic allocation was accepted under the prototype's rules based on a caller-supplied assertion whose modeled bindings matched the selected synthetic snapshot.”

It does not mean that a payment, transfer, settlement, or real-world transaction occurred.

## 3. Opaque reference and trust boundary

The `evidence_reference` value is currently opaque to the engine. It is not resolved against a separately modeled evidence object, and the engine does not establish that the reference points to an existing record.

The prototype does not establish:
- existence, authenticity, integrity, truth, completeness, or freshness of external evidence;
- who created, supplied, reviewed, or approved the assertion;
- whether that person or system had authority to make the assertion;
- whether a source institution or provider recognizes the reference;
- whether the asserted transaction actually settled or funds moved; or
- whether a disputed or corrected source record should supersede the assertion.

Consequently, the assertion is not independent corroboration, provider verification, a cryptographic proof, a human approval record, or an audit attestation. Do not describe it as “verified payment evidence,” “confirmed transaction,” or equivalent.

## 4. Current decision-reason contract

The current `AllocationDecisionReason` vocabulary is finite and contains exactly one permitted value: `explicit_evidence`.

For this prototype, that value means only that the caller supplied the explicit synthetic assertion required by the current contract. It does not identify an authenticated actor, prove authority, represent a reviewer role, encode a legal basis, or assert an external verification method.

No additional enum values, free-form reason strings, reviewer notes, override pathways, or implicit defaults are introduced by P-19. Any future expansion must define each value's precise semantics, permitted actor/authority context, validation rules, history/fingerprint impact, and adversarial tests in a separately reviewed proposal.

## 5. Evidence provenance and binding requirements for a future design

Before any future proposal could process real financial or personal data, it would need to define and obtain approval for at least:

1. **Evidence object:** a typed, independently addressable source-evidence record, with stable identity and explicit source-system semantics.
2. **Provenance:** source institution/system, acquisition channel, timestamps, source record identifiers, and transformation history.
3. **Integrity and authenticity:** appropriate verification of origin and tamper detection; cryptographic controls only where their key lifecycle and trust model are specified.
4. **Actor and authority:** authenticated actor identity, role, delegated authority, separation of duties, and accountable human review where required.
5. **Binding contract:** deterministic mapping from evidence to obligation, settlement batch/line, currency, amount semantics, source versions, and correction/reversal state.
6. **Freshness and lifecycle:** duplicate handling, stale evidence, source corrections, revocation, disputes, reversals, and supersession behavior.
7. **Auditability:** append-only decision history, reproducible decisions, access logging, review/override records, and investigation support.
8. **Privacy and security:** data minimization, lawful basis, access controls, encryption, retention/deletion, incident handling, and data-location analysis.
9. **Operational and legal controls:** provider contracts and permissions, reconciliation responsibilities, escalation processes, and qualified Ethiopian legal/privacy, accounting, security, and operational review.
10. **Independent validation:** documented test evidence and independent specialist review appropriate to the risk before any external use.

This list is a set of future design questions and prerequisites, not a claim that any such controls exist today.

## 6. Contract invariants retained

P-19 does not weaken or reinterpret existing synthetic safeguards:
- caller-supplied findings or assertions do not replace engine validation;
- proposal metadata and fingerprints continue to be recomputed/validated under existing rules;
- accepted allocation history remains append-only;
- obligation record-version provenance remains checked as currently implemented;
- historical idempotency-key uniqueness and payload-fingerprint checks remain in force;
- correction lineage and both explicit amount ceilings remain enforced;
- integer minor-unit arithmetic and currency isolation remain unchanged;
- malformed inputs and structurally invalid snapshots continue to fail closed.

P-19 makes no claim beyond the reviewed source and existing automated tests.

## 7. Explicit exclusions and authorization boundary

P-19 changes documentation only. It does not authorize or implement:
- real customer, merchant, bank, wallet, provider, or payment data;
- imports, uploads, scraping, or external evidence lookup/verification;
- databases, filesystems, persistence, APIs, services, UI, authentication, or multi-user operation;
- network access, cloud hosting, provider connections, or partner integrations;
- new decision reasons, evidence objects, actor identities, signatures, or approval workflows;
- fees, accounting, payment initiation, custody, settlement, or funds movement;
- external pilot, public release, or production deployment.

D-023 remains controlling: offline/local/in-memory invented synthetic data only. All 12 NEXAPAY systems and 136 feature IDs remain preserved.

## 8. Completion and next gate

P-19 is complete as a documentation clarification when this contract and its limitations are recorded in project control and merged. The next substantive step should be selected from the remaining authorized synthetic-only work or a separately scoped proposal. Any change to executable behavior, evidence semantics, data scope, or trust boundary requires a new proposal and explicit founder approval.

This document is not independent QA, legal advice, accounting advice, security certification, provider validation, or production-readiness approval.
