"""Pure, deterministic synthetic allocation proposal and acceptance engine (P-13)."""
from __future__ import annotations

import hashlib
import json
from dataclasses import asdict
from typing import Optional

from allocation_models import (
    AllocationEntry, AllocationFinding, AllocationProposal, AllocationRequest,
    AllocationResult, AllocationSnapshot,
)
from allocation_validation import (active_allocations, validate_snapshot, request_payload_fingerprint,
                                   _well_formed_request, request_runtime_issue)


_INVALID_SNAPSHOT_FINGERPRINT = "INVALID_SNAPSHOT"
_INVALID_REQUEST_FINGERPRINT = "INVALID_REQUEST"


def _canonical(value: object) -> str:
    return json.dumps(value, sort_keys=True, separators=(",", ":"), ensure_ascii=True)


def snapshot_fingerprint(snapshot: AllocationSnapshot) -> str:
    validation = validate_snapshot(snapshot)
    if validation.has_errors:
        raise ValueError("Cannot fingerprint a structurally invalid allocation snapshot")
    payload = {
        "obligations": [asdict(x) for x in sorted(snapshot.obligations, key=lambda x: x.obligation_id)],
        "batches": [asdict(x) for x in sorted(snapshot.batches, key=lambda x: x.batch_id)],
        "lines": [asdict(x) for x in sorted(snapshot.lines, key=lambda x: x.line_id)],
        "eligibilities": [asdict(x) for x in sorted(snapshot.line_eligibilities, key=lambda x: x.line_id)],
        "allocations": [asdict(x) for x in snapshot.allocations],
        "evidence_records": [asdict(x) for x in snapshot.evidence_records],
    }
    return hashlib.sha256(_canonical(payload).encode("utf-8")).hexdigest()


def _payload_fingerprint(request: AllocationRequest) -> str:
    return request_payload_fingerprint(request)


def _totals(snapshot: AllocationSnapshot, exclude_allocation_id: Optional[str] = None) -> tuple[dict[str, int], dict[str, int]]:
    by_obligation: dict[str, int] = {}
    by_line: dict[str, int] = {}
    for entry in active_allocations(snapshot):
        if entry.allocation_id == exclude_allocation_id:
            continue
        by_obligation[entry.obligation_id] = by_obligation.get(entry.obligation_id, 0) + entry.amount_minor
        by_line[entry.line_id] = by_line.get(entry.line_id, 0) + entry.amount_minor
    return by_obligation, by_line


def _invalid_proposal(snapshot: object, request: AllocationRequest,
                      findings: tuple[AllocationFinding, ...]) -> AllocationProposal:
    return AllocationProposal(request, _INVALID_SNAPSHOT_FINGERPRINT,
                              _payload_fingerprint(request), None, None, findings)


def _invalid_request_proposal(request: AllocationRequest, code: str = "ALLOC-046") -> AllocationProposal:
    message = ("Allocation request contains an unsupported runtime type."
               if code == "ALLOC-047" else
               "Allocation request or nested evidence assertion has malformed runtime fields.")
    finding = AllocationFinding("error", code, "request", message)
    return AllocationProposal(request, _INVALID_REQUEST_FINGERPRINT,
                              _INVALID_REQUEST_FINGERPRINT, None, None, (finding,))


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
        assertion = request.evidence_assertion
        if (assertion.obligation_id != obligation.obligation_id
                or assertion.batch_id != line.batch_id
                or assertion.line_id != line.line_id
                or assertion.source_namespace != obligation.source_namespace
                or assertion.currency != obligation.currency
                or assertion.obligation_record_version != obligation.record_version):
            add("error", "ALLOC-040", request.line_id,
                "Synthetic evidence assertion does not bind the exact current obligation/line snapshot.")
        matches = [record for record in snapshot.evidence_records
                   if record.source_namespace == assertion.source_namespace
                   and record.evidence_reference == assertion.evidence_reference]
        if len(matches) != 1:
            add("error", "ALLOC-042", request.line_id,
                "Evidence reference must resolve to exactly one record in the synthetic snapshot.")
        else:
            record = matches[0]
            expected = (obligation.obligation_id, obligation.record_version,
                        line.batch_id, line.line_id, obligation.currency)
            actual = (record.obligation_id, record.obligation_record_version,
                      record.batch_id, record.line_id, record.currency)
            if (record.source_namespace != obligation.source_namespace or actual != expected):
                add("error", "ALLOC-043", request.line_id,
                    "Resolved synthetic evidence record does not match the exact obligation/batch/line/currency/version binding.")
    return result


