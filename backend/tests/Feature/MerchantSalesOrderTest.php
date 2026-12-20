<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class MerchantSalesOrderTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email = 'sales-owner@example.test', string $role = 'owner'): User
    {
        $organization = Organization::query()->create([
            'id' => (string) Str::uuid(),
            'legal_name' => 'Sales Test '.$email,
            'display_name' => 'Sales Test',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);
        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Sales User',
            'email' => $email,
            'password' => 'A-Strong-Password-2026',
            'role' => $role,
        ]);
    }

    private function product(User $user, int $quantity = 10): string
    {
        $id = (string) Str::uuid();
        DB::table('merchant_products')->insert([
            'id' => $id,
            'organization_id' => $user->organization_id,
            'sku' => 'SKU-'.Str::upper(Str::random(8)),
            'name' => 'Test laptop',
            'unit_price_minor' => 2500000,
            'currency' => 'ETB',
            'quantity_on_hand' => $quantity,
            'low_stock_threshold' => 2,
            'is_active' => true,
            'created_by' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return $id;
    }

    private function createOrder(User $user, string $productId, int $quantity = 2): \Illuminate\Testing\TestResponse
    {
        return $this->actingAs($user, 'sanctum')->postJson('/api/v1/merchant/orders', [
            'customer_name' => 'Customer One',
            'customer_email' => 'customer@example.test',
            'items' => [['product_id' => $productId, 'quantity' => $quantity]],
        ]);
    }

    public function test_order_draft_snapshots_price_without_deducting_stock_until_confirmation(): void
    {
        $user = $this->user();
        $productId = $this->product($user, 10);

        $response = $this->createOrder($user, $productId, 2)
            ->assertCreated()
            ->assertJsonPath('order.status', 'draft')
            ->assertJsonPath('order.total_minor', 5000000)
            ->assertJsonPath('order.items.0.quantity', 2)
            ->assertJsonPath('order.items.0.unit_price_minor', 2500000);

        $this->assertDatabaseHas('merchant_products', ['id' => $productId, 'quantity_on_hand' => 10]);
        $this->assertDatabaseHas('merchant_sales_orders', ['id' => $response->json('order.id'), 'status' => 'draft']);
    }

    public function test_confirm_reserves_stock_and_cancel_releases_it(): void
    {
        $user = $this->user('reserve-sales@example.test');
        $productId = $this->product($user, 8);
        $created = $this->createOrder($user, $productId, 3)->assertCreated();
        $orderId = $created->json('order.id');

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/merchant/orders/'.$orderId.'/confirm')
            ->assertOk()->assertJsonPath('order.status', 'confirmed_unpaid');

        $this->assertDatabaseHas('merchant_products', ['id' => $productId, 'quantity_on_hand' => 5]);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $productId, 'movement_type' => 'reserve', 'quantity_delta' => -3]);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/merchant/orders/'.$orderId.'/cancel')
            ->assertOk();

        $this->assertDatabaseHas('merchant_products', ['id' => $productId, 'quantity_on_hand' => 8]);
        $this->assertDatabaseHas('merchant_sales_orders', ['id' => $orderId, 'status' => 'cancelled']);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $productId, 'movement_type' => 'release', 'quantity_delta' => 3]);
    }

    public function test_insufficient_stock_does_not_partially_reserve_order_items(): void
    {
        $user = $this->user('insufficient-sales@example.test');
        $productId = $this->product($user, 1);
        $created = $this->createOrder($user, $productId, 2)->assertCreated();
        $orderId = $created->json('order.id');

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/merchant/orders/'.$orderId.'/confirm')
            ->assertUnprocessable();

        $this->assertDatabaseHas('merchant_products', ['id' => $productId, 'quantity_on_hand' => 1]);
        $this->assertDatabaseHas('merchant_sales_orders', ['id' => $orderId, 'status' => 'draft']);
        $this->assertDatabaseMissing('inventory_movements', ['reference' => $created->json('order.order_number'), 'movement_type' => 'reserve']);
    }

    public function test_order_creation_rejects_products_from_another_organization(): void
    {
        $owner = $this->user('sales-tenant-owner@example.test');
        $other = $this->user('sales-other-owner@example.test');
        $foreignProduct = $this->product($other);

        $this->createOrder($owner, $foreignProduct)->assertUnprocessable();
    }

    public function test_operator_cannot_create_sales_orders(): void
    {
        $operator = $this->user('sales-operator@example.test', 'operator');
        $productId = $this->product($operator);
        $this->createOrder($operator, $productId)->assertForbidden();
    }
    public function test_chapa_checkout_is_bound_to_order_and_verified_webhook_confirms_order_payment(): void
    {
        config([
            'payment_providers.chapa.enabled' => true,
            'payment_providers.chapa.mode' => 'test',
            'payment_providers.chapa.secret_key' => 'CHAPA_TEST_fake',
            'payment_providers.chapa.webhook_secret' => 'webhook-test-secret',
            'payment_providers.chapa.base_url' => 'https://api.chapa.global',
            'payment_providers.chapa.timeout' => 10,
        ]);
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
                'data' => ['checkout_url' => 'https://checkout.chapa.global/order-test'],
            ], 200),
            'api.chapa.global/v2/payments/chapa-order-ref/verify' => Http::response([
                'status' => 'success',
                'data' => [
                    'status' => 'SUCCESS',
                    'amount' => 5000000,
                    'currency' => 'ETB',
                    'merchant_reference' => 'NXORDERPAYMENT0000001',
                ],
            ], 200),
        ]);

        $user = $this->user('order-payment@example.test');
        $productId = $this->product($user, 5);
        $order = $this->createOrder($user, $productId, 2)->assertCreated();
        $orderId = $order->json('order.id');
        $this->actingAs($user, 'sanctum')->postJson('/api/v1/merchant/orders/'.$orderId.'/confirm')->assertOk();

        $checkout = $this->actingAs($user, 'sanctum')->postJson('/api/v1/payments/checkout', [
            'amount_minor' => 5000000,
            'currency' => 'ETB',
            'customer' => ['first_name' => 'Customer', 'last_name' => 'One', 'email' => 'customer@example.test'],
            'idempotency_key' => 'sales-order-payment-00001',
            'sales_order_id' => $orderId,
        ])->assertCreated()
            ->assertJsonPath('payment.sales_order_id', $orderId)
            ->assertJsonPath('payment.status', 'checkout_pending');
        $paymentId = $checkout->json('payment.id');
        $merchantReference = $checkout->json('payment.merchant_reference');

        Http::fake([
            'api.chapa.global/v2/payments/chapa-order-ref/verify' => Http::response([
                'status' => 'success',
                'data' => [
                    'status' => 'SUCCESS',
                    'amount' => 5000000,
                    'currency' => 'ETB',
                    'merchant_reference' => $merchantReference,
                ],
            ], 200),
        ]);

        $event = [
            'webhook_type' => 'payment',
            'mode' => 'test',
            'event' => 'payment.success',
            'status' => 'success',
            'merchant_reference' => $merchantReference,
            'chapa_reference' => 'chapa-order-ref',
        ];
        $raw = json_encode($event, JSON_THROW_ON_ERROR);
        $signature = hash_hmac('sha256', $raw, 'webhook-test-secret');
        $this->call('POST', '/api/v1/webhooks/chapa', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_CHAPA_SIGNATURE' => $signature,
        ], $raw)->assertOk();

        $this->assertDatabaseHas('payment_intents', ['id' => $paymentId, 'status' => 'provider_confirmed', 'sales_order_id' => $orderId]);
        $this->assertDatabaseHas('merchant_sales_orders', ['id' => $orderId, 'status' => 'payment_confirmed']);
    }

    public function test_order_checkout_rejects_amount_mismatch(): void
    {
        config([
            'payment_providers.chapa.enabled' => true,
            'payment_providers.chapa.mode' => 'test',
            'payment_providers.chapa.secret_key' => 'CHAPA_TEST_fake',
            'payment_providers.chapa.webhook_secret' => 'webhook-test-secret',
            'payment_providers.chapa.base_url' => 'https://api.chapa.global',
            'payment_providers.chapa.timeout' => 10,
        ]);
        $user = $this->user('order-mismatch@example.test');
        $productId = $this->product($user, 5);
        $order = $this->createOrder($user, $productId, 2)->assertCreated();
        $orderId = $order->json('order.id');
        $this->actingAs($user, 'sanctum')->postJson('/api/v1/merchant/orders/'.$orderId.'/confirm')->assertOk();

        $this->actingAs($user, 'sanctum')->postJson('/api/v1/payments/checkout', [
            'amount_minor' => 100,
            'currency' => 'ETB',
            'customer' => ['first_name' => 'Customer', 'last_name' => 'One', 'email' => 'customer@example.test'],
            'idempotency_key' => 'sales-order-payment-00002',
            'sales_order_id' => $orderId,
        ])->assertUnprocessable();

        $this->assertDatabaseMissing('payment_intents', ['sales_order_id' => $orderId]);
    }

}
