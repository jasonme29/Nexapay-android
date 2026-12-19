<?php

return [
    'fayda' => [
        'enabled' => (bool) env('FAYDA_ENABLED', false),
        'mode' => env('FAYDA_MODE', 'sandbox'),
        'issuer' => env('FAYDA_ISSUER', 'https://esignet.ida.fayda.et'),
        'authorization_endpoint' => env('FAYDA_AUTHORIZATION_ENDPOINT', 'https://esignet.ida.fayda.et/authorize'),
        'token_endpoint' => env('FAYDA_TOKEN_ENDPOINT', 'https://esignet.ida.fayda.et/v1/esignet/oauth/v2/token'),
        'userinfo_endpoint' => env('FAYDA_USERINFO_ENDPOINT', 'https://esignet.ida.fayda.et/v1/esignet/oidc/userinfo'),
        'client_id' => env('FAYDA_CLIENT_ID'),
        'client_private_key' => env('FAYDA_CLIENT_PRIVATE_KEY'),
        'redirect_uri' => env('FAYDA_REDIRECT_URI'),
        'scopes' => array_filter(explode(' ', (string) env('FAYDA_SCOPES', 'openid'))),
    ],
    'fcm' => [
        'enabled' => (bool) env('FCM_ENABLED', false),
        'project_id' => env('FCM_PROJECT_ID'),
        'credentials_path' => env('GOOGLE_APPLICATION_CREDENTIALS'),
    ],
    'sms' => [
        'enabled' => (bool) env('SMS_ENABLED', false),
        'provider' => env('SMS_PROVIDER', 'uplink'),
        'base_url' => env('SMS_BASE_URL'),
        'api_key' => env('SMS_API_KEY'),
        'sender_id' => env('SMS_SENDER_ID'),
    ],
    'fx_rates' => [
        'enabled' => (bool) env('FX_RATES_ENABLED', false),
        'provider' => env('FX_RATES_PROVIDER', 'nbe_reference'),
        'base_url' => env('FX_RATES_BASE_URL'),
    ],
];
