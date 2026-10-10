<?php
/**
 * process_order.php
 * Accepts a JSON POST (same shape as place_order.php) or
 * a form POST from checkout_process.php and saves the order to DB.
 *
 * Returns JSON: { success, order_id, order_code, total_amount, message }
 */
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require_once __DIR__ . '/../php/db.php';

// Accept both JSON body and form-POST
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    // Fall back to $_POST (sent by checkout_process.php form redirect)
    $data = $_POST ?: [];
    // Items may arrive as JSON string when from a form
    if (isset($data['items']) && is_string($data['items'])) {
        $data['items'] = json_decode($data['items'], true) ?: [];
    }
}

// Sanitise inputs
$customer_name    = trim($data['customer']   ?? $data['customer_name']   ?? '');
$customer_phone   = trim($data['phone']      ?? $data['customer_phone']  ?? '');
$delivery_address = trim($data['address']    ?? $data['delivery_address']?? '');
$delivery_city    = trim($data['city']       ?? $data['delivery_city']   ?? '');
$landmark         = trim($data['landmark']   ?? '');
$restaurant_name  = trim($data['restaurant'] ?? $data['restaurant_name'] ?? '');
$items            = $data['items']           ?? [];
$user_id          = intval($data['user_id']  ?? 0);
$payment_method   = trim($data['payment']    ?? 'cod');
$coupon_code      = trim($data['coupon']     ?? '');
$discount         = floatval($data['discount'] ?? 0);

// Validation
if (!$customer_name || !$customer_phone || !$delivery_address || empty($items)) {
    echo json_encode(['success' => false, 'message' => 'Incomplete order details. Name, phone, address, and items are required.']);
    exit;
}

// Resolve restaurant details
$restaurant_id      = null;
$restaurant_address = 'Restaurant Address';
$restaurant_phone   = '9999999999';

if ($restaurant_name) {
    $stmt = mysqli_prepare($conn, "SELECT id, name, address, phone FROM restaurants WHERE name = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $restaurant_name);
        mysqli_stmt_execute($stmt);
        $rres = mysqli_stmt_get_result($stmt);
        if ($rrow = mysqli_fetch_assoc($rres)) {
            $restaurant_id      = intval($rrow['id']);
            $restaurant_address = !empty($rrow['address']) ? $rrow['address'] : $restaurant_address;
            $restaurant_phone   = !empty($rrow['phone'])   ? $rrow['phone']   : $restaurant_phone;
        }
        mysqli_stmt_close($stmt);
    }
}

// Calculate totals
$subtotal = array_reduce($items, function($carry, $item) {
    return $carry + (floatval($item['price'] ?? 0) * intval($item['quantity'] ?? 1));
}, 0.0);

$delivery_fee = 40.00;
$packaging    = 10.00;
$tax_amount   = round($subtotal * 0.05, 2);
$total_amount = round($subtotal + $delivery_fee + $packaging + $tax_amount - $discount, 2);
if ($total_amount < 0) $total_amount = 0;

// Generate unique order code
$order_code = 'ZOM' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 7));

// Build safe SQL values
$esc = fn($v) => mysqli_real_escape_string($conn, (string)$v);

$rid_sql     = isset($restaurant_id) ? intval($restaurant_id) : 'NULL';
$uid_sql     = $user_id > 0 ? $user_id : 'NULL';
$pay_esc     = $esc($payment_method);
$coupon_esc  = $esc($coupon_code);

$sql = "INSERT INTO orders
        (order_code, user_id, restaurant_id, customer_name, customer_phone,
         delivery_address, delivery_city, landmark,
         subtotal, delivery_fee, tax_amount, total_amount,
         payment_method, coupon_code, discount_amount,
         status, placed_at)
        VALUES
        ('{$esc($order_code)}', $uid_sql, $rid_sql,
         '{$esc($customer_name)}', '{$esc($customer_phone)}',
         '{$esc($delivery_address)}', '{$esc($delivery_city)}', '{$esc($landmark)}',
         $subtotal, $delivery_fee, $tax_amount, $total_amount,
         '$pay_esc', '$coupon_esc', $discount,
         'pending', NOW())";

if (!mysqli_query($conn, $sql)) {
    // If extra columns don't exist fall back to minimal insert
    $sql_fallback = "INSERT INTO orders
        (order_code, user_id, restaurant_id, customer_name, customer_phone,
         delivery_address, delivery_city, landmark,
         subtotal, delivery_fee, tax_amount, total_amount,
         status, placed_at)
        VALUES
        ('{$esc($order_code)}', $uid_sql, $rid_sql,
         '{$esc($customer_name)}', '{$esc($customer_phone)}',
         '{$esc($delivery_address)}', '{$esc($delivery_city)}', '{$esc($landmark)}',
         $subtotal, $delivery_fee, $tax_amount, $total_amount,
         'pending', NOW())";

    if (!mysqli_query($conn, $sql_fallback)) {
        echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
        mysqli_close($conn);
        exit;
    }
}

