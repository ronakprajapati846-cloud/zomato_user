<?php
/**
 * php/rider_action.php
 * Handles Rider actions: Accept, Pickup, Deliver.
 * Directly updates JSON store.
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/json_store.php';

if (file_exists(__DIR__ . '/supabase.php')) {
    @require_once __DIR__ . '/supabase.php';
}

$rawBody = file_get_contents('php://input');
$data = json_decode($rawBody, true) ?: $_POST;

$action     = trim($data['action'] ?? '');
$order_code = trim($data['order_code'] ?? '');
$rider_id   = trim($data['rider_id'] ?? 'rider_1');
$rider_name = trim($data['rider_name'] ?? '');
$rider_phone= trim($data['rider_phone'] ?? '');
$otp        = trim($data['otp'] ?? '');

// Auto-lookup rider name & phone from riders_data.json if missing
if ($rider_id && (!$rider_name || !$rider_phone)) {
    $ridersFile = __DIR__ . '/data/riders_data.json';
    if (file_exists($ridersFile)) {
        $allRiders = json_decode(file_get_contents($ridersFile) ?: '[]', true);
        if (is_array($allRiders)) {
            foreach ($allRiders as $r) {
                if (($r['id'] ?? '') === $rider_id || ($r['auth_user_id'] ?? '') === $rider_id) {
                    if (!$rider_name)  $rider_name  = $r['name'] ?? '';
                    if (!$rider_phone) $rider_phone = $r['phone'] ?? '';
                    break;
                }
            }
        }
    }
}
if (!$rider_name) $rider_name = 'Delivery Partner';
if (!$rider_phone) $rider_phone = '9876543210';

if ($order_code === '' || $action === '') {
    echo json_encode(['success' => false, 'message' => 'Missing order_code or action.']);
    exit;
}

$allOrders = jsonGetOrders();
$foundIdx = -1;
foreach ($allOrders as $idx => $o) {
    $code = $o['order_code'] ?? $o['id'] ?? '';
    if ($code === $order_code) {
        $foundIdx = $idx;
        break;
    }
}

if ($foundIdx === -1) {
    echo json_encode(['success' => false, 'message' => "Order #{$order_code} not found."]);
    exit;
}

$order = $allOrders[$foundIdx];
$nowIso = date('c');
$nowStr = date('Y-m-d H:i:s');

switch ($action) {
    case 'accept':
    case 'accept_order':
        $order['rider_id'] = $rider_id;
        $order['rider_name'] = $rider_name;
        $order['rider_phone'] = $rider_phone;
        $order['status'] = 'rider_accepted';
        $order['order_status'] = 'rider_accepted';
        $order['hotelStatus'] = 'rider_accepted';
        $order['rider_accepted_at'] = $nowIso;
        $order['updated_at'] = $nowStr;
        $msg = "Order #{$order_code} assigned to rider {$rider_name}.";
        break;

    case 'pickup':
    case 'pickup_order':
        $order['status'] = 'picked_up';
        $order['order_status'] = 'picked_up';
        $order['hotelStatus'] = 'picked_up';
        $order['picked_at'] = $nowIso;
        $order['picked_up_at'] = $nowIso;
        $order['updated_at'] = $nowStr;
        $msg = "Order #{$order_code} picked up by rider.";
        break;

    case 'deliver':
    case 'deliver_order':
        // Verify OTP if provided
        $expectedOtp = (string)($order['delivery_otp'] ?? $order['otp'] ?? '');
        if ($expectedOtp !== '' && $otp !== '' && $otp !== $expectedOtp) {
            echo json_encode(['success' => false, 'message' => 'Incorrect delivery OTP.']);
            exit;
        }
        $order['status'] = 'delivered';
        $order['order_status'] = 'delivered';
        $order['hotelStatus'] = 'delivered';
        $order['delivered_at'] = $nowIso;
        $order['payment_status'] = 'paid';
        $order['updated_at'] = $nowStr;
        $msg = "Order #{$order_code} delivered successfully!";
        break;

    default:
        echo json_encode(['success' => false, 'message' => "Unknown action: {$action}"]);
        exit;
}

$allOrders[$foundIdx] = $order;
jsonWriteAllOrders($allOrders);

// Sync with Supabase (optional, non-blocking)
if (function_exists('supabaseUpdateOrderStatus')) {
    try {
        $extraSync = [
            'rider_id'    => $order['rider_id'] ?? null,
            'rider_name'  => $order['rider_name'] ?? null,
            'rider_phone' => $order['rider_phone'] ?? null,
            'hotelStatus' => $order['hotelStatus'] ?? null,
        ];
        if (!empty($order['rider_accepted_at'])) $extraSync['rider_accepted_at'] = $order['rider_accepted_at'];
        if (!empty($order['picked_up_at']))     $extraSync['picked_up_at']     = $order['picked_up_at'];
        if (!empty($order['delivered_at']))     $extraSync['delivered_at']     = $order['delivered_at'];
        supabaseUpdateOrderStatus($order_code, $order['status'], $extraSync);
    } catch (Throwable $e) {}
}

echo json_encode([
    'success'    => true,
    'message'    => $msg,
    'order_code' => $order_code,
    'status'     => $order['status'],
    'order'      => $order,
]);
