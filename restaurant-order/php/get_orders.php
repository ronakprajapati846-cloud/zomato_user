<?php
// restaurant-order/php/get_orders.php
// Fetch orders for the restaurant dashboard from Supabase (PostgreSQL)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../../php/json_store.php';

if (file_exists(__DIR__ . '/../../php/supabase.php')) {
    @require_once __DIR__ . '/../../php/supabase.php';
}

session_start();
$restaurant_name = trim(
    $_GET['restaurant'] ??
    $_SESSION['restaurant']['name'] ??
    ''
);
$restaurant_id = trim(
    $_GET['restaurant_id'] ??
    $_SESSION['restaurant']['id'] ??
    ''
);

// 1. Fetch from local JSON store (Guaranteed without database)
$jsonDocs = jsonGetOrders();

// Build a map of JSON orders indexed by order_code
$ordersByCode = [];
foreach ($jsonDocs as $jd) {
    if (!is_array($jd)) continue;
    $c = (string)($jd['order_code'] ?? $jd['id'] ?? '');
    if ($c !== '') {
        $ordersByCode[$c] = $jd;
    }
}

$updatedJsonOrders = false;

// 2. Fetch from Supabase (if available) and merge smartly
if (function_exists('supabaseGetOrders')) {
    try {
        $sbDocs = supabaseGetOrders(null, 300);
        if (is_array($sbDocs)) {
            $statusPriority = [
                'pending'          => 1,
                'placed'           => 1,
                'new'              => 1,
                'hotel_accepted'   => 2,
                'confirmed'        => 2,
                'accepted'         => 2,
                'preparing'        => 3,
                'ready'            => 4,
                'rider_accepted'   => 5,
                'picked_up'        => 6,
                'out_for_delivery' => 6,
                'delivered'        => 7,
                'cancelled'        => 8,
                'rejected'         => 8,
            ];

            foreach ($sbDocs as $sd) {
                if (!is_array($sd)) continue;
                $c = (string)($sd['order_code'] ?? $sd['id'] ?? '');
                if ($c === '') continue;

                if (isset($ordersByCode[$c])) {
                    $existing = $ordersByCode[$c];
                    $s1 = strtolower((string)($sd['status'] ?? ''));
                    $s2 = strtolower((string)($sd['order_status'] ?? ''));
                    $p1 = $statusPriority[$s1] ?? 0;
                    $p2 = $statusPriority[$s2] ?? 0;
                    $sbStatus = ($p2 > $p1) ? $s2 : $s1;

                    $j1 = strtolower((string)($existing['status'] ?? ''));
                    $j2 = strtolower((string)($existing['order_status'] ?? ''));
                    $jp1 = $statusPriority[$j1] ?? 0;
                    $jp2 = $statusPriority[$j2] ?? 0;
                    $jsonStatus = ($jp2 > $jp1) ? $j2 : $j1;

                    $sbP = $statusPriority[$sbStatus] ?? 0;
                    $jsonP = $statusPriority[$jsonStatus] ?? 0;

                    $merged = array_merge($existing, $sd);

                    // Always keep higher priority status, never downgrade!
                    $finalStatus = ($sbP >= $jsonP && $sbStatus !== '') ? $sbStatus : $jsonStatus;
                    if (!empty($existing['delivered_at']) || !empty($sd['delivered_at']) || ($existing['hotelStatus'] ?? '') === 'delivered') {
                        $finalStatus = 'delivered';
                    }
                    $merged['status']       = $finalStatus;
                    $merged['order_status'] = $finalStatus;

                    if ($finalStatus === 'delivered') {
                        $merged['hotelStatus']    = 'delivered';
                        $merged['payment_status'] = 'paid';
                    } elseif (!empty($sd['hotelStatus'])) {
                        $merged['hotelStatus'] = $sd['hotelStatus'];
                    } elseif (in_array($finalStatus, ['rider_accepted', 'picked_up', 'delivered', 'preparing', 'ready'], true)) {
                        $merged['hotelStatus'] = $finalStatus;
                    }

                    if (!empty($sd['rider_id']))    $merged['rider_id']    = $sd['rider_id'];
                    if (!empty($sd['rider_name']))  $merged['rider_name']  = $sd['rider_name'];
                    if (!empty($sd['rider_phone'])) $merged['rider_phone'] = $sd['rider_phone'];
                    if (!empty($sd['rider_accepted_at'])) $merged['rider_accepted_at'] = $sd['rider_accepted_at'];
                    if (!empty($sd['picked_up_at']))      $merged['picked_up_at']      = $sd['picked_up_at'];

                    if (($merged['status'] ?? '') === 'rider_accepted' || !empty($merged['rider_id'])) {
                        if (($merged['status'] ?? '') === 'rider_accepted') {
                            $merged['hotelStatus'] = 'rider_accepted';
                        }
                    }

                    if (!empty($existing['items']) && empty($sd['items'])) {
                        $merged['items'] = $existing['items'];
                    }

                    if (empty($sd['payment_method']) && !empty($existing['payment_method'])) {
                        $merged['payment_method'] = $existing['payment_method'];
                    }
                    if (empty($sd['payment_status']) && !empty($existing['payment_status'])) {
                        $merged['payment_status'] = $existing['payment_status'];
                    }
                    if (empty($sd['payment']) && !empty($existing['payment'])) {
                        $merged['payment'] = $existing['payment'];
                    }

                    $ordersByCode[$c] = $merged;
                    $updatedJsonOrders = true;
                } else {
                    $ordersByCode[$c] = $sd;
                    $updatedJsonOrders = true;
                }
            }
        }
    } catch (Throwable $e) {
        // Supabase not available, JSON store is our source of truth
    }
}

