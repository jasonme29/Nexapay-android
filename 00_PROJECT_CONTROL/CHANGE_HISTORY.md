# NEXAPAY Change History

| Version | Date | Editor | Artifacts | Change | Owner approval |
|---|---|---|---|---|---|
| 1.0 | 17 Dec 2026 | Project owner/source document | Master blueprint | Initial consolidated vision, 12-system feature register, roadmap, status baseline and AI handoff contract. | As recorded in source |
| 1.0-repo-baseline | 17 Dec 2026 | AI assistant | README, control registers and discovery drafts | Initialized GitHub project-control workspace from supplied blueprint. No product code or regulatory conclusions created. | PENDING OWNER REVIEW |
| 1.0-repo-baseline.1 | 17 Dec 2026 | AI assistant | `MASTER_PROJECT_BLUEPRINT.md`, project status | Added the supplied 2,386-line controlling blueprint verbatim and marked related repository deliverables complete. | PENDING OWNER REVIEW |
| P-03 | 19 Dec 2026 | AI assistant | Engine, tests, P-03 review/results, README and status | Tightened currency syntax to ASCII; enforced cross-input record-ID uniqueness; added four adversarial cases. | Founder authorized next synthetic step; D-023 boundary retained |
| P-04 | 19 Dec 2026 | AI assistant | Tests, README, status and P-04 report | Added eight boundary/order/normalization/timestamp tests; 36/36 passed locally. | Founder authorized next synthetic step; D-023 boundary retained |
| P-05 | 19 Dec 2026 | AI assistant | Tests, scenario catalog, README and status | Added six synthetic merchant-scenario tests and documented unresolved business rules. | Founder authorized next offline synthetic step; D-023 boundary retained |
| P-06 | 19 Dec 2026 | AI assistant | P-06 model and project docs | Documented conceptual settlement/event model and invariants; no engine behavior or scope expansion. | Documentation milestone; D-023 boundary retained |
| P-07 | 19 Dec 2026 | AI assistant | P-07 adversarial specification and project docs | Defined 16 adversarial scenarios plus property/boundary requirements; documentation only. | Founder instructed continuation within D-023 boundary |
| P-05 verification | 19 Dec 2026 | AI assistant | P-05 test results, prototype README and status | Fetched current engine/tests from `main` and executed fetched source locally: 42 passed, 0 failed. No CI or independent QA. | Verification only; D-023 boundary retained |
| P-08 proposal | 19 Dec 2026 | AI assistant | P-08 proposal, prototype README, root README, project status | Prepared a narrow synthetic-only proposal for in-memory settlement batch/line grouping and deterministic validation. | Superseded by D-024 |
| P-08 implementation | 19 Dec 2026 | AI assistant | `settlement_models.py`, `settlement_validation.py`, `test_settlement.py`, P-08 test results, decision log, README and project status | Implemented immutable synthetic batch/line models, deterministic structural validation, namespace-scoped duplicate findings and fixture-declared equation checks. Historical focused harness: 31 passed, 0 failed. Existing `engine.py` and `test_engine.py` were not modified. | APPROVED by founder under D-024; D-023 boundary retained |
| P-09 review and corrections | 19 Dec 2026 | AI assistant | settlement validator/models/tests, `P09_ADVERSARIAL_ENGINEERING_REVIEW.md`, README and project status | Found and fixed a list-vs-list-of-observations crash in batch line validation; added explicit `has_errors`/`requires_review` state; rejected unordered line-ID collections; added four regression/contract tests. | Corrective review within D-024 scope; D-023 retained |
| P-09 verification closure | 19 Dec 2026 | AI assistant | `.github/workflows/synthetic-prototype-tests.yml`, P-09/P-08 test reports, project status | Added repeatable GitHub Actions test workflow. Commit `d0ec15a785fc531be7643e6b5c9b4bd9f1c56044`; CPython 3.12.16; combined command executed 78 tests, all passed. | Verification only; D-023/D-024 boundaries retained |

For every material update record version, date, editor/agent, artifacts, change, owner approval status and related decision ID. Preserve history.

| P-10 | 19 Dec 2026 | AI assistant | `P10_SETTLEMENT_ALLOCATION_RULES_AND_SCENARIOS.md`, decision log, project status and prototype README | Documented provider-independent allocation invariants, conceptual lifecycle, 16 synthetic scenarios, exception handling, unresolved provider/accounting decisions and future acceptance criteria. Documentation only; no executable code or tests changed. | Founder instruction for documentation milestone; D-023/D-024 boundaries retained |

