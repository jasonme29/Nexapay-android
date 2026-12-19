# P-32 — Allocation Proposal Metadata Runtime Contract Test Results

**Document ID:** NXP-PROT-055 v0.1  
**Date:** 19 December 2026  
**Status:** VERIFIED AND MERGED

## Required verification
- Focused allocation test module.
- Full repository synthetic-prototype test suite.
- Exact final PR-head GitHub Actions result, including pass/fail/error totals and runtime.
- Second-pass review confirming only the two approved executable files changed and documentation changes are directly related.

## Verified result
- GitHub Actions run #158 (run ID 50491995687) passed on exact PR head df584ac771d202fd2b36bb1feb5264b65eda322a.
- Full synthetic-prototype suite: 193 tests, 0 failures, 0 errors; Ubuntu / CPython 3.12.
- All eight P-32 adversarial tests passed, including P-28 ALLOC-047 request-subclass compatibility.
- Earlier run #156 exposed two compatibility regressions because the new proposal preflight intercepted P-28 request-subclass classifications. The request boundary was corrected to preserve ALLOC-047; run #158 passed afterward.

## Final verification
- GitHub Actions run #160 (run ID 50492074589) passed on exact PR head 9a74e44de036dc158223dde05e5ea270a9a429e9.
- Final-head suite: 193 tests, 0 failures, 0 errors; Ubuntu / CPython 3.12.
- Squash merge commit: `37bd68b9de287529202b05aecd850f4b2c955257`.
- Post-merge GitHub Actions run #162 (`50492565989`) passed **193/193**, 0 failures, 0 errors on the merge commit.
- Second-pass compare confirms seven changed files: the two approved executable files and five directly related documentation/project-control files; no other executable paths changed.

D-023 remains controlling: offline, local, in-memory, invented synthetic data only.
