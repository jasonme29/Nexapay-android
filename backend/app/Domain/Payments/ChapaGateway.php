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

    public function availableEtbPaymentMethods(): array
    {
        $config = config('payment_providers.chapa');
        $response = Http::baseUrl(rtrim($config['base_url'], '/'))
            ->acceptJson()
            ->withToken($config['secret_key'])
            ->timeout($config['timeout'])
            ->get('/v2/payments/methods');

        if (!$response->successful() || $response->json('status') !== 'success') {
            throw new RuntimeException('Unable to retrieve Chapa payment methods.');
        }

        $methods = $response->json('data', []);
        $slugs = [];
        foreach ($methods as $method) {
            $country = $method['supported_currencies']['ETB']['countries']['ET'] ?? [];
            if (!empty($method['slug']) && !empty($method['can_process_payments']) && !empty($country['is_enabled'])) {
                $slugs[] = $method['slug'];
            }
        }

        if ($slugs === []) {
            throw new RuntimeException('No Chapa payment methods are enabled for ETB in Ethiopia.');
        }

        return array_values(array_unique($slugs));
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
