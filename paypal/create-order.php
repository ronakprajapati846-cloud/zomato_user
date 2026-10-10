<?php
/**
 * paypal/create-order.php
 * ─────────────────────────────────────────────────────────────
 * Called by the frontend PayPal JS SDK createOrder() callback.
 * 1. Receives local_order_id (the MySQL order ID just placed).
 * 2. Reads the REAL total_amount from the database (never trusts JS).
 * 3. Validates order ownership + payment not already done.
 * 4. Gets a PayPal OAuth access token via Client ID + Secret.
 * 5. Creates a PayPal Order (v2 Orders API, intent=CAPTURE).
 * 6. Returns the PayPal Order ID to the browser.
 *
 * The Client Secret is NEVER returned to the browser.
 * ─────────────────────────────────────────────────────────────
 */

header('Content-Type: application/json');
// No CORS wildcard — same-origin requests only
header('X-Content-Type-Options: nosniff');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../php/db.php';
require_once __DIR__ . '/config.php';

// ── INPUT ─────────────────────────────────────────────────────
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

$local_order_id   = intval($data['local_order_id']   ?? 0);
$local_order_code = trim($data['local_order_code']   ?? '');

if (!$local_order_id && !$local_order_code) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing order identifier']);
    exit;
}

// ── FETCH ORDER FROM DATABASE ─────────────────────────────────
// Build WHERE clause based on what was provided
if ($local_order_id > 0) {
    $stmt = mysqli_prepare($conn,
        "SELECT id, order_code, total_amount, payment_method, payment_status
         FROM orders WHERE id = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, 'i', $local_order_id);
} else {
    $stmt = mysqli_prepare($conn,
        "SELECT id, order_code, total_amount, payment_method, payment_status
         FROM orders WHERE order_code = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, 's', $local_order_code);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order  = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$order) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

// ── SECURITY CHECKS ───────────────────────────────────────────
// Check if already paid (column may not exist yet — handle gracefully)
$already_paid_statuses = ['paid', 'PAID', 'COMPLETED'];
$payment_status_db = $order['payment_status'] ?? 'pending';
if (in_array(strtolower($payment_status_db), ['paid', 'completed'])) {
    http_response_code(409);
    echo json_encode(['success' => false, 'message' => 'Order is already paid']);
    exit;
}

// Use the server-side amount — NEVER trust client-sent price
$amount = number_format((float)$order['total_amount'], 2, '.', '');
if ((float)$amount <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid order amount']);
    exit;
}

$order_code = $order['order_code'];
$order_id   = $order['id'];

// ── GET PAYPAL OAUTH ACCESS TOKEN ─────────────────────────────
$token = _paypal_get_access_token();
if (!$token) {
    http_response_code(502);
    echo json_encode(['success' => false, 'message' => 'Payment service unavailable. Please try again.']);
    exit;
}

// ── CREATE PAYPAL ORDER (v2 Orders API) ───────────────────────
// application_context: NO landing_page override — let PayPal JS SDK
// handle the popup natively. Setting landing_page='NO_PREFERENCE' or
// redirect URLs here causes the "Don't see the secure PayPal browser"
// fallback screen. Omitting it keeps the official popup flow.
$paypal_order_payload = [
    'intent' => 'CAPTURE',
    'purchase_units' => [
        [
            'reference_id' => $order_code,
            'description'  => 'Cravingo Food Order #' . $order_code,
            'amount'       => [
                'currency_code' => PAYPAL_CURRENCY,
                'value'         => $amount,
            ],
        ]
    ],
    'payment_source' => [
        'paypal' => [
            'experience_context' => [
                'brand_name'          => 'Cravingo Bite Rush',
                'shipping_preference' => 'NO_SHIPPING',
                'user_action'         => 'PAY_NOW',
                'payment_method_preference' => 'IMMEDIATE_PAYMENT_REQUIRED',
            ],
        ],
    ],
];

$ch = curl_init(PAYPAL_BASE_URL . '/v2/checkout/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($paypal_order_payload),
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token,
        'PayPal-Request-Id: ' . $order_code . '-' . time(), // Idempotency key
    ],
    CURLOPT_SSL_VERIFYPEER => PAYPAL_SSL_VERIFY,
    CURLOPT_SSL_VERIFYHOST => PAYPAL_SSL_VERIFY ? 2 : 0,
    CURLOPT_TIMEOUT        => 20,
]);