$allDocs = array_values($ordersByCode);

// If Supabase had newer data, sync back to local JSON store in background
if ($updatedJsonOrders) {
    @jsonWriteAllOrders($allDocs);
}

$genericRestaurantNames = [
    '',
    'food stall',
    'cravingo restaurant',
    'cravingo',
    'restaurant',
    'pizza palace',
];

$orderMatchesRestaurant = static function (array $doc) use ($restaurant_name, $restaurant_id, $genericRestaurantNames): bool {
    $status = strtolower((string)($doc['status'] ?? $doc['order_status'] ?? 'pending'));
    $awaiting = !empty($doc['awaiting_restaurant_accept']) || $status === 'pending';

    // New orders must appear on the accept board even if restaurant names differ.
    if ($awaiting && in_array($status, ['pending', 'placed', 'new'], true)) {
        return true;
    }

    if ($restaurant_id === '' && $restaurant_name === '') {
        return true;
    }

    $docId = strtolower(trim((string)($doc['restaurant_id'] ?? '')));
    $docName = strtolower(trim((string)($doc['restaurant_name'] ?? '')));
    $wantId = strtolower($restaurant_id);
    $wantName = strtolower($restaurant_name);

    if ($wantId !== '' && $docId !== '' && $docId === $wantId) {
        return true;
    }
    if ($wantName !== '' && $docName !== '' && (str_contains($docName, $wantName) || str_contains($wantName, $docName))) {
        return true;
    }
    if (in_array($docName, $genericRestaurantNames, true)) {
        return true;
    }

    return false;
};

$today = date('Y-m-d');

// Lookup map for rider details
$ridersMap = [];
$ridersFile = __DIR__ . '/../../php/data/riders_data.json';
if (file_exists($ridersFile)) {
    $rList = json_decode(file_get_contents($ridersFile) ?: '[]', true);
    if (is_array($rList)) {
        foreach ($rList as $r) {
            $name  = (string)($r['name'] ?? '');
            $phone = (string)($r['phone'] ?? '');
            if (!empty($r['id'])) {
                $ridersMap[$r['id']] = ['name' => $name, 'phone' => $phone];
            }
            if (!empty($r['auth_user_id'])) {
                $ridersMap[$r['auth_user_id']] = ['name' => $name, 'phone' => $phone];
            }
        }
    }
}

