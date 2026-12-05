<?php
// process_dining_booking.php — Save dining reservation to Supabase (PostgreSQL)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require_once __DIR__ . '/../php/supabase.php';

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true) ?: ($_POST ?: []);

$booking_code       = trim($data['booking_code'] ?? ('DINE' . time() . rand(10, 99)));
$restaurant_name    = trim($data['restaurant_name'] ?? ($data['restaurant'] ?? 'The Gourmet Terrace'));
$customer_name      = trim($data['customer_name']  ?? ($data['name']  ?? ''));
$customer_phone     = trim($data['customer_phone'] ?? ($data['phone'] ?? ''));
$customer_email     = trim($data['customer_email'] ?? ($data['email'] ?? ''));
$booking_date       = trim($data['booking_date']   ?? ($data['date']  ?? date('Y-m-d')));
$booking_time       = trim($data['booking_time']   ?? ($data['time']  ?? '7:00 PM'));
$guests             = trim($data['guests']           ?? '2 Guests');
$seating_preference = trim($data['seating_preference'] ?? 'Standard');
$special_request    = trim($data['special_request'] ?? '');
$user_id            = trim($data['user_id'] ?? '');
$status             = 'confirmed';

if (!$customer_name || !$customer_phone || !$restaurant_name) {
    echo json_encode(['success' => false, 'message' => 'Please provide customer name, phone and restaurant.']);
    exit;
}

// ── Build booking payload ────────────────────────────────────────
$bookingPayload = [
    'id'                 => $booking_code,
    'booking_code'       => $booking_code,
    'restaurant_name'    => $restaurant_name,
    'user_id'            => $user_id ?: null,
    'customer_name'      => $customer_name,
    'customer_phone'     => $customer_phone,
    'customer_email'     => $customer_email,
    'booking_date'       => $booking_date,
    'booking_time'       => $booking_time,
    'guests'             => $guests,
    'seating_preference' => $seating_preference,
    'special_request'    => $special_request,
    'status'             => $status,
    'created_at'         => date('c'),
    'updated_at'         => date('c'),
];

// ── Save to Supabase ─────────────────────────────────────────────
$sbSuccess = false;
try {
    $sbRes = supabaseSaveDiningBooking($bookingPayload);
    $sbSuccess = !empty($sbRes['success']);
} catch (Throwable $e) {}

// Backup to local JSON store
$localFile = __DIR__ . '/../php/data/bookings_data.json';
try {
    $existing = [];
    if (file_exists($localFile)) {
        $existing = json_decode(file_get_contents($localFile), true) ?: [];
    }
    $existing[] = $bookingPayload;
    @file_put_contents($localFile, json_encode(array_values($existing), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
} catch (Throwable $e) {}

echo json_encode([
    'success'        => true,
    'message'        => 'Dining reservation confirmed and stored!',
    'booking_code'   => $booking_code,
    'id'             => $booking_code,
    'supabase_saved' => $sbSuccess,
]);
