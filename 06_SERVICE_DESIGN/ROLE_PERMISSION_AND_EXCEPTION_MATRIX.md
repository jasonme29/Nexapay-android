# NEXAPAY — Role, Permission and Exception Matrix

**Document ID:** NXP-SD-003  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** DRAFT FOR FOUNDER REVIEW

## 1. Permission model

Use deny-by-default authorization, organization scoping and location scoping. A role grants only the permissions listed. Users may hold multiple roles, but effective access must be the least privilege required by their assignments. Every server-side operation must enforce authorization; hiding a button is not access control.

Legend: **A** = allowed, **R** = read-only, **—** = not allowed, **C** = conditional on assignment/scope.

| Capability | Owner | Operator | Accountant | Read-only manager/auditor |
|---|---:|---:|---:|---:|
| View overview | A | C | A | R |
| View sales batches | A | C | A | R |
| Create/edit sales draft | A | C | C | — |
| Confirm sales import | A | C | C | — |
| Import synthetic/provider dataset | A | — | C | — |
| View import provenance/errors | A | C | A | R |
| Configure reconciliation rules | A | — | C | — |
| Run reconciliation | A | C | A | — |
| View matches/results | A | C | A | R |
| Create exception note | A | C | A | — |
| Change exception workflow state | A | C | A | — |
| Assign exception | A | C | A | — |
| View close-out | A | C | A | R |
| Mark internal close-out reviewed/closed | A | — | C | — |
| Export reports | A | C | A | C |
| Invite/revoke users | A | — | — | — |
| Change roles | A | — | — | — |
| View audit history | A | — | C | R |
| Request data export/deletion | A | — | — | — |
| Change organization settings | A | — | — | — |

“C” means the action is allowed only within explicitly assigned locations, records or workflow responsibilities. Exact assignment rules require implementation-level security review before coding.

## 2. Sensitive actions and safeguards

| Action | Required safeguard |
|---|---|
| Invite user | Verify inviter authority; least-privilege default; invitation expiry |
| Change role | Re-authenticate for high-risk changes; audit old/new role |
| Revoke access | Immediate authorization invalidation; audit event |
| Confirm import | Preview and explicit confirmation; idempotency key |
| Run reconciliation | Show source batches and rule version before execution |
| Resolve exception | Controlled reason code; note optional; immutable event |
| Close day | Show unresolved exceptions and source freshness; explicit confirmation |
| Export report | Permission check; record export event; minimize fields |
| Request deletion | Check legal retention obligations; workflow and verification required |

## 3. Exception taxonomy

| Code | Category | Trigger | Default handling | Must not imply |
|---|---|---|---|---|
| EXC-001 | Unmatched sale | Sales record has no eligible provider candidate | Review source coverage/reference | Missing money is proven |
| EXC-002 | Unmatched provider record | Provider record has no eligible sales candidate | Review missing sales entry/other channel | Fraud occurred |
| EXC-003 | Possible duplicate | Duplicate reference, row or repeated import pattern | Hold for review | Duplicate charge is confirmed |
| EXC-004 | Amount mismatch | Reference candidate exists but amount/currency differs | Keep unmatched; inspect fee/refund context | Provider owes a specific amount |
| EXC-005 | Fee variance | Fee differs from configured/expected amount | Compare source and documented fee basis | Fee is unlawful or incorrect |
| EXC-006 | Refund/reversal | Refund/reversal source event appears | Link where source supports it; show separately | Original payment was never made |
| EXC-007 | Pending settlement | Transaction reported successful but settlement pending | Show transaction and settlement states separately | Settlement failure is confirmed |
| EXC-008 | Unknown status | Source status cannot be mapped safely | Preserve original label; manual review | Transaction failed or succeeded |
| EXC-009 | Missing source coverage | Expected dataset/date/channel is absent | Mark report incomplete | Zero transactions occurred |
| EXC-010 | Import/schema issue | Unsupported or changed file schema | Reject or quarantine; explain | File was fully processed |
| EXC-011 | Time/date ambiguity | Timezone, date or business-day boundary unclear | Preserve raw timestamp; request review | A particular business day is certain |
| EXC-012 | Currency mismatch | Records use different currencies | Block automatic match | Amounts are directly comparable |

## 4. Resolution reason codes

Suggested controlled reasons:
- RES-001 Source record located in another batch.
- RES-002 Merchant sales record corrected via new version.
- RES-003 Provider source corrected or later statement received.
- RES-004 Timing / business-day difference.
- RES-005 Fee or refund explains variance.
- RES-006 Duplicate import confirmed.
- RES-007 Duplicate transaction confirmed by authoritative source.
- RES-008 Awaiting provider/merchant confirmation.
- RES-009 Not an issue; documented explanation.
- RES-010 Other (note required).

Reason codes are internal bookkeeping labels only. Do not label fraud, theft or provider fault without authoritative evidence.

## 5. Audit event minimum

Each material event should capture:
- Event ID and event type.
- Organization and location scope.
- Actor ID and effective role.
- Target entity type and internal ID.
- Timestamp in UTC.
- Action outcome.
- Before/after state or immutable event reference where appropriate.
- Request/correlation ID.
- Source import ID, reconciliation run ID or report version where relevant.
- Reason code for privileged or corrective action.

Do not put passwords, PINs, OTPs, secrets or unnecessary personal/financial payloads in audit logs.

## 6. Security and privacy design notes

- Enforce tenant isolation at API and data layers.
- Prevent insecure direct object reference across organizations and locations.
- Validate exports with the same authorization model as screen views.
- Use short-lived signed download links only after authorization, if adopted.
- Rate-limit authentication, invitation and export actions.
- Avoid exposing existence of another tenant's records in error messages.
- Define retention and deletion behavior with counsel before real data.
- Map primary hosting, backups, logs, analytics, support and subprocessors before any pilot.
- No real merchant/customer data in design screenshots or test fixtures.

## 7. Unresolved decisions

1. Is two-person approval needed for role changes or report closure in larger organizations?
2. Which roles can reopen a closed close-out?
3. Can accountants manage users at assigned locations, or only owners?
4. What is the retention period for source files, normalized records and audit events?
5. Which export formats and fields are necessary?
6. Which exception categories require owner escalation?

All permissions and reason codes remain draft pending founder, product and security review.
