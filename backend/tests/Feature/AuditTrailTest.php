<?php

namespace Tests\Feature;

use App\Domain\Audit\AuditEventLogger;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuditTrailTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email, string $role = 'owner'): User
    {
        $organization = Organization::query()->create([
            'id' => (string) Str::uuid(),
            'legal_name' => 'Audit Test '.$email,
            'display_name' => 'Audit Test',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);
        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Audit User',
            'email' => $email,
            'password' => 'A-Strong-Password-2026',
            'role' => $role,
        ]);
    }

    public function test_audit_logger_redacts_secrets_and_preserves_safe_metadata(): void
    {
        $user = $this->user('audit-owner@example.test');
        $request = request();
        app(AuditEventLogger::class)->record(
            $request,
            $user->organization_id,
            $user->id,
            'payment.intent.created',
            'payment_intent',
            (string) Str::uuid(),
            [
                'provider_code' => 'chapa',
                'amount_minor' => 15000,
                'access_token' => 'must-not-be-stored',
                'nested' => ['webhook_secret' => 'also-secret', 'currency' => 'ETB'],
            ],
        );

        $event = DB::table('audit_events')->where('organization_id', $user->organization_id)->first();
        $metadata = json_decode((string) $event->metadata, true);

        $this->assertSame('chapa', $metadata['provider_code']);
        $this->assertSame(15000, $metadata['amount_minor']);
        $this->assertSame('[REDACTED]', $metadata['access_token']);
        $this->assertSame('[REDACTED]', $metadata['nested']['webhook_secret']);
        $this->assertSame('ETB', $metadata['nested']['currency']);
    }

    public function test_audit_endpoint_is_tenant_scoped_and_read_only_for_finance_roles(): void
    {
        $owner = $this->user('audit-owner2@example.test');
        $other = $this->user('audit-other@example.test');
        app(AuditEventLogger::class)->record(request(), $owner->organization_id, $owner->id,
            'ledger.journal.posted', 'ledger_transaction', (string) Str::uuid(), ['currency' => 'ETB']);

        $this->actingAs($owner, 'sanctum')->getJson('/api/v1/audit/events')
            ->assertOk()
            ->assertJsonPath('integrity', 'append_only')
            ->assertJsonCount(1, 'events.data')
            ->assertJsonPath('events.data.0.event_type', 'ledger.journal.posted');

        $this->actingAs($other, 'sanctum')->getJson('/api/v1/audit/events')
            ->assertOk()
            ->assertJsonCount(0, 'events.data');

        $operator = $this->user('audit-operator@example.test', 'operator');
        $this->actingAs($operator, 'sanctum')->getJson('/api/v1/audit/events')
            ->assertForbidden();
    }

    public function test_ledger_account_creation_writes_audit_event(): void
    {
        $user = $this->user('audit-ledger@example.test');
        $this->actingAs($user, 'sanctum')->postJson('/api/v1/ledger/accounts', [
            'account_code' => '6100',
            'name' => 'Audit Test Expense',
            'account_type' => 'expense',
            'currency' => 'ETB',
        ])->assertCreated();

        $this->assertDatabaseHas('audit_events', [
            'organization_id' => $user->organization_id,
            'actor_user_id' => $user->id,
            'event_type' => 'ledger.account.created',
            'entity_type' => 'ledger_account',
        ]);
    }
}
