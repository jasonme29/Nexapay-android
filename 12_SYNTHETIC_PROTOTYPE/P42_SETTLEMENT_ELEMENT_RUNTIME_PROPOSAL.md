# P-42 — Settlement Element Runtime-Contract Corrective Proposal

**Document ID:** NXP-PROT-067 v0.1  
**Date:** 19 December 2026  
**Status:** IMPLEMENTED, VERIFIED AND MERGED  
**Source:** P41-01, NXP-PROT-066 v0.1  
**Baseline:** Current `main` after P-41 review merge.

## 1. Objective

Make `validate_settlements` fail closed for hostile subclasses and deliberately corrupted exact model instances. The validator must not rely solely on constructor-time validation before using fields as dictionary keys, set members, comparison operands, arithmetic operands, iterables or sort keys.

## 2. Exact executable scope

Only:
1. `12_SYNTHETIC_PROTOTYPE/settlement_validation.py`
2. `12_SYNTHETIC_PROTOTYPE/test_settlement.py`

Related documentation only: this proposal, implementation report, test results, project status and decision log. No settlement models, allocation files, dependencies, workflows, APIs, UI, persistence, network or other product-system files.

## 3. Required element runtime contracts

Before an element is retained or any field is used:
- Require exact `type(item) is expected` for `SettlementBatch`, `SettlementLine` and `DeclaredBatchEquation`. Do not call `isinstance` on untrusted elements.
- Unrelated objects and model subclasses produce the existing `invalid_input_element` finding and are not retained.
- Validate exact built-in non-empty `str` for all required identifiers/references and exact built-in optional `str` or `None` for optional references.
- Validate exact built-in currency `str` with the existing three-letter ASCII alphabetic contract before any currency methods/comparisons.
- For SettlementBatch, require exact built-in tuple for `line_ids`; each item must be exact non-empty built-in `str`. Validate each optional reported amount as exact non-negative built-in `int` or `None`, excluding bool.
- For SettlementLine, require exact built-in allowed `line_type`, exact non-negative built-in `int` amount excluding bool, valid currency and exact optional transaction-reference text.
- For DeclaredBatchEquation, require exact non-empty built-in `str` batch ID and exact built-in integer signs in `{-1, 1}`, excluding bool.
- Do not invoke hostile `__class__`, attribute, descriptor, comparison, hashing, string or iteration behavior during preflight.
- Preserve the existing `invalid_input_element` code and deterministic diagnostic ordering; do not add new finding codes.
- Preserve valid exact model objects and all existing structural/relationship/equation behavior.

## 4. Outer input compatibility

Preserve P-23 unchanged:
- Exact built-in tuple/list only for batches, lines and declared_equations.
- Check each collection's length before traversal.
- Maximum 10,000 elements per outer collection.
- Reject oversized inputs whole with `input_collection_too_large`; unsupported outer types retain `invalid_input_collection`.
- Preserve valid observations and duplicates for diagnostics.

## 5. Required adversarial tests

1. Hostile unrelated object with raising `__class__` property in each collection: controlled `invalid_input_element`, zero property calls.
2. Hostile subclasses of SettlementBatch, SettlementLine and DeclaredBatchEquation overriding `__getattribute__`: controlled `invalid_input_element`, zero attribute reads.
3. Corrupted exact SettlementBatch fields: unhashable/hostile IDs, invalid currency, tuple-subclass or malformed line_ids, bool/float/negative reported amounts.
4. Corrupted exact SettlementLine fields: hostile/non-text IDs, invalid line_type, bool/float/negative amount, malformed currency and transaction reference.
5. Corrupted exact DeclaredBatchEquation fields: hostile/non-text batch ID and bool/float/string signs.
6. Hostile string subclasses with raising `strip`, equality or hashing methods: reject without invoking methods.
7. Preserve valid exact objects, duplicate observations, all current findings, deterministic sorting and explicit equation behavior.
8. Preserve exact tuple/list input tests, tuple/list subclass rejection, arbitrary iterable rejection and 10,000-element boundary tests.

Run focused settlement tests and the complete synthetic-prototype suite. Verify exact final PR-head CI, post-merge CI and second-pass diff scope. Record exact SHAs, workflow runs, test totals, interpreter and changed-file list.

## 6. Exclusions and boundary

No model constructor changes, financial interpretation, inferred balancing, settlement determination, accounting, allocation behavior, external data, provider integrations, APIs, UI, authentication, persistence, database, network, cloud, payment initiation, custody, settlement, funds movement, pilot or production.

Preserve all 12 product systems and 136 feature IDs. D-023 remains controlling. P-43 / PR #40 implements this proposal and is merged; exact PR-head and post-merge CI each passed 212/212. D-054 authorizes routine in-scope implementation and verified merge without repeated approval.
