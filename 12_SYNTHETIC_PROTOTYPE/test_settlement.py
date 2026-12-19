import unittest

from settlement_models import DeclaredBatchEquation, SettlementBatch, SettlementLine
from settlement_validation import validate_settlements


def batch(batch_id="B-1", namespace="SRC-A", reference="BATCH-1",
          currency="ETB", line_ids=("L-1",), gross=None, fee=None,
          adjustment=None, net=None):
    return SettlementBatch(
        batch_id, namespace, reference, currency, line_ids,
        gross, fee, adjustment, net
    )


def line(line_id="L-1", batch_id="B-1", namespace="SRC-A",
         reference="ROW-1", kind="payment", amount=1000,
         currency="ETB", transaction_reference=None):
    return SettlementLine(
        line_id, batch_id, namespace, reference, kind, amount,
        currency, transaction_reference
    )


class SettlementModelTests(unittest.TestCase):
    def test_batch_and_multiple_lines_are_immutable_and_preserved(self):
        b = batch(line_ids=("L-1", "L-2"))
        rows = [line(), line("L-2", reference="ROW-2", amount=250)]
        result = validate_settlements([b], rows)
        self.assertEqual(len(result.batches), 1)
        self.assertEqual(len(result.lines), 2)
        self.assertTrue(result.is_valid)

    def test_batch_currency_is_normalized(self):
        self.assertEqual(batch(currency="etb").currency, "ETB")

    def test_line_currency_is_normalized(self):
        self.assertEqual(line(currency="etb").currency, "ETB")

    def test_bool_amount_rejected(self):
        with self.assertRaises(TypeError):
            line(amount=True)

    def test_float_amount_rejected(self):
        with self.assertRaises(TypeError):
            line(amount=1.5)

    def test_negative_amount_rejected(self):
        with self.assertRaises(ValueError):
            line(amount=-1)

    def test_zero_amount_is_valid(self):
        self.assertEqual(line(amount=0).amount_minor, 0)

    def test_large_integer_is_preserved_exactly(self):
        value = 10**40 + 7
        self.assertEqual(line(amount=value).amount_minor, value)

    def test_malformed_currency_rejected(self):
        with self.assertRaises(ValueError):
            line(currency="ET1")

    def test_invalid_line_type_rejected(self):
        with self.assertRaises(ValueError):
            line(kind="settlement")

    def test_unordered_line_id_collection_is_rejected(self):
        with self.assertRaises(TypeError):
            batch(line_ids={"L-1", "L-2"})

    def test_empty_ids_rejected(self):
        with self.assertRaises(ValueError):
            line(line_id=" ")


