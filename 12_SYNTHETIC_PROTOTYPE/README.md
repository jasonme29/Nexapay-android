# NEXAPAY Synthetic Prototype

All work in this directory is an offline engineering experiment using invented synthetic data only. D-023 is the controlling authorization boundary.

## Current implemented baseline

- `engine.py` and `test_engine.py`: flat deterministic reconciliation engine and its synthetic test suite.
- Exact-source verification on 19 December 2026: fetched the current files from `main`, executed the fetched source in an isolated local directory with `python -m unittest -v`; **42 passed, 0 failed**.
- This is local test evidence only. No GitHub Actions/CI, independent QA, provider validation, security audit or production assurance is claimed.

## Milestones

- P-01 through P-05: implemented bounded synthetic reconciliation behavior and adversarial/scenario tests. See the P-05 test report and scenario catalog.
- P-06: conceptual settlement and financial-event model; documentation only.
- P-07: 16 adversarial settlement/event scenarios plus property/boundary requirements; documentation only.
- P-08: approved and implemented minimal in-memory settlement-batch/line grouping and validation layer. Historical pre-P-09 harness: 31 focused tests passed.
- P-09: source review and corrective patches completed; four regression/contract tests added. Post-patch execution pending.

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
python -m unittest -v
```

Run from this directory. The current implemented engine has no file import, persistence, database, authentication, network access, provider integration, UI, deployment or payment functionality.

## Non-negotiable boundary

No real statements or merchant/customer/provider data; no credentials, PINs or OTPs; no database, filesystem persistence, UI, API, backend service, network, cloud, provider API, payment initiation, funds movement, external pilot or production. P-06/P-07 remain documentation/specification only. P-08 authorizes only the narrow synthetic in-memory batch/line models and validator; settlement allocation and financial-event implementation remain prohibited. Any expansion requires separate founder approval.
