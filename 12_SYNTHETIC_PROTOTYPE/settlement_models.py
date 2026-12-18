"""Immutable synthetic settlement batch and line value objects (P-08).

Synthetic-only, in-memory structures. These types do not represent provider
semantics, payment settlement status, accounting entries, or allocations.
"""
from __future__ import annotations

from dataclasses import dataclass
from typing import Optional


def _required_text(value: object, field: str) -> str:
    if not isinstance(value, str) or not value.strip():
        raise ValueError(f"{field} must be a non-empty string")
    return value


def _currency(value: object) -> str:
    if (
        not isinstance(value, str)
        or len(value) != 3
        or not value.isascii()
        or not value.isalpha()
    ):
        raise ValueError("currency must be a three-letter ASCII code")
    return value.upper()


def _minor_units(value: object, field: str = "amount_minor") -> int:
    if isinstance(value, bool) or not isinstance(value, int):
        raise TypeError(f"{field} must be an integer")
    if value < 0:
        raise ValueError(f"{field} cannot be negative")
    return value


@dataclass(frozen=True)
class SettlementBatch:
    batch_id: str
    source_namespace: str
    source_batch_reference: str
    currency: str
    line_ids: tuple[str, ...] = ()
    reported_gross_minor: Optional[int] = None
    reported_fee_minor: Optional[int] = None
    reported_adjustment_minor: Optional[int] = None
    reported_net_minor: Optional[int] = None

    def __post_init__(self) -> None:
        for field in ("batch_id", "source_namespace", "source_batch_reference"):
            _required_text(getattr(self, field), field)
        object.__setattr__(self, "currency", _currency(self.currency))
        if isinstance(self.line_ids, (str, bytes)):
            raise TypeError("line_ids must be an iterable of line ID strings")
        try:
            normalized_ids = tuple(
                _required_text(item, "line_id") for item in self.line_ids
            )
        except TypeError as exc:
            raise TypeError("line_ids must be an iterable of line ID strings") from exc
        object.__setattr__(self, "line_ids", normalized_ids)
        for field in (
            "reported_gross_minor",
            "reported_fee_minor",
            "reported_adjustment_minor",
            "reported_net_minor",
        ):
            value = getattr(self, field)
            if value is not None:
                _minor_units(value, field)


@dataclass(frozen=True)
class SettlementLine:
    line_id: str
    batch_id: str
    source_namespace: str
    source_line_reference: str
    line_type: str
    amount_minor: int
    currency: str
    transaction_reference: Optional[str] = None

    ALLOWED_TYPES = frozenset({"payment", "refund", "fee", "adjustment", "unknown"})

    def __post_init__(self) -> None:
        for field in (
            "line_id",
            "batch_id",
            "source_namespace",
            "source_line_reference",
            "line_type",
        ):
            _required_text(getattr(self, field), field)
        if not isinstance(self.line_type, str) or self.line_type not in self.ALLOWED_TYPES:
            raise ValueError(f"line_type must be one of: {', '.join(sorted(self.ALLOWED_TYPES))}")
        _minor_units(self.amount_minor)
        object.__setattr__(self, "currency", _currency(self.currency))
        if self.transaction_reference is not None:
            _required_text(self.transaction_reference, "transaction_reference")


@dataclass(frozen=True)
class DeclaredBatchEquation:
    """A fixture-only signed equation: sum(sign * component) must equal zero.

    Each sign must be +1 or -1. Missing components are not treated as zero.
    """
    batch_id: str
    gross_sign: int
    fee_sign: int
    adjustment_sign: int
    net_sign: int

    def __post_init__(self) -> None:
        _required_text(self.batch_id, "batch_id")
        for field in ("gross_sign", "fee_sign", "adjustment_sign", "net_sign"):
            value = getattr(self, field)
            if isinstance(value, bool) or not isinstance(value, int) or value not in (-1, 1):
                raise ValueError(f"{field} must be -1 or 1")
