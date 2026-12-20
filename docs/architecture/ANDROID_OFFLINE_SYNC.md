# Android offline data and synchronization architecture

**Status:** Encrypted read-only offline snapshots and WorkManager refresh are implemented. Offline financial mutations are deliberately not supported.

## 1. Isolated data domains

### Demo domain
- Demo mode is opt-in; live API mode is the default.
- Demo uses synthetic examples and a separate local profile namespace.
- Demo records are never uploaded or merged into live tenant data.
- Demo mode cannot initiate payments, create ledger postings, invite staff or trigger provider callbacks.

### Live domain
- Uses the authenticated Laravel API and tenant-scoped server records.
- The server remains authoritative for identity, roles, ownership, ledger postings, payment state and audit history.
- The encrypted session store retains the bearer token and the authenticated user/organization IDs.
- Offline snapshots are keyed by API host, user ID, organization ID and endpoint. A tenant or API-host change cannot read another cache namespace.

## 2. Encrypted local snapshot store

- Selected read-only GET responses are stored as AES-256-GCM encrypted files in app-private storage.
- The non-exportable AES key is generated and held by Android Keystore.
- Each encrypted envelope includes API base URL, user ID, organization ID, endpoint, fetch timestamp and JSON payload. These values are authenticated by the GCM tag.
- Cache files are written through a temporary file and renamed after a successful flush.
- Snapshots older than seven days are discarded.
- Sign-out clears the user's organization cache and cancels that user's scheduled work.
- The cache does not store access tokens, bank credentials, PINs, OTPs or provider secrets.
- The cache is encrypted at rest, but it remains sensitive financial data and is visible to the authenticated app while unlocked.

The cache currently covers authenticated profile, provider status, staff, ledger accounts/balances/transactions, payments, merchant products/orders, budgets, savings goals, notifications, linked-account summaries, family spaces, conditional payments, SafePay assessments, SmartPay spending and audit events.

## 3. Synchronization policy

- WorkManager performs an immediate refresh after live authentication and a constrained periodic refresh every six hours.
- Refresh requires network connectivity and a device that is not in battery-low state.
- Before refreshing data, the worker calls the authenticated profile endpoint and verifies that the returned user and organization IDs match the work request.
- Role-forbidden and unavailable optional endpoints are skipped; authentication failures stop the work.
- Network and server failures use WorkManager retry/backoff. The app does not treat a cached response as a successful live response.
- A cached response is used only for an allow-listed GET endpoint when the network fails or the server returns a 5xx response. Authorization errors (401/403) never fall back to cache.
- The dashboard labels cached data with its endpoint and last-fetch time.

This is currently full-snapshot refresh, not cursor-based incremental synchronization. It should be upgraded to server-issued cursors/versions as data volumes grow.

## 4. Mutation and financial safety

No offline mutation queue exists. Payment initiation, transfer, withdrawal, refund, journal posting, inventory movements, beneficiary changes, staff permission changes and all other POST/PATCH/DELETE operations require a live server connection.

A failed money-moving request is never queued or marked as completed offline. The client must query the authoritative server/provider status when the outcome is uncertain.

## 5. Conflict and tenant rules

- Server financial facts are immutable from the client perspective.
- Cached responses are read-only.
- Background work verifies the authenticated identity and organization before caching.
- Cache keys include the API host and tenant identity.
- Sign-out wipes the tenant cache and cancels unique periodic and immediate work.
- An expired or revoked token does not authorize access to cached data after the API returns 401.
- Local UI gating is not a substitute for server authorization.

## 6. Remaining release gates

1. Add cursor-based incremental reads and explicit server version metadata.
2. Expand instrumentation coverage to cache corruption, key invalidation, expiry, process death, tenant switching and partial network loss.
3. Test WorkManager retry/cancellation behavior across device reboot and app upgrades.
4. Complete independent mobile security review and data-retention review.
5. Keep all money-moving operations online-only unless a specific rail and operating model is separately approved.

## 7. Verified implementation boundary

The app now supports encrypted, tenant-isolated read-only snapshots for selected live GET endpoints and scheduled background refresh. It does not support offline payments, offline journal posting, offline stock movement or conflict-resolving offline writes. No Room database or generic offline mutation queue is currently implemented.
