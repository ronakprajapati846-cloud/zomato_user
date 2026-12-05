<?php
// php/update_order_status.php — Update order status (Rider + Restaurant)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

// Suppress errors so JSON response is never corrupted by PHP warnings
error_reporting(0);
ini_set('display_errors', '0');

require_once __DIR__ . '/json_store.php';

if (file_exists(__DIR__ . '/supabase.php')) {
    @require_once __DIR__ . '/supabase.php';
}

$data        = json_decode(file_get_contents('php://input'), true);
$order_code  = trim($data['order_code']  ?? '');
$status      = trim($data['status']      ?? '');
$rider_id    = trim($data['rider_id']    ?? '');
$rider_name  = trim($data['rider_name']  ?? '');
$rider_phone = trim($data['rider_phone'] ?? '');

$allowed = ['pending','hotel_accepted','preparing','ready','rider_accepted','picked_up','delivered','rejected','cancelled'];
if (!$order_code || !in_array($status, $allowed, true)) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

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

$extra = [];
if ($rider_id)    $extra['rider_id']    = $rider_id;
if ($rider_name)  $extra['rider_name']  = $rider_name;
if ($rider_phone) $extra['rider_phone'] = $rider_phone;

if ($status === 'delivered') {
    $extra['hotelStatus'] = 'delivered';
    $extra['delivered_at'] = date('c');
    $extra['payment_status'] = 'paid';
} elseif ($status === 'picked_up') {
    $extra['hotelStatus'] = 'picked_up';
    $extra['picked_up_at'] = date('c');
} elseif ($status === 'rider_accepted') {
    $extra['hotelStatus'] = 'rider_accepted';
    $extra['rider_accepted_at'] = date('c');
}

// ── 1. Update Local JSON Store (primary, always works) ─────────
$jsonRes  = jsonUpdateOrderStatus($order_code, $status, $extra);
$jsonOk   = ($jsonRes['success'] ?? false);

// ── 2. Update Supabase (optional, non-blocking) ─────────────────
$sbSuccess = false;
$syncMsg   = $jsonRes['message'] ?? "Status updated to $status";

if (function_exists('supabaseUpdateOrderStatus')) {
    try {
        $syncRes   = supabaseUpdateOrderStatus($order_code, $status, $extra);
        $sbSuccess = ($syncRes['success'] ?? false);
        if ($sbSuccess) {
            $syncMsg = $syncRes['message'] ?? $syncMsg;
        }
    } catch (Throwable $e) {
        // Supabase sync failure is non-fatal
    }
}

// ── 3. On delivery: save earnings ───────────────────────────────
if ($status === 'delivered') {
    // Get order from JSON store first (more reliable)
    $allOrders = jsonGetOrders();
    $doc = null;
    foreach ($allOrders as $o) {
        if (($o['order_code'] ?? $o['id'] ?? '') === $order_code) {
            $doc = $o;
            break;
        }
    }
    // Fallback to Supabase
    if (!$doc && function_exists('supabaseGetOrder')) {
        try { $doc = supabaseGetOrder($order_code); } catch (Throwable $e) {}
    }

    if ($doc) {
        $total_amount  = (float)($doc['total_amount'] ?? 0);
        $restaurant_id = $doc['restaurant_id'] ?? 'demo_pizza_palace';

        if ($rider_id && function_exists('supabaseSaveEarnings')) {
            try {
                $riderFee = round($total_amount * 0.08, 2);
                supabaseSaveEarnings('rider', 'RE_' . $order_code, [
                    'rider_id'      => $rider_id,
                    'order_code'    => $order_code,
                    'order_date'    => date('Y-m-d'),
                    'base_earning'  => $riderFee,
                    'payout_status' => 'pending',
                    'created_at'    => date('c'),
                ]);
            } catch (Throwable $e) {}
        }

        if ($restaurant_id && function_exists('supabaseSaveEarnings')) {
            try {
                $commission = round($total_amount * 0.18, 2);
                $netAmount  = round($total_amount - $commission, 2);
                supabaseSaveEarnings('restaurant', 'REST_E_' . $order_code, [
                    'restaurant_id'     => $restaurant_id,
                    'order_code'        => $order_code,
                    'earning_date'      => date('Y-m-d'),
                    'gross_amount'      => $total_amount,
                    'commission_pct'    => 18.00,
                    'commission_amount' => $commission,
                    'net_amount'        => $netAmount,
                    'payout_status'     => 'pending',
                    'created_at'        => date('c'),
                ]);
            } catch (Throwable $e) {}
        }
    }
}

echo json_encode([
    'success'         => $jsonOk,
    'message'         => $syncMsg,
    'order_code'      => $order_code,
    'status'          => $status,
    'json_synced'     => $jsonOk,
    'supabase_synced' => $sbSuccess,
]);
