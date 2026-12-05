<?php
/**
 * php/json_store.php
 * File-based JSON Order Storage for Cravingo Bite Rush
 * Works 100% reliably WITHOUT ANY DATABASE.
 */

declare(strict_types=1);

function jsonOrdersFilePath(): string
{
    return __DIR__ . DIRECTORY_SEPARATOR . 'orders_data.json';
}

/**
 * Read all orders from the JSON file.
 *
 * @return array
 */
function jsonGetOrders(): array
{
    $filePath = jsonOrdersFilePath();

    if (!file_exists($filePath)) {
        // Initialize file if not found
        jsonWriteAllOrders([]);
        return [];
    }

    $fp = @fopen($filePath, 'r');
    if (!$fp) {
        $content = @file_get_contents($filePath);
        $data = json_decode($content ?: '[]', true);
        return is_array($data) ? $data : [];
    }

    flock($fp, LOCK_SH);
    $size = filesize($filePath);
    $content = $size > 0 ? fread($fp, $size) : '[]';
    flock($fp, LOCK_UN);
    fclose($fp);

    $data = json_decode($content ?: '[]', true);
    return is_array($data) ? $data : [];
}

/**
 * Write all orders safely to the JSON file with an exclusive lock.
 *
 * @param array $orders
 * @return bool
 */
function jsonWriteAllOrders(array $orders): bool
{
    $filePath = jsonOrdersFilePath();
    $dir = dirname($filePath);
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }

    $json = json_encode(array_values($orders), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $fp = @fopen($filePath, 'c+');
    if (!$fp) {
        return @file_put_contents($filePath, $json, LOCK_EX) !== false;
    }

    if (flock($fp, LOCK_EX)) {
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, $json);
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);
        return true;
    }

    fclose($fp);
    return @file_put_contents($filePath, $json, LOCK_EX) !== false;
}

/**
 * Save a new order to the JSON store.
 *
 * @param array $data
 * @param array|null $items
 * @return array
 */
