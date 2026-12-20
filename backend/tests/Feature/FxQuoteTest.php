<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class FxQuoteTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        $organization = Organization::query()->create([
            'id' => (string) Str::uuid(),
            'legal_name' => 'FX Test PLC',
            'display_name' => 'FX Test',
            'country_code' => 'ET',
            'default_currency' => 'ETB',
            'status' => 'active',
        ]);
        return User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'FX User',
            'email' => 'fx-user@example.test',
            'password' => 'A-Strong-Password-2026',
            'role' => 'owner',
        ]);
    }

    private function ratesPayload(): array
    {
        return [
            'result' => 'success',
            'base_code' => 'USD',
            'time_last_update_utc' => now()->toIso8601String(),
            'time_next_update_utc' => now()->addDay()->toIso8601String(),
            'time_next_update_unix' => now()->addDay()->timestamp,
            'rates' => ['USD' => 1, 'ETB' => 160.5, 'EUR' => 0.9, 'JPY' => 150],
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        config(['fx.enabled' => true, 'fx.open_api_url' => 'https://open.er-api.com/v6/latest/USD']);
    }

    public function test_usd_to_etb_quote_uses_currency_minor_units_and_discloses_indicative_scope(): void
    {
        Http::fake(['open.er-api.com/*' => Http::response($this->ratesPayload(), 200)]);
        $user = $this->user();

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/fx/quote?base_currency=USD&quote_currency=ETB&amount_minor=10000')
            ->assertOk()
            ->assertJsonPath('quote.base_amount', '100.00')
            ->assertJsonPath('quote.quote_amount', '16,050.00')
            ->assertJsonPath('quote.quote_amount_minor', 1605000)
            ->assertJsonPath('quote.purpose', 'indicative_only')
            ->assertJsonPath('quote.money_movement_enabled', false)
            ->assertJsonPath('quote.provider', 'ExchangeRate-API Open Access');
    }

    public function test_etb_to_usd_quote_uses_inverse_rate(): void
    {
        Http::fake(['open.er-api.com/*' => Http::response($this->ratesPayload(), 200)]);
        $user = $this->user();

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/fx/quote?base_currency=ETB&quote_currency=USD&amount_minor=100000')
            ->assertOk()
            ->assertJsonPath('quote.base_amount', '1,000.00')
            ->assertJsonPath('quote.quote_amount_minor', 623);
    }

    public function test_provider_snapshot_is_cached_between_quotes(): void
    {
        Http::fake(['open.er-api.com/*' => Http::response($this->ratesPayload(), 200)]);
        $user = $this->user();

        $this->actingAs($user, 'sanctum')->getJson('/api/v1/fx/quote?base_currency=USD&quote_currency=ETB&amount_minor=10000')->assertOk();
        $this->actingAs($user, 'sanctum')->getJson('/api/v1/fx/quote?base_currency=USD&quote_currency=EUR&amount_minor=10000')->assertOk();

        Http::assertSentCount(1);
    }

    public function test_last_good_snapshot_is_returned_as_stale_when_provider_is_unavailable(): void
    {
        $calls = 0;
        Http::fake(function () use (&$calls) {
            $calls++;
            return $calls === 1
                ? Http::response($this->ratesPayload(), 200)
                : Http::response(['error' => 'temporary'], 503);
        });
        $user = $this->user();

        $this->actingAs($user, 'sanctum')->getJson('/api/v1/fx/quote?base_currency=USD&quote_currency=ETB&amount_minor=10000')->assertOk();
        Cache::forget('nexapay:fx:usd:fresh');

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/fx/quote?base_currency=USD&quote_currency=ETB&amount_minor=10000')
            ->assertOk()
            ->assertJsonPath('quote.stale', true);
    }

    public function test_unavailable_provider_without_cache_returns_service_unavailable(): void
    {
        Http::fake(['open.er-api.com/*' => Http::response(['error' => 'unavailable'], 503)]);
        $this->actingAs($this->user(), 'sanctum')
            ->getJson('/api/v1/fx/quote?base_currency=USD&quote_currency=ETB&amount_minor=10000')
            ->assertServiceUnavailable();
    }
}
