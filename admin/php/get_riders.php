<?php
// admin/php/get_riders.php — Fetch riders (Supabase real-time sync + local JSON)
header('Content-Type: application/json');
require_once __DIR__ . '/admin_auth.php';
requireLogin();
require_once __DIR__ . '/../../php/local_store.php';

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');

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

// ── Always fetch latest from Supabase so Rider app status changes reflect immediately ──
try {
    require_once __DIR__ . '/../../php/supabase.php';
    if (function_exists('supabaseSelect')) {
        $res = supabaseSelect('riders', [], '*', 'created_at.desc', 500);
        $docs = $res['data'] ?? [];
        if (!empty($docs) && is_array($docs)) {
            foreach ($docs as $doc) {
                unset($doc['password'], $doc['password_hash'], $doc['aadhaar_number'], $doc['pan_number']);
                $doc['source'] = 'supabase';
                
                // Calculate online status
                $isOnline = computeRiderOnlineStatus($doc);
                $doc['is_online'] = $isOnline ? 1 : 0;
                
                // Keep name and first_name/last_name synchronized
                if (empty($doc['first_name']) && !empty($doc['name'])) {
                    $parts = explode(' ', trim($doc['name']), 2);
                    $doc['first_name'] = $parts[0] ?? '';
                    $doc['last_name']  = $parts[1] ?? '';
                }
                if (empty($doc['profile_photo_url']) && !empty($doc['profile_image'])) {
                    $doc['profile_photo_url'] = $doc['profile_image'];
                }
                localSaveRider($doc);
            }
        }
    }
} catch (Throwable $e) { /* Gracefully fall back to local if Supabase is offline */ }

// Load riders from local store with search and status filtering
$riders = localGetRiders($search, $status);

// Enrich with active/completed orders from orders_data.json
$ordersFile = __DIR__ . '/../../php/orders_data.json';
$allOrders  = [];
if (file_exists($ordersFile)) {
    $raw = file_get_contents($ordersFile);
    $allOrders = json_decode($raw, true) ?: [];
}

$result = array_map(function($r) use ($allOrders) {
    $rid = $r['id'] ?? '';
    $active = 0; $completed = 0;
    foreach ($allOrders as $o) {
        if (($o['rider_id'] ?? '') === $rid) {
            if (($o['status'] ?? '') === 'delivered') $completed++;
            if (in_array($o['status'] ?? '', ['rider_accepted','picked_up'])) $active++;
        }
    }
    $r['active_orders']        = $r['active_orders'] ?? $active;
    $r['completed_deliveries'] = $r['completed_deliveries'] ?? $completed;

    // Normalize name fields
    if (empty($r['first_name']) && !empty($r['name'])) {
        $parts = explode(' ', trim($r['name']), 2);
        $r['first_name'] = $parts[0] ?? '';
        $r['last_name']  = $parts[1] ?? '';
    }
    // Normalize profile photo
    if (empty($r['profile_photo_url']) && !empty($r['profile_image'])) {
        $r['profile_photo_url'] = $r['profile_image'];
    }

    // Ensure is_online is cleanly calculated
    $isOnline = computeRiderOnlineStatus($r);
    $r['is_online'] = $isOnline ? 1 : 0;

    return $r;
}, $riders);

echo json_encode(['success' => true, 'source' => 'synced', 'data' => array_values($result)]);
