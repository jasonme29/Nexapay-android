import unittest
from dataclasses import replace

from allocation_models import (
    AllocationRequest, AllocationSnapshot, LineEligibility, PaymentObligation,
)
from allocation_engine import accept_allocation, propose_allocation, snapshot_fingerprint
from settlement_models import SettlementBatch, SettlementLine


def fixture(eligible=1000, allocatable=1000, amount=1000):
    obligation = PaymentObligation("PAY-1", "SRC-A", "ETB", 1000, eligible,
                                   "eligible", "SYNTH-PAY-1")
    batch = SettlementBatch("B-1", "SRC-A", "BATCH-1", "ETB", ("L-1",))
    line = SettlementLine("L-1", "B-1", "SRC-A", "ROW-1", "payment",
                          amount, "ETB", "SYNTH-PAY-1")
    eligibility = LineEligibility("L-1", "B-1", "SRC-A", "ETB",
                                   allocatable, "eligible")
    return AllocationSnapshot((obligation,), (batch,), (line,), (eligibility,), ())


def request(amount=500, **overrides):
    values = dict(obligation_id="PAY-1", source_namespace="SRC-A",
                  batch_id="B-1", line_id="L-1", amount_minor=amount,
                  currency="ETB", evidence_reference="SYNTH-EVIDENCE-1",
                  allocation_id="A-1", idempotency_key="KEY-1")
    values.update(overrides)
    return AllocationRequest(**values)


class AllocationModelTests(unittest.TestCase):
    def test_bool_amount_rejected(self):
        with self.assertRaises(TypeError):
            request(amount=True)

    def test_float_amount_rejected(self):
        with self.assertRaises(TypeError):
            request(amount=1.5)

    def test_zero_amount_rejected(self):
        with self.assertRaises(ValueError):
            request(amount=0)

    def test_negative_amount_rejected(self):
        with self.assertRaises(ValueError):
            request(amount=-1)

    def test_currency_normalized(self):
        self.assertEqual(request(currency="etb").currency, "ETB")

    def test_missing_eligible_amount_allowed_as_reviewable_unknown(self):
        item = PaymentObligation("P", "S", "ETB", 100, None, "unknown")
        self.assertIsNone(item.eligible_amount_minor)


