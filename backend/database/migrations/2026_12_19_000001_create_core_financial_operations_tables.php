<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('legal_name', 180);
            $table->string('display_name', 120);
            $table->string('country_code', 2)->default('ET');
            $table->string('default_currency', 3)->default('ETB');
            $table->string('status', 24)->default('active');
            $table->timestampsTz();
        });

        Schema::create('users', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->string('name', 160);
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role', 32)->default('operator');
            $table->timestampTz('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestampsTz();
        });

        Schema::create('payment_records', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->string('source', 40);
            $table->string('external_reference', 120)->nullable();
            $table->string('record_type', 32);
            $table->bigInteger('amount_minor');
            $table->string('currency', 3);
            $table->string('description', 255)->nullable();
            $table->timestampTz('occurred_at');
            $table->string('status', 24)->default('unmatched');
            $table->jsonb('safe_metadata')->nullable();
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
            $table->index(['organization_id', 'occurred_at']);
            $table->index(['organization_id', 'status']);
            $table->unique(['organization_id', 'source', 'external_reference'], 'payment_source_reference_unique');
        });

        Schema::create('provider_settlements', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->string('provider_code', 48);
            $table->string('provider_reference', 120);
            $table->bigInteger('gross_amount_minor');
            $table->bigInteger('fee_amount_minor')->default(0);
            $table->bigInteger('net_amount_minor');
            $table->string('currency', 3);
            $table->timestampTz('settled_at')->nullable();
            $table->string('status', 24)->default('imported');
            $table->timestampsTz();
            $table->unique(['organization_id', 'provider_code', 'provider_reference'], 'settlement_provider_reference_unique');
        });

        Schema::create('reconciliation_cases', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('payment_record_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignUuid('provider_settlement_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('reason_code', 48);
            $table->string('status', 24)->default('open');
            $table->text('review_note')->nullable();
            $table->foreignUuid('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('resolved_at')->nullable();
            $table->timestampsTz();
            $table->index(['organization_id', 'status']);
        });

        Schema::create('ledger_accounts', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->string('account_code', 32);
            $table->string('name', 120);
            $table->string('account_type', 24);
            $table->string('currency', 3);
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
            $table->unique(['organization_id', 'account_code', 'currency'], 'ledger_account_code_currency_unique');
        });

        Schema::create('ledger_transactions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->string('reference', 120)->unique();
            $table->string('description', 255);
            $table->string('currency', 3);
            $table->string('status', 24)->default('draft');
            $table->timestampTz('posted_at')->nullable();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
        });

        Schema::create('ledger_entries', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('ledger_transaction_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('ledger_account_id')->constrained()->restrictOnDelete();
            $table->string('side', 6);
            $table->bigInteger('amount_minor');
            $table->string('currency', 3);
            $table->timestampsTz();
            $table->index(['ledger_transaction_id', 'side']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ledger_entries');
        Schema::dropIfExists('ledger_transactions');
        Schema::dropIfExists('ledger_accounts');
        Schema::dropIfExists('reconciliation_cases');
        Schema::dropIfExists('provider_settlements');
        Schema::dropIfExists('payment_records');
        Schema::dropIfExists('users');
        Schema::dropIfExists('organizations');
    }
};