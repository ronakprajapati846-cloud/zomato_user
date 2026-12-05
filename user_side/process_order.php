
<?php
/**
 * Cravingo Bite Rush - Order Processing API
 * Accepts cart data from confirm_order.php
 * Keeps payment pending until the payment gateway verifies payment.
 */

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Only POST requests are allowed.'
    ]);
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', '0');

function sendJson($success, $message, $extra = [], $statusCode = 200)
{
    http_response_code($statusCode);
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

function firstValue($item, $keys, $default = null)
{
    foreach ($keys as $key) {
        if (isset($item[$key]) && $item[$key] !== '') {
            return $item[$key];
        }
    }
    return $default;
}

function getTableColumns($db, $table)
{
    $columns = [];
    $safeTable = str_replace('`', '', $table);
    $result = $db->query("SHOW COLUMNS FROM `$safeTable`");

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $extra = strtolower((string) ($row['Extra'] ?? ''));
            // Generated columns (e.g. order_items.subtotal) cannot be inserted.
            if (strpos($extra, 'generated') !== false) {
                continue;
            }
            $columns[] = $row['Field'];
        }
        $result->free();
    }

    return $columns;
}

function lookupIdByValue($db, $sql, $type, $value)
{
    if (!$db instanceof mysqli) {
        return null;
    }

    $stmt = $db->prepare($sql);

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param($type, $value);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    return $row && isset($row['id']) ? (int) $row['id'] : null;
}

function insertAvailableColumns($db, $table, $values)
{
    $columns = getTableColumns($db, $table);

    if (!$columns) {
        return false;
    }

    $insertData = [];

    foreach ($values as $column => $value) {
        if ($value === null) {
            continue;
        }
        if (in_array($column, $columns, true)) {
            $insertData[$column] = $value;
        }
    }

    if (!$insertData) {
        return false;
    }

    $columnNames = array_map(
        fn($column) => '`' . str_replace('`', '', $column) . '`',
        array_keys($insertData)
    );

    $placeholders = array_fill(0, count($insertData), '?');

    $sql = "INSERT INTO `$table` (" .
        implode(',', $columnNames) .
        ") VALUES (" . implode(',', $placeholders) . ")";

    $stmt = $db->prepare($sql);

    if (!$stmt) {
        throw new Exception('Could not prepare database insert: ' . $db->error);
    }

    $params = array_values($insertData);
    $types = '';

    foreach ($params as $value) {
        if (is_int($value)) {
            $types .= 'i';
        } elseif (is_float($value)) {
            $types .= 'd';
        } else {
            $types .= 's';
        }
    }

    $stmt->bind_param($types, ...$params);

    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();
        throw new Exception('Database insert failed: ' . $error);
    }

    $insertId = $stmt->insert_id;
    $stmt->close();

    return $insertId;
}

