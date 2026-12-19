# NEXAPAY --- MASTER PROJECT BLUEPRINT & AI HANDOFF MAP

**Document type:** Master source of truth / AI-agent handoff\
**Project:** NEXAPAY\
**Version:** 1.0\
**Created:** 17 December 2026\
**Current project phase:** Stage 0 --- Project initialization and
controlled discovery\
**Current implementation status:** No implementation is authorized by
this document\
**Initial target market:** Ethiopia\
**Long-term ambition:** International expansion\
**Working product position:** The Financial Operating System

> **IMPORTANT --- READ THIS FIRST**
>
> This file is the controlling map for planning and developing NEXAPAY.
> Any AI model, developer, product designer, consultant, or team member
> receiving it must read it before proposing changes or doing work.
>
> NEXAPAY has a broad, long-term feature vision. The existence of a
> feature in this document does **not** mean it is legally permitted,
> technically integrated, funded, implemented, tested, or available to
> customers. Every feature must move through discovery, feasibility,
> requirements, design, implementation, verification, regulatory
> approval (where applicable), partner certification (where applicable),
> and controlled release.
>
> Do not silently delete, rename, merge away, weaken, or omit any
> feature. If a change is necessary, explain why and record it in the
> Decision Log for the project owner to approve. Never invent completed
> work, partner agreements, licenses, API access, test results, or
> regulatory approvals.

------------------------------------------------------------------------

# 1. PROJECT CONTROL

## 1.1 Purpose of this document

This master file exists to prevent project drift and loss of context
when work moves between AI models, developers, or tools. It must let a
new agent answer:

1.  What is NEXAPAY?
2.  What are we building, and why?
3.  What is included in the full product vision?
4.  What has actually been completed?
5.  What is currently in progress?
6.  What remains to be researched, designed, built, tested, approved,
    and launched?
7.  What decisions are confirmed, provisional, or still open?
8.  What must never be assumed?

This is a living document. Update it whenever an approved project
decision, verified discovery result, deliverable, or status change
occurs. Preserve history rather than silently rewriting important
decisions.

## 1.2 Current verified project status

At the creation of this document:

  ------------------------------------------------------------------------------------
  Area                                Status                  Notes
  ----------------------------------- ----------------------- ------------------------
  Product name                        Working name selected   NEXAPAY;
                                                              legal/trademark/domain
                                                              clearance not yet
                                                              verified

  Vision and positioning              Drafted                 "The Financial Operating
                                                              System"

  Initial market                      Proposed                Ethiopia

  Long-term expansion                 Intended                International expansion,
                                                              subject to
                                                              country-by-country
                                                              feasibility

  Full feature scope                  Captured in this        All major systems and
                                      document                supporting features
                                                              listed below

  Product discovery                   Not completed           Desk research and real
                                                              customer validation
                                                              still required

  Competitor research                 Not completed           Must be evidence-based
                                                              and current

  Regulatory/legal assessment         Not completed           Must be validated with
                                                              qualified Ethiopian
                                                              counsel and relevant
                                                              authorities

  Banking/payment partners            None confirmed          No partnership or API
                                                              access may be assumed

  Business model                      Not finalized           Requires research and
                                                              financial modeling

  Product requirements (PRD)          Not completed           To be written after
                                                              discovery

  UX/UI                               Not completed           No approved design
                                                              system or screens yet

  Architecture                        Provisional only        Technology choices below
                                                              are hypotheses, not
                                                              final decisions

  Database/ledger design              Not completed           High-risk financial core
                                                              requires specialist
                                                              review

  Security/privacy design             Not completed           Must be completed before
                                                              handling real financial
                                                              data or funds

  Backend/mobile/web implementation   Not started             Do not claim otherwise

  Integrations                        Not started             No live provider
                                                              integration confirmed

  Testing                             Not started             No test results exist

  Production deployment               Not started             No production service
                                                              exists

  Licenses/approvals/certifications   None confirmed          Must not be represented
                                                              as obtained
  ------------------------------------------------------------------------------------

**Status vocabulary**

-   `NOT STARTED` --- no work has been completed.
-   `RESEARCHING` --- research is actively underway; no conclusion
    should be treated as final.
-   `IN PROGRESS` --- work has begun but is not complete.
-   `BLOCKED` --- progress depends on a named unresolved issue.
-   `DRAFT` --- an initial artifact exists but is not approved.
-   `REVIEW REQUIRED` --- ready for review, not approved.
-   `APPROVED` --- explicitly accepted by the project owner or
    authorized reviewer.
-   `IMPLEMENTED` --- coded/configured, but not necessarily tested or
    released.
-   `TESTED` --- evidence-backed tests passed within a stated scope.
-   `PARTNER-SANDBOX VERIFIED` --- tested against a partner sandbox; not
    production approval.
-   `REGULATORY APPROVED` --- written evidence of required regulatory
    approval exists.
-   `PRODUCTION APPROVED` --- all required technical, legal, security,
    partner and operational gates passed.
-   `RELEASED` --- deployed and made available to the defined users.
-   `DEPRECATED` --- retained in history but no longer part of the
    active design; requires an approved decision.

Never mark an item complete based only on an AI model's assertion. Link
the evidence or artifact.

## 1.3 Project governance

-   **Project owner:** User / NEXAPAY founder (name intentionally not
    embedded in this handoff file).
-   **Decision authority:** Project owner approves product-scope
    changes, major trade-offs, and release gates.
-   **AI role:** Research assistant, analyst, planner, designer, coding
    assistant and reviewer. AI is not the regulator, legal counsel,
    bank, payment scheme, security auditor, or final decision-maker.
-   **No silent scope reduction:** Full feature scope remains in the
    master register unless the project owner approves a change.
-   **No false certainty:** Separate verified facts, assumptions,
    hypotheses, recommendations and unknowns.
-   **No premature coding:** Do not build a financial product before
    understanding the legal operating model, partner dependencies,
    customer problem, security requirements and ledger design.
-   **Evidence first:** Current market, regulatory, provider, pricing
    and API claims require dated sources.
-   **One source of truth:** This master file plus its controlled
    supporting documents are the authoritative project record.

------------------------------------------------------------------------

# 2. PRODUCT VISION AND STRATEGY

## 2.1 Product name

**NEXAPAY** --- working name only. Before public launch, check
company-name availability, trademark conflicts, domain names, app-store
naming conflicts and relevant registrations in Ethiopia and future
markets.

## 2.2 Vision

**To build the Financial Operating System: one secure, intelligent and
interoperable financial experience connecting people, businesses, banks
and payment providers.**

## 2.3 Mission

Make everyday financial activity simpler, safer, more understandable and
more connected by combining authorized payment access, financial
intelligence, merchant tools and trusted integrations.

## 2.4 Product positioning

NEXAPAY is intended to be more than a conventional closed wallet or a
clone of an existing mobile-money application. Its long-term ambition is
to provide a unified experience across supported financial providers,
intelligent financial assistance, fraud protection, merchant operations,
conditional transactions and international financial services.

This positioning is a strategic hypothesis, not a proven market
advantage. Research must test whether customers and businesses need
these capabilities, whether they will use them, and whether providers
and regulators permit the required integrations.

## 2.5 Product principles

1.  **Trust before growth:** Security, transparency, customer protection
    and operational reliability take priority over feature count.
2.  **Interoperability over isolation:** Connect to authorized existing
    financial infrastructure rather than creating an unnecessary closed
    network.
3.  **Customer control:** Customers can understand, approve, limit,
    pause and revoke financial permissions.
4.  **AI assists; users authorize:** AI may explain, analyze and prepare
    actions. It must not move money without the required explicit
    authorization and authentication.
5.  **Honest financial state:** Never confuse an aggregated balance with
    money held in a NEXAPAY account. Never show a pending payment as
    settled.
6.  **Ethiopia-first usability:** Consider local languages, local
    currency, low-bandwidth networks, affordable Android devices, local
    calendars and local customer support.
7.  **Accessibility:** Design for different levels of digital and
    financial literacy.
8.  **Privacy by design:** Collect only necessary information, explain
    its use and protect it.
9.  **Resilience:** Handle provider downtime, delayed callbacks,
    duplicate requests, reversals and reconciliation safely.
10. **International readiness:** Avoid hard-coding Ethiopia-only
    assumptions into the core domain model, while not overengineering
    before the first market is validated.

## 2.6 Product families

The long-term product is organized into five connected families:

1.  **NEXAPAY Wallet** --- personal payment and transfer experience,
    subject to the authorized operating model.
2.  **NEXAPAY AI / SmartPay AI** --- conversational financial
    intelligence.
3.  **NEXAPAY Trust / SafePay** --- fraud prevention, recipient and
    merchant trust signals, payment protection and dispute support.
4.  **NEXAPAY Business / MerchantOS** --- merchant acceptance and
    business operations.
5.  **NEXAPAY Global** --- cross-border payment and international
    financial integrations, subject to licensing and partners.

Additional named experiences: - **FamilyBank** --- family
financial-management tools. - **TapPay** --- contactless payment
experience, subject to network, device, terminal and certification
support. - **Financial Autopilot** --- permission-based financial
planning and automation.

------------------------------------------------------------------------

# 3. NON-NEGOTIABLE LEGAL AND FINANCIAL BOUNDARIES

NEXAPAY is a fintech concept. A software prototype does not grant
permission to provide regulated financial services.

Before any real-money activity, determine the exact legal model for each
activity in each jurisdiction. Obtain qualified legal advice and written
confirmation from relevant authorities, licensed institutions, payment
schemes and partners as appropriate.

Potentially regulated or partner-dependent activities include, but are
not limited to:

-   Issuing or operating a payment instrument or wallet.
-   Holding, safeguarding, pooling or transmitting customer funds.
-   Payment initiation or payment aggregation.
-   Deposit-taking or savings products.
-   Lending or credit.
-   Escrow or conditional fund release.
-   Remittances and foreign exchange.
-   Merchant acquiring or payment facilitation.
-   Stored-value accounts.
-   Accessing bank or wallet account information.
-   Processing sensitive identity and financial data.

**Operating principle:** Initially investigate a partner-led
fintech/integration model in which licensed banks and payment providers
perform regulated functions and NEXAPAY provides permitted software,
user experience, analytics or orchestration services. This is a
hypothesis to validate, not a legal conclusion.

Do not state that NEXAPAY can hold funds, issue wallets, provide escrow,
offer savings, lend, or remit internationally unless the actual
structure and required approvals permit it.

## 3.1 Customer-funds safety

-   Customer funds must never be mixed with company operating funds.
-   The legal owner and custodian of funds must be clear to the
    customer.
-   Reconciliation must be performed against authoritative
    provider/partner records.
-   Every money movement must have a traceable state and immutable audit
    history.
-   Do not promise reversals that the underlying payment rail cannot
    perform.
-   Do not represent a payment as final until authoritative confirmation
    is received.
-   Failed, pending, reversed, disputed and settled transactions must be
    distinguishable.

## 3.2 AI transaction safety

-   AI can interpret a request and prepare a payment.
-   Before execution, show recipient identity, destination, amount,
    currency, fees, funding source and relevant risk warnings.
-   Require explicit user confirmation and any required strong
    authentication.
