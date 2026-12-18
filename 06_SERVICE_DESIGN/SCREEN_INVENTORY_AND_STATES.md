# NEXAPAY — Screen Inventory and Interaction States

**Document ID:** NXP-SD-002  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** DRAFT FOR FOUNDER REVIEW  
**Related PRD:** NXP-PRD-001

## 1. Scope

Candidate responsive web application for merchant owners, operators and accountants. This inventory is for service design only. No visual design, frontend code, prototype or implementation is authorized by this document.

## 2. Navigation model

Primary navigation:
1. Overview
2. Sales
3. Imports
4. Reconciliation
5. Exceptions
6. Close-out reports
7. Team & access (owner only)
8. Settings / audit history (permission controlled)

Persistent context:
- Organization and location selector.
- Business date/range selector.
- Data freshness indicator where provider data is shown.
- Environment banner: “Synthetic test environment” when applicable.

## 3. Screen inventory

| ID | Screen | Primary roles | Main purpose | Key actions |
|---|---|---|---|---|
| SD-S01 | Welcome / product boundary | All | Explain service and limitations | Continue |
| SD-S02 | Sign in / recovery | All | Authenticate securely | Sign in, recover |
| SD-S03 | Organization setup | Owner | Create business workspace | Create organization |
| SD-S04 | Location setup | Owner | Configure business-day and location | Add/edit location |
| SD-S05 | Team & roles | Owner | Manage access | Invite, change role, revoke |
| SD-S06 | Overview dashboard | Owner, accountant, manager | Show current close-out state | Open workflow |
| SD-S07 | Sales batches | Operator, accountant | Browse sales sources | Create, import, inspect |
| SD-S08 | Manual sales entry | Operator, accountant | Enter expected sales | Save draft, submit |
| SD-S09 | CSV import wizard | Operator, accountant | Preview and import records | Upload, validate, confirm |
| SD-S10 | Provider import wizard | Accountant, owner | Import authorized/synthetic records | Select source, preview, confirm |
| SD-S11 | Import detail | Operator, accountant, owner | Inspect source provenance and errors | Review rows, export errors |
| SD-S12 | Reconciliation setup | Accountant, owner | Choose datasets and rule version | Preview, run |
| SD-S13 | Reconciliation results | Accountant, owner, manager | Review totals and matches | Filter, inspect, export |
| SD-S14 | Match detail | Accountant, read-only | Explain source linkage | View evidence |
| SD-S15 | Exception queue | Operator, accountant, owner | Prioritize exceptions | Filter, assign, open |
| SD-S16 | Exception detail | Operator, accountant, owner | Investigate and annotate | Add note, change internal state |
| SD-S17 | Close-out review | Owner, accountant | Review daily totals and warnings | Mark reviewed/close |
| SD-S18 | Report detail/export | Owner, accountant, manager | View versioned close-out | Export CSV |
| SD-S19 | Audit history | Owner, auditor | Trace material actions | Filter, inspect |
| SD-S20 | Settings / data controls | Owner | Configure preferences and lifecycle requests | Update, request export/deletion |

## 4. Screen-level content requirements

### Overview
- Selected location and business date.
- Sales source coverage.
- Provider import freshness/as-of time.
- Matched/unmatched/exception counts and amounts.
- Transaction status and settlement status in separate panels.
- No fabricated live balances or “money received” claims.

### Import wizard
- File type and size limits.
- Source name and declared date range.
- Preview totals and row-level errors.
- Duplicate-file warning.
- Clear cancel/back path.
- Explicit confirmation before commit.
- No raw sensitive details in logs or analytics.

### Reconciliation results
- Run ID, date range, source batches, rule version and generated time.
- Separate counts/totals for confirmed matches, unmatched, ambiguous and exceptions.
- Match rationale and source references.
- Distinguish “provider-reported” from “merchant-recorded.”
- Never use color as the only status signal.