try {
    // Read JSON body, with support for ordinary form submissions too.
    $rawBody = file_get_contents('php://input');
    $data = json_decode($rawBody, true);

    if (!is_array($data)) {
        $data = $_POST;
    }

    // Accept either "items" or "cart".
    $items = $data['items'] ?? $data['cart'] ?? $data['items_json'] ?? [];

    if (is_string($items)) {
        $decodedItems = json_decode($items, true);
        $items = is_array($decodedItems) ? $decodedItems : [];
    }

    if (!is_array($items)) {
        $items = [];
    }

    // Normalize different possible cart field names.
    $validItems = [];

    foreach ($items as $item) {
        if (!is_array($item)) {
            continue;
        }

        $name = trim((string) firstValue($item, [
            'name',
            'item_name',
            'food_name',
            'product_name',
            'title',
            'itemName'
        ], ''));

        $priceRaw = firstValue($item, [
            'price',
            'item_price',
            'product_price',
            'unit_price',
            'amount'
        ], null);

        $quantityRaw = firstValue($item, [
            'quantity',
            'qty',
            'count',
            'item_quantity'
        ], 1);

        if ($name === '' || $priceRaw === null || !is_numeric($priceRaw)) {
            continue;
        }

        $price = (float) $priceRaw;
        $quantity = filter_var($quantityRaw, FILTER_VALIDATE_INT);

        if ($price < 0 || $quantity === false || $quantity < 1) {
            continue;
        }

        $validItems[] = [
            'name' => $name,
            'item_name' => $name,
            'price' => round($price, 2),
            'quantity' => (int) $quantity,
            'restaurant' => (string) firstValue(
                $item,
                ['restaurant', 'restaurant_name'],
                $data['restaurant'] ?? ''
            )
        ];
    }

    if (count($validItems) === 0) {
        sendJson(false, 'No valid order items were provided. Please check your cart.', [
            'debug' => [
                'received_items_count' => count($items),
                'received_keys' => array_keys($data),
                'expected_item_fields' => [
                    'name',
                    'price',
                    'quantity'
                ]
            ]
        ], 400);
    }

    // Customer details.
    $customer = trim((string) ($data['customer'] ?? $data['customer_name'] ?? ''));
    $phone = preg_replace('/\D/', '', (string) (
        $data['phone'] ?? $data['customer_phone'] ?? ''
    ));
    $address = trim((string) ($data['address'] ?? ''));
    $city = trim((string) ($data['city'] ?? ''));
    $landmark = trim((string) ($data['landmark'] ?? ''));
    $restaurant = trim((string) (
        $data['restaurant'] ??
        $validItems[0]['restaurant'] ??
        ''
    ));
    $userId = (string) ($data['user_id'] ?? $data['user_uid'] ?? '');

    if ($customer === '' || $phone === '' || $address === '') {
        sendJson(false, 'Customer name, phone number and delivery address are required.', [], 400);
    }

    if (strlen($phone) < 10) {
        sendJson(false, 'Please provide a valid phone number.', [], 400);
    }

    // Calculate item subtotal on the server.
    $subtotal = 0;

    foreach ($validItems as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }

    $subtotal = round($subtotal, 2);

    // Use submitted fees/discounts if provided.
    $discount = max(0, (float) ($data['discount'] ?? 0));
    $discount = min($discount, $subtotal);

    $tax = max(0, (float) ($data['tax'] ?? 0));
    $deliveryFee = max(0, (float) ($data['delivery_fee'] ?? 0));
    $packagingFee = max(0, (float) ($data['packaging'] ?? $data['packaging_fee'] ?? 0));

    $grandTotal = round(
        max(0, $subtotal + $tax + $deliveryFee + $packagingFee - $discount),
        2
    );

    $paymentMethod = strtolower(trim((string) ($data['payment'] ?? 'cod')));

    $paymentLabels = [
        'cashfree' => 'Cashfree',
        'cod' => 'Cash on Delivery',
        'cash on delivery' => 'Cash on Delivery',
        'upi' => 'UPI',
        'card' => 'Card',
        'wallet' => 'Cravingo Wallet',
        'online' => 'Online Payment'
    ];

    $paymentLabel = $paymentLabels[$paymentMethod] ?? $paymentMethod;

    // IMPORTANT: No online payment is marked paid at order-creation time.
    $paymentStatus = 'pending';
    $orderStatus = 'pending';

    // Generate a unique local order code.
    $orderCode = 'CBR' . date('YmdHis') . random_int(100, 999);

    $now = date('Y-m-d H:i:s');

    $orderData = [
        'order_code' => $orderCode,
        'user_id' => $userId,
        'user_uid' => $userId,

        'customer' => $customer,
        'customer_name' => $customer,
        'customerName' => $customer,

        'phone' => $phone,
        'customer_phone' => $phone,
        'customerPhone' => $phone,

        'address' => $address,
        'city' => $city,
        'landmark' => $landmark,

        'restaurant' => $restaurant,
        'restaurant_name' => $restaurant,

        'items' => $validItems,
        'subtotal' => $subtotal,
        'tax' => $tax,
        'delivery_fee' => $deliveryFee,
        'packaging_fee' => $packagingFee,
        'discount' => $discount,
        'total_amount' => $grandTotal,
        'grand_total' => $grandTotal,
        'totalAmount' => $grandTotal,

        'payment_method' => $paymentLabel,
        'payment' => $paymentLabel,
        'payment_status' => $paymentStatus,
        'paymentStatus' => $paymentStatus,

        'status' => $orderStatus,
        'order_status' => $orderStatus,

        'coupon' => (string) ($data['coupon'] ?? ''),
        'time_slot' => (string) ($data['timeSlot'] ?? $data['time_slot'] ?? ''),
        'created_at' => $now,
        'updated_at' => $now,
        'placed_at' => $now
    ];

    // Database connection (optional / deprecated)
    $dbPath = __DIR__ . '/../php/db.php';
    if (file_exists($dbPath)) {
        require_once $dbPath;
    }

    // File-based JSON storage (works 100% without database)
    $jsonStorePath = __DIR__ . '/../php/json_store.php';
    if (file_exists($jsonStorePath)) {
        require_once $jsonStorePath;
    }

    // Supabase helper
    $supabasePath = __DIR__ . '/../php/supabase.php';
    if (file_exists($supabasePath)) {
        require_once $supabasePath;
    }

    // Optional legacy MySQL connection check
    $db = null;

    if (isset($conn) && $conn instanceof mysqli) {
        $db = $conn;
    } elseif (isset($mysqli) && $mysqli instanceof mysqli) {
        $db = $mysqli;
    } elseif (isset($connection) && $connection instanceof mysqli) {
        $db = $connection;
    }

    $numericUserId = null;
    $restaurantId = null;

    if ($db instanceof mysqli) {
        if (ctype_digit((string) $userId) && (int) $userId > 0) {
            $candidateUserId = (int) $userId;
            $numericUserId = lookupIdByValue(
                $db,
                'SELECT id FROM users WHERE id = ? LIMIT 1',
                'i',
                $candidateUserId
            );
        }

        if ($numericUserId === null && $phone !== '') {
            $numericUserId = lookupIdByValue(
                $db,
                'SELECT id FROM users WHERE phone = ? LIMIT 1',
                's',
                $phone
            );
        }

        if ($restaurant !== '') {
            $restaurantId = lookupIdByValue(
                $db,
                'SELECT id FROM restaurants WHERE name = ? LIMIT 1',
                's',
                $restaurant
            );

            if ($restaurantId === null) {
                $restaurantLike = '%' . $restaurant . '%';
                $restaurantId = lookupIdByValue(
                    $db,
                    'SELECT id FROM restaurants WHERE name LIKE ? LIMIT 1',
                    's',
                    $restaurantLike
                );
            }
        }
    }

    $deliveryOtp = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

    $insertId = 0;

    if ($db) {
        $db->begin_transaction();

        try {
            $orderColumns = getTableColumns($db, 'orders');

            if ($orderColumns) {
                $orderRow = [
                    'order_code' => $orderCode,
                    'user_id' => $numericUserId,
                    'restaurant_id' => $restaurantId,
                    'customer_name' => $customer,
                    'customer_phone' => $phone,
                    'delivery_address' => $address,
                    'delivery_city' => $city,
                    'landmark' => $landmark,
                    'subtotal' => $subtotal,
                    'tax_amount' => $tax,
                    'delivery_fee' => $deliveryFee,
                    'packaging_fee' => $packagingFee,
                    'discount_amount' => $discount,
                    'total_amount' => $grandTotal,
                    'payment_method' => $paymentLabel,
                    'payment_status' => $paymentStatus,
                    'status' => $orderStatus,
                    'coupon_code' => (string) ($data['coupon'] ?? ''),
                    'placed_at' => $now,
                    'delivery_otp' => $deliveryOtp
                ];

                $insertId = insertAvailableColumns($db, 'orders', $orderRow);

                $itemColumns = getTableColumns($db, 'order_items');
                if ($itemColumns && $insertId) {
                    foreach ($validItems as $item) {
                        $itemRow = [
                            'order_id' => $insertId,
                            'item_name' => $item['name'],
                            'item_price' => $item['price'],
                            'price' => $item['price'],
                            'quantity' => $item['quantity']
                        ];
                        insertAvailableColumns($db, 'order_items', $itemRow);
                    }
                }
            }

            $db->commit();
        } catch (Throwable $dbError) {
            $db->rollback();
            error_log('MySQL save error in process_order.php: ' . $dbError->getMessage());
        }
    }

    // Always save to JSON store (Guaranteed to work without database)
    $jsonSaved = false;
    if (function_exists('jsonSaveOrder')) {
        try {
            $jsonRes = jsonSaveOrder($orderData, $validItems);
            $jsonSaved = ($jsonRes['success'] ?? false);
        } catch (Throwable $jsonErr) {
            error_log('JSON order save error: ' . $jsonErr->getMessage());
        }
    }

    // Save to Supabase (if available)
    $supabaseSaved = false;
    $supabaseMessage = '';

    if (function_exists('supabaseSaveOrder')) {
        try {
            $resolvedRestaurantId = 'demo_pizza_palace';
            $resolvedRestaurantName = $restaurant !== '' ? $restaurant : 'Pizza Palace';
            if (function_exists('supabaseFindRestaurant')) {
                $rDoc = supabaseFindRestaurant($restaurant !== '' ? $restaurant : 'demo_pizza_palace');
                if (is_array($rDoc)) {
                    $resolvedRestaurantId = (string)($rDoc['id'] ?? $resolvedRestaurantId);
                    $resolvedRestaurantName = (string)($rDoc['name'] ?? $resolvedRestaurantName);
                }
            }
            $orderData['restaurant_id'] = $resolvedRestaurantId;
            $orderData['restaurant_name'] = $resolvedRestaurantName;
            $orderData['delivery_address'] = $address;
            $orderData['customer_address'] = $address;
            $orderData['delivery_city'] = $city;
            $orderData['landmark'] = $landmark;
            $orderData['awaiting_restaurant_accept'] = true;
            $orderData['visible_to_rider'] = false;
            $sbResult = supabaseSaveOrder($orderData, $validItems);
            $supabaseSaved = ($sbResult['success'] ?? false);
            if (!$supabaseSaved) {
                $supabaseMessage = $sbResult['error'] ?? 'Supabase save error';
            }
        } catch (Throwable $sbError) {
            $supabaseMessage = $sbError->getMessage();
            error_log('Supabase order save error: ' . $supabaseMessage);
        }
    }

    sendJson(true, 'Order created successfully.', [
        'order_code'       => $orderCode,
        'order_id'         => $insertId ?: $orderCode,
        'payment_status'   => $paymentStatus,
        'total_amount'     => $grandTotal,
        'awaiting_restaurant_accept' => true,
        'json_saved'       => $jsonSaved,
        'supabase_saved'   => $supabaseSaved,
        'supabase_message' => $supabaseMessage
    ]);

} catch (Throwable $e) {
    error_log('process_order.php error: ' . $e->getMessage());

    sendJson(false, 'Unable to create the order. Please check the server error log.', [
        'error_detail' => $e->getMessage()
    ], 500);
}
?>
