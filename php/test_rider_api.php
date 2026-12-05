<?php
/**
 * test_rider_api.php
 * Quick debug endpoint — open this in your browser to verify the rider API works.
 * URL: http://localhost/zomato_user/zomato_user/php/test_rider_api.php
 */

header('Content-Type: text/html; charset=utf-8');

echo "<h2>🧪 Rider API Debug Test</h2>";

// 1. Check json_store.php exists
$jsonStorePath = __DIR__ . '/json_store.php';
echo "<p><b>json_store.php exists:</b> " . (file_exists($jsonStorePath) ? '✅ YES' : '❌ NO') . "</p>";

// 2. Check orders_data.json exists and is readable
$jsonDataPath = __DIR__ . '/orders_data.json';
echo "<p><b>orders_data.json exists:</b> " . (file_exists($jsonDataPath) ? '✅ YES' : '❌ NO') . "</p>";
echo "<p><b>orders_data.json readable:</b> " . (is_readable($jsonDataPath) ? '✅ YES' : '❌ NO') . "</p>";

// 3. Load orders
require_once $jsonStorePath;
$allOrders = jsonGetOrders();
echo "<p><b>Total orders in JSON store:</b> " . count($allOrders) . "</p>";

// 4. Show each order status
echo "<h3>📋 All Orders:</h3>";
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>#</th><th>Order Code</th><th>Status</th><th>Visible to Rider</th><th>Rider ID</th><th>Customer</th><th>Restaurant</th><th>Total</th></tr>";

foreach ($allOrders as $i => $order) {
    $code = $order['order_code'] ?? $order['id'] ?? 'N/A';
    $status = $order['status'] ?? $order['order_status'] ?? 'unknown';
    $visible = !empty($order['visible_to_rider']) ? '✅ YES' : '❌ NO';
    $riderId = trim((string)($order['rider_id'] ?? ''));
    $riderDisplay = $riderId !== '' ? $riderId : '🟢 UNASSIGNED';
    $customer = $order['customer_name'] ?? $order['customer'] ?? 'N/A';
    $restaurant = $order['restaurant_name'] ?? $order['restaurant'] ?? 'N/A';
    $total = $order['total_amount'] ?? 0;

    echo "<tr><td>" . ($i + 1) . "</td><td>$code</td><td><b>$status</b></td><td>$visible</td><td>$riderDisplay</td><td>$customer</td><td>$restaurant</td><td>₹$total</td></tr>";
}
echo "</table>";

// 5. Simulate the rider API response
echo "<h3>🚴 Simulated Rider API Response (Available Orders):</h3>";

$availableOrders = [];
foreach ($allOrders as $order) {
    $status = strtolower((string)($order['status'] ?? $order['order_status'] ?? 'pending'));
    $riderId = trim((string)($order['rider_id'] ?? ''));
    $visibleToRider = !empty($order['visible_to_rider']);

    $isAcceptedByRestaurant = in_array($status, ['confirmed', 'hotel_accepted', 'preparing', 'ready'], true);

    if (($isAcceptedByRestaurant || $visibleToRider) && $riderId === '') {
        $availableOrders[] = [
            'order_code' => $order['order_code'] ?? $order['id'] ?? '',
            'status' => $status,
            'customer' => $order['customer_name'] ?? '',
            'restaurant' => $order['restaurant_name'] ?? '',
            'total' => $order['total_amount'] ?? 0,
        ];
    }
}

echo "<p><b>Available orders for riders: " . count($availableOrders) . "</b></p>";
echo "<pre>" . json_encode($availableOrders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";

// 6. Test the actual API endpoint
echo "<h3>🌐 Live API Test:</h3>";
$apiUrl = "http://localhost/zomato_user/zomato_user/php/get_rider_orders.php?mode=available";
echo "<p>Fetching: <a href='$apiUrl' target='_blank'>$apiUrl</a></p>";

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "<p>❌ cURL Error: $error</p>";
} else {
    echo "<p>✅ HTTP $httpCode</p>";
    $decoded = json_decode($response, true);
    echo "<pre>" . json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
}

// 7. Flutter connection help
echo "<h3>📱 Flutter App Connection Guide:</h3>";
echo "<ul>";
echo "<li><b>Android Emulator:</b> <code>http://10.0.2.2/zomato_user/zomato_user/php/get_rider_orders.php</code></li>";

// Try to detect local IP
$localIP = '';
if (function_exists('shell_exec')) {
    $output = shell_exec('ipconfig 2>&1');
    if (preg_match_all('/IPv4 Address.*?:\s*([\d.]+)/', $output, $matches)) {
        foreach ($matches[1] as $ip) {
            if (!str_starts_with($ip, '127.')) {
                $localIP = $ip;
                break;
            }
        }
    }
}

if ($localIP) {
    echo "<li><b>Physical Phone (WiFi):</b> <code>http://$localIP/zomato_user/zomato_user/php/get_rider_orders.php</code></li>";
} else {
    echo "<li><b>Physical Phone (WiFi):</b> <code>http://YOUR_PC_IP/zomato_user/zomato_user/php/get_rider_orders.php</code></li>";
}
echo "</ul>";

// 8. Rider API log
echo "<h3>📄 Recent Rider API Requests:</h3>";
$logPath = __DIR__ . '/rider_api.log';
if (file_exists($logPath)) {
    $lines = file($logPath);
    $recent = array_slice($lines, -10);
    echo "<pre>" . implode("", $recent) . "</pre>";
} else {
    echo "<p>⚠️ No rider_api.log found — the Flutter app has never called get_rider_orders.php yet!</p>";
}
