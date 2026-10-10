<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Restaurant Profile — Cravingo</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../zomato-common.css">

<style>
/* ============================================================
   ROOT — override zomato-common.css defaults
============================================================ */
:root {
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
    --shadow:   0 16px 45px rgba(0,0,0,.3);
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    background: radial-gradient(circle at 70% 0%, rgba(226,55,68,.08), transparent 35%), var(--bg);
    color: var(--text);
    font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
    min-height: 100vh;
}

button, input, select, textarea { font: inherit; }

/* ============================================================
   TOPBAR
============================================================ */
.topbar {
    height: 68px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 28px;
    background: rgba(15,18,32,.97);
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 200;
    backdrop-filter: blur(14px);
}

.topbar-left { display: flex; align-items: center; gap: 14px; }

.logo-block { display: flex; align-items: center; gap: 10px; }

.logo-icon {
    width: 38px; height: 38px;
    background: linear-gradient(135deg, var(--primary), var(--primary2));
    border-radius: 10px;
    display: grid; place-items: center;
    font-size: 18px;
    box-shadow: 0 6px 20px rgba(226,55,68,.3);
}

.logo-text { font-size: 17px; font-weight: 900; letter-spacing: -.3px; }
.logo-sub  { font-size: 10px; color: var(--muted); font-weight: 600; letter-spacing: .6px; text-transform: uppercase; margin-top: -2px; }

.divider-v { width: 1px; height: 30px; background: var(--border); margin: 0 4px; }
.rest-name-display { font-size: 13px; font-weight: 700; color: var(--muted); }

.topbar-right { display: flex; align-items: center; gap: 16px; }

.logout-link {
    color: #ff6b6b;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    padding: 9px 14px;
    border-radius: 8px;
    border: 1px solid rgba(255,107,107,.25);
    transition: .2s;
}
.logout-link:hover { background: rgba(255,107,107,.1); }

/* ============================================================
   LAYOUT
============================================================ */
.layout { display: flex; min-height: calc(100vh - 68px); }

/* ============================================================
   SIDEBAR
============================================================ */
.sidebar {
    width: 240px;
    flex-shrink: 0;
    background: var(--panel);
    border-right: 1px solid var(--border);
    padding: 24px 0;
    display: flex;
    flex-direction: column;
}

.sidebar-logo-block {
    padding: 0 20px 22px;
    border-bottom: 1px solid var(--border);
    margin-bottom: 14px;
}

.sidebar-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 4px; }

.sidebar-brand-icon {
    width: 34px; height: 34px;
    background: linear-gradient(135deg, var(--primary), var(--primary2));
    border-radius: 9px;
    display: grid; place-items: center;
    font-size: 16px;
    box-shadow: 0 5px 16px rgba(226,55,68,.25);
}

.sidebar-brand-name { font-size: 16px; font-weight: 900; letter-spacing: -.3px; }
.sidebar-brand-sub  { font-size: 10px; color: var(--muted); font-weight: 600; letter-spacing: .8px; text-transform: uppercase; margin-top: 1px; }

.sidebar-section-label {
    padding: 0 20px 8px;
    color: rgba(255,255,255,.3);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.4px;
    text-transform: uppercase;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    color: var(--muted);
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    border-left: 3px solid transparent;
    transition: .2s ease;
}

.sidebar a:hover {
    background: rgba(226,55,68,.08);
    color: #fff;
    border-left-color: rgba(226,55,68,.4);
}

.sidebar a.active {
    background: rgba(226,55,68,.12);
    color: #fff;
    border-left-color: #e23744;
}

.sidebar a .nav-icon { width: 22px; text-align: center; font-size: 16px; }

.sidebar-spacer { flex: 1; }

/* ============================================================
   CONTENT
============================================================ */
.content { flex: 1; min-width: 0; padding: 32px 30px; overflow-x: hidden; max-width: 860px; }

.page-title { font-size: 26px; font-weight: 900; letter-spacing: -.4px; margin-bottom: 4px; }
.page-sub   { color: var(--muted); font-size: 14px; margin-bottom: 28px; }

