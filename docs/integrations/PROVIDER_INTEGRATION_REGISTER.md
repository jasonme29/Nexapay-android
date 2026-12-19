# NEXAPAY provider integration register

Last researched: 2026-12-19. Ethiopia-first provider discovery; no merchant credentials or signed partner agreements were available in the repository when this register was created.

## Implemented adapter

### Chapa API v2 — hosted checkout, test mode only
- Official API base: https://api.chapa.global
- Hosted checkout: POST /v2/payments/hosted
- Verify payment: GET /v2/payments/{paymentReference}/verify
- Idempotency-Key is sent for checkout creation.
- Payment success is accepted only after server-side verification matches the expected merchant reference, integer minor-unit amount and currency.
- Webhook authentication uses x-chapa-signature HMAC-SHA256 over the exact raw request body, constant-time comparison, and payload-hash deduplication.
- Live mode is deliberately rejected by the application. Do not enable live transactions by changing an environment variable; production requires separate founder/legal/provider/security release approval.
- Required server secrets: CHAPA_SECRET_KEY (test key), CHAPA_WEBHOOK_SECRET. Keep both in a deployment secret manager, never Android, source control or client config.
- Activation: obtain a Chapa merchant/developer account and test keys, configure webhook URL /v1/webhooks/chapa with Signature authentication, then set CHAPA_ENABLED=true and CHAPA_MODE=test.
- A payment reaching provider_confirmed is not equivalent to settlement or a NEXAPAY ledger posting.

## Documented providers with adapter placeholders

### telebirr / Ethio telecom
- Official developer portal: https://developer.ethiotelecom.et/
- Public docs describe B2B, C2B, web checkout and in-app SDK options; documented payment flow includes fabric-token acquisition and order creation.
- No app ID/key, merchant code, signing/private key or merchant onboarding is available. The adapter remains disabled and no invented endpoint/credentials are used.
- Required next inputs from provider: merchant onboarding approval, current API version, sandbox base URL, credentials, signature/callback requirements and test account.

### M-PESA Ethiopia / Safaricom
- Official developer portal: https://developer.safaricom.et/
- Safaricom publishes an Ethiopia developer portal and official SDK repositories for Go, Node.js and Python; public materials describe OAuth credentials and payment flows including STK push/C2B/B2C.
- No developer app credentials, shortcode, security credential, callback registration or merchant approval is available. Adapter remains disabled.
- Required next inputs: portal app credentials, sandbox app/shortcode, exact product entitlements, callback registration and certification requirements.

### AddisPay
- Developer portal: https://devportal.addispay.et/
- Public docs describe API v2, hosted checkout, direct API, webhooks and UAT at https://uat.api.addispay.et.
- No merchant account/API key is available. Adapter remains disabled.
- Required next inputs: UAT API key, current API reference, webhook signing details, enabled methods/currencies and merchant approval.

## Other Ethiopian providers and bank connectivity

The National Bank of Ethiopia's published register identifies licensed payment instrument issuers and payment system operators. The register is not an API catalogue and a licence entry does not grant NEXAPAY API access.

Initial partner discovery targets (not integrated, credentials/docs not verified):
- Ethswitch — national switch operator; bank/payment connectivity requires commercial and technical access.
- CBE, Awash, Dashen, Bank of Abyssinia, Bank of Oromia, Wegagen and other banks — no verified public open-banking API access or partner credentials are present.
- Chapa, SantimPay, ArifPay, YagoutPay, AddisPay and other registered gateways — evaluate only after current documentation, commercial eligibility and API access are confirmed.

No scraping of consumer banking portals, credential sharing, reverse-engineered endpoints or direct account-password collection will be used as a substitute for authorized APIs.

## Additional provider families required by the product roadmap

These remain provider interfaces/placeholders until a specific vendor and access path is approved:
- Bank-account aggregation/open banking (consent-based, institution-by-institution).
- FX rates and cross-border/remittance rails.
- Identity/KYC, AML/sanctions screening and business verification.
- SMS/OTP and transactional messaging.
- Push notifications.
- Maps/geocoding only if merchant discovery requires it.
- AI/LLM provider for SmartPay AI, with server-side keys, data minimization and explicit user confirmation for every payment instruction.
- Fraud/device intelligence and risk data.
- QR/payment scheme and contactless/tokenization services.
- Cloud object storage, backups, observability, error tracking and secrets management.

## Safety rules
- All secrets stay server-side and outside Git.
- Default provider flags are false.
- Test/sandbox is the only permitted payment environment in this implementation.
- Do not mark an API connected merely because a public docs page exists.
- Do not display aggregated balances as funds held by NEXAPAY.
- A webhook is a notification, not authoritative settlement proof; verify provider state and reconcile.
- No production financial data, custody, settlement or live funds movement until applicable legal, regulatory, partner, security and accounting gates are documented.


## Identity, notifications and reference-data integrations researched

### Fayda eSignet OIDC — documented sandbox, integration not activated
- Official authentication overview: https://id.gov.et/authentication
- Official partner portal and integration docs: https://partner.fayda.et/docs
- The portal documents OAuth 2.0 / OpenID Connect, authorization-code flow, token exchange, userinfo, signed client assertions and sandbox orientation.
- Authorization endpoint documented by the partner portal: https://esignet.ida.fayda.et/authorize
- Token endpoint: https://esignet.ida.fayda.et/v1/esignet/oauth/v2/token
- Userinfo endpoint: https://esignet.ida.fayda.et/v1/esignet/oidc/userinfo
- NEXAPAY configuration is disabled by default. Do not accept a Fayda login as KYC approval or account ownership proof without the required consent, verified token claims, partner policy and assurance-level checks.
- Required before activation: register NEXAPAY PLC in the partner portal, obtain its own client ID/private key and organization validation, register an exact HTTPS redirect URI, confirm sandbox credentials, and complete security/privacy review. Never reuse public sample credentials or another partner's private key.

### Firebase Cloud Messaging
- Official REST API: https://firebase.google.com/docs/cloud-messaging/send/v1-api
- Requires a NEXAPAY-owned Firebase project and server-side service identity. No service-account JSON or private key is stored in this repository.
- Configuration is disabled until project ownership, credentials, Android app registration, notification consent and token lifecycle handling are implemented.

### SMS / OTP delivery
- Uplink developer documentation: https://bulksms.uplink.et/Developer/Docs
- No vendor account, API key, sender-ID approval or delivery agreement is available. Adapter configuration remains disabled. SMS delivery must never be treated as proof of identity by itself.

### FX reference rates
- NBE publishes indicative reference rates, but no directly verified public API contract/schema has been established for this implementation.
- The FX adapter is intentionally disabled and has no guessed endpoint. Indicative reference rates must not be used as executable customer conversion, quote, remittance or settlement prices.
- Activation requires a verified official data interface, timestamp/staleness controls, source attribution, fallback policy and separate approved executable pricing from the relevant licensed provider.
