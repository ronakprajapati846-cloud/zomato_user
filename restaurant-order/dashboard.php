<?php
require_once __DIR__ . '/../php/supabase_config.php';
/*
|--------------------------------------------------------------------------
| CRAVINGO RESTAURANT KITCHEN DASHBOARD  — FEAT-002
|--------------------------------------------------------------------------
| Supabase Realtime & API Version
|
| Orders are loaded directly from Supabase / local API.
| Status updates → POST php/update_status.php (syncs Supabase).
|--------------------------------------------------------------------------
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kitchen Dashboard — Cravingo Restaurant</title>

<!-- Supabase JS v2 -->
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../zomato-common.css">

<style>
/* ============================================================
   ROOT — Premium Light Theme
============================================================ */
:root{
    --bg:       #F8FAFC;
    --panel:    #FFFFFF;
    --panel2:   #F1F5F9;
    --border:   #E5E7EB;
    --text:     #172033;
    --muted:    #64748B;
    --primary:  #FF4057;
    --primary2: #FF6B7A;
    --green:    #10B981;
    --amber:    #F59E0B;
    --blue:     #3B82F6;
    --purple:   #8B5CF6;
    --teal:     #14B8A6;
    --shadow:   0 4px 12px rgba(0,0,0,.08);
    --shadow-sm:0 1px 3px rgba(0,0,0,.08);
    --radius:   10px;
    --radius-lg:14px;
}

*{box-sizing:border-box;margin:0;padding:0}

body{
    background:var(--bg);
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
    background:#FFFFFF;
    border-bottom:1px solid #E5E7EB;
    position:sticky;
    top:0;
    z-index:200;
    box-shadow:0 1px 3px rgba(0,0,0,.08);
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
    box-shadow:0 6px 20px rgba(255,64,87,.25);
}

.logo-text{
    font-size:17px;font-weight:900;letter-spacing:-.3px;
    background:linear-gradient(135deg,#FF4057,#FF6B7A);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    background-clip:text;
}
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
    box-shadow:0 2px 6px rgba(0,0,0,.2);
}

.notif-btn{
    background:#F1F5F9;
    border:1px solid var(--border);
    color:var(--text);
    padding:8px 12px;
    border-radius:9px;
    cursor:pointer;
    font-size:16px;
    transition:.2s;
}

