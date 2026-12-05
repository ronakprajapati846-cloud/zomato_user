<?php
/**
 * supabase.php
 * Complete Supabase REST API & PostgreSQL Helper Library for Cravingo Bite Rush
 * PHP 8+ | Native cURL | PostgREST Protocol
 */

declare(strict_types=1);

require_once __DIR__ . '/supabase_config.php';

/* ============================================================
   1. CORE HTTP & POSTGREST REQUEST HELPER
   ============================================================ */

/**
 * Execute an HTTP request against the Supabase PostgREST endpoint.
 *
 * @param string      $table       Table name (e.g. 'orders', 'users')
 * @param string      $method      HTTP Method: 'GET', 'POST', 'PATCH', 'PUT', 'DELETE'
 * @param array|null  $body        Data payload for POST/PATCH
 * @param array       $queryParams Query string parameters (filters, order, limit)
 * @param array       $headers     Extra headers
 * @return array ['success' => bool, 'code' => int, 'data' => mixed, 'error' => string|null]
 */
function supabaseRequest(
    string $table,
    string $method = 'GET',
    ?array $body = null,
    array $queryParams = [],
    array $headers = []
): array {
    $url = SUPABASE_REST_URL . '/' . trim($table, '/');

    if (!empty($queryParams)) {
        // Construct query string supporting PostgREST operators
        $parts = [];
        foreach ($queryParams as $k => $v) {
            if (is_array($v)) {
                foreach ($v as $subVal) {
                    $parts[] = urlencode((string)$k) . '=' . urlencode((string)$subVal);
                }
            } else {
                $parts[] = urlencode((string)$k) . '=' . urlencode((string)$v);
            }
        }
        $url .= '?' . implode('&', $parts);
    }

    $ch = curl_init($url);

    $defaultHeaders = [
        'apikey: ' . SUPABASE_API_KEY,
        'Authorization: Bearer ' . SUPABASE_API_KEY,
        'Accept: application/json',
        'Content-Type: application/json',
    ];

    // Prefer return=representation allows Supabase to return the newly created/updated rows
    if (in_array(strtoupper($method), ['POST', 'PATCH', 'PUT'], true)) {
        $defaultHeaders[] = 'Prefer: return=representation';
    }

    $allHeaders = array_merge($defaultHeaders, $headers);

    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => strtoupper($method),
        CURLOPT_HTTPHEADER     => $allHeaders,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        // Harden against networks that accept TLS but never send a response:
        // abort if transfer is slower than 1 byte/sec for 8 seconds.
        CURLOPT_NOSIGNAL       => 1,
        CURLOPT_LOW_SPEED_LIMIT => 1,
        CURLOPT_LOW_SPEED_TIME  => 8,
    ];

    if ($body !== null) {
        $options[CURLOPT_POSTFIELDS] = json_encode(
            $body,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
    }

    curl_setopt_array($ch, $options);

    $raw = curl_exec($ch);
    $curlErr = curl_error($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $decoded = null;
    if ($raw !== false && $raw !== '') {
        $decoded = json_decode((string)$raw, true);
    }

    $success = (!$curlErr && $httpCode >= 200 && $httpCode < 300);

    return [
        'success'   => $success,
        'code'      => $httpCode,
        'http_code' => $httpCode,
        'data'      => $decoded,
        'error'     => $success ? null : ($decoded['message'] ?? $decoded['error'] ?? $curlErr ?: "HTTP {$httpCode}"),
        'raw'       => $raw,
    ];
}

/* ============================================================
   2. BASIC POSTGREST CRUD PRIMITIVES
   ============================================================ */

/**
 * SELECT records from a Supabase table.
 *
 * @param string      $table   Table name
 * @param array       $filters Associative array, e.g. ['email' => 'eq.john@example.com', 'is_active' => 'eq.true']
 * @param string      $select  Columns to select, default '*'
 * @param string|null $order   Order clause, e.g. 'created_at.desc'
 * @param int|null    $limit   Max records
 * @return array
 */
function supabaseSelect(
    string $table,
    array $filters = [],
    string $select = '*',
    ?string $order = null,
    ?int $limit = null
): array {
    $params = ['select' => $select];

    foreach ($filters as $col => $cond) {
        $params[$col] = $cond;
    }

    if ($order !== null) {
        $params['order'] = $order;
    }

    if ($limit !== null) {
        $params['limit'] = (string)$limit;
    }

    return supabaseRequest($table, 'GET', null, $params);
}

/**
 * INSERT one or more records into a Supabase table.
 *
 * @param string $table Table name
 * @param array  $data  Single record or list of records
 * @return array
 */
function supabaseInsert(string $table, array $data): array {
    // If associative array, wrap in list for consistency or send directly
    $payload = $data;
    return supabaseRequest($table, 'POST', $payload);
}

/**
 * UPSERT record into Supabase (insert or update on conflict).
 *
 * @param string $table      Table name
 * @param array  $data       Record data
 * @param string $onConflict Column name(s) for conflict resolution (e.g. 'id' or 'order_code')
 * @return array
 */
function supabaseUpsert(string $table, array $data, string $onConflict = 'id'): array {
    $headers = [
        'Prefer: resolution=merge-duplicates,return=representation',
    ];
    $params = ['on_conflict' => $onConflict];
    return supabaseRequest($table, 'POST', $data, $params, $headers);
}

/**
 * UPDATE records matching condition in a Supabase table.
 *
 * @param string $table   Table name
 * @param array  $match   Key-values to match, e.g. ['order_code' => 'eq.ZOM123']
 * @param array  $data    Fields to update
 * @return array
 */
function supabaseUpdate(string $table, array $match, array $data): array {
    $params = [];
    foreach ($match as $col => $val) {
        // If not already prefixed with operator, assume eq.
        $params[$col] = str_contains((string)$val, '.') ? $val : ('eq.' . $val);
    }
    return supabaseRequest($table, 'PATCH', $data, $params);
}

/**
 * DELETE records matching condition in a Supabase table.
 *
 * @param string $table Table name
 * @param array  $match Conditions
 * @return array
 */
function supabaseDelete(string $table, array $match): array {
    $params = [];
    foreach ($match as $col => $val) {
        $params[$col] = str_contains((string)$val, '.') ? $val : ('eq.' . $val);
    }
    return supabaseRequest($table, 'DELETE', null, $params);
}

/* ============================================================
   3. USER MANAGEMENT FUNCTIONS
   ============================================================ */

/**
 * Save / Register user in Supabase.
 */
function supabaseSaveUser(array $userData): array {
    $id = $userData['id'] ?? $userData['user_id'] ?? ('user_' . time() . '_' . rand(100, 999));
    $name = $userData['name'] ?? trim(($userData['first_name'] ?? '') . ' ' . ($userData['last_name'] ?? ''));

    $payload = [
        'id'            => $id,
        'name'          => $name,
        'first_name'    => $userData['first_name'] ?? '',
        'last_name'     => $userData['last_name'] ?? '',
        'email'         => strtolower(trim((string)($userData['email'] ?? ''))),
        'phone'         => preg_replace('/[^0-9]/', '', (string)($userData['phone'] ?? '')),
        'password_hash' => $userData['password_hash'] ?? $userData['passwordHash'] ?? '',
        'address'       => $userData['address'] ?? '',
        'city'          => $userData['city'] ?? '',
        'pincode'       => $userData['pincode'] ?? '',
        'is_active'     => $userData['is_active'] ?? true,
        'created_at'    => $userData['created_at'] ?? date('c'),
        'updated_at'    => date('c'),
    ];

    return supabaseUpsert('users', $payload, 'id');
}

/**
 * Find user by email.
 */
function supabaseGetUserByEmail(string $email): ?array {
    $clean = strtolower(trim($email));
    $res = supabaseSelect('users', ['email' => 'eq.' . $clean], '*', null, 1);
    if ($res['success'] && !empty($res['data'])) {
        return $res['data'][0];
    }
    return null;
}

/**
 * Find user by phone number.
 */
function supabaseGetUserByPhone(string $phone): ?array {
    $digits = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($digits) === 12 && str_starts_with($digits, '91')) $digits = substr($digits, 2);
    if (strlen($digits) === 11 && str_starts_with($digits, '0'))  $digits = substr($digits, 1);

    $res = supabaseSelect('users', ['phone' => 'eq.' . $digits], '*', null, 1);
    if ($res['success'] && !empty($res['data'])) {
        return $res['data'][0];
    }
    return null;
}

