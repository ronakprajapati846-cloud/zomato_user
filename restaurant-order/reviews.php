<?php
require_once __DIR__ . '/../php/supabase_config.php';
/*
|--------------------------------------------------------------------------
| CRAVINGO RESTAURANT PARTNER — CUSTOMER REVIEWS & RATINGS
|--------------------------------------------------------------------------
| Displays live customer feedback, food & delivery ratings, and dish reviews.
| Restaurant partners can view stats, filter reviews, and reply to customers.
|--------------------------------------------------------------------------
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Reviews & Ratings — Cravingo Partner</title>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../zomato-common.css">

<style>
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

button,input,select,textarea{font:inherit}

/* TOPBAR */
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
}

.logo-text{
    font-size:17px;font-weight:900;
    background:linear-gradient(135deg,var(--primary),var(--primary2));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    background-clip:text;
    letter-spacing:-.4px;
}

.logo-sub{font-size:11px;color:var(--muted);font-weight:600;margin-top:1px}

.divider-v{width:1px;height:28px;background:var(--border)}

.rest-name-display{
    font-size:13.5px;
    font-weight:750;
    color:var(--text);
    padding:6px 14px;
    background:var(--panel2);
    border-radius:8px;
    border:1px solid var(--border);
}

.topbar-right{
    display:flex;
    align-items:center;
    gap:16px;
}

.status-toggle-wrap{
    display:flex;
    align-items:center;
    gap:8px;
    background:var(--panel2);
    border:1px solid var(--border);
    border-radius:50px;
    padding:6px 14px;
    font-size:12.5px;
    font-weight:700;
}

.toggle-switch{
    width:42px;height:24px;
    border-radius:50px;
    background:#10B981;
    position:relative;
    cursor:pointer;
    border:none;
    outline:none;
    transition:background .25s ease;
}

.toggle-ball{
    width:18px;height:18px;
    background:#FFFFFF;
    border-radius:50%;
    position:absolute;
    top:3px;left:21px;
    transition:left .25s ease;
    box-shadow:0 1px 4px rgba(0,0,0,.25);
}

.notif-btn{
    width:38px;height:38px;
    border-radius:10px;
    background:var(--panel2);
    border:1px solid var(--border);
    cursor:pointer;
    display:grid;place-items:center;
    font-size:16px;
    transition:background .2s;
}

.notif-btn:hover{background:#E2E8F0}

.logout-link{
    padding:8px 16px;
    border-radius:8px;
    border:1px solid rgba(255,64,87,.3);
    color:var(--primary);
    text-decoration:none;
    font-size:13px;
    font-weight:700;
    transition:all .2s;
}

.logout-link:hover{background:var(--primary);color:#FFF}

/* LAYOUT */
.layout{
    display:flex;
    min-height:calc(100vh - 68px);
}

/* SIDEBAR */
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
    font-size:13.5px;
    font-weight:700;
    border-left:3px solid transparent;
    transition:all .15s ease;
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
    font-weight:800;
}

.sidebar-spacer{flex:1}

/* CONTENT */
.content{
    flex:1;
    padding:28px 36px;
    overflow-y:auto;
    max-width:1440px;
}

.page-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:24px;
    flex-wrap:wrap;
    gap:16px;
}

.page-title{font-size:24px;font-weight:900;letter-spacing:-.5px;color:var(--text)}
.page-sub{font-size:13px;color:var(--muted);margin-top:4px}

.btn-refresh{
    display:inline-flex;
    align-items:center;
    gap:8px;
    background:#FFF;
    border:1px solid var(--border);
    padding:9px 18px;
    border-radius:10px;
    font-size:13px;
    font-weight:750;
    color:var(--text);
    cursor:pointer;
    box-shadow:var(--shadow-sm);
    transition:all .2s;
}

