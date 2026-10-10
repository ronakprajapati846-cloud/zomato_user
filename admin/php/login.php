<?php
header('Content-Type: application/json');
require_once __DIR__.'/admin_auth.php';

$data     = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';

if ($username === ADMIN_USER && $password === ADMIN_PASS) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_name']      = ADMIN_NAME;
    $_SESSION['admin_role']      = ADMIN_ROLE;
    $_SESSION['admin_avatar']    = ADMIN_AVATAR;
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
}
?>