/**
 * Check if user email already exists.
 */
function supabaseUserEmailExists(string $email): bool {
    return supabaseGetUserByEmail($email) !== null;
}

/**
 * Check if user phone already exists.
 */
function supabaseUserPhoneExists(string $phone): bool {
    return supabaseGetUserByPhone($phone) !== null;
}

/* ============================================================
   4. ORDER MANAGEMENT FUNCTIONS
   ============================================================ */

/**
 * Save new order into Supabase.
 */
function supabaseSaveOrder(array $orderData, array $items = []): array {
    $code = trim((string)($orderData['order_code'] ?? $orderData['orderId'] ?? ''));
    if (!$code) {
        $code = 'ZOM' . strtoupper(substr(md5(uniqid()), 0, 7));
    }

    $rawItems = !empty($items) ? $items : ($orderData['items'] ?? []);
    $itemsList = [];
    foreach ($rawItems as $it) {
        $itemsList[] = [
            'name'       => (string)($it['name'] ?? $it['item_name'] ?? 'Item'),
            'item_name'  => (string)($it['name'] ?? $it['item_name'] ?? 'Item'),
            'price'      => (float)($it['price'] ?? $it['item_price'] ?? 0),
            'item_price' => (float)($it['price'] ?? $it['item_price'] ?? 0),
            'quantity'   => (int)($it['quantity'] ?? 1),
        ];
    }

    $now = date('c');
    $status = strtolower((string)($orderData['status'] ?? $orderData['orderStatus'] ?? 'pending'));

    // id must be a valid UUID — generate one if order_code is not UUID format
    $rawId = trim((string)($orderData['order_code'] ?? $orderData['orderId'] ?? $orderData['id'] ?? ''));

    // Check if it's already a valid UUID (8-4-4-4-12 hex format)
    $isUuid = (bool) preg_match(
        '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
        $rawId
    );

    if (!$isUuid) {
        // Generate a UUID v4 from the order code so it's deterministic (same code = same UUID)
        $hash = md5($rawId ?: uniqid('order_', true));
        $id = sprintf(
            '%08s-%04s-4%03s-%04s-%12s',
            substr($hash, 0, 8),
            substr($hash, 8, 4),
            substr($hash, 13, 3),
            dechex(0x8000 | (hexdec(substr($hash, 16, 4)) & 0x3fff)),
            substr($hash, 20, 12)
        );
    } else {
        $id = $rawId;
    }

    $payload = [
        'id'                         => $id,
        'order_code'                 => $rawId ?: $id,
        'user_id'                    => (string)($orderData['user_id'] ?? $orderData['customerId'] ?? ''),
        'customer_name'              => (string)($orderData['customer_name'] ?? $orderData['customerName'] ?? 'Customer'),
        'customer_phone'             => (string)($orderData['customer_phone'] ?? $orderData['customerPhone'] ?? ''),
        'customer_address'           => (string)($orderData['customer_address'] ?? $orderData['customerAddress'] ?? $orderData['delivery_address'] ?? ''),
        'delivery_address'           => (string)($orderData['delivery_address'] ?? $orderData['customerAddress'] ?? ''),
        'delivery_city'              => (string)($orderData['delivery_city'] ?? ''),
        'landmark'                   => (string)($orderData['landmark'] ?? ''),
        'restaurant_id'              => null,
        'restaurant_name'            => (string)($orderData['restaurant_name'] ?? $orderData['restaurantName'] ?? 'Restaurant'),
        'restaurant_address'         => (string)($orderData['restaurant_address'] ?? $orderData['restaurantAddress'] ?? ''),
        'restaurant_phone'           => (string)($orderData['restaurant_phone'] ?? $orderData['restaurantPhone'] ?? ''),
        'subtotal'                   => (float)($orderData['subtotal'] ?? 0),
        'delivery_fee'               => (float)($orderData['delivery_fee'] ?? $orderData['deliveryFee'] ?? 40.0),
        'tax_amount'                 => (float)($orderData['tax_amount'] ?? $orderData['taxAmount'] ?? 0),
        'total_amount'               => (float)($orderData['total_amount'] ?? $orderData['totalAmount'] ?? 0),
        'payment_method'             => (string)($orderData['payment_method'] ?? $orderData['paymentMethod'] ?? 'Cash on Delivery'),
        'payment_status'             => (string)($orderData['payment_status'] ?? $orderData['paymentStatus'] ?? 'pending'),
        'cashfree_order_id'          => $orderData['cashfree_order_id'] ?? null,
        'cashfree_payment_id'        => $orderData['cashfree_payment_id'] ?? null,
        'delivery_otp'               => (string)($orderData['delivery_otp'] ?? $orderData['otp'] ?? str_pad((string)rand(1000, 9999), 4, '0', STR_PAD_LEFT)),
        'order_status'               => $status,
        'status'                     => $status,
        'visible_to_rider'           => (bool)($orderData['visible_to_rider'] ?? $orderData['visibleToRider'] ?? false),
        'awaiting_restaurant_accept' => (bool)($orderData['awaiting_restaurant_accept'] ?? ($status === 'pending')),
        'rider_id'                   => $orderData['rider_id'] ?? null,
        'items'                      => $itemsList,
        'placed_at'                  => $orderData['placed_at'] ?? $orderData['created_at'] ?? $now,
        'created_at'                 => $orderData['created_at'] ?? $now,
        'updated_at'                 => $now,
    ];

    $res = supabaseUpsert('orders', $payload, 'id');

    // Also populate order_items table with all cart items
    $finalItems = !empty($items) ? $items : (!empty($orderData['items']) ? $orderData['items'] : $itemsList);
    if (!empty($finalItems)) {
        supabaseSaveOrderItems($id, $payload['order_code'], $finalItems);
    }

    return $res;
}

