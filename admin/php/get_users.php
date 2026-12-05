<?php
// admin/php/get_users.php — Fetch users (local JSON + Supabase fallback)
header('Content-Type: application/json');
require_once __DIR__ . '/admin_auth.php';
requireLogin();
require_once __DIR__ . '/../../php/local_store.php';

$search = trim($_GET['search'] ?? '');

// ── Local JSON store (primary) ───────────────────────────────
$users = localGetUsers($search);

// ── Supabase fallback (if local empty) ──────────────────────
if (empty($users)) {
    try {
        require_once __DIR__ . '/../../php/supabase.php';
        if (function_exists('supabaseSelect')) {
            $res  = supabaseSelect('users', [], '*', 'created_at.desc', 500);
            $docs = $res['data'] ?? [];
            if ($search) {
                $s    = strtolower($search);
                $docs = array_values(array_filter($docs, function($d) use ($s) {
                    $hay = strtolower(implode(' ', [
                        $d['first_name']??'', $d['last_name']??'',
                        $d['name']??'', $d['email']??'', $d['phone']??'',
                    ]));
                    return str_contains($hay, $s);
                }));
            }
            foreach ($docs as $doc) {
                unset($doc['password_hash']);
                localSaveUser($doc); // cache locally
            }
            $users = localGetUsers($search);
        }
    } catch (Throwable $e) { /* Supabase unavailable — use local only */ }
}

// ── Enrich with order stats from orders_data.json ───────────
$ordersFile = __DIR__ . '/../../php/orders_data.json';
$allOrders  = [];
if (file_exists($ordersFile)) {
    $raw = file_get_contents($ordersFile);
    $allOrders = json_decode($raw, true) ?: [];
}

$result = array_map(function($u) use ($allOrders) {
    $uid = $u['id'] ?? '';
    $phone = preg_replace('/\D/', '', (string)($u['phone'] ?? ''));
    $total_orders = 0;
    $total_spent  = 0.0;
    foreach ($allOrders as $o) {
        $oPhone = preg_replace('/\D/', '', (string)($o['customer_phone'] ?? $o['phone'] ?? ''));
        if (($o['user_id'] ?? '') === $uid || ($phone !== '' && $oPhone === $phone)) {
            $total_orders++;
            if (($o['status'] ?? '') === 'delivered') {
                $total_spent += (float)($o['total_amount'] ?? $o['grand_total'] ?? 0);
            }
        }
    }
    unset($u['password_hash']);
    return array_merge($u, [
        'total_orders' => $total_orders,
        'total_spent'  => $total_spent,
    ]);
}, $users);

echo json_encode(['success' => true, 'source' => 'local', 'data' => array_values($result)]);
