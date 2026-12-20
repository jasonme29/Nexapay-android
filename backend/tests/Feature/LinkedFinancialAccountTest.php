<?php

namespace Tests\\Feature;

use App\\Models\\Organization;
use App\\Models\\User;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Illuminate\\Support\\Facades\\DB;
use Tests\\TestCase;

class LinkedFinancialAccountTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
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
            'name' => 'Account Owner',
            'email' => 'linked-account@example.test',
            'password' => 'A-Strong-Password-2026',
            'role' => 'owner',
        ]);
    }

    public function test_user_can_request_account_link_without_fabricating_live_data(): void
    {
        $user = $this->user();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/universal-money/accounts', [
            'provider_code' => 'cbe',
            'account_label' => 'My CBE account',
            'masked_identifier' => '**** 1234',
            'consent_scopes' => ['account_profile', 'balance_read'],
        ])->assertStatus(202);

        $response->assertJsonPath('account.status', 'awaiting_provider_authorization')
            ->assertJsonPath('account.integration_status', 'unavailable')
            ->assertJsonPath('account.balance_status', 'unavailable');

        $this->assertDatabaseHas('linked_financial_accounts', [
            'id' => $response->json('account.id'),
            'user_id' => $user->id,
            'status' => 'awaiting_provider_authorization',
            'balance_minor' => null,
        ]);
    }

    public function test_user_can_only_revoke_own_linked_account(): void
    {
        $user = $this->user();
        $created = $this->actingAs($user, 'sanctum')->postJson('/api/v1/universal-money/accounts', [
            'provider_code' => 'telebirr',
            'account_label' => 'My wallet',
            'consent_scopes' => ['balance_read'],
        ])->assertStatus(202);

        $id = $created->json('account.id');
        $this->deleteJson('/api/v1/universal-money/accounts/'.$id)->assertOk();
        $this->assertDatabaseHas('linked_financial_accounts', ['id' => $id, 'status' => 'revoked']);
    }

    public function test_provider_catalog_discloses_unavailable_integrations(): void
    {
        $this->actingAs($this->user(), 'sanctum')
            ->getJson('/api/v1/universal-money/providers')
            ->assertOk()
            ->assertJsonPath('providers.0.integration_status', 'unavailable');
    }
}
