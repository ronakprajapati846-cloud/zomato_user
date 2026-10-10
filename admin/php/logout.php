<?php
require_once __DIR__.'/admin_auth.php';
session_destroy();
header('Location: ../index.php');
exit;
?>
