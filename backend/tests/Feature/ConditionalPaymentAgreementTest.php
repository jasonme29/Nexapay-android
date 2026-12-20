<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ConditionalPaymentAgreementTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email, string $role = 'owner'): User
    {
        $organization = Organization::query()->create([
            'id' => (string) Str::uuid(),
            'legal_name' => 'Conditional Test '.$email,
            'display_name' => 'Conditional Test',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);
        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Agreement User',
            'email' => $email,
            'password' => 'A-Strong-Password-2026',
            'role' => $role,
        ]);
    }

    private function createAgreement(User $buyer, string $sellerEmail): \Illuminate\Testing\TestResponse
    {
        return $this->actingAs($buyer, 'sanctum')->postJson('/api/v1/conditional-payments', [
            'seller_email' => $sellerEmail,
            'title' => 'Laptop purchase',
            'description' => 'Agreement draft only',
            'amount_minor' => 12500000,
            'currency' => 'ETB',
            'terms' => ['Seller delivers the specified laptop.', 'Buyer inspects before acknowledging completion.'],
            'dispute_window_hours' => 72,
        ]);
    }

    public function test_buyer_creates_terms_and_seller_accepts_without_claiming_escrow(): void
    {
        $buyer = $this->user('conditional-buyer@example.test');
        $seller = $this->user('conditional-seller@example.test');
        $created = $this->createAgreement($buyer, $seller->email)->assertCreated()
            ->assertJsonPath('status', 'awaiting_seller_acceptance')
            ->assertJsonPath('partner_funding_status', 'not_connected');

        $id = $created->json('transaction_id');
        $token = $created->json('seller_invitation.token');

        $this->actingAs($seller, 'sanctum')
            ->postJson('/api/v1/conditional-payments/accept-seller', ['token' => $token])
            ->assertOk()
            ->assertJsonPath('status', 'awaiting_authorized_partner')
            ->assertJsonPath('partner_funding_status', 'not_connected');

        $this->actingAs($buyer, 'sanctum')
            ->getJson('/api/v1/conditional-payments/'.$id)
            ->assertOk()
            ->assertJsonPath('transaction.status', 'awaiting_authorized_partner')
            ->assertJsonPath('transaction.terms.0', 'Seller delivers the specified laptop.')
            ->assertJsonPath('escrow_available', false)
            ->assertJsonCount(2, 'events');
    }

    public function test_seller_invitation_is_bound_to_email_and_token_is_single_use(): void
    {
        $buyer = $this->user('conditional-buyer2@example.test');
        $seller = $this->user('conditional-seller2@example.test');
        $wrong = $this->user('conditional-wrong@example.test');
        $created = $this->createAgreement($buyer, $seller->email)->assertCreated();
        $token = $created->json('seller_invitation.token');

        $this->actingAs($wrong, 'sanctum')
            ->postJson('/api/v1/conditional-payments/accept-seller', ['token' => $token])
            ->assertNotFound();

        $this->actingAs($seller, 'sanctum')
            ->postJson('/api/v1/conditional-payments/accept-seller', ['token' => $token])
            ->assertOk();

        $this->actingAs($seller, 'sanctum')
            ->postJson('/api/v1/conditional-payments/accept-seller', ['token' => $token])
            ->assertNotFound();
    }

    public function test_buyer_can_cancel_before_partner_funding_and_outsiders_cannot_view(): void
    {
        $buyer = $this->user('conditional-buyer3@example.test');
        $outsider = $this->user('conditional-outsider@example.test');
        $seller = $this->user('conditional-seller3@example.test');
        $created = $this->createAgreement($buyer, $seller->email)->assertCreated();
        $id = $created->json('transaction_id');

        $this->actingAs($outsider, 'sanctum')->getJson('/api/v1/conditional-payments/'.$id)
            ->assertNotFound();

        $this->actingAs($buyer, 'sanctum')->postJson('/api/v1/conditional-payments/'.$id.'/cancel')
            ->assertOk();

        $this->actingAs($buyer, 'sanctum')->getJson('/api/v1/conditional-payments/'.$id)
            ->assertOk()->assertJsonPath('transaction.status', 'cancelled')
            ->assertJsonPath('transaction.partner_funding_status', 'not_connected');
    }

    public function test_operator_cannot_create_conditional_payment_agreement(): void
    {
        $operator = $this->user('conditional-operator@example.test', 'operator');
        $this->createAgreement($operator, 'seller@example.test')->assertForbidden();
    }
}
