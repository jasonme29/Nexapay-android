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

        $token = $user->createToken('nexapay-android')->plainTextToken;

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