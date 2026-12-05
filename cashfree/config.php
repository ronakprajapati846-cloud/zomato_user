<?php
/**
 * Cashfree Payment Gateway Configuration
 * ─────────────────────────────────────────────────────────────
 * Mode: Sandbox (Testing)
 * API Version: 2023-08-01
 * ─────────────────────────────────────────────────────────────
 */

// Cashfree Sandbox Credentials
define('CASHFREE_APP_ID',     'TEST1117110221fca9422062a4169a3020117111');
define('CASHFREE_SECRET_KEY', 'cfsk_ma_test_69588ca907105fa8d934e54e6f67cca3_f8d9e6b4');
define('CASHFREE_API_VERSION','2023-08-01');

// Sandbox URL (Change to https://api.cashfree.com/pg for Production)
define('CASHFREE_BASE_URL',   'https://sandbox.cashfree.com/pg');

// Cashfree JS SDK Environment ('sandbox' or 'production')
define('CASHFREE_MODE',       'sandbox');

// SSL Verification (false for local XAMPP dev on Windows)
define('CASHFREE_SSL_VERIFY', false);

// Base URL for user side redirects
define('SITE_BASE_URL',       'http://localhost/zomato_user/zomato_user/user_side');

/**
 * Call Cashfree PG REST API.
 * Returns [http_code, decoded_body, raw_body, curl_error].
 */
function cashfreeApi(string $method, string $path, ?array $payload = null): array
{
    $ch = curl_init(CASHFREE_BASE_URL . $path);
    $headers = [
        'Content-Type: application/json',
        'x-api-version: '   . CASHFREE_API_VERSION,
        'x-client-id: '     . CASHFREE_APP_ID,
        'x-client-secret: ' . CASHFREE_SECRET_KEY,
        'Accept: application/json',
    ];
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => strtoupper($method),
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_SSL_VERIFYPEER => CASHFREE_SSL_VERIFY,
        CURLOPT_SSL_VERIFYHOST => CASHFREE_SSL_VERIFY ? 2 : 0,
        CURLOPT_TIMEOUT        => 25,
    ];
    if ($payload !== null) {
        $opts[CURLOPT_POSTFIELDS] = json_encode($payload);
    }
    curl_setopt_array($ch, $opts);
    $raw  = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);

    return [
        'code'  => $code,
        'body'  => json_decode((string) $raw, true),
        'raw'   => $raw,
        'error' => $err,
    ];
}
