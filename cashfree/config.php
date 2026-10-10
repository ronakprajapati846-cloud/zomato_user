<?php
/**
 * Cashfree Payment Gateway Configuration
 * ─────────────────────────────────────────────────────────────
 * Mode: Sandbox (Testing)
 * API Version: 2023-08-01
 * ─────────────────────────────────────────────────────────────
 */

// Cashfree Sandbox Credentials
define('CASHFREE_APP_ID',     'TEST1117110221fca9422062a4169a3020117111');
define('CASHFREE_SECRET_KEY', 'cfsk_ma_test_69588ca907105fa8d934e54e6f67cca3_f8d9e6b4');
define('CASHFREE_API_VERSION','2023-08-01');

// Sandbox URL (Change to https://api.cashfree.com/pg for Production)
define('CASHFREE_BASE_URL',   'https://sandbox.cashfree.com/pg');

// Cashfree JS SDK Environment ('sandbox' or 'production')
define('CASHFREE_MODE',       'sandbox');

// SSL Verification (false for local XAMPP dev on Windows)
define('CASHFREE_SSL_VERIFY', false);

// Base URL for user side redirects
define('SITE_BASE_URL',       'http://localhost/zomato_user/zomato_user/user_side');
