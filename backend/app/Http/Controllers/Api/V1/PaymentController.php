<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Payments\ChapaGateway;
use App\Domain\Audit\AuditEventLogger;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PaymentController extends Controller
{
    public function providers(): JsonResponse
    {
        $providers = [];
        foreach (['chapa', 'telebirr', 'mpesa', 'addispay'] as $provider) {
            $settings = config('payment_providers.'.$provider, []);
            $configured = match ($provider) {
                'chapa' => filled($settings['secret_key'] ?? null) && filled($settings['webhook_secret'] ?? null),
                'telebirr' => filled($settings['app_id'] ?? null) && filled($settings['app_key'] ?? null) && filled($settings['private_key'] ?? null),
                'mpesa' => filled($settings['consumer_key'] ?? null) && filled($settings['consumer_secret'] ?? null),
                'addispay' => filled($settings['api_key'] ?? null),
                default => false,
            };
            $providers[] = [
                'code' => $provider,
                'enabled' => (bool) ($settings['enabled'] ?? false) && $configured,
                'configured' => $configured,
                'mode' => $settings['mode'] ?? 'not_configured',
                'integration' => $provider === 'chapa' ? 'hosted_checkout' : 'adapter_placeholder',
                'status' => $provider === 'chapa' && $configured && ($settings['enabled'] ?? false)
                    ? 'test_ready'
                    : 'credentials_or_partner_access_required',
            ];
        }

        return response()->json(['providers' => $providers]);
    }

    public function createCheckout(Request $request, ChapaGateway $chapa, AuditEventLogger $audit): JsonResponse
    {
        if (!config('payment_providers.chapa.enabled')
            || config('payment_providers.chapa.mode') !== 'test'
            || blank(config('payment_providers.chapa.secret_key'))) {
            return response()->json([
                'message' => 'Chapa test integration is not configured. Add test credentials on the server.',
                'provider' => 'chapa',
                'status' => 'not_configured',
            ], 503);
        }

        $data = $request->validate([
            'amount_minor' => ['required', 'integer', 'min:100', 'max:100000000000'],
            'currency' => ['required', 'in:ETB'],
            'customer.first_name' => ['required', 'string', 'max:80'],
            'customer.last_name' => ['required', 'string', 'max:80'],
            'customer.email' => ['required', 'email', 'max:255'],
            'customer.phone_number' => ['nullable', 'string', 'max:24'],
            'description' => ['nullable', 'string', 'max:120'],
            'idempotency_key' => ['required', 'string', 'min:16', 'max:100'],
            'return_url' => ['nullable', 'url', 'starts_with:https://'],
            'sales_order_id' => ['nullable', 'uuid'],
        ]);

        $organizationId = $request->user()->organization_id;
        $existing = DB::table('payment_intents')
            ->where('organization_id', $organizationId)
            ->where('idempotency_key', $data['idempotency_key'])
            ->first();
        $salesOrderId = $data['sales_order_id'] ?? null;
        $salesOrder = null;
        if ($salesOrderId !== null) {
            $salesOrder = DB::table('merchant_sales_orders')
                ->where('id', $salesOrderId)
                ->where('organization_id', $organizationId)
                ->first();
            abort_unless($salesOrder, 404, 'Sales order not found.');
            $sameExistingOrderRetry = $existing
                && (string) ($existing->sales_order_id ?? '') === (string) $salesOrderId
                && $existing->status !== 'initialization_failed';
            abort_unless($salesOrder->status === 'confirmed_unpaid' || $sameExistingOrderRetry, 409, 'Only confirmed unpaid orders can start checkout.');
            if ((int) $salesOrder->total_minor !== (int) $data['amount_minor']
                || $salesOrder->currency !== $data['currency']) {
                throw ValidationException::withMessages(['amount_minor' => ['Checkout amount and currency must exactly match the confirmed sales order.']]);
            }
            if (!empty($salesOrder->customer_email)
                && mb_strtolower($salesOrder->customer_email) !== mb_strtolower($data['customer']['email'])) {
                throw ValidationException::withMessages(['customer.email' => ['Checkout email must match the sales order customer email.']]);
            }
        }

        if ($existing && (string) ($existing->sales_order_id ?? '') !== (string) ($salesOrderId ?? '')) {
            throw ValidationException::withMessages(['idempotency_key' => ['This idempotency key is already bound to a different sales order.']]);
        }
        if ($existing && $existing->status !== 'initialization_failed') {
            return response()->json(['payment' => $this->paymentPayload($existing)], 200);
        }

        if ($existing) {
            // Retry the same provider operation with the same idempotency key and merchant reference.
            $id = $existing->id;
            $reference = $existing->merchant_reference;
            DB::table('payment_intents')->where('id', $id)->update([
                'status' => 'initializing',
                'safe_error' => null,
                'updated_at' => now(),
            ]);
        } else {
            $reference = 'NX'.Str::upper(Str::random(18));
            $id = (string) Str::uuid();
            DB::table('payment_intents')->insert([
                'id' => $id,
                'organization_id' => $organizationId,
                'provider_code' => 'chapa',
                'merchant_reference' => $reference,
                'idempotency_key' => $data['idempotency_key'],
                'amount_minor' => $data['amount_minor'],
                'currency' => $data['currency'],
                'status' => 'initializing',
                'description' => $data['description'] ?? 'NEXAPAY checkout',
                'created_by' => $request->user()->id,
                'sales_order_id' => $salesOrderId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        try {
            $payload = [
                'amount' => $data['amount_minor'],
                'currency' => $data['currency'],
                'merchant_reference' => $reference,
                'customer' => $data['customer'],
                'meta' => ['nexapay_payment_id' => $id, 'organization_id' => $organizationId, 'sales_order_id' => $salesOrderId],
                'customization' => [
                    'title' => 'NEXAPAY payment',
                    'description' => $data['description'] ?? 'Payment checkout',
                ],
            ];
            if (!empty($data['return_url'])) {
                $payload['return_url'] = $data['return_url'];
            }

            $payload['preferred_payment_methods'] = $chapa->availableEtbPaymentMethods();
            $checkout = $chapa->createHostedCheckout($payload, $data['idempotency_key']);
            DB::table('payment_intents')->where('id', $id)->update([
                'status' => 'checkout_pending',
                'provider_reference' => $checkout['payment_reference'] ?? null,
                'checkout_url' => $checkout['checkout_url'],
                'provider_expires_at' => isset($checkout['expires_at']) ? $checkout['expires_at'] : null,
                'updated_at' => now(),
            ]);
        } catch (Throwable $exception) {
            DB::table('payment_intents')->where('id', $id)->update([
                'status' => 'initialization_failed',
                'safe_error' => mb_substr($exception->getMessage(), 0, 240),
                'updated_at' => now(),
            ]);

            return response()->json(['message' => 'Payment checkout could not be initialized.', 'status' => 'initialization_failed'], 502);
        }

        $payment = DB::table('payment_intents')->where('id', $id)->first();
        $audit->record($request, $organizationId, $request->user()->id, 'payment.intent.created', 'payment_intent', $id, [
            'provider_code' => 'chapa',
            'amount_minor' => (int) $payment->amount_minor,
            'currency' => $payment->currency,
            'status' => $payment->status,
            'sales_order_id' => $payment->sales_order_id ?? null,
        ]);

        return response()->json(['payment' => $this->paymentPayload($payment)], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'status' => ['nullable', 'string', 'in:initializing,initialization_failed,checkout_pending,provider_confirmed,failed,cancelled,incomplete,pending_review'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        $query = DB::table('payment_intents')
            ->where('organization_id', $request->user()->organization_id)
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if (!in_array($request->user()->role, ['owner', 'accountant', 'auditor'], true)) {
            $query->where('created_by', $request->user()->id);
        }
        if (!empty($data['status'])) {
            $query->where('status', $data['status']);
        }
        if (!empty($data['from'])) {
            $query->whereDate('created_at', '>=', $data['from']);
        }
        if (!empty($data['to'])) {
            $query->whereDate('created_at', '<=', $data['to']);
        }

        $page = $query->paginate(25);
        $page->getCollection()->transform(fn (object $payment): array => $this->paymentPayload($payment));

        return response()->json(['payments' => $page]);
    }

    public function show(Request $request, string $paymentId): JsonResponse
    {
        $query = DB::table('payment_intents')
            ->where('id', $paymentId)
            ->where('organization_id', $request->user()->organization_id);
        if (!in_array($request->user()->role, ['owner', 'accountant', 'auditor'], true)) {
            $query->where('created_by', $request->user()->id);
        }
        $payment = $query->first();

        abort_if(!$payment, 404);

        return response()->json(['payment' => $this->paymentPayload($payment)]);
    }

    public function chapaWebhook(Request $request, ChapaGateway $chapa, AuditEventLogger $audit): JsonResponse
    {
        $secret = config('payment_providers.chapa.webhook_secret');
        $signature = (string) $request->header('x-chapa-signature', '');
        $raw = $request->getContent();

        if (blank($secret) || !preg_match('/^[a-f0-9]{64}$/i', $signature)
            || !hash_equals(hash_hmac('sha256', $raw, $secret), strtolower($signature))) {
            return response()->json(['message' => 'Invalid webhook signature.'], 401);
        }

        $event = json_decode($raw, true);
        if (!is_array($event) || ($event['webhook_type'] ?? null) !== 'payment') {
            return response()->json(['message' => 'Unsupported webhook event.'], 400);
        }

        if (($event['mode'] ?? 'test') !== 'test') {
            return response()->json(['message' => 'Webhook environment mismatch.'], 403);
        }

        $hash = hash('sha256', $raw);
        if (DB::table('provider_webhook_events')->where('provider_code', 'chapa')->where('payload_hash', $hash)->exists()) {
            return response()->json(['received' => true, 'duplicate' => true]);
        }

        $reference = $event['merchant_reference'] ?? null;
        $payment = $reference ? DB::table('payment_intents')->where('provider_code', 'chapa')->where('merchant_reference', $reference)->first() : null;
        if (!$payment) {
            return response()->json(['message' => 'Payment reference not found.'], 404);
        }

        if (($event['event'] ?? null) === 'payment.success' && ($event['status'] ?? null) === 'success') {
            try {
                $verified = $chapa->verify($event['chapa_reference'] ?? $reference);
            } catch (Throwable) {
                return response()->json(['message' => 'Payment verification is temporarily unavailable.'], 503);
            }

            $verifiedReference = $verified['merchant_reference'] ?? $verified['tx_ref'] ?? null;
            $verifiedAmount = (int) ($verified['amount'] ?? -1);
            $verifiedCurrency = $verified['currency'] ?? null;
            if (($verified['status'] ?? null) !== 'SUCCESS'
                || $verifiedAmount !== (int) $payment->amount_minor
                || $verifiedCurrency !== $payment->currency
                || $verifiedReference !== $payment->merchant_reference) {
                return response()->json(['message' => 'Verified payment does not match the expected payment intent.'], 409);
            }
            $nextStatus = 'provider_confirmed';
        } else {
            $nextStatus = match ($event['event'] ?? '') {
                'payment.failed', 'payment.blocked' => 'failed',
                'payment.cancelled' => 'cancelled',
                'payment.incomplete' => 'incomplete',
                default => 'pending_review',
            };
        }

        DB::transaction(function () use ($payment, $event, $hash, $nextStatus, $request, $audit): void {
            $inserted = DB::table('provider_webhook_events')->insertOrIgnore([
                'id' => (string) Str::uuid(),
                'provider_code' => 'chapa',
                'environment' => 'test',
                'payload_hash' => $hash,
                'event_type' => $event['event'] ?? 'unknown',
                'received_at' => now(),
                'created_at' => now(),
            ]);
            if ($inserted !== 1) {
                return;
            }

            $orderReviewRequired = false;
            if ($nextStatus === 'provider_confirmed' && !empty($payment->sales_order_id)) {
                $order = DB::table('merchant_sales_orders')
                    ->where('id', $payment->sales_order_id)
                    ->where('organization_id', $payment->organization_id)
                    ->lockForUpdate()
                    ->first();
                if ($order && $order->status === 'confirmed_unpaid') {
                    DB::table('merchant_sales_orders')->where('id', $order->id)->update([
                        'status' => 'payment_confirmed',
                        'payment_confirmed_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $orderReviewRequired = true;
                    if ($order) {
                        DB::table('merchant_sales_orders')->where('id', $order->id)->update([
                            'status' => 'payment_review',
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            DB::table('payment_intents')->where('id', $payment->id)->update([
                'status' => $nextStatus,
                'provider_reference' => $event['chapa_reference'] ?? $payment->provider_reference,
                'updated_at' => now(),
            ]);

            $audit->record($request, $payment->organization_id, null, 'payment.webhook.verified', 'payment_intent', $payment->id, [
                'provider_code' => 'chapa',
                'status' => $nextStatus,
                'sales_order_id' => $payment->sales_order_id ?? null,
                'order_review_required' => $orderReviewRequired,
            ]);

            if (!empty($payment->created_by)) {
                $label = match ($nextStatus) {
                    'provider_confirmed' => 'Payment confirmed',
                    'failed' => 'Payment failed',
                    'cancelled' => 'Payment cancelled',
                    default => 'Payment status updated',
                };
                DB::table('notifications')->insert([
                    'id' => (string) Str::uuid(),
                    'type' => 'payment_status',
                    'notifiable_type' => User::class,
                    'notifiable_id' => $payment->created_by,
                    'data' => json_encode([
                        'title' => $label,
                        'message' => $orderReviewRequired
                            ? 'Provider confirmed payment '.$payment->merchant_reference.' but the linked order needs manual review.'
                            : 'Payment '.$payment->merchant_reference.' is now '.$nextStatus.'.',
                        'payment_id' => $payment->id,
                        'status' => $nextStatus,
                        'amount_minor' => (int) $payment->amount_minor,
                        'currency' => $payment->currency,
                        'sales_order_id' => $payment->sales_order_id ?? null,
                    ], JSON_THROW_ON_ERROR),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return response()->json(['received' => true]);
    }

    private function paymentPayload(object $payment): array
    {
        return [
            'id' => $payment->id,
            'provider' => $payment->provider_code,
            'merchant_reference' => $payment->merchant_reference,
            'amount_minor' => (int) $payment->amount_minor,
            'currency' => $payment->currency,
            'status' => $payment->status,
            'checkout_url' => $payment->checkout_url,
            'sales_order_id' => $payment->sales_order_id ?? null,
            'created_at' => $payment->created_at,
        ];
    }
}
