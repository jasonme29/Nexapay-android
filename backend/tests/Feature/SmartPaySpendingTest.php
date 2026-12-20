<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class SmartPaySpendingTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'owner'): User
    {
        $organization = Organization::query()->create([
            'legal_name' => 'SmartPay Test PLC',
            'display_name' => 'SmartPay Test',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);

        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'SmartPay User',
            'email' => 'smartpay-'.$role.'@example.test',
            'password' => 'A-Strong-Password-2026',
            'role' => $role,
        ]);
    }

    public function test_spending_summary_uses_posted_ledger_data_and_exposes_scope(): void
    {
        $user = $this->user();
        $cash = (string) Str::uuid();
        $expense = (string) Str::uuid();
        $income = (string) Str::uuid();
        DB::table('ledger_accounts')->insert([
            ['id' => $cash, 'organization_id' => $user->organization_id, 'account_code' => '1000', 'name' => 'Cash', 'account_type' => 'asset', 'currency' => 'ETB', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => $expense, 'organization_id' => $user->organization_id, 'account_code' => '5000', 'name' => 'Transport', 'account_type' => 'expense', 'currency' => 'ETB', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => $income, 'organization_id' => $user->organization_id, 'account_code' => '4000', 'name' => 'Sales', 'account_type' => 'income', 'currency' => 'ETB', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
        $journal = (string) Str::uuid();
        DB::table('ledger_transactions')->insert([
            'id' => $journal, 'organization_id' => $user->organization_id, 'reference' => 'SPEND-001',
            'description' => 'Test period', 'currency' => 'ETB', 'status' => 'posted',
            'posted_at' => now(), 'created_by' => $user->id, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('ledger_entries')->insert([
            ['id' => (string) Str::uuid(), 'ledger_transaction_id' => $journal, 'ledger_account_id' => $expense, 'side' => 'debit', 'amount_minor' => 12500, 'currency' => 'ETB', 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::uuid(), 'ledger_transaction_id' => $journal, 'ledger_account_id' => $cash, 'side' => 'credit', 'amount_minor' => 12500, 'currency' => 'ETB', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->actingAs($user, 'sanctum')->getJson('/api/v1/smartpay/spending')
            ->assertOk()
            ->assertJsonPath('currencies.0.currency', 'ETB')
            ->assertJsonPath('currencies.0.expenses_minor', 12500)
            ->assertJsonPath('data_scope', 'posted NEXAPAY ledger entries only');
    }

    public function test_operator_cannot_read_financial_insights(): void
    {
        $this->actingAs($this->user('operator'), 'sanctum')
            ->getJson('/api/v1/smartpay/spending')
            ->assertForbidden();
    }
}