| P-11 proposal | 19 Dec 2026 | AI assistant | `P11_SYNTHETIC_ALLOCATION_ENGINE_IMPLEMENTATION_PROPOSAL.md`, decision log, project status and prototype README | Prepared a detailed, implementation-ready proposal for an offline in-memory synthetic allocation engine, including explicit evidence, dual ceilings, partial balances, duplicate/replay protection, correction boundaries and adversarial tests. No code or tests added; implementation awaits separate founder approval. | PROPOSAL ONLY; D-023/D-024/D-025 unchanged |

| P-11 implementation | 19 Dec 2026 | AI assistant | `allocation_models.py`, `allocation_validation.py`, `allocation_engine.py`, `test_allocation.py`, D-027 and project docs | Implemented the founder-approved offline synthetic allocation component: explicit evidence and amount declarations, dual ceilings, partial allocations, immutable proposal/acceptance, stale snapshot checks, duplicate/replay protection and append-only correction lineage. Full CI verification remains pending; no passing count claimed. | APPROVED under D-027; verification gate open |

| P-11 verification closure | 19 Dec 2026 | AI assistant | P-11 test results, project status, prototype README, PR #4 | GitHub Actions run 50402650129 passed the complete suite: 109 tests, 0 failures, on PR head `b16cc2921d6c5f898ffc04e77f919fe59c38af5a`; PR #4 squash-merged to main as `79c700daaa24a4058a79319524dd9bacda27e692`. | Verification of D-027 implementation only; D-023 boundary retained |


| P-13 implementation | 19 Dec 2026 | AI assistant | allocation models, validator, engine, adversarial tests, D-028 and project documentation | Implemented approved corrective work for provenance verification, fail-closed input validation, append-only lineage/sequence integrity, dual-ceiling history checks and explicit idempotent replay outcomes. Full CI verification pending on exact PR head. | APPROVED under D-028; D-023 boundary retained |

| P-13 verification closure | 19 Dec 2026 | AI assistant | P-13 test results/report, project status, PR #6 | GitHub Actions run 50405175553 (run #31) passed the full suite on exact tested head `bf76fe2e20b3747d8fec9e6954d3f8f577e5ed1a`: Ubuntu 26.04.1, CPython 3.12.16, 126 tests passed, 0 failed. Founder diff review remains open; no merge performed. | Verification under D-028; D-023 boundary retained |


| P-13 merge | 19 Dec 2026 | AI assistant | PR #6 / synthetic allocation corrective implementation | Squash-merged PR #6 to main as `2e90055538bfa3575ba2568d3650bd5eb7d33b00` after successful exact-head CI (126/126 tests) and founder approval. D-023 boundary retained. | MERGED; no production authorization |

| P-14 | 19 Dec 2026 | AI assistant | `P14_ADVERSARIAL_REVIEW_OF_P13.md`, project status, prototype README and change history | Reviewed merged P-13 source and documented two medium findings: multi-generation correction balance calculation can resurrect a superseded ancestor; historical idempotency-key uniqueness and payload-fingerprint integrity are not validated. Documentation only; no code/tests changed and no new CI run claimed. | Review-only continuation; P-15 proposal and separate founder approval required; D-023 retained |

| P-15 authorization and implementation | 19 Dec 2026 | Founder / AI assistant | NXP-PROT-021 v0.1; D-029; allocation engine, validator and tests | Founder approved exact P-15 scope. Implemented active-total exclusion without history deletion; historical idempotency-key uniqueness and payload-fingerprint verification; adversarial regressions added. Exact-head CI and final review pending. | IMPLEMENTATION AUTHORIZED; MERGE NOT AUTHORIZED; D-023 retained |

| P-15 automated verification | 19 Dec 2026 | AI assistant | PR #9; P15_TEST_RESULTS.md | GitHub Actions run #39 (50407485670) passed the complete suite on tested PR head aca6cdfb70bde95d9c83ceabfaf5f3bad2705810: Ubuntu 26.04.1, CPython 3.12.16, 135 passed, 0 failed. Final documentation-only head rerun and founder merge decision pending. | CI PASSED; MERGE NOT AUTHORIZED; D-023 retained |

