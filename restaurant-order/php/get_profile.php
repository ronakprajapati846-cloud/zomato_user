<?php
// restaurant-order/php/get_profile.php — Fetch restaurant profile from Supabase
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

session_start();
require_once __DIR__ . '/../../php/supabase.php';

$identifier = trim($_GET['id'] ?? $_GET['name'] ?? ($_SESSION['restaurant']['id'] ?? 'demo_pizza_palace'));

$rest = supabaseFindRestaurant($identifier) ?: supabaseFindRestaurant('demo_pizza_palace');

if ($rest) {
    unset($rest['password_hash']);
    echo json_encode(['success' => true, 'source' => 'supabase', 'data' => $rest]);
} else {
    echo json_encode(['success' => false, 'message' => 'Restaurant not found']);
}
