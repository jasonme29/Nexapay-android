<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('linked_financial_accounts', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('user_id')->constrained()->restrictOnDelete();
            $table->string('provider_code', 48);
            $table->string('account_label', 120);
            $table->string('masked_identifier', 64)->nullable();
            $table->jsonb('consent_scopes');
            $table->string('status', 40)->default('awaiting_provider_authorization');
            $table->string('integration_status', 40)->default('unavailable');
            $table->timestampTz('consented_at');
            $table->timestampTz('revoked_at')->nullable();
            $table->timestampTz('last_synced_at')->nullable();
            $table->string('balance_status', 24)->default('unavailable');
            $table->bigInteger('balance_minor')->nullable();
            $table->string('currency', 3)->default('ETB');
            $table->timestampsTz();
            $table->index(['organization_id', 'user_id', 'status'], 'linked_accounts_owner_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('linked_financial_accounts');
    }
};
