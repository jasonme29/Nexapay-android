<?php

namespace Tests\\Feature;

use App\\Models\\Organization;
use App\\Models\\User;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Illuminate\\Support\\Facades\\DB;
use Tests\\TestCase;

class LedgerApiTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email, string $role = 'owner', ?Organization $organization = null): User
    {
        $organization ??= Organization::query()->create([
            'legal_name' => 'Ledger Test PLC',
            'display_name' => 'Ledger Test',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);

        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Ledger User',
            'email' => $email,
            'password' => 'A-Strong-Password-2026',
            'role' => $role,
        ]);
    }

    private function account(User $user, string $code, string $type): string
    {
        $id = (string) \\Illuminate\\Support\\Str::uuid();
        DB::table('ledger_accounts')->insert([
            'id' => $id,
            'organization_id' => $user->organization_id,
            'account_code' => $code,
            'name' => $code,
            'account_type' => $type,
            'currency' => 'ETB',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return $id;
    }

    public function test_owner_can_create_accounts_post_balanced_journal_and_read_balances(): void
    {
        $owner = $this->user('owner@ledger.test');
        $this->actingAs($owner, 'sanctum')->postJson('/api/v1/ledger/accounts', [
            'account_code' => '1000',
            'name' => 'Cash',
            'account_type' => 'asset',
            'currency' => 'ETB',
        ])->assertCreated()->assertJsonPath('account.account_code', '1000');

        $this->actingAs($owner, 'sanctum')->postJson('/api/v1/ledger/accounts', [
            'account_code' => '4000',
            'name' => 'Sales Revenue',
            'account_type' => 'income',
            'currency' => 'ETB',
        ])->assertCreated();

        $cash = DB::table('ledger_accounts')->where('organization_id', $owner->organization_id)->where('account_code', '1000')->value('id');
        $revenue = DB::table('ledger_accounts')->where('organization_id', $owner->organization_id)->where('account_code', '4000')->value('id');

        $this->actingAs($owner, 'sanctum')->postJson('/api/v1/ledger/journals', [
            'reference' => 'SALE-0001',
            'description' => 'Synthetic cash sale',
            'currency' => 'ETB',
            'entries' => [
                ['account_id' => $cash, 'side' => 'debit', 'amount_minor' => 125000],
                ['account_id' => $revenue, 'side' => 'credit', 'amount_minor' => 125000],
            ],
        ])->assertCreated()
            ->assertJsonPath('journal.reference', 'SALE-0001')
            ->assertJsonPath('journal.status', 'posted');

        $this->actingAs($owner, 'sanctum')->getJson('/api/v1/ledger/balances')
            ->assertOk()
            ->assertJsonCount(2, 'balances');

        $this->assertDatabaseCount('ledger_transactions', 1);
        $this->assertDatabaseCount('ledger_entries', 2);
    }

    public function test_unbalanced_journal_is_rejected_without_writing(): void
    {
        $owner = $this->user('unbalanced@ledger.test');
        $cash = $this->account($owner, '1000', 'asset');
        $revenue = $this->account($owner, '4000', 'income');

        $this->actingAs($owner, 'sanctum')->postJson('/api/v1/ledger/journals', [
            'reference' => 'UNBALANCED-1',
            'description' => 'Must fail',
            'currency' => 'ETB',
            'entries' => [
                ['account_id' => $cash, 'side' => 'debit', 'amount_minor' => 10000],
                ['account_id' => $revenue, 'side' => 'credit', 'amount_minor' => 9999],
            ],
        ])->assertUnprocessable();

        $this->assertDatabaseCount('ledger_transactions', 0);
        $this->assertDatabaseCount('ledger_entries', 0);
    }

    public function test_foreign_organization_account_cannot_be_used_in_journal(): void
    {
        $owner = $this->user('tenant-a@ledger.test');
        $other = $this->user('tenant-b@ledger.test');
        $cash = $this->account($owner, '1000', 'asset');
        $foreign = $this->account($other, '4000', 'income');

        $this->actingAs($owner, 'sanctum')->postJson('/api/v1/ledger/journals', [
            'reference' => 'CROSS-TENANT-1',
            'description' => 'Must fail',
            'currency' => 'ETB',
            'entries' => [
                ['account_id' => $cash, 'side' => 'debit', 'amount_minor' => 10000],
                ['account_id' => $foreign, 'side' => 'credit', 'amount_minor' => 10000],
            ],
        ])->assertUnprocessable();

        $this->assertDatabaseCount('ledger_transactions', 0);
    }

    public function test_accountant_can_post_but_auditor_is_read_only_and_cashier_is_denied(): void
    {
        $owner = $this->user('owner2@ledger.test');
        $accountant = $this->user('accountant@ledger.test', 'accountant', $owner->organization);
        $auditor = $this->user('auditor@ledger.test', 'auditor', $owner->organization);
        $cashier = $this->user('cashier@ledger.test', 'cashier', $owner->organization);

        $this->actingAs($accountant, 'sanctum')->postJson('/api/v1/ledger/accounts', [
            'account_code' => '1000', 'name' => 'Cash', 'account_type' => 'asset', 'currency' => 'ETB',
        ])->assertCreated();

        $this->actingAs($auditor, 'sanctum')->getJson('/api/v1/ledger/accounts')->assertOk();
        $this->actingAs($auditor, 'sanctum')->postJson('/api/v1/ledger/accounts', [
            'account_code' => '2000', 'name' => 'Payable', 'account_type' => 'liability', 'currency' => 'ETB',
        ])->assertForbidden();

        $this->actingAs($cashier, 'sanctum')->getJson('/api/v1/ledger/accounts')->assertForbidden();
    }

    public function test_duplicate_journal_reference_is_rejected(): void
    {
        $owner = $this->user('duplicate@ledger.test');
        $cash = $this->account($owner, '1000', 'asset');
        $revenue = $this->account($owner, '4000', 'income');
        $payload = [
            'reference' => 'DUPLICATE-1',
            'description' => 'Synthetic sale',
            'currency' => 'ETB',
            'entries' => [
                ['account_id' => $cash, 'side' => 'debit', 'amount_minor' => 5000],
                ['account_id' => $revenue, 'side' => 'credit', 'amount_minor' => 5000],
            ],
        ];

        $this->actingAs($owner, 'sanctum')->postJson('/api/v1/ledger/journals', $payload)->assertCreated();
        $this->actingAs($owner, 'sanctum')->postJson('/api/v1/ledger/journals', $payload)->assertUnprocessable();
        $this->assertDatabaseCount('ledger_transactions', 1);
    }
}
