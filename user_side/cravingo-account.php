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
    import { createClient } from 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/+esm';

    const supabase = createClient(
        'https://vjdlktpozthgdxcxytqg.supabase.co',
        'sb_publishable_dC16UwcXBE0FsLYpMjZFRw_BPoXprbD'
    );

    window.switchTab = function(id, btn) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(id).classList.add('active');
        btn.classList.add('active');
    };

    window.logout = async function() {
        try { await supabase.auth.signOut(); } catch(e) {}
        localStorage.removeItem('zomatoLoggedIn');
        await fetch('../php/logout.php', { credentials: 'include' }).catch(() => {});
        window.location.href = 'cravingo-login.php';
    };

    async function initAccount() {
        // 1. Pehle Supabase session check karo (primary auth)
        let user = null;
        let userName = '';
        let userEmail = '';
        let userPhone = '';

        const { data: { session } } = await supabase.auth.getSession();

        if (session && session.user) {
            // Supabase session hai — use it
            const su   = session.user;
            const meta = su.user_metadata || {};
            userEmail  = su.email || '';
            userPhone  = String(meta.phone || '').replace(/\D/g, '');
            userName   = (meta.first_name || '') + ' ' + (meta.last_name || '');
            userName   = userName.trim() || meta.name || meta.full_name || '';
            if (!userName) {
                userName = userEmail.split('@')[0].replace(/[._-]/g, ' ');
                userName = userName.charAt(0).toUpperCase() + userName.slice(1);
            }
            user = { id: su.id, name: userName, email: userEmail, phone: userPhone };

            // PHP session sync (best-effort — non-blocking)
            fetch('../php/get_session_user.php', {
                method: 'POST',
                credentials: 'include',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(user),
            }).catch(() => {});

        } else {
            // 2. localStorage fallback (set by login page)
            try {
                const ls = JSON.parse(localStorage.getItem('zomatoLoggedIn') || 'null');
                if (ls && ls.uid) {
                    user      = ls;
                    userName  = ls.name  || '';
                    userEmail = ls.email || '';
                    userPhone = ls.phone || '';
                }
            } catch (_) {}

            // 3. PHP session fallback
            if (!user) {
                try {
                    const r   = await fetch('../php/get_session_user.php', { credentials: 'include' });
                    const res = await r.json();
                    if (res.success && res.user) {
                        user      = res.user;
                        userName  = res.user.name  || '';
                        userEmail = res.user.email || '';
                        userPhone = res.user.phone || '';
                    }
                } catch (_) {}
            }

            // Not logged in anywhere — redirect to login
            if (!user) {
                window.location.href = 'cravingo-login.php';
                return;
            }
        }

        document.getElementById('userNameDisplay').textContent  = userName || 'Food Explorer';
        document.getElementById('userEmailDisplay').textContent = userEmail + (userPhone ? ' • ' + userPhone : '');
        document.getElementById('avatarPic').textContent        = (userName || 'F')[0].toUpperCase();

        // 1. FOOD ORDERS - PHP backend -> Supabase/JSON store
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
                    'pending':          'Pending',
                    'hotel_accepted':   'Accepted',
                    'confirmed':        'Accepted',
                    'preparing':        'Preparing',
                    'ready':            'Ready for Pickup',
                    'rider_accepted':   'Rider Assigned',
                    'picked_up':        'Out for Delivery',
                    'out_for_delivery': 'Out for Delivery',
                    'delivered':        'Delivered',
                    'cancelled':        'Cancelled',
                    'rejected':         'Cancelled',
                };

                const statusClass = {
                    'pending':          'status-placed',
                    'hotel_accepted':   'status-active',
                    'confirmed':        'status-active',
                    'preparing':        'status-active',
                    'ready':            'status-active',
                    'rider_accepted':   'status-active',
                    'picked_up':        'status-active',
                    'out_for_delivery': 'status-active',
                    'delivered':        'status-done',
                    'cancelled':        'status-cancel',
                    'rejected':         'status-cancel',
                };

                ordersList.innerHTML = res.orders.map(o => {
                    const items    = Array.isArray(o.items) ? o.items : [];
                    const itemsStr = items.map(i => (i.quantity || 1) + 'x ' + (i.item_name || i.name || 'Item')).join(', ');
                    
                    // Priority check for delivery
                    let status = (o.status || 'pending').toLowerCase();
                    if (o.delivered_at || status === 'delivered') {
                        status = 'delivered';
                    } else if (o.picked_at || o.picked_up_at || status === 'picked_up' || status === 'out_for_delivery') {
                        status = 'picked_up';
                    }

                    const label    = statusMap[status] || 'Processing';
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
                                <div style="margin-top:10px;display:flex;align-items:center;justify-content:flex-end;gap:6px;flex-wrap:wrap;">
                                    ${status === 'delivered' ? (
                                        (o.reviewed || o.food_rating || localStorage.getItem('cravingo_reviewed_' + o.order_code))
                                            ? `<span style="padding:4px 9px;background:#fef3c7;color:#b45309;border:1px solid #fde68a;border-radius:6px;font-size:11.5px;font-weight:800;display:inline-block;">⭐ Rated (${o.food_rating || 5}★)</span>`
                                            : `<button onclick="openFeedbackModal('${o.order_code}', '${(o.restaurant_name || 'Restaurant').replace(/'/g, "\\'")}')"
                                                       style="padding:4px 10px;background:#fffbeb;border:1px solid #fde68a;color:#b45309;border-radius:6px;font-size:12px;font-weight:800;cursor:pointer;transition:all .15s;">
                                                       ⭐ Rate Order
                                               </button>`
                                    ) : ''}
                                    <a href="order.php?code=${encodeURIComponent(o.order_code)}"
                                       style="padding:4px 10px;border:1px solid #e23744;color:#e23744;border-radius:6px;font-size:12px;text-decoration:none;font-weight:700;">
                                        Track Order
                                    </a>
                                    <a href="cravingo-order.php"
                                       style="padding:4px 10px;background:#e23744;color:#fff;border-radius:6px;font-size:12px;text-decoration:none;font-weight:700;">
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

        // 2. DINING & TABLE RESERVATIONS
        const diningList = document.getElementById('diningList');
        diningList.innerHTML = '<div style="text-align:center;padding:30px;color:#999;">Loading reservations...</div>';

        try {
            const qs2 = userPhone
                ? 'phone=' + encodeURIComponent(userPhone)
                : 'user_id=' + encodeURIComponent(user.id || '');

            // Fetch both dining and hotel table bookings
            const [rDining, rTable] = await Promise.all([
                fetch('../php/get_dining_bookings.php?' + qs2, { credentials: 'include' }).catch(() => null),
                fetch('../php/get_table_bookings.php?' + qs2, { credentials: 'include' }).catch(() => null)
            ]);

            let allTables = [];

            if (rDining) {
                const resD = await rDining.json().catch(() => ({}));
                if (resD.success && Array.isArray(resD.bookings)) allTables.push(...resD.bookings);
            }
            if (rTable) {
                const resT = await rTable.json().catch(() => ({}));
                if (resT.success && Array.isArray(resT.bookings)) allTables.push(...resT.bookings);
            }

            // Also check localStorage
            const localTables = JSON.parse(localStorage.getItem('tableBookings') || '[]');
            const seenIds = new Set(allTables.map(t => t.id || t.booking_id || t.booking_code));
            localTables.forEach(lt => {
                const lid = lt.id || lt.booking_id;
                if (!seenIds.has(lid)) {
                    allTables.push(lt);
                    seenIds.add(lid);
                }
            });

            if (allTables.length === 0) {
                diningList.innerHTML = `
                    <div class="empty-state-box">
                        <div class="icon">&#127869;</div>
                        <h3>No table reservations yet</h3>
                        <p>Book instant VIP tables and restaurant reservations.</p>
                        <a href="hotel book/index.php" class="btn-primary-action">Book a Table</a>
                    </div>`;
            } else {
                diningList.innerHTML = allTables.map(t => {
                    const status = (t.status || 'pending').toLowerCase();
                    const bId = t.booking_id || t.id || t.booking_code || 'TBK';
                    let badgeClass = 'status-placed';
                    let badgeLabel = 'Pending Approval';
                    if (status === 'confirmed') {
                        badgeClass = 'status-done';
                        badgeLabel = 'Confirmed';
                    } else if (status === 'rejected') {
                        badgeClass = 'status-cancel';
                        badgeLabel = 'Rejected';
                    } else if (status === 'cancelled') {
                        badgeClass = 'status-cancel';
                        badgeLabel = 'Cancelled';
                    }

                    const reasonHtml = (status === 'rejected' && t.rejection_reason)
                        ? `<div style="margin-top:8px;padding:8px 12px;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;font-size:12px;color:#dc2626;font-weight:600;">
                               <strong>Rejection Reason:</strong> ${t.rejection_reason}
                               <div style="margin-top:4px;"><a href="hotel book/index.php" style="color:#b91c1c;font-weight:700;">&bull; Book another slot &rarr;</a></div>
                           </div>`
                        : '';

                    const cancelBtnHtml = (status === 'pending')
                        ? `<button onclick="cancelAccountBooking('${bId}')" style="margin-top:8px;padding:4px 12px;border:1px solid #dc2626;background:#fff;color:#dc2626;border-radius:6px;font-size:11.5px;font-weight:700;cursor:pointer;">Cancel Request</button>`
                        : '';

                    return `
                    <div class="order-history-card">
                        <div class="order-main-info" style="flex:1;">
                            <h4>${t.restaurant_name || t.restaurant || 'Grand Cravingo Hotel'}</h4>
                            <div class="order-items-text">
                                Date: <strong>${t.booking_date || t.date || 'Today'}</strong> &bull;
                                Time: <strong>${t.booking_time || t.time || '7:00 PM'}</strong> &bull;
                                Guests: <strong>${t.guests || '2'}</strong>
                                ${t.table_type || t.table ? ` &bull; Table: <strong>${t.table_type || t.table}</strong>` : ''}
                            </div>
                            <div class="order-meta-info">Booking ID: ${bId}</div>
                            ${reasonHtml}
                        </div>
                        <div style="text-align:right;">
                            <span class="badge-status ${badgeClass}">${badgeLabel}</span>
                            <div>${cancelBtnHtml}</div>
                        </div>
                    </div>`;
                }).join('');
            }
        } catch(e) {
            diningList.innerHTML = `
                <div class="empty-state-box">
                    <div class="icon">&#127869;</div>
                    <h3>No table reservations yet</h3>
                    <p>Book instant VIP tables at top dining spots.</p>
                    <a href="hotel book/index.php" class="btn-primary-action">Book a Table</a>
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

    // ── MODAL LOGIC ───────────────────────────────────────────
    let currentModalOrderCode = '';
    let currentModalRestName = '';
    let currentModalStars = 5;

    const modalLabels = {
        1: 'Disappointing (1 Star)',
        2: 'Below Average (2 Stars)',
        3: 'Average (3 Stars)',
        4: 'Very Good (4 Stars)',
        5: 'Loved it! 5 Stars'
    };

    window.openFeedbackModal = function(orderCode, restName) {
        currentModalOrderCode = orderCode;
        currentModalRestName = restName;
        currentModalStars = 5;

        document.getElementById('modalOrderCode').textContent = '#' + orderCode;
        document.getElementById('modalRestName').textContent = restName;
        document.getElementById('accComment').value = '';

        updateModalStars(5);

        const modal = document.getElementById('accountReviewModal');
        modal.style.display = 'flex';
    };

    window.closeFeedbackModal = function() {
        document.getElementById('accountReviewModal').style.display = 'none';
    };

    function updateModalStars(n) {
        currentModalStars = n;
        document.querySelectorAll('.acc-star').forEach(s => {
            const v = parseInt(s.getAttribute('data-val') || '0', 10);
            s.style.color = (v <= n) ? '#f59e0b' : '#d1d5db';
        });
        const lbl = document.getElementById('accStarLabel');
        if (lbl) lbl.textContent = modalLabels[n] || (n + ' Stars');
    }

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('acc-star')) {
            const val = parseInt(e.target.getAttribute('data-val') || '5', 10);
            updateModalStars(val);
        } else if (e.target.classList.contains('acc-tag')) {
            const isActive = e.target.classList.toggle('active');
            if (isActive) {
                e.target.style.background = '#fff7ed';
                e.target.style.color = '#d97706';
                e.target.style.borderColor = '#fde68a';
            } else {
                e.target.style.background = '#f5f5f5';
                e.target.style.color = '#555';
                e.target.style.borderColor = '#e8e8e8';
            }
        }
    });

    window.submitAccountFeedback = async function() {
        const btn = document.getElementById('accSubmitBtn');
        btn.disabled = true;
        btn.textContent = 'Submitting...';

        const comment = document.getElementById('accComment').value.trim();
        const activeTags = Array.from(document.querySelectorAll('.acc-tag.active')).map(el => el.getAttribute('data-tag'));

        const payload = {
            order_code: currentModalOrderCode,
            restaurant_name: currentModalRestName,
            food_rating: currentModalStars,
            delivery_rating: currentModalStars,
            review_text: comment,
            tags: activeTags
        };

        try {
            const res = await fetch('../php/save_feedback.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data.success) {
                localStorage.setItem('cravingo_reviewed_' + currentModalOrderCode, JSON.stringify({
                    stars: currentModalStars,
                    comment: comment
                }));
                closeFeedbackModal();
                alert('Thank you! Your feedback has been shared with ' + currentModalRestName);
                initAccount(); // refresh orders list
            } else {
                alert(data.error || 'Failed to submit review.');
            }
        } catch(err) {
            localStorage.setItem('cravingo_reviewed_' + currentModalOrderCode, JSON.stringify({
                stars: currentModalStars,
                comment: comment
            }));
            closeFeedbackModal();
            alert('Feedback saved! Thank you.');
            initAccount();
        } finally {
            btn.disabled = false;
            btn.textContent = 'Submit Feedback';
        }
    };

    window.cancelAccountBooking = async function(bId) {
        if (!confirm('Are you sure you want to cancel this pending table reservation?')) return;
        try {
            const res = await fetch('../php/update_table_booking_status.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ booking_id: bId, status: 'cancelled' })
            });
            const d = await res.json();
            if (d.success) {
                alert('Reservation cancelled.');
                let localList = JSON.parse(localStorage.getItem('tableBookings') || '[]');
                localList = localList.map(b => ((b.id === bId || b.booking_id === bId) ? { ...b, status: 'cancelled' } : b));
                localStorage.setItem('tableBookings', JSON.stringify(localList));
                initAccount();
            } else {
                alert(d.message || 'Could not cancel reservation.');
            }
        } catch(e) {
            alert('Failed to connect to server. Try again.');
        }
    };

    document.addEventListener('DOMContentLoaded', initAccount);
</script>

<!-- RATING & REVIEW MODAL -->
<div id="accountReviewModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(3px);z-index:9999;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#fff;border-radius:18px;max-width:440px;width:100%;padding:26px;box-shadow:0 20px 40px rgba(0,0,0,0.2);position:relative;">
        <button onclick="closeFeedbackModal()" style="position:absolute;top:16px;right:16px;border:none;background:#f5f5f5;width:32px;height:32px;border-radius:50%;font-size:16px;cursor:pointer;">✕</button>
        
        <div style="text-align:center;margin-bottom:16px;">
            <div style="font-size:32px;margin-bottom:4px;">⭐</div>
            <h3 style="font-size:18px;font-weight:900;color:#1c1c1c;">Rate Your Food</h3>
            <p style="font-size:13px;color:#888;" id="modalRestName">Restaurant Name</p>
            <div style="font-size:11.5px;color:#e23744;font-weight:700;margin-top:2px;" id="modalOrderCode">#ORDER</div>
        </div>

        <!-- Star Picker -->
        <div style="text-align:center;margin-bottom:16px;">
            <div id="accStarContainer" style="display:inline-flex;gap:10px;font-size:36px;cursor:pointer;user-select:none;">
                <span class="acc-star" data-val="1" style="color:#f59e0b;">★</span>
                <span class="acc-star" data-val="2" style="color:#f59e0b;">★</span>
                <span class="acc-star" data-val="3" style="color:#f59e0b;">★</span>
                <span class="acc-star" data-val="4" style="color:#f59e0b;">★</span>
                <span class="acc-star" data-val="5" style="color:#f59e0b;">★</span>
            </div>
            <div id="accStarLabel" style="font-size:13px;font-weight:800;color:#d97706;margin-top:4px;">Loved it! 5 Stars</div>
        </div>

        <!-- Quick Tags -->
        <div style="display:flex;gap:6px;flex-wrap:wrap;justify-content:center;margin-bottom:14px;" id="accTags">
            <span class="acc-tag active" data-tag="Delicious Food" style="padding:4px 10px;border-radius:20px;font-size:11.5px;font-weight:700;cursor:pointer;background:#fff7ed;color:#d97706;border:1px solid #fde68a;">😋 Delicious Food</span>
            <span class="acc-tag active" data-tag="Hot & Fresh" style="padding:4px 10px;border-radius:20px;font-size:11.5px;font-weight:700;cursor:pointer;background:#fff7ed;color:#d97706;border:1px solid #fde68a;">🔥 Hot &amp; Fresh</span>
            <span class="acc-tag" data-tag="Super Fast Delivery" style="padding:4px 10px;border-radius:20px;font-size:11.5px;font-weight:700;cursor:pointer;background:#f5f5f5;color:#555;border:1px solid #e8e8e8;">🛵 Fast Delivery</span>
            <span class="acc-tag" data-tag="Great Packaging" style="padding:4px 10px;border-radius:20px;font-size:11.5px;font-weight:700;cursor:pointer;background:#f5f5f5;color:#555;border:1px solid #e8e8e8;">📦 Great Packaging</span>
        </div>

        <textarea id="accComment" style="width:100%;height:80px;padding:10px 12px;border:1.5px solid #e8e8e8;border-radius:10px;font-size:13px;resize:none;outline:none;background:#fafafa;margin-bottom:16px;box-sizing:border-box;" placeholder="Write a short review about the food taste, packaging, etc..."></textarea>

        <button id="accSubmitBtn" onclick="submitAccountFeedback()" style="width:100%;padding:12px;background:linear-gradient(135deg,#e23744,#ff5252);color:#fff;border:none;border-radius:10px;font-size:14px;font-weight:800;cursor:pointer;box-shadow:0 4px 12px rgba(226,55,68,0.25);">
            Submit Feedback
        </button>
    </div>
</div>

</body>
</html>