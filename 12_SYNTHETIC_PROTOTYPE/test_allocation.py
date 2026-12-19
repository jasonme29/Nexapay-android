import unittest
from dataclasses import replace

from allocation_models import (
    AllocationDecisionReason, AllocationEntry, AllocationFinding, AllocationProposal, AllocationRequest, AllocationSnapshot, EvidenceAssertion, LineEligibility, PaymentObligation,
    SyntheticEvidenceRecord,
)
from allocation_engine import accept_allocation, propose_allocation, snapshot_fingerprint, _payload_fingerprint
from allocation_validation import validate_snapshot, request_payload_fingerprint
from settlement_models import SettlementBatch, SettlementLine


def fixture(eligible=1000, allocatable=1000, amount=1000, original=1000):
    obligation = PaymentObligation("PAY-1", "SRC-A", "ETB", original, eligible,
                                   "eligible", "SYNTH-PAY-1")
    batch = SettlementBatch("B-1", "SRC-A", "BATCH-1", "ETB", ("L-1",))
    line = SettlementLine("L-1", "B-1", "SRC-A", "ROW-1", "payment",
                          amount, "ETB", "SYNTH-PAY-1")
    eligibility = LineEligibility("L-1", "B-1", "SRC-A", "ETB",
                                   allocatable, "eligible")
    evidence = SyntheticEvidenceRecord(
        "ER-1", "SRC-A", "SYNTH-EVIDENCE-1", "synthetic_fixture",
        "PAY-1", 1, "B-1", "L-1", "ETB")
    return AllocationSnapshot((obligation,), (batch,), (line,), (eligibility,), (), (evidence,))


def request(amount=500, **overrides):
    values = dict(obligation_id="PAY-1", source_namespace="SRC-A",
                  batch_id="B-1", line_id="L-1", amount_minor=amount,
                  currency="ETB", evidence_assertion=EvidenceAssertion(
                      "PAY-1", "B-1", "L-1", "SRC-A", "ETB", 1, "SYNTH-EVIDENCE-1"),
                  allocation_id="A-1", idempotency_key="KEY-1")
    values.update(overrides)
    return AllocationRequest(**values)


class AllocationModelTests(unittest.TestCase):
    def test_unknown_decision_reason_code_rejected(self):
        with self.assertRaises(ValueError):
            request(decision_reason="free-form explanation")

    def test_accepted_entry_preserves_obligation_record_version(self):
        base = fixture()
        obligation = replace(base.obligations[0], record_version=7)
        evidence = replace(base.evidence_records[0], evidence_record_id="ER-7",
                           evidence_reference="SYNTH-EVIDENCE-7", obligation_record_version=7)
        snapshot = replace(base, obligations=(obligation,), evidence_records=(evidence,))
        assertion = EvidenceAssertion("PAY-1", "B-1", "L-1", "SRC-A", "ETB", 7, "SYNTH-EVIDENCE-7")
        accepted = accept_allocation(snapshot, propose_allocation(snapshot, request(evidence_assertion=assertion)))
        self.assertTrue(accepted.accepted, accepted.findings)
        self.assertEqual(accepted.entry.obligation_record_version, 7)
        self.assertEqual(accepted.entry.evidence_assertion.obligation_record_version, 7)


    def test_evidence_assertion_must_match_every_relationship_dimension(self):
        snapshot = fixture()
        assertions = (
            EvidenceAssertion("PAY-1", "OTHER-BATCH", "L-1", "SRC-A", "ETB", 1, "E-1"),
            EvidenceAssertion("PAY-1", "B-1", "OTHER-LINE", "SRC-A", "ETB", 1, "E-1"),
            EvidenceAssertion("PAY-1", "B-1", "L-1", "OTHER-SOURCE", "ETB", 1, "E-1"),
            EvidenceAssertion("PAY-1", "B-1", "L-1", "SRC-A", "USD", 1, "E-1"),
            EvidenceAssertion("PAY-1", "B-1", "L-1", "SRC-A", "ETB", 2, "E-1"),
        )
        for assertion in assertions:
            with self.subTest(assertion=assertion):
                proposal = propose_allocation(snapshot, request(evidence_assertion=assertion))
                self.assertTrue(any(f.code == "ALLOC-040" for f in proposal.findings))

    def test_future_historical_obligation_version_is_rejected(self):
        accepted = accept_allocation(fixture(), propose_allocation(fixture(), request()))
        self.assertTrue(accepted.accepted, accepted.findings)
        entry = accepted.entry
        future = replace(entry, obligation_record_version=2,
                         evidence_assertion=EvidenceAssertion(
                             "PAY-1", "B-1", "L-1", "SRC-A", "ETB", 2, "SYNTH-EVIDENCE-2"))
        invalid = replace(fixture(), allocations=(future,))
        self.assertTrue(any(f.code == "ALLOC-041" for f in validate_snapshot(invalid).findings))

    def test_evidence_assertion_rejects_unsupported_basis(self):
        with self.assertRaises(ValueError):
            EvidenceAssertion("PAY-1", "B-1", "L-1", "SRC-A", "ETB", 1,
                              "SYNTH-EVIDENCE-1", "external_verified")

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


class P20SyntheticEvidenceResolutionTests(unittest.TestCase):
    def test_unique_exact_evidence_record_reference_is_accepted(self):
        snapshot = fixture()
        result = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        self.assertTrue(result.accepted, result.findings)
        self.assertEqual(result.snapshot.evidence_records, snapshot.evidence_records)

    def test_missing_evidence_record_fails_closed(self):
        snapshot = replace(fixture(), evidence_records=())
        proposal = propose_allocation(snapshot, request())
        self.assertTrue(any(f.code == "ALLOC-042" for f in proposal.findings))
        self.assertFalse(accept_allocation(snapshot, proposal).accepted)

    def test_duplicate_reference_is_ambiguous_and_fails_closed(self):
        snapshot = fixture()
        duplicate = replace(snapshot.evidence_records[0], evidence_record_id="ER-2")
        changed = replace(snapshot, evidence_records=snapshot.evidence_records + (duplicate,))
        proposal = propose_allocation(changed, request())
        self.assertTrue(any(f.code == "ALLOC-044" for f in proposal.findings))
        self.assertTrue(any(f.code == "ALLOC-044" for f in validate_snapshot(changed).findings))

    def test_duplicate_evidence_record_identity_fails_snapshot_validation(self):
        snapshot = fixture()
        changed = replace(snapshot, evidence_records=snapshot.evidence_records * 2)
        self.assertTrue(any(f.code == "ALLOC-021" for f in validate_snapshot(changed).findings))

    def test_cross_namespace_record_does_not_resolve(self):
        snapshot = fixture()
        record = replace(snapshot.evidence_records[0], source_namespace="SRC-B")
        changed = replace(snapshot, evidence_records=(record,))
        proposal = propose_allocation(changed, request())
        self.assertTrue(any(f.code == "ALLOC-042" for f in proposal.findings))

    def test_wrong_obligation_binding_fails_closed(self):
        snapshot = fixture()
        record = replace(snapshot.evidence_records[0], obligation_id="OTHER")
        changed = replace(snapshot, evidence_records=(record,))
        proposal = propose_allocation(changed, request())
        self.assertTrue(any(f.code == "ALLOC-043" for f in proposal.findings))

    def test_wrong_batch_line_currency_or_version_binding_fails_closed(self):
        base = fixture()
        mutations = (
            {"batch_id": "OTHER"},
            {"line_id": "OTHER"},
            {"currency": "USD"},
            {"obligation_record_version": 2},
        )
        for mutation in mutations:
            with self.subTest(mutation=mutation):
                record = replace(base.evidence_records[0], **mutation)
                changed = replace(base, evidence_records=(record,))
                proposal = propose_allocation(changed, request())
                self.assertTrue(any(f.code == "ALLOC-043" for f in proposal.findings))

    def test_evidence_records_change_snapshot_fingerprint(self):
        snapshot = fixture()
        changed_record = replace(snapshot.evidence_records[0], evidence_kind="different_fixture")
        changed = replace(snapshot, evidence_records=(changed_record,))
        self.assertNotEqual(snapshot_fingerprint(snapshot), snapshot_fingerprint(changed))

    def test_malformed_evidence_record_element_fails_snapshot_validation(self):
        snapshot = replace(fixture(), evidence_records=(object(),))
        findings = validate_snapshot(snapshot).findings
        self.assertTrue(any(f.code == "ALLOC-020" for f in findings))

    def test_evidence_record_order_is_fingerprinted(self):
        snapshot = fixture()
        second = replace(snapshot.evidence_records[0], evidence_record_id="ER-2",
                         evidence_reference="SYNTH-EVIDENCE-2")
        ordered = replace(snapshot, evidence_records=(snapshot.evidence_records[0], second))
        reversed_order = replace(snapshot, evidence_records=(second, snapshot.evidence_records[0]))
        self.assertNotEqual(snapshot_fingerprint(ordered), snapshot_fingerprint(reversed_order))

    def test_evidence_record_is_immutable(self):
        record = fixture().evidence_records[0]
        with self.assertRaises(Exception):
            record.evidence_reference = "tampered"

    def test_historical_assertion_must_still_resolve(self):
        snapshot = fixture()
        accepted = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        self.assertTrue(accepted.accepted, accepted.findings)
        missing_history = replace(accepted.snapshot, evidence_records=())
        self.assertTrue(any(f.code == "ALLOC-042" for
                            f in validate_snapshot(missing_history).findings))

    def test_historical_record_binding_tampering_is_detected(self):
        snapshot = fixture()
        accepted = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        tampered = replace(accepted.snapshot,
                           evidence_records=(replace(snapshot.evidence_records[0], line_id="OTHER"),))
        self.assertTrue(any(f.code == "ALLOC-043" for f in validate_snapshot(tampered).findings))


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

    def test_misbound_relationship_evidence_is_rejected(self):
        snapshot = fixture()
        assertion = EvidenceAssertion("OTHER", "B-1", "L-1", "SRC-A", "ETB", 1, "SYNTH-EVIDENCE-1")
        proposal = propose_allocation(snapshot, request(evidence_assertion=assertion))
        self.assertTrue(any(f.code == "ALLOC-040" for f in proposal.findings))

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
        snapshot = fixture(eligible=huge, allocatable=huge, amount=huge, original=huge)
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


