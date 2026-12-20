<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditEventLogger;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MerchantCreditController extends Controller
{
    private const READ_ROLES = ['owner', 'accountant', 'auditor', 'cashier', 'operator'];
    private const WRITE_ROLES = ['owner', 'accountant'];

    public function index(Request $request): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);

        $organizationId = $request->user()->organization_id;
        $defaultCurrency = $request->user()->organization?->default_currency ?? 'ETB';

        $balances = DB::table('merchant_credit_entries')
            ->select('contact_id', 'currency')
            ->selectRaw("SUM(CASE WHEN entry_type = 'charge' THEN amount_minor WHEN entry_type = 'payment' THEN -amount_minor ELSE 0 END) AS balance_minor")
            ->where('organization_id', $organizationId)
            ->groupBy('contact_id', 'currency');

        $receivables = DB::table('merchant_contacts as contacts')
            ->leftJoinSub($balances, 'balances', function ($join): void {
                $join->on('balances.contact_id', '=', 'contacts.id');
            })
            ->where('contacts.organization_id', $organizationId)
            ->where('contacts.contact_type', 'customer')
            ->where('contacts.is_active', true)
            ->orderBy('contacts.name')
            ->get([
                'contacts.id',
                'contacts.name',
                'contacts.phone',
                'contacts.email',
                'balances.balance_minor',
                'balances.currency',
            ])
            ->map(function (object $row) use ($defaultCurrency): object {
                $row->balance_minor = (int) ($row->balance_minor ?? 0);
                $row->currency = $row->currency ?: $defaultCurrency;
                return $row;
            });

        return response()->json([
            'receivables' => [
                'data' => $receivables,
                'meta' => [
                    'count' => $receivables->count(),
                    'currency_note' => 'Each balance is calculated from recorded charges less recorded payments.',
                ],
            ],
        ]);
    }

    public function entries(Request $request, string $contactId): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);
        $contact = DB::table('merchant_contacts')
            ->where('id', $contactId)
            ->where('organization_id', $request->user()->organization_id)
            ->where('contact_type', 'customer')
            ->first();
        abort_unless($contact, 404, 'Customer not found.');

        $entries = DB::table('merchant_credit_entries')
            ->where('organization_id', $request->user()->organization_id)
            ->where('contact_id', $contactId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(50);

        return response()->json(['contact' => $contact, 'entries' => $entries]);
    }

    public function store(Request $request, string $contactId, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);

        $contact = DB::table('merchant_contacts')
            ->where('id', $contactId)
            ->where('organization_id', $request->user()->organization_id)
            ->where('contact_type', 'customer')
            ->where('is_active', true)
            ->first();
        abort_unless($contact, 404, 'Active customer not found.');

        $data = $request->validate([
            'type' => ['required', 'in:charge,payment'],
            'amount_minor' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'reference' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $id = (string) Str::uuid();
        DB::table('merchant_credit_entries')->insert([
            'id' => $id,
            'organization_id' => $request->user()->organization_id,
            'contact_id' => $contactId,
            'entry_type' => $data['type'],
            'amount_minor' => $data['amount_minor'],
            'currency' => $data['currency'],
            'reference' => isset($data['reference']) ? trim($data['reference']) : null,
            'description' => isset($data['description']) ? trim($data['description']) : null,
            'created_by' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'merchant.receivable.entry.created', 'merchant_credit_entry', $id, [
            'contact_id' => $contactId,
            'entry_type' => $data['type'],
            'amount_minor' => $data['amount_minor'],
            'currency' => $data['currency'],
        ]);

        return response()->json([
            'message' => 'Customer '.($data['type'] === 'charge' ? 'charge' : 'payment').' recorded.',
            'entry' => DB::table('merchant_credit_entries')->where('id', $id)->first(),
        ], 201);
    }

    private function requireRole(Request $request, array $roles): void
    {
        abort_unless(in_array($request->user()->role, $roles, true), 403, 'Your role cannot access customer receivables.');
    }
}
