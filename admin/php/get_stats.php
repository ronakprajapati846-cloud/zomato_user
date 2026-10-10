<?php
header('Content-Type: application/json');
require_once __DIR__.'/admin_auth.php';
requireLogin();
require_once __DIR__.'/../../php/db.php';

$stats = [];

// Total counts
$stats['total_orders']      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders"))['c'];
$stats['total_users']       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users"))['c'];
$stats['total_restaurants'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM restaurants"))['c'];
$stats['total_riders']      = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM riders WHERE is_active=1"))['c'];

// Revenue
$rev = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_amount),0) as r FROM orders WHERE status='delivered'"));
$stats['total_revenue'] = number_format($rev['r'], 2);

// Orders by status
$statusRes = mysqli_query($conn, "SELECT status, COUNT(*) as c FROM orders GROUP BY status");
$stats['orders_by_status'] = [];
while ($row = mysqli_fetch_assoc($statusRes)) {
    $stats['orders_by_status'][$row['status']] = $row['c'];
}

// Recent 5 orders
$recentRes = mysqli_query($conn, "SELECT o.*, r.name as restaurant_name 
    FROM orders o 
    LEFT JOIN restaurants r ON o.restaurant_id = r.id 
    ORDER BY o.placed_at DESC LIMIT 5");
$stats['recent_orders'] = [];
while ($row = mysqli_fetch_assoc($recentRes)) {
    $stats['recent_orders'][] = $row;
}

// Rider fleet stats
$stats['online_riders']          = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM riders WHERE is_online=1 AND is_active=1"))['c'];
$stats['offline_riders']         = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM riders WHERE is_online=0 AND is_active=1"))['c'];
$stats['busy_riders']            = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT rider_id) as c FROM orders WHERE status IN ('rider_accepted','picked_up') AND rider_id IS NOT NULL"))['c'];
$stats['active_deliveries']      = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE status IN ('rider_accepted','picked_up')"))['c'];
$stats['completed_deliveries']   = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE status='delivered'"))['c'];

echo json_encode(['success' => true, 'data' => $stats]);
mysqli_close($conn);
?>
