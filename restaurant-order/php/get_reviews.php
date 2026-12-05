<?php
/**
 * restaurant-order/php/get_reviews.php
 * Fetches customer feedback and rating metrics for the restaurant partner.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../php/reviews_store.php';

$restaurantName = trim((string)($_GET['restaurant_name'] ?? $_GET['restaurant'] ?? ''));
$orderCode = trim((string)($_GET['order_code'] ?? ''));
$ratingFilter = isset($_GET['rating']) ? (int)$_GET['rating'] : 0;

if ($restaurantName === '') {
    // If not supplied, defaults to Pizza Palace or demo
    $restaurantName = 'Pizza Palace';
}

$allReviews = getReviews($restaurantName, $orderCode ?: null);
$metrics = getRestaurantReviewMetrics($restaurantName);

// If rating filter applied (e.g. 5, 4, 3, etc.)
if ($ratingFilter >= 1 && $ratingFilter <= 5) {
    $allReviews = array_values(array_filter($allReviews, function($r) use ($ratingFilter) {
        $st = (int)($r['food_rating'] ?? $r['rating'] ?? 5);
        return $st === $ratingFilter;
    }));
}

echo json_encode([
    'success'         => true,
    'restaurant_name' => $restaurantName,
    'metrics'         => $metrics,
    'count'           => count($allReviews),
    'reviews'         => $allReviews
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
