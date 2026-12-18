# P-13 Synthetic Allocation Engine Corrective Implementation Proposal

**Document ID:** NXP-PROT-018  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** PROPOSAL ONLY — FOUNDER APPROVAL REQUIRED BEFORE CODE  
**Target baseline:** P-11 allocation engine on `main`, reviewed in NXP-PROT-017 (P-12)

## 1. Purpose

Define a narrow corrective implementation addressing all six findings from the P-12 adversarial review. P-13 is intended to improve fail-closed behavior, provenance integrity, correction-history integrity and public API predictability without expanding NEXAPAY's product or operational scope.

This proposal is not an authorization to modify executable code. No implementation may begin until the founder explicitly approves this exact proposal and a corresponding decision is recorded.

## 2. Source baseline and files

The implementation must begin from the current `main` branch and re-read the exact current versions of:

- `12_SYNTHETIC_PROTOTYPE/allocation_models.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
- `12_SYNTHETIC_PROTOTYPE/test_allocation.py`
- `12_SYNTHETIC_PROTOTYPE/settlement_models.py`
- `12_SYNTHETIC_PROTOTYPE/settlement_validation.py`

P-13 must not assume the P-12 review's descriptions substitute for current source inspection.

## 3. Authorized files requested

If approved, changes are limited to:

- `12_SYNTHETIC_PROTOTYPE/allocation_models.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
- `12_SYNTHETIC_PROTOTYPE/allocation_engine.py`
- `12_SYNTHETIC_PROTOTYPE/test_allocation.py`
- `12_SYNTHETIC_PROTOTYPE/P13_TEST_RESULTS.md`
- `12_SYNTHETIC_PROTOTYPE/P13_CORRECTIVE_IMPLEMENTATION_REPORT.md`
- `00_PROJECT_CONTROL/DECISION_LOG.md`
- `00_PROJECT_CONTROL/PROJECT_STATUS.md`
- `00_PROJECT_CONTROL/CHANGE_HISTORY.md`
- `12_SYNTHETIC_PROTOTYPE/README.md`
- Root `README.md`, only if necessary to keep the project status accurate.

No other files or product systems are in scope.

## 4. Finding-to-correction plan

### P13-01 — Proposal provenance must not trust caller-supplied metadata (P12-01, HIGH)

Required behavior:
- Recompute the current proposal from the current snapshot and request at acceptance time.
- Compare the supplied proposal's request fingerprint and payload fingerprint against the freshly recomputed values.
- Do not persist caller-supplied findings, payload fingerprints, or other provenance metadata.
- Construct accepted allocation provenance exclusively from the refreshed, internally generated proposal.
- Reject forged, altered, stale or internally inconsistent proposal objects with a deterministic fail-closed result.
- Preserve the existing separation between proposing and accepting.

Required tests:
- Tampered payload fingerprint is rejected.
- Tampered request fingerprint is rejected.
- Forged findings or metadata cannot enter accepted history.
- A genuine unchanged proposal is accepted.
- A proposal from a changed snapshot is rejected.
- Repeated acceptance follows the documented idempotency/replay contract.

### P13-02 — Supersession lineage must be acyclic and identity-preserving (P12-02, HIGH)

Required behavior:
- Reject self-supersession.
- Reject cycles of any length.
- Enforce a single-successor rule for each superseded allocation unless current domain semantics explicitly justify otherwise; default is one successor.
- Validate that a correction preserves the original allocation's obligation, settlement line, batch, source namespace and currency identity.
- Define sequence ordering: a superseding entry must have a strictly later sequence than the entry it supersedes.
- Validate the complete historical graph, not only the newest correction request.
- Reject malformed or ambiguous lineage without mutating prior snapshots.
- Preserve append-only history; corrections add a new entry and never rewrite an old entry.

Required tests:
- Self-link rejected.
- Two-node and longer cycles rejected.
- Two successors for one predecessor rejected.
- Identity or currency changes rejected.
- Sequence collision, reversal or non-increasing sequence rejected.
- Valid single correction chain accepted.
- Repeated correction retains full history and correct active totals.
- Invalid correction leaves the original snapshot unchanged.

### P13-03 — Evidence input types must fail closed (P12-03, MEDIUM)

Required behavior:
- Enforce the declared evidence-reference type at the model boundary.
- Non-string values (including `None`, integers and arbitrary objects) must produce a controlled validation outcome or a documented constructor `TypeError`/ `ValueError`; they must never cause an incidental `AttributeError` during proposal generation.
- Preserve the existing treatment of empty/whitespace evidence as a review finding if that remains consistent with current public API behavior.
- Do not coerce arbitrary objects to strings.

Required tests:
- `None`, integer, bytes, list and arbitrary object inputs.
- Empty and whitespace-only string behavior.
- Valid non-empty string behavior.

### P13-04 — Malformed snapshots must be validated before fingerprinting or sorting (P12-04, MEDIUM)

