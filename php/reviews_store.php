<?php
/**
 * php/reviews_store.php
 * Feedback & Review Storage for Cravingo Bite Rush
 * Supports both local JSON store and Supabase sync.
 */

declare(strict_types=1);

require_once __DIR__ . '/json_store.php';
require_once __DIR__ . '/supabase.php';

function reviewsFilePath(): string
{
    return __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'reviews_data.json';
}

/**
 * Read all reviews from the JSON file.
 *
 * @return array
 */
function getAllReviews(): array
{
    $filePath = reviewsFilePath();

    if (!file_exists($filePath)) {
        return [];
    }

    $fp = @fopen($filePath, 'r');
    if (!$fp) {
        $content = @file_get_contents($filePath);
        $data = json_decode($content ?: '[]', true);
        return is_array($data) ? $data : [];
    }

    flock($fp, LOCK_SH);
    $size = filesize($filePath);
    $content = $size > 0 ? fread($fp, $size) : '[]';
    flock($fp, LOCK_UN);
    fclose($fp);

    $data = json_decode($content ?: '[]', true);
    return is_array($data) ? $data : [];
}

/**
 * Write all reviews safely to the JSON file.
 *
 * @param array $reviews
 * @return bool
 */
function writeAllReviews(array $reviews): bool
{
    $filePath = reviewsFilePath();
    $dir = dirname($filePath);
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }

    $json = json_encode(array_values($reviews), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $fp = @fopen($filePath, 'c+');
    if (!$fp) {
        return @file_put_contents($filePath, $json, LOCK_EX) !== false;
    }

    if (flock($fp, LOCK_EX)) {
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, $json);
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);
        return true;
    }

    fclose($fp);
    return @file_put_contents($filePath, $json, LOCK_EX) !== false;
}

/**
 * Normalise string for comparison.
 */
function normaliseStr(?string $s): string
{
    return strtolower(trim((string)$s));
}

/**
 * Get reviews filtered by restaurant or order code or customer phone.
 * Also queries Supabase if available and merges.
 */
function getReviews(?string $restaurantName = null, ?string $orderCode = null, ?string $customerPhone = null): array
{
    $localReviews = getAllReviews();
    $merged = [];
    $seenIds = [];

    // Local reviews
    foreach ($localReviews as $rev) {
        $id = $rev['id'] ?? ($rev['order_code'] ?? '');
        if ($id) {
            $seenIds[$id] = true;
        }
        $merged[] = $rev;
    }

    // Try Supabase fetch
    try {
        $params = ['limit' => 200, 'order' => 'created_at.desc'];
        $sbRes = supabaseSelect('reviews', $params);
        if (!empty($sbRes['success']) && !empty($sbRes['data']) && is_array($sbRes['data'])) {
            foreach ($sbRes['data'] as $sbRev) {
                $id = $sbRev['id'] ?? ($sbRev['order_code'] ?? '');
                if (!$id || empty($seenIds[$id])) {
                    $merged[] = $sbRev;
                    if ($id) $seenIds[$id] = true;
                }
            }
        }
    } catch (Throwable $e) {
        // Supabase table may not exist yet, ignore
    }

    // Filtering
    $filtered = [];
    $targetRest = $restaurantName ? normaliseStr($restaurantName) : null;
    $targetCode = $orderCode ? normaliseStr($orderCode) : null;
    $targetPhone = $customerPhone ? preg_replace('/\D/', '', $customerPhone) : null;

    foreach ($merged as $r) {
        if ($targetCode) {
            $rCode = normaliseStr($r['order_code'] ?? $r['orderCode'] ?? '');
            if ($rCode !== $targetCode) {
                continue;
            }
        }

        if ($targetRest) {
            $rRest = normaliseStr($r['restaurant_name'] ?? $r['restaurantName'] ?? $r['restaurant'] ?? '');
            // Match exact or substring or default if demo
            if ($rRest !== '' && !str_contains($rRest, $targetRest) && !str_contains($targetRest, $rRest)) {
                continue;
            }
        }

        if ($targetPhone) {
            $rPhone = preg_replace('/\D/', '', (string)($r['customer_phone'] ?? $r['phone'] ?? ''));
            if ($rPhone !== '' && !str_ends_with($rPhone, substr($targetPhone, -10))) {
                continue;
            }
        }

        $filtered[] = $r;
    }

    // Sort newest first
    usort($filtered, function ($a, $b) {
        $tA = strtotime($a['created_at'] ?? '1970-01-01');
        $tB = strtotime($b['created_at'] ?? '1970-01-01');
        return $tB <=> $tA;
    });

    return $filtered;
}

