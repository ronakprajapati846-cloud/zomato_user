<?php
// restaurant-order/php/update_profile.php — Update restaurant profile in Supabase
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

session_start();
require_once __DIR__ . '/../../php/supabase.php';

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true) ?: $_POST;

$name    = trim($data['restaurantName'] ?? $data['name'] ?? '');
$owner   = trim($data['ownerName'] ?? $data['owner_name'] ?? '');
$phone   = trim($data['phone'] ?? '');
$email   = trim($data['email'] ?? '');
$address = trim($data['address'] ?? '');
$cuisine = trim($data['cuisineTags'] ?? $data['cuisine_type'] ?? '');
$isOpen  = isset($data['isOpen']) ? (bool)$data['isOpen'] : true;
$id      = trim($data['id'] ?? ($_SESSION['restaurant']['id'] ?? 'demo_pizza_palace'));

if (!$name) {
    echo json_encode(['success' => false, 'message' => 'Restaurant name is required']);
    exit;
}

$payload = [
    'id'           => $id,
    'name'         => $name,
    'owner_name'   => $owner,
    'phone'        => $phone,
    'email'        => $email,
    'address'      => $address,
    'cuisine_type' => $cuisine,
    'is_open'      => $isOpen,
    'updated_at'   => date('c'),
];

$res = supabaseUpsert('restaurants', $payload, 'id');

if ($res['success']) {
    $_SESSION['restaurant'] = array_merge($_SESSION['restaurant'] ?? [], $payload);
    echo json_encode(['success' => true, 'message' => 'Profile saved in Supabase', 'data' => $payload]);
} else {
    echo json_encode(['success' => false, 'message' => 'Could not save profile: ' . ($res['error'] ?? '')]);
}
