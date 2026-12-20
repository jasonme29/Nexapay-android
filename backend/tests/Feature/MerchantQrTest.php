<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class MerchantQrTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email, string $role = 'owner'): User
    {
        $organization = Organization::query()->create([
            'id' => (string) Str::uuid(),
            'legal_name' => 'QR '.$email,
            'display_name' => 'QR Merchant',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);

        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'QR User',
            'email' => $email,
            'password' => 'A-Strong-Password-2026',
            'role' => $role,
            'status' => 'active',
        ]);
    }

    public function test_owner_can_create_and_resolve_a_signed_merchant_qr_without_moving_money(): void
    {
        $owner = $this->user('qr-owner@example.test');

        $created = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/merchant/qr-codes', [
                'amount_minor' => 12500,
                'currency' => 'ETB',
                'reference' => 'INV-1001',
                'description' => 'Invoice 1001',
            ])->assertCreated()
            ->assertJsonPath('qr_code.amount_minor', 12500)
            ->assertJsonPath('qr_code.status', 'active');

        $payload = $created->json('qr_code.payload');
        $this->assertStringStartsWith('NEXAPAYQR1:', $payload);

        $customer = $this->user('qr-customer@example.test');
        $resolved = $this->actingAs($customer, 'sanctum')
            ->postJson('/api/v1/qr/resolve', ['payload' => $payload])
            ->assertOk()
            ->assertJsonPath('merchant.display_name', 'QR Merchant')
            ->assertJsonPath('request.amount_minor', 12500)
            ->assertJsonPath('payment_initiation_available', false);

        $this->assertStringContainsString('No payment has been initiated', $resolved->json('notice'));
        $this->assertDatabaseHas('merchant_qr_codes', [
            'id' => $created->json('qr_code.id'),
            'scan_count' => 1,
        ]);
    }

    public function test_tampered_qr_signature_is_rejected(): void
    {
        $owner = $this->user('qr-tamper-owner@example.test');
        $created = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/merchant/qr-codes', ['description' => 'Signed QR'])
            ->assertCreated();

        $payload = $created->json('qr_code.payload');
        $tampered = substr($payload, 0, -1).(substr($payload, -1) === '0' ? '1' : '0');

        $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/qr/resolve', ['payload' => $tampered])
            ->assertUnprocessable();
    }

    public function test_expired_qr_cannot_be_resolved(): void
    {
        $owner = $this->user('qr-expiry-owner@example.test');
        $created = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/merchant/qr-codes', [
                'expires_at' => now()->addMinutes(5)->toIso8601String(),
            ])->assertCreated();

        $this->travel(6)->minutes();
        $this->postJson('/api/v1/qr/resolve', ['payload' => $created->json('qr_code.payload')])
            ->assertGone();
        $this->travelBack();
    }

    public function test_only_the_owning_organization_can_revoke_its_qr(): void
    {
        $owner = $this->user('qr-revoke-owner@example.test');
        $other = $this->user('qr-revoke-other@example.test');

        $created = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/merchant/qr-codes', ['description' => 'Revocable QR'])
            ->assertCreated();

        $this->actingAs($other, 'sanctum')
            ->deleteJson('/api/v1/merchant/qr-codes/'.$created->json('qr_code.id'))
            ->assertNotFound();

        $this->actingAs($owner, 'sanctum')
            ->deleteJson('/api/v1/merchant/qr-codes/'.$created->json('qr_code.id'))
            ->assertOk();

        $this->postJson('/api/v1/qr/resolve', ['payload' => $created->json('qr_code.payload')])
            ->assertGone();
    }
}
