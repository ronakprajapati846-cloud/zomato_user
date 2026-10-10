<?php
/*
|--------------------------------------------------------------------------
| CRAVINGO RESTAURANT — ORDER MANAGEMENT  (orders.php)
|--------------------------------------------------------------------------
| Dedicated order management page.
| Loads orders from Firebase RTDB in real time.
| Status updates → POST php/update_status.php (syncs MySQL + Firebase).
|--------------------------------------------------------------------------
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Management — Cravingo Restaurant</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../zomato-common.css">

<style>
:root{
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
}

*{box-sizing:border-box;margin:0;padding:0}

body{
    background:radial-gradient(circle at 70% 0%,rgba(226,55,68,.08),transparent 35%),var(--bg);
    color:var(--text);
    font-family:'Plus Jakarta Sans','Inter',system-ui,-apple-system,sans-serif;
    min-height:100vh;
}

button,input,select{font:inherit}

/* ── TOPBAR ─────────────────────────────────────────────── */
.topbar{
    height:68px;display:flex;align-items:center;justify-content:space-between;
    padding:0 28px;background:rgba(15,18,32,.97);border-bottom:1px solid var(--border);
    position:sticky;top:0;z-index:200;backdrop-filter:blur(14px);
}
.topbar-left{display:flex;align-items:center;gap:14px}
.logo-block{display:flex;align-items:center;gap:10px}
.logo-icon{
    width:38px;height:38px;background:linear-gradient(135deg,var(--primary),var(--primary2));
    border-radius:10px;display:grid;place-items:center;font-size:18px;
    box-shadow:0 6px 20px rgba(226,55,68,.3);
}
.logo-text{font-size:17px;font-weight:900;letter-spacing:-.3px}
.logo-sub{font-size:10px;color:var(--muted);font-weight:600;letter-spacing:.6px;text-transform:uppercase;margin-top:-2px}
.divider-v{width:1px;height:30px;background:var(--border);margin:0 4px}
.rest-name-display{font-size:13px;font-weight:700;color:var(--muted)}
.topbar-right{display:flex;align-items:center;gap:16px}
.status-toggle-wrap{display:flex;align-items:center;gap:10px}
#restStatus{font-size:13px;font-weight:700;color:var(--green)}
.toggle-switch{
    width:52px;height:28px;border-radius:14px;background:var(--green);
    position:relative;cursor:pointer;transition:background .3s;flex-shrink:0;border:none;outline:none;
}
.toggle-ball{
    position:absolute;width:22px;height:22px;background:#fff;border-radius:50%;
    top:3px;left:27px;transition:left .3s;box-shadow:0 2px 6px rgba(0,0,0,.3);
}
.notif-btn{
    background:rgba(255,255,255,.06);border:1px solid var(--border);color:#fff;
    padding:8px 12px;border-radius:9px;cursor:pointer;font-size:16px;transition:.2s;
}
.notif-btn:hover{background:rgba(255,255,255,.12)}
.logout-link{
    color:#ff6b6b;text-decoration:none;font-size:13px;font-weight:700;
    padding:9px 14px;border-radius:8px;border:1px solid rgba(255,107,107,.25);transition:.2s;
}
.logout-link:hover{background:rgba(255,107,107,.1)}

/* ── LAYOUT ────────────────────────────────────────────── */
.layout{display:flex;min-height:calc(100vh - 68px)}

