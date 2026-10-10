<?php
session_start();
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123'); // Change in production!
define('ADMIN_NAME', 'Super Admin');
define('ADMIN_ROLE', 'Administrator');
define('ADMIN_AVATAR', '');

function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../index.php');
        exit;
    }
}
?>
