"""Pure, deterministic synthetic allocation proposal and acceptance engine."""
from __future__ import annotations

import hashlib
import json
from dataclasses import asdict
from typing import Optional

from allocation_models import (
    AllocationEntry, AllocationFinding, AllocationProposal, AllocationRequest,
    AllocationResult, AllocationSnapshot,
)
from allocation_validation import active_allocations, validate_snapshot


def _canonical(value: object) -> str:
    return json.dumps(value, sort_keys=True, separators=(",", ":"), ensure_ascii=True)


def snapshot_fingerprint(snapshot: AllocationSnapshot) -> str:
    payload = {
        "obligations": [asdict(x) for x in sorted(snapshot.obligations, key=lambda x: x.obligation_id)],
        "batches": [asdict(x) for x in sorted(snapshot.batches, key=lambda x: x.batch_id)],
        "lines": [asdict(x) for x in sorted(snapshot.lines, key=lambda x: x.line_id)],
        "eligibilities": [asdict(x) for x in sorted(snapshot.line_eligibilities, key=lambda x: x.line_id)],
        "allocations": [asdict(x) for x in sorted(snapshot.allocations, key=lambda x: (x.decision_sequence, x.allocation_id))],
    }
    return hashlib.sha256(_canonical(payload).encode("utf-8")).hexdigest()


def _payload_fingerprint(request: AllocationRequest) -> str:
    return hashlib.sha256(_canonical(asdict(request)).encode("utf-8")).hexdigest()


def _totals(snapshot: AllocationSnapshot) -> tuple[dict[str, int], dict[str, int]]:
    by_obligation: dict[str, int] = {}
    by_line: dict[str, int] = {}
    for entry in active_allocations(snapshot):
        by_obligation[entry.obligation_id] = by_obligation.get(entry.obligation_id, 0) + entry.amount_minor
        by_line[entry.line_id] = by_line.get(entry.line_id, 0) + entry.amount_minor
    return by_obligation, by_line


def _base_findings(snapshot: AllocationSnapshot, request: AllocationRequest) -> list[AllocationFinding]:
    result = list(validate_snapshot(snapshot).findings)
    def add(severity: str, code: str, entity: str, message: str) -> None:
        result.append(AllocationFinding(severity, code, entity, message))

    obligations = [x for x in snapshot.obligations if x.obligation_id == request.obligation_id
                   and x.source_namespace == request.source_namespace]
    if len(obligations) != 1:
        add("error" if not obligations else "review", "ALLOC-001" if not obligations else "ALLOC-003",
            request.obligation_id, "Obligation is missing or ambiguous in the declared namespace.")
    batches = [x for x in snapshot.batches if x.batch_id == request.batch_id
               and x.source_namespace == request.source_namespace]
    lines = [x for x in snapshot.lines if x.line_id == request.line_id
             and x.batch_id == request.batch_id and x.source_namespace == request.source_namespace]
    if len(batches) != 1 or len(lines) != 1:
        add("error" if not batches or not lines else "review", "ALLOC-002",
            request.line_id, "Settlement batch or line is missing or ambiguous in the declared namespace.")
    if len(obligations) == 1 and len(lines) == 1:
        obligation, line = obligations[0], lines[0]
        if obligation.currency != request.currency or line.currency != request.currency:
            add("error", "ALLOC-005", request.line_id, "Request, obligation and line currencies must match.")
        if line.line_type != "payment":
            add("review", "ALLOC-016", line.line_id, "Only an explicitly typed payment line is eligible in this prototype.")
        if obligation.evidence_status != "eligible":
            add("review", "ALLOC-006", obligation.obligation_id, "Obligation eligibility is not explicitly established.")
        eligibility = [x for x in snapshot.line_eligibilities if x.line_id == request.line_id
                       and x.batch_id == request.batch_id and x.source_namespace == request.source_namespace]
        if len(eligibility) != 1:
            add("review", "ALLOC-007", request.line_id, "An explicit unique line allocatable-amount declaration is required.")
        elif eligibility[0].evidence_status != "eligible" or eligibility[0].allocatable_amount_minor is None:
            add("review", "ALLOC-007", request.line_id, "Line allocatable amount is not explicitly established.")
        if not request.evidence_reference.strip():
            add("review", "ALLOC-010", request.line_id, "Explicit relationship evidence is required.")
    if isinstance(request.amount_minor, bool) or not isinstance(request.amount_minor, int) or request.amount_minor <= 0:
        add("error", "ALLOC-004", request.allocation_id, "Allocation amount must be a positive integer minor-unit value.")
    return result


