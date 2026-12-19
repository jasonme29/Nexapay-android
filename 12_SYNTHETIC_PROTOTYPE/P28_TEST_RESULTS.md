# P-28 — Test Results

**Document ID:** NXP-PROT-047 v0.1  
**Implementation PR:** #25  
**Executable/test snapshot:** `27eb819dd146f113a9b2da5d7550b8523937e29c`  
**Final documentation-updated PR head:** `9c3e134b35fb8b597861cacbeb8a1fd156e031e7`

## Final verification

Final branch snapshot is being re-run after the final project-control commits to confirm the adversarial test file remains present on the current PR head.

- GitHub Actions run: **#132** (`50473038569`) on the final documentation-updated PR head
- Job: `unittest` (`155737428050`)
- Environment: Ubuntu / CPython 3.12.16
- Command: `python -m unittest discover -s 12_SYNTHETIC_PROTOTYPE -p "test_*.py" -v`
- Result: **182 tests passed; 0 failures; 0 errors.**

## P-28 adversarial coverage

- AllocationRequest subclass overriding `__getattribute__`.
- EvidenceAssertion subclass overriding `__getattribute__`.
- AllocationRequest subclass overriding a property descriptor.
- Hostile `str` subclass overriding `__eq__` and `__hash__`, placed across request and assertion text fields, including currency, assertion basis and decision reason.
- Deterministic `ALLOC-047` proposal findings, `INVALID_REQUEST` markers and empty balance fields.
- Acceptance rejection with exact original snapshot identity preserved.
- Direct fingerprint controlled `ValueError`.
- Exact enum and built-in string fingerprint compatibility.
- Full existing regression suite retained, including P-26 `ALLOC-046` malformed-field cases.

## Scope review

Exactly three executable files changed: `allocation_validation.py`, `allocation_engine.py`, and `test_allocation.py`. Remaining PR changes are the decision log, project status and P-28 implementation report. No dependencies, workflows or unrelated files changed.

This is automated synthetic unit-test evidence and internal source/diff review, not independent security certification, legal/accounting approval, provider validation or production readiness. D-023 remains controlling.