/**
 * Save new customer feedback / review.
 */
function saveCustomerReview(array $data): array
{
    $orderCode = trim((string)($data['order_code'] ?? ''));
    if ($orderCode === '') {
        return ['success' => false, 'error' => 'Order code is required.'];
    }

    $foodRating = max(1, min(5, (int)($data['food_rating'] ?? $data['rating'] ?? 5)));
    $deliveryRating = isset($data['delivery_rating']) ? max(1, min(5, (int)$data['delivery_rating'])) : null;
    $reviewText = trim((string)($data['review_text'] ?? $data['comment'] ?? $data['feedback'] ?? ''));
    $reviewTitle = trim((string)($data['review_title'] ?? ''));
    $tags = is_array($data['tags'] ?? null) ? $data['tags'] : [];

    // Find the order to enrich details
    $order = null;
    $allOrders = jsonGetOrders();
    foreach ($allOrders as $o) {
        if (strcasecmp((string)($o['order_code'] ?? $o['order_id'] ?? ''), $orderCode) === 0) {
            $order = $o;
            break;
        }
    }

    // Fallback to Supabase order lookup
    if (!$order) {
        try {
            $order = supabaseGetOrder($orderCode);
        } catch (Throwable $e) {}
    }

    $customerName = trim((string)($data['customer_name'] ?? $order['customer_name'] ?? $order['customer'] ?? 'Customer'));
    $customerPhone = trim((string)($data['customer_phone'] ?? $order['customer_phone'] ?? $order['phone'] ?? ''));
    $restaurantName = trim((string)($data['restaurant_name'] ?? $order['restaurant_name'] ?? $order['restaurant'] ?? 'Pizza Palace'));
    $restaurantId = $data['restaurant_id'] ?? $order['restaurant_id'] ?? $order['restaurantId'] ?? 'demo_pizza_palace';
    $riderName = $data['rider_name'] ?? $order['rider_name'] ?? null;
    $items = !empty($data['items']) && is_array($data['items']) ? $data['items'] : ($order['items'] ?? []);
    $paymentMethod = $data['payment_method'] ?? $order['payment_method'] ?? $order['payment'] ?? 'Cash on Delivery';
    $paymentStatus = $data['payment_status'] ?? $order['payment_status'] ?? (stripos($paymentMethod, 'cashfree') !== false ? 'paid' : 'pending');

    $reviewId = 'rev_' . bin2hex(random_bytes(6));
    $createdAt = date('c');

    $reviewRecord = [
        'id'                => $reviewId,
        'order_code'        => $orderCode,
        'restaurant_name'   => $restaurantName,
        'restaurant_id'     => $restaurantId,
        'customer_name'     => $customerName,
        'customer_phone'    => $customerPhone,
        'rider_name'        => $riderName,
        'payment_method'    => $paymentMethod,
        'payment_status'    => $paymentStatus,
        'food_rating'       => $foodRating,
        'delivery_rating'   => $deliveryRating,
        'rating'            => $foodRating, // alias for convenience
        'review_title'      => $reviewTitle,
        'review_text'       => $reviewText,
        'tags'              => $tags,
        'items'             => $items,
        'restaurant_reply'  => null,
        'replied_at'        => null,
        'created_at'        => $createdAt,
        'updated_at'        => $createdAt
    ];

    // Read and update local store
    $allReviews = getAllReviews();
    $existingIndex = -1;
    foreach ($allReviews as $idx => $r) {
        if (strcasecmp((string)($r['order_code'] ?? ''), $orderCode) === 0) {
            $existingIndex = $idx;
            break;
        }
    }

    if ($existingIndex >= 0) {
        // Update existing review
        $reviewRecord['id'] = $allReviews[$existingIndex]['id'] ?? $reviewId;
        $reviewRecord['restaurant_reply'] = $allReviews[$existingIndex]['restaurant_reply'] ?? null;
        $reviewRecord['replied_at'] = $allReviews[$existingIndex]['replied_at'] ?? null;
        $allReviews[$existingIndex] = $reviewRecord;
    } else {
        $allReviews[] = $reviewRecord;
    }

    writeAllReviews($allReviews);

    // Update order in orders_data.json
    $updatedOrders = false;
    foreach ($allOrders as &$o) {
        if (strcasecmp((string)($o['order_code'] ?? $o['order_id'] ?? ''), $orderCode) === 0) {
            $o['reviewed'] = true;
            $o['food_rating'] = $foodRating;
            $o['delivery_rating'] = $deliveryRating;
            $o['review_text'] = $reviewText;
            $o['review_id'] = $reviewRecord['id'];
            $updatedOrders = true;
            break;
        }
    }
    unset($o);
    if ($updatedOrders) {
        jsonWriteAllOrders($allOrders);
    }

    // Try Supabase insert/upsert
    try {
        $sbData = [
            'order_code'      => $orderCode,
            'restaurant_name' => $restaurantName,
            'customer_name'   => $customerName,
            'customer_phone'  => $customerPhone,
            'food_rating'     => $foodRating,
            'delivery_rating' => $deliveryRating,
            'review_text'     => $reviewText,
            'tags'            => json_encode($tags),
            'items'           => json_encode($items),
            'created_at'      => $createdAt
        ];
        supabaseInsert('reviews', $sbData);
    } catch (Throwable $e) {
        // Supabase reviews table may not be created yet, silently continue
    }

    return [
        'success' => true,
        'message' => 'Feedback submitted successfully! Thank you.',
        'review'  => $reviewRecord
    ];
}

