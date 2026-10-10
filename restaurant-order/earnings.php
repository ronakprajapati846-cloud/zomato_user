<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Earnings &amp; Payouts — Cravingo Restaurant</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../zomato-common.css">

<style>
/* ============================================================
   ROOT — override zomato-common.css defaults
============================================================ */
:root {
    --bg:       #080a12;
    --panel:    #0f1220;
    --panel2:   #141826;
    --border:   rgba(255,255,255,.08);
    --text:     #fff;
    --muted:    rgba(255,255,255,.55);
    --primary:  #e23744;
    --primary2: #ff5b65;
    --green:    #10b981;
    --amber:    #f59e0b;
    --blue:     #3b82f6;
    --purple:   #8b5cf6;
    --teal:     #14b8a6;
    --shadow:   0 16px 45px rgba(0,0,0,.3);
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    background: radial-gradient(circle at 70% 0%, rgba(226,55,68,.08), transparent 35%), var(--bg);
    color: var(--text);
    font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
    min-height: 100vh;
}

button, input, select { font: inherit; }

/* ============================================================
   TOPBAR
============================================================ */
.topbar {
    height: 68px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 28px;
    background: rgba(15,18,32,.97);
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 200;
    backdrop-filter: blur(14px);
}

.topbar-left { display: flex; align-items: center; gap: 14px; }

.logo-block { display: flex; align-items: center; gap: 10px; }

.logo-icon {
    width: 38px; height: 38px;
    background: linear-gradient(135deg, var(--primary), var(--primary2));
    border-radius: 10px;
    display: grid; place-items: center;
    font-size: 18px;
    box-shadow: 0 6px 20px rgba(226,55,68,.3);
}

.logo-text { font-size: 17px; font-weight: 900; letter-spacing: -.3px; }
.logo-sub  { font-size: 10px; color: var(--muted); font-weight: 600; letter-spacing: .6px; text-transform: uppercase; margin-top: -2px; }

.divider-v { width: 1px; height: 30px; background: var(--border); margin: 0 4px; }
.rest-name-display { font-size: 13px; font-weight: 700; color: var(--muted); }

.topbar-right { display: flex; align-items: center; gap: 16px; }

.logout-link {
    color: #ff6b6b;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    padding: 9px 14px;
    border-radius: 8px;
    border: 1px solid rgba(255,107,107,.25);
    transition: .2s;
}
.logout-link:hover { background: rgba(255,107,107,.1); }

/* ============================================================
   LAYOUT
============================================================ */
.layout { display: flex; min-height: calc(100vh - 68px); }

/* ============================================================
   SIDEBAR
============================================================ */
.sidebar {
    width: 240px;
    flex-shrink: 0;
    background: var(--panel);
    border-right: 1px solid var(--border);
    padding: 24px 0;
    display: flex;
    flex-direction: column;
}

.sidebar-logo-block {
    padding: 0 20px 22px;
    border-bottom: 1px solid var(--border);
    margin-bottom: 14px;
}

.sidebar-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 4px; }

.sidebar-brand-icon {
    width: 34px; height: 34px;
    background: linear-gradient(135deg, var(--primary), var(--primary2));
    border-radius: 9px;
    display: grid; place-items: center;
    font-size: 16px;
    box-shadow: 0 5px 16px rgba(226,55,68,.25);
}

.sidebar-brand-name { font-size: 16px; font-weight: 900; letter-spacing: -.3px; }
.sidebar-brand-sub  { font-size: 10px; color: var(--muted); font-weight: 600; letter-spacing: .8px; text-transform: uppercase; margin-top: 1px; }

.sidebar-section-label {
    padding: 0 20px 8px;
    color: rgba(255,255,255,.3);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.4px;
    text-transform: uppercase;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    color: var(--muted);
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    border-left: 3px solid transparent;
    transition: .2s ease;
}

.sidebar a:hover {
    background: rgba(226,55,68,.08);
    color: #fff;
    border-left-color: rgba(226,55,68,.4);
}

.sidebar a.active {
    background: rgba(226,55,68,.12);
    color: #fff;
    border-left-color: #e23744;
}

.sidebar a .nav-icon { width: 22px; text-align: center; font-size: 16px; }

.sidebar-spacer { flex: 1; }

/* ============================================================
   CONTENT
============================================================ */
.content { flex: 1; min-width: 0; padding: 32px 30px; overflow-x: hidden; }

.page-title { font-size: 26px; font-weight: 900; letter-spacing: -.4px; margin-bottom: 4px; }
.page-sub   { color: var(--muted); font-size: 14px; margin-bottom: 28px; }

