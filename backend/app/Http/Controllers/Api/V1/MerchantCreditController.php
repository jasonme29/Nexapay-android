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
    private const READ_ROLES = ['owner', 'accountant', 'auditor'];
    private const WRITE_ROLES = ['owner', 'accountant'];

    public function index(Request $request): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);
        $rows = DB::table('merchant_contacts as c')
            ->leftJoin('merchant_credit_entries as e', function ($join) use ($request): void {
                $join->on('e.contact_id', '=', 'c.id')->on('e.organization_id', '=', 'c.organization_id');
            })
            ->where('c.organization_id', $request->user()->organization_id)
            ->where('c.contact_type', 'customer')
            ->where('c.is_active', true)
            ->select('c.id', 'c.name', 'c.phone', 'c.email',
                DB::raw("COALESCE(SUM(CASE WHEN e.entry_type = 'charge' THEN e.amount_minor WHEN e.entry_type = 'payment' THEN -e.amount_minor ELSE 0 END), 0) as balance_minor"),
                DB::raw("COALESCE(MAX(e.currency), 'ETB') as currency"))
            ->groupBy('c.id', 'c.name', 'c.phone', 'c.email')
            ->orderBy('c.name')
            ->paginate(25);

        return response()->json(['receivables' => $rows]);
    }

    public function entries(Request $request, string $contactId): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);
        $this->customer($request, $contactId);
        $entries = DB::table('merchant_credit_entries')
            ->where('organization_id', $request->user()->organization_id)
            ->where('contact_id', $contactId)
            ->orderByDesc('created_at')
            ->paginate(50);

        return response()->json(['entries' => $entries]);
    }

    public function store(Request $request, string $contactId, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);
        $this->customer($request, $contactId);
        $data = $request->validate([
            'type' => ['required', 'in:charge,payment'],
            'amount_minor' => ['required', 'integer', 'min:1', 'max:9000000000000'],
            'currency' => ['sometimes', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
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
            'currency' => $data['currency'] ?? 'ETB',
            'reference' => $data['reference'] ?? null,
            'description' => $data['description'] ?? null,
            'created_by' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $audit->record($request, $request->user()->organization_id, $request->user()->id,
            'merchant.credit_entry.created', 'merchant_credit_entry', $id, [
                'entry_type' => $data['type'],
                'currency' => $data['currency'] ?? 'ETB',
            ]);

        return response()->json([
            'message' => 'Merchant receivable entry recorded.',
            'entry' => DB::table('merchant_credit_entries')->where('id', $id)->first(),
        ], 201);
    }

    private function customer(Request $request, string $contactId): object
    {
        $contact = DB::table('merchant_contacts')
            ->where('id', $contactId)
            ->where('organization_id', $request->user()->organization_id)
            ->where('contact_type', 'customer')
            ->where('is_active', true)
            ->first();
        abort_unless($contact, 404, 'Active customer not found.');
        return $contact;
    }

    private function requireRole(Request $request, array $roles): void
    {
        abort_unless(in_array($request->user()->role, $roles, true), 403, 'Your role cannot access customer receivables.');
    }
}
