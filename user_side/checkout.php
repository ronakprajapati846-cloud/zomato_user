<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — Cravingo Bite Rush</title>
    <link rel="stylesheet" href="zomato-common.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        body { background: #f8fafc; color: #1c1c1c; min-height: 100vh; }

        /* ── NAV ── */
        .zomato-header {
            background: #fff; border-bottom: 1px solid #e8e8e8;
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
        .logo-text .brand-name { font-size: 22px; font-weight: 900; color: #e23744; display: block; line-height: 1; }
        .logo-text .brand-tag  { font-size: 10px; font-weight: 700; color: #696969; letter-spacing: 2px; text-transform: uppercase; display: block; margin-top: 3px; }
        .header-link {
            color: #333; text-decoration: none; font-size: 14px; font-weight: 600;
            padding: 8px 14px; border-radius: 8px; transition: 0.2s;
        }
        .header-link:hover { color: #e23744; background: #fff5f5; }

        /* ── PROGRESS STEPS ── */
        .progress-bar {
            background: #fff; border-bottom: 1px solid #f0f0f0;
            padding: 16px 0; text-align: center;
        }
        .steps {
            display: inline-flex; align-items: center; gap: 0;
            font-size: 13px; font-weight: 700;
        }
        .step {
            display: flex; align-items: center; gap: 8px;
            padding: 8px 20px; border-radius: 50px; color: #999;
        }
        .step.done  { color: #10b981; }
        .step.active{ background: #fff5f5; color: #e23744; }
        .step-num {
            width: 26px; height: 26px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 900; background: #f0f0f0; color: #999;
        }
        .step.done .step-num  { background: #10b981; color: #fff; }
        .step.active .step-num{ background: #e23744; color: #fff; }
        .step-sep { color: #ddd; font-size: 18px; margin: 0 -4px; }

        /* ── MAIN LAYOUT ── */
        .checkout-wrap {
            max-width: 1100px; margin: 32px auto 80px;
            padding: 0 30px;
            display: grid; grid-template-columns: 1fr 380px; gap: 28px;
        }

        /* ── CARD ── */
        .card {
            background: #fff; border: 1px solid #e8e8e8;
            border-radius: 18px; padding: 28px 30px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.05);
            margin-bottom: 22px;
        }
        .card-title {
            font-size: 18px; font-weight: 900; color: #1c1c1c;
            margin-bottom: 20px; padding-bottom: 14px;
            border-bottom: 1px solid #f0f0f0;
            display: flex; align-items: center; gap: 9px;
        }

        /* ── DELIVERY ADDRESS ── */
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
        .form-row.single { grid-template-columns: 1fr; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label { font-size: 12px; font-weight: 800; color: #555; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-input {
            width: 100%; padding: 12px 14px;
            background: #f8fafc; border: 1.5px solid #e8e8e8;
            border-radius: 10px; font-size: 14px; color: #1c1c1c;
            outline: none; transition: 0.2s;
        }
        .form-input:focus { border-color: #e23744; background: #fff; box-shadow: 0 0 0 3px rgba(226,55,68,0.08); }
        .form-input.error { border-color: #ef4444; }

        /* ── SAVED ADDRESSES ── */
        .addr-options { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 18px; }
        .addr-option {
            border: 1.5px solid #e8e8e8; border-radius: 12px; padding: 14px 16px;
            cursor: pointer; transition: 0.2s; display: flex; align-items: flex-start; gap: 10px;
        }
        .addr-option.selected { border-color: #e23744; background: #fff5f5; }
        .addr-option input[type="radio"] { margin-top: 2px; accent-color: #e23744; }
        .addr-label { font-size: 13px; font-weight: 700; color: #1c1c1c; margin-bottom: 3px; }
        .addr-text  { font-size: 12px; color: #888; line-height: 1.4; }

        /* ── DELIVERY TIME ── */
        .time-pills { display: flex; gap: 10px; flex-wrap: wrap; }
        .time-pill {
            border: 1.5px solid #e8e8e8; border-radius: 10px; padding: 10px 18px;
            cursor: pointer; font-size: 13px; font-weight: 700;
            color: #444; transition: 0.2s; text-align: center;
        }
        .time-pill.selected { border-color: #e23744; background: #fff5f5; color: #e23744; }

        /* ── PAYMENT METHOD ── */
        .pay-options { display: flex; flex-direction: column; gap: 12px; }
        .pay-option {
            display: flex; align-items: center; gap: 14px;
            border: 1.5px solid #e8e8e8; border-radius: 12px; padding: 16px 18px;
            cursor: pointer; transition: 0.2s;
        }
        .pay-option.selected { border-color: #e23744; background: #fff5f5; }
        .pay-option input[type="radio"] { accent-color: #e23744; width: 16px; height: 16px; flex-shrink: 0; }
        .pay-icon { font-size: 22px; }
        .pay-label  { font-size: 15px; font-weight: 800; color: #1c1c1c; }
        .pay-sublabel{ font-size: 12px; color: #888; margin-top: 2px; }
        .pay-badge {
            margin-left: auto; background: #ecfdf5; color: #059669;
            border: 1px solid #a7f3d0; padding: 3px 10px;
            border-radius: 20px; font-size: 11px; font-weight: 800;
        }

        /* UPI input (shown on UPI select) */
        #upiInputWrap { display: none; margin-top: 12px; }

        /* ── COUPON ── */
        .coupon-row { display: flex; gap: 10px; }
        .coupon-row .form-input { flex: 1; }
        .btn-apply-coupon {
            background: #fff; color: #e23744; border: 1.5px solid #e23744;
            padding: 0 22px; border-radius: 10px; font-size: 14px; font-weight: 800;
            cursor: pointer; transition: 0.2s; white-space: nowrap;
        }
        .btn-apply-coupon:hover { background: #e23744; color: #fff; }
        .coupon-msg { font-size: 13px; margin-top: 8px; font-weight: 700; }
        .coupon-msg.ok  { color: #10b981; }
        .coupon-msg.err { color: #ef4444; }

        /* ── ORDER SUMMARY (right column) ── */
        .summary-card {
            background: #fff; border: 1px solid #e8e8e8; border-radius: 18px;
            padding: 28px; box-shadow: 0 4px 18px rgba(0,0,0,0.05);
            position: sticky; top: 88px; height: fit-content;
        }
        .summary-title { font-size: 18px; font-weight: 900; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid #f0f0f0; }
        .s-item-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 9px 0; border-bottom: 1px solid #f8f8f8;
        }
        .s-item-name  { font-size: 14px; color: #333; font-weight: 600; }
        .s-item-qty   { font-size: 12px; color: #888; margin-top: 2px; }
        .s-item-price { font-size: 14px; font-weight: 800; color: #1c1c1c; }
        .bill-row {
            display: flex; justify-content: space-between;
            padding: 9px 0; font-size: 14px; color: #555;
        }
        .bill-divider { border: none; border-top: 2px dashed #e8e8e8; margin: 6px 0; }
        .bill-total {
            display: flex; justify-content: space-between;
            font-size: 18px; font-weight: 900; color: #1c1c1c;
            padding-top: 10px;
        }
        .bill-total span:last-child { color: #e23744; }
        .savings-pill {
            background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0;
            border-radius: 8px; padding: 10px 14px; font-size: 13px; font-weight: 800;
            margin-top: 14px; text-align: center;
        }
        .btn-place {
            width: 100%; padding: 16px;
            background: linear-gradient(135deg, #e23744, #ff5252);
            color: #fff; border: none; border-radius: 12px;
            font-size: 16px; font-weight: 800; margin-top: 18px;
            cursor: pointer; transition: 0.2s;
            box-shadow: 0 4px 18px rgba(226,55,68,0.4);
        }
        .btn-place:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(226,55,68,0.55); }
        .btn-place:disabled { opacity: 0.6; cursor: default; transform: none; }
        .secure-note {
            text-align: center; font-size: 12px; color: #999;
            margin-top: 12px; display: flex; align-items: center; justify-content: center; gap: 5px;
        }

        /* ── EMPTY CART ── */
        .empty-cart-box {
            background: #fff; border: 1px solid #e8e8e8; border-radius: 18px;
            padding: 60px 20px; text-align: center; grid-column: 1 / -1;
        }

        /* ── LOADING OVERLAY ── */
        .loading-overlay {
            position: fixed; inset: 0; background: rgba(255,255,255,0.85);
            display: none; align-items: center; justify-content: center;
            z-index: 9999; flex-direction: column; gap: 14px;
        }
        .loading-overlay.show { display: flex; }
        .spinner {
            width: 48px; height: 48px; border: 4px solid #f0f0f0;
            border-top-color: #e23744; border-radius: 50%;
            animation: spin 0.75s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 860px) {
            .checkout-wrap { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
            .addr-options { grid-template-columns: 1fr; }
            .zomato-header { padding: 0 20px; }
            .checkout-wrap { padding: 0 20px; }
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
            <span class="brand-tag">Checkout</span>
        </div>
    </a>
    <div style="display:flex;align-items:center;gap:14px;">
        <a href="place_order.php" class="header-link">← Back to Menu</a>
        <a href="cravingo-account.php" class="header-link">👤 Account</a>
    </div>
</nav>

<!-- PROGRESS STEPS -->
<div class="progress-bar">
    <div class="steps">
        <div class="step done">
            <div class="step-num">✓</div>
            <span>Cart</span>
        </div>
        <div class="step-sep">›</div>
        <div class="step active">
            <div class="step-num">2</div>
            <span>Checkout</span>
        </div>
        <div class="step-sep">›</div>
        <div class="step">
            <div class="step-num">3</div>
            <span>Confirm Order</span>
        </div>
        <div class="step-sep">›</div>
        <div class="step">
            <div class="step-num">4</div>
            <span>Track Order</span>
        </div>
    </div>
</div>

<!-- MAIN -->
<div class="checkout-wrap" id="mainWrap">

    <!-- ── LEFT COLUMN ── -->
    <div id="leftCol">

        <!-- SAVED ADDRESSES -->
        <div class="card">
            <div class="card-title">📍 Delivery Address</div>

            <div class="addr-options">
                <label class="addr-option selected" id="addrOpt0" onclick="selectAddr(0)">
                    <input type="radio" name="savedAddr" value="0" checked>
                    <div>
                        <div class="addr-label">🏠 Home</div>
                        <div class="addr-text" id="savedAddrText0">Loading…</div>
                    </div>
                </label>
                <label class="addr-option" id="addrOpt1" onclick="selectAddr(1)">
                    <input type="radio" name="savedAddr" value="1">
                    <div>
                        <div class="addr-label">➕ New Address</div>
                        <div class="addr-text">Enter a different delivery address</div>
                    </div>
                </label>
            </div>

            <!-- NEW ADDRESS FORM (shown when "New Address" selected) -->
            <div id="newAddrForm" style="display:none;">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" id="custName" class="form-input" placeholder="Rohit Sharma">
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" id="custPhone" class="form-input" placeholder="+91 98200 12345">
                    </div>
                </div>
                <div class="form-row single">
                    <div class="form-group">
                        <label>Street Address / Flat No.</label>
                        <input type="text" id="custAddress" class="form-input" placeholder="Flat 302, Sea View Apartments, Bandra West">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" id="custCity" class="form-input" placeholder="Mumbai">
                    </div>
                    <div class="form-group">
                        <label>Landmark (optional)</label>
                        <input type="text" id="custLandmark" class="form-input" placeholder="Near Lilavati Hospital">
                    </div>
                </div>
            </div>

            <!-- SAVED ADDRESS DISPLAY -->
            <div id="savedAddrDisplay">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" id="savedName" class="form-input" placeholder="Your name">
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" id="savedPhone" class="form-input" placeholder="+91 98200 12345">
                    </div>
                </div>
            </div>
        </div>

        <!-- DELIVERY TIME SLOT -->
        <div class="card">
            <div class="card-title">⏰ Delivery Time</div>
            <div class="time-pills">
                <div class="time-pill selected" onclick="selectTime(this, 'ASAP')">🚀 ASAP (30-40 min)</div>
                <div class="time-pill" onclick="selectTime(this, '45-60 min')">🕐 45–60 min</div>
                <div class="time-pill" onclick="selectTime(this, '60-90 min')">🕑 60–90 min</div>
            </div>
        </div>

        <!-- PAYMENT METHOD -->
        <div class="card">
            <div class="card-title">💳 Payment Method</div>
            <div class="pay-options">

                <label class="pay-option selected" id="payOpt-cod" onclick="selectPay('cod')">
                    <input type="radio" name="payment" value="cod" checked>
                    <div class="pay-icon">💵</div>
                    <div>
                        <div class="pay-label">Cash on Delivery</div>
                        <div class="pay-sublabel">Pay with cash when your order arrives</div>
                    </div>
                    <span class="pay-badge">Popular</span>
                </label>

                <label class="pay-option" id="payOpt-upi" onclick="selectPay('upi')">
                    <input type="radio" name="payment" value="upi">
                    <div class="pay-icon">📱</div>
                    <div style="flex:1;">
                        <div class="pay-label">UPI Payment</div>
                        <div class="pay-sublabel">GPay, PhonePe, Paytm, BHIM</div>
                        <div id="upiInputWrap">
                            <input type="text" id="upiId" class="form-input" style="margin-top:10px;"
                                placeholder="yourname@upi" oninput="validateUPI(this)">
                            <div id="upiMsg" style="font-size:12px;margin-top:4px;"></div>
                        </div>
                    </div>
                </label>

                <label class="pay-option" id="payOpt-card" onclick="selectPay('card')">
                    <input type="radio" name="payment" value="card">
                    <div class="pay-icon">💳</div>
                    <div>
                        <div class="pay-label">Credit / Debit Card</div>
                        <div class="pay-sublabel">Visa, Mastercard, RuPay</div>
                    </div>
                </label>

                <label class="pay-option" id="payOpt-wallet" onclick="selectPay('wallet')">
                    <input type="radio" name="payment" value="wallet">
                    <div class="pay-icon">👛</div>
                    <div>
                        <div class="pay-label">Cravingo Wallet</div>
                        <div class="pay-sublabel">Instant payment, extra 5% cashback</div>
                    </div>
                    <span class="pay-badge" style="background:#fef9c3;color:#a16207;border-color:#fde047;">5% CB</span>
                </label>

                <label class="pay-option" id="payOpt-cashfree" onclick="selectPay('cashfree')">
                    <input type="radio" name="payment" value="cashfree">
                    <div class="pay-icon" style="background:#eef2ff;color:#4f46e5;font-weight:900;">₹</div>
                    <div>
                        <div class="pay-label">Cashfree Payments</div>
                        <div class="pay-sublabel">UPI, Cards, Net Banking & Wallets</div>
                    </div>
                    <span class="pay-badge" style="background:#eff6ff;color:#2563eb;border-color:#bfdbfe;">Instant</span>
                </label>

            </div>
        </div>

        <!-- COUPON CODE -->
        <div class="card">
            <div class="card-title">🎟️ Promo Code</div>
            <div class="coupon-row">
                <input type="text" id="couponInput" class="form-input" placeholder="Enter coupon code (e.g. CRAVE50)">
                <button class="btn-apply-coupon" onclick="applyCoupon()">Apply</button>
            </div>
            <div class="coupon-msg" id="couponMsg"></div>
        </div>

    </div><!-- /leftCol -->

    <!-- ── RIGHT COLUMN: ORDER SUMMARY ── -->
    <div>
        <div class="summary-card">
            <div class="summary-title">🧾 Order Summary</div>

            <!-- Items list -->
            <div id="summaryItems"></div>

            <!-- Bill breakdown -->
            <div style="margin-top:14px;">
                <div class="bill-row">
                    <span>Item Total</span>
                    <span id="billSubtotal" style="font-weight:700;color:#1c1c1c;">₹0</span>
                </div>
                <div class="bill-row">
                    <span>Delivery Fee</span>
                    <span style="color:#10b981;font-weight:700;">₹40</span>
                </div>
                <div class="bill-row">
                    <span>Packaging Charges</span>
                    <span style="font-weight:700;color:#1c1c1c;">₹10</span>
                </div>
                <div class="bill-row">
                    <span>GST & Taxes (5%)</span>
                    <span id="billTax" style="font-weight:700;color:#1c1c1c;">₹0</span>
                </div>
                <div class="bill-row" id="discountRow" style="display:none;">
                    <span style="color:#10b981;font-weight:700;">🎟️ Coupon Discount</span>
                    <span id="billDiscount" style="color:#10b981;font-weight:800;">−₹0</span>
                </div>
                <hr class="bill-divider">
                <div class="bill-total">
                    <span>Grand Total</span>
                    <span id="billGrand">₹0</span>
                </div>
            </div>

            <!-- Savings pill -->
            <div class="savings-pill" id="savingsPill" style="display:none;">
                🎉 You're saving <strong id="savingsAmt">₹0</strong> on this order!
            </div>

            <button class="btn-place" id="placeBtn" onclick="proceedToConfirm()">
                Review & Confirm Order →
            </button>
            <div class="secure-note">🔒 100% Safe & Secure Checkout</div>
        </div>
    </div>

</div><!-- /checkout-wrap -->

<!-- LOADING OVERLAY -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
    <div style="font-size:15px;font-weight:700;color:#333;">Saving your order details…</div>
</div>

<script>
// ── STATE ──────────────────────────────────────────────────
let cart        = JSON.parse(localStorage.getItem('zomatoCart') || localStorage.getItem('cravingo_cart') || '[]');
let discount    = 0;
let couponCode  = '';
let selectedPay = 'cod';
let selectedTime= 'ASAP';
let useNewAddr  = false;

const DELIVERY_FEE  = 40;
const PACKAGING_FEE = 10;
const TAX_RATE      = 0.05;

// ── LOAD SAVED USER INFO ────────────────────────────────────
let loggedIn = JSON.parse(localStorage.getItem('zomatoLoggedIn') || 'null');

async function initCheckout() {
    // Try PHP session first (works for PHP-session logins)
    try {
        const res  = await fetch('../php/get_session_user.php', { credentials: 'include' });
        const data = await res.json();
        if (data.success && data.user) {
            // Merge session data into loggedIn (session is authoritative)
            loggedIn = Object.assign(loggedIn || {}, {
                name  : data.user.name  || (loggedIn && loggedIn.name)  || '',
                phone : data.user.phone || (loggedIn && loggedIn.phone) || '',
                email : data.user.email || (loggedIn && loggedIn.email) || '',
                address: data.user.address || (loggedIn && loggedIn.address) || '',
                city  : data.user.city  || (loggedIn && loggedIn.city)  || '',
            });
        }
    } catch (_) { /* network error — fall through to localStorage */ }

    if (loggedIn) {
        document.getElementById('savedName').value  = loggedIn.name  || '';
        document.getElementById('savedPhone').value = loggedIn.phone || '';
        document.getElementById('savedAddrText0').textContent =
            (loggedIn.address || 'No saved address — please enter below');
        // Pre-fill new addr form too
        document.getElementById('custName').value  = loggedIn.name  || '';
        document.getElementById('custPhone').value = loggedIn.phone || '';
    }

    renderSummary();
}

// ── EMPTY CART GUARD ────────────────────────────────────────
if (cart.length === 0) {
    document.getElementById('mainWrap').innerHTML = `
        <div class="empty-cart-box">
            <div style="font-size:50px;margin-bottom:14px;">🛒</div>
            <h3 style="font-size:22px;font-weight:900;margin-bottom:8px;">Your cart is empty</h3>
            <p style="color:#888;margin-bottom:20px;">Add delicious items from our menu first.</p>
            <a href="place_order.php" style="background:linear-gradient(135deg,#e23744,#ff5252);color:#fff;
               text-decoration:none;padding:12px 28px;border-radius:10px;font-weight:800;font-size:14px;">
               Browse Menu →
            </a>
        </div>`;
}

// ── ADDRESS SELECTION ───────────────────────────────────────
function selectAddr(idx) {
    document.querySelectorAll('.addr-option').forEach((el, i) => {
        el.classList.toggle('selected', i === idx);
    });
    useNewAddr = (idx === 1);
    document.getElementById('newAddrForm').style.display    = useNewAddr ? 'block' : 'none';
    document.getElementById('savedAddrDisplay').style.display = useNewAddr ? 'none'  : 'block';
}

// ── DELIVERY TIME ───────────────────────────────────────────
function selectTime(el, val) {
    document.querySelectorAll('.time-pill').forEach(p => p.classList.remove('selected'));
    el.classList.add('selected');
    selectedTime = val;
}

// ── PAYMENT SELECTION ───────────────────────────────────────
function selectPay(method) {
    selectedPay = method;
    ['cod','upi','card','wallet','cashfree'].forEach(m => {
        document.getElementById('payOpt-' + m).classList.toggle('selected', m === method);
    });
    document.getElementById('upiInputWrap').style.display = (method === 'upi') ? 'block' : 'none';
    recalc();
}

function validateUPI(el) {
    const msg = document.getElementById('upiMsg');
    if (/^[\w.\-+]+@[a-zA-Z]+$/.test(el.value)) {
        msg.style.color = '#10b981'; msg.textContent = '✓ Valid UPI ID';
    } else if (el.value.length > 3) {
        msg.style.color = '#ef4444'; msg.textContent = 'Invalid UPI ID format';
    } else { msg.textContent = ''; }
}

// ── COUPON ──────────────────────────────────────────────────
const COUPONS = {
    'CRAVE50'  : { type:'percent', val:50, max:150, label:'50% OFF (max ₹150)' },
    'FLAT100'  : { type:'flat',    val:100,         label:'₹100 OFF'           },
    'NEWUSER'  : { type:'percent', val:20, max:80,  label:'20% OFF for new users' },
    'FREESHIP' : { type:'flat',    val:40,          label:'Free Delivery!'      },
};

function applyCoupon() {
    const code = document.getElementById('couponInput').value.trim().toUpperCase();
    const msg  = document.getElementById('couponMsg');
    if (!code) { msg.className = 'coupon-msg err'; msg.textContent = 'Please enter a coupon code.'; return; }
    if (!COUPONS[code]) { msg.className = 'coupon-msg err'; msg.textContent = '❌ Invalid coupon code.'; discount = 0; couponCode = ''; recalc(); return; }
    const c = COUPONS[code];
    const sub = cart.reduce((s, i) => s + i.price * i.quantity, 0);
    if (c.type === 'percent') {
        discount = Math.min(Math.round(sub * c.val / 100), c.max || Infinity);
    } else {
        discount = c.val;
    }
    couponCode = code;
    msg.className = 'coupon-msg ok';
    msg.textContent = '✅ ' + c.label + ' — saving ₹' + discount + '!';
    recalc();
}

// ── RECALCULATE TOTALS ───────────────────────────────────────
function recalc() {
    const sub   = cart.reduce((s, i) => s + i.price * i.quantity, 0);
    const tax   = Math.round(sub * TAX_RATE);
    let   grand = sub + DELIVERY_FEE + PACKAGING_FEE + tax - discount;
    // Wallet gives 5% extra cashback (applied as discount for display)
    const walletCB = selectedPay === 'wallet' ? Math.round(sub * 0.05) : 0;
    grand -= walletCB;
    const totalSavings = discount + walletCB;

    document.getElementById('billSubtotal').textContent = '₹' + sub;
    document.getElementById('billTax').textContent      = '₹' + tax;
    document.getElementById('billGrand').textContent    = '₹' + Math.max(grand, 0);

    const discRow = document.getElementById('discountRow');
    const discAmt = discount + walletCB;
    if (discAmt > 0) {
        discRow.style.display = 'flex';
        document.getElementById('billDiscount').textContent = '−₹' + discAmt;
    } else {
        discRow.style.display = 'none';
    }

    if (totalSavings > 0) {
        document.getElementById('savingsPill').style.display = 'block';
        document.getElementById('savingsAmt').textContent = '₹' + totalSavings;
    } else {
        document.getElementById('savingsPill').style.display = 'none';
    }
}

// ── RENDER SUMMARY ITEMS ─────────────────────────────────────
function renderSummary() {
    const el  = document.getElementById('summaryItems');
    const sub = cart.reduce((s, i) => s + i.price * i.quantity, 0);
    el.innerHTML = cart.map(item => `
        <div class="s-item-row">
            <div>
                <div class="s-item-name">${item.name}</div>
                <div class="s-item-qty">${item.restaurant || ''} • x${item.quantity}</div>
            </div>
            <div class="s-item-price">₹${item.price * item.quantity}</div>
        </div>`).join('');
    recalc();
}

// ── GET DELIVERY DETAILS ─────────────────────────────────────
function getDeliveryDetails() {
    if (useNewAddr) {
        return {
            name    : document.getElementById('custName').value.trim(),
            phone   : document.getElementById('custPhone').value.trim(),
            address : document.getElementById('custAddress').value.trim(),
            city    : document.getElementById('custCity').value.trim(),
            landmark: document.getElementById('custLandmark').value.trim(),
        };
    }
    return {
        name    : document.getElementById('savedName').value.trim(),
        phone   : document.getElementById('savedPhone').value.trim(),
        address : (loggedIn && loggedIn.address) ? loggedIn.address : '',
        city    : (loggedIn && loggedIn.city)    ? loggedIn.city    : '',
        landmark: '',
    };
}

// ── VALIDATION ───────────────────────────────────────────────
function validate() {
    const d = getDeliveryDetails();
    if (!d.name)    { alert('Please enter your full name.');            return false; }
    if (!d.phone)   { alert('Please enter your phone number.');         return false; }
    if (!d.address) { alert('Please enter your delivery address.');     return false; }
    if (selectedPay === 'upi') {
        const upi = document.getElementById('upiId').value.trim();
        if (!upi || !/^[\w.\-+]+@[a-zA-Z]+$/.test(upi)) {
            alert('Please enter a valid UPI ID.'); return false;
        }
    }
    return true;
}

// ── PROCEED TO CONFIRM ───────────────────────────────────────
function proceedToConfirm() {
    if (cart.length === 0) return;
    if (!validate()) return;

    const d   = getDeliveryDetails();
    const sub = cart.reduce((s, i) => s + i.price * i.quantity, 0);
    const tax = Math.round(sub * TAX_RATE);
    const walletCB = selectedPay === 'wallet' ? Math.round(sub * 0.05) : 0;
    const grand = Math.max(sub + DELIVERY_FEE + PACKAGING_FEE + tax - discount - walletCB, 0);

    // Save checkout session to localStorage for confirm_order page
    const checkoutData = {
        customer : d.name,
        phone    : d.phone,
        address  : d.address,
        city     : d.city,
        landmark : d.landmark,
        payment  : selectedPay,
        timeSlot : selectedTime,
        coupon   : couponCode,
        discount : discount + walletCB,
        subtotal : sub,
        tax      : tax,
        delivery_fee: DELIVERY_FEE,
        packaging: PACKAGING_FEE,
        grand    : grand,
        cart     : cart,
        restaurant: cart[0] ? (cart[0].restaurant || 'Pizza Palace') : 'Pizza Palace',
    };
    localStorage.setItem('cravingo_checkout', JSON.stringify(checkoutData));

    document.getElementById('loadingOverlay').classList.add('show');
    setTimeout(() => { window.location.href = 'confirm_order.php'; }, 700);
}

// ── INIT ──────────────────────────────────────────────────────
initCheckout();
</script>

</body>
</html>
