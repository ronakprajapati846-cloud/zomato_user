<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once __DIR__ . '/db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$customer_name    = trim($data['customer']   ?? '');
$customer_phone   = trim($data['phone']      ?? '');
$delivery_address = trim($data['address']    ?? '');
$delivery_city    = trim($data['city']       ?? '');
$landmark         = trim($data['landmark']   ?? '');
$restaurant_name  = trim($data['restaurant'] ?? '');
$items            = $data['items'] ?? [];
$user_id          = intval($data['user_id']  ?? 0);
$user_id_sql      = $user_id > 0 ? $user_id : 'NULL';

if (!$customer_name || !$customer_phone || !$delivery_address || empty($items)) {
    echo json_encode(['success' => false, 'message' => 'Details incomplete']);
    exit;
}

// Restaurant details dhundo
$restaurant_id      = null;
$restaurant_address = 'Restaurant Address';
$restaurant_phone   = '9999999999';

$stmt = mysqli_prepare($conn, "SELECT id, name, address, phone FROM restaurants WHERE name=? LIMIT 1");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 's', $restaurant_name);
    mysqli_stmt_execute($stmt);
    $rresult = mysqli_stmt_get_result($stmt);
    if ($rrow = mysqli_fetch_assoc($rresult)) {
        $restaurant_id      = $rrow['id'];
        $restaurant_address = !empty($rrow['address']) ? $rrow['address'] : $restaurant_address;
        $restaurant_phone   = !empty($rrow['phone'])   ? $rrow['phone']   : $restaurant_phone;
    }
    mysqli_stmt_close($stmt);
}

// Pricing calculation
$subtotal     = array_reduce($items, fn($c, $i) => $c + (floatval($i['price']) * intval($i['quantity'])), 0);
$delivery_fee = 40.00;
$tax_amount   = round($subtotal * 0.05, 2);
$total_amount = $subtotal + $delivery_fee + $tax_amount;

$order_code = 'ZOM' . strtoupper(substr(md5(uniqid()), 0, 7));

// Insert order into MySQL
$esc_order_code       = mysqli_real_escape_string($conn, $order_code);
$esc_customer_name    = mysqli_real_escape_string($conn, $customer_name);
$esc_customer_phone   = mysqli_real_escape_string($conn, $customer_phone);
$esc_delivery_address = mysqli_real_escape_string($conn, $delivery_address);
$esc_delivery_city    = mysqli_real_escape_string($conn, $delivery_city);
$esc_landmark         = mysqli_real_escape_string($conn, $landmark);
$esc_restaurant_name  = mysqli_real_escape_string($conn, $restaurant_name);
$rid_sql              = isset($restaurant_id) ? $restaurant_id : 'NULL';

$sql = "INSERT INTO orders
        (order_code, user_id, restaurant_id, customer_name, customer_phone,
         delivery_address, delivery_city, landmark,
         subtotal, delivery_fee, tax_amount, total_amount, status, placed_at)
        VALUES
        ('$esc_order_code', $user_id_sql, $rid_sql, '$esc_customer_name', '$esc_customer_phone',
         '$esc_delivery_address', '$esc_delivery_city', '$esc_landmark',
         $subtotal, $delivery_fee, $tax_amount, $total_amount, 'pending', NOW())";

if (!mysqli_query($conn, $sql)) {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    exit;
}
$order_id = mysqli_insert_id($conn);

// Insert order items into MySQL & prepare Firebase items
$stmt3 = mysqli_prepare($conn,
    "INSERT INTO order_items (order_id, item_name, item_price, quantity) VALUES (?, ?, ?, ?)"
);
$fb_items = [];
if ($stmt3) {
    foreach ($items as $item) {
        $iname  = (string)($item['name']     ?? 'Item');
        $iprice = floatval($item['price']    ?? 0);
        $iqty   = intval($item['quantity']   ?? 1);
        mysqli_stmt_bind_param($stmt3, 'isdi', $order_id, $iname, $iprice, $iqty);
        mysqli_stmt_execute($stmt3);

        $fb_items[] = [
            'name'     => $iname,
            'price'    => $iprice,
            'quantity' => $iqty,
        ];
    }
    mysqli_stmt_close($stmt3);
}

// Delivery address for Firebase
$full_address = $delivery_address;
if (!empty($delivery_city)) {
    $full_address .= ', ' . $delivery_city;
}
if (!empty($landmark)) {
    $full_address .= ' (' . $landmark . ')';
}

// 4-digit OTP for Rider delivery verification
$otp = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);

// ================================================================
// Push directly to Firebase Realtime Database
// RiderGo Flutter app ko turant live order milega
// ================================================================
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
            'totalAmount'       => (float)$total_amount,
            'paymentMethod'     => 'Cash on Delivery',
            'paymentStatus'     => 'pending',
            'status'            => 'pending',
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

echo json_encode([
    'success'           => true,
    'message'           => 'Order place ho gaya!',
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
mysqli_close($conn);
?>
