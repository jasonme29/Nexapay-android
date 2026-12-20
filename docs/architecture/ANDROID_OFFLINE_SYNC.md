# Android offline data and synchronization architecture

**Status:** Architecture baseline for subsequent implementation. The 0.7.0 demo workspace is local-only and is not a synchronization client.

## 1. Two isolated data domains

### Demo domain
- Uses synthetic, hard-coded account, transaction, cash-flow and budget examples.
- The demo profile is stored in a device-local preference namespace.
- Demo records must never be uploaded, exported as customer records, or merged into a live tenant.
- Signing out clears the local demo profile. Clearing app storage removes the sample profile.
- Demo mode cannot initiate payments, create ledger postings, invite staff or trigger provider callbacks.

### Live domain
- Uses the authenticated Laravel API and tenant-scoped server records.
- Server is authoritative for identity, roles, account ownership, ledger postings, payment state and audit history.
- Android's encrypted session store protects live bearer credentials.
- A cached record must be visibly identified as cached/stale when the API cannot be reached. A cached balance must never be presented as a current provider-confirmed balance.

## 2. Planned local data layer

Before enabling offline live-data access, add Room with versioned migrations and explicit tenant partitioning. Candidate read models:
- CachedOrganization
- CachedLedgerAccount
- CachedJournalEntry
- CachedPaymentIntent
- SyncCheckpoint

Every cached row must include tenant ID, server record ID, server updated_at/version, cached_at, and a freshness state. Never store bank credentials, PINs, OTPs, provider secrets or raw authentication tokens in Room.

Use encrypted Android storage for session material. Use Android Keystore-backed keys for any field-level encryption required by the threat model. Apply retention and wipe-on-logout rules to all tenant caches.

## 3. Synchronization policy

- Use WorkManager for constrained, retryable background refresh; also refresh on foreground entry and explicit user request.
- Prefer cursor-based incremental reads with server-issued cursors and stable ordering.
- Use bounded exponential backoff with jitter for transient network failures; do not retry authorization failures indefinitely.
- The server remains authoritative. Client timestamps must not overwrite server financial state.
- Apply tenant and role checks on every server request; local UI gating is not authorization.
- A cache miss or stale cache must never be represented as a successful live read.

## 4. Mutation and financial safety

Do not create a generic offline queue for money movement. Payment initiation, transfer, withdrawal, refund, journal posting, beneficiary changes and staff permission changes require online authorization and server-side validation.

If future non-financial draft mutations are queued, each item must have:
- UUID idempotency key generated once on the device;
- tenant and authenticated actor binding;
- action type and schema version;
- creation time and expiry;
- explicit user-visible pending state;
- server acknowledgement and terminal result;
- deterministic handling of duplicate delivery and conflict responses.

A queued request must not be described as paid, settled, posted or completed until the authoritative server/provider state confirms it. Unknown outcomes must be reconciled by idempotency key before retrying.

## 5. Conflict rules

- Server financial facts are immutable from the client perspective.
- For editable non-financial preferences, use explicit version checks and surface conflicts instead of silent last-write-wins.
- Never merge two journal entries, payment intents or settlement records by field-level overwrite.
- Tenant switch and sign-out must cancel workers, clear tenant-scoped caches and invalidate stale cursors.
- Background jobs must verify the current session/tenant before each network operation.

## 6. Release gates

Before live offline synchronization is enabled:
1. Implement Room schema, migrations and tenant-isolation tests.
2. Implement authenticated incremental read endpoints and cursor semantics.
3. Add WorkManager refresh with cancellation and backoff tests.
4. Add idempotency and duplicate-delivery tests for every supported mutation.
5. Test logout, tenant switching, expired credentials, clock skew, process death and partial network loss.
6. Obtain independent security and accounting review for any financial-data cache or mutation flow.
7. Keep all money-moving operations online-only unless a specific rail and operating model has been separately approved.

## 7. Current verified state

Android 0.7.0 has a persistent local demo profile and static synthetic dashboard examples. It does not yet have Room, WorkManager, a live-data cache, an offline mutation queue or live synchronization. Those are explicit future implementation items, not claimed capabilities.
