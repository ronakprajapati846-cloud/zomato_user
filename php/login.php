<?php
/**
 * php/login.php
 *
 * NOTE: Authentication is now handled client-side via Supabase JS SDK.
 * This endpoint is kept as a session-sync helper:
 * after Supabase JS login succeeds, the frontend can POST user data
 * here to create a PHP session (used by server-rendered pages).
 */
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

session_start();

$data  = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$email = trim(strtolower($data['email'] ?? ''));
$id    = trim($data['id'] ?? $data['uid'] ?? '');
$name  = trim($data['name'] ?? '');
$phone = trim($data['phone'] ?? '');
$city  = trim($data['city'] ?? '');

// If caller sends a valid session token (id + email), create PHP session
if ($id && $email) {
    $_SESSION['user'] = [
        'id'    => $id,
        'name'  => $name  ?: explode('@', $email)[0],
        'email' => $email,
        'phone' => $phone,
        'city'  => $city,
    ];
    echo json_encode(['success' => true, 'message' => 'Session set.', 'user' => $_SESSION['user']]);
    exit;
}

// If only email+password posted (old flow) — can't verify server-side (Supabase unreachable from PHP)
// Return a helpful message pointing to client-side auth
if ($email && isset($data['password'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Server-side auth is disabled. Login is handled via Supabase JS SDK in the browser. If you see this, contact the developer.',
        'hint'    => 'Use cravingo-login.php directly.',
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Email required.']);
