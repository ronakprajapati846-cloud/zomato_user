<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Order — Cravingo Bite Rush</title>
<?php
require_once __DIR__ . '/../cashfree/config.php';
?>
    <!-- Cashfree JS SDK v3 -->
    <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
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
        .page-wrap { max-width: 820px; margin: 36px auto 80px; padding: 0 30px; }

        /* REVIEW HEADER */
        .review-header {
            background: linear-gradient(135deg, #1c1c1c 0%, #2d2d2d 100%);
            color: #fff; border-radius: 18px; padding: 32px 36px;
            margin-bottom: 24px; display: flex; align-items: center; gap: 20px;
            box-shadow: 0 8px 28px rgba(0,0,0,0.15);
        }
        .review-icon { font-size: 46px; }
        .review-header h2 { font-size: 24px; font-weight: 900; margin-bottom: 5px; }
        .review-header p  { font-size: 14px; color: rgba(255,255,255,0.65); }

        /* SECTION CARD */
        .section-card {
            background: #fff; border: 1px solid #e8e8e8; border-radius: 16px;
            padding: 24px 28px; margin-bottom: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }
        .section-head {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #f0f0f0;
        }
        .section-head h3 { font-size: 16px; font-weight: 900; display: flex; align-items: center; gap: 8px; }
        .edit-link { font-size: 13px; color: #e23744; font-weight: 700; text-decoration: none; cursor: pointer; }
        .edit-link:hover { text-decoration: underline; }

        /* INFO ROW */
        .info-row { display: flex; gap: 8px; margin-bottom: 10px; font-size: 14px; }
        .info-row:last-child { margin-bottom: 0; }
        .info-key   { color: #888; font-weight: 600; min-width: 110px; flex-shrink: 0; }
        .info-val   { color: #1c1c1c; font-weight: 700; }

        /* ITEM ROW */
        .item-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 0; border-bottom: 1px solid #f5f5f5;
        }
        .item-row:last-child { border-bottom: none; }
        .item-name  { font-size: 15px; font-weight: 800; color: #1c1c1c; }
        .item-qty   { font-size: 13px; color: #888; margin-top: 3px; }
        .item-price { font-size: 15px; font-weight: 900; color: #1c1c1c; }

        /* BILL */
        .bill-row { display: flex; justify-content: space-between; padding: 9px 0; font-size: 14px; color: #555; }
        .bill-divider { border: none; border-top: 2px dashed #e8e8e8; margin: 8px 0; }
        .bill-total { display: flex; justify-content: space-between; font-size: 20px; font-weight: 900; padding-top: 10px; }
        .bill-total span:last-child { color: #e23744; }

        /* PAYMENT BADGE */
        .pay-badge-row {
            display: flex; align-items: center; gap: 12px;
            background: #f8fafc; border: 1px solid #e8e8e8; border-radius: 10px;
            padding: 14px 16px;
        }
        .pay-badge-icon { font-size: 26px; }
        .pay-badge-name { font-size: 15px; font-weight: 800; }
        .pay-badge-sub  { font-size: 12px; color: #888; margin-top: 2px; }

        /* CONFIRM BUTTON */
        .confirm-btn-wrap { text-align: center; margin-top: 8px; }
        .btn-confirm {
            width: 100%; padding: 18px;
            background: linear-gradient(135deg, #e23744, #ff5252);
            color: #fff; border: none; border-radius: 14px;
            font-size: 18px; font-weight: 900; cursor: pointer; transition: 0.2s;
            box-shadow: 0 6px 22px rgba(226,55,68,0.45);
            letter-spacing: 0.3px;
        }
        .btn-confirm:hover   { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(226,55,68,0.55); }
        .btn-confirm:disabled{ opacity: 0.6; cursor: default; transform: none; }
        .secure-note { text-align: center; font-size: 12px; color: #999; margin-top: 12px; }

        /* LOADING */
        .loading-overlay {
            position: fixed; inset: 0; background: rgba(255,255,255,0.9);
            display: none; align-items: center; justify-content: center;
            z-index: 9999; flex-direction: column; gap: 16px;
        }
        .loading-overlay.show { display: flex; }
        .spinner { width: 52px; height: 52px; border: 5px solid #f0f0f0; border-top-color: #e23744; border-radius: 50%; animation: spin 0.75s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .loading-text { font-size: 16px; font-weight: 800; color: #333; }
        .loading-sub  { font-size: 13px; color: #888; }

        @media (max-width: 600px) {
            .page-wrap { padding: 0 16px; }
            .review-header { flex-direction: column; align-items: flex-start; padding: 24px 20px; }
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
            <span class="brand-tag">Confirm Order</span>
        </div>
    </a>
    <a href="checkout.php" class="header-link">← Edit Checkout</a>
</nav>

<!-- PROGRESS -->
<div class="progress-bar">
    <div class="steps">
        <div class="step done"><div class="step-num">✓</div><span>Cart</span></div>
        <div class="step-sep">›</div>
        <div class="step done"><div class="step-num">✓</div><span>Checkout</span></div>
        <div class="step-sep">›</div>
        <div class="step active"><div class="step-num">3</div><span>Confirm Order</span></div>
        <div class="step-sep">›</div>
        <div class="step"><div class="step-num">4</div><span>Track Order</span></div>
    </div>
</div>

<!-- PAGE -->
<div class="page-wrap">

    <!-- HEADER BANNER -->
    <div class="review-header">
        <div class="review-icon">📋</div>
        <div>
            <h2>Review Your Order</h2>
            <p>Double-check everything before we send it to the restaurant.</p>
        </div>
    </div>

    <!-- DELIVERY ADDRESS -->
    <div class="section-card">
        <div class="section-head">
            <h3>📍 Delivery Address</h3>
            <a class="edit-link" onclick="goBack()">✏️ Edit</a>
        </div>
        <div class="info-row"><span class="info-key">Name</span>   <span class="info-val" id="c-name">—</span></div>
        <div class="info-row"><span class="info-key">Phone</span>  <span class="info-val" id="c-phone">—</span></div>
        <div class="info-row"><span class="info-key">Address</span><span class="info-val" id="c-address">—</span></div>
        <div class="info-row" id="c-city-row"><span class="info-key">City</span><span class="info-val" id="c-city">—</span></div>
        <div class="info-row"><span class="info-key">Time Slot</span><span class="info-val" id="c-time">—</span></div>
    </div>

    <!-- ORDER ITEMS -->
    <div class="section-card">
        <div class="section-head">
            <h3>🍽️ Order Items</h3>
            <a class="edit-link" href="place_order.php">✏️ Edit Items</a>
        </div>
        <div id="confirmItems"></div>
    </div>

    <!-- BILL SUMMARY -->
    <div class="section-card">
        <div class="section-head">
            <h3>🧾 Bill Summary</h3>
        </div>
        <div class="bill-row"><span>Item Total</span>       <span id="c-sub" style="font-weight:700;">₹0</span></div>
        <div class="bill-row"><span>Delivery Fee</span>     <span style="font-weight:700;color:#10b981;">₹40</span></div>
        <div class="bill-row"><span>Packaging</span>        <span style="font-weight:700;">₹10</span></div>
        <div class="bill-row"><span>GST (5%)</span>         <span id="c-tax" style="font-weight:700;">₹0</span></div>
        <div class="bill-row" id="c-disc-row" style="display:none;">
            <span style="color:#10b981;font-weight:700;">🎟️ Discount</span>
            <span id="c-disc" style="color:#10b981;font-weight:800;">−₹0</span>
        </div>
        <hr class="bill-divider">
        <div class="bill-total">
            <span>Grand Total</span>
            <span id="c-grand">₹0</span>
        </div>
    </div>

    <!-- PAYMENT METHOD -->
    <div class="section-card">
        <div class="section-head">
            <h3>💳 Payment Method</h3>
            <a class="edit-link" onclick="goBack()">✏️ Change</a>
        </div>
        <div class="pay-badge-row">
            <div class="pay-badge-icon" id="c-pay-icon">💵</div>
            <div>
                <div class="pay-badge-name" id="c-pay-name">Cash on Delivery</div>
                <div class="pay-badge-sub"  id="c-pay-sub">Pay when your order arrives</div>
            </div>
        </div>
    </div>

    <!-- CONFIRM BUTTON -->
    <div class="confirm-btn-wrap">
        <button class="btn-confirm" id="confirmBtn" onclick="placeOrder()">
            🚀 Place Order Now — Pay ₹<span id="grandFinal">0</span>
        </button>
        <div class="secure-note">🔒 By confirming you agree to our Terms of Service</div>
    </div>

    <!-- Cashfree notice / status container -->
    <div id="cashfree-container" style="display:none; margin-top:18px;"></div>

</div>

<!-- LOADING -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
    <div class="loading-text">Placing your order…</div>
    <div class="loading-sub">Notifying the restaurant 🍽️</div>
</div>

<script>
// ── LOAD CHECKOUT DATA ────────────────────────────────────
const data = JSON.parse(localStorage.getItem('cravingo_checkout') || 'null');

if (!data || !data.cart || data.cart.length === 0) {
    document.querySelector('.page-wrap').innerHTML = `
        <div style="text-align:center;padding:60px 20px;background:#fff;border-radius:18px;border:1px solid #e8e8e8;">
            <div style="font-size:50px;margin-bottom:14px;">⚠️</div>
            <h3 style="font-size:22px;font-weight:900;margin-bottom:8px;">No checkout data found</h3>
            <p style="color:#888;margin-bottom:20px;">Please start from the cart again.</p>
            <a href="place_order.php" style="background:linear-gradient(135deg,#e23744,#ff5252);color:#fff;
               text-decoration:none;padding:12px 28px;border-radius:10px;font-weight:800;">
               Go to Menu →
            </a>
        </div>`;
} else {
    renderConfirm();
}

function renderConfirm() {
    // Address
    document.getElementById('c-name').textContent    = data.customer || '—';
    document.getElementById('c-phone').textContent   = data.phone    || '—';
    document.getElementById('c-address').textContent = data.address  || '—';
    document.getElementById('c-city').textContent    = data.city     || '—';
    document.getElementById('c-time').textContent    = data.timeSlot || 'ASAP';
    if (!data.city) document.getElementById('c-city-row').style.display = 'none';

    // Items
    document.getElementById('confirmItems').innerHTML = data.cart.map(item => `
        <div class="item-row">
            <div>
                <div class="item-name">${item.name}</div>
                <div class="item-qty">₹${item.price} each</div>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
                <span style="font-size:13px;color:#888;">x${item.quantity}</span>
                <div class="item-price">₹${item.price * item.quantity}</div>
            </div>
        </div>`).join('');

    // Bill
    document.getElementById('c-sub').textContent  = '₹' + data.subtotal;
    document.getElementById('c-tax').textContent  = '₹' + data.tax;
    document.getElementById('c-grand').textContent = '₹' + data.grand;
    document.getElementById('grandFinal').textContent = data.grand;

    if (data.discount > 0) {
        document.getElementById('c-disc-row').style.display = 'flex';
        document.getElementById('c-disc').textContent = '−₹' + data.discount;
    }

    // Payment
    const payMap = {
        cod      : { icon:'💵', name:'Cash on Delivery',  sub:'Pay when your order arrives'     },
        upi      : { icon:'📱', name:'UPI Payment',        sub:'Instant payment via UPI'          },
        card     : { icon:'💳', name:'Credit / Debit Card',sub:'Charged when order is placed'    },
        wallet   : { icon:'👛', name:'Cravingo Wallet',    sub:'Instant + 5% cashback earned'    },
        cashfree : { icon:'₹',  name:'Cashfree Payments', sub:'UPI, Cards, Net Banking & Wallets' },
    };
    const pm = payMap[data.payment] || payMap.cod;
    document.getElementById('c-pay-icon').textContent = pm.icon;
    document.getElementById('c-pay-name').textContent = pm.name;
    document.getElementById('c-pay-sub').textContent  = pm.sub;
}

function goBack() { window.location.href = 'checkout.php'; }

// ── PLACE ORDER ────────────────────────────────────────────
// Shared function that creates the local DB order first, then
// either redirects to order.php (COD/non-Cashfree) or triggers
// the Cashfree modal checkout flow.

let _placedOrderCode = null; // Stores order_code after local order is created

function placeOrder() {
    if (!data) return;

    // If Cashfree is selected, use the Cashfree flow
    if (data.payment === 'cashfree') {
        initCashfreeFlow();
        return;
    }

    // ── Non-Cashfree payment methods (COD, UPI, Card, Wallet) ──
    const btn = document.getElementById('confirmBtn');
    btn.disabled = true;
    document.getElementById('loadingOverlay').classList.add('show');
    document.querySelector('.loading-text').textContent = 'Placing your order…';
    document.querySelector('.loading-sub').textContent  = 'Notifying the restaurant 🍽️';

    _createLocalOrder(data.payment || 'cod')
        .then(res => {
            if (res.success) {
                _saveLastOrder(res);
                _clearCart();
                window.location.href = 'order.php?code=' + encodeURIComponent(res.order_code);
            } else {
                document.getElementById('loadingOverlay').classList.remove('show');
                btn.disabled = false;
                alert('❌ Order failed: ' + (res.message || 'Unknown error. Please try again.'));
            }
        })
        .catch(() => {
            document.getElementById('loadingOverlay').classList.remove('show');
            btn.disabled = false;
            alert('❌ Network error. Make sure XAMPP Apache & MySQL are running.');
        });
}

// ── CREATE LOCAL ORDER (shared by all payment methods) ────────
function _createLocalOrder(paymentMethod) {
    const loggedInUser = JSON.parse(localStorage.getItem('zomatoLoggedIn') || 'null');
    const userId = loggedInUser ? (loggedInUser.id || loggedInUser.uid || 0) : 0;

    return fetch('process_order.php', {
        method : 'POST',
        headers: { 'Content-Type': 'application/json' },
        body   : JSON.stringify({
            customer  : data.customer,
            phone     : data.phone,
            address   : data.address,
            city      : data.city     || '',
            landmark  : data.landmark || '',
            restaurant: data.restaurant,
            items     : data.cart,
            user_id   : userId,
            payment   : paymentMethod,
            discount  : data.discount || 0,
            coupon    : data.coupon   || '',
        })
    }).then(r => r.json());
}

function _saveLastOrder(res) {
    localStorage.setItem('cravingo_last_order', JSON.stringify({
        order_code : res.order_code,
        total      : res.total_amount,
        restaurant : data.restaurant,
        customer   : data.customer,
        address    : data.address,
        payment    : data.payment,
        cart       : data.cart,
        placed_at  : new Date().toISOString(),
    }));
}

function _clearCart() {
    localStorage.removeItem('zomatoCart');
    localStorage.removeItem('cravingo_cart');
    localStorage.removeItem('cravingo_checkout');
}

// ─────────────────────────────────────────────────────────────
// CASHFREE INTEGRATION
// Seamless modal checkout using Cashfree JS SDK v3
// ─────────────────────────────────────────────────────────────

function initCashfreeFlow() {
    const btn = document.getElementById('confirmBtn');
    btn.disabled = true;
    document.getElementById('loadingOverlay').classList.add('show');
    document.querySelector('.loading-text').textContent = 'Preparing your order…';
    document.querySelector('.loading-sub').textContent  = 'Connecting to Cashfree 🔒';

    // 1. Pre-create local DB order
    _createLocalOrder('cashfree')
        .then(res => {
            if (!res.success) {
                document.getElementById('loadingOverlay').classList.remove('show');
                btn.disabled = false;
                alert('❌ Order setup failed: ' + (res.message || 'Please try again.'));
                return;
            }

            _placedOrderCode = res.order_code;
            _saveLastOrder(res);

            // 2. Request Cashfree payment session
            document.querySelector('.loading-text').textContent = 'Generating payment session…';

            return fetch('../cashfree/create-order.php', {
                method : 'POST',
                headers: { 'Content-Type': 'application/json' },
                body   : JSON.stringify({ local_order_code: res.order_code })
            })
            .then(r => r.json())
            .then(cfRes => {
                document.getElementById('loadingOverlay').classList.remove('show');

                if (!cfRes.success || !cfRes.payment_session_id) {
                    btn.disabled = false;
                    alert('❌ Cashfree error: ' + (cfRes.message || 'Could not initiate payment session.'));
                    return;
                }

                // 3. Launch Cashfree Modal Checkout
                const cashfree = Cashfree({ mode: "sandbox" });
                cashfree.checkout({
                    paymentSessionId: cfRes.payment_session_id,
                    redirectTarget: "_modal"
                }).then(result => {
                    if (result.error) {
                        btn.disabled = false;
                        alert('⚠️ Payment cancelled or failed: ' + (result.error.message || 'Try again'));
                        return;
                    }

                    // 4. Verify payment with backend
                    document.getElementById('loadingOverlay').classList.add('show');
                    document.querySelector('.loading-text').textContent = 'Confirming payment…';
                    document.querySelector('.loading-sub').textContent  = 'Verifying with Cashfree 🔒';

                    fetch('../cashfree/verify-payment.php', {
                        method : 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body   : JSON.stringify({
                            cf_order_id     : cfRes.cf_order_id,
                            local_order_code: res.order_code,
                        })
                    })
                    .then(r => r.json())
                    .then(vRes => {
                        document.getElementById('loadingOverlay').classList.remove('show');
                        if (vRes.success && vRes.payment_status === 'paid') {
                            _clearCart();
                            window.location.href = 'order.php?code=' + encodeURIComponent(res.order_code) + '&payment=cashfree_paid';
                        } else {
                            btn.disabled = false;
                            alert('⚠️ Payment not confirmed: ' + (vRes.message || 'Please contact support.'));
                        }
                    })
                    .catch(() => {
                        document.getElementById('loadingOverlay').classList.remove('show');
                        btn.disabled = false;
                        alert('⚠️ Network error during payment verification. Please check your order status.');
                    });
                });
            });
        })
        .catch(() => {
            document.getElementById('loadingOverlay').classList.remove('show');
            btn.disabled = false;
            alert('❌ Network error. Make sure XAMPP is running.');
        });
}
</script>

</body>
</html>
