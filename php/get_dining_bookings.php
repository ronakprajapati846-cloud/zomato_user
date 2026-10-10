<?php
/**
 * get_dining_bookings.php
 * Fetches dining reservations from MySQL table: dining_bookings
 */
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/db.php';

$phone   = trim($_GET['phone']   ?? '');
$user_id = intval($_GET['user_id'] ?? 0);

// Security guard: never return all records when called with no identifiers
if (!$phone && !$user_id) {
    echo json_encode(['success' => true, 'bookings' => []]);
    exit;
}

if ($phone) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM dining_bookings WHERE customer_phone LIKE ? ORDER BY id DESC LIMIT 50");
    $param = '%' . $phone . '%';
    mysqli_stmt_bind_param($stmt, 's', $param);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
} else {
    // $user_id is guaranteed non-zero here (guard above prevents both being empty)
    $stmt = mysqli_prepare($conn, "SELECT * FROM dining_bookings WHERE user_id = ? ORDER BY id DESC LIMIT 50");
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
}

$bookings = [];
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $bookings[] = $row;
    }
}

echo json_encode([
    'success' => true,
    'bookings' => $bookings
]);
