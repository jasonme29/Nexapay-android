<?php

namespace App\Domain\Fx;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;

class IndicativeExchangeRateService
{
    private const ZERO_DECIMAL = [
        'BIF', 'CLP', 'DJF', 'GNF', 'ISK', 'JPY', 'KMF', 'KRW', 'PYG',
        'RWF', 'UGX', 'VND', 'VUV', 'XAF', 'XOF', 'XPF',
    ];

    private const THREE_DECIMAL = ['BHD', 'IQD', 'JOD', 'KWD', 'LYD', 'OMR', 'TND'];

    public function quote(string $baseCurrency, string $quoteCurrency, int $amountMinor): array
    {
        $snapshot = $this->rates();
        $rates = $snapshot['rates'];
        $baseRate = (float) ($rates[$baseCurrency] ?? 0);
        $quoteRate = (float) ($rates[$quoteCurrency] ?? 0);
        if ($baseRate <= 0 || $quoteRate <= 0) {
            abort(422, 'The requested currency pair is not available from the indicative rate provider.');
        }

        $baseDecimals = $this->minorUnits($baseCurrency);
        $quoteDecimals = $this->minorUnits($quoteCurrency);
        $baseFactor = 10 ** $baseDecimals;
        $quoteFactor = 10 ** $quoteDecimals;
        $baseMajor = $amountMinor / $baseFactor;
        $rate = $quoteRate / $baseRate;
        $quoteMajor = $baseMajor * $rate;
        $quoteMinor = (int) round($quoteMajor * $quoteFactor, 0, PHP_ROUND_HALF_UP);

        return [
            'base_currency' => $baseCurrency,
            'quote_currency' => $quoteCurrency,
            'rate' => number_format($rate, 12, '.', ''),
            'base_amount_minor' => $amountMinor,
            'base_amount' => number_format($baseMajor, $baseDecimals, '.', ''),
            'quote_amount_minor' => $quoteMinor,
            'quote_amount' => number_format($quoteMinor / $quoteFactor, $quoteDecimals, '.', ''),
            'as_of' => $snapshot['time_last_update_utc'],
            'next_update' => $snapshot['time_next_update_utc'],
            'stale' => (bool) $snapshot['stale'] || now()->timestamp > (int) $snapshot['time_next_update_unix'],
            'provider' => 'ExchangeRate-API Open Access',
            'attribution_url' => 'https://www.exchangerate-api.com',
            'purpose' => 'indicative_only',
            'money_movement_enabled' => false,
            'disclaimer' => 'Indicative daily reference rate only. Not a bank quote, remittance rate, trading price or executable FX offer.',
        ];
    }

    private function rates(): array
    {
        abort_unless(config('fx.enabled'), 503, 'Indicative FX rates are disabled.');

        $fresh = Cache::get('nexapay:fx:usd:fresh');
        if (is_array($fresh) && (int) $fresh['time_next_update_unix'] > now()->timestamp) {
            $fresh['stale'] = false;
            return $fresh;
        }

        try {
            $response = Http::timeout(12)
                ->acceptJson()
                ->get((string) config('fx.open_api_url'));

            if (!$response->successful()) {
                throw new \RuntimeException('FX provider returned HTTP '.$response->status().'.');
            }

            $payload = $response->json();
            if (!is_array($payload)
                || ($payload['result'] ?? null) !== 'success'
                || ($payload['base_code'] ?? null) !== 'USD'
                || !is_array($payload['rates'] ?? null)
                || !isset($payload['rates']['USD'], $payload['rates']['ETB'])) {
                throw new \RuntimeException('FX provider returned an invalid rate snapshot.');
            }

            $snapshot = [
                'rates' => $payload['rates'],
                'time_last_update_utc' => (string) ($payload['time_last_update_utc'] ?? ''),
                'time_next_update_utc' => (string) ($payload['time_next_update_utc'] ?? ''),
                'time_next_update_unix' => (int) ($payload['time_next_update_unix'] ?? 0),
                'fetched_at' => now()->toISOString(),
                'stale' => false,
            ];
            Cache::put('nexapay:fx:usd:fresh', $snapshot, now()->addHours(max(1, (int) config('fx.cache_hours', 24))));
            Cache::put('nexapay:fx:usd:last_good', $snapshot, now()->addHours(max(24, (int) config('fx.stale_hours', 72))));
            return $snapshot;
        } catch (\Throwable $exception) {
            $lastGood = Cache::get('nexapay:fx:usd:last_good') ?: $fresh;
            if (is_array($lastGood)) {
                $lastGood['stale'] = true;
                return $lastGood;
            }

            throw new ServiceUnavailableHttpException(60, 'Indicative FX rates are temporarily unavailable.', $exception);
        }
    }

    private function minorUnits(string $currency): int
    {
        if (in_array($currency, self::ZERO_DECIMAL, true)) {
            return 0;
        }
        if (in_array($currency, self::THREE_DECIMAL, true)) {
            return 3;
        }
        return 2;
    }
}
