<?php

namespace Tests\Feature\Api\V1;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DeviceActivationTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email, string $role = 'owner'): User
    {
        $organization = Organization::query()->create([
            'id' => (string) Str::uuid(),
            'legal_name' => 'Activation '.$email,
            'display_name' => 'Activation Workspace',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);

        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Activation User',
            'email' => $email,
            'password' => 'A-Strong-Password-2026',
            'role' => $role,
            'status' => 'active',
        ]);
    }

    public function test_owner_can_issue_a_single_use_code_and_member_can_activate_device(): void
    {
        $owner = $this->user('activation-owner@example.test');
        $member = User::query()->create([
            'organization_id' => $owner->organization_id,
            'name' => 'Member',
            'email' => 'activation-member@example.test',
            'password' => 'A-Strong-Password-2026',
            'role' => 'accountant',
            'status' => 'active',
        ]);

        $issued = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/devices/activation-codes', [
                'user_id' => $member->id,
                'device_name' => 'Member Android',
            ])->assertCreated()->assertJsonStructure(['activation_code', 'expires_at']);

        $code = $issued->json('activation_code');

        $activated = $this->postJson('/api/v1/devices/activate', [
            'activation_code' => $code,
            'device_name' => 'Member Android',
        ])->assertOk()->assertJsonPath('user.id', $member->id);

        $token = $activated->json('token');
        $this->app['auth']->forgetGuards();
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('user.id', $member->id);

        $this->postJson('/api/v1/devices/activate', [
            'activation_code' => $code,
            'device_name' => 'Second device',
        ])->assertUnprocessable();
    }

    public function test_owner_can_create_staff_and_grant_access_only_through_device_activation(): void
    {
        $owner = $this->user('activation-create-owner@example.test');

        $created = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/staff', [
                'name' => 'New Cashier',
                'email' => 'new-cashier@example.test',
                'role' => 'cashier',
            ])->assertCreated()
            ->assertJsonPath('staff.status', 'active')
            ->assertJsonPath('staff.role', 'cashier');

        $staffId = $created->json('staff.id');
        $staff = User::query()->findOrFail($staffId);
        $this->assertNotSame('A-Strong-Password-2026', $staff->password);

        $issued = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/devices/activation-codes', [
                'user_id' => $staffId,
                'device_name' => 'New Cashier Android',
            ])->assertCreated();

        $this->postJson('/api/v1/devices/activate', [
            'activation_code' => $issued->json('activation_code'),
            'device_name' => 'New Cashier Android',
        ])->assertOk()->assertJsonPath('user.id', $staffId);
    }

    public function test_expired_activation_code_cannot_be_redeemed(): void
    {
        $owner = $this->user('activation-expiry-owner@example.test');
        $member = User::query()->create([
            'organization_id' => $owner->organization_id,
            'name' => 'Expiry Member',
            'email' => 'activation-expiry-member@example.test',
            'password' => 'A-Strong-Password-2026',
            'role' => 'accountant',
            'status' => 'active',
        ]);

        $issued = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/devices/activation-codes', [
                'user_id' => $member->id,
                'device_name' => 'Expiry Android',
            ])->assertCreated();

        $this->travel(11)->minutes();

        $this->postJson('/api/v1/devices/activate', [
            'activation_code' => $issued->json('activation_code'),
            'device_name' => 'Expiry Android',
        ])->assertUnprocessable();

        $this->travelBack();
    }

    public function test_non_owner_cannot_issue_activation_codes(): void
    {
        $member = $this->user('activation-non-owner@example.test', 'accountant');

        $this->actingAs($member, 'sanctum')
            ->postJson('/api/v1/devices/activation-codes', [
                'user_id' => $member->id,
                'device_name' => 'Unauthorized device',
            ])->assertForbidden();
    }

    public function test_activation_code_cannot_be_used_by_another_organization(): void
    {
        $owner = $this->user('activation-tenant-owner@example.test');
        $otherOwner = $this->user('activation-other-owner@example.test');
        $otherMember = User::query()->create([
            'organization_id' => $otherOwner->organization_id,
            'name' => 'Other Member',
            'email' => 'activation-other-member@example.test',
            'password' => 'A-Strong-Password-2026',
            'role' => 'cashier',
            'status' => 'active',
        ]);

        $issued = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/devices/activation-codes', [
                'user_id' => $otherMember->id,
                'device_name' => 'Cross tenant device',
            ])->assertNotFound();

        $this->assertNull($issued->json('activation_code'));
    }
}