/**
 * Save cart items for an order into the order_items table.
 */
function supabaseSaveOrderItems(string $orderId, string $orderCode, array $items): array {
    if (empty($items)) {
        return ['success' => true, 'count' => 0];
    }

    $inserted = 0;
    $errors = [];

    // Delete existing items for this order to avoid duplicates on update
    try {
        if (!empty($orderId)) {
            supabaseDelete('order_items', ['order_id' => 'eq.' . $orderId]);
        } elseif (!empty($orderCode)) {
            supabaseDelete('order_items', ['order_code' => 'eq.' . $orderCode]);
        }
    } catch (Throwable $e) {}

    foreach ($items as $it) {
        if (!is_array($it)) continue;
        $name = trim((string)($it['name'] ?? $it['item_name'] ?? $it['title'] ?? 'Item'));
        if ($name === '') continue;

        $qty      = max(1, (int)($it['quantity'] ?? $it['qty'] ?? $it['count'] ?? 1));
        $price    = (float)($it['price'] ?? $it['item_price'] ?? $it['unit_price'] ?? 0);
        $subtotal = isset($it['subtotal']) ? (float)$it['subtotal'] : round($price * $qty, 2);

        $row = [
            'order_id'   => $orderId,
            'order_code' => $orderCode,
            'item_name'  => $name,
            'quantity'   => $qty,
            'unit_price' => $price,
            'item_price' => $price,
            'subtotal'   => $subtotal,
            'created_at' => date('c'),
        ];

        $insRes = supabaseInsert('order_items', $row);
        if ($insRes['success'] ?? false) {
            $inserted++;
        } else {
            $errors[] = $insRes['error'] ?? 'Unknown insert error';
        }
    }

    return [
        'success'  => $inserted > 0,
        'inserted' => $inserted,
        'errors'   => $errors
    ];
}

