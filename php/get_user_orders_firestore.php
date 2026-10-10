<?php
/**
 * get_user_orders_firestore.php
 * Firestore structured query se user ke orders fetch karta hai
 * Uses runQuery API — much faster than listing all docs
 */
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../php_firebase/firebase_order.php';

$phone      = trim($_GET['phone']   ?? '');
$user_id    = trim($_GET['user_id'] ?? '');
$order_code = trim($_GET['code']    ?? '');

if (!$phone && !$user_id && !$order_code) {
    echo json_encode(['success' => false, 'message' => 'phone, user_id, or code required']);
    exit;
}

// Normalize phone to 10 digits
function normalizePhone10(string $p): string {
    $d = preg_replace('/[^0-9]/', '', $p);
    if (strlen($d) === 12 && substr($d, 0, 2) === '91') $d = substr($d, 2);
    if (strlen($d) === 11 && substr($d, 0, 1) === '0')  $d = substr($d, 1);
    return $d;
}

// Firestore runQuery — equality filter on a field
function firestoreQuery(string $collection, string $field, $value, string $token, string $proj): array {
    $url = "https://firestore.googleapis.com/v1/projects/{$proj}/databases/(default)/documents:runQuery";

    $valueType = is_int($value) ? ['integerValue' => (string)$value]
               : (is_float($value) ? ['doubleValue' => $value]
               : ['stringValue' => (string)$value]);

    $body = [
        'structuredQuery' => [
            'from'  => [['collectionId' => $collection]],
            'where' => [
                'fieldFilter' => [
                    'field'    => ['fieldPath' => $field],
                    'op'       => 'EQUAL',
                    'value'    => $valueType,
                ]
            ],
            'limit'   => 50,
        ]
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($body),
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ],
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_TIMEOUT        => 15,
    ]);
    $raw  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($err)       throw new RuntimeException('cURL error: ' . $err);
    if ($code >= 400) throw new RuntimeException("HTTP $code: " . $raw);

    $results = json_decode($raw, true) ?: [];
    $orders  = [];
    foreach ($results as $result) {
        if (empty($result['document']['fields'])) continue;
        $orders[] = _fb_firestoreToPhp($result['document']['fields']);
    }
    return $orders;
}

// Normalize an order array for the frontend
function normalizeOrder(array $o): array {
    // Normalize items
    $items = $o['items'] ?? [];
    if (!is_array($items)) $items = [];
    $normItems = [];
    foreach ($items as $item) {
        $normItems[] = [
            'item_name' => $item['item_name'] ?? $item['name'] ?? 'Item',
            'quantity'  => (int)($item['quantity'] ?? 1),
            'price'     => (float)($item['price'] ?? 0),
        ];
    }
    return [
        'order_code'       => $o['order_code']       ?? $o['orderId']        ?? '',
        'restaurant_name'  => $o['restaurant_name']  ?? $o['restaurantName'] ?? 'Restaurant',
        'delivery_address' => $o['delivery_address'] ?? $o['customerAddress']?? '',
        'total_amount'     => (float)($o['total_amount'] ?? $o['totalAmount'] ?? 0),
        // order_status ko priority do — restaurant isi field ko update karta hai
        'status'           => $o['order_status'] ?? $o['orderStatus'] ?? $o['status'] ?? 'pending',
        'placed_at'        => $o['placed_at']        ?? $o['created_at']     ?? '',
        'customer_phone'   => $o['customer_phone']   ?? $o['customerPhone']  ?? '',
        'customer_name'    => $o['customer_name']    ?? $o['customerName']   ?? '',
        'items'            => $normItems,
    ];
}

try {
    $token = _fb_getAccessToken();
    $proj  = _fb_getProjectId();

    // ── Single order by code ──────────────────────────────────
    if ($order_code) {
        $doc = firestoreGetDoc('orders', $order_code);
        echo json_encode(['success' => true, 'orders' => $doc ? [normalizeOrder($doc)] : []]);
        exit;
    }

    $allOrders  = [];
    $seenCodes  = [];

    // ── Query by phone — try all stored formats ───────────────
    if ($phone) {
        $digits = normalizePhone10($phone);

        // All formats that may be stored
        $phoneForms = array_unique(array_filter([
            $digits,                        // 9820012345
            '+91' . $digits,               // +919820012345
            '+91 ' . $digits,              // +91 9820012345
            '+91 ' . substr($digits, 0, 5) . ' ' . substr($digits, 5), // +91 98200 12345
            '0' . $digits,                 // 09820012345
            $phone,                        // raw as passed
        ]));

        foreach ($phoneForms as $ph) {
            try {
                $rows = firestoreQuery('orders', 'customer_phone', $ph, $token, $proj);
                foreach ($rows as $o) {
                    $code = $o['order_code'] ?? $o['orderId'] ?? '';
                    if ($code && in_array($code, $seenCodes)) continue;
                    if ($code) $seenCodes[] = $code;
                    $allOrders[] = normalizeOrder($o);
                }
            } catch (Throwable $e) {
                // Ignore individual format failures
                error_log("Firestore query for '$ph': " . $e->getMessage());
            }
            if (count($allOrders) > 0) break; // Stop once we get results
        }
    }

    // ── Fallback: query by user_id ────────────────────────────
    if (empty($allOrders) && $user_id) {
        try {
            $uid  = is_numeric($user_id) ? (int)$user_id : $user_id;
            $rows = firestoreQuery('orders', 'user_id', $uid, $token, $proj);
            foreach ($rows as $o) {
                $code = $o['order_code'] ?? $o['orderId'] ?? '';
                if ($code && in_array($code, $seenCodes)) continue;
                if ($code) $seenCodes[] = $code;
                $allOrders[] = normalizeOrder($o);
            }
        } catch (Throwable $e) {
            error_log("Firestore user_id query: " . $e->getMessage());
        }
    }

    // Sort newest first
    usort($allOrders, fn($a, $b) => strcmp((string)($b['placed_at'] ?? ''), (string)($a['placed_at'] ?? '')));

    echo json_encode(['success' => true, 'orders' => $allOrders]);

} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
