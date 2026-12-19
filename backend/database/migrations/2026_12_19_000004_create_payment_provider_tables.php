<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_intents', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->string('provider_code', 32);
            $table->string('merchant_reference', 20)->unique();
            $table->string('provider_reference', 120)->nullable();
            $table->string('idempotency_key', 100);
            $table->bigInteger('amount_minor');
            $table->string('currency', 3);
            $table->string('status', 32)->default('initializing');
            $table->string('description', 120)->nullable();
            $table->text('checkout_url')->nullable();
            $table->timestampTz('provider_expires_at')->nullable();
            $table->string('safe_error', 240)->nullable();
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
            $table->unique(['organization_id', 'idempotency_key'], 'payment_intent_idempotency_unique');
            $table->index(['organization_id', 'status']);
        });

        Schema::create('provider_webhook_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('provider_code', 32);
            $table->string('environment', 16);
            $table->char('payload_hash', 64);
            $table->string('event_type', 64);
            $table->timestampTz('received_at');
            $table->timestampsTz();
            $table->unique(['provider_code', 'payload_hash'], 'provider_webhook_payload_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_webhook_events');
        Schema::dropIfExists('payment_intents');
    }
};