/**
 * Fetch a single order by order code.
 */
function supabaseGetOrder(string $orderCode): ?array {
    $code = trim($orderCode);
    $res = supabaseSelect('orders', ['order_code' => 'eq.' . $code], '*', null, 1);
    if ($res['success'] && !empty($res['data'])) {
        return $res['data'][0];
    }
    return null;
}

/**
 * Fetch orders for restaurant dashboard or general order listing.
 */
function supabaseGetOrders(?string $restaurantName = null, int $limit = 200): array {
    $filters = [];
    if ($restaurantName && trim($restaurantName) !== '') {
        $filters['restaurant_name'] = 'ilike.*' . trim($restaurantName) . '*';
    }

    $res = supabaseSelect('orders', $filters, '*', 'created_at.desc', $limit);
    return $res['data'] ?? [];
}

// supabaseUpdateOrderStatus is defined at the bottom of this file (section 7)

/**
 * Get orders for a specific user.
 */
function supabaseGetUserOrders(string $userId = '', string $phone = '', string $orderCode = ''): array {
    $filters = [];

    if ($orderCode) {
        $filters['order_code'] = 'eq.' . trim($orderCode);
    } elseif ($userId) {
        $filters['user_id'] = 'eq.' . trim($userId);
    } elseif ($phone) {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) $digits = substr($digits, 2);
        if (strlen($digits) === 11 && str_starts_with($digits, '0'))  $digits = substr($digits, 1);
        $filters['customer_phone'] = 'ilike.*' . $digits . '*';
    } else {
        return [];
    }

    $res = supabaseSelect('orders', $filters, '*', 'created_at.desc', 50);
    return $res['data'] ?? [];
}

