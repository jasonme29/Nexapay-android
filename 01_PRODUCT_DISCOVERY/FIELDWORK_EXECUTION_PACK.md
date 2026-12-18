# NEXAPAY — Merchant Fieldwork Execution Pack

**Stage:** 1 — Product discovery  
**Status:** Prepared for founder/team use; no interviews or recruitment are claimed as completed.  
**Research hypothesis:** Small businesses using multiple digital payment channels plus cash may face recurring manual work reconciling recorded sales with provider transaction and settlement records.  
**Authorization boundary:** Discovery only. This pack does not authorize product implementation, collection of real financial records, provider integration or a live pilot.

## 1. What the team must learn

For each business, establish:
1. Whether it accepts cash and at least two digital payment channels.
2. Who actually closes the day or shift and what they do.
3. Which source records are compared (cashbook, POS, bank/wallet/gateway reports, receipts).
4. What happens when figures do not match.
5. The most recent real discrepancy and its resolution.
6. Frequency, time spent and operational/financial impact, distinguishing measured facts from estimates.
7. Which existing tools or workarounds are used and why they are insufficient.
8. Whether the problem is sufficiently painful to justify a separate tool and what evidence supports that view.

Do not ask whether the participant “would use NEXAPAY” as a substitute for understanding current behavior.

## 2. Team roles and accountability

Assign one person to each role before fieldwork. One person may hold multiple roles.

| Role | Responsibility | Required output |
|---|---|---|
| Fieldwork lead | Recruitment, scheduling, consent, quality control | Recruitment pipeline and completed sessions |
| Interviewer | Conducts neutral interview and workflow walkthrough | Interview notes |
| Note taker | Captures participant statements and observations separately | Anonymized notes within 24 hours |
| Research analyst | Codes themes, contradictions and evidence strength | Evidence log and problem inventory |
| Project owner | Approves changes to scope and stage gates | Continue / narrow / pivot / stop decision |

Keep participant contact details and consent records separately from GitHub research files. Never put participant names, phone numbers or other direct identifiers in this repository.

## 3. First-round sample plan (10–15 interviews)

This is a purposive exploratory sample, not a statistically representative sample.

| Target | Suggested count | Recruitment priority |
|---|---:|---|
| Small retail / grocery businesses | 3–4 | Include businesses with multiple digital channels |
| Cafes / restaurants | 2–3 | Include shift close-out where possible |
| Service businesses / pharmacies | 2–3 | Include a person who checks incoming payments |
| Small wholesalers / distributors | 1–2 | Look for higher-value and bulk payment workflows |
| Other qualifying businesses | 1–3 | Fill gaps; document why selected |

Across the total sample, seek:
- At least 6 businesses that accept two or more digital channels, if accessible.
- A mix of owners/managers and the staff who perform daily close-out.
- Both notebook/manual and software/POS workflows.
- A mix of lower and higher transaction volume without requiring exact revenue disclosure.

If the team cannot recruit the desired mix, record the shortfall; do not quietly substitute an easier but irrelevant sample.

## 4. Recruitment workflow

1. Build a list of prospective businesses from lawful, ordinary public discovery and personal introductions.
2. Approach the owner/manager or ask who handles daily sales close-out.
3. Use the short recruitment message in Section 5.
4. Apply the screener in `MERCHANT_RECRUITMENT_AND_SCREENER.md`.
5. Assign the next interview ID (M-001 to M-015) only after the participant agrees to schedule. Do not place names or contact details in the tracker.
6. Record status in `RECRUITMENT_PIPELINE.csv` using only interview ID, broad segment, general area and status.
7. Confirm date, preferred language and location/mode directly with the participant.
8. At the start of the session, repeat the consent explanation and ask permission before taking notes or recording.

Suggested recruitment sources: team members' personal business networks, referrals from participating merchants, business associations or market/merchant groups where access is permitted, and direct visits to publicly accessible business premises. Do not imply endorsement by any association or institution.

## 5. Short recruitment message

Hello. We are a small independent research team studying how businesses record daily sales and check cash and digital payments at closing time. We are not selling a product, and we will not ask for account access, passwords, PINs or payment credentials. A voluntary conversation takes around 30–40 minutes. We will use anonymized notes for product research. Could we speak with the person who normally checks the day's sales and payments?

Do not claim to represent a bank, payment provider, regulator or government body.

## 6. Opening and consent script

Thank you for speaking with us. We are researching how businesses record sales and verify payments received. We are not testing you or selling a service. There are no right or wrong answers. We are interested in what actually happens, including problems and workarounds.

Taking part is voluntary. You may skip any question or stop at any time. We will use an interview ID rather than your name in our analysis. Please do not show us passwords, PINs, OTPs, identity documents, full account numbers, customer phone numbers or unredacted statements. If you want to demonstrate a workflow, please use a redacted or synthetic example.