/* ============================================================
   PROFILE HERO
============================================================ */
.profile-hero {
    background: linear-gradient(135deg, rgba(226,55,68,.75), rgba(185,28,28,.88));
    border-radius: 16px;
    padding: 28px 30px;
    display: flex;
    align-items: center;
    gap: 22px;
    margin-bottom: 26px;
    flex-wrap: wrap;
    position: relative;
    overflow: hidden;
}

.profile-hero::before {
    content: "";
    position: absolute;
    top: -30px; right: -30px;
    width: 160px; height: 160px;
    background: rgba(255,255,255,.06);
    border-radius: 50%;
}

.profile-avatar {
    width: 78px; height: 78px;
    background: rgba(0,0,0,.3);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    flex-shrink: 0;
    cursor: pointer;
    border: 2px solid rgba(255,255,255,.15);
    transition: .2s;
    title: "Click to change emoji";
}

.profile-avatar:hover { border-color: rgba(255,255,255,.4); }

.hero-info h2 { font-size: 22px; font-weight: 900; margin-bottom: 4px; }
.hero-info p  { font-size: 13px; opacity: .8; }

.hero-badge {
    display: inline-block;
    margin-top: 8px;
    background: rgba(255,255,255,.18);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

/* ============================================================
   FORM BOX
============================================================ */
.box {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 26px 28px;
    margin-bottom: 22px;
}

.box h3 {
    font-size: 17px;
    font-weight: 800;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--border);
}

.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

.form-group { margin-bottom: 16px; }
.form-group label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: .5px;
    margin-bottom: 7px;
}

.form-input {
    width: 100%;
    background: rgba(255,255,255,.05);
    border: 1.5px solid rgba(255,255,255,.1);
    border-radius: 9px;
    padding: 11px 14px;
    color: #fff;
    font-size: 14px;
    outline: none;
    transition: .2s;
}

.form-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(226,55,68,.1);
}

.form-input::placeholder { color: rgba(255,255,255,.25); }

.form-input.error { border-color: #f87171; }

.error-msg {
    font-size: 11px;
    color: #f87171;
    margin-top: 4px;
    display: none;
}

/* ============================================================
   AVAILABILITY TOGGLE
============================================================ */
.avail-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 0;
    border-top: 1px solid var(--border);
    flex-wrap: wrap;
    gap: 12px;
}

.avail-label { font-size: 15px; font-weight: 700; }
.avail-desc  { font-size: 12px; color: var(--muted); margin-top: 2px; }

.toggle-switch {
    width: 52px; height: 28px;
    border-radius: 14px;
    background: #414655;
    position: relative;
    cursor: pointer;
    transition: background .3s;
    flex-shrink: 0;
    border: none;
    outline: none;
}

.toggle-switch.on { background: var(--green); }

.toggle-ball {
    position: absolute;
    width: 22px; height: 22px;
    background: #fff;
    border-radius: 50%;
    top: 3px; left: 3px;
    transition: left .3s;
    box-shadow: 0 2px 6px rgba(0,0,0,.3);
}

.toggle-switch.on .toggle-ball { left: 27px; }

.avail-status-text {
    font-size: 13px;
    font-weight: 700;
    color: var(--muted);
    min-width: 80px;
}

.avail-status-text.open { color: var(--green); }

/* ============================================================
   SAVE BUTTON
============================================================ */
.btn-save {
    padding: 13px 30px;
    background: linear-gradient(135deg, var(--primary), var(--primary2));
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
    box-shadow: 0 6px 20px rgba(226,55,68,.25);
}

.btn-save:hover   { opacity: .9; transform: translateY(-1px); }
.btn-save:active  { transform: translateY(0); }
.btn-save:disabled { opacity: .55; cursor: not-allowed; transform: none; }

/* ============================================================
   TOAST
============================================================ */
#toast {
    position: fixed;
    bottom: 30px;
    right: 30px;
    padding: 14px 22px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    color: #fff;
    z-index: 9999;
    opacity: 0;
    transform: translateY(12px);
    transition: opacity .3s, transform .3s;
    pointer-events: none;
    max-width: 320px;
}

