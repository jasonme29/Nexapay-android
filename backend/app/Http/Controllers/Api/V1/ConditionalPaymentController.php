<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditEventLogger;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ConditionalPaymentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $page = DB::table('conditional_transactions')
            ->where(function ($query) use ($user): void {
                $query->where('buyer_user_id', $user->id)->orWhere('seller_user_id', $user->id);
            })
            ->orderByDesc('created_at')
            ->paginate(25);
        $page->getCollection()->transform(fn (object $item): array => $this->payload($item));

        return response()->json([
            'transactions' => $page,
            'escrow_available' => false,
            'notice' => 'These are agreement records only. No funds are held, protected, released or refunded by NEXAPAY.',
        ]);
    }

    public function store(Request $request, AuditEventLogger $audit): JsonResponse
    {
        abort_unless(in_array($request->user()->role, ['owner', 'accountant', 'cashier'], true), 403, 'Your role cannot create conditional payment agreements.');
        $data = $request->validate([
            'seller_email' => ['required', 'email:rfc', 'max:255'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'amount_minor' => ['required', 'integer', 'min:1', 'max:100000000000'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'terms' => ['required', 'array', 'min:1', 'max:20'],
            'terms.*' => ['required', 'string', 'min:3', 'max:500'],
            'dispute_window_hours' => ['sometimes', 'integer', 'min:24', 'max:720'],
        ]);

        $buyer = $request->user();
        $sellerEmail = mb_strtolower(trim($data['seller_email']));
        if ($sellerEmail === mb_strtolower($buyer->email)) {
            throw ValidationException::withMessages(['seller_email' => ['Buyer and seller must be different accounts.']]);
        }

        $id = (string) Str::uuid();
        $token = Str::random(64);
        DB::transaction(function () use ($data, $buyer, $sellerEmail, $id, $token): void {
            DB::table('conditional_transactions')->insert([
                'id' => $id,
                'organization_id' => $buyer->organization_id,
                'buyer_user_id' => $buyer->id,
                'seller_email' => $sellerEmail,
                'title' => trim($data['title']),
                'description' => $data['description'] ?? null,
                'amount_minor' => $data['amount_minor'],
                'currency' => $data['currency'],
                'terms' => json_encode(array_values($data['terms']), JSON_THROW_ON_ERROR),
                'dispute_window_hours' => $data['dispute_window_hours'] ?? 72,
                'status' => 'awaiting_seller_acceptance',
                'partner_funding_status' => 'not_connected',
                'seller_invite_token_hash' => hash('sha256', $token),
                'seller_invite_expires_at' => now()->addDays(7),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->recordEvent($id, $buyer->id, 'agreement_created', [
                'amount_minor' => (int) $data['amount_minor'],
                'currency' => $data['currency'],
                'seller_email' => $sellerEmail,
            ]);
        });

        $audit->record($request, $buyer->organization_id, $buyer->id, 'conditional.agreement.created', 'conditional_transaction', $id, [
            'amount_minor' => (int) $data['amount_minor'],
            'currency' => $data['currency'],
            'terms_count' => count($data['terms']),
        ]);

        return response()->json([
            'message' => 'Agreement draft created. The seller must accept the exact terms. Authorized escrow/payment partner integration is not available.',
            'transaction_id' => $id,
            'seller_invitation' => [
                'email' => $sellerEmail,
                'token' => $token,
                'expires_at' => now()->addDays(7)->toISOString(),
                'delivery' => 'manual_share_required_email_delivery_not_configured',
            ],
            'status' => 'awaiting_seller_acceptance',
            'partner_funding_status' => 'not_connected',
        ], 201);
    }

    public function acceptSeller(Request $request, AuditEventLogger $audit): JsonResponse
    {
        $data = $request->validate(['token' => ['required', 'string', 'size:64']]);
        $user = $request->user();
        $transaction = DB::table('conditional_transactions')
            ->where('seller_invite_token_hash', hash('sha256', $data['token']))
            ->where('seller_email', mb_strtolower($user->email))
            ->where('status', 'awaiting_seller_acceptance')
            ->where('seller_invite_expires_at', '>', now())
            ->first();

        abort_if(!$transaction, 404, 'A valid agreement invitation for this account was not found.');

        DB::transaction(function () use ($transaction, $user): void {
            DB::table('conditional_transactions')->where('id', $transaction->id)->update([
                'seller_user_id' => $user->id,
                'seller_invite_token_hash' => null,
                'seller_invite_expires_at' => null,
                'seller_accepted_at' => now(),
                'status' => 'awaiting_authorized_partner',
                'updated_at' => now(),
            ]);
            $this->recordEvent($transaction->id, $user->id, 'seller_accepted_terms', [
                'accepted_terms_version' => 1,
            ]);
        });

        $audit->record($request, $transaction->organization_id, $user->id, 'conditional.agreement.seller_accepted', 'conditional_transaction', $transaction->id, [
            'partner_funding_status' => 'not_connected',
        ]);

        return response()->json([
            'message' => 'Agreement terms accepted and recorded. This does not mean funds were received or protected.',
            'transaction_id' => $transaction->id,
            'status' => 'awaiting_authorized_partner',
            'partner_funding_status' => 'not_connected',
        ]);
    }

    public function show(Request $request, string $transactionId): JsonResponse
    {
        $transaction = DB::table('conditional_transactions')
            ->where('id', $transactionId)
            ->where(function ($query) use ($request): void {
                $query->where('buyer_user_id', $request->user()->id)
                    ->orWhere('seller_user_id', $request->user()->id);
            })->first();
        abort_if(!$transaction, 404, 'Agreement not found.');

        $events = DB::table('conditional_transaction_events')
            ->where('conditional_transaction_id', $transactionId)
            ->orderBy('created_at')
            ->get(['event_type', 'event_data', 'created_at'])
            ->map(fn (object $event): array => [
                'event_type' => $event->event_type,
                'event_data' => is_array($event->event_data) ? $event->event_data : (json_decode((string) $event->event_data, true) ?: []),
                'created_at' => $event->created_at,
            ]);

        return response()->json([
            'transaction' => $this->payload($transaction),
            'events' => $events,
            'escrow_available' => false,
            'notice' => 'NEXAPAY has not received or safeguarded funds for this agreement.',
        ]);
    }

    public function cancel(Request $request, string $transactionId, AuditEventLogger $audit): JsonResponse
    {
        $transaction = DB::table('conditional_transactions')
            ->where('id', $transactionId)
            ->where('buyer_user_id', $request->user()->id)
            ->first();
        abort_if(!$transaction, 404, 'Agreement not found.');
        abort_unless(in_array($transaction->status, ['awaiting_seller_acceptance', 'awaiting_authorized_partner'], true)
            && $transaction->partner_funding_status === 'not_connected', 409, 'This agreement can no longer be cancelled through this endpoint.');

        DB::transaction(function () use ($transaction, $request): void {
            DB::table('conditional_transactions')->where('id', $transaction->id)->update([
                'status' => 'cancelled',
                'seller_invite_token_hash' => null,
                'seller_invite_expires_at' => null,
                'cancelled_at' => now(),
                'updated_at' => now(),
            ]);
            $this->recordEvent($transaction->id, $request->user()->id, 'buyer_cancelled_agreement', []);
        });

        $audit->record($request, $transaction->organization_id, $request->user()->id, 'conditional.agreement.cancelled', 'conditional_transaction', $transactionId, [
            'partner_funding_status' => $transaction->partner_funding_status,
        ]);

        return response()->json(['message' => 'Agreement cancelled. No funds were held or moved by NEXAPAY.']);
    }

    private function payload(object $item): array
    {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'description' => $item->description,
            'seller_email' => $item->seller_email,
            'buyer_user_id' => $item->buyer_user_id,
            'seller_user_id' => $item->seller_user_id,
            'amount_minor' => (int) $item->amount_minor,
            'currency' => $item->currency,
            'terms' => is_array($item->terms) ? $item->terms : (json_decode((string) $item->terms, true) ?: []),
            'dispute_window_hours' => (int) $item->dispute_window_hours,
            'status' => $item->status,
            'partner_funding_status' => $item->partner_funding_status,
            'seller_accepted_at' => $item->seller_accepted_at,
            'cancelled_at' => $item->cancelled_at,
            'created_at' => $item->created_at,
        ];
    }

    private function recordEvent(string $transactionId, string $actorId, string $type, array $data): void
    {
        DB::table('conditional_transaction_events')->insert([
            'id' => (string) Str::uuid(),
            'conditional_transaction_id' => $transactionId,
            'actor_user_id' => $actorId,
            'event_type' => $type,
            'event_data' => json_encode($data, JSON_THROW_ON_ERROR),
            'created_at' => now(),
        ]);
    }
}
