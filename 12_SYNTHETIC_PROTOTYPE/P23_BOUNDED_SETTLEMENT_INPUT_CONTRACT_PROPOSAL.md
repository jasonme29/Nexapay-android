# P-23 — Bounded Settlement Validator Input Contract

**Document ID:** NXP-PROT-036  
**Version:** 0.1  
**Date:** 19 December 2026  
**Status:** APPROVED FOR LIMITED IMPLEMENTATION — founder approval received 19 December 2026  
**Source finding:** NXP-PROT-033 P21-02 (MEDIUM)  
**Baseline:** P-22 merged to `main` as `80286cd6d8ed8bcee6cc199530b34621419b4833`

## 1. Problem

`validate_settlements` currently accepts arbitrary `Iterable` inputs and eagerly executes `tuple(value)`. A generator may be infinite, extremely large, slow, or raise during iteration. Exception handling controls some iterator failures but cannot bound non-terminating work or memory consumption. This is a resource-exhaustion edge at the validator boundary.

## 2. Proposed exact input contract

For each of `batches`, `lines`, and optional `declared_equations`:

1. Accept only exact built-in `tuple` or `list` containers. Reject generators, iterators, sets, mappings, strings, bytes, bytearrays, arbitrary iterable objects, and container subclasses.
2. Check `len(value)` before traversing or copying the collection.
3. Enforce a maximum of **10,000 elements per collection**. A collection above the limit is rejected as a whole with one stable error finding; it is not partially consumed or truncated.
4. Empty tuple/list remains valid. Existing default `declared_equations=()` remains valid.
5. For accepted inputs within the limit, preserve current behavior: report invalid elements, preserve valid observations for diagnostics, retain duplicates, and keep deterministic sorting/finding semantics.
6. No generator probing, streaming, implicit truncation, automatic batching, or hidden resource heuristics.

The proposed 10,000 cap is a synthetic-prototype engineering bound, not a statement about future production throughput or capacity.

## 3. Proposed findings

Retain `invalid_input_collection` for unsupported collection types.

Add stable `input_collection_too_large` error finding for a tuple/list whose length exceeds 10,000. The finding identifies the collection name and reports the configured maximum without echoing input contents.

No existing finding code or severity changes.

## 4. Authorized implementation scope requested

Only:
- `12_SYNTHETIC_PROTOTYPE/settlement_validation.py`
- `12_SYNTHETIC_PROTOTYPE/test_settlement.py`

Directly related proposal, implementation report, test results, README and project-control documentation may be updated.

No changes to settlement models, allocation models/engine/validation, financial behavior, APIs, persistence, workflows, dependencies or other systems.

## 5. Required tests

- Exact tuple/list accepted at zero, one and maximum boundary.
- Maximum plus one rejected before iteration/traversal.
- Generator, iterator, set, mapping, string, bytes, bytearray and custom iterable rejected with controlled findings.
- Tuple/list subclasses rejected (exact built-in container contract).
- Oversized collection rejection is deterministic and does not return partial records.
- Invalid elements within a permitted collection retain current diagnostics and valid-element preservation.
- Findings and normalized outputs remain order-independent.
- Existing complete repository suite remains green.

## 6. Safeguards and limitations

- Preserve P-08 semantics: structural validation only; no financial allocation, payment linking, accounting or settlement determination.
- Preserve all P-13/P-15/P-20/P-22 allocation safeguards and all stable finding codes.
- No broad exception swallowing.
- D-023 remains controlling: offline, local, in-memory, invented synthetic data only. No real data, imports, persistence, APIs, UI, authentication, network, cloud, provider integration, fees, accounting, payment initiation, custody, settlement, funds movement, pilot or production.
- Preserve all 12 NEXAPAY product systems and 136 feature IDs.

## 7. Decision requested

Founder approval is requested for the exact 10,000-per-collection cap, exact built-in tuple/list-only input contract, proposed finding code, two-file executable scope and test requirements above. No executable changes are authorized until this decision is recorded.

**Recommendation:** Approve as written. It closes the unbounded-iterable edge with a simple, explicit and testable finite-input contract while avoiding ambiguous iterator probing or silent truncation.
