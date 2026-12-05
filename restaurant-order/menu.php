<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu Management — Cravingo Restaurant</title>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../zomato-common.css">

<style>
/* ============================================================
   ROOT — override zomato-common.css defaults
============================================================ */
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
    --red:         #EF4444;
    --shadow:      0 4px 12px rgba(0,0,0,.08);
    --shadow-sm:   0 1px 3px rgba(0,0,0,.06);
    --radius:      10px;
    --radius-lg:   14px;
}

*{box-sizing:border-box;margin:0;padding:0}

html,body{min-height:100%}

body{
    background: var(--bg);
    color:var(--text);
    font-family:'Plus Jakarta Sans','Inter',system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
}

button,input,select{font:inherit}

/* ============================================================
   TOPBAR
============================================================ */
nav{
    height:68px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 34px;
    background:#FFFFFF;
    border-bottom:1px solid var(--border);
    position:sticky;
    top:0;
    z-index:200;
    box-shadow:var(--shadow-sm);
}

.brand{
    display:flex;
    align-items:center;
    gap:11px;
    font-size:18px;
    font-weight:850;
    color:var(--text);
}

.brand-icon{
    width:38px;height:38px;
    display:grid;place-items:center;
    background:linear-gradient(135deg,var(--primary),var(--primary2));
    border-radius:11px;
    box-shadow:0 4px 12px rgba(255,64,87,.25);
    font-size:18px;
}

.nav-actions{display:flex;align-items:center;gap:10px}

.header-link{
    color:var(--muted);
    text-decoration:none;
    font-size:13px;
    font-weight:750;
    padding:9px 13px;
    border-radius:8px;
    border:1px solid transparent;
}

.header-link:hover{
    background:var(--panel2);
    border-color:var(--border);
    color:var(--text);
}

.header-link.logout{color:var(--primary);border-color:rgba(255,64,87,.2);}
.header-link.logout:hover{background:rgba(255,64,87,.06)}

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
    border-right:1px solid var(--border);
    padding:24px 0;
    display:flex;
    flex-direction:column;
    box-shadow:var(--shadow-sm);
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
    box-shadow:0 4px 12px rgba(255,64,87,.2);
}

.sidebar-brand-name{font-size:16px;font-weight:900;letter-spacing:-.3px;color:var(--text)}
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
    padding:12px 14px;
    color:var(--muted);
    text-decoration:none;
    font-size:13px;
    font-weight:700;
    border-left:3px solid transparent;
    transition:.2s ease;
    margin:2px 8px;
    border-radius:8px;
}

.sidebar a:hover{
    background:#FFF5F6;
    color:var(--primary);
    border-left-color:rgba(255,64,87,.3);
}

.sidebar a.active{
    background:linear-gradient(135deg,rgba(255,64,87,.1),rgba(255,107,122,.06));
    color:var(--primary);
    border-left-color:var(--primary);
    font-weight:800;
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
    padding:34px;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    gap:18px;
    margin-bottom:20px;
    flex-wrap:wrap;
}

.page-title{
    font-size:27px;
    font-weight:900;
    letter-spacing:-.5px;
    color:var(--text);
}

.page-sub{
    margin-top:5px;
    color:var(--muted);
    font-size:13px;
}

.top-actions{display:flex;gap:10px;align-items:center}

.btn-add,
.btn-reset{
    border:none;
    border-radius:10px;
    padding:11px 17px;
    font-size:13px;
    font-weight:800;
    cursor:pointer;
    transition:.2s ease;
}

.btn-add{
    color:#fff;
    background:linear-gradient(135deg,var(--primary),var(--primary2));
    box-shadow:0 4px 12px rgba(255,64,87,.2);
}

.btn-reset{
    color:var(--muted);
    background:#FFFFFF;
    border:1.5px solid var(--border);
}
.btn-reset:hover{background:var(--panel2);color:var(--text)}

.btn-add:hover,.btn-reset:hover{transform:translateY(-2px)}

/* ============================================================
   SEARCH BAR
============================================================ */
.search-bar-wrap{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:18px;
    background:#FFFFFF;
    border:1px solid var(--border);
    border-radius:12px;
    padding:12px 16px;
    box-shadow:var(--shadow-sm);
}

.search-bar{
    flex:1;
    padding:9px 14px;
    background:var(--panel2);
    border:1.5px solid var(--border);
    border-radius:9px;
    color:var(--text);
    font-size:13px;
    outline:none;
    transition:.2s;
}

.search-bar:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(255,64,87,.1);
    background:#fff;
}

