<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Cravingo Bite Rush</title>
    <link rel="stylesheet" href="zomato-common.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        body { background-color: #f8fafc; color: #1c1c1c; min-height: 100vh; }

        .zomato-header {
            background: #ffffff; border-bottom: 1px solid #e8e8e8;
            padding: 0 40px; height: 72px;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .zomato-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .logo-badge {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, #e23744, #ff5252);
            border-radius: 10px; display: flex; align-items: center;
            justify-content: center; font-size: 22px; color: #fff;
        }
        .logo-text .brand-name { font-size: 22px; font-weight: 900; color: #e23744; letter-spacing: -0.5px; display: block; line-height: 1; }
        .logo-text .brand-tag  { font-size: 10px; font-weight: 700; color: #696969; letter-spacing: 2px; text-transform: uppercase; display: block; margin-top: 3px; }
        .header-right { display: flex; align-items: center; gap: 16px; }
        .header-link {
            color: #333333; text-decoration: none; font-size: 14px; font-weight: 600;
            padding: 8px 14px; border-radius: 8px; transition: 0.2s;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .header-link:hover { color: #e23744; background: #fff5f5; }
        .btn-logout {
            background: #e23744; color: #ffffff !important;
            padding: 9px 20px; border-radius: 10px; font-weight: 700; font-size: 14px;
            text-decoration: none; border: none; cursor: pointer; transition: 0.2s;
        }
        .btn-logout:hover { background: #c0392b; }

        .account-wrap { max-width: 1100px; margin: 35px auto 80px; padding: 0 30px; }

        .profile-header-card {
            background: #ffffff; border: 1px solid #e8e8e8; border-radius: 20px;
            padding: 35px 40px; display: flex; align-items: center;
            justify-content: space-between; gap: 25px; margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05); flex-wrap: wrap;
        }
        .profile-user-left { display: flex; align-items: center; gap: 22px; }
        .profile-avatar {
            width: 75px; height: 75px; border-radius: 50%;
            background: linear-gradient(135deg, #e23744, #ff5252);
            color: #ffffff; display: flex; align-items: center; justify-content: center;
            font-size: 32px; font-weight: 900; box-shadow: 0 6px 18px rgba(226,55,68,0.35); flex-shrink: 0;
        }
        .profile-details h2 { font-size: 26px; font-weight: 900; color: #1c1c1c; margin-bottom: 4px; }
        .profile-details p  { color: #696969; font-size: 14px; font-weight: 500; }
        .profile-member-badge {
            background: #fff5f5; border: 1px solid rgba(226,55,68,0.2);
            color: #e23744; padding: 8px 18px; border-radius: 50px;
            font-size: 13px; font-weight: 800;
        }

        .account-nav-tabs {
            display: flex; gap: 12px; margin-bottom: 25px;
            border-bottom: 1px solid #e8e8e8; padding-bottom: 15px; overflow-x: auto;
        }
        .tab-btn {
            background: #ffffff; border: 1.5px solid #e8e8e8; color: #444444;
            padding: 11px 24px; border-radius: 50px; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: 0.2s; white-space: nowrap;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .tab-btn.active, .tab-btn:hover {
            background: #e23744; color: #ffffff; border-color: #e23744;
            box-shadow: 0 4px 14px rgba(226,55,68,0.3);
        }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }

        .order-history-card {
            background: #ffffff; border: 1px solid #e8e8e8; border-radius: 16px;
            padding: 24px 28px; margin-bottom: 18px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 18px; transition: 0.2s;
        }
        .order-history-card:hover { border-color: #fca5a5; box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
        .order-main-info h4 { font-size: 18px; font-weight: 800; color: #1c1c1c; margin-bottom: 6px; }
        .order-items-text  { font-size: 14px; color: #555555; line-height: 1.5; margin-bottom: 6px; }
        .order-meta-info   { font-size: 12px; color: #888888; font-weight: 600; }
        .order-meta-info strong { color: #e23744; }

        .badge-status {
            padding: 6px 16px; border-radius: 50px; font-size: 12px;
            font-weight: 800; text-transform: uppercase; display: inline-block;
        }
        .status-done    { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .status-placed  { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
        .status-active  { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
        .status-cancel  { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

        .empty-state-box {
            background: #ffffff; border: 1px solid #e8e8e8; border-radius: 20px;
            padding: 60px 20px; text-align: center; color: #696969;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }
        .empty-state-box .icon { font-size: 55px; margin-bottom: 14px; }
        .empty-state-box h3    { font-size: 20px; font-weight: 800; color: #1c1c1c; margin-bottom: 6px; }
        .btn-primary-action {
            background: linear-gradient(135deg, #e23744, #ff5252); color: #ffffff;
            border: none; padding: 12px 28px; border-radius: 10px;
            font-size: 14px; font-weight: 800; cursor: pointer; margin-top: 18px;
            text-decoration: none; display: inline-block;
            box-shadow: 0 4px 14px rgba(226,55,68,0.35);
        }

        @media (max-width: 768px) {
            .profile-header-card { flex-direction: column; align-items: flex-start; }
            .order-history-card  { flex-direction: column; align-items: flex-start; }
            .zomato-header { padding: 0 20px; }
            .account-wrap  { padding: 0 20px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="zomato-header">
    <a href="cravingo-index.php" class="zomato-logo">
        <div class="logo-badge">&#127869;</div>
        <div class="logo-text">
            <span class="brand-name">CRAVINGO</span>
            <span class="brand-tag">My Account</span>
        </div>
    </a>
    <div class="header-right">
        <a href="cravingo-index.php" class="header-link">&#127968; Home</a>
        <a href="cravingo-order.php" class="header-link">&#127829; Order Food</a>
        <a href="cravingo-dining.php" class="header-link">&#127869; Dining</a>
        <a href="hotel book/index.php" class="header-link">&#127976; Hotel Booking</a>
        <button onclick="logout()" class="btn-logout">Logout &#128682;</button>
    </div>
</nav>

<div class="account-wrap">

    <!-- PROFILE CARD -->
    <div class="profile-header-card">
        <div class="profile-user-left">
            <div class="profile-avatar" id="avatarPic">R</div>
            <div class="profile-details">
                <h2 id="userNameDisplay">Loading...</h2>
                <p id="userEmailDisplay">Loading details...</p>
            </div>
        </div>
        <div class="profile-member-badge">&#11088; Verified Foodie Member</div>
    </div>

    <!-- TABS -->
    <div class="account-nav-tabs">
        <button class="tab-btn active" onclick="switchTab('orders', this)">&#127829; Food Orders</button>
        <button class="tab-btn" onclick="switchTab('dining', this)">&#127869; Table Reservations</button>
        <button class="tab-btn" onclick="switchTab('nightlife', this)">&#127864; Nightlife &amp; Clubs</button>
    </div>

    <!-- TAB 1: FOOD ORDERS -->
    <div id="orders" class="tab-pane active">
        <div id="ordersList"></div>
    </div>

    <!-- TAB 2: DINING -->
    <div id="dining" class="tab-pane">
        <div id="diningList"></div>
    </div>

    <!-- TAB 3: NIGHTLIFE -->
    <div id="nightlife" class="tab-pane">
        <div id="nightlifeList"></div>
    </div>

</div>

<footer style="text-align:center;padding:20px;color:#696969;font-size:13px;">
    &copy; 2026 Cravingo Bite Rush Ltd. Customer Account &amp; Order History.
</footer>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
    import { getAuth, signOut } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-auth.js";

    const firebaseConfig = {
        apiKey: "AIzaSyAbUbJpFJ6rnyLqqnsmNcXFxk7AC0B1YRg",
        authDomain: "food-delivery-tracking-bbcd3.firebaseapp.com",
        databaseURL: "https://food-delivery-tracking-bbcd3-default-rtdb.asia-southeast1.firebasedatabase.app",
        projectId: "food-delivery-tracking-bbcd3",
        storageBucket: "food-delivery-tracking-bbcd3.firebasestorage.app",
        messagingSenderId: "650295728412",
        appId: "1:650295728412:web:62f087fb44e202f0c502d9",
    };

    const app  = initializeApp(firebaseConfig);
    const auth = getAuth(app);

    window.switchTab = function(id, btn) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(id).classList.add('active');
        btn.classList.add('active');
    };

    window.logout = async function() {
        try { await signOut(auth); } catch(e) {}
        await fetch('../php/logout.php', { credentials: 'include' });
        window.location.href = 'cravingo-login.php';
    };

    async function initAccount() {
        // PHP session se user lo - no localStorage
        let sessionRes;
        try {
            const r = await fetch('../php/get_session_user.php', { credentials: 'include' });
            sessionRes = await r.json();
        } catch(e) {
            window.location.href = 'cravingo-login.php';
            return;
        }

        if (!sessionRes.success) {
            window.location.href = 'cravingo-login.php';
            return;
        }

        const user      = sessionRes.user;
        const userName  = user.name  || 'Food Explorer';
        const userEmail = user.email || '';
        const userPhone = user.phone || '';

        document.getElementById('userNameDisplay').textContent  = userName;
        document.getElementById('userEmailDisplay').textContent = userEmail + (userPhone ? ' • ' + userPhone : '');
        document.getElementById('avatarPic').textContent        = userName[0].toUpperCase();

        // 1. FOOD ORDERS - PHP backend -> Firestore
        const ordersList = document.getElementById('ordersList');
        ordersList.innerHTML = '<div style="text-align:center;padding:30px;color:#999;">Loading your orders...</div>';

        async function loadOrders() {
            try {
                const qs  = userPhone
                    ? 'phone=' + encodeURIComponent(userPhone)
                    : 'user_id=' + encodeURIComponent(user.id || '');
                const r   = await fetch('../php/get_user_orders_firestore.php?' + qs, { credentials: 'include' });
                const res = await r.json();

                if (!res.success || !res.orders || res.orders.length === 0) {
                    ordersList.innerHTML = `
                        <div class="empty-state-box">
                            <div class="icon">&#127828;</div>
                            <h3>No past food orders yet</h3>
                            <p>Craving something yummy? Order from 500+ restaurants.</p>
                        </div>`;
                    return;
                }

                const statusMap = {
                    'pending':        'Pending',
                    'hotel_accepted': 'Accepted',
                    'preparing':      'Preparing',
                    'ready':          'Out for Delivery',
                    'picked_up':      'On The Way',
                    'delivered':      'Delivered',
                    'cancelled':      'Cancelled',
                    'rejected':       'Rejected',
                };

                const statusClass = {
                    'pending':        'status-placed',
                    'hotel_accepted': 'status-active',
                    'preparing':      'status-active',
                    'ready':          'status-active',
                    'picked_up':      'status-active',
                    'delivered':      'status-done',
                    'cancelled':      'status-cancel',
                    'rejected':       'status-cancel',
                };

                ordersList.innerHTML = res.orders.map(o => {
                    const items    = Array.isArray(o.items) ? o.items : [];
                    const itemsStr = items.map(i => (i.quantity || 1) + 'x ' + (i.item_name || i.name || 'Item')).join(', ');
                    const status   = o.status || 'pending';
                    const isDone   = status === 'delivered';
                    const label    = statusMap[status] || status;
                    const badgeCls = statusClass[status] || 'status-placed';
                    const total    = parseFloat(o.total_amount || 0).toFixed(0);
                    return `
                        <div class="order-history-card">
                            <div class="order-main-info">
                                <h4>${o.restaurant_name || 'Restaurant'}</h4>
                                <div class="order-items-text">${itemsStr || 'Order Items'}</div>
                                <div class="order-meta-info">
                                    Order ID: <strong>#${o.order_code}</strong> &bull;
                                    Total: <strong>Rs.${total}</strong> &bull;
                                    ${o.delivery_address || 'Home Delivery'}
                                </div>
                            </div>
                            <div style="text-align:right;">
                                <span class="badge-status ${badgeCls}">${label}</span>
                                <div style="margin-top:10px;">
                                    <a href="cravingo-order.php"
                                       style="padding:4px 10px;border:1px solid #e23744;color:#e23744;border-radius:6px;font-size:12px;text-decoration:none;font-weight:700;">
                                        + Reorder
                                    </a>
                                </div>
                            </div>
                        </div>`;
                }).join('');

            } catch(err) {
                ordersList.innerHTML = '<div style="text-align:center;padding:20px;color:#e23744;">Orders load nahi ho sake. XAMPP chal raha hai?</div>';
            }
        }

        loadOrders();

        // 2. DINING RESERVATIONS
        const diningList = document.getElementById('diningList');
        diningList.innerHTML = '<div style="text-align:center;padding:30px;color:#999;">Loading reservations...</div>';

        try {
            const qs2 = userPhone
                ? 'phone=' + encodeURIComponent(userPhone)
                : 'user_id=' + encodeURIComponent(user.id || '');
            const r2   = await fetch('../php/get_dining_bookings.php?' + qs2, { credentials: 'include' });
            const res2 = await r2.json();
            const tables = (res2.success && res2.bookings) ? res2.bookings : [];

            if (tables.length === 0) {
                diningList.innerHTML = `
                    <div class="empty-state-box">
                        <div class="icon">&#127869;</div>
                        <h3>No table reservations yet</h3>
                        <p>Book instant VIP tables at top dining spots.</p>
                        <a href="cravingo-dining.php" class="btn-primary-action">Book a Table</a>
                    </div>`;
            } else {
                diningList.innerHTML = tables.map(t => `
                    <div class="order-history-card">
                        <div class="order-main-info">
                            <h4>${t.restaurant_name || t.restaurant || 'Dining Restaurant'}</h4>
                            <div class="order-items-text">Date: <strong>${t.booking_date || t.date || 'Today'}</strong> &bull; Time: <strong>${t.booking_time || t.time || 'Dinner'}</strong> &bull; Guests: <strong>${t.guests || '2'}</strong></div>
                            <div class="order-meta-info">${t.booking_code ? 'Booking Code: #' + t.booking_code : 'VIP Dine-in'}</div>
                        </div>
                        <div><span class="badge-status status-done">Confirmed</span></div>
                    </div>`).join('');
            }
        } catch(e) {
            diningList.innerHTML = `
                <div class="empty-state-box">
                    <div class="icon">&#127869;</div>
                    <h3>No table reservations yet</h3>
                    <p>Book instant VIP tables at top dining spots.</p>
                    <a href="cravingo-dining.php" class="btn-primary-action">Book a Table</a>
                </div>`;
        }

        // 3. NIGHTLIFE
        const nightlifeList = document.getElementById('nightlifeList');
        nightlifeList.innerHTML = `
            <div class="empty-state-box">
                <div class="icon">&#127864;</div>
                <h3>No nightlife bookings</h3>
                <p>Discover rooftop clubs, DJ party passes, and microbreweries.</p>
                <a href="bar/index.php" class="btn-primary-action">Explore Nightlife</a>
            </div>`;
    }

    document.addEventListener('DOMContentLoaded', initAccount);
</script>

</body>
</html>
