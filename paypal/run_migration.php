<?php
/**
 * paypal/run_migration.php
 * Automatically ensures PayPal-specific columns exist in MySQL `orders` table.
 * Included by paypal/config.php on every PayPal request.
 */
require_once __DIR__ . '/../php/db.php';

$queries = [
    "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `paypal_order_id` VARCHAR(100) NULL DEFAULT NULL",
    "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `paypal_capture_id` VARCHAR(100) NULL DEFAULT NULL",
];

foreach ($queries as $sql) {
    if (!@mysqli_query($conn, $sql)) {
        $err = mysqli_error($conn);
        // Gracefully ignore duplicate-column errors (MySQL < 8.0.19 without IF NOT EXISTS)
        if (strpos($err, 'Duplicate column') === false && $err !== '') {
            error_log('paypal/run_migration.php notice: ' . $err);
        }
    }
}

if (php_sapi_name() === 'cli' || isset($_GET['verbose'])) {
    echo json_encode(['status' => 'done', 'columns' => ['paypal_order_id', 'paypal_capture_id']], JSON_PRETTY_PRINT);
}