| P-15 final-head CI rerun | 19 Dec 2026 | AI assistant | PR #9; P15_TEST_RESULTS.md | GitHub Actions run #40 (50407601244) passed on final PR head ac854379d91ee4fbbf6dfd6d3da7b9c2e5820910: Ubuntu 26.04.1, CPython 3.12.16, 135 passed, 0 failed. A subsequent documentation-only evidence refresh is rechecked in the PR conversation. | FINAL-HEAD CI PASSED; MERGE NOT AUTHORIZED; D-023 retained |

| P-15 merge closure | 19 Dec 2026 | Founder / AI assistant | PR #9; merge commit 14094657ae931db827ca97058d9450f2e74c905f | Founder separately approved merge. PR #9 squash-merged to main. Final executable/test snapshot CI run #40 passed: 135 passed, 0 failed; subsequent changes were documentation-only. | MERGED; D-023 retained |

| P-16 adversarial review | 19 Dec 2026 | AI assistant | NXP-PROT-024; P-08/P-11/P-13/P-15 source and tests | Reviewed combined synthetic settlement/allocation subsystem. Recorded five findings covering evidence trust, free-form reason codes, missing source-version provenance, standalone validator input hardening and active-helper preconditions. Documentation only; no executable code/tests changed. | Founder authorized review; P-17 proposal recommended; D-023 retained |

| P-16 merge closure and regression CI | 19 Dec 2026 | Founder / AI assistant | PR #10; NXP-PROT-024; GitHub Actions run #45 (50409046895) | Founder approved merge. PR #10 documentation-only changes squash-merged to main as `ff39211ec7aae541e8228c943796aa1a220f0fd7`. PR-head CI completed successfully on `3562172c3a4f1c2cc0693f6c4a8ae53c1af9c6ac`: Ubuntu GitHub-hosted runner, CPython 3.12.16, 135 passed, 0 failed. Regression check only; no new executable tests or code. | MERGED; 135/135 REGRESSION CI PASSED; P-17 PROPOSAL ONLY; D-023 retained |


| P-17 authorization and implementation | 19 Dec 2026 | Founder / AI assistant | D-031; NXP-PROT-025; PR #12; allocation models/validator/engine; settlement validator; tests | Founder approved the exact bounded P-17 proposal. Implemented bound synthetic evidence assertions (with explicit caller-trust limitation), controlled decision reasons, accepted obligation-version provenance, fail-closed standalone settlement input validation and validated active-history helper. Added adversarial tests. | IMPLEMENTED; CI VERIFIED; MERGE APPROVAL PENDING; D-023 retained |

| P-17 full-suite verification | 19 Dec 2026 | AI assistant | PR #12; P17_TEST_RESULTS.md; P17_IMPLEMENTATION_REPORT.md | GitHub Actions run #52 (50411836804) on exact PR head 4b27183f9fa88b078a38bdeb6cf3561b3f6418f7: Ubuntu 26.04.1 / CPython 3.12.16; 148 passed, 0 failed. An earlier intermediate run #51 failed due to a test-fixture placement error, corrected before final run. No independent QA claim. | FINAL PR-HEAD CI PASSED; MERGE APPROVAL PENDING; D-023 retained |


| P-17 merge closure | 19 Dec 2026 | Founder / AI assistant | PR #12; merge commit 606b847ac17eb9e17cd6ef241d273c5dfbad18f7 | Founder directed continuation after the merge recommendation. PR #12 squash-merged to main after exact-head GitHub Actions run #57 (50412145910) completed successfully on head 3ddc2fa1a1c1c76d12470831559ac32c4955e551. Earlier full-suite evidence on the implementation head: run #52, 148 passed / 0 failed. | MERGED; D-023 retained |

| P-18 adversarial review | 19 Dec 2026 | AI assistant | NXP-PROT-028; merged P-17 models, engine, validators and reports | Second-pass internal source review confirmed the P-17 corrections and preservation of P-13/P-15 safeguards. Recorded residual caller-assertion/evidence-reference semantics, redundant import and intentionally minimal reason vocabulary. Documentation only; no executable files or tests changed. | REVIEW COMPLETED; P-19 CONTRACT CLARIFICATION RECOMMENDED; D-023 retained |


