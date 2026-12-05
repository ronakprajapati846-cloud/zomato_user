<?php
header('Content-Type: application/json');
require_once __DIR__ . '/admin_auth.php';

$data     = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';

if ($username === ADMIN_USER && $password === ADMIN_PASS) {
    $profile = getAdminProfile();
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_name']      = $profile['name'];
    $_SESSION['admin_role']      = $profile['role'];
    $_SESSION['admin_email']     = $profile['email'] ?? 'admin@cravingo.com';
    $_SESSION['admin_avatar']    = getAdminAvatarUrl();

    // Save dedicated log to Supabase admin_login table
    try {
        require_once __DIR__ . '/../../php/supabase.php';
        $loginId = 'ADM_' . date('YmdHis') . '_' . rand(100, 999);
        supabaseInsert('admin_login', [
            'id'           => $loginId,
            'username'     => $username,
            'admin_name'   => $profile['name'],
            'role'         => $profile['role'],
            'ip_address'   => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            'user_agent'   => substr($_SERVER['HTTP_USER_AGENT'] ?? 'Browser', 0, 255),
            'status'       => 'success',
            'logged_in_at' => date('c'),
            'created_at'   => date('c')
        ]);
    } catch (Throwable $e) {}

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
}
?>
