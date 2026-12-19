# P-47 — Model Constructor Runtime-Boundary Adversarial Review

**Document ID:** NXP-PROT-073 v0.1  
**Date:** 19 December 2026  
**Review type:** Internal adversarial source review; documentation-only  
**Files examined:** `settlement_models.py`, `allocation_models.py`, `settlement_validation.py`, `allocation_validation.py` and their model/validator tests.

## 1. Executive result

Three related constructor-time runtime-contract gaps were identified. P-39 and P-43 harden validators after objects exist, but model constructors still perform operations on caller-supplied subclasses before those validators can run.

## 2. Findings

### P47-01 — MEDIUM — String and integer subclasses can execute behavior during model construction

- `settlement_models._required_text` accepts `isinstance(value, str)` and calls `value.strip()`.
- `_currency` calls `len`, `isascii`, `isalpha` and `upper` on accepted string subclasses.
- `_minor_units` accepts integer subclasses and evaluates `value < 0`.
- Allocation model constructors reuse these helpers and perform additional comparisons on caller-supplied fields.
- A subclass can override these methods/operators and execute arbitrary Python behavior before a constructed object reaches the exact-type validators.

**Required correction:** Use exact built-in `str` and exact built-in `int` checks (excluding bool) before operations. Use base built-in string methods only after exact type is established. Preserve currency normalization to uppercase.

### P47-02 — MEDIUM — Container subclasses can execute iteration during model normalization

- `SettlementBatch.__post_init__` accepts tuple/list subclasses and traverses `line_ids` while converting them to a tuple.
- `AllocationSnapshot.__post_init__` accepts tuple/list subclasses and calls `tuple(value)`.
- A hostile tuple/list subclass can override iteration and execute before snapshot/settlement validators can reject the normalized record.

**Required correction:** Accept exact built-in tuple/list containers only, reject subclasses before traversal, and preserve normalization of exact built-in lists to immutable tuples.

### P47-03 — MEDIUM — Nested model and decision-reason checks can invoke hostile behavior

- `AllocationEntry` and `AllocationRequest` use `isinstance` on caller-supplied evidence assertions before the validators run.
- Decision-reason allowlist membership uses a set, which may call a hostile object's `__hash__` or equality implementation.
- `SettlementLine.line_type` similarly performs membership after an `isinstance` string check.
- `EvidenceAssertion.assertion_basis` compares an untrusted value before requiring exact string type.

**Required correction:** Use exact nested `EvidenceAssertion` type checks; validate decision reasons using exact built-in string or the supported exact `AllocationDecisionReason` enum; require exact built-in strings before allowlist membership or equality. Avoid `isinstance` and set membership on untrusted values.

## 3. Proposed scope

P-48 should be limited to:
- `settlement_models.py`
- `allocation_models.py`
- `test_settlement.py`
- `test_allocation.py`

Preserve the public behavior of exact built-in list/tuple inputs where documented, list-to-tuple immutability normalization, lowercase currency normalization, exact enum compatibility and all current valid fixture/model behavior. Add hostile string, integer, list/tuple subclass, nested assertion and decision-reason regression tests. Do not change validator behavior, models' data meaning, allocation arithmetic, settlement semantics, dependencies or other product systems.

## 4. Boundary

P-47 is documentation-only. No executable files or tests changed.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only. Preserve all 12 product systems and 136 feature IDs. No real financial data, external integrations, authentication, APIs, database, persistence, network, cloud, payment initiation, custody, settlement, funds movement, pilot or production.
