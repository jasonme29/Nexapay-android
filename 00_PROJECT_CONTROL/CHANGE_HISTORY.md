# NEXAPAY Change History

| Version | Date | Editor | Artifacts | Change | Owner approval |
|---|---|---|---|---|---|
| 1.0 | 17 Dec 2026 | Project owner/source document | Master blueprint | Initial consolidated vision, 12-system feature register, roadmap, status baseline and AI handoff contract. | As recorded in source |
| 1.0-repo-baseline | 17 Dec 2026 | AI assistant | README, control registers and discovery drafts | Initialized GitHub project-control workspace from supplied blueprint. No product code or regulatory conclusions created. | PENDING OWNER REVIEW |

For every material update record version, date, editor/agent, sections changed, reason, owner approval status and related decision ID. Preserve history.
| 1.0-repo-baseline.1 | 17 Dec 2026 | AI assistant | `MASTER_PROJECT_BLUEPRINT.md`, project status | Added the supplied 2,386-line controlling blueprint verbatim and marked the related repository deliverables complete. | PENDING OWNER REVIEW |

| P-03 | 19 Dec 2026 | AI assistant | `12_SYNTHETIC_PROTOTYPE/engine.py`, `test_engine.py`, P-03 review/results, README and project status | Tightened currency syntax to ASCII; enforced cross-input record-ID uniqueness; added four adversarial test cases; documented ambiguous candidate semantics and remaining limitations. | Founder authorized next engineering move; no UI or infrastructure expansion authorized (D-023 boundary) |

| P-04 | 19 Dec 2026 | AI assistant | `12_SYNTHETIC_PROTOTYPE/test_engine.py`, README, project status and P-04 test report | Executed the 28-case P-03 suite (28/28 passed); added eight boundary, ordering, normalization and timestamp adversarial tests; executed combined 36-case suite (36/36 passed). No engine behavior change. | Founder authorized next synthetic-engine verification move; existing D-023 boundary retained |

| P-05 | 19 Dec 2026 | AI assistant | `12_SYNTHETIC_PROTOTYPE/test_engine.py`, `P05_SCENARIO_CATALOG.md`, README and project status | Added six synthetic merchant-scenario tests and documented ten scenarios plus unresolved business rules for fees, partial settlements, refund linkage, reversals, delayed rows and cash. Test execution remains pending. | Founder authorized next offline synthetic-engine move; D-023 boundary retained |

| P-06 | 19 Dec 2026 | AI assistant | `12_SYNTHETIC_PROTOTYPE/P06_SETTLEMENT_AND_FINANCIAL_EVENT_MODEL.md`, P-05 test results, prototype README and project status | Documented conceptual settlement/event model and invariants before implementation; clarified that six P-05 scenario assertions were checked against a faithful transcription, while exact-source 42-test execution remains pending. No engine behavior or scope expansion. | Founder authorized next documentation/engineering planning step; D-023 boundary retained |

| P-07 | 19 Dec 2026 | AI assistant | `12_SYNTHETIC_PROTOTYPE/P07_ADVERSARIAL_SETTLEMENT_TEST_SPEC.md`, prototype README and project status | Converted P-06 conceptual invariants into 16 adversarial settlement/event scenarios plus property and boundary requirements. Documentation only; no code or scope expansion. Exact-source P-05 42-test execution remains pending. | Founder instructed continuation within D-023 boundary |

| P-05 verification | 19 Dec 2026 | AI assistant | `12_SYNTHETIC_PROTOTYPE/P05_TEST_RESULTS.md`, prototype README and project status | Fetched current `engine.py` and `test_engine.py` from `main`, executed their fetched contents in an isolated local directory using `python -m unittest -v`; 42 passed, 0 failed. No CI or independent QA. | Verification only; D-023 boundary retained |
