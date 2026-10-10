<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');
session_start();
require_once __DIR__.'/db.php';

$data     = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$email    = trim($data['email']    ?? '');
$password = $data['password'] ?? '';

if (!$email || !$password) {
    echo json_encode(['success'=>false,'message'=>'Email aur password daalo']); exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE (email=? OR phone=?) AND is_active=1 LIMIT 1");
mysqli_stmt_bind_param($stmt, 'ss', $email, $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    echo json_encode(['success'=>false,'message'=>'Account nahi mila. Pehle signup karo.']); exit;
}

$user = mysqli_fetch_assoc($result);

if (!password_verify($password, $user['password_hash'])) {
    echo json_encode(['success'=>false,'message'=>'Password galat hai']); exit;
}

// PHP Session mein user store karo — no localStorage needed
$_SESSION['user'] = [
    'id'    => $user['id'],
    'name'  => trim($user['first_name'].' '.$user['last_name']),
    'email' => $user['email'],
    'phone' => $user['phone'],
    'city'  => $user['city'] ?? '',
];

echo json_encode([
    'success' => true,
    'message' => 'Login successful!',
    'user'    => $_SESSION['user'],
]);
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