#toast.show { opacity: 1; transform: translateY(0); }
#toast.success { background: #10b981; box-shadow: 0 6px 24px rgba(16,185,129,.3); }
#toast.error   { background: #ef4444; box-shadow: 0 6px 24px rgba(239,68,68,.3); }

/* ============================================================
   EMOJI PICKER MODAL
============================================================ */
#emojiModal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.6);
    z-index: 500;
    align-items: center;
    justify-content: center;
}

#emojiModal.open { display: flex; }

.emoji-modal-inner {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    width: 340px;
    max-width: 90vw;
}

.emoji-modal-inner h4 { font-size: 16px; font-weight: 800; margin-bottom: 14px; }

.emoji-input-row { display: flex; gap: 10px; align-items: center; }

#emojiInput {
    flex: 1;
    background: rgba(255,255,255,.06);
    border: 1.5px solid var(--border);
    border-radius: 9px;
    padding: 10px 12px;
    color: #fff;
    font-size: 22px;
    outline: none;
    text-align: center;
}

.emoji-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin: 16px 0;
}

.emoji-opt {
    font-size: 24px;
    cursor: pointer;
    padding: 6px;
    border-radius: 8px;
    background: rgba(255,255,255,.05);
    border: 1px solid transparent;
    transition: .15s;
    line-height: 1;
}

.emoji-opt:hover { background: rgba(226,55,68,.18); border-color: rgba(226,55,68,.3); }

.emoji-modal-btns { display: flex; gap: 10px; justify-content: flex-end; margin-top: 10px; }

