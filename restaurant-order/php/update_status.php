<?php
// restaurant-order/php/update_status.php
// Restaurant panel: update order status in Supabase (PostgreSQL) and Local JSON store
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require_once __DIR__ . '/../../php/json_store.php';

if (file_exists(__DIR__ . '/../../php/supabase.php')) {
    @require_once __DIR__ . '/../../php/supabase.php';
}

$data       = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$order_code = trim($data['order_code'] ?? $data['order_id'] ?? '');
$status     = trim($data['status']     ?? '');

$allowed = ['hotel_accepted', 'preparing', 'ready', 'rejected', 'cancelled', 'confirmed', 'delivered'];

if (!$order_code || !in_array($status, $allowed, true)) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

// Map restaurant status to unified status
$unifiedStatus = match($status) {
    'hotel_accepted' => 'confirmed',
    'rejected'       => 'cancelled',
    default          => $status,
};

$nowIso = date('c');
$extra = [];

if ($status === 'hotel_accepted' || $unifiedStatus === 'confirmed') {
    $extra['accepted_at'] = $nowIso;
    $extra['hotelStatus'] = 'accepted';
    $extra['visible_to_rider'] = true;
    $extra['awaiting_restaurant_accept'] = false;
} elseif ($status === 'preparing') {
    $extra['preparing_at'] = $nowIso;
    $extra['hotelStatus'] = 'preparing';
    $extra['visible_to_rider'] = true;
} elseif ($status === 'ready') {
    $extra['ready_at'] = $nowIso;
    $extra['hotelStatus'] = 'ready';
    $extra['visible_to_rider'] = true;
} elseif ($status === 'delivered') {
    $extra['delivered_at'] = $nowIso;
    $extra['hotelStatus'] = 'delivered';
    $extra['payment_status'] = 'paid';
    $extra['visible_to_rider'] = false;
} elseif ($status === 'rejected' || $status === 'cancelled') {
    $extra['cancelled_at'] = $nowIso;
    $extra['hotelStatus'] = 'cancelled';
    $extra['visible_to_rider'] = false;
}

// ── 1. Update in Local JSON Store (Guaranteed without DB) ────────
$jsonResult = jsonUpdateOrderStatus($order_code, $unifiedStatus, $extra);

// ── 2. Update in Supabase (PostgreSQL) ──────────────────────────
$sbSuccess = false;
if (function_exists('supabaseUpdateOrderStatus')) {
    try {
        $syncRes = supabaseUpdateOrderStatus($order_code, $unifiedStatus, $extra);
        $sbSuccess = ($syncRes['success'] ?? false);
    } catch (Throwable $e) {}
}

echo json_encode([
    'success'         => true,
    'message'         => "Status updated: $status ($unifiedStatus)",
    'order_code'      => $order_code,
    'status'          => $unifiedStatus,
    'hotelStatus'     => $extra['hotelStatus'] ?? $unifiedStatus,
    'json_synced'     => ($jsonResult['success'] ?? false),
    'supabase_synced' => $sbSuccess,
]);
?>