def propose_allocation(snapshot: AllocationSnapshot, request: AllocationRequest) -> AllocationProposal:
    findings = _base_findings(snapshot, request)
    obligations = [x for x in snapshot.obligations if x.obligation_id == request.obligation_id
                   and x.source_namespace == request.source_namespace]
    eligibilities = [x for x in snapshot.line_eligibilities if x.line_id == request.line_id
                     and x.batch_id == request.batch_id and x.source_namespace == request.source_namespace]
    balance_snapshot = snapshot
    if request.supersedes_allocation_id:
        balance_snapshot = AllocationSnapshot(
            obligations=snapshot.obligations, batches=snapshot.batches, lines=snapshot.lines,
            line_eligibilities=snapshot.line_eligibilities,
            allocations=tuple(x for x in snapshot.allocations
                              if x.allocation_id != request.supersedes_allocation_id),
        )
    by_obligation, by_line = _totals(balance_snapshot)
    obligation_remaining: Optional[int] = None
    line_remaining: Optional[int] = None
    if len(obligations) == 1 and obligations[0].eligible_amount_minor is not None:
        obligation_remaining = obligations[0].eligible_amount_minor - by_obligation.get(request.obligation_id, 0)
        if obligation_remaining < 0:
            findings.append(AllocationFinding("error", "ALLOC-008", request.obligation_id,
                                              "Existing active allocations exceed obligation eligibility."))
    elif len(obligations) == 1:
        findings.append(AllocationFinding("review", "ALLOC-006", request.obligation_id,
                                          "Eligible amount is not explicitly declared."))
    if len(eligibilities) == 1 and eligibilities[0].allocatable_amount_minor is not None:
        line_remaining = eligibilities[0].allocatable_amount_minor - by_line.get(request.line_id, 0)
        if line_remaining < 0:
            findings.append(AllocationFinding("error", "ALLOC-009", request.line_id,
                                              "Existing active allocations exceed line allocatable amount."))
    if obligation_remaining is not None and isinstance(request.amount_minor, int) and not isinstance(request.amount_minor, bool):
        if request.amount_minor > obligation_remaining:
            findings.append(AllocationFinding("error", "ALLOC-008", request.obligation_id,
                                              "Requested amount exceeds remaining eligible obligation amount."))
    if line_remaining is not None and isinstance(request.amount_minor, int) and not isinstance(request.amount_minor, bool):
        if request.amount_minor > line_remaining:
            findings.append(AllocationFinding("error", "ALLOC-009", request.line_id,
                                              "Requested amount exceeds remaining allocatable line amount."))
    if any(x.allocation_id == request.allocation_id for x in snapshot.allocations):
        findings.append(AllocationFinding("error", "ALLOC-014", request.allocation_id,
                                          "Allocation ID already exists."))
    for prior in snapshot.allocations:
        if prior.idempotency_key == request.idempotency_key:
            code = "ALLOC-011" if prior.payload_fingerprint == _payload_fingerprint(request) else "ALLOC-012"
            severity = "review" if code == "ALLOC-011" else "error"
            findings.append(AllocationFinding(severity, code, request.idempotency_key,
                                              "Duplicate request replay." if code == "ALLOC-011"
                                              else "Idempotency key was reused with a different payload."))
    if request.supersedes_allocation_id:
        active = {x.allocation_id: x for x in active_allocations(snapshot)}
        target = active.get(request.supersedes_allocation_id)
        if target is None:
            findings.append(AllocationFinding("review", "ALLOC-015", request.supersedes_allocation_id,
                                              "Correction target is missing or no longer active."))
        elif (target.obligation_id != request.obligation_id or target.line_id != request.line_id
              or target.source_namespace != request.source_namespace):
            findings.append(AllocationFinding("review", "ALLOC-015", request.supersedes_allocation_id,
                                              "Correction must preserve the original obligation and line identity."))
    return AllocationProposal(
        request=request,
        snapshot_fingerprint=snapshot_fingerprint(snapshot),
        payload_fingerprint=_payload_fingerprint(request),
        obligation_remaining_before_minor=obligation_remaining,
        line_remaining_before_minor=line_remaining,
        findings=tuple(sorted(findings)),
    )


