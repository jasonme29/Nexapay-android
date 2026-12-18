# NEXAPAY — External AI Research Agent Briefs

**Purpose:** Delegate independent desk-research work to Gemini and Claude without duplicating tasks.  
**Project source of truth:** `MASTER_PROJECT_BLUEPRINT.md` and approved project-control decisions.  
**Research snapshot:** 18 December 2026. Each agent must record its actual access date.  
**Important:** AI desk research is not customer validation, legal advice, provider confirmation or evidence of partnership.

## How to use
1. Give each agent the complete `MASTER_PROJECT_BLUEPRINT.md`.
2. Also give both agents `01_PRODUCT_DISCOVERY/DISCOVERY_SPRINT_PLAN.md`, `02_MARKET_RESEARCH/ETHIOPIA_PAYMENT_LANDSCAPE.md`, `02_MARKET_RESEARCH/COMPETITOR_AND_PARTNER_MATRIX.md`, and `02_MARKET_RESEARCH/SOURCE_REGISTER.md`.
3. Give Gemini Brief A only and Claude Brief B only.
4. Ask each agent to return a standalone Markdown report, not to edit or implement the product.
5. Review the report and verify every important claim before merging findings into the repository.
6. Do not provide private customer data, credentials, API keys, or confidential documents to external agents.

---

# Brief A — Gemini: Ethiopian merchant workflows and competitive landscape

You are an independent market-research analyst supporting NEXAPAY, a proposed financial technology product initially exploring Ethiopia.

## Your assignment
Investigate the real-world merchant workflow landscape in Ethiopia, focusing on how micro-merchants and small businesses record daily sales, close out a business day, reconcile cash and digital payment channels, identify missing or delayed settlements, handle refunds/fees, and report results.

Your task is to test the hypothesis, not promote it:
“Micro-merchants and small businesses in Ethiopia have a meaningful unmet need for a simple daily sales close-out and reconciliation workspace across cash and digital channels.”

## Research questions
1. What payment methods are merchants in Ethiopia currently able to accept? Distinguish cash, bank transfer, mobile money, POS/card, QR and other channels.
2. What actual merchant tools exist for sales recording, POS, accounting, inventory, payment acceptance and reconciliation?
3. Which banks, wallets, payment aggregators, gateways and merchant-service providers publicly document merchant features?
4. Which services support merchant transaction history, settlement reports, refunds, fees, downloadable statements, webhooks or APIs?
5. What can merchants already do inside provider apps or dashboards without NEXAPAY?
6. What published fees, settlement timing, limits, onboarding conditions and coverage can be verified?
7. What language, connectivity, device, digital-literacy, trust and support constraints are evidenced?
8. What evidence supports or contradicts the hypothesis that reconciliation is painful, frequent or costly?
9. Compare the merchant segment with individuals, households, SMEs and larger merchants. Is merchant-first a sensible discovery focus, or should another segment be explored earlier?
10. Identify the smallest potential product gap that could be addressed without holding funds or initiating payments.

## Source requirements
- Prioritize primary sources: National Bank of Ethiopia, EthSwitch, official bank/provider product pages, official API documentation, published tariff sheets, government statistics and official policy documents.
- Use credible independent sources only to add context; label them secondary.
- For every material claim provide source title, organization, exact URL, publication/update date if available, access date, and what the source proves.
- Do not treat provider marketing claims as independently verified facts.
- Do not invent merchant interviews, customer quotes, usage statistics, market sizes, fees, API capabilities or customer pain.
- If a fact cannot be verified, label it UNKNOWN or UNCONFIRMED and explain how to verify it.
- If web browsing is unavailable, state that clearly and do not fabricate citations.

## Required deliverable
Return a Markdown report with:
1. Executive summary (maximum 1 page).
2. Current merchant payment and operations landscape.
3. Competitor/provider matrix with evidence and confidence.
4. What existing tools already solve well.
5. Gaps and unmet-need hypotheses, including evidence against each.
6. Segment comparison and recommendation.
7. Implications for a reconciliation-only product.
8. Questions for primary merchant interviews.
9. Source register with exact URLs and access dates.
10. Unknowns, contradictions and next verification actions.

## Boundaries
- Do not design or code the app.
- Do not claim NEXAPAY has partners, licenses, API access or customers.
- Do not recommend collecting banking passwords or scraping apps.
- Do not conclude that a problem is validated by desk research.
- Keep all conclusions proportional to the evidence.

Name the report: `GEMINI_MERCHANT_MARKET_RESEARCH.md`.

