<?php
/**
 * cashfree/create-order.php
 * ─────────────────────────────────────────────────────────────
 * Creates a Cashfree PG Order (v2023-08-01 Orders API).
 * 1. Receives local_order_code or local_order_id.
 * 2. Fetches total_amount and customer details securely from MySQL.
 * 3. Calls Cashfree Sandbox Orders API to generate a payment_session_id.
 * 4. Stores cashfree_order_id against the local DB order.
 * 5. Returns payment_session_id and cashfree_order_id to frontend.
 * ─────────────────────────────────────────────────────────────
 */

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../php/db.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/run_migration.php';

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true) ?: [];

$local_order_id   = intval($data['local_order_id'] ?? 0);
$local_order_code = trim($data['local_order_code'] ?? '');

if (!$local_order_id && !$local_order_code) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing order identifier']);
    exit;
}

// Fetch local order from database
if ($local_order_id > 0) {
    $stmt = mysqli_prepare($conn,
        "SELECT id, order_code, user_id, customer_name, customer_phone, total_amount, payment_status
         FROM orders WHERE id = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, 'i', $local_order_id);
} else {
    $stmt = mysqli_prepare($conn,
        "SELECT id, order_code, user_id, customer_name, customer_phone, total_amount, payment_status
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

// Check if already paid
$p_status = strtolower($order['payment_status'] ?? 'pending');
if (in_array($p_status, ['paid', 'completed'])) {
    http_response_code(409);
    echo json_encode(['success' => false, 'message' => 'Order is already paid']);
    exit;
}

$order_id   = $order['id'];
$order_code = $order['order_code'];
$amount     = round((float)$order['total_amount'], 2);

if ($amount <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid order amount']);
    exit;
}

// Clean phone number (Cashfree requires 10-digit phone)
$raw_phone = preg_replace('/\D/', '', $order['customer_phone'] ?? '');
if (strlen($raw_phone) >= 10) {
    $phone = substr($raw_phone, -10);
} else {
    $phone = '9876543210';
}

// Clean customer ID and customer name
$cust_id = 'cust_' . ($order['user_id'] ? $order['user_id'] : $order_id);
$cust_name = trim($order['customer_name'] ?: 'Guest Customer');

// Unique Cashfree order ID (max 50 chars, alphanumeric/underscore/dash)
$cf_order_id = 'CF_' . preg_replace('/[^a-zA-Z0-9]/', '', $order_code) . '_' . substr(uniqid(), -5);

// Cashfree Create Order Payload
$payload = [
    'order_id'       => $cf_order_id,
    'order_amount'   => $amount,
    'order_currency' => 'INR',
    'customer_details' => [
        'customer_id'    => $cust_id,
        'customer_name'  => $cust_name,
        'customer_email' => 'customer@cravingo.com',
        'customer_phone' => $phone,
    ],
    'order_meta' => [
        'return_url' => SITE_BASE_URL . '/cashfree-return.php?order_id={order_id}&local_code=' . urlencode($order_code),
    ],
    'order_note' => 'Cravingo Order #' . $order_code,
];

// Call Cashfree API
$ch = curl_init(CASHFREE_BASE_URL . '/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($payload),
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'x-api-version: ' . CASHFREE_API_VERSION,
        'x-client-id: ' . CASHFREE_APP_ID,
        'x-client-secret: ' . CASHFREE_SECRET_KEY,
        'Accept: application/json',
    ],
    CURLOPT_SSL_VERIFYPEER => CASHFREE_SSL_VERIFY,
    CURLOPT_SSL_VERIFYHOST => CASHFREE_SSL_VERIFY ? 2 : 0,
    CURLOPT_TIMEOUT        => 25,
]);

$raw_response = curl_exec($ch);
$http_code    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error   = curl_error($ch);
curl_close($ch);

if ($curl_error) {
    error_log('[Cashfree create-order] cURL error: ' . $curl_error);
    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => 'Payment service error: ' . $curl_error
    ]);
    exit;
}

$cf_resp = json_decode($raw_response, true);

if ($http_code !== 200 && $http_code !== 201) {
    $err_msg = $cf_resp['message'] ?? 'Could not initiate Cashfree order.';
    error_log('[Cashfree create-order] HTTP ' . $http_code . ': ' . $raw_response);
    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => $err_msg,
        'details' => $cf_resp
    ]);
    exit;
}

$payment_session_id = $cf_resp['payment_session_id'] ?? '';
if (!$payment_session_id) {
    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => 'Cashfree did not return a payment session ID.'
    ]);
    exit;
}

// Save cashfree order id into orders table
$upd = mysqli_prepare($conn,
    "UPDATE orders SET
        payment_method     = 'Cashfree',
        payment_status     = 'pending',
        cashfree_order_id  = ?
     WHERE id = ? LIMIT 1"
);
if ($upd) {
    mysqli_stmt_bind_param($upd, 'si', $cf_order_id, $order_id);
    if (!mysqli_stmt_execute($upd)) {
        // In case cashfree_order_id column does not exist yet, fallback
        mysqli_stmt_close($upd);
        $fallback = mysqli_prepare($conn,
            "UPDATE orders SET payment_method = 'Cashfree' WHERE id = ? LIMIT 1"
        );
        if ($fallback) {
            mysqli_stmt_bind_param($fallback, 'i', $order_id);
            mysqli_stmt_execute($fallback);
            mysqli_stmt_close($fallback);
        }
    } else {
        mysqli_stmt_close($upd);
    }
} else {
    // If cashfree_order_id column is missing, update payment_method
    @mysqli_query($conn, "UPDATE orders SET payment_method = 'Cashfree' WHERE id = " . intval($order_id));
}

mysqli_close($conn);

echo json_encode([
    'success'            => true,
    'payment_session_id' => $payment_session_id,
    'cf_order_id'        => $cf_order_id,
    'local_order_code'   => $order_code,
    'amount'             => $amount,
]);
exit;