| P-18 merge closure | 19 Dec 2026 | Founder / AI assistant | PR #13; NXP-PROT-028; merge commit e7a0a35f3cf37587d3651a6f610a177151e03628 | Founder approved squash merge after exact-head GitHub Actions run #59 succeeded on PR head b043d4c6befa62acffc468bfed381db2098e61d4. Documentation-only review merged; no executable files or tests changed. | MERGED; D-023 retained |

| P-19 contract clarification and merge closure | 19 Dec 2026 | Founder / AI assistant | NXP-PROT-029; PR #14; merge commit `20933a66da145c40ecfa4dace5b46177922fc788`; exact-head CI run #62 (`50463167837`) | Clarified caller-supplied synthetic assertion semantics, opaque evidence-reference limitation, sole current decision reason and future evidence prerequisites. Exact PR head `11dbe3b9ef10c075c89cd3ff0c8ceb565e059303` passed CI; founder approved squash merge. Documentation-only; no executable code or tests changed. | MERGED; EXACT-HEAD CI SUCCESS; D-023 retained |


| P-20 proposal | 19 Dec 2026 | AI assistant | NXP-PROT-030; `P20_SYNTHETIC_EVIDENCE_RECORD_RESOLUTION_PROPOSAL.md`; project status and decision log draft D-032 | Prepared a bounded proposal for immutable typed synthetic evidence records and exact in-memory reference resolution, including trust limitations, migration, adversarial tests and verification gates. No executable code or tests changed. | PROPOSAL ONLY; FOUNDER APPROVAL REQUIRED BEFORE IMPLEMENTATION; D-023 retained |


| P-20 authorization and implementation | 19 Dec 2026 | Founder / AI assistant | D-033; NXP-PROT-030 v0.1; allocation models, validator, engine and tests | Founder authorized the exact bounded P-20 proposal. Added immutable synthetic evidence records, exact source-scoped reference resolution, fail-closed relationship binding, historical assertion resolution and ordered snapshot fingerprinting. Verification and merge gates remain open. | IMPLEMENTATION AUTHORIZED; D-023 retained; MERGE NOT AUTHORIZED |

| P-20 exact-head verification | 19 Dec 2026 | AI assistant | PR #16; P20_IMPLEMENTATION_REPORT.md; P20_TEST_RESULTS.md; GitHub Actions run #69 (50464626005) | Final implementation head 0bb4505c931a56bbd3f3bf2717442b5e283ae2d1 passed the complete repository suite: 161 passed, 0 failed, Ubuntu / CPython 3.12.16. Intermediate syntax/test-expectation failures were corrected before final passing run. Final documentation-updated head requires a fresh CI run; merge remains pending separate founder approval. | EXACT IMPLEMENTATION-HEAD CI PASSED; FINAL-HEAD RERUN REQUIRED; D-023 retained |

| P-20 documentation-head regression | 19 Dec 2026 | AI assistant | PR #16; GitHub Actions run #72 (50464736194) | After adding implementation/test reports, README and project-control updates, exact then-current PR head 47d096908597c80eb1eb2d3a53c85382b36e6d83 passed the complete repository suite: 161 passed, 0 failed. Merge remains pending separate founder approval. | DOCUMENTATION-UPDATED HEAD CI PASSED; MERGE APPROVAL PENDING; D-023 retained |

| P-20 merge closure | 19 Dec 2026 | Founder / AI assistant | PR #16; merge commit `d9047a2b034fad98de42d98597aca9d1ec19121c`; CI run #74 | Founder approved squash merge. PR #16 merged to main; final exact PR head `f5a966c273bda13f452f880950f022868cfa89ea` passed run #74 (`50464813995`): 161 passed, 0 failed. | MERGED; D-023 retained |

| P-21 adversarial integrity review | 19 Dec 2026 | AI assistant | NXP-PROT-033; allocation models/validator/engine, settlement validator and tests | Completed internal source review. Recorded two medium robustness findings and two low-priority observations. Documentation only; no executable code, tests or workflows changed. | REVIEW COMPLETED; P-22 PROPOSAL PREPARED; D-023 retained |

| P-22 proposal | 19 Dec 2026 | AI assistant | NXP-PROT-034; `P22_MALFORMED_SNAPSHOT_HARDENING_PROPOSAL.md` | Prepared exact bounded proposal to harden malformed allocation snapshot field validation and add adversarial tests. No code changed. Implementation requires explicit founder authorization. | PROPOSAL ONLY; NOT AUTHORIZED FOR IMPLEMENTATION; D-023 retained |

