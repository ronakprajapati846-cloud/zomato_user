<?php
header('Content-Type: application/json');
require_once __DIR__ . '/admin_auth.php';
requireLogin();

// Accept POST: name, email, optional profile_photo upload
$name  = trim($_POST['name']  ?? '');
$email = trim($_POST['email'] ?? '');

// Validate name
if ($name === '') {
    echo json_encode(['success' => false, 'message' => 'Name cannot be empty.']);
    exit;
}

// Validate email (optional)
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

$avatarPath = $_SESSION['admin_avatar'] ?? '';

// Handle photo upload
if (!empty($_FILES['profile_photo']['name'])) {
    $file     = $_FILES['profile_photo'];
    $allowed  = ['image/jpeg', 'image/png', 'image/gif'];
    $maxBytes = 2 * 1024 * 1024; // 2 MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Upload error code: ' . $file['error']]);
        exit;
    }
    if (!in_array($file['type'], $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Only JPG, PNG, or GIF images are allowed.']);
        exit;
    }
    if ($file['size'] > $maxBytes) {
        echo json_encode(['success' => false, 'message' => 'File too large. Maximum 2 MB allowed.']);
        exit;
    }

    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $savePath = __DIR__ . '/../../images/admin_avatar.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $savePath)) {
        echo json_encode(['success' => false, 'message' => 'Could not save uploaded file.']);
        exit;
    }
    $avatarPath = '../images/admin_avatar.' . $ext;
}

// Update session
$_SESSION['admin_name']   = $name;
$_SESSION['admin_email']  = $email;
$_SESSION['admin_avatar'] = $avatarPath;

echo json_encode(['success' => true, 'message' => 'Profile updated.', 'avatar' => $avatarPath]);
?>
