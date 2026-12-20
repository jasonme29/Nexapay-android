<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditEventLogger;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LinkedAccountController extends Controller
{
    private const PROVIDERS = [
        'cbe' => ['name' => 'Commercial Bank of Ethiopia', 'integration_status' => 'unavailable'],
        'telebirr' => ['name' => 'telebirr', 'integration_status' => 'unavailable'],
        'mpesa' => ['name' => 'M-PESA', 'integration_status' => 'unavailable'],
        'awash' => ['name' => 'Awash Bank', 'integration_status' => 'unavailable'],
        'dashen' => ['name' => 'Dashen Bank', 'integration_status' => 'unavailable'],
    ];

    public function index(Request $request): JsonResponse
    {
        $accounts = DB::table('linked_financial_accounts')
            ->where('organization_id', $request->user()->organization_id)
            ->where('user_id', $request->user()->id)
            ->whereNull('revoked_at')
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'accounts' => $accounts,
            'aggregation_notice' => 'Balances remain held by each provider. NEXAPAY does not hold or pool these funds.',
        ]);
    }

    public function summary(Request $request): JsonResponse
    {
        $accounts = DB::table('linked_financial_accounts')
            ->where('organization_id', $request->user()->organization_id)
            ->where('user_id', $request->user()->id)
            ->whereNull('revoked_at')
            ->get(['id', 'provider_code', 'account_label', 'currency', 'balance_minor', 'balance_status', 'last_synced_at']);

        $currencies = [];
        foreach ($accounts->groupBy('currency') as $currency => $rows) {
            $current = $rows->filter(fn (object $row): bool =>
                $row->balance_status === 'current' && $row->balance_minor !== null && $row->last_synced_at !== null
            );
            $currencies[] = [
                'currency' => $currency,
                'current_balance_minor' => (int) $current->sum('balance_minor'),
                'current_account_count' => $current->count(),
                'delayed_account_count' => $rows->where('balance_status', 'delayed')->count(),
                'estimated_account_count' => $rows->where('balance_status', 'estimated')->count(),
                'unavailable_account_count' => $rows->filter(fn (object $row): bool =>
                    !in_array($row->balance_status, ['current', 'delayed', 'estimated'], true)
                    || $row->balance_minor === null
                    || $row->last_synced_at === null
                )->count(),
                'latest_current_balance_at' => $current->max('last_synced_at'),
            ];
        }

        return response()->json([
            'currencies' => $currencies,
            'account_count' => $accounts->count(),
            'aggregation_notice' => 'Only provider-confirmed current balances are included. Delayed, estimated and unavailable balances are excluded. Funds remain held by each provider and are not pooled by NEXAPAY.',
            'provider_data_access' => 'A certified provider integration and customer authorization are required before live balance data can be retrieved.',
        ]);
    }

    public function providers(): JsonResponse
    {
        $providers = [];
        foreach (self::PROVIDERS as $code => $provider) {
            $providers[] = [
                'code' => $code,
                'name' => $provider['name'],
                'integration_status' => $provider['integration_status'],
                'account_data_available' => false,
                'connection_method' => 'provider_authorization_required',
            ];
        }

        return response()->json(['providers' => $providers]);
    }

    public function requestConnection(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $data = $request->validate([
            'provider_code' => ['required', 'string', 'in:cbe,telebirr,mpesa,awash,dashen'],
            'account_label' => ['required', 'string', 'max:120'],
            'masked_identifier' => ['nullable', 'string', 'max:64', 'regex:/^[*Xx0-9 -]+$/'],
            'consent_scopes' => ['required', 'array', 'min:1', 'max:5'],
            'consent_scopes.*' => ['required', 'string', 'in:account_profile,balance_read,transaction_read'],
        ]);

        $provider = self::PROVIDERS[$data['provider_code']];
        $id = (string) Str::uuid();
        DB::table('linked_financial_accounts')->insert([
            'id' => $id,
            'organization_id' => $request->user()->organization_id,
            'user_id' => $request->user()->id,
            'provider_code' => $data['provider_code'],
            'account_label' => trim($data['account_label']),
            'masked_identifier' => $data['masked_identifier'] ?? null,
            'consent_scopes' => json_encode(array_values(array_unique($data['consent_scopes']))),
            'status' => 'awaiting_provider_authorization',
            'integration_status' => $provider['integration_status'],
            'consented_at' => now(),
            'balance_status' => 'unavailable',
            'currency' => 'ETB',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'universal_money.connection_requested', 'linked_financial_account', $id, [
            'provider_code' => $data['provider_code'],
            'status' => 'awaiting_provider_authorization',
        ]);

        return response()->json([
            'message' => 'Connection request recorded. Provider authorization and a certified integration are still required; no account data has been accessed.',
            'account' => DB::table('linked_financial_accounts')->where('id', $id)->first(),
        ], 202);
    }

    public function revoke(Request $request, string $accountId, AuditEventLogger $audit): JsonResponse
    {
        $updated = DB::table('linked_financial_accounts')
            ->where('id', $accountId)
            ->where('organization_id', $request->user()->organization_id)
            ->where('user_id', $request->user()->id)
            ->whereNull('revoked_at')
            ->update([
                'status' => 'revoked',
                'revoked_at' => now(),
                'updated_at' => now(),
            ]);

        abort_unless($updated === 1, 404, 'Linked account not found.');

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'universal_money.consent_revoked', 'linked_financial_account', $accountId, []);
        return response()->json(['message' => 'Connection request revoked.']);
    }
}