/* ============================================================
   5. BOOKINGS & CONTACT FUNCTIONS
   ============================================================ */

/**
 * Save table booking (hotel book) in Supabase.
 */
function supabaseSaveTableBooking(array $bookingData): array {
    $id = $bookingData['id'] ?? $bookingData['booking_id'] ?? ('TB_' . time() . '_' . rand(100, 999));

    $payload = [
        'id'               => $id,
        'booking_id'       => $id,
        'restaurant_name'  => $bookingData['restaurant_name'] ?? $bookingData['restaurant'] ?? 'Cravingo Restaurant',
        'restaurant_id'    => $bookingData['restaurant_id'] ?? null,
        'user_id'          => $bookingData['user_id'] ?? null,
        'customer_name'    => $bookingData['customer_name'] ?? '',
        'customer_phone'   => $bookingData['customer_phone'] ?? '',
        'customer_email'   => $bookingData['customer_email'] ?? '',
        'booking_date'     => $bookingData['booking_date'] ?? date('Y-m-d'),
        'booking_time'     => $bookingData['booking_time'] ?? '7:00 PM',
        'guests'           => (string)($bookingData['guests'] ?? '2 Guests'),
        'guest_count'      => (int)($bookingData['guest_count'] ?? 2),
        'table_type'       => $bookingData['table_type'] ?? $bookingData['table'] ?? '',
        'seats'            => (string)($bookingData['seats'] ?? ''),
        'special_requests' => $bookingData['special_requests'] ?? $bookingData['special_request'] ?? '',
        'status'           => $bookingData['status'] ?? 'pending',
        'rejection_reason' => $bookingData['rejection_reason'] ?? null,
        'rejected_at'      => $bookingData['rejected_at'] ?? null,
        'confirmed_at'     => $bookingData['confirmed_at'] ?? null,
        'created_at'       => $bookingData['created_at'] ?? date('c'),
        'updated_at'       => date('c'),
    ];

    // Strip null keys so older table schemas do not reject inserts before SQL migration is executed
    $payload = array_filter($payload, function($val) {
        return $val !== null;
    });

    $res = supabaseUpsert('table_bookings', $payload, 'id');
    // If Supabase schema cache complains about columns added in migration, retry with base columns
    if (!$res['success'] && isset($res['data']['code']) && $res['data']['code'] === 'PGRST204') {
        unset($payload['confirmed_at'], $payload['rejected_at'], $payload['rejection_reason'], $payload['special_requests']);
        $res = supabaseUpsert('table_bookings', $payload, 'id');
    }

    return $res;
}

