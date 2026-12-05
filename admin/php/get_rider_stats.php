<?php
// admin/php/get_rider_stats.php — Rider fleet stats (Supabase real-time sync + local JSON)
header('Content-Type: application/json');
require_once __DIR__ . '/admin_auth.php';
requireLogin();
require_once __DIR__ . '/../../php/local_store.php';

if (!function_exists('computeRiderOnlineStatus')) {
    function computeRiderOnlineStatus(array $r): bool {
        if (isset($r['is_online'])) {
            $val = $r['is_online'];
            if ($val === true || $val === 1 || $val === '1' || $val === 'true') {
                return true;
            }
        }
        if (isset($r['is_available'])) {
            $val = $r['is_available'];
            if ($val === true || $val === 1 || $val === '1' || $val === 'true') {
                return true;
            }
        }
        if (!empty($r['status'])) {
            $st = strtolower(trim((string)$r['status']));
            if (in_array($st, ['online', 'available', 'busy', 'on_delivery'], true)) {
                return true;
            }
        }
        return false;
    }
}

// Sync with Supabase first to get fresh online status
try {
    require_once __DIR__ . '/../../php/supabase.php';
    if (function_exists('supabaseSelect')) {
        $res = supabaseSelect('riders', [], '*', 'created_at.desc', 500);
        $docs = $res['data'] ?? [];
        if (!empty($docs) && is_array($docs)) {
            foreach ($docs as $doc) {
                unset($doc['password'], $doc['password_hash']);
                $isOnline = computeRiderOnlineStatus($doc);
                $doc['is_online'] = $isOnline ? 1 : 0;
                localSaveRider($doc);
            }
        }
    }
} catch (Throwable $e) {}

$riders = localGetRiders();

$total   = count($riders);
$online  = count(array_filter($riders, fn($r) => computeRiderOnlineStatus($r)));
$busy    = count(array_filter($riders, fn($r) => (int)($r['active_orders'] ?? 0) > 0));

// Orders from JSON store
$ordersFile = __DIR__ . '/../../php/orders_data.json';
$allOrders  = [];
if (file_exists($ordersFile)) {
    $allOrders = json_decode(file_get_contents($ordersFile), true) ?: [];
}
$activeDeliveries    = 0;
$completedDeliveries = 0;
foreach ($allOrders as $o) {
    $s = $o['status'] ?? '';
    if (in_array($s, ['rider_accepted','picked_up'])) $activeDeliveries++;
    if ($s === 'delivered') $completedDeliveries++;
}

echo json_encode(['success' => true, 'data' => [
    'total_riders'        => $total,
    'online_riders'       => $online,
    'offline_riders'      => max(0, $total - $online),
    'busy_riders'         => $busy,
    'active_deliveries'   => $activeDeliveries,
    'completed_deliveries'=> $completedDeliveries,
    'last_updated'        => date('H:i:s'),
]]);
