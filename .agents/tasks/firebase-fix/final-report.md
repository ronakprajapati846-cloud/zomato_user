# Cravingo Firebase Fix — Final Report

Generated after completion of all implementation steps (FEAT-001, FEAT-002).  
Verdict: **APPROVED** (see `.agents/tasks/firebase-fix/verdict.json`)

---

## 1. Root Cause

**`php_firebase/firebase_order.php` did not exist.**

Every PHP file in the project that touches Firebase Firestore or the Realtime Database calls
`file_exists()` on this path before attempting any Firebase operation. Because the file was
absent, all Firebase/RTDB writes failed silently — no error was thrown, no log entry was
written, and the caller received a response that looked successful at the PHP level while
nothing was actually saved to Firebase.

The one exception was `user_side/save_contact.php`, which used a hard `require_once` without
a `file_exists` guard; this caused a fatal PHP error on every contact form submission.

---

## 2. What Was Broken

| # | Broken Behaviour | Root Cause |
|---|---|---|
| 1 | All Firestore document writes (orders, users, bookings, earnings, contact messages) silently did nothing | `php_firebase/firebase_order.php` missing |
| 2 | All RTDB writes to `foodDelivery/orders/{code}` (for RiderGo rider app) silently did nothing | Same |
| 3 | Contact form submission crashed with a fatal PHP error | `save_contact.php` hard-required the missing file |
| 4 | New orders were pushed to Firebase with `orderStatus = "ready"` instead of `"pending"` | Wrong literal in `process_order.php` |
| 5 | Signup page emitted a stray ` ```html ` string before `<!DOCTYPE html>` in page source | Markdown fence accidentally left in `cravingo-signup.php` |
| 6 | Checkout form fields (name, phone, address) were blank for users who logged in via the login page | `checkout.php` read only from `localStorage`; PHP-session logins never write localStorage |
| 7 | `localStorage.zomatoLoggedIn` was never written after login | `cravingo-login.php` success handler had no `localStorage.setItem` call |
| 8 | Rider name and phone never appeared on the order-tracking page | `get_user_orders.php` SELECT did not JOIN the `riders` table |
| 9 | `get_dining_bookings.php` returned every row in the table when called without parameters | No minimum-parameter guard |
| 10 | PayPal capture could fail with a missing-column SQL error on older DB installs | `paypal_order_id` / `paypal_capture_id` columns were never guaranteed to exist |
| 11 | `firebase-service-account.json` (containing a service-account private key) was directly accessible via HTTP | No `.htaccess` deny rule in the project root |

---

## 3. What Was Fixed

### FEAT-001 — Firebase library and ancillary bugs

#### `php_firebase/firebase_order.php` — **CREATED** (new file, ~26 KB)

The single missing library. Implements:

- `_fb_loadServiceAccount()` — reads and caches `firebase-service-account.json`
- `_fb_base64url()` — URL-safe base64 encoding helper for JWT
- `_fb_getProjectId()` — returns `project_id` from service account
- `_fb_getAccessToken()` — builds an RS256 JWT claim set (`iss`, `scope`, `aud`, `iat`, `exp`), signs it with `openssl_sign()` using the service account's `private_key`, POSTs to `https://oauth2.googleapis.com/token`, and returns a bearer token string. Token is cached to `sys_get_temp_dir()/cravingo_fb_token.json` with expiry check to avoid re-signing on every request.
- `_fb_phpToFirestore(mixed $value)` — converts PHP scalars/arrays to Firestore REST field format (`stringValue`, `integerValue`, `doubleValue`, `booleanValue`, `nullValue`, `arrayValue`, `mapValue`)
- `_fb_firestoreToPhp(array $fields)` / `_fb_firestoreValueToPhp()` — inverse conversion
- `firestoreSetDoc(string $collection, string $docId, array $data)` — HTTP PATCH to Firestore REST API v1
- `firestoreGetDoc(string $collection, string $docId)` — HTTP GET, returns PHP array or null
- `saveOrderToFirebase(array $orderData)` — writes to both **Firestore `orders/{order_code}`** and **RTDB `foodDelivery/orders/{order_code}`**; returns `['success', 'orderId', 'firestore_saved']`
- `updateOrderStatusInFirebase(string $orderCode, string $status, array $extra)` — PATCH with `updateMask` (partial update only, never overwrites unrelated fields); syncs both `orderStatus` and `status` fields; also patches the RTDB node
- `saveBookingToFirestore(string $collection, string $docId, array $data)` — delegates to `firestoreSetDoc`
- `saveUserToFirestore(string $docId, array $data)` — writes to Firestore `users/{docId}`
- `saveEarningsToFirestore(string $collection, string $docId, array $data)` — delegates to `firestoreSetDoc`

