"""Fail-closed structural, lineage and amount validation for P-13."""
from __future__ import annotations

import hashlib
import json
from collections import Counter
from dataclasses import asdict, dataclass

from allocation_models import (
    AllocationDecisionReason, AllocationEntry, AllocationFinding, AllocationRequest, AllocationSnapshot,
    EvidenceAssertion, LineEligibility, PaymentObligation, SyntheticEvidenceRecord,
)
from settlement_models import SettlementBatch, SettlementLine
from settlement_validation import validate_settlements


def request_payload_fingerprint(request: AllocationRequest) -> str:
    """Canonical SHA-256 fingerprint shared by new and historical requests."""
    if not _well_formed_request(request):
        raise ValueError("Cannot fingerprint a malformed AllocationRequest")
    payload = json.dumps(asdict(request), sort_keys=True, separators=(",", ":"), ensure_ascii=True)
    return hashlib.sha256(payload.encode("utf-8")).hexdigest()


@dataclass(frozen=True)
class SnapshotValidation:
    findings: tuple[AllocationFinding, ...]

    @property
    def has_errors(self) -> bool:
        return any(f.severity == "error" for f in self.findings)

    @property
    def requires_review(self) -> bool:
        return any(f.severity == "review" for f in self.findings)


def _valid_text(value: object, *, optional: bool = False) -> bool:
    if value is None:
        return optional
    return type(value) is str and bool(value.strip())


def _valid_currency(value: object) -> bool:
    return (type(value) is str and len(value) == 3
            and value.isascii() and value.isalpha())


def _valid_int(value: object, *, optional: bool = False, minimum: int = 0) -> bool:
    return ((optional and value is None) or
            (type(value) is int and value >= minimum))



def _request_text(value: object, *, optional: bool = False) -> bool:
    return ((optional and value is None)
            or (type(value) is str and bool(str.strip(value))))


def _request_currency(value: object) -> bool:
    return (type(value) is str and len(value) == 3 and value.isascii()
            and value.isalpha() and value == value.upper())


def request_runtime_issue(request: object) -> str | None:
    """Classify unsupported runtime types without invoking subclass behavior."""
    if type(request) is not AllocationRequest:
        return "ALLOC-047" if issubclass(type(request), AllocationRequest) else "ALLOC-046"

    # Exact model type is established before reading any request field.
    assertion = request.evidence_assertion
    if type(assertion) is not EvidenceAssertion:
        return "ALLOC-047" if issubclass(type(assertion), EvidenceAssertion) else "ALLOC-046"

    request_text_fields = (
        request.obligation_id, request.source_namespace, request.batch_id,
        request.line_id, request.allocation_id, request.idempotency_key,
        request.currency,
    )
    if request.supersedes_allocation_id is not None:
        request_text_fields += (request.supersedes_allocation_id,)
    assertion_text_fields = (
        assertion.obligation_id, assertion.batch_id, assertion.line_id,
        assertion.source_namespace, assertion.currency,
        assertion.evidence_reference, assertion.assertion_basis,
    )
    if any(type(value) is not str and issubclass(type(value), str)
           for value in request_text_fields + assertion_text_fields):
        return "ALLOC-047"
    reason = request.decision_reason
    if type(reason) is not AllocationDecisionReason and issubclass(type(reason), str) and type(reason) is not str:
        return "ALLOC-047"
    return None


