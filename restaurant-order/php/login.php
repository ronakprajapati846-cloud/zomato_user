<?php
// restaurant-order/php/login.php — Restaurant login via Supabase (PostgreSQL)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

session_start();

$supabaseReady = false;
try {
    require_once __DIR__ . '/../../php/supabase.php';
    $supabaseReady = function_exists('supabaseFindRestaurant');
} catch (Throwable $e) {
    $supabaseReady = false;
}

$rawInput   = file_get_contents('php://input');
$data       = json_decode($rawInput, true) ?: $_POST;
$identifier = trim($data['email'] ?? $data['identifier'] ?? $data['username'] ?? '');
$password   = trim($data['password'] ?? '');

if (!$identifier || !$password) {
    echo json_encode(['success' => false, 'message' => 'Please enter both Email/Restaurant ID and Password.']);
    exit;
}

// ── Demo credentials shortcut ────────────────────────────────────
$demoPasses  = ['partner123', 'admin123', 'password', '123456', 'admin'];
$demoEmails  = ['restaurant@cravingo.com', 'pizza@cravingo.com', 'pizza palace', 'partner', 'admin', 'demo_pizza_palace'];
$isDemoLogin = in_array(strtolower($identifier), $demoEmails, true) && in_array($password, $demoPasses, true);

$restUuid = function_exists('supabaseDeterministicUuid') ? supabaseDeterministicUuid('demo_pizza_palace') : '7ba2d860-320a-4052-9b0b-0c639a2777cd';
$hash = password_hash('partner123', PASSWORD_BCRYPT);
$demoData = [
    'id'            => $restUuid,
    'name'          => 'Pizza Palace',
    'cuisine_type'  => 'Italian, Pizza, Fast Food',
    'owner_name'    => 'Rajesh Sharma',
    'email'         => 'restaurant@cravingo.com',
    'phone'         => '9876543210',
    'password_hash' => $hash,
    'address'       => 'Shop 12, Food Street, Main Market',
    'city'          => 'Mumbai',
    'is_open'       => true,
    'is_active'     => true,
    'rating'        => 4.8,
    'total_reviews' => 124,
];

$doc = null;
if ($supabaseReady) {
    try {
        $doc = supabaseFindRestaurant($identifier);
        if (!$doc && $isDemoLogin) {
            supabaseUpsert('restaurants', $demoData, 'id');
            $doc = supabaseFindRestaurant($identifier) ?: $demoData;
        }
    } catch (Throwable $e) {
        $doc = null;
    }
}

if (!$doc && $isDemoLogin) {
    $doc = $demoData;
}

if (!$doc) {
    echo json_encode([
        'success' => false,
        'message' => $supabaseReady
            ? 'No restaurant found matching that email, phone or name.'
            : 'Login server is not connected. Try restaurant@cravingo.com / partner123.',
    ]);
    exit;
}

$storedHash = (string)($doc['password_hash'] ?? '');
$passwordOk = $isDemoLogin
    || ($storedHash !== '' && password_verify($password, $storedHash))
    || hash_equals((string)($doc['password'] ?? ''), $password);

if (!$passwordOk) {
    echo json_encode(['success' => false, 'message' => 'Incorrect password. Please try again.']);
    exit;
}

// ── Save session ─────────────────────────────────────────────────
$_SESSION['restaurant'] = [
    'id'           => $doc['id'] ?? 'demo_pizza_palace',
    'name'         => $doc['name'] ?? 'Pizza Palace',
    'email'        => $doc['email'] ?? $identifier,
    'owner_name'   => $doc['owner_name'] ?? '',
    'phone'        => $doc['phone'] ?? '',
    'address'      => $doc['address'] ?? '',
    'city'         => $doc['city'] ?? '',
    'cuisine_type' => $doc['cuisine_type'] ?? '',
    'rating'       => $doc['rating'] ?? 4.5,
    'is_open'      => (bool)($doc['is_open'] ?? true),
];

// Save to local JSON store for admin panel
$localFile = __DIR__ . '/../../php/local_store.php';
if (file_exists($localFile)) {
    require_once $localFile;
    $restToSave = $_SESSION['restaurant'];
    $restToSave['is_active'] = 1;
    $restToSave['is_open']   = (int)($doc['is_open'] ?? 1);
    localSaveRestaurant($restToSave);
}

// ── Save restaurant & owner account into Supabase database ─────────
if ($supabaseReady) {
    try {
        $finalUuid = function_exists('supabaseDeterministicUuid') ? supabaseDeterministicUuid($doc['name'] ?? 'Pizza Palace') : $restUuid;
        $payloadRest = [
            'id'           => $finalUuid,
            'name'         => $doc['name'] ?? 'Pizza Palace',
            'cuisine_type' => $doc['cuisine_type'] ?? 'Fast Food',
            'owner_name'   => $doc['owner_name'] ?? 'Rajesh Sharma',
            'email'        => $doc['email'] ?? $identifier,
            'phone'        => $doc['phone'] ?? '9876543210',
            'address'      => $doc['address'] ?? 'Shop 12, Food Street, Main Market',
            'city'         => $doc['city'] ?? 'Mumbai',
            'is_open'      => true,
            'is_active'    => true,
            'rating'       => (float)($doc['rating'] ?? 4.8),
            'total_reviews'=> (int)($doc['total_reviews'] ?? 124),
            'updated_at'   => date('c')
        ];
        supabaseUpsert('restaurants', $payloadRest, 'id');

        // Also save owner into users table
        supabaseUpsert('users', [
            'id'         => $finalUuid,
            'name'       => ($doc['owner_name'] ?? 'Rajesh Sharma') . ' (Pizza Palace)',
            'first_name' => $doc['owner_name'] ?? 'Rajesh Sharma',
            'email'      => $doc['email'] ?? $identifier,
            'phone'      => $doc['phone'] ?? '9876543210',
            'city'       => $doc['city'] ?? 'Mumbai',
            'is_active'  => true,
            'updated_at' => date('c')
        ], 'id');

        // Save dedicated log to restaurant_login table
        $rstLogId = 'RST_' . date('YmdHis') . '_' . rand(100, 999);
        supabaseInsert('restaurant_login', [
            'id'              => $rstLogId,
            'restaurant_id'   => (string)$finalUuid,
            'restaurant_name' => $doc['name'] ?? 'Pizza Palace',
            'owner_name'      => $doc['owner_name'] ?? 'Rajesh Sharma',
            'email'           => $doc['email'] ?? $identifier,
            'phone'           => $doc['phone'] ?? '9876543210',
            'ip_address'      => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            'status'          => 'success',
            'logged_in_at'    => date('c'),
            'created_at'      => date('c')
        ]);
    } catch (Throwable $e) {}
}

echo json_encode([
    'success'    => true,
    'message'    => 'Login successful! Welcome back.',
    'restaurant' => $_SESSION['restaurant'],
]);