// ── Stats counters ───────────────────────────────────────────────
$stats = [
    'total_today'     => 0,
    'pending'         => 0,
    'accepted'        => 0,
    'preparing'       => 0,
    'ready'           => 0,
    'delivered_today' => 0,
    'cancelled_today' => 0,
    'revenue_today'   => 0.0,
];

$activeOrders = [];

foreach ($allDocs as $doc) {
    if (!is_array($doc) || !$orderMatchesRestaurant($doc)) {
        continue;
    }

    $status = strtolower($doc['status'] ?? $doc['order_status'] ?? 'pending');
    $amount = (float)($doc['total_amount'] ?? 0);

    // Date for today filter
    $placed = $doc['placed_at'] ?? $doc['created_at'] ?? '';
    $placedDate = substr($placed, 0, 10);
    $isToday    = ($placedDate === $today);

    if ($isToday) {
        $stats['total_today']++;
        if ($status === 'delivered') {
            $stats['delivered_today']++;
            $stats['revenue_today'] += $amount;
        }
        if (in_array($status, ['cancelled', 'rejected'], true)) {
            $stats['cancelled_today']++;
        }
    }

    if ($status === 'pending') {
        $stats['pending']++;
    } elseif (in_array($status, ['hotel_accepted', 'confirmed', 'accepted'], true)) {
        $stats['accepted']++;
    } elseif ($status === 'preparing') {
        $stats['preparing']++;
    } elseif (in_array($status, ['ready', 'rider_accepted'], true)) {
        $stats['ready']++;
    }

    // Only active orders for the live board (or today's recent finished)
    $isActive = in_array($status, [
        'pending',
        'hotel_accepted',
        'confirmed',
        'accepted',
        'preparing',
        'ready',
        'rider_accepted',
        'picked_up'
    ], true);

    if ($isActive || ($isToday && in_array($status, ['delivered', 'cancelled', 'rejected'], true))) {
        $code = $doc['order_code'] ?? $doc['id'] ?? '';
        $items = is_array($doc['items'] ?? null) ? $doc['items'] : json_decode($doc['items'] ?? '[]', true);

        $rId = (string)($doc['rider_id'] ?? '');
        $rName = (string)($doc['rider_name'] ?? '');
        $rPhone = (string)($doc['rider_phone'] ?? '');
        if ($rId !== '' && (!$rName || !$rPhone) && isset($ridersMap[$rId])) {
            if (!$rName)  $rName  = $ridersMap[$rId]['name'];
            if (!$rPhone) $rPhone = $ridersMap[$rId]['phone'];
        }

        // Strict lifecycle progression:
        // delivered > picked_up > rider_accepted > ready > preparing > accepted > pending
        $rawStatus = strtolower((string)($doc['status'] ?? $doc['order_status'] ?? ''));
        $rawHotelStatus = strtolower((string)($doc['hotelStatus'] ?? ''));
        $hasDelivered = in_array($rawStatus, ['delivered', 'completed'], true) || in_array($rawHotelStatus, ['delivered'], true) || !empty($doc['delivered_at']);
        $hasPickedUp = in_array($rawStatus, ['picked_up', 'out_for_delivery'], true) || in_array($rawHotelStatus, ['picked_up'], true) || !empty($doc['picked_up_at']) || !empty($doc['picked_at']);

        if ($hasDelivered) {
            $effectiveStatus = 'delivered';
            $effectiveHotelStatus = 'delivered';
        } elseif ($hasPickedUp) {
            $effectiveStatus = 'picked_up';
            $effectiveHotelStatus = 'picked_up';
        } elseif ($rId !== '' || in_array($rawStatus, ['rider_accepted', 'assigned'], true) || in_array($rawHotelStatus, ['rider_accepted'], true)) {
            $effectiveStatus = 'rider_accepted';
            $effectiveHotelStatus = 'rider_accepted';
        } elseif ($rawStatus === 'ready' || $rawHotelStatus === 'ready') {
            $effectiveStatus = 'ready';
            $effectiveHotelStatus = 'ready';
        } elseif ($rawStatus === 'preparing' || $rawHotelStatus === 'preparing') {
            $effectiveStatus = 'preparing';
            $effectiveHotelStatus = 'preparing';
        } elseif (in_array($rawStatus, ['hotel_accepted', 'confirmed', 'accepted'], true)) {
            $effectiveStatus = 'accepted';
            $effectiveHotelStatus = 'accepted';
        } elseif (in_array($rawStatus, ['cancelled', 'rejected'], true)) {
            $effectiveStatus = 'cancelled';
            $effectiveHotelStatus = 'cancelled';
        } else {
            $effectiveStatus = 'pending';
            $effectiveHotelStatus = 'new';
        }

        $activeOrders[] = [
            'order_code'        => $code,
            'order_id'          => $code,
            'customer_name'     => $doc['customer_name'] ?? 'Customer',
            'customer_phone'    => $doc['customer_phone'] ?? '',
            'delivery_address'  => $doc['delivery_address'] ?? $doc['customer_address'] ?? '',
            'subtotal'          => (float)($doc['subtotal'] ?? 0),
            'delivery_fee'      => (float)($doc['delivery_fee'] ?? 40),
            'tax_amount'        => (float)($doc['tax_amount'] ?? 0),
            'total_amount'      => $amount,
            'payment_method'    => $doc['payment_method'] ?? $doc['paymentMethod'] ?? $doc['payment'] ?? 'Cash on Delivery',
            'payment'           => $doc['payment_method'] ?? $doc['paymentMethod'] ?? $doc['payment'] ?? 'Cash on Delivery',
            'payment_status'    => $doc['payment_status'] ?? $doc['paymentStatus'] ?? (stripos((string)($doc['payment_method'] ?? $doc['payment'] ?? ''), 'cashfree') !== false ? 'paid' : 'pending'),
            'cashfree_payment_id' => $doc['cashfree_payment_id'] ?? '',
            'cashfree_order_id' => $doc['cashfree_order_id'] ?? '',
            'status'            => $effectiveStatus,
            'order_status'      => $effectiveStatus,
            'hotelStatus'       => $effectiveHotelStatus,
            'rider_id'          => $rId ?: null,
            'rider_name'        => $rName ?: null,
            'rider_phone'       => $rPhone ?: null,
            'items'             => $items,
            'placed_at'         => $placed,
            'accepted_at'       => $doc['accepted_at'] ?? null,
            'preparing_at'      => $doc['preparing_at'] ?? null,
            'ready_at'          => $doc['ready_at'] ?? null,
            'rider_accepted_at' => $doc['rider_accepted_at'] ?? null,
            'picked_up_at'      => $doc['picked_up_at'] ?? null,
            'delivered_at'      => $doc['delivered_at'] ?? null,
            'restaurant_name'   => $doc['restaurant_name'] ?? '',
            'delivery_otp'      => $doc['delivery_otp'] ?? '',
            'is_today'          => $isToday,
        ];
    }
}

// Sort active orders: pending first, then accepted, preparing, ready, delivered
$orderWeights = [
    'pending'        => 1,
    'hotel_accepted' => 2,
    'confirmed'      => 2,
    'accepted'       => 2,
    'preparing'      => 3,
    'ready'          => 4,
    'rider_accepted' => 5,
    'picked_up'      => 6,
    'delivered'      => 7,
    'cancelled'      => 8,
    'rejected'       => 9,
];

usort($activeOrders, function($a, $b) use ($orderWeights) {
    $wa = $orderWeights[$a['status']] ?? 10;
    $wb = $orderWeights[$b['status']] ?? 10;
    if ($wa !== $wb) return $wa - $wb;
    return strcmp($b['placed_at'], $a['placed_at']);
});

$stats['revenue_today_formatted'] = '₹' . number_format($stats['revenue_today'], 2);

echo json_encode([
    'success' => true,
    'source'  => 'json_store',
    'stats'   => $stats,
    'orders'  => $activeOrders,
    'total'   => count($activeOrders),
]);