-   Use transaction limits, risk checks, idempotency and authorization
    expiry.
-   Never let a conversational model independently decide to bypass
    authentication, limits or risk controls.
-   Log what the AI proposed, what the user approved and what the
    payment provider confirmed.
-   Provide cancellation/stop controls before submission where
    technically possible.
-   Explain that a submitted transfer may not be reversible.

## 3.3 Fraud detection limitations

Risk scores are probabilistic indicators, not guarantees. Never claim
that a green rating proves a recipient is safe. Provide reasons,
confidence levels where meaningful, false-positive handling and a way to
report errors.

------------------------------------------------------------------------

# 4. COMPLETE MASTER FEATURE REGISTER

**Scope rule:** Every feature below remains in the long-term product
scope. It may be sequenced, redesigned or blocked by feasibility, but it
must not disappear without an approved change record.

The feature IDs are permanent identifiers. Use them in requirements,
designs, tickets, tests, release notes and AI prompts.

## 4.1 System 01 --- Universal Money (UM)

**Purpose:** Provide a unified view of multiple supported bank and
mobile-money accounts and, where permitted, help the user select an
authorized funding route.

**Important distinction:** A unified overview is an aggregation of
balances held at separate institutions. It is not automatically one
combined NEXAPAY wallet or a transfer of ownership/custody to NEXAPAY.

Example display: - Commercial Bank of Ethiopia: 4,000 ETB - Telebirr:
2,000 ETB - M-PESA: 3,000 ETB - Another supported bank: 1,500 ETB -
**Combined displayed balance: 10,500 ETB**

The interface must disclose provider, timestamp, account status and
whether each amount is current, delayed, unavailable or estimated.

  ------------------------------------------------------------------------------------
  ID             Feature           Description    Key dependencies /    Status
                                                  safeguards            
  -------------- ----------------- -------------- --------------------- --------------
  UM-001         Unified Accounts  Connect        Provider              NOT STARTED
                                   multiple       authorization,        
                                   supported bank consent, identity     
                                   and wallet     checks, secure token  
                                   accounts.      storage, partner/API  
                                                  access.               

  UM-002         Unified Balance   Display        Reliable balance      NOT STARTED
                                   combined       access, timestamping, 
                                   available      stale-data warnings;  
                                   balances       never imply funds are 
                                   across         pooled.               
                                   connected                            
                                   accounts.                            

  UM-003         Account           Synchronize    Provider APIs,        NOT STARTED
                 Synchronization   supported      polling/webhooks,     
                                   account        rate limits, outage   
                                   information.   handling.             

  UM-004         Transaction       Show           Normalization,        NOT STARTED
                 Aggregation       transactions   deduplication, source 
                                   from connected attribution, privacy  
                                   providers in   and data permissions. 
                                   one timeline.                        

  UM-005         Smart Funding     Compare        Current               NOT STARTED
                 Selection         available      balance/limits/fees   
                                   funding        and authorized        
                                   sources before payment capabilities. 
                                   a payment.                           

  UM-006         Intelligent       Select an      Partner rules,        NOT STARTED
                 Routing           appropriate    availability, cost,   
                                   authorized     reliability, user     
                                   payment route. consent and           
                                                  transparent routing.  

  UM-007         Account           Connect,       Secure revocation,    NOT STARTED
                 Management        disconnect,    token                 
                                   rename and     deletion/expiry,      
                                   manage linked  consent history.      
                                   accounts.                            

  UM-008         Balance           Monitor        Permissioned access,  NOT STARTED
                 Monitoring        supported      notification          
                                   balances and   preferences, data     
                                   alert users to freshness.            
                                   relevant                             
                                   changes.                             
  ------------------------------------------------------------------------------------

**Open feasibility questions** - Which Ethiopian institutions provide
usable, authorized APIs? - Which allow account information access,
payment initiation, or both? - What are the commercial terms, rate
limits, security requirements and certification processes? - Can
customers connect accounts directly, or must access occur through a
licensed aggregator/partner? - What data can be stored, for how long,
and under what consent?

## 4.2 System 02 --- SmartPay AI

**Purpose:** A multilingual conversational financial assistant that
helps users understand and manage their finances.

Example: - User: "How much did I spend this month?" - Assistant: Shows
available transaction data, categories, date range, missing-provider
caveats and a clear breakdown. - User: "Send 500 birr to my brother." -
Assistant: Identifies the intended recipient, displays destination
details, amount, fee and source, asks for explicit confirmation and
required authentication, then uses an authorized provider. It reports
the authoritative outcome and provides a receipt.

  -----------------------------------------------------------------------------------------
  ID             Feature          Description        Key dependencies /      Status
                                                     safeguards              
  -------------- ---------------- ------------------ ----------------------- --------------
  AI-001         Conversational   Understand         Ground answers in       NOT STARTED
                 Text Assistant   financial          authorized data;        
                                  questions and      clarify ambiguity;      
                                  commands in        protect private         
                                  natural language.  information.            

  AI-002         Voice Assistant  Accept spoken      Speech recognition,     NOT STARTED
                                  financial          language evaluation,    
                                  questions and      consent and             
                                  instructions.      confirmation.           

  AI-003         Amharic          Support Amharic    Native-speaker          NOT STARTED
                                  conversations and  evaluation, dialect and 
                                  financial          script testing.         
                                  terminology.                               

  AI-004         Afaan Oromo      Support Afaan      Native-speaker          NOT STARTED
                                  Oromo              evaluation, dialect and 
                                  conversations and  script testing.         
                                  financial                                  
                                  terminology.                               

  AI-005         English          Support English    Financial-language      NOT STARTED
                                  conversations and  accuracy and            
                                  financial          accessibility.          
                                  terminology.                               

  AI-006         Tigrinya         Support Tigrinya   Native-speaker          NOT STARTED
                                  conversations and  evaluation, dialect and 
                                  financial          script testing.         
                                  terminology.                               

  AI-007         Spending         Explain spending   Complete/partial-data   NOT STARTED
                 Analysis         over selected      disclosure and          
                                  periods.           traceable calculations. 

  AI-008         Automatic        Classify           Explain uncertain       NOT STARTED
                 Expense          transactions into  categories; allow user  
                 Categorization   categories.        correction.             

  AI-009         Spending         Estimate likely    Statistical validation, NOT STARTED
                 Predictions      future spending.   uncertainty ranges, no  
                                                     guaranteed forecasts.   

  AI-010         Financial        Help users plan    Clear assumptions, user NOT STARTED
                 Planning         budgets and goals. control, non-deceptive  
                                                     recommendations.        

  AI-011         Bill Reminders   Identify and       User permission,        NOT STARTED
                                  remind users about recurrence              
                                  upcoming bills.    confirmation,           
                                                     notification controls.  

  AI-012         Anomaly          Identify unusual   Risk evaluation,        NOT STARTED
                 Detection        activity or        false-positive review   
                                  financial          and user protection.    
                                  patterns.                                  

  AI-013         Payment          Convert a          Explicit confirmation,  NOT STARTED
                 Instructions     natural-language   strong authentication,  
                 from             request into a     limits and idempotency. 
                 Conversations    structured payment                         
                                  draft.                                     

  AI-014         Financial        Produce            Accurate data windows,  NOT STARTED
                 Reports          weekly/monthly     source coverage and     
                                  summaries and      export privacy.         
                                  reports.                                   
  -----------------------------------------------------------------------------------------

**AI design rules** - Separate language understanding from the
deterministic payment engine. - Do not let a language model calculate
authoritative balances or fees when exact source data is available. -
The payment service, not the AI, enforces limits and authorization. -
Never infer a recipient from an ambiguous name without confirmation. -
Support text alternatives for voice. - Make unsupported languages or
low-confidence recognition visible to the user.

## 4.3 System 03 --- SafePay & Scam Shield (SP)

**Purpose:** Reduce the risk of scams, impersonation, mistaken transfers
and suspicious merchant activity.

  --------------------------------------------------------------------------------------------
  ID             Feature           Description             Key dependencies /   Status
                                                           safeguards           
  -------------- ----------------- ----------------------- -------------------- --------------
  SP-001         Recipient         Show verified recipient Reliable identity    NOT STARTED
                 Verification      details before payment. matching and         
                                                           provider-supported   
                                                           verification.        

  SP-002         Known Fraud       Use verified reports    Lawful data sources, NOT STARTED
                 Intelligence      and trusted signals     moderation,          
                                   about known fraud       evidence,            
                                   activity.               correction/appeal    
                                                           process.             

  SP-003         Suspicious        Identify unusual        Risk models, privacy NOT STARTED
                 Payment-Pattern   transaction patterns.   controls,            
                 Detection                                 explainability and   
                                                           false-positive       
                                                           handling.            

  SP-004         Merchant          Show merchant           KYC/KYB checks and   NOT STARTED
                 Verification      identity/verification   ongoing monitoring   
                                   status.                 through authorized   
                                                           processes.           

  SP-005         Risk              Display risk levels     Clear meaning,       NOT STARTED
                 Classification    such as                 confidence and       
                                   green/yellow/red.       limitations; no      
                                                           guarantee of safety. 

  SP-006         Payment           Present recipient,      Accurate transaction NOT STARTED
                 Protection        amount, purpose and     preview and user     
                                   warnings before         acknowledgement.     
                                   confirmation.                                

  SP-007         Suspicious        Analyze user-submitted  User consent,        NOT STARTED
                 Message Detection messages for scam       privacy, safe        
                                   indicators.             handling of message  
                                                           content.             

  SP-008         Impersonation     Detect possible         Reliable reference   NOT STARTED
                 Detection         impersonation of        data and careful     
                                   people, merchants or    wording.             
                                   institutions.                                

  SP-009         Fake Receipt      Help identify           Verification against NOT STARTED
                 Detection         suspicious or altered   authoritative        
                                   payment receipts.       transaction records; 
                                                           images alone are not 
                                                           proof.               

  SP-010         Dispute           Submit, track and       Partner workflows,   NOT STARTED
                 Management        manage                  evidence,            
                                   complaints/disputes.    service-level        
                                                           targets and          
                                                           escalation.          

  SP-011         Emergency Lock    Quickly restrict        Secure recovery,     NOT STARTED
                                   account/payment         clear lock scope,    
                                   functions after         audit trail and      
                                   suspected compromise.   support escalation.  

  SP-012         Lost Phone        Secure an account when  Alternative identity NOT STARTED
                 Protection        a device is lost or     verification,        
                                   stolen.                 session/device       
                                                           revocation and       
                                                           recovery process.    
  --------------------------------------------------------------------------------------------

## 4.4 System 04 --- Conditional Payments

**Purpose:** Support transactions in which payment release depends on
agreed conditions, such as delivery or completion of a service.

Example: A buyer purchases a laptop. 1. Buyer and seller agree on the
item, amount, conditions and dispute process. 2. Buyer initiates a
protected transaction. 3. Funds are held by a legally authorized
escrow/safeguarding partner or another approved arrangement. 4. Seller
receives the agreed delivery instruction. 5. Buyer confirms delivery or
a defined evidence/timeout process applies. 6. Funds are released
according to the approved terms. 7. If a dispute occurs, the agreed
dispute procedure applies.

