<?php
// admin/php/get_restaurants.php — Fetch restaurants (local JSON + Supabase fallback)
header('Content-Type: application/json');
require_once __DIR__ . '/admin_auth.php';
requireLogin();
require_once __DIR__ . '/../../php/local_store.php';

$search = trim($_GET['search'] ?? '');

// ── Local JSON store (primary) ───────────────────────────────
$restaurants = localGetRestaurants($search);

// ── Supabase fallback (if local empty) ──────────────────────
if (empty($restaurants)) {
    try {
        require_once __DIR__ . '/../../php/supabase.php';
        if (function_exists('supabaseSelect')) {
            $filters = [];
            $res     = supabaseSelect('restaurants', $filters, '*', 'created_at.desc', 200);
            $docs    = $res['data'] ?? [];
            foreach ($docs as $doc) {
                unset($doc['password_hash']);
                localSaveRestaurant($doc);
            }
            $restaurants = localGetRestaurants($search);
        }
    } catch (Throwable $e) { /* Supabase unavailable */ }
}

// ── Enrich with order stats from orders_data.json ───────────
$ordersFile = __DIR__ . '/../../php/orders_data.json';
$allOrders  = [];
if (file_exists($ordersFile)) {
    $raw = file_get_contents($ordersFile);
    $allOrders = json_decode($raw, true) ?: [];
}

$result = array_map(function($r) use ($allOrders) {
    $rid = $r['id'] ?? '';
    $total_orders     = 0;
    $delivered_orders = 0;
    $total_earnings   = 0.0;
    foreach ($allOrders as $o) {
        if (($o['restaurant_id'] ?? '') === $rid) {
            $total_orders++;
            if (($o['status'] ?? '') === 'delivered') {
                $delivered_orders++;
                $total_earnings += (float)($o['total_amount'] ?? $o['grand_total'] ?? 0);
            }
        }
    }
    return array_merge($r, [
        'total_orders'     => $total_orders,
        'delivered_orders' => $delivered_orders,
        'total_earnings'   => $total_earnings,
    ]);
}, $restaurants);

echo json_encode(['success' => true, 'source' => 'local', 'data' => array_values($result)]);