class P13CorrectiveTests(unittest.TestCase):
    def test_non_string_evidence_reference_rejected(self):
        for value in (None, 7, b"bytes", [], object()):
            with self.subTest(value=type(value).__name__), self.assertRaises(ValueError):
                EvidenceAssertion("PAY-1", "B-1", "L-1", "SRC-A", "ETB", 1, value)

    def test_empty_evidence_reference_rejected_at_assertion_boundary(self):
        with self.assertRaises(ValueError):
            EvidenceAssertion("PAY-1", "B-1", "L-1", "SRC-A", "ETB", 1, " ")

    def test_forged_payload_fingerprint_rejected(self):
        snapshot = fixture()
        proposal = propose_allocation(snapshot, request())
        result = accept_allocation(snapshot, replace(proposal, payload_fingerprint="forged"))
        self.assertEqual(result.outcome, "rejected")
        self.assertTrue(any(f.code == "ALLOC-035" for f in result.findings))

    def test_forged_request_rejected(self):
        snapshot = fixture()
        proposal = propose_allocation(snapshot, request())
        result = accept_allocation(snapshot, replace(proposal, request=request(400)))
        self.assertTrue(any(f.code == "ALLOC-035" for f in result.findings))

    def test_forged_proposal_balance_rejected(self):
        snapshot = fixture()
        proposal = propose_allocation(snapshot, request())
        result = accept_allocation(snapshot, replace(proposal, obligation_remaining_before_minor=1))
        self.assertTrue(any(f.code == "ALLOC-035" for f in result.findings))

    def test_exact_replay_has_explicit_outcome(self):
        snapshot = fixture()
        first = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        replay = accept_allocation(first.snapshot, propose_allocation(first.snapshot, request()))
        self.assertEqual(replay.outcome, "idempotent_replay")
        self.assertEqual(len(replay.snapshot.allocations), 1)

    def test_wrong_snapshot_type_fails_closed(self):
        proposal = propose_allocation(object(), request())
        self.assertEqual(proposal.snapshot_fingerprint, "INVALID_SNAPSHOT")
        self.assertTrue(any(f.code == "ALLOC-030" for f in proposal.findings))

    def test_malformed_collection_fails_closed(self):
        snapshot = fixture()
        object.__setattr__(snapshot, "lines", None)
        proposal = propose_allocation(snapshot, request())
        self.assertEqual(proposal.snapshot_fingerprint, "INVALID_SNAPSHOT")

    def test_mixed_invalid_collection_fails_closed(self):
        snapshot = fixture()
        object.__setattr__(snapshot, "obligations", snapshot.obligations + (object(),))
        proposal = propose_allocation(snapshot, request())
        self.assertTrue(any(f.code == "ALLOC-020" for f in proposal.findings))

    def _entry(self, snapshot, allocation_id, sequence, supersedes=None, amount=100):
        req = request(amount, allocation_id=allocation_id, idempotency_key="KEY-" + allocation_id)
        entry = accept_allocation(snapshot, propose_allocation(snapshot, req)).entry
        return replace(entry, decision_sequence=sequence, supersedes_allocation_id=supersedes)

    def test_self_supersession_rejected(self):
        snapshot = fixture()
        entry = self._entry(snapshot, "A-1", 1)
        self.assertTrue(validate_snapshot(replace(snapshot, allocations=(replace(
            entry, supersedes_allocation_id="A-1"),))).has_errors)

    def test_two_node_cycle_rejected(self):
        snapshot = fixture()
        a = self._entry(snapshot, "A-1", 1, "A-2")
        b = self._entry(snapshot, "A-2", 2, "A-1")
        self.assertTrue(validate_snapshot(replace(snapshot, allocations=(a, b))).has_errors)

    def test_multiple_successors_rejected(self):
        snapshot = fixture()
        root = self._entry(snapshot, "A-1", 1)
        a = self._entry(snapshot, "A-2", 2, "A-1")
        b = self._entry(snapshot, "A-3", 3, "A-1")
        findings = validate_snapshot(replace(snapshot, allocations=(root, a, b))).findings
        self.assertTrue(any(f.code == "ALLOC-032" for f in findings))

    def test_identity_change_in_correction_rejected(self):
        snapshot = fixture()
        root = self._entry(snapshot, "A-1", 1)
        child = replace(root, allocation_id="A-2", decision_sequence=2,
                        idempotency_key="KEY-A-2", supersedes_allocation_id="A-1",
                        batch_id="OTHER")
        findings = validate_snapshot(replace(snapshot, allocations=(root, child))).findings
        self.assertTrue(any(f.code == "ALLOC-032" for f in findings))

    def test_duplicate_and_non_monotonic_sequences_rejected(self):
        snapshot = fixture()
        a = self._entry(snapshot, "A-1", 2)
        b = replace(a, allocation_id="A-2", idempotency_key="KEY-A-2", decision_sequence=1)
        findings = validate_snapshot(replace(snapshot, allocations=(a, b))).findings
        self.assertTrue(any(f.code == "ALLOC-031" for f in findings))

    def test_active_obligation_ceiling_enforced(self):
        snapshot = fixture(eligible=100)
        a = self._entry(snapshot, "A-1", 1, amount=70)
        b = replace(a, allocation_id="A-2", decision_sequence=2,
                    idempotency_key="KEY-A-2", amount_minor=40)
        findings = validate_snapshot(replace(snapshot, allocations=(a, b))).findings
        self.assertTrue(any(f.code == "ALLOC-033" for f in findings))

    def test_active_line_ceiling_enforced(self):
        snapshot = fixture(allocatable=100)
        a = self._entry(snapshot, "A-1", 1, amount=70)
        b = replace(a, allocation_id="A-2", decision_sequence=2,
                    idempotency_key="KEY-A-2", amount_minor=40)
        findings = validate_snapshot(replace(snapshot, allocations=(a, b))).findings
        self.assertTrue(any(f.code == "ALLOC-034" for f in findings))

    def test_valid_correction_retains_history_and_recomputes_balance(self):
        snapshot = fixture()
        first = accept_allocation(snapshot, propose_allocation(snapshot, request(400)))
        req = request(700, allocation_id="A-2", idempotency_key="KEY-2",
                      supersedes_allocation_id="A-1")
        second = accept_allocation(first.snapshot, propose_allocation(first.snapshot, req))
        self.assertTrue(second.accepted, second.findings)
        self.assertEqual(len(second.snapshot.allocations), 2)
        self.assertEqual(second.obligation_remaining_minor, 300)
        self.assertEqual(second.line_remaining_minor, 300)