/* ── SIDEBAR ───────────────────────────────────────────── */
.sidebar{
    width:240px;flex-shrink:0;background:var(--panel);
    border-right:1px solid var(--border);padding:24px 0;display:flex;flex-direction:column;
}
.sidebar-logo-block{padding:0 20px 22px;border-bottom:1px solid var(--border);margin-bottom:14px}
.sidebar-brand{display:flex;align-items:center;gap:10px;margin-bottom:4px}
.sidebar-brand-icon{
    width:34px;height:34px;background:linear-gradient(135deg,var(--primary),var(--primary2));
    border-radius:9px;display:grid;place-items:center;font-size:16px;
    box-shadow:0 5px 16px rgba(226,55,68,.25);
}
.sidebar-brand-name{font-size:16px;font-weight:900;letter-spacing:-.3px}
.sidebar-brand-sub{font-size:10px;color:var(--muted);font-weight:600;letter-spacing:.8px;text-transform:uppercase;margin-top:1px}
.sidebar-section-label{
    padding:0 20px 8px;color:rgba(255,255,255,.3);font-size:10px;
    font-weight:800;letter-spacing:1.4px;text-transform:uppercase;
}
.sidebar a{
    display:flex;align-items:center;gap:12px;padding:12px 20px;
    color:var(--muted);text-decoration:none;font-size:13px;font-weight:700;
    border-left:3px solid transparent;transition:.2s ease;
}
.sidebar a:hover{background:rgba(226,55,68,.08);color:#fff;border-left-color:rgba(226,55,68,.4)}
.sidebar a.active{background:rgba(226,55,68,.12);color:#fff;border-left-color:#e23744}
.sidebar a .nav-icon{width:22px;text-align:center;font-size:16px}
.sidebar-spacer{flex:1}

/* ── CONTENT ───────────────────────────────────────────── */
.content{flex:1;min-width:0;padding:32px 30px;overflow-x:hidden}
.page-title{font-size:26px;font-weight:900;letter-spacing:-.4px;margin-bottom:4px}
.page-sub{color:var(--muted);font-size:14px;margin-bottom:28px}

/* ── STAT STRIP ────────────────────────────────────────── */
.stat-strip{
    display:flex;gap:12px;flex-wrap:wrap;margin-bottom:22px;
}
.stat-chip{
    background:var(--panel);border:1px solid var(--border);border-radius:12px;
    padding:14px 18px;flex:1;min-width:110px;cursor:pointer;transition:.2s;
}
.stat-chip:hover{border-color:rgba(255,255,255,.14);transform:translateY(-2px)}
.stat-chip.active-chip{border-color:var(--primary);background:rgba(226,55,68,.1)}
.stat-chip .chip-val{font-size:22px;font-weight:900}
.stat-chip .chip-lbl{font-size:10.5px;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;font-weight:700;margin-top:3px}
.chip-red    .chip-val{color:#ff6b6b}
.chip-amber  .chip-val{color:#fbbf24}
.chip-blue   .chip-val{color:#60a5fa}
.chip-purple .chip-val{color:#a78bfa}
.chip-teal   .chip-val{color:#2dd4bf}
.chip-green  .chip-val{color:#34d399}
.chip-muted  .chip-val{color:#f87171}

/* ── FILTER BAR ────────────────────────────────────────── */
.filter-bar{
    display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:20px;
    background:var(--panel);border:1px solid var(--border);border-radius:14px;padding:14px 18px;
}
.filter-tabs{display:flex;gap:6px;flex-wrap:wrap;flex:1}
.filter-tab{
    padding:7px 14px;border:1px solid var(--border);border-radius:20px;background:transparent;
    color:var(--muted);font-size:12px;font-weight:700;cursor:pointer;transition:.2s;white-space:nowrap;
}
.filter-tab:hover{background:rgba(255,255,255,.06);color:#fff}
.filter-tab.active{background:rgba(226,55,68,.18);border-color:rgba(226,55,68,.4);color:#ff7b83}
.search-input{
    padding:9px 14px;background:#0b0e18;border:1px solid var(--border);border-radius:9px;
    color:#fff;font-size:13px;width:200px;outline:none;transition:.2s;
}
.search-input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(226,55,68,.1)}
.search-input::placeholder{color:rgba(255,255,255,.3)}

.date-input{
    padding:9px 14px;background:#0b0e18;border:1px solid var(--border);border-radius:9px;
    color:#fff;font-size:13px;outline:none;transition:.2s;color-scheme:dark;
}
.date-input:focus{border-color:var(--primary)}

/* ── ORDERS BOX ────────────────────────────────────────── */
.orders-box{background:var(--panel);border:1px solid var(--border);border-radius:14px;overflow:hidden;margin-bottom:28px}
.box-head{padding:18px 22px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.box-head h3{font-size:16px;font-weight:800}

/* ── ORDER ROW ─────────────────────────────────────────── */
.order-row{padding:18px 22px;border-bottom:1px solid rgba(255,255,255,.04);transition:.15s}
.order-row:last-child{border-bottom:none}
.order-row:hover{background:rgba(255,255,255,.02)}
.order-row-inner{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;flex-wrap:wrap}
.order-left{flex:1;min-width:220px}
.order-badge-row{display:flex;align-items:center;gap:8px;margin-bottom:6px;flex-wrap:wrap}
.order-id{font-weight:900;font-size:15px;color:#ff6b6b}
.order-items{font-size:13px;color:rgba(255,255,255,.8);margin:4px 0;line-height:1.45}
.order-meta{display:flex;gap:14px;flex-wrap:wrap;margin-top:5px;font-size:12px;color:rgba(255,255,255,.45)}
.order-time{font-size:11px;color:rgba(255,255,255,.3);margin-top:4px}
.order-right{display:flex;flex-direction:column;align-items:flex-end;gap:10px;flex-shrink:0}
.order-total{font-size:18px;font-weight:900;color:#fff}
.order-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap;justify-content:flex-end}

/* ── BADGES ────────────────────────────────────────────── */
.badge{padding:4px 11px;border-radius:20px;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap}
.badge.new     {background:rgba(245,158,11,.15);color:#fbbf24;border:1px solid rgba(245,158,11,.3)}
.badge.accepted{background:rgba(59,130,246,.15);color:#60a5fa;border:1px solid rgba(59,130,246,.3)}
.badge.preparing{background:rgba(139,92,246,.15);color:#a78bfa;border:1px solid rgba(139,92,246,.3)}
.badge.ready   {background:rgba(20,184,166,.15);color:#2dd4bf;border:1px solid rgba(20,184,166,.3)}
.badge.delivered{background:rgba(16,185,129,.1);color:#34d399;border:1px solid rgba(16,185,129,.25)}
.badge.cancelled{background:rgba(239,68,68,.12);color:#f87171;border:1px solid rgba(239,68,68,.25)}

/* ── ACTION BUTTONS ────────────────────────────────────── */
.action-btn{padding:9px 16px;border:none;border-radius:8px;font-size:12px;font-weight:800;cursor:pointer;transition:.2s;white-space:nowrap}
.action-btn:hover{opacity:.88;transform:translateY(-1px)}
.btn-accept {background:#10b981;color:#fff}
.btn-reject {background:rgba(239,68,68,.85);color:#fff}
.btn-prepare{background:var(--blue);color:#fff}
.btn-ready  {background:var(--teal);color:#fff}

.awaiting-badge{
    display:flex;align-items:center;gap:8px;background:rgba(20,184,166,.1);
    border:1px solid rgba(20,184,166,.25);padding:8px 14px;border-radius:9px;
    font-size:12px;font-weight:700;color:#2dd4bf;
}
.countdown-pill{
    display:flex;align-items:center;gap:8px;background:rgba(245,158,11,.12);
    border:1px solid rgba(245,158,11,.28);padding:7px 14px;border-radius:9px;
    font-size:12px;color:#fbbf24;font-weight:700;
}
.countdown-pill .cd-num{font-size:20px;font-weight:900;color:#f59e0b}

/* ── EMPTY/LOADING ─────────────────────────────────────── */
.empty-state{text-align:center;padding:60px 20px;color:var(--muted)}
.empty-icon{font-size:44px;margin-bottom:12px}

/* ── RESPONSIVE ────────────────────────────────────────── */
@media(max-width:900px){.sidebar{width:200px}.content{padding:22px 18px}}
@media(max-width:768px){
    .topbar{padding:0 15px}
    .divider-v,.rest-name-display{display:none}
    .layout{flex-direction:column}
    .sidebar{width:100%;flex-direction:row;overflow-x:auto;padding:6px 8px;border-right:none;border-bottom:1px solid var(--border)}
    .sidebar-logo-block,.sidebar-section-label,.sidebar-spacer{display:none}
    .sidebar a{flex-shrink:0;padding:10px 12px;font-size:12px;border-left:none;border-bottom:2px solid transparent;border-radius:7px}
    .sidebar a.active{border-left:none;border-bottom-color:var(--primary)}
    .content{padding:18px 15px}
    .filter-bar{padding:10px 12px}
    .search-input,.date-input{width:100%}
    .order-row-inner{flex-direction:column}
    .order-right{align-items:flex-start}
    .stat-strip{gap:8px}
    .stat-chip{min-width:90px;padding:11px 14px}
}
</style>
</head>
<body>

<!-- ── TOPBAR ─────────────────────────────────────────────── -->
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
        <div class="status-toggle-wrap">
            <span id="restStatus">🟢 Accepting Orders</span>
            <button id="restToggleSwitch" class="toggle-switch" aria-label="Toggle restaurant status">
                <div id="restToggleBall" class="toggle-ball"></div>
            </button>
        </div>
        <button class="notif-btn" title="Notifications">🔔</button>
        <a href="index.php" class="logout-link">Logout</a>
    </div>
</div>

<!-- ── MAIN LAYOUT ─────────────────────────────────────────── -->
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
        <a href="orders.php" class="active">
            <span class="nav-icon">📋</span>
            Orders
        </a>
        <a href="menu.php">
            <span class="nav-icon">🍽️</span>
            Menu
        </a>
        <a href="earnings.php">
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
        <div class="page-title">📋 Order Management</div>
        <div class="page-sub">View, accept, and manage all customer orders in real time</div>

        <!-- STAT CHIPS (clickable filter shortcuts) -->
        <div class="stat-strip">
            <div class="stat-chip chip-red" onclick="setFilter('all')" id="chip-all">
                <div class="chip-val" id="chipTotal">0</div>
                <div class="chip-lbl">All Orders</div>
            </div>
            <div class="stat-chip chip-amber" onclick="setFilter('new')" id="chip-new">
                <div class="chip-val" id="chipPending">0</div>
                <div class="chip-lbl">Pending</div>
            </div>
            <div class="stat-chip chip-blue" onclick="setFilter('accepted')" id="chip-accepted">
                <div class="chip-val" id="chipAccepted">0</div>
                <div class="chip-lbl">Accepted</div>
            </div>
            <div class="stat-chip chip-purple" onclick="setFilter('preparing')" id="chip-preparing">
                <div class="chip-val" id="chipPreparing">0</div>
                <div class="chip-lbl">Preparing</div>
            </div>
            <div class="stat-chip chip-teal" onclick="setFilter('ready')" id="chip-ready">
                <div class="chip-val" id="chipReady">0</div>
                <div class="chip-lbl">Ready</div>
            </div>
            <div class="stat-chip chip-green" onclick="setFilter('delivered')" id="chip-delivered">
                <div class="chip-val" id="chipDelivered">0</div>
                <div class="chip-lbl">Delivered</div>
            </div>
            <div class="stat-chip chip-muted" onclick="setFilter('cancelled')" id="chip-cancelled">
                <div class="chip-val" id="chipCancelled">0</div>
                <div class="chip-lbl">Cancelled</div>
            </div>
        </div>

        <!-- FILTER BAR -->
        <div class="filter-bar">
            <div class="filter-tabs" id="filterTabs">
                <button class="filter-tab active" data-status="all">All</button>
                <button class="filter-tab" data-status="new">Pending</button>
                <button class="filter-tab" data-status="accepted">Accepted</button>
                <button class="filter-tab" data-status="preparing">Preparing</button>
                <button class="filter-tab" data-status="ready">Ready</button>
                <button class="filter-tab" data-status="delivered">Delivered</button>
                <button class="filter-tab" data-status="cancelled">Cancelled</button>
            </div>
            <input type="text"  id="orderSearch" class="search-input" placeholder="🔍 Search order ID…" autocomplete="off">
            <input type="date"  id="dateFilter"  class="date-input"   title="Filter by date">
        </div>

        <!-- ORDERS BOX -->
        <div class="orders-box">
            <div class="box-head">
                <h3>📋 Incoming &amp; Active Orders</h3>
                <span id="orderCountDisplay" style="font-size:13px;color:#f59e0b;font-weight:700;">0 orders</span>
            </div>
            <div id="ordersList">
                <div class="empty-state">
                    <div class="empty-icon">🔥</div>
                    Connecting to Firebase…
                </div>
            </div>
        </div>

    </div><!-- /content -->
</div><!-- /layout -->


<!-- ── FIREBASE ─────────────────────────────────────────────── -->
<script type="module">

import { initializeApp }                      from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
import { getDatabase, ref, onValue, update }  from "https://www.gstatic.com/firebasejs/10.8.0/firebase-database.js";
import { getFirestore, doc, updateDoc }       from "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";
import { getAuth, onAuthStateChanged }        from "https://www.gstatic.com/firebasejs/10.8.0/firebase-auth.js";

// ── CONFIG ────────────────────────────────────────────────────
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

const app         = initializeApp(firebaseConfig);
const db          = getDatabase(app);
const firestoreDb = getFirestore(app);
const auth        = getAuth(app);

// ── AUTH GUARD ────────────────────────────────────────────────
onAuthStateChanged(auth, (user) => {
    if (!user) { window.location.replace("index.php"); }
});

// ── STATE ─────────────────────────────────────────────────────
let allOrders        = [];
let lastOrderIds     = new Set();
let firstLoad        = true;
let alertInterval    = null;
const activeTimers   = {};
let activeFilter     = "all";
let searchQuery      = "";
let dateFilter       = "";
let restaurantOpen   = true;

// ── POPULATE RESTAURANT NAME ──────────────────────────────────
(function(){
    const name = localStorage.getItem("restaurant_name") ||
                 localStorage.getItem("restaurantName")  || "Pizza Palace";
    const el = document.getElementById("restNameDisplay");
    if (el) el.textContent = "🏪 " + name;
})();

// ── FIREBASE LISTENER ─────────────────────────────────────────
const ordersRef = ref(db, "orders");

onValue(ordersRef, (snapshot) => {
    const data = snapshot.val();
    if (!data) { allOrders = []; updateStats(); renderOrders(); firstLoad = false; return; }

    const raw = [];

    Object.keys(data).forEach(customerKey => {
        const node = data[customerKey];
        if (!node || typeof node !== "object") return;

        const isFlat = node.order_code || node.customer_name || node.items || node.total_amount;
        if (isFlat) {
            raw.push({ firebaseKey: customerKey, customerKey: "", orderCode: node.order_code || customerKey, ...node });
            return;
        }
        Object.keys(node).forEach(orderCode => {
            const o = node[orderCode];
            if (!o || typeof o !== "object") return;
            raw.push({ firebaseKey: customerKey + "/" + orderCode, customerKey, orderCode, ...o });
        });
    });

    // Deduplicate
    const seen = new Set();
    const deduped = raw.filter(o => {
        const code = String(o.order_code || o.firebaseKey);
        if (seen.has(code)) return false;
        seen.add(code); return true;
    });

    // Sort newest first
    deduped.sort((a, b) =>
        new Date(b.placed_at || b.created_at || 0) - new Date(a.placed_at || a.created_at || 0)
    );

    // New-order detection
    deduped.forEach(o => {
        const code = String(o.order_code || o.firebaseKey);
        if (!lastOrderIds.has(code)) {
            if (!firstLoad) { startAlertTune(); showBrowserNotification(o); }
            lastOrderIds.add(code);
        }
    });
    firstLoad = false;

    // Map to internal format
    allOrders = deduped.map(dbOrder => {
        const code = String(dbOrder.order_code || dbOrder.firebaseKey);
        const existing = allOrders.find(o => o.order_code === code);

        let parsedItems = [];
        if (Array.isArray(dbOrder.items))                   parsedItems = dbOrder.items;
        else if (dbOrder.items && typeof dbOrder.items === "object") parsedItems = Object.values(dbOrder.items);
        else if (typeof dbOrder.items === "string") {
            try { parsedItems = JSON.parse(dbOrder.items); } catch(_){}
        }

        let currentStatus = mapStatus(dbOrder.status);
        if (existing && (existing.hotelStatus === "preparing" || existing.hotelStatus === "ready")) {
            currentStatus = existing.hotelStatus;
        }

        return {
            firebaseKey: dbOrder.firebaseKey,
            customerKey: dbOrder.customerKey || "",
            orderCode:   code,
            order_code:  code,
            customer:    dbOrder.customer_name || dbOrder.name || "Customer",
            phone:       dbOrder.customer_phone || dbOrder.phone || "",
            address:     buildAddress(dbOrder),
            items:       parsedItems,
            total:       parseFloat(dbOrder.total_amount || dbOrder.total || 0),
            hotelStatus: currentStatus,
            time:        formatTime(dbOrder),
            placedDate:  dbOrder.placed_at || dbOrder.created_at || "",
            countdown:   existing ? (existing.countdown || 0) : 0,
            payment:     dbOrder.payment_method || ""
        };
    });

    if (!allOrders.some(o => o.hotelStatus === "new")) stopAlertTune();

    updateStats();
    renderOrders();
});

// ── HELPERS ───────────────────────────────────────────────────
function buildAddress(o) {
    let a = o.delivery_address || o.address || "";
    if (o.delivery_city) a += (a ? ", " : "") + o.delivery_city;
    return a;
}

function formatTime(o) {
    const v = o.placed_at || o.created_at;
    if (!v) return "";
    try { return new Date(v).toLocaleString(); } catch(_) { return String(v); }
}

function mapStatus(s) {
    if (s === "pending")        return "new";
    if (s === "hotel_accepted") return "accepted";
    if (s === "preparing")      return "preparing";
    if (s === "ready")          return "ready";
    if (s === "rejected")       return "cancelled";
    if (s === "cancelled")      return "cancelled";
    if (s === "delivered")      return "delivered";
    if (s === "picked_up")      return "ready";
    return s || "new";
}

function escapeHtml(v) {
    if (v === null || v === undefined) return "";
    return String(v).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;")
                    .replace(/"/g,"&quot;").replace(/'/g,"&#039;");
}

// ── STATS ─────────────────────────────────────────────────────
function updateStats() {
    const total     = allOrders.length;
    const pending   = allOrders.filter(o => o.hotelStatus === "new").length;
    const accepted  = allOrders.filter(o => o.hotelStatus === "accepted").length;
    const preparing = allOrders.filter(o => o.hotelStatus === "preparing").length;
    const ready     = allOrders.filter(o => o.hotelStatus === "ready").length;
    const delivered = allOrders.filter(o => o.hotelStatus === "delivered").length;
    const cancelled = allOrders.filter(o => o.hotelStatus === "cancelled").length;
    const active    = pending + accepted + preparing + ready;

    document.getElementById("chipTotal").textContent     = total;
    document.getElementById("chipPending").textContent   = pending;
    document.getElementById("chipAccepted").textContent  = accepted;
    document.getElementById("chipPreparing").textContent = preparing;
    document.getElementById("chipReady").textContent     = ready;
    document.getElementById("chipDelivered").textContent = delivered;
    document.getElementById("chipCancelled").textContent = cancelled;
    document.getElementById("orderCountDisplay").textContent =
        active + " active order" + (active !== 1 ? "s" : "");
}

// ── RENDER ────────────────────────────────────────────────────
function renderOrders() {
    const list = document.getElementById("ordersList");

    let visible = allOrders.filter(o => {
        if (activeFilter !== "all" && o.hotelStatus !== activeFilter) return false;
        if (searchQuery && !o.order_code.toLowerCase().includes(searchQuery)) return false;
        if (dateFilter && o.placedDate) {
            const orderDate = o.placedDate.substring(0, 10); // YYYY-MM-DD
            if (orderDate !== dateFilter) return false;
        }
        return true;
    });

    if (visible.length === 0) {
        list.innerHTML = `<div class="empty-state">
            <div class="empty-icon">${allOrders.length === 0 ? "🍽️" : "🔍"}</div>
            ${allOrders.length === 0 ? "Waiting for incoming customer orders…" : "No orders match the current filter."}
        </div>`;
        return;
    }

    list.innerHTML = visible.map(order => {
        const itemsList = order.items.length > 0
            ? order.items.map(item => typeof item === "string" ? item
                : (item.item_name || item.name || "Item") + " ×" + (item.quantity || 1)).join(", ")
            : "Order Items";

        const status = order.hotelStatus;

        const badges = {
            new:       `<span class="badge new">⏳ Pending</span>`,
            accepted:  `<span class="badge accepted">✅ Accepted</span>`,
            preparing: `<span class="badge preparing">👨‍🍳 Preparing</span>`,
            ready:     `<span class="badge ready">🛵 Ready for Pickup</span>`,
            delivered: `<span class="badge delivered">✓ Delivered</span>`,
            cancelled: `<span class="badge cancelled">❌ Cancelled</span>`
        };

        let actionHtml = "";
        if (status === "new") {
            actionHtml = `
                <button class="action-btn btn-accept" onclick="acceptOrder('${escapeHtml(order.order_code)}')">✅ Accept</button>
                <button class="action-btn btn-reject" onclick="rejectOrder('${escapeHtml(order.order_code)}')">❌ Reject</button>`;
        } else if (status === "accepted") {
            actionHtml = `
                <button class="action-btn btn-prepare" onclick="startPreparing('${escapeHtml(order.order_code)}')">👨‍🍳 Start Preparing</button>
                <button class="action-btn btn-reject"  onclick="rejectOrder('${escapeHtml(order.order_code)}')">❌ Cancel</button>`;
        } else if (status === "preparing") {
            const secs = order.countdown > 0 ? order.countdown : 0;
            actionHtml = secs > 0
                ? `<div class="countdown-pill">🚀 Auto-ready in <span id="cd-${escapeHtml(order.order_code)}" class="cd-num">${secs}s</span></div>`
                : `<button class="action-btn btn-ready" onclick="markReady('${escapeHtml(order.order_code)}')">🛵 Mark Ready</button>`;
        } else if (status === "ready") {
            actionHtml = `<div class="awaiting-badge">🛵 Awaiting Pickup</div>`;
        }

        const rowBg = status === "new"
            ? "background:rgba(16,185,129,.04);border-left:3px solid #10b981;"
            : (status === "accepted" ? "background:rgba(59,130,246,.04);" : "");

        return `
        <div class="order-row" style="${rowBg}">
            <div class="order-row-inner">
                <div class="order-left">
                    <div class="order-badge-row">
                        <span class="order-id">#${escapeHtml(order.order_code)}</span>
                        ${badges[status] || ""}
                        ${order.payment ? `<span style="font-size:11px;color:var(--muted);padding:3px 8px;border:1px solid var(--border);border-radius:10px;">${escapeHtml(order.payment)}</span>` : ""}
                    </div>
                    <div class="order-items">${escapeHtml(itemsList)}</div>
                    <div class="order-meta">
                        <span>👤 ${escapeHtml(order.customer)}</span>
                        ${order.phone   ? `<span>📞 ${escapeHtml(order.phone)}</span>`   : ""}
                        ${order.address ? `<span>📍 ${escapeHtml(order.address)}</span>` : ""}
                    </div>
                    <div class="order-time">🕐 ${escapeHtml(order.time)}</div>
                </div>
                <div class="order-right">
                    <div class="order-total">₹${Number(order.total || 0).toFixed(0)}</div>
                    <div class="order-actions">${actionHtml}</div>
                </div>
            </div>
        </div>`;
    }).join("");
}

// ── FILTER INTERACTIONS ───────────────────────────────────────
window.setFilter = function(status) {
    activeFilter = status;
    document.querySelectorAll(".filter-tab").forEach(t => {
        t.classList.toggle("active", t.dataset.status === status);
    });
    document.querySelectorAll(".stat-chip").forEach(c => {
        c.classList.toggle("active-chip", c.id === "chip-" + status);
    });
    renderOrders();
};

document.getElementById("filterTabs").addEventListener("click", e => {
    const btn = e.target.closest(".filter-tab");
    if (!btn) return;
    setFilter(btn.dataset.status);
});

document.getElementById("orderSearch").addEventListener("input", e => {
    searchQuery = e.target.value.trim().toLowerCase();
    renderOrders();
});

document.getElementById("dateFilter").addEventListener("change", e => {
    dateFilter = e.target.value; // YYYY-MM-DD or ""
    renderOrders();
});

// ── STATUS UPDATE HELPERS ─────────────────────────────────────
async function callUpdateStatus(orderCode, status) {
    try {
        const res  = await fetch("php/update_status.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ order_code: String(orderCode), status })
        });
        const json = await res.json();
        return json.success !== false;
    } catch (_) { return false; }
}

async function updateFirebaseOrder(order, status) {
    try {
        const key  = order.firebaseKey;
        if (!key) return false;
        const path = (order.customerKey && order.orderCode)
            ? "orders/" + order.customerKey + "/" + order.orderCode
            : "orders/" + key;
        await update(ref(db, path), { status, updated_at: new Date().toISOString() });
        const code = order.orderCode || order.order_code || key;
        if (code) {
            try {
                await updateDoc(doc(firestoreDb, "orders", String(code)), {
                    status, order_status: status, updated_at: new Date().toISOString()
                });
            } catch(_) {}
        }
        return true;
    } catch(err) { alert("Firebase update failed:\n" + err.message); return false; }
}

// ── ORDER ACTIONS ─────────────────────────────────────────────
async function acceptOrder(orderCode) {
    orderCode = String(orderCode);
    const idx = allOrders.findIndex(o => o.order_code === orderCode);
    if (idx === -1) return;
    const order = allOrders[idx];
    stopAlertTune();
    allOrders[idx].hotelStatus = "accepted";
    updateStats(); renderOrders();
    await callUpdateStatus(orderCode, "hotel_accepted");
    await updateFirebaseOrder(order, "hotel_accepted");
}

async function startPreparing(orderCode) {
    orderCode = String(orderCode);
    const idx = allOrders.findIndex(o => o.order_code === orderCode);
    if (idx === -1) return;
    const order = allOrders[idx];
    allOrders[idx].hotelStatus = "preparing";
    allOrders[idx].countdown   = 5;
    updateStats(); renderOrders();
    await callUpdateStatus(orderCode, "preparing");
    await updateFirebaseOrder(order, "preparing");

    let seconds = 5;
    if (activeTimers[orderCode]) clearInterval(activeTimers[orderCode]);
    activeTimers[orderCode] = setInterval(async () => {
        seconds--;
        const ci = allOrders.findIndex(o => o.order_code === orderCode);
        if (ci === -1) { clearInterval(activeTimers[orderCode]); delete activeTimers[orderCode]; return; }
        allOrders[ci].countdown = seconds;
        const cdEl = document.getElementById("cd-" + orderCode);
        if (cdEl) cdEl.textContent = seconds + "s";
        if (seconds <= 0) {
            clearInterval(activeTimers[orderCode]);
            delete activeTimers[orderCode];
            allOrders[ci].hotelStatus = "ready";
            allOrders[ci].countdown   = 0;
            updateStats(); renderOrders();
            await callUpdateStatus(orderCode, "ready");
            await updateFirebaseOrder(allOrders[ci], "ready");
        }
    }, 1000);
}

async function markReady(orderCode) {
    orderCode = String(orderCode);
    const idx = allOrders.findIndex(o => o.order_code === orderCode);
    if (idx === -1) return;
    const order = allOrders[idx];
    allOrders[idx].hotelStatus = "ready";
    allOrders[idx].countdown   = 0;
    updateStats(); renderOrders();
    await callUpdateStatus(orderCode, "ready");
    await updateFirebaseOrder(order, "ready");
}

async function rejectOrder(orderCode) {
    orderCode = String(orderCode);
    const idx = allOrders.findIndex(o => o.order_code === orderCode);
    if (idx === -1) return;
    const order = allOrders[idx];
    stopAlertTune();
    allOrders[idx].hotelStatus = "cancelled";
    updateStats(); renderOrders();
    await callUpdateStatus(orderCode, "rejected");
    await updateFirebaseOrder(order, "rejected");
}

window.acceptOrder    = acceptOrder;
window.startPreparing = startPreparing;
window.markReady      = markReady;
window.rejectOrder    = rejectOrder;

// ── RESTAURANT TOGGLE ─────────────────────────────────────────
function toggleRestaurant() {
    restaurantOpen = !restaurantOpen;
    const sw     = document.getElementById("restToggleSwitch");
    const ball   = document.getElementById("restToggleBall");
    const status = document.getElementById("restStatus");
    if (restaurantOpen) {
        sw.style.background = "#10b981"; ball.style.left = "27px";
        status.textContent  = "🟢 Accepting Orders"; status.style.color = "#10b981";
    } else {
        sw.style.background = "#ef4444"; ball.style.left = "3px";
        status.textContent  = "🔴 Closed"; status.style.color = "#ef4444";
    }
}
document.getElementById("restToggleSwitch").addEventListener("click", toggleRestaurant);

// ── SOUND / NOTIFICATION ──────────────────────────────────────
function startAlertTune() {
    if (alertInterval) return;
    playSound();
    alertInterval = setInterval(playSound, 2500);
}
function stopAlertTune() {
    if (alertInterval) { clearInterval(alertInterval); alertInterval = null; }
}
function playSound() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        [0, 0.3, 0.6].forEach(d => {
            const osc = ctx.createOscillator(), gain = ctx.createGain();
            osc.connect(gain); gain.connect(ctx.destination);
            osc.type = "sine"; osc.frequency.setValueAtTime(880, ctx.currentTime + d);
            gain.gain.setValueAtTime(0.8, ctx.currentTime + d);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + d + 0.25);
            osc.start(ctx.currentTime + d); osc.stop(ctx.currentTime + d + 0.25);
        });
    } catch(_) {}
}
function showBrowserNotification(order) {
    if (!("Notification" in window) || Notification.permission !== "granted") return;
    const code = order.order_code || order.firebaseKey;
    new Notification("🍽️ New Cravingo Order!", {
        body: "Order #" + code + " • ₹" + (order.total_amount || 0),
        icon: "../assets/images/Rider_logo.jpg"
    });
}
if ("Notification" in window && Notification.permission === "default") {
    Notification.requestPermission();
}

</script>
</body>
</html>
