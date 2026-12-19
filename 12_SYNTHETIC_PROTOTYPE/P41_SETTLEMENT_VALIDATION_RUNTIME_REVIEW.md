# P-41 — Settlement Validator Element Runtime Integrity Review

**Document ID:** NXP-PROT-066 v0.1  
**Date:** 19 December 2026  
**Baseline:** P-39 merge commit `0999fca2527af9622a1c27e9a878b9b70339fbdb`  
**Review type:** Internal source review; documentation only  
**Files examined:** `settlement_validation.py`, `settlement_models.py`, `test_settlement.py`, P-21 through P-24 settlement findings and reports.

## 1. Executive result

P-23 correctly bounds the three outer validator inputs to exact built-in tuple/list containers and checks the 10,000-element cap before traversal. However, the element boundary still trusts `isinstance(item, expected)` and then assumes the model's constructor checks remain authoritative. Frozen dataclasses can be deliberately corrupted after construction, and subclasses can override attribute access. These values are subsequently used as dictionary keys, compared, iterated and sorted without a defensive field preflight.

This is an in-process synthetic robustness issue. It does not demonstrate external exploitation or a defect in ordinary correctly constructed model instances.

## 2. Finding

### P41-01 — MEDIUM — Settlement validator trusts model subclasses and constructor-time field validation

**Affected area:** `settlement_validation.py:validate_settlements.collect` and all downstream batch/line/equation operations.

**Source observations:**
1. `collect` correctly requires exact built-in tuple/list input containers and checks length before traversal.
2. For each element it calls `isinstance(item, expected)`; model subclasses are accepted and unrelated hostile objects can execute a spoofed `__class__` property during this check.
3. Accepted SettlementBatch, SettlementLine and DeclaredBatchEquation values are used without a runtime field-contract preflight.
4. Fields such as `batch_id`, `line_id`, `source_namespace`, `currency`, `line_ids`, amount components and equation signs are subsequently used as dictionary/set keys, comparison operands, iterables and sort keys.
5. Low-level corruption of an exact frozen model instance can therefore introduce unhashable values, hostile strings, malformed inner containers or invalid arithmetic operands after its `__post_init__` validation has already run.
6. Existing tests cover wrong ordinary elements and outer iterable/container attacks, but do not cover hostile model subclasses or corrupted expected-class fields.

**Impact:** The validator's controlled `invalid_input_element` guarantee is incomplete for hostile subclasses and corrupted model instances. An exception can escape during collection or later structural processing.

**Recommended correction:**
- Replace `isinstance` on untrusted elements with exact runtime-type checks; unrelated objects and subclasses receive the existing `invalid_input_element` finding without instance attribute access.
- Add defensive runtime field validators for exact SettlementBatch, SettlementLine and DeclaredBatchEquation instances before any dictionary, set, comparison, arithmetic, inner traversal or sorting operation.
- Require exact built-in strings for identifiers, references, currencies and line types; exact tuple for stored batch line IDs; exact built-in non-negative integers excluding bool for amounts/components; exact built-in integers in {-1, 1} for equation signs.
- Preserve all existing validation semantics for valid exact model objects, duplicate preservation, deterministic findings and sorted outputs.
- Preserve P-23 exact outer tuple/list input contract, 10,000-per-collection cap and pre-traversal length checks.
- Do not change settlement accounting meaning, allocation behavior, or model constructors.

## 3. Areas reviewed with no new finding

- Exact built-in tuple/list input containers remain enforced.
- Each outer collection is bounded at 10,000 elements before traversal.
- Generators, arbitrary iterables, mappings, bytes and container subclasses are rejected without iteration.
- Invalid ordinary elements produce `invalid_input_element`; valid observations and duplicates are preserved.
- Declared equations remain explicit synthetic fixture assertions only; no inferred balancing or financial settlement determination is performed.

## 4. Recommended next milestone — P-42

Prepare a narrow corrective proposal limited to:
- `12_SYNTHETIC_PROTOTYPE/settlement_validation.py`
- `12_SYNTHETIC_PROTOTYPE/test_settlement.py`

Define exact model/field runtime contracts and hostile-value tests, then implement, test, review and merge under D-054.

## 5. Boundary

P-41 is documentation-only. No executable files, tests, workflows, dependencies, APIs, UI, persistence, network or product behavior changed.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs. No real data, provider integrations, payment initiation, custody, settlement, funds movement, pilot or production.
