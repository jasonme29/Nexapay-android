<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchant_credit_entries', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('contact_id')->constrained('merchant_contacts')->restrictOnDelete();
            $table->string('entry_type', 16);
            $table->unsignedBigInteger('amount_minor');
            $table->string('currency', 3)->default('ETB');
            $table->string('reference', 100)->nullable();
            $table->string('description', 1000)->nullable();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->index(['organization_id', 'contact_id', 'created_at'], 'merchant_credit_contact_history_idx');
            $table->index(['organization_id', 'entry_type', 'currency'], 'merchant_credit_org_type_currency_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchant_credit_entries');
    }
};