May we take anonymized written notes? **Yes / No**  
May we audio-record this discussion? **Yes / No — separate permission; recording is optional.**  
May we contact you once for clarification? **Yes / No**

If permission for notes is not given, do not create research notes containing participant responses. If audio permission is not given, do not record. Store any consent record separately with restricted access.

## 7. Interview run-of-show (30–45 minutes)

### A. Context (3–5 minutes)
- What kind of business is this?
- What is your role in recording or checking sales?
- Who normally closes the day or shift?

### B. Reconstruct a recent day (8–10 minutes)
- Think about the most recent completed business day. Walk me through how sales were recorded from opening to closing.
- Which payment methods did customers use that day?
- Where was each sale recorded?
- What did you do at closing time, step by step?

### C. Reconciliation and exceptions (10–15 minutes)
- How did you calculate the expected total?
- How did you check the money received against the sales record?
- Which reports, apps, notebooks or spreadsheets did you compare?
- Tell me about the most recent time the numbers did not match.
- How did you discover it? What did you check next? Who helped resolve it?
- Was it a missing payment, delayed settlement, fee, refund, reversal, duplicate or something else? Do not force these categories if the participant describes another cause.
- How long did it take? Is that measured or an estimate?
- What happened because of the discrepancy?

### D. Existing alternatives (5–7 minutes)
- What tools do you use now?
- What works well?
- What still requires manual work?
- Have you tried another method or product? Why did you keep or stop using it?

### E. Priorities and close (3–5 minutes)
- If one part of this process could be made easier, what would matter most?
- What have I not asked that is important?
- May we contact you once if we need to clarify something?

Avoid pitching a solution or asking for a purchase commitment during this exploratory interview.

## 8. Workflow observation checklist

With permission, ask the participant to explain the workflow using a blank, redacted or synthetic example. Observe and note:
- Starting records and their format.
- Sequence of steps and handoffs.
- Number of systems/apps/documents involved.
- Manual copying, calculator use or repeated logins.
- How expected and received amounts are compared.
- How unresolved items are tracked.
- What proves a transaction is settled versus merely initiated/pending.
- How refunds, reversals and fees are handled.
- Who approves or investigates differences.
- How the final daily total is reported.

Do not photograph or copy real records. If a participant spontaneously displays sensitive information, ask them to close or mask it and do not transcribe it.

## 9. Evidence recording rules

In the notes, label each item:
- **OBSERVED:** directly seen in the workflow.
- **REPORTED:** participant's own statement.
- **ESTIMATE:** participant's approximate time, frequency or cost.
- **RESEARCHER INFERENCE:** interpretation by the team.
- **UNKNOWN:** information not established.

Capture a concrete recent example wherever possible. Record contrary evidence, including cases where the current process is easy, fast or reliable. Never convert a participant estimate into a measured fact or national statistic.

Within 24 hours of each session:
1. Complete the interview notes template.
2. Update the matching row in `FIELDWORK_TRACKER.csv`.
3. Update `PROBLEM_EVIDENCE_LOG.md`.
4. Add only anonymized information to repository files.
5. Store consent/contact records separately.

## 10. Disqualification and safety boundaries

Do not proceed with a research demonstration if it requires:
- Logging into a bank, wallet, payment or merchant account for the researcher.
- Sharing passwords, PINs, OTPs, recovery codes or full card details.
- Sharing Fayda or other identity numbers/documents.
- Sharing full account identifiers, payer phone numbers or unredacted statements.
- Installing software or granting remote access to a participant's device.

Do not promise payment, credit, integration, partnership, regulatory approval or future product access.

## 11. Daily fieldwork review

At the end of each fieldwork day, the research lead checks:
- Were interviews conducted with the actual close-out operator?
- Is each account of a recent workflow concrete?
- Are facts, estimates and interpretations separated?
- Have contradictions and easy-workflow cases been recorded?
- Was any sensitive data accidentally captured? If yes, restrict access and follow the team's deletion/incident procedure; do not copy it into GitHub.
- Which participant segment is still missing?

## 12. Completion criteria and decision gate

Fieldwork is ready for synthesis when:
- 10–15 interviews are completed, or the team documents why the accessible sample was smaller;
- interview notes and tracker entries are anonymized and internally consistent;
- the team has examples from businesses with multiple digital channels, if such businesses could be reached;
- negative and contradictory evidence is recorded;
- workflow observations are separated from participant claims.

After synthesis, recommend **continue, narrow, pivot or stop**. Continue only if there is evidence of a recurring, meaningful problem, an unsatisfied gap versus existing alternatives, a credible lawful data path and credible willingness-to-pay or distribution signals.

**No implementation authorization is created by completing this pack or the interviews.**