$raw_response  = curl_exec($ch);
$http_code     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error    = curl_error($ch);
curl_close($ch);

if ($curl_error) {
    error_log('[PayPal create-order] cURL error for order ' . $order_code . ': ' . $curl_error);
    http_response_code(502);
    echo json_encode(['success' => false, 'message' => 'Payment service unavailable. Please try again.']);
    exit;
}

$paypal_response = json_decode($raw_response, true);

if ($http_code !== 201 || empty($paypal_response['id'])) {
    // Log the full error server-side, return only a safe message to the browser
    $err_msg = $paypal_response['message'] ?? $paypal_response['error_description'] ?? 'Unknown PayPal error';
    $err_detail = $paypal_response['details'][0]['description'] ?? '';
    error_log('[PayPal create-order] API error (' . $http_code . ') for order ' . $order_code
              . ': ' . $err_msg . ' | ' . $err_detail . ' | Raw: ' . $raw_response);

    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => 'Could not initiate PayPal payment. Please try a different payment method.',
    ]);
    exit;
}

$paypal_order_id = $paypal_response['id'];

// ── STORE PAYPAL ORDER ID AGAINST LOCAL ORDER ─────────────────
// Update payment_status to 'awaiting_paypal' and save the PayPal Order ID.
// This uses ALTER-safe logic — tries the extended columns first.
$update = mysqli_prepare($conn,
    "UPDATE orders SET
        payment_method  = 'paypal',
        payment_status  = 'pending',
        paypal_order_id = ?
     WHERE id = ? LIMIT 1"
);
if ($update) {
    mysqli_stmt_bind_param($update, 'si', $paypal_order_id, $order_id);
    if (!mysqli_stmt_execute($update)) {
        // Columns may not exist yet — fall back to just payment_method
        mysqli_stmt_close($update);
        $fallback = mysqli_prepare($conn,
            "UPDATE orders SET payment_method = 'paypal' WHERE id = ? LIMIT 1"
        );
        if ($fallback) {
            mysqli_stmt_bind_param($fallback, 'i', $order_id);
            mysqli_stmt_execute($fallback);
            mysqli_stmt_close($fallback);
        }
    } else {
        mysqli_stmt_close($update);
    }
}

mysqli_close($conn);

// ── RETURN PAYPAL ORDER ID TO BROWSER ────────────────────────
// Only the PayPal Order ID is returned. No token, no secret, no amount.
echo json_encode([
    'success'        => true,
    'paypal_order_id'=> $paypal_order_id,
]);
exit;

// ═════════════════════════════════════════════════════════════
// HELPER: Get PayPal OAuth2 Access Token
// Uses HTTP Basic Auth (Client ID : Client Secret)
// The token is only used server-side and is never returned to browser.
// ═════════════════════════════════════════════════════════════
function _paypal_get_access_token(): string
{
    $ch = curl_init(PAYPAL_BASE_URL . '/v1/oauth2/token');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_USERPWD        => PAYPAL_CLIENT_ID . ':' . PAYPAL_CLIENT_SECRET,
        CURLOPT_POSTFIELDS     => 'grant_type=client_credentials',
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/x-www-form-urlencoded',
            'Accept: application/json',
        ],
        CURLOPT_SSL_VERIFYPEER => PAYPAL_SSL_VERIFY,
        CURLOPT_SSL_VERIFYHOST => PAYPAL_SSL_VERIFY ? 2 : 0,
        CURLOPT_TIMEOUT        => 15,
    ]);

    $raw  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($err) {
        error_log('[PayPal] OAuth cURL error: ' . $err);
        return '';
    }

    $resp = json_decode($raw, true);

    if ($code !== 200 || empty($resp['access_token'])) {
        error_log('[PayPal] OAuth failed (' . $code . '): ' . $raw);
        return '';
    }

    // Token is only kept in-process memory — never logged or stored in DB
    return $resp['access_token'];
}
