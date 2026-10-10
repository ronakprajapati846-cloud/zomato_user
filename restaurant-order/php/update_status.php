<?php
// ================================================================
// update_status.php  — Restaurant panel se order status update
//
// Flow:
//   1. MySQL mein status update karo
//   2. Jab status === 'preparing' || 'ready' || 'hotel_accepted':
//      → MySQL se poora order fetch karo
//      → Agar Firebase mein already hai toh status update karo
//      → Agar Firebase mein nahi hai toh create & push karo (foodDelivery/orders)
//      → Flutter rider app (RiderGo) ko real-time notification milta hai
//   3. Jab status === 'rejected' || 'cancelled':
//      → Firebase mein status 'cancelled' update karo
// ================================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require_once __DIR__ . '/../../php/db.php';

// ── Input ─────────────────────────────────────────────────────
$data       = json_decode(file_get_contents('php://input'), true);
$order_code = trim($data['order_code'] ?? '');
$status     = trim($data['status']     ?? '');

$allowed = ['hotel_accepted', 'preparing', 'ready', 'rejected', 'cancelled'];

if (!$order_code || !in_array($status, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

// ── Step 1: MySQL status update (unconditional) ───────────────
$extra = '';
if ($status === 'hotel_accepted') $extra = ", accepted_at  = NOW()";
if ($status === 'preparing')      $extra = ", preparing_at = NOW()";
if ($status === 'ready')          $extra = ", ready_at = NOW(), hotel_ready = 1";

$sql  = "UPDATE orders SET status = ? $extra WHERE order_code = ?";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    exit;
}

mysqli_stmt_bind_param($stmt, 'ss', $status, $order_code);

if (!mysqli_stmt_execute($stmt)) {
    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    echo json_encode(['success' => false, 'message' => $err]);
    exit;
}
mysqli_stmt_close($stmt);

// ── Step 2: Firebase sync ─────────────────────────────────────
$firebaseResult = null;
$fbPath = __DIR__ . '/../../php_firebase/firebase_order.php';

if (file_exists($fbPath)) {
    require_once $fbPath;

    // Check if optional columns exist in orders table
    $hasPaymentMethod = false;
    $hasFirebaseId    = false;
    $colRes = mysqli_query($conn, "SHOW COLUMNS FROM orders");
    if ($colRes) {
        while ($col = mysqli_fetch_assoc($colRes)) {
            if ($col['Field'] === 'payment_method')   $hasPaymentMethod = true;
            if ($col['Field'] === 'firebase_order_id') $hasFirebaseId    = true;
        }
    }

    $pmSelect = $hasPaymentMethod ? "COALESCE(o.payment_method, 'Cash on Delivery') AS payment_method," : "'Cash on Delivery' AS payment_method,";
    $fbSelect = $hasFirebaseId ? "o.firebase_order_id," : "NULL AS firebase_order_id,";

    $sql2 = "SELECT o.id, o.order_code, o.customer_name, o.customer_phone,
                    o.delivery_address, o.delivery_city, o.landmark,
                    o.subtotal, o.delivery_fee, o.tax_amount, o.total_amount,
                    $pmSelect
                    $fbSelect
                    COALESCE(r.name,    'Cravingo Restaurant') AS restaurant_name,
                    COALESCE(r.address, 'Restaurant Address')  AS restaurant_address,
                    COALESCE(r.phone,   '9999999999')          AS restaurant_phone,
                    COALESCE(r.id,      0)                     AS r_id
             FROM orders o
             LEFT JOIN restaurants r ON r.id = o.restaurant_id
             WHERE o.order_code = ?
             LIMIT 1";

    $stmt2 = mysqli_prepare($conn, $sql2);
    if ($stmt2) {
        mysqli_stmt_bind_param($stmt2, 's', $order_code);
        mysqli_stmt_execute($stmt2);
        $result2 = mysqli_stmt_get_result($stmt2);
        $order   = mysqli_fetch_assoc($result2);
        mysqli_stmt_close($stmt2);

        if ($order) {
            $existingFbId = trim($order['firebase_order_id'] ?? '');

            $targetFbId = !empty($existingFbId) ? $existingFbId : $order['order_code'];

            // Order cancel / reject
            if ($status === 'rejected' || $status === 'cancelled') {
                if (!empty($targetFbId)) {
                    try {
                        $firebaseResult = updateOrderStatusInFirebase($targetFbId, 'cancelled');
                    } catch (Throwable $e) {
                        $firebaseResult = ['success' => false, 'error' => $e->getMessage()];
                    }
                }
            }
            // Order accept / preparing / ready
            else if (in_array($status, ['hotel_accepted', 'preparing', 'ready'])) {
                // If already pushed to Firebase, just update status
                if (!empty($existingFbId)) {
                    try {
                        $firebaseResult = updateOrderStatusInFirebase($existingFbId, $status);
                    } catch (Throwable $e) {
                        $firebaseResult = ['success' => false, 'error' => $e->getMessage()];
                    }
                } else {
                    // Fetch order items
                    $items_res = mysqli_query($conn,
                        "SELECT item_name AS name, item_price AS price, quantity
                         FROM order_items WHERE order_id = " . intval($order['id'])
                    );
                    $items = [];
                    if ($items_res) {
                        while ($item = mysqli_fetch_assoc($items_res)) {
                            $items[] = [
                                'name'     => $item['name'],
                                'price'    => (float)$item['price'],
                                'quantity' => (int)$item['quantity'],
                            ];
                        }
                    }

                    // Build full address
                    $fullAddress = $order['delivery_address'];
                    if (!empty($order['delivery_city'])) {
                        $fullAddress .= ', ' . $order['delivery_city'];
                    }
                    if (!empty($order['landmark'])) {
                        $fullAddress .= ' (' . $order['landmark'] . ')';
                    }

                    $rawPay    = strtolower(trim($order['payment_method'] ?? 'cod'));
                    $payMethod = ($rawPay === 'cod' || $rawPay === 'cash on delivery')
                               ? 'Cash on Delivery'
                               : 'Paid Online';
                    $payStatus = ($payMethod === 'Paid Online') ? 'paid' : 'pending';

                    $otp = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);

                    $orderData = [
                        'customerId'        => $order['order_code'],
                        'customerName'      => $order['customer_name'],
                        'customerPhone'     => $order['customer_phone'],
                        'customerAddress'   => $fullAddress,
                        'customerLat'       => 0.0,
                        'customerLng'       => 0.0,
                        'restaurantId'      => (string)$order['r_id'],
                        'restaurantName'    => $order['restaurant_name'],
                        'restaurantAddress' => $order['restaurant_address'],
                        'restaurantLat'     => 0.0,
                        'restaurantLng'     => 0.0,
                        'restaurantPhone'   => $order['restaurant_phone'],
                        'items'             => $items,
                        'totalAmount'       => (float)$order['total_amount'],
                        'deliveryFee'       => (float)($order['delivery_fee'] ?? 40),
                        'paymentMethod'     => $payMethod,
                        'paymentStatus'     => $payStatus,
                        'orderStatus'       => $status, // 'preparing' or 'ready'
                        'riderId'           => null,
                        'otp'               => $otp,
                        'rejectionReason'   => null,
                        'deliveredAt'       => null,
                        'acceptedAt'        => null,
                        'pickedUpAt'        => null,
                        'websiteOrderCode'  => $order['order_code'],
                    ];

                    try {
                        $firebaseResult = saveOrderToFirebase($orderData);
                        if ($firebaseResult['success'] && !empty($firebaseResult['orderId'])) {
                            $fbId  = mysqli_real_escape_string($conn, $firebaseResult['orderId']);
                            $oCode = mysqli_real_escape_string($conn, $order_code);

                            @mysqli_query($conn,
                                "UPDATE orders
                                 SET firebase_order_id = '$fbId',
                                     delivery_otp = '$otp'
                                 WHERE order_code = '$oCode'"
                            );
                        }
                    } catch (Throwable $e) {
                        $firebaseResult = ['success' => false, 'error' => $e->getMessage()];
                    }
                }
            }
        }
    } else {
        $firebaseResult = ['success' => false, 'error' => 'Query prepare error: ' . mysqli_error($conn)];
    }
} else {
    $firebaseResult = ['success' => false, 'error' => 'firebase_order.php not found'];
}

mysqli_close($conn);

// ── Response ──────────────────────────────────────────────────
$response = [
    'success' => true,
    'message' => "Status updated: $status",
];

if ($firebaseResult !== null) {
    $response['firebase'] = $firebaseResult;
}

echo json_encode($response);
?>
