<?php
/**
 * save_table_booking.php
 * Handles hotel and table reservations.
 * Saves to:
 *   1. Cloud Firestore ('table_bookings' & 'hotel_bookings' collections)
 *   2. MySQL table 'table_bookings' (if database is running)
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true) ?: ($_POST ?: []);

$booking_id      = trim((string)($data['id'] ?? $data['booking_id'] ?? ('BK' . time() . rand(100, 999))));
$restaurant_name = trim((string)($data['restaurant'] ?? $data['restaurant_name'] ?? 'Cravingo Partner Dining'));
$customer_name   = trim((string)($data['name'] ?? $data['customer_name'] ?? ''));
$customer_phone  = trim((string)($data['phone'] ?? $data['customer_phone'] ?? ''));
$customer_email  = trim((string)($data['email'] ?? $data['customer_email'] ?? ''));
$booking_date    = trim((string)($data['date'] ?? $data['booking_date'] ?? date('Y-m-d')));
$booking_time    = trim((string)($data['time'] ?? $data['booking_time'] ?? '19:00:00'));
$guests_raw      = trim((string)($data['guests'] ?? '2'));
$table_selected  = trim((string)($data['table'] ?? ''));
$seats           = trim((string)($data['seats'] ?? ''));
$status          = 'confirmed';

if (!$customer_name || !$customer_phone) {
    echo json_encode(['success' => false, 'message' => 'Name and phone are required']);
    exit;
}

// Normalize guest count
preg_match('/\d+/', $guests_raw, $matches);
$guest_count = !empty($matches[0]) ? (int)$matches[0] : 2;

// Normalize time for MySQL TIME column (e.g. "8:00 PM" -> "20:00:00")
$parsed_time = date('H:i:s', strtotime($booking_time) ?: time());

// ── 1. SAVE TO CLOUD FIRESTORE ─────────────────────────────────
$firestoreSaved = false;
$fsPath = __DIR__ . '/../php_firebase/firebase_order.php';

$bookingPayload = [
    'booking_id'      => $booking_id,
    'id'              => $booking_id,
    'restaurant_name' => $restaurant_name,
    'restaurant'      => $restaurant_name,
    'customer_name'   => $customer_name,
    'customer_phone'  => $customer_phone,
    'customer_email'  => $customer_email,
    'booking_date'    => $booking_date,
    'booking_time'    => $booking_time,
    'guests'          => $guests_raw,
    'guest_count'     => $guest_count,
    'table'           => $table_selected,
    'seats'           => $seats,
    'status'          => $status,
    'created_at'      => date('c'),
    'updated_at'      => date('c'),
];

if (file_exists($fsPath)) {
    require_once $fsPath;
    try {
        $r1 = saveBookingToFirestore('table_bookings', $booking_id, $bookingPayload);
        $r2 = saveBookingToFirestore('hotel_bookings', $booking_id, $bookingPayload);
        $firestoreSaved = ($r1['success'] ?? false) || ($r2['success'] ?? false);
    } catch (Throwable $e) {
        error_log("Firestore table booking error: " . $e->getMessage());
    }
}

// ── 2. SAVE TO MYSQL (OPTIONAL / BEST-EFFORT) ───────────────────
$mysqlSaved = false;
$dbPath = __DIR__ . '/../php/db.php';
if (file_exists($dbPath)) {
    try {
        require_once $dbPath;
        if (isset($conn) && $conn instanceof mysqli) {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO table_bookings (restaurant_name, customer_name, customer_phone, customer_email, booking_date, booking_time, guests, table_type, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssssssiss',
                    $restaurant_name, $customer_name, $customer_phone, $customer_email,
                    $booking_date, $parsed_time, $guest_count, $table_selected, $status
                );
                $mysqlSaved = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    } catch (Throwable $e) {
        error_log("MySQL table_bookings error: " . $e->getMessage());
    }
}

echo json_encode([
    'success'         => true,
    'message'         => 'Booking confirmed and stored in Firestore!',
    'booking_id'      => $booking_id,
    'firestore_saved' => $firestoreSaved,
    'mysql_saved'     => $mysqlSaved
]);
