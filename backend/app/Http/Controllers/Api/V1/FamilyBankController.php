<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditEventLogger;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class FamilyBankController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $memberships = DB::table('family_memberships as membership')
            ->join('family_spaces as family', 'family.id', '=', 'membership.family_space_id')
            ->where('membership.user_id', $user->id)
            ->where('membership.status', 'active')
            ->where('family.status', 'active')
            ->select([
                'family.id', 'family.name', 'family.currency', 'family.owner_user_id',
                'membership.role as my_role', 'membership.id as membership_id',
            ])->orderBy('family.name')->get();

        $spaces = [];
        foreach ($memberships as $space) {
            $members = DB::table('family_memberships')
                ->where('family_space_id', $space->id)
                ->where('status', 'active')
                ->orderBy('role')
                ->get(['user_id', 'invited_email', 'role', 'accepted_at']);
            $budgets = DB::table('family_budgets')
                ->where('family_space_id', $space->id)
                ->orderByDesc('period_start')
                ->get(['id', 'name', 'category', 'budget_amount_minor', 'currency', 'period_start', 'period_end', 'created_by']);
            $spaces[] = [
                'id' => $space->id,
                'name' => $space->name,
                'currency' => $space->currency,
                'owner_user_id' => $space->owner_user_id,
                'my_role' => $space->my_role,
                'members' => $members,
                'budgets' => $budgets,
            ];
        }

        return response()->json(['family_spaces' => $spaces]);
    }

    public function store(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
        ]);
        $user = $request->user();
        $spaceId = (string) Str::uuid();

        DB::transaction(function () use ($data, $user, $spaceId): void {
            DB::table('family_spaces')->insert([
                'id' => $spaceId,
                'owner_user_id' => $user->id,
                'name' => trim($data['name']),
                'currency' => $data['currency'],
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('family_memberships')->insert([
                'id' => (string) Str::uuid(),
                'family_space_id' => $spaceId,
                'user_id' => $user->id,
                'invited_email' => mb_strtolower($user->email),
                'role' => 'owner',
                'status' => 'active',
                'invited_by' => $user->id,
                'accepted_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        $audit->record($request, $user->organization_id, $user->id, 'family.space.created', 'family_space', $spaceId, [
            'currency' => $data['currency'],
        ]);
        return response()->json(['message' => 'Family space created.', 'family_space_id' => $spaceId], 201);
    }

    public function invite(Request $request, string $familySpaceId, AuditEventLogger $audit): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
            'role' => ['required', 'in:adult,child'],
        ]);
        $user = $request->user();
        $this->requireOwner($familySpaceId, $user->id);
        $email = mb_strtolower(trim($data['email']));
        if ($email === mb_strtolower($user->email)) {
            throw ValidationException::withMessages(['email' => ['The owner is already a member of this family space.']]);
        }

        $existing = DB::table('family_memberships')
            ->where('family_space_id', $familySpaceId)
            ->where('invited_email', $email)
            ->first();
        if ($existing && $existing->status === 'active') {
            throw ValidationException::withMessages(['email' => ['This email is already an active family member.']]);
        }
        if ($existing && $existing->status === 'pending' && $existing->expires_at && now()->lt($existing->expires_at)) {
            throw ValidationException::withMessages(['email' => ['An invitation for this email is already pending.']]);
        }

        $token = Str::random(64);
        $values = [
            'user_id' => null,
            'role' => $data['role'],
            'status' => 'pending',
            'invite_token_hash' => hash('sha256', $token),
            'invited_by' => $user->id,
            'expires_at' => now()->addDays(7),
            'accepted_at' => null,
            'updated_at' => now(),
        ];

        if ($existing) {
            DB::table('family_memberships')->where('id', $existing->id)->update($values);
            $membershipId = $existing->id;
        } else {
            $membershipId = (string) Str::uuid();
            DB::table('family_memberships')->insert(array_merge($values, [
                'id' => $membershipId,
                'family_space_id' => $familySpaceId,
                'invited_email' => $email,
                'created_at' => now(),
            ]));
        }

        $audit->record($request, $this->familyOrganizationId($familySpaceId), $user->id, 'family.member.invited', 'family_space', $familySpaceId, [
            'role' => $data['role'],
        ]);

        return response()->json([
            'message' => 'Invitation created. Share this one-time token with the invited person; it expires in seven days.',
            'invitation' => [
                'id' => $membershipId,
                'email' => $email,
                'role' => $data['role'],
                'expires_at' => now()->addDays(7)->toISOString(),
                'token' => $token,
                'delivery' => 'manual_share_required_email_delivery_not_configured',
            ],
        ], 201);
    }

    public function acceptInvitation(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $data = $request->validate(['token' => ['required', 'string', 'size:64']]);
        $user = $request->user();
        $membership = DB::table('family_memberships')
            ->where('invite_token_hash', hash('sha256', $data['token']))
            ->where('invited_email', mb_strtolower($user->email))
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->first();

        abort_if(!$membership, 404, 'A valid invitation for this account was not found.');

        DB::table('family_memberships')->where('id', $membership->id)->update([
            'user_id' => $user->id,
            'status' => 'active',
            'invite_token_hash' => null,
            'expires_at' => null,
            'accepted_at' => now(),
            'updated_at' => now(),
        ]);

        $audit->record($request, $this->familyOrganizationId($membership->family_space_id), $user->id, 'family.member.joined', 'family_space', $membership->family_space_id, [
            'role' => $membership->role,
        ]);

        return response()->json(['message' => 'You joined the family space.', 'family_space_id' => $membership->family_space_id]);
    }

    public function storeBudget(Request $request, string $familySpaceId, AuditEventLogger $audit): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'budget_amount_minor' => ['required', 'integer', 'min:1', 'max:100000000000'],
            'period_start' => ['required', 'date_format:Y-m-d'],
            'period_end' => ['required', 'date_format:Y-m-d', 'after_or_equal:period_start'],
        ]);
        $membership = $this->membership($familySpaceId, $request->user()->id);
        abort_unless(in_array($membership->role, ['owner', 'adult'], true), 403, 'Only family owners and adults can manage shared budgets.');
        $family = DB::table('family_spaces')->where('id', $familySpaceId)->first();
        $id = (string) Str::uuid();

        DB::table('family_budgets')->insert([
            'id' => $id,
            'family_space_id' => $familySpaceId,
            'created_by' => $request->user()->id,
            'name' => trim($data['name']),
            'category' => trim($data['category']),
            'budget_amount_minor' => $data['budget_amount_minor'],
            'currency' => $family->currency,
            'period_start' => $data['period_start'],
            'period_end' => $data['period_end'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $audit->record($request, $this->familyOrganizationId($familySpaceId), $request->user()->id, 'family.budget.created', 'family_budget', $id, [
            'currency' => $family->currency,
            'budget_amount_minor' => (int) $data['budget_amount_minor'],
        ]);

        return response()->json(['message' => 'Shared budget created.', 'budget_id' => $id], 201);
    }

    public function removeMember(Request $request, string $familySpaceId, string $membershipId, AuditEventLogger $audit): JsonResponse
    {
        $this->requireOwner($familySpaceId, $request->user()->id);
        $updated = DB::table('family_memberships')
            ->where('id', $membershipId)
            ->where('family_space_id', $familySpaceId)
            ->where('role', '<>', 'owner')
            ->where('status', 'active')
            ->update(['status' => 'revoked', 'updated_at' => now()]);
        abort_unless($updated === 1, 404, 'Active family member not found.');
        $audit->record($request, $this->familyOrganizationId($familySpaceId), $request->user()->id, 'family.member.revoked', 'family_membership', $membershipId, []);
        return response()->json(['message' => 'Family membership revoked.']);
    }


    private function familyOrganizationId(string $familySpaceId): ?string
    {
        $ownerId = DB::table('family_spaces')->where('id', $familySpaceId)->value('owner_user_id');
        return $ownerId ? DB::table('users')->where('id', $ownerId)->value('organization_id') : null;
    }

    private function membership(string $familySpaceId, string $userId): object
    {
        $membership = DB::table('family_memberships')
            ->where('family_space_id', $familySpaceId)
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->first();
        abort_if(!$membership, 404, 'Family space not found.');
        return $membership;
    }

    private function requireOwner(string $familySpaceId, string $userId): void
    {
        $membership = $this->membership($familySpaceId, $userId);
        abort_unless($membership->role === 'owner', 403, 'Only the family owner can manage members.');
    }
}
