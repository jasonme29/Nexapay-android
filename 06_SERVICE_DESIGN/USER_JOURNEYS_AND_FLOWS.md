# NEXAPAY — Stage 6: User Journeys and Flows

**Document ID:** NXP-SD-001  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** DRAFT FOR FOUNDER REVIEW  
**Related PRD:** `05_PRODUCT_REQUIREMENTS/PRD_V0.1_MERCHANT_RECONCILIATION.md`

## 1. Purpose and boundary

This document translates PRD v0.1 into service-level journeys for the proposed merchant reconciliation wedge. It is a design artifact, not implementation authorization. It does not approve a synthetic prototype, real-data processing, provider integration, money movement or production deployment.

The design preserves the complete NEXAPAY long-term vision and all 12 systems / 136 feature IDs in the master blueprint. The proposed merchant workflow is only a candidate first wedge.

## 2. Actors

- **Owner:** organization-level administration, locations, invitations, permissions and close-out oversight.
- **Operator:** records or imports sales and handles assigned operational exceptions.
- **Accountant:** imports authorized datasets, reconciles, investigates and exports.
- **Read-only manager/auditor:** views permitted reports and audit history.
- **System:** validates files, normalizes data, applies versioned deterministic rules and records audit events. It does not make legal, fraud or settlement determinations.

## 3. Service principles

1. Always identify whose record is being shown: merchant-recorded or provider-reported.
2. Preserve source data; normalized values and calculated matches are separate derived records.
3. Preview before committing imports.
4. Never silently convert ambiguity into a confirmed match.
5. Show why each exception exists and what action is available.
6. Separate transaction status from settlement status.
7. Make every consequential action attributable and auditable.
8. Design for interrupted connectivity and low bandwidth without implying offline financial truth.
9. Never ask for bank/wallet passwords, PINs or OTPs.
10. Synthetic data only until separate gates are passed.

## 4. Journey 1 — Organization setup

**Trigger:** business owner wants to configure a workspace.

1. Owner opens setup and sees a plain-language explanation of what the product does and does not do.
2. Owner creates organization using minimum necessary business information.
3. Owner creates a location and sets business-day start/timezone.
4. Owner invites a team member or creates a permitted account.
5. Owner assigns a role and reviews a concise permission summary.
6. System confirms setup and records audit events.

**Success:** owner can see organization, location and current members.  
**Failure/recovery:** duplicate organization name is not treated as identity proof; invalid timezone is explained; invitation failure can be retried without duplicate membership.  
**Trust cue:** explicit statement that NEXAPAY is not holding or moving the business's money.

## 5. Journey 2 — Sales data import

**Trigger:** operator/accountant has a merchant-owned sales export or uses manual entry.

1. Select location and business date/shift.
2. Select manual entry or CSV import.
3. Download the documented template if needed.
4. Select file; validate file type and size.
5. Preview parsed rows, totals, rejected rows and warnings.
6. Resolve errors or cancel.
7. Confirm import.
8. Show completion summary, import ID and source provenance.

**Target success behavior, only if a future merchant-facing synthetic application prototype is separately authorized:** the source batch is represented with immutable provenance and valid synthetic records are available for reconciliation. This is a proposed journey outcome, not a current import or storage capability.  
**Failure/recovery:** interrupted upload resumes or restarts safely; duplicate file is detected; changed schema is rejected with a clear explanation.  
**Do not:** silently skip invalid rows or alter original values.

## 6. Journey 3 — Synthetic provider data import

**Trigger:** a synthetic provider fixture is available for a future merchant-facing application prototype test, but this journey remains dormant unless that prototype receives separate written founder authorization.

1. Select the clearly marked synthetic source format.
2. Review a persistent “SYNTHETIC TEST DATA — NOT REAL PAYMENT DATA” label.
3. Upload fixture.
4. Preview source fields, date range, record count, parsing warnings and totals.
5. Confirm import.
6. Show source batch and normalized fields side by side.

**Success:** synthetic source records are traceable to fixture and parser version.  
**Failure/recovery:** unsupported schema is rejected; no silent field guessing.  
**Boundary:** this journey is disabled unless synthetic prototype authorization is separately granted.