/**
 * Save dining booking in Supabase.
 */
function supabaseSaveDiningBooking(array $bookingData): array {
    $code = $bookingData['booking_code'] ?? $bookingData['id'] ?? ('DINE' . time() . rand(10, 99));

    $payload = [
        'id'                 => $code,
        'booking_code'       => $code,
        'restaurant_name'    => $bookingData['restaurant_name'] ?? 'The Gourmet Terrace',
        'restaurant_id'      => $bookingData['restaurant_id'] ?? null,
        'user_id'            => $bookingData['user_id'] ?? null,
        'customer_name'      => $bookingData['customer_name'] ?? '',
        'customer_phone'     => $bookingData['customer_phone'] ?? '',
        'customer_email'     => $bookingData['customer_email'] ?? '',
        'booking_date'       => $bookingData['booking_date'] ?? date('Y-m-d'),
        'booking_time'       => $bookingData['booking_time'] ?? '7:00 PM',
        'guests'             => (string)($bookingData['guests'] ?? '2 Guests'),
        'seating_preference' => $bookingData['seating_preference'] ?? 'Standard',
        'special_request'    => $bookingData['special_request'] ?? '',
        'status'             => $bookingData['status'] ?? 'confirmed',
        'created_at'         => $bookingData['created_at'] ?? date('c'),
        'updated_at'         => date('c'),
    ];

    return supabaseUpsert('dining_bookings', $payload, 'id');
}

/**
 * Get dining bookings by phone or user_id.
 */
function supabaseGetDiningBookings(string $phone = '', string $userId = ''): array {
    $filters = [];
    if ($phone) {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) $digits = substr($digits, 2);
        if (strlen($digits) === 11 && str_starts_with($digits, '0'))  $digits = substr($digits, 1);
        $filters['customer_phone'] = 'ilike.*' . $digits . '*';
    } elseif ($userId) {
        $filters['user_id'] = 'eq.' . trim($userId);
    } else {
        return [];
    }

    $res = supabaseSelect('dining_bookings', $filters, '*', 'created_at.desc', 50);
    return $res['data'] ?? [];
}

/**
 * Fetch table bookings from Supabase by phone, user_id, or restaurant_name.
 */
function supabaseGetTableBookings(string $phone = '', string $userId = '', string $restaurant = ''): array {
    $filters = [];
    if ($restaurant) {
        if (stripos($restaurant, 'pizza') !== false || stripos($restaurant, 'palace') !== false) {
            $filters['or'] = '(restaurant_name.ilike.*Pizza*,restaurant_name.ilike.*Cravingo*)';
        } else {
            $filters['restaurant_name'] = 'ilike.*' . trim($restaurant) . '*';
        }
    }
    if ($phone) {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) $digits = substr($digits, 2);
        if (strlen($digits) === 11 && str_starts_with($digits, '0'))  $digits = substr($digits, 1);
        $filters['customer_phone'] = 'ilike.*' . $digits . '*';
    } elseif ($userId) {
        $filters['user_id'] = 'eq.' . trim($userId);
    }

    $res = supabaseSelect('table_bookings', $filters, '*', 'created_at.desc', 100);
    return $res['data'] ?? [];
}

/**
 * Update table booking status (confirmed, rejected, cancelled).
 */
function supabaseUpdateTableBookingStatus(string $bookingId, string $status, ?string $rejectionReason = null): array {
    $now = date('c');
    $payload = [
        'status'     => $status,
        'updated_at' => $now,
    ];
    if ($status === 'confirmed') {
        $payload['confirmed_at'] = $now;
    } elseif ($status === 'rejected') {
        $payload['rejected_at'] = $now;
        $payload['rejection_reason'] = $rejectionReason ?: 'Restaurant was unable to accommodate booking.';
    }

    $res = supabaseUpdate('table_bookings', ['booking_id' => 'eq.' . trim($bookingId)], $payload);
    // If Supabase schema cache complains about columns added in migration, retry with base columns
    if (!$res['success'] && isset($res['data']['code']) && $res['data']['code'] === 'PGRST204') {
        unset($payload['confirmed_at'], $payload['rejected_at'], $payload['rejection_reason']);
        $res = supabaseUpdate('table_bookings', ['booking_id' => 'eq.' . trim($bookingId)], $payload);
    }
    return $res;
}