### Exception detail
- Type, severity/age indicator, reason raised.
- Linked source records and permitted fields.
- Original values alongside normalized values.
- Controlled reason code and note.
- Internal status clearly labeled as internal review status.
- Explicit warning that a note does not alter provider records.

### Close-out
- Merchant-recorded sales.
- Provider-reported transactions.
- Provider-reported settlement totals, only when supplied by source.
- Fees, refunds and reversals.
- Unmatched/ambiguous/unresolved items.
- Source freshness and missing coverage warnings.
- Version and as-of timestamp.
- “Closed” label qualified as internal business review.

## 5. Standard interaction states

Every data screen must define:
- Initial loading.
- Empty/no data.
- Populated.
- Filtered no-results.
- Validation error.
- Partial success.
- Server/network failure.
- Permission denied.
- Stale source data.
- Offline/interrupted action.
- Duplicate submission/retry.
- Destructive action confirmation where relevant.

## 6. Import state machine

```mermaid
stateDiagram-v2
    [*] --> Draft
    Draft --> Uploading
    Uploading --> Validating
    Uploading --> Failed
    Failed --> Uploading: Retry
    Validating --> PreviewReady
    Validating --> Rejected: Unsupported or unsafe file
    PreviewReady --> Confirmed: User confirms
    PreviewReady --> Cancelled
    Confirmed --> Imported
    Confirmed --> Failed: Commit failure
    Imported --> [*]
    Rejected --> [*]
    Cancelled --> [*]
```

A failed commit must be safe to retry and must not create duplicate source records.

## 7. Exception state machine

```mermaid
stateDiagram-v2
    [*] --> Open
    Open --> Acknowledged
    Open --> PendingExternal
    Acknowledged --> PendingExternal
    PendingExternal --> Acknowledged
    Open --> Resolved
    Acknowledged --> Resolved
    PendingExternal --> Resolved
    Open --> NotAnIssue
    Acknowledged --> NotAnIssue
    PendingExternal --> NotAnIssue
    Resolved --> Open: Reopen with reason
    NotAnIssue --> Open: Reopen with reason
```

State changes require authorization and append an immutable resolution event. “Resolved” is an internal workflow state, not a provider confirmation.

## 8. Reconciliation run state machine

```mermaid
stateDiagram-v2
    [*] --> Draft
    Draft --> Validating
    Validating --> Ready
    Validating --> Blocked
    Blocked --> Draft: Change inputs
    Ready --> Running
    Running --> Completed
    Running --> Failed
    Failed --> Running: Safe retry
    Completed --> [*]
```

A run must retain its inputs, rule version and deterministic output. Corrections create a new run rather than rewriting prior results.

## 9. Responsive and low-bandwidth behavior

- Prioritize compact tables and server-side pagination.
- Avoid large chart libraries and decorative media in the first release.
- Keep import preview usable on mobile with row detail cards as an alternative to wide tables.
- Make upload progress visible and handle interrupted connections safely.
- Do not cache sensitive records in shared-device persistent storage by default.
- Clearly distinguish locally saved draft from server-confirmed action.
- Support keyboard navigation and readable text sizes.

## 10. Content and localization

- Use plain language, not payment-industry jargon without explanation.
- Keep source-provider terminology visible alongside normalized labels.
- Prepare translation keys for Amharic, Afaan Oromo and English; do not hard-code interface text.
- Keep amounts formatted with explicit currency code and locale-aware separators.
- Do not infer currency solely from language or location.
- Tigrinya remains part of the long-term blueprint, but initial release language scope remains undecided.

## 11. Not designed yet

- High-fidelity visual design and design tokens.
- Final brand identity.
- Final responsive breakpoints.
- Exact provider schemas and connector screens.
- Native Android/iOS application.
- AI assistant interface.
- Consumer wallet or other long-term NEXAPAY product systems.

These are intentionally excluded from this Stage 6 service-design draft.