class P15CorrectionAndHistoryIntegrityTests(unittest.TestCase):
    def test_three_generation_correction_uses_active_history_without_resurrection(self):
        base = fixture()
        a1 = accept_allocation(base, propose_allocation(base, request(
            400, allocation_id="A-1", idempotency_key="KEY-1")))
        a2 = accept_allocation(a1.snapshot, propose_allocation(a1.snapshot, request(
            700, allocation_id="A-2", idempotency_key="KEY-2",
            supersedes_allocation_id="A-1")))
        self.assertTrue(a2.accepted, a2.findings)
        req3 = request(900, allocation_id="A-3", idempotency_key="KEY-3",
                       supersedes_allocation_id="A-2")
        proposal = propose_allocation(a2.snapshot, req3)
        self.assertEqual(proposal.obligation_remaining_before_minor, 1000)
        self.assertEqual(proposal.line_remaining_before_minor, 1000)
        a3 = accept_allocation(a2.snapshot, proposal)
        self.assertTrue(a3.accepted, a3.findings)
        self.assertEqual(len(a3.snapshot.allocations), 3)
        self.assertEqual([x.supersedes_allocation_id for x in a3.snapshot.allocations],
                         [None, "A-1", "A-2"])
        self.assertEqual([x.allocation_id for x in a3.snapshot.allocations
                          if x.allocation_id in {y.allocation_id for y in
                          __import__("allocation_validation").active_allocations(a3.snapshot)}],
                         ["A-3"])
        self.assertEqual(a3.obligation_remaining_minor, 100)
        self.assertEqual(a3.line_remaining_minor, 100)

    def test_three_generation_replacement_over_either_ceiling_is_rejected(self):
        base = fixture(eligible=1000, allocatable=950)
        a1 = accept_allocation(base, propose_allocation(base, request(
            400, allocation_id="A-1", idempotency_key="KEY-1")))
        a2 = accept_allocation(a1.snapshot, propose_allocation(a1.snapshot, request(
            700, allocation_id="A-2", idempotency_key="KEY-2",
            supersedes_allocation_id="A-1")))
        proposal = propose_allocation(a2.snapshot, request(
            951, allocation_id="A-3", idempotency_key="KEY-3",
            supersedes_allocation_id="A-2"))
        self.assertTrue(any(f.code == "ALLOC-009" for f in proposal.findings))
        self.assertEqual(accept_allocation(a2.snapshot, proposal).snapshot, a2.snapshot)

    def _rehash_entry(self, entry, **changes):
        changed = replace(entry, **changes)
        req = AllocationRequest(
            obligation_id=changed.obligation_id, source_namespace=changed.source_namespace,
            batch_id=changed.batch_id, line_id=changed.line_id,
            amount_minor=changed.amount_minor, currency=changed.currency,
            evidence_assertion=changed.evidence_assertion, allocation_id=changed.allocation_id,
            idempotency_key=changed.idempotency_key,
            supersedes_allocation_id=changed.supersedes_allocation_id,
            decision_reason=changed.decision_reason)
        return replace(changed, payload_fingerprint=_payload_fingerprint(req))

    def _accepted_entry(self, allocation_id="A-1", key="KEY-1", amount=100):
        base = fixture()
        result = accept_allocation(base, propose_allocation(base, request(
            amount, allocation_id=allocation_id, idempotency_key=key)))
        self.assertTrue(result.accepted, result.findings)
        return result.snapshot.allocations[0]

    def test_duplicate_historical_key_with_same_amount_and_evidence_is_structural_error(self):
        first = self._accepted_entry()
        second = self._rehash_entry(first, allocation_id="A-2")
        snapshot = replace(fixture(), allocations=(first, second))
        findings = validate_snapshot(snapshot).findings
        self.assertTrue(any(f.code == "ALLOC-036" for f in findings))

    def test_duplicate_historical_key_conflicting_payload_is_structural_error(self):
        first = self._accepted_entry()
        second = self._rehash_entry(first, allocation_id="A-2", amount_minor=200)
        snapshot = replace(fixture(), allocations=(first, second))
        self.assertTrue(any(f.code == "ALLOC-036" for f in validate_snapshot(snapshot).findings))

    def test_forged_historical_payload_fingerprint_is_structural_error(self):
        entry = replace(self._accepted_entry(), payload_fingerprint="forged")
        self.assertTrue(any(f.code == "ALLOC-037" for f in
                            validate_snapshot(replace(fixture(), allocations=(entry,))).findings))

    def test_changed_historical_request_field_without_fingerprint_update_is_structural_error(self):
        entry = replace(self._accepted_entry(), amount_minor=101)
        self.assertTrue(any(f.code == "ALLOC-037" for f in
                            validate_snapshot(replace(fixture(), allocations=(entry,))).findings))

    def test_invalid_history_blocks_proposal_and_acceptance_without_mutation(self):
        entry = replace(self._accepted_entry(), payload_fingerprint="forged")
        snapshot = replace(fixture(), allocations=(entry,))
        before = snapshot.allocations
        proposal = propose_allocation(snapshot, request(50, allocation_id="A-2", idempotency_key="KEY-2"))
        self.assertEqual(proposal.snapshot_fingerprint, "INVALID_SNAPSHOT")
        self.assertTrue(any(f.code == "ALLOC-037" for f in proposal.findings))
        result = accept_allocation(snapshot, proposal)
        self.assertEqual(result.outcome, "rejected")
        self.assertEqual(result.snapshot.allocations, before)
        self.assertNotEqual(result.outcome, "idempotent_replay")

    def test_exact_replay_after_correction_returns_superseded_historical_entry(self):
        base = fixture()
        first_request = request(400, allocation_id="A-1", idempotency_key="KEY-1")
        first = accept_allocation(base, propose_allocation(base, first_request))
        second = accept_allocation(first.snapshot, propose_allocation(first.snapshot, request(
            700, allocation_id="A-2", idempotency_key="KEY-2",
            supersedes_allocation_id="A-1")))
        replay = accept_allocation(second.snapshot, propose_allocation(second.snapshot, first_request))
        self.assertEqual(replay.outcome, "idempotent_replay")
        self.assertEqual(replay.entry.allocation_id, "A-1")
        self.assertIn("A-1", {x.supersedes_allocation_id for x in second.snapshot.allocations})
        active_ids = {x.allocation_id for x in
                      __import__("allocation_validation").active_allocations(second.snapshot)}
        self.assertNotIn(replay.entry.allocation_id, active_ids)


    def test_active_allocations_rejects_invalid_history_when_called_directly(self):
        entry = replace(self._accepted_entry(), payload_fingerprint="forged")
        invalid = replace(fixture(), allocations=(entry,))
        with self.assertRaises(ValueError):
            __import__("allocation_validation").active_allocations(invalid)

    def test_obligation_version_change_changes_snapshot_fingerprint(self):
        base = fixture()
        changed_obligation = replace(base.obligations[0], record_version=2)
        changed = replace(base, obligations=(changed_obligation,))
        self.assertNotEqual(snapshot_fingerprint(base), snapshot_fingerprint(changed))

    def test_historical_entry_version_must_match_bound_assertion_version(self):
        entry = self._accepted_entry()
        changed = replace(entry, obligation_record_version=2)
        invalid = replace(fixture(), allocations=(changed,))
        self.assertTrue(any(f.code == "ALLOC-038" for f in validate_snapshot(invalid).findings))

    def test_repeated_validation_and_fingerprints_are_deterministic(self):
        first = self._accepted_entry()
        second = self._rehash_entry(first, allocation_id="A-2", idempotency_key="KEY-2")
        snapshot = replace(fixture(), allocations=(first, second))
        one = validate_snapshot(snapshot).findings
        two = validate_snapshot(snapshot).findings
        self.assertEqual(one, two)
        self.assertEqual(one, tuple(sorted(set(one))))



    def test_corrupted_identity_and_amount_fields_return_deterministic_findings(self):
        cases = (
            ("obligation", lambda s: object.__setattr__(s.obligations[0], "obligation_id", [])),
            ("batch", lambda s: object.__setattr__(s.batches[0], "batch_id", [])),
            ("line", lambda s: object.__setattr__(s.lines[0], "amount_minor", True)),
            ("eligibility", lambda s: object.__setattr__(s.line_eligibilities[0], "currency", [])),
            ("evidence_record", lambda s: object.__setattr__(s.evidence_records[0], "evidence_record_id", [])),
        )
        for label, corrupt in cases:
            with self.subTest(label=label):
                snapshot = fixture()
                corrupt(snapshot)
                first = validate_snapshot(snapshot).findings
                second = validate_snapshot(snapshot).findings
                self.assertEqual(first, second)
                self.assertEqual(first, tuple(sorted(set(first))))
                self.assertTrue(any(f.code == "ALLOC-045" for f in first))

    def test_corrupted_historical_assertion_is_rejected_without_exception(self):
        entry = self._accepted_entry()
        object.__setattr__(entry.evidence_assertion, "evidence_reference", [])
        snapshot = replace(fixture(), allocations=(entry,))
        findings = validate_snapshot(snapshot).findings
        self.assertTrue(any(f.code == "ALLOC-045" for f in findings))
        proposal = propose_allocation(snapshot, request(50, allocation_id="A-2", idempotency_key="KEY-2"))
        self.assertEqual(proposal.snapshot_fingerprint, "INVALID_SNAPSHOT")
        self.assertTrue(any(f.code == "ALLOC-045" for f in proposal.findings))
        before = snapshot.allocations
        result = accept_allocation(snapshot, proposal)
        self.assertEqual(result.outcome, "rejected")
        self.assertIs(result.snapshot, snapshot)
        self.assertEqual(snapshot.allocations, before)

    def test_corrupted_historical_request_fields_are_rejected(self):
        entry = self._accepted_entry()
        object.__setattr__(entry, "idempotency_key", [])
        snapshot = replace(fixture(), allocations=(entry,))
        findings = validate_snapshot(snapshot).findings
        self.assertTrue(any(f.code == "ALLOC-045" for f in findings))
        self.assertEqual(findings, validate_snapshot(snapshot).findings)