| P-22 implementation and verification | 19 Dec 2026 | Founder / AI assistant | D-035; PR #18; NXP-PROT-035; P22 implementation/test reports; Actions run #80 (50466635927) | Implemented malformed snapshot field preflight validation and deterministic ALLOC-045 findings in the allocation validator; added adversarial tests for corrupted identity, amount, currency and nested historical assertion fields. Exact tested head 79e52c2ea3d98fe57094e0ed572312be92e6eca6 passed 164/164 tests on Ubuntu / CPython 3.12.16. Only the two authorized executable files changed. | IMPLEMENTED; EXACT-HEAD CI PASSED; MERGE DECISION PENDING; D-023 retained |


| P-62 PRD consistency review | 19 Dec 2026 | AI assistant | NXP-PRD-003; PR #58 | Internal documentation-only review of NXP-PRD-001 recorded two medium and two low clarity/testability findings. PR #58 merged as 5ae8f95687d336badc170bede761294ad50634d6. No executable or existing product files changed. | MERGED; DOCUMENTATION REVIEW ONLY; D-023 retained |

| P-63 PRD clarity revisions | 19 Dec 2026 | AI assistant | D-082; NXP-PRD-001; NXP-PRD-003 | Clarified P0/P1/P2 priority semantics, separated engine/prototype/pilot/production stages, qualified the provisional performance target and reconciled Stage 6–7 sequencing. Documentation only; no product implementation authorization. | DOCUMENTATION UPDATE; PR REVIEW PENDING; D-023 retained |


| P-64 Stage 6–8 consistency review | 19 Dec 2026 | AI assistant | NXP-DES-002; PR #60 | Internal cross-artifact review recorded two medium and two low findings across Stage 6–8. PR #60 merged as 227ac93ec51e3fe1f12dbc8da8152909eab92447. No existing design or executable files changed. | MERGED; REVIEW ONLY; D-023 retained |

| P-65 Stage 6–8 design clarifications | 19 Dec 2026 | AI assistant | D-083; Stage 6 user journeys; Stage 7 design system; Stage 8 architecture | Clarified authorization of synthetic provider journey and import/storage target behavior, replaced hardcoded ETB display with actual record currency, and separated P-11 from merchant-facing prototype wording. Documentation-only; no implementation authorization. | DOCUMENTATION UPDATE; PR REVIEW PENDING; D-023 retained |


| P-66 Stage 8–10 consistency review | 19 Dec 2026 | AI assistant | NXP-ARCH-SEC-002; PR #62 | Desk review of architecture, logical data model and threat model recorded one high, three medium and one low documentation finding. PR #62 merged as 2a4ad2d343b9386a9c2eb915a0aa4d008cb32dc0. Review only; no existing artifact or executable file changed. | MERGED; REVIEW ONLY; D-023 retained |

| P-67 Stage 8–10 data integrity/security clarifications | 19 Dec 2026 | AI assistant | D-084; Stage 8 architecture; Stage 9 data model; Stage 10 threat model | Added tenant-consistent database constraint requirements, end-to-end data lifecycle matrix, data-copy inventory, per-threat risk ownership fields and evidence-based control status definitions. Documentation-only; no implementation authorization. | DOCUMENTATION UPDATE; PR REVIEW PENDING; D-023 retained |


| P-68 readiness and source-of-truth reconciliation | 19 Dec 2026 | AI assistant | README; NXP-REV-001 / NXP-REV-003; D-085; project status | Reconciled stale README milestone/current-gate statements and added a dated readiness addendum reflecting P-62–P-67 while preserving historical findings and the Stage 1–3 next gate. Documentation only; no scope or implementation authorization changed. | DOCUMENTATION UPDATE; PR REVIEW PENDING; D-023 retained |


| P-69 Stage 1–3 research evidence and tracker QA | 19 Dec 2026 | AI assistant | NXP-MKT-003; provider tracker; research plan; source register; competitor matrix; D-086 | Found and corrected P-001–P-008 tracker status/channel column misalignment; clarified partial completion and outstanding evidence; reconciled source snapshot chronology. Documentation/recordkeeping only; no external outreach. | DOCUMENTATION UPDATE; PR REVIEW PENDING; D-013/D-023 retained |