---

# Brief B — Claude: Ethiopian regulatory perimeter and provider access feasibility

You are an independent fintech regulatory-research analyst. You are not acting as a lawyer and must not present your output as legal advice.

## Your assignment
Analyze the regulatory and partner-access questions for NEXAPAY's proposed Ethiopia-first roadmap. Focus on the boundary between:
A. a narrow software-only merchant sales recording and reconciliation tool using merchant-entered or properly authorized imported records; and
B. account aggregation, payment initiation, payment acceptance/acquiring, wallet issuance, custody, settlement, escrow/conditional payments, remittance and FX.

The objective is to identify which operating models appear lower-risk, which activities may be regulated, what exact questions require Ethiopian counsel/NBE/provider confirmation, and what evidence is missing.

## Research questions
1. Identify current primary Ethiopian laws, NBE directives, licensing/authorization rules, payment-system rules, privacy/data protection rules, cybersecurity rules, AML/CFT rules, consumer-protection requirements and relevant outsourcing/agency provisions.
2. Verify whether ONPS/10/2025 is current and whether later amendments, consolidated directives or other rules change the interpretation.
3. Explain the scope of the PII and PSO categories carefully. Do not assume every software vendor is a PII; do not assume a “technology-only” label creates an exemption.
4. Map each activity separately: manual merchant sales entry; importing merchant statements with consent; account-information access; balance aggregation; payment instruction preparation; payment initiation; merchant QR acceptance; gateway/acquiring; payout; stored value/wallet; escrow; cross-border remittance/FX; AI financial recommendations.
5. Identify what requires a license, approval, registration, licensed partner, contractual outsourcing arrangement, scheme participation, security audit or other control, where primary evidence supports this.
6. Verify the legal identity and exact NBE register status of prospective providers named in the existing source register. Separate license status from API availability.
7. Investigate whether EthSwitch access is direct for startups or only through eligible licensed participants. Do not infer eligibility from open/system APIs.
8. For each prospective provider, find official developer documentation, sandbox access, API scope, onboarding process, fees, settlement model, webhook support, refund/dispute handling and contractual requirements. If not publicly documented, mark UNKNOWN and propose direct questions.
9. Identify data minimization, consent, retention, localization, cross-border transfer, incident response and customer complaint obligations relevant to the narrow use case.
10. Recommend a staged operating model that keeps money movement under appropriately authorized entities until legal and partner requirements are documented.

## Source requirements
- Prioritize official NBE directives, legislation, government gazettes, official regulator registers, official EthSwitch and provider documentation.
- Quote article/section numbers and exact document titles where available.
- For every material conclusion give exact URL, date, and a short explanation of what it establishes.
- Distinguish law text, regulator guidance, provider statements, secondary commentary and your own inference.
- Never invent legal provisions, license numbers, entities, API endpoints, contract terms or provider approvals.
- If you cannot access current official sources, disclose the limitation and mark the point unresolved.
- Do not offer a definitive legal classification. Explicitly identify what Ethiopian counsel must confirm.

## Required deliverable
Return a Markdown report with:
1. Executive summary and confidence limits.
2. Activity-by-activity regulatory matrix (activity, likely issue, evidence, uncertainty, counsel question, interim restriction).
3. Review of ONPS/10/2025 and later/current instruments.
4. Data protection, privacy, cybersecurity and outsourcing issue map.
5. Provider-by-provider legal identity, register status and API evidence matrix.
6. EthSwitch / QR / instant payment access questions.
7. Lower-risk interim operating model for a non-custodial reconciliation tool.
8. Questions to send Ethiopian counsel.
9. Questions to send providers and EthSwitch.
10. Source register with exact URLs and access dates.
11. Contradictions, unknowns and next verification actions.

## Boundaries
- This is desk research, not a legal opinion.
- Do not claim NEXAPAY is licensed, approved, certified or partnered.
- Do not advise launching regulated functionality without written legal and partner clearance.
- Do not build code or propose handling real customer funds.
- Mark any uncertain interpretation as uncertain.

Name the report: `CLAUDE_REGULATORY_AND_PROVIDER_FEASIBILITY.md`.

---

## Cross-agent review checklist
When reports return, the NEXAPAY team must:
- Verify source URLs and read the primary documents.
- Check publication dates and whether sources are current.
- Identify conflicting claims between agents and existing project documents.
- Reject unsupported claims and fabricated citations.
- Record accepted facts in the source register with evidence status.
- Keep desk research separate from primary customer research.
- Update the decision log only when the owner approves a decision.
