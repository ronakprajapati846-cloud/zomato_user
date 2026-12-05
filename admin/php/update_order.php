<?php
// admin/php/update_order.php — Update order status from admin panel via Supabase and Local JSON store
header('Content-Type: application/json');
require_once __DIR__ . '/admin_auth.php';
requireLogin();
require_once __DIR__ . '/../../php/json_store.php';

if (file_exists(__DIR__ . '/../../php/supabase.php')) {
    @require_once __DIR__ . '/../../php/supabase.php';
}

$data     = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$order_id = trim($data['order_id'] ?? $data['order_code'] ?? '');
$status   = trim($data['status']   ?? '');

$allowed = ['pending','hotel_accepted','preparing','ready','rider_accepted','picked_up','delivered','rejected','cancelled','confirmed'];
if (!$order_id || !in_array($status, $allowed, true)) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$extra = [];
if ($status === 'delivered') {
    $extra['hotelStatus'] = 'delivered';
    $extra['delivered_at'] = date('c');
    $extra['payment_status'] = 'paid';
} elseif ($status === 'confirmed' || $status === 'hotel_accepted') {
    $extra['hotelStatus'] = 'accepted';
    $extra['accepted_at'] = date('c');
    $extra['awaiting_restaurant_accept'] = false;
    $extra['visible_to_rider'] = true;
}

// 1. Update in Local JSON store
$jsonRes = jsonUpdateOrderStatus($order_id, $status, $extra);

// 2. Update in Supabase
$sbRes = null;
if (function_exists('supabaseUpdateOrderStatus')) {
    try {
        $sbRes = supabaseUpdateOrderStatus($order_id, $status, $extra);
    } catch (Throwable $e) {}
}

echo json_encode([
    'success'         => true,
    'message'         => "Order $order_id status updated to $status",
    'order_code'      => $order_id,
    'status'          => $status,
    'json_synced'     => ($jsonRes['success'] ?? false),
    'supabase_synced' => ($sbRes['success'] ?? false),
]);
?>