/* ============================================================
   STAT CARDS
============================================================ */
.stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
    gap: 16px;
    margin-bottom: 28px;
}

.stat-card {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 22px 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,.2);
    transition: .25s ease;
}

.stat-card:hover { transform: translateY(-3px); border-color: rgba(255,255,255,.14); }

.stat-card .stat-icon  { font-size: 26px; margin-bottom: 10px; }
.stat-card .stat-lbl   { font-size: 11px; color: var(--muted); text-transform: uppercase; font-weight: 700; letter-spacing: .6px; margin-bottom: 6px; }
.stat-card .stat-val   { font-size: 28px; font-weight: 900; color: #fff; }

.stat-card.c-green  .stat-val { color: #10b981; }
.stat-card.c-blue   .stat-val { color: #60a5fa; }
.stat-card.c-purple .stat-val { color: #a78bfa; }
.stat-card.c-amber  .stat-val { color: #fbbf24; }
.stat-card.c-teal   .stat-val { color: #2dd4bf; }
.stat-card.c-red    .stat-val { color: #f87171; }

/* ============================================================
   SECTION BOXES
============================================================ */
.box {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 24px;
}

.box-head {
    padding: 18px 22px;
    border-bottom: 1px solid var(--border);
    font-size: 16px;
    font-weight: 800;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

/* ============================================================
   PAYMENT BREAKDOWN
============================================================ */
.breakdown-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 16px;
    padding: 22px;
}

.breakdown-item {
    background: var(--panel2);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 18px 16px;
    text-align: center;
}

.breakdown-item .b-icon  { font-size: 26px; margin-bottom: 8px; }
.breakdown-item .b-val   { font-size: 26px; font-weight: 900; color: #fff; margin-bottom: 4px; }
.breakdown-item .b-lbl   { font-size: 11px; color: var(--muted); font-weight: 700; text-transform: uppercase; letter-spacing: .5px; }

/* ============================================================
   COMMISSION INFO CARD
============================================================ */
.commission-card {
    background: linear-gradient(135deg, rgba(139,92,246,.15), rgba(59,130,246,.1));
    border: 1px solid rgba(139,92,246,.25);
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 24px;
    display: flex;
    align-items: flex-start;
    gap: 18px;
    flex-wrap: wrap;
}

.commission-icon { font-size: 36px; flex-shrink: 0; }

.commission-text h3 { font-size: 17px; font-weight: 800; margin-bottom: 6px; }
.commission-text p  { font-size: 13px; color: var(--muted); line-height: 1.6; margin-bottom: 4px; }

.commission-badge {
    display: inline-block;
    background: rgba(139,92,246,.2);
    border: 1px solid rgba(139,92,246,.35);
    color: #a78bfa;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 800;
    margin-top: 8px;
}

/* ============================================================
   RECENT COMPLETED ORDERS TABLE
============================================================ */
.orders-table-wrap { overflow-x: auto; }

.orders-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.orders-table th {
    padding: 12px 16px;
    text-align: left;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: var(--muted);
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}

.orders-table td {
    padding: 14px 16px;
    border-bottom: 1px solid rgba(255,255,255,.04);
    vertical-align: middle;
}

.orders-table tr:last-child td { border-bottom: none; }

.orders-table tr:hover td { background: rgba(255,255,255,.02); }

.order-code-cell { font-weight: 800; color: #ff6b6b; }
.amount-cell     { font-weight: 800; color: #10b981; }

/* ============================================================
   EMPTY / LOADING STATES
============================================================ */
.empty-state {
    text-align: center;
    padding: 50px 20px;
    color: var(--muted);
}

.empty-icon { font-size: 40px; margin-bottom: 12px; }

/* ============================================================
   LOADING PULSE
============================================================ */
.loading-pulse {
    display: inline-block;
    width: 80px; height: 22px;
    background: linear-gradient(90deg, var(--panel2) 25%, rgba(255,255,255,.07) 50%, var(--panel2) 75%);
    background-size: 200% 100%;
    animation: pulse 1.4s infinite;
    border-radius: 6px;
}

@keyframes pulse {
    0%   { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* ============================================================
   RESPONSIVE
============================================================ */
@media(max-width: 900px) {
    .sidebar { width: 200px; }
    .content { padding: 22px 18px; }
}

@media(max-width: 768px) {
    .topbar { padding: 0 15px; }
    .divider-v, .rest-name-display { display: none; }
    .layout { flex-direction: column; }
    .sidebar {
        width: 100%;
        flex-direction: row;
        overflow-x: auto;
        padding: 6px 8px;
        border-right: none;
        border-bottom: 1px solid var(--border);
    }
    .sidebar-logo-block, .sidebar-section-label, .sidebar-spacer { display: none; }
    .sidebar a {
        flex-shrink: 0;
        padding: 10px 12px;
        font-size: 12px;
        border-left: none;
        border-bottom: 2px solid transparent;
        border-radius: 7px;
    }
    .sidebar a.active { border-left: none; border-bottom-color: var(--primary); }
    .content { padding: 18px 15px; }
    .stat-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <div class="logo-block">
            <div class="logo-icon">🍕</div>
            <div>
                <div class="logo-text">CRAVINGO</div>
                <div class="logo-sub">Restaurant Partner</div>
            </div>
        </div>
        <div class="divider-v"></div>
        <span class="rest-name-display" id="restNameDisplay">🏪 Pizza Palace</span>
    </div>
    <div class="topbar-right">
        <a href="index.php" class="logout-link">Logout</a>
    </div>
</div>

<!-- LAYOUT -->
<div class="layout">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-logo-block">
            <div class="sidebar-brand">
                <div class="sidebar-brand-icon">🍕</div>
                <div>
                    <div class="sidebar-brand-name">CRAVINGO</div>
                    <div class="sidebar-brand-sub">Restaurant Partner</div>
                </div>
            </div>
        </div>

        <div class="sidebar-section-label">Main Menu</div>

        <a href="dashboard.php">
            <span class="nav-icon">📊</span>
            Dashboard
        </a>
        <a href="dashboard.php">
            <span class="nav-icon">📋</span>
            Orders
        </a>
        <a href="menu.php">
            <span class="nav-icon">🍽️</span>
            Menu
        </a>
        <a href="earnings.php" class="active">
            <span class="nav-icon">💰</span>
            Earnings
        </a>
        <a href="profile.php">
            <span class="nav-icon">🏪</span>
            Profile
        </a>

        <div class="sidebar-spacer"></div>

        <a href="index.php" style="color:#ff6b6b;margin-top:8px;">
            <span class="nav-icon">🚪</span>
            Logout
        </a>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="page-title">Earnings &amp; Payouts</div>
        <div class="page-sub">💰 Real-time sales data from Firebase</div>

        <!-- STAT CARDS -->
        <div class="stat-grid">
            <div class="stat-card c-green">
                <div class="stat-icon">💵</div>
                <div class="stat-lbl">Today's Sales</div>
                <div class="stat-val" id="todaySales">₹0</div>
            </div>
            <div class="stat-card c-blue">
                <div class="stat-icon">📅</div>
                <div class="stat-lbl">This Week</div>
                <div class="stat-val" id="weekSales">₹0</div>
            </div>
            <div class="stat-card c-purple">
                <div class="stat-icon">🗓️</div>
                <div class="stat-lbl">This Month</div>
                <div class="stat-val" id="monthSales">₹0</div>
            </div>
            <div class="stat-card c-amber">
                <div class="stat-icon">📊</div>
                <div class="stat-lbl">Avg Order Value</div>
                <div class="stat-val" id="avgOrder">₹0</div>
            </div>
            <div class="stat-card c-teal">
                <div class="stat-icon">✅</div>
                <div class="stat-lbl">Delivered Today</div>
                <div class="stat-val" id="delivToday">0</div>
            </div>
            <div class="stat-card c-red">
                <div class="stat-icon">🚀</div>
                <div class="stat-lbl">Delivered This Month</div>
                <div class="stat-val" id="delivMonth">0</div>
            </div>
        </div>

        <!-- COMMISSION INFO -->
        <div class="commission-card">
            <div class="commission-icon">🏷️</div>
            <div class="commission-text">
                <h3>Platform Commission Information</h3>
                <p>Cravingo charges a standard commission on each delivered order. This is deducted from your gross sales before settlement.</p>
                <p>Actual settlement amounts depend on your agreement with Cravingo support.</p>
                <span class="commission-badge">12% Standard Tier</span>
            </div>
        </div>

        <!-- PAYMENT BREAKDOWN -->
        <div class="box">
            <div class="box-head">
                <span>💳 Payment Breakdown (This Month)</span>
            </div>
            <div class="breakdown-grid">
                <div class="breakdown-item">
                    <div class="b-icon">💵</div>
                    <div class="b-val" id="codCount">0</div>
                    <div class="b-lbl">COD Orders</div>
                </div>
                <div class="breakdown-item">
                    <div class="b-icon">💳</div>
                    <div class="b-val" id="onlineCount">0</div>
                    <div class="b-lbl">Online Orders</div>
                </div>
                <div class="breakdown-item">
                    <div class="b-icon">📦</div>
                    <div class="b-val" id="delivMonthBreakdown">0</div>
                    <div class="b-lbl">Completed Orders</div>
                </div>
            </div>
        </div>

        <!-- RECENT COMPLETED ORDERS -->
        <div class="box">
            <div class="box-head">
                <span>📋 Recent Completed Orders</span>
                <span id="recentCount" style="font-size:12px;color:var(--muted);font-weight:700;">Loading…</span>
            </div>
            <div id="recentOrdersWrap">
                <div class="empty-state">
                    <div class="empty-icon">🔥</div>
                    Connecting to Firebase…
                </div>
            </div>
        </div>

    </div><!-- /content -->
</div><!-- /layout -->


<!-- FIREBASE -->
<script type="module">

import { initializeApp } from
    "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";

import { getDatabase, ref, onValue } from
    "https://www.gstatic.com/firebasejs/10.8.0/firebase-database.js";

// ============================================================
// CONFIG
// ============================================================
const firebaseConfig = {
    apiKey:            "AIzaSyAbUbJpFJ6rnyLqqnsmNcXFxk7AC0B1YRg",
    authDomain:        "food-delivery-tracking-bbcd3.firebaseapp.com",
    databaseURL:       "https://food-delivery-tracking-bbcd3-default-rtdb.asia-southeast1.firebasedatabase.app",
    projectId:         "food-delivery-tracking-bbcd3",
    storageBucket:     "food-delivery-tracking-bbcd3.firebasestorage.app",
    messagingSenderId: "650295728412",
    appId:             "1:650295728412:web:62f087fb44e202f0c502d9",
    measurementId:     "G-4WQHWE7XE1"
};

// ============================================================
// INIT
// ============================================================
const app = initializeApp(firebaseConfig);
const db  = getDatabase(app);

// ============================================================
// POPULATE RESTAURANT NAME FROM localStorage
// ============================================================
(function () {
    const name =
        localStorage.getItem("restaurant_name") ||
        localStorage.getItem("restaurantName") ||
        "Pizza Palace";
    const el = document.getElementById("restNameDisplay");
    if (el) el.textContent = "🏪 " + name;
})();

// ============================================================
// HELPERS
// ============================================================

/** Format a number as Indian rupees (no decimal). */
function rupees(n) {
    if (!n || isNaN(n)) return "₹0";
    return "₹" + Math.round(n).toLocaleString("en-IN");
}

/** Return a YYYY-MM-DD string for a Date object (local time). */
function ymd(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, "0");
    const d = String(date.getDate()).padStart(2, "0");
    return `${y}-${m}-${d}`;
}

/** Return true if dateStr falls within the last N days (inclusive of today). */
function withinDays(dateStr, n) {
    if (!dateStr) return false;
    const orderDate = new Date(dateStr);
    if (isNaN(orderDate.getTime())) return false;
    const now  = new Date();
    const diff = (now.getTime() - orderDate.getTime()) / (1000 * 60 * 60 * 24);
    return diff >= 0 && diff < n;
}

/** Return true if dateStr is today (local date). */
function isToday(dateStr) {
    if (!dateStr) return false;
    const orderDate = new Date(dateStr);
    if (isNaN(orderDate.getTime())) return false;
    return ymd(orderDate) === ymd(new Date());
}

/** Format a date string into a readable label. */
function fmtDate(dateStr) {
    if (!dateStr) return "—";
    const d = new Date(dateStr);
    if (isNaN(d.getTime())) return dateStr;
    return d.toLocaleDateString("en-IN", { day: "2-digit", month: "short", year: "numeric" });
}

/** Escape HTML to prevent XSS. */
function esc(str) {
    return String(str || "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");
}

// ============================================================
// DUAL-STRUCTURE TRAVERSAL — same pattern as dashboard.php
// ============================================================
function extractOrders(data) {
    if (!data || typeof data !== "object") return [];

    const raw = [];

    Object.keys(data).forEach(customerKey => {
        const customerNode = data[customerKey];
        if (!customerNode || typeof customerNode !== "object") return;

        // OLD flat structure — the node itself looks like an order
        const looksLikeOrder =
            customerNode.order_code  ||
            customerNode.customer_name ||
            customerNode.items        ||
            customerNode.total_amount;

        if (looksLikeOrder) {
            raw.push({
                firebaseKey: customerKey,
                orderCode:   customerNode.order_code || customerKey,
                ...customerNode
            });
            return;
        }

        // NEW nested structure — customerKey / orderCode / orderData
        Object.keys(customerNode).forEach(orderCode => {
            const order = customerNode[orderCode];
            if (!order || typeof order !== "object") return;
            raw.push({
                firebaseKey: customerKey + "/" + orderCode,
                orderCode:   orderCode,
                ...order
            });
        });
    });

    // Deduplicate by order_code
    const seen    = new Set();
    const deduped = [];
    raw.forEach(o => {
        const code = String(o.order_code || o.firebaseKey || "");
        if (code && seen.has(code)) return;
        if (code) seen.add(code);
        deduped.push(o);
    });

    return deduped;
}

// ============================================================
// RENDER RECENT COMPLETED ORDERS TABLE
// ============================================================
function renderRecentOrders(orders) {
    const wrap  = document.getElementById("recentOrdersWrap");
    const count = document.getElementById("recentCount");
    if (!wrap) return;

    // Filter delivered/completed, sort newest first, take top 10
    const delivered = orders
        .filter(o => {
            const s = String(o.status || "").toLowerCase();
            return s === "delivered" || s === "completed";
        })
        .sort((a, b) => {
            const ta = new Date(a.placed_at || a.created_at || 0).getTime();
            const tb = new Date(b.placed_at || b.created_at || 0).getTime();
            return tb - ta;
        })
        .slice(0, 10);

    if (count) count.textContent = delivered.length + " completed orders shown";

    if (delivered.length === 0) {
        wrap.innerHTML = `
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                No completed orders found.
            </div>`;
        return;
    }

    const rows = delivered.map(o => {
        const code     = esc(o.order_code || o.firebaseKey || "—");
        const customer = esc(o.customer_name || o.name || "—");
        const total    = parseFloat(o.total_amount || o.total || 0);
        const date     = fmtDate(o.placed_at || o.created_at || "");
        return `
            <tr>
                <td class="order-code-cell">${code}</td>
                <td>${customer}</td>
                <td class="amount-cell">${rupees(total)}</td>
                <td style="color:var(--muted)">${date}</td>
            </tr>`;
    }).join("");

    wrap.innerHTML = `
        <div class="orders-table-wrap">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </div>`;
}

// ============================================================
// MAIN LISTENER
// ============================================================
onValue(ref(db, "orders"), (snapshot) => {

    const orders = extractOrders(snapshot.val());

    // ---- Date helpers ----
    const todayStr = ymd(new Date());

    // ---- Compute stats ----
    let todaySales  = 0;
    let weekSales   = 0;
    let monthSales  = 0;
    let delivToday  = 0;
    let delivWeek   = 0;
    let delivMonth  = 0;
    let codCount    = 0;
    let onlineCount = 0;

    orders.forEach(o => {
        const status    = String(o.status || "").toLowerCase();
        const cancelled = (status === "cancelled" || status === "rejected");
        const delivered = (status === "delivered" || status === "completed");
        const amount    = parseFloat(o.total_amount || o.total || 0);
        const dateStr   = o.placed_at || o.created_at || "";
        const payment   = String(o.payment_method || o.payment_type || "").toLowerCase();

        // Today's sales (non-cancelled)
        if (!cancelled && isToday(dateStr)) {
            todaySales += amount;
        }

        // Week sales (non-cancelled)
        if (!cancelled && withinDays(dateStr, 7)) {
            weekSales += amount;
        }

        // Month sales (non-cancelled)
        if (!cancelled && withinDays(dateStr, 30)) {
            monthSales += amount;
        }

        // Delivered counts
        if (delivered) {
            if (isToday(dateStr))         delivToday++;
            if (withinDays(dateStr,  7))  delivWeek++;
            if (withinDays(dateStr, 30))  delivMonth++;
        }

        // Payment breakdown (this month, non-cancelled)
        if (!cancelled && withinDays(dateStr, 30)) {
            if (payment === "cod" || payment === "cash") {
                codCount++;
            } else {
                onlineCount++;
            }
        }
    });

    // Avg order value = week sales / delivered week (avoid div-by-zero)
    const avgOrder = delivWeek > 0 ? weekSales / delivWeek : 0;

    // ---- Update DOM ----
    document.getElementById("todaySales").textContent  = rupees(todaySales);
    document.getElementById("weekSales").textContent   = rupees(weekSales);
    document.getElementById("monthSales").textContent  = rupees(monthSales);
    document.getElementById("avgOrder").textContent    = rupees(avgOrder);
    document.getElementById("delivToday").textContent  = delivToday;
    document.getElementById("delivMonth").textContent  = delivMonth;
    document.getElementById("codCount").textContent    = codCount;
    document.getElementById("onlineCount").textContent = onlineCount;
    document.getElementById("delivMonthBreakdown").textContent = delivMonth;

    // Render table
    renderRecentOrders(orders);
});

</script>
</body>
</html>
