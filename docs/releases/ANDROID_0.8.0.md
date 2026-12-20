# NEXAPAY Android 0.8.0 — Release candidate

**Version code:** 8  
**Version name:** 0.8.0  
**Build channel:** Debug / internal testing

## Included modules

- Authentication, encrypted local session storage and device-session management.
- Money workspace: ledger foundation, Chapa test checkout, payment history and conditional agreement records.
- Universal Money linked-account request lifecycle and freshness-aware balance summary.
- SafePay heuristic screening.
- SmartPay posted-ledger spending, budget planning and deterministic English/Amharic/Afaan Oromo/Tigrinya assistant intents with Android speech-to-text input.
- Smart Savings goal tracking.
- FamilyBank household spaces, invitation acceptance and shared budgets.
- Business workspace: inventory, stock movements, sales orders, stock reservation/release and Chapa test checkout.
- In-app notification inbox.

## Important limitations

- Chapa is test-mode only; no live money movement is enabled.
- Bank/mobile-money providers are not connected. Universal Money does not yet return live provider balances.
- SmartPay assistant is deterministic/rule-based, not a generative AI model; speech output is not included.
- SafePay is a preliminary heuristic signal tool, not recipient verification or a fraud guarantee.
- Conditional Payments stores agreement records only; it does not provide escrow or hold/release funds.
- FamilyBank tracks household spaces and budgets only; it does not hold deposits or transfer money.
- Merchant sales orders do not yet include tax, PDF invoices, returns/refunds or settlement reconciliation.
- Notifications are in-app only; push, SMS and email delivery are not configured.
- Backend API must be reachable from the device. The default emulator endpoint 10.0.2.2 is for the Android emulator, not a physical phone. Set the API base URL to a reachable HTTPS host or the development computer's LAN address.
- This debug build is not a signed production release and has not undergone independent security, accounting or regulatory certification.

## Verification gate

This release candidate is ready for CI build verification and controlled internal testing only. Do not use it to process real funds or sensitive production financial data.