Potential use cases: vehicles, electronics, furniture, freelance
services, equipment rentals and business transactions.

  -------------------------------------------------------------------------------------
  ID             Feature         Description          Key dependencies / Status
                                                      safeguards         
  -------------- --------------- -------------------- ------------------ --------------
  CP-001         Protected       Create a transaction Legal structure,   NOT STARTED
                 Transaction     with buyer, seller,  partner and clear  
                 Creation        amount and           terms.             
                                 conditions.                             

  CP-002         Buyer           Show buyer the       Accurate           NOT STARTED
                 Protection      conditions and       disclosures; no    
                                 available            unsupported        
                                 protections.         guarantee.         

  CP-003         Seller          Provide seller with  Agreed terms and   NOT STARTED
                 Instructions    delivery/service     verified seller    
                                 instructions.        details.           

  CP-004         Completion      Capture delivery or  Evidence policy,   NOT STARTED
                 Confirmation    service-completion   authentication and 
                                 confirmation.        anti-coercion      
                                                      considerations.    

  CP-005         Conditional     Release funds when   Licensed           NOT STARTED
                 Release         authorized           partner/approved   
                                 conditions are met.  custody            
                                                      arrangement and    
                                                      deterministic      
                                                      state machine.     

  CP-006         Dispute         Pause and route      Independent rules, NOT STARTED
                 Handling        contested            evidence handling  
                                 transactions through and escalation.    
                                 agreed process.                         

  CP-007         Refund          Support refunds      Partner            NOT STARTED
                 Procedures      under agreed         capability, refund 
                                 conditions.          policy and audit   
                                                      trail.             

  CP-008         Agreement       Preserve transaction Legal review,      NOT STARTED
                 Records         terms and            versioning, secure 
                                 acknowledgements.    records.           

  CP-009         Notifications   Keep parties         Privacy,           NOT STARTED
                 and History     informed and show    notification       
                                 transaction history. preferences and    
                                                      authoritative      
                                                      status.            
  -------------------------------------------------------------------------------------

**Hard boundary:** Do not build a feature that receives or holds
customer funds in NEXAPAY-controlled accounts unless the exact
arrangement is legally authorized. A UI prototype or sandbox simulation
is not a live escrow service.

## 4.5 System 05 --- Global QR

**Purpose:** Provide a consistent QR payment and merchant-management
experience across supported payment providers and applicable national
payment infrastructure.

**Important:** NEXAPAY must research and integrate with the applicable
Ethiopian national interoperable QR standard/scheme. Do not claim to
have invented, replaced or independently established national QR
interoperability.

  -------------------------------------------------------------------------------------
  ID             Feature          Description          Key dependencies  Status
                                                       / safeguards      
  -------------- ---------------- -------------------- ----------------- --------------
  QR-001         Merchant QR      Generate or          Scheme/provider   NOT STARTED
                 Generation       provision merchant   rules and         
                                  QR codes.            merchant          
                                                       verification.     

  QR-002         QR Scanning      Scan supported       Standard          NOT STARTED
                                  payment QR codes.    compliance,       
                                                       secure parsing    
                                                       and               
                                                       anti-tampering    
                                                       checks.           

  QR-003         Interoperable    Initiate payments    Scheme            NOT STARTED
                 Payment          through              membership,       
                 Experience       participating        participant       
                                  providers/schemes.   connectivity and  
                                                       approvals.        

  QR-004         Payment          Show authoritative   Verified          NOT STARTED
                 Confirmation     payment outcome.     callback/status   
                                                       query; pending is 
                                                       not success.      

  QR-005         Automatic        Match QR payments to Settlement data,  NOT STARTED
                 Reconciliation   merchant records.    references and    
                                                       exception         
                                                       handling.         

  QR-006         Refund           Support merchant     Provider/scheme   NOT STARTED
                 Management       refund workflows     refund support    
                                  where permitted.     and permissions.  

  QR-007         Multiple         Allow authorized     Roles,            NOT STARTED
                 Merchant         staff to use         permissions and   
                 Employees        merchant QR tools.   audit logs.       

  QR-008         Merchant         Report QR sales and  Accurate data and NOT STARTED
                 Analytics        trends.              role-based        
                                                       access.           

  QR-009         Loyalty          Connect QR payments  Consent, fraud    NOT STARTED
                 Integration      to merchant loyalty  controls and      
                                  features.            clear rewards     
                                                       terms.            

  QR-010         Transaction      Export/search QR     Data retention,   NOT STARTED
                 Reporting        payment records.     access control    
                                                       and tax/legal     
                                                       review.           
  -------------------------------------------------------------------------------------

## 4.6 System 06 --- FamilyBank

**Purpose:** Help households coordinate budgets, allowances and shared
savings while preserving individual privacy and control.

  --------------------------------------------------------------------------------
  ID             Feature        Description        Key dependencies Status
                                                   / safeguards     
  -------------- -------------- ------------------ ---------------- --------------
  FB-001         Family Spaces  Create a           Clear ownership  NOT STARTED
                                household/family   and membership   
                                financial space.   rules.           

  FB-002         Member         Invite family      Identity         NOT STARTED
                 Invitations    members to join.   verification and 
                                                   secure           
                                                   invitation flow. 

  FB-003         Permissions    Assign roles and   Least privilege  NOT STARTED
                                permission levels. and revocable    
                                                   permissions.     

  FB-004         Shared         Plan household     Clear            NOT STARTED
                 Household      income and         data-sharing     
                 Budget         expenses.          choices.         

  FB-005         Allowance      Set and monitor    Age/guardian     NOT STARTED
                 Management     allowances.        rules where      
                                                   minors are       
                                                   involved;        
                                                   partner support  
                                                   if money moves.  

  FB-006         Spending       Set optional       Enforceable      NOT STARTED
                 Limits         spending limits.   payment controls 
                                                   and clear        
                                                   exceptions.      

  FB-007         Shared Savings Create household   Authorized       NOT STARTED
                 Goals          savings targets.   savings provider 
                                                   if actual funds  
                                                   are deposited.   

  FB-008         Household      Track shared       Manual and       NOT STARTED
                 Expense        expenses.          connected-data   
                 Tracking                          options; privacy 
                                                   controls.        

  FB-009         Emergency      Request help from  Recipient        NOT STARTED
                 Money Requests family members.    confirmation and 
                                                   authorized       
                                                   payment rails.   

  FB-010         Family Reports Summarize shared   Member-level     NOT STARTED
                                household          visibility and   
                                finances.          privacy.         

  FB-011         Privacy        Control what each  Fine-grained     NOT STARTED
                 Controls       family member can  authorization    
                                see.               and audit trail. 
  --------------------------------------------------------------------------------

**Safeguard:** Child-related products require appropriate age, guardian
consent, privacy, safeguarding and regulatory review. Do not assume
every family member should see every other member's transactions.

## 4.7 System 07 --- MerchantOS / NEXAPAY Business

**Purpose:** A merchant/business operating toolkit that provides payment
acceptance and useful business operations beyond payment processing.
This is a major potential revenue line.

Example dashboard: - Today's sales: 18,500 ETB - Transactions: 47 -
Pending payments: 2 - Refunds: 1 - Recorded expenses: 3,200 ETB

These figures are illustrative only.

  ------------------------------------------------------------------------------------------
  ID             Feature          Description           Key dependencies /    Status
                                                        safeguards            
  -------------- ---------------- --------------------- --------------------- --------------
  MO-001         Merchant         Register a            KYC/KYB, eligibility  NOT STARTED
                 Registration     merchant/business.    and partner rules.    

  MO-002         Merchant         Verify business and   Lawful                NOT STARTED
                 Verification     authorized            identity/business     
                                  representatives.      checks and ongoing    
                                                        review.               

  MO-003         Payment          Accept payments       Acquirer/PSP          NOT STARTED
                 Acceptance       through supported     agreements, scheme    
                                  providers.            access and            
                                                        settlement.           

  MO-004         QR Tools         Create and manage     QR scheme/provider    NOT STARTED
                                  merchant QR           requirements.         
                                  acceptance.                                 

  MO-005         Sales Dashboard  View sales, payments  Accurate transaction  NOT STARTED
                                  and performance.      and settlement data.  

  MO-006         Digital Receipts Issue searchable      Receipt integrity and NOT STARTED
                                  digital receipts.     required business     
                                                        details.              

  MO-007         Automatic        Match sales,          Partner settlement    NOT STARTED
                 Reconciliation   payments, fees and    files/APIs and        
                                  settlements.          exception workflow.   

  MO-008         Refund           Initiate and track    Provider permissions  NOT STARTED
                 Management       supported refunds.    and clear policies.   

  MO-009         Inventory        Track products,       Product catalog and   NOT STARTED
                 Management       quantities and stock  audit history.        
                                  movement.                                   

  MO-010         Customer         Maintain permitted    Data minimization,    NOT STARTED
                 Management       customer records.     consent and privacy.  

  MO-011         Customer Credit  Record                Do not imply NEXAPAY  NOT STARTED
                 Records          merchant-managed      itself lends; legal   
                                  customer              and privacy review.   
                                  credit/receivables.                         

  MO-012         Employee         Create staff accounts Role-based access,    NOT STARTED
                 Accounts         and permissions.      MFA and audit trail.  

  MO-013         Supplier         Maintain supplier     Data accuracy and     NOT STARTED
                 Management       records and balances. access controls.      

  MO-014         Supplier         Prepare or initiate   Partner payment       NOT STARTED
                 Payments         authorized supplier   rails, approval       
                                  payments.             workflow and          
                                                        confirmation.         

  MO-015         Sales Reports    Generate daily,       Correct time zones,   NOT STARTED
                                  weekly and monthly    refunds and           
                                  reports.              settlement treatment. 

  MO-016         Expense Tracking Record and categorize Manual/imported data  NOT STARTED
                                  business expenses.    provenance and access 
                                                        control.              

  MO-017         Tax-Ready        Produce reports that  Ethiopian             NOT STARTED
                 Reports          help merchants        tax/e-invoicing rules 
                                  prepare tax records.  and qualified review; 
                                                        do not claim          
                                                        certification without 
                                                        it.                   

  MO-018         Loyalty Points   Support               Transparent rules,    NOT STARTED
                                  merchant-defined      expiry and abuse      
                                  customer rewards.     prevention.           

  MO-019         Mini Online      Let merchants publish Product accuracy,     NOT STARTED
                 Store            a simple digital      order/refund and      
                                  storefront.           consumer-protection   
                                                        rules.                

  MO-020         Business APIs    Allow authorized      API security, scopes, NOT STARTED
                                  third-party systems   rate limits and       
                                  to integrate.         developer terms.      

  MO-021         Multiple         Manage multiple       Branch roles,         NOT STARTED
                 Branches         business locations.   consolidated          
                                                        reporting and         
                                                        settlement mapping.   

  MO-022         Business         Provide useful sales  Data quality,         NOT STARTED
                 Analytics        and operational       explainability and    
                                  insights.             privacy.              
  ------------------------------------------------------------------------------------------

**Business model hypotheses:** merchant subscription tiers, paid
business tools, approved integration/service fees and permitted
payment-related revenue. Validate pricing and legal constraints before
choosing.

## 4.8 System 08 --- TapPay

