<?php
/*
|--------------------------------------------------------------------------
| CRAVINGO RESTAURANT KITCHEN DASHBOARD  — FEAT-002
|--------------------------------------------------------------------------
| Firebase Realtime Database Version
|
| IMPORTANT:
| This file does NOT use MySQL.
| Orders are loaded directly from Firebase Realtime Database.
| Status updates → POST php/update_status.php (syncs MySQL + Firebase).
|--------------------------------------------------------------------------
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kitchen Dashboard — Cravingo Restaurant</title>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../zomato-common.css">

<style>
/* ============================================================
   ROOT — override zomato-common.css defaults
============================================================ */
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
    --shadow:   0 16px 45px rgba(0,0,0,.3);
}

*{box-sizing:border-box;margin:0;padding:0}

body{
    background: radial-gradient(circle at 70% 0%,rgba(226,55,68,.08),transparent 35%),
                var(--bg);
    color:var(--text);
    font-family:'Plus Jakarta Sans','Inter',system-ui,-apple-system,sans-serif;
    min-height:100vh;
}

button,input,select{font:inherit}

/* ============================================================
   TOPBAR
============================================================ */
.topbar{
    height:68px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 28px;
    background:rgba(15,18,32,.97);
    border-bottom:1px solid var(--border);
    position:sticky;
    top:0;
    z-index:200;
    backdrop-filter:blur(14px);
}

.topbar-left{
    display:flex;
    align-items:center;
    gap:14px;
}

.logo-block{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo-icon{
    width:38px;height:38px;
    background:linear-gradient(135deg,var(--primary),var(--primary2));
    border-radius:10px;
    display:grid;place-items:center;
    font-size:18px;
    box-shadow:0 6px 20px rgba(226,55,68,.3);
}

.logo-text{font-size:17px;font-weight:900;letter-spacing:-.3px}
.logo-sub{font-size:10px;color:var(--muted);font-weight:600;letter-spacing:.6px;text-transform:uppercase;margin-top:-2px}

.divider-v{width:1px;height:30px;background:var(--border);margin:0 4px}

.rest-name-display{font-size:13px;font-weight:700;color:var(--muted)}

.topbar-right{
    display:flex;align-items:center;gap:16px;
}

/* Status Toggle */
.status-toggle-wrap{display:flex;align-items:center;gap:10px}

#restStatus{font-size:13px;font-weight:700;color:var(--green)}

.toggle-switch{
    width:52px;height:28px;
    border-radius:14px;
    background:var(--green);
    position:relative;
    cursor:pointer;
    transition:background .3s;
    flex-shrink:0;
    border:none;
    outline:none;
}

.toggle-ball{
    position:absolute;
    width:22px;height:22px;
    background:#fff;
    border-radius:50%;
    top:3px;left:27px;
    transition:left .3s;
    box-shadow:0 2px 6px rgba(0,0,0,.3);
}

.notif-btn{
    background:rgba(255,255,255,.06);
    border:1px solid var(--border);
    color:#fff;
    padding:8px 12px;
    border-radius:9px;
    cursor:pointer;
    font-size:16px;
    transition:.2s;
}

.notif-btn:hover{background:rgba(255,255,255,.12)}

.logout-link{
    color:#ff6b6b;
    text-decoration:none;
    font-size:13px;
    font-weight:700;
    padding:9px 14px;
    border-radius:8px;
    border:1px solid rgba(255,107,107,.25);
    transition:.2s;
}

.logout-link:hover{background:rgba(255,107,107,.1)}

/* ============================================================
   LAYOUT
============================================================ */
.layout{
    display:flex;
    min-height:calc(100vh - 68px);
}

/* ============================================================
   SIDEBAR
============================================================ */
.sidebar{
    width:240px;
    flex-shrink:0;
    background:var(--panel);
    border-right:1px solid var(--border);
    padding:24px 0;
    display:flex;
    flex-direction:column;
}

.sidebar-logo-block{
    padding:0 20px 22px;
    border-bottom:1px solid var(--border);
    margin-bottom:14px;
}

.sidebar-brand{
    display:flex;align-items:center;gap:10px;
    margin-bottom:4px;
}

.sidebar-brand-icon{
    width:34px;height:34px;
    background:linear-gradient(135deg,var(--primary),var(--primary2));
    border-radius:9px;
    display:grid;place-items:center;
    font-size:16px;
    box-shadow:0 5px 16px rgba(226,55,68,.25);
}

.sidebar-brand-name{font-size:16px;font-weight:900;letter-spacing:-.3px}
.sidebar-brand-sub{font-size:10px;color:var(--muted);font-weight:600;letter-spacing:.8px;text-transform:uppercase;margin-top:1px}

.sidebar-section-label{
    padding:0 20px 8px;
    color:rgba(255,255,255,.3);
    font-size:10px;
    font-weight:800;
    letter-spacing:1.4px;
    text-transform:uppercase;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px 20px;
    color:var(--muted);
    text-decoration:none;
    font-size:13px;
    font-weight:700;
    border-left:3px solid transparent;
    transition:.2s ease;
}

.sidebar a:hover{
    background:rgba(226,55,68,.08);
    color:#fff;
    border-left-color:rgba(226,55,68,.4);
}

.sidebar a.active{
    background:rgba(226,55,68,.12);
    color:#fff;
    border-left-color:#e23744;
}

.sidebar a .nav-icon{
    width:22px;
    text-align:center;
    font-size:16px;
}

.sidebar-spacer{flex:1}

/* ============================================================
   CONTENT
============================================================ */
.content{
    flex:1;
    min-width:0;
    padding:32px 30px;
    overflow-x:hidden;
}

.page-title{font-size:26px;font-weight:900;letter-spacing:-.4px;margin-bottom:4px}
.page-sub{color:var(--muted);font-size:14px;margin-bottom:28px}

/* ============================================================
   STAT CARDS — 7 cards
============================================================ */
.stat-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(170px,1fr));
    gap:16px;
    margin-bottom:28px;
}