/**
 * Add or update restaurant reply to a customer review.
 */
function replyToCustomerReview(string $reviewId, string $replyText, string $restaurantName = ''): array
{
    $reviews = getAllReviews();
    $found = false;
    $updatedReview = null;

    foreach ($reviews as &$r) {
        if (($r['id'] ?? '') === $reviewId || ($r['order_code'] ?? '') === $reviewId) {
            $r['restaurant_reply'] = trim($replyText);
            $r['replied_at'] = date('c');
            $found = true;
            $updatedReview = $r;
            break;
        }
    }
    unset($r);

    if (!$found) {
        return ['success' => false, 'error' => 'Review not found.'];
    }

    writeAllReviews($reviews);

    // Try update Supabase if table exists
    try {
        supabaseUpdate('reviews', ['id' => $reviewId], [
            'restaurant_reply' => trim($replyText),
            'replied_at'       => date('c')
        ]);
    } catch (Throwable $e) {}

    return [
        'success' => true,
        'message' => 'Reply posted successfully.',
        'review'  => $updatedReview
    ];
}

/**
 * Calculate ratings summary and metrics for a restaurant.
 */
function getRestaurantReviewMetrics(string $restaurantName): array
{
    $reviews = getReviews($restaurantName);
    $totalCount = count($reviews);

    if ($totalCount === 0) {
        return [
            'total_reviews'       => 0,
            'average_rating'      => 5.0,
            'food_avg'            => 5.0,
            'delivery_avg'        => 5.0,
            'positive_percentage' => 100,
            'star_counts'         => [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0],
            'recent_reviews'      => []
        ];
    }

    $starCounts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
    $sumRating = 0;
    $deliverySum = 0;
    $deliveryCount = 0;
    $positiveCount = 0;

    foreach ($reviews as $r) {
        $stars = max(1, min(5, (int)($r['food_rating'] ?? $r['rating'] ?? 5)));
        $starCounts[$stars] = ($starCounts[$stars] ?? 0) + 1;
        $sumRating += $stars;

        if ($stars >= 4) {
            $positiveCount++;
        }

        if (!empty($r['delivery_rating'])) {
            $deliverySum += (int)$r['delivery_rating'];
            $deliveryCount++;
        }
    }

    $avg = round($sumRating / $totalCount, 1);
    $delAvg = $deliveryCount > 0 ? round($deliverySum / $deliveryCount, 1) : $avg;
    $posPct = round(($positiveCount / $totalCount) * 100);

    return [
        'total_reviews'       => $totalCount,
        'average_rating'      => $avg,
        'food_avg'            => $avg,
        'delivery_avg'        => $delAvg,
        'positive_percentage' => $posPct,
        'star_counts'         => $starCounts,
        'recent_reviews'      => array_slice($reviews, 0, 5)
    ];
}

