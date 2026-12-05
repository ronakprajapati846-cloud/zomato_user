<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123'); // Change in production!
define('ADMIN_NAME', 'Super Admin');
define('ADMIN_ROLE', 'Administrator');

function getAdminProfileDataFile(): string {
    return dirname(__DIR__, 2) . '/php/data/admin_profile.json';
}

function getAdminImagesDir(): string {
    return dirname(__DIR__, 2) . '/images';
}

function detectDiskAvatar(): string {
    $imagesDir = getAdminImagesDir();
    foreach (['jpeg', 'jpg', 'png', 'webp', 'gif'] as $ext) {
        $file = $imagesDir . '/admin_avatar.' . $ext;
        if (file_exists($file) && filesize($file) > 0) {
            return '../images/admin_avatar.' . $ext;
        }
    }
    return '';
}

function getAdminProfile(): array {
    $dataFile = getAdminProfileDataFile();
    $profile = [
        'username' => ADMIN_USER,
        'name'     => ADMIN_NAME,
        'email'    => 'admin@cravingo.com',
        'role'     => ADMIN_ROLE,
        'avatar'   => ''
    ];

    if (file_exists($dataFile)) {
        $saved = json_decode(@file_get_contents($dataFile), true);
        if (is_array($saved)) {
            $profile = array_merge($profile, $saved);
        }
    }

    // If avatar in profile is empty, or points to missing file, detect from disk
    $detected = detectDiskAvatar();
    if (empty($profile['avatar']) && $detected) {
        $profile['avatar'] = $detected;
        saveAdminProfile($profile);
    } elseif (!empty($profile['avatar'])) {
        $cleanPath = preg_replace('/\?.*$/', '', $profile['avatar']);
        $fullPath = dirname(__DIR__, 2) . '/' . ltrim(str_replace('../', '', $cleanPath), '/');
        if (!file_exists($fullPath) && $detected) {
            $profile['avatar'] = $detected;
            saveAdminProfile($profile);
        }
    }

    return $profile;
}

function saveAdminProfile(array $data): array {
    $dataFile = getAdminProfileDataFile();
    $dir = dirname($dataFile);
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    $current = [
        'username' => ADMIN_USER,
        'name'     => ADMIN_NAME,
        'email'    => 'admin@cravingo.com',
        'role'     => ADMIN_ROLE,
        'avatar'   => ''
    ];
    if (file_exists($dataFile)) {
        $saved = json_decode(@file_get_contents($dataFile), true);
        if (is_array($saved)) {
            $current = array_merge($current, $saved);
        }
    }

    $updated = array_merge($current, $data, ['updated_at' => date('c')]);
    @file_put_contents($dataFile, json_encode($updated, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    return $updated;
}

function getAdminAvatarUrl(): string {
    $profile = getAdminProfile();
    $avatar = $profile['avatar'] ?? '';
    if (!$avatar) {
        $avatar = detectDiskAvatar();
    }
    if (!$avatar) {
        return '';
    }
    $cleanPath = preg_replace('/\?.*$/', '', $avatar);
    $fullPath = dirname(__DIR__, 2) . '/' . ltrim(str_replace('../', '', $cleanPath), '/');
    if (file_exists($fullPath)) {
        return $cleanPath . '?v=' . filemtime($fullPath);
    }
    return $avatar;
}

define('ADMIN_AVATAR', getAdminAvatarUrl());

function isLoggedIn(): bool {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ../index.php');
        exit;
    }
}

// Always ensure profile and avatar are synced into session
$syncedProfile = getAdminProfile();
if (empty($_SESSION['admin_name'])) {
    $_SESSION['admin_name'] = $syncedProfile['name'];
}
if (empty($_SESSION['admin_email'])) {
    $_SESSION['admin_email'] = $syncedProfile['email'];
}
if (empty($_SESSION['admin_role'])) {
    $_SESSION['admin_role'] = $syncedProfile['role'];
}
$syncedAvatar = getAdminAvatarUrl();
if ($syncedAvatar) {
    $_SESSION['admin_avatar'] = $syncedAvatar;
}
?>
