<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditEventLogger;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StaffController extends Controller
{
    private const STAFF_ROLES = ['cashier', 'accountant', 'auditor'];

    public function index(Request $request): JsonResponse
    {
        $this->requireOwner($request->user());

        $staff = User::query()
            ->where('organization_id', $request->user()->organization_id)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'status', 'created_at']);

        return response()->json(['staff' => $staff]);
    }

    public function store(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $owner = $request->user();
        $this->requireOwner($owner);

        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:cashier,accountant,auditor'],
        ]);

        $email = mb_strtolower(trim($data['email']));
        $staff = User::query()->create([
            'organization_id' => $owner->organization_id,
            'name' => trim($data['name']),
            'email' => $email,
            // No password is shared or exposed. Access is granted only by an owner-issued device activation code.
            'password' => Str::random(64),
            'role' => $data['role'],
            'status' => 'active',
        ]);

        $audit->record($request, $owner->organization_id, $owner->id, 'staff.created', 'user', $staff->id, [
            'role' => $staff->role,
            'activation_required' => true,
        ]);

        return response()->json([
            'message' => 'Team member created. Generate a one-time device activation code to grant device access.',
            'staff' => $staff->only(['id', 'name', 'email', 'role', 'status']),
        ], 201);
    }

    public function invite(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $owner = $request->user();
        $this->requireOwner($owner);

        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
            'role' => ['required', 'in:cashier,accountant,auditor'],
        ]);
        $email = mb_strtolower(trim($data['email']));

        if (User::query()->where('email', $email)->exists()) {
            throw ValidationException::withMessages(['email' => ['This email is already registered.']]);
        }

        $plainToken = Str::random(64);
        $invitationId = (string) Str::uuid();

        DB::table('staff_invitations')->insert([
            'id' => $invitationId,
            'organization_id' => $owner->organization_id,
            'invited_by' => $owner->id,
            'email' => $email,
            'role' => $data['role'],
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addHours(48),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $audit->record($request, $owner->organization_id, $owner->id, 'staff.invitation.created', 'staff_invitation', $invitationId, [
            'role' => $data['role'],
        ]);

        return response()->json([
            'message' => 'Staff invitation created. Share this one-time invitation token securely.',
            'invitation' => ['id' => $invitationId, 'email' => $email, 'role' => $data['role'], 'expires_at' => now()->addHours(48)->toISOString()],
            'invitation_token' => $plainToken,
        ], 201);
    }

    public function acceptInvitation(Request $request): JsonResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'size:64'],
            'name' => ['required', 'string', 'max:160'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $invitation = DB::table('staff_invitations')
            ->where('token_hash', hash('sha256', $data['token']))
            ->whereNull('accepted_at')
            ->where('expires_at', '>', now())
            ->first();

        if (!$invitation) {
            throw ValidationException::withMessages(['token' => ['This invitation is invalid, expired, or already used.']]);
        }

        $user = DB::transaction(function () use ($invitation, $data): User {
            $locked = DB::table('staff_invitations')->where('id', $invitation->id)->lockForUpdate()->first();
            if (!$locked || $locked->accepted_at || now()->greaterThan($locked->expires_at)) {
                throw ValidationException::withMessages(['token' => ['This invitation is no longer valid.']]);
            }
            if (User::query()->where('email', $locked->email)->exists()) {
                throw ValidationException::withMessages(['token' => ['An account already exists for this invitation.']]);
            }

            $user = User::query()->create([
                'organization_id' => $locked->organization_id,
                'name' => trim($data['name']),
                'email' => $locked->email,
                'password' => $data['password'],
                'role' => $locked->role,
            ]);
            DB::table('staff_invitations')->where('id', $locked->id)->update(['accepted_at' => now(), 'updated_at' => now()]);
            return $user;
        });

        $token = $user->createToken('nexapay-staff')->plainTextToken;
        return response()->json(['message' => 'Invitation accepted.', 'token' => $token, 'token_type' => 'Bearer'], 201);
    }

    public function updateStatus(Request $request, string $userId, AuditEventLogger $audit): JsonResponse
    {
        $owner = $request->user();
        $this->requireOwner($owner);
        $data = $request->validate(['status' => ['required', 'in:active,suspended']]);

        $staff = User::query()
            ->where('organization_id', $owner->organization_id)
            ->whereKey($userId)
            ->whereIn('role', self::STAFF_ROLES)
            ->firstOrFail();

        $staff->status = $data['status'];
        $staff->save();
        if ($staff->status === 'suspended') {
            $staff->tokens()->delete();
        }
        $audit->record($request, $owner->organization_id, $owner->id, 'staff.status.updated', 'user', $staff->id, [
            'role' => $staff->role,
            'status' => $staff->status,
        ]);

        return response()->json(['message' => 'Staff access updated.', 'staff' => $staff->only(['id', 'name', 'email', 'role', 'status'])]);
    }

    private function requireOwner(User $user): void
    {
        abort_unless($user->role === 'owner' && $user->status === 'active', 403, 'Organization owner access required.');
    }
}