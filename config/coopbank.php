<?php

/*
|--------------------------------------------------------------------------
| Co-operative Bank Open API (STK Push)
|--------------------------------------------------------------------------
|
| Endpoint URLs are derived from COOPBANK_ENVIRONMENT so the sandbox/production
| switch is a single env change. Each URL can be overridden individually
| (COOPBANK_TOKEN_URL, COOPBANK_STK_PUSH_URL, ...) — e.g. to point at a relay
| on a whitelisted host without touching code.
|
*/

$environment = env('COOPBANK_ENVIRONMENT', 'sandbox');

$baseUrls = [
    'sandbox' => 'https://openapi-sandbox.co-opbank.co.ke',
    'production' => 'https://openapi.co-opbank.co.ke',
];

$tokenUrls = [
    'sandbox' => 'https://developer.co-opbank.co.ke:9443/oauth2/token',
    'production' => 'https://openapi.co-opbank.co.ke/token',
];

$baseUrl = rtrim(env('COOPBANK_BASE_URL', $baseUrls[$environment] ?? $baseUrls['sandbox']), '/');
$tokenUrl = env('COOPBANK_TOKEN_URL', $tokenUrls[$environment] ?? $tokenUrls['sandbox']);

return [
    'enabled' => filter_var(env('COOPBANK_ENABLED', false), FILTER_VALIDATE_BOOL),
    'environment' => $environment,
    'base_url' => $baseUrl,
    'consumer_key' => env('COOPBANK_CONSUMER_KEY'),
    'consumer_secret' => env('COOPBANK_CONSUMER_SECRET'),
    // Merchant identifiers required by the production STK payload (e.g. "UNIQUEBRAND").
    'user_id' => env('COOPBANK_USER_ID'),
    // `?:` so a present-but-blank OPERATOR_CODE still falls back to the UserId.
    'operator_code' => env('COOPBANK_OPERATOR_CODE') ?: env('COOPBANK_USER_ID'),
    'transaction_currency' => env('COOPBANK_TRANSACTION_CURRENCY', 'KES'),
    'token_url' => $tokenUrl,
    'token_verify_ssl' => filter_var(env('COOPBANK_TOKEN_VERIFY_SSL', true), FILTER_VALIDATE_BOOL),
    'stk_push_url' => env('COOPBANK_STK_PUSH_URL', $baseUrl.'/FT/stk/1.0.0'),
    'stk_status_url' => env('COOPBANK_STK_STATUS_URL', $baseUrl.'/Enquiry/STK/1.0.0/'),
    'settlement_account' => env('COOPBANK_SETTLEMENT_ACCOUNT'),
    'callback_secret' => env('COOPBANK_CALLBACK_SECRET'),
    'timeout' => env('COOPBANK_TIMEOUT', 45),
    // When true, the STK call is short-circuited as accepted (local/dev testing).
    'simulator' => filter_var(env('COOPBANK_SIMULATOR', false), FILTER_VALIDATE_BOOL),
];
