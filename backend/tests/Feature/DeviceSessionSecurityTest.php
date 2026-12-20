<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceSessionSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email): User
    {
        $organization = Organization::query()->create([
            'legal_name' => 'Session Test PLC', 'display_name' => 'Session Test',
            'country_code' => 'ET', 'default_currency' => 'ETB', 'status' => 'active',
        ]);
        return User::query()->create([
            'organization_id' => $organization->id, 'name' => 'Session User',
            'email' => $email, 'password' => 'A-Strong-Password-2026', 'role' => 'owner',
        ]);
    }

    public function test_user_can_list_and_revoke_other_device_sessions(): void
    {
        $user = $this->user('sessions@example.test');
        $current = $user->createToken('current-phone');
        $other = $user->createToken('lost-phone');

        $this->withToken($current->plainTextToken)->getJson('/api/v1/auth/sessions')
            ->assertOk()->assertJsonCount(2, 'sessions');

        $this->withToken($current->plainTextToken)->postJson('/api/v1/auth/sessions/revoke-others')
            ->assertOk()->assertJsonPath('revoked_count', 1);

        $this->assertDatabaseHas('personal_access_tokens', ['id' => $current->accessToken->id]);
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $other->accessToken->id]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $user->id,
            'type' => 'security_event',
        ]);
    }

    public function test_user_cannot_revoke_another_users_session(): void
    {
        $owner = $this->user('session-owner@example.test');
        $other = $this->user('session-other@example.test');
        $otherToken = $other->createToken('other-device');

        $this->withToken($owner->createToken('owner-device')->plainTextToken)
            ->deleteJson('/api/v1/auth/sessions/'.$otherToken->accessToken->id)
            ->assertNotFound();

        $this->assertDatabaseHas('personal_access_tokens', ['id' => $otherToken->accessToken->id]);
    }
    public function test_user_receives_notification_when_revoking_a_device_session(): void
    {
        $user = $this->user('revoke-notify@example.test');
        $current = $user->createToken('current-phone');
        $other = $user->createToken('old-phone');

        $this->withToken($current->plainTextToken)
            ->deleteJson('/api/v1/auth/sessions/'.$other->accessToken->id)
            ->assertOk();

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $user->id,
            'type' => 'security_event',
        ]);
    }

}