$order_id = mysqli_insert_id($conn);

// Insert order items
$stmt2 = mysqli_prepare($conn,
    "INSERT INTO order_items (order_id, item_name, item_price, quantity) VALUES (?, ?, ?, ?)"
);
$fb_items = [];
foreach ($items as $item) {
    $iname  = trim($item['name']     ?? '');
    $iprice = floatval($item['price']    ?? 0);
    $iqty   = intval($item['quantity']   ?? 1);
    if (!$iname) continue;
    if ($stmt2) {
        mysqli_stmt_bind_param($stmt2, 'isdi', $order_id, $iname, $iprice, $iqty);
        mysqli_stmt_execute($stmt2);
    }
    $fb_items[] = [
        'name'     => $iname,
        'price'    => $iprice,
        'quantity' => $iqty,
    ];
}
if ($stmt2) mysqli_stmt_close($stmt2);

// Delivery address for Firebase
$full_address = $delivery_address;
if (!empty($delivery_city)) {
    $full_address .= ', ' . $delivery_city;
}
if (!empty($landmark)) {
    $full_address .= ' (' . $landmark . ')';
}

$otp = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);

// Push to Firebase Realtime Database
$firebasePath = __DIR__ . '/../php_firebase/firebase_order.php';
$firebaseResult = null;

if (file_exists($firebasePath)) {
    require_once $firebasePath;
    try {
        $orderData = [
            'order_code'        => $order_code,
            'websiteOrderCode'  => $order_code,
            'customerId'        => $order_code,
            'user_id'           => $user_id,
            'customerName'      => $customer_name,
            'customerPhone'     => $customer_phone,
            'customerAddress'   => $full_address,
            'delivery_city'     => $delivery_city,
            'landmark'          => $landmark,
            'customerLat'       => 0.0,
            'customerLng'       => 0.0,
            'restaurantId'      => (string)($restaurant_id ?? 'rest_1'),
            'restaurantName'    => $restaurant_name ?: 'Cravingo Restaurant',
            'restaurantAddress' => $restaurant_address,
            'restaurantLat'     => 0.0,
            'restaurantLng'     => 0.0,
            'restaurantPhone'   => $restaurant_phone,
            'items'             => $fb_items,
            'subtotal'          => (float)$subtotal,
            'deliveryFee'       => (float)$delivery_fee,
            'taxAmount'         => (float)$tax_amount,
            'discount'          => (float)$discount,
            'totalAmount'       => (float)$total_amount,
            'paymentMethod'     => ($payment_method === 'online' || $payment_method === 'Paid Online' || strtolower($payment_method) === 'cashfree') ? 'Paid Online' : 'Cash on Delivery',
            'paymentStatus'     => ($payment_method === 'online' || $payment_method === 'Paid Online') ? 'paid' : 'pending',
            'orderStatus'       => 'pending',
            'riderId'           => null,
            'otp'               => $otp,
            'rejectionReason'   => null,
            'deliveredAt'       => null,
            'acceptedAt'        => null,
            'pickedUpAt'        => null,
        ];

        $firebaseResult = saveOrderToFirebase($orderData);

        if ($firebaseResult['success'] && !empty($firebaseResult['orderId'])) {
            $fbId = mysqli_real_escape_string($conn, $firebaseResult['orderId']);
            @mysqli_query($conn,
                "UPDATE orders
                 SET firebase_order_id = '$fbId',
                     delivery_otp = '$otp'
                 WHERE id = " . intval($order_id)
            );
        }
    } catch (Throwable $e) {
        $firebaseResult = [
            'success' => false,
            'error'   => $e->getMessage(),
        ];
    }
}

mysqli_close($conn);

echo json_encode([
    'success'           => true,
    'message'           => 'Order placed successfully!',
    'order_id'          => $order_id,
    'order_code'        => $order_code,
    'total_amount'      => $total_amount,
    'subtotal'          => $subtotal,
    'tax'               => $tax_amount,
    'delivery_fee'      => $delivery_fee,
    'firebase_order_id' => $firebaseResult['orderId'] ?? null,
    'firestore_saved'   => $firebaseResult['firestore_saved'] ?? false,
    'firebase_status'   => ($firebaseResult['success'] ?? false) ? 'pushed_to_rider' : 'failed_to_push',
]);
