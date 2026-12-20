<?php

namespace Tests\Feature;

use Tests\TestCase;

class CorsTest extends TestCase
{
    public function test_configured_web_admin_origin_can_preflight_bearer_api_requests(): void
    {
        config(['cors.allowed_origins' => ['https://admin.example.com']]);

        $response = $this->call('OPTIONS', '/api/v1/auth/login', [], [], [], [
            'HTTP_ORIGIN' => 'https://admin.example.com',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'POST',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'Authorization,Content-Type',
        ]);

        $response->assertNoContent();
        $response->assertHeader('Access-Control-Allow-Origin', 'https://admin.example.com');
        $response->assertHeader('Access-Control-Allow-Methods');
    }

    public function test_unlisted_origin_is_not_reflected_in_cors_response(): void
    {
        config(['cors.allowed_origins' => ['https://admin.example.com']]);

        $response = $this->call('OPTIONS', '/api/v1/auth/login', [], [], [], [
            'HTTP_ORIGIN' => 'https://attacker.example',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'POST',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'Authorization,Content-Type',
        ]);

        $this->assertNotSame('https://attacker.example', $response->headers->get('Access-Control-Allow-Origin'));
    }
}
