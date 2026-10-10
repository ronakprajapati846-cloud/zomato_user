<?php
header('Content-Type: application/json');
require_once __DIR__.'/admin_auth.php';
requireLogin();
require_once __DIR__.'/../../php/db.php';

$status = trim($_GET['status'] ?? '');
$search = trim($_GET['search'] ?? '');

$where = [];
if ($status) $where[] = "o.status = '".mysqli_real_escape_string($conn, $status)."'";
if ($search) {
    $s = mysqli_real_escape_string($conn, $search);
    $where[] = "(o.order_code LIKE '%$s%' OR o.customer_name LIKE '%$s%' OR o.customer_phone LIKE '%$s%')";
}
$whereSQL = $where ? 'WHERE '.implode(' AND ', $where) : '';

$sql = "SELECT o.*, 
        r.name as restaurant_name,
        rd.first_name as rider_first, rd.last_name as rider_last
        FROM orders o
        LEFT JOIN restaurants r  ON o.restaurant_id = r.id
        LEFT JOIN riders rd      ON o.rider_id = rd.id
        $whereSQL
        ORDER BY o.placed_at DESC";

$result = mysqli_query($conn, $sql);
$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Get order items
    $items_res = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = ".$row['id']);
    $row['items'] = [];
    while ($item = mysqli_fetch_assoc($items_res)) {
        $row['items'][] = $item;
    }
    $orders[] = $row;
}

echo json_encode(['success' => true, 'data' => $orders]);
mysqli_close($conn);
?>