class AllocationRequestRuntimeIntegrityTests(unittest.TestCase):
    def _mutate_request(self, req, field, value):
        object.__setattr__(req, field, value)

    def _mutate_assertion(self, req, field, value):
        object.__setattr__(req.evidence_assertion, field, value)

    def test_malformed_request_returns_exact_invalid_request_proposal(self):
        mutations = (
            ("amount_bool", lambda r: self._mutate_request(r, "amount_minor", True)),
            ("amount_float", lambda r: self._mutate_request(r, "amount_minor", 1.5)),
            ("amount_zero", lambda r: self._mutate_request(r, "amount_minor", 0)),
            ("amount_negative", lambda r: self._mutate_request(r, "amount_minor", -1)),
            ("obligation_id", lambda r: self._mutate_request(r, "obligation_id", [])),
            ("source_namespace", lambda r: self._mutate_request(r, "source_namespace", "")),
            ("batch_id", lambda r: self._mutate_request(r, "batch_id", None)),
            ("line_id", lambda r: self._mutate_request(r, "line_id", "  ")),
            ("allocation_id", lambda r: self._mutate_request(r, "allocation_id", {})),
            ("idempotency_key", lambda r: self._mutate_request(r, "idempotency_key", [])),
            ("currency_lowercase", lambda r: self._mutate_request(r, "currency", "etb")),
            ("currency_non_ascii", lambda r: self._mutate_request(r, "currency", "ÉTB")),
            ("currency_wrong_length", lambda r: self._mutate_request(r, "currency", "ETBB")),
            ("currency_non_text", lambda r: self._mutate_request(r, "currency", [])),
            ("supersedes_invalid", lambda r: self._mutate_request(r, "supersedes_allocation_id", [])),
            ("decision_reason", lambda r: self._mutate_request(r, "decision_reason", "other")),
            ("assertion_wrong_type", lambda r: self._mutate_request(r, "evidence_assertion", object())),
            ("assertion_obligation", lambda r: self._mutate_assertion(r, "obligation_id", [])),
            ("assertion_batch", lambda r: self._mutate_assertion(r, "batch_id", "")),
            ("assertion_line", lambda r: self._mutate_assertion(r, "line_id", None)),
            ("assertion_namespace", lambda r: self._mutate_assertion(r, "source_namespace", [])),
            ("assertion_reference", lambda r: self._mutate_assertion(r, "evidence_reference", " ")),
            ("assertion_currency", lambda r: self._mutate_assertion(r, "currency", "etb")),
            ("assertion_version_bool", lambda r: self._mutate_assertion(r, "obligation_record_version", True)),
            ("assertion_version_zero", lambda r: self._mutate_assertion(r, "obligation_record_version", 0)),
            ("assertion_basis", lambda r: self._mutate_assertion(r, "assertion_basis", "external_verified")),
        )
        for label, mutate in mutations:
            with self.subTest(label=label):
                snapshot = fixture()
                req = request()
                mutate(req)
                first = propose_allocation(snapshot, req)
                second = propose_allocation(snapshot, req)
                self.assertEqual(first.snapshot_fingerprint, "INVALID_REQUEST")
                self.assertEqual(first.payload_fingerprint, "INVALID_REQUEST")
                self.assertIsNone(first.obligation_remaining_before_minor)
                self.assertIsNone(first.line_remaining_before_minor)
                self.assertEqual(len(first.findings), 1)
                self.assertEqual(first.findings[0].code, "ALLOC-046")
                self.assertEqual(first.findings, second.findings)

    def test_every_required_text_field_rejects_empty_whitespace_and_non_text(self):
        request_fields = (
            "obligation_id", "source_namespace", "batch_id", "line_id",
            "allocation_id", "idempotency_key",
        )
        assertion_fields = (
            "obligation_id", "batch_id", "line_id", "source_namespace",
            "evidence_reference",
        )
        invalid_values = ("", " ", None, [], {})
        for field in request_fields:
            for value in invalid_values:
                with self.subTest(request_field=field, value=value):
                    req = request()
                    self._mutate_request(req, field, value)
                    result = propose_allocation(fixture(), req)
                    self.assertEqual(result.snapshot_fingerprint, "INVALID_REQUEST")
                    self.assertEqual(tuple(f.code for f in result.findings), ("ALLOC-046",))
        for field in assertion_fields:
            for value in invalid_values:
                with self.subTest(assertion_field=field, value=value):
                    req = request()
                    self._mutate_assertion(req, field, value)
                    result = propose_allocation(fixture(), req)
                    self.assertEqual(result.snapshot_fingerprint, "INVALID_REQUEST")
                    self.assertEqual(tuple(f.code for f in result.findings), ("ALLOC-046",))

    def test_acceptance_rejects_corrupted_request_before_snapshot_work(self):
        mutations = (
            lambda r: self._mutate_request(r, "amount_minor", True),
            lambda r: self._mutate_request(r, "obligation_id", []),
            lambda r: self._mutate_request(r, "currency", "etb"),
            lambda r: self._mutate_assertion(r, "evidence_reference", []),
            lambda r: self._mutate_assertion(r, "obligation_record_version", False),
            lambda r: self._mutate_request(r, "decision_reason", []),
            lambda r: self._mutate_request(r, "supersedes_allocation_id", {}),
        )
        for mutate in mutations:
            with self.subTest(mutate=mutate):
                snapshot = fixture()
                req = request()
                proposal = propose_allocation(snapshot, req)
                self.assertFalse(proposal.findings)
                mutate(req)
                before = snapshot.allocations
                result = accept_allocation(snapshot, proposal)
                self.assertEqual(result.outcome, "rejected")
                self.assertIs(result.snapshot, snapshot)
                self.assertEqual(result.snapshot.allocations, before)
                self.assertEqual(len(result.findings), 1)
                self.assertEqual(result.findings[0].code, "ALLOC-046")

    def test_direct_fingerprint_rejects_malformed_request_without_serializing(self):
        req = request()
        object.__setattr__(req, "amount_minor", True)
        with self.assertRaisesRegex(ValueError, "malformed AllocationRequest"):
            request_payload_fingerprint(req)

    def test_valid_request_fingerprint_remains_canonical(self):
        req = request()
        self.assertEqual(_payload_fingerprint(req), request_payload_fingerprint(req))
        self.assertEqual(len(_payload_fingerprint(req)), 64)

    def test_supported_string_enum_decision_reason_remains_valid(self):
        req = request(decision_reason=AllocationDecisionReason.EXPLICIT_EVIDENCE)
        proposal = propose_allocation(fixture(), req)
        self.assertNotEqual(proposal.snapshot_fingerprint, "INVALID_REQUEST")
        self.assertFalse(any(f.code == "ALLOC-046" for f in proposal.findings))



