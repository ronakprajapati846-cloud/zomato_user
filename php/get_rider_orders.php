<?php
/**
 * php/get_rider_orders.php
 * API for Rider Application to fetch available & active delivery orders.
 * Works 100% with the JSON store (without database).
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/json_store.php';

if (file_exists(__DIR__ . '/supabase.php')) {
    @require_once __DIR__ . '/supabase.php';
}

@file_put_contents(__DIR__ . '/rider_api.log', date('Y-m-d H:i:s') . " | IP: " . ($_SERVER['REMOTE_ADDR'] ?? '') . " | URI: " . ($_SERVER['REQUEST_URI'] ?? '') . "\n", FILE_APPEND);

$rider_id = trim($_GET['rider_id'] ?? '');
$mode = trim($_GET['mode'] ?? 'available'); // 'available' (unassigned) or 'my_orders' (assigned to rider) or 'all'

// 1. Fetch from local JSON store
$allOrders = jsonGetOrders();
$ordersByCode = [];
foreach ($allOrders as $o) {
    if (!is_array($o)) continue;
    $c = (string)($o['order_code'] ?? $o['id'] ?? '');
    if ($c !== '') $ordersByCode[$c] = $o;
}

// 2. Fetch from Supabase and merge
if (function_exists('supabaseGetOrders')) {
    try {
        $sbDocs = supabaseGetOrders(null, 300);
        if (is_array($sbDocs)) {
            foreach ($sbDocs as $sd) {
                if (!is_array($sd)) continue;
                $c = (string)($sd['order_code'] ?? $sd['id'] ?? '');
                if ($c === '') continue;
                if (isset($ordersByCode[$c])) {
                    $ordersByCode[$c] = array_merge($ordersByCode[$c], $sd);
                } else {
                    $ordersByCode[$c] = $sd;
                }
            }
        }
    } catch (Throwable $e) {}
}

$allOrders = array_values($ordersByCode);

// Rider ID map (auth_user_id <-> id)
$riderIdMap = [];
$ridersFile = __DIR__ . '/data/riders_data.json';
if (file_exists($ridersFile)) {
    $rList = json_decode(file_get_contents($ridersFile) ?: '[]', true);
    if (is_array($rList)) {
        foreach ($rList as $r) {
            $uuid = (string)($r['id'] ?? '');
            $auth = (string)($r['auth_user_id'] ?? '');
            if ($uuid && $auth) {
                $riderIdMap[$uuid] = $auth;
                $riderIdMap[$auth] = $uuid;
            }
        }
    }
}

$availableOrders = [];
$myOrders = [];

foreach ($allOrders as $order) {
    $status = strtolower((string)($order['status'] ?? $order['order_status'] ?? 'pending'));
    $visibleToRider = !empty($order['visible_to_rider']);
    $orderRiderId = trim((string)($order['rider_id'] ?? ''));

    // Rider should only see orders accepted by the restaurant
    $isAcceptedByRestaurant = in_array($status, [
        'confirmed',
        'hotel_accepted',
        'preparing',
        'ready',
        'rider_accepted',
        'picked_up',
        'delivered'
    ], true);

    if (!$isAcceptedByRestaurant && !$visibleToRider) {
        continue;
    }

    $placedTimestamp = !empty($order['placed_at']) ? strtotime($order['placed_at']) * 1000 : time() * 1000;
    if (!$placedTimestamp) $placedTimestamp = time() * 1000;

    $normalizedItems = [];
    if (!empty($order['items']) && is_array($order['items'])) {
        foreach ($order['items'] as $it) {
            if (!is_array($it)) continue;
            $normalizedItems[] = [
                'name'       => (string)($it['name'] ?? $it['item_name'] ?? 'Item'),
                'item_name'  => (string)($it['name'] ?? $it['item_name'] ?? 'Item'),
                'quantity'   => (int)($it['quantity'] ?? $it['qty'] ?? 1),
                'qty'        => (int)($it['quantity'] ?? $it['qty'] ?? 1),
                'price'      => (float)($it['price'] ?? $it['item_price'] ?? 0.0),
                'item_price' => (float)($it['price'] ?? $it['item_price'] ?? 0.0),
            ];
        }
    }

    $formattedOrder = [
        'id'                  => (string)($order['order_code'] ?? $order['id'] ?? ''),
        'order_code'          => (string)($order['order_code'] ?? $order['id'] ?? ''),
        'orderId'             => (string)($order['order_code'] ?? $order['id'] ?? ''),
        'customerId'          => (string)($order['user_id'] ?? 'cust_1'),
        'customer_id'         => (string)($order['user_id'] ?? 'cust_1'),
        'customerName'        => (string)($order['customer_name'] ?? $order['customer'] ?? 'Customer'),
        'customer_name'       => (string)($order['customer_name'] ?? $order['customer'] ?? 'Customer'),
        'customerPhone'       => (string)($order['customer_phone'] ?? $order['phone'] ?? ''),
        'customer_phone'      => (string)($order['customer_phone'] ?? $order['phone'] ?? ''),
        'customerAddress'     => (string)($order['customer_address'] ?? $order['delivery_address'] ?? $order['address'] ?? ''),
        'customer_address'    => (string)($order['customer_address'] ?? $order['delivery_address'] ?? $order['address'] ?? ''),
        'delivery_address'    => (string)($order['delivery_address'] ?? $order['address'] ?? ''),
        'customerLat'         => (float)($order['customer_lat'] ?? 19.0760),
        'customer_lat'        => (float)($order['customer_lat'] ?? 19.0760),
        'customerLng'         => (float)($order['customer_lng'] ?? 72.8777),
        'customer_lng'        => (float)($order['customer_lng'] ?? 72.8777),
        'restaurantId'        => (string)($order['restaurant_id'] ?? 'demo_pizza_palace'),
        'restaurant_id'       => (string)($order['restaurant_id'] ?? 'demo_pizza_palace'),
        'restaurantName'      => (string)($order['restaurant_name'] ?? $order['restaurant'] ?? 'Pizza Palace'),
        'restaurant_name'     => (string)($order['restaurant_name'] ?? $order['restaurant'] ?? 'Pizza Palace'),
        'restaurantAddress'   => (string)($order['restaurant_address'] ?? 'Shop 12, Main Market'),
        'restaurant_address'  => (string)($order['restaurant_address'] ?? 'Shop 12, Main Market'),
        'restaurantPhone'     => (string)($order['restaurant_phone'] ?? '9876543210'),
        'restaurant_phone'    => (string)($order['restaurant_phone'] ?? '9876543210'),
        'restaurantLat'       => (float)($order['restaurant_lat'] ?? 19.0750),
        'restaurant_lat'      => (float)($order['restaurant_lat'] ?? 19.0750),
        'restaurantLng'       => (float)($order['restaurant_lng'] ?? 72.8770),
        'restaurant_lng'      => (float)($order['restaurant_lng'] ?? 72.8770),
        'items'               => $normalizedItems,
        'totalAmount'         => (float)($order['total_amount'] ?? 0),
        'total_amount'        => (float)($order['total_amount'] ?? 0),
        'deliveryFee'         => (float)($order['delivery_fee'] ?? 40),
        'delivery_fee'        => (float)($order['delivery_fee'] ?? 40),
        'paymentMethod'       => (string)($order['payment_method'] ?? 'Cash on Delivery'),
        'payment_method'      => (string)($order['payment_method'] ?? 'Cash on Delivery'),
        'paymentStatus'       => (string)($order['payment_status'] ?? 'pending'),
        'payment_status'      => (string)($order['payment_status'] ?? 'pending'),
        'status'              => $status,
        'orderStatus'         => $status,
        'order_status'        => $status,
        'visibleToRider'      => true,
        'visible_to_rider'    => true,
        'deliveryOtp'         => (string)($order['delivery_otp'] ?? $order['otp'] ?? '1234'),
        'delivery_otp'        => (string)($order['delivery_otp'] ?? $order['otp'] ?? '1234'),
        'otp'                 => (string)($order['delivery_otp'] ?? $order['otp'] ?? '1234'),
        'createdAt'           => $placedTimestamp,
        'created_at'          => date('c', (int)($placedTimestamp / 1000)),
        'placed_at'           => (string)($order['placed_at'] ?? $order['created_at'] ?? date('Y-m-d H:i:s')),
        'accepted_at'         => (string)($order['accepted_at'] ?? ''),
        'riderId'             => $orderRiderId ?: null,
        'rider_id'            => $orderRiderId ?: null,
        'is_assigned'         => ($orderRiderId !== ''),
    ];

    // Unassigned orders awaiting rider pickup
    if ($orderRiderId === '' && in_array($status, ['confirmed', 'hotel_accepted', 'preparing', 'ready'], true)) {
        $availableOrders[] = $formattedOrder;
    }

    // Orders assigned to this rider
    $isThisRider = ($rider_id !== '' && ($orderRiderId === $rider_id || (!empty($riderIdMap[$rider_id]) && $orderRiderId === $riderIdMap[$rider_id])));
    if ($isThisRider) {
        $myOrders[] = $formattedOrder;
    }
}

if ($mode === 'my_orders') {
    echo json_encode([
        'success'   => true,
        'count'     => count($myOrders),
        'orders'    => $myOrders,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($mode === 'all') {
    echo json_encode([
        'success'          => true,
        'available_orders' => $availableOrders,
        'my_orders'        => $myOrders,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Default: Available orders ready for rider acceptance
echo json_encode([
    'success' => true,
    'count'   => count($availableOrders),
    'orders'  => $availableOrders,
], JSON_UNESCAPED_UNICODE);