**Purpose:** Contactless payment experience using supported NFC-enabled
devices, payment credentials and compatible terminals.

  ---------------------------------------------------------------------------------------------
  ID             Feature          Description                 Key dependencies / Status
                                                              safeguards         
  -------------- ---------------- --------------------------- ------------------ --------------
  TP-001         NFC Capability   Support NFC-based           Device/OS          NOT STARTED
                                  interactions where devices  capability and     
                                  permit.                     approved use case. 

  TP-002         Tokenized        Use                         Issuer, network,   NOT STARTED
                 Payment          network/provider-approved   token service and  
                 Credentials      tokens instead of exposing  certification.     
                                  raw credentials.                               

  TP-003         Contactless      Pay at compatible           Payment            NOT STARTED
                 Payments         contactless terminals.      network/acquirer   
                                                              participation and  
                                                              approvals.         

  TP-004         Terminal         Integrate with supported    Certified terminal NOT STARTED
                 Integration      payment terminals.          ecosystem and      
                                                              partner access.    

  TP-005         Wearable         Support compatible          Device ecosystem,  NOT STARTED
                 Payments         watches/wearables if        tokenization and   
                                  feasible.                   partner approval.  

  TP-006         Payment          Apply required customer     Strong             NOT STARTED
                 Authentication   verification.               authentication and 
                                                              risk-based         
                                                              controls.          

  TP-007         Payment          Notify users of contactless Authoritative      NOT STARTED
                 Notifications    activity.                   transaction events 
                                                              and user           
                                                              preferences.       
  ---------------------------------------------------------------------------------------------

**Hard boundary:** NFC hardware access alone does not make an app a
certified payment product. TapPay depends on the applicable issuer,
scheme, tokenization, terminal, OS and regulatory ecosystem.

## 4.9 System 09 --- Smart Savings

**Purpose:** Help customers build savings habits through goals, rules,
projections and partner-supported saving arrangements.

  ------------------------------------------------------------------------------------
  ID             Feature        Description      Key dependencies /     Status
                                                 safeguards             
  -------------- -------------- ---------------- ---------------------- --------------
  SS-001         Automatic      Move an          Authorized financial   NOT STARTED
                 Savings        authorized       institution/partner    
                                amount toward a  and explicit mandate.  
                                savings                                 
                                destination                             
                                automatically.                          

  SS-002         Purchase       Round a purchase Access to transaction  NOT STARTED
                 Round-Ups      and direct the   data and authorized    
                                difference to    transfer/deposit       
                                savings          arrangement.           
                                (example: 185                           
                                ETB rounds to                           
                                200 ETB; 15 ETB                         
                                is allocated).                          

  SS-003         Daily/Weekly   Set recurring    Partner capability,    NOT STARTED
                 Savings        savings          sufficient-funds       
                                contributions.   checks and revocation. 

  SS-004         Target-Based   Create savings   Distinguish tracking   NOT STARTED
                 Savings        goals with       goals from actual      
                                target           deposits.              
                                amount/date.                            

  SS-005         Group Savings  Coordinate group Legal model, group     NOT STARTED
                                savings goals.   permissions and        
                                                 custody rules.         

  SS-006         Emergency      Help users plan  Educational/planning   NOT STARTED
                 Savings Goals  emergency        capability; actual     
                                reserves.        deposit via authorized 
                                                 partner.               

  SS-007         Savings        Estimate         Assumptions and        NOT STARTED
                 Projections    progress and     uncertainty            
                                completion       disclosure.            
                                dates.                                  

  SS-008         Automatic      Configure        Scoped mandates,       NOT STARTED
                 Contribution   amount, schedule limits, confirmation   
                 Rules          and conditions.  and cancellation.      

  SS-009         Progress       Report           Accurate source        NOT STARTED
                 Reports        contributions    records and data       
                                and goal         provenance.            
                                progress.                               
  ------------------------------------------------------------------------------------

**Hard boundary:** NEXAPAY must not accept deposits or represent itself
as a deposit-taking institution without the required authorization. A
savings-goal tracker can be built separately from a regulated savings
product.

## 4.10 System 10 --- NEXAPAY Global

**Purpose:** Provide international payment and remittance experiences
through authorized providers and compliant arrangements.

  --------------------------------------------------------------------------------------------
  ID             Feature         Description           Key dependencies /       Status
                                                       safeguards               
  -------------- --------------- --------------------- ------------------------ --------------
  NG-001         International   Enable eligible       Licensed remittance      NOT STARTED
                 Remittances     cross-border          partners, FX and         
                                 transfers.            country-specific         
                                                       compliance.              

  NG-002         Transfer        Show international    Partner status APIs and  NOT STARTED
                 Tracking        transfer progress.    clearly defined states.  

  NG-003         FX Information  Display exchange      Reliable rate source,    NOT STARTED
                                 rates and conversion  timestamp and fee/spread 
                                 estimates.            disclosure.              

  NG-004         Transparent     Show applicable fees  Partner pricing and      NOT STARTED
                 Fees            before confirmation.  complete fee disclosure. 

  NG-005         Recipient       Notify recipients     Consent, delivery        NOT STARTED
                 Notifications   about incoming        channels and privacy.    
                                 transfers.                                     

  NG-006         Multiple Payout Offer supported       Local licensed payout    NOT STARTED
                 Options         payout methods.       partners and country     
                                                       availability.            

  NG-007         International   Support eligible      Issuer/acquirer/scheme   NOT STARTED
                 Merchant        international         participation, FX and    
                 Payments        purchases/payments.   compliance.              

  NG-008         Approved        Facilitate eligible   Authorized               NOT STARTED
                 Education       education-related     institutions/providers   
                 Payments        payments.             and applicable FX rules. 

  NG-009         Business        Support compliant     Trade/FX rules, partner  NOT STARTED
                 International   business payment      integrations and         
                 Payment         workflows.            business verification.   
                 Integrations                                                   
  --------------------------------------------------------------------------------------------

**Hard boundary:** International money movement and foreign exchange
require jurisdiction-specific legal and partner validation. Do not
promise a corridor, currency, payout method or settlement time without
verified provider capability.

## 4.11 System 11 --- Supporting Features (EX)

  --------------------------------------------------------------------------------------------
  ID             Feature         Description               Key dependencies /   Status
                                                           safeguards           
  -------------- --------------- ------------------------- -------------------- --------------
  EX-001         Payment Undo    Let a sender request that Recipient consent    NOT STARTED
                 Request         a recipient return an     and                  
                                 accidental payment. This  provider-supported   
                                 is a request, not a       return flow.         
                                 unilateral reversal of a                       
                                 settled transfer.                              

  EX-002         Scheduled       Schedule an authorized    Valid mandate,       NOT STARTED
                 Payments        payment for a future      available funds,     
                                 date/time.                expiry, cancellation 
                                                           and provider         
                                                           capability.          

  EX-003         SplitPay        Divide a shared expense   Clear amounts,       NOT STARTED
                                 among multiple people.    participants and     
                                                           payment              
                                                           confirmation.        

  EX-004         Pay by Voice    Prepare a payment         Recognition          NOT STARTED
                                 instruction by voice.     confidence,          
                                                           recipient            
                                                           confirmation and     
                                                           explicit             
                                                           authorization.       

  EX-005         Digital         Search, store and         Data security,       NOT STARTED
                 Receipts        organize receipts.        authenticity         
                                                           indicators and       
                                                           export controls.     

  EX-006         Emergency Lock  Immediately secure        Recovery, scope      NOT STARTED
                                 supported payment         clarity, secure      
                                 functions.                reactivation.        

  EX-007         Lost Phone      Secure account after      Device/session       NOT STARTED
                 Protection      device loss.              revocation and safe  
                                                           identity recovery.   

  EX-008         Payment Request Request money using a     Recipient            NOT STARTED
                                 phone number or supported resolution, privacy  
                                 identifier.               and anti-spam        
                                                           controls.            

  EX-009         Financial       Create a consent-based    User-controlled      NOT STARTED
                 Passport        summary of financial      sharing, limited     
                                 activity.                 validity and         
                                                           privacy.             

  EX-010         Subscription    Detect and manage         Transaction-data     NOT STARTED
                 Manager         recurring                 coverage and clear   
                                 payments/subscriptions.   cancellation         
                                                           limitations.         

  EX-011         Business API    Provide secure APIs for   Developer identity,  NOT STARTED
                                 external applications.    OAuth/scopes,        
                                                           signing, rate limits 
                                                           and monitoring.      

  EX-012         Smart           Deliver relevant          User preferences,    NOT STARTED
                 Notifications   financial alerts.         urgency controls and 
                                                           notification         
                                                           security.            
  --------------------------------------------------------------------------------------------

## 4.12 System 12 --- Financial Autopilot (FA)

**Purpose:** A long-term, permission-based financial planning and
automation assistant.

Example: - User receives approximately 25,000 ETB monthly. - User wants
to plan 5,000 ETB of savings and pay electricity and internet bills. -
NEXAPAY analyzes authorized data, identifies recurring bills, proposes a
budget, forecasts upcoming expenses, estimates remaining balance and
asks the user to authorize any financial actions.

  ----------------------------------------------------------------------------------
  ID             Feature            Description     Key dependencies  Status
                                                    / safeguards      
  -------------- ------------------ --------------- ----------------- --------------
  FA-001         Income Pattern     Identify        Data coverage and NOT STARTED
                 Detection          recurring       user correction.  
                                    income patterns                   
                                    from authorized                   
                                    data.                             

  FA-002         Recurring Expense  Identify        Reliable          NOT STARTED
                 Identification     recurring bills transaction       
                                    and expenses.   history and       
                                                    confidence        
                                                    indicators.       

  FA-003         Financial Planning Suggest a       User goals,       NOT STARTED
                                    practical       transparent       
                                    allocation      assumptions and   
                                    plan.           no guaranteed     
                                                    outcomes.         

  FA-004         Savings Automation Carry out       Licensed partner, NOT STARTED
                                    authorized      scoped mandate    
                                    savings         and limits.       
                                    instructions.                     

  FA-005         Bill Planning      Plan upcoming   Verified billers, NOT STARTED
                                    bill payments.  due dates and     
                                                    authorization.    

  FA-006         Budget             Recommend       Explainability    NOT STARTED
                 Recommendations    budgets based   and user control. 
                                    on user data                      
                                    and goals.                        

  FA-007         Balance            Forecast likely Uncertainty,      NOT STARTED
                 Forecasting        future balance. incomplete-data   
                                                    disclosure and    
                                                    scenario          
                                                    assumptions.      

  FA-008         Insufficient Funds Warn when       Accurate timing   NOT STARTED
                 Predictions        upcoming        and cautious      
                                    obligations may language.         
                                    exceed expected                   
                                    funds.                            

  FA-009         Recommendations    Suggest         Non-coercive,     NOT STARTED
                                    practical       transparent and   
                                    actions to      relevant          
                                    improve         suggestions.      
                                    financial                         
                                    organization.                     

  FA-010         Permission-Based   Execute only    Scoped            NOT STARTED
                 Automation         specifically    permissions,      
                                    authorized      authentication,   
                                    financial       policy engine and 
                                    instructions.   audit logs.       

  FA-011         Transaction Limits Let users       Server-side       NOT STARTED
                                    define limits   enforcement and   
                                    for automation. clear defaults.   

  FA-012         Revocable          Pause or revoke Immediate         NOT STARTED
                 Authorization      automation      enforcement and   
                                    permissions.    revocation audit. 

  FA-013         Automation History Show proposed,  Immutable event   NOT STARTED
                                    approved,       trail and         
                                    attempted,      authoritative     
                                    completed and   provider status.  
                                    failed actions.                   
  ----------------------------------------------------------------------------------

