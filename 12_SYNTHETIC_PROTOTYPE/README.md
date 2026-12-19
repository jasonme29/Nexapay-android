# NEXAPAY Synthetic Prototype

All work in this directory is an offline engineering experiment using invented synthetic data only. D-023 is the controlling authorization boundary.

## Current implemented baseline

- `engine.py` and `test_engine.py`: flat deterministic reconciliation engine and its synthetic test suite.
- Combined GitHub Actions verification on 19 December 2026: commit `d0ec15a785fc531be7643e6b5c9b4bd9f1c56044`; CPython 3.12.16; command `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`; **78 passed, 0 failed** (43 engine + 35 settlement tests).
- This is automated unit-test evidence only. Independent QA, provider validation, security audit and production assurance remain outstanding.

## Milestones

- P-01 through P-05: implemented bounded synthetic reconciliation behavior and adversarial/scenario tests. See the P-05 test report and scenario catalog.
- P-06: conceptual settlement and financial-event model; documentation only.
- P-07: 16 adversarial settlement/event scenarios plus property/boundary requirements; documentation only.
- P-08: approved and implemented minimal in-memory settlement-batch/line grouping and validation layer. Historical pre-P-09 harness: 31 focused tests passed.
- P-09: source review and corrective patches completed; four regression/contract tests added; combined 78-test GitHub Actions run passed.

## Key documents

- `PROTOTYPE_CHARTER.md` — D-023 boundary and exclusions.
- `P05_SCENARIO_CATALOG.md` — synthetic merchant scenarios and unresolved rules.
- `P05_TEST_RESULTS.md` — exact-source 42-test verification record.
- `P06_SETTLEMENT_AND_FINANCIAL_EVENT_MODEL.md` — conceptual model.
- `P07_ADVERSARIAL_SETTLEMENT_TEST_SPEC.md` — adversarial test specification.
- `P08_SYNTHETIC_SETTLEMENT_GROUPING_IMPLEMENTATION_PROPOSAL.md` — approved scope and implementation specification.
- `P08_TEST_RESULTS.md` — implementation summary, historical local test evidence and limitations.
- `P09_ADVERSARIAL_ENGINEERING_REVIEW.md` — review findings, corrective actions and next verification gate.
- `settlement_models.py`, `settlement_validation.py`, `test_settlement.py` — P-08 synthetic-only code and tests.

## Run current implemented suite

Requirements: Python 3.10+; standard library only.

```bash
python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v
```

Run from the repository root. The current implemented engine has no file import, persistence, database, authentication, network access, provider integration, UI, deployment or payment functionality.

## Non-negotiable boundary

No real statements or merchant/customer/provider data; no credentials, PINs or OTPs; no database, filesystem persistence, UI, API, backend service, network, cloud, provider API, payment initiation, funds movement, external pilot or production. P-06/P-07 remain documentation/specification only. P-08 authorizes only the narrow synthetic in-memory batch/line models and validator; settlement allocation and financial-event implementation remain prohibited. Any expansion requires separate founder approval.

## P-10 — settlement allocation rules and scenarios
- `P10_SETTLEMENT_ALLOCATION_RULES_AND_SCENARIOS.md` (NXP-PROT-014): documentation-only catalogue of allocation vocabulary, invariants, lifecycle states, 16 synthetic business scenarios, exception handling and unresolved provider/accounting rules.
- P-10 adds no executable code or tests and does not authorize payment linking, allocation, fee calculation, accounting, imports, persistence, UI, APIs, provider integration or real-data handling. Any implementation requires a separate proposal and explicit founder approval.


## P-11 — synthetic allocation engine implementation proposal
- `P11_SYNTHETIC_ALLOCATION_ENGINE_IMPLEMENTATION_PROPOSAL.md` (NXP-PROT-015): detailed proposal for explicit-evidence allocation, partial balances, dual ceilings, deterministic acceptance, duplicate/replay controls, correction boundaries and adversarial testing.
- **Not approved for implementation.** No P-11 code or tests have been added. A separate explicit founder decision is required before coding.
- D-023/D-024/D-025 remain unchanged. The prototype remains offline, local and synthetic-only; no provider integration, persistence, real data, payment initiation or funds movement.


## P-11 — synthetic allocation engine
- Implemented under founder approval D-027: `allocation_models.py`, `allocation_validation.py`, `allocation_engine.py`, `test_allocation.py`.
- Supports explicit evidence-based allocation only, partial balances, dual amount ceilings, immutable proposals and accepted snapshots, stale-proposal rejection, duplicate/replay controls and append-only supersession.
- Uses P-08 settlement structural validation. No provider semantics or automatic amount/time matching.
- **Verification passed:** GitHub Actions run 50402650129 executed the complete repository suite on tested PR head `b16cc2921d6c5f898ffc04e77f919fe59c38af5a`: **109 passed, 0 failed**. PR #4 squash-merged to main as `79c700daaa24a4058a79319524dd9bacda27e692`. See `P11_TEST_RESULTS.md`.
- All D-023 offline/synthetic-only exclusions remain in force.

