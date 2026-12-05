<?php
// admin/php/get_stats.php — Dashboard stats (local JSON + orders_data.json)
header('Content-Type: application/json');
require_once __DIR__ . '/admin_auth.php';
requireLogin();
require_once __DIR__ . '/../../php/local_store.php';

$stats = [];

// ── Riders ──────────────────────────────────────────────────
$riders = localGetRiders();
$stats['total_riders']    = count($riders);
$stats['online_riders']   = count(array_filter($riders, function($r) {
    if (isset($r['is_online']) && ($r['is_online'] === true || $r['is_online'] === 1 || $r['is_online'] === '1' || $r['is_online'] === 'true')) return true;
    if (isset($r['is_available']) && ($r['is_available'] === true || $r['is_available'] === 1 || $r['is_available'] === '1' || $r['is_available'] === 'true')) return true;
    if (!empty($r['status']) && in_array(strtolower(trim((string)$r['status'])), ['online','available','busy','on_delivery'], true)) return true;
    return false;
}));
$stats['verified_riders'] = count(array_filter($riders, fn($r) => !empty($r['is_verified'])));

// ── Users & Restaurants ─────────────────────────────────────
$stats['total_users']       = count(localGetUsers());
$stats['total_restaurants'] = count(localGetRestaurants());

// ── Orders from orders_data.json ────────────────────────────
$ordersFile = __DIR__ . '/../../php/orders_data.json';
$allOrders  = [];
if (file_exists($ordersFile)) {
    $allOrders = json_decode(file_get_contents($ordersFile), true) ?: [];
}

$stats['total_orders'] = count($allOrders);
$byStatus = [];
$revenue  = 0.0;
$activeDeliveries    = 0;
$completedDeliveries = 0;

foreach ($allOrders as $o) {
    $s = $o['status'] ?? 'pending';
    $byStatus[$s] = ($byStatus[$s] ?? 0) + 1;
    if ($s === 'delivered') {
        $revenue += (float)($o['total_amount'] ?? $o['grand_total'] ?? 0);
        $completedDeliveries++;
    }
    if (in_array($s, ['rider_accepted','picked_up'], true)) {
        $activeDeliveries++;
    }
}

$stats['orders_by_status']     = $byStatus;
$stats['total_revenue']        = number_format($revenue, 2);
$stats['active_deliveries']    = $activeDeliveries;
$stats['completed_deliveries'] = $completedDeliveries;

// ── Recent 5 orders ─────────────────────────────────────────
$sorted = $allOrders;
usort($sorted, fn($a,$b) => strcmp(
    $b['created_at'] ?? $b['placed_at'] ?? '',
    $a['created_at'] ?? $a['placed_at'] ?? ''
));
$stats['recent_orders'] = array_map(fn($o) => [
    'order_code'      => $o['order_code'] ?? $o['id'] ?? '',
    'customer_name'   => $o['customer_name'] ?? $o['customer'] ?? 'Customer',
    'total_amount'    => (float)($o['total_amount'] ?? $o['grand_total'] ?? 0),
    'status'          => $o['status'] ?? 'pending',
    'placed_at'       => $o['placed_at'] ?? $o['created_at'] ?? '',
    'restaurant_name' => $o['restaurant_name'] ?? '',
], array_slice($sorted, 0, 5));

echo json_encode(['success' => true, 'source' => 'local', 'data' => $stats]);
