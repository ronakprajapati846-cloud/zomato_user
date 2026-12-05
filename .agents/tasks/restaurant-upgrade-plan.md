# Implementation Plan — Cravingo Restaurant Panel Premium Upgrade

> **Scope:** Only files inside `c:\xampp\htdocs\zomato_user\zomato_user\restaurant-order\`
> **Do NOT touch:** `php/db.php`, `php_firebase/firebase_order.php`, `zomato-common.css`, anything in `user_side/`, `admin/`, `rider/`.

---

## Design Decisions (grounded in code read during exploration)

- **Dark shell variables** — override zomato-common.css defaults by declaring `:root { --bg:#080a12; --panel:#0f1220; --panel2:#141826; }` in every page's own `<style>` block. This is already done in menu.php; propagate the same pattern to all pages.
- **Sidebar** — copy the 240px sidebar HTML pattern from menu.php (most complete version) to every page. The existing dashboard.php sidebar is only 230px and missing the CRAVINGO logo block — standardise to 240px with logo.
- **Firebase SDK** — already `v10.8.0` from gstatic CDN in all pages. Keep importing `firebase-app`, `firebase-database`, `firebase-firestore` exactly as today.
- **update_status.php** — already correct (syncs MySQL→Firestore→RTDB, handles hotel_accepted/preparing/ready/rejected/cancelled). Do NOT modify.
- **earnings.php** — currently 100% hardcoded fake data. Replace by reading the `orders` Firebase RTDB node (same dual-structure loop used in dashboard.php).
- **profile.php** — currently static HTML form. Replace by reading/writing `restaurants/{RESTAURANT_KEY}` in RTDB using `get()` + `update()` (use `update()` not `set()` to avoid wiping the `menu` sub-node).
- **menu.php edit mode** — add a hidden `#editDishId` input + `openEditModal(id)` function using the same existing modal. No second modal needed.
- **get_orders.php stats** — add a second MySQL query for today's counts; return as `stats` key in existing JSON response. Zero-safe (COALESCE totals to 0).

---

## Plan Items

- [ ] 1. **Upgrade `get_orders.php`** — add stats object to existing JSON response.
      Keep the existing active-orders query and items loop unchanged.
      Add one stats query: `SELECT status, COUNT(*) AS cnt, SUM(total_amount) AS rev FROM orders WHERE DATE(placed_at) = CURDATE() GROUP BY status` — pivot in PHP to produce `{ total_today, pending, accepted, preparing, ready, completed_today, cancelled_today, revenue_today }`. Attach as `stats` key in JSON output. All queries use parameterized or safe-casted inputs (no raw user data in SQL here). Use COALESCE so revenue is 0 not null.
      Files: `c:\xampp\htdocs\zomato_user\zomato_user\restaurant-order\php\get_orders.php`
      Verify: `GET http://localhost/zomato_user/zomato_user/restaurant-order/php/get_orders.php` → valid JSON with keys `success`, `orders`, `stats`. `stats.revenue_today` is numeric.

- [ ] 2. **Upgrade `index.php`** — premium login page, same layout with dark spec.
      Keep split-hero layout (left brand + right login card). Change body background to `#080a12`. Add Google Fonts `<link>` for `Inter` and `Plus Jakarta Sans`. Set `:root` with `--bg:#080a12; --panel:#0f1220; --panel2:#141826; --primary:#e23744; --primary2:#ff5b65`. Nav: CRAVINGO logo (🍕 + gradient text), user-site link, Open Dashboard button. Login card on `--panel` background with email + password inputs + gradient button navigating to `dashboard.php` on click. Stats strip + benefits grid preserved, converted to dark theme. Keep `../zomato-common.css` link intact; do NOT modify it.
      Files: `c:\xampp\htdocs\zomato_user\zomato_user\restaurant-order\index.php`
      Verify: Open `http://localhost/zomato_user/zomato_user/restaurant-order/index.php` — dark background renders, no white flash, login card visible, Login button navigates to `dashboard.php`.

- [ ] 3. **Upgrade `dashboard.php`** — premium sidebar shell + 7 stat cards + filter/search bar.
      **Preserve all existing JS logic verbatim:** `onValue` Firebase listener, dual-structure order traversal, deduplication by `order_code`, `mapStatus()`, `buildAddress()`, `formatOrderTime()`, `updateFirebaseOrder()` (RTDB + Firestore sync), sound alert (`startAlertTune`/`stopAlertTune`), browser notification, restaurant open/close toggle. Wrap in new dark shell:
      - Google Fonts link (Inter + Plus Jakarta Sans). `:root` dark variables.
      - **Sidebar 240px**: CRAVINGO logo block at top (brand icon div with gradient bg + "CRAVINGO" text + "Restaurant Partner" subtitle). Nav items with emoji icons: 📊 Dashboard (active), 📋 Orders → `dashboard.php`, 🍽️ Menu → `menu.php`, 💰 Earnings → `earnings.php`, 👤 Profile → `profile.php`, 🚪 Logout → `index.php`.
      - **Topbar sticky 68px**: left = sidebar toggle (hamburger for mobile), center = page title; right = restaurant name from `localStorage`, status toggle switch, 🔔 notification bell, Logout link.
      - **7 stat cards** (`stat-grid`): IDs `todayOrders`(red), `todayRevenue`(green), `statPending`(amber), `statAccepted`(blue), `statPreparing`(purple), `statReady`(teal), `statCancelled`(muted-red). Update `updateStats()` to populate all 7.
      - **Filter bar**: status tab buttons (All / Pending / Accepted / Preparing / Ready / Delivered / Cancelled) + search input `#orderSearch`. JS: `currentFilter` state variable; filter orders array before `renderOrders()`.
      - **Order row upgrade**: show order code (red), customer name+phone, address, items list (name×qty), total, payment method badge (COD/Online), time. Action buttons by status: `new/pending` → Accept (green) + Reject (red); `hotel_accepted` → Start Preparing (blue); `preparing` → Mark Ready (teal); `ready` → "Awaiting Pickup" badge. All buttons call `updateStatus(order, newStatus)` which calls `updateFirebaseOrder()` (existing function).
      Files: `c:\xampp\htdocs\zomato_user\zomato_user\restaurant-order\dashboard.php`
      Verify: Open page — 7 stat cards visible; click Accept on a pending order → Network tab shows POST to `php/update_status.php` returning `{success:true}`; order badge changes; no JS console errors.

- [ ] 4. **Upgrade `menu.php`** — add edit mode to modal + search bar + veg indicator.
      Keep ALL existing Firebase logic (RESTAURANT_KEY, menuRef, onValue, writeMenuToFirebase, toggleAvailable, removeDish, saveDish with compressFoodImage, resetMenu, localStorage). Add to modal:
      - Hidden input `<input type="hidden" id="editDishId" value="">` inside the modal.
      - Veg/Non-veg radio buttons: `<input type="radio" name="vegType" value="veg">` and `value="nonveg"` — store as `dish.veg` boolean.
      - `openEditModal(id)`: find dish by id, set `#editDishId` value, pre-fill `#dishNameInput`, `#dishPriceInput`, `#dishCatInput`, select correct vegType radio, set preview image from `dish.img`. Change modal `<h3>` to "Edit Menu Item".
      - `saveDish()`: if `#editDishId.value` is non-empty, find and update existing dish in `dishes` array (same id) instead of pushing; reset `#editDishId.value = ""` after save.
      - `openAddModal()`: reset `#editDishId.value = ""`, clear all inputs, reset modal h3 to "Add Menu Item".
      - Each card: add `<button class="edit-btn" onclick="openEditModal('${id}')">✏️ Edit</button>` next to Delete.
      - Search bar: `<input id="menuSearch" placeholder="Search dishes...">` above the grid. JS: `menuSearch.addEventListener('input', () => renderCatalog(menuSearch.value))`. `renderCatalog(filter='')` filters `dishes` by `d.name.toLowerCase().includes(filter.toLowerCase())`.
      - Veg badge on card: green dot for veg, red dot for non-veg.
      - Apply same 240px sidebar shell (CRAVINGO logo + all 6 nav links, Menu active).
      Files: `c:\xampp\htdocs\zomato_user\zomato_user\restaurant-order\menu.php`
      Verify: Open page — dishes grid loads; click Edit on any card → modal opens with name/price/category pre-filled; change price and Save → card shows updated price without duplicate; search "paneer" → only paneer items visible.

- [ ] 5. **Upgrade `earnings.php`** — replace all hardcoded amounts with real Firebase RTDB data.
      Apply same 240px dark sidebar shell (Earnings active). Add Firebase JS SDK imports (app + database). Embed `firebaseConfig` verbatim. On load, `onValue(ref(db, 'orders'), snapshot => { ... })` — iterate using same dual-structure loop from dashboard.php (support both flat and nested). Compute in JS:
      - `todaySales`, `weekSales`, `monthSales` (sum `total_amount` filtering by `placed_at` date, excluding cancelled/rejected).
      - `deliveredToday`, `deliveredWeek`, `deliveredMonth` (count by `status === 'delivered'`).
      - `avgOrderValue` = weekSales / deliveredWeek (or 0 if none).
      - `codCount`, `onlineCount` (count by `payment_method`).
      Populate stat cards with these values (format as `₹${n.toLocaleString('en-IN')}`).
      Payment breakdown section: two tiles showing COD orders count vs Online orders count.
      Recent completed orders table: last 10 orders with `status === 'delivered'` sorted by `placed_at` desc — columns: Order ID, Customer, Total, Date. Use `escapeHtml()` on all values.
      Commission info card: static "12% Standard Tier" — clearly labelled as platform info, no bank account numbers.
      Remove ALL hardcoded ₹ amounts. Show `₹0` / `0 orders` gracefully when no data.
      Files: `c:\xampp\htdocs\zomato_user\zomato_user\restaurant-order\earnings.php`
      Verify: Open page — no hardcoded ₹18,450 present anywhere in the rendered HTML; stat cards show values from Firebase; open DevTools → no JS errors; with zero orders all cards show ₹0.

- [ ] 6. **Upgrade `profile.php`** — live Firebase RTDB read/write for restaurant record.
      Apply same 240px dark sidebar shell (Profile active). Add Firebase JS SDK imports (app + database, `get`, `ref`, `update`). Embed `firebaseConfig`. RESTAURANT_KEY formula identical to menu.php. On load: `get(ref(db, 'restaurants/' + RESTAURANT_KEY))` — pre-fill form fields: `restaurantName`, `ownerName`, `phone`, `email`, `address`, `cuisineTags`, `avgCostForTwo`, `openingHours`, `avatarEmoji` (default 🍕). If document doesn't exist, form remains empty (ready to fill in). Profile hero: show restaurant name dynamically from the loaded data or `RESTAURANT_NAME`. Save button handler: collect all field values, call `update(ref(db, 'restaurants/' + RESTAURANT_KEY), profileData)` — `update()` NOT `set()` to preserve `menu` sub-node. Show toast "Profile saved ✓" on success, "Save failed" on error. Availability toggle: `isOpen` boolean stored in the same profile record; toggle calls `update()` immediately without submitting the whole form. Validation: name field must not be empty; phone input validates 10-digit pattern before save. Avatar emoji: text input pre-filled with current emoji or default 🍕. Form inputs: name, owner, phone, email, address, cuisineTags, avgCostForTwo (text), openingHours (text), avatarEmoji, isOpen (toggle). No `<select>` for cuisines — use comma-separated text input to avoid restricting options.
      Files: `c:\xampp\htdocs\zomato_user\zomato_user\restaurant-order\profile.php`
      Verify: Open page — form loads (empty or pre-filled from Firebase); fill name, click Save → DevTools Network shows PATCH to `firebasedatabase.app`; open menu.php afterwards — menu items still present (update did not wipe menu sub-node); no JS console errors.

---

## File Touch List (complete)

| File | Action |
|------|--------|
| `restaurant-order/index.php` | Rewrite (dark theme, keep layout) |
| `restaurant-order/dashboard.php` | Rewrite (new shell, preserve all Firebase JS) |
| `restaurant-order/menu.php` | Rewrite (new shell, add edit + search) |
| `restaurant-order/earnings.php` | Rewrite (replace fake data with Firebase reads) |
| `restaurant-order/profile.php` | Rewrite (add Firebase RTDB read/write) |
| `restaurant-order/php/get_orders.php` | Extend (add stats query to existing response) |
| `restaurant-order/php/update_status.php` | **DO NOT MODIFY** |
| `php/db.php` | **DO NOT MODIFY** |
| `php_firebase/firebase_order.php` | **DO NOT MODIFY** |
| `zomato-common.css` | **DO NOT MODIFY** |
| Anything in `user_side/` | **DO NOT TOUCH** |

---

## Constraints Checklist

- [ ] No new `npm` packages, no new Composer packages
- [ ] Firebase SDK always from `https://www.gstatic.com/firebasejs/10.8.0/` gstatic CDN
- [ ] `firebaseConfig` embedded verbatim in every JS page (as specified)
- [ ] `RESTAURANT_KEY` formula: `name.trim().replace(/[.#$[\]\/]/g,'').replace(/\s+/g,'_')` — default `'Pizza Palace'`
- [ ] `update_status.php` called via `fetch POST` with `{order_code, status}` — no direct Firebase writes from dashboard for status (use the PHP endpoint to keep MySQL in sync)
- [ ] `profile.php` uses `update()` not `set()` — preserves `menu` sub-node under restaurant key
- [ ] All customer-visible pages remain untouched
