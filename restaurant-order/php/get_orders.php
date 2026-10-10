<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once __DIR__.'/../../php/db.php';

/* ─────────────────────────────────────────────────────
   1. TODAY'S STATS — single query, grouped by status
   ───────────────────────────────────────────────────── */
$stats_sql = "SELECT
                COUNT(*) AS total_today,
                SUM(CASE WHEN status IN ('pending','hotel_accepted','preparing','ready') THEN 1 ELSE 0 END) AS active_today,
                SUM(CASE WHEN status = 'pending'        THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN status = 'hotel_accepted' THEN 1 ELSE 0 END) AS accepted,
                SUM(CASE WHEN status = 'preparing'      THEN 1 ELSE 0 END) AS preparing,
                SUM(CASE WHEN status = 'ready'          THEN 1 ELSE 0 END) AS ready,
                SUM(CASE WHEN status = 'delivered'      THEN 1 ELSE 0 END) AS completed_today,
                SUM(CASE WHEN status IN ('cancelled','rejected') THEN 1 ELSE 0 END) AS cancelled_today,
                COALESCE(SUM(CASE WHEN status = 'delivered' THEN total_amount ELSE 0 END), 0) AS revenue_today
              FROM orders
              WHERE DATE(placed_at) = CURDATE()";

$stats_res = mysqli_query($conn, $stats_sql);
if (!$stats_res) {
    echo json_encode(['success' => false, 'message' => 'Stats query failed: ' . mysqli_error($conn)]);
    exit;
}

$stats_row = mysqli_fetch_assoc($stats_res);

$stats = [
    'total_today'    => (int)   ($stats_row['total_today']     ?? 0),
    'pending'        => (int)   ($stats_row['pending']         ?? 0),
    'accepted'       => (int)   ($stats_row['accepted']        ?? 0),
    'preparing'      => (int)   ($stats_row['preparing']       ?? 0),
    'ready'          => (int)   ($stats_row['ready']           ?? 0),
    'completed_today'=> (int)   ($stats_row['completed_today'] ?? 0),
    'cancelled_today'=> (int)   ($stats_row['cancelled_today'] ?? 0),
    'revenue_today'  => (float) ($stats_row['revenue_today']   ?? 0),
];

/* ─────────────────────────────────────────────────────
   2. ACTIVE ORDERS — same query as before (untouched)
   ───────────────────────────────────────────────────── */
$sql = "SELECT o.id, o.order_code, o.customer_name, o.customer_phone,
               o.delivery_address, o.delivery_city, o.landmark,
               o.subtotal, o.delivery_fee, o.tax_amount, o.total_amount,
               o.status, o.placed_at,
               GROUP_CONCAT(oi.item_name, ' x', oi.quantity SEPARATOR ', ') AS items_summary
        FROM orders o
        LEFT JOIN order_items oi ON oi.order_id = o.id
        WHERE o.status NOT IN ('delivered', 'cancelled', 'rejected')
        GROUP BY o.id
        ORDER BY o.placed_at DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    exit;
}

$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Fetch full item details for each order (parameterized via intval)
    $items_res = mysqli_query($conn,
        "SELECT item_name, item_price, quantity FROM order_items WHERE order_id = " . intval($row['id'])
    );
    $items = [];
    while ($item = mysqli_fetch_assoc($items_res)) {
        $items[] = $item;
    }
    $row['items'] = $items;
    $orders[] = $row;
}

echo json_encode(['success' => true, 'orders' => $orders, 'stats' => $stats]);
mysqli_close($conn);
?>
