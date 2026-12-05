<?php
// php/get_user_orders.php — Fetch user orders from Supabase (PostgreSQL)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');

require_once __DIR__ . '/json_store.php';

if (file_exists(__DIR__ . '/supabase.php')) {
    @require_once __DIR__ . '/supabase.php';
}

$phone      = trim($_GET['phone']   ?? '');
$user_id    = trim($_GET['user_id'] ?? '');
$order_code = trim($_GET['code']    ?? '');

if (!$phone && !$user_id && !$order_code) {
    echo json_encode(['success' => false, 'message' => 'phone, user_id, or code required']);
    exit;
}

$rawOrders = jsonGetUserOrders($user_id, $phone, $order_code);
$ordersByCode = [];
foreach ($rawOrders as $o) {
    if (!is_array($o)) continue;
    $c = (string)($o['order_code'] ?? $o['id'] ?? '');
    if ($c !== '') $ordersByCode[$c] = $o;
}

if (function_exists('supabaseGetUserOrders')) {
    try {
        $sbOrders = supabaseGetUserOrders($user_id, $phone, $order_code);
        if (is_array($sbOrders)) {
            $statusPriority = [
                'pending'          => 1,
                'placed'           => 1,
                'new'              => 1,
                'hotel_accepted'   => 2,
                'confirmed'        => 2,
                'accepted'         => 2,
                'preparing'        => 3,
                'ready'            => 4,
                'rider_accepted'   => 5,
                'picked_up'        => 6,
                'out_for_delivery' => 6,
                'delivered'        => 7,
                'cancelled'        => 8,
                'rejected'         => 8,
            ];

            foreach ($sbOrders as $sd) {
                if (!is_array($sd)) continue;
                $c = (string)($sd['order_code'] ?? $sd['id'] ?? '');
                if ($c === '') continue;

                if (isset($ordersByCode[$c])) {
                    $existing = $ordersByCode[$c];
                    $sbStatus = strtolower((string)($sd['status'] ?? $sd['order_status'] ?? ''));
                    $jsonStatus = strtolower((string)($existing['status'] ?? $existing['order_status'] ?? ''));

                    $sbP = $statusPriority[$sbStatus] ?? 0;
                    $jsonP = $statusPriority[$jsonStatus] ?? 0;

                    $merged = array_merge($existing, $sd);

                    if ($sbP >= $jsonP && $sbStatus !== '') {
                        $merged['status'] = $sbStatus;
                        $merged['order_status'] = $sbStatus;
                    }

                    if (!empty($sd['delivered_at'])) $merged['delivered_at'] = $sd['delivered_at'];
                    if (!empty($sd['picked_up_at'])) $merged['picked_up_at'] = $sd['picked_up_at'];
                    if (!empty($sd['rider_id']))     $merged['rider_id']     = $sd['rider_id'];
                    if (!empty($sd['rider_name']))   $merged['rider_name']   = $sd['rider_name'];

                    $ordersByCode[$c] = $merged;
                } else {
                    $ordersByCode[$c] = $sd;
                }
            }
        }
    } catch (Throwable $e) {}
}

$rawOrders = array_values($ordersByCode);

function _mapOrder(array $doc): array {
    $code = $doc['order_code'] ?? $doc['id'] ?? '';
    $rawStatus = strtolower(trim((string)($doc['status'] ?? $doc['order_status'] ?? 'pending')));
    $hotelStatus = strtolower(trim((string)($doc['hotelStatus'] ?? '')));

    $hasDelivered = in_array($rawStatus, ['delivered', 'completed'], true) || in_array($hotelStatus, ['delivered'], true) || !empty($doc['delivered_at']);
    $hasPickedUp  = in_array($rawStatus, ['picked_up', 'out_for_delivery'], true) || in_array($hotelStatus, ['picked_up'], true) || !empty($doc['picked_up_at']) || !empty($doc['picked_at']);
    $hasRider     = in_array($rawStatus, ['rider_accepted', 'assigned'], true) || in_array($hotelStatus, ['rider_accepted'], true) || !empty($doc['rider_accepted_at']);

    if ($hasDelivered) {
        $trackingStatus = 'delivered';
    } elseif ($hasPickedUp) {
        $trackingStatus = 'picked_up';
    } elseif ($hasRider || (!empty($doc['rider_id']) && in_array($rawStatus, ['ready', 'accepted', 'preparing', 'confirmed', 'hotel_accepted'], true))) {
        $trackingStatus = 'picked_up';
    } elseif ($rawStatus === 'ready' || $hotelStatus === 'ready') {
        $trackingStatus = 'ready';
    } elseif ($rawStatus === 'preparing' || $hotelStatus === 'preparing') {
        $trackingStatus = 'preparing';
    } elseif (in_array($rawStatus, ['hotel_accepted', 'confirmed', 'accepted'], true) || in_array($hotelStatus, ['accepted'], true) || !empty($doc['accepted_at'])) {
        $trackingStatus = 'hotel_accepted';
    } elseif (in_array($rawStatus, ['cancelled', 'rejected'], true) || in_array($hotelStatus, ['cancelled'], true)) {
        $trackingStatus = 'cancelled';
    } else {
        $trackingStatus = 'pending';
    }
    return [
        'order_code'        => $code,
        'order_id'          => $code,
        'id'                => $code,
        'status'            => $trackingStatus,
        'order_status'      => $trackingStatus,
        'raw_status'        => $rawStatus,
        'total_amount'      => (float)($doc['total_amount'] ?? 0),
        'subtotal'          => (float)($doc['subtotal'] ?? 0),
        'delivery_fee'      => (float)($doc['delivery_fee'] ?? 40),
        'tax_amount'        => (float)($doc['tax_amount'] ?? 0),
        'restaurant_name'   => $doc['restaurant_name'] ?? 'Restaurant',
        'customer_name'     => $doc['customer_name'] ?? '',
        'customer_phone'    => $doc['customer_phone'] ?? '',
        'delivery_address'  => $doc['delivery_address'] ?? $doc['customer_address'] ?? '',
        'payment_method'    => $doc['payment_method'] ?? 'Cash on Delivery',
        'payment_status'    => $doc['payment_status'] ?? 'pending',
        'delivery_otp'      => $doc['delivery_otp'] ?? '',
        'rider_name'        => $doc['rider_name'] ?? null,
        'rider_phone'       => $doc['rider_phone'] ?? null,
        'rider_id'          => $doc['rider_id'] ?? null,
        'placed_at'         => $doc['placed_at'] ?? $doc['created_at'] ?? '',
        'accepted_at'       => $doc['accepted_at'] ?? null,
        'preparing_at'      => $doc['preparing_at'] ?? null,
        'ready_at'          => $doc['ready_at'] ?? null,
        'picked_at'         => $doc['picked_at'] ?? $doc['picked_up_at'] ?? null,
        'delivered_at'      => $doc['delivered_at'] ?? null,
        'items'             => is_array($doc['items'] ?? null) ? $doc['items'] : json_decode($doc['items'] ?? '[]', true),
    ];
}

$orders = array_map('_mapOrder', $rawOrders);

echo json_encode([
    'success' => true,
    'source'  => 'supabase',
    'orders'  => $orders,
]);
