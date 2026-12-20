<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class PaymentProviderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'payment_providers.chapa.enabled' => true,
            'payment_providers.chapa.mode' => 'test',
            'payment_providers.chapa.secret_key' => 'CHAPA_TEST_fake',
            'payment_providers.chapa.webhook_secret' => 'webhook-test-secret',
            'payment_providers.chapa.base_url' => 'https://api.chapa.global',
            'payment_providers.chapa.timeout' => 10,
        ]);
    }

    private function owner(): User
    {
        $organization = Organization::query()->create([
            'legal_name' => 'Test PLC',
            'display_name' => 'Test PLC',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);

        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Test Owner',
            'email' => Str::uuid().'@example.test',
            'password' => 'A-Strong-Password-2026',
            'role' => 'owner',
            'status' => 'active',
        ]);
    }

    public function test_checkout_is_created_with_chapa_and_idempotency_is_preserved(): void
    {
        Http::fake([
            'api.chapa.global/v2/payments/methods' => Http::response([
                'status' => 'success',
                'data' => [[
                    'slug' => 'telebirr',
                    'can_process_payments' => true,
                    'supported_currencies' => ['ETB' => ['countries' => ['ET' => ['is_enabled' => true]]]],
                ]],
            ], 200),
            'api.chapa.global/v2/payments/hosted' => Http::response([
                'status' => 'success',
                'data' => ['checkout_url' => 'https://checkout.chapa.global/test-ref', 'expires_at' => '2026-12-20T00:00:00Z'],
            ], 200),
        ]);

        $user = $this->owner();
        $payload = [
            'amount_minor' => 1500,
            'currency' => 'ETB',
            'customer' => ['first_name' => 'A', 'last_name' => 'B', 'email' => 'a@example.test'],
            'idempotency_key' => 'payment-operation-00001',
        ];

        $first = $this->actingAs($user)->postJson('/api/v1/payments/checkout', $payload)->assertCreated()
            ->assertJsonPath('payment.status', 'checkout_pending')
            ->assertJsonPath('payment.amount_minor', 1500);

        $this->actingAs($user)->postJson('/api/v1/payments/checkout', $payload)->assertOk()
            ->assertJsonPath('payment.id', $first->json('payment.id'));

        Http::assertSentCount(2);
    }

    public function test_checkout_is_disabled_without_provider_configuration(): void
    {
        config(['payment_providers.chapa.enabled' => false]);
        $this->actingAs($this->owner())->postJson('/api/v1/payments/checkout', [
            'amount_minor' => 1500,
            'currency' => 'ETB',
            'customer' => ['first_name' => 'A', 'last_name' => 'B', 'email' => 'a@example.test'],
            'idempotency_key' => 'payment-operation-00002',
        ])->assertStatus(503)->assertJsonPath('status', 'not_configured');
    }

    public function test_chapa_webhook_requires_valid_raw_body_signature(): void
    {
        $this->postJson('/api/v1/webhooks/chapa', ['webhook_type' => 'payment'])
            ->assertUnauthorized();
    }

    public function test_provider_status_never_exposes_secrets(): void
    {
        $this->actingAs($this->owner())->getJson('/api/v1/providers')
            ->assertOk()
            ->assertJsonPath('providers.0.configured', true)
            ->assertJsonMissing(['secret_key' => 'CHAPA_TEST_fake']);
    }
    private function paymentIntent(User $user, string $reference, string $status = 'checkout_pending'): string
    {
        $id = (string) Str::uuid();
        \Illuminate\Support\Facades\DB::table('payment_intents')->insert([
            'id' => $id,
            'organization_id' => $user->organization_id,
            'provider_code' => 'chapa',
            'merchant_reference' => $reference,
            'idempotency_key' => 'history-'.$reference,
            'amount_minor' => 2500,
            'currency' => 'ETB',
            'status' => $status,
            'description' => 'History test',
            'created_by' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return $id;
    }

    public function test_payment_history_is_tenant_scoped_and_exposes_safe_receipt_fields(): void
    {
        $owner = $this->owner();
        $firstId = $this->paymentIntent($owner, 'NXHISTORY0000000001', 'provider_confirmed');
        $secondId = $this->paymentIntent($owner, 'NXHISTORY0000000002', 'checkout_pending');

        $response = $this->actingAs($owner)->getJson('/api/v1/payments')
            ->assertOk()
            ->assertJsonPath('payments.total', 2)
            ->assertJsonPath('payments.data.0.id', $secondId)
            ->assertJsonPath('payments.data.1.id', $firstId)
            ->assertJsonPath('payments.data.1.status', 'provider_confirmed')
            ->assertJsonPath('payments.data.1.amount_minor', 2500)
            ->assertJsonMissingPath('payments.data.1.safe_error');

        $this->assertSame('ETB', $response->json('payments.data.1.currency'));
    }

    public function test_non_finance_user_only_sees_payments_they_created(): void
    {
        $owner = $this->owner();
        $operator = User::query()->create([
            'organization_id' => $owner->organization_id,
            'name' => 'Cashier',
            'email' => Str::uuid().'@example.test',
            'password' => 'A-Strong-Password-2026',
            'role' => 'cashier',
            'status' => 'active',
        ]);
        $this->paymentIntent($owner, 'NXOWNER000000000001');
        $operatorPayment = $this->paymentIntent($operator, 'NXOPERATOR000000001');

        $this->actingAs($operator)->getJson('/api/v1/payments')
            ->assertOk()
            ->assertJsonPath('payments.total', 1)
            ->assertJsonPath('payments.data.0.id', $operatorPayment);
    }

    public function test_non_finance_user_cannot_open_another_users_payment_record(): void
    {
        $owner = $this->owner();
        $operator = User::query()->create([
            'organization_id' => $owner->organization_id,
            'name' => 'Cashier',
            'email' => Str::uuid().'@example.test',
            'password' => 'A-Strong-Password-2026',
            'role' => 'cashier',
            'status' => 'active',
        ]);
        $ownerPayment = $this->paymentIntent($owner, 'NXOWNERDETAIL000001');

        $this->actingAs($operator)->getJson('/api/v1/payments/'.$ownerPayment)
            ->assertNotFound();
    }

}
