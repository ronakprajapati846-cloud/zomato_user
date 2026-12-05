<?php
/**
 * restaurant-order/php/reply_review.php
 * Handles restaurant partner replies to customer reviews.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'POST') !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed. Use POST.']);
    exit;
}

require_once __DIR__ . '/../../php/reviews_store.php';

$rawBody = file_get_contents('php://input');
$data = [];

if (!empty($rawBody)) {
    $decoded = json_decode($rawBody, true);
    if (is_array($decoded)) {
        $data = $decoded;
    }
}

if (empty($data) && !empty($_POST)) {
    $data = $_POST;
}

$reviewId = trim((string)($data['review_id'] ?? $data['id'] ?? ''));
$replyText = trim((string)($data['reply'] ?? $data['reply_text'] ?? ''));
$restaurantName = trim((string)($data['restaurant_name'] ?? 'Pizza Palace'));

if ($reviewId === '' || $replyText === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Review ID and Reply message are required.']);
    exit;
}

$result = replyToCustomerReview($reviewId, $replyText, $restaurantName);

if (!$result['success']) {
    http_response_code(400);
}

echo json_encode($result);