class AllocationEngineTests(unittest.TestCase):
    def test_explicit_evidence_allocation_accepted(self):
        snapshot = fixture()
        result = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        self.assertTrue(result.accepted)
        self.assertEqual(result.obligation_remaining_minor, 500)
        self.assertEqual(result.line_remaining_minor, 500)
        self.assertEqual(len(result.snapshot.allocations), 1)

    def test_partial_allocations_accumulate_exactly(self):
        snapshot = fixture()
        first = accept_allocation(snapshot, propose_allocation(snapshot, request(400)))
        second_request = request(600, allocation_id="A-2", idempotency_key="KEY-2")
        second = accept_allocation(first.snapshot, propose_allocation(first.snapshot, second_request))
        self.assertTrue(first.accepted)
        self.assertTrue(second.accepted)
        self.assertEqual(second.obligation_remaining_minor, 0)
        self.assertEqual(second.line_remaining_minor, 0)

    def test_obligation_ceiling_exceeded_by_one(self):
        snapshot = fixture(eligible=499)
        proposal = propose_allocation(snapshot, request(500))
        self.assertTrue(any(f.code == "ALLOC-008" for f in proposal.findings))
        self.assertIsNone(accept_allocation(snapshot, proposal).entry)

    def test_line_ceiling_exceeded_by_one(self):
        snapshot = fixture(allocatable=499)
        proposal = propose_allocation(snapshot, request(500))
        self.assertTrue(any(f.code == "ALLOC-009" for f in proposal.findings))

    def test_missing_relationship_evidence_is_reviewed(self):
        snapshot = fixture()
        proposal = propose_allocation(snapshot, request(evidence_reference=" "))
        self.assertTrue(proposal.findings)

    def test_missing_eligible_amount_requires_review(self):
        base = fixture()
        obligation = replace(base.obligations[0], eligible_amount_minor=None)
        snapshot = replace(base, obligations=(obligation,))
        result = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        self.assertTrue(result.requires_review)
        self.assertEqual(result.outcome, "review_required")

    def test_missing_line_eligibility_requires_review(self):
        snapshot = replace(fixture(), line_eligibilities=())
        result = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        self.assertTrue(result.requires_review)

    def test_currency_mismatch_rejected(self):
        snapshot = fixture()
        result = propose_allocation(snapshot, request(currency="USD"))
        self.assertTrue(any(f.code == "ALLOC-005" for f in result.findings))

    def test_refund_line_is_not_allocatable(self):
        base = fixture()
        refund = replace(base.lines[0], line_type="refund")
        snapshot = replace(base, lines=(refund,))
        result = propose_allocation(snapshot, request())
        self.assertTrue(any(f.code == "ALLOC-016" for f in result.findings))

    def test_unknown_line_type_not_silently_accepted(self):
        base = fixture()
        unknown = replace(base.lines[0], line_type="unknown")
        snapshot = replace(base, lines=(unknown,))
        result = propose_allocation(snapshot, request())
        self.assertTrue(any(f.code == "ALLOC-016" for f in result.findings))

    def test_proposal_does_not_mutate_snapshot(self):
        snapshot = fixture()
        before = snapshot_fingerprint(snapshot)
        proposal = propose_allocation(snapshot, request())
        self.assertEqual(snapshot_fingerprint(snapshot), before)
        self.assertEqual(snapshot.allocations, ())
        self.assertEqual(proposal.obligation_remaining_before_minor, 1000)

    def test_acceptance_returns_new_snapshot(self):
        snapshot = fixture()
        result = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        self.assertIsNot(result.snapshot, snapshot)
        self.assertEqual(snapshot.allocations, ())
        self.assertEqual(len(result.snapshot.allocations), 1)

    def test_duplicate_allocation_id_rejected(self):
        snapshot = fixture()
        accepted = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        replay_request = request(100, allocation_id="A-1", idempotency_key="KEY-2")
        result = propose_allocation(accepted.snapshot, replay_request)
        self.assertTrue(any(f.code == "ALLOC-014" for f in result.findings))

    def test_idempotent_replay_does_not_double_count(self):
        snapshot = fixture()
        accepted = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        replay = propose_allocation(accepted.snapshot, request())
        self.assertTrue(any(f.code == "ALLOC-011" for f in replay.findings))
        self.assertEqual(len(accepted.snapshot.allocations), 1)

    def test_idempotency_key_conflict_rejected(self):
        snapshot = fixture()
        accepted = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        changed = request(400, allocation_id="A-2", idempotency_key="KEY-1")
        replay = propose_allocation(accepted.snapshot, changed)
        self.assertTrue(any(f.code == "ALLOC-012" for f in replay.findings))

    def test_stale_proposal_cannot_be_accepted(self):
        snapshot = fixture()
        proposal = propose_allocation(snapshot, request(300))
        accepted = accept_allocation(snapshot, propose_allocation(snapshot, request(200)))
        stale = accept_allocation(accepted.snapshot, proposal)
        self.assertEqual(stale.outcome, "review_required")
        self.assertTrue(any(f.code == "ALLOC-013" for f in stale.findings))

    def test_duplicate_obligation_identity_rejected(self):
        base = fixture()
        snapshot = replace(base, obligations=base.obligations + base.obligations)
        result = propose_allocation(snapshot, request())
        self.assertTrue(any(f.code == "ALLOC-021" for f in result.findings))

    def test_namespace_scoping_prevents_cross_namespace_link(self):
        snapshot = fixture()
        result = propose_allocation(snapshot, request(source_namespace="SRC-B"))
        self.assertTrue(any(f.code == "ALLOC-001" for f in result.findings))

    def test_input_order_does_not_change_fingerprint(self):
        snapshot = fixture()
        reordered = replace(snapshot,
                            obligations=tuple(reversed(snapshot.obligations)),
                            batches=tuple(reversed(snapshot.batches)),
                            lines=tuple(reversed(snapshot.lines)),
                            line_eligibilities=tuple(reversed(snapshot.line_eligibilities)))
        self.assertEqual(snapshot_fingerprint(snapshot), snapshot_fingerprint(reordered))

    def test_correction_supersedes_without_deleting_history(self):
        snapshot = fixture()
        first = accept_allocation(snapshot, propose_allocation(snapshot, request(400)))
        correction_request = request(700, allocation_id="A-2", idempotency_key="KEY-2",
                                     supersedes_allocation_id="A-1")
        corrected = accept_allocation(first.snapshot,
                                      propose_allocation(first.snapshot, correction_request))
        self.assertTrue(corrected.accepted)
        self.assertEqual(len(corrected.snapshot.allocations), 2)
        self.assertEqual(corrected.obligation_remaining_minor, 300)
        self.assertEqual(corrected.line_remaining_minor, 300)

    def test_correction_cannot_supersede_unknown_entry(self):
        snapshot = fixture()
        proposal = propose_allocation(snapshot, request(
            supersedes_allocation_id="MISSING"))
        self.assertTrue(any(f.code == "ALLOC-015" for f in proposal.findings))

    def test_large_integer_arithmetic_exact(self):
        huge = 10**50 + 3
        snapshot = fixture(eligible=huge, allocatable=huge, amount=huge)
        snapshot = replace(snapshot, obligations=(replace(snapshot.obligations[0], original_amount_minor=huge),))
        result = accept_allocation(snapshot, propose_allocation(snapshot, request(huge)))
        self.assertTrue(result.accepted)
        self.assertEqual(result.obligation_remaining_minor, 0)

    def test_zero_capacity_cannot_accept_positive_allocation(self):
        snapshot = fixture(eligible=0, allocatable=0)
        proposal = propose_allocation(snapshot, request(1))
        self.assertTrue(proposal.findings)

    def test_empty_snapshot_is_review_or_error_not_accepted(self):
        result = propose_allocation(AllocationSnapshot(), request())
        self.assertTrue(result.findings)

    def test_duplicate_line_eligibility_is_not_accepted(self):
        base = fixture()
        snapshot = replace(base, line_eligibilities=base.line_eligibilities * 2)
        result = propose_allocation(snapshot, request())
        self.assertTrue(any(f.code == "ALLOC-021" for f in result.findings))


if __name__ == "__main__":
    unittest.main()