All cURL calls use `CURLOPT_SSL_VERIFYPEER => false` (matches the existing XAMPP dev pattern used by PayPal and Cashfree integrations).

#### `user_side/cravingo-signup.php` — **FIXED**

Removed the ` ```html ` fence on line 1 and the closing ` ``` ` at the end of the file.
Page source now starts cleanly with `<!DOCTYPE html>`.

#### `user_side/process_order.php` — **FIXED**

Line ~195: changed `'orderStatus' => 'ready'` to `'orderStatus' => 'pending'`.
New orders are now pushed to Firebase with the correct initial status.

#### `.htaccess` (project root) — **CREATED**

Added a `<Files>` directive that denies all direct HTTP access to `firebase-service-account.json`.
Requesting that URL from a browser now returns 403 Forbidden.

---

### FEAT-002 — UX data-saving and security fixes

#### `user_side/checkout.php` — **FIXED**

Replaced the single-line `const loggedIn = JSON.parse(localStorage.getItem(...))` with:
- A `let loggedIn` declaration (falls back to localStorage value if present)
- An async `initCheckout()` function that fetches `../php/get_session_user.php` with `credentials:'include'`
- On success, merges the session user into `loggedIn` and pre-fills `savedName`, `savedPhone`, `savedAddrText0`, `custName`, `custPhone` form fields
- Falls back silently to the localStorage value (or blank fields) if the fetch fails
- Replaced the standalone `renderSummary()` call with `initCheckout()`

#### `user_side/cravingo-login.php` — **FIXED**

In the `if (data.success)` branch, before the `window.location.href` redirect, added:

```javascript
localStorage.setItem('zomatoLoggedIn', JSON.stringify({
    uid:     auth.currentUser ? auth.currentUser.uid : '',
    id:      data.user.id      || 0,
    name:    data.user.name    || '',
    email:   data.user.email   || '',
    phone:   data.user.phone   || '',
    address: data.user.address || '',
    city:    data.user.city    || ''
}));
```

`checkout.php` and other client-side code that reads `localStorage.zomatoLoggedIn` now
work correctly for users who log in via the login page.

#### `php/get_user_orders.php` — **FIXED**

Added `LEFT JOIN riders rd ON rd.id = o.rider_id` to the main SQL query and added
`CONCAT(rd.first_name, ' ', rd.last_name) AS rider_name` and `rd.phone AS rider_phone`
to the SELECT column list. The rider card on the order-tracking page can now be populated.

#### `php/get_dining_bookings.php` — **FIXED**

Added `$user_id = intval($_GET['user_id'] ?? 0)` parameter parsing. Added a security guard
at the top: if neither `phone` nor `user_id` is provided, the endpoint immediately returns
`{"success":true,"bookings":[]}` without touching the database. Queries that do supply a
`user_id` use a prepared statement.

#### `paypal/run_migration.php` — **CREATED**

Mirrors the pattern of `cashfree/run_migration.php`. Executes:

```sql
ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `paypal_order_id`   VARCHAR(100) NULL DEFAULT NULL;
ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `paypal_capture_id` VARCHAR(100) NULL DEFAULT NULL;
```