def _well_formed_request(request: object) -> bool:
    """Preflight exact model/runtime contracts before hashing or decision logic."""
    if request_runtime_issue(request) is not None:
        return False
    if not all(_request_text(getattr(request, name)) for name in (
            "obligation_id", "source_namespace", "batch_id", "line_id",
            "allocation_id", "idempotency_key")):
        return False
    if type(request.amount_minor) is not int or request.amount_minor <= 0:
        return False
    if not _request_currency(request.currency):
        return False
    if request.supersedes_allocation_id is not None and not _request_text(
            request.supersedes_allocation_id):
        return False
    reason = request.decision_reason
    if not ((type(reason) is str and reason == "explicit_evidence")
            or (type(reason) is AllocationDecisionReason
                and reason is AllocationDecisionReason.EXPLICIT_EVIDENCE)):
        return False
    assertion = request.evidence_assertion
    if not all(_request_text(getattr(assertion, name)) for name in (
            "obligation_id", "batch_id", "line_id", "source_namespace",
            "evidence_reference")):
        return False
    if not _request_currency(assertion.currency):
        return False
    if type(assertion.obligation_record_version) is not int or assertion.obligation_record_version < 1:
        return False
    return (type(assertion.assertion_basis) is str
            and assertion.assertion_basis == "synthetic_explicit_reference")


def _well_formed_record(item: object, expected: type) -> bool:
    """Validate exact model and field runtime contracts before any dynamic behavior."""
    if type(item) is not expected:
        return False
    if expected is PaymentObligation:
        return (all(_valid_text(getattr(item, n)) for n in
                    ("obligation_id", "source_namespace", "evidence_status"))
                and _valid_currency(item.currency)
                and _valid_int(item.original_amount_minor)
                and _valid_int(item.eligible_amount_minor, optional=True)
                and _valid_text(item.explicit_reference, optional=True)
                and _valid_int(item.record_version, minimum=1))
    if expected is SettlementBatch:
        return (all(_valid_text(getattr(item, n)) for n in
                    ("batch_id", "source_namespace", "source_batch_reference"))
                and _valid_currency(item.currency)
                and type(item.line_ids) is tuple
                and all(_valid_text(x) for x in item.line_ids)
                and all(_valid_int(getattr(item, n), optional=True) for n in
                        ("reported_gross_minor", "reported_fee_minor",
                         "reported_adjustment_minor", "reported_net_minor")))
    if expected is SettlementLine:
        return (all(_valid_text(getattr(item, n)) for n in
                    ("line_id", "batch_id", "source_namespace",
                     "source_line_reference", "line_type"))
                and type(item.line_type) is str
                and item.line_type in SettlementLine.ALLOWED_TYPES
                and _valid_int(item.amount_minor)
                and _valid_currency(item.currency)
                and _valid_text(item.transaction_reference, optional=True))
    if expected is LineEligibility:
        return (all(_valid_text(getattr(item, n)) for n in
                    ("line_id", "batch_id", "source_namespace", "evidence_status"))
                and _valid_currency(item.currency)
                and _valid_int(item.allocatable_amount_minor, optional=True))
    if expected is SyntheticEvidenceRecord:
        return (all(_valid_text(getattr(item, n)) for n in
                    ("evidence_record_id", "source_namespace", "evidence_reference",
                     "evidence_kind", "obligation_id", "batch_id", "line_id"))
                and _valid_int(item.obligation_record_version, minimum=1)
                and _valid_currency(item.currency))
    if expected is AllocationEntry:
        assertion = object.__getattribute__(item, "evidence_assertion")
        assertion_ok = (type(assertion) is EvidenceAssertion
                        and all(_valid_text(getattr(assertion, n)) for n in
                                ("obligation_id", "batch_id", "line_id",
                                 "source_namespace", "evidence_reference"))
                        and _valid_currency(assertion.currency)
                        and _valid_int(assertion.obligation_record_version, minimum=1)
                        and type(assertion.assertion_basis) is str
                        and assertion.assertion_basis == "synthetic_explicit_reference")
        reason = object.__getattribute__(item, "decision_reason")
        reason_ok = ((type(reason) is str and reason == "explicit_evidence")
                     or (type(reason) is AllocationDecisionReason
                         and reason is AllocationDecisionReason.EXPLICIT_EVIDENCE))
        return (all(_valid_text(getattr(item, n)) for n in
                    ("allocation_id", "obligation_id", "batch_id", "line_id",
                     "source_namespace", "idempotency_key", "payload_fingerprint"))
                and _valid_int(item.amount_minor, minimum=1)
                and _valid_currency(item.currency)
                and assertion_ok
                and _valid_int(item.obligation_record_version, minimum=1)
                and _valid_int(item.decision_sequence, minimum=1)
                and _valid_text(item.supersedes_allocation_id, optional=True)
                and reason_ok)
    return False

