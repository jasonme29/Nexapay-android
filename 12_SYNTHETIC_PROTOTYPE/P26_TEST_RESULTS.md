# P-26 — Allocation Request Runtime Integrity Test Results

**Document ID:** NXP-PROT-043 v0.1  
**Date:** 19 December 2026  
**PR:** #22  
**Tested PR head:** `8c70ce9a0f2c8963086d698dfe3f658c4e0a6880`  
**Workflow:** Synthetic prototype tests  
**Final exact-head run:** #120 / `50469233414`  
**Environment:** GitHub Actions, Ubuntu 26.04.1, CPython 3.12.16  
**Result:** PASS

## 1. Full-suite command

```bash
python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v
```

## 2. Result

```
Ran 177 tests in 0.154s

OK
```

**Passed:** 177  
**Failed:** 0  
**Errors:** 0

## 3. P-26-specific coverage

- Malformed request amount: Boolean, float, zero and negative.
- All required request text fields: empty, whitespace, null, list and mapping values.
- All nested assertion required text fields: empty, whitespace, null, list and mapping values.
- Currency: lowercase/non-normalized, non-ASCII, wrong length and non-text.
- Optional supersession ID: malformed values.
- Decision reason: unsupported value; supported string-enum compatibility.
- Nested assertion: wrong type, malformed fields, invalid version and unsupported basis.
- Proposal: deterministic single `ALLOC-046`, `INVALID_REQUEST` markers and absent remaining-balance values.
- Acceptance: rejects before snapshot work, returns the exact original snapshot object and preserves its allocation contents.
- Direct fingerprint helper: refuses malformed requests before serialization.
- Valid request: canonical SHA-256 fingerprint remains available.

## 4. Existing regression coverage

The same full-suite run includes allocation acceptance, forged proposal metadata, idempotent replay, correction lineage, amount ceilings, historical fingerprint integrity, snapshot malformed-field preflight, evidence-record resolution and P-23 settlement input bounds.

## 5. Scope

Only the three authorized executable files changed. No new dependency, workflow or external data path was introduced. D-023 remains controlling.

## 6. Verification limitation

PR #22 was squash-merged to `main` as `c25b61d118ba3a905e09175463ef2a56c61c1028` after the final exact-head run passed. This is automated unit-test evidence on the synthetic prototype, not independent security certification, accounting/legal validation, provider integration testing or production readiness.