**Hard boundary:** Financial Autopilot is not an unconstrained AI agent
with access to money. It is a policy-controlled workflow engine. Every
mandate must specify scope, accounts, amount limits, frequency, expiry,
conditions and revocation behavior.

------------------------------------------------------------------------

# 5. PRODUCT RELEASE STRATEGY AND GENERATIONS

The full vision is retained, but the product must be released in
evidence-based stages. The sequence below is provisional and must be
revised after discovery, regulatory analysis and partner discussions.

## Generation 0 --- Feasibility and foundations

-   Validate real customer problems.
-   Validate market size and willingness to pay.
-   Map competitors and existing national infrastructure.
-   Establish regulatory operating model.
-   Identify provider APIs and potential partners.
-   Validate the economics of each service.
-   Define the smallest useful launch product.
-   Build a non-production prototype only when it helps validate user
    needs or partner feasibility.

**Exit gate:** A written feasibility assessment with evidence, named
dependencies, risks, and an approved first-release scope.

## Generation 1 --- Initial useful product (candidate scope, not yet approved)

Potential components: - Core customer identity, authentication, consent
and profile. - Secure account overview with clearly marked supported
data sources. - Transaction history/aggregation where authorized. -
Basic payment initiation through one or more authorized partners, if
permitted and available. - Payment status and receipt experience. - QR
payment experience using approved scheme/provider integration, if
feasible. - Merchant dashboard and reconciliation foundation. - Basic
SmartPay AI for financial questions using verified available data;
payment execution only if the partner and controls allow it. - Support,
complaints, notifications, audit and operational monitoring.

**Do not assume all listed items can be launched together.** Select
based on partner access, legal feasibility, cost, customer value and
risk.

## Generation 2 --- Trust, household and business depth

Potential components: - SafePay and Scam Shield. - Dispute workflow
enhancements. - FamilyBank. - Conditional Payments only after approved
custody/escrow structure. - Smart Savings through an authorized
institution. - Expanded MerchantOS inventory, customer, supplier and
analytics functions.

## Generation 3 --- Advanced financial infrastructure

Potential components: - TapPay. - NEXAPAY Global. - Financial
Autopilot. - Advanced multi-provider routing. - Broader API ecosystem
and country expansion.

**Release principle:** A feature can be designed early, but cannot be
represented as live until its legal, partner, technical, security,
operational and testing requirements have passed.

------------------------------------------------------------------------

# 6. STAGE-BY-STAGE PROJECT ROADMAP --- START TO END

Every stage must produce documented outputs and pass an exit gate. A
later stage may begin preparatory work in parallel only when doing so
does not create unsafe assumptions or expensive rework.

## Stage 0 --- Project initialization and governance

**Status: IN PROGRESS --- this master file is the first project-control
artifact.**

Tasks: - Establish repository and document structure. - Establish
project owner and decision process. - Maintain master feature
register. - Maintain status dashboard, decision log and change
history. - Agree on status vocabulary and evidence rules. - Establish
secure handling rules for credentials and customer data.

Deliverables: - Master project blueprint. - Feature register. - Project
status file. - Decision log. - Change history. - Repository conventions.

Exit gate: - Project owner accepts the control system and this
blueprint.

## Stage 1 --- Product discovery

**Status: NOT STARTED.**

Tasks: - Define customer segments: individuals, households,
micro-merchants, SMEs, larger merchants and relevant institutions. -
Identify and rank customer problems through interviews, observation and
surveys. - Separate observed facts from assumptions. - Map customer
journeys and pain points. - Determine which problems are frequent,
expensive, risky or poorly served. - Assess smartphone access,
connectivity, language and digital-finance literacy. - Identify
accessibility and trust barriers. - Test whether a unified financial
view is genuinely valuable and feasible. - Test merchant willingness to
pay for business tools. - Test the value of AI, fraud protection and
other differentiators.

Required deliverables: - Discovery plan and interview guide. - Customer
segment definitions. - Interview/observation notes with consent. -
Problem inventory. - Evidence and assumption register. - Prioritized
problem statements. - Initial product opportunity assessment.

Exit gate: - Evidence supports a defined initial customer and problem,
or the concept is revised with a recorded decision.

**Research integrity:** AI must never invent interviews, customer
quotes, survey results or market validation. Label desk research
separately from primary research.

## Stage 2 --- Market and competitor research

**Status: NOT STARTED.**

Research: - Ethiopian banks and their digital channels. - Mobile-money
providers and wallet services. - National payment infrastructure and
interoperability initiatives. - QR payment ecosystem and applicable
standard. - Payment aggregators, processors and fintech companies. -
Merchant POS, accounting, inventory and e-commerce tools. - Remittance
and FX providers. - Fraud-prevention and identity systems. - Relevant
international products for design and business-model learning.

For each competitor/provider, record: - Verified capabilities. -
Customer segments. - Availability and geographic coverage. - Supported
channels and languages. - Published fees and limits, with date/source. -
Merchant acceptance and settlement model. - API availability and
developer documentation. - Integration/partnership process. - Strengths,
weaknesses and customer complaints, with evidence. - What NEXAPAY could
do differently and why it matters.

Required deliverables: - Competitor matrix. - Provider ecosystem map. -
Feature comparison. - Pricing/fee comparison. - Opportunity and
differentiation analysis. - Dated source register.

Exit gate: - A defensible, evidence-backed market position and initial
opportunity.

## Stage 3 --- Regulatory, legal and compliance feasibility

**Status: NOT STARTED --- CRITICAL PATH.**

Tasks: - Map each proposed feature to potentially regulated
activities. - Research current National Bank of Ethiopia requirements
and other applicable Ethiopian laws/rules. - Identify whether NEXAPAY
acts as a technology provider, agent, payment service provider, payment
instrument issuer, aggregator, processor, merchant service provider or
another category. - Determine requirements for customer funds,
safeguarding, settlement, agent arrangements and outsourcing. - Review
KYC, AML/CFT, sanctions and transaction monitoring obligations. - Review
consumer protection, complaints, disclosures and error resolution. -
Review privacy, personal data, cybersecurity, data localization/hosting
and retention requirements. - Review QR scheme and payment-system
participation requirements. - Review cross-border remittance and
foreign-exchange restrictions. - Review digital identity and e-signature
requirements where relevant. - Identify required licenses, approvals,
registrations, audits, capital and governance. - Obtain qualified local
legal advice and written regulator/partner guidance where necessary.

Deliverables: - Regulatory activity map. - Legal issues register. -
License/approval matrix by feature. - Partner-dependent activity
matrix. - KYC/AML/CFT requirements outline. - Privacy/data protection
requirements outline. - Regulatory risk assessment. - Written legal
review.

Exit gate: - No launch-critical activity proceeds without a documented,
credible legal route and assigned compliance owner.

## Stage 4 --- Business model and financial feasibility

**Status: NOT STARTED.**

Tasks: - Estimate customer acquisition costs. - Estimate partner
integration and certification costs. - Estimate cloud, security, support
and operations costs. - Estimate compliance, legal, audit and insurance
costs. - Identify revenue sources that are lawful and commercially
realistic. - Test merchant subscription pricing and value. - Model
payment-related fees only where permitted. - Estimate transaction
volume, revenue, gross margin and support burden. - Model low/base/high
adoption scenarios. - Model fraud, chargeback, dispute and operational
losses. - Identify funding requirements and runway. - Decide whether the
first launch can be delivered with the available team and resources.

Deliverables: - Business model canvas. - Pricing hypotheses. - 3-year
financial model. - Unit economics. - Funding and partnership strategy. -
Go/no-go recommendation.

Exit gate: - A realistic, approved business model with explicit
assumptions and risk ranges.

## Stage 5 --- Product requirements and scope definition

**Status: NOT STARTED.**

Tasks: - Convert validated problems into user stories. - Define
first-release scope and later releases. - Specify functional
requirements for every selected feature. - Specify non-functional
requirements: performance, availability, scalability, accessibility,
observability and recovery. - Define roles, permissions and account
states. - Define transaction lifecycle and error states. - Define
acceptance criteria. - Define out-of-scope items. - Map every feature to
legal and partner dependencies.

Deliverables: - Product Requirements Document (PRD). - Detailed feature
specifications. - User stories and acceptance criteria. - Prioritized
backlog. - Release scope. - Requirements traceability matrix.

Exit gate: - Requirements are testable, internally consistent and
approved.

## Stage 6 --- User journeys and service design

**Status: NOT STARTED.**

Tasks: - Map onboarding and identity verification. - Map account linking
and consent. - Map viewing balances and transaction history. - Map
payment creation, review, authorization and status. - Map failed,
delayed, duplicate and reversed transactions. - Map merchant onboarding
and settlement. - Map complaints, disputes and refunds. - Map lost
device, account lock and recovery. - Map AI conversations and
confirmation. - Map accessibility, language switching and low-bandwidth
behavior.

Deliverables: - User journey maps. - Service blueprints. - State
diagrams. - Error and exception journeys. - Content and notification
principles.

Exit gate: - Critical user journeys and edge cases are reviewed and
approved.

## Stage 7 --- UX/UI and design system

**Status: NOT STARTED.**

Design direction: - Premium, modern, trustworthy fintech quality. -
Clear, calm interface; avoid generic templates. - Ethiopia-first
usability with an international-quality visual system. - Strong
readability and accessibility. - Work well on affordable Android devices
and unstable/slow networks. - Amharic, Afaan Oromo, English and Tigrinya
language support planned; exact release coverage determined by validated
quality. - ETB and relevant date/calendar formats. - Distinguish
available, pending, failed, reversed and unavailable information. -
Never disguise fees, delays or provider limitations.

Deliverables: - Brand identity and naming clearance plan. - Design
tokens and component library. - Low-fidelity wireframes. - High-fidelity
screens. - Interactive prototype. - Accessibility review. - Localization
review. - Design QA report.

Exit gate: - Approved prototype passes usability review with target
users.

## Stage 8 --- System architecture

**Status: NOT STARTED.**

Tasks: - Choose architecture based on team skills, risk, partner
requirements and operating costs. - Define modular boundaries and trust
boundaries. - Define API strategy and versioning. - Define identity,
consent and authorization architecture. - Define payment orchestration
and provider adapters. - Define double-entry ledger and transaction
state machine if the legal/operating model requires ledger
functionality. - Define reconciliation and settlement architecture. -
Define event processing, idempotency and retries. - Define
observability, incident response and disaster recovery. - Define data
residency and deployment constraints. - Define threat model and security
architecture.

Deliverables: - Architecture overview. - Context/container/component
diagrams. - Architecture Decision Records (ADRs). - API standards. -
Integration patterns. - Transaction lifecycle/state diagrams. - Threat
model. - Capacity and cost estimates.

Exit gate: - Architecture reviewed by experienced fintech/security
engineers and approved.

