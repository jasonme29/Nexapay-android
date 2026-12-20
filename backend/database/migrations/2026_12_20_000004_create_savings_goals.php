<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_goals', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('user_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->string('category', 40)->default('general');
            $table->bigInteger('target_amount_minor');
            $table->string('currency', 3);
            $table->date('target_date')->nullable();
            $table->string('status', 24)->default('active');
            $table->timestampsTz();
            $table->index(['organization_id', 'user_id', 'status']);
        });

        Schema::create('savings_goal_entries', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('savings_goal_id')->constrained('savings_goals')->restrictOnDelete();
            $table->bigInteger('amount_minor');
            $table->date('entry_date');
            $table->string('source_type', 24)->default('self_reported');
            $table->string('note', 160)->nullable();
            $table->timestampsTz();
            $table->index(['savings_goal_id', 'entry_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_goal_entries');
        Schema::dropIfExists('savings_goals');
    }
};
