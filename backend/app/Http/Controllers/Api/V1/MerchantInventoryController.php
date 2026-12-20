<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditEventLogger;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MerchantInventoryController extends Controller
{
    private const READ_ROLES = ['owner', 'accountant', 'auditor', 'cashier', 'operator'];
    private const WRITE_ROLES = ['owner', 'accountant', 'cashier'];

    public function index(Request $request): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);
        $products = DB::table('merchant_products')
            ->where('organization_id', $request->user()->organization_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json(['products' => $products->map(fn ($product): array => [
            'id' => $product->id,
            'sku' => $product->sku,
            'name' => $product->name,
            'description' => $product->description,
            'unit_price_minor' => (int) $product->unit_price_minor,
            'currency' => $product->currency,
            'quantity_on_hand' => (int) $product->quantity_on_hand,
            'low_stock_threshold' => (int) $product->low_stock_threshold,
            'stock_status' => (int) $product->quantity_on_hand <= (int) $product->low_stock_threshold ? 'low_stock' : 'in_stock',
        ])]);
    }

    public function store(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:64', 'regex:/^[A-Za-z0-9._-]+$/'],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'unit_price_minor' => ['required', 'integer', 'min:0', 'max:100000000000'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'opening_quantity' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'low_stock_threshold' => ['sometimes', 'integer', 'min:0', 'max:1000000'],
        ]);

        $duplicateSku = DB::table('merchant_products')
            ->where('organization_id', $request->user()->organization_id)
            ->where('sku', trim($data['sku']))
            ->exists();
        if ($duplicateSku) {
            throw ValidationException::withMessages(['sku' => ['This SKU already exists in your organization.']]);
        }

        $id = (string) Str::uuid();
        DB::transaction(function () use ($data, $request, $id): void {
            DB::table('merchant_products')->insert([
                'id' => $id,
                'organization_id' => $request->user()->organization_id,
                'sku' => trim($data['sku']),
                'name' => trim($data['name']),
                'description' => $data['description'] ?? null,
                'unit_price_minor' => $data['unit_price_minor'],
                'currency' => $data['currency'],
                'quantity_on_hand' => $data['opening_quantity'],
                'low_stock_threshold' => $data['low_stock_threshold'] ?? 5,
                'is_active' => true,
                'created_by' => $request->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            if ($data['opening_quantity'] > 0) {
                DB::table('inventory_movements')->insert([
                    'id' => (string) Str::uuid(),
                    'organization_id' => $request->user()->organization_id,
                    'product_id' => $id,
                    'movement_type' => 'opening',
                    'quantity_delta' => $data['opening_quantity'],
                    'quantity_after' => $data['opening_quantity'],
                    'note' => 'Opening stock',
                    'created_by' => $request->user()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'merchant.product.created', 'merchant_product', $id, [
            'currency' => $data['currency'],
            'opening_quantity' => (int) $data['opening_quantity'],
        ]);
        return response()->json(['message' => 'Product created.', 'product_id' => $id], 201);
    }

    public function moveStock(Request $request, string $productId, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);
        $data = $request->validate([
            'movement_type' => ['required', 'in:receive,sale,return,damage,set_count'],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'reference' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:200'],
        ]);
        if ($data['quantity'] === 0 && $data['movement_type'] !== 'set_count') {
            throw ValidationException::withMessages(['quantity' => ['Quantity must be greater than zero.']]);
        }

        $movementId = (string) Str::uuid();
        $result = DB::transaction(function () use ($data, $request, $productId, $movementId): array {
            $product = DB::table('merchant_products')
                ->where('id', $productId)
                ->where('organization_id', $request->user()->organization_id)
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();
            abort_unless($product, 404, 'Product not found.');

            $current = (int) $product->quantity_on_hand;
            $delta = match ($data['movement_type']) {
                'receive', 'return' => (int) $data['quantity'],
                'sale', 'damage' => -((int) $data['quantity']),
                'set_count' => (int) $data['quantity'] - $current,
            };
            $after = $current + $delta;
            if ($after < 0) {
                throw ValidationException::withMessages(['quantity' => ['This movement would make stock negative.']]);
            }

            DB::table('merchant_products')->where('id', $productId)->update(['quantity_on_hand' => $after, 'updated_at' => now()]);
            DB::table('inventory_movements')->insert([
                'id' => $movementId,
                'organization_id' => $request->user()->organization_id,
                'product_id' => $productId,
                'movement_type' => $data['movement_type'],
                'quantity_delta' => $delta,
                'quantity_after' => $after,
                'reference' => $data['reference'] ?? null,
                'note' => $data['note'] ?? null,
                'created_by' => $request->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return ['quantity_on_hand' => $after, 'quantity_delta' => $delta];
        });

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'merchant.inventory.movement_recorded', 'inventory_movement', $movementId, [
            'movement_type' => $data['movement_type'],
            'quantity_delta' => $result['quantity_delta'],
            'quantity_after' => $result['quantity_on_hand'],
        ]);

        return response()->json(['message' => 'Inventory updated.', 'movement_id' => $movementId] + $result, 201);
    }

    public function history(Request $request, string $productId): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);
        $product = DB::table('merchant_products')
            ->where('id', $productId)
            ->where('organization_id', $request->user()->organization_id)
            ->first();
        abort_unless($product, 404, 'Product not found.');

        $movements = DB::table('inventory_movements')
            ->where('organization_id', $request->user()->organization_id)
            ->where('product_id', $productId)
            ->orderByDesc('created_at')
            ->limit(100)
            ->get();

        return response()->json(['movements' => $movements]);
    }

    private function requireRole(Request $request, array $roles): void
    {
        abort_unless(in_array($request->user()->role, $roles, true), 403, 'Your role cannot access inventory management.');
    }
}