## P-12 — adversarial allocation-engine review
- `P12_ADVERSARIAL_ALLOCATION_ENGINE_REVIEW.md` (NXP-PROT-017): source review following P-11's 109/109 passing CI run.
- Six findings documented, including two high-priority issues involving proposal provenance and supersession lineage.
- Documentation only; no P-11 code changed and no corrective implementation authorized. D-023 remains in force.


## P-13 — allocation engine corrective implementation
- Approved by founder under D-028 for exact proposal NXP-PROT-018 v0.1.
- Implemented on branch p13-allocation-corrections: proposal metadata is recomputed and checked before acceptance; persisted provenance comes from the refreshed proposal; malformed snapshots fail closed; evidence references require strings; supersession history enforces identity-preserving single-successor lineage and append-only increasing sequences; active totals are checked against both explicit ceilings; exact idempotent replay has an explicit outcome.
- Added adversarial tests for forged proposal metadata, malformed input, malformed snapshots, lineage cycles/branching, sequence violations, ceiling breaches and correction chains.
- **Verification passed:** GitHub Actions run 50405175553 (run #31) tested exact PR head `bf76fe2e20b3747d8fec9e6954d3f8f577e5ed1a` on Ubuntu 26.04.1 / CPython 3.12.16; **126 passed, 0 failed**. See `P13_TEST_RESULTS.md`. Founder review of the completed PR diff remains open.
- D-023 remains in force: offline, local, in-memory, invented synthetic data only. No production or external integration capability is authorized.


## P-14 — adversarial review of merged P-13

- `P14_ADVERSARIAL_REVIEW_OF_P13.md` (NXP-PROT-020): documentation-only review of the merged allocation engine.
- Two medium findings: multi-generation corrections can understate available capacity because a superseded ancestor can become active in a temporary calculation snapshot; historical idempotency keys and payload fingerprints are not validated as snapshot invariants.
- No executable code or tests were changed in P-14. No new CI result is claimed.
- **Next:** prepare a narrow P-15 corrective proposal; code changes require separate explicit founder approval.
- D-023 remains in force. Synthetic, offline, in-memory only.


## P-15 — allocation correction and historical provenance integrity

- Approved by founder under D-029 for exact proposal NXP-PROT-021 v0.1.
- Correction capacity is computed from active history while excluding only the active target being replaced; no temporary deletion of a history node and no ancestor resurrection.
- Historical snapshots validate idempotency-key uniqueness (ALLOC-036) and recomputed payload fingerprints (ALLOC-037) before proposal or replay classification.
- Exact replay after correction may return the original superseded entry as historical evidence; it is not active allocation.
- Adversarial tests cover three-generation corrections, dual ceilings, duplicate keys, altered/forged historical payloads, fail-closed behavior, replay and deterministic findings.
- GitHub Actions run #39 (50407485670) passed the full suite on tested PR head aca6cdfb70bde95d9c83ceabfaf5f3bad2705810: Ubuntu 26.04.1 / CPython 3.12.16, 135 passed, 0 failed. Final-head GitHub Actions run #40 (50407601244) passed on ac854379d91ee4fbbf6dfd6d3da7b9c2e5820910: Ubuntu 26.04.1 / CPython 3.12.16, 135 passed, 0 failed. Founder separately approved merge; PR #9 squash-merged to main as `14094657ae931db827ca97058d9450f2e74c905f`. D-023 remains in force: offline, local, in-memory, invented synthetic data only.


## P-16 — combined synthetic allocation subsystem adversarial review

- Review artifact: `P16_ADVERSARIAL_REVIEW_OF_COMBINED_ALLOCATION_SUBSYSTEM.md` (NXP-PROT-024 v0.1).
- Reviewed P-08 settlement models/validator, P-11 allocation engine/models, P-13 and P-15 corrections, tests and CI evidence.
- Five findings: caller-supplied relationship evidence is not verified; decision reason is free-form; allocation history omits the obligation record version; standalone settlement validation lacks malformed-input guards; active-allocation helper assumes prior validation.
- P-16 is documentation/review only. No executable code, tests or workflow changed. P-17 proposal recommended; implementation requires separate founder approval.
- P-15 baseline: GitHub Actions run #40 passed 135 tests, 0 failed on the executable/test head recorded in `P15_TEST_RESULTS.md`.
- D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, persistence, APIs, UI, network, provider integration, payment initiation, funds movement, pilot or production.

- P-16 review PR #10 was approved for merge by the founder and squash-merged to `main` as `ff39211ec7aae541e8228c943796aa1a220f0fd7`. GitHub Actions run #45 (`50409046895`) on PR head `3562172c3a4f1c2cc0693f6c4a8ae53c1af9c6ac` passed the complete existing suite: 135 passed, 0 failed, Ubuntu runner / CPython 3.12.16. This was a regression check of unchanged executable code, not validation of P-16 findings. P-17 proposal is the next gate; implementation is not authorized. D-023 remains in force.


## P-17 — corrective implementation for P-16 findings

- Implemented immutable caller-supplied EvidenceAssertion objects bound to the exact obligation, batch, line, namespace, currency and obligation record version. This is an internal binding check only; it does not prove external evidence authenticity, truth or authority. The settlement-line model has no source-version field, so none was invented.
- Allocation decision reasons now use a controlled allowlist (explicit_evidence only).
- Accepted allocation history preserves the obligation record version and validates it against the evidence assertion and current source version.
- Standalone settlement validation returns controlled findings for malformed collections/elements; active allocation history derivation rejects structurally invalid snapshots.
- Full GitHub Actions verification on PR #12 head 4b27183f9fa88b078a38bdeb6cf3561b3f6418f7: run #52 (50411836804), Ubuntu 26.04.1 / CPython 3.12.16, **148 passed, 0 failed**. See P17_TEST_RESULTS.md and P17_IMPLEMENTATION_REPORT.md.
- P-17 implementation is complete and verified; PR #12 merge awaits separate founder approval. D-023 remains controlling.


## P-20 — synthetic evidence record resolution

- Implemented under founder authorization D-033 for exact proposal NXP-PROT-030 v0.1.
- Added immutable `SyntheticEvidenceRecord` fixtures and an ordered evidence-record collection to allocation snapshots.
- Allocation assertions must resolve to exactly one record within their source namespace; exact obligation ID/version, batch ID, line ID and currency bindings are required. Missing, duplicate, malformed and mismatched references fail closed.
- Snapshot fingerprints include the complete ordered evidence-record state; historical allocations must continue to resolve under the supplied snapshot.
- Evidence records remain invented caller-supplied fixtures. Resolution proves referential consistency only, not authenticity, truth, external existence, authority, provider recognition or real-world settlement.
- **Exact-head verification passed:** GitHub Actions run #69 (`50464626005`) on PR #16 head `0bb4505c931a56bbd3f3bf2717442b5e283ae2d1`; Ubuntu / CPython 3.12.16; **161 passed, 0 failed**. See `P20_IMPLEMENTATION_REPORT.md` and `P20_TEST_RESULTS.md`.
- PR #16 remains open pending final-head regression CI after documentation updates and separate founder merge approval.
- D-023 remains controlling: offline/local/in-memory invented synthetic data only. No real data, persistence, APIs, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, custody, settlement, funds movement, pilot or production.

## P-20 — synthetic evidence record resolution (merged)

- Implemented under D-033 and merged to `main` in PR #16 as `d9047a2b034fad98de42d98597aca9d1ec19121c`.
- Exact final PR-head GitHub Actions run #74 (`50464813995`): **161 passed, 0 failed**.
- Evidence records are caller-supplied invented fixtures. Resolution proves in-snapshot referential consistency only, not authenticity, truth, external existence, authority or real settlement.

## P-21 — adversarial integrity review

- Review artifact: `P21_ADVERSARIAL_INTEGRITY_REVIEW.md` (NXP-PROT-033).
- Findings: corrupted dataclass field values can escape controlled validation; arbitrary settlement iterables are eagerly materialized without a bound; evidence kind is descriptive/unconstrained; redundant import.
- Documentation only. No executable code or tests changed.

## P-22 — malformed allocation snapshot field hardening

- Implemented under founder authorization D-035 for exact proposal NXP-PROT-034 v0.1.
- Added runtime field-contract preflight checks for obligations, batches, lines, eligibilities, synthetic evidence records, historical allocation entries and nested evidence assertions.
- Malformed expected-class records now produce deterministic `ALLOC-045` findings before unsafe hashing, sorting, dictionary/counter use or historical request reconstruction.
- Proposal generation fails closed with the existing `INVALID_SNAPSHOT` marker; acceptance rejects and preserves the original snapshot without mutation.
- P21-02 iterable semantics remain deferred; P21-03 and P21-04 were not changed.
- **Exact-head full-suite verification passed:** PR #18 head `62c3b6b7bde509a4119e8ba0ecae0de0e1bb5634`; Actions run #86 (`50466749823`); Ubuntu / CPython 3.12.16; **164 passed, 0 failed**.
- Reports: `P22_IMPLEMENTATION_REPORT.md` and `P22_TEST_RESULTS.md`.
- PR #18 awaits final review and separate founder merge decision.
- D-023 remains controlling: offline, local, in-memory, invented synthetic data only.


## P-23 — bounded settlement validator input contract (proposal)

- Proposal: `P23_BOUNDED_SETTLEMENT_INPUT_CONTRACT_PROPOSAL.md` (NXP-PROT-036 v0.1), addressing P21-02 from the P-21 adversarial review.
- Proposes exact built-in tuple/list inputs only and a 10,000-element maximum per collection, checked before traversal.
- Proposes stable `input_collection_too_large` errors for oversized collections and retains `invalid_input_collection` for unsupported input types.
- Proposed executable scope is limited to `settlement_validation.py` and `test_settlement.py`.
- Approved under D-037 and implemented in `settlement_validation.py` with adversarial coverage in `test_settlement.py`.
- GitHub Actions run #96 (`50467404286`) passed **171/171** on the implementation head; documentation-updated run #99 (`50467532847`) also passed **171/171** on Ubuntu / CPython 3.12.16. Final report/control-head run #102 (`50467590198`) passed **171/171** on the exact tested head.
- PR #19 was squash-merged to `main` as `17bf695848bbfe7d285296c2b6bff133ae47bf64` after separate founder approval. D-023 remains controlling: offline, local, in-memory, invented synthetic data only.


## P-23 — bounded settlement validator inputs

- Approved under D-037 for the exact NXP-PROT-036 v0.1 contract.
- Validator accepts only exact built-in tuple/list containers for batches, lines and declared equations, checks each length before traversal, and rejects collections above 10,000 elements whole with `input_collection_too_large`.
- Unsupported collection types, including subclasses and arbitrary iterables, are rejected without iteration using `invalid_input_collection`.
- Accepted bounded inputs retain existing invalid-element diagnostics, duplicate preservation and deterministic sorting.
- Implementation and exact-head CI verification are in progress; merge requires separate founder approval.
- D-023 remains controlling: offline, local, in-memory, invented synthetic data only.


## P-24 — P-21 low-priority finding disposition

- Artifact: `P24_P21_FINDING_DISPOSITION.md` (NXP-PROT-039 v0.1).
- P21-03 retained without code change: `evidence_kind` remains descriptive and non-authoritative; current engine logic does not branch on it.
- P21-04 resolved in P-23: redundant `Iterable` imports are absent from the settlement validator.
- P21-01 and P21-02 were addressed in P-22 and P-23.
- Documentation-only review; no executable files or tests changed. D-023 remains controlling.


## P-25 — allocation request runtime integrity review

- Artifact: `P25_ALLOCATION_REQUEST_RUNTIME_INTEGRITY_REVIEW.md` (NXP-PROT-040 v0.1).
- Finding P25-01 (medium): corrupted expected-class `AllocationRequest` fields are not revalidated before fingerprinting and proposal/acceptance logic; malformed requests may escape as exceptions.
- P-26 proposal: `P26_ALLOCATION_REQUEST_HARDENING_PROPOSAL.md` (NXP-PROT-041 v0.1), proposing defensive request/assertion validation and controlled `ALLOC-046` findings.
- Documentation-only review; no executable code or tests changed. Implementation awaits founder decision. D-023 remains controlling.


## P-26 — allocation request runtime integrity hardening

- Proposal NXP-PROT-041 v0.1 approved by founder; authorization recorded as D-040.
- Authorized executable scope: `allocation_validation.py`, `allocation_engine.py`, `test_allocation.py`.
- Defensive runtime preflight for AllocationRequest and nested EvidenceAssertion; deterministic `ALLOC-046`; `INVALID_REQUEST` markers distinct from `INVALID_SNAPSHOT`; acceptance rejection preserves original snapshot identity.
- Implementation complete; GitHub Actions run #116 passed 177/177 on implementation source commit `ebba7cae4b71abe0af72e033a918c7a1cf58bfdf`. Report: `P26_IMPLEMENTATION_REPORT.md` (NXP-PROT-042); test results: `P26_TEST_RESULTS.md` (NXP-PROT-043). PR #22 awaits separate merge approval. D-023 remains controlling.


## P-26 — allocation request runtime integrity hardening (merged)

- Approved under D-040; implemented and squash-merged through PR #22 to `main` as `c25b61d118ba3a905e09175463ef2a56c61c1028`.
- Exact PR-head GitHub Actions run #120 (`50469233414`) passed **177/177**, 0 failures, 0 errors, Ubuntu / CPython 3.12.16.
- Malformed allocation requests and nested assertions fail closed with deterministic `ALLOC-046`; invalid request markers are distinct from invalid snapshot markers; acceptance preserves the original snapshot object.
- Only the three authorized executable files changed. See `P26_IMPLEMENTATION_REPORT.md` and `P26_TEST_RESULTS.md`.
- D-023 remains controlling: offline, local, in-memory, invented synthetic data only.