## Stage 9 --- Database and financial ledger engineering

**Status: NOT STARTED.**

Tasks: - Design identity and account data models. - Design consent and
authorization records. - Design provider connection/token references. -
Design transaction and payment-intent records. - Design immutable
financial journal/ledger if applicable. - Design double-entry accounting
rules and invariants. - Design settlement, fee, refund, reversal and
dispute records. - Design reconciliation records and exception queues. -
Design audit logs and event history. - Define retention, deletion,
archival and privacy controls. - Define backup and restore strategy.

Non-negotiable financial engineering controls: - Never use
floating-point arithmetic for money. - Use precise decimal/minor-unit
representation with explicit currency. - Enforce atomicity and
consistency for financial postings. - Use idempotency keys for payment
and retry operations. - Prevent duplicate posting and replay. - Preserve
immutable journal history; corrections use traceable compensating
entries, not silent edits. - Reconcile internal records with
provider/partner authoritative records. - Separate payment intent,
authorization, execution, settlement and final ledger posting states. -
Define how fees, refunds, reversals and partial settlements are
represented. - Test invariants and failure scenarios.

Deliverables: - ERD and data dictionary. - Ledger specification. -
Transaction state model. - Migration strategy. - Backup/restore plan. -
Data retention schedule.

Exit gate: - Independent review of ledger invariants and failure
handling.

## Stage 10 --- Security, privacy and operational risk

**Status: NOT STARTED --- MUST PRECEDE REAL FINANCIAL DATA OR FUNDS.**

Tasks: - Threat modeling and risk assessment. - Secure authentication
and MFA. - Session/device management. - Role-based and attribute-based
access controls as needed. - Encryption in transit and at rest. - Key
and secrets management. - Tokenization and payment credential
protection. - Secure coding and dependency management. - API security,
rate limits and abuse prevention. - Fraud monitoring and alerting. -
Audit logging and tamper resistance. - Vulnerability scanning and
penetration testing. - Secure mobile storage and root/jailbreak risk
handling. - Account recovery and social-engineering defenses. - Incident
response and breach notification process. - Business continuity and
disaster recovery. - Staff access controls and background-check policies
where appropriate. - Privacy notices, consent, data minimization and
user rights.

Deliverables: - Security architecture. - Threat model. - Privacy impact
assessment. - Secure development standard. - Incident response plan. -
Business continuity/disaster recovery plan. - Penetration test and
remediation reports. - Security sign-off.

Exit gate: - No unresolved critical/high-risk issue that would make the
proposed release unsafe.

## Stage 11 --- Backend development

**Status: NOT STARTED.**

Build only approved requirements: - Identity, account and profile
services. - Consent and authorization service. - Provider
adapter/integration layer. - Payment orchestration. - Transaction
history. - Ledger/accounting services where applicable. - Reconciliation
and settlement workflows. - Notification service. - Merchant services. -
AI orchestration with strict tool permissions. - Fraud/risk services. -
Support/dispute services. - Admin and operations tools. - Audit and
observability.

Requirements: - Modular codebase with clear boundaries. - Documented
APIs and versioning. - Automated tests and code review. - No secrets in
source control. - No production credentials in AI prompts or test
fixtures. - Feature flags for staged rollout. - Safe failure behavior.

Deliverables: - Source code. - API documentation. - Automated test
suite. - Deployment configuration. - Code review records. - Technical
runbooks.

Exit gate: - All required backend acceptance tests pass in a controlled
environment.

## Stage 12 --- Android application

**Status: NOT STARTED.**

Initial platform priority is Android, subject to discovery. Build: -
Onboarding and authentication. - Home/overview. - Supported account
connections. - Balances and transaction history. - Payment
creation/review/confirmation. - QR scanning/payment where authorized. -
Merchant/family/AI functions only when included in approved release
scope. - Receipts, notifications and support. - Device security and
lost-device workflows. - Localization and accessibility.

Requirements: - Test on low- and mid-range Android devices. - Minimize
data and battery use. - Support intermittent connectivity without
falsely showing queued actions as completed payments. - Protect local
data. - Keep payment authorization server-side and partner-compliant.

Exit gate: - Device compatibility, accessibility, security and
user-acceptance tests pass.

## Stage 13 --- iOS application

**Status: NOT STARTED.**

iOS is part of the long-term platform ambition. Timing depends on market
demand, partner requirements, budget and Android launch results.

Deliverables: - iOS application. - Platform security review. - App Store
compliance review. - Device and accessibility tests.

Exit gate: - Approved release scope passes iOS QA and platform
requirements.

## Stage 14 --- Web dashboards and administration

**Status: NOT STARTED.**

Potential surfaces: - Merchant dashboard. - Internal operations
dashboard. - Customer support console. - Compliance/risk operations
tools. - Developer portal/API management. - System administration.

Requirements: - Strict role separation. - MFA for privileged roles. -
Just-in-time access where appropriate. - Sensitive-action approval and
audit trails. - No unrestricted employee access to customer funds or
credentials.

Exit gate: - Role, security, audit and usability tests pass.

## Stage 15 --- External integrations and partner certification

**Status: NOT STARTED.**

Tasks: - Obtain partner documentation and written permission. - Build
isolated provider adapters. - Use sandbox environments first. -
Implement authentication, signing, encryption and key rotation. - Handle
callbacks/webhooks securely. - Verify callback signatures and replay
protections. - Implement retries, idempotency and reconciliation. - Run
partner certification tests. - Obtain production credentials only
through approved channels. - Record operational support and escalation
contacts.

Deliverables: - Integration specifications. - Partner
contracts/approvals. - Sandbox test evidence. - Certification results. -
Production readiness approval. - Runbooks and escalation procedures.

Exit gate: - Written partner approval and successful required
certification for the exact production capability.

## Stage 16 --- Quality assurance and testing

**Status: NOT STARTED.**

Required test categories: - Unit tests. - Integration tests. - API
contract tests. - End-to-end tests. - Mobile device tests. -
Accessibility tests. - Localization tests. - Performance/load tests. -
Security tests. - Penetration tests. - Financial ledger invariant
tests. - Idempotency and duplicate request tests. - Provider outage and
delayed callback tests. - Reconciliation tests. - Disaster recovery
tests. - User acceptance tests. - Partner certification tests.

Critical scenarios: - User taps pay twice. - Network drops after request
submission. - Provider processes payment but callback is delayed. -
Provider reports failure after a timeout. - Same callback arrives more
than once. - Balance data is stale. - A payment is pending for an
extended period. - Refund is partial or delayed. - Settlement amount
differs from expected amount. - User loses phone during an active
session. - AI misunderstands recipient, amount or currency. - Automation
permission expires or is revoked during a workflow.

Exit gate: - All release-critical tests pass, known defects are
documented, and risk owners approve residual risks.

## Stage 17 --- Deployment and production operations

**Status: NOT STARTED.**

Tasks: - Select approved hosting and data locations. - Configure
production secrets and key management. - Set up CI/CD with approvals. -
Configure monitoring, logging and alerting. - Set up backups and restore
tests. - Set up incident response/on-call. - Configure customer support
and escalation. - Configure operational reconciliation. - Complete
privacy/security/legal review. - Complete app-store and partner release
processes. - Roll out gradually with feature flags and rollback plans.

Exit gate: - Formal production-readiness review signed by technical,
security, compliance, partner and business owners.

## Stage 18 --- Pilot, launch and continuous improvement

**Status: NOT STARTED.**

Pilot: - Limited user/merchant group. - Explicit pilot terms and
support. - Daily monitoring of payment outcomes, reconciliation and
complaints. - Clear rollback/disable procedures. - Measure customer
value and operational cost.

Launch: - Only release approved and certified capabilities. - Publish
accurate fees, terms, limits, privacy information and support
channels. - Provide incident and complaint channels. - Monitor service
availability, fraud, loss, disputes, conversion and retention.

Continuous improvement: - Review metrics and user feedback. - Revalidate
assumptions. - Prioritize reliability and customer trust. - Expand
providers, languages, merchants and features only after gates pass.

------------------------------------------------------------------------

# 7. INITIAL TECHNICAL STRATEGY --- PROVISIONAL, NOT APPROVED

The following are options for evaluation, not final technology
decisions. Do not treat this section as authorization to start coding.

  ----------------------------------------------------------------------------
  Layer                   Candidate direction          Decision still required
  ----------------------- ---------------------------- -----------------------
  Android                 Native Kotlin                Compare against Flutter
                                                       based on team,
                                                       performance, security
                                                       and delivery needs.

  iOS                     Native Swift                 Build timing and
                                                       staffing remain open.

  Web dashboards          Next.js + TypeScript         Validate team skills
                                                       and operational needs.

  Backend                 Laravel modular monolith     Compare team expertise,
                          **or** NestJS modular        ecosystem, security,
                          monolith                     maintainability and
                                                       integration
                                                       requirements. Do not
                                                       select based on
                                                       fashion.

  Database                PostgreSQL                   Confirm hosting,
                                                       backup, HA and
                                                       operational plan.

  Cache/short-lived state Redis                        Define what data may
                                                       and may not be cached.

  Messaging               RabbitMQ or managed queue    Kafka only if
                          initially                    scale/streaming needs
                                                       justify operational
                                                       complexity.

  Identity                Keycloak or                  Assess MFA, recovery,
                          managed/partner-compatible   regulatory and
                          identity                     operational needs.

  API                     REST + OpenAPI initially     Versioning,
                                                       authentication and
                                                       partner requirements.

  Containers              Docker                       Production
                                                       orchestration choice
                                                       remains open.

  Observability           Prometheus/Grafana or        Logs, traces, metrics
                          managed equivalent           and alerting design
                                                       required.

  Testing                 Framework-native tests,      Define test strategy
                          contract tests,              and release gates.
                          Playwright/mobile automation 

  CI/CD                   GitHub Actions or equivalent Secret handling and
                                                       approval controls
                                                       required.
  ----------------------------------------------------------------------------

## 7.1 Architecture principle

Prefer a well-structured modular monolith initially unless measured
scale, organizational boundaries or partner requirements justify
services. Do not introduce microservices, Kafka or Kubernetes merely to
make the system look enterprise-grade.

Potential logical modules: - Identity and access. - Customer/profile. -
Consent and linked accounts. - Provider integration adapters. - Payment
orchestration. - Ledger/accounting. - Reconciliation and settlement. -
Merchant. - QR. - AI orchestration. - Risk/fraud. - Notifications. -
Disputes/support. - Reporting/analytics. - Administration/audit.

Keep the ledger and payment state machine strongly controlled and
independently testable.

## 7.2 Ethiopia-first product considerations

-   Currency: ETB, with currency-aware design for future markets.
-   Languages: Amharic, Afaan Oromo, English and Tigrinya are intended;
    prioritize based on validated demand and language quality.
-   Calendars: assess Ethiopian and Gregorian calendar display and date
    conversion carefully.
-   Connectivity: design for intermittent/low-bandwidth networks.
-   Devices: support affordable and lower-spec Android devices.
-   Accessibility: readable typography, simple explanations and
    low-literacy-friendly journeys.
-   Offline behavior: distinguish cached information and queued
    instructions from confirmed financial transactions. Never claim an
    offline payment has settled without authoritative confirmation.
