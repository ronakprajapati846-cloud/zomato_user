<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Restaurant Partner Portal — Cravingo</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../zomato-common.css">
<style>
:root {
    --bg: #080a12;
    --panel: #0f1220;
    --panel2: #141826;
    --primary: #e23744;
    --primary2: #ff5b65;
    --primary-gradient: linear-gradient(135deg, #e23744 0%, #ff5b65 100%);
    --font-primary: 'Inter', 'Plus Jakarta Sans', system-ui, sans-serif;
    --font-display: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
}

*, *::before, *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

html {
    background: var(--bg);
}

body {
    background: var(--bg);
    color: #fff;
    font-family: var(--font-primary);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    -webkit-font-smoothing: antialiased;
}

a { text-decoration: none; color: inherit; }

/* ── NAV ─────────────────────────────────────────────── */
.partner-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 48px;
    height: 68px;
    background: rgba(15, 18, 32, 0.92);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-bottom: 1px solid rgba(255,255,255,0.07);
    position: sticky;
    top: 0;
    z-index: 100;
}

.nav-logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.nav-logo-icon {
    font-size: 26px;
    line-height: 1;
}

.nav-logo-text {
    font-family: var(--font-display);
    font-size: 21px;
    font-weight: 900;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: -0.3px;
}

.nav-logo-badge {
    font-size: 11px;
    font-weight: 700;
    color: rgba(255,255,255,0.45);
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-left: 2px;
    margin-top: 2px;
    display: block;
    line-height: 1;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 14px;
}

.nav-link-plain {
    font-size: 13px;
    font-weight: 600;
    color: rgba(255,255,255,0.6);
    padding: 7px 14px;
    border-radius: 8px;
    transition: color 0.2s;
}
.nav-link-plain:hover { color: #fff; }

.btn-nav-dashboard {
    background: var(--primary-gradient);
    color: #fff;
    border: none;
    border-radius: 9px;
    padding: 9px 20px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: opacity 0.2s, transform 0.15s;
    box-shadow: 0 2px 12px rgba(226,55,68,0.35);
    display: inline-block;
}
.btn-nav-dashboard:hover {
    opacity: 0.88;
    transform: translateY(-1px);
}

/* ── HERO ─────────────────────────────────────────────── */
.partner-hero {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 80px 60px;
    max-width: 1260px;
    margin: 0 auto;
    width: 100%;
    gap: 56px;
    flex-wrap: wrap;
}

.partner-hero-left {
    flex: 1;
    min-width: 300px;
    max-width: 600px;
}

.hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(226,55,68,0.12);
    color: var(--primary2);
    border: 1px solid rgba(226,55,68,0.28);
    padding: 6px 16px;
    border-radius: 9999px;
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    margin-bottom: 24px;
}

.partner-hero-left h1 {
    font-family: var(--font-display);
    font-size: 52px;
    font-weight: 900;
    line-height: 1.13;
    margin-bottom: 20px;
    letter-spacing: -1px;
    color: #fff;
}

.partner-hero-left h1 .gradient-text {
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.partner-hero-left p {
    color: rgba(255,255,255,0.58);
    font-size: 16.5px;
    line-height: 1.75;
    margin-bottom: 36px;
    max-width: 500px;
}

.hero-cta-row {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
}

.btn-hero-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--primary-gradient);
    color: #fff;
    border: none;
    border-radius: 12px;
    padding: 14px 28px;
    font-size: 15px;
    font-weight: 800;
    cursor: pointer;
    transition: transform 0.18s, box-shadow 0.18s;
    box-shadow: 0 4px 18px rgba(226,55,68,0.42);
    text-decoration: none;
}
.btn-hero-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 28px rgba(226,55,68,0.60);
}

.btn-hero-outline {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    color: rgba(255,255,255,0.80);
    border: 1.5px solid rgba(255,255,255,0.18);
    border-radius: 12px;
    padding: 14px 28px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: border-color 0.18s, color 0.18s, background 0.18s;
    text-decoration: none;
}
.btn-hero-outline:hover {
    border-color: var(--primary);
    color: #fff;
    background: rgba(226,55,68,0.08);
}

/* ── LOGIN CARD ───────────────────────────────────────── */
.partner-card-login {
    background: var(--panel);
    border: 1px solid rgba(255,255,255,0.09);
    border-radius: 20px;
    padding: 42px 38px;
    width: 100%;
    max-width: 440px;
    box-shadow: 0 24px 60px rgba(0,0,0,0.55);
    flex-shrink: 0;
}

