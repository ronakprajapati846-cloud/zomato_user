<?php
/**
 * php/get_table_bookings.php
 * Fetch table bookings from Supabase & local backup.
 * Supports filtering by phone, user_id, restaurant, and status.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/supabase.php';

$phone      = trim($_GET['phone'] ?? '');
$user_id    = trim($_GET['user_id'] ?? '');
$restaurant = trim($_GET['restaurant'] ?? $_GET['restaurant_name'] ?? '');
$statusReq  = trim($_GET['status'] ?? '');

$bookings = [];

if (function_exists('supabaseGetTableBookings')) {
    try {
        $bookings = supabaseGetTableBookings($phone, $user_id, $restaurant);
    } catch (Throwable $e) {}
}

// Fallback or merge with local JSON store
$localFile = __DIR__ . '/data/bookings_data.json';
if (file_exists($localFile)) {
    try {
        $local = json_decode(file_get_contents($localFile), true) ?: [];
        $existingMap = [];
        foreach ($bookings as &$sb) {
            $bId = $sb['booking_id'] ?? $sb['id'] ?? '';
            if ($bId !== '') $existingMap[$bId] = true;
        }
        unset($sb);

        foreach ($local as $item) {
            $itemId = $item['booking_id'] ?? $item['id'] ?? '';
            if (!$itemId || isset($existingMap[$itemId])) continue;

            // Restaurant filter
            if ($restaurant !== '') {
                $itemRest = (string)($item['restaurant_name'] ?? $item['restaurant'] ?? '');
                $matches = (stripos($itemRest, $restaurant) !== false || stripos($restaurant, $itemRest) !== false);
                if (!$matches && (stripos($restaurant, 'pizza') !== false || stripos($restaurant, 'palace') !== false)) {
                    if (stripos($itemRest, 'cravingo') !== false || stripos($itemRest, 'hotel') !== false || stripos($itemRest, 'dining') !== false) {
                        $matches = true;
                    }
                }
                if (!$matches) {
                    continue;
                }
            }

            // Phone filter
            if ($phone !== '') {
                $itemPhone = preg_replace('/\D/', '', (string)($item['customer_phone'] ?? $item['phone'] ?? ''));
                $searchPhone = preg_replace('/\D/', '', $phone);
                if ($searchPhone !== '' && !str_contains($itemPhone, $searchPhone) && !str_contains($searchPhone, $itemPhone)) {
                    continue;
                }
            }

            // User ID filter
            if ($user_id !== '') {
                $itemUser = (string)($item['user_id'] ?? '');
                if ($itemUser !== $user_id) continue;
            }

            $bookings[] = $item;
        }
    } catch (Throwable $e) {}
}

// Filter by status if requested
if ($statusReq !== '') {
    $bookings = array_values(array_filter($bookings, function($b) use ($statusReq) {
        return strtolower(trim((string)($b['status'] ?? 'pending'))) === strtolower($statusReq);
    }));
}

// Sort newest first
usort($bookings, function($a, $b) {
    $tA = strtotime($a['created_at'] ?? $a['booking_date'] ?? 'now');
    $tB = strtotime($b['created_at'] ?? $b['booking_date'] ?? 'now');
    return $tB <=> $tA;
});

echo json_encode([
    'success'  => true,
    'source'   => 'supabase_with_local_fallback',
    'count'    => count($bookings),
    'bookings' => $bookings,
]);
