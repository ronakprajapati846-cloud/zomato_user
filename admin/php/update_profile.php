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

$currentProfile = getAdminProfile();
$avatarPath = $currentProfile['avatar'] ?? '';

// Handle photo upload
if (!empty($_FILES['profile_photo']['name'])) {
    $file     = $_FILES['profile_photo'];
    $allowed  = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxBytes = 5 * 1024 * 1024; // 5 MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Upload error code: ' . $file['error']]);
        exit;
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $validExts = ['jpeg', 'jpg', 'png', 'gif', 'webp'];
    if (!in_array($ext, $validExts)) {
        echo json_encode(['success' => false, 'message' => 'Only JPG, PNG, GIF, or WEBP images are allowed.']);
        exit;
    }
    if ($file['size'] > $maxBytes) {
        echo json_encode(['success' => false, 'message' => 'File too large. Maximum 5 MB allowed.']);
        exit;
    }

    $imagesDir = getAdminImagesDir();
    if (!is_dir($imagesDir)) {
        @mkdir($imagesDir, 0777, true);
    }

    // Clean up any other existing admin_avatar extensions so we don't have orphan files
    foreach ($validExts as $oldExt) {
        $oldFile = $imagesDir . '/admin_avatar.' . $oldExt;
        if (file_exists($oldFile)) {
            @unlink($oldFile);
        }
    }

    $savePath = $imagesDir . '/admin_avatar.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $savePath)) {
        echo json_encode(['success' => false, 'message' => 'Could not save uploaded file.']);
        exit;
    }
    $avatarPath = '../images/admin_avatar.' . $ext;
}

// Save persistently to admin_profile.json
$saved = saveAdminProfile([
    'name'   => $name,
    'email'  => $email,
    'avatar' => $avatarPath
]);

$avatarUrlWithVersion = getAdminAvatarUrl();

// Update session
$_SESSION['admin_name']   = $name;
$_SESSION['admin_email']  = $email;
$_SESSION['admin_avatar'] = $avatarUrlWithVersion;

echo json_encode([
    'success' => true,
    'message' => 'Profile updated successfully.',
    'name'    => $name,
    'email'   => $email,
    'avatar'  => $avatarUrlWithVersion
]);
?>
