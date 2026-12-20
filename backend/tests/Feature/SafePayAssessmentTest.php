<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SafePayAssessmentTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        $organization = Organization::query()->create([
            'legal_name' => 'SafePay Test PLC',
            'display_name' => 'SafePay Test',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);

        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'SafePay User',
            'email' => 'safepay@example.test',
            'password' => 'A-Strong-Password-2026',
            'role' => 'owner',
        ]);
    }

    public function test_detects_credential_and_urgency_signals_without_claiming_recipient_is_verified(): void
    {
        $user = $this->user();
        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/safepay/assessments', [
            'recipient_name' => 'Unknown contact',
            'message_text' => 'Urgent act now and send your OTP verification code immediately.',
            'is_new_recipient' => true,
        ])->assertCreated();

        $response->assertJsonPath('assessment.risk_level', 'high')
            ->assertJsonPath('assessment.recipient_verification', 'not_verified');

        $this->assertDatabaseHas('safepay_assessments', [
            'id' => $response->json('assessment.id'),
            'user_id' => $user->id,
            'risk_level' => 'high',
        ]);
        $this->assertDatabaseMissing('safepay_assessments', ['message_text' => 'Urgent act now and send your OTP verification code immediately.']);
    }

    public function test_assessment_history_is_scoped_to_authenticated_user(): void
    {
        $user = $this->user();
        $this->actingAs($user, 'sanctum')->postJson('/api/v1/safepay/assessments', [
            'message_text' => 'Please review this request.',
        ])->assertCreated();

        $this->actingAs($user, 'sanctum')->getJson('/api/v1/safepay/assessments')
            ->assertOk()->assertJsonCount(1, 'assessments');
    }

    public function test_empty_assessment_is_rejected(): void
    {
        $this->actingAs($this->user(), 'sanctum')
            ->postJson('/api/v1/safepay/assessments', [])
            ->assertUnprocessable();
    }
}
