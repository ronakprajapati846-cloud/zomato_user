<?php
/**
 * paypal/capture-order.php
 * ─────────────────────────────────────────────────────────────
 * Called by the frontend after the buyer approves payment in
 * the PayPal popup (onApprove callback).
 *
 * 1. Receives paypal_order_id + local_order_code from the browser.
 * 2. Validates the local order exists and is not already paid.
 * 3. Gets a fresh PayPal OAuth access token (server-side only).
 * 4. Calls POST /v2/checkout/orders/{PAYPAL_ORDER_ID}/capture.
 * 5. Verifies the capture status is COMPLETED.
 * 6. ONLY THEN marks the local order as PAID in MySQL.
 * 7. Updates Firebase/Firestore with payment_status = 'paid'.
 * 8. Returns a clean JSON response to the browser.
 *
 * The order is NEVER marked paid from the frontend alone.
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

// ── INPUT ─────────────────────────────────────────────────────
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

$paypal_order_id  = trim($data['paypal_order_id']  ?? '');
$local_order_code = trim($data['local_order_code'] ?? '');

if (!$paypal_order_id || !$local_order_code) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing payment details']);
    exit;
}

// Basic format check — PayPal Order IDs are alphanumeric
if (!preg_match('/^[A-Z0-9]{8,20}$/', $paypal_order_id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid PayPal Order ID format']);
    exit;
}

// ── FETCH LOCAL ORDER FROM DATABASE ──────────────────────────
$stmt = mysqli_prepare($conn,
    "SELECT id, order_code, total_amount, payment_method, payment_status, paypal_order_id
     FROM orders WHERE order_code = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmt, 's', $local_order_code);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order  = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$order) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

// ── DUPLICATE PAYMENT PREVENTION ────────────────────────────
$payment_status_db = strtolower($order['payment_status'] ?? 'pending');
if ($payment_status_db === 'paid' || $payment_status_db === 'completed') {
    // Already paid — return success so a page-reload doesn't block the user
    echo json_encode([
        'success'         => true,
        'already_paid'    => true,
        'order_code'      => $order['order_code'],
        'message'         => 'Payment already completed',
    ]);
    exit;
}

// Verify the PayPal Order ID matches what we stored (prevents ID substitution attacks)
$stored_paypal_id = $order['paypal_order_id'] ?? '';
if (!empty($stored_paypal_id) && $stored_paypal_id !== $paypal_order_id) {
    error_log('[PayPal capture] Order ID mismatch for ' . $local_order_code
              . ': stored=' . $stored_paypal_id . ' received=' . $paypal_order_id);
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Payment verification failed. Please contact support.']);
    exit;
}

$order_db_id = $order['id'];

// ── GET PAYPAL OAUTH ACCESS TOKEN ─────────────────────────────
$token = _paypal_get_access_token();
if (!$token) {
    http_response_code(502);
    echo json_encode(['success' => false, 'message' => 'Payment service unavailable. Please try again.']);
    exit;
}

// ── CAPTURE THE PAYPAL ORDER ──────────────────────────────────
$capture_url = PAYPAL_BASE_URL . '/v2/checkout/orders/' . rawurlencode($paypal_order_id) . '/capture';

$ch = curl_init($capture_url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => '{}',  // Empty body required by PayPal
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token,
        'PayPal-Request-Id: capture-' . $local_order_code . '-' . time(),
    ],
    CURLOPT_SSL_VERIFYPEER => PAYPAL_SSL_VERIFY,
    CURLOPT_SSL_VERIFYHOST => PAYPAL_SSL_VERIFY ? 2 : 0,
    CURLOPT_TIMEOUT        => 25,
]);

$raw_response = curl_exec($ch);
$http_code    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error   = curl_error($ch);
curl_close($ch);

if ($curl_error) {
    error_log('[PayPal capture] cURL error for ' . $local_order_code . ': ' . $curl_error);
    http_response_code(502);
    echo json_encode(['success' => false, 'message' => 'Payment capture failed due to a network error. Please contact support.']);
    exit;
}

$capture_response = json_decode($raw_response, true);

// ── VERIFY CAPTURE STATUS ─────────────────────────────────────
// We ONLY mark the order paid if PayPal says status = COMPLETED.
// Any other status (PENDING, DECLINED, etc.) is treated as failure.

$capture_id     = null;
$capture_status = null;

if ($http_code === 201 && !empty($capture_response['status'])) {
    $capture_status = $capture_response['status']; // e.g. "COMPLETED"

    // Extract capture ID from the nested response structure
    if (!empty($capture_response['purchase_units'][0]['payments']['captures'][0]['id'])) {
        $capture_id = $capture_response['purchase_units'][0]['payments']['captures'][0]['id'];
    }
}

// Log the full response for debugging (safe — server-side only)
error_log('[PayPal capture] Order=' . $local_order_code
          . ' PayPalOrderID=' . $paypal_order_id
          . ' HTTP=' . $http_code
          . ' Status=' . ($capture_status ?? 'N/A')
          . ' CaptureID=' . ($capture_id ?? 'N/A'));

if ($capture_status !== 'COMPLETED') {
    // Payment was NOT successfully captured
    $err_msg = $capture_response['message'] ?? $capture_response['error_description'] ?? 'Payment was not completed';
    $err_detail = $capture_response['details'][0]['description'] ?? '';

    error_log('[PayPal capture] FAILED for ' . $local_order_code
              . ': ' . $err_msg . ' | ' . $err_detail . ' | Raw: ' . $raw_response);

    // Mark the order as FAILED in DB
    _update_order_payment_failed($conn, $order_db_id, $paypal_order_id);

    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Payment was not completed. Please try again or use a different payment method.',
    ]);
    exit;
}

// ── PAYMENT CONFIRMED — MARK ORDER AS PAID ────────────────────
// Only reached when capture_status === 'COMPLETED'
$now = date('Y-m-d H:i:s');
$paid_capture_id = $capture_id ?? '';

// Try update with all payment columns
$upd = mysqli_prepare($conn,
    "UPDATE orders SET
        payment_status   = 'paid',
        payment_method   = 'paypal',
        paypal_order_id  = ?,
        paypal_capture_id= ?,
        paid_at          = ?
     WHERE id = ? LIMIT 1"
);

if ($upd) {
    mysqli_stmt_bind_param($upd, 'sssi', $paypal_order_id, $paid_capture_id, $now, $order_db_id);
    if (!mysqli_stmt_execute($upd)) {
        mysqli_stmt_close($upd);
        // Fallback: columns may not exist yet — update just what we know exists
        _update_order_payment_fallback($conn, $order_db_id, $paypal_order_id);
    } else {
        mysqli_stmt_close($upd);
    }
} else {
    _update_order_payment_fallback($conn, $order_db_id, $paypal_order_id);
}

// ── SYNC PAYMENT STATUS TO FIREBASE/FIRESTORE ────────────────
$firebase_updated = false;
$firebase_path    = __DIR__ . '/../php_firebase/firebase_order.php';

if (file_exists($firebase_path)) {
    // Avoid re-including if already loaded in this request
    if (!function_exists('updateOrderStatusInFirebase')) {
        require_once $firebase_path;
    }
    try {
        $fb_result = updateOrderStatusInFirebase($local_order_code, 'pending', [
            'payment_status'    => 'paid',
            'payment_method'    => 'Paid Online',
            'paypal_order_id'   => $paypal_order_id,
            'paypal_capture_id' => $paid_capture_id,
            'paid_at'           => $now,
        ]);
        $firebase_updated = $fb_result['success'] ?? false;
    } catch (Throwable $e) {
        // Firebase sync failure must NOT block a successful payment
        error_log('[PayPal capture] Firebase sync warning for ' . $local_order_code . ': ' . $e->getMessage());
    }
}

mysqli_close($conn);

// ── SUCCESS RESPONSE ──────────────────────────────────────────
echo json_encode([
    'success'          => true,
    'message'          => 'Payment successful!',
    'order_code'       => $local_order_code,
    'paypal_order_id'  => $paypal_order_id,
    'capture_id'       => $paid_capture_id,
    'payment_status'   => 'paid',
    'firebase_updated' => $firebase_updated,
]);
exit;

// ═════════════════════════════════════════════════════════════
// HELPERS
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
    return $resp['access_token'];
}

function _update_order_payment_failed($conn, int $order_db_id, string $paypal_order_id): void
{
    $upd = mysqli_prepare($conn,
        "UPDATE orders SET
            payment_status  = 'failed',
            payment_method  = 'paypal',
            paypal_order_id = ?
         WHERE id = ? LIMIT 1"
    );
    if ($upd) {
        mysqli_stmt_bind_param($upd, 'si', $paypal_order_id, $order_db_id);
        mysqli_stmt_execute($upd);
        mysqli_stmt_close($upd);
    }
}

function _update_order_payment_fallback($conn, int $order_db_id, string $paypal_order_id): void
{
    // Minimal update using only the columns that definitely exist
    $upd2 = mysqli_prepare($conn,
        "UPDATE orders SET payment_method = 'paypal' WHERE id = ? LIMIT 1"
    );
    if ($upd2) {
        mysqli_stmt_bind_param($upd2, 'i', $order_db_id);
        mysqli_stmt_execute($upd2);
        mysqli_stmt_close($upd2);
    }
}
