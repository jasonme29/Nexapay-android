<?php

namespace App\\Http\\Controllers\\Api\\V1;

use App\\Http\\Controllers\\Controller;
use Illuminate\\Http\\JsonResponse;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;

class MerchantDashboardController extends Controller
{
    private const READ_ROLES = ['owner', 'accountant', 'auditor', 'cashier', 'operator'];

    public function show(Request $request): JsonResponse
    {
        abort_unless(in_array($request->user()->role, self::READ_ROLES, true), 403,
            'Your role cannot access the merchant dashboard.');

        $organizationId = $request->user()->organization_id;
        $today = now()->toDateString();
        $orders = DB::table('merchant_sales_orders')->where('organization_id', $organizationId);

        return response()->json([
            'as_of' => now()->toIso8601String(),
            'currency' => $request->user()->organization?->default_currency ?? 'ETB',
            'orders' => [
                'total' => (clone $orders)->count(),
                'today' => (clone $orders)->whereDate('created_at', $today)->count(),
                'draft' => (clone $orders)->where('status', 'draft')->count(),
                'awaiting_payment' => (clone $orders)->where('status', 'confirmed_unpaid')->count(),
                'cancelled' => (clone $orders)->where('status', 'cancelled')->count(),
            ],
            'inventory' => [
                'active_products' => DB::table('merchant_products')->where('organization_id', $organizationId)->where('is_active', true)->count(),
                'low_stock' => DB::table('merchant_products')->where('organization_id', $organizationId)
                    ->where('is_active', true)->whereColumn('quantity_on_hand', '<=', 'low_stock_threshold')->count(),
                'out_of_stock' => DB::table('merchant_products')->where('organization_id', $organizationId)
                    ->where('is_active', true)->where('quantity_on_hand', '<=', 0)->count(),
            ],
            'contacts' => [
                'customers' => DB::table('merchant_contacts')->where('organization_id', $organizationId)
                    ->where('contact_type', 'customer')->where('is_active', true)->count(),
                'suppliers' => DB::table('merchant_contacts')->where('organization_id', $organizationId)
                    ->where('contact_type', 'supplier')->where('is_active', true)->count(),
            ],
            'recent_orders' => DB::table('merchant_sales_orders')->where('organization_id', $organizationId)
                ->orderByDesc('created_at')->limit(5)
                ->get(['id', 'order_number', 'customer_name', 'currency', 'total_minor', 'status', 'created_at']),
        ]);
    }
}
