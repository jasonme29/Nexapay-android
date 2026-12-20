<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DeviceActivationController extends Controller
{
    public function issue(Request $request): JsonResponse
    {
        $actor = $request->user();
        abort_unless($actor->role === 'owner' && $actor->status === 'active' && $actor->organization?->status === 'active', 403, 'Only an active organization owner can issue device activation codes.');

        $data = $request->validate([
            'user_id' => ['required', 'uuid'],
            'device_name' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        $target = User::query()
            ->where('organization_id', $actor->organization_id)
            ->where('id', $data['user_id'])
            ->where('status', 'active')
            ->firstOrFail();

        $plainCode = Str::random(48);
        $now = now();

        DB::table('device_activation_codes')
            ->where('organization_id', $actor->organization_id)
            ->where('user_id', $target->id)
            ->whereNull('used_at')
            ->update(['used_at' => $now, 'updated_at' => $now]);

        DB::table('device_activation_codes')->insert([
            'id' => (string) Str::uuid(),
            'organization_id' => $actor->organization_id,
            'user_id' => $target->id,
            'created_by' => $actor->id,
            'token_hash' => hash('sha256', $plainCode),
            'device_name' => trim($data['device_name']),
            'expires_at' => $now->copy()->addMinutes(10),
            'used_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return response()->json([
            'activation_code' => $plainCode,
            'expires_at' => $now->copy()->addMinutes(10)->toIso8601String(),
            'user' => ['id' => $target->id, 'name' => $target->name, 'email' => $target->email],
            'notice' => 'Share this one-time code securely. It expires in 10 minutes and can be used once.',
        ], 201);
    }

    public function redeem(Request $request): JsonResponse
    {
        $data = $request->validate([
            'activation_code' => ['required', 'string', 'size:48'],
            'device_name' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        $record = DB::table('device_activation_codes')
            ->where('token_hash', hash('sha256', $data['activation_code']))
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();

        abort_unless($record, 422, 'Activation code is invalid, expired, or already used.');

        return DB::transaction(function () use ($record, $data): JsonResponse {
            $claimed = DB::table('device_activation_codes')
                ->where('id', $record->id)
                ->whereNull('used_at')
                ->where('expires_at', '>', now())
                ->update(['used_at' => now(), 'updated_at' => now()]);

            abort_unless($claimed === 1, 422, 'Activation code has already been used.');

            $user = User::query()
                ->where('id', $record->user_id)
                ->where('organization_id', $record->organization_id)
                ->where('status', 'active')
                ->whereHas('organization', fn ($query) => $query->where('status', 'active'))
                ->firstOrFail();

            $token = $user->createToken('NEXAPAY Android - '.trim($data['device_name']), ['*'], now()->addDays(90))->plainTextToken;

            return response()->json([
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'organization' => [
                        'id' => $user->organization->id,
                        'legal_name' => $user->organization->legal_name,
                        'display_name' => $user->organization->display_name,
                        'country_code' => $user->organization->country_code,
                        'default_currency' => $user->organization->default_currency,
                        'status' => $user->organization->status,
                    ],
                ],
            ]);
        });
    }
}
