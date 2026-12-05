<?php
/**
 * clear_data.php
 * ─────────────────────────────────────────────────────────────────────────────
 * Cleans up old test data from:
 * 1. MySQL (orders, order_items, table_bookings, dining_bookings)
 * 2. Cloud Firestore (orders, table_bookings, hotel_bookings, dining_bookings, contact_messages)
 * 3. Firebase Realtime Database (foodDelivery/orders)
 * 4. Client-side browser (cart, orders localStorage & session)
 * ─────────────────────────────────────────────────────────────────────────────
 */

session_start();
require_once __DIR__ . '/php/db.php';
require_once __DIR__ . '/php_firebase/firebase_order.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$done = false;
$stats = [
    'mysql_orders'        => 0,
    'mysql_order_items'   => 0,
    'mysql_table_bookings'=> 0,
    'mysql_dining_bookings'=> 0,
    'firestore_orders'    => 0,
    'firestore_table'     => 0,
    'firestore_hotel'     => 0,
    'firestore_dining'    => 0,
    'firestore_contacts'  => 0,
    'rtdb_cleared'        => false,
    'errors'              => [],
];

if ($action === 'clear') {
    // 1. Clear MySQL Tables (Safe truncate / delete while respecting foreign keys)
    try {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");

        // Count before deleting for status display
        $c1 = mysqli_query($conn, "SELECT COUNT(*) as c FROM order_items");
        if ($c1 && $r = mysqli_fetch_assoc($c1)) $stats['mysql_order_items'] = (int)$r['c'];

        $c2 = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders");
        if ($c2 && $r = mysqli_fetch_assoc($c2)) $stats['mysql_orders'] = (int)$r['c'];

        $c3 = mysqli_query($conn, "SELECT COUNT(*) as c FROM table_bookings");
        if ($c3 && $r = mysqli_fetch_assoc($c3)) $stats['mysql_table_bookings'] = (int)$r['c'];

        $c4 = mysqli_query($conn, "SELECT COUNT(*) as c FROM dining_bookings");
        if ($c4 && $r = mysqli_fetch_assoc($c4)) $stats['mysql_dining_bookings'] = (int)$r['c'];

        mysqli_query($conn, "TRUNCATE TABLE order_items;");
        mysqli_query($conn, "TRUNCATE TABLE orders;");
        @mysqli_query($conn, "TRUNCATE TABLE table_bookings;");
        @mysqli_query($conn, "TRUNCATE TABLE dining_bookings;");

        // Reset any auto-increment
        mysqli_query($conn, "ALTER TABLE orders AUTO_INCREMENT = 1;");
        mysqli_query($conn, "ALTER TABLE order_items AUTO_INCREMENT = 1;");

        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
    } catch (Throwable $e) {
        $stats['errors'][] = 'MySQL Clear Error: ' . $e->getMessage();
    }

    // 2. Clear Cloud Firestore Collections
    try {
        $stats['firestore_orders']   = firestoreClearCollection('orders');
        $stats['firestore_table']    = firestoreClearCollection('table_bookings');
        $stats['firestore_hotel']    = firestoreClearCollection('hotel_bookings');
        $stats['firestore_dining']   = firestoreClearCollection('dining_bookings');
        $stats['firestore_contacts'] = firestoreClearCollection('contact_messages');
    } catch (Throwable $e) {
        $stats['errors'][] = 'Firestore Clear Error: ' . $e->getMessage();
    }

    // 3. Clear Firebase Realtime Database Orders
    try {
        $stats['rtdb_cleared'] = clearFirebaseRealtimeOrders();
    } catch (Throwable $e) {
        $stats['errors'][] = 'RTDB Clear Error: ' . $e->getMessage();
    }

    // 4. Clear Local JSON Order Store
    try {
        $jsonFile = __DIR__ . '/php/orders_data.json';
        file_put_contents($jsonFile, "[]");
        $stats['json_orders_cleared'] = true;
    } catch (Throwable $e) {
        $stats['errors'][] = 'JSON Store Clear Error: ' . $e->getMessage();
    }

    // 5. Clear PHP Session Cart & Order variables
    unset($_SESSION['cart']);
    unset($_SESSION['order_success']);
    unset($_SESSION['checkout_error']);
    unset($_SESSION['last_order_code']);

    $done = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database & Firestore Clean Reset — Cravingo</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #e23744;
            --primary-hover: #cb202d;
            --bg: #0f172a;
            --card: #1e293b;
            --card-border: #334155;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --success: #10b981;
            --warning: #f59e0b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .container {
            width: 100%;
            max-width: 620px;
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 36px 32px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }
        .header {
            text-align: center;
            margin-bottom: 28px;
        }
        .icon {
            font-size: 54px;
            margin-bottom: 12px;
        }
        h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 8px;
        }
        p.subtitle {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
        }
        .card-box {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--card-border);
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 24px;
        }
        .grid-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 12px;
        }
        .stat-item {
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 10px;
            padding: 12px;
            display: flex;
            flex-direction: column;
        }
        .stat-item .label {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }
        .stat-item .value {
            font-size: 16px;
            font-weight: 700;
            color: var(--success);
        }
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .btn {
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            border: none;
            transition: all 0.2s ease;
        }
        .btn-danger {
            background: var(--primary);
            color: #fff;
        }
        .btn-danger:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: rgba(255,255,255,0.08);
            color: var(--text-main);
            border: 1px solid var(--card-border);
        }
        .btn-secondary:hover {
            background: rgba(255,255,255,0.14);
        }
        .badge-safe {
            display: inline-block;
            background: rgba(16, 185, 129, 0.15);
            color: var(--success);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .footer-note {
            margin-top: 20px;
            font-size: 12px;
            color: var(--text-muted);
            text-align: center;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<div class="container">
    <?php if ($done): ?>
        <div class="header">
            <div class="icon">✨</div>
            <span class="badge-safe">Clean Reset Completed</span>
            <h1>All Old Data Removed!</h1>
            <p class="subtitle">Aapka website cart, orders aur cloud database se purana test data safai se remove ho gaya hai.</p>
        </div>

        <div class="card-box">
            <strong style="font-size: 14px; color: #fff;">Summary of Cleared Records:</strong>
            <div class="grid-stats">
                <div class="stat-item">
                    <span class="label">MySQL Orders</span>
                    <span class="value"><?= $stats['mysql_orders'] ?> Deleted</span>
                </div>
                <div class="stat-item">
                    <span class="label">MySQL Order Items</span>
                    <span class="value"><?= $stats['mysql_order_items'] ?> Deleted</span>
                </div>
                <div class="stat-item">
                    <span class="label">MySQL Bookings</span>
                    <span class="value"><?= ($stats['mysql_table_bookings'] + $stats['mysql_dining_bookings']) ?> Deleted</span>
                </div>
                <div class="stat-item">
                    <span class="label">Firestore Orders</span>
                    <span class="value"><?= $stats['firestore_orders'] ?> Deleted</span>
                </div>
                <div class="stat-item">
                    <span class="label">Firestore Bookings</span>
                    <span class="value"><?= ($stats['firestore_table'] + $stats['firestore_hotel'] + $stats['firestore_dining']) ?> Deleted</span>
                </div>
                <div class="stat-item">
                    <span class="label">Rider Live RTDB</span>
                    <span class="value"><?= $stats['rtdb_cleared'] ? 'Cleared (Clean)' : 'OK' ?></span>
                </div>
            </div>
            <div style="margin-top: 14px; font-size: 13px; color: var(--success);">
                ✅ <strong>Restaurants, Menu Items &amp; User Accounts</strong> bilkul safe hain taaki aap naya order turant place kar sakein!
            </div>
        </div>

        <div class="btn-group">
            <a href="user_side/cravingo-index.php" class="btn btn-danger">🛍️ Go to Website &amp; Place New Order</a>
            <a href="user_side/cravingo-cart.php" class="btn btn-secondary">🛒 View Empty Cart</a>
        </div>

        <!-- Script to clear browser localStorage & sessionStorage on client side -->
        <script>
            (function() {
                try {
                    localStorage.removeItem('zomatoCart');
                    localStorage.removeItem('cravingo_cart');
                    localStorage.removeItem('cravingo_checkout');
                    localStorage.removeItem('cravingo_last_order');
                    localStorage.removeItem('lastPlacedOrder');
                    localStorage.removeItem('partyBookings');
                    localStorage.removeItem('barBookings');
                    localStorage.removeItem('diningBookings');
                    localStorage.removeItem('tableBookings');
                    sessionStorage.clear();
                    console.log('✅ Client-side cart & order localStorage successfully cleaned.');
                } catch(e) {
                    console.error('Local storage clear error:', e);
                }
            })();
        </script>

    <?php else: ?>
        <div class="header">
            <div class="icon">🧹</div>
            <h1>Clean Reset Test Data</h1>
            <p class="subtitle">Yeh purane test orders, table bookings, website cart, aur Firestore records ko delete karega taaki aap <strong>fresh naya order</strong> test kar sakein.</p>
        </div>

        <div class="card-box">
            <p style="font-size: 13px; line-height: 1.6; color: var(--text-muted);">
                🔥 <strong>Kya remove hoga:</strong><br>
                • MySQL <code>orders</code> aur <code>order_items</code><br>
                • MySQL <code>table_bookings</code> &amp; <code>dining_bookings</code><br>
                • Cloud Database <code>orders</code>, <code>table_bookings</code><br>
                • Cloud Realtime Database (Rider orders)<br>
                • Website Browser Cart (LocalStorage &amp; Session)<br><br>
                🛡️ <strong>Kya SAFE rahega:</strong><br>
                • Restaurants &amp; Menu food items (Taaki naya order ho sake)<br>
                • User Accounts &amp; Logins
            </p>
        </div>

        <form method="POST" action="clear_data.php" class="btn-group">
            <input type="hidden" name="action" value="clear">
            <button type="submit" class="btn btn-danger" onclick="return confirm('Kya aap sach me purana test data aur orders delete karna chahte hain?');">
                🗑️ Clear All Old Orders &amp; Reset Now
            </button>
            <a href="user_side/cravingo-index.php" class="btn btn-secondary">Cancel &amp; Go Back</a>
        </form>
    <?php endif; ?>

    <div class="footer-note">
        Cravingo Food Delivery System &bull; Database &amp; Cloud Firestore Sync
    </div>
</div>

</body>
</html>