.btn-refresh:hover{background:#F1F5F9;border-color:#CBD5E1}

/* STATS OVERVIEW CARDS */
.stats-container{
    display:grid;
    grid-template-columns:300px 1fr 1fr;
    gap:20px;
    margin-bottom:28px;
}

@media(max-width:1100px){
    .stats-container{grid-template-columns:1fr;gap:16px;}
}

.rating-hero-card{
    background:#FFFFFF;
    border:1px solid var(--border);
    border-radius:var(--radius-lg);
    padding:24px;
    box-shadow:var(--shadow-sm);
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
    position:relative;
    overflow:hidden;
}

.rating-hero-card::before{
    content:'';
    position:absolute;
    top:0;left:0;right:0;height:4px;
    background:linear-gradient(90deg,#F59E0B,#FCD34D);
}

.big-score{
    font-size:52px;
    font-weight:900;
    color:#D97706;
    line-height:1;
    margin-bottom:8px;
    letter-spacing:-1px;
}

.stars-display{
    color:#F59E0B;
    font-size:20px;
    letter-spacing:3px;
    margin-bottom:8px;
}

.review-hero-sub{
    font-size:13px;
    color:var(--muted);
    font-weight:600;
}

.breakdown-card{
    background:#FFFFFF;
    border:1px solid var(--border);
    border-radius:var(--radius-lg);
    padding:22px 26px;
    box-shadow:var(--shadow-sm);
}

.breakdown-title{
    font-size:14px;
    font-weight:800;
    margin-bottom:14px;
    color:var(--text);
}

.bar-row{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:9px;
    font-size:12px;
    font-weight:700;
}

.bar-label{width:55px;color:var(--muted);text-align:right;}

.bar-track{
    flex:1;
    height:9px;
    background:#F1F5F9;
    border-radius:10px;
    overflow:hidden;
    position:relative;
}

.bar-fill{
    height:100%;
    background:#F59E0B;
    border-radius:10px;
    transition:width .4s ease;
}

.bar-count{width:32px;text-align:left;color:var(--muted)}

.metric-card{
    background:#FFFFFF;
    border:1px solid var(--border);
    border-radius:var(--radius-lg);
    padding:22px 26px;
    box-shadow:var(--shadow-sm);
    display:flex;
    flex-direction:column;
    justify-content:space-around;
}

.metric-item{
    display:flex;
    align-items:center;
    gap:16px;
    padding:10px 0;
}

.metric-item:not(:last-child){border-bottom:1px solid var(--border);}

.metric-icon{
    width:46px;height:46px;
    border-radius:12px;
    display:grid;place-items:center;
    font-size:22px;
    background:#F8FAFC;
}

.metric-val{font-size:20px;font-weight:900;color:var(--text)}
.metric-lbl{font-size:12px;color:var(--muted);font-weight:600;margin-top:2px}

/* FILTER BAR */
.filter-bar{
    background:#FFFFFF;
    border:1px solid var(--border);
    border-radius:var(--radius);
    padding:14px 20px;
    margin-bottom:24px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    flex-wrap:wrap;
    box-shadow:var(--shadow-sm);
}

.filter-pills{
    display:flex;
    gap:8px;
    flex-wrap:wrap;
}

.filter-btn{
    padding:7px 16px;
    border-radius:30px;
    border:1px solid var(--border);
    background:#F8FAFC;
    color:var(--muted);
    font-size:12.5px;
    font-weight:750;
    cursor:pointer;
    transition:all .2s;
}

.filter-btn:hover{background:#F1F5F9;color:var(--text)}

.filter-btn.active{
    background:#FF4057;
    color:#FFF;
    border-color:#FF4057;
}

.search-box{
    position:relative;
    min-width:260px;
}

.search-box input{
    width:100%;
    padding:8px 14px 8px 36px;
    border-radius:8px;
    border:1px solid var(--border);
    font-size:13px;
    background:#F8FAFC;
    outline:none;
}

.search-box input:focus{border-color:var(--primary);background:#FFF}

.search-box::before{
    content:'🔍';
    position:absolute;
    left:12px;top:50%;
    transform:translateY(-50%);
    font-size:13px;
    opacity:.5;
}

/* REVIEWS LIST */
.reviews-grid{
    display:flex;
    flex-direction:column;
    gap:16px;
}

.review-card{
    background:#FFFFFF;
    border:1px solid var(--border);
    border-radius:var(--radius-lg);
    padding:22px 24px;
    box-shadow:var(--shadow-sm);
    transition:transform .15s,box-shadow .15s;
}

.review-card:hover{
    box-shadow:var(--shadow);
    transform:translateY(-1px);
}

.rev-header{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    margin-bottom:12px;
    flex-wrap:wrap;
    gap:10px;
}

.cust-info{
    display:flex;
    align-items:center;
    gap:12px;
}

.avatar{
    width:44px;height:44px;
    border-radius:50%;
    background:linear-gradient(135deg,#FF4057,#FF6B7A);
    color:#FFF;
    display:grid;place-items:center;
    font-weight:800;
    font-size:17px;
}

.cust-name{font-size:15px;font-weight:800;color:var(--text)}
.rev-date{font-size:12px;color:var(--muted);font-weight:600;margin-top:2px}

.rating-badge{
    display:inline-flex;
    align-items:center;
    gap:6px;
    background:#FEF3C7;
    color:#B45309;
    padding:6px 14px;
    border-radius:30px;
    font-weight:800;
    font-size:13px;
}

.rating-stars{color:#F59E0B;letter-spacing:1px}

.order-meta-row{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:12px;
    color:var(--muted);
    font-weight:600;
    margin-bottom:12px;
    flex-wrap:wrap;
}

.meta-pill{
    background:var(--panel2);
    border:1px solid var(--border);
    border-radius:6px;
    padding:4px 10px;
    font-weight:700;
    color:var(--text);
}

.meta-pill.order-code{
    color:var(--primary);
    background:#FFF5F6;
    border-color:rgba(255,64,87,.2);
}

.rev-title{
    font-size:15px;
    font-weight:800;
    color:var(--text);
    margin-bottom:6px;
}

.rev-comment{
    font-size:13.5px;
    color:#334155;
    line-height:1.55;
    margin-bottom:14px;
}

.rev-tags{
    display:flex;
    gap:8px;
    flex-wrap:wrap;
    margin-bottom:14px;
}

.rev-tag{
    background:#F1F5F9;
    color:#475569;
    font-size:11.5px;
    font-weight:700;
    padding:4px 10px;
    border-radius:6px;
}

/* RESTAURANT REPLY BUBBLE */
.reply-bubble{
    background:#F8FAFC;
    border-left:3px solid var(--primary);
    border-radius:8px;
    padding:12px 16px;
    margin-top:12px;
}

.reply-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    font-size:12px;
    font-weight:800;
    color:var(--primary);
    margin-bottom:4px;
}

.reply-date{font-size:11px;color:var(--muted);font-weight:600}

.reply-text{
    font-size:13px;
    color:#1E293B;
    line-height:1.5;
}

.reply-btn-action{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:6px 14px;
    border:1px solid var(--border);
    border-radius:8px;
    background:#FFF;
    font-size:12px;
    font-weight:750;
    color:var(--text);
    cursor:pointer;
    margin-top:10px;
    transition:all .15s;
}

.reply-btn-action:hover{
    background:#FFF5F6;
    color:var(--primary);
    border-color:rgba(255,64,87,.3);
}

/* EMPTY STATE */
.empty-state{
    background:#FFFFFF;
    border:2px dashed var(--border);
    border-radius:var(--radius-lg);
    padding:60px 20px;
    text-align:center;
    color:var(--muted);
}

.empty-icon{font-size:48px;margin-bottom:12px}
.empty-title{font-size:18px;font-weight:800;color:var(--text);margin-bottom:6px}
.empty-desc{font-size:13px}

/* REPLY MODAL */
.modal-overlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(15,23,42,.6);
    backdrop-filter:blur(4px);
    z-index:999;
    align-items:center;
    justify-content:center;
    padding:20px;
}

.modal-box{
    background:#FFFFFF;
    border-radius:16px;
    width:100%;
    max-width:520px;
    padding:28px;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
}

.modal-title{font-size:18px;font-weight:900;margin-bottom:8px;color:var(--text)}
.modal-sub{font-size:13px;color:var(--muted);margin-bottom:18px}

.reply-textarea{
    width:100%;
    height:120px;
    padding:12px 14px;
    border-radius:10px;
    border:1.5px solid var(--border);
    font-size:13.5px;
    outline:none;
    resize:none;
    background:#F8FAFC;
    margin-bottom:18px;
}

.reply-textarea:focus{border-color:var(--primary);background:#FFF}

.modal-actions{
    display:flex;
    justify-content:flex-end;
    gap:12px;
}

.btn-secondary{
    padding:10px 18px;
    border-radius:8px;
    border:1px solid var(--border);
    background:#FFF;
    font-weight:750;
    cursor:pointer;
}

.btn-primary{
    padding:10px 22px;
    border-radius:8px;
    border:none;
    background:#FF4057;
    color:#FFF;
    font-weight:800;
    cursor:pointer;
    box-shadow:0 4px 12px rgba(255,64,87,.3);
}

.btn-primary:hover{background:#FF2540}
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
        <div class="status-toggle-wrap">
            <span id="restStatus">🟢 Accepting Orders</span>
            <button id="restToggleSwitch" class="toggle-switch" aria-label="Toggle restaurant status">
                <div id="restToggleBall" class="toggle-ball"></div>
            </button>
        </div>
        <button class="notif-btn" title="Notifications">🔔</button>
        <a href="#" class="logout-link" onclick="sessionStorage.removeItem('restaurant_bypass');sessionStorage.removeItem('restaurant_uid');window.location.replace('index.php');return false;">Logout</a>
    </div>
</div>

<!-- MAIN LAYOUT -->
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
        <a href="reviews.php" class="active">
            <span class="nav-icon">⭐</span>
            Reviews &amp; Ratings
        </a>

        <div class="sidebar-spacer"></div>

        <a href="index.php" style="color:var(--primary);margin-top:8px;">
            <span class="nav-icon">🚪</span>
            Logout
        </a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">

        <div class="page-header">
            <div>
                <h1 class="page-title">Customer Feedback &amp; Ratings</h1>
                <p class="page-sub">Monitor customer food reviews, delivery feedback, and reply directly to your guests.</p>
            </div>
            <button class="btn-refresh" onclick="loadReviews(true)">
                <span>🔄</span> Refresh Feedback
            </button>
        </div>

        <!-- STATS OVERVIEW -->
        <div class="stats-container">

            <!-- Card 1: Score -->
            <div class="rating-hero-card">
                <div class="big-score" id="heroScore">4.9</div>
                <div class="stars-display" id="heroStars">★★★★★</div>
                <div class="review-hero-sub" id="heroCountText">Based on 3 customer reviews</div>
            </div>

            <!-- Card 2: Star Breakdown -->
            <div class="breakdown-card">
                <div class="breakdown-title">Rating Breakdown</div>
                <div id="starBars">
                    <div class="bar-row">
                        <span class="bar-label">5 Star</span>
                        <div class="bar-track"><div class="bar-fill" id="bar5" style="width:0%"></div></div>
                        <span class="bar-count" id="cnt5">0</span>
                    </div>
                    <div class="bar-row">
                        <span class="bar-label">4 Star</span>
                        <div class="bar-track"><div class="bar-fill" id="bar4" style="width:0%"></div></div>
                        <span class="bar-count" id="cnt4">0</span>
                    </div>
                    <div class="bar-row">
                        <span class="bar-label">3 Star</span>
                        <div class="bar-track"><div class="bar-fill" id="bar3" style="width:0%"></div></div>
                        <span class="bar-count" id="cnt3">0</span>
                    </div>
                    <div class="bar-row">
                        <span class="bar-label">2 Star</span>
                        <div class="bar-track"><div class="bar-fill" id="bar2" style="width:0%"></div></div>
                        <span class="bar-count" id="cnt2">0</span>
                    </div>
                    <div class="bar-row">
                        <span class="bar-label">1 Star</span>
                        <div class="bar-track"><div class="bar-fill" id="bar1" style="width:0%"></div></div>
                        <span class="bar-count" id="cnt1">0</span>
                    </div>
                </div>
            </div>

            <!-- Card 3: Metrics Highlights -->
            <div class="metric-card">
                <div class="metric-item">
                    <div class="metric-icon">👍</div>
                    <div>
                        <div class="metric-val" id="metricPositive">100%</div>
                        <div class="metric-lbl">Positive Feedback (4★ &amp; 5★)</div>
                    </div>
                </div>
                <div class="metric-item">
                    <div class="metric-icon">🛵</div>
                    <div>
                        <div class="metric-val" id="metricDelivery">4.8 ★</div>
                        <div class="metric-lbl">Avg Delivery Partner Rating</div>
                    </div>
                </div>
                <div class="metric-item">
                    <div class="metric-icon">💬</div>
                    <div>
                        <div class="metric-val" id="metricReplied">2</div>
                        <div class="metric-lbl">Reviews Replied By Restaurant</div>
                    </div>
                </div>
            </div>

        </div>

        <!-- FILTER BAR -->
        <div class="filter-bar">
            <div class="filter-pills">
                <button class="filter-btn active" data-rating="all" onclick="setRatingFilter('all')">All Reviews</button>
                <button class="filter-btn" data-rating="5" onclick="setRatingFilter(5)">⭐⭐⭐⭐⭐ 5 Star</button>
                <button class="filter-btn" data-rating="4" onclick="setRatingFilter(4)">⭐⭐⭐⭐ 4 Star</button>
                <button class="filter-btn" data-rating="3" onclick="setRatingFilter(3)">⭐⭐⭐ 3 Star</button>
                <button class="filter-btn" data-rating="critical" onclick="setRatingFilter('critical')">Critical (1-2★)</button>
            </div>
            <div class="search-box">
                <input type="text" id="reviewSearch" placeholder="Search customer, order ID, dish..." oninput="handleSearch()">
            </div>
        </div>

        <!-- REVIEWS CONTAINER -->
        <div class="reviews-grid" id="reviewsGrid">
            <div class="empty-state">
                <div class="empty-icon">⏳</div>
                <div class="empty-title">Loading reviews...</div>
            </div>
        </div>

    </div><!-- /content -->
</div><!-- /layout -->

<!-- REPLY MODAL -->
<div class="modal-overlay" id="replyModal">
    <div class="modal-box">
        <h3 class="modal-title">Reply to Customer Feedback</h3>
        <p class="modal-sub" id="modalSub">Write a thank-you note or resolve customer concerns.</p>
        <textarea id="replyInput" class="reply-textarea" placeholder="e.g. Thank you so much for the feedback! We are thrilled you enjoyed the food. ❤️"></textarea>
        <div class="modal-actions">
            <button class="btn-secondary" onclick="closeReplyModal()">Cancel</button>
            <button class="btn-primary" id="sendReplyBtn" onclick="submitReply()">Send Reply</button>
        </div>
    </div>
</div>

<script>
// ── RESTAURANT IDENTIFIER ──────────────────────────────────
const RESTAURANT_NAME =
    sessionStorage.getItem("restaurant_name") ||
    localStorage.getItem("restaurant_name") ||
    "Pizza Palace";

const restNameEl = document.getElementById("restNameDisplay");
if (restNameEl) restNameEl.textContent = "🏪 " + RESTAURANT_NAME;

// ── STATE ──────────────────────────────────────────────────
let allReviewsData = [];
let currentFilter = 'all';
let currentSearchTerm = '';
let activeReplyReviewId = null;

// ── RENDER STARS ───────────────────────────────────────────
function getStarsHtml(rating) {
    const r = Math.round(rating || 5);
    return '★'.repeat(r) + '☆'.repeat(Math.max(0, 5 - r));
}

// ── LOAD REVIEWS ───────────────────────────────────────────
async function loadReviews(isManual = false) {
    const grid = document.getElementById('reviewsGrid');
    if (isManual) {
        grid.style.opacity = '0.6';
    }

    try {
        const url = `php/get_reviews.php?restaurant_name=${encodeURIComponent(RESTAURANT_NAME)}`;
        const res = await fetch(url);
        const data = await res.json();

        if (data.success) {
            allReviewsData = data.reviews || [];
            updateMetrics(data.metrics || {});
            renderReviewsList();
        } else {
            grid.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">⚠️</div>
                    <div class="empty-title">Could not load reviews</div>
                    <div class="empty-desc">${data.error || 'Server error'}</div>
                </div>`;
        }
    } catch(err) {
        console.error('Error loading reviews:', err);
        grid.innerHTML = `
            <div class="empty-state">
                <div class="empty-icon">⚠️</div>
                <div class="empty-title">Unable to connect to server</div>
                <div class="empty-desc">Check your connection or XAMPP status.</div>
            </div>`;
    } finally {
        grid.style.opacity = '1';
    }
}

// ── UPDATE METRICS ─────────────────────────────────────────
function updateMetrics(metrics) {
    const total = metrics.total_reviews || allReviewsData.length;
    const avg = metrics.average_rating ? Number(metrics.average_rating).toFixed(1) : '5.0';
    const counts = metrics.star_counts || {5:0,4:0,3:0,2:0,1:0};

    document.getElementById('heroScore').textContent = avg;
    document.getElementById('heroStars').textContent = getStarsHtml(Number(avg));
    document.getElementById('heroCountText').textContent = `Based on ${total} customer review${total === 1 ? '' : 's'}`;

    // Bars
    for (let s = 1; s <= 5; s++) {
        const c = counts[s] || 0;
        const pct = total > 0 ? Math.round((c / total) * 100) : 0;
        const barEl = document.getElementById(`bar${s}`);
        const cntEl = document.getElementById(`cnt${s}`);
        if (barEl) barEl.style.width = pct + '%';
        if (cntEl) cntEl.textContent = c;
    }

    // Metric items
    const positivePct = metrics.positive_percentage !== undefined ? metrics.positive_percentage : 100;
    document.getElementById('metricPositive').textContent = positivePct + '%';

    const deliveryAvg = metrics.delivery_avg ? Number(metrics.delivery_avg).toFixed(1) + ' ★' : avg + ' ★';
    document.getElementById('metricDelivery').textContent = deliveryAvg;

    const repliedCount = allReviewsData.filter(r => Boolean(r.restaurant_reply)).length;
    document.getElementById('metricReplied').textContent = repliedCount;
}

// ── FILTER & SEARCH ────────────────────────────────────────
function setRatingFilter(val) {
    currentFilter = val;
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('data-rating') == String(val));
    });
    renderReviewsList();
}

function handleSearch() {
    currentSearchTerm = (document.getElementById('reviewSearch').value || '').toLowerCase().trim();
    renderReviewsList();
}

// ── RENDER REVIEWS ─────────────────────────────────────────
function renderReviewsList() {
    const grid = document.getElementById('reviewsGrid');

    let list = allReviewsData.filter(r => {
        const rating = Number(r.food_rating || r.rating || 5);

        // Rating filter
        if (currentFilter === '5' && rating !== 5) return false;
        if (currentFilter === '4' && rating !== 4) return false;
        if (currentFilter === '3' && rating !== 3) return false;
        if (currentFilter === 'critical' && rating > 2) return false;

        // Search term
        if (currentSearchTerm) {
            const name = (r.customer_name || '').toLowerCase();
            const code = (r.order_code || '').toLowerCase();
            const text = (r.review_text || '').toLowerCase();
            const title = (r.review_title || '').toLowerCase();
            const items = JSON.stringify(r.items || []).toLowerCase();

            const match = name.includes(currentSearchTerm) ||
                          code.includes(currentSearchTerm) ||
                          text.includes(currentSearchTerm) ||
                          title.includes(currentSearchTerm) ||
                          items.includes(currentSearchTerm);
            if (!match) return false;
        }

        return true;
    });

    if (list.length === 0) {
        grid.innerHTML = `
            <div class="empty-state">
                <div class="empty-icon">💬</div>
                <div class="empty-title">No reviews found</div>
                <div class="empty-desc">No customer feedback matching your current filter.</div>
            </div>`;
        return;
    }

    grid.innerHTML = list.map(r => {
        const initial = (r.customer_name || 'C').charAt(0).toUpperCase();
        const rating = Number(r.food_rating || r.rating || 5);
        const delRating = r.delivery_rating ? Number(r.delivery_rating) : null;
        const dateStr = r.created_at ? new Date(r.created_at).toLocaleString('en-IN', {
            dateStyle:'medium', timeStyle:'short'
        }) : 'Recently';

        // Items text
        let itemsStr = '';
        if (Array.isArray(r.items) && r.items.length > 0) {
            itemsStr = r.items.map(i => `${i.quantity || 1}x ${i.item_name || i.name || 'Dish'}`).join(', ');
        }

        const tagsHtml = Array.isArray(r.tags) && r.tags.length > 0
            ? `<div class="rev-tags">${r.tags.map(t => `<span class="rev-tag">🏷️ ${escapeHtml(t)}</span>`).join('')}</div>`
            : '';

        const replyHtml = r.restaurant_reply ? `
            <div class="reply-bubble">
                <div class="reply-header">
                    <span>🏪 Response from ${escapeHtml(r.restaurant_name || RESTAURANT_NAME)}</span>
                    <span class="reply-date">${r.replied_at ? new Date(r.replied_at).toLocaleDateString() : ''}</span>
                </div>
                <div class="reply-text">${escapeHtml(r.restaurant_reply)}</div>
            </div>
            <button class="reply-btn-action" onclick="openReplyModal('${escapeHtml(r.id)}', '${escapeJs(r.customer_name)}', '${escapeJs(r.restaurant_reply || '')}')">
                ✏️ Edit Response
            </button>
        ` : `
            <button class="reply-btn-action" onclick="openReplyModal('${escapeHtml(r.id)}', '${escapeJs(r.customer_name)}', '')">
                💬 Reply to Customer
            </button>
        `;

        return `
        <div class="review-card">
            <div class="rev-header">
                <div class="cust-info">
                    <div class="avatar">${initial}</div>
                    <div>
                        <div class="cust-name">${escapeHtml(r.customer_name || 'Customer')}</div>
                        <div class="rev-date">Reviewed on ${dateStr}</div>
                    </div>
                </div>

                <div class="rating-badge">
                    <span class="rating-stars">${'★'.repeat(rating)}</span>
                    <span>${rating}.0 / 5</span>
                </div>
            </div>

            <div class="order-meta-row">
                <span class="meta-pill order-code">${escapeHtml(r.order_code || 'ORDER')}</span>
                ${itemsStr ? `<span class="meta-pill">🍽️ ${escapeHtml(itemsStr)}</span>` : ''}
                ${r.payment_method ? `<span class="meta-pill" style="background:#ecfdf5;color:#047857;border-color:#a7f3d0;font-weight:750;">💳 ${escapeHtml(r.payment_method)}</span>` : ''}
                ${r.rider_name ? `<span class="meta-pill">🛵 Rider: ${escapeHtml(r.rider_name)}</span>` : ''}
                ${delRating ? `<span class="meta-pill">📦 Delivery: ${delRating}★</span>` : ''}
            </div>

            ${r.review_title ? `<div class="rev-title">${escapeHtml(r.review_title)}</div>` : ''}
            ${r.review_text ? `<div class="rev-comment">“${escapeHtml(r.review_text)}”</div>` : ''}

            ${tagsHtml}
            ${replyHtml}
        </div>`;
    }).join('');
}

// ── REPLY MODAL LOGIC ──────────────────────────────────────
function openReplyModal(reviewId, customerName, currentReply) {
    activeReplyReviewId = reviewId;
    document.getElementById('modalSub').textContent = `Replying to ${customerName || 'Customer'}'s feedback:`;
    document.getElementById('replyInput').value = currentReply || '';
    document.getElementById('replyModal').style.display = 'flex';
}

function closeReplyModal() {
    document.getElementById('replyModal').style.display = 'none';
    activeReplyReviewId = null;
}

async function submitReply() {
    const text = document.getElementById('replyInput').value.trim();
    if (!text) {
        alert('Please enter a reply message.');
        return;
    }

    const btn = document.getElementById('sendReplyBtn');
    btn.disabled = true;
    btn.textContent = 'Sending...';

    try {
        const res = await fetch('php/reply_review.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                review_id: activeReplyReviewId,
                reply: text,
                restaurant_name: RESTAURANT_NAME
            })
        });

        const data = await res.json();
        if (data.success) {
            closeReplyModal();
            loadReviews();
        } else {
            alert(data.error || 'Failed to send reply');
        }
    } catch(err) {
        alert('Could not submit reply. Please try again.');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Send Reply';
    }
}

// ── UTILITIES ──────────────────────────────────────────────
function escapeHtml(s) {
    if (!s) return '';
    return String(s).replace(/[&<>"']/g, m => ({
        '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;'
    })[m]);
}

function escapeJs(s) {
    if (!s) return '';
    return String(s).replace(/['"\\]/g, '\\$&').replace(/\n/g, ' ');
}

// ── INIT ───────────────────────────────────────────────────
loadReviews();
// Auto refresh every 20 seconds
setInterval(() => loadReviews(false), 20000);
</script>
</body>
</html>

