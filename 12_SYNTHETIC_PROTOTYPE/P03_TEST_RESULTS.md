# P-03 Adversarial Synthetic Test Results

**Document ID:** NXP-PROT-005  
**Date:** 19 December 2026  
**Status:** Test cases added; execution evidence pending local rerun.

## Added test cases

1. Reject non-ASCII three-letter currency labels.
2. Reject record-ID collisions across sales and provider inputs.
3. Confirm a single ambiguous provider record can be a review-only candidate for multiple sales without automatic assignment.
4. Confirm empty inputs return an empty result.

The previous P-02 baseline was 24 passing tests. The P-03 suite therefore contains 28 test cases by count, but this document does not claim that the modified suite has been executed. Run `python -m unittest -v` before recording a passing result.

No CI, independent QA, security review, accounting validation, real-data testing or production-readiness claim is made.
