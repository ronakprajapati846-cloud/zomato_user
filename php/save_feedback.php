<?php
/**
 * php/save_feedback.php
 * API endpoint to receive customer review & ratings for an order.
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

require_once __DIR__ . '/reviews_store.php';

$rawBody = file_get_contents('php://input');
$data = [];

if (!empty($rawBody)) {
    $decoded = json_decode($rawBody, true);
    if (is_array($decoded)) {
        $data = $decoded;
    }
}

// Fallback to $_POST
if (empty($data) && !empty($_POST)) {
    $data = $_POST;
}

$orderCode = trim((string)($data['order_code'] ?? ''));
if ($orderCode === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Order ID/Code is required to submit feedback.']);
    exit;
}

$result = saveCustomerReview($data);

if (!$result['success']) {
    http_response_code(400);
}

echo json_encode($result);
