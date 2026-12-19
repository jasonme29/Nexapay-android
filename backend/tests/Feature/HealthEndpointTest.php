<?php

namespace Tests\\Feature;

use Tests\\TestCase;

class HealthEndpointTest extends TestCase
{
    public function test_v1_health_endpoint_returns_service_status(): void
    {
        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJson([
                'service' => 'NEXAPAY Platform API',
                'status' => 'operational',
                'api_version' => 'v1',
            ]);
    }
}