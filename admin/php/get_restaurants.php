<?php
header('Content-Type: application/json');
require_once __DIR__.'/admin_auth.php';
requireLogin();
require_once __DIR__.'/../../php/db.php';

$search = trim($_GET['search'] ?? '');
$where  = '';
if ($search) {
    $s     = mysqli_real_escape_string($conn, $search);
    $where = "WHERE r.name LIKE '%$s%' OR r.city LIKE '%$s%' OR r.cuisine_type LIKE '%$s%'";
}

$sql = "SELECT r.*,
        (SELECT COUNT(*) FROM orders WHERE restaurant_id=r.id) as total_orders,
        (SELECT COUNT(*) FROM orders WHERE restaurant_id=r.id AND status='delivered') as delivered_orders,
        (SELECT COALESCE(SUM(gross_amount),0) FROM restaurant_earnings WHERE restaurant_id=r.id) as total_earnings
        FROM restaurants r $where ORDER BY r.created_at DESC";

$result      = mysqli_query($conn, $sql);
$restaurants = [];
while ($row = mysqli_fetch_assoc($result)) {
    unset($row['password_hash']);
    $restaurants[] = $row;
}

echo json_encode(['success' => true, 'data' => $restaurants]);
mysqli_close($conn);
?>