.card-login-header {
    margin-bottom: 28px;
}

.card-login-header h3 {
    font-family: var(--font-display);
    font-size: 24px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 6px;
}

.card-login-header p {
    color: rgba(255,255,255,0.45);
    font-size: 13.5px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: rgba(255,255,255,0.75);
    margin-bottom: 8px;
    letter-spacing: 0.2px;
    text-transform: uppercase;
}

.form-group input {
    width: 100%;
    background: var(--panel2);
    border: 1.5px solid rgba(255,255,255,0.09);
    border-radius: 10px;
    padding: 13px 16px;
    color: #fff;
    font-size: 14px;
    font-family: var(--font-primary);
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.form-group input::placeholder { color: rgba(255,255,255,0.28); }
.form-group input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(226,55,68,0.18);
}

.login-extras {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.remember-row {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.remember-row input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: var(--primary);
    cursor: pointer;
}

.remember-row span {
    font-size: 13px;
    color: rgba(255,255,255,0.55);
    font-weight: 500;
}

.forgot-link {
    font-size: 13px;
    color: var(--primary2);
    font-weight: 600;
    opacity: 0.85;
    transition: opacity 0.2s;
}
.forgot-link:hover { opacity: 1; }

.btn-login {
    width: 100%;
    padding: 14px;
    background: var(--primary-gradient);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 15.5px;
    font-weight: 800;
    font-family: var(--font-display);
    cursor: pointer;
    transition: transform 0.18s, box-shadow 0.18s;
    box-shadow: 0 4px 18px rgba(226,55,68,0.40);
    letter-spacing: 0.2px;
}
.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 26px rgba(226,55,68,0.60);
}
.btn-login:active { transform: translateY(0); }

.card-login-footer {
    text-align: center;
    margin-top: 18px;
    font-size: 13px;
    color: rgba(255,255,255,0.38);
}

.card-login-footer a {
    color: var(--primary2);
    font-weight: 700;
    opacity: 0.9;
    transition: opacity 0.2s;
}
.card-login-footer a:hover { opacity: 1; }

/* ── STATS STRIP ─────────────────────────────────────── */
.partner-stats-strip {
    background: var(--panel);
    border-top: 1px solid rgba(255,255,255,0.07);
    border-bottom: 1px solid rgba(255,255,255,0.07);
    padding: 44px 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0;
    flex-wrap: wrap;
}

.stat-item {
    flex: 1;
    min-width: 160px;
    text-align: center;
    padding: 10px 20px;
    border-right: 1px solid rgba(255,255,255,0.07);
}
.stat-item:last-child { border-right: none; }

.stat-val {
    font-family: var(--font-display);
    font-size: 40px;
    font-weight: 900;
    line-height: 1.1;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-lbl {
    font-size: 12px;
    color: rgba(255,255,255,0.42);
    margin-top: 6px;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    font-weight: 600;
}

/* ── BENEFITS ────────────────────────────────────────── */
.benefits-section {
    padding: 80px 48px;
    max-width: 1260px;
    margin: 0 auto;
    width: 100%;
    text-align: center;
}

.benefits-section h2 {
    font-family: var(--font-display);
    font-size: 34px;
    font-weight: 900;
    margin-bottom: 14px;
    letter-spacing: -0.5px;
}

.benefits-section > p {
    color: rgba(255,255,255,0.48);
    font-size: 15px;
    margin-bottom: 48px;
    max-width: 480px;
    margin-left: auto;
    margin-right: auto;
}

.benefits-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 22px;
    text-align: left;
}

.benefit-card {
    background: var(--panel);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 18px;
    padding: 30px 26px;
    transition: transform 0.22s, border-color 0.22s, box-shadow 0.22s;
    cursor: default;
}
.benefit-card:hover {
    transform: translateY(-6px);
    border-color: rgba(226,55,68,0.38);
    box-shadow: 0 14px 36px rgba(0,0,0,0.35);
}

.benefit-icon {
    font-size: 34px;
    margin-bottom: 18px;
    display: inline-block;
    line-height: 1;
}

.benefit-card h4 {
    font-family: var(--font-display);
    font-size: 17px;
    font-weight: 800;
    margin-bottom: 10px;
    color: #fff;
}

