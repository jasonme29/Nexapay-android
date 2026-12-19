<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StaffAccessTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        $organization = Organization::query()->create([
            'legal_name' => 'NEXAPAY Test PLC',
            'display_name' => 'NEXAPAY Test',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);

        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Owner',
            'email' => 'owner@staff-test.example',
            'password' => 'A-Strong-Password-2026',
            'role' => 'owner',
        ]);
    }

    public function test_owner_can_invite_staff_and_invitation_can_only_be_used_once(): void
    {
        $owner = $this->owner();
        $response = $this->actingAs($owner, 'sanctum')->postJson('/api/v1/staff/invitations', [
            'email' => 'cashier@staff-test.example',
            'role' => 'cashier',
        ])->assertCreated();

        $token = $response->json('invitation_token');
        $this->postJson('/api/v1/staff/invitations/accept', [
            'token' => $token,
            'name' => 'Cashier One',
            'password' => 'Another-Strong-Password-2026',
            'password_confirmation' => 'Another-Strong-Password-2026',
        ])->assertCreated();

        $this->assertDatabaseHas('users', ['email' => 'cashier@staff-test.example', 'role' => 'cashier']);
        $this->postJson('/api/v1/staff/invitations/accept', [
            'token' => $token,
            'name' => 'Cashier Two',
            'password' => 'Another-Strong-Password-2026',
            'password_confirmation' => 'Another-Strong-Password-2026',
        ])->assertUnprocessable();
    }

    public function test_non_owner_cannot_invite_staff(): void
    {
        $owner = $this->owner();
        $operator = User::query()->create([
            'organization_id' => $owner->organization_id,
            'name' => 'Operator',
            'email' => 'operator@staff-test.example',
            'password' => 'A-Strong-Password-2026',
            'role' => 'cashier',
        ]);

        $this->actingAs($operator, 'sanctum')->postJson('/api/v1/staff/invitations', [
            'email' => 'new@staff-test.example',
            'role' => 'auditor',
        ])->assertForbidden();
    }

    public function test_owner_can_suspend_staff_and_revoke_existing_tokens(): void
    {
        $owner = $this->owner();
        $staff = User::query()->create([
            'organization_id' => $owner->organization_id,
            'name' => 'Accountant',
            'email' => 'accountant@staff-test.example',
            'password' => 'A-Strong-Password-2026',
            'role' => 'accountant',
        ]);
        $staff->createToken('test-device');

        $this->actingAs($owner, 'sanctum')
            ->patchJson('/api/v1/staff/'.$staff->id.'/status', ['status' => 'suspended'])
            ->assertOk();

        $this->assertDatabaseHas('users', ['id' => $staff->id, 'status' => 'suspended']);
        $this->assertSame(0, DB::table('personal_access_tokens')->where('tokenable_id', $staff->id)->count());
    }
}