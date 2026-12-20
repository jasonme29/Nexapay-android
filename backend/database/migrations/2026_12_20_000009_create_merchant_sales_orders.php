<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchant_sales_orders', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->string('order_number', 32);
            $table->string('customer_name', 160);
            $table->string('customer_email', 255)->nullable();
            $table->string('currency', 3);
            $table->bigInteger('total_minor');
            $table->string('status', 32)->default('draft');
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('confirmed_at')->nullable();
            $table->timestampTz('payment_confirmed_at')->nullable();
            $table->timestampTz('cancelled_at')->nullable();
            $table->timestampsTz();
            $table->unique(['organization_id', 'order_number'], 'merchant_order_org_number_unique');
            $table->index(['organization_id', 'status', 'created_at'], 'merchant_order_org_status_idx');
        });

        Schema::create('merchant_sales_order_items', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('sales_order_id')->constrained('merchant_sales_orders')->restrictOnDelete();
            $table->foreignUuid('product_id')->constrained('merchant_products')->restrictOnDelete();
            $table->string('product_sku', 64);
            $table->string('product_name', 160);
            $table->bigInteger('quantity');
            $table->bigInteger('unit_price_minor');
            $table->bigInteger('line_total_minor');
            $table->timestampsTz();
            $table->index(['sales_order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchant_sales_order_items');
        Schema::dropIfExists('merchant_sales_orders');
    }
};
