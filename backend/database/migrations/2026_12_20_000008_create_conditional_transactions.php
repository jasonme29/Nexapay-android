<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conditional_transactions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('buyer_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('seller_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('seller_email', 255);
            $table->string('title', 160);
            $table->text('description')->nullable();
            $table->bigInteger('amount_minor');
            $table->string('currency', 3);
            $table->jsonb('terms');
            $table->unsignedSmallInteger('dispute_window_hours')->default(72);
            $table->string('status', 40)->default('awaiting_seller_acceptance');
            $table->string('partner_funding_status', 32)->default('not_connected');
            $table->string('partner_code', 48)->nullable();
            $table->string('partner_reference', 120)->nullable();
            $table->char('seller_invite_token_hash', 64)->nullable()->unique();
            $table->timestampTz('seller_invite_expires_at')->nullable();
            $table->timestampTz('seller_accepted_at')->nullable();
            $table->timestampTz('cancelled_at')->nullable();
            $table->timestampsTz();
            $table->index(['organization_id', 'status', 'created_at'], 'conditional_org_status_created_idx');
            $table->index(['buyer_user_id', 'status']);
            $table->index(['seller_user_id', 'status']);
        });

        Schema::create('conditional_transaction_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('conditional_transaction_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('actor_user_id')->constrained('users')->restrictOnDelete();
            $table->string('event_type', 48);
            $table->jsonb('event_data')->nullable();
            $table->timestampTz('created_at');
            $table->index(['conditional_transaction_id', 'created_at'], 'conditional_event_history_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conditional_transaction_events');
        Schema::dropIfExists('conditional_transactions');
    }
};
