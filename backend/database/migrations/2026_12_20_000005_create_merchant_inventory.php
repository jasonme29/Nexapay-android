<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchant_products', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->string('sku', 64);
            $table->string('name', 160);
            $table->text('description')->nullable();
            $table->bigInteger('unit_price_minor')->default(0);
            $table->string('currency', 3)->default('ETB');
            $table->bigInteger('quantity_on_hand')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(5);
            $table->boolean('is_active')->default(true);
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->unique(['organization_id', 'sku'], 'merchant_product_org_sku_unique');
            $table->index(['organization_id', 'is_active']);
        });

        Schema::create('inventory_movements', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('product_id')->constrained('merchant_products')->restrictOnDelete();
            $table->string('movement_type', 24);
            $table->bigInteger('quantity_delta');
            $table->bigInteger('quantity_after');
            $table->string('reference', 120)->nullable();
            $table->string('note', 200)->nullable();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->index(['organization_id', 'product_id', 'created_at'], 'inventory_product_history_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
        Schema::dropIfExists('merchant_products');
    }
};
