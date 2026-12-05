<?php
// get_session_user.php — Check if user is logged in
// Works with both PHP session (legacy) and the JS-set session (Supabase Auth)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');

session_start();

// PHP session set? (legacy / restaurant panel)
if (!empty($_SESSION['user'])) {
    echo json_encode(['success' => true, 'user' => $_SESSION['user']]);
    exit;
}

// JS can POST user data here after Supabase login to create a PHP session
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = json_decode(file_get_contents('php://input'), true) ?: [];
    if (!empty($body['id']) && !empty($body['email'])) {
        $_SESSION['user'] = [
            'id'    => $body['id']    ?? '',
            'name'  => $body['name']  ?? '',
            'email' => $body['email'] ?? '',
            'phone' => $body['phone'] ?? '',
            'city'  => $body['city']  ?? '',
        ];
        echo json_encode(['success' => true, 'user' => $_SESSION['user']]);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Not logged in']);
