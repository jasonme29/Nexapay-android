<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class MerchantReceivablesTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email): User
    {
        $organization = Organization::query()->create([
            'id' => (string) Str::uuid(),
            'legal_name' => 'Receivables '.$email,
            'display_name' => 'Receivables Merchant',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);

        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Receivables User',
            'email' => $email,
            'password' => 'A-Strong-Password-2026',
            'role' => 'owner',
        ]);
    }

    public function test_receivables_balance_is_calculated_from_real_credit_entries(): void
    {
        $user = $this->user('receivables-owner@example.test');
        $contactId = (string) Str::uuid();

        DB::table('merchant_contacts')->insert([
            'id' => $contactId,
            'organization_id' => $user->organization_id,
            'contact_type' => 'customer',
            'name' => 'Receivables Customer',
            'is_active' => true,
            'created_by' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ([['charge', 15000], ['payment', 4000]] as [$type, $amount]) {
            DB::table('merchant_credit_entries')->insert([
                'id' => (string) Str::uuid(),
                'organization_id' => $user->organization_id,
                'contact_id' => $contactId,
                'entry_type' => $type,
                'amount_minor' => $amount,
                'currency' => 'ETB',
                'created_by' => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/merchant/credit/receivables')
            ->assertOk()
            ->assertJsonPath('receivables.data.0.id', $contactId)
            ->assertJsonPath('receivables.data.0.balance_minor', 11000)
            ->assertJsonPath('receivables.data.0.currency', 'ETB');
    }

    public function test_receivables_never_include_another_organizations_customers(): void
    {
        $user = $this->user('receivables-tenant-a@example.test');
        $other = $this->user('receivables-tenant-b@example.test');

        DB::table('merchant_contacts')->insert([
            'id' => (string) Str::uuid(),
            'organization_id' => $other->organization_id,
            'contact_type' => 'customer',
            'name' => 'Private Other Tenant Customer',
            'is_active' => true,
            'created_by' => $other->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/merchant/credit/receivables')
            ->assertOk()
            ->assertJsonCount(0, 'receivables.data');
    }
}