function jsonSaveOrder(array $data, ?array $items = null): array
{
    $orderCode = trim((string)($data['order_code'] ?? $data['orderId'] ?? $data['id'] ?? ''));
    if ($orderCode === '') {
        $orderCode = 'CBR' . date('YmdHis') . random_int(100, 999);
    }

    $orderItems = $items ?? $data['items'] ?? $data['cart'] ?? [];
    if (is_string($orderItems)) {
        $decoded = json_decode($orderItems, true);
        $orderItems = is_array($decoded) ? $decoded : [];
    }

    $normalizedItems = [];
    $subtotal = 0.0;
    foreach ($orderItems as $item) {
        if (!is_array($item)) {
            continue;
        }
        $name = (string)($item['name'] ?? $item['item_name'] ?? $item['title'] ?? 'Item');
        $price = (float)($item['price'] ?? $item['item_price'] ?? 0);
        $qty = (int)($item['quantity'] ?? $item['qty'] ?? 1);
        if ($qty < 1) $qty = 1;
        $subtotal += $price * $qty;

        $normalizedItems[] = [
            'name'       => $name,
            'item_name'  => $name,
            'price'      => $price,
            'item_price' => $price,
            'quantity'   => $qty,
            'qty'        => $qty,
        ];
    }

    $customer = trim((string)($data['customer_name'] ?? $data['customer'] ?? $data['customerName'] ?? 'Customer'));
    $phone = trim((string)($data['customer_phone'] ?? $data['phone'] ?? $data['customerPhone'] ?? ''));
    $address = trim((string)($data['delivery_address'] ?? $data['address'] ?? $data['customerAddress'] ?? $data['customer_address'] ?? ''));
    $city = trim((string)($data['delivery_city'] ?? $data['city'] ?? ''));
    $landmark = trim((string)($data['landmark'] ?? ''));

    $fullAddress = $address;
    if ($city !== '' && !str_contains($fullAddress, $city)) {
        $fullAddress .= ', ' . $city;
    }
    if ($landmark !== '' && !str_contains($fullAddress, $landmark)) {
        $fullAddress .= ' (' . $landmark . ')';
    }

    $restaurant = trim((string)($data['restaurant_name'] ?? $data['restaurant'] ?? $data['restaurantName'] ?? ''));
    if ($restaurant === '') {
        $restaurant = 'Pizza Palace';
    }

    $restaurantId = trim((string)($data['restaurant_id'] ?? $data['restaurantId'] ?? 'demo_pizza_palace'));
    if ($restaurantId === '') {
        $restaurantId = 'demo_pizza_palace';
    }

    $deliveryFee = isset($data['delivery_fee']) ? (float)$data['delivery_fee'] : 40.0;
    $packagingFee = isset($data['packaging_fee']) ? (float)$data['packaging_fee'] : (isset($data['packaging']) ? (float)$data['packaging'] : 10.0);
    $discount = isset($data['discount']) ? (float)$data['discount'] : 0.0;
    $tax = isset($data['tax_amount']) ? (float)$data['tax_amount'] : (isset($data['tax']) ? (float)$data['tax'] : round($subtotal * 0.05, 2));

    $total = isset($data['total_amount']) ? (float)$data['total_amount'] : (isset($data['grand_total']) ? (float)$data['grand_total'] : max(0, $subtotal + $deliveryFee + $packagingFee + $tax - $discount));

    $paymentMethod = (string)($data['payment_method'] ?? $data['payment'] ?? 'Cash on Delivery');
    $paymentStatus = (string)($data['payment_status'] ?? 'pending');
    $status = strtolower((string)($data['status'] ?? $data['order_status'] ?? 'pending'));

    $now = date('Y-m-d H:i:s');
    $placedAt = (string)($data['placed_at'] ?? $data['created_at'] ?? $now);
    $otp = (string)($data['delivery_otp'] ?? $data['otp'] ?? str_pad((string)random_int(1000, 9999), 4, '0', STR_PAD_LEFT));

    $newOrder = [
        'id'                         => $orderCode,
        'order_code'                 => $orderCode,
        'order_id'                   => $orderCode,
        'user_id'                    => (string)($data['user_id'] ?? $data['user_uid'] ?? ''),
        'customer'                   => $customer,
        'customer_name'              => $customer,
        'customerName'               => $customer,
        'phone'                      => $phone,
        'customer_phone'             => $phone,
        'customerPhone'              => $phone,
        'address'                    => $fullAddress,
        'delivery_address'           => $fullAddress,
        'customer_address'           => $fullAddress,
        'customerAddress'            => $fullAddress,
        'delivery_city'              => $city,
        'landmark'                   => $landmark,
        'restaurant'                 => $restaurant,
        'restaurant_name'            => $restaurant,
        'restaurantName'             => $restaurant,
        'restaurant_id'              => $restaurantId,
        'restaurantId'               => $restaurantId,
        'items'                      => $normalizedItems,
        'subtotal'                   => $subtotal,
        'delivery_fee'               => $deliveryFee,
        'packaging_fee'              => $packagingFee,
        'tax_amount'                 => $tax,
        'discount'                   => $discount,
        'total_amount'               => $total,
        'grand_total'                => $total,
        'total'                      => $total,
        'payment_method'             => $paymentMethod,
        'payment'                    => $paymentMethod,
        'payment_status'             => $paymentStatus,
        'status'                     => $status,
        'order_status'               => $status,
        'hotelStatus'                => ($status === 'pending' ? 'new' : $status),
        'awaiting_restaurant_accept' => ($status === 'pending'),
        'visible_to_rider'           => in_array($status, ['hotel_accepted', 'confirmed', 'preparing', 'ready', 'rider_accepted', 'picked_up'], true),
        'delivery_otp'               => $otp,
        'otp'                        => $otp,
        'placed_at'                  => $placedAt,
        'created_at'                 => $now,
        'updated_at'                 => $now,
    ];

    $allOrders = jsonGetOrders();

    // Check if this order_code already exists, update it, otherwise prepend
    $found = false;
    foreach ($allOrders as $idx => $existing) {
        $existingCode = $existing['order_code'] ?? $existing['id'] ?? '';
        if ($existingCode === $orderCode) {
            $allOrders[$idx] = array_merge($existing, $newOrder);
            $found = true;
            break;
        }
    }

    if (!$found) {
        array_unshift($allOrders, $newOrder);
    }

    jsonWriteAllOrders($allOrders);

    return [
        'success'    => true,
        'order_code' => $orderCode,
        'order_id'   => $orderCode,
        'order'      => $newOrder,
    ];
}

/**
 * Update the status of an order in the JSON store.
 *
 * @param string $orderCode
 * @param string $status
 * @param array $extra
 * @return array
 */