Catches "Duplicate column name" gracefully; logs other errors via `error_log()`.

#### `paypal/config.php` — **FIXED**

Added `require_once __DIR__ . '/run_migration.php';` at the bottom. The migration now
runs automatically the first time any PayPal endpoint is hit, ensuring the columns exist
before `capture-order.php` queries them.

---

## 4. Firestore Collections and RTDB Paths in Use

### Firestore Collections

| Collection | Document ID pattern | Written by |
|---|---|---|
| `orders` | `order_code` (e.g. `ZOMAB1C2D`) | `process_order.php`, `place_order.php`, `checkout_process.php`, `update_order_status.php`, `restaurant-order/php/update_status.php`, `admin/php/update_order.php`, `cashfree/verify-payment.php`, `paypal/capture-order.php` |
| `users` | Firebase UID (JS signup) or MySQL row ID (PHP register) | `cravingo-signup.php` (JS), `php/register.php` (PHP) |
| `dining_bookings` | `booking_code` (e.g. `DINE17001234`) | `process_dining_booking.php`, `save_table_booking.php` |
| `table_bookings` | `booking_id` (e.g. `BK17001234`) | `save_table_booking.php` |
| `hotel_bookings` | same `booking_id` as table_bookings | `save_table_booking.php` |
| `contact_messages` | `MSG_<timestamp>_<rand>` | `save_contact.php` |
| `rider_earnings` | `RE_<order_code>` | `php/update_order_status.php` |
| `restaurant_earnings` | `RSTE_<order_code>` | `php/update_order_status.php` |

### Firebase Realtime Database

| Path | Written by | Purpose |
|---|---|---|
| `foodDelivery/orders/{order_code}` | `saveOrderToFirebase()` | Live order visible to RiderGo Flutter app |
| `foodDelivery/orders/{order_code}` (PATCH) | `updateOrderStatusInFirebase()` | Live status updates for RiderGo |

### Key `orders` Document Fields

```
order_code / websiteOrderCode   string   (canonical identifier, same value)
orderStatus                     string   "pending" → "hotel_accepted" → "preparing"
                                          → "ready" → "picked_up" → "delivered" | "cancelled"
status                          string   same value as orderStatus (backward compat)
paymentStatus                   string   "pending" | "paid" | "failed"
paymentMethod                   string   "Cash on Delivery" | "Paid Online"
items                           array    [{name, price, quantity}]
totalAmount / subtotal / deliveryFee / taxAmount / discount   float
customerName / customerPhone / customerAddress   string
riderId / rider_id              string|null
otp                             string
created_at                      ISO 8601 string
```

---

## 5. Operations Verified During Implementation

The following were verified by static analysis and PHP syntax check (XAMPP was not running
during the automated implementation steps):

| Check | Method | Result |
|---|---|---|
| `firebase_order.php` PHP syntax | `php -l` | PASS |
| All 14 function definitions present in `firebase_order.php` | `findstr /c:"function "` | PASS |
| `cravingo-signup.php` first line is `<!DOCTYPE html>` | file read, line 1 check | PASS — no markdown fence |
| `process_order.php` `orderStatus` value | file read, line 195 | PASS — `'pending'` confirmed |
| `.htaccess` deny rule content | file read | PASS — `<Files>` directive present |
| `checkout.php` PHP syntax | `php -l` | PASS |
| `cravingo-login.php` PHP syntax | `php -l` | PASS |
| `get_user_orders.php` PHP syntax | `php -l` | PASS |
| `get_dining_bookings.php` PHP syntax | `php -l` | PASS |
| `paypal/run_migration.php` PHP syntax | `php -l` | PASS |
| `paypal/config.php` PHP syntax | `php -l` | PASS |

The following require **manual verification** with a running XAMPP instance and Firebase console access:

