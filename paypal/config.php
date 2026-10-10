<?php
/**
 * PayPal Sandbox Configuration
 * ─────────────────────────────────────────────────────────────
 * SECURITY: This file must NEVER be served directly to the browser.
 * The Client Secret is only used here on the PHP backend.
 * Never expose it in HTML, JavaScript, or API responses.
 *
 * HOW TO CONFIGURE:
 * 1. Replace PASTE_YOUR_SANDBOX_CLIENT_ID_HERE with your PayPal Sandbox Client ID.
 * 2. Replace PASTE_YOUR_SANDBOX_CLIENT_SECRET_HERE with your PayPal Sandbox Client Secret.
 * 3. Both are found at: https://developer.paypal.com/dashboard/applications/sandbox
 * ─────────────────────────────────────────────────────────────
 */

// ── PAYPAL SANDBOX CREDENTIALS ────────────────────────────────
define('PAYPAL_CLIENT_ID',     'AcGfcYNpLPVAak1fkHoZo4PIh3ugrEjMsyKx1fWm8VFTFZbE9gMLWmEew7BReAxl7kM2HlVQc2Lu_h9M');
define('PAYPAL_CLIENT_SECRET', 'ENYRuCvRwxjxCPDEyAa1a7dS_wINdVP9u48kLuDQN2lkLVrwDKSRdx9Y1suLvlQR74QN-rQoGSamqk9M');
define('PAYPAL_BASE_URL',      'https://api-m.sandbox.paypal.com');  // Sandbox only

// ── SSL VERIFICATION ──────────────────────────────────────────
// true  = verify SSL certificate (recommended for production)
// false = skip SSL verification (safe for Sandbox/local dev on XAMPP Windows)
// If you get HTTP 502 / cURL SSL errors locally, set this to false.
define('PAYPAL_SSL_VERIFY', false);

// ── CURRENCY SETTING ─────────────────────────────────────────
// PayPal Sandbox uses USD for testing regardless of display currency.
// Your website still shows ₹ to customers — only the PayPal transaction uses USD.
// When you go LIVE with an India-registered PayPal Business account, change to 'INR'.
define('PAYPAL_CURRENCY', 'USD');

// ── SITE URLS ─────────────────────────────────────────────────
// Adjust if your project is in a sub-folder.
define('SITE_BASE_URL', 'http://localhost/zomato_user/user_side');

// ── AUTO-MIGRATION ────────────────────────────────────────────
// Ensures paypal_order_id / paypal_capture_id columns exist in orders table.
require_once __DIR__ . '/run_migration.php';
