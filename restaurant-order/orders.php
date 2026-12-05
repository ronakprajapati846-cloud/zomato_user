<?php
require_once __DIR__ . '/../php/supabase_config.php';
/*
|--------------------------------------------------------------------------
| CRAVINGO RESTAURANT — ORDER MANAGEMENT  (orders.php)
|--------------------------------------------------------------------------
| Dedicated order management page.
| Loads orders from Supabase in real time.
| Status updates → POST php/update_status.php (saves in Supabase).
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
    --bg:          #F8FAFC;
    --panel:       #FFFFFF;
    --panel2:      #F1F5F9;
    --border:      #E5E7EB;
    --text:        #172033;
    --muted:       #64748B;
    --primary:     #FF4057;
    --primary2:    #FF6B7A;
    --green:       #10B981;
    --amber:       #F59E0B;
    --blue:        #3B82F6;
    --purple:      #8B5CF6;
    --teal:        #14B8A6;
    --shadow:      0 4px 12px rgba(0,0,0,.08);
    --shadow-sm:   0 1px 3px rgba(0,0,0,.06);
    --radius:      10px;
    --radius-lg:   14px;
}

*{box-sizing:border-box;margin:0;padding:0}

body{
    background: var(--bg);
    color: var(--text);
    font-family:'Plus Jakarta Sans','Inter',system-ui,-apple-system,sans-serif;
    min-height:100vh;
}

button,input,select{font:inherit}

/* ── TOPBAR ─────────────────────────────────────────────── */
.topbar{
    height:68px;display:flex;align-items:center;justify-content:space-between;
    padding:0 28px;background:#FFFFFF;border-bottom:1px solid var(--border);
    position:sticky;top:0;z-index:200;box-shadow:var(--shadow-sm);
}
.topbar-left{display:flex;align-items:center;gap:14px}
.logo-block{display:flex;align-items:center;gap:10px}
.logo-icon{
    width:38px;height:38px;background:linear-gradient(135deg,var(--primary),var(--primary2));
    border-radius:10px;display:grid;place-items:center;font-size:18px;
    box-shadow:0 4px 12px rgba(255,64,87,.25);
}
.logo-text{font-size:17px;font-weight:900;letter-spacing:-.3px;color:var(--text)}
.logo-sub{font-size:10px;color:var(--muted);font-weight:600;letter-spacing:.6px;text-transform:uppercase;margin-top:-2px}
.divider-v{width:1px;height:30px;background:var(--border);margin:0 4px}
.rest-name-display{font-size:13px;font-weight:700;color:var(--muted)}
.topbar-right{display:flex;align-items:center;gap:16px}
.status-toggle-wrap{display:flex;align-items:center;gap:10px}
#restStatus{font-size:13px;font-weight:700;color:#059669}
.toggle-switch{
    width:52px;height:28px;border-radius:14px;background:var(--green);
    position:relative;cursor:pointer;transition:background .3s;flex-shrink:0;border:none;outline:none;
}
.toggle-ball{
    position:absolute;width:22px;height:22px;background:#fff;border-radius:50%;
    top:3px;left:27px;transition:left .3s;box-shadow:0 2px 6px rgba(0,0,0,.15);
}
.notif-btn{
    background:var(--panel2);border:1px solid var(--border);color:var(--text);
    padding:8px 12px;border-radius:9px;cursor:pointer;font-size:16px;transition:.2s;
}
.notif-btn:hover{background:#E5E7EB}
.logout-link{
    color:var(--primary);text-decoration:none;font-size:13px;font-weight:700;
    padding:9px 14px;border-radius:8px;border:1px solid rgba(255,64,87,.25);transition:.2s;
}
.logout-link:hover{background:rgba(255,64,87,.08)}

/* ── LAYOUT ────────────────────────────────────────────── */
.layout{display:flex;min-height:calc(100vh - 68px)}

/* ── SIDEBAR ───────────────────────────────────────────── */
.sidebar{
    width:240px;flex-shrink:0;background:#FFFFFF;
    border-right:1px solid var(--border);padding:24px 0;display:flex;flex-direction:column;
    box-shadow:var(--shadow-sm);
}
.sidebar-logo-block{padding:0 20px 22px;border-bottom:1px solid var(--border);margin-bottom:14px}
.sidebar-brand{display:flex;align-items:center;gap:10px;margin-bottom:4px}
.sidebar-brand-icon{
    width:34px;height:34px;background:linear-gradient(135deg,var(--primary),var(--primary2));
    border-radius:9px;display:grid;place-items:center;font-size:16px;
    box-shadow:0 4px 12px rgba(255,64,87,.2);
}
.sidebar-brand-name{font-size:16px;font-weight:900;letter-spacing:-.3px;color:var(--text)}
.sidebar-brand-sub{font-size:10px;color:var(--muted);font-weight:600;letter-spacing:.8px;text-transform:uppercase;margin-top:1px}
.sidebar-section-label{
    padding:0 20px 8px;color:#94A3B8;font-size:10px;
    font-weight:800;letter-spacing:1.4px;text-transform:uppercase;
}
.sidebar a{
    display:flex;align-items:center;gap:12px;padding:12px 14px;
    color:var(--muted);text-decoration:none;font-size:13px;font-weight:700;
    border-left:3px solid transparent;transition:.2s ease;margin:2px 8px;border-radius:8px;
}
.sidebar a:hover{background:#FFF5F6;color:var(--primary);border-left-color:rgba(255,64,87,.3)}
.sidebar a.active{background:linear-gradient(135deg,rgba(255,64,87,.1),rgba(255,107,122,.06));color:var(--primary);border-left-color:var(--primary);font-weight:800}
.sidebar a .nav-icon{width:22px;text-align:center;font-size:16px}
.sidebar-spacer{flex:1}

/* ── CONTENT ───────────────────────────────────────────── */
.content{flex:1;min-width:0;padding:32px 30px;overflow-x:hidden}
.page-title{font-size:26px;font-weight:900;letter-spacing:-.4px;margin-bottom:4px;color:var(--text)}
.page-sub{color:var(--muted);font-size:14px;margin-bottom:28px}

/* ── STAT STRIP ────────────────────────────────────────── */
.stat-strip{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:22px}
.stat-chip{
    background:#FFFFFF;border:1px solid var(--border);border-radius:12px;
    padding:14px 18px;flex:1;min-width:110px;cursor:pointer;transition:.2s;
    box-shadow:var(--shadow-sm);
}
.stat-chip:hover{border-color:var(--primary);transform:translateY(-2px);box-shadow:var(--shadow)}
.stat-chip.active-chip{border-color:var(--primary);background:rgba(255,64,87,.04)}
.stat-chip .chip-val{font-size:22px;font-weight:900;color:var(--text)}
.stat-chip .chip-lbl{font-size:10.5px;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;font-weight:700;margin-top:3px}
.chip-red    .chip-val{color:var(--primary)}
.chip-amber  .chip-val{color:#D97706}
.chip-blue   .chip-val{color:#2563EB}
.chip-purple .chip-val{color:#7C3AED}
.chip-teal   .chip-val{color:#0D9488}
.chip-green  .chip-val{color:#059669}
.chip-muted  .chip-val{color:#DC2626}

/* ── FILTER BAR ────────────────────────────────────────── */
.filter-bar{
    display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:20px;
    background:#FFFFFF;border:1px solid var(--border);border-radius:14px;padding:14px 18px;
    box-shadow:var(--shadow-sm);
}
.filter-tabs{display:flex;gap:6px;flex-wrap:wrap;flex:1}
.filter-tab{
    padding:7px 14px;border:1px solid var(--border);border-radius:20px;background:var(--panel2);
    color:var(--muted);font-size:12px;font-weight:700;cursor:pointer;transition:.2s;white-space:nowrap;
}
.filter-tab:hover{background:#FFF5F6;color:var(--primary)}
.filter-tab.active{background:var(--primary);border-color:var(--primary);color:#fff}
.search-input{
    padding:9px 14px;background:var(--panel2);border:1.5px solid var(--border);border-radius:9px;
    color:var(--text);font-size:13px;width:200px;outline:none;transition:.2s;
}
.search-input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(255,64,87,.1);background:#fff}
.search-input::placeholder{color:#94A3B8}

.date-input{
    padding:9px 14px;background:var(--panel2);border:1.5px solid var(--border);border-radius:9px;
    color:var(--text);font-size:13px;outline:none;transition:.2s;
}
.date-input:focus{border-color:var(--primary)}

/* ── ORDERS BOX ────────────────────────────────────────── */
.orders-box{
    background:#FFFFFF;border:1px solid var(--border);border-radius:14px;
    overflow:hidden;margin-bottom:28px;box-shadow:var(--shadow-sm);
}
.box-head{
    padding:18px 22px;border-bottom:1px solid var(--border);
    display:flex;justify-content:space-between;align-items:center;
    gap:12px;flex-wrap:wrap;background:#FFFFFF;
}
.box-head h3{font-size:16px;font-weight:800;color:var(--text)}

/* ── TABLE WRAPPER ──────────────────────────────────────── */
.table-wrap{overflow-x:auto;width:100%}

/* ── ORDERS TABLE ───────────────────────────────────────── */
.orders-table{
    width:100%;border-collapse:collapse;font-size:13px;
    min-width:860px;
}
.orders-table thead tr{
    background:var(--panel2);border-bottom:2px solid var(--border);
}
.orders-table thead th{
    padding:12px 16px;text-align:left;font-size:11px;font-weight:800;
    color:var(--muted);text-transform:uppercase;letter-spacing:.7px;
    white-space:nowrap;
}
.orders-table thead th:first-child{
    border-radius:0;width:56px;text-align:center;
}
.orders-table tbody tr{
    border-bottom:1px solid #F1F5F9;transition:background .15s;
}
.orders-table tbody tr:last-child{border-bottom:none}
.orders-table tbody tr:hover{background:#FAFAFA}
.orders-table tbody tr.row-new     {background:rgba(16,185,129,.04);border-left:3px solid #10B981}
.orders-table tbody tr.row-accepted{background:rgba(59,130,246,.04);border-left:3px solid #3B82F6}

.orders-table td{
    padding:14px 16px;vertical-align:middle;color:var(--text);
}

/* ── Sr. No. cell ─────────────────────────────────────── */
.td-sr{
    text-align:center;font-size:12px;font-weight:800;
    color:var(--muted);width:52px;
}
.sr-bubble{
    display:inline-flex;align-items:center;justify-content:center;
    width:28px;height:28px;background:var(--panel2);
    border:1px solid var(--border);border-radius:7px;
    font-size:12px;font-weight:800;color:var(--muted);
}

/* ── Order ID cell ─────────────────────────────────────── */
.td-order-id{font-weight:900;font-size:14px;color:var(--primary);white-space:nowrap}

/* ── Customer cell ─────────────────────────────────────── */
.td-customer{min-width:140px}
.cust-name{font-weight:700;color:var(--text);font-size:13px}
.cust-phone{font-size:11px;color:var(--muted);margin-top:2px}
.cust-addr{font-size:11px;color:#94A3B8;margin-top:2px;max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

/* ── Items cell ─────────────────────────────────────────── */
.td-items{min-width:180px}
.items-text{font-size:13px;color:var(--text);line-height:1.4;max-width:220px}
.pay-tag{
    display:inline-block;margin-top:4px;font-size:10px;
    color:var(--muted);padding:2px 8px;border:1px solid var(--border);
    border-radius:10px;font-weight:700;
}

/* ── Amount cell ─────────────────────────────────────────── */
.td-amount{font-size:16px;font-weight:900;color:var(--text);white-space:nowrap}

/* ── Status cell ─────────────────────────────────────────── */
.td-status{white-space:nowrap}

/* ── Time cell ──────────────────────────────────────────── */
.td-time{font-size:11px;color:#94A3B8;white-space:nowrap;min-width:120px}

/* ── Actions cell ───────────────────────────────────────── */
.td-actions{white-space:nowrap;min-width:160px}

/* ── BADGES ─────────────────────────────────────────────── */
.badge{
    display:inline-flex;align-items:center;gap:4px;
    padding:4px 11px;border-radius:20px;font-size:10px;
    font-weight:800;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;
}
.badge.new      {background:#FFF7ED;color:#D97706;border:1px solid #FDE68A}
.badge.accepted {background:#EFF6FF;color:#2563EB;border:1px solid #BFDBFE}
.badge.preparing{background:#EDE9FE;color:#7C3AED;border:1px solid #DDD6FE}
.badge.ready    {background:#F0FDF4;color:#16A34A;border:1px solid #BBF7D0}
.badge.delivered{background:#F0FDF4;color:#15803D;border:1px solid #86EFAC}
.badge.cancelled{background:#FEF2F2;color:#DC2626;border:1px solid #FECACA}

/* ── ACTION BUTTONS ─────────────────────────────────────── */
.action-btn{
    padding:7px 13px;border:none;border-radius:8px;
    font-size:11px;font-weight:800;cursor:pointer;transition:.2s;
    white-space:nowrap;margin:2px 2px 2px 0;
}
.action-btn:hover{opacity:.88;transform:translateY(-1px)}
.btn-accept {background:linear-gradient(135deg,#10B981,#059669);color:#fff}
.btn-reject {background:#fff;color:#DC2626;border:1.5px solid #FECACA}
.btn-reject:hover{background:#FEF2F2}
.btn-prepare{background:linear-gradient(135deg,#3B82F6,#2563EB);color:#fff}
.btn-ready  {background:linear-gradient(135deg,#10B981,#059669);color:#fff}

.awaiting-badge{
    display:inline-flex;align-items:center;gap:6px;background:#F0FDF4;
    border:1px solid #BBF7D0;padding:6px 12px;border-radius:9px;
    font-size:11px;font-weight:700;color:#15803D;
}
.countdown-pill{
    display:inline-flex;align-items:center;gap:6px;background:#FFFBEB;
    border:1px solid #FDE68A;padding:6px 12px;border-radius:9px;
    font-size:11px;color:#D97706;font-weight:700;
}
.countdown-pill .cd-num{font-size:16px;font-weight:900;color:#B45309}

/* ── EMPTY/LOADING ──────────────────────────────────────── */
.empty-state{text-align:center;padding:60px 20px;color:var(--muted)}
.empty-icon{font-size:44px;margin-bottom:12px}

/* ── RESPONSIVE ─────────────────────────────────────────── */
@media(max-width:900px){.sidebar{width:200px}.content{padding:22px 18px}}
@media(max-width:768px){
    .topbar{padding:0 15px}
    .divider-v,.rest-name-display{display:none}
    .layout{flex-direction:column}
    .sidebar{width:100%;flex-direction:row;overflow-x:auto;padding:6px 8px;border-right:none;border-bottom:1px solid var(--border)}
    .sidebar-logo-block,.sidebar-section-label,.sidebar-spacer{display:none}
    .sidebar a{flex-shrink:0;padding:10px 12px;font-size:12px;border-left:none;border-bottom:2px solid transparent;border-radius:7px;margin:0}
    .sidebar a.active{border-left:none;border-bottom-color:var(--primary)}
    .content{padding:18px 15px}
    .filter-bar{padding:10px 12px}
    .search-input,.date-input{width:100%}
    .stat-strip{gap:8px}
    .stat-chip{min-width:90px;padding:11px 14px}
    .orders-table{min-width:700px}
    .cust-addr{display:none}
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
        <button class="notif-btn" id="soundTestBtn" onclick="testOrEnableSound()" title="Click to test/enable Kitchen Sound Alert" style="display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:700;">🔔 Sound Test</button>
        <a href="#" class="logout-link" onclick="sessionStorage.removeItem('restaurant_bypass');sessionStorage.removeItem('restaurant_uid');window.location.replace('index.php');return false;">Logout</a>
    </div>
</div>

<!-- ── MAIN LAYOUT ─────────────────────────────────────────── -->
<div class="layout">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-section-label">Main Menu</div>

        <a href="dashboard.php">
            <span class="nav-icon">📊</span>
            Dashboard
        </a>
        <a href="orders.php" class="active">
            <span class="nav-icon">📋</span>
            Orders
        </a>
        <a href="bookings.php">
            <span class="nav-icon">🪑</span>
            Table Bookings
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
        <a href="reviews.php">
            <span class="nav-icon">⭐</span>
            Reviews
        </a>

        <div class="sidebar-spacer"></div>

        <a href="index.php" style="color:var(--primary);margin-top:8px;">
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
            <div class="table-wrap">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Time</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="ordersList">
                        <tr><td colspan="8"><div class="empty-state"><div class="empty-icon">⚡</div>Connecting to Supabase…</div></td></tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div><!-- /content -->
</div><!-- /layout -->


<!-- ── SUPABASE REALTIME ────────────────────────────────────── -->
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
<script>

// ── CONFIG ────────────────────────────────────────────────────
const SUPABASE_URL = "<?= defined('SUPABASE_URL') ? SUPABASE_URL : '' ?>";
const SUPABASE_ANON_KEY = "<?= defined('SUPABASE_ANON_KEY') ? SUPABASE_ANON_KEY : (defined('SUPABASE_API_KEY') ? SUPABASE_API_KEY : '') ?>";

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

// ── BACKEND & SUPABASE REALTIME LOADER ─────────────────────────
async function loadOrdersFromBackend() {
    try {
        const restName = localStorage.getItem("restaurant_name") || "";
        const res = await fetch("php/get_orders.php" + (restName ? ("?restaurant=" + encodeURIComponent(restName)) : ""));
        const data = await res.json();
        if (data.success && Array.isArray(data.orders)) {
            applyOrdersSnapshot(data.orders);
        }
    } catch(err) {
        console.warn("Orders fetch failed:", err);
    }
}

// Initial fetch & heartbeat polling (every 3 seconds for fast live order reception)
loadOrdersFromBackend();
setInterval(loadOrdersFromBackend, 3000);

// Live WebSocket Realtime updates from Supabase
try {
    if (window.supabase && SUPABASE_URL && SUPABASE_ANON_KEY && !SUPABASE_URL.includes('your-project-ref')) {
        const sbClient = window.supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);
        sbClient
            .channel('restaurant-live-orders')
            .on('postgres_changes', { event: '*', schema: 'public', table: 'orders' }, payload => {
                loadOrdersFromBackend();
            })
            .subscribe();
    }
} catch(e) {
    console.warn("Supabase Realtime subscription error:", e);
}

function applyOrdersSnapshot(data) {
    if (!data || !Object.keys(data).length) { allOrders = []; updateStats(); renderOrders(); firstLoad = false; return; }

    const raw = [];

    if (Array.isArray(data)) {
        data.forEach((o, idx) => {
            if (!o || typeof o !== "object") return;
            const code = String(o.order_code || o.order_id || o.id || idx);
            raw.push({ firebaseKey: code, customerKey: "", orderCode: code, ...o });
        });
    } else {
        Object.keys(data).forEach(customerKey => {
            const node = data[customerKey];
            if (!node || typeof node !== "object") return;

            const nestedKeys = Object.keys(node).filter(k => {
                const o = node[k];
                return o && typeof o === "object" && (o.order_code || o.orderId || o.orderStatus || o.items || o.total_amount || o.totalAmount);
            });
            if (nestedKeys.length) {
                nestedKeys.forEach(orderCode => {
                    const o = node[orderCode];
                    raw.push({ firebaseKey: customerKey + "/" + orderCode, customerKey, orderCode, ...o });
                });
                return;
            }
            const isFlat = node.order_code || node.orderId || node.customer_name || node.customerName || node.items || node.total_amount || node.totalAmount;
            if (isFlat) {
                raw.push({ firebaseKey: customerKey, customerKey: "", orderCode: node.order_code || customerKey, ...node });
            }
        });
    }

    // Deduplicate
    const seen = new Set();
    const deduped = raw.filter(o => {
        const code = String(o.order_code || o.firebaseKey);
        if (seen.has(code)) return false;
        seen.add(code); return true;
    });

    // Sort newest first
    deduped.sort((a, b) =>
        new Date(b.placed_at || b.createdAt || b.created_at || 0) - new Date(a.placed_at || a.createdAt || a.created_at || 0)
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

        const rawStatus = String(dbOrder.status || dbOrder.order_status || dbOrder.orderStatus || dbOrder.hotelStatus || "").toLowerCase();
        const hasDelivered = rawStatus === "delivered" || rawStatus === "completed" || Boolean(dbOrder.delivered_at || dbOrder.deliveredAt);
        const hasPickedUp = rawStatus === "picked_up" || rawStatus === "out_for_delivery" || Boolean(dbOrder.picked_up_at || dbOrder.picked_at || dbOrder.pickedUpAt);
        const hasRider = Boolean(dbOrder.rider_id || dbOrder.rider_name || dbOrder.riderId || dbOrder.riderName || dbOrder.rider_accepted_at);

        let currentStatus = "new";
        if (hasDelivered) {
            currentStatus = "delivered";
        } else if (hasPickedUp) {
            currentStatus = "picked_up";
        } else if (rawStatus === "rider_accepted" || (hasRider && ["ready", "accepted", "preparing", "confirmed", "hotel_accepted"].includes(rawStatus))) {
            currentStatus = "rider_accepted";
        } else {
            currentStatus = mapStatus(dbOrder.hotelStatus || rawStatus);
        }

        // CRITICAL FIX: Never downgrade backwards from accepted/preparing to new!
        if (existing && currentStatus === "new") {
            if (["accepted", "preparing", "ready", "rider_accepted", "picked_up", "delivered"].includes(existing.hotelStatus)) {
                currentStatus = existing.hotelStatus;
            }
        }

        // Preserve local preparing countdown if active
        if (currentStatus === "preparing" && existing && existing.hotelStatus === "preparing" && existing.countdown > 0) {
            currentStatus = "preparing";
        }

        return {
            firebaseKey: dbOrder.firebaseKey,
            customerKey: dbOrder.customerKey || "",
            orderCode:   code,
            order_code:  code,
            customer:    dbOrder.customer_name || dbOrder.customerName || dbOrder.name || "Customer",
            phone:       dbOrder.customer_phone || dbOrder.customerPhone || dbOrder.phone || "",
            address:     buildAddress(dbOrder),
            items:       parsedItems,
            total:       parseFloat(dbOrder.total_amount || dbOrder.totalAmount || dbOrder.total || 0),
            hotelStatus: currentStatus,
            time:        formatTime(dbOrder),
            placedDate:  dbOrder.placed_at || dbOrder.createdAt || dbOrder.created_at || "",
            countdown:   existing ? (existing.countdown || 0) : 0,
            payment:     dbOrder.payment_method || dbOrder.payment || dbOrder.paymentMethod || "Cash on Delivery",
            payment_method: dbOrder.payment_method || dbOrder.payment || dbOrder.paymentMethod || "Cash on Delivery",
            payment_status: dbOrder.payment_status || "",
            rider_id:    dbOrder.rider_id || dbOrder.riderId || "",
            rider_name:  dbOrder.rider_name || dbOrder.riderName || "",
            rider_phone: dbOrder.rider_phone || dbOrder.riderPhone || ""
        };
    });

    // Ring alert if any unaccepted incoming order exists
    if (allOrders.some(o => o.hotelStatus === "new")) {
        startAlertTune();
    } else {
        stopAlertTune();
    }

    updateStats();
    renderOrders();
}

// ── HELPERS ───────────────────────────────────────────────────
function buildAddress(o) {
    let a = o.delivery_address || o.customerAddress || o.customer_address || o.address || "";
    if (o.delivery_city) a += (a ? ", " : "") + o.delivery_city;
    return a;
}

function formatTime(o) {
    const v = o.placed_at || o.createdAt || o.created_at;
    if (!v) return "";
    try { return new Date(v).toLocaleString(); } catch(_) { return String(v); }
}

function mapStatus(s) {
    const status = String(s || "").toLowerCase();
    if (status === "pending")        return "new";
    if (status === "hotel_accepted" || status === "confirmed" || status === "accepted") return "accepted";
    if (status === "preparing")      return "preparing";
    if (status === "ready")          return "ready";
    if (status === "rider_accepted" || status === "assigned") return "rider_accepted";
    if (status === "picked_up" || status === "out_for_delivery") return "picked_up";
    if (status === "rejected")       return "cancelled";
    if (status === "cancelled")      return "cancelled";
    if (status === "delivered")      return "delivered";
    return status || "new";
}

function escapeHtml(v) {
    if (v === null || v === undefined) return "";
    return String(v).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;")
                    .replace(/"/g,"&quot;").replace(/'/g,"&#039;");
}

function formatPaymentBadge(order) {
    const rawMethod = String(order.payment_method || order.payment || "Cash on Delivery").trim();
    const rawStatus = String(order.payment_status || "").toLowerCase().trim();
    const m = rawMethod.toLowerCase();

    const isPaid = rawStatus === "paid" || rawStatus === "success" || m.includes("cashfree") || m.includes("paid");
    const isCod = m.includes("cod") || m.includes("cash on delivery") || m === "cash";

    let icon = "💳";
    let label = rawMethod;
    let bg = "#ECFDF5";
    let color = "#047857";
    let border = "#A7F3D0";
    let sub = "Paid Online ✓";

    if (isCod) {
        icon = "💵";
        label = "Cash on Delivery";
        bg = "#FFFBEB";
        color = "#B45309";
        border = "#FDE68A";
        const isDelivered = order.hotelStatus === "delivered" || order.status === "delivered";
        sub = isDelivered ? "Cash Collected ✓" : "Collect Cash";
    } else if (m.includes("cashfree")) {
        icon = "⚡";
        label = (m.includes("upi") || m.includes("Upi")) ? "Cashfree (UPI)" : "Cashfree Online";
        bg = "#ECFDF5";
        color = "#047857";
        border = "#A7F3D0";
        sub = "Paid Online ✓";
    } else if (m.includes("upi")) {
        icon = "📱";
        label = "UPI Payment";
        bg = "#ECFDF5";
        color = "#047857";
        border = "#A7F3D0";
        sub = "UPI Paid ✓";
    } else if (m.includes("wallet")) {
        icon = "👛";
        label = "Cravingo Wallet";
        bg = "#EFF6FF";
        color = "#1D4ED8";
        border = "#BFDBFE";
        sub = "Wallet Paid ✓";
    } else if (m.includes("card")) {
        icon = "💳";
        label = "Card Payment";
        bg = "#ECFDF5";
        color = "#047857";
        border = "#A7F3D0";
        sub = "Card Paid ✓";
    }

    return `
    <span class="pay-chip" style="display:inline-flex;align-items:center;gap:4px;padding:2.5px 8px;border-radius:14px;font-size:11px;font-weight:800;background:${bg};color:${color};border:1px solid ${border};" title="Customer Payment: ${escapeHtml(rawMethod)}">
        <span>${icon}</span>
        <span>${escapeHtml(label)}</span>
        <span style="font-weight:700;opacity:0.9;">• ${sub}</span>
    </span>`;
}

// ── STATS ─────────────────────────────────────────────────────
function updateStats() {
    const total     = allOrders.length;
    const pending   = allOrders.filter(o => o.hotelStatus === "new").length;
    const accepted  = allOrders.filter(o => o.hotelStatus === "accepted").length;
    const preparing = allOrders.filter(o => o.hotelStatus === "preparing").length;
    const ready     = allOrders.filter(o => o.hotelStatus === "ready" || o.hotelStatus === "rider_accepted").length;
    const pickedUp  = allOrders.filter(o => o.hotelStatus === "picked_up").length;
    const delivered = allOrders.filter(o => o.hotelStatus === "delivered").length;
    const cancelled = allOrders.filter(o => o.hotelStatus === "cancelled").length;
    const active    = pending + accepted + preparing + ready + pickedUp;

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
    const tbody = document.getElementById("ordersList");

    let visible = allOrders.filter(o => {
        if (activeFilter !== "all") {
            if (activeFilter === "ready") {
                if (o.hotelStatus !== "ready" && o.hotelStatus !== "rider_accepted") return false;
            } else if (o.hotelStatus !== activeFilter) {
                return false;
            }
        }
        if (searchQuery && !o.order_code.toLowerCase().includes(searchQuery)) return false;
        if (dateFilter && o.placedDate) {
            const orderDate = o.placedDate.substring(0, 10); // YYYY-MM-DD
            if (orderDate !== dateFilter) return false;
        }
        return true;
    });

    if (visible.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8"><div class="empty-state">
            <div class="empty-icon">${allOrders.length === 0 ? "🍽️" : "🔍"}</div>
            ${allOrders.length === 0 ? "Waiting for incoming customer orders…" : "No orders match the current filter."}
        </div></td></tr>`;
        return;
    }

    tbody.innerHTML = visible.map((order, idx) => {
        const srNo   = idx + 1;
        const status = order.hotelStatus;

        const itemsList = order.items.length > 0
            ? order.items.map(item => typeof item === "string" ? item
                : (item.item_name || item.name || "Item") + " ×" + (item.quantity || 1)).join(", ")
            : "Order Items";

        const badges = {
            new:            `<span class="badge new">⏳ Pending</span>`,
            accepted:       `<span class="badge accepted">✅ Accepted</span>`,
            preparing:      `<span class="badge preparing">👨‍🍳 Preparing</span>`,
            ready:          `<span class="badge ready">🛵 Ready</span>`,
            rider_accepted: `<span class="badge" style="background:#eff6ff;color:#1d4ed8;border:1px solid #93c5fd;padding:3px 10px;border-radius:8px;font-size:12px;font-weight:700;">🛵 Rider Assigned</span>`,
            picked_up:      `<span class="badge" style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;padding:3px 10px;border-radius:8px;font-size:12px;font-weight:700;">🛵 Out for Delivery</span>`,
            delivered:      `<span class="badge delivered">✓ Delivered</span>`,
            cancelled:      `<span class="badge cancelled">❌ Cancelled</span>`
        };

        let actionHtml = "";
        if (status === "new") {
            const isUp = Boolean(order._updating);
            actionHtml = `
                <button class="action-btn btn-accept" ${isUp ? 'disabled style="opacity:0.8;cursor:wait;"' : ''} onclick="acceptOrder('${escapeHtml(order.order_code)}')">
                    ${isUp ? '⏳ Accepting...' : '✅ Accept'}
                </button>
                <button class="action-btn btn-reject" ${isUp ? 'disabled' : ''} onclick="rejectOrder('${escapeHtml(order.order_code)}')">
                    ❌ Reject
                </button>`;
        } else if (status === "accepted") {
            actionHtml = `
                <button class="action-btn btn-prepare" onclick="startPreparing('${escapeHtml(order.order_code)}')">👨‍🍳 Prepare</button>
                <button class="action-btn btn-reject"  onclick="rejectOrder('${escapeHtml(order.order_code)}')">❌ Cancel</button>`;
        } else if (status === "preparing") {
            const secs = order.countdown > 0 ? order.countdown : 0;
            actionHtml = secs > 0
                ? `<div class="countdown-pill">🚀 <span id="cd-${escapeHtml(order.order_code)}" class="cd-num">${secs}s</span></div>`
                : `<button class="action-btn btn-ready" onclick="markReady('${escapeHtml(order.order_code)}')">🛵 Mark Ready</button>`;
        } else if (status === "ready") {
            actionHtml = `<div class="awaiting-badge">🛵 Awaiting Pickup</div>`;
        } else if (status === "rider_accepted") {
            const rName = order.rider_name || "Rider";
            actionHtml = `<div class="awaiting-badge" style="background:#eff6ff;color:#1d4ed8;border-color:#93c5fd;font-weight:700;">🛵 Assigned: ${escapeHtml(rName)}</div>`;
        } else if (status === "picked_up") {
            actionHtml = `<div class="awaiting-badge" style="background:#ecfdf5;color:#059669;border-color:#a7f3d0;">🛵 Out for Delivery</div>`;
        } else if (status === "delivered") {
            actionHtml = `<div class="awaiting-badge" style="background:#f0fdf4;color:#16a34a;border-color:#bbf7d0;font-weight:700;">✓ Delivered</div>`;
        } else if (status === "cancelled") {
            actionHtml = `<div class="awaiting-badge" style="background:#fef2f2;color:#dc2626;border-color:#fecaca;font-weight:700;">❌ Cancelled</div>`;
        } else {
            actionHtml = `<span style="font-size:12px;color:var(--muted);">—</span>`;
        }

        const rowClass = status === "new" ? "row-new"
            : status === "accepted"       ? "row-accepted"
            : "";

        const riderMeta = (order.rider_name || order.rider_phone)
            ? `<div style="font-size:11px;color:#2563eb;font-weight:700;margin-top:3px;">🛵 Rider: ${escapeHtml(order.rider_name || 'Assigned')}${order.rider_phone ? ' (' + escapeHtml(order.rider_phone) + ')' : ''}</div>`
            : "";

        const payBadgeHtml = formatPaymentBadge(order);
        const rawM = (order.payment_method || order.payment || '').toLowerCase();
        const isPaid = (order.payment_status === 'paid' || order.payment_status === 'success' || rawM.includes('cashfree') || rawM.includes('upi') || rawM.includes('card') || rawM.includes('wallet')) && !rawM.includes('cod') && !rawM.includes('cash on delivery');

        return `
        <tr class="${rowClass}">
            <td class="td-sr"><span class="sr-bubble">${srNo}</span></td>
            <td class="td-order-id">${escapeHtml(order.order_code)}</td>
            <td class="td-customer">
                <div class="cust-name">👤 ${escapeHtml(order.customer)}</div>
                ${order.phone   ? `<div class="cust-phone">📞 ${escapeHtml(order.phone)}</div>`   : ""}
                ${order.address ? `<div class="cust-addr">📍 ${escapeHtml(order.address)}</div>` : ""}
                ${riderMeta}
            </td>
            <td class="td-items">
                <div class="items-text">${escapeHtml(itemsList)}</div>
                <div style="margin-top:6px;">${payBadgeHtml}</div>
            </td>
            <td class="td-amount">
                <div style="font-weight:900;font-size:15px;color:var(--text);">₹${Number(order.total || 0).toFixed(0)}</div>
                <div style="font-size:10px;font-weight:800;letter-spacing:0.3px;color:${isPaid ? '#059669' : '#d97706'};margin-top:3px;">
                    ${isPaid ? 'PAID ONLINE' : 'COLLECT CASH'}
                </div>
            </td>
            <td class="td-status">${badges[status] || ""}</td>
            <td class="td-time">🕐 ${escapeHtml(order.time)}</td>
            <td class="td-actions">${actionHtml}</td>
        </tr>`;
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

function riderCustomerKey(order) {
    return String(order.customerKey || order.customer || order.customer_name || order.customerName || "")
        .replace(/[^a-zA-Z0-9_-]/g, "_")
        .replace(/_+/g, "_")
        .replace(/^_+|_+$/g, "");
}

function buildRiderOrderPayload(order, status) {
    const riderReady = ["hotel_accepted", "confirmed", "preparing", "ready"].includes(status);
    const storedStatus = status === "hotel_accepted" ? "confirmed" : status;
    const code = String(order.orderCode || order.order_code || "");
    const restName = order.restaurantName || order.restaurant_name
        || localStorage.getItem("restaurant_name") || "Restaurant";
    const now = new Date().toISOString();
    return {
        order_code: code,
        orderId: code,
        order_id: code,
        id: code,
        websiteOrderCode: code,
        customerName: order.customer || order.customerName || order.customer_name || "Customer",
        customer_name: order.customer || order.customerName || order.customer_name || "Customer",
        customerPhone: order.phone || order.customerPhone || order.customer_phone || "",
        customer_phone: order.phone || order.customerPhone || order.customer_phone || "",
        customerAddress: order.address || order.customerAddress || order.delivery_address || "",
        customer_address: order.address || order.customerAddress || order.delivery_address || "",
        delivery_address: order.address || order.customerAddress || order.delivery_address || "",
        restaurantName: restName,
        restaurant_name: restName,
        items: Array.isArray(order.items) ? order.items : [],
        totalAmount: Number(order.total || order.totalAmount || order.total_amount || 0),
        total_amount: Number(order.total || order.totalAmount || order.total_amount || 0),
        deliveryFee: Number(order.delivery_fee || order.deliveryFee || 40),
        delivery_fee: Number(order.delivery_fee || order.deliveryFee || 40),
        paymentMethod: order.payment || order.paymentMethod || "Cash on Delivery",
        payment_method: order.payment || order.paymentMethod || "Cash on Delivery",
        status: storedStatus,
        orderStatus: storedStatus,
        order_status: storedStatus,
        visibleToRider: riderReady,
        awaitingRestaurantAccept: !riderReady,
        riderId: order.riderId || "",
        rider_id: order.riderId || "",
        otp: String(order.otp || order.delivery_otp || ""),
        placed_at: order.placedDate || order.placed_at || now,
        createdAt: order.placedDate || order.createdAt || now,
        created_at: order.placedDate || order.created_at || now,
        updatedAt: now,
        updated_at: now
    };
}

async function updateFirebaseOrder(order, status) {
    // Status is updated directly in Supabase via callUpdateStatus()
    return true;
}

// ── ORDER ACTIONS ─────────────────────────────────────────────
async function acceptOrder(orderCode) {
    orderCode = String(orderCode);
    const idx = allOrders.findIndex(o => o.order_code === orderCode);
    if (idx === -1) return;

    if (allOrders[idx]._updating) return;
    allOrders[idx]._updating = true;

    allOrders[idx].hotelStatus = "accepted";
    if (!allOrders.some(o => o.hotelStatus === "new")) {
        stopAlertTune();
    }
    updateStats();
    renderOrders();

    try {
        await callUpdateStatus(orderCode, "hotel_accepted");
    } finally {
        if (allOrders[idx]) {
            allOrders[idx]._updating = false;
        }
    }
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

// ── SOUND / NOTIFICATION (Auto-Unlocked Web Audio Engine) ─────
let audioCtx = null;

function getAudioContext() {
    if (!audioCtx) {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (AudioContextClass) {
            audioCtx = new AudioContextClass();
        }
    }
    if (audioCtx && audioCtx.state === 'suspended') {
        audioCtx.resume().catch(() => {});
    }
    return audioCtx;
}

function unlockAudio() {
    const ctx = getAudioContext();
    if (ctx && ctx.state === 'suspended') {
        ctx.resume().catch(() => {});
    }
}

['click', 'touchstart', 'pointerdown', 'keydown'].forEach(evt => {
    document.addEventListener(evt, unlockAudio, { passive: true });
});

function testOrEnableSound() {
    unlockAudio();
    playSound();
    const btn = document.getElementById("soundTestBtn");
    if (btn) {
        btn.style.background = "#DCFCE7";
        btn.style.borderColor = "#86EFAC";
        setTimeout(() => {
            btn.style.background = "#F1F5F9";
            btn.style.borderColor = "var(--border)";
        }, 1200);
    }
}

function playBeep(ctx, startTime, freq, duration, volume) {
    try {
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = "triangle";
        osc.frequency.setValueAtTime(freq, startTime);
        gain.gain.setValueAtTime(volume, startTime);
        gain.gain.exponentialRampToValueAtTime(0.0001, startTime + duration);
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start(startTime);
        osc.stop(startTime + duration);
    } catch (_) {}
}

function playSound() {
    try {
        const ctx = getAudioContext();
        if (!ctx) return;
        if (ctx.state === 'suspended') {
            ctx.resume().catch(() => {});
        }
        const now = ctx.currentTime;
        // Crisp 3-tone kitchen alert bell: 880Hz -> 1174Hz -> 1480Hz
        playBeep(ctx, now,        880,     0.22, 0.90);
        playBeep(ctx, now + 0.22, 1174.66, 0.32, 0.95);
        playBeep(ctx, now + 0.52, 1480,    0.45, 1.00);
    } catch (err) {
        console.warn("playSound:", err);
    }
}

function startAlertTune() {
    if (alertInterval) return;
    playSound();
    alertInterval = setInterval(playSound, 2500);
}

function stopAlertTune() {
    if (alertInterval) {
        clearInterval(alertInterval);
        alertInterval = null;
    }
}
function showBrowserNotification(order) {
    if (!("Notification" in window) || Notification.permission !== "granted") return;
    const code = order.order_code || order.firebaseKey;
    new Notification("🍽️ New Cravingo Order!", {
        body: "Order " + code + " • ₹" + (order.total_amount || 0),
        icon: "../assets/images/Rider_logo.jpg"
    });
}
if ("Notification" in window && Notification.permission === "default") {
    Notification.requestPermission();
}

</script>
</body>
</html>
