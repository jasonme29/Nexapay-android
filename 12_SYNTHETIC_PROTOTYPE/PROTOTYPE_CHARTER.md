# NEXAPAY Synthetic Prototype Charter

**Document ID:** NXP-PROT-001  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** Founder-authorized, strictly local synthetic prototype  
**Related:** D-023; NXP-PRD-001; NXP-REV-001; NXP-CLP-001

## 1. Authorization and purpose

The founder has authorized a narrowly bounded technical prototype to test the deterministic reconciliation concept using invented data only. The founder has chosen to defer paid legal engagement until before any external release or real-data activity.

This is exploratory engineering work. It is not a production implementation, customer pilot, legal clearance, proof of market demand, or approval of the wider NEXAPAY platform.

## 2. Prototype objective

Demonstrate whether an explainable reconciliation engine can compare synthetic merchant sales records with synthetic provider transaction records and produce reproducible match and exception outcomes.

## 3. Initial milestone P-01

- Synthetic in-memory records only.
- Integer minor-unit amounts and explicit currency codes.
- Exact-reference matching as the only automatic match rule.
- Duplicate or ambiguous references sent to human review, never silently auto-matched.
- Amount/currency mismatches reported as exceptions.
- Unmatched records reported explicitly.
- Deterministic output and automated unit tests.
- No external dependencies, network access, database, authentication, cloud services or provider integration.

## 4. Explicit exclusions

This prototype must not accept real merchant, customer, bank or provider data; import actual statements; connect to external services; store, transmit, initiate, route, accept, settle or move funds; collect credentials, PINs, OTPs or identity documents; implement accounts, tenant authentication, production authorization or admin access; implement a customer-money ledger, wallet, payment rail, FX, remittance, lending, investment or AI fraud decisioning; be deployed publicly, exposed as a service, used with merchants, or represented as production-ready.

## 5. Technical constraints

- Keep prototype code isolated under `12_SYNTHETIC_PROTOTYPE/`.
- Use Python standard library only for P-01 so no production technology is selected by implication.
- Use invented identifiers and clearly synthetic timestamps/amounts.
- Keep the engine pure and deterministic: same input, same output.
- Preserve source records; return decisions without mutating inputs.
- Use integer minor units; never use binary floating point for money.
- Make ambiguous cases explicit and require human review.
- Do not add analytics, telemetry, external API calls or network functionality.

## 6. Deferred gates

The following are deferred, not waived, and remain mandatory before the corresponding real-world activity:
- Qualified Ethiopian legal/privacy review before real-data processing, external pilot, provider integration, regulated activity or public release.
- Data-location and subprocessor review before any hosted environment or external service is selected.
- Independent backend/database and application-security review before any persistent multi-user service.
- Operations/reliability and accounting review before operational use or financial reporting claims.
- Separate founder approval before expanding scope, selecting production technologies, connecting providers, using real data or deploying externally.

The existing P0/P1/P2 closure register remains open. This local prototype does not close those items; items not applicable to this isolated experiment are deferred, not marked resolved.

## 7. Acceptance criteria

1. Unique exact-reference matches work.
2. Duplicate references are not auto-matched.
3. Same-reference amount or currency mismatches are flagged.
4. Unmatched sales and provider records are reported.
5. Amount/currency/time-near candidates may be shown for review, but never auto-matched.
6. Results are stable and covered by unit tests.
7. Tests run offline using the Python standard library.
8. No real data, network, database, credentials or external integration exists.

## 8. Exit decision

After P-01 tests and code review, report limitations and ask the founder whether to continue to a synthetic user-interface demonstration, revise the engine, or stop. No further scope is automatically authorized.

**Founder authorization recorded:** D-023, 18 December 2026.