-   Customer support: local language and locally workable escalation.
-   Time: store timestamps consistently (UTC where appropriate) and
    display local time clearly.

------------------------------------------------------------------------

# 8. FINANCIAL TRANSACTION ENGINE --- REQUIRED DESIGN CONCEPTS

Any feature that initiates or reports money movement must use a
carefully defined transaction lifecycle.

Possible states (final model depends on provider capabilities): -
`DRAFT` - `REQUIRES_REVIEW` - `AWAITING_USER_AUTHORIZATION` -
`AUTHORIZED` - `SUBMITTED` - `PENDING_PROVIDER` - `SUCCEEDED` -
`FAILED` - `EXPIRED` - `CANCELLED` - `REVERSED` - `PARTIALLY_REFUNDED` -
`REFUNDED` - `DISPUTED`

Do not assume every provider supports every state or that these names
map directly to partner statuses. Maintain an explicit mapping.

Required concepts: - Unique transaction identifier. - Idempotency key. -
User and device context. - Funding source and destination references. -
Amount and currency. - Fee and exchange-rate details where relevant. -
User-visible purpose/reference. - Authorization record and timestamp. -
Provider request/reference. - Provider response/callback evidence. -
State transition history. - Ledger entries, where applicable. -
Settlement and reconciliation status. - Refund/reversal/dispute
linkage. - Audit trail.

**Never use a simple "success" screen based only on a client-side
response.** The backend must verify authoritative provider status.

------------------------------------------------------------------------

# 9. DATA, PRIVACY AND AI GOVERNANCE

-   Classify data by sensitivity.
-   Collect the minimum data needed for each feature.
-   Obtain clear consent for linked accounts and data sharing.
-   Record consent scope, version, timestamp and revocation.
-   Separate operational data, financial records, analytics and AI
    context.
-   Do not use customer financial data to train external models without
    a lawful basis and explicit required permissions.
-   Do not send credentials, access tokens, card data or unnecessary
    personal data to an AI model.
-   Use a controlled tool layer for AI actions.
-   Apply least privilege to every service and employee.
-   Define retention and deletion rules.
-   Maintain access and export logs.
-   Allow customers to understand and revoke permissions where
    legally/technically possible.
-   Test language models for financial mistranslation, ambiguous
    amounts, decimal separators, currency confusion, names and dialect
    variation.
-   Ensure AI responses distinguish actual records from estimates and
    predictions.

------------------------------------------------------------------------

# 10. BUSINESS MODEL HYPOTHESES

These are hypotheses to test, not approved revenue commitments:

1.  MerchantOS subscription plans for business-management features.
2.  Business add-ons such as inventory, branches, analytics and staff
    tools.
3.  Permitted integration/software service fees.
4.  Payment-related revenue shares where lawful and agreed with licensed
    partners.
5.  Enterprise/API service plans.
6.  Optional premium financial insights, if customer value and
    applicable rules support them.

Do not build a model that depends on hidden fees, unauthorized custody
of funds, unapproved lending, or unrealistic transaction volume.

Research: - Willingness to pay. - Merchant size and segment. - Price
sensitivity. - Competitor pricing. - Partner revenue sharing. - Customer
support cost. - Fraud/dispute losses. - Compliance and audit cost. -
Taxes and settlement costs.

------------------------------------------------------------------------

# 11. PRODUCT METRICS AND SUCCESS CRITERIA

Metrics must be defined with formulas, data sources, owners and
reporting cadence.

Potential customer metrics: - Successful onboarding rate. - Monthly
active customers. - Linked-account connection success. - Percentage of
accounts with fresh data. - Payment success rate by provider and failure
reason. - Time to authoritative payment confirmation. - Repeat usage. -
Customer retention. - Customer satisfaction and complaint resolution
time.

Potential merchant metrics: - Verified active merchants. - Merchant
activation rate. - Payment acceptance volume. -
Settlement/reconciliation accuracy. - Time to reconcile. - Merchant
retention. - MerchantOS subscription conversion. - Support tickets per
merchant.

Trust and risk metrics: - Confirmed fraud loss rate. - False-positive
rate. - Dispute rate and resolution time. - Account takeover rate. -
Security incident count and severity. - Unauthorized transaction rate. -
Reconciliation breaks and age of unresolved breaks.

Operational metrics: - Availability. - API latency and error rate. -
Provider uptime. - Queue backlog. - Recovery time. - Backup restore
success. - Cost per active user and transaction.

Do not set arbitrary targets before baseline research. Define initial
targets after discovery and technical feasibility.

------------------------------------------------------------------------

# 12. RISK REGISTER --- INITIAL ITEMS

  -----------------------------------------------------------------------------------------------------
  Risk ID        Risk              Impact         Required response                      Status
  -------------- ----------------- -------------- -------------------------------------- --------------
  R-001          Regulatory model  Critical       Map activities and obtain qualified    OPEN
                 is not viable for                legal/regulatory guidance before       
                 proposed services                launch.                                

  R-002          Banks/wallets do  Critical       Validate providers early; design       OPEN
                 not provide                      adapter-based architecture; identify   
                 required APIs or                 narrower alternatives.                 
                 partner access                                                          

  R-003          Product scope is  High           Stage releases; validate the smallest  OPEN
                 too large for                    valuable product; preserve long-term   
                 available                        scope.                                 
                 resources                                                               

  R-004          Customer trust    High           Conduct real customer research and     OPEN
                 and adoption are                 pilot testing.                         
                 insufficient                                                            

  R-005          Payment errors,   Critical       Ledger invariants, idempotency, state  OPEN
                 duplicate                        machine, reconciliation and extensive  
                 transactions or                  testing.                               
                 reconciliation                                                          
                 failures                                                                

  R-006          Fraud, account    Critical       Security-by-design, monitoring,        OPEN
                 takeover or                      recovery controls and incident         
                 social                           response.                              
                 engineering                                                             

  R-007          AI misunderstands Critical       Structured review, explicit            OPEN
                 payment                          authorization and deterministic        
                 instruction                      payment controls.                      

  R-008          Customer data     Critical       Privacy impact assessment, data        OPEN
                 exposure or                      minimization, encryption and access    
                 misuse                           controls.                              

  R-009          Partner downtime  High           Resilient integration, status          OPEN
                 disrupts service                 transparency and operational           
                                                  escalation.                            

  R-010          FX/remittance     High           Country/corridor-specific legal and    OPEN
                 restrictions                     partner assessment.                    
                 block global                                                            
                 features                                                                

  R-011          Contactless/NFC   High           Validate                               OPEN
                 feature is                       issuer/network/tokenization/terminal   
                 unsupported by                   requirements before investment.        
                 payment ecosystem                                                       

  R-012          Funding and       High           Costed roadmap, partner strategy and   OPEN
                 operating costs                  staged financing.                      
                 exceed resources                                                        

  R-013          Poor              High           Native-speaker testing, confidence     OPEN
                 local-language AI                thresholds and non-AI fallback.        
                 quality causes                                                          
                 financial harm                                                          

  R-014          Merchant          High           Qualified tax review and clear         OPEN
                 tax/reporting                    non-certification disclosures.         
                 feature is                                                              
                 inaccurate or                                                           
                 misrepresented                                                          
  -----------------------------------------------------------------------------------------------------

Add risks as they are discovered. Assign an owner, probability, impact,
mitigation, contingency and review date before any risk is considered
managed.

------------------------------------------------------------------------

# 13. REQUIRED PROJECT DOCUMENT STRUCTURE

Maintain this structure in the project repository. Files may be added,
but do not remove required control records without approval.

``` text
NEXAPAY/
├── README.md
├── MASTER_PROJECT_BLUEPRINT.md
├── 00_PROJECT_CONTROL/
│   ├── PROJECT_STATUS.md
│   ├── MASTER_FEATURE_REGISTER.md
│   ├── DECISION_LOG.md
│   ├── CHANGE_HISTORY.md
│   ├── RISK_REGISTER.md
│   ├── ASSUMPTIONS_REGISTER.md
│   ├── OPEN_QUESTIONS.md
│   └── RELEASE_HISTORY.md
├── 01_PRODUCT_DISCOVERY/
│   ├── DISCOVERY_PLAN.md
│   ├── CUSTOMER_SEGMENTS.md
│   ├── INTERVIEW_GUIDE.md
│   ├── CUSTOMER_RESEARCH.md
│   ├── PROBLEM_INVENTORY.md
│   └── OPPORTUNITY_ASSESSMENT.md
├── 02_MARKET_RESEARCH/
│   ├── MARKET_OVERVIEW.md
│   ├── COMPETITOR_MATRIX.md
│   ├── PROVIDER_ECOSYSTEM.md
│   ├── PRICING_RESEARCH.md
│   └── SOURCE_REGISTER.md
├── 03_REGULATORY_COMPLIANCE/
│   ├── REGULATORY_ACTIVITY_MAP.md
│   ├── LICENSE_APPROVAL_MATRIX.md
│   ├── KYC_AML_REQUIREMENTS.md
│   ├── PRIVACY_REQUIREMENTS.md
│   ├── PARTNER_DEPENDENCIES.md
│   └── LEGAL_REVIEW.md
├── 04_BUSINESS_MODEL/
│   ├── BUSINESS_MODEL.md
│   ├── PRICING_STRATEGY.md
│   ├── UNIT_ECONOMICS.md
│   ├── FINANCIAL_MODEL.md
│   └── FUNDING_STRATEGY.md
├── 05_PRODUCT_REQUIREMENTS/
│   ├── PRD.md
│   ├── RELEASE_SCOPE.md
│   ├── USER_STORIES.md
│   ├── ACCEPTANCE_CRITERIA.md
│   └── REQUIREMENTS_TRACEABILITY.md
├── 06_USER_EXPERIENCE/
│   ├── USER_JOURNEYS.md
│   ├── SERVICE_BLUEPRINTS.md
│   ├── STATE_DIAGRAMS.md
│   └── ERROR_FLOWS.md
├── 07_UI_UX_DESIGN/
│   ├── BRAND_GUIDELINES.md
│   ├── DESIGN_SYSTEM.md
│   ├── WIREFRAMES.md
│   ├── PROTOTYPE_REVIEW.md
│   └── ACCESSIBILITY_LOCALIZATION.md
├── 08_SYSTEM_ARCHITECTURE/
│   ├── ARCHITECTURE_OVERVIEW.md
│   ├── ARCHITECTURE_DECISIONS/
│   ├── API_STANDARDS.md
│   ├── INTEGRATION_PATTERNS.md
│   ├── TRANSACTION_LIFECYCLE.md
│   └── THREAT_MODEL.md
├── 09_DATABASE_DESIGN/
│   ├── ERD.md
│   ├── DATA_DICTIONARY.md
│   ├── LEDGER_SPECIFICATION.md
│   ├── DATA_RETENTION.md
│   └── BACKUP_RESTORE.md
├── 10_SECURITY/
│   ├── SECURITY_ARCHITECTURE.md
│   ├── PRIVACY_IMPACT_ASSESSMENT.md
│   ├── SECURE_DEVELOPMENT.md
│   ├── INCIDENT_RESPONSE.md
│   ├── DISASTER_RECOVERY.md
│   └── SECURITY_TEST_REPORTS/
├── 11_BACKEND/
├── 12_ANDROID/
├── 13_IOS/
├── 14_WEB_DASHBOARDS/
├── 15_INTEGRATIONS/
│   ├── PROVIDER_REGISTER.md
│   ├── API_DOCUMENTATION/
│   ├── SANDBOX_TESTS/
│   └── CERTIFICATION_EVIDENCE/
├── 16_TESTING/
│   ├── TEST_STRATEGY.md
│   ├── TEST_CASES/
│   ├── TEST_RESULTS/
│   └── DEFECT_REGISTER.md
├── 17_DEPLOYMENT/
│   ├── ENVIRONMENTS.md
│   ├── CI_CD.md
│   ├── MONITORING.md
│   ├── RUNBOOKS/
│   └── PRODUCTION_READINESS.md
└── 18_DOCUMENTATION/
    ├── USER_GUIDES/
    ├── MERCHANT_GUIDES/
    ├── SUPPORT_PLAYBOOKS/
    └── DEVELOPER_GUIDES/
```