.notif-btn:hover{background:#E5E7EB}

.logout-link{
    color:#FF4057;
    text-decoration:none;
    font-size:13px;
    font-weight:700;
    padding:9px 14px;
    border-radius:8px;
    border:1px solid rgba(255,64,87,.25);
    transition:.2s;
}

.logout-link:hover{background:#FFF5F6}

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
    background:#FFFFFF;
    border-right:1px solid #E5E7EB;
    padding:24px 0;
    display:flex;
    flex-direction:column;
    box-shadow:0 1px 3px rgba(0,0,0,.08);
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
    box-shadow:0 5px 16px rgba(255,64,87,.2);
}

.sidebar-brand-name{
    font-size:16px;font-weight:900;letter-spacing:-.3px;
    background:linear-gradient(135deg,#FF4057,#FF6B7A);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    background-clip:text;
}
.sidebar-brand-sub{font-size:10px;color:var(--muted);font-weight:600;letter-spacing:.8px;text-transform:uppercase;margin-top:1px}

.sidebar-section-label{
    padding:0 20px 8px;
    color:#94A3B8;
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
    border-radius:8px;
    transition:.2s ease;
}

.sidebar a:hover{
    background:#FFF5F6;
    color:#FF4057;
    border-left-color:rgba(255,64,87,.4);
}

.sidebar a.active{
    background:linear-gradient(135deg,rgba(255,64,87,.12),rgba(255,107,122,.08));
    color:#FF4057;
    border-left-color:#FF4057;
    font-weight:700;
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

.page-title{font-size:26px;font-weight:900;letter-spacing:-.4px;margin-bottom:4px;color:var(--text)}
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
    background:#FFFFFF;
    border:1px solid #E5E7EB;
    border-radius:14px;
    padding:20px;
    box-shadow:0 1px 3px rgba(0,0,0,.08);
    transition:.25s ease;
}

.stat-card:hover{
    transform:translateY(-3px);
    border-color:#D1D5DB;
    box-shadow:0 4px 12px rgba(0,0,0,.10);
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
    color:#172033;
}

.stat-card.c-red    .stat-val{color:#FF4057}
.stat-card.c-green  .stat-val{color:#10B981}
.stat-card.c-amber  .stat-val{color:#F59E0B}
.stat-card.c-blue   .stat-val{color:#3B82F6}
.stat-card.c-purple .stat-val{color:#8B5CF6}
.stat-card.c-teal   .stat-val{color:#14B8A6}
.stat-card.c-muted  .stat-val{color:#EF4444}

/* ============================================================
   FILTER BAR
============================================================ */
.filter-bar{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
    margin-bottom:20px;
    background:#FFFFFF;
    border:1px solid #E5E7EB;
    border-radius:14px;
    padding:14px 18px;
    box-shadow:0 1px 3px rgba(0,0,0,.08);
}

.filter-tabs{display:flex;gap:6px;flex-wrap:wrap;flex:1}

.filter-tab{
    padding:7px 14px;
    border:1px solid transparent;
    border-radius:8px;
    background:#F1F5F9;
    color:var(--muted);
    font-size:12px;
    font-weight:700;
    cursor:pointer;
    transition:.2s;
    white-space:nowrap;
}

.filter-tab:hover{background:#FFF5F6;color:#FF4057}

.filter-tab.active{
    background:#FF4057;
    border-color:#FF4057;
    color:#fff;
}

.search-input{
    padding:9px 14px;
    background:#F8FAFC;
    border:1px solid var(--border);
    border-radius:9px;
    color:var(--text);
    font-size:13px;
    width:200px;
    outline:none;
    transition:.2s;
}

.search-input:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(255,64,87,.1);
}

.search-input::placeholder{color:#94A3B8}

/* ============================================================
   ORDERS BOX
============================================================ */
.orders-box{
    background:#FFFFFF;
    border:1px solid #E5E7EB;
    border-radius:14px;
    overflow:hidden;
    margin-bottom:28px;
    box-shadow:0 1px 3px rgba(0,0,0,.08);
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

.box-head h3{font-size:16px;font-weight:800;color:var(--text)}

/* ============================================================
   ORDER ROW
============================================================ */
.order-row{
    padding:18px 22px;
    border-bottom:1px solid #F1F5F9;
    transition:.15s;
}

.order-row:last-child{border-bottom:none}

.order-row:hover{background:#FAFAFA}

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
    color:#FF4057;
}

.order-items{
    font-size:13px;
    color:#172033;
    margin:4px 0;
    line-height:1.45;
}

.order-meta{
    display:flex;
    gap:14px;
    flex-wrap:wrap;
    margin-top:5px;
    font-size:12px;
    color:var(--muted);
}

.order-time{
    font-size:11px;
    color:#94A3B8;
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
    color:var(--text);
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
    background:#FFF7ED;
    color:#D97706;
    border:1px solid #FDE68A;
}

.badge.accepted{
    background:#EFF6FF;
    color:#2563EB;
    border:1px solid #BFDBFE;
}

.badge.preparing{
    background:#EFF6FF;
    color:#3B82F6;
    border:1px solid #BFDBFE;
}

.badge.ready{
    background:#F0FDF4;
    color:#16A34A;
    border:1px solid #BBF7D0;
}

.badge.delivered{
    background:#F0FDF4;
    color:#15803D;
    border:1px solid #86EFAC;
}

.badge.cancelled{
    background:#FEF2F2;
    color:#DC2626;
    border:1px solid #FECACA;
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

.btn-accept{background:linear-gradient(135deg,#10B981,#059669);color:#fff}
.btn-reject{background:#fff;color:#EF4444;border:1.5px solid #EF4444}
.btn-prepare{background:linear-gradient(135deg,#3B82F6,#2563EB);color:#fff}
.btn-ready{background:linear-gradient(135deg,#10B981,#059669);color:#fff}

/* Awaiting pickup */
.awaiting-badge{
    display:flex;align-items:center;gap:8px;
    background:#F0FDF4;
    border:1px solid #BBF7D0;
    padding:8px 14px;
    border-radius:9px;
    font-size:12px;
    font-weight:700;
    color:#16A34A;
}

/* Countdown pill */
.countdown-pill{
    display:flex;align-items:center;gap:8px;
    background:#FFF7ED;
    border:1px solid #FDE68A;
    padding:7px 14px;
    border-radius:9px;
    font-size:12px;
    color:#D97706;
    font-weight:700;
}

.countdown-pill .cd-num{
    font-size:20px;
    font-weight:900;
    color:#F59E0B;
}

/* ============================================================
   EMPTY / LOADING
============================================================ */
.empty-state{
    text-align:center;
    padding:60px 20px;
    color:#94A3B8;
    background:#F8FAFC;
    border:1.5px dashed #CBD5E1;
    border-radius:14px;
    margin:16px;
}

.empty-icon{font-size:44px;margin-bottom:12px}

/* ============================================================
   QUICK AVAIL SECTION
============================================================ */
.quick-avail-section{
    background:#FFFFFF;
    border:1px solid #E5E7EB;
    border-radius:14px;
    padding:22px;
    margin-bottom:28px;
    box-shadow:0 1px 3px rgba(0,0,0,.08);
}

.quick-avail-title{font-size:16px;font-weight:800;margin-bottom:16px;color:var(--text)}

.menu-item-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:11px 0;
    border-bottom:1px solid #F1F5F9;
    color:var(--text);
}

.menu-item-row:last-child{border-bottom:none}

.toggle-avail{
    width:40px;height:22px;
    background:#CBD5E1;
    border-radius:11px;
    cursor:pointer;
    position:relative;
    border:none;
    transition:.3s;
}

.toggle-avail.on{background:#10B981}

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

        <button class="notif-btn" id="soundTestBtn" onclick="testOrEnableSound()" title="Click to test/enable Kitchen Sound Alert" style="display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:700;">🔔 Sound Test</button>

        <a href="#" class="logout-link" onclick="doLogout(); return false;">Logout</a>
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

        <a href="index.php" style="color:#ff6b6b;margin-top:8px;">
            <span class="nav-icon">🚪</span>
            Logout
        </a>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="page-title">Kitchen Order Display (KDS)</div>
        <div class="page-sub">🔥 Live Real-Time Order Stream</div>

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

            <a href="reviews.php" class="stat-card" style="text-decoration:none;border:1px solid #fde68a;background:linear-gradient(135deg,#fffbeb,#fef3c7);cursor:pointer;" title="View Customer Reviews & Feedback">
                <div class="stat-icon">⭐</div>
                <div class="stat-lbl" style="color:#b45309;">Customer Rating</div>
                <div class="stat-val" id="statAvgRating" style="color:#d97706;">4.9 ★</div>
            </a>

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
                    <div class="empty-icon">⚡</div>
                    Connecting to Live Stream...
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
     SUPABASE & CLIENT SCRIPT
============================================================ -->
<script>
const SUPABASE_URL = "<?php echo defined('SUPABASE_URL') ? SUPABASE_URL : ''; ?>";
const SUPABASE_ANON_KEY = "<?php echo defined('SUPABASE_ANON_KEY') ? SUPABASE_ANON_KEY : ''; ?>";

// ============================================================
// AUTH GUARD
// ============================================================
(function() {
    const bypass = sessionStorage.getItem('restaurant_bypass') === '1' || sessionStorage.getItem('restaurant_uid') || localStorage.getItem('restaurant_uid');
    // Session state preserved for logged in restaurant
})();

/* ── LOGOUT ── */
window.doLogout = function() {
    sessionStorage.removeItem('restaurant_bypass');
    sessionStorage.removeItem('restaurant_uid');
    sessionStorage.removeItem('restaurant_email');
    sessionStorage.removeItem('restaurant_name');
    sessionStorage.removeItem('restaurant_id');
    window.location.replace('index.php');
};

// ============================================================
// GLOBAL VARIABLES
// ============================================================
let restaurantOpen    = true;
let allOrders         = [];
let lastOrderIds      = new Set();
let firstFirebaseLoad = true;
let alertInterval     = null;
const activeTimers    = {};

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
// LOAD ORDERS FROM BACKEND (SUPABASE)
// ============================================================
async function loadOrdersFromBackend() {
    try {
        const restName = sessionStorage.getItem("restaurant_name") || localStorage.getItem("restaurant_name") || "";
        const restId = sessionStorage.getItem("restaurant_id") || "";
        const qs = new URLSearchParams();
        if (restName) qs.set("restaurant", restName);
        if (restId) qs.set("restaurant_id", restId);
        const res = await fetch("php/get_orders.php" + (qs.toString() ? "?" + qs.toString() : ""));
        const json = await res.json();
        if (json && json.success && Array.isArray(json.orders)) {
            applyOrdersSnapshot(json.orders);
        }
    } catch (err) {
        console.warn("Backend orders poll error:", err);
    }
}

// Polling interval
loadOrdersFromBackend();
setInterval(loadOrdersFromBackend, 4000);

// Load Customer Review Stats for Dashboard
async function loadReviewStats() {
    try {
        const restName = sessionStorage.getItem("restaurant_name") || localStorage.getItem("restaurant_name") || "Pizza Palace";
        const r = await fetch(`php/get_reviews.php?restaurant_name=${encodeURIComponent(restName)}`);
        const d = await r.json();
        if (d && d.success && d.metrics) {
            const el = document.getElementById("statAvgRating");
            if (el) el.textContent = (Number(d.metrics.average_rating || 5).toFixed(1)) + " ★";
        }
    } catch(e) {}
}
loadReviewStats();
setInterval(loadReviewStats, 15000);

// Supabase Realtime Listener
try {
    if (window.supabase && SUPABASE_URL && SUPABASE_ANON_KEY && !SUPABASE_URL.includes("your-project")) {
        const sbClient = window.supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);
        sbClient
            .channel('kitchen-live-orders')
            .on('postgres_changes', { event: '*', schema: 'public', table: 'orders' }, payload => {
                loadOrdersFromBackend();
            })
            .subscribe();
    }
} catch(e) {
    console.warn("Supabase Realtime subscription error:", e);
}

// ============================================================
// REAL-TIME ORDERS PROCESSOR
// ============================================================
// ============================================================

function applyOrdersSnapshot(data) {

    console.log("🔥 Kitchen orders updated");

    if (!data) {
        allOrders = [];
        updateStats();
        renderOrders();
        firstFirebaseLoad = false;
        return;
    }

    const dbOrders = [];

    if (Array.isArray(data)) {
        data.forEach(order => {
            if (!order || typeof order !== "object") return;
            const code = String(order.order_code || order.order_id || order.id || "");
            dbOrders.push({
                firebaseKey: code,
                customerKey: "",
                orderCode: code,
                ...order
            });
        });
    } else {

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

        const nestedKeys = Object.keys(customerNode).filter(k => {
            const order = customerNode[k];
            return order && typeof order === "object" && (
                order.order_code ||
                order.orderId ||
                order.orderStatus ||
                order.items ||
                order.total_amount ||
                order.totalAmount
            );
        });

        if (nestedKeys.length) {
            nestedKeys.forEach(orderCode => {
                const order = customerNode[orderCode];
                dbOrders.push({
                    firebaseKey: customerKey + "/" + orderCode,
                    customerKey: customerKey,
                    orderCode:   orderCode,
                    ...order
                });
            });
            return;
        }

        const looksLikeOrder =
            customerNode.order_code ||
            customerNode.orderId ||
            customerNode.customer_name ||
            customerNode.customerName ||
            customerNode.items ||
            customerNode.total_amount ||
            customerNode.totalAmount;

        if (looksLikeOrder) {
            dbOrders.push({
                firebaseKey: customerKey,
                customerKey: "",
                orderCode:   customerNode.order_code || customerKey,
                ...customerNode
            });
        }
    });
    }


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
            time:        formatOrderTime(dbOrder),
            countdown:   existing ? (existing.countdown || 0) : 0,
            payment:     dbOrder.payment_method || dbOrder.payment || "Cash on Delivery",
            payment_method: dbOrder.payment_method || dbOrder.payment || "Cash on Delivery",
            payment_status: dbOrder.payment_status || "",
            rider_id:    dbOrder.rider_id || dbOrder.riderId || "",
            rider_name:  dbOrder.rider_name || dbOrder.riderName || "",
            rider_phone: dbOrder.rider_phone || dbOrder.riderPhone || ""
        };
    });


    /*
    --------------------------------------------------------
    SOUND ALERT: PLAY IF ANY UNACCEPTED ("new") ORDER EXISTS
    --------------------------------------------------------
    */

    if (allOrders.some(o => o.hotelStatus === "new")) {
        startAlertTune();
    } else {
        stopAlertTune();
    }

    updateStats();
    renderOrders();

}


// ============================================================
// BUILD ADDRESS
// ============================================================

function buildAddress(order) {
    let address = order.delivery_address || order.customerAddress || order.customer_address || order.address || "";
    if (order.delivery_city) {
        address += address ? ", " + order.delivery_city : order.delivery_city;
    }
    return address;
}


// ============================================================
// FORMAT TIME
// ============================================================

function formatOrderTime(order) {
    const value = order.placed_at || order.createdAt || order.created_at;
    if (!value) return "";
    try { return new Date(value).toLocaleTimeString(); }
    catch (_) { return String(value); }
}


// ============================================================
// STATUS MAP
// ============================================================

function mapStatus(status) {
    const s = String(status || "").toLowerCase();
    if (s === "pending")        return "new";
    if (s === "hotel_accepted" || s === "confirmed" || s === "accepted") return "accepted";
    if (s === "preparing")      return "preparing";
    if (s === "ready")          return "ready";
    if (s === "rider_accepted" || s === "assigned") return "rider_accepted";
    if (s === "picked_up" || s === "out_for_delivery") return "picked_up";
    if (s === "rejected")       return "cancelled";
    if (s === "cancelled")      return "cancelled";
    if (s === "delivered")      return "delivered";
    return s || "new";
}


// ============================================================
// UPDATE FIREBASE ORDER — also syncs via update_status.php
// ============================================================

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
    try {
        const riderReady = ["hotel_accepted", "confirmed", "preparing", "ready"].includes(status);
        const storedStatus = status === "hotel_accepted" ? "confirmed" : status;
        const code = String(order.orderCode || order.order_code || "");
        if (!code) {
            console.error("Firebase order key missing");
            return false;
        }

        const payload = buildRiderOrderPayload(order, status);
        const now = payload.updatedAt;
        const statusPayload = {
            status:                    storedStatus,
            orderStatus:               storedStatus,
            order_status:              storedStatus,
            visibleToRider:            riderReady,
            awaitingRestaurantAccept:  !riderReady,
            updated_at:                now,
            updatedAt:                 now
        };
        // Status is updated in Supabase via callUpdateStatus()
        return true;
    } catch (error) {
        console.error("Status update error:", error);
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

    // Prevent double clicking on the button
    if (allOrders[index]._updating) return;
    allOrders[index]._updating = true;

    /* Instant UI update — accepted state on FIRST CLICK */
    allOrders[index].hotelStatus = "accepted";

    // If no other orders are new, stop alert tune immediately
    if (!allOrders.some(o => o.hotelStatus === "new")) {
        stopAlertTune();
    }

    updateStats();
    renderOrders();

    try {
        /* POST hotel_accepted to update_status.php (syncs Supabase + Local JSON) */
        await callUpdateStatus(orderCode, "hotel_accepted");
    } finally {
        if (allOrders[index]) {
            allOrders[index]._updating = false;
        }
    }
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
// FORMAT PAYMENT BADGE HELPER
// ============================================================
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
    <span class="pay-chip" style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:11.5px;font-weight:800;background:${bg};color:${color};border:1px solid ${border};" title="Customer Payment: ${escapeHtml(rawMethod)}">
        <span>${icon}</span>
        <span>${escapeHtml(label)}</span>
        <span style="font-weight:700;opacity:0.9;">• ${sub}</span>
    </span>`;
}

// ============================================================
// RENDER ORDERS
// ============================================================

function renderOrders() {

    const list = document.getElementById("ordersList");

    /* Apply filter */
    let visible = allOrders.filter(order => {
        /* Status filter */
        if (activeFilter !== "all") {
            if (activeFilter === "ready") {
                if (order.hotelStatus !== "ready" && order.hotelStatus !== "rider_accepted") return false;
            } else if (order.hotelStatus !== activeFilter) {
                return false;
            }
        }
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
        if      (status === "new")            badgeHtml = `<span class="badge new">🆕 Pending</span>`;
        else if (status === "accepted")       badgeHtml = `<span class="badge accepted">✅ Accepted</span>`;
        else if (status === "preparing")      badgeHtml = `<span class="badge preparing">👨‍🍳 Preparing</span>`;
        else if (status === "ready")          badgeHtml = `<span class="badge ready">🛵 Ready for Pickup</span>`;
        else if (status === "rider_accepted") badgeHtml = `<span class="badge" style="background:#eff6ff;color:#1d4ed8;border:1px solid #93c5fd;font-weight:700;">🛵 Rider Assigned</span>`;
        else if (status === "picked_up")      badgeHtml = `<span class="badge delivered" style="background:#ecfdf5;color:#059669;border-color:#a7f3d0;">🛵 Out for Delivery</span>`;
        else if (status === "delivered")      badgeHtml = `<span class="badge delivered" style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;font-weight:700;">✓ Delivered</span>`;
        else if (status === "cancelled")      badgeHtml = `<span class="badge cancelled">❌ Cancelled</span>`;

        /* Action buttons */
        let actionHtml = "";

        if (status === "new") {
            const isUp = Boolean(order._updating);
            actionHtml = `
                <button class="action-btn btn-accept" ${isUp ? 'disabled style="opacity:0.8;cursor:wait;"' : ''}
                    onclick="acceptOrder('${escapeHtml(order.order_code)}')">
                    ${isUp ? '⏳ Accepting...' : '✅ Accept'}
                </button>
                <button class="action-btn btn-reject" ${isUp ? 'disabled' : ''}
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

        else if (status === "rider_accepted") {
            const rName = order.rider_name || "Rider";
            actionHtml = `
                <div class="awaiting-badge" style="background:#eff6ff;color:#1d4ed8;border-color:#93c5fd;font-weight:700;">
                    🛵 Assigned: ${escapeHtml(rName)}
                </div>`;
        }

        else if (status === "picked_up") {
            actionHtml = `
                <div class="awaiting-badge" style="background:#ecfdf5;color:#059669;border-color:#a7f3d0;">
                    🛵 Out for Delivery
                </div>`;
        }

        else if (status === "delivered") {
            actionHtml = `
                <div class="awaiting-badge" style="background:#f0fdf4;color:#16a34a;border-color:#bbf7d0;font-weight:700;">
                    ✓ Delivered
                </div>`;
        }

        else if (status === "cancelled") {
            actionHtml = `
                <div class="awaiting-badge" style="background:#fef2f2;color:#dc2626;border-color:#fecaca;font-weight:700;">
                    ❌ Cancelled
                </div>`;
        }

        /* Row highlight for new orders */
        const rowStyle = status === "new"
            ? "background:rgba(16,185,129,.04);border-left:3px solid #10b981;"
            : (status === "accepted" ? "background:rgba(59,130,246,.04);" : "");

        const riderMeta = (order.rider_name || order.rider_phone)
            ? `<span style="color:#2563eb;font-weight:700;">🛵 Rider: ${escapeHtml(order.rider_name || 'Assigned')}${order.rider_phone ? ' (' + escapeHtml(order.rider_phone) + ')' : ''}</span>`
            : "";

        const payBadgeHtml = formatPaymentBadge(order);
        const rawM = (order.payment_method || order.payment || '').toLowerCase();
        const isPaid = (order.payment_status === 'paid' || order.payment_status === 'success' || rawM.includes('cashfree') || rawM.includes('upi') || rawM.includes('card') || rawM.includes('wallet')) && !rawM.includes('cod') && !rawM.includes('cash on delivery');

        return `
        <div class="order-row" style="${rowStyle}">
            <div class="order-row-inner">
                <div class="order-left">
                    <div class="order-badge-row">
                        <span class="order-id">${escapeHtml(order.order_code)}</span>
                        ${badgeHtml}
                        ${payBadgeHtml}
                    </div>
                    <div class="order-items">${escapeHtml(itemsList)}</div>
                    <div class="order-meta">
                        <span>👤 ${escapeHtml(order.customer)}</span>
                        ${order.phone ? `<span>📞 ${escapeHtml(order.phone)}</span>` : ""}
                        ${order.address ? `<span>📍 ${escapeHtml(order.address)}</span>` : ""}
                        <span style="font-weight:750;color:${isPaid ? '#047857' : '#b45309'};">
                            💳 Payment: <strong>${escapeHtml(order.payment_method || order.payment || 'Cash on Delivery')}</strong>
                        </span>
                        ${riderMeta}
                    </div>
                    <div class="order-time">🕐 ${escapeHtml(order.time)}</div>
                </div>
                <div class="order-right">
                    <div class="order-total">₹${Number(order.total || 0).toFixed(0)}</div>
                    <div style="font-size:10.5px;font-weight:800;letter-spacing:0.3px;color:${isPaid ? '#059669' : '#d97706'};margin-top:-6px;margin-bottom:8px;text-align:right;">
                        ${isPaid ? '🟢 PAID ONLINE' : '💵 COLLECT CASH'}
                    </div>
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
    const ready     = allOrders.filter(o => o.hotelStatus === "ready" || o.hotelStatus === "rider_accepted").length;
    const pickedUp  = allOrders.filter(o => o.hotelStatus === "picked_up").length;
    const cancelled = allOrders.filter(o => o.hotelStatus === "cancelled").length;
    const active    = pending + accepted + preparing + ready + pickedUp;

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
// SOUND ALERT (Web Audio Engine + Auto-Unlock)
// ============================================================

let audioCtx = null;
let alertInterval = null;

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
    playOrderSound();
}

function playBeep(ctx, startTime, freq, duration, volume) {
    try {
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = "triangle"; // Rich kitchen bell tone
        osc.frequency.setValueAtTime(freq, startTime);
        gain.gain.setValueAtTime(volume, startTime);
        gain.gain.exponentialRampToValueAtTime(0.0001, startTime + duration);
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start(startTime);
        osc.stop(startTime + duration);
    } catch (_) {}
}

function playOrderSound() {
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
        console.warn("playOrderSound:", err);
    }
}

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


// ============================================================
// BROWSER NOTIFICATION
// ============================================================

function showBrowserNotification(order) {
    if (!("Notification" in window)) return;
    if (Notification.permission !== "granted") return;
    const code = order.order_code || order.firebaseKey;
    new Notification("🍽️ New Cravingo Order!", {
        body: "Order " + code + " • ₹" + (order.total_amount || 0),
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
// ============================================================
// MENU QUICK-TOGGLE — reads from localStorage / Cravingo Menu
// ============================================================

let menuItemsMap = {};

function initQuickMenu() {
    let saved = [];
    try {
        saved = JSON.parse(localStorage.getItem('cravingo_menu_items') || localStorage.getItem('restaurantMenu') || '[]');
    } catch(_) { saved = []; }

    if (!saved || !saved.length) {
        saved = [
            { id: "1", name: "Farmhouse Deluxe Pizza", price: 349, available: true },
            { id: "2", name: "Paneer Butter Masala", price: 289, available: true },
            { id: "3", name: "Crispy Veg Supreme Burger", price: 149, available: true },
            { id: "4", name: "Hyderabadi Dum Biryani", price: 319, available: true },
            { id: "5", name: "Cheesy Garlic Bread", price: 179, available: true }
        ];
    }

    menuItemsMap = {};
    saved.forEach(it => {
        const id = String(it.id || it.name);
        menuItemsMap[id] = { id, ...it };
    });
    renderMenuItems();
}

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

function toggleItemStock(dishId) {
    if (!dishId || !menuItemsMap[dishId]) return;

    const newAvail = menuItemsMap[dishId].available === false;
    menuItemsMap[dishId].available = newAvail;

    renderMenuItems();

    try {
        const list = Object.values(menuItemsMap);
        localStorage.setItem('cravingo_menu_items', JSON.stringify(list));
        localStorage.setItem('restaurantMenu', JSON.stringify(list));

        // Sync to Supabase & backend
        fetch('php/save_menu_item.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(menuItemsMap[dishId])
        }).catch(() => {});
    } catch (_) {}
}

window.toggleItemStock = toggleItemStock;
initQuickMenu();


// ============================================================
// INITIALIZE
// ============================================================

if ("Notification" in window && Notification.permission === "default") {
    Notification.requestPermission();
}

</script>
</body>
</html>