class P28AdversarialRequestRuntimeTests(unittest.TestCase):
    class HostileString(str):
        calls = 0
        def __eq__(self, other):
            type(self).calls += 1
            raise AssertionError("hostile __eq__ executed")
        def __hash__(self):
            type(self).calls += 1
            raise AssertionError("hostile __hash__ executed")

    class HostileRequest(AllocationRequest):
        def __getattribute__(self, name):
            raise AssertionError("hostile request attribute access executed")

    class HostileAssertion(EvidenceAssertion):
        def __getattribute__(self, name):
            raise AssertionError("hostile assertion attribute access executed")

    class DescriptorRequest(AllocationRequest):
        @property
        def obligation_id(self):
            raise AssertionError("hostile property descriptor executed")

    def _hostile_request(self):
        value = object.__new__(self.HostileRequest)
        object.__setattr__(value, "obligation_id", "PAY-1")
        object.__setattr__(value, "source_namespace", "SRC-A")
        object.__setattr__(value, "batch_id", "B-1")
        object.__setattr__(value, "line_id", "L-1")
        object.__setattr__(value, "amount_minor", 100)
        object.__setattr__(value, "currency", "ETB")
        object.__setattr__(value, "evidence_assertion", request().evidence_assertion)
        object.__setattr__(value, "allocation_id", "A-X")
        object.__setattr__(value, "idempotency_key", "KEY-X")
        object.__setattr__(value, "supersedes_allocation_id", None)
        object.__setattr__(value, "decision_reason", "explicit_evidence")
        return value

    def _hostile_assertion(self):
        value = object.__new__(self.HostileAssertion)
        for name, item in vars(request().evidence_assertion).items():
            object.__setattr__(value, name, item)
        return value

    def _assert_alloc047(self, req):
        snap = fixture()
        first = propose_allocation(snap, req)
        second = propose_allocation(snap, req)
        self.assertEqual(tuple(f.code for f in first.findings), ("ALLOC-047",))
        self.assertEqual(first.findings, second.findings)
        self.assertEqual(first.snapshot_fingerprint, "INVALID_REQUEST")
        self.assertEqual(first.payload_fingerprint, "INVALID_REQUEST")
        self.assertIsNone(first.obligation_remaining_before_minor)
        self.assertIsNone(first.line_remaining_before_minor)
        with self.assertRaisesRegex(ValueError, "malformed AllocationRequest"):
            request_payload_fingerprint(req)
        clean = request()
        proposal = propose_allocation(snap, clean)
        object.__setattr__(proposal, "request", req)
        # Acceptance sees the unsupported model at the request type boundary.
        result = accept_allocation(snap, proposal)
        self.assertEqual(result.outcome, "rejected")
        self.assertIs(result.snapshot, snap)
        self.assertEqual(tuple(f.code for f in result.findings), ("ALLOC-047",))

    def test_request_subclass_is_rejected_without_getattribute(self):
        self._assert_alloc047(self._hostile_request())

    def test_nested_assertion_subclass_is_rejected_without_getattribute(self):
        req = request()
        object.__setattr__(req, "evidence_assertion", self._hostile_assertion())
        self._assert_alloc047(req)

    def test_overriding_property_descriptor_is_rejected_before_access(self):
        value = object.__new__(self.DescriptorRequest)
        self._assert_alloc047(value)

    def test_hostile_string_subclasses_are_rejected_without_custom_equality_or_hash(self):
        fields = (
            ("obligation_id", "request"), ("source_namespace", "request"),
            ("batch_id", "request"), ("line_id", "request"),
            ("allocation_id", "request"), ("idempotency_key", "request"),
            ("currency", "request"), ("supersedes_allocation_id", "request"),
            ("decision_reason", "request"), ("obligation_id", "assertion"),
            ("batch_id", "assertion"), ("line_id", "assertion"),
            ("source_namespace", "assertion"), ("currency", "assertion"),
            ("evidence_reference", "assertion"), ("assertion_basis", "assertion"),
        )
        for field, target in fields:
            with self.subTest(field=field, target=target):
                self.HostileString.calls = 0
                req = request()
                value = self.HostileString("explicit_evidence" if field == "decision_reason"
                    else "synthetic_explicit_reference" if field == "assertion_basis"
                    else "ETB" if field == "currency" else "HOSTILE")
                if target == "request":
                    object.__setattr__(req, field, value)
                else:
                    object.__setattr__(req.evidence_assertion, field, value)
                result = propose_allocation(fixture(), req)
                repeated = propose_allocation(fixture(), req)
                self.assertEqual(tuple(f.code for f in result.findings), ("ALLOC-047",))
                self.assertEqual(result.findings, repeated.findings)
                self.assertEqual(self.HostileString.calls, 0)
                with self.assertRaises(ValueError):
                    request_payload_fingerprint(req)
                self.assertEqual(self.HostileString.calls, 0)
                snap = fixture()
                clean_proposal = propose_allocation(snap, request())
                if target == "request":
                    object.__setattr__(clean_proposal.request, field, value)
                else:
                    object.__setattr__(clean_proposal.request.evidence_assertion, field, value)
                accepted = accept_allocation(snap, clean_proposal)
                self.assertEqual(tuple(f.code for f in accepted.findings), ("ALLOC-047",))
                self.assertIs(accepted.snapshot, snap)

    def test_supported_exact_enum_and_builtin_string_keep_fingerprint(self):
        enum_req = request(decision_reason=AllocationDecisionReason.EXPLICIT_EVIDENCE)
        string_req = request(decision_reason="explicit_evidence")
        self.assertEqual(request_payload_fingerprint(enum_req),
                         request_payload_fingerprint(string_req))



class P30AdversarialProposalContainerTests(unittest.TestCase):
    class HostileProposal(AllocationProposal):
        attribute_reads = 0

        def __getattribute__(self, name):
            type(self).attribute_reads += 1
            raise AssertionError("hostile proposal attribute access executed")

    class DescriptorProposal(AllocationProposal):
        descriptor_reads = 0

        @property
        def request(self):
            type(self).descriptor_reads += 1
            raise AssertionError("hostile proposal request descriptor executed")

    def _assert_rejected_without_access(self, proposal, counter_owner, counter_name):
        snapshot = fixture()
        result = accept_allocation(snapshot, proposal)
        self.assertEqual(result.outcome, "rejected")
        self.assertIs(result.snapshot, snapshot)
        self.assertIsNone(result.proposal)
        self.assertEqual(tuple(f.code for f in result.findings), ("ALLOC-035",))
        self.assertEqual(getattr(counter_owner, counter_name), 0)

    def test_proposal_subclass_getattribute_is_never_invoked(self):
        self.HostileProposal.attribute_reads = 0
        hostile = object.__new__(self.HostileProposal)
        self._assert_rejected_without_access(
            hostile, self.HostileProposal, "attribute_reads")

    def test_proposal_request_descriptor_is_never_invoked(self):
        self.DescriptorProposal.descriptor_reads = 0
        hostile = object.__new__(self.DescriptorProposal)
        self._assert_rejected_without_access(
            hostile, self.DescriptorProposal, "descriptor_reads")

    def test_non_proposal_input_keeps_existing_alloc035_contract(self):
        snapshot = fixture()
        result = accept_allocation(snapshot, object())
        self.assertEqual(result.outcome, "rejected")
        self.assertIs(result.snapshot, snapshot)
        self.assertEqual(tuple(f.code for f in result.findings), ("ALLOC-035",))


