<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SavingsGoalTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email = 'savings@example.test'): User
    {
        $organization = Organization::query()->create([
            'legal_name' => 'Savings Test PLC', 'display_name' => 'Savings Test',
            'country_code' => 'ET', 'default_currency' => 'ETB', 'status' => 'active',
        ]);
        return User::query()->create([
            'organization_id' => $organization->id, 'name' => 'Savings User',
            'email' => $email, 'password' => 'A-Strong-Password-2026', 'role' => 'owner',
        ]);
    }

    public function test_user_can_create_goal_and_record_self_reported_progress(): void
    {
        $user = $this->user();
        $created = $this->actingAs($user, 'sanctum')->postJson('/api/v1/savings/goals', [
            'name' => 'Emergency reserve', 'category' => 'emergency',
            'target_amount_minor' => 1000000, 'currency' => 'ETB',
        ])->assertCreated();

        $id = $created->json('goal_id');
        $this->postJson('/api/v1/savings/goals/'.$id.'/entries', [
            'amount_minor' => 25000, 'entry_date' => now()->toDateString(), 'note' => 'Personal savings update',
        ])->assertCreated();

        $this->getJson('/api/v1/savings/goals')
            ->assertOk()
            ->assertJsonPath('goals.0.current_amount_minor', 25000)
            ->assertJsonPath('funds_notice', 'These are planning records only. NEXAPAY does not hold, receive or transfer savings through this feature.');
    }

    public function test_user_cannot_add_progress_to_another_users_goal(): void
    {
        $owner = $this->user();
        $other = $this->user('other-savings@example.test');
        $created = $this->actingAs($owner, 'sanctum')->postJson('/api/v1/savings/goals', [
            'name' => 'Education', 'category' => 'education', 'target_amount_minor' => 500000, 'currency' => 'ETB',
        ])->assertCreated();

        $this->actingAs($other, 'sanctum')->postJson('/api/v1/savings/goals/'.$created->json('goal_id').'/entries', [
            'amount_minor' => 1000, 'entry_date' => now()->toDateString(),
        ])->assertNotFound();
    }
}
