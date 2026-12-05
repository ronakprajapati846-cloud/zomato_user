<?php
// restaurant-order/php/get_menu_items.php — Fetch dishes from Supabase & local JSON store
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

error_reporting(0);
ini_set('display_errors', '0');

require_once __DIR__ . '/../../php/supabase.php';

$dishes = [];
$source = 'supabase';

try {
    $sbDishes = supabaseGetMenuItems();
    if (!empty($sbDishes)) {
        foreach ($sbDishes as $row) {
            $dishes[] = [
                'id'          => $row['id'] ?? '',
                'name'        => $row['name'] ?? '',
                'price'       => (float)($row['price'] ?? 0),
                'category'    => $row['category'] ?? 'Main Course',
                'description' => $row['description'] ?? '',
                'img'         => $row['image_url'] ?? '',
                'image'       => $row['image_url'] ?? '',
                'available'   => isset($row['available']) ? (bool)$row['available'] : true,
                'veg'         => true,
            ];
        }
    }
} catch (Throwable $e) {}

// Fallback to local JSON store if Supabase returned no rows
if (empty($dishes)) {
    $source = 'local_json';
    $localFile = __DIR__ . '/../../php/data/menu_items.json';
    if (file_exists($localFile)) {
        $dishes = json_decode(file_get_contents($localFile), true) ?: [];
    }
}

echo json_encode([
    'success' => true,
    'source'  => $source,
    'count'   => count($dishes),
    'dishes'  => array_values($dishes),
]);