/**
 * Save contact message in Supabase.
 */
function supabaseSaveContactMessage(array $contactData): array {
    $id = $contactData['id'] ?? ('MSG_' . time() . '_' . rand(100, 999));

    $payload = [
        'id'         => $id,
        'name'       => $contactData['name'] ?? '',
        'email'      => $contactData['email'] ?? '',
        'phone'      => $contactData['phone'] ?? '',
        'subject'    => $contactData['subject'] ?? '',
        'message'    => $contactData['message'] ?? '',
        'status'     => $contactData['status'] ?? 'unread',
        'created_at' => $contactData['created_at'] ?? date('c'),
    ];

    return supabaseUpsert('contact_messages', $payload, 'id');
}

/* ============================================================
   6. RESTAURANTS & RIDERS & STATS
   ============================================================ */

/**
 * Find restaurant by email, phone, or name.
 */
function supabaseFindRestaurant(string $identifier): ?array {
    $ident = trim($identifier);

    // Try by email
    $res = supabaseSelect('restaurants', ['email' => 'eq.' . strtolower($ident)], '*', null, 1);
    if (!empty($res['data'])) return $res['data'][0];

    // Try by phone
    $res = supabaseSelect('restaurants', ['phone' => 'eq.' . $ident], '*', null, 1);
    if (!empty($res['data'])) return $res['data'][0];

    // Try by name
    $res = supabaseSelect('restaurants', ['name' => 'ilike.*' . $ident . '*'], '*', null, 1);
    if (!empty($res['data'])) return $res['data'][0];

    // Try by ID
    $res = supabaseSelect('restaurants', ['id' => 'eq.' . $ident], '*', null, 1);
    if (!empty($res['data'])) return $res['data'][0];

    return null;
}

/**
 * Get all restaurants for admin.
 */
function supabaseGetRestaurants(string $search = ''): array {
    $filters = [];
    if ($search) {
        $filters['name'] = 'ilike.*' . trim($search) . '*';
    }
    $res = supabaseSelect('restaurants', $filters, '*', 'name.asc', 200);
    return $res['data'] ?? [];
}

/**
 * Get all riders for admin.
 */
function supabaseGetRiders(string $search = ''): array {
    $filters = [];
    if ($search) {
        $filters['name'] = 'ilike.*' . trim($search) . '*';
    }
    $res = supabaseSelect('riders', $filters, '*', 'created_at.desc', 200);
    return $res['data'] ?? [];
}

/**
 * Save earnings for riders or restaurants.
 */
function supabaseSaveEarnings(string $type, string $id, array $data): array {
    $table = ($type === 'rider') ? 'rider_earnings' : 'restaurant_earnings';
    $data['id'] = $id;
    return supabaseUpsert($table, $data, 'id');
}

/* ============================================================
   7. ORDER STATUS UPDATE (Rider visibility + lifecycle)
   ============================================================ */

/**
 * Update order status in Supabase and set visible_to_rider automatically.
 * Called by restaurant panel when accepting/preparing/marking ready.
 *
 * @param string $orderCode  Order code (id in orders table)
 * @param string $status     New status string
 * @param array  $extra      Extra fields to merge (e.g. visible_to_rider, accepted_at)
 * @return array
 */