## 7. Journey 4 — Run reconciliation

1. User selects organization/location, business date range and available source batches.
2. System checks that sources overlap sufficiently and currencies are compatible.
3. System displays the selected rule version and matching policy summary.
4. User confirms run.
5. System runs deterministic matching.
6. Results page shows matched, unmatched and exception totals separately.
7. Each match can be expanded to show source records and exact matching rationale.
8. Ambiguous candidates remain in review; they are not presented as confirmed.

**Success:** reproducible run with clear provenance, totals and exceptions.  
**Failure/recovery:** invalid source combination is blocked with a reason; retry with same inputs/rule version is idempotent.

## 8. Journey 5 — Investigate and resolve exception

1. User opens exception from queue or report.
2. Detail view shows exception category, reason, source records, timestamps and source status.
3. User reviews available evidence.
4. User selects a controlled resolution code and adds an optional note.
5. User chooses an allowed state: Open, Acknowledged, Pending external confirmation, Resolved, or Not an issue.
6. System previews the state change and confirms actor/time.
7. System records a resolution event; original imported records remain unchanged.

**Success:** exception state and rationale are traceable.  
**Failure/recovery:** permission revoked mid-task; save is denied and unsaved note is not falsely reported as saved.  
**Boundary:** user resolution is an internal workflow annotation, not confirmation from a bank/provider.

## 9. Journey 6 — Daily close-out

1. Owner/accountant selects business location and date.
2. System checks source coverage and freshness.
3. Summary separates merchant-recorded sales, provider-reported transactions, provider-reported settlement, fees, refunds/reversals and unresolved exceptions.
4. User reviews all warnings and unresolved amounts.
5. User may mark the internal close-out as Reviewed/Closed with an optional note, or leave it Open.
6. System generates a versioned report with as-of times, filters and source references.
7. Later imports or corrections create a new version/reconciliation run; prior report remains traceable.

**Success:** business has a clear internal close-out snapshot.  
**Important wording:** “Closed” means the merchant closed its internal review, not that every payment has settled.

## 10. End-to-end service blueprint

| Stage | User action | Interface response | System work | Evidence / control |
|---|---|---|---|---|
| Configure | Create org/location/users | Guided setup and permission summary | Validate and persist scoped records | Audit events |
| Prepare | Select sales/provider file | Template and file requirements | File validation | File hash, parser version |
| Preview | Review rows and totals | Accepted/rejected rows, warnings | Parse and normalize in staging | No final import before confirmation |
| Import | Confirm | Import result and provenance | Idempotent commit | Source snapshot and audit |
| Reconcile | Select batches/rules | Preview run configuration | Deterministic matching | Rule version and run ID |
| Investigate | Open exception | Explainable source comparison | Load linked records | Read authorization |
| Resolve | Add reason/note | Confirmation of internal status | Append resolution event | Actor/time/before-after |
| Close | Review and close | Versioned report | Aggregate from selected sources | Source freshness and audit |

## 11. Cross-cutting states

- **Loading:** action is in progress; prevent duplicate submission.
- **Empty:** explain what is missing and the next safe action.
- **Partial:** distinguish successfully processed items from rejected/unfinished items.
- **Stale:** show last import time and warn that source may be incomplete.
- **Permission denied:** explain that access is restricted; do not reveal protected record details.
- **Offline/interrupted:** preserve safe draft state where feasible; do not claim a server-side action completed until confirmed.
- **Error:** provide a human-readable reason, recovery action and support reference; never expose stack traces or secrets.

## 12. Open design questions

1. Which business-day/timezone defaults are appropriate for Ethiopian merchants?
2. Should first-run experience start with manual entry or template import?
3. What exact source formats are supportable from verified public/provider documentation?
4. Which interface language should be default: Amharic, Afaan Oromo or English?
5. What minimum business profile fields are necessary?
6. Is a close-out “reviewed” action sufficient, or is a separate “closed” state needed?

No assumption above is validated by merchant interviews; interviews remain waived under D-013.