function jsonUpdateOrderStatus(string $orderCode, string $status, array $extra = []): array
{
    $allOrders = jsonGetOrders();
    $found = false;
    $updatedOrder = null;

    $unifiedStatus = match($status) {
        'hotel_accepted' => 'confirmed',
        'rejected'       => 'cancelled',
        'rider_accepted' => 'rider_accepted',
        'picked_up'      => 'picked_up',
        default          => $status,
    };

    $now = date('Y-m-d H:i:s');
    $nowIso = date('c');

    foreach ($allOrders as $idx => $order) {
        $code = (string)($order['order_code'] ?? $order['id'] ?? $order['order_id'] ?? '');
        if ($code === $orderCode) {
            $order['status']       = $unifiedStatus;
            $order['order_status'] = $unifiedStatus;
            $order['updated_at']   = $now;

            if ($status === 'hotel_accepted' || $unifiedStatus === 'confirmed') {
                $order['hotelStatus'] = 'accepted';
                $order['awaiting_restaurant_accept'] = false;
                $order['visible_to_rider'] = true;
                $order['accepted_at'] = $nowIso;
            } elseif ($status === 'preparing') {
                $order['hotelStatus'] = 'preparing';
                $order['visible_to_rider'] = true;
                $order['preparing_at'] = $nowIso;
            } elseif ($status === 'ready') {
                $order['hotelStatus'] = 'ready';
                $order['visible_to_rider'] = true;
                $order['ready_at'] = $nowIso;
            } elseif ($status === 'rider_accepted') {
                $order['hotelStatus'] = 'rider_accepted';
                $order['visible_to_rider'] = true;
                $order['rider_accepted_at'] = $nowIso;
                if (!empty($extra['rider_id'])) {
                    $order['rider_id'] = $extra['rider_id'];
                }
                if (!empty($extra['rider_name'])) {
                    $order['rider_name'] = $extra['rider_name'];
                }
                if (!empty($extra['rider_phone'])) {
                    $order['rider_phone'] = $extra['rider_phone'];
                }
            } elseif ($status === 'picked_up') {
                $order['hotelStatus'] = 'picked_up';
                $order['visible_to_rider'] = true;
                $order['picked_up_at'] = $nowIso;
                if (!empty($extra['rider_id'])) {
                    $order['rider_id'] = $extra['rider_id'];
                }
            } elseif ($status === 'delivered') {
                $order['hotelStatus'] = 'delivered';
                $order['delivered_at'] = $nowIso;
            } elseif ($status === 'cancelled' || $status === 'rejected') {
                $order['hotelStatus'] = 'cancelled';
                $order['cancelled_at'] = $nowIso;
            }

            foreach ($extra as $k => $v) {
                $order[$k] = $v;
            }

            $allOrders[$idx] = $order;
            $updatedOrder = $order;
            $found = true;
            break;
        }
    }

    if ($found) {
        jsonWriteAllOrders($allOrders);
        return [
            'success'    => true,
            'message'    => "Status updated to {$status}",
            'order_code' => $orderCode,
            'status'     => $status,
            'order'      => $updatedOrder,
        ];
    }

    return [
        'success'    => false,
        'message'    => "Order {$orderCode} not found in JSON store",
        'order_code' => $orderCode,
    ];
}

/**
 * Filter orders for user tracking.
 *
 * @param string|null $userId
 * @param string|null $phone
 * @param string|null $orderCode
 * @return array
 */
function jsonGetUserOrders(?string $userId = null, ?string $phone = null, ?string $orderCode = null): array
{
    $allOrders = jsonGetOrders();
    $userId = trim((string)$userId);
    $phone = preg_replace('/\D/', '', (string)$phone);
    $orderCode = trim((string)$orderCode);

    if ($orderCode === '' && $phone === '' && $userId === '') {
        return $allOrders;
    }

    return array_values(array_filter($allOrders, function($o) use ($userId, $phone, $orderCode) {
        $code = (string)($o['order_code'] ?? $o['id'] ?? '');
        if ($orderCode !== '' && $code === $orderCode) {
            return true;
        }

        $oPhone = preg_replace('/\D/', '', (string)($o['customer_phone'] ?? $o['phone'] ?? ''));
        if ($phone !== '' && $oPhone !== '' && (str_contains($oPhone, $phone) || str_contains($phone, $oPhone))) {
            return true;
        }

        $oUser = (string)($o['user_id'] ?? '');
        if ($userId !== '' && $oUser !== '' && $oUser === $userId) {
            return true;
        }

        return false;
    }));
}
