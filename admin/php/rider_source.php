<?php
/**
 * Load registered riders from Firestore (RiderGo app) and MySQL.
 */

function loadFirestoreRiders(): array
{
    $helper = __DIR__ . '/../../php_firebase/firebase_order.php';
    if (!function_exists('fsQuery')) {
        if (!file_exists($helper)) {
            return [];
        }
        require_once $helper;
    }

    if (!function_exists('fsQuery')) {
        return [];
    }

    try {
        $result = fsQuery('riders', [], [], 500);
    } catch (Throwable $e) {
        error_log('Firestore riders fetch failed: ' . $e->getMessage());
        return [];
    }

    if (empty($result['success']) || empty($result['data']) || !is_array($result['data'])) {
        return [];
    }

    $riders = [];
    foreach ($result['data'] as $r) {
        if (!is_array($r)) {
            continue;
        }

        $status = strtolower(trim((string) ($r['status'] ?? '')));
        $isOnline = in_array($status, ['online', 'available', 'busy', 'on_delivery'], true)
            || !empty($r['isOnline'])
            || !empty($r['is_online']);
        $isBusy = $status === 'busy' || $status === 'on_delivery';

        $first = trim((string) ($r['firstName'] ?? $r['first_name'] ?? ''));
        $last  = trim((string) ($r['lastName'] ?? $r['last_name'] ?? ''));
        $name  = trim((string) ($r['name'] ?? ''));

        if ($first === '' && $name !== '') {
            $parts = preg_split('/\s+/', $name, 2);
            $first = $parts[0] ?? '';
            $last  = $parts[1] ?? '';
        }

        $photo = trim((string) (
            $r['profileImageUrl'] ?? $r['profile_photo_url'] ?? $r['profileImage'] ?? ''
        ));

        $riders[] = [
            'id'                   => (string) ($r['id'] ?? $r['uid'] ?? $r['riderId'] ?? ''),
            'first_name'           => $first !== '' ? $first : 'Rider',
            'last_name'            => $last,
            'phone'                => (string) ($r['phone'] ?? ''),
            'email'                => (string) ($r['email'] ?? ''),
            'city'                 => (string) ($r['city'] ?? $r['zone'] ?? ''),
            'vehicle_type'         => (string) ($r['vehicleType'] ?? $r['vehicle_type'] ?? ''),
            'vehicle_number'       => (string) ($r['vehicleNumber'] ?? $r['vehicle_number'] ?? ''),
            'is_online'            => $isOnline ? 1 : 0,
            'is_active'            => (!isset($r['isActive']) || $r['isActive'] || ($r['accountStatus'] ?? '') === 'active') ? 1 : 0,
            'profile_photo_url'    => $photo,
            'rating'               => (float) ($r['rating'] ?? 0),
            'active_orders'        => $isBusy ? 1 : (int) ($r['activeOrders'] ?? 0),
            'completed_deliveries' => (int) ($r['completedDeliveries'] ?? $r['totalDeliveries'] ?? 0),
            'source'               => 'firestore',
        ];
    }

    return $riders;
}

function loadMysqlRiders(mysqli $conn): array
{
    $sql = "SELECT r.*,
            (SELECT COUNT(*) FROM orders WHERE rider_id=r.id AND status='delivered') as completed_deliveries,
            (SELECT COUNT(*) FROM orders WHERE rider_id=r.id AND status IN ('rider_accepted','picked_up')) as active_orders
            FROM riders r ORDER BY r.created_at DESC";

    $result = mysqli_query($conn, $sql);
    if (!$result) {
        return [];
    }

    $riders = [];
    while ($row = mysqli_fetch_assoc($result)) {
        unset($row['password_hash'], $row['aadhaar_number'], $row['pan_number'], $row['bank_account_number'], $row['bank_ifsc']);
        $row['source'] = 'mysql';
        $riders[] = $row;
    }

    return $riders;
}

function loadRegisteredRiders(?mysqli $conn = null): array
{
    $firestore = loadFirestoreRiders();
    $mysql = $conn ? loadMysqlRiders($conn) : [];

    $phones = [];
    foreach ($firestore as $r) {
        $phone = preg_replace('/\D/', '', (string) ($r['phone'] ?? ''));
        if ($phone !== '') {
            $phones[$phone] = true;
        }
    }

    foreach ($mysql as $r) {
        $phone = preg_replace('/\D/', '', (string) ($r['phone'] ?? ''));
        if ($phone !== '' && isset($phones[$phone])) {
            continue;
        }
        $firestore[] = $r;
    }

    return $firestore;
}

function riderFleetStats(array $riders): array
{
    $total = count($riders);
    $online = 0;
    $busy = 0;

    foreach ($riders as $r) {
        if ((int) ($r['is_online'] ?? 0) === 1) {
            $online++;
        }
        if ((int) ($r['active_orders'] ?? 0) > 0) {
            $busy++;
        }
    }

    return [
        'total_riders'  => $total,
        'online_riders' => $online,
        'offline_riders'=> max(0, $total - $online),
        'busy_riders'   => $busy,
    ];
}
