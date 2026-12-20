<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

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
    public function test_balance_summary_only_aggregates_current_provider_confirmed_balances_per_currency(): void
    {
        $user = $this->user();
        $now = now();
        $rows = [
            ['cbe', 'Current CBE', 'ETB', 500000, 'current', $now],
            ['telebirr', 'Current wallet', 'ETB', 250000, 'current', $now->copy()->subMinutes(2)],
            ['awash', 'Delayed bank', 'ETB', 900000, 'delayed', $now->copy()->subHours(5)],
            ['dashen', 'Unknown balance', 'ETB', null, 'unavailable', null],
            ['mpesa', 'Foreign currency', 'USD', 12000, 'current', $now],
        ];

        foreach ($rows as [$provider, $label, $currency, $balance, $status, $syncedAt]) {
            DB::table('linked_financial_accounts')->insert([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'organization_id' => $user->organization_id,
                'user_id' => $user->id,
                'provider_code' => $provider,
                'account_label' => $label,
                'consent_scopes' => json_encode(['balance_read']),
                'status' => 'connected',
                'integration_status' => 'available',
                'consented_at' => $now,
                'last_synced_at' => $syncedAt,
                'balance_status' => $status,
                'balance_minor' => $balance,
                'currency' => $currency,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/universal-money/summary')
            ->assertOk()
            ->assertJsonPath('account_count', 5)
            ->assertJsonPath('aggregation_notice', 'Only provider-confirmed current balances are included. Delayed, estimated and unavailable balances are excluded. Funds remain held by each provider and are not pooled by NEXAPAY.');

        $this->assertSame(750000, $response->json('currencies.0.current_balance_minor'));
        $this->assertSame(2, $response->json('currencies.0.current_account_count'));
        $this->assertSame(1, $response->json('currencies.0.delayed_account_count'));
        $this->assertSame(1, $response->json('currencies.0.unavailable_account_count'));
        $this->assertSame('USD', $response->json('currencies.1.currency'));
        $this->assertSame(12000, $response->json('currencies.1.current_balance_minor'));
    }

    public function test_balance_summary_is_scoped_to_the_authenticated_user(): void
    {
        $user = $this->user();
        $otherOrg = Organization::query()->create([
            'legal_name' => 'Other Bank PLC', 'display_name' => 'Other Bank',
            'country_code' => 'ET', 'default_currency' => 'ETB', 'status' => 'active',
        ]);
        $other = User::query()->create([
            'organization_id' => $otherOrg->id, 'name' => 'Other Owner',
            'email' => 'other-linked-account@example.test', 'password' => 'A-Strong-Password-2026', 'role' => 'owner',
        ]);
        DB::table('linked_financial_accounts')->insert([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'organization_id' => $other->organization_id, 'user_id' => $other->id,
            'provider_code' => 'cbe', 'account_label' => 'Other current account',
            'consent_scopes' => json_encode(['balance_read']), 'status' => 'connected',
            'integration_status' => 'available', 'consented_at' => now(), 'last_synced_at' => now(),
            'balance_status' => 'current', 'balance_minor' => 9900000, 'currency' => 'ETB',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/universal-money/summary')
            ->assertOk()
            ->assertJsonPath('account_count', 0)
            ->assertJsonPath('currencies', []);
    }

}
