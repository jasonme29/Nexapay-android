<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class MerchantCreditTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email, string $role = 'owner'): User
    {
        $org = Organization::query()->create([
            'id' => (string) Str::uuid(), 'legal_name' => 'Credit '.$email,
            'display_name' => 'Credit Merchant', 'country_code' => 'ET',
            'default_currency' => 'ETB', 'status' => 'active',
        ]);
        return User::query()->create([
            'organization_id' => $org->id, 'name' => 'Merchant User',
            'email' => $email, 'password' => 'A-Strong-Password-2026', 'role' => $role,
        ]);
    }

    public function test_owner_can_record_customer_charge_and_payment_and_view_balance(): void
    {
        $user = $this->user('credit-owner@example.test');
        $contact = $this->actingAs($user, 'sanctum')->postJson('/api/v1/merchant/contacts', [
            'type' => 'customer', 'name' => 'Customer One',
        ])->assertCreated()->json('contact.id');

        $this->postJson("/api/v1/merchant/contacts/{$contact}/credit/entries", [
            'type' => 'charge', 'amount_minor' => 25000, 'currency' => 'ETB',
        ])->assertCreated();
        $this->postJson("/api/v1/merchant/contacts/{$contact}/credit/entries", [
            'type' => 'payment', 'amount_minor' => 5000, 'currency' => 'ETB',
        ])->assertCreated();

        $this->getJson('/api/v1/merchant/credit/receivables')
            ->assertOk()->assertJsonPath('receivables.data.0.balance_minor', 20000);
        $this->getJson("/api/v1/merchant/contacts/{$contact}/credit/entries")
            ->assertOk()->assertJsonPath('entries.total', 2);
    }

    public function test_credit_entries_are_tenant_scoped_and_role_protected(): void
    {
        $owner = $this->user('credit-owner-two@example.test');
        $auditor = $this->user('credit-auditor@example.test', 'auditor');
        $contact = $this->actingAs($owner, 'sanctum')->postJson('/api/v1/merchant/contacts', [
            'type' => 'customer', 'name' => 'Scoped Customer',
        ])->assertCreated()->json('contact.id');

        $this->actingAs($auditor, 'sanctum')
            ->postJson("/api/v1/merchant/contacts/{$contact}/credit/entries", [
                'type' => 'charge', 'amount_minor' => 1000,
            ])->assertForbidden();

        $this->actingAs($auditor, 'sanctum')
            ->getJson("/api/v1/merchant/contacts/{$contact}/credit/entries")
            ->assertNotFound();
    }

    public function test_invalid_credit_entry_is_rejected(): void
    {
        $owner = $this->user('credit-validation@example.test');
        $contact = $this->actingAs($owner, 'sanctum')->postJson('/api/v1/merchant/contacts', [
            'type' => 'customer', 'name' => 'Validation Customer',
        ])->assertCreated()->json('contact.id');

        $this->postJson("/api/v1/merchant/contacts/{$contact}/credit/entries", [
            'type' => 'loan', 'amount_minor' => 0,
        ])->assertUnprocessable();
    }
}
