<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_type', 80);
            $table->string('entity_type', 80);
            $table->string('entity_id', 64)->nullable();
            $table->string('request_id', 64)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampTz('created_at');
            $table->index(['organization_id', 'created_at'], 'audit_org_created_idx');
            $table->index(['actor_user_id', 'created_at'], 'audit_actor_created_idx');
            $table->index(['entity_type', 'entity_id'], 'audit_entity_idx');
            $table->index(['event_type', 'created_at'], 'audit_event_type_idx');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::unprepared(<<<'SQL'
                CREATE OR REPLACE FUNCTION nexapay_reject_audit_mutation()
                RETURNS trigger AS $$
                BEGIN
                    RAISE EXCEPTION 'audit_events is append-only';
                END;
                $$ LANGUAGE plpgsql;

                CREATE TRIGGER audit_events_append_only
                BEFORE UPDATE OR DELETE ON audit_events
                FOR EACH ROW EXECUTE FUNCTION nexapay_reject_audit_mutation();

                CREATE TRIGGER audit_events_no_truncate
                BEFORE TRUNCATE ON audit_events
                FOR EACH STATEMENT EXECUTE FUNCTION nexapay_reject_audit_mutation();
            SQL);
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::unprepared('DROP TRIGGER IF EXISTS audit_events_append_only ON audit_events');
            DB::unprepared('DROP TRIGGER IF EXISTS audit_events_no_truncate ON audit_events');
            DB::unprepared('DROP FUNCTION IF EXISTS nexapay_reject_audit_mutation()');
        }
        Schema::dropIfExists('audit_events');
    }
};
