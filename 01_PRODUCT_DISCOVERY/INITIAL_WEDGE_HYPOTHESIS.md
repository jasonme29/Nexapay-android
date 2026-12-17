# NEXAPAY Initial Wedge — Testable Hypothesis

**Status:** RECOMMENDATION FOR DISCOVERY ONLY — not an approved product decision.  
**Recommended first segment to investigate:** Micro-merchants and small businesses in Ethiopia.  
**Candidate problem space:** Daily payment reconciliation and business cash-flow visibility.

## 1. Why start here?

NEXAPAY's long-term vision is broad. Attempting to build all 12 systems at once would create excessive technical, legal, partner and operational complexity. A first release should solve one frequent, measurable problem for one reachable segment.

A merchant workflow is a reasonable discovery starting point because:
- Merchants repeatedly handle sales, payments, refunds, supplier expenses and daily close-out.
- Reconciliation and recordkeeping can be investigated before attempting to move or hold money.
- A software-only recordkeeping prototype could potentially use merchant-entered records or exports, reducing initial dependence on live payment rails.
- MerchantOS can create a path toward later payment-provider integrations if customer need and partner access are proven.

These are reasons to investigate the segment, not claims that merchants have validated demand or that a specific product is legally exempt.

## 2. Narrow problem hypothesis

“Small merchants who accept cash and digital payments struggle to reconcile daily sales across channels and understand what they actually received, what remains pending, and what needs follow-up.”

This is an unvalidated hypothesis. The first research task is to discover whether this problem is real, frequent, costly and currently underserved.

## 3. Candidate first product — only if evidence supports it

A small-business daily close-out and reconciliation workspace:
- Record sales by payment channel and cash.
- Import or manually enter transaction records.
- Match records against expected sales and settlements.
- Flag duplicates, missing records and mismatches.
- Track refunds, fees and pending settlement items.
- Produce a simple daily/weekly summary.
- Export reports for the merchant's accountant or records.

**Explicit exclusions from this candidate first release:**
- No custody, stored value or wallet issuance.
- No payment initiation, acquiring or settlement.
- No bank/wallet credential collection or scraping.
- No automated tax filing or claim of tax compliance.
- No autonomous movement of funds.
- No live financial-provider integration until authorized access, legal role and partner contract are verified.

## 4. What would disprove this hypothesis?

- Merchants already reconcile easily with existing tools or do not see this as a meaningful problem.
- The problem is infrequent or has negligible impact.
- Merchants will not enter data or provide authorized exports.
- Existing POS/accounting products solve it adequately at acceptable cost.
- The product cannot achieve accurate reconciliation without integrations that are unavailable.
- The service requires a regulated role earlier than expected.
- Support, onboarding and data-quality costs exceed plausible willingness to pay.

## 5. Discovery experiment

Interview 10–15 small merchants as an initial qualitative round, not a statistically representative survey. Include different business types, payment-channel mixes, operating sizes and levels of digital adoption. Ask each participant to walk through their most recent daily close-out using their existing process. Do not ask for live account credentials, PINs, OTPs or unredacted statements.

Measure:
- Time spent closing the day.
- Number of payment channels and records.
- Frequency and types of mismatch.
- How missing/pending payments are identified.
- Current software, notebooks, spreadsheets and workarounds.
- Cost of mistakes or delayed follow-up.
- Whether merchants would try a neutral reconciliation prototype.
- What data they would be willing and legally able to provide.

## 6. Decision gate

After interviews, summarize evidence and counter-evidence. Proceed to a clickable prototype only if the pain is repeated, material, and not already adequately solved. Do not write production payment code based on positive interview sentiment alone.

## 7. Owner decision required

The project owner must approve or reject this segment as the first discovery priority. Approval means “investigate this segment first,” not “the market is validated” or “the product scope is finalized.”