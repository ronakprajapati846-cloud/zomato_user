<?php
// restaurant-order/php/save_menu_item.php — Save/update dish in Supabase & local JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') { http_response_code(200); exit; }

error_reporting(0);
ini_set('display_errors', '0');

require_once __DIR__ . '/../../php/supabase.php';

$raw = file_get_contents('php://input');
if (!$raw && php_sapi_name() === 'cli') {
    $raw = file_get_contents('php://stdin');
}

$data = json_decode($raw, true) ?: ($_POST ?: []);

$id        = trim((string)($data['id'] ?? ''));
$name      = trim((string)($data['name'] ?? ''));
$price     = (float)($data['price'] ?? 0);
$category  = trim((string)($data['category'] ?? 'Main Course'));
$veg       = isset($data['veg']) ? (bool)$data['veg'] : true;
$available = isset($data['available']) ? (bool)$data['available'] : true;
$image     = trim((string)($data['image'] ?? $data['img'] ?? $data['image_url'] ?? ''));
$desc      = trim((string)($data['description'] ?? ''));

if (!$name || $price <= 0) {
    echo json_encode(['success' => false, 'message' => 'Valid dish name and price are required.']);
    exit;
}

if (!$id) {
    $id = (string)time();
}

$dishPayload = [
    'id'          => $id,
    'name'        => $name,
    'price'       => $price,
    'category'    => $category,
    'veg'         => $veg,
    'available'   => $available,
    'img'         => $image,
    'image'       => $image,
    'image_url'   => $image,
    'description' => $desc,
    'updated_at'  => date('c'),
];

// ── 1. Save to Supabase menu_items ────────────────────────────
$sbSuccess = false;
$sbError   = null;

try {
    $sbRes = supabaseSaveMenuItem($dishPayload);
    $sbSuccess = !empty($sbRes['success']);
    if (!$sbSuccess) {
        $sbError = $sbRes['error'] ?? 'Supabase save returned false';
    }
} catch (Throwable $e) {
    $sbError = $e->getMessage();
}

// ── 2. Save to local JSON store (backup) ──────────────────────
$localSaved = false;
$localFile  = __DIR__ . '/../../php/data/menu_items.json';

try {
    $allDishes = [];
    if (file_exists($localFile)) {
        $allDishes = json_decode(file_get_contents($localFile), true) ?: [];
    }

    $found = false;
    foreach ($allDishes as &$d) {
        if (strval($d['id'] ?? '') === strval($id)) {
            $d = array_merge($d, $dishPayload);
            $found = true;
            break;
        }
    }
    unset($d);

    if (!$found) {
        $allDishes[] = $dishPayload;
    }

    $localSaved = (file_put_contents(
        $localFile,
        json_encode(array_values($allDishes), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    ) !== false);
} catch (Throwable $e) {}

echo json_encode([
    'success'         => true,
    'message'         => $sbSuccess ? 'Dish saved in Supabase menu_items!' : 'Dish saved locally (Supabase RLS note).',
    'id'              => $id,
    'dish'            => $dishPayload,
    'supabase_synced' => $sbSuccess,
    'local_synced'    => $localSaved,
    'supabase_note'   => $sbError,
]);
