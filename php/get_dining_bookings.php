<?php
// php/get_dining_bookings.php — Fetch dining bookings from Supabase
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/supabase.php';

$phone   = trim($_GET['phone']   ?? '');
$user_id = trim($_GET['user_id'] ?? '');

if (!$phone && !$user_id) {
    echo json_encode(['success' => true, 'bookings' => []]);
    exit;
}

$bookings = supabaseGetDiningBookings($phone, $user_id);

echo json_encode([
    'success'  => true,
    'source'   => 'supabase',
    'bookings' => $bookings,
]);
