<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once __DIR__.'/db.php';

$data       = json_decode(file_get_contents('php://input'), true);
$order_code = trim($data['order_code'] ?? '');
$status     = trim($data['status']     ?? '');
$rider_id   = intval($data['rider_id'] ?? 0);

$allowed = ['pending','hotel_accepted','preparing','ready','rider_accepted','picked_up','delivered','rejected','cancelled'];

if (!$order_code || !in_array($status, $allowed)) {
    echo json_encode(['success'=>false,'message'=>'Invalid data']); exit;
}

// Timestamp columns — status ke according extra fields set karo
$extra = '';
if ($status === 'hotel_accepted') $extra = ", accepted_at=NOW()";
if ($status === 'preparing')      $extra = ", preparing_at=NOW()";   // Fix: preparing ka bhi timestamp
if ($status === 'ready')          $extra = ", ready_at=NOW(), hotel_ready=1";
if ($status === 'picked_up')      $extra = ", picked_at=NOW()";
if ($status === 'delivered')      $extra = ", delivered_at=NOW()";

$rider_sql = $rider_id > 0 ? ", rider_id=$rider_id" : '';

// Prepared statement — SQL injection safe
$sql  = "UPDATE orders SET status=?$extra$rider_sql WHERE order_code=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ss', $status, $order_code);

if (!mysqli_stmt_execute($stmt)) {
    echo json_encode(['success'=>false,'message'=>mysqli_stmt_error($stmt)]); exit;
}
mysqli_stmt_close($stmt);

// ── Sync order status to Cloud Firestore & Firebase ─────────
$fbPath = __DIR__ . '/../php_firebase/firebase_order.php';
$firebaseUpdated = false;

if (file_exists($fbPath)) {
    require_once $fbPath;
    try {
        $extraData = [];
        if ($rider_id > 0) $extraData['riderId'] = (int)$rider_id;
        $syncRes = updateOrderStatusInFirebase($order_code, $status, $extraData);
        $firebaseUpdated = $syncRes['success'] ?? false;
    } catch (Throwable $e) {
        error_log("Firestore status sync error: " . $e->getMessage());
    }
}

// Delivered hone par rider + restaurant earnings save karo
if ($status === 'delivered') {

    $ostmt = mysqli_prepare($conn, "SELECT id, total_amount, restaurant_id FROM orders WHERE order_code=? LIMIT 1");
    mysqli_stmt_bind_param($ostmt, 's', $order_code);
    mysqli_stmt_execute($ostmt);
    $ores  = mysqli_stmt_get_result($ostmt);
    $order = mysqli_fetch_assoc($ores);
    mysqli_stmt_close($ostmt);

    if ($order) {
        $order_id     = $order['id'];
        $total_amount = $order['total_amount'];
        $rest_id      = $order['restaurant_id'];
        $base_earning = round($total_amount * 0.08, 2);

        // Rider earnings insert
        if ($rider_id > 0) {
            $estmt = mysqli_prepare($conn,
                "INSERT INTO rider_earnings (rider_id, order_id, order_date, base_earning, payout_status)
                 VALUES (?, ?, CURDATE(), ?, 'pending')"
            );
            mysqli_stmt_bind_param($estmt, 'iid', $rider_id, $order_id, $base_earning);
            mysqli_stmt_execute($estmt);
            $rider_earn_id = mysqli_insert_id($conn);
            mysqli_stmt_close($estmt);

            // Save rider earning to Cloud Firestore
            if (file_exists($fbPath)) {
                try {
                    saveEarningsToFirestore('rider_earnings', 'RE_' . $order_code, [
                        'id'            => $rider_earn_id ?: $order_id,
                        'rider_id'      => (int)$rider_id,
                        'order_id'      => (int)$order_id,
                        'order_code'    => $order_code,
                        'order_date'    => date('Y-m-d'),
                        'base_earning'  => (float)$base_earning,
                        'payout_status' => 'pending',
                        'created_at'    => date('c')
                    ]);
                } catch (Throwable $e) {}
            }
        }

        // Restaurant earnings insert
        if ($rest_id > 0) {
            $rstmt = mysqli_prepare($conn,
                "INSERT INTO restaurant_earnings (restaurant_id, order_id, earning_date, gross_amount, commission_pct, payout_status)
                 VALUES (?, ?, CURDATE(), ?, 18.00, 'pending')"
            );
            mysqli_stmt_bind_param($rstmt, 'iid', $rest_id, $order_id, $total_amount);
            mysqli_stmt_execute($rstmt);
            $rest_earn_id = mysqli_insert_id($conn);
            mysqli_stmt_close($rstmt);

            // Save restaurant earning to Cloud Firestore
            if (file_exists($fbPath)) {
                try {
                    saveEarningsToFirestore('restaurant_earnings', 'RSTE_' . $order_code, [
                        'id'             => $rest_earn_id ?: $order_id,
                        'restaurant_id'  => (int)$rest_id,
                        'order_id'       => (int)$order_id,
                        'order_code'     => $order_code,
                        'earning_date'   => date('Y-m-d'),
                        'gross_amount'   => (float)$total_amount,
                        'commission_pct' => 18.00,
                        'net_amount'     => round($total_amount * 0.82, 2),
                        'payout_status'  => 'pending',
                        'created_at'     => date('c')
                    ]);
                } catch (Throwable $e) {}
            }
        }
    }
}

echo json_encode([
    'success'          => true,
    'message'          => "Status updated to $status",
    'order_code'       => $order_code,
    'status'           => $status,
    'firestore_synced' => $firebaseUpdated
]);
mysqli_close($conn);
?>
