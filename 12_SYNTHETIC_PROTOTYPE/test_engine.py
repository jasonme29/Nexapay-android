import unittest

from engine import Outcome, Record, reconcile


def rec(record_id, reference, amount, currency="ETB",
        occurred_at="2026-01-15T10:00:00+03:00"):
    return Record(record_id, reference, amount, currency, occurred_at)


class ReconciliationTests(unittest.TestCase):
    def test_unique_exact_reference_matches(self):
        result = reconcile(
            [rec("S-1", "INV-001", 12500)],
            [rec("P-1", "inv-001", 12500)],
        )
        self.assertEqual(len(result), 1)
        self.assertEqual(result[0].outcome, Outcome.MATCHED)
        self.assertEqual(result[0].provider_record_id, "P-1")

    def test_duplicate_provider_reference_requires_review(self):
        result = reconcile(
            [rec("S-1", "INV-001", 12500)],
            [rec("P-1", "INV-001", 12500), rec("P-2", "INV-001", 12500)],
        )
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertEqual(result[0].reason, "duplicate_reference_requires_human_review")

    def test_amount_mismatch_requires_review(self):
        result = reconcile(
            [rec("S-1", "INV-001", 12500)],
            [rec("P-1", "INV-001", 12000)],
        )
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertEqual(result[0].reason, "amount_mismatch")

    def test_currency_mismatch_requires_review(self):
        result = reconcile(
            [rec("S-1", "INV-001", 12500, "ETB")],
            [rec("P-1", "INV-001", 12500, "USD")],
        )
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertEqual(result[0].reason, "currency_mismatch")

    def test_nearby_amount_match_is_candidate_not_auto_match(self):
        result = reconcile(
            [rec("S-1", "SALE-1", 12500)],
            [rec("P-1", "UNKNOWN-1", 12500,
                 occurred_at="2026-01-15T10:02:00+03:00")],
        )
        self.assertEqual(result[0].outcome, Outcome.REVIEW)
        self.assertEqual(result[0].candidate_provider_ids, ("P-1",))

    def test_unmatched_sales_and_provider_records_are_reported(self):
        result = reconcile(
            [rec("S-1", "SALE-1", 1000)],
            [rec("P-1", "PAY-9", 900)],
        )
        self.assertEqual({item.outcome for item in result}, {Outcome.UNMATCHED})
        self.assertEqual(len(result), 2)

    def test_duplicate_sales_reference_is_not_auto_matched(self):
        result = reconcile(
            [rec("S-1", "REF-1", 1000), rec("S-2", "REF-1", 1000)],
            [rec("P-1", "REF-1", 1000)],
        )
        self.assertTrue(all(item.outcome == Outcome.REVIEW for item in result))

    def test_amount_must_be_integer_minor_units(self):
        with self.assertRaises(TypeError):
            rec("S-1", "REF-1", 10.5)

    def test_timestamp_must_include_timezone(self):
        with self.assertRaises(ValueError):
            rec("S-1", "REF-1", 1000, occurred_at="2026-01-15T10:00:00")

    def test_duplicate_record_ids_are_rejected(self):
        with self.assertRaises(ValueError):
            reconcile(
                [rec("S-1", "REF-1", 100), rec("S-1", "REF-2", 200)],
                [],
            )


if __name__ == "__main__":
    unittest.main()
