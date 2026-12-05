<?php
// admin/php/save_user.php — Add or edit a user from Admin panel
header('Content-Type: application/json');
require_once __DIR__ . '/admin_auth.php';
requireLogin();
require_once __DIR__ . '/../../php/local_store.php';

$data = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$id         = trim($data['id'] ?? '');
$first_name = trim($data['first_name'] ?? $data['name'] ?? '');
$last_name  = trim($data['last_name'] ?? '');
$email      = trim(strtolower($data['email'] ?? ''));
$phone      = preg_replace('/\D/', '', $data['phone'] ?? '');
$city       = trim($data['city'] ?? '');
$is_active  = isset($data['is_active']) ? (int)$data['is_active'] : 1;

if (!$first_name && !$email && !$phone) {
    echo json_encode(['success' => false, 'message' => 'Name, email or phone required.']);
    exit;
}

$user = [
    'id'         => $id ?: ('usr_' . uniqid()),
    'first_name' => $first_name,
    'last_name'  => $last_name,
    'name'       => trim("$first_name $last_name"),
    'email'      => $email,
    'phone'      => $phone,
    'city'       => $city,
    'is_active'  => $is_active,
];

$ok = localSaveUser($user);

// Also try Supabase sync
if ($ok) {
    try {
        require_once __DIR__ . '/../../php/supabase.php';
        if (function_exists('supabaseUpsert')) {
            supabaseUpsert('users', $user, 'id');
        }
    } catch (Throwable $e) {}
}

echo json_encode([
    'success' => $ok,
    'message' => $ok ? 'User saved successfully.' : 'Failed to save user.',
    'data'    => $user,
]);

