<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditEventLogger;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MerchantSalesOrderController extends Controller
{
    private const READ_ROLES = ['owner', 'accountant', 'auditor', 'cashier', 'operator'];
    private const WRITE_ROLES = ['owner', 'accountant', 'cashier'];

    public function index(Request $request): JsonResponse
    {
        $this->requireRole($request, self::READ_ROLES);
        $orders = DB::table('merchant_sales_orders')
            ->where('organization_id', $request->user()->organization_id)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        return response()->json(['orders' => $orders->map(
            fn (object $order): array => $this->payload($order)
        )]);
    }

    public function store(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:160'],
            'customer_email' => ['nullable', 'email:rfc', 'max:255'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.product_id' => ['required', 'uuid', 'distinct'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000000000'],
        ]);

        $organizationId = $request->user()->organization_id;
        $orderId = (string) Str::uuid();
        $orderNumber = 'NXSO-'.Str::upper(Str::random(12));

        $order = DB::transaction(function () use ($data, $request, $organizationId, $orderId, $orderNumber): object {
            $productIds = collect($data['items'])->pluck('product_id')->all();
            $products = DB::table('merchant_products')
                ->where('organization_id', $organizationId)
                ->where('is_active', true)
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($productIds)) {
                throw ValidationException::withMessages(['items' => ['One or more products are unavailable in this organization.']]);
            }

            $currency = null;
            $total = 0;
            $items = [];
            foreach ($data['items'] as $requested) {
                $product = $products->get($requested['product_id']);
                $quantity = (int) $requested['quantity'];
                $unitPrice = (int) $product->unit_price_minor;
                if ($currency !== null && $currency !== $product->currency) {
                    throw ValidationException::withMessages(['items' => ['A sales order cannot mix currencies.']]);
                }
                $currency = $product->currency;
                if ($unitPrice > 0 && $quantity > intdiv(PHP_INT_MAX, $unitPrice)) {
                    throw ValidationException::withMessages(['items' => ['Line total exceeds the supported amount range.']]);
                }
                $lineTotal = $unitPrice * $quantity;
                if ($total > PHP_INT_MAX - $lineTotal) {
                    throw ValidationException::withMessages(['items' => ['Order total exceeds the supported amount range.']]);
                }
                $total += $lineTotal;
                $items[] = [
                    'id' => (string) Str::uuid(),
                    'sales_order_id' => $orderId,
                    'product_id' => $product->id,
                    'product_sku' => $product->sku,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'unit_price_minor' => $unitPrice,
                    'line_total_minor' => $lineTotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('merchant_sales_orders')->insert([
                'id' => $orderId,
                'organization_id' => $organizationId,
                'order_number' => $orderNumber,
                'customer_name' => trim($data['customer_name']),
                'customer_email' => isset($data['customer_email']) ? mb_strtolower(trim($data['customer_email'])) : null,
                'currency' => $currency ?? 'ETB',
                'total_minor' => $total,
                'status' => 'draft',
                'created_by' => $request->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('merchant_sales_order_items')->insert($items);

            return DB::table('merchant_sales_orders')->where('id', $orderId)->first();
        }, attempts: 3);

        $audit->record($request, $organizationId, $request->user()->id, 'merchant.sales_order.created', 'merchant_sales_order', $orderId, [
            'currency' => $order->currency,
            'total_minor' => (int) $order->total_minor,
            'line_count' => count($data['items']),
        ]);

        return response()->json(['message' => 'Sales order draft created.', 'order' => $this->payload($order)], 201);
    }

    public function confirm(Request $request, string $orderId, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);
        $order = DB::transaction(function () use ($request, $orderId): object {
            $order = DB::table('merchant_sales_orders')
                ->where('id', $orderId)
                ->where('organization_id', $request->user()->organization_id)
                ->lockForUpdate()
                ->first();
            abort_unless($order, 404, 'Sales order not found.');
            abort_unless($order->status === 'draft', 409, 'Only draft orders can be confirmed.');

            $items = DB::table('merchant_sales_order_items')->where('sales_order_id', $orderId)->get();
            foreach ($items as $item) {
                $product = DB::table('merchant_products')
                    ->where('id', $item->product_id)
                    ->where('organization_id', $request->user()->organization_id)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();
                abort_unless($product, 409, 'A product in this order is no longer available.');
                if ((int) $product->quantity_on_hand < (int) $item->quantity) {
                    throw ValidationException::withMessages(['stock' => ['Insufficient stock for '.$item->product_name.'.']]);
                }

                $after = (int) $product->quantity_on_hand - (int) $item->quantity;
                DB::table('merchant_products')->where('id', $product->id)->update([
                    'quantity_on_hand' => $after,
                    'updated_at' => now(),
                ]);
                DB::table('inventory_movements')->insert([
                    'id' => (string) Str::uuid(),
                    'organization_id' => $request->user()->organization_id,
                    'product_id' => $product->id,
                    'movement_type' => 'reserve',
                    'quantity_delta' => -((int) $item->quantity),
                    'quantity_after' => $after,
                    'reference' => $order->order_number,
                    'note' => 'Stock reserved for confirmed sales order; payment not yet confirmed.',
                    'created_by' => $request->user()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('merchant_sales_orders')->where('id', $orderId)->update([
                'status' => 'confirmed_unpaid',
                'confirmed_at' => now(),
                'updated_at' => now(),
            ]);

            return DB::table('merchant_sales_orders')->where('id', $orderId)->first();
        }, attempts: 3);

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'merchant.sales_order.stock_reserved', 'merchant_sales_order', $orderId, [
            'total_minor' => (int) $order->total_minor,
            'currency' => $order->currency,
        ]);

        return response()->json(['message' => 'Order confirmed and stock reserved. Payment is still pending.', 'order' => $this->payload($order)]);
    }

    public function cancel(Request $request, string $orderId, AuditEventLogger $audit): JsonResponse
    {
        $this->requireRole($request, self::WRITE_ROLES);
        DB::transaction(function () use ($request, $orderId): void {
            $order = DB::table('merchant_sales_orders')
                ->where('id', $orderId)
                ->where('organization_id', $request->user()->organization_id)
                ->lockForUpdate()
                ->first();
            abort_unless($order, 404, 'Sales order not found.');
            abort_unless(in_array($order->status, ['draft', 'confirmed_unpaid'], true), 409, 'Only unpaid orders can be cancelled.');

            if ($order->status === 'confirmed_unpaid') {
                $items = DB::table('merchant_sales_order_items')->where('sales_order_id', $orderId)->get();
                foreach ($items as $item) {
                    $product = DB::table('merchant_products')
                        ->where('id', $item->product_id)
                        ->where('organization_id', $request->user()->organization_id)
                        ->lockForUpdate()
                        ->first();
                    abort_unless($product, 409, 'A reserved product is no longer available.');
                    $after = (int) $product->quantity_on_hand + (int) $item->quantity;
                    DB::table('merchant_products')->where('id', $product->id)->update([
                        'quantity_on_hand' => $after,
                        'updated_at' => now(),
                    ]);
                    DB::table('inventory_movements')->insert([
                        'id' => (string) Str::uuid(),
                        'organization_id' => $request->user()->organization_id,
                        'product_id' => $product->id,
                        'movement_type' => 'release',
                        'quantity_delta' => (int) $item->quantity,
                        'quantity_after' => $after,
                        'reference' => $order->order_number,
                        'note' => 'Stock reservation released after unpaid order cancellation.',
                        'created_by' => $request->user()->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::table('merchant_sales_orders')->where('id', $orderId)->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'updated_at' => now(),
            ]);
        }, attempts: 3);

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'merchant.sales_order.cancelled', 'merchant_sales_order', $orderId, [
            'stock_reservation_released' => true,
        ]);

        return response()->json(['message' => 'Unpaid sales order cancelled. Any stock reservation was released.']);
    }

    private function payload(object $order): array
    {
        $items = DB::table('merchant_sales_order_items')
            ->where('sales_order_id', $order->id)
            ->orderBy('created_at')
            ->get()
            ->map(fn (object $item): array => [
                'product_id' => $item->product_id,
                'sku' => $item->product_sku,
                'name' => $item->product_name,
                'quantity' => (int) $item->quantity,
                'unit_price_minor' => (int) $item->unit_price_minor,
                'line_total_minor' => (int) $item->line_total_minor,
            ]);

        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'currency' => $order->currency,
            'total_minor' => (int) $order->total_minor,
            'status' => $order->status,
            'confirmed_at' => $order->confirmed_at,
            'payment_confirmed_at' => $order->payment_confirmed_at,
            'created_at' => $order->created_at,
            'items' => $items,
        ];
    }

    private function requireRole(Request $request, array $roles): void
    {
        abort_unless(in_array($request->user()->role, $roles, true), 403, 'Your role cannot access sales orders.');
    }
}
