<?php
// restaurant-order/php/delete_menu_item.php — Delete dish from Supabase & local JSON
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

$id = trim((string)($data['id'] ?? ''));

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Dish ID is required.']);
    exit;
}

// 1. Delete from Supabase
$sbSuccess = false;
try {
    $sbRes = supabaseDeleteMenuItem($id);
    $sbSuccess = !empty($sbRes['success']);
} catch (Throwable $e) {}

// 2. Delete from local JSON store
$localFile = __DIR__ . '/../../php/data/menu_items.json';
try {
    if (file_exists($localFile)) {
        $all = json_decode(file_get_contents($localFile), true) ?: [];
        $all = array_values(array_filter($all, fn($d) => strval($d['id'] ?? '') !== $id));
        file_put_contents($localFile, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
} catch (Throwable $e) {}

echo json_encode([
    'success'         => true,
    'message'         => 'Dish deleted successfully.',
    'id'              => $id,
    'supabase_synced' => $sbSuccess,
]);