class SettlementValidationTests(unittest.TestCase):

    def test_none_collection_returns_controlled_error(self):
        result = validate_settlements(None, [])
        self.assertFalse(result.is_valid)
        self.assertTrue(any(f.code == "invalid_input_collection" for f in result.findings))

    def test_non_iterable_collection_returns_controlled_error(self):
        result = validate_settlements(7, [])
        self.assertTrue(any(f.code == "invalid_input_collection" for f in result.findings))

    def test_string_and_mapping_collections_are_rejected(self):
        for value in ("not-a-collection", {"batch": "value"}):
            with self.subTest(value=type(value).__name__):
                result = validate_settlements(value, [])
                self.assertTrue(any(f.code == "invalid_input_collection" for f in result.findings))

    def test_wrong_collection_elements_are_reported_without_crashing(self):
        result = validate_settlements([batch(), None, object()], [line(), "bad"])
        self.assertFalse(result.is_valid)
        self.assertEqual(len(result.batches), 1)
        self.assertEqual(len(result.lines), 1)
        self.assertEqual(sum(f.code == "invalid_input_element" for f in result.findings), 3)

    def test_invalid_declared_equation_elements_are_reported(self):
        result = validate_settlements([batch()], [line()], [object()])
        self.assertTrue(any(f.code == "invalid_input_element" for f in result.findings))

    def test_same_line_reference_in_different_namespaces_is_distinct(self):
        result = validate_settlements(
            [batch(), batch("B-2", "SRC-B", "BATCH-1", line_ids=("L-2",))],
            [line(), line("L-2", "B-2", "SRC-B")]
        )
        self.assertFalse(any(f.code == "duplicate_source_line_identity" for f in result.findings))

    def test_duplicate_line_identity_same_scope_is_reviewed_and_preserved(self):
        result = validate_settlements(
            [batch(line_ids=("L-1", "L-2"))],
            [line(), line("L-2")]
        )
        self.assertEqual(len(result.lines), 2)
        self.assertTrue(any(f.code == "duplicate_source_line_identity" for f in result.findings))

    def test_same_line_reference_in_different_batches_is_reviewed_not_merged(self):
        result = validate_settlements(
            [batch(), batch("B-2", reference="BATCH-2", line_ids=("L-2",))],
            [line(), line("L-2", "B-2")]
        )
        self.assertEqual(len(result.lines), 2)
        self.assertTrue(any(f.code == "source_line_reference_reused_across_batches" for f in result.findings))

    def test_same_batch_reference_in_different_namespaces_is_distinct(self):
        result = validate_settlements(
            [batch(), batch("B-2", "SRC-B", "BATCH-1", line_ids=())], []
        )
        self.assertFalse(any(f.code == "duplicate_source_batch_identity" for f in result.findings))

    def test_duplicate_batch_identity_same_namespace_is_reviewed(self):
        result = validate_settlements(
            [batch(), batch("B-2", reference="BATCH-1", line_ids=())], []
        )
        self.assertTrue(any(f.code == "duplicate_source_batch_identity" for f in result.findings))

    def test_missing_parent_batch_is_error(self):
        result = validate_settlements([], [line(batch_id="MISSING")])
        self.assertFalse(result.is_valid)
        self.assertTrue(any(f.code == "line_parent_batch_missing" for f in result.findings))

    def test_review_findings_are_distinguished_from_structural_errors(self):
        result = validate_settlements(
            [batch(currency="ETB")], [line(currency="USD")]
        )
        self.assertTrue(result.is_valid)
        self.assertFalse(result.has_errors)
        self.assertTrue(result.requires_review)

    def test_batch_currency_mismatch_is_review_finding(self):
        result = validate_settlements([batch(currency="ETB")], [line(currency="USD")])
        self.assertTrue(any(f.code == "line_currency_mismatch" for f in result.findings))

    def test_namespace_mismatch_is_error(self):
        result = validate_settlements([batch()], [line(namespace="OTHER")])
        self.assertFalse(result.is_valid)
        self.assertTrue(any(f.code == "line_namespace_mismatch" for f in result.findings))

    def test_listed_line_missing_is_error(self):
        result = validate_settlements([batch()], [])
        self.assertFalse(result.is_valid)
        self.assertTrue(any(f.code == "listed_line_missing" for f in result.findings))

    def test_line_not_listed_by_parent_is_review_finding(self):
        result = validate_settlements([batch(line_ids=())], [line()])
        self.assertTrue(any(f.code == "line_not_listed_by_parent" for f in result.findings))

    def test_listed_line_validation_handles_duplicate_observations(self):
        result = validate_settlements(
            [batch(line_ids=("L-1",))],
            [line(), line("L-1", amount=1200)]
        )
        self.assertEqual(len(result.lines), 2)
        self.assertTrue(any(f.code == "duplicate_internal_line_id" for f in result.findings))

    def test_listed_line_with_wrong_parent_is_reported_without_crash(self):
        result = validate_settlements(
            [batch(line_ids=("L-1",))],
            [line(line_id="L-1", batch_id="B-OTHER")]
        )
        self.assertTrue(any(f.code == "listed_line_parent_mismatch" for f in result.findings))

    def test_duplicate_internal_ids_are_not_discarded(self):
        result = validate_settlements(
            [batch(), batch(line_ids=())], [line(), line()]
        )
        self.assertEqual(len(result.batches), 2)
        self.assertEqual(len(result.lines), 2)
        self.assertTrue(any(f.code == "duplicate_internal_batch_id" for f in result.findings))
        self.assertTrue(any(f.code == "duplicate_internal_line_id" for f in result.findings))

    def test_reported_totals_without_equation_are_not_evaluated(self):
        result = validate_settlements(
            [batch(gross=1000, fee=20, adjustment=0, net=980)], [line()]
        )
        self.assertTrue(any(f.code == "reported_totals_not_evaluated" for f in result.findings))

    def test_explicit_balanced_fixture_equation_passes(self):
        b = batch(gross=1000, fee=20, adjustment=0, net=980)
        equation = DeclaredBatchEquation("B-1", 1, -1, 1, -1)
        result = validate_settlements([b], [line()], [equation])
        self.assertTrue(any(f.code == "declared_equation_balanced" for f in result.findings))

    def test_explicit_unbalanced_fixture_equation_reports_variance(self):
        b = batch(gross=1000, fee=20, adjustment=0, net=970)
        equation = DeclaredBatchEquation("B-1", 1, -1, 1, -1)
        result = validate_settlements([b], [line()], [equation])
        self.assertTrue(any(f.code == "declared_equation_variance" for f in result.findings))

    def test_equation_with_missing_component_is_not_evaluated(self):
        equation = DeclaredBatchEquation("B-1", 1, -1, 1, -1)
        result = validate_settlements([batch(gross=1000)], [line()], [equation])
        self.assertTrue(any(f.code == "equation_components_incomplete" for f in result.findings))

    def test_transaction_reference_is_retained_without_payment_link(self):
        row = line(transaction_reference="SYNTH-TXN-77")
        result = validate_settlements([batch()], [row])
        self.assertEqual(result.lines[0].transaction_reference, "SYNTH-TXN-77")
        self.assertFalse(hasattr(result.lines[0], "payment_id"))

    def test_empty_inputs_return_empty_valid_result(self):
        result = validate_settlements([], [])
        self.assertEqual(result.batches, ())
        self.assertEqual(result.lines, ())
        self.assertEqual(result.findings, ())
        self.assertTrue(result.is_valid)

    def test_result_and_findings_are_order_independent(self):
        b1 = batch(line_ids=("L-1",))
        b2 = batch("B-2", "SRC-B", "BATCH-2", line_ids=("L-2",))
        l1 = line()
        l2 = line("L-2", "B-2", "SRC-B", reference="ROW-2")
        first = validate_settlements([b1, b2], [l1, l2])
        second = validate_settlements([b2, b1], [l2, l1])
        self.assertEqual(first, second)

    def test_duplicate_observations_are_preserved(self):
        rows = [line(), line("L-2")]
        result = validate_settlements([batch(line_ids=("L-1", "L-2"))], rows)
        self.assertEqual(set(item.line_id for item in result.lines), {"L-1", "L-2"})

    def test_duplicate_internal_id_findings_are_input_order_independent(self):
        first_batch = batch(line_ids=("L-1",))
        second_batch = batch(line_ids=())
        rows = [line()]
        self.assertEqual(
            validate_settlements([first_batch, second_batch], rows),
            validate_settlements([second_batch, first_batch], rows),
        )

    def test_line_reference_does_not_create_allocation(self):
        result = validate_settlements(
            [batch()], [line(transaction_reference="SYNTH-PAY-1")]
        )
        self.assertFalse(hasattr(result, "allocations"))


    def test_exact_builtin_empty_tuple_and_list_are_accepted(self):
        result = validate_settlements((), [], ())
        self.assertTrue(result.is_valid)
        self.assertEqual(result.batches, ())
        self.assertEqual(result.lines, ())

    def test_exact_builtin_tuple_and_list_are_accepted_at_one_element(self):
        result = validate_settlements((batch(),), [line()])
        self.assertTrue(result.is_valid)
        self.assertEqual(len(result.batches), 1)
        self.assertEqual(len(result.lines), 1)

    def test_each_collection_accepts_exactly_10000_elements(self):
        many_batches = [batch(f"B-{i}", reference=f"BR-{i}", line_ids=()) for i in range(10_000)]
        many_lines = [line(f"L-{i}", batch_id="NO-PARENT", reference=f"ROW-{i}") for i in range(10_000)]
        many_equations = [DeclaredBatchEquation(f"MISSING-{i}", 1, -1, 1, -1) for i in range(10_000)]
        self.assertEqual(len(validate_settlements(many_batches, []).batches), 10_000)
        self.assertEqual(len(validate_settlements([], many_lines).lines), 10_000)
        self.assertEqual(len(validate_settlements([], [], many_equations).findings), 10_000)

    def test_oversized_collections_are_rejected_whole_without_partial_records(self):
        cases = (
            ("batches", [batch()] * 10_001, [], ()),
            ("lines", [], [line()] * 10_001, ()),
            ("declared_equations", [], [], [DeclaredBatchEquation("B-1", 1, -1, 1, -1)] * 10_001),
        )
        for label, batches, lines, equations in cases:
            with self.subTest(collection=label):
                result = validate_settlements(batches, lines, equations)
                findings = [f for f in result.findings if f.code == "input_collection_too_large"]
                self.assertEqual(len(findings), 1)
                self.assertEqual(findings[0].entity_id, label)
                self.assertEqual(result.batches, ())
                self.assertEqual(result.lines, ())

    def test_arbitrary_iterables_and_subclasses_are_rejected_without_iteration(self):
        class CustomIterable:
            def __iter__(self):
                raise AssertionError("unsupported input must not be traversed")
        class TupleSubclass(tuple):
            pass
        class ListSubclass(list):
            pass
        values = (
            iter([batch()]), (item for item in [batch()]), {batch()},
            {"batch": batch()}, "text", b"bytes", bytearray(b"x"),
            CustomIterable(), TupleSubclass((batch(),)), ListSubclass([batch()]),
        )
        for value in values:
            with self.subTest(value=type(value).__name__):
                result = validate_settlements(value, [])
                self.assertTrue(any(f.code == "invalid_input_collection" for f in result.findings))
                self.assertEqual(result.batches, ())

    def test_bytes_and_bytearray_lines_and_equations_are_rejected(self):
        for value in (b"x", bytearray(b"x")):
            result = validate_settlements([], value, value)
            self.assertEqual(sum(f.code == "invalid_input_collection" for f in result.findings), 2)

    def test_oversized_collection_finding_is_stable(self):
        oversized = [batch()] * 10_001
        first = validate_settlements(oversized, [])
        second = validate_settlements(oversized, [])
        self.assertEqual(first, second)
        self.assertEqual(first.batches, ())



