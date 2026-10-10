<?php
/**
 * cashfree/verify-payment.php
 * ─────────────────────────────────────────────────────────────
 * Verifies payment status directly from Cashfree Server-to-Server.
 * 1. Takes cf_order_id and local_order_code.
 * 2. Queries Cashfree Orders / Payments API.
 * 3. Confirms payment SUCCESS / order PAID.
 * 4. Updates MySQL orders table (payment_status = 'paid', paid_at = NOW()).
 * 5. Syncs status to Firebase Firestore.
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

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true) ?: [];

$cf_order_id      = trim($data['cf_order_id'] ?? '');
$local_order_code = trim($data['local_order_code'] ?? '');

if (!$cf_order_id && !$local_order_code) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing order ID or code']);
    exit;
}

// Fetch order from MySQL
if ($local_order_code) {
    $stmt = mysqli_prepare($conn,
        "SELECT id, order_code, total_amount, payment_status, payment_method, cashfree_order_id
         FROM orders WHERE order_code = ? LIMIT 1"
    );
    if (!$stmt) {
        // In case cashfree_order_id column does not exist
        $stmt = mysqli_prepare($conn,
            "SELECT id, order_code, total_amount, payment_status, payment_method
             FROM orders WHERE order_code = ? LIMIT 1"
        );
    }
    mysqli_stmt_bind_param($stmt, 's', $local_order_code);
    mysqli_stmt_execute($stmt);
    $res   = mysqli_stmt_get_result($stmt);
    $order = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
} else {
    $stmt = mysqli_prepare($conn,
        "SELECT id, order_code, total_amount, payment_status, payment_method
         FROM orders WHERE cashfree_order_id = ? LIMIT 1"
    );
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $cf_order_id);
        mysqli_stmt_execute($stmt);
        $res   = mysqli_stmt_get_result($stmt);
        $order = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
}

if (!$order) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Order not found in database']);
    exit;
}

$order_db_id      = $order['id'];
$local_order_code = $order['order_code'];
$db_status        = strtolower($order['payment_status'] ?? 'pending');

// If already paid, return success immediately
if ($db_status === 'paid' || $db_status === 'completed') {
    echo json_encode([
        'success'        => true,
        'already_paid'   => true,
        'order_code'     => $local_order_code,
        'payment_status' => 'paid',
        'message'        => 'Payment already verified',
    ]);
    exit;
}

// Determine Cashfree Order ID to check
$target_cf_id = $cf_order_id ?: ($order['cashfree_order_id'] ?? '');
if (!$target_cf_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No Cashfree order ID associated with this order']);
    exit;
}

// 1. Check Cashfree Payments Endpoint
$ch = curl_init(CASHFREE_BASE_URL . '/orders/' . urlencode($target_cf_id) . '/payments');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => [
        'x-api-version: ' . CASHFREE_API_VERSION,
        'x-client-id: ' . CASHFREE_APP_ID,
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

$is_paid = false;
$payment_id = null;
$payment_method_type = 'Online';

if (is_array($payments)) {
    foreach ($payments as $p) {
        if (isset($p['payment_status']) && strtoupper($p['payment_status']) === 'SUCCESS') {
            $is_paid = true;
            $payment_id = $p['cf_payment_id'] ?? ($p['payment_id'] ?? null);
            $payment_method_type = $p['payment_group'] ?? 'Cashfree';
            break;
        }
    }
}

// 2. If payments array didn't show success, check Order Status Endpoint as fallback
if (!$is_paid) {
    $ch2 = curl_init(CASHFREE_BASE_URL . '/orders/' . urlencode($target_cf_id));
    curl_setopt_array($ch2, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            'x-api-version: ' . CASHFREE_API_VERSION,
            'x-client-id: ' . CASHFREE_APP_ID,
            'x-client-secret: ' . CASHFREE_SECRET_KEY,
            'Accept: application/json',
        ],
        CURLOPT_SSL_VERIFYPEER => CASHFREE_SSL_VERIFY,
        CURLOPT_SSL_VERIFYHOST => CASHFREE_SSL_VERIFY ? 2 : 0,
        CURLOPT_TIMEOUT        => 20,
    ]);
    $order_raw = curl_exec($ch2);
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
        'message'        => 'Payment is not completed or is still processing.',
        'details'        => $payments
    ]);
    exit;
}

// Payment confirmed! Update database
$now = date('Y-m-d H:i:s');
$cf_pm_text = 'Cashfree (' . ucfirst($payment_method_type) . ')';

// Update with available columns
$upd = mysqli_prepare($conn,
    "UPDATE orders SET
        payment_status      = 'paid',
        payment_method      = ?,
        cashfree_payment_id = ?,
        paid_at             = ?
     WHERE id = ? LIMIT 1"
);

if ($upd) {
    $pid_str = (string)($payment_id ?: $target_cf_id);
    mysqli_stmt_bind_param($upd, 'sssi', $cf_pm_text, $pid_str, $now, $order_db_id);
    if (!mysqli_stmt_execute($upd)) {
        mysqli_stmt_close($upd);
        // Fallback update without new columns
        @mysqli_query($conn, "UPDATE orders SET payment_status = 'paid', payment_method = '$cf_pm_text' WHERE id = $order_db_id LIMIT 1");
    } else {
        mysqli_stmt_close($upd);
    }
} else {
    @mysqli_query($conn, "UPDATE orders SET payment_status = 'paid', payment_method = '$cf_pm_text' WHERE id = $order_db_id LIMIT 1");
}

// ── Sync to Firebase / Firestore ─────────────────────────────
$firebase_path = __DIR__ . '/../php_firebase/firebase_order.php';
$firebase_synced = false;
if (file_exists($firebase_path)) {
    if (!function_exists('updateOrderStatusInFirebase')) {
        require_once $firebase_path;
    }
    try {
        $fb_res = updateOrderStatusInFirebase($local_order_code, 'pending', [
            'payment_status'      => 'paid',
            'payment_method'      => 'Paid Online',
            'cashfree_order_id'   => $target_cf_id,
            'cashfree_payment_id' => (string)$payment_id,
            'paid_at'             => $now,
        ]);
        $firebase_synced = $fb_res['success'] ?? false;
    } catch (Throwable $e) {
        error_log('[Cashfree verify] Firebase sync error: ' . $e->getMessage());
    }
}

mysqli_close($conn);

echo json_encode([
    'success'             => true,
    'payment_status'      => 'paid',
    'message'             => 'Payment successfully verified!',
    'order_code'          => $local_order_code,
    'cf_order_id'         => $target_cf_id,
    'cf_payment_id'       => $payment_id,
    'firebase_synced'     => $firebase_synced,
]);
exit;