def validate_snapshot(snapshot: AllocationSnapshot) -> SnapshotValidation:
    findings: list[AllocationFinding] = []

    def add(severity: str, code: str, entity: str, message: str) -> None:
        findings.append(AllocationFinding(severity, code, entity, message))

    if type(snapshot) is not AllocationSnapshot:
        return SnapshotValidation((AllocationFinding(
            "error", "ALLOC-030", "snapshot", "Snapshot must be an AllocationSnapshot."
        ),))

    specs = (
        ("obligation", snapshot.obligations, PaymentObligation, "obligation_id"),
        ("batch", snapshot.batches, SettlementBatch, "batch_id"),
        ("line", snapshot.lines, SettlementLine, "line_id"),
        ("eligibility", snapshot.line_eligibilities, LineEligibility, "line_id"),
        ("allocation", snapshot.allocations, AllocationEntry, "allocation_id"),
        ("evidence_record", snapshot.evidence_records, SyntheticEvidenceRecord, "evidence_record_id"),
    )
    valid_by_label = {}
    for label, items, expected, id_field in specs:
        if type(items) is not tuple:
            add("error", "ALLOC-030", label, f"{label} collection must be an ordered tuple.")
            valid_by_label[label] = []
            continue
        valid = []
        has_invalid_expected_model = False
        for index, item in enumerate(items):
            if not _well_formed_record(item, expected):
                add("error", "ALLOC-045", f"{label}[{index}]",
                    f"{label} object has malformed runtime field values.")
                if issubclass(type(item), expected):
                    has_invalid_expected_model = True
                continue
            valid.append(item)
        if len(valid) != len(items) and not has_invalid_expected_model:
            add("error", "ALLOC-020", label, f"Snapshot contains a non-{label} object.")
        counts = Counter(getattr(x, id_field) for x in valid)
        for identity, count in counts.items():
            if count > 1:
                add("error", "ALLOC-014" if label == "allocation" else "ALLOC-021",
                    identity, f"Duplicate {label} identity in snapshot.")
        valid_by_label[label] = valid

    obligations = {x.obligation_id: x for x in valid_by_label["obligation"]}
    batches = {x.batch_id: x for x in valid_by_label["batch"]}
    lines = {x.line_id: x for x in valid_by_label["line"]}
    eligibilities = {x.line_id: x for x in valid_by_label["eligibility"]}
    allocations = valid_by_label["allocation"]
    evidence_records = valid_by_label["evidence_record"]

    # A source-scoped reference must identify one record, never an arbitrary first match.
    evidence_reference_counts = Counter(
        (item.source_namespace, item.evidence_reference) for item in evidence_records
    )
    for (namespace, reference), count in sorted(evidence_reference_counts.items()):
        if count > 1:
            add("error", "ALLOC-044", reference,
                "Synthetic evidence reference is duplicated within its source namespace.")

    # Historical idempotency keys are globally unique within this snapshot.
    key_counts = Counter(item.idempotency_key for item in allocations)
    for key, count in sorted(key_counts.items()):
        if count > 1:
            add("error", "ALLOC-036", key,
                "Historical allocation idempotency keys must be unique within the snapshot.")

    # Reconstruct each historical request exactly and verify its stored provenance.
    for item in allocations:
        historical_request = AllocationRequest(
            obligation_id=item.obligation_id,
            source_namespace=item.source_namespace,
            batch_id=item.batch_id,
            line_id=item.line_id,
            amount_minor=item.amount_minor,
            currency=item.currency,
            evidence_assertion=item.evidence_assertion,
            allocation_id=item.allocation_id,
            idempotency_key=item.idempotency_key,
            supersedes_allocation_id=item.supersedes_allocation_id,
            decision_reason=item.decision_reason,
        )
        if item.obligation_record_version != item.evidence_assertion.obligation_record_version:
            add("error", "ALLOC-038", item.allocation_id,
                "Historical obligation version differs from its bound evidence assertion.")
        if (item.evidence_assertion.obligation_id != item.obligation_id
                or item.evidence_assertion.batch_id != item.batch_id
                or item.evidence_assertion.line_id != item.line_id
                or item.evidence_assertion.source_namespace != item.source_namespace
                or item.evidence_assertion.currency != item.currency):
            add("error", "ALLOC-039", item.allocation_id,
                "Historical evidence assertion is not bound to the allocation relationship.")
        expected_fingerprint = request_payload_fingerprint(historical_request)
        if item.payload_fingerprint != expected_fingerprint:
            add("error", "ALLOC-037", item.allocation_id,
                "Historical payload fingerprint does not match its stored request-equivalent fields.")

        # Historical assertions must resolve to exactly one typed record in this snapshot.
        matches = [record for record in evidence_records
                   if record.source_namespace == item.evidence_assertion.source_namespace
                   and record.evidence_reference == item.evidence_assertion.evidence_reference]
        if len(matches) != 1:
            add("error", "ALLOC-042", item.allocation_id,
                "Historical evidence reference must resolve to exactly one synthetic evidence record.")
        else:
            record = matches[0]
            expected = (
                item.evidence_assertion.obligation_id,
                item.evidence_assertion.obligation_record_version,
                item.evidence_assertion.batch_id,
                item.evidence_assertion.line_id,
                item.evidence_assertion.currency,
            )
            actual = (
                record.obligation_id, record.obligation_record_version,
                record.batch_id, record.line_id, record.currency,
            )
            if actual != expected or record.source_namespace != item.evidence_assertion.source_namespace:
                add("error", "ALLOC-043", item.allocation_id,
                    "Historical evidence record bindings differ from the stored assertion.")

    # Validate settlement objects only after their types and containers are known.
    if type(snapshot.batches) is tuple and type(snapshot.lines) is tuple:
        settlement_result = validate_settlements(valid_by_label["batch"], valid_by_label["line"])
        for item in settlement_result.findings:
            if item.severity in ("error", "review"):
                add(item.severity, "ALLOC-025", item.entity_id,
                    f"Underlying settlement structure requires attention: {item.code}.")

    for item in valid_by_label["eligibility"]:
        line = lines.get(item.line_id)
        if line is None:
            add("error", "ALLOC-022", item.line_id, "Eligibility references a missing settlement line.")
        elif (line.batch_id != item.batch_id or line.source_namespace != item.source_namespace
              or line.currency != item.currency):
            add("error", "ALLOC-023", item.line_id,
                "Eligibility identity, parent or currency differs from the settlement line.")
        elif item.allocatable_amount_minor is not None and item.allocatable_amount_minor > line.amount_minor:
            add("error", "ALLOC-026", item.line_id,
                "Declared allocatable amount cannot exceed the source line amount.")

    # Decision history is an append-only log: tuple order is commit order and
    # decision_sequence must be strictly increasing and unique.
    sequences = [x.decision_sequence for x in allocations]
    if len(set(sequences)) != len(sequences):
        add("error", "ALLOC-031", "history", "Decision sequence values must be unique.")
    if any(right <= left for left, right in zip(sequences, sequences[1:])):
        add("error", "ALLOC-031", "history",
            "Decision sequence must increase strictly in append order.")

    by_id = {x.allocation_id: x for x in allocations}
    successor_count: Counter[str] = Counter()
    superseded: set[str] = set()
    for entry in allocations:
        obligation = obligations.get(entry.obligation_id)
        line = lines.get(entry.line_id)
        batch = batches.get(entry.batch_id)
        if obligation is None or line is None or batch is None:
            add("error", "ALLOC-024", entry.allocation_id,
                "Existing allocation references a missing obligation, batch or line.")
        elif entry.obligation_record_version > obligation.record_version:
            add("error", "ALLOC-041", entry.allocation_id,
                "Historical obligation version cannot be newer than the current source record.")
        elif (entry.source_namespace != obligation.source_namespace
              or entry.source_namespace != line.source_namespace
              or entry.currency != obligation.currency or entry.currency != line.currency
              or line.batch_id != entry.batch_id):
            add("error", "ALLOC-027", entry.allocation_id,
                "Existing allocation namespace, currency or batch relationship is inconsistent.")

        target_id = entry.supersedes_allocation_id
        if target_id is None:
            continue
        if target_id == entry.allocation_id:
            add("error", "ALLOC-032", entry.allocation_id, "An allocation cannot supersede itself.")
            continue
        target = by_id.get(target_id)
        if target is None:
            add("error", "ALLOC-015", entry.allocation_id, "Supersession target is missing.")
            continue
        successor_count[target_id] += 1
        superseded.add(target_id)
        if successor_count[target_id] > 1:
            add("error", "ALLOC-032", target_id,
                "A historical allocation may have only one direct successor.")
        if entry.decision_sequence <= target.decision_sequence:
            add("error", "ALLOC-031", entry.allocation_id,
                "A superseding entry must have a strictly later decision sequence.")
        identity_fields = ("obligation_id", "line_id", "batch_id", "source_namespace", "currency")
        if any(getattr(entry, field) != getattr(target, field) for field in identity_fields):
            add("error", "ALLOC-032", entry.allocation_id,
                "A correction must preserve obligation, line, batch, namespace and currency identity.")

    # Strictly earlier supersession targets make cycles impossible; walk anyway
    # so malformed histories receive an explicit lineage finding.
    for start in by_id:
        seen: set[str] = set()
        current = start
        while current in by_id and by_id[current].supersedes_allocation_id is not None:
            if current in seen:
                add("error", "ALLOC-032", start, "Supersession lineage contains a cycle.")
                break
            seen.add(current)
            current = by_id[current].supersedes_allocation_id  # type: ignore[assignment]

    active = [x for x in allocations if x.allocation_id not in superseded]
    by_obligation: dict[str, int] = {}
    by_line: dict[str, int] = {}
    for entry in active:
        by_obligation[entry.obligation_id] = by_obligation.get(entry.obligation_id, 0) + entry.amount_minor
        by_line[entry.line_id] = by_line.get(entry.line_id, 0) + entry.amount_minor
    for obligation_id, total in by_obligation.items():
        item = obligations.get(obligation_id)
        if item and item.eligible_amount_minor is not None and total > item.eligible_amount_minor:
            add("error", "ALLOC-033", obligation_id,
                "Active allocation history exceeds the obligation eligibility ceiling.")
    for line_id, total in by_line.items():
        item = eligibilities.get(line_id)
        if item and item.allocatable_amount_minor is not None and total > item.allocatable_amount_minor:
            add("error", "ALLOC-034", line_id,
                "Active allocation history exceeds the settlement-line ceiling.")

    return SnapshotValidation(tuple(sorted(set(findings))))


def active_allocations(snapshot: AllocationSnapshot) -> tuple[AllocationEntry, ...]:
    """Return active entries only for a structurally valid snapshot."""
    validation = validate_snapshot(snapshot)
    if validation.has_errors:
        raise ValueError("Cannot derive active allocations from invalid history")
    superseded = {
        item.supersedes_allocation_id
        for item in snapshot.allocations
        if type(item) is AllocationEntry and item.supersedes_allocation_id
    }
    return tuple(sorted(
        (item for item in snapshot.allocations
         if type(item) is AllocationEntry and item.allocation_id not in superseded),
        key=lambda item: (item.decision_sequence, item.allocation_id),
    ))
