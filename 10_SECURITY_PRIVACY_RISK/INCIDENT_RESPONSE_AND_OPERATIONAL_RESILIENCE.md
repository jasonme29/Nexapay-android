# NEXAPAY — Incident Response and Operational Resilience Plan

**Document ID:** NXP-SEC-004 | **Version:** 0.1 | **Date:** 18 December 2026  
**Status:** DRAFT PLAN — NO TEAM, SERVICE OR ON-CALL CAPABILITY ESTABLISHED

## 1. Purpose

Set a repeatable response framework for suspected security, privacy, availability, data-integrity and future financial incidents. This document does not claim that NEXAPAY has a staffed security operations function, service-level commitment, regulator notification process or tested recovery capability.

## 2. Incident categories

- Security compromise: account takeover, credential exposure, malware, unauthorized access, privilege abuse.
- Privacy incident: loss, disclosure, alteration or unauthorized processing of personal data.
- Data integrity: corrupted imports, altered reconciliation results, audit gaps or tenant cross-contamination.
- Availability: outage, denial of service, infrastructure failure or dependency outage.
- Supplier/third-party: cloud, identity, messaging, analytics, AI or provider compromise.
- Future payment incident (inactive): duplicate/incorrect instruction, forged status, uncertain outcome, settlement discrepancy or suspected funds loss.
- Insider incident: unauthorized access, misuse, exfiltration or destructive action by staff/contractor.

## 3. Severity model

| Severity | Indicative criteria | Response posture |
|---|---|---|
| SEV-1 Critical | Confirmed cross-tenant exposure; material sensitive-data breach; privileged compromise; integrity compromise affecting many tenants; future customer-funds risk | Immediate incident command, containment, legal/privacy escalation and executive decision |
| SEV-2 High | Confirmed unauthorized access to one tenant; significant service outage; broad import/export compromise; material data corruption | Urgent response, scoped containment, customer/legal assessment |
| SEV-3 Moderate | Limited suspicious activity or localized degradation with no confirmed material exposure | Prompt investigation, mitigations and documented review |
| SEV-4 Low | Minor defect or blocked attempt with no evidence of compromise | Normal security/engineering queue with monitoring |

Severity must be reassessed as evidence changes. Do not delay containment while debating labels.

## 4. Roles to appoint before any pilot

- Incident commander: owns coordination, priorities and status.
- Security lead: investigation, containment, evidence and technical remediation.
- Engineering lead: service isolation, fixes, recovery and integrity verification.
- Privacy/legal lead: legal assessment, notifications, preservation and counsel coordination.
- Communications lead: approved customer, partner, regulator and public communications.
- Business owner: authorizes material service suspension and restoration.
- Scribe: maintains timeline, decisions, evidence references and action log.

One person may temporarily cover multiple roles in a small team, but conflicts and approval independence must be recognized. Names, backups and contact channels are not yet assigned.

## 5. Response lifecycle

### Phase A — Prepare
- Maintain asset, service, data-flow, vendor and contact inventories.
- Define access to emergency credentials and break-glass process.
- Maintain incident templates, evidence-handling procedures and communication drafts.
- Monitor security signals and service health.
- Test backup restoration and incident tabletop scenarios.
- Ensure staff know how to report suspected incidents.

### Phase B — Detect and report
- Accept reports from users, staff, suppliers and monitoring.
- Record discovery time, reporter, affected service/tenant, symptoms and evidence.
- Preserve original alerts and logs; do not overwrite or delete evidence.
- Establish an incident channel with access limited to responders.
- Assign initial severity and incident commander.

### Phase C — Triage and scope
- Identify affected accounts, tenants, data classes, systems, vendors and time window.
- Determine whether confidentiality, integrity or availability is affected.
- Identify active attacker access, persistence and exposed credentials.
- Preserve volatile evidence where feasible and lawful.
- Engage qualified security, privacy and legal specialists when thresholds warrant.

### Phase D — Contain
- Revoke sessions/tokens/keys and disable compromised accounts.
- Restrict or suspend affected endpoints, imports, exports, integrations or administrative functions.
- Isolate compromised workloads and network paths.
- Pause risky processing rather than continue with uncertain integrity.
- For any future payment capability, stop new instructions when outcome or authorization integrity is uncertain; reconcile with authoritative partner records before retrying. This is a future requirement, not an active service procedure.

