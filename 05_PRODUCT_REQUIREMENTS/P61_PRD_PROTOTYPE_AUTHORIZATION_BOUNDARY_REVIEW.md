# P-61 — Business Model and PRD Authorization-Boundary Review

**Document ID:** NXP-PRD-002 v0.1  
**Date:** 19 December 2026  
**Review type:** Internal cross-document consistency review; documentation-only.

## 1. Finding

The business model and merchant-reconciliation PRD contained wording that could be read as treating the completed P-11 synthetic allocation-engine component as approval for, or implementation of, the merchant-facing reconciliation application prototype.

That interpretation would be incorrect. The P-11 engine is a limited offline/in-memory allocation component and test suite. The PRD describes a separate application with organization setup, users/roles, sales imports, provider-file imports, matching, exception handling, audit history and close-out reporting.

## 2. Correct authorization boundary

| Work product | Status | Authorization |
|---|---|---|
| P-11 synthetic allocation engine and tests | Implemented, merged, verified | D-027 approved this narrow synthetic-only scope; D-054 standing in-scope execution applies |
| Merchant-facing reconciliation PRD | Draft | Not approved for implementation |
| Merchant-facing synthetic application prototype | Not implemented | Requires separate founder scope approval |
| Real-data pilot | Not authorized | Requires counsel opinion, provider/data permissions, privacy/security controls, contracts and explicit owner approval |
| Production | Not authorized | Requires all pilot gates plus operational readiness and applicable approvals |

No UI, application backend, database, persistence, import pipeline, provider API or live integration is authorized by D-027's P-11 approval.

## 3. Corrections made

- Business model: clarified that its Gate B concerns the merchant-facing product prototype, not the P-11 allocation engine.
- PRD status: clarified that the document is not approved for merchant-facing product implementation.
- PRD release stages: separated the completed P-11 engine from the unapproved merchant-facing prototype.
- PRD acceptance criteria: relabelled them as criteria for a future merchant-facing synthetic prototype; they are not met by P-11.
- PRD dependencies: clarified that the merchant-facing prototype requires its own founder approval.
- Project status and decision log: updated to reflect the boundary.

## 4. Remaining evidence and decisions

- Stage 1 demand remains unvalidated; interviews are waived for now under D-013.
- Stage 2 source research and provider diligence preparation are complete, but no provider has been contacted and no API or merchant data right is confirmed.
- Stage 3 counsel brief is prepared, but no counsel has been contacted/retained and no legal opinion or NBE clarification exists.
- B2B subscription, first merchant segment, workflow priorities, supported data schemas, pricing, unit economics and the merchant-facing product scope remain provisional.

## 5. Limitations

This is an internal document-consistency review, not customer validation, product approval, legal advice, architecture approval, security review or implementation authorization. No executable files changed.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, provider integration, payment initiation, custody, settlement execution, funds movement, pilot or production.
