<?php
// admin/php/save_restaurant.php — Add or edit a restaurant from Admin panel
header('Content-Type: application/json');
require_once __DIR__ . '/admin_auth.php';
requireLogin();
require_once __DIR__ . '/../../php/local_store.php';

$data = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$id           = trim($data['id'] ?? '');
$name         = trim($data['name'] ?? '');
$owner_name   = trim($data['owner_name'] ?? '');
$email        = trim(strtolower($data['email'] ?? ''));
$phone        = preg_replace('/\D/', '', $data['phone'] ?? '');
$city         = trim($data['city'] ?? '');
$address      = trim($data['address'] ?? '');
$cuisine_type = trim($data['cuisine_type'] ?? '');
$is_open      = isset($data['is_open']) ? (int)$data['is_open'] : 1;
$is_active    = isset($data['is_active']) ? (int)$data['is_active'] : 1;
$rating       = (float)($data['rating'] ?? 4.0);
$password     = trim($data['password'] ?? '');

if (!$name) {
    echo json_encode(['success' => false, 'message' => 'Restaurant name is required.']);
    exit;
}

$restaurant = [
    'id'           => $id ?: ('rest_' . uniqid()),
    'name'         => $name,
    'owner_name'   => $owner_name,
    'email'        => $email,
    'phone'        => $phone,
    'city'         => $city,
    'address'      => $address,
    'cuisine_type' => $cuisine_type,
    'is_open'      => $is_open,
    'is_active'    => $is_active,
    'rating'       => $rating,
];

// Only store password_hash if new password provided
if ($password !== '') {
    $restaurant['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
}

$ok = localSaveRestaurant($restaurant);

// Also try Supabase sync
if ($ok) {
    try {
        require_once __DIR__ . '/../../php/supabase.php';
        if (function_exists('supabaseUpsert')) {
            supabaseUpsert('restaurants', $restaurant, 'id');
        }
    } catch (Throwable $e) {}
}

echo json_encode([
    'success' => $ok,
    'message' => $ok ? 'Restaurant saved successfully.' : 'Failed to save restaurant.',
    'data'    => $restaurant,
]);

