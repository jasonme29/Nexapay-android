<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_intents', function (Blueprint $table): void {
            $table->foreignUuid('sales_order_id')->nullable()->constrained('merchant_sales_orders')->nullOnDelete();
            $table->index(['sales_order_id', 'status'], 'payment_sales_order_status_idx');
        });
    }

    public function down(): void
    {
        Schema::table('payment_intents', function (Blueprint $table): void {
            $table->dropIndex('payment_sales_order_status_idx');
            $table->dropConstrainedForeignId('sales_order_id');
        });
    }
};