Required behavior:
- Validate top-level snapshot and every collection element's model type before calling `asdict`, attribute access, sorting or fingerprint generation.
- Ensure malformed obligation, settlement batch/line, allocation entry and collection values return a deterministic controlled failure, not an uncaught runtime exception.
- Never silently discard malformed entries and continue as though the snapshot were complete.
- Keep structural errors distinct from review findings.
- If a safe result cannot be constructed, return a documented fail-closed outcome without mutating input.

Required tests:
- Wrong snapshot object type.
- Wrong element type in each collection.
- `None` collections and malformed collection containers.
- Mixed valid/invalid collections.
- No uncaught `AttributeError`, `TypeError`, `KeyError` or sorting failure for tested malformed inputs.

### P13-05 — Historical sequence and amount invariants (P12-05, MEDIUM)

Required behavior:
- Specify sequence semantics in code docstrings and the corrective report.
- Enforce unique sequence identifiers/values according to the chosen sequence scope.
- Enforce monotonic append order and valid supersession target ordering.
- Recompute active allocation totals from validated history rather than trusting cached totals.
- Validate that active allocations respect both the obligation ceiling and settlement-line allocatable ceiling.
- Validate that superseded entries remain in history and are not counted as active.
- Reject inconsistent history rather than normalizing or repairing it silently.

Required tests:
- Duplicate sequence values.
- Out-of-order sequence values.
- Supersession target with equal or later sequence.
- Active total above either ceiling.
- Superseded entries excluded from active totals.
- Correction chains preserve immutable historical entries.
- Large integer and zero/boundary cases remain safe.

### P13-06 — Public API outcome taxonomy (P12-06, LOW)

Required behavior:
- Document and enforce the distinction between:
  - structural errors: malformed or internally inconsistent inputs; proposal/acceptance blocked;
  - review findings: validly represented but insufficient/ambiguous evidence; acceptance blocked unless a specific, already-authorized deterministic rule permits it;
  - successful proposal: valid candidate awaiting acceptance;
  - accepted: accepted against the exact current snapshot;
  - idempotent replay: same key and same request returns a clearly documented replay outcome without duplicate history;
  - idempotency conflict: same key with different request is rejected.
- Do not interpret `is_valid` as business approval or acceptance.
- Ensure public result flags are internally consistent and unambiguous.
- Add table-driven tests for outcome combinations and transitions.

## 5. Cross-cutting engineering requirements

- Preserve immutable model semantics and deterministic results.
- Use integer minor units only; reject booleans and floats as amounts.
- Keep three-letter ASCII currency syntax checks; do not claim ISO-4217 validation.
- No cross-currency allocation.
- No amount/time coincidence inference or implicit evidence creation.
- No implicit eligible/allocatable amount derivation.
- No clamping, rounding, netting, fee calculation or inferred settlement allocation.
- No mutation of prior snapshots or historical entries.
- No swallowed exceptions that hide malformed input.
- Keep P-01 through P-09 implementation files unchanged.
- Preserve existing public behavior unless a documented P-12 correction requires a deliberate, tested contract change.
- Add regression tests for every P-12 finding and relevant interactions between findings.

## 6. Verification and delivery gate

If approved:
1. Implement on a dedicated branch from the then-current `main`.
2. Review the diff to confirm only authorized files changed.
3. Run the complete repository suite using:
   `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`
4. Run the repository GitHub Actions workflow on the exact proposed commit.
5. Inspect the CI run and confirm the tested commit SHA exactly matches the commit being reported.
6. Record Python version, runner, command, run ID, exact SHA, test count and failures.
7. Perform a focused second-pass review against P12-01 through P12-06.
8. Report any unresolved findings honestly. Do not merge merely because tests pass; request founder review of the completed diff and evidence.

A test pass is not independent QA, security assurance, accounting approval, provider validation, legal clearance or production readiness.

## 7. Explicit exclusions

P-13 does not authorize or include:
- Real merchant, customer, bank or provider data.
- File imports or exports, filesystem persistence or databases.
- APIs, backend services, UI, authentication, multi-user or tenant service.
- Network access, cloud infrastructure or deployment.
- Provider APIs, provider-specific semantics or partner integration.
- Fee/tax calculations, accounting entries or financial reporting.
- Payment initiation, routing, acquiring, custody, settlement execution or movement of funds.
- External pilot, merchant use or public release.
- Changes to the 12-system / 136-feature master blueprint.

D-023 remains the controlling boundary: offline, local, in-memory, invented synthetic data only. Deferred Ethiopian legal/privacy review remains mandatory before real-data processing, external pilot, provider integration, regulated activity or public release.

## 8. Approval requested

Founder approval is requested for the exact bounded P-13 corrective implementation described in this document, including its authorized files, required tests and verification gates.

**Current status: NOT APPROVED FOR IMPLEMENTATION.** Until explicit approval is recorded, work is limited to this proposal and project documentation updates.
