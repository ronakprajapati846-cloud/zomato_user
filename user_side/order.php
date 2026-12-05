<?php require_once __DIR__ . '/../php/supabase_config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Order — Cravingo Bite Rush</title>
    <link rel="stylesheet" href="zomato-common.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        body { background: #f8fafc; color: #1c1c1c; min-height: 100vh; }

        /* NAV */
        .zomato-header {
            background: #fff; border-bottom: 1px solid #e8e8e8;
            padding: 0 40px; height: 72px;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .zomato-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .logo-badge { width: 42px; height: 42px; background: linear-gradient(135deg,#e23744,#ff5252); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 22px; color: #fff; }
        .logo-text .brand-name { font-size: 22px; font-weight: 900; color: #e23744; display: block; line-height: 1; }
        .logo-text .brand-tag  { font-size: 10px; font-weight: 700; color: #696969; letter-spacing: 2px; text-transform: uppercase; display: block; margin-top: 3px; }
        .header-link { color: #333; text-decoration: none; font-size: 14px; font-weight: 600; padding: 8px 14px; border-radius: 8px; transition: 0.2s; }
        .header-link:hover { color: #e23744; background: #fff5f5; }

        /* PROGRESS */
        .progress-bar { background: #fff; border-bottom: 1px solid #f0f0f0; padding: 16px 0; text-align: center; }
        .steps { display: inline-flex; align-items: center; gap: 0; font-size: 13px; font-weight: 700; }
        .step { display: flex; align-items: center; gap: 8px; padding: 8px 20px; border-radius: 50px; color: #999; }
        .step.done   { color: #10b981; }
        .step.active { background: #fff5f5; color: #e23744; }
        .step-num { width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 900; background: #f0f0f0; color: #999; }
        .step.done .step-num   { background: #10b981; color: #fff; }
        .step.active .step-num { background: #e23744; color: #fff; }
        .step-sep { color: #ddd; font-size: 18px; margin: 0 -4px; }

        /* LAYOUT */
        .page-wrap {
            max-width: 900px; margin: 32px auto 80px;
            padding: 0 30px;
            display: grid; grid-template-columns: 1fr 320px; gap: 24px;
        }

        /* SUCCESS BANNER */
        .success-banner {
            background: linear-gradient(135deg, #065f46 0%, #047857 100%);
            color: #fff; border-radius: 18px; padding: 28px 32px;
            margin-bottom: 22px; display: flex; align-items: center; gap: 18px;
            box-shadow: 0 8px 28px rgba(0,0,0,0.12); grid-column: 1 / -1;
        }
        .success-icon { font-size: 52px; flex-shrink: 0; }
        .success-banner h2 { font-size: 24px; font-weight: 900; margin-bottom: 6px; }
        .success-banner p  { font-size: 14px; color: rgba(255,255,255,0.75); }
        .order-code-pill {
            display: inline-block; background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.4); border-radius: 50px;
            padding: 5px 16px; font-size: 14px; font-weight: 900; margin-top: 8px;
        }

        /* CARD */
        .card {
            background: #fff; border: 1px solid #e8e8e8; border-radius: 16px;
            padding: 24px 26px; margin-bottom: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }
        .card-title { font-size: 16px; font-weight: 900; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; gap: 8px; }

        /* TRACKING TIMELINE */
        .timeline { padding: 0; }
        .tl-step { display: flex; gap: 16px; margin-bottom: 0; }
        .tl-left { display: flex; flex-direction: column; align-items: center; width: 36px; flex-shrink: 0; }
        .tl-dot {
            width: 36px; height: 36px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; background: #f0f0f0; color: #999;
            flex-shrink: 0; border: 2px solid #e8e8e8;
            transition: all 0.4s;
        }
        .tl-dot.done   { background: #10b981; color: #fff; border-color: #10b981; box-shadow: 0 0 0 4px rgba(16,185,129,0.15); }
        .tl-dot.active { background: #e23744; color: #fff; border-color: #e23744; box-shadow: 0 0 0 4px rgba(226,55,68,0.15); animation: pulse 1.5s infinite; }
        @keyframes pulse { 0%,100%{ box-shadow: 0 0 0 4px rgba(226,55,68,0.15); } 50%{ box-shadow: 0 0 0 8px rgba(226,55,68,0.08); } }
        .tl-line { flex: 1; width: 2px; background: #e8e8e8; margin: 4px 0; min-height: 32px; transition: background 0.4s; }
        .tl-line.done { background: #10b981; }
        .tl-right { flex: 1; padding-bottom: 28px; }
        .tl-title { font-size: 15px; font-weight: 800; color: #1c1c1c; margin-bottom: 3px; }
        .tl-title.done   { color: #10b981; }
        .tl-title.active { color: #e23744; }
        .tl-sub   { font-size: 13px; color: #888; }
        .tl-time  { font-size: 11px; color: #bbb; margin-top: 4px; font-weight: 700; }

        /* ETA BADGE */
        .eta-badge {
            background: linear-gradient(135deg, #fff7ed, #fef3c7);
            border: 1px solid #fde68a; border-radius: 12px; padding: 16px 18px;
            margin-bottom: 18px; display: flex; align-items: center; gap: 12px;
        }
        .eta-icon { font-size: 28px; }
        .eta-label { font-size: 12px; color: #92400e; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .eta-time  { font-size: 22px; font-weight: 900; color: #92400e; }

        /* RIGHT SIDEBAR */
        .order-detail-card {
            background: #fff; border: 1px solid #e8e8e8; border-radius: 16px;
            padding: 22px; box-shadow: 0 2px 12px rgba(0,0,0,0.04);
            height: fit-content; position: sticky; top: 90px;
        }
        .det-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; padding: 9px 0; border-bottom: 1px solid #f5f5f5; font-size: 13px; }
        .det-row:last-child { border-bottom: none; }
        .det-key { color: #888; font-weight: 600; }
        .det-val { color: #1c1c1c; font-weight: 800; text-align: right; }

        .items-mini { margin-top: 14px; }
        .items-mini-row { display: flex; justify-content: space-between; font-size: 13px; padding: 7px 0; border-bottom: 1px solid #f8f8f8; }
        .items-mini-row:last-child { border-bottom: none; }

        /* ACTION BUTTONS */
        .action-btns { display: flex; flex-direction: column; gap: 10px; margin-top: 18px; }
        .btn-outline {
            padding: 12px; border: 1.5px solid #e8e8e8; border-radius: 10px;
            background: #fff; font-size: 14px; font-weight: 700; cursor: pointer;
            transition: 0.2s; color: #333; text-align: center; text-decoration: none;
            display: block;
        }
        .btn-outline:hover { border-color: #e23744; color: #e23744; background: #fff5f5; }
        .btn-red { background: linear-gradient(135deg,#e23744,#ff5252); color: #fff !important; border: none !important; }
        .btn-red:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(226,55,68,0.35); }

        /* REFRESH INDICATOR */
        .refresh-note { text-align: center; font-size: 12px; color: #bbb; margin-top: 12px; }

        /* FEEDBACK CARD STYLES */
        .fb-star { color: #d1d5db; transition: color 0.15s, transform 0.15s; }
        .fb-star.active { color: #f59e0b; }
        .fb-star:hover { transform: scale(1.18); }
        .fb-tag {
            background: #f1f5f9; color: #475569; font-size: 12px; font-weight: 700;
            padding: 5px 12px; border-radius: 50px; cursor: pointer; transition: all 0.15s;
            border: 1px solid #e2e8f0; user-select: none;
        }
        .fb-tag.active {
            background: #fff7ed; color: #d97706; border-color: #fde68a;
        }

        @media (max-width: 700px) {
            .page-wrap { grid-template-columns: 1fr; padding: 0 16px; }
            .success-banner { flex-direction: column; align-items: flex-start; }
            .zomato-header { padding: 0 20px; }
        }
    </style>
</head>
<body>

<!-- NAV -->
<nav class="zomato-header">
    <a href="cravingo-index.php" class="zomato-logo">
        <div class="logo-badge">🍽️</div>
        <div class="logo-text">
            <span class="brand-name">CRAVINGO</span>
            <span class="brand-tag">Order Tracking</span>
        </div>
    </a>
    <div style="display:flex;align-items:center;gap:14px;">
        <a href="cravingo-order.php" class="header-link">🍕 Order More</a>
        <a href="cravingo-account.php" class="header-link">👤 My Orders</a>
    </div>
</nav>

<!-- PROGRESS -->
<div class="progress-bar">
    <div class="steps">
        <div class="step done"><div class="step-num">✓</div><span>Cart</span></div>
        <div class="step-sep">›</div>
        <div class="step done"><div class="step-num">✓</div><span>Checkout</span></div>
        <div class="step-sep">›</div>
        <div class="step done"><div class="step-num">✓</div><span>Confirmed</span></div>
        <div class="step-sep">›</div>
        <div class="step active"><div class="step-num">4</div><span>Track Order</span></div>
    </div>
</div>

<!-- PAGE WRAP -->
<div class="page-wrap">

    <!-- SUCCESS BANNER (full width) -->
    <div class="success-banner">
        <div class="success-icon">🎉</div>
        <div>
            <h2>Order Placed Successfully!</h2>
            <p>Your order has been received by the restaurant. Real-time status below.</p>
            <div class="order-code-pill" id="orderCodePill">#LOADING…</div>
            <div id="cashfreePaidBadge" style="display:none;margin-top:10px;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.4);border-radius:50px;padding:5px 16px;font-size:13px;font-weight:800;display:inline-block;">
                ⚡ Cashfree Payment Verified ✓
            </div>
        </div>
    </div>

    <!-- LEFT: TIMELINE -->
    <div>
        <!-- ETA -->
        <div class="eta-badge">
            <div class="eta-icon">🛵</div>
            <div>
                <div class="eta-label">Estimated Delivery</div>
                <div class="eta-time" id="etaText">30–40 min</div>
            </div>
        </div>

        <!-- STATUS TIMELINE -->
        <div class="card">
            <div class="card-title">📡 Live Order Status</div>
            <div class="timeline" id="timeline">
                <!-- rendered by JS -->
            </div>
            <div class="refresh-note" id="refreshNote">🔄 Auto-refreshing every 5s…</div>
        </div>

        <!-- DELIVERY AGENT (shown when picked up) -->
        <div class="card" id="riderCard" style="display:none;">
            <div class="card-title">🛵 Delivery Partner</div>
            <div style="display:flex;align-items:center;gap:16px;">
                <div style="width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#e23744,#ff5252);display:flex;align-items:center;justify-content:center;font-size:24px;">🧑</div>
                <div>
                    <div style="font-size:16px;font-weight:900;" id="riderName">Delivery Partner</div>
                    <div style="font-size:13px;color:#888;margin-top:3px;" id="riderPhone">—</div>
                </div>
                <a id="riderCallBtn" href="tel:" style="margin-left:auto;background:#e23744;color:#fff;padding:10px 18px;border-radius:10px;font-size:14px;font-weight:800;text-decoration:none;">📞 Call</a>
            </div>
        </div>

        <!-- CUSTOMER FEEDBACK & REVIEW CARD (Shown upon delivery) -->
        <div class="card" id="feedbackCard" style="display:none;margin-top:18px;border:1.5px solid #fde68a;background:linear-gradient(180deg,#fffdf7,#ffffff);">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
                <span style="font-size:24px;">⭐</span>
                <div>
                    <div style="font-size:16px;font-weight:900;color:#1c1c1c;">Rate Your Food &amp; Experience</div>
                    <div style="font-size:12px;color:#888;">Your feedback helps <strong id="fbRestName">Restaurant</strong> serve you better!</div>
                </div>
            </div>

            <div id="feedbackFormArea">
                <!-- Stars Row -->
                <div style="text-align:center;margin:12px 0 10px;">
                    <div id="starContainer" style="display:inline-flex;gap:10px;font-size:34px;cursor:pointer;user-select:none;">
                        <span class="fb-star active" data-star="1">★</span>
                        <span class="fb-star active" data-star="2">★</span>
                        <span class="fb-star active" data-star="3">★</span>
                        <span class="fb-star active" data-star="4">★</span>
                        <span class="fb-star active" data-star="5">★</span>
                    </div>
                    <div id="starLabel" style="font-size:13px;font-weight:800;color:#d97706;margin-top:4px;">Loved it! 5 Stars</div>
                </div>

                <!-- Quick Tags -->
                <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:center;margin-bottom:14px;" id="fbTags">
                    <span class="fb-tag active" data-tag="Delicious Food">😋 Delicious Food</span>
                    <span class="fb-tag active" data-tag="Hot & Fresh">🔥 Hot &amp; Fresh</span>
                    <span class="fb-tag" data-tag="Super Fast Delivery">🛵 Fast Delivery</span>
                    <span class="fb-tag" data-tag="Great Packaging">📦 Great Packaging</span>
                </div>

                <!-- Comment Input -->
                <textarea id="fbComment" style="width:100%;height:80px;padding:10px 12px;border:1.5px solid #e8e8e8;border-radius:10px;font-size:13px;resize:none;outline:none;background:#fff;margin-bottom:12px;box-sizing:border-box;" placeholder="Write a short review about the food taste, packaging, etc..."></textarea>

                <button id="fbSubmitBtn" onclick="submitOrderFeedback()" style="width:100%;padding:12px;background:linear-gradient(135deg,#e23744,#ff5252);color:#fff;border:none;border-radius:10px;font-size:14px;font-weight:800;cursor:pointer;box-shadow:0 4px 12px rgba(226,55,68,0.25);">
                    Submit Feedback
                </button>
            </div>

            <!-- Success State -->
            <div id="feedbackSuccessArea" style="display:none;text-align:center;padding:16px 10px;">
                <div style="font-size:36px;margin-bottom:6px;">🎉</div>
                <div style="font-size:16px;font-weight:900;color:#10b981;">Thank You For Your Feedback!</div>
                <div style="font-size:13px;color:#666;margin-top:4px;">Your review has been shared with the restaurant.</div>
                <div id="fbGivenStars" style="font-size:22px;color:#f59e0b;letter-spacing:2px;margin-top:8px;">★★★★★</div>
            </div>
        </div>
    </div>

    <!-- RIGHT: ORDER DETAILS -->
    <div>
        <div class="order-detail-card">
            <div style="font-size:16px;font-weight:900;margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid #f0f0f0;">🧾 Order Details</div>

            <div class="det-row"><span class="det-key">Order ID</span>   <span class="det-val" id="d-code">—</span></div>
            <div class="det-row"><span class="det-key">Restaurant</span> <span class="det-val" id="d-rest">—</span></div>
            <div class="det-row"><span class="det-key">Deliver To</span> <span class="det-val" id="d-addr">—</span></div>
            <div class="det-row"><span class="det-key">Payment</span>    <span class="det-val" id="d-pay">—</span></div>
            <div class="det-row"><span class="det-key">Total Paid</span> <span class="det-val" id="d-total" style="color:#e23744;">—</span></div>

            <!-- Items mini list -->
            <div class="items-mini" id="itemsMini"></div>

            <div class="action-btns">
                <a href="cravingo-order.php" class="btn-outline btn-red">🍕 Order Again</a>
                <a href="cravingo-account.php" class="btn-outline">📋 View All Orders</a>
                <button class="btn-outline" onclick="shareOrder()" style="cursor:pointer;">🔗 Share Order Status</button>
            </div>
        </div>
    </div>

</div><!-- /page-wrap -->

<script>
// ── STATUS STEPS DEFINITION ────────────────────────────────
const STATUS_STEPS = [
    { key:'pending',        icon:'⏳', label:'Order Received',       sub:'Waiting for restaurant to accept'  },
    { key:'hotel_accepted', icon:'✅', label:'Restaurant Accepted',  sub:'Restaurant confirmed your order'   },
    { key:'preparing',      icon:'👨‍🍳', label:'Preparing Food',       sub:'Chef is cooking your order'        },
    { key:'ready',          icon:'📦', label:'Ready for Pickup',      sub:'Packed & waiting for rider'        },
    { key:'picked_up',      icon:'🛵', label:'Out for Delivery',      sub:'Rider is on the way to you'        },
    { key:'delivered',      icon:'🎉', label:'Delivered!',            sub:'Enjoy your food 😋'                },
];

const STATUS_ORDER = STATUS_STEPS.map(s => s.key);

const payLabels = {
    cod:'Cash on Delivery', upi:'UPI Payment', card:'Card Payment', wallet:'Cravingo Wallet', cashfree:'Cashfree Online'
};

// ── LOAD LOCAL DATA ────────────────────────────────────────
const lastOrder = JSON.parse(localStorage.getItem('cravingo_last_order') || 'null');
const urlCode   = new URLSearchParams(window.location.search).get('code') || '';
const orderCode = urlCode || (lastOrder ? lastOrder.order_code : '');

if (orderCode) {
    document.getElementById('orderCodePill').textContent = '#' + orderCode;
    document.getElementById('d-code').textContent = '#' + orderCode;
}
// Show verified badge if redirected after Cashfree/online payment
const urlPayment = new URLSearchParams(window.location.search).get('payment') || '';
if (urlPayment === 'cashfree_paid' || urlPayment === 'paypal_paid') {
    const badge = document.getElementById('cashfreePaidBadge');
    if (badge) badge.style.display = 'inline-block';
}
if (lastOrder) {
    document.getElementById('d-rest').textContent  = lastOrder.restaurant || '—';
    document.getElementById('d-addr').textContent  = lastOrder.address    || '—';
    document.getElementById('d-pay').textContent   = payLabels[lastOrder.payment] || lastOrder.payment || '—';
    document.getElementById('d-total').textContent = '₹' + (parseFloat(lastOrder.total) || 0).toFixed(0);

    if (lastOrder.cart && lastOrder.cart.length) {
        document.getElementById('itemsMini').innerHTML =
            '<div style="font-size:12px;font-weight:800;color:#999;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;">Items</div>' +
            lastOrder.cart.map(i => `
                <div class="items-mini-row">
                    <span>${i.name} <span style="color:#aaa;">x${i.quantity}</span></span>
                    <span style="font-weight:700;">₹${i.price * i.quantity}</span>
                </div>`).join('');
    }
}

// ── STATUS NORMALIZATION ───────────────────────────────────
// Map rider/backend statuses to our timeline keys
const STATUS_ALIAS = {
    'rider_accepted': 'picked_up',
    'confirmed':      'hotel_accepted',
    'active':         'picked_up',
    'out_for_delivery': 'picked_up',
};

function normalizeStatus(raw) {
    const s = (raw || 'pending').toLowerCase().trim();
    return STATUS_ALIAS[s] || s;
}

// ── RENDER TIMELINE ────────────────────────────────────────
let currentStatusKey = 'pending';

function renderTimeline(rawStatusKey) {
    const statusKey = normalizeStatus(rawStatusKey);
    currentStatusKey = statusKey;
    const currentIdx = STATUS_ORDER.indexOf(statusKey);
    const tl = document.getElementById('timeline');

    tl.innerHTML = STATUS_STEPS.map((step, idx) => {
        const isDone   = idx < currentIdx;
        const isActive = idx === currentIdx;
        const isLast   = idx === STATUS_STEPS.length - 1;
        const dotClass = isDone ? 'done' : isActive ? 'active' : '';
        const lblClass = isDone ? 'done' : isActive ? 'active' : '';

        return `
        <div class="tl-step">
            <div class="tl-left">
                <div class="tl-dot ${dotClass}">${isDone ? '✓' : step.icon}</div>
                ${!isLast ? `<div class="tl-line ${isDone ? 'done' : ''}"></div>` : ''}
            </div>
            <div class="tl-right">
                <div class="tl-title ${lblClass}">${step.label}</div>
                <div class="tl-sub">${isActive ? '<strong>' + step.sub + '</strong>' : step.sub}</div>
            </div>
        </div>`;
    }).join('');

    // Update ETA
    const etaMap = {
        pending        : '35–45 min',
        hotel_accepted : '30–40 min',
        preparing      : '20–30 min',
        ready          : '15–20 min',
        picked_up      : '10–15 min',
        delivered      : 'Delivered 🎉',
    };
    document.getElementById('etaText').textContent = etaMap[statusKey] || '30–40 min';

    // Rider card for picked_up+
    if (['picked_up','delivered'].includes(statusKey)) {
        document.getElementById('riderCard').style.display = 'block';
    }

    // Stop polling when delivered
    if (statusKey === 'delivered') {
        document.getElementById('refreshNote').textContent = '✅ Order delivered successfully!';
        clearInterval(pollInterval);
        showFeedbackCard();
    }
}

// ── POLL DB FOR LIVE STATUS ────────────────────────────────
function fetchStatus() {
    if (!orderCode) return;
    fetch('../php/get_user_orders.php?code=' + encodeURIComponent(orderCode))
        .then(r => r.json())
        .then(res => {
            if (res.success && res.orders && res.orders.length > 0) {
                const o = res.orders[0];
                renderTimeline(o.status);
                if (o.rider_name) {
                    document.getElementById('riderName').textContent  = o.rider_name;
                    document.getElementById('riderPhone').textContent = o.rider_phone || '—';
                    const callBtn = document.getElementById('riderCallBtn');
                    if (o.rider_phone) callBtn.href = 'tel:' + o.rider_phone;
                }
            }
        })
        .catch(() => { /* silent */ });
}

// ── CUSTOMER FEEDBACK LOGIC ─────────────────────────────
let selectedStars = 5;
const starLabels = {
    1: 'Disappointing (1 Star)',
    2: 'Below Average (2 Stars)',
    3: 'Average (3 Stars)',
    4: 'Very Good (4 Stars)',
    5: 'Loved it! 5 Stars'
};

function initFeedbackControls() {
    const stars = document.querySelectorAll('.fb-star');
    stars.forEach(s => {
        s.addEventListener('click', () => {
            selectedStars = parseInt(s.getAttribute('data-star') || '5', 10);
            updateStarsDisplay(selectedStars);
        });
    });

    const tags = document.querySelectorAll('.fb-tag');
    tags.forEach(t => {
        t.addEventListener('click', () => {
            t.classList.toggle('active');
        });
    });
}

function updateStarsDisplay(n) {
    document.querySelectorAll('.fb-star').forEach(s => {
        const val = parseInt(s.getAttribute('data-star') || '0', 10);
        s.classList.toggle('active', val <= n);
    });
    const lbl = document.getElementById('starLabel');
    if (lbl) lbl.textContent = starLabels[n] || (n + ' Stars');
}

async function submitOrderFeedback() {
    const btn = document.getElementById('fbSubmitBtn');
    btn.disabled = true;
    btn.textContent = 'Submitting Feedback...';

    const restName = document.getElementById('d-rest').textContent.replace('—','').trim() || (lastOrder ? lastOrder.restaurant : 'Pizza Palace');
    const comment = document.getElementById('fbComment').value.trim();
    const activeTags = Array.from(document.querySelectorAll('.fb-tag.active')).map(el => el.getAttribute('data-tag'));

    const payload = {
        order_code: orderCode,
        restaurant_name: restName,
        customer_name: lastOrder && lastOrder.customer ? lastOrder.customer : '',
        customer_phone: lastOrder && lastOrder.phone ? lastOrder.phone : '',
        food_rating: selectedStars,
        delivery_rating: selectedStars,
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
            localStorage.setItem('cravingo_reviewed_' + orderCode, JSON.stringify({
                stars: selectedStars,
                comment: comment
            }));
            displayFeedbackSuccess(selectedStars);
        } else {
            alert(data.error || 'Feedback submission failed.');
            btn.disabled = false;
            btn.textContent = 'Submit Feedback';
        }
    } catch(err) {
        localStorage.setItem('cravingo_reviewed_' + orderCode, JSON.stringify({
            stars: selectedStars,
            comment: comment
        }));
        displayFeedbackSuccess(selectedStars);
    }
}

function displayFeedbackSuccess(stars) {
    const fArea = document.getElementById('feedbackFormArea');
    if (fArea) fArea.style.display = 'none';
    const sArea = document.getElementById('feedbackSuccessArea');
    if (sArea) sArea.style.display = 'block';
    const starsEl = document.getElementById('fbGivenStars');
    if (starsEl) starsEl.textContent = '★'.repeat(stars) + '☆'.repeat(5 - stars);
}

function showFeedbackCard() {
    const fbCard = document.getElementById('feedbackCard');
    if (!fbCard) return;
    fbCard.style.display = 'block';
    const restName = document.getElementById('d-rest').textContent.replace('—','').trim() || (lastOrder ? lastOrder.restaurant : 'Pizza Palace');
    const restEl = document.getElementById('fbRestName');
    if (restEl) restEl.textContent = restName;

    const saved = localStorage.getItem('cravingo_reviewed_' + orderCode);
    if (saved) {
        try {
            const parsed = JSON.parse(saved);
            displayFeedbackSuccess(parsed.stars || 5);
        } catch(e) {
            displayFeedbackSuccess(5);
        }
    }
}

initFeedbackControls();

// Initial render from localStorage while we wait for DB
renderTimeline('pending');
fetchStatus();
const pollInterval = setInterval(fetchStatus, 5000);

// ── SHARE ──────────────────────────────────────────────────
function shareOrder() {
    const url = window.location.href;
    if (navigator.share) {
        navigator.share({ title: 'Cravingo Order #' + orderCode, url });
    } else {
        navigator.clipboard.writeText(url).then(() => alert('Order link copied to clipboard!'));
    }
}
</script>

<!-- ── SUPABASE REAL-TIME LISTENER ───────────────── -->
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
<script>
(function() {
    if (!orderCode) return;
    const sbUrl = "<?= defined('SUPABASE_URL') ? SUPABASE_URL : '' ?>";
    const sbKey = "<?= defined('SUPABASE_ANON_KEY') ? SUPABASE_ANON_KEY : (defined('SUPABASE_API_KEY') ? SUPABASE_API_KEY : '') ?>";

    try {
        if (window.supabase && sbUrl && sbKey && !sbUrl.includes('your-project-ref')) {
            const client = window.supabase.createClient(sbUrl, sbKey);
            client
                .channel('live-order-' + orderCode)
                .on('postgres_changes', {
                    event: 'UPDATE',
                    schema: 'public',
                    table: 'orders',
                    filter: 'order_code=eq.' + orderCode
                }, payload => {
                    if (payload && payload.new) {
                        const data = payload.new;
                        const status = data.status || data.order_status || 'pending';
                        renderTimeline(status);
                        if (data.restaurant_name) document.getElementById('d-rest').textContent = data.restaurant_name;
                        if (data.delivery_address || data.customer_address) {
                            document.getElementById('d-addr').textContent = data.delivery_address || data.customer_address;
                        }
                        if (data.total_amount) document.getElementById('d-total').textContent = '₹' + Math.round(data.total_amount);
                        const badge = document.getElementById('cashfreePaidBadge');
                        if (badge && (data.payment_status === 'paid')) {
                            badge.style.display = 'inline-block';
                        }
                    }
                })
                .subscribe();
        }
    } catch (e) {
        console.warn("Supabase Realtime fallback to polling:", e);
    }
})();
</script>

</body>
</html>

