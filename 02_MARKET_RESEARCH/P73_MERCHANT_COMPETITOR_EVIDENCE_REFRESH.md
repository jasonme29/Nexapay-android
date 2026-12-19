# P-73 — Ethiopian Merchant Product and Competitor Evidence Refresh

**Document ID:** NXP-MKT-006  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** PUBLIC-SOURCE DESK RESEARCH — NO DEMOS, CUSTOMER TESTS OR PROVIDER CONTACT  
**Scope:** Public product features and displayed pricing for Ethiopian merchant POS/business tools and provider-specific merchant applications.

## 1. Executive finding

The competitor scan materially strengthens the case against a generic merchant POS or basic payment-method close-out product.

- Arif Merchant publicly advertises downloadable transaction logs, settlement reports, multi-store management, sales dashboards and employee permissions.
- M-PESA Business publicly advertises money-in/money-out transaction statements, business performance views, multiple business numbers and employee profiles.
- Ethiopos, Suke, JijigaPOS and Yegna POS publicly advertise broad POS/business operations, reporting, multiple payment methods and/or end-of-day reconciliation features.
- Suke and JijigaPOS publish entry-level subscription prices; Ethiopos also publishes annual plans.

These are provider-published product claims, not independent product tests or evidence that the tools solve cross-provider reconciliation across unrelated providers.

## 2. Public competitor evidence

| Product | Publicly described capability | Publicly displayed pricing | Implication / unresolved gap |
|---|---|---|---|
| Arif Merchant | Transaction history/filter/download, settlement reports, sales dashboard, QR acceptance, multi-store, employee permissions. | Not found in reviewed public page. | Strong direct substitute for ArifPay merchants. Need establish whether it covers only ArifPay-originated transactions or supports cross-provider statements. |
| M-PESA Business Ethiopia | Money-in/money-out transaction statements, business performance trends, multiple business numbers and employee profiles. | Not found in reviewed app listing. | Provides useful provider-specific visibility; no evidence of cross-provider ingestion or reconciliation. |
| Ethiopos | POS, inventory, suppliers, customers, expenses, branches, users, multi-method payments, cashier closing, P&L, branch reports and exports. | Basic ETB 13,500/year; Standard ETB 18,500/year; Premium ETB 33,500/year on reviewed page. | Broad local POS substitute. Verify actual supported provider integrations and whether cross-provider settlement matching exists. |
| Suke | Offline-first POS/business OS, sales, stock, expenses, QR linked to merchant bank/Telebirr, reports/exports, multi-branch, accounting and AI assistant. | Abol ETB 399/month; Tona ETB 599/month; Bereka ETB 960/month on reviewed page. | Strong local business-management and QR workflow. No public evidence reviewed of neutral cross-provider statement reconciliation. |
| JijigaPOS | POS, inventory, Telebirr/cash, VAT/TOT reporting, expenses, staff, multi-location, audited refunds/owner P&L. | Shop Starter ETB 1,500/month; Basic ETB 2,900/month; Pro ETB 7,900/month. | Another direct POS/business-management substitute. Public plan limits and features should be rechecked before commercial comparison. |
| Yegna POS | POS, e-invoicing, returns/refunds, shifts/cash-up, split/mixed payment methods, payment-method reconciliation, date-range reports, multilingual support. | No public price captured in reviewed pages. | Strong end-of-day and payment-method reporting; does not prove cross-provider transaction-level reconciliation. |

## 3. Strategic implication

The merchant reconciliation hypothesis must be narrowed further. A generic dashboard, POS, cashier close, payment-method totals, provider statement viewer or settlement report is not differentiated.

A potentially distinct product would need to demonstrate all of the following:
1. Import and normalize merchant-authorized records from at least two independent provider systems, not only one provider's own ecosystem.
2. Reconcile transaction-level records against merchant sales and provider settlement evidence with explainable references, fees, refunds, reversals, partial settlements and timing differences.
3. Preserve source provenance and avoid claiming settlement finality without authoritative evidence.
4. Surface exceptions and resolution workflow across providers without replacing the merchant's POS/accounting system.
5. Provide measurable time/error reduction versus the merchant's existing provider dashboards and POS tools.

**No evidence currently proves that this gap is unsolved or that merchants will pay for it.** D-013 interviews remain waived, no provider has been contacted, and no product demos or hands-on tests have occurred. Do not proceed to a merchant-facing prototype on this desk research alone.

## 4. Evidence limitations

- All feature descriptions and prices are taken from public provider/product pages or the official app listing.
- Prices may change, may exclude VAT, may have eligibility/plan limits, and have not been independently quoted.
- Public claims do not establish actual quality, adoption, uptime, customer satisfaction, security or provider/API rights.
- No product was downloaded, purchased, trialled, demonstrated or tested.
- No customer or provider was contacted.

Sources SRC-022–SRC-027 are recorded in SOURCE_REGISTER.md.

D-013 and D-023 remain controlling. No interview, outreach, real-data processing, integration, prototype, pilot or production is authorized.
