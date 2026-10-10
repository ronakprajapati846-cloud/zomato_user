<?php
header('Content-Type: application/json');
require_once __DIR__.'/admin_auth.php';
requireLogin();
require_once __DIR__.'/../../php/db.php';

$search = trim($_GET['search'] ?? '');
$where  = '';
if ($search) {
    $s     = mysqli_real_escape_string($conn, $search);
    $where = "WHERE first_name LIKE '%$s%' OR last_name LIKE '%$s%' OR email LIKE '%$s%' OR phone LIKE '%$s%'";
}

$sql    = "SELECT u.*, (SELECT COUNT(*) FROM orders WHERE user_id=u.id) as total_orders,
           (SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE user_id=u.id AND status='delivered') as total_spent
           FROM users u $where ORDER BY u.created_at DESC";
$result = mysqli_query($conn, $sql);
$users  = [];
while ($row = mysqli_fetch_assoc($result)) {
    unset($row['password_hash']); // never expose password
    $users[] = $row;
}

echo json_encode(['success' => true, 'data' => $users]);
mysqli_close($conn);
?>
