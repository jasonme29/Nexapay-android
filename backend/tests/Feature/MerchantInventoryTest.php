<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MerchantInventoryTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'owner', string $email = 'merchant@example.test'): User
    {
        $organization = Organization::query()->create([
            'legal_name' => 'Merchant Test PLC', 'display_name' => 'Merchant Test',
            'country_code' => 'ET', 'default_currency' => 'ETB', 'status' => 'active',
        ]);
        return User::query()->create([
            'organization_id' => $organization->id, 'name' => 'Merchant User',
            'email' => $email, 'password' => 'A-Strong-Password-2026', 'role' => $role,
        ]);
    }

    public function test_owner_can_create_product_and_record_stock_sale(): void
    {
        $user = $this->user();
        $created = $this->actingAs($user, 'sanctum')->postJson('/api/v1/merchant/products', [
            'sku' => 'SKU-001', 'name' => 'Coffee', 'unit_price_minor' => 25000,
            'currency' => 'ETB', 'opening_quantity' => 20,
        ])->assertCreated();
        $id = $created->json('product_id');

        $this->postJson('/api/v1/merchant/products/'.$id.'/movements', [
            'movement_type' => 'sale', 'quantity' => 3, 'reference' => 'SALE-001',
        ])->assertCreated()->assertJsonPath('quantity_on_hand', 17);

        $this->getJson('/api/v1/merchant/products')->assertOk()
            ->assertJsonPath('products.0.quantity_on_hand', 17);
        $this->assertDatabaseHas('inventory_movements', ['product_id' => $id, 'movement_type' => 'sale', 'quantity_delta' => -3]);
    }

    public function test_stock_cannot_become_negative(): void
    {
        $user = $this->user();
        $created = $this->actingAs($user, 'sanctum')->postJson('/api/v1/merchant/products', [
            'sku' => 'SKU-002', 'name' => 'Tea', 'unit_price_minor' => 10000,
            'currency' => 'ETB', 'opening_quantity' => 2,
        ])->assertCreated();
        $this->postJson('/api/v1/merchant/products/'.$created->json('product_id').'/movements', [
            'movement_type' => 'sale', 'quantity' => 5,
        ])->assertUnprocessable();
    }

    public function test_stock_count_can_set_quantity_to_zero(): void
    {
        $user = $this->user();
        $created = $this->actingAs($user, 'sanctum')->postJson('/api/v1/merchant/products', [
            'sku' => 'SKU-ZERO', 'name' => 'Zero stock item', 'unit_price_minor' => 1000,
            'currency' => 'ETB', 'opening_quantity' => 4,
        ])->assertCreated();

        $this->postJson('/api/v1/merchant/products/'.$created->json('product_id').'/movements', [
            'movement_type' => 'set_count', 'quantity' => 0,
        ])->assertCreated()->assertJsonPath('quantity_on_hand', 0);
    }

    public function test_product_access_is_tenant_scoped(): void
    {
        $owner = $this->user('owner', 'merchant1@example.test');
        $created = $this->actingAs($owner, 'sanctum')->postJson('/api/v1/merchant/products', [
            'sku' => 'SKU-003', 'name' => 'Milk', 'unit_price_minor' => 5000,
            'currency' => 'ETB', 'opening_quantity' => 5,
        ])->assertCreated();

        $other = $this->user('owner', 'merchant2@example.test');
        $this->actingAs($other, 'sanctum')->getJson('/api/v1/merchant/products/'.$created->json('product_id').'/movements')->assertNotFound();
    }
}