------------------------------------------------------------------------

# 14. AI MODEL OPERATING INSTRUCTIONS --- MANDATORY HANDOFF CONTRACT

Any AI model receiving this document must follow these instructions.

## 14.1 Before doing any task

1.  Read this entire file.
2.  Read the latest `PROJECT_STATUS.md`, `DECISION_LOG.md`,
    `CHANGE_HISTORY.md`, `OPEN_QUESTIONS.md` and the relevant stage
    documents if available.
3.  Identify the current project stage and the exact task authorized.
4.  Check whether the required inputs and evidence exist.
5.  If documents conflict, do not guess. Report the conflict and
    identify which decision is needed.
6.  Do not assume that a task mentioned in the roadmap is authorized for
    immediate execution.

## 14.2 Truth and status rules

-   Never claim a task is complete without inspecting its output or
    evidence.
-   Never invent research, interviews, sources, approvals, partner
    access, API responses, tests or code.
-   Distinguish `FACT`, `ASSUMPTION`, `HYPOTHESIS`, `RECOMMENDATION` and
    `UNKNOWN`.
-   For current market/regulatory/technical facts, use current credible
    sources and record title, publisher, URL, publication/update date,
    access date and the exact claim supported.
-   Prefer primary sources: regulator, law, official payment scheme,
    bank/provider documentation, official company statements and signed
    partner materials.
-   If sources disagree, show the disagreement and do not conceal it.
-   State when information could not be verified.

## 14.3 Scope protection rules

-   Preserve all feature IDs and descriptions in this master register.
-   Do not remove a feature because it is difficult, expensive or
    unavailable today.
-   Instead mark it `BLOCKED`, `DEFERRED`, `RESEARCHING` or
    `NOT IN CURRENT RELEASE`, explain the reason and record
    dependencies.
-   Do not combine features in a way that makes their requirements or
    acceptance criteria disappear.
-   Any proposed scope change must include: current wording, proposed
    wording, reason, impact, dependencies, risks and owner approval
    status.
-   The full vision and the first release scope are different things. A
    feature can remain in long-term scope while being excluded from the
    first release.

## 14.4 Engineering rules

-   Do not start coding while the task is discovery, regulatory analysis
    or requirements definition.
-   Do not choose architecture solely because it is popular.
-   Do not overengineer with microservices, Kafka or Kubernetes without
    evidence.
-   Treat money movement as a high-integrity financial workflow, not
    ordinary CRUD.
-   Never use floating-point arithmetic for money.
-   Enforce idempotency, authorization, transaction-state validation,
    auditability and reconciliation.
-   Never store secrets in source code, documentation examples or AI
    chat.
-   Use synthetic data in development unless an approved secure
    test-data process exists.
-   Never connect to real customer accounts or move real money without
    written authorization and approved test/production procedures.
-   Do not bypass provider rules, security controls, regulatory
    requirements or app-store policies.
-   Include tests and failure scenarios with every implementation task.

## 14.5 How to report every task

At the end of each task, provide:

1.  **Task:** What was requested.
2.  **Stage:** Which roadmap stage it belongs to.
3.  **Status before:** Prior status.
4.  **Work performed:** Exact work done.
5.  **Artifacts changed/created:** Paths and brief descriptions.
6.  **Evidence:** Sources, test output, review notes or other proof.
7.  **Decisions made:** Only decisions actually approved.
8.  **Open issues/blockers:** What remains unresolved.
9.  **Risks/dependencies:** What could prevent progress.
10. **Status after:** Updated status, with reason.
11. **Next authorized step:** One recommended next action.

Update the relevant status and decision files after completing a task.
Do not overwrite history.

## 14.6 Stop-and-escalate conditions

Stop and ask the project owner for direction if: - A task requires a
scope change. - A legal or regulatory conclusion is uncertain and
affects launch feasibility. - A partner's API/contract does not support
the planned behavior. - A requested design could expose customer funds
or data to unacceptable risk. - Requirements conflict. - The task
requires credentials, personal data or real-money access that have not
been authorized. - A feature cannot be implemented as described. - A
proposed shortcut weakens a security or financial control.

## 14.7 First instruction to a new AI agent

Do **not** begin building NEXAPAY immediately.

First: 1. Read this document. 2. Confirm the current status accurately.
3. Identify missing project-control files. 4. Start Stage 1 --- Product
Discovery only. 5. Produce the discovery plan and an evidence-based
Ethiopia payment-ecosystem research plan. 6. Keep regulatory and
provider feasibility as parallel critical-path research. 7. Present
findings, assumptions, source evidence, open questions and recommended
next steps. 8. Wait for project-owner approval before moving to the next
gated deliverable.

------------------------------------------------------------------------

# 15. CURRENT PROJECT STATUS DASHBOARD

**Last updated:** 17 December 2026\
**Current stage:** Stage 0 --- Project initialization\
**Next stage:** Stage 1 --- Product discovery\
**Implementation authorization:** Not granted

  Stage   Name                                              Status
  ------- ------------------------------------------------- -------------
  0       Project initialization and governance             IN PROGRESS
  1       Product discovery                                 NOT STARTED
  2       Market and competitor research                    NOT STARTED
  3       Regulatory/legal/compliance feasibility           NOT STARTED
  4       Business model and financial feasibility          NOT STARTED
  5       Product requirements and scope                    NOT STARTED
  6       User journeys and service design                  NOT STARTED
  7       UX/UI and design system                           NOT STARTED
  8       System architecture                               NOT STARTED
  9       Database and financial ledger engineering         NOT STARTED
  10      Security, privacy and operational risk            NOT STARTED
  11      Backend development                               NOT STARTED
  12      Android application                               NOT STARTED
  13      iOS application                                   NOT STARTED
  14      Web dashboards and administration                 NOT STARTED
  15      External integrations and partner certification   NOT STARTED
  16      Quality assurance and testing                     NOT STARTED
  17      Deployment and production operations              NOT STARTED
  18      Pilot, launch and continuous improvement          NOT STARTED

## 15.1 Immediate next actions

1.  Accept this master blueprint as the working project map or provide
    requested corrections.
2.  Create the repository and control files listed in Section 13.
3.  Create a Stage 1 discovery plan with customer segments and interview
    methodology.
4.  Begin dated, source-backed research into Ethiopia's payment
    ecosystem and current provider capabilities.
5.  Begin regulatory activity mapping and partner-access research in
    parallel.
6.  Do not write production code or claim live financial capability
    during these stages.

------------------------------------------------------------------------

# 16. DECISION LOG --- INITIAL BASELINE

  ---------------------------------------------------------------------------
  Decision ID       Decision / current    Classification    Status
                    position                                
  ----------------- --------------------- ----------------- -----------------
  D-001             NEXAPAY is the        Provisional       OWNER REVIEW
                    working product name.                   REQUIRED

  D-002             Initial target market Strategic         OWNER REVIEW
                    is Ethiopia.          direction         REQUIRED

  D-003             Long-term ambition is Strategic         OWNER REVIEW
                    international         direction         REQUIRED
                    expansion.                              

  D-004             Product vision is     Draft positioning OWNER REVIEW
                    "The Financial                          REQUIRED
                    Operating System."                      

  D-005             All 12 systems and    Scope baseline    BASELINED IN THIS
                    their feature IDs in                    DOCUMENT
                    Section 4 are                           
                    retained in the full                    
                    product scope.                          

  D-006             Begin with product    Process rule      BASELINED
                    discovery and                           
                    feasibility before                      
                    implementation.                         

  D-007             Initially investigate Hypothesis        NOT LEGALLY
                    a partner-led                           VALIDATED
                    operating model for                     
                    regulated financial                     
                    functions.                              

  D-008             Android-first is the  Provisional       OWNER REVIEW
                    initial platform                        REQUIRED
                    hypothesis; web                         
                    merchant/operations                     
                    tools are also                          
                    important.                              

  D-009             Native Kotlin/Swift,  Provisional       NOT DECIDED
                    Next.js, Laravel or                     
                    NestJS, PostgreSQL                      
                    and supporting tools                    
                    are candidates, not                     
                    final selections.                       

  D-010             Use a staged modular  Architecture      PROVISIONAL
                    architecture unless   principle         
                    evidence justifies                      
                    greater complexity.                     
  ---------------------------------------------------------------------------

------------------------------------------------------------------------

# 17. CHANGE HISTORY

  -----------------------------------------------------------------------
  Version                 Date                    Change
  ----------------------- ----------------------- -----------------------
  1.0                     17 December 2026        Initial consolidated
                                                  master blueprint,
                                                  complete feature
                                                  register, roadmap,
                                                  status baseline and AI
                                                  handoff contract.

  -----------------------------------------------------------------------

For every future update, record: - Version. - Date. - Editor/agent. -
Sections changed. - Reason. - Whether the project owner approved the
change. - Related decision ID.

------------------------------------------------------------------------

# 18. FINAL PROJECT RULE

**NEXAPAY must be built carefully, honestly and in the correct order.**

The goal is not to produce the largest number of screens or the fastest
prototype. The goal is to create a useful, secure, compliant, reliable
and commercially sustainable financial product.

Keep the complete vision. Validate each assumption. Protect customers.
Respect the law. Prove integrations. Engineer money movement correctly.
Test failure cases. Release only what is genuinely ready.

**This document is the map. The project status and evidence show where
we actually are.**

# 14. Founder authorization update — D-093 (19 December 2026)

The founder has explicitly authorized full NEXAPAY application development across the complete 12-system / 136-feature vision. D-093 supersedes the earlier synthetic-only internal restriction on UI, backend, persistence and merchant-facing application development. Android, backend/API, web/admin, persistent data architecture, financial-domain services, security engineering, tests, CI and deployment engineering are in scope. The product must not be reduced to the proposed merchant-reconciliation wedge.

This authorization is not a financial-services license, regulator approval, provider contract, API credential, certification or permission to move real funds. Real-money execution, custody/safeguarding, production provider connectivity, live customer financial-data processing and public production release remain gated by applicable Ethiopian legal/regulatory advice and approvals, provider agreements/technical access, certifications and independent security/accounting review. Synthetic data remains the default for development and CI. See D-093 in the Decision Log for the controlling detail.
