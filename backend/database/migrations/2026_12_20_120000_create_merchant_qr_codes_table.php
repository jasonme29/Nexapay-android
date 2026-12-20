<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('merchant_qr_codes', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('organization_id')->index();
            $table->uuid('created_by')->index();
            $table->string('code_reference', 24)->unique();
            $table->unsignedBigInteger('amount_minor')->nullable();
            $table->string('currency', 3);
            $table->string('reference', 100)->nullable();
            $table->string('description', 200)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->unsignedInteger('scan_count')->default(0);
            $table->timestamp('last_scanned_at')->nullable();
            $table->timestamps();
            $table->index(['organization_id', 'revoked_at', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchant_qr_codes');
    }
};
