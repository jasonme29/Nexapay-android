<?php

return [
    'chapa' => [
        'enabled' => (bool) env('CHAPA_ENABLED', false),
        'mode' => env('CHAPA_MODE', 'test'),
        'base_url' => env('CHAPA_BASE_URL', 'https://api.chapa.global'),
        'secret_key' => env('CHAPA_SECRET_KEY'),
        'webhook_secret' => env('CHAPA_WEBHOOK_SECRET'),
        'timeout' => (int) env('CHAPA_TIMEOUT', 20),
    ],
    'telebirr' => [
        'enabled' => (bool) env('TELEBIRR_ENABLED', false),
        'mode' => env('TELEBIRR_MODE', 'sandbox'),
        'base_url' => env('TELEBIRR_BASE_URL'),
        'app_id' => env('TELEBIRR_APP_ID'),
        'app_key' => env('TELEBIRR_APP_KEY'),
        'merchant_code' => env('TELEBIRR_MERCHANT_CODE'),
        'private_key' => env('TELEBIRR_PRIVATE_KEY'),
    ],
    'mpesa' => [
        'enabled' => (bool) env('MPESA_ENABLED', false),
        'mode' => env('MPESA_MODE', 'sandbox'),
        'base_url' => env('MPESA_BASE_URL', 'https://sandbox.safaricom.et'),
        'consumer_key' => env('MPESA_CONSUMER_KEY'),
        'consumer_secret' => env('MPESA_CONSUMER_SECRET'),
        'shortcode' => env('MPESA_SHORTCODE'),
        'initiator_name' => env('MPESA_INITIATOR_NAME'),
        'security_credential' => env('MPESA_SECURITY_CREDENTIAL'),
    ],
    'addispay' => [
        'enabled' => (bool) env('ADDISPAY_ENABLED', false),
        'mode' => env('ADDISPAY_MODE', 'uat'),
        'base_url' => env('ADDISPAY_BASE_URL', 'https://uat.api.addispay.et'),
        'api_key' => env('ADDISPAY_API_KEY'),
    ],
];