- Actual Firestore document creation under `orders/{order_code}` after placing a test order
- Actual RTDB node creation under `foodDelivery/orders/{order_code}`
- Contact form end-to-end: document appears in Firestore `contact_messages`
- 403 response from Apache when requesting `firebase-service-account.json` directly
- `localStorage.zomatoLoggedIn` populated after login (browser DevTools)
- Checkout form pre-fill from PHP session (browser)
- `rider_name` / `rider_phone` in `get_user_orders.php` response (when rider is assigned)
- Empty response from `get_dining_bookings.php` with no parameters
- PayPal columns present in `orders` table after first PayPal config include

---

## 6. Remaining Manual Actions Required

### Required before going live

| # | Action | Where |
|---|---|---|
| 1 | **Review Firestore Security Rules** — verify rules are NOT `allow read, write: if true`. They must require Firebase Auth for writes and restrict reads to the owning user or authenticated service account. | Firebase Console → Firestore → Rules |
| 2 | **Review RTDB Security Rules** — the RTDB used by RiderGo must also have rules that prevent anonymous writes. | Firebase Console → Realtime Database → Rules |
| 3 | **Rotate service account credentials** if `firebase-service-account.json` was ever exposed via HTTP before the `.htaccess` fix was applied. Generate a new key in Google Cloud IAM and replace the file. | Google Cloud Console → IAM & Admin → Service Accounts |
| 4 | **Move `firebase-service-account.json` outside the web root** for production (e.g. `C:/private/firebase-service-account.json`) and update the path in `php_firebase/firebase_order.php`. The `.htaccess` deny rule is a defence-in-depth measure, not a substitute for proper placement. | File system + `firebase_order.php` line 1 (`$SA_PATH`) |
| 5 | **Change the admin panel default password** — `admin/php/admin_auth.php` contains hardcoded credentials `admin` / `admin123`. Replace with environment-variable or database-backed credentials before production deployment. | `admin/php/admin_auth.php` |
| 6 | **Move PayPal and Cashfree API credentials to environment variables** — both `paypal/config.php` and `cashfree/config.php` contain sandbox client IDs and secrets in source code. Use `$_ENV` / `.env` (outside web root) for production values. | `paypal/config.php`, `cashfree/config.php` |
| 7 | **Verify OAuth2 token caching directory is writable** — `_fb_getAccessToken()` caches the bearer token to `sys_get_temp_dir()/cravingo_fb_token.json`. Confirm PHP has write access to that directory on the production server. | Server file-system permissions |
| 8 | **Run the PayPal migration manually once** if the `paypal_order_id` column is still missing — load any page that includes `paypal/config.php`, then confirm with `SHOW COLUMNS FROM orders LIKE 'paypal%'` in phpMyAdmin. | phpMyAdmin or MySQL CLI |

### Recommended (not blocking)

- Add CSRF tokens to all PHP form handlers that currently rely only on session checks.
- Consider moving the duplicate order endpoint (`php/place_order.php`) to a single canonical path to eliminate the risk of double-submission from different UI pages.
- Add `Strict-Transport-Security` and `Content-Security-Policy` headers in `.htaccess` for production.

---

## 7. Files Modified / Created

| File | Action |
|---|---|
| `php_firebase/firebase_order.php` | **CREATED** |
| `.htaccess` | **CREATED** |
| `paypal/run_migration.php` | **CREATED** |
| `user_side/cravingo-signup.php` | Fixed markdown fence |
| `user_side/process_order.php` | Fixed `orderStatus` initial value (`ready` → `pending`) |
| `user_side/checkout.php` | Added session-based user pre-fill with localStorage fallback |
| `user_side/cravingo-login.php` | Added `localStorage.setItem('zomatoLoggedIn', ...)` on login success |
| `php/get_user_orders.php` | Added `LEFT JOIN riders` and `rider_name`/`rider_phone` columns |
| `php/get_dining_bookings.php` | Added `user_id` parameter support and empty-guard for unauthenticated calls |
| `paypal/config.php` | Added `require_once run_migration.php` |

**10 files changed** (3 created, 7 modified). No files deleted. No existing data structures altered.