class P32AdversarialProposalMetadataTests(unittest.TestCase):
    class HostileValue:
        calls = 0
        def _hit(self):
            type(self).calls += 1
            raise AssertionError("hostile behavior executed")
        def __eq__(self, other): return self._hit()
        def __ne__(self, other): return self._hit()
        def __hash__(self): return self._hit()
        def __str__(self): return self._hit()
        def __iter__(self): return self._hit()

    class HostileString(str):
        calls = 0
        def __eq__(self, other):
            type(self).calls += 1
            raise AssertionError("hostile string equality executed")
        def __hash__(self):
            type(self).calls += 1
            raise AssertionError("hostile string hashing executed")

    class HostileClassValue:
        calls = 0
        @property
        def __class__(self):
            type(self).calls += 1
            raise AssertionError("hostile __class__ property executed")

    class TupleSubclass(tuple):
        pass

    class RequestSubclass(AllocationRequest):
        pass

    def _proposal(self):
        snapshot = fixture()
        return snapshot, propose_allocation(snapshot, request())

    def _assert_metadata_rejected(self, snapshot, proposal):
        self.HostileValue.calls = 0
        self.HostileString.calls = 0
        result = accept_allocation(snapshot, proposal)
        self.assertEqual(result.outcome, "rejected")
        self.assertIs(result.snapshot, snapshot)
        self.assertIsNone(result.proposal)
        self.assertIsNone(result.entry)
        self.assertIsNone(result.obligation_remaining_minor)
        self.assertIsNone(result.line_remaining_minor)
        self.assertEqual(len(result.findings), 1)
        self.assertEqual(result.findings[0].code, "ALLOC-035")
        self.assertEqual(result.findings[0].entity_id, "proposal")
        self.assertEqual(result.findings[0].message,
                         "AllocationProposal metadata contains unsupported runtime fields.")
        self.assertEqual(self.HostileValue.calls, 0)
        self.assertEqual(self.HostileString.calls, 0)

    def test_hostile_objects_in_each_scalar_metadata_field_are_not_touched(self):
        for field in ("snapshot_fingerprint", "payload_fingerprint",
                      "obligation_remaining_before_minor", "line_remaining_before_minor"):
            with self.subTest(field=field):
                snapshot, proposal = self._proposal()
                object.__setattr__(proposal, field, self.HostileValue())
                self._assert_metadata_rejected(snapshot, proposal)

    def test_remaining_balances_require_nonnegative_exact_int_or_none(self):
        for field in ("obligation_remaining_before_minor", "line_remaining_before_minor"):
            for value in (True, -1, 1.5):
                with self.subTest(field=field, value=value):
                    snapshot, proposal = self._proposal()
                    object.__setattr__(proposal, field, value)
                    result = accept_allocation(snapshot, proposal)
                    self.assertEqual(tuple(f.code for f in result.findings), ("ALLOC-035",))
                    self.assertIs(result.snapshot, snapshot)
                    self.assertIsNone(result.proposal)

    def test_findings_must_be_exact_tuple(self):
        for value in ([], self.TupleSubclass()):
            with self.subTest(value_type=type(value).__name__):
                snapshot, proposal = self._proposal()
                object.__setattr__(proposal, "findings", value)
                self._assert_metadata_rejected(snapshot, proposal)

    def test_findings_reject_wrong_entry_and_finding_subclasses(self):
        class FindingSubclass(AllocationFinding):
            pass
        for value in ((object(),), (FindingSubclass("error", "X", "E", "M"),)):
            with self.subTest(value_type=type(value[0]).__name__):
                snapshot, proposal = self._proposal()
                object.__setattr__(proposal, "findings", value)
                self._assert_metadata_rejected(snapshot, proposal)

    def test_exact_finding_rejects_hostile_fields_without_invoking_them(self):
        for field in ("severity", "code", "entity_id", "message"):
            with self.subTest(field=field):
                snapshot, proposal = self._proposal()
                finding = AllocationFinding("error", "X", "E", "M")
                object.__setattr__(finding, field, self.HostileString("hostile"))
                object.__setattr__(proposal, "findings", (finding,))
                self._assert_metadata_rejected(snapshot, proposal)

    def test_exact_proposal_preserves_p28_request_subclass_classification(self):
        snapshot, proposal = self._proposal()
        object.__setattr__(proposal, "request", object.__new__(self.RequestSubclass))
        result = accept_allocation(snapshot, proposal)
        self.assertEqual(result.outcome, "rejected")
        self.assertEqual(tuple(f.code for f in result.findings), ("ALLOC-047",))
        self.assertIs(result.snapshot, snapshot)

    def test_unrelated_request_with_hostile_class_property_is_rejected_safely(self):
        snapshot, proposal = self._proposal()
        hostile = self.HostileClassValue()
        self.HostileClassValue.calls = 0
        object.__setattr__(proposal, "request", hostile)
        result = accept_allocation(snapshot, proposal)
        self.assertEqual(result.outcome, "rejected")
        self.assertIs(result.snapshot, snapshot)
        self.assertIsNone(result.proposal)
        self.assertIsNone(result.entry)
        self.assertIsNone(result.obligation_remaining_minor)
        self.assertIsNone(result.line_remaining_minor)
        self.assertEqual(len(result.findings), 1)
        self.assertEqual(result.findings[0].code, "ALLOC-035")
        self.assertEqual(result.findings[0].entity_id, "proposal")
        self.assertEqual(result.findings[0].message,
                         "A valid AllocationProposal with a valid request is required.")
        self.assertEqual(self.HostileClassValue.calls, 0)

    def test_unrelated_plain_request_value_keeps_alloc035(self):
        snapshot, proposal = self._proposal()
        object.__setattr__(proposal, "request", object())
        result = accept_allocation(snapshot, proposal)
        self.assertEqual(result.outcome, "rejected")
        self.assertIs(result.snapshot, snapshot)
        self.assertIsNone(result.proposal)
        self.assertEqual(tuple(f.code for f in result.findings), ("ALLOC-035",))

    def test_well_typed_forged_metadata_and_stale_snapshot_keep_controlled_outcomes(self):
        snapshot, forged = self._proposal()
        object.__setattr__(forged, "payload_fingerprint", "forged-but-well-typed")
        result = accept_allocation(snapshot, forged)
        self.assertEqual(result.outcome, "rejected")
        self.assertEqual(tuple(f.code for f in result.findings), ("ALLOC-035",))
        self.assertIs(result.snapshot, snapshot)

        snapshot, stale = self._proposal()
        accepted = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        self.assertEqual(accepted.outcome, "accepted")
        stale_result = accept_allocation(accepted.snapshot, stale)
        self.assertEqual(stale_result.outcome, "review_required")
        self.assertEqual(tuple(f.code for f in stale_result.findings), ("ALLOC-013",))

    def test_valid_exact_proposal_remains_accepted(self):
        snapshot, proposal = self._proposal()
        result = accept_allocation(snapshot, proposal)
        self.assertEqual(result.outcome, "accepted")
        self.assertIs(result.snapshot.allocations[0].evidence_assertion,
                      proposal.request.evidence_assertion)