def propose_allocation(snapshot: AllocationSnapshot, request: AllocationRequest) -> AllocationProposal:
    request_type = type(request)
    if request_type is not AllocationRequest:
        if issubclass(request_type, AllocationRequest):
            return _invalid_request_proposal(request, "ALLOC-047")
        raise TypeError("request must be an AllocationRequest")
    runtime_issue = request_runtime_issue(request)
    if runtime_issue is not None:
        return _invalid_request_proposal(request, runtime_issue)
    if not _well_formed_request(request):
        return _invalid_request_proposal(request, "ALLOC-046")
    validation = validate_snapshot(snapshot)
    if validation.has_errors:
        return _invalid_proposal(snapshot, request, validation.findings)
    findings = _base_findings(snapshot, request)
    obligations = [x for x in snapshot.obligations if x.obligation_id == request.obligation_id
                   and x.source_namespace == request.source_namespace]
    eligibilities = [x for x in snapshot.line_eligibilities if x.line_id == request.line_id
                     and x.batch_id == request.batch_id and x.source_namespace == request.source_namespace]
    if request.supersedes_allocation_id:
        active = {x.allocation_id: x for x in active_allocations(snapshot)}
        target = active.get(request.supersedes_allocation_id)
        if target is None:
            findings.append(AllocationFinding("error", "ALLOC-015", request.supersedes_allocation_id,
                                              "Correction target is missing or no longer active."))
        elif (target.obligation_id != request.obligation_id or target.line_id != request.line_id
              or target.batch_id != request.batch_id or target.source_namespace != request.source_namespace
              or target.currency != request.currency):
            findings.append(AllocationFinding("error", "ALLOC-032", request.supersedes_allocation_id,
                                              "Correction must preserve the original allocation identity and currency."))

    # Calculate from the original validated history. Exclude only the active
    # correction target from the active totals; never delete it from history,
    # which could resurrect a superseded ancestor.
    excluded_target_id = request.supersedes_allocation_id
    by_obligation, by_line = _totals(snapshot, exclude_allocation_id=excluded_target_id)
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
    if obligation_remaining is not None and request.amount_minor > obligation_remaining:
        findings.append(AllocationFinding("error", "ALLOC-008", request.obligation_id,
                                          "Requested amount exceeds remaining eligible obligation amount."))
    if line_remaining is not None and request.amount_minor > line_remaining:
        findings.append(AllocationFinding("error", "ALLOC-009", request.line_id,
                                          "Requested amount exceeds remaining allocatable line amount."))
    if any(x.allocation_id == request.allocation_id for x in snapshot.allocations):
        findings.append(AllocationFinding("error", "ALLOC-014", request.allocation_id,
                                          "Allocation ID already exists."))
    for prior in snapshot.allocations:
        if prior.idempotency_key == request.idempotency_key:
            same = prior.payload_fingerprint == _payload_fingerprint(request)
            code = "ALLOC-011" if same else "ALLOC-012"
            severity = "review" if same else "error"
            findings.append(AllocationFinding(severity, code, request.idempotency_key,
                                              "Duplicate request replay." if same
                                              else "Idempotency key was reused with a different payload."))
    return AllocationProposal(
        request=request, snapshot_fingerprint=snapshot_fingerprint(snapshot),
        payload_fingerprint=_payload_fingerprint(request),
        obligation_remaining_before_minor=obligation_remaining,
        line_remaining_before_minor=line_remaining,
        findings=tuple(sorted(set(findings))),
    )




def _proposal_metadata_is_well_formed(proposal: AllocationProposal) -> bool:
    """Validate exact proposal metadata types before any value-sensitive operation."""
    for field in ("snapshot_fingerprint", "payload_fingerprint"):
        if type(object.__getattribute__(proposal, field)) is not str:
            return False
    for field in ("obligation_remaining_before_minor", "line_remaining_before_minor"):
        value = object.__getattribute__(proposal, field)
        if value is not None and (type(value) is not int or value < 0):
            return False
    findings = object.__getattribute__(proposal, "findings")
    if type(findings) is not tuple:
        return False
    for finding in findings:
        if type(finding) is not AllocationFinding:
            return False
        for field in ("severity", "code", "entity_id", "message"):
            if type(object.__getattribute__(finding, field)) is not str:
                return False
    return True


