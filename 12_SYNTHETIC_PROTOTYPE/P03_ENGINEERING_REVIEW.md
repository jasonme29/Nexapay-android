# P-03 Focused Engineering Review

**Document ID:** NXP-PROT-004  
**Date:** 19 December 2026  
**Scope:** Static review of the bounded offline synthetic reconciliation engine and adversarial test design.  
**Disposition:** Two input-validation gaps corrected; expanded local test execution is recorded separately. This is an internal review, not independent assurance.

## Findings and changes

### P03-01 — Currency validation accepted non-ASCII letters
**Severity:** Medium  
Python's Unicode-aware `str.isalpha()` accepts alphabetic characters outside ASCII. A three-character string could therefore pass the former check despite not being a conventional three-letter currency label. The constructor now requires exactly three ASCII alphabetic characters. This is syntactic validation only; it does not verify ISO 4217 membership or provider-specific currency semantics.

### P03-02 — Record IDs could collide across input sides
**Severity:** Medium  
IDs were checked for uniqueness separately in the sales and provider collections. The same ID could therefore identify two different records on opposite sides, making result references ambiguous. Reconciliation now enforces uniqueness across the combined inputs as well as within each side.

## Adversarial behavior explicitly tested

- A single provider record may appear as a review-only candidate for multiple sales records when both are plausible. It is never auto-assigned by candidate matching; a human must resolve the ambiguity.
- Empty input collections produce an empty result.
- Non-ASCII three-letter currency strings are rejected.
- Cross-side record-ID collisions are rejected.

## Review observations and remaining limitations

- Exact-reference matches consume a provider record once; duplicate normalized references remain review-only.
- Candidate matching is deliberately permissive only for surfacing human-review candidates. It does not allocate, reserve or consume a provider record.
- Reference normalization removes all whitespace and applies Unicode case-folding. This can collapse distinct source references; provider-specific normalization rules must be specified before any real import workflow.
- Currency validation checks shape only, not whether a code is assigned, supported by a provider, or appropriate for a transaction.
- Timestamp parsing requires an offset and normalizes to UTC, but provider-specific timestamp semantics, clock skew and daylight-saving interpretation are not modeled.
- Fee schedules, partial settlement allocation, refund linkage, reversal lifecycle, accounting postings, import parsing, persistence, authorization and tenant isolation remain out of scope.

## Boundary

All test records are invented. No external services, files, database, UI, credentials, real financial records, provider integrations, deployment or payment functions are introduced. This review does not close any legal, privacy, security, accounting, operational or production-readiness gate.