class P43AdversarialSettlementElementTests(unittest.TestCase):
    class HostileClassValue:
        calls = 0
        @property
        def __class__(self):
            type(self).calls += 1
            raise AssertionError("hostile element __class__ property executed")

    class HostileTuple(tuple):
        iterations = 0
        def __iter__(self):
            type(self).iterations += 1
            raise AssertionError("hostile inner tuple iteration executed")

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
        class HostileModel(base):
            reads = 0
            def __getattribute__(self, name):
                type(self).reads += 1
                raise AssertionError("hostile model attribute read")
        return HostileModel

    def test_unrelated_hostile_class_values_are_rejected_without_isinstance(self):
        self.HostileClassValue.calls = 0
        hostile = self.HostileClassValue()
        result = validate_settlements([hostile], [hostile], [hostile])
        self.assertEqual(sum(f.code == "invalid_input_element" for f in result.findings), 3)
        self.assertEqual(self.HostileClassValue.calls, 0)

    def test_model_subclasses_are_rejected_before_attribute_reads(self):
        for collection, model in (
            ("batch", SettlementBatch),
            ("line", SettlementLine),
            ("equation", DeclaredBatchEquation),
        ):
            with self.subTest(collection=collection):
                hostile_type = self._hostile_subclass(model)
                hostile = object.__new__(hostile_type)
                hostile_type.reads = 0
                if collection == "batch":
                    result = validate_settlements([hostile], [])
                elif collection == "line":
                    result = validate_settlements([], [hostile])
                else:
                    result = validate_settlements([], [], [hostile])
                self.assertTrue(any(f.code == "invalid_input_element" for f in result.findings))
                self.assertEqual(hostile_type.reads, 0)

    def test_corrupted_batch_fields_are_rejected_before_hashing_or_iteration(self):
        cases = (
            ("batch_id", []),
            ("source_namespace", object()),
            ("source_batch_reference", self.HostileString("REF")),
            ("currency", self.HostileString("ETB")),
            ("reported_gross_minor", True),
            ("reported_fee_minor", -1),
            ("reported_adjustment_minor", 1.5),
            ("reported_net_minor", "100"),
        )
        for field, value in cases:
            with self.subTest(field=field):
                item = batch()
                self.HostileString.calls = 0
                object.__setattr__(item, field, value)
                result = validate_settlements([item], [])
                self.assertTrue(any(f.code == "invalid_input_element" for f in result.findings))
                self.assertEqual(result.batches, ())
                self.assertEqual(self.HostileString.calls, 0)

    def test_batch_line_ids_require_exact_tuple_and_exact_text(self):
        item = batch()
        self.HostileTuple.iterations = 0
        hostile = tuple.__new__(self.HostileTuple, ("L-1",))
        object.__setattr__(item, "line_ids", hostile)
        result = validate_settlements([item], [])
        self.assertTrue(any(f.code == "invalid_input_element" for f in result.findings))
        self.assertEqual(self.HostileTuple.iterations, 0)

        item = batch()
        object.__setattr__(item, "line_ids", ("L-1", self.HostileString("L-2")))
        self.HostileString.calls = 0
        result = validate_settlements([item], [])
        self.assertTrue(any(f.code == "invalid_input_element" for f in result.findings))
        self.assertEqual(self.HostileString.calls, 0)

    def test_corrupted_line_fields_are_rejected_before_comparison_or_sorting(self):
        cases = (
            ("line_id", []),
            ("batch_id", self.HostileString("B-1")),
            ("source_namespace", object()),
            ("source_line_reference", self.HostileString("ROW")),
            ("line_type", self.HostileString("payment")),
            ("amount_minor", True),
            ("currency", self.HostileString("ETB")),
            ("transaction_reference", object()),
        )
        for field, value in cases:
            with self.subTest(field=field):
                item = line()
                self.HostileString.calls = 0
                object.__setattr__(item, field, value)
                result = validate_settlements([], [item])
                self.assertTrue(any(f.code == "invalid_input_element" for f in result.findings))
                self.assertEqual(result.lines, ())
                self.assertEqual(self.HostileString.calls, 0)

    def test_corrupted_equation_fields_are_rejected_before_arithmetic(self):
        cases = (
            ("batch_id", []),
            ("gross_sign", True),
            ("fee_sign", 1.5),
            ("adjustment_sign", "1"),
            ("net_sign", -2),
        )
        for field, value in cases:
            with self.subTest(field=field):
                item = DeclaredBatchEquation("B-1", 1, -1, 1, -1)
                object.__setattr__(item, field, value)
                result = validate_settlements([], [], [item])
                self.assertTrue(any(f.code == "invalid_input_element" for f in result.findings))
                self.assertEqual(result.findings[0].code, "invalid_input_element")




