<?php
/**
 * php/register.php
 *
 * NOTE: Registration is now handled client-side via Supabase JS SDK.
 * This endpoint accepts a POST from the JS after successful Supabase signUp
 * to create a PHP session AND save user to local JSON store (for admin panel).
 */
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

session_start();
require_once __DIR__ . '/local_store.php';

$data  = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$id    = trim($data['id'] ?? $data['uid'] ?? '');
$name  = trim($data['name']  ?? '');
$email = trim(strtolower($data['email'] ?? ''));
$phone = preg_replace('/[^0-9]/', '', $data['phone'] ?? '');

// If valid user data posted after Supabase signup, create PHP session
if ($id && $email) {
    $nameParts  = explode(' ', $name, 2);
    $first_name = $nameParts[0] ?? ($name ?: explode('@', $email)[0]);
    $last_name  = $nameParts[1] ?? '';

    $_SESSION['user'] = [
        'id'    => $id,
        'name'  => $name ?: $first_name,
        'email' => $email,
        'phone' => $phone,
        'city'  => '',
    ];

    // Save to local JSON store (so admin panel shows it)
    localSaveUser([
        'id'         => $id,
        'first_name' => $first_name,
        'last_name'  => $last_name,
        'name'       => $name ?: $first_name,
        'email'      => $email,
        'phone'      => $phone,
        'city'       => '',
        'is_active'  => 1,
    ]);

    // Also try Supabase sync
    $supabaseFile = __DIR__ . '/supabase.php';
    if (is_file($supabaseFile)) {
        require_once $supabaseFile;
        if (function_exists('supabaseSaveUser')) {
            supabaseSaveUser($_SESSION['user']);
        }
    }

    echo json_encode(['success' => true, 'message' => 'Session created.', 'user' => $_SESSION['user']]);
    exit;
}

// Old flow fallback
echo json_encode([
    'success' => false,
    'message' => 'Registration is handled via Supabase JS SDK in the browser. Please use the signup page directly.',
]);
