<?php
// admin/php/get_orders.php — Fetch orders from Supabase (PostgreSQL) + Local JSON store
header('Content-Type: application/json');
require_once __DIR__ . '/admin_auth.php';
requireLogin();
require_once __DIR__ . '/../../php/json_store.php';

if (file_exists(__DIR__ . '/../../php/supabase.php')) {
    @require_once __DIR__ . '/../../php/supabase.php';
}

if (!function_exists('computeEffectiveOrderStatus')) {
    function computeEffectiveOrderStatus(array $doc): string {
        $rawStatus      = strtolower(trim((string)($doc['status'] ?? '')));
        $rawOrderStatus = strtolower(trim((string)($doc['order_status'] ?? '')));
        $rawHotelStatus = strtolower(trim((string)($doc['hotelStatus'] ?? '')));
        $deliveredAt    = $doc['delivered_at'] ?? null;
        $pickedUpAt     = $doc['picked_up_at'] ?? $doc['picked_at'] ?? null;
        $riderId        = trim((string)($doc['rider_id'] ?? ''));
        $riderAccAt     = $doc['rider_accepted_at'] ?? null;
        $acceptedAt     = $doc['accepted_at'] ?? null;

        if (!empty($deliveredAt) || in_array('delivered', [$rawStatus, $rawOrderStatus, $rawHotelStatus], true) || in_array('completed', [$rawStatus, $rawOrderStatus], true)) {
            return 'delivered';
        }
        if (in_array('cancelled', [$rawStatus, $rawOrderStatus, $rawHotelStatus], true) || in_array('rejected', [$rawStatus, $rawOrderStatus, $rawHotelStatus], true)) {
            return 'cancelled';
        }
        if (!empty($pickedUpAt) || in_array('picked_up', [$rawStatus, $rawOrderStatus, $rawHotelStatus], true) || in_array('out_for_delivery', [$rawStatus, $rawOrderStatus], true)) {
            return 'picked_up';
        }
        if (!empty($riderAccAt) || in_array('rider_accepted', [$rawStatus, $rawOrderStatus, $rawHotelStatus], true) || ($riderId !== '' && !in_array($rawStatus, ['pending', 'new'], true))) {
            return 'rider_accepted';
        }
        if (in_array('ready', [$rawStatus, $rawOrderStatus, $rawHotelStatus], true)) {
            return 'ready';
        }
        if (in_array('preparing', [$rawStatus, $rawOrderStatus, $rawHotelStatus], true)) {
            return 'preparing';
        }
        if (!empty($acceptedAt) || in_array('confirmed', [$rawStatus, $rawOrderStatus], true) || in_array('accepted', [$rawStatus, $rawOrderStatus, $rawHotelStatus], true) || in_array('hotel_accepted', [$rawStatus, $rawOrderStatus], true)) {
            return 'confirmed';
        }

        return 'pending';
    }
}

$statusFilter = strtolower(trim($_GET['status'] ?? ''));
$search       = strtolower(trim($_GET['search'] ?? ''));

// ── 1. Fetch orders from Local JSON Store ──────────────────────────
$localOrders = jsonGetOrders();
$ordersByCode = [];

foreach ($localOrders as $doc) {
    if (!is_array($doc)) continue;
    $code = trim((string)($doc['order_code'] ?? $doc['id'] ?? ''));
    if ($code !== '') {
        $ordersByCode[$code] = $doc;
    }
}

// ── 2. Merge with Supabase (if available) ──────────────────────────
if (function_exists('supabaseSelect')) {
    try {
        $sbRes = supabaseSelect('orders', [], '*', 'created_at.desc', 200);
        if (!empty($sbRes['data']) && is_array($sbRes['data'])) {
            foreach ($sbRes['data'] as $sbo) {
                if (!is_array($sbo)) continue;
                $code = trim((string)($sbo['order_code'] ?? $sbo['id'] ?? ''));
                if ($code === '') continue;

                if (isset($ordersByCode[$code])) {
                    $existing = $ordersByCode[$code];
                    $merged = array_merge($existing, $sbo);

                    // Preserve items if Supabase has empty items
                    if (!empty($existing['items']) && empty($sbo['items'])) {
                        $merged['items'] = $existing['items'];
                    }
                    $ordersByCode[$code] = $merged;
                } else {
                    $ordersByCode[$code] = $sbo;
                }
            }
        }
    } catch (Throwable $e) {}
}

$allDocs = array_values($ordersByCode);
$hasUpdates = false;

// Normalize each order and compute effective status
$orders = [];
foreach ($allDocs as $idx => $doc) {
    $code = trim((string)($doc['order_code'] ?? $doc['id'] ?? ''));
    $effectiveStatus = computeEffectiveOrderStatus($doc);

    if (($doc['status'] ?? '') !== $effectiveStatus) {
        $allDocs[$idx]['status'] = $effectiveStatus;
        $allDocs[$idx]['order_status'] = $effectiveStatus;
        $hasUpdates = true;
    }

    $items = is_array($doc['items'] ?? null) ? $doc['items'] : json_decode($doc['items'] ?? '[]', true);
    $paymentStatus = strtolower((string)($doc['payment_status'] ?? 'pending'));
    if ($effectiveStatus === 'delivered') {
        $paymentStatus = 'paid';
    }

    $orders[] = [
        'id'               => $code,
        'order_code'       => $code,
        'customer_name'    => $doc['customer_name'] ?? $doc['customer'] ?? 'Customer',
        'customer_phone'   => $doc['customer_phone'] ?? $doc['phone'] ?? '',
        'delivery_address' => $doc['delivery_address'] ?? $doc['customer_address'] ?? $doc['address'] ?? '',
        'total_amount'     => (float)($doc['total_amount'] ?? $doc['total'] ?? 0),
        'status'           => $effectiveStatus,
        'placed_at'        => $doc['placed_at'] ?? $doc['created_at'] ?? '',
        'restaurant_name'  => $doc['restaurant_name'] ?? $doc['restaurant'] ?? '',
        'rider_first'      => !empty($doc['rider_name']) ? $doc['rider_name'] : (!empty($doc['rider_id']) ? ('Rider ' . substr((string)$doc['rider_id'], 0, 6)) : ''),
        'rider_last'       => '',
        'payment_method'   => $doc['payment_method'] ?? $doc['payment'] ?? 'Cash on Delivery',
        'payment_status'   => $paymentStatus,
        'items'            => $items ?: [],
    ];
}

// Keep JSON store fresh
if ($hasUpdates) {
    @jsonWriteAllOrders($allDocs);
}

// ── 3. Apply Filters ───────────────────────────────────────────────
if ($statusFilter !== '') {
    $orders = array_values(array_filter($orders, function($o) use ($statusFilter) {
        $s = strtolower($o['status']);
        if ($statusFilter === 'confirmed') {
            return in_array($s, ['confirmed', 'hotel_accepted', 'accepted'], true);
        }
        if ($statusFilter === 'cancelled') {
            return in_array($s, ['cancelled', 'rejected'], true);
        }
        return $s === $statusFilter;
    }));
}

if ($search !== '') {
    $orders = array_values(array_filter($orders, function($o) use ($search) {
        $hay = strtolower(
            ($o['order_code']       ?? '') . ' ' .
            ($o['customer_name']    ?? '') . ' ' .
            ($o['customer_phone']   ?? '') . ' ' .
            ($o['restaurant_name']  ?? '')
        );
        return str_contains($hay, $search);
    }));
}

echo json_encode(['success' => true, 'source' => 'supabase_json', 'data' => $orders]);
?>
