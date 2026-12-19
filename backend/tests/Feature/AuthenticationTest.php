<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_register_an_organization_and_receive_a_token(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'organization' => [
                'legal_name' => 'Example Trading PLC',
                'display_name' => 'Example Trading',
            ],
            'name' => 'Aster Example',
            'email' => 'owner@example.test',
            'password' => 'A-Strong-Password-2026',
            'password_confirmation' => 'A-Strong-Password-2026',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.role', 'owner')
            ->assertJsonPath('user.organization.default_currency', 'ETB')
            ->assertJsonStructure(['token', 'token_type', 'user' => ['id', 'organization' => ['id']]]);

        $this->assertDatabaseHas('users', ['email' => 'owner@example.test', 'role' => 'owner']);
        $this->assertDatabaseHas('organizations', ['display_name' => 'Example Trading']);
    }

    public function test_user_can_login_read_profile_and_revoke_current_token(): void
    {
        $this->postJson('/api/v1/auth/register', [
            'organization' => [
                'legal_name' => 'Example Trading PLC',
                'display_name' => 'Example Trading',
            ],
            'name' => 'Aster Example',
            'email' => 'owner@example.test',
            'password' => 'A-Strong-Password-2026',
            'password_confirmation' => 'A-Strong-Password-2026',
        ])->assertCreated();

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'owner@example.test',
            'password' => 'A-Strong-Password-2026',
            'device_name' => 'test-device',
        ])->assertOk();

        $token = $login->json('token');

        $this->withToken($token)->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'owner@example.test');

        $this->withToken($token)->postJson('/api/v1/auth/logout')
            ->assertOk();

        // Each real HTTP request gets a fresh guard instance; reset the test app's cached guard.
        app('auth')->forgetGuards();

        $this->withToken($token)->getJson('/api/v1/auth/me')
            ->assertUnauthorized();
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'missing@example.test',
            'password' => 'wrong-password',
        ])->assertUnprocessable()
          ->assertJsonValidationErrors('email');
    }
}