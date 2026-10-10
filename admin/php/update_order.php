<?php
header('Content-Type: application/json');
require_once __DIR__.'/admin_auth.php';
requireLogin();
require_once __DIR__.'/../../php/db.php';

$data       = json_decode(file_get_contents('php://input'), true);
$order_id   = intval($data['order_id'] ?? 0);
$status     = trim($data['status'] ?? '');

$allowed = ['pending','hotel_accepted','preparing','ready','rider_accepted','picked_up','delivered','rejected','cancelled'];
if (!$order_id || !in_array($status, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']); exit;
}

$extra = '';
if ($status === 'hotel_accepted') $extra = ", accepted_at=NOW()";
if ($status === 'preparing')      $extra = ", preparing_at=NOW()";
if ($status === 'ready')          $extra = ", ready_at=NOW(), hotel_ready=1";
if ($status === 'picked_up')      $extra = ", picked_at=NOW()";
if ($status === 'delivered')      $extra = ", delivered_at=NOW()";

$sql = "UPDATE orders SET status='".mysqli_real_escape_string($conn,$status)."'$extra WHERE id=$order_id";

if (mysqli_query($conn, $sql)) {
    // ── Sync to Cloud Firestore & Firebase ───────────────────
    $fsSynced = false;
    $fbPath = __DIR__ . '/../../php_firebase/firebase_order.php';
    if (file_exists($fbPath)) {
        require_once $fbPath;
        $cres = mysqli_query($conn, "SELECT order_code FROM orders WHERE id=$order_id LIMIT 1");
        if ($cres && ($crow = mysqli_fetch_assoc($cres))) {
            $orderCode = $crow['order_code'];
            try {
                $syncRes = updateOrderStatusInFirebase($orderCode, $status);
                $fsSynced = $syncRes['success'] ?? false;
            } catch (Throwable $e) {}
        }
    }

    echo json_encode([
        'success'          => true,
        'message'          => 'Status updated',
        'firestore_synced' => $fsSynced
    ]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
}
mysqli_close($conn);
?>
