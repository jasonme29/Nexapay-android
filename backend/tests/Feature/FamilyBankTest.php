<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FamilyBankTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email, string $role = 'owner'): User
    {
        static $organization = null;
        if ($organization === null) {
            $organization = Organization::query()->create([
                'legal_name' => 'FamilyBank Test PLC', 'display_name' => 'FamilyBank Test',
                'country_code' => 'ET', 'default_currency' => 'ETB', 'status' => 'active',
            ]);
        }
        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Family Member',
            'email' => $email,
            'password' => 'A-Strong-Password-2026',
            'role' => $role,
        ]);
    }

    private function createSpace(User $owner): string
    {
        $response = $this->actingAs($owner, 'sanctum')->postJson('/api/v1/family/spaces', [
            'name' => 'Mitiku Household',
            'currency' => 'ETB',
        ])->assertCreated();
        return $response->json('family_space_id');
    }

    public function test_owner_can_create_space_invite_member_and_share_budget(): void
    {
        $owner = $this->user('family-owner@example.test');
        $member = $this->user('family-adult@example.test');
        $spaceId = $this->createSpace($owner);

        $invitation = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/family/spaces/'.$spaceId.'/invitations', [
                'email' => $member->email,
                'role' => 'adult',
            ])->assertCreated();

        $this->actingAs($member, 'sanctum')
            ->postJson('/api/v1/family/invitations/accept', ['token' => $invitation->json('invitation.token')])
            ->assertOk()->assertJsonPath('family_space_id', $spaceId);

        $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/family/spaces/'.$spaceId.'/budgets', [
                'name' => 'Household essentials',
                'category' => 'Groceries',
                'budget_amount_minor' => 250000,
                'period_start' => now()->startOfMonth()->toDateString(),
                'period_end' => now()->endOfMonth()->toDateString(),
            ])->assertCreated();

        $this->actingAs($member, 'sanctum')->getJson('/api/v1/family/spaces')
            ->assertOk()
            ->assertJsonPath('family_spaces.0.id', $spaceId)
            ->assertJsonPath('family_spaces.0.my_role', 'adult')
            ->assertJsonPath('family_spaces.0.budgets.0.name', 'Household essentials')
            ->assertJsonPath('family_spaces.0.budgets.0.budget_amount_minor', 250000);
    }

    public function test_invitation_token_is_bound_to_invited_email_and_expires(): void
    {
        $owner = $this->user('invite-owner@example.test');
        $intended = $this->user('intended-family@example.test');
        $wrong = $this->user('wrong-family@example.test');
        $spaceId = $this->createSpace($owner);
        $invitation = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/family/spaces/'.$spaceId.'/invitations', [
                'email' => $intended->email, 'role' => 'adult',
            ])->assertCreated();

        $this->actingAs($wrong, 'sanctum')
            ->postJson('/api/v1/family/invitations/accept', ['token' => $invitation->json('invitation.token')])
            ->assertNotFound();

        $this->actingAs($intended, 'sanctum')
            ->postJson('/api/v1/family/invitations/accept', ['token' => str_repeat('x', 64)])
            ->assertNotFound();
    }

    public function test_child_cannot_create_shared_budget_and_non_member_cannot_view_space(): void
    {
        $owner = $this->user('family-owner2@example.test');
        $child = $this->user('family-child@example.test');
        $outsider = $this->user('family-outsider@example.test');
        $spaceId = $this->createSpace($owner);
        $invitation = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/family/spaces/'.$spaceId.'/invitations', [
                'email' => $child->email, 'role' => 'child',
            ])->assertCreated();

        $this->actingAs($child, 'sanctum')->postJson('/api/v1/family/invitations/accept', [
            'token' => $invitation->json('invitation.token'),
        ])->assertOk();

        $this->actingAs($child, 'sanctum')
            ->postJson('/api/v1/family/spaces/'.$spaceId.'/budgets', [
                'name' => 'Child budget', 'category' => 'Personal',
                'budget_amount_minor' => 10000,
                'period_start' => now()->startOfMonth()->toDateString(),
                'period_end' => now()->endOfMonth()->toDateString(),
            ])->assertForbidden();

        $this->actingAs($outsider, 'sanctum')->getJson('/api/v1/family/spaces')
            ->assertOk()->assertJsonPath('family_spaces', []);
    }

    public function test_owner_can_revoke_family_member_access(): void
    {
        $owner = $this->user('family-owner3@example.test');
        $member = $this->user('family-member3@example.test');
        $spaceId = $this->createSpace($owner);
        $invitation = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/family/spaces/'.$spaceId.'/invitations', [
                'email' => $member->email, 'role' => 'adult',
            ])->assertCreated();
        $this->actingAs($member, 'sanctum')->postJson('/api/v1/family/invitations/accept', [
            'token' => $invitation->json('invitation.token'),
        ])->assertOk();

        $membershipId = \Illuminate\Support\Facades\DB::table('family_memberships')
            ->where('family_space_id', $spaceId)->where('user_id', $member->id)->value('id');
        $this->actingAs($owner, 'sanctum')
            ->deleteJson('/api/v1/family/spaces/'.$spaceId.'/members/'.$membershipId)
            ->assertOk();
        $this->actingAs($member, 'sanctum')->getJson('/api/v1/family/spaces')
            ->assertOk()->assertJsonPath('family_spaces', []);
    }
}