function supabaseUpdateOrderStatus(string $orderCode, string $status, array $extra = []): array {
    $code   = trim($orderCode);
    $status = strtolower(trim($status));
    $now    = date('c');

    $updates = [
        'status'       => $status,
        'order_status' => $status,
        'updated_at'   => $now,
    ];

    // Automatically manage visible_to_rider based on status
    if (in_array($status, ['hotel_accepted', 'confirmed', 'preparing', 'ready', 'active'], true)) {
        $updates['visible_to_rider']           = true;
        $updates['awaiting_restaurant_accept'] = false;
    } elseif ($status === 'rider_accepted') {
        $updates['visible_to_rider'] = true;
        $updates['status']           = 'rider_accepted';
        $updates['order_status']     = 'rider_accepted';
    } elseif ($status === 'picked_up') {
        $updates['visible_to_rider'] = true;
        $updates['status']           = 'picked_up';
        $updates['order_status']     = 'picked_up';
    } elseif (in_array($status, ['delivered', 'cancelled', 'rejected'], true)) {
        $updates['visible_to_rider'] = false;
    }

    // Lifecycle timestamps
    if (in_array($status, ['hotel_accepted', 'confirmed'], true)) {
        $updates['accepted_at'] = $now;
    } elseif ($status === 'preparing') {
        $updates['preparing_at'] = $now;
    } elseif ($status === 'ready') {
        $updates['ready_at'] = $now;
    } elseif ($status === 'rider_accepted') {
        $updates['rider_accepted_at'] = $now;
    } elseif ($status === 'picked_up') {
        $updates['picked_up_at'] = $now;
    } elseif ($status === 'delivered') {
        $updates['delivered_at']   = $now;
        $updates['payment_status'] = 'paid';
    }

    // Merge any extra fields (caller can override above defaults)
    foreach ($extra as $k => $v) {
        // Accept both camelCase and snake_case keys
        $snakeKey = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', (string)$k));
        $updates[$snakeKey] = $v;
    }

    $res = supabaseUpdate('orders', ['order_code' => 'eq.' . $code], $updates);
    return [
        'success'    => $res['success'] ?? false,
        'order_code' => $code,
        'status'     => $status,
        'message'    => ($res['success'] ?? false)
            ? "Order $code status updated to '$status' in Supabase."
            : ($res['error'] ?? 'Supabase update failed'),
        'data'       => $res['data'] ?? null,
    ];
}

/**
 * Convert string or int to a deterministic UUID v4.
 */
function supabaseDeterministicUuid(string $val): string {
    if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $val)) {
        return strtolower($val);
    }
    $h = md5($val);
    return sprintf(
        '%08s-%04s-4%03s-%04s-%12s',
        substr($h, 0, 8),
        substr($h, 8, 4),
        substr($h, 13, 3),
        dechex(0x8000 | (hexdec(substr($h, 16, 4)) & 0x3fff)),
        substr($h, 20, 12)
    );
}

/**
 * Save menu item in Supabase menu_items table.
 */
function supabaseSaveMenuItem(array $item): array {
    $rawId = (string)($item['id'] ?? uniqid('dish_', true));
    $uuid  = supabaseDeterministicUuid($rawId);

    $restId = null;
    if (!empty($item['restaurant_id']) && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', (string)$item['restaurant_id'])) {
        $restId = strtolower((string)$item['restaurant_id']);
    }

    $now = date('c');
    $payload = [
        'id'          => $uuid,
        'name'        => (string)($item['name'] ?? 'Food Item'),
        'price'       => (float)($item['price'] ?? 0.0),
        'category'    => (string)($item['category'] ?? 'Main Course'),
        'description' => (string)($item['description'] ?? ''),
        'image_url'   => (string)($item['image_url'] ?? $item['img'] ?? $item['image'] ?? ''),
        'available'   => isset($item['available']) ? (bool)$item['available'] : true,
        'updated_at'  => $now,
    ];

    if ($restId !== null) {
        $payload['restaurant_id'] = $restId;
    }

    return supabaseUpsert('menu_items', $payload, 'id');
}

/**
 * Fetch menu items from Supabase menu_items table.
 */
function supabaseGetMenuItems(?string $restaurantId = null): array {
    $filters = [];
    if ($restaurantId && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $restaurantId)) {
        $filters['restaurant_id'] = 'eq.' . $restaurantId;
    }

    $res = supabaseSelect('menu_items', $filters, '*', 'created_at.desc', 500);
    return $res['data'] ?? [];
}

/**
 * Delete a menu item from Supabase menu_items table.
 */
function supabaseDeleteMenuItem(string $id): array {
    $uuid = supabaseDeterministicUuid($id);
    return supabaseDelete('menu_items', ['id' => 'eq.' . $uuid]);
}
