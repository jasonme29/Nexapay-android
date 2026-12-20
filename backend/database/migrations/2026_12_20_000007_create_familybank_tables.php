<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_spaces', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('owner_user_id')->constrained('users')->restrictOnDelete();
            $table->string('name', 120);
            $table->string('currency', 3)->default('ETB');
            $table->string('status', 24)->default('active');
            $table->timestampsTz();
            $table->index(['owner_user_id', 'status']);
        });

        Schema::create('family_memberships', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('family_space_id')->constrained('family_spaces')->restrictOnDelete();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('invited_email', 255);
            $table->string('role', 16);
            $table->string('status', 16)->default('pending');
            $table->char('invite_token_hash', 64)->nullable()->unique();
            $table->foreignUuid('invited_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('expires_at')->nullable();
            $table->timestampTz('accepted_at')->nullable();
            $table->timestampsTz();
            $table->unique(['family_space_id', 'invited_email'], 'family_membership_email_unique');
            $table->index(['user_id', 'status']);
        });

        Schema::create('family_budgets', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('family_space_id')->constrained('family_spaces')->restrictOnDelete();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->string('name', 120);
            $table->string('category', 80);
            $table->bigInteger('budget_amount_minor');
            $table->string('currency', 3);
            $table->date('period_start');
            $table->date('period_end');
            $table->timestampsTz();
            $table->index(['family_space_id', 'period_start', 'period_end']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_budgets');
        Schema::dropIfExists('family_memberships');
        Schema::dropIfExists('family_spaces');
    }
};