def accept_allocation(snapshot: AllocationSnapshot, proposal: AllocationProposal) -> AllocationResult:
    if proposal.snapshot_fingerprint != snapshot_fingerprint(snapshot):
        finding = AllocationFinding("review", "ALLOC-013", proposal.request.allocation_id,
                                    "Proposal snapshot is stale; create a new proposal.")
        return AllocationResult("review_required", snapshot, proposal, None,
                                proposal.obligation_remaining_before_minor,
                                proposal.line_remaining_before_minor, (finding,))
    refreshed = propose_allocation(snapshot, proposal.request)
    findings = tuple(sorted(set(refreshed.findings)))
    if findings:
        outcome = "rejected" if any(x.severity == "error" for x in findings) else "review_required"
        return AllocationResult(outcome, snapshot, refreshed, None,
                                refreshed.obligation_remaining_before_minor,
                                refreshed.line_remaining_before_minor, findings)
    req = proposal.request
    sequence = max((x.decision_sequence for x in snapshot.allocations), default=0) + 1
    entry = AllocationEntry(
        allocation_id=req.allocation_id, obligation_id=req.obligation_id,
        batch_id=req.batch_id, line_id=req.line_id, source_namespace=req.source_namespace,
        amount_minor=req.amount_minor, currency=req.currency,
        evidence_reference=req.evidence_reference, decision_sequence=sequence,
        idempotency_key=req.idempotency_key, payload_fingerprint=proposal.payload_fingerprint,
        supersedes_allocation_id=req.supersedes_allocation_id,
        decision_reason=req.decision_reason,
    )
    new_snapshot = AllocationSnapshot(
        obligations=snapshot.obligations, batches=snapshot.batches, lines=snapshot.lines,
        line_eligibilities=snapshot.line_eligibilities,
        allocations=snapshot.allocations + (entry,),
    )
    by_obligation, by_line = _totals(new_snapshot)
    obligation = next(x for x in new_snapshot.obligations if x.obligation_id == req.obligation_id
                      and x.source_namespace == req.source_namespace)
    eligibility = next(x for x in new_snapshot.line_eligibilities if x.line_id == req.line_id
                       and x.batch_id == req.batch_id and x.source_namespace == req.source_namespace)
    obligation_remaining = obligation.eligible_amount_minor - by_obligation[req.obligation_id]
    line_remaining = eligibility.allocatable_amount_minor - by_line[req.line_id]
    if obligation_remaining < 0 or line_remaining < 0:
        finding = AllocationFinding("error", "ALLOC-017", req.allocation_id,
                                    "Post-acceptance invariant failed; original snapshot retained.")
        return AllocationResult("rejected", snapshot, proposal, None,
                                proposal.obligation_remaining_before_minor,
                                proposal.line_remaining_before_minor, (finding,))
    return AllocationResult("accepted", new_snapshot, refreshed, entry,
                            obligation_remaining, line_remaining, ())
