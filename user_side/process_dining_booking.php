<?php
/**
 * process_dining_booking.php
 * Handles table reservation submissions specifically for cravingo-dining.php
 * Saves to MySQL table: dining_bookings
 */
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../php/db.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true) ?: ($_POST ?: []);

$booking_code       = trim($data['booking_code'] ?? ('DINE' . time() . rand(10, 99)));
$restaurant_name    = trim($data['restaurant_name'] ?? ($data['restaurant'] ?? 'The Gourmet Terrace'));
$customer_name      = trim($data['customer_name'] ?? ($data['name'] ?? ''));
$customer_phone     = trim($data['customer_phone'] ?? ($data['phone'] ?? ''));
$customer_email     = trim($data['customer_email'] ?? ($data['email'] ?? ''));
$booking_date       = trim($data['booking_date'] ?? ($data['date'] ?? date('Y-m-d')));
$booking_time       = trim($data['booking_time'] ?? ($data['time'] ?? '7:00 PM'));
$guests             = trim($data['guests'] ?? '2 Guests');
$seating_preference = trim($data['seating_preference'] ?? 'Standard');
$special_request    = trim($data['special_request'] ?? '');
$status             = 'confirmed';
$user_id            = !empty($data['user_id']) ? intval($data['user_id']) : null;

if (!$customer_name || !$customer_phone || !$restaurant_name) {
    echo json_encode([
        'success' => false,
        'message' => 'Please provide customer name, phone and restaurant.'
    ]);
    exit;
}

// Check restaurant ID if exists
$restaurant_id = null;
$stmtR = mysqli_prepare($conn, "SELECT id FROM restaurants WHERE name = ? LIMIT 1");
if ($stmtR) {
    mysqli_stmt_bind_param($stmtR, 's', $restaurant_name);
    mysqli_stmt_execute($stmtR);
    $resR = mysqli_stmt_get_result($stmtR);
    if ($rowR = mysqli_fetch_assoc($resR)) {
        $restaurant_id = intval($rowR['id']);
    }
    mysqli_stmt_close($stmtR);
}

$stmt = mysqli_prepare($conn, "INSERT INTO dining_bookings 
    (booking_code, restaurant_name, restaurant_id, user_id, customer_name, customer_phone, customer_email, booking_date, booking_time, guests, seating_preference, special_request, status) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if ($stmt) {
    mysqli_stmt_bind_param(
        $stmt,
        'ssiisssssssss',
        $booking_code,
        $restaurant_name,
        $restaurant_id,
        $user_id,
        $customer_name,
        $customer_phone,
        $customer_email,
        $booking_date,
        $booking_time,
        $guests,
        $seating_preference,
        $special_request,
        $status
    );

    if (mysqli_stmt_execute($stmt)) {
        $inserted_id = mysqli_insert_id($conn);

        // ── Save to Cloud Firestore ─────────────────────────
        $firestoreSaved = false;
        $fsPath = __DIR__ . '/../php_firebase/firebase_order.php';
        if (file_exists($fsPath)) {
            require_once $fsPath;
            try {
                $bookingPayload = [
                    'id'                 => $inserted_id,
                    'booking_code'       => $booking_code,
                    'booking_id'         => $booking_code,
                    'restaurant_name'    => $restaurant_name,
                    'restaurant_id'      => $restaurant_id,
                    'user_id'            => $user_id,
                    'customer_name'      => $customer_name,
                    'customer_phone'     => $customer_phone,
                    'customer_email'     => $customer_email,
                    'booking_date'       => $booking_date,
                    'booking_time'       => $booking_time,
                    'guests'             => $guests,
                    'seating_preference' => $seating_preference,
                    'special_request'    => $special_request,
                    'status'             => $status,
                    'created_at'         => date('c'),
                    'updated_at'         => date('c'),
                ];
                $fsRes = saveBookingToFirestore('dining_bookings', $booking_code, $bookingPayload);
                $firestoreSaved = $fsRes['success'] ?? false;
            } catch (Throwable $e) {
                error_log("Firestore dining booking error: " . $e->getMessage());
            }
        }

        echo json_encode([
            'success'         => true,
            'message'         => 'Dining reservation confirmed!',
            'booking_code'    => $booking_code,
            'id'              => $inserted_id,
            'firestore_saved' => $firestoreSaved
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . mysqli_stmt_error($stmt)
        ]);
    }
    mysqli_stmt_close($stmt);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Prepare failed: ' . mysqli_error($conn)
    ]);
}
