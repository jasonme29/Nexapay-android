# NEXAPAY — UX/UI Design System Foundation

**Document ID:** NXP-UI-001  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** DRAFT FOR FOUNDER REVIEW  
**Stage:** 7 — UX/UI and design system  
**Product area:** Proposed merchant reconciliation web workspace

## 1. Purpose and design boundary

This document establishes a first visual-design direction for the proposed merchant reconciliation experience. It is a design specification, not a coded interface, approved brand identity, implementation authorization or permission to process real financial data.

NEXAPAY remains the umbrella vision with all 12 systems and 136 feature IDs preserved. The visual direction here is scoped to a proposed merchant-facing web workspace and must not be mistaken for the design of the entire future financial platform.

## 2. Design principles

1. **Trust before decoration:** prioritize clarity, source provenance, status and auditability.
2. **Light-first interface:** use a calm light workspace by default; dark mode is not the default.
3. **Financial clarity:** every amount has a currency, date range and source context.
4. **No false certainty:** distinguish recorded sales, provider-reported transactions and provider-reported settlement.
5. **Actionable exceptions:** explain why an item needs review and what evidence is missing.
6. **Low cognitive load:** one primary action per screen; secondary actions remain visually quiet.
7. **Responsive by necessity:** desktop-first for accounting tasks, usable on Android phones.
8. **Accessible status:** never communicate financial state through color alone.
9. **Localization-ready:** layouts must accommodate Amharic, Afaan Oromo and English without truncation.
10. **No deceptive fintech patterns:** no fabricated balances, countdown pressure, hidden fees or misleading “money received” labels.

## 3. Visual direction

**Proposed direction:** modern, restrained, professional financial operations workspace.

- White and soft-neutral surfaces.
- Deep blue/ink for navigation and primary actions.
- Teal as a restrained secondary accent for informational emphasis.
- Warm amber for review-needed states.
- Red reserved for errors or high-risk conditions, not ordinary unmatched records.
- Green reserved for explicitly confirmed/complete states.
- Thin borders, subtle elevation and generous spacing.
- Data tables prioritized over decorative charts.

This is a provisional product UI palette, not final NEXAPAY corporate branding.

## 4. Color tokens

| Token | Hex | Intended use |
|---|---|---|
| `color.canvas` | `#F5F7FA` | App background |
| `color.surface` | `#FFFFFF` | Cards, panels, tables |
| `color.surface.subtle` | `#EEF2F6` | Secondary panels, selected row |
| `color.text.primary` | `#17212F` | Main text |
| `color.text.secondary` | `#586577` | Supporting text |
| `color.text.muted` | `#718096` | Metadata, timestamps |
| `color.border` | `#DCE3EA` | Dividers and outlines |
| `color.brand.primary` | `#173B63` | Primary buttons, active navigation |
| `color.brand.primary.hover` | `#102E4F` | Hover state |
| `color.brand.accent` | `#147D82` | Secondary accent, links where appropriate |
| `color.status.success.bg` | `#E8F5EE` | Confirmed/complete background |
| `color.status.success.text` | `#17633D` | Confirmed/complete text |
| `color.status.warning.bg` | `#FFF4DB` | Needs-review background |
| `color.status.warning.text` | `#805500` | Needs-review text |
| `color.status.danger.bg` | `#FCEBEC` | Error/critical background |
| `color.status.danger.text` | `#A5262D` | Error/critical text |
| `color.status.info.bg` | `#EAF2FB` | Informational background |
| `color.status.info.text` | `#234F7D` | Informational text |

**Accessibility gate:** validate text/background contrast for every token pairing against WCAG 2.2 AA before implementation. Hex values are candidates, not verified conformance claims.

## 5. Typography

| Role | Typeface direction | Size / line height | Weight |
|---|---|---|---|
| Display / page title | Inter | 28 / 36 px | 600 |
| Section heading | Inter | 20 / 28 px | 600 |
| Card heading | Inter | 16 / 24 px | 600 |
| Body | Inter | 14 / 22 px | 400 |
| Table body | Inter | 13 / 20 px | 400 |
| Label | Inter | 12 / 16 px | 500 |
| Numeric emphasis | Inter, tabular numerals | 24 / 32 px | 600 |
| Amharic text | Noto Sans Ethiopic | Match role size | 400–600 |
| Afaan Oromo / English | Noto Sans | Match role size | 400–600 |

Use font fallback stacks and test real Amharic/Oromo strings. Do not shrink translated labels merely to fit English-sized components.

