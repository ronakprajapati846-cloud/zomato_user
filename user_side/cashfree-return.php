<?php
/**
 * cashfree-return.php
 * ─────────────────────────────────────────────────────────────
 * Return URL callback page when Cashfree redirects the customer.
 * ─────────────────────────────────────────────────────────────
 */

require_once __DIR__ . '/../cashfree/config.php';

$cf_order_id      = trim($_GET['order_id'] ?? '');
$local_order_code = trim($_GET['local_code'] ?? '');

if (!$cf_order_id && !$local_order_code) {
    header('Location: cravingo-cart.php');
    exit;
}

// Call verification endpoint internally
$verify_url = 'http://localhost/zomato_user/zomato_user/cashfree/verify-payment.php';
$payload    = json_encode([
    'cf_order_id'      => $cf_order_id,
    'local_order_code' => $local_order_code
]);

$ch = curl_init($verify_url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_TIMEOUT        => 20,
]);
$resp = curl_exec($ch);
curl_close($ch);

$result = json_decode($resp, true);

if ($result && !empty($result['success']) && ($result['payment_status'] ?? '') === 'paid') {
    $code = $result['order_code'] ?? $local_order_code;
    header("Location: order.php?code=" . urlencode($code) . "&payment=cashfree_paid");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status — Cravingo</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .card {
            background: #fff;
            max-width: 440px;
            width: 100%;
            border-radius: 20px;
            padding: 36px 28px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
        }
        .icon { font-size: 54px; margin-bottom: 14px; }
        h1 { font-size: 22px; margin: 0 0 10px; color: #1e293b; }
        p { font-size: 14px; color: #64748b; line-height: 1.5; margin: 0 0 24px; }
        .btn {
            display: inline-block;
            background: #e23744;
            color: #fff;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">⚠️</div>
        <h1>Payment Incomplete</h1>
        <p>Your payment could not be confirmed or was cancelled. Please check your account or try again.</p>
        <a href="cravingo-cart.php" class="btn">Return to Cart</a>
    </div>
</body>
</html>
