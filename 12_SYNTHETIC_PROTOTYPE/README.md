# P-01 — Synthetic Reconciliation Engine

This is an isolated, offline engineering experiment. It uses invented in-memory records only.

## Requirements

- Python 3.10 or newer
- Python standard library only

## Run tests

From this directory:

```bash
python -m unittest -v
```

## Matching policy

- Automatic match: one unique normalized reference on each side, same integer amount in minor units, same currency.
- Human review: duplicate references, amount/currency mismatches, or amount/currency/time-near candidate records.
- Unmatched: no exact reference and no review candidate.

Heuristic candidates are never automatically matched. Inputs are immutable dataclasses; the engine does not read files, call networks, persist data, or move money.

## Synthetic-only warning

Do not use real statements, merchant/customer records, credentials, provider exports or production data. This folder is not a deployable service and has no authentication, database, tenant isolation, audit service, file-import safety controls or operational monitoring.
