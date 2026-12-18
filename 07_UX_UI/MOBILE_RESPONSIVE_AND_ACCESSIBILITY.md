# NEXAPAY — Mobile, Responsive and Accessibility Specification

**Document ID:** NXP-UI-004  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** DRAFT FOR FOUNDER REVIEW

## 1. Responsive strategy

The proposed first wedge is a responsive web workspace, not a native mobile wallet. Desktop is optimized for reconciliation and accounting; mobile supports quick checks, sales entry, imports and exception review.

### Wide desktop (≥ 1200 px)
- Persistent sidebar.
- Multi-column metric and summary layout.
- Full data tables with filters and pagination.
- Side-by-side source comparison where useful.

### Tablet (768–1199 px)
- Collapsible navigation.
- Two-column cards where space permits.
- Tables may scroll horizontally with sticky key columns or switch to condensed rows.
- Keep filter controls accessible without excessive nested menus.

### Mobile (< 768 px)
- Compact top bar with organization/location context.
- Bottom navigation or accessible drawer for core destinations.
- Single-column cards.
- Table records become stacked cards for key workflows.
- Full-width primary actions.
- Import wizard uses clear sequential steps.
- Exception detail prioritizes reason, source evidence and resolution.
- Do not force dense financial tables into unreadable narrow columns.

## 2. Touch and interaction

- Target touch areas at least 44 × 44 CSS px where practical.
- Provide adequate spacing between destructive and non-destructive actions.
- Do not rely on hover to reveal critical actions.
- Make loading and upload progress visible.
- Preserve a safe draft during transient network interruption where technically appropriate.
- Clearly distinguish local draft from server-confirmed save/import.

## 3. Accessibility baseline

Target WCAG 2.2 AA as a design goal; conformance must be tested, not assumed.

- Text contrast at least 4.5:1 for normal text and 3:1 for large text/UI components as applicable.
- Keyboard access to navigation, filters, tables, dialogs and actions.
- Visible focus indicator.
- Logical heading hierarchy and landmark regions.
- Form fields have persistent labels and understandable errors.
- Status includes text/icon, not color alone.
- Tables have meaningful headers and reading order.
- Dialogs trap focus appropriately and restore focus on close.
- Respect reduced-motion preferences.
- Do not convey time-sensitive warnings only through animation.
- Provide accessible names for icons and controls.
- Avoid unnecessary timeouts; warn and allow extension where security policy permits.

## 4. Localization and language expansion

Initial design should be translation-ready for:
- Amharic.
- Afaan Oromo.
- English.

Tigrinya remains in the long-term product vision; its first-release inclusion is not decided.

Requirements:
- Externalize all interface strings.
- Allow text expansion of at least 30–40% in layout testing.
- Use appropriate font fallbacks: Noto Sans Ethiopic for Ethiopic-script content and Noto Sans/Inter-compatible fonts for Latin script.
- Support correct text shaping and line wrapping.
- Do not truncate important exception labels or financial statuses.
- Localize dates and number separators, but always show ISO-like unambiguous date context where financial audit requires it.
- Show explicit currency code (ETB); do not rely on a currency symbol alone.
- Avoid mixing translated UI labels with altered source-provider status strings without showing the original.

## 5. Low-bandwidth and shared-device considerations

- Keep first load light; defer charts and nonessential assets.
- Paginate large datasets server-side.
- Compress file uploads where safe without altering source file content; preserve original source for provenance.
- Provide upload progress and safe retry.
- Avoid persistent caching of sensitive financial records on shared devices.
- Provide clear sign-out and session-expiry handling.
- Never store authentication secrets in local storage.
- Do not claim offline reconciliation results unless data and rule version are fully available and clearly marked as locally computed; initial release should prefer online server-confirmed reconciliation.

## 6. Testing matrix

| Test area | Minimum design test |
|---|---|
| Viewports | 360 px, 390 px, 768 px, 1024 px, 1440 px |
| Zoom | 200% zoom without loss of core content/function |
| Keyboard | Full core workflow without mouse |
| Screen reader | Labels, status, headings, tables and dialogs |
| Contrast | All token/component combinations |
| Localization | Long Amharic and Afaan Oromo strings |
| Touch | Tap target and spacing on Android phone |
| Network | Slow connection, upload interruption, retry |
| Shared device | Session expiry, sign-out, no sensitive cache |
| Data display | ETB, large values, negative/refund amounts, dates/timezones |

## 7. Approval gates

- [ ] Founder approves responsive priorities.
- [ ] Product/security review shared-device and local-cache rules.
- [ ] Accessibility review validates color and component choices.
- [ ] Amharic and Afaan Oromo sample strings reviewed by fluent speakers.
- [ ] No implementation begins solely from this document.
