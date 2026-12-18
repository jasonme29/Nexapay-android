# NEXAPAY — Architecture Decision Register

**Document ID:** NXP-ARCH-003  
**Version:** 0.1  
**Date:** 18 December 2026  
**Status:** PROVISIONAL — DECISIONS BELOW ARE RECOMMENDATIONS, NOT APPROVED TECHNOLOGY SELECTIONS

This register records architecture questions and the evidence needed to close them. It complements, and does not replace, the project Decision Log.

## ADR-001 — Application decomposition

**Status:** Proposed, not approved  
**Context:** The project has a broad 12-system roadmap, but the initial team and validated operating scale are unknown. Microservices would introduce deployment, network, observability and data-consistency overhead.
**Options:** (A) modular monolith; (B) modular monolith plus worker runtime; (C) microservices.
**Recommendation:** Start with a modular monolith as the architecture hypothesis. Add a separate worker process/queue only when import and reporting workloads justify it. Do not begin with microservices.
**Consequences:** Requires strict module boundaries, internal contracts and ownership rules. Future extraction remains possible if justified by scaling or team structure.
**Evidence to close:** expected workload, team size/skills, deployment/support capacity and module dependency review.

## ADR-002 — Backend framework

**Status:** Open  
**Options:** Laravel/PHP; NestJS/Node.js; other options supported by evidence.
**Decision criteria:** team proficiency, security maintenance, ecosystem maturity, background jobs, transaction handling, partner SDKs, hiring/supportability and total cost.
**No decision:** Existing familiarity is relevant but insufficient by itself to approve a framework.

## ADR-003 — Web frontend

**Status:** Open  
**Options:** React/TypeScript with Next.js; React/TypeScript with Vite-based application; alternatives supported by evidence.
**Decision criteria:** merchant dashboard needs, routing, accessibility, localization, deployment model, maintainability and team capability.
**No decision:** Stage 7 design documentation does not select a frontend stack.

## ADR-004 — Android client

**Status:** Open  
**Options:** Native Kotlin; Flutter.
**Decision criteria:** device support, offline/resumable workflows, accessibility, performance, localization, plugin dependencies, team skill and long-term maintenance.
**No decision:** Android-first remains a product/platform hypothesis, not a commitment to Kotlin or Flutter.

## ADR-005 — Primary data store

**Status:** Candidate direction only  
**Candidate:** PostgreSQL relational database.
**Rationale:** Relational integrity, transactions, constraints and query capabilities fit multi-tenant business and reconciliation records.
**Required review:** schema ownership, tenant isolation, row-level security suitability, backup/restore, migration discipline, monetary representation and data residency.
**No decision:** database hosting, topology, version and operational provider remain open.

## ADR-006 — Asynchronous processing

**Status:** Open  
**Options:** synchronous processing for small bounded workloads; database-backed job queue; Redis-backed queue; managed queue.
**Recommendation:** Do not add queue infrastructure until the workload and retry semantics require it. Regardless of technology, jobs must be idempotent and observable.
**Evidence to close:** file sizes, import throughput, concurrency, report latency, operational support and failure requirements.

## ADR-007 — Identity and authorization

**Status:** Open  
**Options:** managed identity provider; application-managed identity with a mature framework; hybrid model.
**Required controls:** MFA for privileged roles, secure recovery, session revocation, tenant-aware authorization, least privilege, audit and protection against object-level authorization failures.
**Evidence to close:** provider data location, contractual terms, security controls, integration complexity and legal assessment.

## ADR-008 — Hosting and data residency

**Status:** Blocked pending legal assessment  
**Options:** Ethiopia-hosted infrastructure; other regional/global providers with legally assessed storage and transfer arrangements; hybrid.
**Required analysis:** primary data, replicas, backups, disaster recovery, logs, analytics, support, identity, notifications, AI and subprocessors.
**Gate:** qualified Ethiopian counsel must assess Proclamation No. 1321/2024 against the actual architecture and data flows. No real personal data may be processed before this gate.

## ADR-009 — External provider integration

**Status:** Blocked pending partner and legal evidence  
**Principle:** provider-specific adapters; explicit contracts; versioned schemas; authenticated requests; webhook signature verification; replay protection; idempotency; rate limits; reconciliation and failure states.
**No assumption:** registry listing, public documentation or an API portal does not prove startup eligibility, API access, production permission or partnership.

## ADR-010 — Monetary and reconciliation correctness

**Status:** Required design constraint  
**Principle:** exact decimal or integer minor-unit representation, explicit currency and scale, immutable source provenance, versioned deterministic matching, separate transaction and settlement states, idempotent imports/jobs, and human review for ambiguous matches.
**Gate:** detailed schema and financial-data review in Stage 9 before implementation.

## ADR-011 — AI service placement

**Status:** Deferred  
**Principle:** AI is optional and advisory. It must not become the source of truth for financial state, authorization or money movement. External AI data flows require privacy, security, contractual and cross-border assessment.
**Recommendation:** No AI dependency in the first deterministic reconciliation workflow.

## ADR-012 — Environments and release topology

**Status:** Proposed control, pending operations review  
**Principle:** isolate development, test, staging and production; synthetic fixtures only in non-production; no production-data copies without approved masking; secrets and access separated by environment.
**Gate:** operational and security review before any pilot or production deployment.

## Decision process

A decision may be marked APPROVED only when:
1. options and trade-offs are documented;
2. the relevant requirements and feature IDs are traced;
3. cost and operating burden are understood;
4. legal/privacy/security implications are reviewed;
5. the project owner explicitly approves the decision;
6. the decision is recorded in `00_PROJECT_CONTROL/DECISION_LOG.md`.

Until then, recommendations remain provisional.
