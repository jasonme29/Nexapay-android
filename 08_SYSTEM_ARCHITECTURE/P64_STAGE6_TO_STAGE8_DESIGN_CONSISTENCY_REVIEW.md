# P-64 — Stage 6–8 Design Consistency Review

**Document ID:** NXP-DES-002  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** INTERNAL DOCUMENTATION REVIEW — NO IMPLEMENTATION AUTHORIZATION  
**Reviewed artifacts:** NXP-SD-001 (Stage 6), NXP-UI-001 (Stage 7), NXP-ARCH-001 (Stage 8), with NXP-PRD-001 v0.1 as the requirements reference  
**Controlling decisions:** D-023, D-027, D-081 and D-082

## 1. Purpose and boundary

This is an internal desk review for consistency between the merchant-reconciliation PRD and the existing Stage 6–8 service-design, UX/UI and architecture drafts. It is not customer validation, usability testing, architecture approval, legal advice, security certification or permission to implement.

P-11 is the separately approved and completed offline/in-memory synthetic allocation engine. The merchant-facing application prototype remains unapproved. Real-data processing, persistence, provider integration, payment initiation, custody, settlement execution, funds movement, pilot and production remain outside authorization.

## 2. Findings

| Finding | Priority | Observation | Recommended disposition |
|---|---|---|---|
| P64-01 | MEDIUM | Stage 8 section 1 and its current-decision statement use broad wording such as “a functioning or synthetic-data prototype” and “No code, prototype”. In the current repository state, P-11 is an implemented synthetic engine, while only the separate merchant-facing application prototype is unapproved. The architecture draft could be read as contradicting the verified P-11 state. | Explicitly distinguish the completed P-11 synthetic engine from the unapproved merchant-facing synthetic application prototype. State that Stage 8 does not authorize the latter or any production work. |
| P64-02 | MEDIUM | Stage 7 financial-content rules and checklist say to always show ETB. The PRD requires explicit currency and currency isolation, while Stage 8 says currency must be configurable. A universal ETB display rule could mislabel any non-ETB source record. | Require the actual source/record currency code to be shown for every amount; ETB is the expected initial-market currency, not a hardcoded display substitute. Preserve explicit currency-mismatch handling. |
| P64-03 | LOW | Stage 6 Journey 3 is triggered by a fixture “during approved prototype testing”. The journey later says it is disabled unless prototype authorization is separately granted. Since the merchant-facing prototype is currently unapproved, the trigger can be more explicit. | State that this journey is dormant and may be enabled only after a separate written authorization for the merchant-facing synthetic application prototype. |
| P64-04 | LOW | Stage 6 Journey 2 describes a source batch as stored after import, without repeating that the flow is a proposed future design and not an implemented or authorized capability. The document's overall boundary is clear, but the individual journey could be quoted out of context. | Qualify the success state as a target behavior only for a future, separately authorized synthetic application prototype; no current storage/import capability is implied. |

## 3. Controls confirmed

The reviewed artifacts consistently:
- distinguish merchant-recorded facts from provider-reported data;
- separate transaction status, settlement status and internal close-out status;
- preserve source provenance and avoid silently rewriting source values;
- require human review for ambiguous matching and prohibit false settlement claims;
- treat the design and architecture documents as drafts rather than implementation approvals;
- preserve the full 12-system / 136-feature NEXAPAY vision.

The Stage 7 palette's WCAG 2.2 AA contrast requirement remains an unverified acceptance gate, not a conformance claim. Localization, keyboard access, mobile table alternatives and other design checklist items remain untested.

## 4. Recommended next action

Apply the four bounded documentation clarifications to the Stage 6, Stage 7 and Stage 8 artifacts, then perform a second-pass cross-document check. No executable code, UI, backend, schema, persistence, network access, provider integration or live-data work is needed or authorized.

D-023, D-027, D-081 and D-082 remain controlling. No later product stage is authorized by this review.
