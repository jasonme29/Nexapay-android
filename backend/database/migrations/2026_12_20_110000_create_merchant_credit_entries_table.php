<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchant_credit_entries', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('organization_id')->index();
            $table->uuid('contact_id')->index();
            $table->string('entry_type', 16);
            $table->unsignedBigInteger('amount_minor');
            $table->string('currency', 3)->default('ETB');
            $table->string('reference', 100)->nullable();
            $table->text('description')->nullable();
            $table->uuid('created_by');
            $table->timestamps();
            $table->index(['organization_id', 'contact_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchant_credit_entries');
    }
};