| P-70 discovery and external-outreach gate alignment | 19 Dec 2026 | AI assistant | NXP-MKT-004; consolidated discovery assessment; D-087; README and project status | Corrected active interview/provider/counsel next-step wording to align with D-013/P-60; retained interview questions and outreach material as dormant preparation; clarified merchant-facing prototype remains separately unapproved. No external contact occurred. | DOCUMENTATION UPDATE; PR REVIEW PENDING; D-013/D-023 retained |


| P-71 counsel candidate public-source refresh | 19 Dec 2026 | AI assistant | NXP-LGL-004; counsel candidate shortlist; D-088 | Refreshed public firm/practitioner role, practice and contact information; corrected Tilahun Weldie's role to Partner and distinguished official general contact from directory-listed direct contact. No outreach or engagement occurred. | DOCUMENTATION UPDATE; PR REVIEW PENDING; D-023/D-087 retained |


| P-72 public API and pricing evidence refresh | 19 Dec 2026 | AI assistant | NXP-MKT-005; SRC-018–SRC-021; competitor matrix; P-60 diligence plan; D-089 | Recorded public AddisPay/Chapa API documentation, Chapa displayed payment-acceptance pricing and EthSwitch merchant-portal statements. Distinguished payment APIs from read-only reconciliation data access. No API calls or provider contact. | DOCUMENTATION UPDATE; PR REVIEW PENDING; D-013/D-023 retained |


| P-73 merchant competitor evidence refresh | 19 Dec 2026 | AI assistant | NXP-MKT-006; SRC-022–SRC-027; competitor matrix; consolidated assessment; D-090 | Recorded public features/pricing for Arif Merchant, M-PESA Business, Ethiopos, Suke, JijigaPOS and Yegna POS; raised the differentiation threshold for the cross-provider hypothesis. No demos, interviews or provider contact. | DOCUMENTATION UPDATE; PR REVIEW PENDING; D-013/D-023 retained |


| P-74 README/source-of-truth refresh | 19 Dec 2026 | AI assistant | README; project status; P-69–P-73 research artifacts | Updated top-level milestone, current-gate summary and links to current research/review artifacts. Preserved D-013, P-60 and D-023 restrictions. Documentation-only; no project scope or authorization changed. | DOCUMENTATION UPDATE; PR REVIEW PENDING; D-023 retained |


| P-75 business model and public price benchmark update | 19 Dec 2026 | AI assistant | NXP-BIZ-001; business model; SRC-024–SRC-026; D-091 | Added dated Ethiopos/Suke/JijigaPOS published plan prices as non-equivalent reference benchmarks; retained NEXAPAY price and forecast inputs as TBD. No financial forecast or pricing decision made. | DOCUMENTATION UPDATE; PR REVIEW PENDING; D-013/D-023 retained |


| P-76 Stage 1–3 evidence and feasibility gate assessment | 19 Dec 2026 | AI assistant | NXP-REV-004; project status; consolidated discovery assessment; D-092 | Recorded Stage 1 as open/unvalidated, Stage 2 as partial desk research, and Stage 3 as open pending qualified counsel opinion. Preserved D-013/P-60 outreach restrictions and D-023 implementation boundary. | GATE REVIEW; DOCUMENTATION ONLY; NO IMPLEMENTATION AUTHORIZED |


| P-77 superseded proposal PR cleanup | 19 Dec 2026 | AI assistant | GitHub PRs #5, #8, #11, #24 and implementation PRs #6, #9, #12, #25 | Closed four stale proposal-only PRs after confirming each corresponding implementation PR had merged. Added closure notes linking proposals to completed implementations. No code or project scope changed. | REPOSITORY HYGIENE; CLOSED AS SUPERSEDED |
| D-093 implementation update | 20 Dec 2026 | AI assistant | PRs #83–#88 and #90; Android app, Laravel API, provider integration register, local API setup, project status | Merged Chapa test checkout and provider placeholders; added Fayda/FCM/SMS/FX disabled configuration; fixed Android physical-device API URL configuration and health diagnostics; added staff invitations, acceptance and owner access management; added Android ledger workspace and Windows local API launcher. PRs #85, #86, #88 and #90 backend/Android CI passed; Android 0.5.0 APK generated. No production API host or live-money capability enabled. | Founder authorization D-093; external gates remain |
