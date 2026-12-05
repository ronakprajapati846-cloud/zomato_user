<?php
/**
 * cashfree/create-order.php
 * Create (or reuse) a Cashfree payment session for a local order.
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
// Firebase helper (optional — only load if the file exists)
$firebasePath = __DIR__ . '/../php_firebase/firebase_order.php';
if (file_exists($firebasePath)) {
    require_once $firebasePath;
}

// Provide stub functions if Firebase is not available
if (!function_exists('fsGet')) {
    function fsGet(string $collection, string $docId): array {
        return ['success' => false, 'data' => []];
    }
}
if (!function_exists('fsUpdate')) {
    function fsUpdate(string $collection, string $docId, array $data): array {
        return ['success' => false];
    }
}

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true) ?: [];

$local_order_code = trim($data['local_order_code'] ?? $data['order_code'] ?? '');
$local_order_id   = trim($data['local_order_id']   ?? '');

if (!$local_order_code && $local_order_id) {
    $local_order_code = $local_order_id;
}

if (!$local_order_code) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing order_code']);
    exit;
}

function cfFail(int $code, string $message, array $extra = [])
{
    http_response_code($code);
    echo json_encode(array_merge(['success' => false, 'message' => $message], $extra));
    exit;
}

function cfNormalizePhone(string $customer_phone): string
{
    $raw_phone = preg_replace('/\D/', '', $customer_phone);
    if (strlen($raw_phone) >= 10) {
        return substr($raw_phone, -10);
    }
    return '9876543210';
}

function cfLoadMysqlOrder(string $order_code): ?array
{
    $dbPath = __DIR__ . '/../php/db.php';
    if (!file_exists($dbPath)) {
        return null;
    }
    require_once $dbPath;
    if (!isset($conn) || !($conn instanceof mysqli)) {
        return null;
    }
    $stmt = mysqli_prepare($conn, 'SELECT * FROM orders WHERE order_code = ? LIMIT 1');
    if (!$stmt) {
        return null;
    }
    mysqli_stmt_bind_param($stmt, 's', $order_code);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = $result ? mysqli_fetch_assoc($result) : null;
    mysqli_stmt_close($stmt);
    return $row ?: null;
}

function cfCashfreePaid(?array $orderInfo): bool
{
    if (!$orderInfo) {
        return false;
    }
    $status = strtoupper((string) ($orderInfo['order_status'] ?? ''));
    return $status === 'PAID';
}

// ── 1. Load local order (Supabase, then MySQL fallback, then request body) ──
$fs = supabaseGetOrder($local_order_code);
if (!$fs) {
    $fsResult = fsGet('orders', $local_order_code);
    $fs = ($fsResult['success'] && !empty($fsResult['data'])) ? $fsResult['data'] : [];
}

if (!$fs) {
    $mysqlOrder = cfLoadMysqlOrder($local_order_code);
    if ($mysqlOrder) {
        $fs = [
            'order_code'        => $mysqlOrder['order_code'] ?? $local_order_code,
            'totalAmount'       => (float) ($mysqlOrder['total_amount'] ?? $mysqlOrder['grand_total'] ?? 0),
            'total_amount'      => (float) ($mysqlOrder['total_amount'] ?? $mysqlOrder['grand_total'] ?? 0),
            'customerName'      => $mysqlOrder['customer_name'] ?? $mysqlOrder['customer'] ?? 'Guest Customer',
            'customerPhone'     => $mysqlOrder['customer_phone'] ?? $mysqlOrder['phone'] ?? '',
            'user_id'           => $mysqlOrder['user_id'] ?? 0,
            'paymentStatus'     => $mysqlOrder['payment_status'] ?? 'pending',
            'payment_status'    => $mysqlOrder['payment_status'] ?? 'pending',
            'cashfree_order_id' => $mysqlOrder['cashfree_order_id'] ?? '',
            'payment_method'    => $mysqlOrder['payment_method'] ?? 'Cashfree',
            'status'            => $mysqlOrder['status'] ?? 'pending',
            'orderStatus'       => $mysqlOrder['status'] ?? 'pending',
        ];
        try {
            supabaseSaveOrder($fs);
        } catch (Throwable $e) {
            error_log('[Cashfree create-order] Supabase backfill error: ' . $e->getMessage());
        }
    }
}

$order_code = $fs['order_code'] ?? $local_order_code;

$total_amount = round((float) (
    $data['amount']
    ?? $fs['totalAmount']
    ?? $fs['total_amount']
    ?? $fs['grand_total']
    ?? 0
), 2);

$customer_name  = trim((string) ($data['customer_name'] ?? $fs['customerName'] ?? $fs['customer_name'] ?? 'Guest Customer'));
$customer_phone = (string) ($data['customer_phone'] ?? $fs['customerPhone'] ?? $fs['customer_phone'] ?? '');
$user_id        = $fs['user_id'] ?? 0;

if ($total_amount <= 0) {
    cfFail(400, 'Invalid order amount: ' . $total_amount);
}

$phone     = cfNormalizePhone($customer_phone);
$cust_id   = 'cust_' . ($user_id ?: preg_replace('/[^a-zA-Z0-9]/', '', $order_code));
$cust_name = $customer_name !== '' ? $customer_name : 'Guest Customer';

$local_pay_status = strtolower((string) ($fs['paymentStatus'] ?? $fs['payment_status'] ?? 'pending'));
$existing_cf_id   = trim((string) ($fs['cashfree_order_id'] ?? ''));

// Only block checkout if Cashfree itself confirms the order is PAID.
// A local "paid" flag is not enough — that was skipping the gateway page.
if ($existing_cf_id !== '') {
    $existing = cashfreeApi('GET', '/orders/' . rawurlencode($existing_cf_id));
    $existingBody = is_array($existing['body']) ? $existing['body'] : [];

    if ($existing['code'] === 200 && cfCashfreePaid($existingBody)) {
        echo json_encode([
            'success'        => true,
            'already_paid'   => true,
            'message'        => 'Payment already verified',
            'payment_status' => 'paid',
            'cf_order_id'    => $existing_cf_id,
            'local_order_code' => $order_code,
        ]);
        exit;
    }

    $sessionId = $existingBody['payment_session_id'] ?? '';
    $cfStatus  = strtoupper((string) ($existingBody['order_status'] ?? ''));
    if ($existing['code'] === 200 && $sessionId && in_array($cfStatus, ['ACTIVE', 'EXPIRED'], true) === false) {
        // Unknown non-paid status — still try to reuse a live session.
    }
    if ($existing['code'] === 200 && $sessionId && $cfStatus === 'ACTIVE') {
        echo json_encode([
            'success'            => true,
            'payment_session_id' => $sessionId,
            'cf_order_id'        => $existing_cf_id,
            'local_order_code'   => $order_code,
            'amount'             => $total_amount,
            'reused_session'     => true,
        ]);
        exit;
    }
}

if ($local_pay_status === 'paid' || $local_pay_status === 'completed') {
    // Local copy said paid, but Cashfree did not confirm. Continue and take payment.
    error_log('[Cashfree create-order] Local paid flag ignored; Cashfree not PAID for ' . $order_code);
}

// ── 2. Create a new Cashfree order ────────────────────────────
$cf_order_id = 'CF' . preg_replace('/[^a-zA-Z0-9]/', '', $order_code) . 'T' . substr(str_replace('.', '', uniqid('', true)), -8);

$payload = [
    'order_id'       => $cf_order_id,
    'order_amount'   => $total_amount,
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

$created = cashfreeApi('POST', '/orders', $payload);

if ($created['error']) {
    cfFail(502, 'Payment gateway error: ' . $created['error']);
}

$cf_resp   = is_array($created['body']) ? $created['body'] : [];
$http_code = $created['code'];

// Order id clash — fetch existing session or retry with a new id.
if ($http_code === 409 || stripos((string) ($cf_resp['message'] ?? ''), 'already exists') !== false) {
    $existing = cashfreeApi('GET', '/orders/' . rawurlencode($cf_order_id));
    $existingBody = is_array($existing['body']) ? $existing['body'] : [];
    if ($existing['code'] === 200 && cfCashfreePaid($existingBody)) {
        $cf_order_id = 'CF' . preg_replace('/[^a-zA-Z0-9]/', '', $order_code) . 'R' . substr(str_replace('.', '', uniqid('', true)), -8);
        $payload['order_id'] = $cf_order_id;
        $created = cashfreeApi('POST', '/orders', $payload);
        $cf_resp   = is_array($created['body']) ? $created['body'] : [];
        $http_code = $created['code'];
    } elseif ($existing['code'] === 200 && !empty($existingBody['payment_session_id'])) {
        $payment_session_id = $existingBody['payment_session_id'];
        try {
            fsUpdate('orders', $order_code, [
                'cashfree_order_id' => $cf_order_id,
                'payment_method'    => 'Cashfree',
                'payment_status'    => 'pending',
                'paymentStatus'     => 'pending',
            ]);
        } catch (Throwable $e) {
            error_log('[Cashfree create-order] Firestore update error: ' . $e->getMessage());
        }
        echo json_encode([
            'success'            => true,
            'payment_session_id' => $payment_session_id,
            'cf_order_id'        => $cf_order_id,
            'local_order_code'   => $order_code,
            'amount'             => $total_amount,
        ]);
        exit;
    }
}

if ($http_code !== 200 && $http_code !== 201) {
    $err_msg = $cf_resp['message'] ?? ('Cashfree error (HTTP ' . $http_code . ')');
    error_log('[Cashfree create-order] HTTP ' . $http_code . ': ' . ($created['raw'] ?? ''));
    cfFail(502, $err_msg, ['details' => $cf_resp]);
}

$payment_session_id = $cf_resp['payment_session_id'] ?? '';
if (!$payment_session_id) {
    cfFail(502, 'Cashfree did not return a payment session ID.');
}

try {
    $update = [
        'cashfree_order_id' => $cf_order_id,
        'payment_method'    => 'Cashfree',
        'payment_status'    => 'pending',
        'total_amount'      => $total_amount,
        'customer_name'     => $cust_name,
        'customer_phone'    => $phone,
        'order_code'        => $order_code,
        'status'            => $fs['status'] ?? 'pending',
    ];
    supabaseUpdate('orders', ['order_code' => 'eq.' . $order_code], $update);
} catch (Throwable $e) {
    error_log('[Cashfree create-order] Supabase update error: ' . $e->getMessage());
}

echo json_encode([
    'success'            => true,
    'payment_session_id' => $payment_session_id,
    'cf_order_id'        => $cf_order_id,
    'local_order_code'   => $order_code,
    'amount'             => $total_amount,
]);
exit;
