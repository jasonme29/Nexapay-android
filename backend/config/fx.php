<?php

return [
    'enabled' => (bool) env('FX_ENABLED', true),
    'open_api_url' => env('FX_OPEN_API_URL', 'https://open.er-api.com/v6/latest/USD'),
    'cache_hours' => (int) env('FX_CACHE_HOURS', 24),
    'stale_hours' => (int) env('FX_STALE_HOURS', 72),
];