class P39AdversarialSnapshotRuntimeTests(unittest.TestCase):
    class HostileSnapshot(AllocationSnapshot):
        reads = 0
        def __getattribute__(self, name):
            type(self).reads += 1
            raise AssertionError("hostile snapshot attribute read")

    class HostileClassValue:
        calls = 0
        @property
        def __class__(self):
            type(self).calls += 1
            raise AssertionError("hostile request __class__ property executed")

    class HostileTuple(tuple):
        iterations = 0
        def __iter__(self):
            type(self).iterations += 1
            raise AssertionError("hostile tuple iteration executed")

    class HostileString(str):
        calls = 0
        def strip(self, *args, **kwargs):
            type(self).calls += 1
            raise AssertionError("hostile strip executed")
        def isascii(self):
            type(self).calls += 1
            raise AssertionError("hostile isascii executed")
        def isalpha(self):
            type(self).calls += 1
            raise AssertionError("hostile isalpha executed")
        def __eq__(self, other):
            type(self).calls += 1
            raise AssertionError("hostile string equality executed")
        def __hash__(self):
            type(self).calls += 1
            raise AssertionError("hostile string hashing executed")

    def _hostile_subclass(self, base):
        class HostileRecord(base):
            reads = 0
            def __getattribute__(self, name):
                type(self).reads += 1
                raise AssertionError("hostile record attribute read")
        return HostileRecord

    def test_snapshot_subclass_is_rejected_without_attribute_reads(self):
        hostile = object.__new__(self.HostileSnapshot)
        self.HostileSnapshot.reads = 0
        result = validate_snapshot(hostile)
        self.assertEqual(tuple(f.code for f in result.findings), ("ALLOC-030",))
        self.assertEqual(self.HostileSnapshot.reads, 0)

        proposal = propose_allocation(hostile, request())
        self.assertEqual(proposal.snapshot_fingerprint, "INVALID_SNAPSHOT")
        self.assertIn("ALLOC-030", tuple(f.code for f in proposal.findings))
        self.assertEqual(self.HostileSnapshot.reads, 0)

    def test_all_snapshot_record_subclasses_rejected_before_attribute_reads(self):
        cases = (
            ("obligations", PaymentObligation),
            ("batches", SettlementBatch),
            ("lines", SettlementLine),
            ("line_eligibilities", LineEligibility),
            ("allocations", AllocationEntry),
            ("evidence_records", SyntheticEvidenceRecord),
        )
        for collection, model in cases:
            with self.subTest(collection=collection):
                snapshot = fixture()
                hostile_type = self._hostile_subclass(model)
                hostile = object.__new__(hostile_type)
                hostile_type.reads = 0
                object.__setattr__(snapshot, collection, (hostile,))
                result = validate_snapshot(snapshot)
                self.assertIn("ALLOC-045", tuple(f.code for f in result.findings))
                self.assertEqual(hostile_type.reads, 0)

    def test_nested_evidence_assertion_subclass_rejected_without_reads(self):
        snapshot = fixture()
        accepted = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        entry = accepted.entry
        hostile_type = self._hostile_subclass(EvidenceAssertion)
        hostile_assertion = object.__new__(hostile_type)
        hostile_type.reads = 0
        corrupted_entry = object.__new__(AllocationEntry)
        for name, value in vars(entry).items():
            object.__setattr__(corrupted_entry, name, value)
        object.__setattr__(corrupted_entry, "evidence_assertion", hostile_assertion)
        object.__setattr__(accepted.snapshot, "allocations", (corrupted_entry,))
        result = validate_snapshot(accepted.snapshot)
        self.assertIn("ALLOC-045", tuple(f.code for f in result.findings))
        self.assertEqual(hostile_type.reads, 0)

    def test_snapshot_collection_tuple_subclass_rejected_before_iteration(self):
        snapshot = fixture()
        self.HostileTuple.iterations = 0
        hostile = tuple.__new__(self.HostileTuple, snapshot.obligations)
        object.__setattr__(snapshot, "obligations", hostile)
        result = validate_snapshot(snapshot)
        self.assertIn("ALLOC-030", tuple(f.code for f in result.findings))
        self.assertEqual(self.HostileTuple.iterations, 0)

    def test_settlement_batch_line_ids_tuple_subclass_rejected_before_iteration(self):
        snapshot = fixture()
        self.HostileTuple.iterations = 0
        hostile = tuple.__new__(self.HostileTuple, snapshot.batches[0].line_ids)
        object.__setattr__(snapshot.batches[0], "line_ids", hostile)
        result = validate_snapshot(snapshot)
        self.assertIn("ALLOC-045", tuple(f.code for f in result.findings))
        self.assertEqual(self.HostileTuple.iterations, 0)

    def test_hostile_snapshot_text_and_currency_subclasses_are_not_called(self):
        for field, value in (
            ("obligation_id", self.HostileString("PAY-1")),
            ("currency", self.HostileString("ETB")),
        ):
            with self.subTest(field=field):
                snapshot = fixture()
                self.HostileString.calls = 0
                object.__setattr__(snapshot.obligations[0], field, value)
                result = validate_snapshot(snapshot)
                self.assertIn("ALLOC-045", tuple(f.code for f in result.findings))
                self.assertEqual(self.HostileString.calls, 0)

    def test_hostile_line_type_and_assertion_basis_are_not_called(self):
        snapshot = fixture()
        self.HostileString.calls = 0
        object.__setattr__(snapshot.lines[0], "line_type", self.HostileString("payment"))
        result = validate_snapshot(snapshot)
        self.assertIn("ALLOC-045", tuple(f.code for f in result.findings))
        self.assertEqual(self.HostileString.calls, 0)

        snapshot = fixture()
        accepted = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        assertion = accepted.entry.evidence_assertion
        object.__setattr__(assertion, "assertion_basis",
                           self.HostileString("synthetic_explicit_reference"))
        object.__setattr__(accepted.snapshot, "allocations", (accepted.entry,))
        result = validate_snapshot(accepted.snapshot)
        self.assertIn("ALLOC-045", tuple(f.code for f in result.findings))
        self.assertEqual(self.HostileString.calls, 0)

    def test_hostile_entry_decision_reason_is_rejected_and_enum_compatibility_remains(self):
        snapshot = fixture()
        accepted = accept_allocation(snapshot, propose_allocation(snapshot, request()))
        self.HostileString.calls = 0
        object.__setattr__(accepted.entry, "decision_reason", self.HostileString("explicit_evidence"))
        result = validate_snapshot(accepted.snapshot)
        self.assertIn("ALLOC-045", tuple(f.code for f in result.findings))
        self.assertEqual(self.HostileString.calls, 0)

        base = fixture()
        enum_accepted = accept_allocation(base, propose_allocation(base, request()))
        enum_entry = replace(enum_accepted.entry,
                             decision_reason=AllocationDecisionReason.EXPLICIT_EVIDENCE)
        enum_snapshot = replace(enum_accepted.snapshot, allocations=(enum_entry,))
        self.assertFalse(validate_snapshot(enum_snapshot).has_errors)

    def test_propose_allocation_rejects_hostile_class_spoof_without_invoking_it(self):
        self.HostileClassValue.calls = 0
        with self.assertRaisesRegex(TypeError, "request must be an AllocationRequest"):
            propose_allocation(fixture(), self.HostileClassValue())
        self.assertEqual(self.HostileClassValue.calls, 0)

    def test_propose_allocation_preserves_request_subclass_alloc047_without_reads(self):
        hostile_type = self._hostile_subclass(AllocationRequest)
        hostile = object.__new__(hostile_type)
        hostile_type.reads = 0
        proposal = propose_allocation(fixture(), hostile)
        self.assertEqual(tuple(f.code for f in proposal.findings), ("ALLOC-047",))
        self.assertEqual(hostile_type.reads, 0)

    def test_accept_wrong_proposal_does_not_inspect_hostile_snapshot_class(self):
        hostile = object.__new__(self.HostileSnapshot)
        self.HostileSnapshot.reads = 0
        result = accept_allocation(hostile, object())
        self.assertEqual(result.outcome, "rejected")
        self.assertIs(type(result.snapshot), AllocationSnapshot)
        self.assertEqual(self.HostileSnapshot.reads, 0)


