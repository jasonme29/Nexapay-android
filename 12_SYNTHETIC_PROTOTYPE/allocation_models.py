"""Immutable, in-memory synthetic allocation value objects (P-11)."""
from __future__ import annotations

from dataclasses import dataclass
from enum import Enum
from typing import Optional

from settlement_models import _currency, _required_text


def _nonnegative_int(value: object, field: str) -> int:
    if isinstance(value, bool) or not isinstance(value, int):
        raise TypeError(f"{field} must be an integer minor-unit value")
    if value < 0:
        raise ValueError(f"{field} cannot be negative")
    return value


def _positive_int(value: object, field: str) -> int:
    result = _nonnegative_int(value, field)
    if result == 0:
        raise ValueError(f"{field} must be greater than zero")
    return result


class AllocationDecisionReason(str, Enum):
    EXPLICIT_EVIDENCE = "explicit_evidence"


@dataclass(frozen=True)
class EvidenceAssertion:
    """Caller-supplied synthetic claim bound to one exact obligation/line pair.

    Binding checks do not establish external authenticity, truth or authority.
    SettlementLine currently has no source record-version field; none is invented.
    """
    obligation_id: str
    batch_id: str
    line_id: str
    source_namespace: str
    currency: str
    obligation_record_version: int
    evidence_reference: str
    assertion_basis: str = "synthetic_explicit_reference"

    def __post_init__(self) -> None:
        for name in ("obligation_id", "batch_id", "line_id", "source_namespace",
                     "evidence_reference"):
            _required_text(getattr(self, name), name)
        object.__setattr__(self, "currency", _currency(self.currency))
        if (isinstance(self.obligation_record_version, bool)
                or not isinstance(self.obligation_record_version, int)
                or self.obligation_record_version < 1):
            raise ValueError("obligation_record_version must be a positive integer")
        if self.assertion_basis != "synthetic_explicit_reference":
            raise ValueError("unsupported synthetic evidence assertion basis")


@dataclass(frozen=True)
class SyntheticEvidenceRecord:
    """Invented immutable fixture; resolution proves reference consistency only."""
    evidence_record_id: str
    source_namespace: str
    evidence_reference: str
    evidence_kind: str
    obligation_id: str
    obligation_record_version: int
    batch_id: str
    line_id: str
    currency: str

    def __post_init__(self) -> None:
        for name in ("evidence_record_id", "source_namespace", "evidence_reference",
                     "evidence_kind", "obligation_id", "batch_id", "line_id"):
            _required_text(getattr(self, name), name)
        if (isinstance(self.obligation_record_version, bool)
                or not isinstance(self.obligation_record_version, int)
                or self.obligation_record_version < 1):
            raise ValueError("obligation_record_version must be a positive integer")
        object.__setattr__(self, "currency", _currency(self.currency))


@dataclass(frozen=True)
class PaymentObligation:
    obligation_id: str
    source_namespace: str
    currency: str
    original_amount_minor: int
    eligible_amount_minor: Optional[int]
    evidence_status: str
    explicit_reference: Optional[str] = None
    record_version: int = 1

    def __post_init__(self) -> None:
        for name in ("obligation_id", "source_namespace", "evidence_status"):
            _required_text(getattr(self, name), name)
        object.__setattr__(self, "currency", _currency(self.currency))
        _nonnegative_int(self.original_amount_minor, "original_amount_minor")
        if self.eligible_amount_minor is not None:
            _nonnegative_int(self.eligible_amount_minor, "eligible_amount_minor")
            if self.eligible_amount_minor > self.original_amount_minor:
                raise ValueError("eligible_amount_minor cannot exceed original_amount_minor")
        if self.explicit_reference is not None:
            _required_text(self.explicit_reference, "explicit_reference")
        if isinstance(self.record_version, bool) or not isinstance(self.record_version, int) or self.record_version < 1:
            raise ValueError("record_version must be a positive integer")


@dataclass(frozen=True)
class LineEligibility:
    line_id: str
    batch_id: str
    source_namespace: str
    currency: str
    allocatable_amount_minor: Optional[int]
    evidence_status: str

    def __post_init__(self) -> None:
        for name in ("line_id", "batch_id", "source_namespace", "evidence_status"):
            _required_text(getattr(self, name), name)
        object.__setattr__(self, "currency", _currency(self.currency))
        if self.allocatable_amount_minor is not None:
            _nonnegative_int(self.allocatable_amount_minor, "allocatable_amount_minor")