def accept_allocation(snapshot: AllocationSnapshot, proposal: AllocationProposal) -> AllocationResult:
    # Establish the exact outer container type before reading any proposal
    # attribute. A subclass may override __getattribute__ or expose a hostile
    # request descriptor, so isinstance() followed by proposal.request is unsafe.
    if type(proposal) is not AllocationProposal:
        finding = AllocationFinding("error", "ALLOC-035", "proposal",
                                    "A valid AllocationProposal with a valid request is required.")
        return AllocationResult("rejected", snapshot if type(snapshot) is AllocationSnapshot else AllocationSnapshot(),
                                None, None, None, None, (finding,))
    if not _proposal_metadata_is_well_formed(proposal):
        finding = AllocationFinding("error", "ALLOC-035", "proposal",
                                    "AllocationProposal metadata contains unsupported runtime fields.")
        return AllocationResult("rejected", snapshot, None, None, None, None, (finding,))

    request_value = object.__getattribute__(proposal, "request")
    request_type = type(request_value)
    if request_type is not AllocationRequest:
        if issubclass(request_type, AllocationRequest):
            # Preserve P-28's unsupported request-subclass classification
            # without invoking the untrusted object's __class__ attribute.
            runtime_issue = "ALLOC-047"
        else:
            finding = AllocationFinding("error", "ALLOC-035", "proposal",
                                        "A valid AllocationProposal with a valid request is required.")
            return AllocationResult("rejected", snapshot, None, None, None, None, (finding,))
    else:
        runtime_issue = request_runtime_issue(request_value)

    if runtime_issue is not None or not _well_formed_request(request_value):
        code = runtime_issue or "ALLOC-046"
        message = ("Allocation request contains an unsupported runtime type."
                   if code == "ALLOC-047" else
                   "Allocation request or nested evidence assertion has malformed runtime fields.")
        finding = AllocationFinding("error", code, "request", message)
        return AllocationResult("rejected", snapshot, proposal, None, None, None, (finding,))

    validation = validate_snapshot(snapshot)
    if validation.has_errors:
        return AllocationResult("rejected", snapshot, proposal, None, None, None, validation.findings)
    current_fingerprint = snapshot_fingerprint(snapshot)
    if proposal.snapshot_fingerprint != current_fingerprint:
        finding = AllocationFinding("review", "ALLOC-013", proposal.request.allocation_id,
                                    "Proposal snapshot is stale; create a new proposal.")
        return AllocationResult("review_required", snapshot, proposal, None,
                                proposal.obligation_remaining_before_minor,
                                proposal.line_remaining_before_minor, (finding,))

    refreshed = propose_allocation(snapshot, proposal.request)
    # Treat every proposal field as untrusted. Persist only refreshed metadata.
    if (proposal.request != refreshed.request
            or proposal.payload_fingerprint != refreshed.payload_fingerprint
            or proposal.snapshot_fingerprint != refreshed.snapshot_fingerprint
            or proposal.findings != refreshed.findings
            or proposal.obligation_remaining_before_minor != refreshed.obligation_remaining_before_minor
            or proposal.line_remaining_before_minor != refreshed.line_remaining_before_minor):
        finding = AllocationFinding("error", "ALLOC-035", proposal.request.allocation_id,
                                    "Supplied proposal metadata differs from the internally recomputed proposal.")
        return AllocationResult("rejected", snapshot, refreshed, None,
                                refreshed.obligation_remaining_before_minor,
                                refreshed.line_remaining_before_minor, (finding,))

    replay = next((x for x in snapshot.allocations
                   if x.idempotency_key == proposal.request.idempotency_key
                   and x.payload_fingerprint == refreshed.payload_fingerprint), None)
    if replay is not None:
        return AllocationResult("idempotent_replay", snapshot, refreshed, replay,
                                refreshed.obligation_remaining_before_minor,
                                refreshed.line_remaining_before_minor, ())

    findings = refreshed.findings
    if findings:
        outcome = "rejected" if any(x.severity == "error" for x in findings) else "review_required"
        return AllocationResult(outcome, snapshot, refreshed, None,
                                refreshed.obligation_remaining_before_minor,
                                refreshed.line_remaining_before_minor, findings)

    req = refreshed.request
    sequence = max((x.decision_sequence for x in snapshot.allocations), default=0) + 1
    entry = AllocationEntry(
        allocation_id=req.allocation_id, obligation_id=req.obligation_id,
        batch_id=req.batch_id, line_id=req.line_id, source_namespace=req.source_namespace,
        amount_minor=req.amount_minor, currency=req.currency,
        evidence_assertion=req.evidence_assertion,
        obligation_record_version=next(x.record_version for x in snapshot.obligations
                                        if x.obligation_id == req.obligation_id
                                        and x.source_namespace == req.source_namespace),
        decision_sequence=sequence,
        idempotency_key=req.idempotency_key, payload_fingerprint=refreshed.payload_fingerprint,
        supersedes_allocation_id=req.supersedes_allocation_id, decision_reason=req.decision_reason,
    )
    new_snapshot = AllocationSnapshot(
        obligations=snapshot.obligations, batches=snapshot.batches, lines=snapshot.lines,
        line_eligibilities=snapshot.line_eligibilities, allocations=snapshot.allocations + (entry,),
        evidence_records=snapshot.evidence_records,
    )
    post_validation = validate_snapshot(new_snapshot)
    if post_validation.has_errors or post_validation.requires_review:
        finding = AllocationFinding("error", "ALLOC-017", req.allocation_id,
                                    "Post-acceptance invariant failed; original snapshot retained.")
        return AllocationResult("rejected", snapshot, refreshed, None,
                                refreshed.obligation_remaining_before_minor,
                                refreshed.line_remaining_before_minor, (finding,))
    by_obligation, by_line = _totals(new_snapshot)
    obligation = next(x for x in new_snapshot.obligations if x.obligation_id == req.obligation_id
                      and x.source_namespace == req.source_namespace)
    eligibility = next(x for x in new_snapshot.line_eligibilities if x.line_id == req.line_id
                       and x.batch_id == req.batch_id and x.source_namespace == req.source_namespace)
    obligation_remaining = obligation.eligible_amount_minor - by_obligation[req.obligation_id]
    line_remaining = eligibility.allocatable_amount_minor - by_line[req.line_id]
    return AllocationResult("accepted", new_snapshot, refreshed, entry,
                            obligation_remaining, line_remaining, ())
