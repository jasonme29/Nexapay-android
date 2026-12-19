# P-28 — Test Results

**Document ID:** NXP-PROT-047 v0.1  
**Implementation PR:** #25  
**Executable/test snapshot:** `27eb819dd146f113a9b2da5d7550b8523937e29c`  
**Reconciled merge-tree commit covered by CI run #137:** `8ace74557a3a891beb489ed381b82efc8fa2b75d`  
**Final PR head:** `7ec5af11972b4c02af3c7ee11b8ae1cc102e2188` (project-status documentation-only change after the passing run)  
**Squash merge commit:** `d65aaeed72aea6679e9b4daa9d1b3a3ed5857289`

## Final verification

- GitHub Actions run: **#137** (`50486501198`) on reconciled merge-tree commit `8ace74557a3a891beb489ed381b82efc8fa2b75d`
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


## Merge closure

- Founder explicitly authorized squash-merge of PR #25.
- PR #25 was successfully squash-merged and closed on 19 December 2026.
- Merge commit: `d65aaeed72aea6679e9b4daa9d1b3a3ed5857289`.
- The final PR-head change after run #137 was documentation-only; the three executable files tested by run #137 were unchanged.
- A separate push-triggered workflow run was not returned for the squash merge commit. Do not represent run #137 as having executed on the merge commit itself.
