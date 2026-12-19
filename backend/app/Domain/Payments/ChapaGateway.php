<?php

namespace App\Domain\Payments;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class ChapaGateway
{
    public function createHostedCheckout(array $payload, string $idempotencyKey): array
    {
        $config = config('payment_providers.chapa');

        $response = Http::baseUrl(rtrim($config['base_url'], '/'))
            ->acceptJson()
            ->asJson()
            ->withToken($config['secret_key'])
            ->withHeaders(['Idempotency-Key' => $idempotencyKey])
            ->timeout($config['timeout'])
            ->post('/v2/payments/hosted', $payload);

        if (!$response->successful() || $response->json('status') !== 'success') {
            throw new RuntimeException('Chapa checkout initialization failed: '.($response->json('message') ?? 'provider error'));
        }

        $checkoutUrl = $response->json('data.checkout_url');
        if (!is_string($checkoutUrl) || !str_starts_with($checkoutUrl, 'https://')) {
            throw new RuntimeException('Chapa returned an invalid checkout URL.');
        }

        return $response->json('data', []);
    }

    public function verify(string $reference): array
    {
        $config = config('payment_providers.chapa');
        $response = Http::baseUrl(rtrim($config['base_url'], '/'))
            ->acceptJson()
            ->withToken($config['secret_key'])
            ->timeout($config['timeout'])
            ->get('/v2/payments/'.rawurlencode($reference).'/verify');

        if (!$response->successful() || $response->json('status') !== 'success') {
            throw new RuntimeException('Chapa payment verification failed.');
        }

        return $response->json('data', []);
    }
}
