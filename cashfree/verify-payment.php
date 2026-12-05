<?php
/**
 * cashfree/verify-payment.php
 * Firestore-only version — no MySQL dependency.
 * 1. Fetch order from Firestore.
 * 2. Verify payment via Cashfree API.
 * 3. Update Firestore + RTDB on success.
 */

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../php/supabase.php';

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true) ?: [];

$cf_order_id      = trim($data['cf_order_id']       ?? '');
$local_order_code = trim($data['local_order_code']  ?? $data['order_code'] ?? '');

if (!$cf_order_id && !$local_order_code) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing order ID or code']);
    exit;
}

// ── 1. Fetch order from Supabase ─────────────────────────────
$order = null;
if ($local_order_code) {
    $order = supabaseGetOrder($local_order_code);
}

if (!$order && $cf_order_id) {
    $res = supabaseSelect('orders', ['cashfree_order_id' => 'eq.' . $cf_order_id], '*', null, 1);
    if (!empty($res['data'])) {
        $order = $res['data'][0];
        $local_order_code = $order['order_code'] ?? '';
    }
}

if (!$order) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Order not found in Supabase']);
    exit;
}

$local_order_code = $order['order_code'] ?? $local_order_code;

// Determine which Cashfree order ID to verify
$target_cf_id = $cf_order_id ?: ($order['cashfree_order_id'] ?? '');
if (!$target_cf_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No Cashfree order ID found for this order']);
    exit;
}

// ── 2. Check Cashfree Payments endpoint ──────────────────────
$is_paid             = false;
$payment_id          = null;
$payment_method_type = 'Online';

$ch = curl_init(CASHFREE_BASE_URL . '/orders/' . urlencode($target_cf_id) . '/payments');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => [
        'x-api-version: '   . CASHFREE_API_VERSION,
        'x-client-id: '     . CASHFREE_APP_ID,
        'x-client-secret: ' . CASHFREE_SECRET_KEY,
        'Accept: application/json',
    ],
    CURLOPT_SSL_VERIFYPEER => CASHFREE_SSL_VERIFY,
    CURLOPT_SSL_VERIFYHOST => CASHFREE_SSL_VERIFY ? 2 : 0,
    CURLOPT_TIMEOUT        => 20,
]);
$payments_raw = curl_exec($ch);
$http_code    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$payments = json_decode($payments_raw, true);
if (is_array($payments)) {
    foreach ($payments as $p) {
        if (isset($p['payment_status']) && strtoupper($p['payment_status']) === 'SUCCESS') {
            $is_paid             = true;
            $payment_id          = $p['cf_payment_id'] ?? $p['payment_id'] ?? null;
            $payment_method_type = $p['payment_group'] ?? 'Cashfree';
            break;
        }
    }
}

// ── 3. Fallback — check Order status endpoint ─────────────────
if (!$is_paid) {
    $ch2 = curl_init(CASHFREE_BASE_URL . '/orders/' . urlencode($target_cf_id));
    curl_setopt_array($ch2, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            'x-api-version: '   . CASHFREE_API_VERSION,
            'x-client-id: '     . CASHFREE_APP_ID,
            'x-client-secret: ' . CASHFREE_SECRET_KEY,
            'Accept: application/json',
        ],
        CURLOPT_SSL_VERIFYPEER => CASHFREE_SSL_VERIFY,
        CURLOPT_SSL_VERIFYHOST => CASHFREE_SSL_VERIFY ? 2 : 0,
        CURLOPT_TIMEOUT        => 20,
    ]);
    $order_raw  = curl_exec($ch2);
    curl_close($ch2);
    $order_info = json_decode($order_raw, true);
    if (isset($order_info['order_status']) && strtoupper($order_info['order_status']) === 'PAID') {
        $is_paid = true;
    }
}

if (!$is_paid) {
    echo json_encode([
        'success'        => false,
        'payment_status' => 'pending',
        'message'        => 'Payment not completed or still processing.',
        'details'        => $payments,
    ]);
    exit;
}

// ── 4. Payment confirmed — update Supabase ────────────────────
$now        = date('c');
$cf_pm_text = 'Cashfree (' . ucfirst($payment_method_type) . ')';
$pid_str    = (string)($payment_id ?: $target_cf_id);

try {
    $sbSync = supabaseUpdateOrderStatus($local_order_code, 'pending', [
        'payment_status'      => 'paid',
        'payment_method'      => $cf_pm_text,
        'cashfree_order_id'   => $target_cf_id,
        'cashfree_payment_id' => $pid_str,
        'paid_at'             => $now,
    ]);
    $supabase_synced = $sbSync['success'];
} catch (Throwable $e) {
    error_log('[Cashfree verify] Supabase sync error: ' . $e->getMessage());
    $supabase_synced = false;
}

// ── 5. Return success ────────────────────────────────────────
echo json_encode([
    'success'             => true,
    'payment_status'      => 'paid',
    'message'             => 'Payment successfully verified!',
    'order_code'          => $local_order_code,
    'cf_order_id'         => $target_cf_id,
    'cf_payment_id'       => $payment_id,
    'supabase_synced'     => $supabase_synced,
]);
exit;
