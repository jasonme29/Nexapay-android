import unittest

from engine import Outcome, Record, reconcile


def rec(record_id, reference, amount, currency="ETB",
        occurred_at="2026-01-15T10:00:00+03:00", record_type="sale"):
    return Record(record_id, reference, amount, currency, occurred_at, record_type)


class ReconciliationTests(unittest.TestCase):
    def test_unique_exact_reference_matches(self):
        result = reconcile([rec("S-1", "INV-001", 12500)],
                           [rec("P-1", "inv-001", 12500)])
        self.assertEqual(result[0].outcome, Outcome.MATCHED)
        self.assertEqual(result[0].provider_record_id, "P-1")

    def test_duplicate_provider_reference_requires_review(self):
        result = reconcile([rec("S-1", "INV-001", 12500)],
                           [rec("P-1", "INV-001", 12500), rec("P-2", "INV-001", 12500)])
        self.assertEqual(result[0].reason, "duplicate_reference_requires_human_review")

    def test_amount_mismatch_requires_review(self):
        result = reconcile([rec("S-1", "INV-001", 12500)],
                           [rec("P-1", "INV-001", 12000)])
        self.assertEqual(result[0].reason, "amount_mismatch")

    def test_currency_mismatch_requires_review(self):
        result = reconcile([rec("S-1", "INV-001", 12500, "ETB")],
                           [rec("P-1", "INV-001", 12500, "USD")])
        self.assertEqual(result[0].reason, "currency_mismatch")

    def test_nearby_amount_match_is_review_candidate_only(self):
        result = reconcile([rec("S-1", "SALE-1", 12500)],
                           [rec("P-1", "UNKNOWN-1", 12500,
                                occurred_at="2026-01-15T10:02:00+03:00")])
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertEqual(result[0].candidate_provider_ids, ("P-1",))

    def test_unmatched_sales_and_provider_records_are_reported(self):
        result = reconcile([rec("S-1", "SALE-1", 1000)],
                           [rec("P-1", "PAY-9", 900)])
        self.assertEqual({item.outcome for item in result}, {Outcome.UNMATCHED})
        self.assertEqual(len(result), 2)

    def test_duplicate_sales_reference_is_not_auto_matched(self):
        result = reconcile([rec("S-1", "REF-1", 1000), rec("S-2", "REF-1", 1000)],
                           [rec("P-1", "REF-1", 1000)])
        self.assertTrue(all(item.outcome == Outcome.REVIEW for item in result))

    def test_amount_must_be_integer_minor_units(self):
        with self.assertRaises(TypeError):
            rec("S-1", "REF-1", 10.5)

    def test_boolean_is_not_accepted_as_amount(self):
        with self.assertRaises(TypeError):
            rec("S-1", "REF-1", True)

    def test_negative_amount_is_rejected(self):
        with self.assertRaises(ValueError):
            rec("S-1", "REF-1", -100)

    def test_timestamp_must_include_timezone(self):
        with self.assertRaises(ValueError):
            rec("S-1", "REF-1", 1000, occurred_at="2026-01-15T10:00:00")

    def test_duplicate_record_ids_are_rejected(self):
        with self.assertRaises(ValueError):
            reconcile([rec("S-1", "REF-1", 100), rec("S-1", "REF-2", 200)], [])

    def test_refund_records_match_only_as_refunds(self):
        result = reconcile([rec("S-R", "REFUND-1", 2500, record_type="refund")],
                           [rec("P-R", "REFUND-1", 2500, record_type="refund")])
        self.assertEqual(result[0].outcome, Outcome.MATCHED)

    def test_reversal_records_match_only_as_reversals(self):
        result = reconcile([rec("S-V", "REV-1", 4000, record_type="reversal")],
                           [rec("P-V", "REV-1", 4000, record_type="reversal")])
        self.assertEqual(result[0].outcome, Outcome.MATCHED)

    def test_payment_and_refund_with_same_reference_are_not_matched(self):
        result = reconcile([rec("S-1", "TX-1", 2500, record_type="payment")],
                           [rec("P-1", "TX-1", 2500, record_type="refund")])
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertEqual(result[0].reason, "record_type_mismatch")

    def test_fee_is_not_silently_netted_against_gross_sale(self):
        result = reconcile([rec("S-1", "TX-1", 10000, record_type="payment")],
                           [rec("P-1", "TX-1", 9700, record_type="payment")])
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertEqual(result[0].reason, "amount_mismatch")
        # A fee must be represented as a separate fee record, not hidden in net amount.
        fee = rec("P-FEE", "FEE-1", 300, record_type="fee")
        self.assertEqual(fee.record_type, "fee")

    def test_partial_settlement_is_reported_as_amount_exception(self):
        result = reconcile([rec("S-1", "SET-1", 10000, record_type="settlement")],
                           [rec("P-1", "SET-1", 4000, record_type="settlement")])
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertEqual(result[0].reason, "amount_mismatch")

    def test_possible_match_requires_same_record_type(self):
        result = reconcile([rec("S-1", "SALE-X", 5000, record_type="payment")],
                           [rec("P-1", "OTHER-X", 5000, record_type="refund")])
        self.assertEqual(result[0].outcome, Outcome.UNMATCHED)

    def test_candidate_outside_time_window_is_not_suggested(self):
        result = reconcile([rec("S-1", "SALE-X", 5000)],
                           [rec("P-1", "OTHER-X", 5000,
                                occurred_at="2026-01-15T10:10:00+03:00")],
                           review_window_seconds=300)
        self.assertEqual(result[0].outcome, Outcome.UNMATCHED)

    def test_timezone_equivalent_timestamps_are_accepted_as_nearby(self):
        result = reconcile([rec("S-1", "SALE-X", 5000,
                                occurred_at="2026-01-15T07:00:00Z")],
                           [rec("P-1", "OTHER-X", 5000,
                                occurred_at="2026-01-15T10:00:00+03:00")])
        self.assertEqual(result[0].outcome, Outcome.REVIEW)

    def test_reference_whitespace_and_case_are_normalized(self):
        result = reconcile([rec("S-1", " inv  - 001 ", 1000)],
                           [rec("P-1", "INV-001", 1000)])
        self.assertEqual(result[0].outcome, Outcome.MATCHED)

    def test_results_are_deterministic_regardless_of_input_order(self):
        sales = [rec("S-2", "REF-2", 200), rec("S-1", "REF-1", 100)]
        providers = [rec("P-2", "REF-2", 200), rec("P-1", "REF-1", 100)]
        self.assertEqual(reconcile(sales, providers), reconcile(reversed(sales), reversed(providers)))

    def test_negative_review_window_is_rejected(self):
        with self.assertRaises(ValueError):
            reconcile([], [], review_window_seconds=-1)

    def test_non_integer_review_window_is_rejected(self):
        with self.assertRaises(TypeError):
            reconcile([], [], review_window_seconds=2.5)


    def test_non_ascii_three_letter_currency_is_rejected(self):
        with self.assertRaises(ValueError):
            rec("S-1", "REF-1", 100, currency="ＥＴＢ")

    def test_record_ids_must_be_unique_across_both_input_sides(self):
        with self.assertRaises(ValueError):
            reconcile([rec("SHARED-ID", "SALE-1", 100)],
                      [rec("SHARED-ID", "PAY-1", 100)])

    def test_one_ambiguous_provider_can_be_candidate_for_multiple_sales(self):
        sales = [
            rec("S-1", "SALE-A", 1000),
            rec("S-2", "SALE-B", 1000,
                occurred_at="2026-01-15T10:01:00+03:00"),
        ]
        providers = [rec("P-1", "UNKNOWN", 1000)]
        result = reconcile(sales, providers)
        self.assertEqual(len(result), 2)
        self.assertTrue(all(item.outcome == Outcome.REVIEW for item in result))
        self.assertTrue(all(item.provider_record_id is None for item in result))
        self.assertTrue(all(item.candidate_provider_ids == ("P-1",) for item in result))

    def test_empty_inputs_return_no_results(self):
        self.assertEqual(reconcile([], []), ())


    def test_candidate_at_exact_review_window_boundary_is_included(self):
        result = reconcile(
            [rec("S-1", "SALE-X", 5000)],
            [rec("P-1", "OTHER-X", 5000,
                 occurred_at="2026-01-15T10:05:00+03:00")],
            review_window_seconds=300,
        )
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertEqual(result[0].candidate_provider_ids, ("P-1",))

    def test_candidate_one_second_outside_review_window_is_excluded(self):
        result = reconcile(
            [rec("S-1", "SALE-X", 5000)],
            [rec("P-1", "OTHER-X", 5000,
                 occurred_at="2026-01-15T10:05:01+03:00")],
            review_window_seconds=300,
        )
        self.assertEqual(result[0].outcome, Outcome.UNMATCHED)

    def test_candidate_ids_are_sorted_and_results_are_repeatable(self):
        sales = [rec("S-1", "SALE-X", 5000)]
        providers = [
            rec("P-3", "OTHER-C", 5000),
            rec("P-1", "OTHER-A", 5000),
            rec("P-2", "OTHER-B", 5000),
        ]
        first = reconcile(sales, providers)
        second = reconcile(sales, list(reversed(providers)))
        self.assertEqual(first, second)
        self.assertEqual(first[0].candidate_provider_ids, ("P-1", "P-2", "P-3"))

    def test_currency_case_is_normalized_for_matching(self):
        result = reconcile(
            [rec("S-1", "REF-1", 1000, currency="etb")],
            [rec("P-1", "REF-1", 1000, currency="ETB")],
        )
        self.assertEqual(result[0].outcome, Outcome.MATCHED)

    def test_unicode_whitespace_normalization_collision_requires_review(self):
        result = reconcile(
            [rec("S-1", "SALE-1", 1000)],
            [
                rec("P-1", "PAY -1", 1000),
                rec("P-2", "pay -1", 1000),
            ],
        )
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertEqual(result[0].candidate_provider_ids, ("P-1", "P-2"))

    def test_normalized_duplicate_provider_references_never_auto_match(self):
        result = reconcile(
            [rec("S-1", "ab c-1", 1000)],
            [
                rec("P-1", "ABC-1", 1000),
                rec("P-2", "a b c-1", 1000),
            ],
        )
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertIsNone(result[0].provider_record_id)
        self.assertEqual(result[0].candidate_provider_ids, ("P-1", "P-2"))

    def test_zero_review_window_allows_only_same_instant_candidate(self):
        result = reconcile(
            [rec("S-1", "SALE-X", 5000)],
            [rec("P-1", "OTHER-X", 5000,
                 occurred_at="2026-01-15T07:00:00Z")],
            review_window_seconds=0,
        )
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertEqual(result[0].candidate_provider_ids, ("P-1",))

    def test_invalid_calendar_timestamp_is_rejected(self):
        with self.assertRaises(ValueError):
            rec("S-1", "REF-1", 1000, occurred_at="2026-02-30T10:00:00+03:00")


    def test_daily_close_with_multiple_channels_matches_each_exact_reference(self):
        sales = [
            rec("S-CASH", "CASH-001", 12000, record_type="sale"),
            rec("S-TELEBIRR", "TB-001", 8500, record_type="payment"),
            rec("S-CHAPA", "CH-001", 15000, record_type="payment"),
        ]
        providers = [
            rec("P-CHAPA", "CH-001", 15000, record_type="payment"),
            rec("P-TB", "TB-001", 8500, record_type="payment"),
            rec("P-CASH", "CASH-001", 12000, record_type="sale"),
        ]
        results = reconcile(sales, providers)
        self.assertEqual(len(results), 3)
        self.assertTrue(all(item.outcome == Outcome.MATCHED for item in results))

    def test_delayed_exact_reference_is_matched_without_time_guard(self):
        # This records current behavior, not an approved production rule.
        result = reconcile(
            [rec("S-1", "TX-DELAY", 5000)],
            [rec("P-1", "TX-DELAY", 5000,
                 occurred_at="2026-01-16T10:00:00+03:00")],
        )
        self.assertEqual(result[0].outcome, Outcome.MATCHED)

    def test_missing_provider_record_reports_unmatched_sale(self):
        result = reconcile([rec("S-1", "MISSING-1", 5000)], [])
        self.assertEqual(len(result), 1)
        self.assertEqual(result[0].outcome, Outcome.UNMATCHED)
        self.assertEqual(result[0].reason, "no_provider_record_found")

    def test_partial_settlement_is_reviewed_not_allocated(self):
        result = reconcile(
            [rec("S-1", "SETTLE-1", 10000, record_type="settlement")],
            [rec("P-1", "SETTLE-1", 4000, record_type="settlement")],
        )
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertEqual(result[0].reason, "amount_mismatch")

    def test_fee_is_not_deducted_from_matched_payment(self):
        sales = [rec("S-1", "PAY-1", 10000, record_type="payment")]
        providers = [
            rec("P-1", "PAY-1", 10000, record_type="payment"),
            rec("P-FEE", "FEE-1", 300, record_type="fee"),
        ]
        results = reconcile(sales, providers)
        self.assertEqual(results[0].outcome, Outcome.MATCHED)
        fee_result = next(item for item in results if item.provider_record_id == "P-FEE")
        self.assertEqual(fee_result.outcome, Outcome.UNMATCHED)

    def test_refund_and_original_payment_are_matched_independently(self):
        sales = [
            rec("S-PAY", "PAY-ORIGINAL", 10000, record_type="payment"),
            rec("S-REF", "REFUND-NEW", 2500, record_type="refund"),
        ]
        providers = [
            rec("P-PAY", "PAY-ORIGINAL", 10000, record_type="payment"),
            rec("P-REF", "REFUND-NEW", 2500, record_type="refund"),
        ]
        results = reconcile(sales, providers)
        self.assertEqual(len(results), 2)
        self.assertTrue(all(item.outcome == Outcome.MATCHED for item in results))
        # Record model has no original-payment linkage; matching does not establish it.


if __name__ == "__main__":
    unittest.main()