## 6. Spacing, shape and elevation

Use a 4 px base spacing scale:
- 4, 8, 12, 16, 20, 24, 32, 40, 48, 64 px.

Proposed shape tokens:
- Small control radius: 6 px.
- Standard card/input radius: 10 px.
- Large panel radius: 14 px.
- Pill radius: fully rounded only for compact status tags.

Borders should carry most component separation. Use shadows sparingly and consistently; avoid floating-card overload.

## 7. Layout foundations

- Desktop content max width: 1440 px, with fluid gutters.
- Left navigation: approximately 240 px expanded; collapsible to icon rail only if labels remain accessible.
- Top bar: organization/location context, business date and user menu.
- Main content: 12-column grid on wide screens.
- Standard card gap: 16–24 px.
- Tables: sticky header where helpful, right-align monetary values, preserve visible currency.
- Mobile: replace wide tables with record cards or intentional horizontal scrolling with clear affordance.

## 8. Component inventory

### Navigation
- Primary sidebar item with icon + label.
- Active navigation state.
- Organization/location selector.
- Date-range selector.
- User menu and sign-out.
- Breadcrumbs for deep record detail.

### Data display
- Summary metric card with label, value, currency/source caption and optional delta only when meaningful.
- Data table with sorting, filtering, pagination and empty state.
- Source badge: Merchant-recorded / Provider-reported / Synthetic test data.
- Freshness badge with exact as-of timestamp.
- Match confidence is not shown as a probability unless a validated model exists; initial matching is deterministic.

### Status and feedback
- Text + icon status badge.
- Inline field validation.
- Toast for transient confirmation only.
- Persistent banner for important data freshness or environment warnings.
- Empty state with safe next action.
- Error panel with reference ID and retry guidance.

### Actions
- Primary button, secondary button, quiet button, destructive button.
- Explicit confirmation dialog for irreversible or high-impact actions.
- Disabled state must explain why an action is unavailable.

## 9. Financial content rules

- Always show the actual source/record currency code for every monetary value. ETB is the expected initial-market currency, not a hardcoded substitute for another source currency.
- Use exact decimal/integer arithmetic in data; display formatting must not imply precision absent from source.
- Separate gross, fee, net, refund/reversal and settlement values.
- Never label a transaction “settled” unless the authoritative source says so.
- A user marking an internal close-out as closed does not confirm provider settlement.
- Do not show consumer wallet balances or a NEXAPAY-held balance in this merchant wedge.
- Show source and “as of” time beside imported provider totals.

## 10. Status language

| Internal meaning | User-facing label |
|---|---|
| Source row entered by merchant | Merchant-recorded |
| Source row imported from provider | Provider-reported |
| Exact deterministic match | Matched |
| No eligible candidate | Unmatched — review |
| Multiple eligible candidates | Ambiguous — review |
| Payment status indicates success | Payment reported successful |
| Provider indicates payout/settlement complete | Settlement confirmed by source |
| Internal review completed | Close-out reviewed |
| Synthetic fixture | Synthetic test data — not real payment data |

Avoid words such as “fraud,” “stolen,” “guaranteed,” or “money received” unless supported by authoritative evidence and approved terminology.

## 11. Iconography and imagery

- Use a consistent simple line-icon family.
- Icons supplement labels; never replace essential text.
- Avoid decorative stock photos in operational screens.
- Charts only when they answer a real question; never use a chart to hide missing data.

## 12. Design acceptance checklist

- [ ] Light-first layout with clear hierarchy.
- [ ] Contrast verified to WCAG 2.2 AA.
- [ ] Keyboard focus visible and logical.
- [ ] All status meaning communicated in text, not color alone.
- [ ] Monetary values show the applicable source currency code and provenance (ETB where the record is ETB).
- [ ] Provider transaction and settlement statuses are separate.
- [ ] Amharic and Afaan Oromo text expansion tested.
- [ ] Mobile data tables have an accessible alternative.
- [ ] Empty, loading, partial, stale, error and permission states designed.
- [ ] No real financial data or credentials in design assets.
- [ ] Founder approval of visual direction recorded before implementation.

## 13. Open decisions

1. Is this light-first palette direction approved?
2. Is deep blue + teal acceptable as a provisional product UI direction?
3. Which language should be the default for the first design review?
4. Should the first merchant workspace use compact or comfortable density by default?
5. What, if any, existing NEXAPAY logo/brand assets should be applied after clearance?

**No code, production prototype or real-data workflow is authorized by this design-system document.**
