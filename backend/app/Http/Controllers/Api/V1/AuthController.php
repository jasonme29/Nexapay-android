<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'organization.legal_name' => ['required', 'string', 'max:180'],
            'organization.display_name' => ['required', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        [$organization, $user] = DB::transaction(function () use ($data): array {
            $organization = Organization::query()->create([
                'legal_name' => trim($data['organization']['legal_name']),
                'display_name' => trim($data['organization']['display_name']),
                'country_code' => 'ET',
                'default_currency' => 'ETB',
                'status' => 'active',
            ]);

            $user = User::query()->create([
                'organization_id' => $organization->id,
                'name' => trim($data['name']),
                'email' => mb_strtolower(trim($data['email'])),
                'password' => $data['password'],
                'role' => 'owner',
            ]);

            return [$organization, $user];
        });

        $token = $user->createToken($data['device_name'] ?? 'nexapay-android')->plainTextToken;

        return response()->json([
            'message' => 'Organization account created.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->userPayload($user, $organization),
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::query()
            ->with('organization')
            ->where('email', mb_strtolower(trim($data['email'])))
            ->first();

        if (!$user || !Hash::check($data['password'], $user->password) || $user->organization?->status !== 'active' || $user->status !== 'active') {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are invalid.'],
            ]);
        }

        $token = $user->createToken($data['device_name'] ?? 'nexapay-client')->plainTextToken;

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->userPayload($user, $user->organization),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('organization');

        return response()->json([
            'user' => $this->userPayload($user, $user->organization),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Session ended.']);
    }

    public function sessions(Request $request): JsonResponse
    {
        $user = $request->user();
        $currentId = $user->currentAccessToken()?->getKey();
        $sessions = DB::table('personal_access_tokens')
            ->where('tokenable_type', $user->getMorphClass())
            ->where('tokenable_id', $user->id)
            ->orderByDesc('last_used_at')
            ->orderByDesc('created_at')
            ->get(['id', 'name', 'created_at', 'last_used_at', 'expires_at'])
            ->map(fn (object $session): array => [
                'id' => $session->id,
                'device_name' => $session->name,
                'created_at' => $session->created_at,
                'last_used_at' => $session->last_used_at,
                'expires_at' => $session->expires_at,
                'is_current' => (string) $session->id === (string) $currentId,
            ]);

        return response()->json(['sessions' => $sessions]);
    }

    public function revokeSession(Request $request, string $sessionId): JsonResponse
    {
        $deleted = DB::table('personal_access_tokens')
            ->where('id', $sessionId)
            ->where('tokenable_type', $request->user()->getMorphClass())
            ->where('tokenable_id', $request->user()->id)
            ->delete();

        abort_unless($deleted > 0, 404, 'Session not found.');

        $this->securityNotification($request->user(), 'Device session revoked', 'A device session was revoked from your NEXAPAY account.', [
            'action' => 'session_revoked',
            'session_id' => $sessionId,
        ]);

        return response()->json(['message' => 'Selected session revoked.']);
    }

    public function revokeOtherSessions(Request $request): JsonResponse
    {
        $currentId = $request->user()->currentAccessToken()?->getKey();
        $query = DB::table('personal_access_tokens')
            ->where('tokenable_type', $request->user()->getMorphClass())
            ->where('tokenable_id', $request->user()->id);
        if ($currentId !== null) {
            $query->where('id', '<>', $currentId);
        }
        $deleted = $query->delete();
        if ($deleted > 0) {
            $this->securityNotification($request->user(), 'Other device sessions revoked', $deleted.' other device session(s) were revoked from your NEXAPAY account.', [
                'action' => 'other_sessions_revoked',
                'revoked_count' => $deleted,
            ]);
        }

        return response()->json(['message' => 'Other sessions revoked.', 'revoked_count' => $deleted]);
    }

    private function securityNotification(User $user, string $title, string $message, array $details): void
    {
        DB::table('notifications')->insert([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'security_event',
            'notifiable_type' => $user::class,
            'notifiable_id' => $user->id,
            'data' => json_encode(array_merge(['title' => $title, 'message' => $message], $details), JSON_THROW_ON_ERROR),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function userPayload(User $user, Organization $organization): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'organization' => [
                'id' => $organization->id,
                'legal_name' => $organization->legal_name,
                'display_name' => $organization->display_name,
                'country_code' => $organization->country_code,
                'default_currency' => $organization->default_currency,
                'status' => $organization->status,
            ],
        ];
    }
}