@dataclass(frozen=True)
class AllocationEntry:
    allocation_id: str
    obligation_id: str
    batch_id: str
    line_id: str
    source_namespace: str
    amount_minor: int
    currency: str
    evidence_assertion: EvidenceAssertion
    obligation_record_version: int
    decision_sequence: int
    idempotency_key: str
    payload_fingerprint: str
    supersedes_allocation_id: Optional[str] = None
    decision_reason: str = AllocationDecisionReason.EXPLICIT_EVIDENCE.value

    def __post_init__(self) -> None:
        for name in ("allocation_id", "obligation_id", "batch_id", "line_id",
                     "source_namespace", "idempotency_key",
                     "payload_fingerprint"):
            _required_text(getattr(self, name), name)
        _positive_int(self.amount_minor, "amount_minor")
        if not isinstance(self.evidence_assertion, EvidenceAssertion):
            raise TypeError("evidence_assertion must be an EvidenceAssertion")
        if isinstance(self.obligation_record_version, bool) or not isinstance(self.obligation_record_version, int) or self.obligation_record_version < 1:
            raise ValueError("obligation_record_version must be a positive integer")
        if self.decision_reason not in {item.value for item in AllocationDecisionReason}:
            raise ValueError("decision_reason must be an allowed AllocationDecisionReason code")
        object.__setattr__(self, "currency", _currency(self.currency))
        if isinstance(self.decision_sequence, bool) or not isinstance(self.decision_sequence, int) or self.decision_sequence < 1:
            raise ValueError("decision_sequence must be a positive integer")
        if self.supersedes_allocation_id is not None:
            _required_text(self.supersedes_allocation_id, "supersedes_allocation_id")


@dataclass(frozen=True)
class AllocationSnapshot:
    obligations: tuple[PaymentObligation, ...] = ()
    batches: tuple = ()
    lines: tuple = ()
    line_eligibilities: tuple[LineEligibility, ...] = ()
    allocations: tuple[AllocationEntry, ...] = ()
    evidence_records: tuple[SyntheticEvidenceRecord, ...] = ()

    def __post_init__(self) -> None:
        for name in ("obligations", "batches", "lines", "line_eligibilities", "allocations", "evidence_records"):
            value = getattr(self, name)
            if not isinstance(value, (tuple, list)):
                raise TypeError(f"{name} must be an ordered tuple or list")
            object.__setattr__(self, name, tuple(value))


@dataclass(frozen=True)
class AllocationRequest:
    obligation_id: str
    source_namespace: str
    batch_id: str
    line_id: str
    amount_minor: int
    currency: str
    evidence_assertion: EvidenceAssertion
    allocation_id: str
    idempotency_key: str
    supersedes_allocation_id: Optional[str] = None
    decision_reason: str = AllocationDecisionReason.EXPLICIT_EVIDENCE.value

    def __post_init__(self) -> None:
        for name in ("obligation_id", "source_namespace", "batch_id", "line_id",
                     "allocation_id", "idempotency_key"):
            _required_text(getattr(self, name), name)
        _positive_int(self.amount_minor, "amount_minor")
        if not isinstance(self.evidence_assertion, EvidenceAssertion):
            raise TypeError("evidence_assertion must be an EvidenceAssertion")
        if self.decision_reason not in {item.value for item in AllocationDecisionReason}:
            raise ValueError("decision_reason must be an allowed AllocationDecisionReason code")
        object.__setattr__(self, "currency", _currency(self.currency))
        if self.supersedes_allocation_id is not None:
            _required_text(self.supersedes_allocation_id, "supersedes_allocation_id")


@dataclass(frozen=True, order=True)
class AllocationFinding:
    severity: str
    code: str
    entity_id: str
    message: str


@dataclass(frozen=True)
class AllocationProposal:
    request: AllocationRequest
    snapshot_fingerprint: str
    payload_fingerprint: str
    obligation_remaining_before_minor: Optional[int]
    line_remaining_before_minor: Optional[int]
    findings: tuple[AllocationFinding, ...]


@dataclass(frozen=True)
class AllocationResult:
    outcome: str
    snapshot: AllocationSnapshot
    proposal: Optional[AllocationProposal]
    entry: Optional[AllocationEntry]
    obligation_remaining_minor: Optional[int]
    line_remaining_minor: Optional[int]
    findings: tuple[AllocationFinding, ...]

    @property
    def has_errors(self) -> bool:
        return any(item.severity == "error" for item in self.findings)

    @property
    def requires_review(self) -> bool:
        return any(item.severity == "review" for item in self.findings)

    @property
    def accepted(self) -> bool:
        return self.outcome == "accepted" and not self.has_errors and not self.requires_review

    @property
    def idempotent_replay(self) -> bool:
        return self.outcome == "idempotent_replay"
