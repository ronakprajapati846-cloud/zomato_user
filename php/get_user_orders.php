<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once __DIR__.'/db.php';

// Phone number, user_id, or order code se orders fetch karo
$phone      = trim($_GET['phone']   ?? '');
$user_id    = intval($_GET['user_id'] ?? 0);
$order_code = trim($_GET['code']    ?? '');

if (!$phone && !$user_id && !$order_code) {
    echo json_encode(['success' => false, 'message' => 'phone, user_id, or code required']);
    exit;
}

if ($order_code) {
    $safe_code = mysqli_real_escape_string($conn, $order_code);
    $where = "o.order_code = '$safe_code'";
} elseif ($phone) {
    // Normalize: strip spaces, dashes, and leading +91 / 0 to get 10-digit number
    $digits_only = preg_replace('/[^0-9]/', '', $phone);
    // Remove leading country code (91) if 12 digits, or leading 0 if 11 digits
    if (strlen($digits_only) === 12 && substr($digits_only, 0, 2) === '91') {
        $digits_only = substr($digits_only, 2);
    } elseif (strlen($digits_only) === 11 && substr($digits_only, 0, 1) === '0') {
        $digits_only = substr($digits_only, 1);
    }
    $safe_digits = mysqli_real_escape_string($conn, $digits_only);
    // Match any stored format: exact, with +91, with spaces, etc.
    $where = "(
        REPLACE(REPLACE(REPLACE(o.customer_phone, ' ', ''), '+91', ''), '-', '') = '$safe_digits'
        OR o.customer_phone = '" . mysqli_real_escape_string($conn, $phone) . "'
    )";
} else {
    $where = "o.user_id = $user_id";
}

$sql = "SELECT o.id, o.order_code, o.customer_name, o.customer_phone,
               o.delivery_address, o.total_amount, o.status, o.placed_at,
               r.name AS restaurant_name,
               CONCAT(rd.first_name, ' ', rd.last_name) AS rider_name,
               rd.phone AS rider_phone
        FROM orders o
        LEFT JOIN restaurants r  ON r.id  = o.restaurant_id
        LEFT JOIN riders      rd ON rd.id = o.rider_id
        WHERE $where
        ORDER BY o.placed_at DESC
        LIMIT 50";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    exit;
}

$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items_res = mysqli_query($conn,
        "SELECT item_name, quantity FROM order_items WHERE order_id = " . intval($row['id'])
    );
    $items = [];
    while ($item = mysqli_fetch_assoc($items_res)) {
        $items[] = $item;
    }
    $row['items'] = $items;
    $orders[] = $row;
}

echo json_encode(['success' => true, 'orders' => $orders]);
mysqli_close($conn);
?>
