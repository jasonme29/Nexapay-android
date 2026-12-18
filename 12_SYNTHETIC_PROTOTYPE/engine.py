"""Offline synthetic-only reconciliation engine for NEXAPAY P-01.

This module accepts invented records in memory. It has no file, network,
database, provider, authentication, or payment functionality.
"""
from __future__ import annotations

from dataclasses import dataclass
from datetime import datetime, timezone
from enum import Enum
from typing import Iterable


class Outcome(str, Enum):
    MATCHED = "matched"
    REVIEW = "review_required"
    UNMATCHED = "unmatched"


@dataclass(frozen=True)
class Record:
    record_id: str
    reference: str
    amount_minor: int
    currency: str
    occurred_at: str

    def __post_init__(self) -> None:
        if not self.record_id.strip():
            raise ValueError("record_id is required")
        if not self.reference.strip():
            raise ValueError("reference is required")
        if isinstance(self.amount_minor, bool) or not isinstance(self.amount_minor, int):
            raise TypeError("amount_minor must be an integer")
        if self.amount_minor < 0:
            raise ValueError("amount_minor cannot be negative")
        if len(self.currency) != 3 or not self.currency.isalpha():
            raise ValueError("currency must be a three-letter code")
        _parse_timestamp(self.occurred_at)


@dataclass(frozen=True)
class ReconciliationResult:
    outcome: Outcome
    sales_record_id: str | None
    provider_record_id: str | None
    reason: str
    candidate_provider_ids: tuple[str, ...] = ()


def _parse_timestamp(value: str) -> datetime:
    try:
        parsed = datetime.fromisoformat(value.replace("Z", "+00:00"))
    except (TypeError, ValueError) as exc:
        raise ValueError("occurred_at must be an ISO-8601 timestamp") from exc
    if parsed.tzinfo is None:
        raise ValueError("occurred_at must include a timezone")
    return parsed.astimezone(timezone.utc)


def _normal_reference(value: str) -> str:
    return "".join(value.split()).casefold()


def reconcile(
    sales_records: Iterable[Record],
    provider_records: Iterable[Record],
    review_window_seconds: int = 300,
) -> tuple[ReconciliationResult, ...]:
    """Only unique exact-reference/equal-value pairs are auto-matched.

    Similar amount/time records are surfaced as review candidates only.
    Duplicate references are never auto-matched.
    """
    if review_window_seconds < 0:
        raise ValueError("review_window_seconds cannot be negative")

    sales = tuple(sales_records)
    providers = tuple(provider_records)
    _ensure_unique_ids(sales, "sales")
    _ensure_unique_ids(providers, "provider")

    sales_by_ref: dict[str, list[Record]] = {}
    providers_by_ref: dict[str, list[Record]] = {}
    for record in sales:
        sales_by_ref.setdefault(_normal_reference(record.reference), []).append(record)
    for record in providers:
        providers_by_ref.setdefault(_normal_reference(record.reference), []).append(record)

    results: list[ReconciliationResult] = []
    consumed_provider_ids: set[str] = set()

    for sale in sorted(sales, key=lambda item: item.record_id):
        ref = _normal_reference(sale.reference)
        same_ref = providers_by_ref.get(ref, [])

        if len(same_ref) > 1 or len(sales_by_ref[ref]) > 1:
            results.append(ReconciliationResult(
                Outcome.REVIEW, sale.record_id, None,
                "duplicate_reference_requires_human_review",
                tuple(sorted(item.record_id for item in same_ref)),
            ))
            continue

        if len(same_ref) == 1:
            provider = same_ref[0]
            if provider.record_id in consumed_provider_ids:
                results.append(ReconciliationResult(
                    Outcome.REVIEW, sale.record_id, None,
                    "provider_record_already_assigned", (provider.record_id,),
                ))
            elif sale.currency.upper() != provider.currency.upper():
                results.append(ReconciliationResult(
                    Outcome.REVIEW, sale.record_id, provider.record_id,
                    "currency_mismatch",
                ))
            elif sale.amount_minor != provider.amount_minor:
                results.append(ReconciliationResult(
                    Outcome.REVIEW, sale.record_id, provider.record_id,
                    "amount_mismatch",
                ))
            else:
                consumed_provider_ids.add(provider.record_id)
                results.append(ReconciliationResult(
                    Outcome.MATCHED, sale.record_id, provider.record_id,
                    "unique_exact_reference_amount_and_currency_match",
                ))
            continue

        candidates = _nearby_candidates(
            sale, providers, consumed_provider_ids, review_window_seconds
        )
        if candidates:
            results.append(ReconciliationResult(
                Outcome.REVIEW, sale.record_id, None,
                "possible_match_requires_human_review", candidates,
            ))
        else:
            results.append(ReconciliationResult(
                Outcome.UNMATCHED, sale.record_id, None,
                "no_provider_record_found",
            ))

    for provider in sorted(providers, key=lambda item: item.record_id):
        if provider.record_id in consumed_provider_ids:
            continue
        already_referenced = any(
            result.provider_record_id == provider.record_id
            or provider.record_id in result.candidate_provider_ids
            for result in results
        )
        if not already_referenced:
            results.append(ReconciliationResult(
                Outcome.UNMATCHED, None, provider.record_id,
                "provider_record_has_no_sales_match",
            ))

    return tuple(results)


def _nearby_candidates(
    sale: Record,
    providers: tuple[Record, ...],
    consumed_provider_ids: set[str],
    window_seconds: int,
) -> tuple[str, ...]:
    sale_time = _parse_timestamp(sale.occurred_at)
    candidates: list[str] = []
    for provider in providers:
        if provider.record_id in consumed_provider_ids:
            continue
        if provider.currency.upper() != sale.currency.upper():
            continue
        if provider.amount_minor != sale.amount_minor:
            continue
        delta = abs((_parse_timestamp(provider.occurred_at) - sale_time).total_seconds())
        if delta <= window_seconds:
            candidates.append(provider.record_id)
    return tuple(sorted(candidates))


def _ensure_unique_ids(records: tuple[Record, ...], label: str) -> None:
    ids = [record.record_id for record in records]
    if len(ids) != len(set(ids)):
        raise ValueError(f"{label} record IDs must be unique")
