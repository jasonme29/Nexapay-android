"""Pure deterministic validation for synthetic settlement batches (P-08)."""
from __future__ import annotations

from dataclasses import dataclass
from typing import Iterable

from settlement_models import (
    DeclaredBatchEquation,
    SettlementBatch,
    SettlementLine,
)


@dataclass(frozen=True, order=True)
class ValidationFinding:
    severity: str
    code: str
    entity_id: str
    message: str


@dataclass(frozen=True)
class SettlementValidationResult:
    batches: tuple[SettlementBatch, ...]
    lines: tuple[SettlementLine, ...]
    findings: tuple[ValidationFinding, ...]

    @property
    def is_valid(self) -> bool:
        return not any(item.severity == "error" for item in self.findings)


def validate_settlements(
    batches: Iterable[SettlementBatch],
    lines: Iterable[SettlementLine],
    declared_equations: Iterable[DeclaredBatchEquation] = (),
) -> SettlementValidationResult:
    """Validate structure only; never links lines to payments or allocates amounts."""
    batch_items = tuple(batches)
    line_items = tuple(lines)
    equations = tuple(declared_equations)
    findings: list[ValidationFinding] = []

    def add(severity: str, code: str, entity_id: str, message: str) -> None:
        findings.append(ValidationFinding(severity, code, entity_id, message))

    batch_id_counts: dict[str, int] = {}
    for batch in batch_items:
        batch_id_counts[batch.batch_id] = batch_id_counts.get(batch.batch_id, 0) + 1
    line_id_counts: dict[str, int] = {}
    for line in line_items:
        line_id_counts[line.line_id] = line_id_counts.get(line.line_id, 0) + 1

    for batch_id, count in batch_id_counts.items():
        if count > 1:
            add("error", "duplicate_internal_batch_id", batch_id,
                "Multiple batch observations share an internal batch ID; none were discarded.")
    for line_id, count in line_id_counts.items():
        if count > 1:
            add("error", "duplicate_internal_line_id", line_id,
                "Multiple line observations share an internal line ID; none were discarded.")

    batch_lookup = {item.batch_id: item for item in batch_items}
    line_lookup = {item.line_id: item for item in line_items}

    # Repeated source batch identity is scoped to its explicit source namespace.
    source_batches: dict[tuple[str, str], list[SettlementBatch]] = {}
    for batch in batch_items:
        source_batches.setdefault(
            (batch.source_namespace, batch.source_batch_reference), []
        ).append(batch)
    for identity, observations in source_batches.items():
        if len(observations) > 1:
            for item in observations:
                add("review", "duplicate_source_batch_identity", item.batch_id,
                    f"Source batch identity {identity!r} is repeated in its namespace; observations preserved.")

    # Repeated source line identity is scoped to namespace and parent batch.
    source_lines: dict[tuple[str, str, str], list[SettlementLine]] = {}
    cross_batch_lines: dict[tuple[str, str], set[str]] = {}
    for line in line_items:
        source_lines.setdefault(
            (line.source_namespace, line.batch_id, line.source_line_reference), []
        ).append(line)
        cross_batch_lines.setdefault(
            (line.source_namespace, line.source_line_reference), set()
        ).add(line.batch_id)
    for identity, observations in source_lines.items():
        if len(observations) > 1:
            for item in observations:
                add("review", "duplicate_source_line_identity", item.line_id,
                    f"Source line identity {identity!r} is repeated in its declared scope; observations preserved.")
    for (namespace, reference), parent_ids in cross_batch_lines.items():
        if len(parent_ids) > 1:
            for line in line_items:
                if line.source_namespace == namespace and line.source_line_reference == reference:
                    add("review", "source_line_reference_reused_across_batches", line.line_id,
                        "The source line reference appears in multiple batches; it was not merged.")

    for line in line_items:
        parent = batch_lookup.get(line.batch_id)
        if parent is None:
            add("error", "line_parent_batch_missing", line.line_id,
                f"Line references missing batch {line.batch_id!r}.")
            continue
        if line.source_namespace != parent.source_namespace:
            add("error", "line_namespace_mismatch", line.line_id,
                "Line and parent batch source namespaces differ.")
        if line.currency != parent.currency:
            add("review", "line_currency_mismatch", line.line_id,
                "Line currency differs from batch currency; no arithmetic was performed.")
        if line.line_id not in parent.line_ids:
            add("review", "line_not_listed_by_parent", line.line_id,
                "Line parent exists but the batch does not list this line ID.")

    for batch in batch_items:
        if len(batch.line_ids) != len(set(batch.line_ids)):
            add("review", "duplicate_listed_line_id", batch.batch_id,
                "The batch repeats a line ID in its declared line list; no observation was discarded.")
        for listed_id in batch.line_ids:
            line = line_lookup.get(listed_id)
            if line is None:
                add("error", "listed_line_missing", batch.batch_id,
                    f"Batch lists line {listed_id!r}, but no such line observation exists.")
            elif line.batch_id != batch.batch_id:
                add("error", "listed_line_parent_mismatch", batch.batch_id,
                    f"Listed line {listed_id!r} names a different parent batch.")

    equation_by_batch: dict[str, list[DeclaredBatchEquation]] = {}
    for equation in equations:
        equation_by_batch.setdefault(equation.batch_id, []).append(equation)
    for batch_id, declarations in equation_by_batch.items():
        if len(declarations) > 1:
            add("error", "duplicate_declared_equation", batch_id,
                "More than one fixture equation was declared for this batch.")
            continue
        batch = batch_lookup.get(batch_id)
        if batch is None:
            add("error", "equation_batch_missing", batch_id,
                "Declared fixture equation references a missing batch.")
            continue
        values = (
            batch.reported_gross_minor,
            batch.reported_fee_minor,
            batch.reported_adjustment_minor,
            batch.reported_net_minor,
        )
        if any(value is None for value in values):
            add("review", "equation_components_incomplete", batch_id,
                "Declared equation not evaluated because one or more reported components are missing.")
            continue
        equation = declarations[0]
        total = (
            equation.gross_sign * batch.reported_gross_minor
            + equation.fee_sign * batch.reported_fee_minor
            + equation.adjustment_sign * batch.reported_adjustment_minor
            + equation.net_sign * batch.reported_net_minor
        )
        if total == 0:
            add("info", "declared_equation_balanced", batch_id,
                "The explicitly declared synthetic fixture equation balances.")
        else:
            add("review", "declared_equation_variance", batch_id,
                f"The explicitly declared synthetic fixture equation has variance {total} minor units.")
    for batch in batch_items:
        if batch.batch_id not in equation_by_batch and any(
            value is not None for value in (
                batch.reported_gross_minor,
                batch.reported_fee_minor,
                batch.reported_adjustment_minor,
                batch.reported_net_minor,
            )
        ):
            add("info", "reported_totals_not_evaluated", batch.batch_id,
                "Reported totals are preserved; no fixture equation was declared, so arithmetic was not evaluated.")

    return SettlementValidationResult(
        batches=tuple(sorted(batch_items, key=lambda item: (
            item.source_namespace, item.source_batch_reference, item.batch_id
        ))),
        lines=tuple(sorted(line_items, key=lambda item: (
            item.source_namespace, item.batch_id, item.source_line_reference, item.line_id
        ))),
        findings=tuple(sorted(findings)),
    )
