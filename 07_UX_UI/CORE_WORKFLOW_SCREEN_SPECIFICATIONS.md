# NEXAPAY — Core Workflow Screen Specifications

**Document ID:** NXP-UI-003  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** DRAFT FOR FOUNDER REVIEW

## 1. Import wizard

### Step 1 — Choose source
- Select “Sales records” or “Provider records”.
- Provider-record path is disabled unless a supported, authorized source is available; synthetic test environment must be clearly identified.
- Show supported file format and template link.

### Step 2 — Upload
- Drag/drop and browse.
- Display allowed file types, maximum file size and privacy reminder.
- Progress indicator with cancel option.
- Do not imply upload success until server confirms it.

### Step 3 — Preview
- File name, file hash/duplicate warning, declared date range and source label.
- Accepted row count, rejected row count, warnings and total amount.
- Table preview with row number, parsed fields and validation result.
- Show raw/source value separately from normalized value where relevant.
- User can cancel or return to upload.

### Step 4 — Confirm
- Summarize what will be imported.
- Explicit checkbox/confirmation that the user is authorized to provide the data.
- Primary action “Confirm import”.
- Secondary action “Cancel”.
- Prevent double submission.

### Step 5 — Result
- Imported / rejected counts.
- Import ID, source, timestamp and parser version.
- Download rejected-row report if permitted.
- Link to import detail.

## 2. Reconciliation setup

Required fields:
- Organization and location (inherited from current context).
- Business date/date range.
- Sales batch selection.
- Provider dataset selection.
- Currency compatibility status.
- Rule version / matching policy summary.

Before run:
- Show record counts and source freshness.
- Warn when datasets have incomplete or mismatched coverage.
- Block incompatible currencies and unsupported source combinations.
- Explain that ambiguous candidates will not be automatically confirmed.

Primary action: “Run reconciliation”.  
Secondary action: “Cancel”.

## 3. Reconciliation results

Header:
- Run ID.
- Location and period.
- Run timestamp.
- Source batches.
- Matching rule version.

Summary:
- Confirmed exact matches.
- Unmatched merchant sales.
- Unmatched provider records.
- Ambiguous candidates.
- Amount mismatches.
- Fees/refunds/reversals where represented in source.

Result table columns:
- Match/exception reference.
- Merchant record reference.
- Provider record reference.
- Merchant amount (ETB).
- Provider amount (ETB).
- Time difference.
- Result state.
- Matching rationale.
- Action.

Do not show a confidence percentage for deterministic rules. Show the exact criteria used.

## 4. Exception queue

Filters:
- Location.
- Business date.
- Exception category.
- Internal workflow state.
- Assigned user.
- Age.

List row:
- Category label.
- Short reason.
- Source references.
- Amount/currency where relevant.
- Age / first detected.
- Internal state.
- Assignee.
- “Open” action.

Default sorting: oldest unresolved or policy-priority first. Priority must not be represented as a fraud score.

## 5. Exception detail

Sections:
1. Exception summary and why it was raised.
2. Merchant source record.
3. Provider source record (if present).
4. Original values and normalized values.
5. Timeline and source freshness.
6. Notes and resolution history.
7. Available internal workflow actions.

Resolution action:
- Select reason code.
- Add note (optional except “Other”).
- Choose allowed internal state.
- Preview change.
- Confirm.

Persistent note: “This updates NEXAPAY's internal review record only. It does not change provider records or confirm settlement.”

## 6. Daily close-out report

Top:
- Organization/location.
- Business date.
- Report version.
- Generated timestamp.
- Source freshness and coverage warning.

Sections:
- Merchant-recorded sales.
- Provider-reported transactions.
- Provider-reported settlement, only if present in authoritative source.
- Matched / unmatched / ambiguous totals.
- Fees / refunds / reversals.
- Unresolved exceptions.
- Data limitations and notes.

Actions:
- Export CSV.
- Mark reviewed.
- Close internal review (only if permitted).
- Reopen with reason, if role permits.

Always state: “Closed” means the merchant has completed an internal review; it does not guarantee provider settlement.

## 7. Shared interaction patterns

- Use confirmation dialogs for import commit, reconciliation run and close-out.
- Use inline errors for field-level validation.
- Use persistent banners for missing or stale data.
- Use toasts only for brief confirmation; important failures remain visible on screen.
- Disable duplicate submission while an action is pending.
- Maintain filter/context when navigating into a record and back.
- Keep keyboard focus in dialogs and return focus to trigger on close.
- Provide visible labels for icon-only controls or avoid icon-only controls.

## 8. Illustrative synthetic data

Any visual mockup or future test fixture must use clearly fictitious names and values. Do not use real merchant statements, customer identifiers, phone numbers, bank account details or payment credentials.
