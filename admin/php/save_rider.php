<?php
// admin/php/save_rider.php — Add or edit a rider from Admin panel
header('Content-Type: application/json');
require_once __DIR__ . '/admin_auth.php';
requireLogin();
require_once __DIR__ . '/../../php/local_store.php';

$data = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$id             = trim($data['id'] ?? '');
$first_name     = trim($data['first_name'] ?? '');
$last_name      = trim($data['last_name'] ?? '');
$phone          = preg_replace('/\D/', '', $data['phone'] ?? '');
$email          = trim(strtolower($data['email'] ?? ''));
$city           = trim($data['city'] ?? '');
$vehicle_type   = trim($data['vehicle_type'] ?? '');
$vehicle_number = strtoupper(trim($data['vehicle_number'] ?? ''));
$is_online      = isset($data['is_online']) ? (int)$data['is_online'] : 0;
$is_active      = isset($data['is_active']) ? (int)$data['is_active'] : 1;
$is_verified    = isset($data['is_verified']) ? (int)$data['is_verified'] : 0;
$rating         = (float)($data['rating'] ?? 0.0);
$password       = trim($data['password'] ?? '');

if (!$first_name || !$phone) {
    echo json_encode(['success' => false, 'message' => 'Rider name and phone are required.']);
    exit;
}

$rider = [
    'id'             => $id ?: ('rider_' . uniqid()),
    'first_name'     => $first_name,
    'last_name'      => $last_name,
    'phone'          => $phone,
    'email'          => $email,
    'city'           => $city,
    'vehicle_type'   => $vehicle_type,
    'vehicle_number' => $vehicle_number,
    'is_online'      => $is_online,
    'is_active'      => $is_active,
    'is_verified'    => $is_verified,
    'rating'         => $rating,
    'active_orders'  => 0,
    'completed_deliveries' => 0,
    'source'         => 'admin',
];

if ($password !== '') {
    $rider['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
}

$ok = localSaveRider($rider);

// Also try Supabase sync
if ($ok) {
    try {
        require_once __DIR__ . '/../../php/supabase.php';
        if (function_exists('supabaseUpsert')) {
            supabaseUpsert('riders', $rider, 'id');
        }
    } catch (Throwable $e) {}
}

echo json_encode([
    'success' => $ok,
    'message' => $ok ? 'Rider saved successfully.' : 'Failed to save rider.',
    'data'    => $rider,
]);

