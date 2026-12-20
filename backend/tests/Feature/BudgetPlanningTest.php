<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class BudgetPlanningTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'owner'): User
    {
        $organization = Organization::query()->create([
            'legal_name' => 'Budget Test PLC', 'display_name' => 'Budget Test',
            'country_code' => 'ET', 'default_currency' => 'ETB', 'status' => 'active',
        ]);
        return User::query()->create([
            'organization_id' => $organization->id, 'name' => 'Budget User',
            'email' => 'budget-'.$role.'@example.test', 'password' => 'A-Strong-Password-2026', 'role' => $role,
        ]);
    }

    public function test_owner_can_create_and_read_budget_with_actual_spend(): void
    {
        $user = $this->user();
        $accountId = (string) Str::uuid();
        DB::table('ledger_accounts')->insert([
            'id' => $accountId, 'organization_id' => $user->organization_id, 'account_code' => '5200',
            'name' => 'Transport', 'account_type' => 'expense', 'currency' => 'ETB', 'is_active' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $created = $this->actingAs($user, 'sanctum')->postJson('/api/v1/budgets', [
            'name' => 'December plan', 'currency' => 'ETB', 'period_start' => now()->startOfMonth()->toDateString(),
            'period_end' => now()->endOfMonth()->toDateString(),
            'lines' => [['ledger_account_id' => $accountId, 'budget_amount_minor' => 50000]],
        ])->assertCreated();

        $this->assertDatabaseHas('budgets', ['id' => $created->json('budget_id'), 'organization_id' => $user->organization_id]);
        $this->actingAs($user, 'sanctum')->getJson('/api/v1/budgets')
            ->assertOk()->assertJsonPath('budgets.0.name', 'December plan')
            ->assertJsonPath('budgets.0.lines.0.budget_amount_minor', 50000)
            ->assertJsonPath('budgets.0.lines.0.actual_amount_minor', 0);
    }

    public function test_operator_cannot_create_budget(): void
    {
        $this->actingAs($this->user('operator'), 'sanctum')
            ->postJson('/api/v1/budgets', [])
            ->assertForbidden();
    }
}
