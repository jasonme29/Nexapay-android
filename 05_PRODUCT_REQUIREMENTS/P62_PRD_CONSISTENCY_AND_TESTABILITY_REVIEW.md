# P-62 — Merchant Reconciliation PRD Consistency and Testability Review

**Document ID:** NXP-PRD-003  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** INTERNAL DOCUMENTATION REVIEW — NO PRODUCT OR IMPLEMENTATION AUTHORIZATION  
**Reviewed artifact:** `05_PRODUCT_REQUIREMENTS/PRD_V0.1_MERCHANT_RECONCILIATION.md` (NXP-PRD-001 v0.1)  
**Controlling boundaries:** D-023, D-027, D-054 and D-081

## 1. Purpose and review boundary

This review checks the draft merchant-reconciliation PRD for internal consistency, stage-gate clarity, testability and alignment with the current project status. It is a desk-based internal review, not customer validation, legal advice, independent security review, accounting approval or architecture sign-off.

P-11 is a separate, completed synthetic allocation-engine component. D-027 does not authorize the merchant-facing organization/user/import/reconciliation application described by NXP-PRD-001. D-023 remains controlling: offline, local, in-memory, invented synthetic data only for the approved prototype; no real data, persistence, provider integration, payment initiation, custody, settlement execution, funds movement, pilot or production.

## 2. Review result

The PRD is directionally coherent as a candidate requirements draft. No finding justifies implementation or expands the approved scope. Four documentation clarifications are recommended before any future founder scope decision.

| Finding | Priority | Observation | Recommended disposition |
|---|---|---|---|
| P62-01 | MEDIUM | The term “P0” is defined as required for a synthetic prototype, while the PRD also contains broad merchant-facing organization, roles, import, audit and reconciliation workflows. Although P-61 says priorities do not authorize implementation, a reader could still confuse requirement priority with approval of a prototype stage. | Define P0/P1/P2 solely as relative requirement priority within the proposed product scope. State separately that no prototype stage is authorized and that only a distinct written scope decision can authorize a synthetic merchant-facing prototype. |
| P62-02 | MEDIUM | “MVP”, “synthetic prototype”, “merchant-facing PRD prototype” and “controlled pilot” are used across sections. P-61 clarifies the authorization boundary, but the terms are not collected into one unambiguous stage glossary. | Add a short glossary and stage table distinguishing (a) P-11 synthetic engine, already implemented; (b) merchant-facing synthetic application prototype, not authorized; (c) real-data pilot, not authorized; and (d) production, not authorized. Avoid calling the merchant-facing prototype an MVP before scope approval. |
| P62-03 | LOW | NFR-007 calls the 100,000-record / 95th-percentile / under-two-second target a “synthetic prototype target”. Since the merchant-facing prototype is not authorized and no test environment or workload profile is defined, this can be mistaken for an approved delivery commitment. | Recast it as a provisional performance hypothesis for a future, separately authorized prototype. Require a documented hardware/runtime/workload profile and measured baseline before treating it as an acceptance threshold. |
| P62-04 | LOW | Section 16 says the next milestone after approval is Stage 6 user journeys and Stage 7 UX/UI, while the repository already contains draft Stage 6 and Stage 7 artifacts and the project status marks them prepared. | Replace the stale sequencing statement with a reference to review/update of existing Stage 6–7 drafts after the relevant scope gate. Do not imply that their existence or review authorizes implementation. |

## 3. Positive controls confirmed

The draft appropriately:
- distinguishes transaction status from settlement status;
- preserves source values and provenance;
- requires explainable deterministic matching and human review for ambiguity;
- prohibits amount/time-only definitive matching;
- separates gross, fees, net, refunds, reversals and settlement amounts;
- avoids custody, payment initiation, wallet, acquiring and other regulated product functions in the proposed first wedge;
- separates P-11 from the merchant-facing PRD prototype;
- keeps real-data pilot and production behind independent legal, provider, privacy, security and operational gates;
- preserves the 12-system / 136-feature master blueprint.

These are document-level observations only; they do not establish that any control is implemented or independently verified.

## 4. Testability recommendations

Before a future synthetic application prototype is separately authorized, convert each accepted requirement into a traceable test case with:
1. requirement ID and exact blueprint feature mapping (or explicit supporting-requirement designation);
2. actor, preconditions, synthetic fixture and operation;
3. expected observable result and failure behavior;
4. authorization/tenant boundary where applicable;
5. audit event and source-provenance expectation;
6. deterministic repeatability and negative/adversarial cases.

Do not infer missing provider schemas, fee semantics, settlement finality, legal roles, retention periods or matching tolerances. Keep unresolved semantics as explicit review states until supported by authoritative evidence and specialist decisions.

## 5. Scope and decision requested

This review authorizes no code, UI, application, imports, database, persistence, API, network access, provider integration, real-data handling, pilot or production.

Recommended next action: make the four bounded wording clarifications in NXP-PRD-001 and reconcile its stage references with the existing Stage 6–7 drafts. This remains documentation-only and does not approve the PRD or merchant-facing prototype.

Any later merchant-facing synthetic prototype requires a separate explicit founder scope decision. Real-data pilot and production remain separate gates. D-023 and D-081 remain controlling.
