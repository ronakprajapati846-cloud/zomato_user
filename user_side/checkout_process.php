
<?php
/**
 * checkout_process.php
 *
 * Handles checkout form submission.
 * Saves the order to Firebase and mirrors it to MySQL.
 *
 * IMPORTANT:
 * Online orders remain PENDING until Cashfree payment
 * is verified by the server.
 */

session_start();

// --------------------------------------------------
// Redirect helper
// --------------------------------------------------
function redirect_back(string $msg): never
{
    $_SESSION['checkout_error'] = $msg;
    header('Location: checkout.php');
    exit;
}

// --------------------------------------------------
// Accept POST only
// --------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit;
}

// --------------------------------------------------
// Database connection
// --------------------------------------------------
require_once __DIR__ . '/../php/db.php';

// --------------------------------------------------
// Read form data
// --------------------------------------------------
$customer_name    = trim($_POST['customer_name'] ?? '');
$customer_phone   = trim($_POST['customer_phone'] ?? '');
$delivery_address = trim($_POST['delivery_address'] ?? '');
$delivery_city    = trim($_POST['delivery_city'] ?? '');
$landmark         = trim($_POST['landmark'] ?? '');
$restaurant_name  = trim($_POST['restaurant_name'] ?? '');
$payment_method   = strtolower(trim($_POST['payment_method'] ?? 'cod'));
$coupon_code      = trim($_POST['coupon_code'] ?? '');
$discount         = max(0, (float)($_POST['discount'] ?? 0));
$user_id          = max(0, (int)($_POST['user_id'] ?? 0));

$items_json = trim($_POST['items_json'] ?? '[]');
$items = json_decode($items_json, true);

// --------------------------------------------------
// Validate form
// --------------------------------------------------
if ($customer_name === '') {
    redirect_back('Please enter your full name.');
}

if ($customer_phone === '') {
    redirect_back('Please enter your phone number.');
}

if ($delivery_address === '') {
    redirect_back('Please enter your delivery address.');
}

if (!is_array($items) || count($items) === 0) {
    redirect_back('Your cart is empty. Add items before checking out.');
}

$allowed_payments = [
    'cod',
    'upi',
    'card',
    'wallet',
    'cashfree'
];

if (!in_array($payment_method, $allowed_payments, true)) {
    redirect_back('Please select a valid payment method.');
}

// --------------------------------------------------
// Resolve restaurant ID
// --------------------------------------------------
$restaurant_id = null;

if ($restaurant_name !== '' && isset($conn) && $conn) {
    $stmt = mysqli_prepare(
        $conn,
        'SELECT id FROM restaurants WHERE name = ? LIMIT 1'
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $restaurant_name);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = $result ? mysqli_fetch_assoc($result) : null;

        $restaurant_id = $row ? (int)$row['id'] : null;

        mysqli_stmt_close($stmt);
    }
}

// --------------------------------------------------
// Validate items and calculate subtotal
// --------------------------------------------------
$fb_items = [];
$subtotal = 0.0;

foreach ($items as $item) {
    if (!is_array($item)) {
        redirect_back('Invalid cart item. Please refresh your cart.');
    }

    $name = trim((string)($item['name'] ?? ''));
    $price = (float)($item['price'] ?? 0);
    $quantity = (int)($item['quantity'] ?? 1);

    if ($name === '' || $price < 0 || $quantity < 1) {
        redirect_back('Invalid item details. Please check your cart.');
    }

    // A production application should load authoritative item
    // prices from its database instead of trusting browser input.
    $subtotal += $price * $quantity;

    $fb_items[] = [
        'name'     => $name,
        'price'    => $price,
        'quantity' => $quantity
    ];
}

if (count($fb_items) === 0) {
    redirect_back('Your cart has no valid items.');
}

// --------------------------------------------------
// Calculate totals
// --------------------------------------------------
$delivery_fee = 40.00;
$packaging    = 10.00;
$tax_amount   = round($subtotal * 0.05, 2);

$discount = min($discount, $subtotal + $delivery_fee
    + $packaging + $tax_amount);

$total_amount = round(
    $subtotal + $delivery_fee + $packaging
    + $tax_amount - $discount,
    2
);

if ($total_amount <= 0) {
    redirect_back('Invalid order total. Please check your cart.');
}

// --------------------------------------------------
// Set payment details safely
// --------------------------------------------------
switch ($payment_method) {
    case 'cashfree':
        $payment_method_text = 'Cashfree Payments';
        break;

    case 'upi':
        $payment_method_text = 'UPI';
        break;

    case 'card':
        $payment_method_text = 'Credit / Debit Card';
        break;

    case 'wallet':
        $payment_method_text = 'Wallet';
        break;

    case 'cod':
        $payment_method_text = 'Cash on Delivery';
        break;

    default:
        redirect_back('Please select a valid payment method.');
}

// NEVER mark online payments as paid here.
// Cashfree must verify the transaction on the server.
$payment_status_text = 'pending';

// --------------------------------------------------
// Generate unique order code
// --------------------------------------------------
try {
    $order_code = 'CRV' . strtoupper(bin2hex(random_bytes(6)));
} catch (Throwable $e) {
    error_log('Order code generation failed: ' . $e->getMessage());
    redirect_back('Unable to create your order. Please try again.');
}

$otp = (string)random_int(1000, 9999);

$now = date('Y-m-d H:i:s');

