<?php

namespace Tests\\Feature;

use App\\Models\\Organization;
use App\\Models\\User;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Illuminate\\Support\\Str;
use Tests\\TestCase;

class MerchantDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email, string $role = 'owner'): User
    {
        $organization = Organization::query()->create([
            'id' => (string) Str::uuid(), 'legal_name' => 'Dashboard '.$email,
            'display_name' => 'Dashboard Merchant', 'country_code' => 'ET',
            'default_currency' => 'ETB', 'status' => 'active',
        ]);
        return User::query()->create([
            'organization_id' => $organization->id, 'name' => 'Merchant User',
            'email' => $email, 'password' => 'A-Strong-Password-2026', 'role' => $role,
        ]);
    }

    public function test_dashboard_returns_live_organization_scoped_operational_metrics(): void
    {
        $user = $this->user('dashboard-owner@example.test');
        $organizationId = $user->organization_id;

        \\Illuminate\\Support\\Facades\\DB::table('merchant_contacts')->insert([
            'id' => (string) Str::uuid(), 'organization_id' => $organizationId,
            'contact_type' => 'customer', 'name' => 'Dashboard Customer',
            'is_active' => true, 'created_by' => $user->id,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        \\Illuminate\\Support\\Facades\\DB::table('merchant_products')->insert([
            'id' => (string) Str::uuid(), 'organization_id' => $organizationId,
            'sku' => 'DASH-001', 'name' => 'Dashboard Product',
            'unit_price_minor' => 1000, 'currency' => 'ETB',
            'quantity_on_hand' => 2, 'low_stock_threshold' => 5,
            'is_active' => true, 'created_by' => $user->id,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs($user, 'sanctum')->getJson('/api/v1/merchant/dashboard')
            ->assertOk()
            ->assertJsonPath('inventory.active_products', 1)
            ->assertJsonPath('inventory.low_stock', 1)
            ->assertJsonPath('contacts.customers', 1)
            ->assertJsonPath('orders.total', 0);
    }

    public function test_dashboard_rejects_roles_without_merchant_read_access(): void
    {
        $user = $this->user('dashboard-member@example.test', 'member');
        $this->actingAs($user, 'sanctum')->getJson('/api/v1/merchant/dashboard')->assertForbidden();
    }
}