class P49AllocationConstructorRuntimeTests(unittest.TestCase):
    class HostileString(str):
        calls = 0
        def _hit(self, *args, **kwargs):
            type(self).calls += 1
            raise AssertionError("hostile string behavior executed")
        strip = _hit
        upper = _hit
        isascii = _hit
        isalpha = _hit
        def __eq__(self, other): return self._hit(other)
        def __hash__(self): return self._hit()

    class HostileInt(int):
        calls = 0
        def __lt__(self, other):
            type(self).calls += 1
            raise AssertionError("hostile integer comparison executed")

    class HostileList(list):
        calls = 0
        def __iter__(self):
            type(self).calls += 1
            raise AssertionError("hostile list iteration executed")

    class HostileTuple(tuple):
        calls = 0
        def __iter__(self):
            type(self).calls += 1
            raise AssertionError("hostile tuple iteration executed")

    class HostileClassValue:
        calls = 0
        @property
        def __class__(self):
            type(self).calls += 1
            raise AssertionError("hostile __class__ property executed")

    class HostileDecision:
        calls = 0
        def _hit(self, *args, **kwargs):
            type(self).calls += 1
            raise AssertionError("hostile decision comparison/hash executed")
        def __eq__(self, other): return self._hit(other)
        def __hash__(self): return self._hit()

    class HostileAssertion(EvidenceAssertion):
        reads = 0
        @property
        def __class__(self):
            type(self).reads += 1
            raise AssertionError("hostile assertion __class__ property executed")

    def test_text_and_currency_subclasses_are_rejected_without_methods(self):
        self.HostileString.calls = 0
        with self.assertRaises(ValueError):
            PaymentObligation(self.HostileString("PAY-1"), "SRC-A", "ETB",
                              100, 100, "eligible")
        with self.assertRaises(ValueError):
            EvidenceAssertion("PAY-1", "B-1", "L-1", "SRC-A",
                              self.HostileString("ETB"), 1, "REF-1")
        self.assertEqual(self.HostileString.calls, 0)

    def test_integer_subclasses_are_rejected_without_comparison(self):
        self.HostileInt.calls = 0
        with self.assertRaises(TypeError):
            PaymentObligation("PAY-1", "SRC-A", "ETB",
                              self.HostileInt(100), 100, "eligible")
        with self.assertRaises(ValueError):
            EvidenceAssertion("PAY-1", "B-1", "L-1", "SRC-A",
                              "ETB", self.HostileInt(1), "REF-1")
        self.assertEqual(self.HostileInt.calls, 0)

    def test_snapshot_container_subclasses_are_rejected_before_iteration(self):
        for collection in ("obligations", "batches", "lines",
                           "line_eligibilities", "allocations", "evidence_records"):
            with self.subTest(collection=collection):
                self.HostileList.calls = 0
                self.HostileTuple.calls = 0
                value = self.HostileList([]) if collection == "obligations" else self.HostileTuple(())
                with self.assertRaises(TypeError):
                    AllocationSnapshot(**{collection: value})
                self.assertEqual(self.HostileList.calls, 0)
                self.assertEqual(self.HostileTuple.calls, 0)

    def test_exact_builtin_lists_still_normalize_to_tuples(self):
        snapshot = AllocationSnapshot(obligations=[], batches=[], lines=[],
                                      line_eligibilities=[], allocations=[],
                                      evidence_records=[])
        for name in ("obligations", "batches", "lines", "line_eligibilities",
                     "allocations", "evidence_records"):
            self.assertIs(type(getattr(snapshot, name)), tuple)

    def test_nested_assertion_subclass_rejected_without_class_property_access(self):
        hostile = object.__new__(self.HostileAssertion)
        self.HostileAssertion.reads = 0
        with self.assertRaises(TypeError):
            request(evidence_assertion=hostile)
        accepted = accept_allocation(fixture(), propose_allocation(fixture(), request()))
        with self.assertRaises(TypeError):
            replace(accepted.entry, evidence_assertion=hostile)
        self.assertEqual(self.HostileAssertion.reads, 0)

    def test_hostile_decision_reason_rejected_without_hash_or_equality(self):
        self.HostileDecision.calls = 0
        hostile = self.HostileDecision()
        with self.assertRaises(ValueError):
            request(decision_reason=hostile)
        accepted = accept_allocation(fixture(), propose_allocation(fixture(), request()))
        with self.assertRaises(ValueError):
            replace(accepted.entry, decision_reason=hostile)
        self.assertEqual(self.HostileDecision.calls, 0)

    def test_hostile_assertion_basis_rejected_without_equality(self):
        self.HostileDecision.calls = 0
        with self.assertRaises(ValueError):
            EvidenceAssertion("PAY-1", "B-1", "L-1", "SRC-A",
                              "ETB", 1, "REF-1",
                              assertion_basis=self.HostileDecision())
        self.assertEqual(self.HostileDecision.calls, 0)

    def test_exact_enum_and_builtin_string_decision_reasons_remain_supported(self):
        self.assertEqual(request(decision_reason=AllocationDecisionReason.EXPLICIT_EVIDENCE).decision_reason,
                         AllocationDecisionReason.EXPLICIT_EVIDENCE)
        self.assertEqual(request(decision_reason="explicit_evidence").decision_reason,
                         "explicit_evidence")






class P54P10ScenarioCoverageTests(unittest.TestCase):
    def test_one_obligation_can_receive_partial_allocations_across_two_batches(self):
        base = fixture(eligible=1000, allocatable=600, amount=600)
        second_batch = SettlementBatch("B-2", "SRC-A", "BATCH-2", "ETB", ("L-2",))
        second_line = SettlementLine("L-2", "B-2", "SRC-A", "ROW-2",
                                     "payment", 400, "ETB")
        second_eligibility = LineEligibility("L-2", "B-2", "SRC-A", "ETB",
                                             400, "eligible")
        second_evidence = SyntheticEvidenceRecord(
            "ER-2", "SRC-A", "SYNTH-EVIDENCE-2", "synthetic_fixture",
            "PAY-1", 1, "B-2", "L-2", "ETB")
        snapshot = replace(
            base,
            batches=base.batches + (second_batch,),
            lines=base.lines + (second_line,),
            line_eligibilities=base.line_eligibilities + (second_eligibility,),
            evidence_records=base.evidence_records + (second_evidence,),
        )

        first = accept_allocation(
            snapshot,
            propose_allocation(snapshot, request(
                600, allocation_id="A-1", idempotency_key="KEY-1")))
        self.assertTrue(first.accepted, first.findings)

        second_request = request(
            400, batch_id="B-2", line_id="L-2",
            allocation_id="A-2", idempotency_key="KEY-2",
            evidence_assertion=EvidenceAssertion(
                "PAY-1", "B-2", "L-2", "SRC-A", "ETB", 1,
                "SYNTH-EVIDENCE-2"),
        )
        proposal = propose_allocation(first.snapshot, second_request)
        self.assertEqual(proposal.obligation_remaining_before_minor, 400)
        self.assertEqual(proposal.line_remaining_before_minor, 400)
        second = accept_allocation(first.snapshot, proposal)

        self.assertTrue(second.accepted, second.findings)
        self.assertEqual(len(second.snapshot.allocations), 2)
        self.assertEqual(second.obligation_remaining_minor, 0)
        self.assertEqual(second.line_remaining_minor, 0)
        self.assertEqual(
            [(entry.batch_id, entry.line_id, entry.amount_minor)
             for entry in second.snapshot.allocations],
            [("B-1", "L-1", 600), ("B-2", "L-2", 400)],
        )

    def test_two_obligations_allocate_independently_to_two_lines_in_one_batch(self):
        base = fixture()
        second_obligation = PaymentObligation(
            "PAY-2", "SRC-A", "ETB", 500, 500, "eligible", "SYNTH-PAY-2")
        updated_batch = replace(base.batches[0], line_ids=("L-1", "L-2"))
        second_line = SettlementLine("L-2", "B-1", "SRC-A", "ROW-2",
                                     "payment", 500, "ETB")
        second_eligibility = LineEligibility(
            "L-2", "B-1", "SRC-A", "ETB", 500, "eligible")
        second_evidence = SyntheticEvidenceRecord(
            "ER-2", "SRC-A", "SYNTH-EVIDENCE-2", "synthetic_fixture",
            "PAY-2", 1, "B-1", "L-2", "ETB")
        snapshot = replace(
            base,
            obligations=base.obligations + (second_obligation,),
            batches=(updated_batch,),
            lines=base.lines + (second_line,),
            line_eligibilities=base.line_eligibilities + (second_eligibility,),
            evidence_records=base.evidence_records + (second_evidence,),
        )

        first = accept_allocation(
            snapshot,
            propose_allocation(snapshot, request(
                1000, allocation_id="A-1", idempotency_key="KEY-1")))
        self.assertTrue(first.accepted, first.findings)

        second_request = request(
            500, obligation_id="PAY-2", batch_id="B-1", line_id="L-2",
            allocation_id="A-2", idempotency_key="KEY-2",
            evidence_assertion=EvidenceAssertion(
                "PAY-2", "B-1", "L-2", "SRC-A", "ETB", 1,
                "SYNTH-EVIDENCE-2"),
        )
        second = accept_allocation(
            first.snapshot, propose_allocation(first.snapshot, second_request))

        self.assertTrue(second.accepted, second.findings)
        self.assertEqual(len(second.snapshot.allocations), 2)
        self.assertEqual(
            [(entry.obligation_id, entry.batch_id, entry.line_id, entry.amount_minor)
             for entry in second.snapshot.allocations],
            [("PAY-1", "B-1", "L-1", 1000),
             ("PAY-2", "B-1", "L-2", 500)],
        )
        self.assertEqual(second.obligation_remaining_minor, 0)
        self.assertEqual(second.line_remaining_minor, 0)


if __name__ == "__main__":
    unittest.main()
