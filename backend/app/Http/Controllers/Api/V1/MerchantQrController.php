<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditEventLogger;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MerchantQrController extends Controller
{
    private const READ_ROLES = ['owner', 'accountant', 'auditor', 'cashier', 'operator'];
    private const WRITE_ROLES = ['owner', 'accountant'];

    public function index(Request $request): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);

        $rows = DB::table('merchant_qr_codes')
            ->where('organization_id', $request->user()->organization_id)
            ->orderByDesc('created_at')
            ->paginate(25);

        $rows->getCollection()->transform(fn (object $row): array => $this->present($row));

        return response()->json(['qr_codes' => $rows]);
    }

    public function store(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);

        $data = $request->validate([
            'amount_minor' => ['nullable', 'integer', 'min:1', 'max:999999999999'],
            'currency' => ['nullable', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'reference' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:200'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $organization = $request->user()->organization;
        abort_unless($organization && $organization->status === 'active', 403, 'Active organization required.');

        $id = (string) Str::uuid();
        $now = now();
        DB::table('merchant_qr_codes')->insert([
            'id' => $id,
            'organization_id' => $organization->id,
            'created_by' => $request->user()->id,
            'code_reference' => 'NQ-'.Str::upper(Str::random(12)),
            'amount_minor' => $data['amount_minor'] ?? null,
            'currency' => $data['currency'] ?? $organization->default_currency,
            'reference' => isset($data['reference']) ? trim($data['reference']) : null,
            'description' => isset($data['description']) ? trim($data['description']) : null,
            'expires_at' => isset($data['expires_at']) ? \\Illuminate\\Support\\Carbon::parse($data['expires_at']) : null,
            'revoked_at' => null,
            'scan_count' => 0,
            'last_scanned_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $row = DB::table('merchant_qr_codes')->where('id', $id)->first();
        $audit->record($request, $organization->id, $request->user()->id, 'merchant.qr.created', 'merchant_qr_code', $id, [
            'amount_minor' => $row->amount_minor,
            'currency' => $row->currency,
            'fixed_amount' => $row->amount_minor !== null,
        ]);

        return response()->json(['message' => 'NEXAPAY merchant QR request created.', 'qr_code' => $this->present($row)], 201);
    }

    public function resolve(Request $request): JsonResponse
    {
        $data = $request->validate([
            'payload' => ['required', 'string', 'max:180'],
        ]);

        if (!preg_match('/^NEXAPAYQR1:([0-9a-f-]{36}):([a-f0-9]{64})$/D', $data['payload'], $matches)) {
            return response()->json(['message' => 'This QR payload is not a supported NEXAPAY merchant request.'], 422);
        }

        $id = $matches[1];
        $signature = $matches[2];
        $row = DB::table('merchant_qr_codes')->where('id', $id)->first();
        abort_unless($row, 404, 'QR request not found.');

        $expected = $this->signature($row->id, $row->organization_id);
        abort_unless(hash_equals($expected, $signature), 422, 'QR signature is invalid.');

        abort_if($row->revoked_at !== null, 410, 'This QR request has been revoked.');
        abort_if($row->expires_at !== null && now()->greaterThanOrEqualTo($row->expires_at), 410, 'This QR request has expired.');

        $organization = DB::table('organizations')
            ->where('id', $row->organization_id)
            ->where('status', 'active')
            ->first();
        abort_unless($organization, 410, 'This merchant is not currently active.');

        DB::table('merchant_qr_codes')->where('id', $row->id)->increment('scan_count', 1, [
            'last_scanned_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'merchant' => [
                'organization_id' => $organization->id,
                'display_name' => $organization->display_name,
                'country_code' => $organization->country_code,
            ],
            'request' => [
                'id' => $row->id,
                'reference' => $row->reference,
                'description' => $row->description,
                'amount_minor' => $row->amount_minor === null ? null : (int) $row->amount_minor,
                'currency' => $row->currency,
                'expires_at' => $row->expires_at,
            ],
            'payment_initiation_available' => false,
            'notice' => 'This is a NEXAPAY payment request QR, not a national interoperable QR. No payment has been initiated or executed.',
        ]);
    }

    public function revoke(Request $request, string $qrId, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);

        $row = DB::table('merchant_qr_codes')
            ->where('id', $qrId)
            ->where('organization_id', $request->user()->organization_id)
            ->first();
        abort_unless($row, 404, 'QR request not found.');
        abort_if($row->revoked_at !== null, 409, 'QR request is already revoked.');

        DB::table('merchant_qr_codes')
            ->where('id', $qrId)
            ->where('organization_id', $request->user()->organization_id)
            ->update(['revoked_at' => now(), 'updated_at' => now()]);

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'merchant.qr.revoked', 'merchant_qr_code', $qrId, [
            'code_reference' => $row->code_reference,
        ]);

        return response()->json(['message' => 'QR request revoked.']);
    }

    private function present(object $row): array
    {
        return [
            'id' => $row->id,
            'code_reference' => $row->code_reference,
            'amount_minor' => $row->amount_minor === null ? null : (int) $row->amount_minor,
            'currency' => $row->currency,
            'reference' => $row->reference,
            'description' => $row->description,
            'expires_at' => $row->expires_at,
            'revoked_at' => $row->revoked_at,
            'scan_count' => (int) $row->scan_count,
            'last_scanned_at' => $row->last_scanned_at,
            'status' => $row->revoked_at !== null ? 'revoked'
                : (($row->expires_at !== null && now()->greaterThanOrEqualTo($row->expires_at)) ? 'expired' : 'active'),
            'payload' => 'NEXAPAYQR1:'.$row->id.':'.$this->signature($row->id, $row->organization_id),
        ];
    }

    private function signature(string $id, string $organizationId): string
    {
        return hash_hmac('sha256', $id.'|'.$organizationId, (string) config('app.key'));
    }

    private function requireRole(Request $request, array $roles): void
    {
        abort_unless(in_array($request->user()->role, $roles, true), 403, 'Your role cannot access merchant QR tools.');
    }
}
