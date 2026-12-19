"""Pure deterministic validation for synthetic settlement batches (P-08)."""
from __future__ import annotations

from dataclasses import dataclass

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
    def has_errors(self) -> bool:
        return any(item.severity == "error" for item in self.findings)

    @property
    def requires_review(self) -> bool:
        return any(item.severity == "review" for item in self.findings)

    @property
    def is_valid(self) -> bool:
        """True means no structural errors; review findings remain separately visible."""
        return not self.has_errors


def _valid_text(value: object, *, optional: bool = False) -> bool:
    if value is None:
        return optional
    return type(value) is str and bool(value.strip())


def _valid_currency(value: object) -> bool:
    return (type(value) is str and len(value) == 3
            and value.isascii() and value.isalpha())


def _valid_nonnegative_int(value: object, *, optional: bool = False) -> bool:
    return ((optional and value is None)
            or (type(value) is int and value >= 0))


def _well_formed_element(item: object, expected: type) -> bool:
    """Preflight exact settlement model and field types before downstream operations."""
    if type(item) is not expected:
        return False
    if expected is SettlementBatch:
        return (
            all(_valid_text(getattr(item, name)) for name in
                ("batch_id", "source_namespace", "source_batch_reference"))
            and _valid_currency(item.currency)
            and type(item.line_ids) is tuple
            and all(_valid_text(line_id) for line_id in item.line_ids)
            and all(_valid_nonnegative_int(getattr(item, name), optional=True) for name in
                    ("reported_gross_minor", "reported_fee_minor",
                     "reported_adjustment_minor", "reported_net_minor"))
        )
    if expected is SettlementLine:
        return (
            all(_valid_text(getattr(item, name)) for name in
                ("line_id", "batch_id", "source_namespace", "source_line_reference"))
            and type(item.line_type) is str
            and item.line_type in SettlementLine.ALLOWED_TYPES
            and _valid_nonnegative_int(item.amount_minor)
            and _valid_currency(item.currency)
            and _valid_text(item.transaction_reference, optional=True)
        )
    if expected is DeclaredBatchEquation:
        return (
            _valid_text(item.batch_id)
            and all(type(getattr(item, name)) is int and getattr(item, name) in (-1, 1)
                    for name in ("gross_sign", "fee_sign", "adjustment_sign", "net_sign"))
        )
    return False


def validate_settlements(
    batches: tuple[SettlementBatch, ...] | list[SettlementBatch],
    lines: tuple[SettlementLine, ...] | list[SettlementLine],
    declared_equations: tuple[DeclaredBatchEquation, ...] | list[DeclaredBatchEquation] = (),
) -> SettlementValidationResult:
    """Validate structure only; malformed collections fail with controlled findings.

    Valid elements in a mixed collection are preserved for diagnostics, while each
    invalid element is reported and prevents a clean validation result.
    """
    findings: list[ValidationFinding] = []

    def collect(value: object, expected: type, label: str) -> tuple:
        if type(value) not in (tuple, list):
            findings.append(ValidationFinding(
                "error", "invalid_input_collection", label,
                f"{label} must be an exact built-in tuple or list of {expected.__name__} values."
            ))
            return ()
        if len(value) > 10_000:
            findings.append(ValidationFinding(
                "error", "input_collection_too_large", label,
                f"{label} exceeds the maximum of 10000 elements."
            ))
            return ()
        raw = value
        valid = []
        for index, item in enumerate(raw):
            if _well_formed_element(item, expected):
                valid.append(item)
            else:
                findings.append(ValidationFinding(
                    "error", "invalid_input_element", f"{label}[{index}]",
                    f"{label} contains an item that is not a well-formed exact {expected.__name__}."
                ))
        return tuple(valid)

    batch_items = collect(batches, SettlementBatch, "batches")
    line_items = collect(lines, SettlementLine, "lines")
    equations = collect(declared_equations, DeclaredBatchEquation, "declared_equations")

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

    batch_lookup: dict[str, list[SettlementBatch]] = {}
    for item in batch_items:
        batch_lookup.setdefault(item.batch_id, []).append(item)
    line_lookup: dict[str, list[SettlementLine]] = {}
    for item in line_items:
        line_lookup.setdefault(item.line_id, []).append(item)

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
        parents = batch_lookup.get(line.batch_id, [])
        if not parents:
            add("error", "line_parent_batch_missing", line.line_id,
                f"Line references missing batch {line.batch_id!r}.")
            continue
        if any(line.source_namespace != parent.source_namespace for parent in parents):
            add("error", "line_namespace_mismatch", line.line_id,
                "Line and parent batch source namespaces differ.")
        if any(line.currency != parent.currency for parent in parents):
            add("review", "line_currency_mismatch", line.line_id,
                "Line currency differs from batch currency; no arithmetic was performed.")
        if not any(line.line_id in parent.line_ids for parent in parents):
            add("review", "line_not_listed_by_parent", line.line_id,
                "Line parent exists but the batch does not list this line ID.")

    for batch in batch_items:
        if len(batch.line_ids) != len(set(batch.line_ids)):
            add("review", "duplicate_listed_line_id", batch.batch_id,
                "The batch repeats a line ID in its declared line list; no observation was discarded.")
        for listed_id in batch.line_ids:
            children = line_lookup.get(listed_id, [])
            if not children:
                add("error", "listed_line_missing", batch.batch_id,
                    f"Batch lists line {listed_id!r}, but no such line observation exists.")
            elif any(child.batch_id != batch.batch_id for child in children):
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
        matching_batches = batch_lookup.get(batch_id, [])
        if not matching_batches:
            add("error", "equation_batch_missing", batch_id,
                "Declared fixture equation references a missing batch.")
            continue
        if len(matching_batches) > 1:
            add("review", "equation_batch_ambiguous", batch_id,
                "Declared equation not evaluated because the internal batch ID is duplicated.")
            continue
        batch = matching_batches[0]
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
            item.source_namespace, item.source_batch_reference, item.batch_id,
            item.currency, item.line_ids,
            item.reported_gross_minor if item.reported_gross_minor is not None else -1,
            item.reported_fee_minor if item.reported_fee_minor is not None else -1,
            item.reported_adjustment_minor if item.reported_adjustment_minor is not None else -1,
            item.reported_net_minor if item.reported_net_minor is not None else -1,
        ))),
        lines=tuple(sorted(line_items, key=lambda item: (
            item.source_namespace, item.batch_id, item.source_line_reference,
            item.line_id, item.line_type, item.amount_minor, item.currency,
            item.transaction_reference or "",
        ))),
        findings=tuple(sorted(findings)),
    )
