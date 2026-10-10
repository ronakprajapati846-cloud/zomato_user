-- ─────────────────────────────────────────────────────────────
-- Cashfree Integration — Database Migration
-- Optional: Adds tracking columns for Cashfree PG transactions
-- Safe to run in phpMyAdmin or MySQL CLI
-- ─────────────────────────────────────────────────────────────

USE zomato_food_system_db;

-- 1. Ensure payment_status column exists
ALTER TABLE `orders`
    ADD COLUMN IF NOT EXISTS `payment_status` VARCHAR(20) NOT NULL DEFAULT 'pending'
    AFTER `payment_method`;

-- 2. Add Cashfree Order ID column
ALTER TABLE `orders`
    ADD COLUMN IF NOT EXISTS `cashfree_order_id` VARCHAR(100) NULL DEFAULT NULL
    AFTER `payment_status`;

-- 3. Add Cashfree Payment ID column
ALTER TABLE `orders`
    ADD COLUMN IF NOT EXISTS `cashfree_payment_id` VARCHAR(100) NULL DEFAULT NULL
    AFTER `cashfree_order_id`;

-- 4. Add paid_at timestamp column
ALTER TABLE `orders`
    ADD COLUMN IF NOT EXISTS `paid_at` TIMESTAMP NULL DEFAULT NULL
    AFTER `cashfree_payment_id`;