// --------------------------------------------------
// Prepare Firebase order data
// --------------------------------------------------
$orderData = [
    'order_code'       => $order_code,
    'websiteOrderCode' => $order_code,
    'customerId'       => (string)$user_id,
    'user_id'           => $user_id,

    'customerName'     => $customer_name,
    'customerPhone'    => $customer_phone,

    'customerAddress'  => $delivery_address
        . ($delivery_city !== '' ? ', ' . $delivery_city : '')
        . ($landmark !== '' ? ' (' . $landmark . ')' : ''),

    'delivery_address' => $delivery_address,
    'delivery_city'    => $delivery_city,
    'landmark'         => $landmark,

    'customerLat'      => 0.0,
    'customerLng'      => 0.0,

    'restaurantId'     => (string)($restaurant_id ?? 'rest_1'),
    'restaurantName'   => $restaurant_name !== ''
        ? $restaurant_name
        : 'Cravingo Restaurant',

    'items'            => $fb_items,

    'subtotal'         => (float)$subtotal,
    'deliveryFee'      => (float)$delivery_fee,
    'packagingFee'     => (float)$packaging,
    'taxAmount'        => (float)$tax_amount,
    'discount'         => (float)$discount,
    'totalAmount'      => (float)$total_amount,
    'total_amount'     => (float)$total_amount,

    'paymentMethod'    => $payment_method_text,
    'paymentStatus'    => $payment_status_text,

    'orderStatus'      => 'pending',
    'status'           => 'pending',

    'otp'              => $otp,
    'placedAt'         => $now,
    'createdAt'        => $now
];

// --------------------------------------------------
// Save to File-based JSON Store (No Database Needed)
// --------------------------------------------------
require_once __DIR__ . '/../php/json_store.php';
try {
    jsonSaveOrder($orderData, $fb_items);
} catch (Throwable $jsonErr) {
    error_log('JSON order save error: ' . $jsonErr->getMessage());
}

// --------------------------------------------------
// Save to Supabase (Optional)
// --------------------------------------------------
if (file_exists(__DIR__ . '/../php/supabase.php')) {
    require_once __DIR__ . '/../php/supabase.php';
    try {
        if (function_exists('supabaseSaveOrder')) {
            supabaseSaveOrder($orderData, $fb_items);
        }
    } catch (Throwable $e) {
        error_log('Supabase order save failed (non-fatal): ' . $e->getMessage());
    }
}

// --------------------------------------------------
// Mirror order to MySQL
// --------------------------------------------------
$order_id = 0;

if (isset($conn) && $conn) {
    try {
        $sql = "INSERT INTO orders (
            order_code,
            user_id,
            restaurant_id,
            customer_name,
            customer_phone,
            delivery_address,
            delivery_city,
            landmark,
            subtotal,
            delivery_fee,
            tax_amount,
            total_amount,
            payment_method,
            payment_status,
            coupon_code,
            discount_amount,
            status,
            placed_at,
            firebase_order_id,
            delivery_otp
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            $uid_sql = $user_id > 0 ? $user_id : null;
            $rid_sql = $restaurant_id;

            $status = 'pending';

            mysqli_stmt_bind_param(
                $stmt,
                'siisssssddddsssdsss',
                $order_code,
                $uid_sql,
                $rid_sql,
                $customer_name,
                $customer_phone,
                $delivery_address,
                $delivery_city,
                $landmark,
                $subtotal,
                $delivery_fee,
                $tax_amount,
                $total_amount,
                $payment_method_text,
                $payment_status_text,
                $coupon_code,
                $discount,
                $status,
                $order_code,
                $otp
            );

            if (mysqli_stmt_execute($stmt)) {
                $order_id = mysqli_insert_id($conn);

                $item_sql = "INSERT INTO order_items
                    (order_id, item_name, item_price, quantity)
                    VALUES (?, ?, ?, ?)";

                $item_stmt = mysqli_prepare($conn, $item_sql);

                if ($item_stmt) {
                    foreach ($fb_items as $item) {
                        mysqli_stmt_bind_param(
                            $item_stmt,
                            'isdi',
                            $order_id,
                            $item['name'],
                            $item['price'],
                            $item['quantity']
                        );

                        if (!mysqli_stmt_execute($item_stmt)) {
                            error_log(
                                'Order item insert failed: '
                                . mysqli_stmt_error($item_stmt)
                            );
                        }
                    }

                    mysqli_stmt_close($item_stmt);
                }
            } else {
                error_log(
                    'MySQL order insert failed: '
                    . mysqli_stmt_error($stmt)
                );
            }

            mysqli_stmt_close($stmt);
        }
    } catch (Throwable $e) {
        error_log('MySQL order mirror failed: ' . $e->getMessage());
    }

    mysqli_close($conn);
}

// --------------------------------------------------
// Store order details in session
// --------------------------------------------------
$_SESSION['order_success'] = [
    'order_id'       => $order_id ?: $order_code,
    'order_code'     => $order_code,
    'total'          => $total_amount,
    'restaurant'     => $restaurant_name,
    'customer'       => $customer_name,
    'address'        => $delivery_address,
    'payment'        => $payment_method_text,
    'payment_status' => 'pending',
    'firebase_saved' => $firebaseResult['firestore_saved'] ?? null
];

// --------------------------------------------------
// Redirect to order tracking
// --------------------------------------------------
header('Location: order.php?code=' . urlencode($order_code));
exit;