### Phase E — Eradicate and recover
- Remove persistence and remediate root cause.
- Rotate affected secrets and validate clean build/deployment artifacts.
- Restore from verified clean backups where necessary.
- Reapply deletion tombstones and legal holds after restore.
- Verify tenant boundaries, audit continuity, import hashes, report integrity and access controls.
- Require security and business approval before resuming affected functions.

### Phase F — Communicate and close
- Provide accurate, timely updates through approved channels.
- Do not speculate or conceal known impact; distinguish confirmed facts from investigation.
- Determine legally required notifications, recipients and deadlines with counsel and competent authorities.
- Record customer support and remediation actions.
- Complete a blameless post-incident review with root cause, contributing factors, timeline, impact, control failures and tracked corrective actions.

## 6. Evidence handling

- Preserve logs, event IDs, relevant files, system snapshots and chain-of-custody metadata.
- Record who collected evidence, when, from which system and how it was stored.
- Restrict evidence access; encrypt it and avoid unnecessary copies.
- Do not alter source artifacts; work from verified copies.
- Coordinate forensic collection with qualified specialists.
- Apply legal hold where advised; do not delete evidence merely to reduce exposure.

## 7. Privacy and external notification

No universal notification deadline is asserted here. Qualified Ethiopian counsel must determine applicable notification duties, triggers, recipients, content and timing under Proclamation No. 1321/2024 and any implementing requirements. Contracts may impose additional partner/customer notice duties.

Prepare a notification decision record covering:
- What happened and when it was discovered.
- Categories and approximate scope of affected data/people.
- Likely consequences and mitigations.
- Containment and remediation actions.
- Whether regulator, affected individuals, partners or other authorities must be notified.
- Who approved the notification and the legal basis/timing.

## 8. Business continuity and recovery

- Define service dependencies, criticality tiers and manual fallback for the reconciliation wedge.
- Establish RTO/RPO per service only after cost, business impact, legal and partner analysis.
- Maintain independent backup administration, encrypted backups and tested restore procedures.
- Document provider/identity/cloud outages and safe degraded modes.
- Never present stale provider records as current; show data freshness and unavailable states.
- Preserve original import evidence and audit history through recovery.
- Run full and partial restore drills before pilot and periodically thereafter.
- Record measured recovery time, data loss, integrity checks, gaps and corrective actions.

## 9. Tabletop exercises before pilot

1. Merchant user account takeover and bulk export attempt.
2. Cross-tenant authorization defect discovered after deployment.
3. Malicious spreadsheet upload exploits parser or triggers formula injection.
4. Cloud or identity supplier outage during daily close-out.
5. Backup administrator credentials compromised and snapshots threatened.
6. Personal data accidentally transferred to an unapproved analytics/AI vendor.
7. Reconciliation data corruption discovered after merchants rely on reports.
8. Future-only scenario: provider callback is forged or a payment outcome is unknown; exercise must not initiate a real transaction.

Each exercise records participants, scenario, decisions, time-to-detect/contain, communication gaps and action owners.

## 10. Operational readiness checklist

Before pilot:
- Named primary and backup incident roles.
- Emergency contact tree and escalation route.
- Service/vendor/data inventories.
- Security and privacy incident runbooks.
- Legal counsel and notification decision process.
- Monitoring and alert ownership.
- Evidence preservation and access controls.
- Backup restore exercise and integrity validation.
- Tabletop exercise with tracked remediation.
- Customer/partner communications approved.
- Suspension and recovery authority documented.

## 11. Post-incident review template

- Incident ID, severity, dates and incident commander.
- Services, tenants, data classes and vendors affected.
- Confirmed facts versus unresolved questions.
- Timeline of detection, decisions, containment and recovery.
- Confidentiality, integrity, availability and customer impact.
- Root cause and contributing conditions.
- Legal/contractual notification assessment.
- Evidence locations and preservation status.
- Corrective/preventive actions, owners and due dates.
- Residual risk and approval to close.

**Current status:** Plan only. No incident team, operational controls, notification procedures, recovery objectives or exercises have been established or tested.
