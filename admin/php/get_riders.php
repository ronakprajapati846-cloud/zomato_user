<?php
header('Content-Type: application/json');
require_once __DIR__.'/admin_auth.php';
requireLogin();
require_once __DIR__.'/../../php/db.php';

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');

$conditions = [];

if ($search) {
    $s = mysqli_real_escape_string($conn, $search);
    $conditions[] = "(r.first_name LIKE '%$s%' OR r.last_name LIKE '%$s%' OR r.email LIKE '%$s%' OR r.phone LIKE '%$s%')";
}

if ($status === 'online') {
    $conditions[] = "r.is_online = 1";
} elseif ($status === 'offline') {
    $conditions[] = "r.is_online = 0";
} elseif ($status === 'busy') {
    $conditions[] = "r.id IN (SELECT DISTINCT rider_id FROM orders WHERE status IN ('rider_accepted','picked_up') AND rider_id IS NOT NULL)";
}

$where = count($conditions) > 0 ? 'WHERE ' . implode(' AND ', $conditions) : '';

$sql = "SELECT r.*,
        (SELECT COUNT(*) FROM orders WHERE rider_id=r.id) as total_deliveries,
        (SELECT COUNT(*) FROM orders WHERE rider_id=r.id AND status='delivered') as completed_deliveries,
        (SELECT COALESCE(SUM(base_earning),0) FROM rider_earnings WHERE rider_id=r.id) as total_earnings,
        (SELECT COUNT(*) FROM orders WHERE rider_id=r.id AND status IN ('rider_accepted','picked_up')) as active_orders
        FROM riders r $where ORDER BY r.created_at DESC";

$result = mysqli_query($conn, $sql);
$riders = [];
while ($row = mysqli_fetch_assoc($result)) {
    unset($row['password_hash']);
    unset($row['aadhaar_number']);
    unset($row['pan_number']);
    unset($row['bank_account_number']);
    unset($row['bank_ifsc']);
    $riders[] = $row;
}

echo json_encode(['success' => true, 'data' => $riders]);
mysqli_close($conn);
?>
