# P-22 — Malformed Allocation Snapshot Field Hardening Proposal

**Document ID:** NXP-PROT-034 v0.1  
**Status:** Proposal only — no executable changes authorized by this document  
**Parent review:** NXP-PROT-033 v0.1 (P-21)  
**Baseline:** P-20 merge commit `d9047a2b034fad98de42d98597aca9d1ec19121c`

## 1. Objective

Close P21-01 by ensuring that malformed or internally corrupted synthetic allocation snapshot objects are rejected through deterministic findings rather than uncaught exceptions.

## 2. Exact proposed scope

### Executable files
- `12_SYNTHETIC_PROTOTYPE/allocation_validation.py`
- `12_SYNTHETIC_PROTOTYPE/test_allocation.py`

### Permitted related documentation
- P-22 implementation report and test results.
- Synthetic prototype README.
- Project status, decision log and change history.

No other executable file may be changed without a revised proposal.

## 3. Required behavior

1. Validate the runtime shape and types of fields used as identities, lookup keys, currencies, amounts, versions, references and historical request fields before using them in hashing, sorting, dictionaries, counters or request reconstruction.
2. Malformed expected-class objects must produce stable structural error findings. They must not be silently discarded or treated as valid.
3. Historical allocation reconstruction must be guarded so malformed entries become findings, not uncaught `TypeError`, `ValueError` or attribute errors.
4. `propose_allocation` must return a fail-closed invalid proposal for a structurally malformed snapshot.
5. `accept_allocation` must reject a malformed snapshot and preserve the exact original snapshot state.
6. Findings must be deterministic and sorted, with existing stable codes preserved. Add a new finding code only if an existing code cannot express the condition clearly.
7. Do not catch arbitrary exceptions around the entire engine. Catch only expected malformed-data exceptions at the narrow validation boundary so genuine programming defects remain visible.

## 4. Required adversarial tests

- Corrupt obligation, batch, line, eligibility, evidence-record and allocation identity fields to values of invalid runtime types.
- Corrupt a historical allocation's evidence assertion and fields used to reconstruct its request.
- Verify `validate_snapshot` returns controlled errors without raising.
- Verify `propose_allocation` fails closed and returns the invalid snapshot marker.
- Verify `accept_allocation` rejects without changing the original snapshot.
- Verify repeated validation produces the same findings.
- Re-run every existing P-01 through P-20 test.

## 5. Invariants that must remain unchanged

- Exact namespace-scoped synthetic evidence reference resolution and all five binding dimensions.
- Ordered evidence-record snapshot fingerprinting and historical reference resolution.
- Proposal recomputation and stale-proposal rejection.
- Historical idempotency-key uniqueness and payload fingerprint integrity.
- Append-only, acyclic, single-successor correction lineage and strictly increasing decision sequence.
- Active allocation totals remain within both explicit obligation and line ceilings.
- Integer minor-unit arithmetic, currency isolation, immutable snapshots and no silent clamping or inference.
- Existing decision reason vocabulary and all stable finding codes.

## 6. Explicit exclusions

No changes to settlement iterable API semantics (P21-02 is deferred), no new evidence kinds or decision reasons, no external evidence verification, no provider-specific logic, no fee/accounting behavior, no real data, imports, persistence, database, API, UI, authentication, network, cloud, deployment, payment initiation, custody, settlement, funds movement, pilot or production.

## 7. Verification and merge gates

- Focused adversarial tests and the complete repository unit-test suite must pass.
- GitHub Actions must pass on the exact final PR head.
- Review the exact changed-file list and source diff for scope compliance.
- Record the exact tested SHA, workflow run, interpreter and test count.
- Automated tests are not independent QA, security certification, accounting approval, legal clearance or production readiness.
- Any implementation requires explicit founder authorization of this exact proposal; merge requires the project's normal final review/approval gate.

## 8. Controlling decision

D-023 remains in force. P-22 is not authorized for coding until separately approved. Preserve all 12 NEXAPAY systems and 136 feature IDs.
