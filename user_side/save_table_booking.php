<?php
/**
 * save_table_booking.php
 * Handles hotel, dining and nightlife table/bar reservations.
 * Saves to Supabase PostgreSQL + local JSON store fallback.
 * Initial status: 'pending'. Prevents double bookings.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

error_reporting(0);
ini_set('display_errors', '0');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$raw = file_get_contents('php://input');
if (!$raw && php_sapi_name() === 'cli') {
    $raw = file_get_contents('php://stdin');
}
$data = json_decode($raw, true) ?: ($_POST ?: []);

$booking_id      = trim((string)($data['id'] ?? $data['booking_id'] ?? ('BK' . date('YmdHis') . rand(100, 999))));
$booking_type    = trim((string)($data['booking_type'] ?? 'hotel'));
$restaurant_name = trim((string)($data['restaurant'] ?? $data['restaurant_name'] ?? 'Grand Cravingo Hotel'));
$restaurant_id   = trim((string)($data['restaurant_id'] ?? ''));
$customer_name   = trim((string)($data['name'] ?? $data['customer_name'] ?? ''));
$customer_phone  = trim((string)($data['phone'] ?? $data['customer_phone'] ?? ''));
$customer_email  = trim((string)($data['email'] ?? $data['customer_email'] ?? ''));
$booking_date    = trim((string)($data['date'] ?? $data['booking_date'] ?? date('Y-m-d')));
$booking_time    = trim((string)($data['time'] ?? $data['booking_time'] ?? '19:00'));
$guests_raw      = trim((string)($data['guests'] ?? '2 Guests'));
$table_selected  = trim((string)($data['table'] ?? $data['table_type'] ?? 'Table'));
$seats           = trim((string)($data['seats'] ?? ''));
$special_requests= trim((string)($data['special_requests'] ?? $data['special_request'] ?? ''));
$user_id         = trim((string)($data['user_id'] ?? $_SESSION['user_id'] ?? $_SESSION['uid'] ?? ''));

// Validate customer name
if (!$customer_name) {
    echo json_encode(['success' => false, 'message' => 'Customer name is required.']);
    exit;
}

if (!$customer_phone) {
    $customer_phone = 'N/A';
}

// Normalize guest count
preg_match('/\d+/', $guests_raw, $matches);
$guest_count = !empty($matches[0]) ? (int)$matches[0] : 2;

// ── Check Double Booking ───────────────────────────────────────
require_once __DIR__ . '/../php/supabase.php';

$isDoubleBooked = false;

// 1. Check Supabase
try {
    if (function_exists('supabaseSelect')) {
        $existingChecks = supabaseSelect('table_bookings', [
            'restaurant_name' => 'eq.' . $restaurant_name,
            'booking_date'    => 'eq.' . $booking_date,
            'booking_time'    => 'eq.' . $booking_time,
            'table_type'      => 'eq.' . $table_selected,
            'status'          => 'in.(pending,confirmed)',
        ], 'id,status', null, 1);

        if (!empty($existingChecks['data'])) {
            $isDoubleBooked = true;
        }
    }
} catch (Throwable $e) {}

// 2. Check Local JSON fallback
if (!$isDoubleBooked) {
    $localFile = __DIR__ . '/../php/data/bookings_data.json';
    if (file_exists($localFile)) {
        $localExisting = json_decode(file_get_contents($localFile), true) ?: [];
        foreach ($localExisting as $b) {
            if (
                ($b['restaurant_name'] ?? '') === $restaurant_name &&
                ($b['booking_date'] ?? '') === $booking_date &&
                ($b['booking_time'] ?? '') === $booking_time &&
                ($b['table_type'] ?? '') === $table_selected &&
                in_array($b['status'] ?? '', ['pending', 'confirmed'], true)
            ) {
                $isDoubleBooked = true;
                break;
            }
        }
    }
}

if ($isDoubleBooked) {
    echo json_encode([
        'success' => false,
        'message' => 'This table is already reserved for the selected date and time. Please choose another time slot or table.',
        'code'    => 'DOUBLE_BOOKING'
    ]);
    exit;
}

$nowStr = date('c');

$bookingPayload = [
    'id'               => $booking_id,
    'booking_id'       => $booking_id,
    'booking_type'     => $booking_type,
    'restaurant_name'  => $restaurant_name,
    'restaurant_id'    => $restaurant_id ?: null,
    'user_id'          => $user_id ?: null,
    'customer_name'    => $customer_name,
    'customer_phone'   => $customer_phone,
    'customer_email'   => $customer_email,
    'booking_date'     => $booking_date,
    'booking_time'     => $booking_time,
    'guests'           => $guests_raw,
    'guest_count'      => $guest_count,
    'table_type'       => $table_selected,
    'seats'            => $seats,
    'special_requests' => $special_requests,
    'status'           => 'pending', // INITIAL STATUS IS ALWAYS PENDING
    'rejection_reason' => null,
    'rejected_at'      => null,
    'confirmed_at'     => null,
    'created_at'       => $nowStr,
    'updated_at'       => $nowStr,
];

// ── 1. Save to Supabase ───────────────────────────────────────
$sbSuccess = false;
try {
    if (function_exists('supabaseSaveTableBooking')) {
        $sbResult  = supabaseSaveTableBooking($bookingPayload);
        $sbSuccess = (bool)($sbResult['success'] ?? false);
    }
} catch (Throwable $e) {}

// ── 2. Save to local JSON store (always, as backup) ──────────
$localSaved = false;
try {
    $localDir  = __DIR__ . '/../php/data';
    if (!is_dir($localDir)) {
        @mkdir($localDir, 0777, true);
    }
    $localFile = $localDir . '/bookings_data.json';
    $existing  = [];
    if (file_exists($localFile)) {
        $existing = json_decode(file_get_contents($localFile), true) ?: [];
    }

    $found = false;
    foreach ($existing as &$b) {
        if (($b['booking_id'] ?? '') === $booking_id) {
            $b     = array_merge($b, $bookingPayload);
            $found = true;
            break;
        }
    }
    unset($b);
    if (!$found) {
        $existing[] = $bookingPayload;
    }
    $localSaved = (file_put_contents($localFile, json_encode(array_values($existing), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) !== false);
} catch (Throwable $e) {}

$overallSuccess = $sbSuccess || $localSaved;

echo json_encode([
    'success'        => $overallSuccess,
    'message'        => $overallSuccess
        ? 'Table booking submitted! Status: Pending restaurant confirmation.'
        : 'Booking could not be saved. Please try again.',
    'booking_id'     => $booking_id,
    'status'         => 'pending',
    'booking'        => $bookingPayload,
    'supabase_saved' => $sbSuccess,
    'local_saved'    => $localSaved,
]);