.search-bar::placeholder{color:#94A3B8}

.search-count{
    font-size:12px;
    color:var(--muted);
    font-weight:700;
    white-space:nowrap;
}

/* ============================================================
   STATUS & SAVE MESSAGES
============================================================ */
.save-status{
    min-height:20px;
    margin:0 0 12px;
    font-size:12px;
    font-weight:750;
}

.save-status:not(:empty){color:#059669}
.save-status.error{color:#DC2626}

/* ============================================================
   MENU GRID
============================================================ */
.menu-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(270px,1fr));
    gap:20px;
}

.menu-card{
    background:#FFFFFF;
    border:1px solid var(--border);
    border-radius:16px;
    overflow:hidden;
    box-shadow:var(--shadow-sm);
    transition:.25s ease;
}

.menu-card:hover{
    transform:translateY(-4px);
    border-color:rgba(255,64,87,.2);
    box-shadow:var(--shadow);
}

.menu-card.is-off{opacity:.65}

.image-wrap{
    height:190px;
    position:relative;
    overflow:hidden;
    background:#F1F5F9;
}

.image-wrap img{
    width:100%;height:100%;
    object-fit:cover;
    display:block;
    transition:transform .35s ease;
}

.menu-card:hover .image-wrap img{transform:scale(1.04)}

.availability{
    position:absolute;
    top:12px;right:12px;
    padding:6px 10px;
    border-radius:20px;
    font-size:10px;
    font-weight:850;
    backdrop-filter:blur(8px);
}

.availability.available{background:rgba(16,185,129,.90);color:#fff}
.availability.unavailable{background:rgba(239,68,68,.90);color:#fff}

/* Veg / Non-Veg dot on card */
.veg-dot{
    position:absolute;
    top:12px;left:12px;
    width:20px;height:20px;
    border-radius:3px;
    border:2px solid;
    display:flex;align-items:center;justify-content:center;
    font-size:8px;
    font-weight:900;
    backdrop-filter:blur(8px);
}

.veg-dot.veg{border-color:#10b981;background:rgba(16,185,129,.15);color:#10b981}
.veg-dot.nonveg{border-color:#ef4444;background:rgba(239,68,68,.15);color:#ef4444}

.card-body{padding:18px}

.item-name{font-size:17px;font-weight:850;line-height:1.25;color:var(--text)}
.item-cat{color:var(--muted);font-size:11px;margin-top:6px;min-height:16px}
.item-veg-label{font-size:10px;margin-top:5px;font-weight:700}
.item-veg-label.veg{color:#059669}
.item-veg-label.nonveg{color:#DC2626}

.card-bottom{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-top:17px;
    padding-top:14px;
    border-top:1px solid var(--border);
}

.item-price{color:var(--primary);font-size:20px;font-weight:900}

.card-actions{display:flex;align-items:center;gap:8px}

.switch{
    width:46px;height:26px;
    padding:0;border:0;
    border-radius:20px;
    background:#CBD5E1;
    cursor:pointer;
    position:relative;
}

.switch.on{background:var(--green)}

.switch span{
    position:absolute;
    width:20px;height:20px;
    top:3px;left:3px;
    background:#fff;
    border-radius:50%;
    transition:.2s;
    box-shadow:0 2px 6px rgba(0,0,0,.2);
}

.switch.on span{left:23px}

.edit-btn{
    border:1px solid rgba(59,130,246,.3);
    color:#2563EB;
    background:rgba(59,130,246,.08);
    border-radius:8px;
    padding:7px 10px;
    font-size:11px;
    font-weight:750;
    cursor:pointer;
}

.edit-btn:hover{background:rgba(59,130,246,.15)}

.delete-btn{
    border:1px solid rgba(239,68,68,.3);
    color:#DC2626;
    background:rgba(239,68,68,.07);
    border-radius:8px;
    padding:7px 10px;
    font-size:11px;
    font-weight:750;
    cursor:pointer;
}

.delete-btn:hover{background:rgba(239,68,68,.14)}

.empty-menu{
    grid-column:1/-1;
    padding:80px 20px;
    text-align:center;
    border:1.5px dashed #CBD5E1;
    border-radius:16px;
    color:var(--muted);
    background:var(--panel2);
}

.empty-icon{font-size:50px;margin-bottom:12px}
.empty-menu h3{color:var(--text);margin-bottom:5px}

/* ============================================================
   MODAL
============================================================ */
.modal-overlay{
    position:fixed;
    inset:0;
    display:none;
    align-items:center;
    justify-content:center;
    padding:20px;
    background:rgba(15,18,32,.55);
    backdrop-filter:blur(6px);
    z-index:1000;
}

.modal-overlay.active{display:flex}

.modal{
    width:100%;
    max-width:520px;
    padding:28px;
    border:1px solid var(--border);
    border-radius:18px;
    background:#FFFFFF;
    box-shadow:0 20px 60px rgba(0,0,0,.15);
    max-height:90vh;
    overflow-y:auto;
}

.modal h3{
    font-size:21px;
    font-weight:900;
    margin-bottom:20px;
    color:var(--text);
}

.form-label{
    display:block;
    margin:0 0 7px;
    font-size:11px;
    color:#374151;
    font-weight:750;
    text-transform:uppercase;
    letter-spacing:.5px;
}

.form-input{
    width:100%;
    padding:12px 13px;
    margin-bottom:13px;
    color:var(--text);
    background:var(--panel2);
    border:1.5px solid var(--border);
    border-radius:9px;
    outline:none;
}

.form-input:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(255,64,87,.10);
    background:#fff;
}

.file-input{padding:9px;cursor:pointer;background:var(--panel2)}

.file-input::file-selector-button{
    border:0;
    border-radius:7px;
    padding:8px 12px;
    margin-right:10px;
    background:rgba(255,64,87,.1);
    color:var(--primary);
    font-weight:750;
    cursor:pointer;
}

.image-preview-box{
    width:100%;
    height:150px;
    margin:-2px 0 15px;
    border:1.5px dashed #CBD5E1;
    border-radius:10px;
    background:var(--panel2);
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
    color:#94A3B8;
    font-size:12px;
}

.image-preview-box img{width:100%;height:100%;object-fit:cover}

.form-input option{color:#111;background:#fff}

/* Veg / Non-Veg radio row */
.radio-row{
    display:flex;
    gap:18px;
    align-items:center;
    margin-bottom:14px;
}

.radio-label{
    display:flex;
    align-items:center;
    gap:7px;
    font-size:13px;
    font-weight:700;
    cursor:pointer;
}

.radio-label input[type="radio"]{
    accent-color:var(--primary);
    width:16px;height:16px;
    cursor:pointer;
}

.radio-label .rl-dot{
    width:14px;height:14px;
    border-radius:2px;
    border:2px solid;
}

.radio-label.veg  .rl-dot{border-color:#059669;background:rgba(5,150,105,.15)}
.radio-label.nonveg .rl-dot{border-color:#DC2626;background:rgba(220,38,38,.15)}

.modal-actions{display:flex;gap:10px;margin-top:5px}
.modal-actions button{flex:1}

.btn-cancel{
    padding:12px;
    color:var(--muted);
    background:var(--panel2);
    border:1.5px solid var(--border);
    border-radius:9px;
    cursor:pointer;
    font-weight:750;
}
.btn-cancel:hover{background:#E5E7EB;color:var(--text)}

/* ============================================================
   RESPONSIVE
============================================================ */
@media(max-width:900px){
    .sidebar{width:205px}
    .content{padding:25px}
}

@media(max-width:700px){
    nav{padding:0 15px}
    .layout{display:block}
    .sidebar{
        width:100%;
        display:flex;
        flex-direction:row;
        overflow-x:auto;
        padding:8px;
        border-right:0;
        border-bottom:1px solid var(--border);
    }
    .sidebar-logo-block,.sidebar-section-label,.sidebar-spacer{display:none}
    .sidebar a{white-space:nowrap;margin:0;border-left:none;border-bottom:2px solid transparent;border-radius:7px}
    .sidebar a.active{border-left:none;border-bottom-color:var(--primary)}
    .content{padding:20px 15px}
    .top-actions{width:100%}
    .top-actions button{flex:1}
    .menu-grid{grid-template-columns:1fr}
}
</style>
</head>
<body>

<!-- ============================================================
     TOPBAR
============================================================ -->
<nav>
    <div class="brand">
        <div class="brand-icon">🍕</div>
        <div>
            <div style="font-size:17px;font-weight:900;letter-spacing:-.3px">CRAVINGO</div>
            <div style="font-size:10px;color:var(--muted);font-weight:600;letter-spacing:.6px;text-transform:uppercase;margin-top:-2px">Restaurant Partner</div>
        </div>
    </div>
    <div class="nav-actions">
        <a href="dashboard.php" class="header-link">← Dashboard</a>
        <a href="index.php" class="header-link logout">Logout</a>
    </div>
</nav>

<!-- ============================================================
     MAIN LAYOUT
============================================================ -->
<div class="layout">

    <!-- SIDEBAR — identical 240px premium shell as dashboard.php -->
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
        <a href="menu.php" class="active">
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

        <div class="top-bar">
            <div>
                <h1 class="page-title">Dish &amp; Menu Catalog</h1>
                <p class="page-sub">Update prices, categories, and item availability</p>
            </div>
            <div class="top-actions">
                <button class="btn-add" onclick="openAddModal()">+ Add New Dish</button>
                <button class="btn-reset" onclick="resetMenu()">🔄 Reset Menu</button>
            </div>
        </div>

        <!-- Search bar -->
        <div class="search-bar-wrap">
            <input
                type="text"
                id="menuSearch"
                class="search-bar"
                placeholder="🔍 Search by dish name..."
                autocomplete="off"
                oninput="filterDishCards()"
            >
            <span class="search-count" id="searchCount"></span>
        </div>

        <div id="saveStatus" class="save-status"></div>

        <div class="menu-grid" id="menuCatalogGrid">
            <!-- Dishes rendered here by JS -->
        </div>

    </div><!-- /content -->
</div><!-- /layout -->


<!-- ============================================================
     ADD / EDIT MODAL (single modal, dual mode)
============================================================ -->
<div class="modal-overlay" id="dishModal">
    <div class="modal">
        <!-- Title changes between Add / Edit -->
        <h3 id="modalTitle">🍽️ Add Menu Item</h3>

        <!-- Hidden: stores dish ID in edit mode; empty = add mode -->
        <input type="hidden" id="editDishId" value="">

        <label class="form-label">DISH NAME</label>
        <input type="text" id="dishNameInput" class="form-input" placeholder="e.g. Tandoori Paneer Tikka">

        <label class="form-label">DISH DESCRIPTION</label>
        <textarea id="dishDescInput" class="form-input" style="height:70px;resize:none;" placeholder="e.g. Fresh cottage cheese marinated in spiced yogurt and grilled in traditional tandoor..."></textarea>

        <label class="form-label">PRICE (₹)</label>
        <input type="number" id="dishPriceInput" class="form-input" placeholder="Price" min="1">

        <label class="form-label">CATEGORY</label>
        <select id="dishCatInput" class="form-input">
            <option value="Main Course">Main Course</option>
            <option value="Starters">Starters &amp; Snacks</option>
            <option value="Biryani">Biryani &amp; Rice</option>
            <option value="Breads">Breads &amp; Naan</option>
            <option value="Desserts">Desserts &amp; Shakes</option>
            <option value="Chaat">Chaat &amp; Street Food</option>
            <option value="Beverages">Beverages</option>
        </select>

        <!-- Veg / Non-Veg radio -->
        <label class="form-label">VEG / NON-VEG</label>
        <div class="radio-row">
            <label class="radio-label veg">
                <input type="radio" name="dishVeg" id="radioVeg" value="veg" checked>
                <div class="rl-dot"></div>
                Veg
            </label>
            <label class="radio-label nonveg">
                <input type="radio" name="dishVeg" id="radioNonVeg" value="nonveg">
                <div class="rl-dot"></div>
                Non-Veg
            </label>
        </div>

        <label class="form-label">FOOD IMAGE</label>
        <input
            type="file"
            id="dishImgInput"
            class="form-input file-input"
            accept="image/*"
            onchange="previewDishImage(event)"
        >
        <div id="imagePreviewBox" class="image-preview-box">
            <span>🍽️ Food image preview</span>
        </div>

        <div class="modal-actions">
            <button class="btn-add" onclick="saveDish()">Save Dish</button>
            <button class="btn-cancel" onclick="closeModal()">Cancel</button>
        </div>
    </div>
</div>


<!-- ============================================================
     FIREBASE
============================================================ -->
<script type="module">

import { initializeApp } from
    "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";

import { getDatabase, ref, onValue, set, update, remove } from
    "https://www.gstatic.com/firebasejs/10.8.0/firebase-database.js";

import { getFirestore, doc, setDoc, deleteDoc } from
    "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";


// ============================================================
// FIREBASE CONFIG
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
// INITIALIZE FIREBASE
// ============================================================

const app         = initializeApp(firebaseConfig);
const db          = getDatabase(app);
const firestoreDb = getFirestore(app);


/*
    ONE COMMON MENU PATH

    Firebase:
    restaurants/
      Pizza_Palace/
        menu/
          item_123/
            name, price, category, img, available, veg
*/

const RESTAURANT_NAME =
    localStorage.getItem("restaurant_name") ||
    localStorage.getItem("restaurantName") ||
    "Pizza Palace";

const RESTAURANT_KEY = RESTAURANT_NAME
    .trim()
    .replace(/[.#$[\]\/]/g, "")
    .replace(/\s+/g, "_")
    .replace(/_+/g, "_");

const menuRef = ref(db, `restaurants/${RESTAURANT_KEY}/menu`);


// ============================================================
// DEFAULT DISHES
// ============================================================

const DEFAULT_DISHES = [
    { id:"1",  name:"Pani Puri",         category:"Chaat • Street Food",          price:120, img:"food-panipuri.png",                                                                         available:true,  veg:true  },
    { id:"2",  name:"Dragon Momos",      category:"Momos • Tibetan",               price:150, img:"food-momos.png",                                                                           available:true,  veg:true  },
    { id:"3",  name:"Masala Dosa",       category:"Dosa • South Indian",           price:130, img:"food-dosa.png",                                                                            available:true,  veg:true  },
    { id:"4",  name:"Chole Bhature",     category:"North Indian • Punjabi",        price:180, img:"food-chole-bhature.png",                                                                   available:true,  veg:true  },
    { id:"5",  name:"Chicken Biryani",   category:"Biryani • Mughlai",             price:350, img:"biryani-wala-stall.jpg",                                                                   available:true,  veg:false },
    { id:"6",  name:"Kathiyawadi Thali", category:"Thali • Traditional",           price:420, img:"delicious-gujarati-kathiyawadi-thali-authentic-indian-meal-with-variety-dishes-cheese_1014870-8455.avif", available:true,  veg:true  },
    { id:"7",  name:"Hakka Noodles",     category:"Chinese • Asian",               price:220, img:"Veg-Hakka-Noodles-2-3.jpg",                                                                available:true,  veg:true  },
    { id:"8",  name:"Paneer Tikka",      category:"Pure Veg • North Indian",       price:280, img:"paneer-11.jpg",                                                                            available:true,  veg:true  },
    { id:"9",  name:"Salmon Sushi Roll", category:"Japanese • Sushi",              price:800, img:"realistic-of-sushi-close-up-foodgraphy-ai-generated-photo.jpg",                           available:true,  veg:false },
    { id:"10", name:"Butter Paneer",     category:"North Indian • Paneer",         price:280, img:"Butter-Paneer.jpg",                                                                        available:true,  veg:true  }
];


// ============================================================
// STATE
// ============================================================

let dishes        = [];
let firebaseLoaded = false;


// ============================================================
// UTILITIES
// ============================================================

function escapeHtml(value) {
    return String(value ?? "")
        .replace(/&/g,  "&amp;")
        .replace(/</g,  "&lt;")
        .replace(/>/g,  "&gt;")
        .replace(/"/g,  "&quot;")
        .replace(/'/g,  "&#039;");
}

function saveLocalCache() {
    // Store menu for restaurant panel
    localStorage.setItem("restaurantMenu", JSON.stringify(dishes));
    // Also store under the same key used by user side to display menu
    localStorage.setItem("cravingo_menu_items", JSON.stringify(dishes));
}

function loadLocalCache() {
    try {
        const data = JSON.parse(localStorage.getItem("restaurantMenu") || "null");
        if (Array.isArray(data) && data.length) return data;
    } catch (_) {}
    return JSON.parse(JSON.stringify(DEFAULT_DISHES));
}

function showStatus(message, type = "success") {
    const el = document.getElementById("saveStatus");
    el.textContent  = message;
    el.className    = "save-status " + type;
    clearTimeout(window.__statusTimer);
    window.__statusTimer = setTimeout(() => {
        el.textContent = "";
        el.className   = "save-status";
    }, 3000);
}


// ============================================================
// RENDER CATALOG
// ============================================================

function renderCatalog(list) {
    /* list is optional — defaults to full dishes array */
    const toRender = list !== undefined ? list : dishes;
    const grid     = document.getElementById("menuCatalogGrid");

    if (!toRender.length) {
        grid.innerHTML = `
            <div class="empty-menu">
                <div class="empty-icon">🍽️</div>
                <h3>No menu items found</h3>
                <p>Try a different search or click "Add New Dish".</p>
            </div>`;
        return;
    }

    grid.innerHTML = toRender.map(d => {
        const avail = d.available !== false;
        const isVeg = d.veg !== false;
        const image = d.img || d.image || "paneer-11.jpg";

        const imgSrc = String(image).startsWith("data:image/") ? image
                     : String(image).startsWith("http")        ? image
                     : "../user_side/" + image;

        return `
        <div class="menu-card ${avail ? "" : "is-off"}">
            <div class="image-wrap">
                <img
                    src="${escapeHtml(imgSrc)}"
                    alt="${escapeHtml(d.name)}"
                    onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&q=80';"
                >
                <span class="veg-dot ${isVeg ? "veg" : "nonveg"}">${isVeg ? "V" : "N"}</span>
                <span class="availability ${avail ? "available" : "unavailable"}">
                    ${avail ? "● Available" : "● Unavailable"}
                </span>
            </div>

            <div class="card-body">
                <div class="item-name">${escapeHtml(d.name)}</div>
                ${d.description ? `<div style="font-size:12px;color:var(--muted);line-height:1.4;margin:3px 0 6px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">${escapeHtml(d.description)}</div>` : ""}
                <div class="item-cat">${escapeHtml(d.category || "Food")}</div>
                <div class="item-veg-label ${isVeg ? "veg" : "nonveg"}">
                    ${isVeg ? "🟢 Veg" : "🔴 Non-Veg"}
                </div>

                <div class="card-bottom">
                    <div class="item-price">₹${Number(d.price || 0)}</div>

                    <div class="card-actions">
                        <button
                            class="switch ${avail ? "on" : ""}"
                            onclick="toggleAvailable('${escapeHtml(d.id)}')"
                            title="${avail ? "Mark unavailable" : "Mark available"}"
                        ><span></span></button>

                        <button
                            class="edit-btn"
                            onclick="openEditModal('${escapeHtml(d.id)}')"
                            title="Edit dish"
                        >✏️ Edit</button>

                        <button
                            class="delete-btn"
                            onclick="removeDish('${escapeHtml(d.id)}')"
                            title="Delete dish"
                        >🗑</button>
                    </div>
                </div>
            </div>
        </div>`;
    }).join("");
}


// ============================================================
// SEARCH / FILTER — JS-only, no Firebase call
// ============================================================

window.filterDishCards = function() {
    const query = (document.getElementById("menuSearch").value || "").trim().toLowerCase();
    const countEl = document.getElementById("searchCount");

    if (!query) {
        renderCatalog();
        countEl.textContent = dishes.length + " items";
        return;
    }

    const filtered = dishes.filter(d => d.name.toLowerCase().includes(query));
    renderCatalog(filtered);
    countEl.textContent = filtered.length + " of " + dishes.length + " items";
};


// ============================================================
// WRITE MENU TO FIREBASE — uses update() per dish key to
// avoid last-write-wins data loss on concurrent saves.
// ============================================================

async function writeMenuToFirebase() {
    // Build a flat update map: { "dishId": { ...dishData }, ... }
    // update() on the menuRef node merges each key independently.
    const updateMap = {};

    dishes.forEach(d => {
        const itemObj = {
            id:         String(d.id),
            name:       d.name || "Food Item",
            price:      Number(d.price || 0),
            category:   d.category || "Food",
            img:        d.img   || d.image || "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&q=80",
            image:      d.image || d.img   || "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&q=80",
            available:  d.available !== false,
            veg:        d.veg !== false,
            description: d.description || d.desc || "",
            restaurant: RESTAURANT_NAME,
            updated_at: new Date().toISOString()
        };
        updateMap[String(d.id)] = itemObj;

        // Also save into Cloud Firestore
        try {
            setDoc(
                doc(firestoreDb, `restaurants/${RESTAURANT_KEY}/menu`, String(d.id)),
                itemObj
            ).catch(() => {});
        } catch (_) {}
    });

    // update() merges keys — concurrent saves will not overwrite each other's distinct dish keys
    await update(menuRef, updateMap);
}


// ============================================================
// MODAL — OPEN ADD
// ============================================================

function openAddModal() {
    /* Clear edit state */
    document.getElementById("editDishId").value    = "";
    document.getElementById("modalTitle").textContent = "🍽️ Add Menu Item";

    /* Reset fields */
    document.getElementById("dishNameInput").value  = "";
    document.getElementById("dishDescInput").value  = "";
    document.getElementById("dishPriceInput").value = "";
    document.getElementById("dishCatInput").value   = "Main Course";
    document.getElementById("radioVeg").checked     = true;
    document.getElementById("dishImgInput").value   = "";
    document.getElementById("imagePreviewBox").innerHTML = "<span>🍽️ Food image preview</span>";

    document.getElementById("dishModal").classList.add("active");
    document.getElementById("dishNameInput").focus();
}

window.openAddModal = openAddModal;


// ============================================================
// MODAL — OPEN EDIT  (pre-fills all fields)
// ============================================================

window.openEditModal = function(id) {
    const dish = dishes.find(d => String(d.id) === String(id));
    if (!dish) return;

    /* Set edit state */
    document.getElementById("editDishId").value    = String(id);
    document.getElementById("modalTitle").textContent = "✏️ Edit Menu Item";

    /* Pre-fill fields */
    document.getElementById("dishNameInput").value  = dish.name  || "";
    document.getElementById("dishDescInput").value  = dish.description || dish.desc || "";
    document.getElementById("dishPriceInput").value = dish.price || "";
    document.getElementById("dishCatInput").value   = dish.category || "Main Course";

    /* Veg/non-veg */
    if (dish.veg === false) {
        document.getElementById("radioNonVeg").checked = true;
    } else {
        document.getElementById("radioVeg").checked = true;
    }

    /* Image preview */
    const imgSrc = dish.img || dish.image || "";
    const box    = document.getElementById("imagePreviewBox");
    if (imgSrc) {
        const fullSrc = String(imgSrc).startsWith("data:image/") ? imgSrc
                      : String(imgSrc).startsWith("http")        ? imgSrc
                      : "../user_side/" + imgSrc;
        box.innerHTML = `<img src="${escapeHtml(fullSrc)}" alt="Current image" onerror="this.onerror=null;this.style.display='none'">`;
    } else {
        box.innerHTML = "<span>🍽️ Food image preview</span>";
    }

    /* Clear file input so old file is not re-used unless user picks a new one */
    document.getElementById("dishImgInput").value = "";

    document.getElementById("dishModal").classList.add("active");
    document.getElementById("dishNameInput").focus();
};


// ============================================================
// MODAL — CLOSE
// ============================================================

function closeModal() {
    document.getElementById("dishModal").classList.remove("active");
}

window.closeModal = closeModal;


// ============================================================
// SAVE DISH — handles both Add and Edit modes
// ============================================================

window.saveDish = async function() {

    const name        = document.getElementById("dishNameInput").value.trim();
    const description = document.getElementById("dishDescInput").value.trim();
    const price       = Number(document.getElementById("dishPriceInput").value);
    const category    = document.getElementById("dishCatInput").value;
    const vegRadio    = document.querySelector('input[name="dishVeg"]:checked');
    const isVeg       = vegRadio ? vegRadio.value === "veg" : true;
    const imageFile   = document.getElementById("dishImgInput").files[0];
    const editId      = document.getElementById("editDishId").value.trim();

    if (!name) {
        alert("Please enter a dish name.");
        return;
    }

    if (!price || price <= 0) {
        alert("Please enter a valid price.");
        return;
    }

    let foodImage = null;

    try {
        if (imageFile) {
            foodImage = await compressFoodImage(imageFile);
        }
    } catch (error) {
        alert("Image could not be processed. Please try another image.");
        console.error(error);
        return;
    }

    /* ---- EDIT MODE ---- */
    if (editId) {
        const index = dishes.findIndex(d => String(d.id) === editId);
        if (index === -1) {
            alert("Dish not found.");
            return;
        }

        /* Update fields — keep existing image if no new one uploaded */
        dishes[index].name        = name;
        dishes[index].description = description;
        dishes[index].price       = price;
        dishes[index].category    = category;
        dishes[index].veg         = isVeg;

        if (foodImage) {
            dishes[index].img   = foodImage;
            dishes[index].image = foodImage;
        }

        saveLocalCache();
        renderCatalog();
        window.filterDishCards(); /* re-apply any active search */

        // Sync to Supabase & backend
        try {
            fetch('php/save_menu_item.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(dishes[index])
            }).catch(e => console.warn('Supabase menu save warning:', e));
        } catch (_) {}

        try {
            await writeMenuToFirebase();
        } catch (_) {}

        closeModal();
        showStatus("Dish updated ✓");
        return;
    }

    /* ---- ADD MODE ---- */
    const dish = {
        id:          String(Date.now()),
        name,
        description,
        price,
        category,
        veg:         isVeg,
        img:         foodImage || "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&q=80",
        image:       foodImage || "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&q=80",
        available:   true
    };

    dishes.push(dish);
    saveLocalCache();
    renderCatalog();
    window.filterDishCards();

    // Sync to Supabase & backend
    try {
        fetch('php/save_menu_item.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(dish)
        }).catch(e => console.warn('Supabase menu save warning:', e));
    } catch (_) {}

    try {
        await writeMenuToFirebase();
    } catch (_) {}

    closeModal();
    document.getElementById("dishNameInput").value  = "";
    document.getElementById("dishDescInput").value  = "";
    document.getElementById("dishPriceInput").value = "";
    document.getElementById("dishImgInput").value   = "";
    document.getElementById("imagePreviewBox").innerHTML = "<span>🍽️ Food image preview</span>";

    showStatus(foodImage ? "Dish added with image ✓" : "Dish added ✓");
};


// ============================================================
// TOGGLE AVAILABLE
// ============================================================

window.toggleAvailable = async function(id) {
    const index = dishes.findIndex(d => String(d.id) === String(id));
    if (index < 0) return;

    dishes[index].available = dishes[index].available === false;

    renderCatalog();
    window.filterDishCards();
    saveLocalCache();

    // Sync to Supabase & backend
    try {
        fetch('php/save_menu_item.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(dishes[index])
        }).catch(() => {});
    } catch (_) {}

    try {
        await writeMenuToFirebase();
    } catch (_) {}
    showStatus("Availability updated ✓");
};


// ============================================================
// REMOVE DISH
// ============================================================

window.removeDish = async function(id) {
    const dish = dishes.find(d => String(d.id) === String(id));
    if (!dish) return;
    if (!confirm(`Delete "${dish.name}" from menu?`)) return;

    dishes = dishes.filter(d => String(d.id) !== String(id));

    renderCatalog();
    window.filterDishCards();
    saveLocalCache();

    // Sync to Supabase & backend
    try {
        fetch('php/delete_menu_item.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        }).catch(() => {});
    } catch (_) {}

    try {
        await remove(ref(db, `restaurants/${RESTAURANT_KEY}/menu/${id}`));
        try {
            await deleteDoc(doc(firestoreDb, `restaurants/${RESTAURANT_KEY}/menu`, String(id)));
        } catch (_) {}
    } catch (_) {}
    showStatus("Dish deleted ✓");
};


// ============================================================
// PREVIEW DISH IMAGE
// ============================================================

window.previewDishImage = function(event) {
    const file = event.target.files && event.target.files[0];
    const box  = document.getElementById("imagePreviewBox");

    if (!file) {
        box.innerHTML = "<span>🍽️ Food image preview</span>";
        return;
    }

    if (!file.type.startsWith("image/")) {
        alert("Please select a food image file.");
        event.target.value = "";
        box.innerHTML = "<span>🍽️ Food image preview</span>";
        return;
    }

    const reader = new FileReader();
    reader.onload = e => {
        box.innerHTML = `<img src="${e.target.result}" alt="Food preview">`;
    };
    reader.readAsDataURL(file);
};


// ============================================================
// COMPRESS FOOD IMAGE — stores as Base64 in Firebase
// ============================================================

function compressFoodImage(file, maxWidth = 700, quality = 0.78) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onerror = () => reject(new Error("Image read failed."));
        reader.onload  = event => {
            const img = new Image();
            img.onerror = () => reject(new Error("Invalid image."));
            img.onload  = () => {
                let w = img.width;
                let h = img.height;
                if (w > maxWidth) { h = Math.round(h * maxWidth / w); w = maxWidth; }
                const canvas = document.createElement("canvas");
                canvas.width  = w;
                canvas.height = h;
                canvas.getContext("2d").drawImage(img, 0, 0, w, h);
                resolve(canvas.toDataURL("image/jpeg", quality));
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    });
}


// ============================================================
// RESET MENU
// ============================================================

window.resetMenu = async function() {
    if (!confirm("Reset menu? All custom changes will be cleared.")) return;
    dishes = JSON.parse(JSON.stringify(DEFAULT_DISHES));
    saveLocalCache();
    renderCatalog();
    window.filterDishCards();
    try {
        await writeMenuToFirebase();
        showStatus("Default menu restored ✓");
    } catch (error) {
        console.error(error);
        showStatus("Reset failed: " + error.message, "error");
    }
};


// ============================================================
// REAL-TIME MENU LISTENER
// ============================================================

onValue(menuRef, snapshot => {
    const data = snapshot.val();

    if (data && typeof data === "object") {
        dishes = Object.values(data);
        /* Ensure veg field exists for legacy items */
        dishes.forEach(d => { if (d.veg === undefined) d.veg = true; });
        firebaseLoaded = true;
        saveLocalCache();
        renderCatalog();
        window.filterDishCards();
        /* Update search count */
        document.getElementById("searchCount").textContent = dishes.length + " items";
        return;
    }

    /* First time — Firebase menu empty, upload defaults */
    if (!firebaseLoaded) {
        dishes = loadLocalCache();
        renderCatalog();
        window.filterDishCards();
        document.getElementById("searchCount").textContent = dishes.length + " items";

        writeMenuToFirebase()
            .then(() => showStatus("Menu connected to Cloud ✓"))
            .catch(error => {
                console.error(error);
                showStatus("Connection failed", "error");
            });

        firebaseLoaded = true;
    }

}, error => {
    console.error("Menu error:", error);
    dishes = loadLocalCache();
    renderCatalog();
    window.filterDishCards();
    showStatus("Connection error: " + error.message, "error");
});


// ============================================================
// CLOSE MODAL ON BACKDROP CLICK
// ============================================================

document.getElementById("dishModal").addEventListener("click", e => {
    if (e.target.id === "dishModal") closeModal();
});


// ============================================================
// INITIALIZE
// ============================================================

renderCatalog();
document.getElementById("searchCount").textContent = dishes.length + " items";

// Sync from Supabase & backend on page load
async function syncFromBackend() {
    try {
        const res = await fetch('php/get_menu_items.php');
        const data = await res.json();
        if (data.success && Array.isArray(data.dishes) && data.dishes.length > 0) {
            const existingIds = new Set(dishes.map(d => String(d.id)));
            let added = false;
            data.dishes.forEach(d => {
                const sId = String(d.id);
                if (!existingIds.has(sId)) {
                    dishes.push(d);
                    existingIds.add(sId);
                    added = true;
                }
            });
            if (added) {
                saveLocalCache();
                renderCatalog();
                window.filterDishCards();
                document.getElementById("searchCount").textContent = dishes.length + " items";
            }
        }
    } catch(e) {
        console.warn('Backend menu sync:', e);
    }
}
syncFromBackend();

</script>
</body>
</html>
