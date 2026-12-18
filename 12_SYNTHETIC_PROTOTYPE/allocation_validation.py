"""Deterministic structural and eligibility validation for P-11."""
from __future__ import annotations

from collections import Counter
from dataclasses import dataclass

from allocation_models import (
    AllocationEntry, AllocationFinding, AllocationRequest, AllocationSnapshot,
    LineEligibility, PaymentObligation,
)
from settlement_models import SettlementBatch, SettlementLine\nfrom settlement_validation import validate_settlements


@dataclass(frozen=True)
class SnapshotValidation:
    findings: tuple[AllocationFinding, ...]

    @property
    def has_errors(self) -> bool:
        return any(f.severity == "error" for f in self.findings)

    @property
    def requires_review(self) -> bool:
        return any(f.severity == "review" for f in self.findings)


def validate_snapshot(snapshot: AllocationSnapshot) -> SnapshotValidation:
    findings: list[AllocationFinding] = []

    def add(severity: str, code: str, entity: str, message: str) -> None:
        findings.append(AllocationFinding(severity, code, entity, message))

    collections = (
        ("obligation", snapshot.obligations, PaymentObligation, "obligation_id"),
        ("batch", snapshot.batches, SettlementBatch, "batch_id"),
        ("line", snapshot.lines, SettlementLine, "line_id"),
        ("eligibility", snapshot.line_eligibilities, LineEligibility, "line_id"),
        ("allocation", snapshot.allocations, AllocationEntry, "allocation_id"),
    )
    for label, items, expected, id_field in collections:
        for item in items:
            if not isinstance(item, expected):
                add("error", "ALLOC-020", label, f"Snapshot contains a non-{label} object.")
        valid = [x for x in items if isinstance(x, expected)]
        counts = Counter(getattr(x, id_field) for x in valid)
        for identity, count in counts.items():
            if count > 1:
                add("error", "ALLOC-014" if label == "allocation" else "ALLOC-021",
                    identity, f"Duplicate {label} identity in snapshot.")

    obligations = {x.obligation_id: x for x in snapshot.obligations if isinstance(x, PaymentObligation)}
    batches = {x.batch_id: x for x in snapshot.batches if isinstance(x, SettlementBatch)}
    lines = {x.line_id: x for x in snapshot.lines if isinstance(x, SettlementLine)}
    eligibilities = {x.line_id: x for x in snapshot.line_eligibilities if isinstance(x, LineEligibility)}

    for item in snapshot.line_eligibilities:
        if not isinstance(item, LineEligibility):
            continue
        line = lines.get(item.line_id)
        if line is None:
            add("error", "ALLOC-022", item.line_id, "Eligibility references a missing settlement line.")
        elif (line.batch_id != item.batch_id or line.source_namespace != item.source_namespace
              or line.currency != item.currency):
            add("error", "ALLOC-023", item.line_id, "Eligibility identity, parent or currency differs from the settlement line.")
    superseded: set[str] = set()
    allocation_ids = {x.allocation_id for x in snapshot.allocations if isinstance(x, AllocationEntry)}
    for entry in snapshot.allocations:
        if not isinstance(entry, AllocationEntry):
            continue
        if entry.obligation_id not in obligations or entry.line_id not in lines:
            add("error", "ALLOC-024", entry.allocation_id, "Existing allocation references a missing obligation or line.")
        if entry.supersedes_allocation_id:
            if entry.supersedes_allocation_id not in allocation_ids:
                add("review", "ALLOC-015", entry.allocation_id, "Supersession target is missing.")
            if entry.supersedes_allocation_id in superseded:
                add("review", "ALLOC-015", entry.allocation_id, "Supersession target is superseded more than once.")
            superseded.add(entry.supersedes_allocation_id)
    return SnapshotValidation(tuple(sorted(findings)))


def active_allocations(snapshot: AllocationSnapshot) -> tuple[AllocationEntry, ...]:
    superseded = {
        item.supersedes_allocation_id
        for item in snapshot.allocations
        if isinstance(item, AllocationEntry) and item.supersedes_allocation_id
    }
    return tuple(sorted(
        (item for item in snapshot.allocations
         if isinstance(item, AllocationEntry) and item.allocation_id not in superseded),
        key=lambda item: (item.decision_sequence, item.allocation_id),
    ))
