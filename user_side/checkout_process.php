<?php
/**
 * checkout_process.php
 * Handles the HTML form POST from checkout.php (non-JS fallback).
 * Validates input, calls process_order.php logic, then redirects
 * to order.php on success or back to checkout.php on failure.
 */

session_start();

// ── Helper ───────────────────────────────────────────────────
function redirect_back(string $msg): never {
    $_SESSION['checkout_error'] = $msg;
    header('Location: checkout.php');
    exit;
}

// ── Only accept POST ─────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit;
}

require_once __DIR__ . '/../php/db.php';

// ── Read & sanitise form fields ──────────────────────────────
$customer_name    = trim($_POST['customer_name']    ?? '');
$customer_phone   = trim($_POST['customer_phone']   ?? '');
$delivery_address = trim($_POST['delivery_address'] ?? '');
$delivery_city    = trim($_POST['delivery_city']    ?? '');
$landmark         = trim($_POST['landmark']         ?? '');
$restaurant_name  = trim($_POST['restaurant_name']  ?? '');
$payment_method   = trim($_POST['payment_method']   ?? 'cod');
$coupon_code      = trim($_POST['coupon_code']       ?? '');
$discount         = floatval($_POST['discount']      ?? 0);
$user_id          = intval($_POST['user_id']         ?? 0);

// Items arrive as a JSON string from a hidden field
$items_json = trim($_POST['items_json'] ?? '[]');
$items      = json_decode($items_json, true);

// ── Validation ───────────────────────────────────────────────
if (!$customer_name)    redirect_back('Please enter your full name.');
if (!$customer_phone)   redirect_back('Please enter your phone number.');
if (!$delivery_address) redirect_back('Please enter your delivery address.');
if (empty($items))      redirect_back('Your cart is empty. Add items before checking out.');

$allowed_payments = ['cod', 'upi', 'card', 'wallet', 'cashfree'];
if (!in_array($payment_method, $allowed_payments)) {
    $payment_method = 'cod';
}

// ── Resolve restaurant_id ────────────────────────────────────
$restaurant_id = null;
if ($restaurant_name) {
    $stmt = mysqli_prepare($conn, "SELECT id FROM restaurants WHERE name = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $restaurant_name);
    mysqli_stmt_execute($stmt);
    $rres = mysqli_stmt_get_result($stmt);
    $rrow = mysqli_fetch_assoc($rres);
    mysqli_stmt_close($stmt);
    $restaurant_id = $rrow ? intval($rrow['id']) : null;
}

// ── Calculate totals ─────────────────────────────────────────
$subtotal     = array_reduce($items, function($carry, $item) {
    return $carry + (floatval($item['price'] ?? 0) * intval($item['quantity'] ?? 1));
}, 0.0);

$delivery_fee = 40.00;
$packaging    = 10.00;
$tax_amount   = round($subtotal * 0.05, 2);
$total_amount = round($subtotal + $delivery_fee + $packaging + $tax_amount - $discount, 2);
if ($total_amount < 0) $total_amount = 0;

// ── Generate unique order code ───────────────────────────────
$order_code = 'ZOM' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 7));

// ── Build safe escape helper ─────────────────────────────────
$esc = fn(string $v): string => mysqli_real_escape_string($conn, $v);

$rid_sql = isset($restaurant_id) ? intval($restaurant_id) : 'NULL';
$uid_sql = $user_id > 0 ? $user_id : 'NULL';

// ── Insert order row ─────────────────────────────────────────
$sql = "INSERT INTO orders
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

if (!mysqli_query($conn, $sql)) {
    redirect_back('Database error: ' . mysqli_error($conn));
}

$order_id = mysqli_insert_id($conn);

// ── Insert order items ───────────────────────────────────────
$stmt2 = mysqli_prepare($conn,
    "INSERT INTO order_items (order_id, item_name, item_price, quantity) VALUES (?, ?, ?, ?)"
);
foreach ($items as $item) {
    $iname  = trim($item['name']     ?? '');
    $iprice = floatval($item['price']    ?? 0);
    $iqty   = intval($item['quantity']   ?? 1);
    if (!$iname) continue;
    mysqli_stmt_bind_param($stmt2, 'isdi', $order_id, $iname, $iprice, $iqty);
    mysqli_stmt_execute($stmt2);
}
// ── Push order to Cloud Firestore & Firebase ────────────────
$firebasePath = __DIR__ . '/../php_firebase/firebase_order.php';
$fb_items = [];
foreach ($items as $item) {
    $fb_items[] = [
        'name'     => trim($item['name'] ?? ''),
        'price'    => floatval($item['price'] ?? 0),
        'quantity' => intval($item['quantity'] ?? 1),
    ];
}

$otp = str_pad((string)rand(1000, 9999), 4, '0', STR_PAD_LEFT);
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
            'customerAddress'   => $delivery_address,
            'delivery_city'     => $delivery_city,
            'landmark'          => $landmark,
            'restaurantId'      => (string)($restaurant_id ?? 'rest_1'),
            'restaurantName'    => $restaurant_name ?: 'Cravingo Restaurant',
            'items'             => $fb_items,
            'subtotal'          => (float)$subtotal,
            'deliveryFee'       => (float)$delivery_fee,
            'taxAmount'         => (float)$tax_amount,
            'discount'          => (float)$discount,
            'totalAmount'       => (float)$total_amount,
            'paymentMethod'     => $payment_method,
            'orderStatus'       => 'pending',
            'otp'               => $otp,
        ];

        $firebaseResult = saveOrderToFirebase($orderData);

        if (!empty($firebaseResult['orderId'])) {
            $fbId = mysqli_real_escape_string($conn, $firebaseResult['orderId']);
            @mysqli_query($conn,
                "UPDATE orders
                 SET firebase_order_id = '$fbId',
                     delivery_otp = '$otp'
                 WHERE id = " . intval($order_id)
            );
        }
    } catch (Throwable $e) {
        error_log("Firestore save error in checkout_process: " . $e->getMessage());
    }
}

mysqli_close($conn);

// ── Store success flash in session ───────────────────────────
$_SESSION['order_success'] = [
    'order_id'    => $order_id,
    'order_code'  => $order_code,
    'total'       => $total_amount,
    'restaurant'  => $restaurant_name,
    'customer'    => $customer_name,
    'address'     => $delivery_address,
    'payment'     => $payment_method,
    'firebase_saved' => $firebaseResult['firestore_saved'] ?? false,
];

// ── Redirect to tracking page ─────────────────────────────────
header('Location: order.php?code=' . urlencode($order_code));
exit;
