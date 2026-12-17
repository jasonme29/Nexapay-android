# Merchant Discovery Fieldwork Protocol

**Status:** Approved working plan for discovery; not evidence of validation.  
**Research focus:** Micro-merchants and small businesses in Ethiopia.  
**Primary hypothesis:** Merchants may lose time or make errors when reconciling daily sales across cash, bank transfers, wallets, QR, POS, and settlement records.

## 1. Research objective
Understand how merchants currently close out a business day, reconcile sales and payment channels, identify missing or delayed settlements, handle refunds and fees, and produce records for owners or accountants.

Do not pitch NEXAPAY as an existing solution. Do not lead participants toward confirming the hypothesis.

## 2. Target sample
Conduct 10–15 interviews in the first qualitative round. Seek variation across:
- Retail / grocery
- Cafes / restaurants
- Pharmacies or service businesses
- Small wholesalers / distributors
- Other cash-and-digital-payment businesses

Aim for owner/operators and the staff member who actually performs daily reconciliation. Record business type and participant role, not unnecessary personal details.

## 3. Recruitment
Use the screener in `MERCHANT_RECRUITMENT_AND_SCREENER.md`. Explain that this is independent product research, participation is voluntary, and no payment credentials or account access will be requested.

## 4. Interview method
- 30–45 minutes, in person or remote.
- Ask participants to describe a recent real working day.
- Prefer demonstration of their normal workflow using redacted or synthetic examples.
- Ask what happened, what they did, how long it took, and what the consequence was.
- Do not ask them to share passwords, PINs, OTPs, full card details, Fayda/ID numbers, or unredacted financial statements.
- Do not photograph documents or screens unless explicit permission is given and all sensitive data is masked.

## 5. Core questions
1. Walk me through how you record sales on a normal day.
2. Which payment methods do customers use?
3. At closing time, how do you calculate expected sales?
4. How do you compare sales records with money received?
5. Tell me about the most recent mismatch, missing payment, duplicate, refund, or delayed settlement.
6. How did you detect it and how long did resolution take?
7. Who is responsible for this work, and how often does it happen?
8. What tools, notebooks, spreadsheets, POS systems, bank/wallet apps, or statements are involved?
9. What information do you need but cannot easily obtain?
10. What is the operational or financial impact when records do not match?
11. What workaround have you tried? Why does it fail?
12. If you could remove one step from this process, which would it be and why?

## 6. Evidence quality
Capture direct observations and participant wording separately from researcher interpretation. Distinguish:
- Observed workflow
- Participant-reported frequency
- Participant-reported time/cost
- Researcher inference
- Unverified assumption

A single anecdote is not proof of a widespread problem. Do not convert estimates into measured facts.

## 7. After each interview
Within 24 hours:
- Complete one row in `FIELDWORK_TRACKER.csv`.
- Write anonymized notes using `INTERVIEW_NOTES_TEMPLATE.md`.
- Record evidence and contradictions in `PROBLEM_EVIDENCE_LOG.md`.
- Note any follow-up permission separately.
- Remove names and direct identifiers from analysis files.

## 8. Stop / pivot criteria
Reconsider the wedge if most participants:
- Have no meaningful reconciliation burden;
- Already solve it reliably with low effort and cost;
- Cannot legally or practically provide the records needed even with consent; or
- Identify a different, more urgent workflow problem.

Do not build payment initiation, custody, wallet issuance, acquiring, settlement, credential scraping, or autonomous fund movement during this discovery stage.

## 9. Decision gate
After 10–15 interviews, summarize patterns, disconfirming evidence, segment differences, and unresolved questions. The product owner must explicitly approve the next stage before prototype scope is expanded.