.benefit-card p {
    font-size: 13.5px;
    color: rgba(255,255,255,0.50);
    line-height: 1.65;
}

/* ── FOOTER ──────────────────────────────────────────── */
.panel-footer {
    background: var(--panel);
    border-top: 1px solid rgba(255,255,255,0.07);
    padding: 24px 40px;
    text-align: center;
    font-size: 13px;
    color: rgba(255,255,255,0.30);
}

/* ── RESPONSIVE ──────────────────────────────────────── */
@media (max-width: 960px) {
    .partner-hero { padding: 50px 28px; gap: 40px; }
    .partner-hero-left h1 { font-size: 38px; }
    .partner-card-login { max-width: 100%; }
}

@media (max-width: 640px) {
    .partner-nav { padding: 0 20px; }
    .partner-hero { padding: 36px 20px; }
    .partner-hero-left h1 { font-size: 30px; letter-spacing: -0.5px; }
    .partner-hero-left p { font-size: 15px; }
    .hero-cta-row { flex-direction: column; }
    .btn-hero-primary, .btn-hero-outline { width: 100%; justify-content: center; }
    .stat-item { min-width: 140px; border-right: none; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .stat-item:last-child { border-bottom: none; }
    .benefits-section { padding: 50px 20px; }
    .partner-stats-strip { padding: 28px 20px; }
    .nav-logo-badge { display: none; }
}
</style>
</head>
<body>

<!-- ── NAV ─────────────────────────────────────────────── -->
<nav class="partner-nav">
    <div class="nav-logo">
        <span class="nav-logo-icon">🍕</span>
        <div>
            <span class="nav-logo-text">CRAVINGO</span>
            <span class="nav-logo-badge">Restaurant Partner</span>
        </div>
    </div>
    <div class="nav-links">
        <a href="../user_side/cravingo-index.php" class="nav-link-plain">← Customer Site</a>
        <a href="dashboard.php" class="btn-nav-dashboard">Open Dashboard</a>
    </div>
</nav>

<!-- ── HERO ─────────────────────────────────────────────── -->
<section class="partner-hero">
    <div class="partner-hero-left">
        <span class="hero-eyebrow">🚀 Grow Your Food Business</span>
        <h1>Scale Your Orders with<br><span class="gradient-text">Cravingo Bite Rush</span></h1>
        <p>Join 50,000+ restaurant partners. Receive live incoming orders, track daily payouts, and manage your kitchen menu — all from one powerful dashboard.</p>
        <div class="hero-cta-row">
            <a href="dashboard.php" class="btn-hero-primary">Go to Dashboard →</a>
            <a href="menu.php" class="btn-hero-outline">📋 Manage Menu</a>
        </div>
    </div>

    <!-- Login Card -->
    <div class="partner-card-login">
        <div class="card-login-header">
            <h3>Partner Login</h3>
            <p>Access your kitchen order management terminal</p>
        </div>

        <div class="form-group">
            <label>Restaurant Email / ID</label>
            <input type="email" id="login-email" placeholder="restaurant@cravingo.com" autocomplete="username">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" id="login-password" placeholder="Enter your password" autocomplete="current-password">
        </div>

        <div class="login-extras">
            <label class="remember-row">
                <input type="checkbox" id="remember-me" checked>
                <span>Remember me</span>
            </label>
            <a href="#" class="forgot-link">Forgot password?</a>
        </div>

        <button class="btn-login" onclick="window.handleLogin()">Login to Dashboard 🚀</button>

        <p class="card-login-footer">
            Want to list your restaurant? <a href="#">Register Now</a>
        </p>
    </div>
</section>

<!-- ── STATS STRIP ─────────────────────────────────────── -->
<div class="partner-stats-strip">
    <div class="stat-item">
        <div class="stat-val">50K+</div>
        <div class="stat-lbl">Active Restaurants</div>
    </div>
    <div class="stat-item">
        <div class="stat-val">800+</div>
        <div class="stat-lbl">Cities Covered</div>
    </div>
    <div class="stat-item">
        <div class="stat-val">₹2Cr+</div>
        <div class="stat-lbl">Daily Orders Value</div>
    </div>
    <div class="stat-item">
        <div class="stat-val">4.8★</div>
        <div class="stat-lbl">Partner Satisfaction</div>
    </div>
</div>

<!-- ── BENEFITS ────────────────────────────────────────── -->
<section class="benefits-section">
    <h2>Why Partner with Cravingo?</h2>
    <p>Everything you need to run a successful food delivery operation</p>
    <div class="benefits-grid">
        <div class="benefit-card">
            <span class="benefit-icon">🔔</span>
            <h4>Live Order Alerts</h4>
            <p>Real-time order notifications so you never miss a customer order during peak hours.</p>
        </div>
        <div class="benefit-card">
            <span class="benefit-icon">💰</span>
            <h4>Daily Direct Payouts</h4>
            <p>Earnings automatically calculated and settled directly to your registered bank account.</p>
        </div>
        <div class="benefit-card">
            <span class="benefit-icon">📊</span>
            <h4>Real-time Analytics</h4>
            <p>View best-selling dishes, peak hour trends, and customer ratings at a single glance.</p>
        </div>
        <div class="benefit-card">
            <span class="benefit-icon">🛵</span>
            <h4>Dedicated Rider Fleet</h4>
            <p>No own delivery fleet needed — verified Cravingo riders handle pickup and doorstep drop.</p>
        </div>
    </div>
</section>

<!-- ── FOOTER ──────────────────────────────────────────── -->
<footer class="panel-footer">
    © 2026 Cravingo Restaurant Partner Network · Empowering food businesses across India
</footer>

<script type="module">
import { initializeApp }            from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
import { getAuth, signInWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-auth.js";

const firebaseConfig = {
    apiKey:            "AIzaSyAbUbJpFJ6rnyLqqnsmNcXFxk7AC0B1YRg",
    authDomain:        "food-delivery-tracking-bbcd3.firebaseapp.com",
    databaseURL:       "https://food-delivery-tracking-bbcd3-default-rtdb.asia-southeast1.firebasedatabase.app",
    projectId:         "food-delivery-tracking-bbcd3",
    storageBucket:     "food-delivery-tracking-bbcd3.firebasestorage.app",
    messagingSenderId: "650295728412",
    appId:             "1:650295728412:web:62f087fb44e202f0c502d9"
};

const app  = initializeApp(firebaseConfig);
const auth = getAuth(app);

/* ── show/hide an inline error message ── */
function showLoginError(msg) {
    var err = document.getElementById('login-error');
    if (!err) {
        err = document.createElement('p');
        err.id = 'login-error';
        err.style.cssText = 'color:#ff6b6b;font-size:13px;font-weight:600;margin-top:12px;text-align:center;';
        document.querySelector('.btn-login').insertAdjacentElement('afterend', err);
    }
    err.textContent = msg;
}

function clearLoginError() {
    var err = document.getElementById('login-error');
    if (err) err.textContent = '';
}

window.handleLogin = async function() {
    var email    = document.getElementById('login-email').value.trim();
    var password = document.getElementById('login-password').value;
    var btn      = document.querySelector('.btn-login');

    clearLoginError();

    if (!email || !password) {
        showLoginError('Please enter your email and password.');
        return;
    }

    btn.textContent = 'Signing in…';
    btn.style.opacity = '0.75';
    btn.disabled = true;

    try {
        const cred = await signInWithEmailAndPassword(auth, email, password);
        /* Store display name / email for dashboard greeting */
        const user = cred.user;
        sessionStorage.setItem('restaurant_uid',   user.uid);
        sessionStorage.setItem('restaurant_email', user.email || email);
        window.location.href = 'dashboard.php';
    } catch (err) {
        btn.textContent = 'Login to Dashboard 🚀';
        btn.style.opacity = '1';
        btn.disabled = false;

        /* Map Firebase error codes to human-readable messages */
        var msg = 'Login failed. Please check your credentials.';
        if (err.code === 'auth/user-not-found' || err.code === 'auth/wrong-password' ||
            err.code === 'auth/invalid-credential') {
            msg = 'Invalid email or password.';
        } else if (err.code === 'auth/invalid-email') {
            msg = 'Please enter a valid email address.';
        } else if (err.code === 'auth/too-many-requests') {
            msg = 'Too many failed attempts. Please try again later.';
        }
        showLoginError(msg);
    }
};

// Allow Enter key to submit
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        var active = document.activeElement;
        if (active && (active.id === 'login-email' || active.id === 'login-password')) {
            window.handleLogin();
        }
    }
});
</script>
</body>
</html>
