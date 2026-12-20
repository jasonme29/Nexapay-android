<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->string('currency', 3);
            $table->date('period_start');
            $table->date('period_end');
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->unique(['organization_id', 'name', 'period_start', 'period_end'], 'budget_org_name_period_unique');
            $table->index(['organization_id', 'period_start', 'period_end']);
        });

        Schema::create('budget_lines', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('budget_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('ledger_account_id')->constrained('ledger_accounts')->restrictOnDelete();
            $table->bigInteger('budget_amount_minor');
            $table->timestampsTz();
            $table->unique(['budget_id', 'ledger_account_id'], 'budget_line_account_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_lines');
        Schema::dropIfExists('budgets');
    }
};
