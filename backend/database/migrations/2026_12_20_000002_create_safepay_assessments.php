<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safepay_assessments', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('user_id')->constrained()->restrictOnDelete();
            $table->string('assessment_type', 32);
            $table->string('content_hash', 64);
            $table->unsignedSmallInteger('risk_score');
            $table->string('risk_level', 16);
            $table->jsonb('risk_signals');
            $table->string('recipient_verification', 32)->default('not_verified');
            $table->timestampTz('assessed_at');
            $table->timestampsTz();
            $table->index(['organization_id', 'user_id', 'assessed_at'], 'safepay_owner_assessed_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safepay_assessments');
    }
};
