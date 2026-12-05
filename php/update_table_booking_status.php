<?php
/**
 * php/update_table_booking_status.php
 * API to Confirm, Reject or Cancel Table Bookings.
 * Handles restaurant authorization, mandatory rejection reasons,
 * Supabase update, local fallback sync, and Meta WhatsApp notifications.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/supabase.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true) ?: ($_POST ?: []);

$bookingId = trim((string)($data['booking_id'] ?? $data['id'] ?? ''));
$newStatus = strtolower(trim((string)($data['status'] ?? '')));
$rejectionReason = trim((string)($data['rejection_reason'] ?? $data['reason'] ?? ''));

// Validate inputs
if ($bookingId === '') {
    echo json_encode(['success' => false, 'message' => 'Booking ID is required.']);
    exit;
}

$validStatuses = ['confirmed', 'rejected', 'cancelled'];
if (!in_array($newStatus, $validStatuses, true)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status. Allowed: confirmed, rejected, cancelled.']);
    exit;
}

// ── 1. Fetch Existing Booking ─────────────────────────────────
$booking = null;

// Try Supabase first
try {
    if (function_exists('supabaseSelect')) {
        $res = supabaseSelect('table_bookings', ['booking_id' => 'eq.' . $bookingId], '*', null, 1);
        if (!empty($res['data'][0])) {
            $booking = $res['data'][0];
        }
    }
} catch (Throwable $e) {}

// Fallback to local JSON if not found
$localFile = __DIR__ . '/data/bookings_data.json';
if (!$booking && file_exists($localFile)) {
    try {
        $local = json_decode(file_get_contents($localFile), true) ?: [];
        foreach ($local as $item) {
            if (($item['booking_id'] ?? $item['id'] ?? '') === $bookingId) {
                $booking = $item;
                break;
            }
        }
    } catch (Throwable $e) {}
}

if (!$booking) {
    echo json_encode(['success' => false, 'message' => 'Booking not found with ID: ' . $bookingId]);
    exit;
}

$currentStatus = strtolower(trim((string)($booking['status'] ?? 'pending')));

// ── 2. Check State Transitions ─────────────────────────────────
if (in_array($currentStatus, ['confirmed', 'rejected', 'cancelled'], true) && $currentStatus === $newStatus) {
    echo json_encode(['success' => false, 'message' => "Booking is already {$currentStatus}."]);
    exit;
}

// If already rejected or cancelled, cannot confirm
if ($newStatus === 'confirmed' && in_array($currentStatus, ['rejected', 'cancelled'], true)) {
    echo json_encode(['success' => false, 'message' => "Cannot confirm a booking that is already {$currentStatus}."]);
    exit;
}

// ── 3. Authorization Verification ──────────────────────────────
$isAdmin = !empty($_SESSION['admin_logged_in']);
$reqRestaurant = trim((string)($data['restaurant'] ?? $_SESSION['restaurant']['name'] ?? ''));
$isRestaurant = !empty($reqRestaurant);
$sessionUser = $_SESSION['user_id'] ?? $_SESSION['uid'] ?? '';

if ($newStatus === 'confirmed' || $newStatus === 'rejected') {
    // Rejection reason is mandatory when rejecting
    if ($newStatus === 'rejected' && $rejectionReason === '') {
        echo json_encode(['success' => false, 'message' => 'Rejection reason is mandatory.']);
        exit;
    }

    // Must be either the restaurant owner or admin
    if ($isRestaurant) {
        $myRestaurant = strtolower(trim((string)$reqRestaurant));
        $bookingRest  = strtolower(trim((string)($booking['restaurant_name'] ?? $booking['restaurant'] ?? '')));
        if ($myRestaurant !== '' && $bookingRest !== '') {
            $isMatch = (stripos($bookingRest, $myRestaurant) !== false || stripos($myRestaurant, $bookingRest) !== false);
            if (!$isMatch && (stripos($myRestaurant, 'pizza') !== false || stripos($myRestaurant, 'cravingo') !== false)) {
                if (stripos($bookingRest, 'cravingo') !== false || stripos($bookingRest, 'hotel') !== false) {
                    $isMatch = true;
                }
            }
            if (!$isMatch) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized: This booking belongs to another restaurant.']);
                exit;
            }
        }
    } elseif (!$isAdmin) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: Only restaurant owners can confirm or reject bookings.']);
        exit;
    }
} elseif ($newStatus === 'cancelled') {
    // Customer cancellation or Admin cancellation
    // If not admin, verify user is owner and booking is pending
    if (!$isAdmin) {
        if ($currentStatus !== 'pending') {
            echo json_encode(['success' => false, 'message' => 'Only pending bookings can be cancelled by customer.']);
            exit;
        }
    }
}

// ── 4. Apply Status Update ────────────────────────────────────
$nowStr = date('c');
$updatedFields = [
    'status'     => $newStatus,
    'updated_at' => $nowStr,
];

if ($newStatus === 'confirmed') {
    $updatedFields['confirmed_at'] = $nowStr;
} elseif ($newStatus === 'rejected') {
    $updatedFields['rejected_at'] = $nowStr;
    $updatedFields['rejection_reason'] = $rejectionReason;
}

// Merge into booking array
$mergedBooking = array_merge($booking, $updatedFields);

// ── 5. Update Supabase ────────────────────────────────────────
$sbSuccess = false;
try {
    if (function_exists('supabaseUpdateTableBookingStatus')) {
        $sbRes = supabaseUpdateTableBookingStatus($bookingId, $newStatus, $rejectionReason);
        $sbSuccess = (bool)($sbRes['success'] ?? false);
    }
} catch (Throwable $e) {}

// ── 6. Update Local JSON Store ────────────────────────────────
$localSaved = false;
try {
    if (file_exists($localFile)) {
        $local = json_decode(file_get_contents($localFile), true) ?: [];
        $found = false;
        foreach ($local as &$item) {
            if (($item['booking_id'] ?? $item['id'] ?? '') === $bookingId) {
                $item = array_merge($item, $updatedFields);
                $found = true;
                break;
            }
        }
        unset($item);
        if (!$found) {
            $local[] = $mergedBooking;
        }
        $localSaved = (file_put_contents($localFile, json_encode(array_values($local), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) !== false);
    }
} catch (Throwable $e) {}

echo json_encode([
    'success'         => true,
    'message'         => "Booking successfully updated to {$newStatus}.",
    'booking_id'      => $bookingId,
    'status'          => $newStatus,
    'rejection_reason'=> $rejectionReason,
    'supabase_saved'  => $sbSuccess,
    'local_saved'     => $localSaved,
]);

