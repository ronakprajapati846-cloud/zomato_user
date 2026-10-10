<?php
/**
 * cashfree/run_migration.php
 * Automatically ensures necessary columns exist in MySQL `orders` table.
 */
require_once __DIR__ . '/../php/db.php';

$queries = [
    "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `payment_status` VARCHAR(20) NOT NULL DEFAULT 'pending' AFTER `payment_method`",
    "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `cashfree_order_id` VARCHAR(100) NULL DEFAULT NULL AFTER `payment_status`",
    "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `cashfree_payment_id` VARCHAR(100) NULL DEFAULT NULL AFTER `cashfree_order_id`",
    "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `paid_at` TIMESTAMP NULL DEFAULT NULL AFTER `cashfree_payment_id`",
];

$success = true;
$log = [];

foreach ($queries as $sql) {
    if (@mysqli_query($conn, $sql)) {
        $log[] = "Success: " . substr($sql, 0, 45) . "...";
    } else {
        // Many MySQL versions before 8.0.19 don't support ADD COLUMN IF NOT EXISTS,
        // so catch duplicate column error gracefully
        $err = mysqli_error($conn);
        if (strpos($err, "Duplicate column") !== false) {
            $log[] = "Column already exists";
        } else {
            // Check manual column exists
            $log[] = "Notice: " . $err;
        }
    }
}

if (php_sapi_name() === 'cli' || isset($_GET['verbose'])) {
    echo json_encode(['status' => 'done', 'log' => $log], JSON_PRETTY_PRINT);
}