class P49SettlementConstructorRuntimeTests(unittest.TestCase):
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

    def test_string_subclasses_rejected_before_text_or_currency_methods(self):
        self.HostileString.calls = 0
        with self.assertRaises(ValueError):
            batch(batch_id=self.HostileString("B-1"))
        with self.assertRaises(ValueError):
            batch(currency=self.HostileString("ETB"))
        with self.assertRaises(ValueError):
            line(kind=self.HostileString("payment"))
        self.assertEqual(self.HostileString.calls, 0)

    def test_integer_subclasses_rejected_before_comparison(self):
        self.HostileInt.calls = 0
        with self.assertRaises(TypeError):
            line(amount=self.HostileInt(10))
        with self.assertRaises(TypeError):
            batch(gross=self.HostileInt(10))
        with self.assertRaises(ValueError):
            DeclaredBatchEquation("B-1", self.HostileInt(1), -1, 1, -1)
        self.assertEqual(self.HostileInt.calls, 0)

    def test_line_id_container_subclasses_rejected_before_iteration(self):
        self.HostileList.calls = 0
        self.HostileTuple.calls = 0
        with self.assertRaises(TypeError):
            batch(line_ids=self.HostileList(["L-1"]))
        with self.assertRaises(TypeError):
            batch(line_ids=self.HostileTuple(("L-1",)))
        self.assertEqual(self.HostileList.calls, 0)
        self.assertEqual(self.HostileTuple.calls, 0)

    def test_exact_builtin_list_still_normalizes_to_tuple(self):
        item = batch(line_ids=["L-1", "L-2"])
        self.assertEqual(item.line_ids, ("L-1", "L-2"))
        self.assertIs(type(item.line_ids), tuple)


if __name__ == "__main__":
    unittest.main()