.stat-card{
    background:var(--panel);
    border:1px solid var(--border);
    border-radius:14px;
    padding:20px;
    box-shadow:0 4px 20px rgba(0,0,0,.2);
    transition:.25s ease;
}

.stat-card:hover{
    transform:translateY(-3px);
    border-color:rgba(255,255,255,.14);
}

.stat-card .stat-icon{
    font-size:24px;
    margin-bottom:10px;
}

.stat-card .stat-lbl{
    font-size:11px;
    color:var(--muted);
    text-transform:uppercase;
    font-weight:700;
    letter-spacing:.6px;
    margin-bottom:6px;
}

.stat-card .stat-val{
    font-size:30px;
    font-weight:900;
    color:#fff;
}

.stat-card.c-red    .stat-val{color:#ff6b6b}
.stat-card.c-green  .stat-val{color:#10b981}
.stat-card.c-amber  .stat-val{color:#fbbf24}
.stat-card.c-blue   .stat-val{color:#60a5fa}
.stat-card.c-purple .stat-val{color:#a78bfa}
.stat-card.c-teal   .stat-val{color:#2dd4bf}
.stat-card.c-muted  .stat-val{color:#f87171}

/* ============================================================
   FILTER BAR
============================================================ */
.filter-bar{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
    margin-bottom:20px;
    background:var(--panel);
    border:1px solid var(--border);
    border-radius:14px;
    padding:14px 18px;
}

.filter-tabs{display:flex;gap:6px;flex-wrap:wrap;flex:1}

.filter-tab{
    padding:7px 14px;
    border:1px solid var(--border);
    border-radius:20px;
    background:transparent;
    color:var(--muted);
    font-size:12px;
    font-weight:700;
    cursor:pointer;
    transition:.2s;
    white-space:nowrap;
}

.filter-tab:hover{background:rgba(255,255,255,.06);color:#fff}

.filter-tab.active{
    background:rgba(226,55,68,.18);
    border-color:rgba(226,55,68,.4);
    color:#ff7b83;
}

.search-input{
    padding:9px 14px;
    background:#0b0e18;
    border:1px solid var(--border);
    border-radius:9px;
    color:#fff;
    font-size:13px;
    width:200px;
    outline:none;
    transition:.2s;
}

.search-input:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(226,55,68,.1);
}

.search-input::placeholder{color:rgba(255,255,255,.3)}

/* ============================================================
   ORDERS BOX
============================================================ */
.orders-box{
    background:var(--panel);
    border:1px solid var(--border);
    border-radius:14px;
    overflow:hidden;
    margin-bottom:28px;
}

.box-head{
    padding:18px 22px;
    border-bottom:1px solid var(--border);
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
}

.box-head h3{font-size:16px;font-weight:800}

/* ============================================================
   ORDER ROW
============================================================ */
.order-row{
    padding:18px 22px;
    border-bottom:1px solid rgba(255,255,255,.04);
    transition:.15s;
}

.order-row:last-child{border-bottom:none}

.order-row:hover{background:rgba(255,255,255,.02)}

.order-row-inner{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:18px;
    flex-wrap:wrap;
}

.order-left{flex:1;min-width:220px}

.order-badge-row{display:flex;align-items:center;gap:8px;margin-bottom:6px;flex-wrap:wrap}

.order-id{
    font-weight:900;
    font-size:15px;
    color:#ff6b6b;
}

.order-items{
    font-size:13px;
    color:rgba(255,255,255,.8);
    margin:4px 0;
    line-height:1.45;
}

.order-meta{
    display:flex;
    gap:14px;
    flex-wrap:wrap;
    margin-top:5px;
    font-size:12px;
    color:rgba(255,255,255,.45);
}

.order-time{
    font-size:11px;
    color:rgba(255,255,255,.3);
    margin-top:4px;
}

.order-right{
    display:flex;
    flex-direction:column;
    align-items:flex-end;
    gap:10px;
    flex-shrink:0;
}

.order-total{
    font-size:18px;
    font-weight:900;
    color:#fff;
}

.order-actions{
    display:flex;
    align-items:center;
    gap:8px;
    flex-wrap:wrap;
    justify-content:flex-end;
}

/* ============================================================
   BADGES
============================================================ */
.badge{
    padding:4px 11px;
    border-radius:20px;
    font-size:10px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.4px;
    white-space:nowrap;
}

.badge.new{
    background:rgba(245,158,11,.15);
    color:#fbbf24;
    border:1px solid rgba(245,158,11,.3);
}

.badge.accepted{
    background:rgba(59,130,246,.15);
    color:#60a5fa;
    border:1px solid rgba(59,130,246,.3);
}

.badge.preparing{
    background:rgba(139,92,246,.15);
    color:#a78bfa;
    border:1px solid rgba(139,92,246,.3);
}

.badge.ready{
    background:rgba(20,184,166,.15);
    color:#2dd4bf;
    border:1px solid rgba(20,184,166,.3);
}

.badge.delivered{
    background:rgba(16,185,129,.1);
    color:#34d399;
    border:1px solid rgba(16,185,129,.25);
}

.badge.cancelled{
    background:rgba(239,68,68,.12);
    color:#f87171;
    border:1px solid rgba(239,68,68,.25);
}

/* ============================================================
   ACTION BUTTONS
============================================================ */
.action-btn{
    padding:9px 16px;
    border:none;
    border-radius:8px;
    font-size:12px;
    font-weight:800;
    cursor:pointer;
    transition:.2s;
    white-space:nowrap;
}

.action-btn:hover{opacity:.88;transform:translateY(-1px)}

.btn-accept{background:#10b981;color:#fff}
.btn-reject{background:rgba(239,68,68,.85);color:#fff}
.btn-prepare{background:var(--blue);color:#fff}
.btn-ready{background:var(--teal);color:#fff}

/* Awaiting pickup */
.awaiting-badge{
    display:flex;align-items:center;gap:8px;
    background:rgba(20,184,166,.1);
    border:1px solid rgba(20,184,166,.25);
    padding:8px 14px;
    border-radius:9px;
    font-size:12px;
    font-weight:700;
    color:#2dd4bf;
}

/* Countdown pill */
.countdown-pill{
    display:flex;align-items:center;gap:8px;
    background:rgba(245,158,11,.12);
    border:1px solid rgba(245,158,11,.28);
    padding:7px 14px;
    border-radius:9px;
    font-size:12px;
    color:#fbbf24;
    font-weight:700;
}

.countdown-pill .cd-num{
    font-size:20px;
    font-weight:900;
    color:#f59e0b;
}

/* ============================================================
   EMPTY / LOADING
============================================================ */
.empty-state{
    text-align:center;
    padding:60px 20px;
    color:var(--muted);
}

.empty-icon{font-size:44px;margin-bottom:12px}

/* ============================================================
   QUICK AVAIL SECTION
============================================================ */
.quick-avail-section{
    background:var(--panel);
    border:1px solid var(--border);
    border-radius:14px;
    padding:22px;
    margin-bottom:28px;
}

.quick-avail-title{font-size:16px;font-weight:800;margin-bottom:16px}

.menu-item-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:11px 0;
    border-bottom:1px solid rgba(255,255,255,.04);
}

.menu-item-row:last-child{border-bottom:none}

.toggle-avail{
    width:40px;height:22px;
    background:#414655;
    border-radius:11px;
    cursor:pointer;
    position:relative;
    border:none;
    transition:.3s;
}

.toggle-avail.on{background:#10b981}

.toggle-avail::after{
    content:'';
    position:absolute;
    width:16px;height:16px;
    background:#fff;
    border-radius:50%;
    top:3px;left:3px;
    transition:.3s;
}

.toggle-avail.on::after{left:21px}

/* ============================================================
   RESPONSIVE
============================================================ */
@media(max-width:900px){
    .sidebar{width:200px}
    .content{padding:22px 18px}
}

@media(max-width:768px){
    .topbar{padding:0 15px}
    .divider-v,.rest-name-display{display:none}
    .layout{flex-direction:column}
    .sidebar{
        width:100%;
        flex-direction:row;
        overflow-x:auto;
        padding:6px 8px;
        border-right:none;
        border-bottom:1px solid var(--border);
    }
    .sidebar-logo-block,.sidebar-section-label,.sidebar-spacer{display:none}
    .sidebar a{
        flex-shrink:0;
        padding:10px 12px;
        font-size:12px;
        border-left:none;
        border-bottom:2px solid transparent;
        border-radius:7px;
    }
    .sidebar a.active{border-left:none;border-bottom-color:var(--primary)}
    .content{padding:18px 15px}
    .stat-grid{grid-template-columns:repeat(2,1fr)}
    .filter-bar{padding:10px 12px}
    .search-input{width:100%}
    .order-row-inner{flex-direction:column}
    .order-right{align-items:flex-start}
}
</style>
</head>
<body>

<!-- ============================================================
     TOPBAR
============================================================ -->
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
        <!-- Status Toggle -->
        <div class="status-toggle-wrap">
            <span id="restStatus">🟢 Accepting Orders</span>
            <button
                id="restToggleSwitch"
                class="toggle-switch"
                aria-label="Toggle restaurant status"
                title="Toggle restaurant open/closed"
            >
                <div id="restToggleBall" class="toggle-ball"></div>
            </button>
        </div>

        <button class="notif-btn" title="Notifications">🔔</button>

        <a href="index.php" class="logout-link">Logout</a>
    </div>
</div>

<!-- ============================================================
     MAIN LAYOUT
============================================================ -->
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

        <a href="dashboard.php" class="active">
            <span class="nav-icon">📊</span>
            Dashboard
        </a>
        <a href="orders.php">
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

        <div class="page-title">Kitchen Order Display (KDS)</div>
        <div class="page-sub">🔥 Firebase Real-Time Order Stream</div>

        <!-- ================================================
             MYSQL SYNC RECONCILIATION BANNER (hidden by default)
        ================================================ -->
        <div id="mysql-sync-banner" style="
            display:none;
            align-items:center;
            gap:10px;
            background:rgba(245,158,11,.1);
            border:1px solid rgba(245,158,11,.3);
            border-radius:10px;
            padding:11px 16px;
            margin-bottom:18px;
            font-size:12.5px;
            color:#fbbf24;
            font-weight:600;
        "></div>

        <!-- ================================================
             7 STAT CARDS
        ================================================ -->
        <div class="stat-grid">

            <div class="stat-card c-red">
                <div class="stat-icon">📦</div>
                <div class="stat-lbl">Today's Orders</div>
                <div class="stat-val" id="todayOrders">0</div>
            </div>

            <div class="stat-card c-green">
                <div class="stat-icon">💰</div>
                <div class="stat-lbl">Today's Revenue</div>
                <div class="stat-val" id="todayRevenue">₹0</div>
            </div>

            <div class="stat-card c-amber">
                <div class="stat-icon">⏳</div>
                <div class="stat-lbl">Pending</div>
                <div class="stat-val" id="statPending">0</div>
            </div>

            <div class="stat-card c-blue">
                <div class="stat-icon">✅</div>
                <div class="stat-lbl">Accepted</div>
                <div class="stat-val" id="statAccepted">0</div>
            </div>

            <div class="stat-card c-purple">
                <div class="stat-icon">👨‍🍳</div>
                <div class="stat-lbl">Preparing</div>
                <div class="stat-val" id="statPreparing">0</div>
            </div>

            <div class="stat-card c-teal">
                <div class="stat-icon">🛵</div>
                <div class="stat-lbl">Ready for Pickup</div>
                <div class="stat-val" id="statReady">0</div>
            </div>

            <div class="stat-card c-muted">
                <div class="stat-icon">❌</div>
                <div class="stat-lbl">Cancelled</div>
                <div class="stat-val" id="statCancelled">0</div>
            </div>

        </div>

        <!-- ================================================
             FILTER BAR
        ================================================ -->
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
            <input
                type="text"
                id="orderSearch"
                class="search-input"
                placeholder="🔍 Search order ID..."
                autocomplete="off"
            >
        </div>

        <!-- ================================================
             ORDERS BOX
        ================================================ -->
        <div class="orders-box">
            <div class="box-head">
                <h3>📋 Incoming &amp; Active Orders</h3>
                <span id="newOrderCount" style="font-size:13px;color:#f59e0b;font-weight:700;">
                    0 active orders
                </span>
            </div>
            <div id="ordersList">
                <div class="empty-state">
                    <div class="empty-icon">🔥</div>
                    Connecting to Firebase...
                </div>
            </div>
        </div>

        <!-- ================================================
             QUICK ITEM AVAILABILITY TOGGLE
        ================================================ -->
        <div class="quick-avail-section">
            <div class="quick-avail-title">⚡ Quick Item Availability Toggle</div>
            <div id="menuQuickList"></div>
        </div>

    </div><!-- /content -->
</div><!-- /layout -->


<!-- ============================================================
     FIREBASE
============================================================ -->
<script type="module">

import { initializeApp } from
    "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";

import { getDatabase, ref, onValue, update } from
    "https://www.gstatic.com/firebasejs/10.8.0/firebase-database.js";

import { getFirestore, doc, updateDoc, setDoc } from
    "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";

import { getAuth, onAuthStateChanged } from
    "https://www.gstatic.com/firebasejs/10.8.0/firebase-auth.js";


// ============================================================
// FIREBASE CONFIG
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
// INITIALIZE FIREBASE
// ============================================================

const app         = initializeApp(firebaseConfig);
const db          = getDatabase(app);
const firestoreDb = getFirestore(app);
const auth        = getAuth(app);


// ============================================================
// AUTH GUARD — redirect to login if not signed in
// ============================================================

onAuthStateChanged(auth, (user) => {
    if (!user) {
        /* Not authenticated — send to login */
        window.location.replace("index.php");
    }
});


// ============================================================
// GLOBAL VARIABLES
// ============================================================

let restaurantOpen   = true;
let allOrders        = [];
let lastOrderIds     = new Set();
let firstFirebaseLoad = true;
let alertInterval    = null;
const activeTimers   = {};

/* Filter / search state */
let activeFilter = "all";
let searchQuery  = "";


// ============================================================
// POPULATE RESTAURANT NAME FROM localStorage
// ============================================================

(function(){
    const name =
        localStorage.getItem("restaurant_name") ||
        localStorage.getItem("restaurantName") ||
        "Pizza Palace";
    const el = document.getElementById("restNameDisplay");
    if (el) el.textContent = "🏪 " + name;
})();


// ============================================================
// FIREBASE ORDERS REFERENCE
// ============================================================

const ordersRef = ref(db, "orders");


// ============================================================
// FIREBASE REAL-TIME LISTENER
// ============================================================

onValue(ordersRef, (snapshot) => {

    console.log("🔥 Firebase orders updated");

    const data = snapshot.val();

    if (!data) {
        allOrders = [];
        updateStats();
        renderOrders();
        firstFirebaseLoad = false;
        return;
    }

    const dbOrders = [];

    /*
    ============================================================
    SUPPORT BOTH FIREBASE STRUCTURES

    NEW STRUCTURE:
    orders/
      Rohit_Sharma/
        CRV12345678/
          customer_name: "Rohit Sharma"
          ...

    OLD STRUCTURE:
    orders/
      -FirebasePushId/
        customer_name: "Rohit Sharma"
        ...
    ============================================================
    */

    Object.keys(data).forEach(customerKey => {

        const customerNode = data[customerKey];

        if (!customerNode || typeof customerNode !== "object") return;

        // OLD STRUCTURE — flat order node
        const looksLikeOrder =
            customerNode.order_code ||
            customerNode.customer_name ||
            customerNode.items ||
            customerNode.total_amount;

        if (looksLikeOrder) {
            dbOrders.push({
                firebaseKey: customerKey,
                customerKey: "",
                orderCode:   customerNode.order_code || customerKey,
                ...customerNode
            });
            return;
        }

        // NEW nested structure — customer name → order code → order data
        Object.keys(customerNode).forEach(orderCode => {
            const order = customerNode[orderCode];
            if (!order || typeof order !== "object") return;
            dbOrders.push({
                firebaseKey: customerKey + "/" + orderCode,
                customerKey: customerKey,
                orderCode:   orderCode,
                ...order
            });
        });
    });


    /*
    --------------------------------------------------------
    DEDUPLICATE by order_code
    --------------------------------------------------------
    */

    const seenCodes    = new Set();
    const uniqueOrders = [];

    dbOrders.forEach(order => {
        const code = String(order.order_code || order.firebaseKey || "");
        if (code && seenCodes.has(code)) return;
        if (code) seenCodes.add(code);
        uniqueOrders.push(order);
    });

    const deduped = uniqueOrders;


    /*
    --------------------------------------------------------
    SORT — newest first
    --------------------------------------------------------
    */

    deduped.sort((a, b) => {
        const dateA = new Date(a.placed_at || a.created_at || 0).getTime();
        const dateB = new Date(b.placed_at || b.created_at || 0).getTime();
        return dateB - dateA;
    });


    /*
    --------------------------------------------------------
    NEW ORDER DETECTION → sound + browser notification
    --------------------------------------------------------
    */

    deduped.forEach(order => {
        const code = String(order.order_code || order.firebaseKey);
        if (code && !lastOrderIds.has(code)) {
            if (!firstFirebaseLoad) {
                startAlertTune();
                showBrowserNotification(order);
            }
            lastOrderIds.add(code);
        }
    });

    firstFirebaseLoad = false;


    /*
    --------------------------------------------------------
    CONVERT FIREBASE ORDERS → internal format
    --------------------------------------------------------
    */

    allOrders = deduped.map(dbOrder => {

        const code = String(dbOrder.order_code || dbOrder.firebaseKey);

        const existing = allOrders.find(o => o.order_code === code);

        let parsedItems = [];

        if (Array.isArray(dbOrder.items)) {
            parsedItems = dbOrder.items;
        } else if (dbOrder.items && typeof dbOrder.items === "object") {
            parsedItems = Object.values(dbOrder.items);
        } else if (typeof dbOrder.items === "string") {
            try { parsedItems = JSON.parse(dbOrder.items); } catch (_) { parsedItems = []; }
        }

        let currentStatus = mapStatus(dbOrder.status);

        // Preserve local preparing/ready state during countdown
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
            time:        formatOrderTime(dbOrder),
            countdown:   existing ? (existing.countdown || 0) : 0,
            payment:     dbOrder.payment_method || ""
        };
    });


    /*
    --------------------------------------------------------
    STOP SOUND IF NO NEW ORDERS
    --------------------------------------------------------
    */

    if (!allOrders.some(o => o.hotelStatus === "new")) {
        stopAlertTune();
    }

    updateStats();
    renderOrders();

}, (error) => {

    console.error("Firebase error:", error);

    document.getElementById("ordersList").innerHTML = `
        <div class="empty-state">
            <div class="empty-icon">❌</div>
            Firebase connection failed.<br><br>
            <small>${escapeHtml(error.message || "Check Firebase Rules")}</small>
        </div>`;
});


// ============================================================
// BUILD ADDRESS
// ============================================================

function buildAddress(order) {
    let address = order.delivery_address || order.address || "";
    if (order.delivery_city) {
        address += address ? ", " + order.delivery_city : order.delivery_city;
    }
    return address;
}


// ============================================================
// FORMAT TIME
// ============================================================

function formatOrderTime(order) {
    const value = order.placed_at || order.created_at;
    if (!value) return "";
    try { return new Date(value).toLocaleTimeString(); }
    catch (_) { return String(value); }
}


// ============================================================
// STATUS MAP
// ============================================================

function mapStatus(status) {
    if (status === "pending")        return "new";
    if (status === "hotel_accepted") return "accepted";
    if (status === "preparing")      return "preparing";
    if (status === "ready")          return "ready";
    if (status === "rejected")       return "cancelled";
    if (status === "cancelled")      return "cancelled";
    if (status === "delivered")      return "delivered";
    if (status === "picked_up")      return "ready";
    return status || "new";
}


// ============================================================
// UPDATE FIREBASE ORDER — also syncs via update_status.php
// ============================================================

async function updateFirebaseOrder(order, status) {
    try {
        const key = order.firebaseKey;
        if (!key) {
            console.error("Firebase order key missing");
            return false;
        }

        /*
        New structure:  orders/{customerKey}/{orderCode}
        Old structure:  orders/{firebaseKey}
        */
        const orderPath = (order.customerKey && order.orderCode)
            ? "orders/" + order.customerKey + "/" + order.orderCode
            : "orders/" + key;

        const orderRef = ref(db, orderPath);

        await update(orderRef, {
            status:     status,
            updated_at: new Date().toISOString()
        });

        // Also update Cloud Firestore
        const firestoreCode = order.orderCode || order.order_code || key;
        if (firestoreCode) {
            try {
                await updateDoc(doc(firestoreDb, "orders", String(firestoreCode)), {
                    status:       status,
                    order_status: status,
                    updated_at:   new Date().toISOString()
                });
                console.log("🔥 Cloud Firestore order updated:", firestoreCode, status);
            } catch (fsErr) {
                console.warn("Cloud Firestore update note:", fsErr);
            }
        }

        // Sync to MySQL backend
        try {
            fetch("php/update_status.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    order_code: firestoreCode,
                    status:     status
                })
            }).catch(() => {});
        } catch (_) {}

        console.log("🔥 Firebase order updated:", key, status);
        return true;

    } catch (error) {
        console.error("Firebase update error:", error);
        alert("Firebase update failed:\n" + error.message);
        return false;
    }
}


// ============================================================
// CALL update_status.php (primary path for Accept/Reject)
// ============================================================

async function callUpdateStatus(orderCode, status) {
    try {
        const res = await fetch("php/update_status.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ order_code: String(orderCode), status: status })
        });
        const json = await res.json();
        console.log("✅ update_status.php →", status, json);
        return json.success !== false;
    } catch (err) {
        console.error("update_status.php error:", err);
        return false;
    }
}


// ============================================================
// ACCEPT ORDER
// ============================================================

async function acceptOrder(orderCode) {

    orderCode = String(orderCode);

    const index = allOrders.findIndex(o => o.order_code === orderCode);
    if (index === -1) return;

    const order = allOrders[index];
    stopAlertTune();

    /* Instant UI update — accepted state */
    allOrders[index].hotelStatus = "accepted";
    updateStats();
    renderOrders();

    /* POST hotel_accepted to update_status.php (syncs MySQL + Firebase) */
    await callUpdateStatus(orderCode, "hotel_accepted");

    /* Also update RTDB directly for instant real-time reflection */
    await updateFirebaseOrder(order, "hotel_accepted");
}


// ============================================================
// START PREPARING
// ============================================================

async function startPreparing(orderCode) {

    orderCode = String(orderCode);

    const index = allOrders.findIndex(o => o.order_code === orderCode);
    if (index === -1) return;

    const order = allOrders[index];

    allOrders[index].hotelStatus = "preparing";
    allOrders[index].countdown   = 5;

    updateStats();
    renderOrders();

    await callUpdateStatus(orderCode, "preparing");
    await updateFirebaseOrder(order, "preparing");

    /* 5-second countdown then auto-ready */
    let seconds = 5;

    if (activeTimers[orderCode]) {
        clearInterval(activeTimers[orderCode]);
    }

    activeTimers[orderCode] = setInterval(async () => {
        seconds--;

        const ci = allOrders.findIndex(o => o.order_code === orderCode);
        if (ci === -1) {
            clearInterval(activeTimers[orderCode]);
            delete activeTimers[orderCode];
            return;
        }

        allOrders[ci].countdown = seconds;

        const cdEl = document.getElementById("cd-" + orderCode);
        if (cdEl) cdEl.textContent = seconds + "s";

        if (seconds <= 0) {
            clearInterval(activeTimers[orderCode]);
            delete activeTimers[orderCode];

            allOrders[ci].hotelStatus = "ready";
            allOrders[ci].countdown   = 0;

            updateStats();
            renderOrders();

            await callUpdateStatus(orderCode, "ready");
            await updateFirebaseOrder(allOrders[ci], "ready");
        }

    }, 1000);
}


// ============================================================
// MARK READY
// ============================================================

async function markReady(orderCode) {

    orderCode = String(orderCode);

    const index = allOrders.findIndex(o => o.order_code === orderCode);
    if (index === -1) return;

    const order = allOrders[index];

    allOrders[index].hotelStatus = "ready";
    allOrders[index].countdown   = 0;

    updateStats();
    renderOrders();

    await callUpdateStatus(orderCode, "ready");
    await updateFirebaseOrder(order, "ready");
}


// ============================================================
// REJECT ORDER
// ============================================================

async function rejectOrder(orderCode) {

    orderCode = String(orderCode);

    const index = allOrders.findIndex(o => o.order_code === orderCode);
    if (index === -1) return;

    const order = allOrders[index];
    stopAlertTune();

    allOrders[index].hotelStatus = "cancelled";

    updateStats();
    renderOrders();

    await callUpdateStatus(orderCode, "rejected");
    await updateFirebaseOrder(order, "rejected");
}


// ============================================================
// EXPOSE TO HTML
// ============================================================

window.acceptOrder   = acceptOrder;
window.startPreparing = startPreparing;
window.rejectOrder   = rejectOrder;
window.markReady     = markReady;


// ============================================================
// FILTER TABS
// ============================================================

document.getElementById("filterTabs").addEventListener("click", e => {
    const btn = e.target.closest(".filter-tab");
    if (!btn) return;
    document.querySelectorAll(".filter-tab").forEach(t => t.classList.remove("active"));
    btn.classList.add("active");
    activeFilter = btn.dataset.status;
    renderOrders();
});

document.getElementById("orderSearch").addEventListener("input", e => {
    searchQuery = e.target.value.trim().toLowerCase();
    renderOrders();
});


// ============================================================
// RENDER ORDERS
// ============================================================

function renderOrders() {

    const list = document.getElementById("ordersList");

    /* Apply filter */
    let visible = allOrders.filter(order => {
        /* Status filter */
        if (activeFilter !== "all" && order.hotelStatus !== activeFilter) return false;
        /* Search filter */
        if (searchQuery && !order.order_code.toLowerCase().includes(searchQuery)) return false;
        return true;
    });

    if (visible.length === 0) {
        if (allOrders.length === 0) {
            list.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">🍽️</div>
                    Waiting for incoming customer orders...
                </div>`;
        } else {
            list.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">🔍</div>
                    No orders match the current filter.
                </div>`;
        }
        return;
    }

    list.innerHTML = visible.map(order => {

        const itemsList = order.items.length > 0
            ? order.items.map(item => {
                if (typeof item === "string") return item;
                return (item.item_name || item.name || "Item") + " x" + (item.quantity || 1);
            }).join(", ")
            : "Order Items";

        const status = order.hotelStatus;

        /* Badge */
        let badgeHtml = "";
        if      (status === "new")       badgeHtml = `<span class="badge new">🆕 Pending</span>`;
        else if (status === "accepted")  badgeHtml = `<span class="badge accepted">✅ Accepted</span>`;
        else if (status === "preparing") badgeHtml = `<span class="badge preparing">👨‍🍳 Preparing</span>`;
        else if (status === "ready")     badgeHtml = `<span class="badge ready">🛵 Ready for Pickup</span>`;
        else if (status === "delivered") badgeHtml = `<span class="badge delivered">✓ Delivered</span>`;
        else if (status === "cancelled") badgeHtml = `<span class="badge cancelled">❌ Cancelled</span>`;

        /* Action buttons */
        let actionHtml = "";

        if (status === "new") {
            actionHtml = `
                <button class="action-btn btn-accept"
                    onclick="acceptOrder('${escapeHtml(order.order_code)}')">
                    ✅ Accept
                </button>
                <button class="action-btn btn-reject"
                    onclick="rejectOrder('${escapeHtml(order.order_code)}')">
                    ❌ Reject
                </button>`;
        }

        else if (status === "accepted") {
            actionHtml = `
                <button class="action-btn btn-prepare"
                    onclick="startPreparing('${escapeHtml(order.order_code)}')">
                    👨‍🍳 Start Preparing
                </button>
                <button class="action-btn btn-reject"
                    onclick="rejectOrder('${escapeHtml(order.order_code)}')">
                    ❌ Cancel
                </button>`;
        }

        else if (status === "preparing") {
            const seconds = order.countdown > 0 ? order.countdown : 0;
            if (seconds > 0) {
                actionHtml = `
                    <div class="countdown-pill">
                        <span>🚀 Auto-ready in</span>
                        <span id="cd-${escapeHtml(order.order_code)}" class="cd-num">${seconds}s</span>
                    </div>`;
            } else {
                actionHtml = `
                    <button class="action-btn btn-ready"
                        onclick="markReady('${escapeHtml(order.order_code)}')">
                        🛵 Mark Ready
                    </button>`;
            }
        }

        else if (status === "ready") {
            actionHtml = `
                <div class="awaiting-badge">
                    🛵 Awaiting Pickup
                </div>`;
        }

        /* Row highlight for new orders */
        const rowStyle = status === "new"
            ? "background:rgba(16,185,129,.04);border-left:3px solid #10b981;"
            : (status === "accepted" ? "background:rgba(59,130,246,.04);" : "");

        return `
        <div class="order-row" style="${rowStyle}">
            <div class="order-row-inner">
                <div class="order-left">
                    <div class="order-badge-row">
                        <span class="order-id">#${escapeHtml(order.order_code)}</span>
                        ${badgeHtml}
                        ${order.payment ? `<span style="font-size:11px;color:var(--muted);padding:3px 8px;border:1px solid var(--border);border-radius:10px;">${escapeHtml(order.payment)}</span>` : ""}
                    </div>
                    <div class="order-items">${escapeHtml(itemsList)}</div>
                    <div class="order-meta">
                        <span>👤 ${escapeHtml(order.customer)}</span>
                        ${order.phone ? `<span>📞 ${escapeHtml(order.phone)}</span>` : ""}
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


// ============================================================
// UPDATE STATS — all 7 card IDs
// ============================================================

function updateStats() {

    const total     = allOrders.length;
    const revenue   = allOrders
        .filter(o => o.hotelStatus !== "cancelled")
        .reduce((sum, o) => sum + Number(o.total || 0), 0);
    const pending   = allOrders.filter(o => o.hotelStatus === "new").length;
    const accepted  = allOrders.filter(o => o.hotelStatus === "accepted").length;
    const preparing = allOrders.filter(o => o.hotelStatus === "preparing").length;
    const ready     = allOrders.filter(o => o.hotelStatus === "ready").length;
    const cancelled = allOrders.filter(o => o.hotelStatus === "cancelled").length;
    const active    = pending + accepted + preparing + ready;

    document.getElementById("todayOrders").textContent  = total;
    document.getElementById("todayRevenue").textContent = "₹" + revenue.toFixed(0);
    document.getElementById("statPending").textContent   = pending;
    document.getElementById("statAccepted").textContent  = accepted;
    document.getElementById("statPreparing").textContent = preparing;
    document.getElementById("statReady").textContent     = ready;
    document.getElementById("statCancelled").textContent = cancelled;

    document.getElementById("newOrderCount").textContent =
        active + " active order" + (active !== 1 ? "s" : "");

    /* Cross-check with MySQL stats (non-blocking) */
    fetchMysqlStats({ total, pending, accepted, preparing, ready, cancelled });
}


// ============================================================
// MYSQL STATS RECONCILIATION — calls get_orders.php
// Compares active-order counts between Firebase RTDB and MySQL.
// Shows a subtle warning banner only when counts diverge.
// ============================================================

let _mysqlFetchPending = false;

async function fetchMysqlStats(firebaseCounts) {
    /* Throttle: only one in-flight request at a time */
    if (_mysqlFetchPending) return;
    _mysqlFetchPending = true;

    try {
        const res  = await fetch("php/get_orders.php");
        const json = await res.json();
        if (!json || !json.success || !json.stats) return;

        const s = json.stats;

        /* Compare today's active-order counts (active = not yet delivered/cancelled) */
        const mysqlActive  = (s.pending || 0) + (s.accepted || 0) + (s.preparing || 0) + (s.ready || 0);
        const fbActive     = firebaseCounts.pending + firebaseCounts.accepted
                           + firebaseCounts.preparing + firebaseCounts.ready;

        /* Also compare delivered counts — uses renamed key delivered_today */
        const mysqlDelivered = s.delivered_today || 0;
        const fbDelivered    = allOrders.filter(o => o.hotelStatus === "delivered").length;

        const el = document.getElementById("mysql-sync-banner");
        if (!el) return;

        const activeMismatch    = mysqlActive   !== fbActive;
        const deliveredMismatch = mysqlDelivered !== fbDelivered;

        if (activeMismatch || deliveredMismatch) {
            const parts = [];
            if (activeMismatch) {
                parts.push("active orders: Firebase " + fbActive + " vs MySQL " + mysqlActive);
            }
            if (deliveredMismatch) {
                parts.push("delivered today: Firebase " + fbDelivered + " vs MySQL " + mysqlDelivered);
            }
            el.style.display = "flex";
            el.textContent   = "⚠️ Sync notice: " + parts.join(" · ")
                             + ". Counts will converge once pending updates propagate.";
        } else {
            el.style.display = "none";
        }
    } catch (_) {
        /* Silently ignore — MySQL may not be reachable in all environments */
    } finally {
        _mysqlFetchPending = false;
    }
}



// ============================================================
// SOUND ALERT
// ============================================================

function startAlertTune() {
    if (alertInterval) return;
    playOrderSound();
    alertInterval = setInterval(playOrderSound, 2500);
}

function stopAlertTune() {
    if (alertInterval) {
        clearInterval(alertInterval);
        alertInterval = null;
    }
}

function playOrderSound() {
    try {
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        if (!AudioContext) return;
        const context = new AudioContext();
        [0, 0.3, 0.6].forEach(delay => {
            const osc  = context.createOscillator();
            const gain = context.createGain();
            osc.connect(gain);
            gain.connect(context.destination);
            osc.type = "sine";
            osc.frequency.setValueAtTime(880, context.currentTime + delay);
            gain.gain.setValueAtTime(0.8, context.currentTime + delay);
            gain.gain.exponentialRampToValueAtTime(0.001, context.currentTime + delay + 0.25);
            osc.start(context.currentTime + delay);
            osc.stop(context.currentTime + delay + 0.25);
        });
    } catch (_) {}
}


// ============================================================
// BROWSER NOTIFICATION
// ============================================================

function showBrowserNotification(order) {
    if (!("Notification" in window)) return;
    if (Notification.permission !== "granted") return;
    const code = order.order_code || order.firebaseKey;
    new Notification("🍽️ New Cravingo Order!", {
        body: "Order #" + code + " • ₹" + (order.total_amount || 0),
        icon: "../assets/images/Rider_logo.jpg"
    });
}


// ============================================================
// RESTAURANT OPEN/CLOSE TOGGLE
// ============================================================

function toggleRestaurant() {
    restaurantOpen = !restaurantOpen;

    const sw     = document.getElementById("restToggleSwitch");
    const ball   = document.getElementById("restToggleBall");
    const status = document.getElementById("restStatus");

    if (restaurantOpen) {
        sw.style.background  = "#10b981";
        ball.style.left      = "27px";
        status.textContent   = "🟢 Accepting Orders";
        status.style.color   = "#10b981";
    } else {
        sw.style.background  = "#ef4444";
        ball.style.left      = "3px";
        status.textContent   = "🔴 Closed";
        status.style.color   = "#ef4444";
    }
}

document.getElementById("restToggleSwitch").addEventListener("click", toggleRestaurant);


// ============================================================
// ESCAPE HTML
// ============================================================

function escapeHtml(value) {
    if (value === null || value === undefined) return "";
    return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g,  "&lt;")
        .replace(/>/g,  "&gt;")
        .replace(/"/g,  "&quot;")
        .replace(/'/g,  "&#039;");
}


// ============================================================
// MENU QUICK-TOGGLE — reads from Firebase RTDB restaurants/{KEY}/menu
// ============================================================

const RESTAURANT_NAME_DASH =
    localStorage.getItem("restaurant_name") ||
    localStorage.getItem("restaurantName")  ||
    "Pizza Palace";

const RESTAURANT_KEY_DASH = RESTAURANT_NAME_DASH
    .trim()
    .replace(/[.#$[\]\\/]/g, "")
    .replace(/\s+/g, "_")
    .replace(/_+/g, "_") || "Pizza_Palace";

const dashMenuRef = ref(db, "restaurants/" + RESTAURANT_KEY_DASH + "/menu");

// Local mirror of the menu keyed by dish id
let menuItemsMap = {};

function renderMenuItems(itemsMap) {
    const container = document.getElementById("menuQuickList");
    if (!container) return;

    const items = Object.values(itemsMap || menuItemsMap);

    if (!items.length) {
        container.innerHTML = `<div style="color:rgba(255,255,255,.4);font-size:13px;padding:12px 0;">
            No menu items found. Add items in the Menu section.
        </div>`;
        return;
    }

    container.innerHTML = items.map(item => `
        <div class="menu-item-row">
            <div>
                <strong>${escapeHtml(item.name || "Item")}</strong>
                <span style="color:rgba(255,255,255,.4);font-size:13px;margin-left:8px;">₹${Number(item.price || 0)}</span>
            </div>
            <button
                class="toggle-avail ${item.available !== false ? "on" : ""}"
                onclick="toggleItemStock('${escapeHtml(String(item.id || item.name || ""))}')"
                title="${item.available !== false ? "Mark unavailable" : "Mark available"}"
            ></button>
        </div>`).join("");
}

async function toggleItemStock(dishId) {
    if (!dishId || !menuItemsMap[dishId]) return;

    const newAvail = menuItemsMap[dishId].available === false;   // toggle
    menuItemsMap[dishId] = { ...menuItemsMap[dishId], available: newAvail };

    // Optimistic UI
    renderMenuItems();

    // Write only the single dish key — no last-write-wins risk
    try {
        await update(ref(db, "restaurants/" + RESTAURANT_KEY_DASH + "/menu/" + dishId), {
            available: newAvail
        });
    } catch (err) {
        console.error("Quick-toggle save error:", err);
        // revert on error
        menuItemsMap[dishId].available = !newAvail;
        renderMenuItems();
    }
}

window.toggleItemStock = toggleItemStock;

// Real-time listener — keeps quick-toggle in sync with Firebase
onValue(dashMenuRef, snapshot => {
    const data = snapshot.val();
    if (data && typeof data === "object") {
        menuItemsMap = {};
        Object.entries(data).forEach(([key, val]) => {
            if (val && typeof val === "object") {
                // Ensure the id field matches the Firebase key
                menuItemsMap[key] = { id: key, ...val };
            }
        });
        renderMenuItems();
    } else {
        menuItemsMap = {};
        renderMenuItems({});
    }
});


// ============================================================
// INITIALIZE
// ============================================================

if ("Notification" in window && Notification.permission === "default") {
    Notification.requestPermission();
}

</script>
</body>
</html>
