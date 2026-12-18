# NEXAPAY — Merchant Dashboard Wireframe Specification

**Document ID:** NXP-UI-002  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** DRAFT FOR FOUNDER REVIEW  
**Target:** Desktop merchant workspace; responsive adaptation documented separately

## 1. Screen purpose

Give a business owner or accountant an honest snapshot of the selected location's daily close-out progress: what the merchant recorded, what imported provider records report, what has been matched and what still needs review.

This is not a banking dashboard and must not display NEXAPAY-held funds or imply live account aggregation.

## 2. Desktop frame

Suggested viewport for design review: 1440 × 900 px.

```text
┌──────────────────────────────────────────────────────────────────────────────┐
│ NEXAPAY       [Organization ▼] [Location ▼] [Business date ▼]   Help  User ▼ │
├───────────────────┬──────────────────────────────────────────────────────────┤
│ OVERVIEW          │ Overview                                                 │
│                   │ Daily close-out · 18 Dec 2026                            │
│ Sales             │ [Source freshness: Provider file imported 17:42]         │
│ Imports           │                                                          │
│ Reconciliation    │ ┌─────────────┐ ┌─────────────┐ ┌─────────────┐ ┌───────┐│
│ Exceptions        │ │ Sales       │ │ Provider    │ │ Matched     │ │Needs  ││
│ Close-out reports │ │ recorded    │ │ reported    │ │ records     │ │review ││
│                   │ │ ETB 84,500  │ │ ETB 79,200  │ │ ETB 72,000  │ │  12   ││
│ ───────────────   │ │ Merchant    │ │ Imported    │ │ Determin.  │ │Items  ││
│ TEAM & SETTINGS   │ └─────────────┘ └─────────────┘ └─────────────┘ └───────┘│
│ Team & access     │                                                          │
│ Audit history     │ ┌─────────────────────────────┐ ┌──────────────────────┐ │
│ Settings          │ │ Reconciliation summary      │ │ Needs attention      │ │
│                   │ │                             │ │                      │ │
│                   │ │ Matched             72,000  │ │ 5 unmatched sales    │ │
│                   │ │ Unmatched sales      8,500  │ │ 3 amount mismatches  │ │
│                   │ │ Unmatched provider   7,200  │ │ 2 possible duplicates│ │
│                   │ │ Fees / refunds       ...    │ │ 2 pending settlement│ │
│                   │ │                             │ │ [Review exceptions]  │ │
│                   │ │ [Open reconciliation]       │ │                      │ │
│                   │ └─────────────────────────────┘ └──────────────────────┘ │
│                   │                                                          │
│                   │ ┌──────────────────────────────────────────────────────┐ │
│                   │ │ Recent activity                                      │ │
│                   │ │ 17:42 Provider file imported       by Accountant    │ │
│                   │ │ 17:50 Reconciliation completed     by Accountant    │ │
│                   │ │ 18:03 2 exceptions acknowledged    by Operator      │ │
│                   │ └──────────────────────────────────────────────────────┘ │
└───────────────────┴──────────────────────────────────────────────────────────┘
```

**Important:** all figures above are illustrative synthetic examples only. They must never appear as real user data in a live environment.

## 3. Layout anatomy

### A. Top context bar
- Product wordmark (working name only).
- Organization selector.
- Location selector.
- Business-date selector.
- Help/support entry.
- Current user menu.

Changing organization/location/date must update the entire page context and reset invalid filters safely.

### B. Sidebar
- Overview.
- Sales.
- Imports.
- Reconciliation.
- Exceptions.
- Close-out reports.
- Divider.
- Team & access.
- Audit history.
- Settings.

Show active section with text, icon and background/edge treatment. Do not rely on color alone.

### C. Page header
- Page title “Overview”.
- Selected business date and location.
- Source freshness line with exact as-of timestamp.
- Primary action: “Run reconciliation” only when eligible source datasets exist.
- Secondary action: “Import records”.

### D. Summary metrics
Four cards:
1. **Sales recorded** — sum from merchant sales dataset.
2. **Provider-reported** — sum from imported provider dataset, with source label.
3. **Matched** — total of deterministic confirmed matches only.
4. **Needs review** — count of unresolved exceptions, not a monetary balance.

Each amount card must include source/context caption. Clicking a card filters or navigates to supporting records.

### E. Reconciliation summary
- Matched totals.
- Unmatched sales.
- Unmatched provider records.
- Ambiguous candidates.
- Fees and refunds/reversals where available.
- Link to detailed reconciliation run.

Avoid a donut chart as the only way to understand reconciliation. Exact values and labels must remain visible.

### F. Needs attention
List the highest-priority open exceptions by type and age. Do not use a fraud label. Each row shows:
- Exception type.
- Record reference (masked/limited as appropriate).
- Amount and ETB.
- Age.
- Current internal workflow state.
- “Review” action.

### G. Recent activity
Show audit-friendly activity summary with actor, action and time. The activity feed is not a substitute for full audit history.

## 4. Dashboard states

### First-time / no data
- Explain that no sales or provider records have been imported for the selected period.
- Offer “Enter sales” and “Import sales file”.
- Provider import area remains conditional; prototype data must be visibly synthetic.
- Do not show zero as evidence that no payments occurred.

### Partial data
- Persistent warning: “This view is incomplete. One or more expected sources are missing.”
- Show available source totals and missing source labels.
- Disable “close day” if required data coverage is absent, unless product rules explicitly allow a reviewed incomplete close.

### Stale provider source
- Show last import timestamp and declared date range.
- Label provider totals “Imported — may not include later activity.”
- Do not use “live” or “real-time”.

### Reconciliation not run
- Show “Not yet reconciled” and explain which datasets are needed.
- Primary action: “Review sources” or “Run reconciliation” depending on readiness.

### Errors
- Show a concise explanation and retry path.
- Never expose raw exceptions, credentials or transaction payloads.

## 5. Dashboard content hierarchy

1. Context (business, location, date, source freshness).
2. Overall close-out state.
3. Key financial source totals.
4. Reconciliation outcomes.
5. Exceptions requiring attention.
6. Recent activity.

The dashboard must not overwhelm the owner with charts or technical parser details.

## 6. Interaction notes

- Selecting a summary card opens a pre-filtered record list.
- “Run reconciliation” opens a confirmation screen showing input datasets and rule version.
- “Review exceptions” opens the queue with current location/date filters.
- Clicking activity opens the corresponding permitted audit event.
- A close-out state of “Reviewed” must be described as an internal review state, not proof of provider settlement.

## 7. Founder review checklist

- [ ] Is the information hierarchy right for a small-business owner?
- [ ] Are four summary cards sufficient?
- [ ] Should the dashboard prioritize exceptions over metrics?
- [ ] Is the source freshness notice prominent enough?
- [ ] Is the proposed sidebar navigation understandable?
- [ ] Are sample numbers and labels clearly recognized as synthetic?
