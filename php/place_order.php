<?php
// php/place_order.php — Place order into Supabase (PostgreSQL)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require_once __DIR__ . '/supabase.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$customer_name    = trim($data['customer']   ?? $data['customer_name'] ?? '');
$customer_phone   = trim($data['phone']      ?? $data['customer_phone'] ?? '');
$delivery_address = trim($data['address']    ?? $data['delivery_address'] ?? '');
$delivery_city    = trim($data['city']       ?? $data['delivery_city'] ?? '');
$landmark         = trim($data['landmark']   ?? '');
$restaurant_name  = trim($data['restaurant'] ?? $data['restaurant_name'] ?? '');
$items            = $data['items'] ?? [];
$user_id          = trim($data['user_id']    ?? '');

if (!$customer_name || !$customer_phone || !$delivery_address || empty($items)) {
    echo json_encode(['success' => false, 'message' => 'Details incomplete']);
    exit;
}

// ── Fetch restaurant details from Supabase ───────────────────────
$restaurant_id      = 'demo_pizza_palace';
$restaurant_address = 'Restaurant Address';
$restaurant_phone   = '9999999999';

if ($restaurant_name) {
    $rDoc = supabaseFindRestaurant($restaurant_name);
    if ($rDoc) {
        $restaurant_id      = $rDoc['id'] ?? $restaurant_id;
        $restaurant_address = $rDoc['address'] ?? $restaurant_address;
        $restaurant_phone   = $rDoc['phone'] ?? $restaurant_phone;
    }
}

// ── Pricing ──────────────────────────────────────────────────────
$subtotal     = array_reduce($items, fn($c, $i) => $c + (floatval($i['price'] ?? $i['item_price'] ?? 0) * intval($i['quantity'] ?? 1)), 0);
$delivery_fee = 40.00;
$tax_amount   = round($subtotal * 0.05, 2);
$total_amount = $subtotal + $delivery_fee + $tax_amount;

$order_code   = 'ZOM' . strtoupper(substr(md5(uniqid()), 0, 7));
$otp          = str_pad((string)rand(1000, 9999), 4, '0', STR_PAD_LEFT);
$now_iso      = date('c');

$full_address = $delivery_address;
if ($delivery_city)  $full_address .= ', ' . $delivery_city;
if ($landmark)       $full_address .= ' (' . $landmark . ')';

// ── Items array ──────────────────────────────────────────────────
$order_items = array_map(fn($item) => [
    'name'       => (string)($item['name']       ?? $item['item_name'] ?? 'Item'),
    'item_name'  => (string)($item['name']       ?? $item['item_name'] ?? 'Item'),
    'price'      => (float) ($item['price']      ?? $item['item_price'] ?? 0),
    'item_price' => (float) ($item['price']      ?? $item['item_price'] ?? 0),
    'quantity'   => (int)   ($item['quantity']   ?? 1),
], $items);

// ── Order document ───────────────────────────────────────────────
$orderData = [
    'id'                         => $order_code,
    'order_code'                 => $order_code,
    'user_id'                    => $user_id,
    'customer_name'              => $customer_name,
    'customer_phone'             => $customer_phone,
    'customer_address'           => $full_address,
    'delivery_address'           => $delivery_address,
    'delivery_city'              => $delivery_city,
    'landmark'                   => $landmark,
    'restaurant_id'              => (string)$restaurant_id,
    'restaurant_name'            => $restaurant_name ?: 'Cravingo Restaurant',
    'restaurant_address'         => $restaurant_address,
    'restaurant_phone'           => $restaurant_phone,
    'items'                      => $order_items,
    'subtotal'                   => (float)$subtotal,
    'delivery_fee'               => (float)$delivery_fee,
    'tax_amount'                 => (float)$tax_amount,
    'total_amount'               => (float)$total_amount,
    'payment_method'             => $data['payment_method'] ?? 'Cash on Delivery',
    'payment_status'             => 'pending',
    'status'                     => 'pending',
    'order_status'               => 'pending',
    'visible_to_rider'           => false,
    'awaiting_restaurant_accept' => true,
    'rider_id'                   => null,
    'delivery_otp'               => $otp,
    'placed_at'                  => $now_iso,
    'created_at'                 => $now_iso,
    'updated_at'                 => $now_iso,
];

// ── Save to JSON Store (No Database Needed) ───────────────────────
require_once __DIR__ . '/json_store.php';
$jsonRes = jsonSaveOrder($orderData, $order_items);

// ── Save to Supabase (if available) ──────────────────────────────
$sbSaved = false;
$sbError = '';
try {
    $sbResult = supabaseSaveOrder($orderData, $order_items);
    $sbSaved = $sbResult['success'] ?? false;
    if (!$sbSaved) {
        $sbError = $sbResult['error'] ?? 'Supabase save issue';
    }
} catch (Throwable $sbE) {
    $sbError = $sbE->getMessage();
}

echo json_encode([
    'success'           => true,
    'message'           => 'Order successfully placed!',
    'order_id'          => $order_code,
    'order_code'        => $order_code,
    'total_amount'      => $total_amount,
    'subtotal'          => $subtotal,
    'tax'               => $tax_amount,
    'delivery_fee'      => $delivery_fee,
    'json_saved'        => true,
    'supabase_saved'    => $sbSaved,
    'status'            => 'pending',
]);