.btn-sm {
    padding: 9px 18px;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.btn-sm.primary { background: var(--primary); color: #fff; }
.btn-sm.ghost   { background: rgba(255,255,255,.07); color: #fff; border: 1px solid var(--border); }
.btn-sm:hover   { opacity: .88; }

/* ============================================================
   RESPONSIVE
============================================================ */
@media(max-width: 900px) {
    .sidebar { width: 200px; }
    .content { padding: 22px 18px; }
}

@media(max-width: 768px) {
    .topbar { padding: 0 15px; }
    .divider-v, .rest-name-display { display: none; }
    .layout { flex-direction: column; }
    .sidebar {
        width: 100%;
        flex-direction: row;
        overflow-x: auto;
        padding: 6px 8px;
        border-right: none;
        border-bottom: 1px solid var(--border);
    }
    .sidebar-logo-block, .sidebar-section-label, .sidebar-spacer { display: none; }
    .sidebar a {
        flex-shrink: 0;
        padding: 10px 12px;
        font-size: 12px;
        border-left: none;
        border-bottom: 2px solid transparent;
        border-radius: 7px;
    }
    .sidebar a.active { border-left: none; border-bottom-color: var(--primary); }
    .content { padding: 18px 15px; max-width: 100%; }
    .form-row { grid-template-columns: 1fr; }
}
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
        <a href="index.php" class="logout-link">Logout</a>
    </div>
</div>

<!-- LAYOUT -->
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
        <a href="menu.php">
            <span class="nav-icon">🍽️</span>
            Menu
        </a>
        <a href="earnings.php">
            <span class="nav-icon">💰</span>
            Earnings
        </a>
        <a href="profile.php" class="active">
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

        <div class="page-title">Restaurant Profile</div>
        <div class="page-sub">🏪 Manage your restaurant details on Cravingo</div>

        <!-- HERO -->
        <div class="profile-hero" id="profileHero">
            <div class="profile-avatar" id="avatarDisplay" title="Click to change avatar emoji" role="button" tabindex="0" aria-label="Change avatar emoji">🍕</div>
            <div class="hero-info">
                <h2 id="heroName">Pizza Palace</h2>
                <p id="heroKey" style="font-size:12px;opacity:.7;margin-top:2px;"></p>
                <span class="hero-badge" id="heroAvailBadge">🟢 Open</span>
            </div>
        </div>

        <!-- GENERAL INFO -->
        <div class="box">
            <h3>🏪 General Information</h3>

            <div class="form-row">
                <div class="form-group">
                    <label for="fName">Restaurant Name <span style="color:#f87171">*</span></label>
                    <input type="text" id="fName" class="form-input" placeholder="e.g. Pizza Palace" autocomplete="organization">
                    <div class="error-msg" id="errName">Restaurant name is required.</div>
                </div>
                <div class="form-group">
                    <label for="fOwner">Owner Name</label>
                    <input type="text" id="fOwner" class="form-input" placeholder="e.g. Rahul Sharma" autocomplete="name">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="fPhone">Primary Phone</label>
                    <input type="tel" id="fPhone" class="form-input" placeholder="10-digit mobile number" autocomplete="tel">
                    <div class="error-msg" id="errPhone">Enter a valid 10-digit phone number.</div>
                </div>
                <div class="form-group">
                    <label for="fEmail">Email Address</label>
                    <input type="email" id="fEmail" class="form-input" placeholder="contact@example.com" autocomplete="email">
                </div>
            </div>

            <div class="form-group">
                <label for="fAddress">Outlet Full Address</label>
                <input type="text" id="fAddress" class="form-input" placeholder="Street, Area, City — PIN" autocomplete="street-address">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="fCuisine">Cuisine Tags <span style="color:var(--muted);font-weight:400">(comma-separated)</span></label>
                    <input type="text" id="fCuisine" class="form-input" placeholder="e.g. Italian, Pizza, Fast Food">
                </div>
                <div class="form-group">
                    <label for="fCostForTwo">Average Cost for Two</label>
                    <input type="text" id="fCostForTwo" class="form-input" placeholder="e.g. ₹500">
                </div>
            </div>

            <div class="form-group">
                <label for="fHours">Opening Hours</label>
                <input type="text" id="fHours" class="form-input" placeholder="e.g. 10:00 AM – 11:00 PM">
            </div>

            <!-- AVATAR EMOJI -->
            <div class="form-group">
                <label for="fEmoji">Avatar Emoji</label>
                <div style="display:flex;align-items:center;gap:10px">
                    <input type="text" id="fEmoji" class="form-input" style="max-width:90px;font-size:20px;text-align:center" maxlength="4" placeholder="🍕">
                    <button type="button" class="btn-sm ghost" onclick="openEmojiPicker()">Pick</button>
                </div>
            </div>

            <!-- AVAILABILITY TOGGLE -->
            <div class="avail-row">
                <div>
                    <div class="avail-label">Restaurant Availability</div>
                    <div class="avail-desc">Toggle to mark your restaurant open or closed for orders.</div>
                </div>
                <div style="display:flex;align-items:center;gap:10px">
                    <span class="avail-status-text" id="availText">Closed</span>
                    <button
                        type="button"
                        id="availToggle"
                        class="toggle-switch"
                        role="switch"
                        aria-checked="false"
                        aria-label="Restaurant availability toggle"
                    >
                        <div class="toggle-ball"></div>
                    </button>
                </div>
            </div>

            <div style="margin-top:22px">
                <button type="button" id="btnSave" class="btn-save">Save Profile Settings</button>
            </div>
        </div>

    </div><!-- /content -->
</div><!-- /layout -->

<!-- TOAST -->
<div id="toast" role="alert" aria-live="polite"></div>

<!-- EMOJI PICKER MODAL -->
<div id="emojiModal" role="dialog" aria-modal="true" aria-label="Choose avatar emoji">
    <div class="emoji-modal-inner">
        <h4>Choose Avatar Emoji</h4>
        <div class="emoji-grid">
            <!-- food emojis -->
            <span class="emoji-opt" role="button" tabindex="0">🍕</span>
            <span class="emoji-opt" role="button" tabindex="0">🍔</span>
            <span class="emoji-opt" role="button" tabindex="0">🍜</span>
            <span class="emoji-opt" role="button" tabindex="0">🍛</span>
            <span class="emoji-opt" role="button" tabindex="0">🍣</span>
            <span class="emoji-opt" role="button" tabindex="0">🥗</span>
            <span class="emoji-opt" role="button" tabindex="0">🧆</span>
            <span class="emoji-opt" role="button" tabindex="0">🥘</span>
            <span class="emoji-opt" role="button" tabindex="0">🌮</span>
            <span class="emoji-opt" role="button" tabindex="0">🍱</span>
            <span class="emoji-opt" role="button" tabindex="0">🍦</span>
            <span class="emoji-opt" role="button" tabindex="0">🧁</span>
            <span class="emoji-opt" role="button" tabindex="0">🥩</span>
            <span class="emoji-opt" role="button" tabindex="0">🍗</span>
            <span class="emoji-opt" role="button" tabindex="0">🍝</span>
            <span class="emoji-opt" role="button" tabindex="0">🏪</span>
            <span class="emoji-opt" role="button" tabindex="0">🍽️</span>
            <span class="emoji-opt" role="button" tabindex="0">👨‍🍳</span>
        </div>
        <div class="emoji-input-row">
            <input type="text" id="emojiInput" maxlength="4" placeholder="🍕" aria-label="Custom emoji input">
        </div>
        <div class="emoji-modal-btns">
            <button type="button" class="btn-sm ghost" onclick="closeEmojiPicker()">Cancel</button>
            <button type="button" class="btn-sm primary" onclick="applyEmoji()">Apply</button>
        </div>
    </div>
</div>


<!-- FIREBASE -->
<script type="module">

import { initializeApp } from
    "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";

import { getDatabase, ref, get, update, orderByChild, equalTo, query as fbQuery } from
    "https://www.gstatic.com/firebasejs/10.8.0/firebase-database.js";

// ============================================================
// CONFIG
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
// INIT
// ============================================================
const app = initializeApp(firebaseConfig);
const db  = getDatabase(app);

// ============================================================
// RESTAURANT KEY FORMULA
// ============================================================
function getRestaurantKey(name) {
    const base = (name || "Pizza Palace").trim();
    return base
        .replace(/[.#$[\]\\/]/g, "")
        .replace(/\s+/g, "_") || "Pizza_Palace";
}

// Resolve key from localStorage or fall back
const storedName   =
    localStorage.getItem("restaurant_name") ||
    localStorage.getItem("restaurantName")  ||
    "Pizza Palace";

let RESTAURANT_KEY = getRestaurantKey(storedName);

// Update topbar display
(function () {
    const el = document.getElementById("restNameDisplay");
    if (el) el.textContent = "🏪 " + storedName;
})();

// ============================================================
// HELPERS
// ============================================================

/** Show toast notification. */
function showToast(msg, type = "success") {
    const t = document.getElementById("toast");
    if (!t) return;
    t.textContent = msg;
    t.className   = "show " + type;
    clearTimeout(t._timer);
    t._timer = setTimeout(() => { t.className = ""; }, 3400);
}

/** Escape HTML to prevent XSS. */
function esc(str) {
    return String(str || "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;");
}

/** Update the hero section. */
function syncHero(name, isOpen, emoji) {
    const heroName        = document.getElementById("heroName");
    const heroKey         = document.getElementById("heroKey");
    const heroAvailBadge  = document.getElementById("heroAvailBadge");
    const avatarDisplay   = document.getElementById("avatarDisplay");

    if (heroName)       heroName.textContent       = name || "Pizza Palace";
    if (heroKey)        heroKey.textContent         = "Key: restaurants/" + RESTAURANT_KEY;
    if (heroAvailBadge) heroAvailBadge.textContent  = isOpen ? "🟢 Open" : "🔴 Closed";
    if (avatarDisplay)  avatarDisplay.textContent   = emoji || "🍕";
}

// ============================================================
// FILL FORM FROM FIREBASE
// Tries the derived key first.  If no record is found there,
// scans all restaurants/ children for a name match (handles
// restaurants whose names contain punctuation or mixed spacing
// that caused a key-derivation mismatch).
// ============================================================
async function loadProfile() {
    try {
        let snap = await get(ref(db, "restaurants/" + RESTAURANT_KEY));
        let data = snap.val();

        // --- Fallback: scan for name match if derived key found nothing ---
        if (!data) {
            const allSnap = await get(ref(db, "restaurants"));
            const allData = allSnap.val();
            if (allData && typeof allData === "object") {
                const lowerStored = storedName.toLowerCase().trim();
                for (const [candidateKey, candidateVal] of Object.entries(allData)) {
                    if (!candidateVal || typeof candidateVal !== "object") continue;
                    const candidateName = (
                        candidateVal.restaurantName ||
                        candidateVal.name           ||
                        ""
                    ).toLowerCase().trim();
                    if (candidateName === lowerStored) {
                        RESTAURANT_KEY = candidateKey;
                        data           = candidateVal;
                        console.log("Profile: resolved key via name scan →", RESTAURANT_KEY);
                        break;
                    }
                }
            }
        }

        if (data) {
            document.getElementById("fName").value      = data.restaurantName  || data.name    || "";
            document.getElementById("fOwner").value     = data.ownerName        || data.owner   || "";
            document.getElementById("fPhone").value     = data.phone            || "";
            document.getElementById("fEmail").value     = data.email            || "";
            document.getElementById("fAddress").value   = data.address          || "";
            document.getElementById("fCuisine").value   = data.cuisineTags      || data.cuisine || "";
            document.getElementById("fCostForTwo").value= data.avgCostForTwo    || "";
            document.getElementById("fHours").value     = data.openingHours     || "";
            document.getElementById("fEmoji").value     = data.avatarEmoji      || "🍕";

            const isOpen = data.isOpen === true || data.isOpen === "true" || data.isOpen === 1;
            setAvailability(isOpen, false); // false = don't write to DB yet

            const name = data.restaurantName || data.name || storedName;
            syncHero(name, isOpen, data.avatarEmoji || "🍕");

            // Update displayed restaurant name
            const dispEl = document.getElementById("restNameDisplay");
            if (dispEl) dispEl.textContent = "🏪 " + name;

        } else {
            // No profile record yet — show defaults
            document.getElementById("fName").value  = storedName;
            document.getElementById("fEmoji").value = "🍕";
            syncHero(storedName, false, "🍕");
        }
    } catch (err) {
        console.error("Profile load error:", err);
        showToast("Could not load profile from Firebase.", "error");
    }
}

// ============================================================
// AVAILABILITY TOGGLE
// ============================================================
let isOpen = false;

function setAvailability(open, writeToDb = true) {
    isOpen = !!open;

    const btn  = document.getElementById("availToggle");
    const text = document.getElementById("availText");

    if (btn) {
        btn.classList.toggle("on", isOpen);
        btn.setAttribute("aria-checked", String(isOpen));
    }

    if (text) {
        text.textContent  = isOpen ? "Open" : "Closed";
        text.className    = "avail-status-text" + (isOpen ? " open" : "");
    }

    // Update hero badge
    const badge = document.getElementById("heroAvailBadge");
    if (badge) badge.textContent = isOpen ? "🟢 Open" : "🔴 Closed";

    if (writeToDb) {
        update(ref(db, "restaurants/" + RESTAURANT_KEY), { isOpen: isOpen })
            .then(() => {
                showToast(isOpen ? "🟢 Restaurant is now Open" : "🔴 Restaurant is now Closed");
            })
            .catch(err => {
                console.error("Toggle error:", err);
                showToast("Could not update availability.", "error");
            });
    }
}

document.getElementById("availToggle").addEventListener("click", () => {
    setAvailability(!isOpen, true);
});

// ============================================================
// FORM VALIDATION
// ============================================================
function validate() {
    let ok = true;

    const name  = document.getElementById("fName").value.trim();
    const phone = document.getElementById("fPhone").value.trim();

    // Name required
    const errName = document.getElementById("errName");
    if (!name) {
        document.getElementById("fName").classList.add("error");
        if (errName) errName.style.display = "block";
        ok = false;
    } else {
        document.getElementById("fName").classList.remove("error");
        if (errName) errName.style.display = "none";
    }

    // Phone: optional but must be 10 digits if filled
    const errPhone = document.getElementById("errPhone");
    if (phone && !/^\d{10}$/.test(phone)) {
        document.getElementById("fPhone").classList.add("error");
        if (errPhone) errPhone.style.display = "block";
        ok = false;
    } else {
        document.getElementById("fPhone").classList.remove("error");
        if (errPhone) errPhone.style.display = "none";
    }

    return ok;
}

// ============================================================
// SAVE PROFILE
// ============================================================
document.getElementById("btnSave").addEventListener("click", async () => {
    if (!validate()) return;

    const btn = document.getElementById("btnSave");
    btn.disabled   = true;
    btn.textContent = "Saving…";

    const name       = document.getElementById("fName").value.trim();
    const emoji      = document.getElementById("fEmoji").value.trim() || "🍕";

    // Recompute key if name changed
    RESTAURANT_KEY = getRestaurantKey(name);

    const formData = {
        restaurantName: name,
        ownerName:      document.getElementById("fOwner").value.trim(),
        phone:          document.getElementById("fPhone").value.trim(),
        email:          document.getElementById("fEmail").value.trim(),
        address:        document.getElementById("fAddress").value.trim(),
        cuisineTags:    document.getElementById("fCuisine").value.trim(),
        avgCostForTwo:  document.getElementById("fCostForTwo").value.trim(),
        openingHours:   document.getElementById("fHours").value.trim(),
        avatarEmoji:    emoji,
        isOpen:         isOpen
    };

    try {
        // update() not set() — preserves the menu sub-node
        await update(ref(db, "restaurants/" + RESTAURANT_KEY), formData);

        // Sync localStorage
        localStorage.setItem("restaurant_name", name);
        localStorage.setItem("restaurantName",  name);

        // Update hero and topbar
        syncHero(name, isOpen, emoji);
        const dispEl = document.getElementById("restNameDisplay");
        if (dispEl) dispEl.textContent = "🏪 " + name;

        showToast("✅ Profile saved successfully!", "success");
    } catch (err) {
        console.error("Save error:", err);
        showToast("❌ Could not save profile. Check console.", "error");
    } finally {
        btn.disabled    = false;
        btn.textContent = "Save Profile Settings";
    }
});

// ============================================================
// LOAD ON START
// ============================================================
loadProfile();

// Expose emoji picker helpers to global scope (called from inline onclick)
window.openEmojiPicker = function () {
    const emojiModal = document.getElementById("emojiModal");
    if (emojiModal) emojiModal.classList.add("open");
    const ei = document.getElementById("emojiInput");
    const fe = document.getElementById("fEmoji");
    if (ei && fe) ei.value = fe.value || "🍕";
};

window.closeEmojiPicker = function () {
    const emojiModal = document.getElementById("emojiModal");
    if (emojiModal) emojiModal.classList.remove("open");
};

window.applyEmoji = function () {
    const ei = document.getElementById("emojiInput");
    const fe = document.getElementById("fEmoji");
    const ad = document.getElementById("avatarDisplay");
    const val = (ei && ei.value.trim()) ? ei.value.trim() : "🍕";
    if (fe) fe.value = val;
    if (ad) ad.textContent = val;
    window.closeEmojiPicker();
};

// Emoji grid click handler
document.querySelectorAll(".emoji-opt").forEach(btn => {
    const select = () => {
        const ei = document.getElementById("emojiInput");
        if (ei) ei.value = btn.textContent;
    };
    btn.addEventListener("click",   select);
    btn.addEventListener("keydown", e => { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); select(); } });
});

// Close modal on backdrop click
document.getElementById("emojiModal").addEventListener("click", e => {
    if (e.target === document.getElementById("emojiModal")) window.closeEmojiPicker();
});

// Avatar display click → open emoji picker
document.getElementById("avatarDisplay").addEventListener("click",  window.openEmojiPicker);
document.getElementById("avatarDisplay").addEventListener("keydown", e => {
    if (e.key === "Enter" || e.key === " ") { e.preventDefault(); window.openEmojiPicker(); }
});

</script>
</body>
</html>
