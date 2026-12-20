<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditEventLogger;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SafePayController extends Controller
{
    private const INDICATORS = [
        'urgency_pressure' => ['act now', 'urgent', 'immediately', 'within 10 minutes', 'today only', 'account will be closed'],
        'secrecy_pressure' => ['do not tell', 'keep this secret', 'tell nobody', 'don’t tell'],
        'credential_request' => ['password', 'pin', 'otp', 'verification code', 'one time code', 'passcode'],
        'remote_access_request' => ['anydesk', 'teamviewer', 'remote access', 'screen sharing app'],
        'advance_fee_or_prize' => ['pay a fee to receive', 'claim your prize', 'won a prize', 'release fee'],
        'suspicious_payment_method' => ['gift card', 'crypto only', 'send cryptocurrency'],
    ];

    public function index(Request $request): JsonResponse
    {
        $rows = DB::table('safepay_assessments')
            ->where('organization_id', $request->user()->organization_id)
            ->where('user_id', $request->user()->id)
            ->latest('assessed_at')
            ->limit(50)
            ->get();

        return response()->json(['assessments' => $rows]);
    }

    public function assess(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $data = $request->validate([
            'recipient_name' => ['nullable', 'string', 'max:120'],
            'destination_identifier' => ['nullable', 'string', 'max:120'],
            'message_text' => ['nullable', 'string', 'max:5000'],
            'amount_minor' => ['nullable', 'integer', 'min:0', 'max:100000000000'],
            'is_new_recipient' => ['sometimes', 'boolean'],
        ]);

        abort_if(empty($data['recipient_name']) && empty($data['destination_identifier']) && empty($data['message_text']), 422, 'Enter recipient details or a message to assess.');

        $text = mb_strtolower(trim(($data['message_text'] ?? '').' '.($data['recipient_name'] ?? '').' '.($data['destination_identifier'] ?? '')));
        $signals = [];
        $score = 0;
        foreach (self::INDICATORS as $signal => $phrases) {
            foreach ($phrases as $phrase) {
                if (str_contains($text, $phrase)) {
                    $signals[] = $signal;
                    $score += match ($signal) {
                        'credential_request' => 35,
                        'remote_access_request' => 30,
                        'advance_fee_or_prize' => 25,
                        'suspicious_payment_method' => 25,
                        'secrecy_pressure' => 20,
                        default => 15,
                    };
                    break;
                }
            }
        }

        if (!empty($data['is_new_recipient'])) {
            $signals[] = 'new_recipient_unverified';
            $score += 10;
        }
        if (!empty($data['destination_identifier']) && preg_match('/https?:\/\/|www\.|bit\.ly|tinyurl|t\.co/i', $data['destination_identifier'])) {
            $signals[] = 'link_in_destination_field';
            $score += 15;
        }

        $score = min(100, $score);
        $level = $score >= 50 ? 'high' : ($score >= 20 ? 'elevated' : 'low');
        if ($signals === []) {
            $signals[] = 'no_known_rule_triggered';
        }

        $id = (string) Str::uuid();
        $hash = hash('sha256', json_encode([
            'recipient_name' => $data['recipient_name'] ?? null,
            'destination_identifier' => $data['destination_identifier'] ?? null,
            'message_text' => $data['message_text'] ?? null,
        ], JSON_UNESCAPED_UNICODE));

        DB::table('safepay_assessments')->insert([
            'id' => $id,
            'organization_id' => $request->user()->organization_id,
            'user_id' => $request->user()->id,
            'assessment_type' => empty($data['message_text']) ? 'recipient' : 'message',
            'content_hash' => $hash,
            'risk_score' => $score,
            'risk_level' => $level,
            'risk_signals' => json_encode(array_values(array_unique($signals))),
            'recipient_verification' => 'not_verified',
            'assessed_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $audit->record($request, $request->user()->organization_id, $request->user()->id, 'safepay.assessment.created', 'safepay_assessment', $id, [
            'risk_score' => $score,
            'risk_level' => $level,
            'signal_count' => count(array_unique($signals)),
            'recipient_verification' => 'not_verified',
        ]);

        return response()->json([
            'assessment' => [
                'id' => $id,
                'risk_score' => $score,
                'risk_level' => $level,
                'risk_signals' => array_values(array_unique($signals)),
                'recipient_verification' => 'not_verified',
                'explanation' => 'This preliminary rule-based screen checks only the text and details you supplied. It does not verify the recipient, confirm fraud, or guarantee safety.',
                'next_step' => $level === 'high' ? 'Do not send money or share credentials until you independently verify the request through a trusted channel.' : 'Verify the recipient using an independent trusted source before paying.',
            ],
        ], 201);
    }
}
