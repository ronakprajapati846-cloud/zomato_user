<?php
header('Content-Type: application/json');
require_once __DIR__.'/admin_auth.php';
requireLogin();
require_once __DIR__.'/../../php/db.php';

$total  = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM riders WHERE is_active=1"))['c'];
$online = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM riders WHERE is_online=1 AND is_active=1"))['c'];
$offline= (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM riders WHERE is_online=0 AND is_active=1"))['c'];
$busy   = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT rider_id) as c FROM orders WHERE status IN ('rider_accepted','picked_up') AND rider_id IS NOT NULL"))['c'];
$active = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE status IN ('rider_accepted','picked_up')"))['c'];
$done   = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE status='delivered'"))['c'];

echo json_encode(['success' => true, 'data' => [
    'total_riders'        => $total,
    'online_riders'       => $online,
    'offline_riders'      => $offline,
    'busy_riders'         => $busy,
    'active_deliveries'   => $active,
    'completed_deliveries'=> $done,
    'last_updated'        => date('H:i:s')
]]);
mysqli_close($conn);
?>
