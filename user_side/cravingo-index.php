<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Food Online — Cravingo Bite Rush</title>
<link rel="stylesheet" href="zomato-common.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Plus Jakarta Sans',system-ui,-apple-system,sans-serif}
body{background:#f8fafc;color:#1c1c1c;min-height:100vh}
.zomato-header{background:#fff;border-bottom:1px solid #e8e8e8;padding:0 40px;height:72px;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:1000;box-shadow:0 2px 8px rgba(0,0,0,.04)}
.zomato-logo{display:flex;align-items:center;gap:10px;text-decoration:none}.logo-badge{width:42px;height:42px;background:linear-gradient(135deg,#e23744,#ff5252);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:22px;color:#fff}.logo-text .brand-name{font-size:22px;font-weight:900;color:#e23744;letter-spacing:-.5px;display:block;line-height:1}.logo-text .brand-tag{font-size:10px;font-weight:700;color:#696969;letter-spacing:2px;text-transform:uppercase;display:block;margin-top:3px}
.header-center-location{display:flex;align-items:center;gap:8px;background:#f1f5f9;border:1px solid #e2e8f0;padding:7px 16px;border-radius:50px;cursor:pointer}.location-icon{color:#e23744}.location-text{font-size:13px;font-weight:700}.location-detect-btn{background:none;border:0;color:#e23744;cursor:pointer}.header-right{display:flex;align-items:center;gap:16px}.header-link{color:#333;text-decoration:none;font-size:14px;font-weight:600;padding:8px 14px;border-radius:8px;display:inline-flex;align-items:center;gap:6px}.header-link:hover{color:#e23744;background:#fff5f5}.cart-wrap{position:relative;display:flex;align-items:center;justify-content:center;width:40px;height:40px;background:#f8fafc;border:1px solid #e8e8e8;border-radius:10px;text-decoration:none;font-size:18px;color:#333}.cart-badge{position:absolute;top:-6px;right:-6px;background:#e23744;color:#fff;border-radius:50%;width:20px;height:20px;font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center;border:2px solid #fff}.header-btn{background:linear-gradient(135deg,#e23744,#ff5252);color:#fff!important;padding:9px 20px;border-radius:10px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 4px 14px rgba(226,55,68,.3)}
.order-hero-wrap{max-width:1520px;width:100%;margin:20px auto 0;padding:0 30px}.order-hero-card{position:relative;background:linear-gradient(90deg,rgba(17,24,39,.88),rgba(17,24,39,.55),rgba(17,24,39,.2)),url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1400&q=80') center/cover no-repeat;border-radius:20px;padding:45px 40px;color:#fff;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.12);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:25px}.hero-left-content{max-width:620px}.hero-badge-tag{background:linear-gradient(135deg,#e23744,#ff5252);color:#fff;font-size:12px;font-weight:800;padding:6px 14px;border-radius:50px;display:inline-block;margin-bottom:14px}.hero-main-title{font-size:36px;font-weight:900;line-height:1.2;margin-bottom:10px}.hero-subtext{font-size:15px;color:rgba(255,255,255,.88);line-height:1.5;margin-bottom:20px}.hero-loc-pill{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.2);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.35);padding:9px 18px;border-radius:50px;font-size:13px;font-weight:700;color:#fff;cursor:pointer}.hero-offer-box{background:rgba(0,0,0,.45);backdrop-filter:blur(12px);border:1px dashed rgba(255,255,255,.3);border-radius:16px;padding:20px 24px;text-align:center;min-width:220px}.hero-offer-box h4{color:#fca5a5;font-size:12px;text-transform:uppercase;letter-spacing:1px}.discount-num{font-size:26px;font-weight:900}.hero-offer-box p{font-size:12px;color:rgba(255,255,255,.75);margin-top:4px}
.filters-container{max-width:1520px;width:100%;margin:22px auto 0;padding:0 30px;display:flex;gap:12px;flex-wrap:wrap;align-items:center}.search-box-wrapper{position:relative;flex:1;min-width:320px}.search-box-wrapper span{position:absolute;left:15px;top:50%;transform:translateY(-50%);color:#999}.search-box-input{width:100%;background:#fff;border:1.5px solid #e8e8e8;border-radius:50px;padding:12px 20px 12px 42px;font-size:14px;outline:none}.search-box-input:focus{border-color:#e23744}.pill-btn{background:#fff;border:1.5px solid #e8e8e8;color:#444;padding:10px 18px;border-radius:50px;font-size:13px;font-weight:600;cursor:pointer}.pill-btn:hover,.pill-btn.active{background:#fff0f0;border-color:#e23744;color:#e23744}
.order-layout{max-width:1520px;width:100%;margin:28px auto 70px;padding:0 30px;display:grid;grid-template-columns:1fr 360px;gap:30px}.dishes-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:24px}.dish-card{background:#fff;border:1px solid #e8e8e8;border-radius:16px;overflow:hidden;transition:.25s;display:flex;flex-direction:column;box-shadow:0 2px 10px rgba(0,0,0,.04)}.dish-card:hover{transform:translateY(-5px);box-shadow:0 12px 25px rgba(0,0,0,.1)}.dish-img-box{height:180px;position:relative;overflow:hidden;background:#eee}.dish-img-box img{width:100%;height:100%;object-fit:cover}.dish-time-badge{position:absolute;bottom:10px;left:10px;background:rgba(0,0,0,.75);color:#fff;font-size:11px;font-weight:700;padding:4px 9px;border-radius:20px}.dish-rating-badge{position:absolute;top:10px;right:10px;background:#24963f;color:#fff;font-size:12px;font-weight:800;padding:3px 8px;border-radius:6px}.dish-info{padding:16px 18px;display:flex;flex-direction:column;flex:1}.dish-meta-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:6px}.badge-veg-dot,.badge-nonveg-dot{width:15px;height:15px;border:1.5px solid #24963f;border-radius:3px;display:flex;align-items:center;justify-content:center}.badge-veg-dot:after{content:'';width:7px;height:7px;background:#24963f;border-radius:50%}.badge-nonveg-dot{border-color:#e23744}.badge-nonveg-dot:after{content:'';width:7px;height:7px;background:#e23744;border-radius:50%}.dish-cuisine{font-size:12px;color:#696969;font-weight:500}.dish-name{font-size:17px;font-weight:800;color:#1c1c1c;margin-bottom:4px;line-height:1.3}.dish-vendor{font-size:13px;color:#696969;margin-bottom:14px}.dish-footer{margin-top:auto;padding-top:12px;border-top:1px solid #f0f0f0;display:flex;justify-content:space-between;align-items:center}.dish-price{font-size:18px;font-weight:900}.btn-add-cart{background:#fff;color:#e23744;border:1.5px solid #e23744;padding:7px 18px;border-radius:8px;font-size:13px;font-weight:800;cursor:pointer}.btn-add-cart:hover{background:#e23744;color:#fff}.btn-add-cart:disabled{background:#ddd!important;color:#888!important;border-color:#ccc!important;cursor:not-allowed!important}
.cart-sidebar-card{background:#fff;border:1px solid #e8e8e8;border-radius:16px;padding:24px;position:sticky;top:90px;height:fit-content;box-shadow:0 4px 20px rgba(0,0,0,.05)}.cart-side-head{display:flex;justify-content:space-between;padding-bottom:14px;border-bottom:1px solid #f0f0f0;margin-bottom:16px}.cart-side-head h3{font-size:18px}.cart-item-row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f8f8f8;font-size:13px}.cart-subtotal{margin-top:16px;padding-top:14px;border-top:2px dashed #e8e8e8;display:flex;justify-content:space-between;font-size:16px;font-weight:800}.btn-checkout-side{width:100%;padding:14px;background:linear-gradient(135deg,#e23744,#ff5252);color:#fff;border:0;border-radius:10px;font-size:15px;font-weight:800;margin-top:18px;cursor:pointer}
.modal-loc-overlay{position:fixed;inset:0;background:rgba(0,0,0,.6);backdrop-filter:blur(4px);z-index:2000;display:none;align-items:center;justify-content:center;padding:20px}.modal-loc-overlay.active{display:flex}.modal-loc-card{background:#fff;border-radius:20px;padding:30px;width:100%;max-width:440px}.loc-option-btn{width:100%;text-align:left;padding:12px 16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;font-size:14px;font-weight:700;margin-bottom:8px;cursor:pointer;display:flex;justify-content:space-between}.btn-detect-gps{width:100%;padding:14px;background:linear-gradient(135deg,#e23744,#ff5252);color:#fff;border:0;border-radius:12px;font-weight:800;cursor:pointer;margin-bottom:18px}.toast-pop{position:fixed;bottom:24px;right:24px;background:#1c1c1c;color:#fff;padding:14px 22px;border-radius:10px;font-size:14px;font-weight:600;z-index:10000;opacity:0;transform:translateY(10px);transition:.3s;pointer-events:none;border-left:4px solid #10b981}.toast-pop.show{opacity:1;transform:translateY(0)}
.firebase-status{font-size:12px;font-weight:700;padding:6px 10px;border-radius:20px;background:#ecfdf5;color:#059669}.empty-menu{grid-column:1/-1;text-align:center;padding:60px 20px;background:#fff;border:1px dashed #ddd;border-radius:16px;color:#888}
@media(max-width:1100px){.header-center-location{display:none}.header-link{display:none}}@media(max-width:900px){.order-layout{grid-template-columns:1fr}.cart-sidebar-card{display:none}.order-hero-wrap,.filters-container,.order-layout{padding-left:20px;padding-right:20px}}@media(max-width:600px){.zomato-header{padding:0 15px}.hero-main-title{font-size:28px}.search-box-wrapper{min-width:100%}}
</style>

<!-- ═══ DISH CARD HOVER & MOUSE EFFECTS ═══ -->
<style>
/* ── Base card: smoother transition ── */
.dish-card{
  transition:transform .32s cubic-bezier(.22,1,.36,1),
             box-shadow .32s cubic-bezier(.22,1,.36,1),
             border-color .25s;
  will-change:transform;
  border:1.5px solid #e8e8e8;
}

/* ── Hover: lift + red glow border ── */
.dish-card:hover{
  transform:translateY(-8px) scale(1.018);
  box-shadow:0 20px 45px rgba(226,55,68,.18), 0 6px 16px rgba(0,0,0,.08);
  border-color:#e23744;
}

/* ── Image: zoom on hover ── */
.dish-img-box{overflow:hidden}
.dish-img-box img{
  transition:transform .5s cubic-bezier(.22,1,.36,1);
  will-change:transform;
}
.dish-card:hover .dish-img-box img{
  transform:scale(1.1);
}

/* ── Quick-add overlay slides up on hover ── */
.dish-img-box{position:relative}
.dc-quick-overlay{
  position:absolute;inset:0;
  background:linear-gradient(to top,rgba(0,0,0,.72) 0%,rgba(0,0,0,.18) 60%,transparent 100%);
  display:flex;align-items:flex-end;justify-content:center;
  padding-bottom:14px;
  opacity:0;
  transform:translateY(8px);
  transition:opacity .3s ease, transform .3s ease;
  pointer-events:none;
}
.dish-card:hover .dc-quick-overlay{
  opacity:1;transform:translateY(0);pointer-events:auto;
}
.dc-quick-btn{
  background:linear-gradient(135deg,#e23744,#ff5252);
  color:#fff;border:none;border-radius:50px;
  padding:8px 22px;font-size:13px;font-weight:800;
  cursor:pointer;letter-spacing:.3px;
  box-shadow:0 4px 14px rgba(226,55,68,.45);
  transition:transform .15s,box-shadow .15s;
}
.dc-quick-btn:hover{transform:scale(1.06);box-shadow:0 6px 20px rgba(226,55,68,.6)}

/* ── Wishlist heart ── */
.dc-heart{
  position:absolute;top:10px;left:10px;
  width:32px;height:32px;
  background:rgba(255,255,255,.88);
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:15px;cursor:pointer;
  opacity:0;transform:scale(.7);
  transition:opacity .25s, transform .25s;
  z-index:5;
  border:none;
  box-shadow:0 2px 8px rgba(0,0,0,.15);
  line-height:1;
}
.dish-card:hover .dc-heart{opacity:1;transform:scale(1)}
.dc-heart.liked{opacity:1;transform:scale(1)}
.dc-heart.liked .dc-heart-icon{filter:none}
.dc-heart-icon{transition:transform .2s}
.dc-heart:active .dc-heart-icon{transform:scale(1.4)}

/* ── Add-to-cart button: ripple + bounce ── */
.btn-add-cart{position:relative;overflow:hidden}
@keyframes dc-bounce{
  0%{transform:scale(1)}
  35%{transform:scale(.88)}
  65%{transform:scale(1.14)}
  100%{transform:scale(1)}
}
.btn-add-cart.dc-bouncing{animation:dc-bounce .35s ease forwards}
.dc-ripple{
  position:absolute;border-radius:50%;
  background:rgba(255,255,255,.45);
  transform:scale(0);pointer-events:none;
  animation:dc-ripple-anim .5s linear;
}
@keyframes dc-ripple-anim{
  to{transform:scale(4);opacity:0}
}

/* ── Floating "+1" price pop ── */
@keyframes dc-floatup{
  0%{opacity:1;transform:translateY(0) scale(1)}
  100%{opacity:0;transform:translateY(-48px) scale(.8)}
}
.dc-price-pop{
  position:fixed;pointer-events:none;z-index:9999;
  font-size:13px;font-weight:900;color:#e23744;
  background:#fff;border:1.5px solid #e23744;
  border-radius:50px;padding:3px 10px;
  animation:dc-floatup .75s ease forwards;
}
</style>
</head>
<body>

<nav class="zomato-header">
<a href="cravingo-index.php" class="zomato-logo"><div class="logo-badge">🍽️</div><div class="logo-text"><span class="brand-name">CRAVINGO</span><span class="brand-tag">Your Ultimate Cravings Destination.</span></div></a>
<div class="header-center-location" onclick="openLocationModal()"><span class="location-icon">📍</span><span class="location-text" id="navLocationText">Detecting Location...</span><span>▼</span></div>
<div class="header-right">
<a href="cravingo-index.php" class="header-link">🏠 Home</a><a href="cravingo-dining.php" class="header-link">🍽️ Dining</a><a href="bar/index.php" class="header-link">🍸 Nightlife</a><a href="hotel book/index.php" class="header-link">🏨 Hotel Booking</a>
<a href="cravingo-cart.php" class="cart-wrap">🛒<span class="cart-badge" id="cartCount">0</span></a><a href="cravingo-account.php" class="header-link">👤 Account</a>
</div>
</nav>

<div class="order-hero-wrap"><div class="order-hero-card">
<div class="hero-left-content"><span class="hero-badge-tag">🔥 Cravingo Super Deals • 50% OFF</span><h1 class="hero-main-title">Delicious Food, Delivered Fast 🍕</h1><p class="hero-subtext">Order from top rated street food stalls, cloud kitchens, and gourmet diners near you.</p><div class="hero-loc-pill" onclick="openLocationModal()">📍 Delivering To: <span id="activeDeliveryLoc">Detecting location...</span> <span>Change ▾</span></div></div>
<div class="hero-offer-box"><h4>Use Coupon</h4><div class="discount-num">CRAVE50</div><p>Flat 50% OFF on your first 3 orders • Min ₹199</p></div>
</div></div>

<div class="filters-container">
<div class="search-box-wrapper"><span>🔍</span><input type="text" id="searchInput" class="search-box-input" placeholder="Search by dish name, cuisine, stall..." oninput="filterDishes()"></div>
<button class="pill-btn active" onclick="setCategoryFilter('all',this)">🍽️ All</button>
<button class="pill-btn" onclick="setCategoryFilter('chaat',this)">🥘 Chaat</button>
<button class="pill-btn" onclick="setCategoryFilter('biryani',this)">🍱 Biryani</button>
<button class="pill-btn" onclick="setCategoryFilter('momos',this)">🥟 Momos</button>
<button class="pill-btn" onclick="setCategoryFilter('dosa',this)">🫓 Dosa</button>
<button class="pill-btn" onclick="setCategoryFilter('chinese',this)">🍜 Chinese</button>
<button class="pill-btn" onclick="setCategoryFilter('thali',this)">🍛 Thali</button>
<button class="pill-btn" onclick="setCategoryFilter('paneer',this)">🧀 Paneer</button>
</div>

<div class="order-layout"><div>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px"><h2 style="font-size:22px;font-weight:800" id="resultTitle">Available Carts & Stalls</h2><span id="restoStatusBadge" class="firebase-status">● Firebase Menu Live</span></div>
<div id="restClosedBanner" style="display:none;background:#fff3f3;border:1px solid #ffcdd2;border-radius:10px;padding:14px 20px;margin-bottom:18px">🔴 Restaurant is Currently Closed</div>

<!-- ORIGINAL STATIC DISHES + LIVE FIREBASE DISHES -->
<div class="dishes-grid" id="dishesGrid">

<div class="dish-card" data-category="chaat" data-name="Pani Puri"><div class="dish-img-box"><img src="food-panipuri.png" alt="Pani Puri"><div class="dish-time-badge">⚡ 20-25 min</div><div class="dish-rating-badge">★ 4.7</div></div><div class="dish-info"><div class="dish-meta-top"><span class="badge-veg-dot"></span><span class="dish-cuisine">Chaat • Street Food</span></div><div class="dish-name">Pani Puri</div><div class="dish-vendor">📍 Pani Puri Wala • <span class="vendor-loc">Local Area</span></div><div class="dish-footer"><div class="dish-price">₹120</div><button class="btn-add-cart" onclick="addToCart('Pani Puri',120,'Pani Puri Wala','food-panipuri.png','chaat')">+ Add</button></div></div></div>

<div class="dish-card" data-category="momos" data-name="Dragon Momos"><div class="dish-img-box"><img src="food-momos.png" alt="Dragon Momos"><div class="dish-time-badge">⚡ 25-30 min</div><div class="dish-rating-badge">★ 4.3</div></div><div class="dish-info"><div class="dish-meta-top"><span class="badge-nonveg-dot"></span><span class="dish-cuisine">Momos • Tibetan</span></div><div class="dish-name">Dragon Momos</div><div class="dish-vendor">📍 Dragon Momos • <span class="vendor-loc">Local Area</span></div><div class="dish-footer"><div class="dish-price">₹150</div><button class="btn-add-cart" onclick="addToCart('Dragon Momos',150,'Dragon Momos','food-momos.png','momos')">+ Add</button></div></div></div>

<div class="dish-card" data-category="dosa" data-name="Masala Dosa"><div class="dish-img-box"><img src="food-dosa.png" alt="Masala Dosa"><div class="dish-time-badge">⚡ 20 min</div><div class="dish-rating-badge">★ 4.6</div></div><div class="dish-info"><div class="dish-meta-top"><span class="badge-veg-dot"></span><span class="dish-cuisine">Dosa • South Indian</span></div><div class="dish-name">Masala Dosa</div><div class="dish-vendor">📍 Anna Dosa Corner • <span class="vendor-loc">Local Area</span></div><div class="dish-footer"><div class="dish-price">₹130</div><button class="btn-add-cart" onclick="addToCart('Masala Dosa',130,'Anna Dosa','food-dosa.png','dosa')">+ Add</button></div></div></div>

<div class="dish-card" data-category="chaat" data-name="Chole Bhature"><div class="dish-img-box"><img src="food-chole-bhature.png" alt="Chole Bhature"><div class="dish-time-badge">⚡ 25 min</div><div class="dish-rating-badge">★ 4.4</div></div><div class="dish-info"><div class="dish-meta-top"><span class="badge-veg-dot"></span><span class="dish-cuisine">North Indian • Punjabi</span></div><div class="dish-name">Chole Bhature</div><div class="dish-vendor">📍 Chole Bhature Hub • <span class="vendor-loc">Local Area</span></div><div class="dish-footer"><div class="dish-price">₹180</div><button class="btn-add-cart" onclick="addToCart('Chole Bhature',180,'Chole Bhature Hub','food-chole-bhature.png','chaat')">+ Add</button></div></div></div>

<div class="dish-card" data-category="biryani" data-name="Chicken Biryani"><div class="dish-img-box"><img src="biryani-wala-stall.jpg" alt="Chicken Biryani"><div class="dish-time-badge">⚡ 30 min</div><div class="dish-rating-badge">★ 4.5</div></div><div class="dish-info"><div class="dish-meta-top"><span class="badge-nonveg-dot"></span><span class="dish-cuisine">Biryani • Mughlai</span></div><div class="dish-name">Chicken Biryani</div><div class="dish-vendor">📍 Biryani Wala • <span class="vendor-loc">Local Area</span></div><div class="dish-footer"><div class="dish-price">₹350</div><button class="btn-add-cart" onclick="addToCart('Chicken Biryani',350,'Biryani Wala','biryani-wala-stall.jpg','biryani')">+ Add</button></div></div></div>

<div class="dish-card" data-category="thali" data-name="Kathiyawadi Thali"><div class="dish-img-box"><img src="delicious-gujarati-kathiyawadi-thali-authentic-indian-meal-with-variety-dishes-cheese_1014870-8455.avif" alt="Kathiyawadi Thali"><div class="dish-time-badge">⚡ 35 min</div><div class="dish-rating-badge">★ 4.4</div></div><div class="dish-info"><div class="dish-meta-top"><span class="badge-veg-dot"></span><span class="dish-cuisine">Thali • Traditional</span></div><div class="dish-name">Kathiyawadi Thali</div><div class="dish-vendor">📍 Desi Dhaba • <span class="vendor-loc">Local Area</span></div><div class="dish-footer"><div class="dish-price">₹420</div><button class="btn-add-cart" onclick="addToCart('Kathiyawadi Thali',420,'Desi Dhaba','delicious-gujarati-kathiyawadi-thali-authentic-indian-meal-with-variety-dishes-cheese_1014870-8455.avif','thali')">+ Add</button></div></div></div>

<div class="dish-card" data-category="chinese" data-name="Hakka Noodles"><div class="dish-img-box"><img src="Veg-Hakka-Noodles-2-3.jpg" alt="Hakka Noodles"><div class="dish-time-badge">⚡ 25 min</div><div class="dish-rating-badge">★ 4.6</div></div><div class="dish-info"><div class="dish-meta-top"><span class="badge-veg-dot"></span><span class="dish-cuisine">Chinese • Asian</span></div><div class="dish-name">Hakka Noodles</div><div class="dish-vendor">📍 Dragon Wok • <span class="vendor-loc">Local Area</span></div><div class="dish-footer"><div class="dish-price">₹220</div><button class="btn-add-cart" onclick="addToCart('Hakka Noodles',220,'Dragon Wok','Veg-Hakka-Noodles-2-3.jpg','chinese')">+ Add</button></div></div></div>

<div class="dish-card" data-category="paneer" data-name="Paneer Tikka"><div class="dish-img-box"><img src="paneer-11.jpg" alt="Paneer Tikka"><div class="dish-time-badge">⚡ 28 min</div><div class="dish-rating-badge">★ 4.1</div></div><div class="dish-info"><div class="dish-meta-top"><span class="badge-veg-dot"></span><span class="dish-cuisine">Pure Veg • North Indian</span></div><div class="dish-name">Paneer Tikka</div><div class="dish-vendor">📍 Paneer Palace • <span class="vendor-loc">Local Area</span></div><div class="dish-footer"><div class="dish-price">₹280</div><button class="btn-add-cart" onclick="addToCart('Paneer Tikka',280,'Paneer Palace','paneer-11.jpg','paneer')">+ Add</button></div></div></div>

<div class="dish-card" data-category="chinese" data-name="Salmon Sushi Roll"><div class="dish-img-box"><img src="realistic-of-sushi-close-up-foodgraphy-ai-generated-photo.jpg" alt="Sushi Roll"><div class="dish-time-badge">⚡ 30 min</div><div class="dish-rating-badge">★ 4.2</div></div><div class="dish-info"><div class="dish-meta-top"><span class="badge-nonveg-dot"></span><span class="dish-cuisine">Japanese • Sushi</span></div><div class="dish-name">Salmon Sushi Roll</div><div class="dish-vendor">📍 Sushi House • <span class="vendor-loc">Local Area</span></div><div class="dish-footer"><div class="dish-price">₹800</div><button class="btn-add-cart" onclick="addToCart('Salmon Sushi Roll',800,'Sushi House','realistic-of-sushi-close-up-foodgraphy-ai-generated-photo.jpg','chinese')">+ Add</button></div></div></div>

<div class="dish-card" data-category="paneer" data-name="Butter Paneer"><div class="dish-img-box"><img src="Butter-Paneer.jpg" alt="Butter Paneer"><div class="dish-time-badge">⚡ 30 min</div><div class="dish-rating-badge">★ 4.5</div></div><div class="dish-info"><div class="dish-meta-top"><span class="badge-veg-dot"></span><span class="dish-cuisine">North Indian • Paneer</span></div><div class="dish-name">Butter Paneer</div><div class="dish-vendor">📍 Paneer Palace • <span class="vendor-loc">Local Area</span></div><div class="dish-footer"><div class="dish-price">₹280</div><button class="btn-add-cart" onclick="addToCart('Butter Paneer',280,'Paneer Palace','Butter-Paneer.jpg','paneer')">+ Add</button></div></div></div>

</div></div>

<div><div class="cart-sidebar-card"><div class="cart-side-head"><h3>🛒 Quick Cart</h3><span id="sideCartCount" style="color:#e23744;font-weight:700">0 items</span></div><div id="sideCartList"><div style="text-align:center;padding:30px 10px;color:#999"><div style="font-size:32px">🛍️</div><p style="font-size:13px">Your cart is empty.<br>Add dishes to start your order!</p></div></div><div class="cart-subtotal" id="sideCartTotal" style="display:none"><span>Subtotal</span><span id="sideTotalVal" style="color:#e23744">₹0</span></div><button class="btn-checkout-side" onclick="location.href='cravingo-cart.php'">Proceed to Checkout →</button></div></div>
</div>

<div class="modal-loc-overlay" id="locationModal"><div class="modal-loc-card"><div style="display:flex;justify-content:space-between;margin-bottom:18px"><h3>📍 Choose Delivery Location</h3><span onclick="closeLocationModal()" style="font-size:22px;color:#999;cursor:pointer">&times;</span></div><button class="btn-detect-gps" onclick="detectGPSLocation()">🎯 Detect Current GPS Location</button><p style="font-size:12px;color:#888;margin-bottom:12px;font-weight:800">OR SELECT POPULAR CITY</p>
<button class="loc-option-btn" onclick="selectLocation('Bandra West, Mumbai')"><span>📍 Mumbai NCR (Bandra West)</span><span>25 min</span></button><button class="loc-option-btn" onclick="selectLocation('Connaught Place, New Delhi')"><span>📍 Delhi NCR</span><span>28 min</span></button><button class="loc-option-btn" onclick="selectLocation('Indiranagar, Bengaluru')"><span>📍 Bengaluru</span><span>22 min</span></button><button class="loc-option-btn" onclick="selectLocation('Koregaon Park, Pune')"><span>📍 Pune</span><span>30 min</span></button><button class="loc-option-btn" onclick="selectLocation('Navrangpura, Ahmedabad')"><span>📍 Ahmedabad</span><span>20 min</span></button></div></div>

<div class="toast-pop" id="toastPop"></div>
<!-- ═══════════════ FOOTER CSS (scoped to .cr-footer) ═══════════════ -->
<style>
.cr-footer{background:#17191F;color:#c9cdd4;font-family:inherit;padding:0;margin-top:0}
.cr-footer *{box-sizing:border-box}

/* CTA banner */
.cr-footer-cta{background:linear-gradient(90deg,#c0202e,#e23744 60%,#ff5252);padding:28px 40px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px}
.cr-footer-cta-text{font-size:20px;font-weight:800;color:#fff;letter-spacing:-.3px}
.cr-footer-cta-text span{opacity:.88;font-weight:400;font-size:15px;display:block;margin-top:3px}
.cr-footer-cta-btn{background:#fff;color:#e23744;font-size:14px;font-weight:800;padding:12px 28px;border-radius:10px;text-decoration:none;white-space:nowrap;transition:background .2s,color .2s,box-shadow .2s;box-shadow:0 4px 14px rgba(0,0,0,.15)}
.cr-footer-cta-btn:hover{background:#e23744;color:#fff;box-shadow:0 6px 18px rgba(226,55,68,.45)}

/* Main grid */
.cr-footer-main{max-width:1200px;margin:0 auto;padding:48px 40px 36px;display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:36px}
.cr-footer-brand-logo{display:flex;align-items:center;gap:10px;margin-bottom:14px;text-decoration:none}
.cr-footer-logo-badge{width:40px;height:40px;background:linear-gradient(135deg,#e23744,#ff5252);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.cr-footer-brand-name{font-size:20px;font-weight:900;color:#fff;letter-spacing:-.4px;display:block;line-height:1}
.cr-footer-brand-tag{font-size:10px;font-weight:700;color:#696969;letter-spacing:2px;text-transform:uppercase;display:block;margin-top:3px}
.cr-footer-brand-desc{font-size:13.5px;line-height:1.7;color:#9299a4;max-width:280px}
.cr-footer-col-title{font-size:12px;font-weight:800;color:#fff;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:16px;position:relative;padding-bottom:10px}
.cr-footer-col-title::after{content:'';position:absolute;left:0;bottom:0;width:28px;height:2px;background:#e23744;border-radius:2px}
.cr-footer-links{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px}
.cr-footer-links a{color:#9299a4;text-decoration:none;font-size:13.5px;font-weight:500;transition:color .2s,padding-left .2s;display:inline-block}
.cr-footer-links a:hover{color:#e23744;padding-left:4px}

/* Divider */
.cr-footer-divider{border:none;border-top:1px solid #2a2d36;margin:0 40px}

/* Bottom bar */
.cr-footer-bottom{max-width:1200px;margin:0 auto;padding:20px 40px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
.cr-footer-copy{font-size:13px;color:#6b7280}
.cr-footer-copy strong{color:#9299a4;font-weight:600}
.cr-footer-tagline{font-size:12px;color:#4b5563;font-weight:500}

/* Responsive */
@media(max-width:900px){
  .cr-footer-main{grid-template-columns:1fr 1fr;padding:36px 24px 24px}
  .cr-footer-cta{padding:22px 24px}
  .cr-footer-divider{margin:0 24px}
  .cr-footer-bottom{padding:18px 24px;flex-direction:column;text-align:center}
}
@media(max-width:540px){
  .cr-footer-main{grid-template-columns:1fr;gap:28px;padding:32px 20px 20px}
  .cr-footer-cta{padding:20px;flex-direction:column;align-items:flex-start}
  .cr-footer-cta-btn{width:100%;text-align:center}
  .cr-footer-divider{margin:0 20px}
  .cr-footer-bottom{padding:16px 20px}
}
</style>

<footer class="cr-footer">

  <!-- Call-to-action banner -->
  <div class="cr-footer-cta">
    <div class="cr-footer-cta-text">
      🍽️ Hungry? Let's Make It Delicious!
      <span>Discover top-rated dishes from stalls & cloud kitchens near you.</span>
    </div>
    <a href="cravingo-index.php" class="cr-footer-cta-btn">Explore Food &rarr;</a>
  </div>

  <!-- Four-column grid -->
  <div class="cr-footer-main">

    <!-- Brand column -->
    <div>
      <a href="cravingo-index.php" class="cr-footer-brand-logo">
        <div class="cr-footer-logo-badge">🍽️</div>
        <div>
          <span class="cr-footer-brand-name">CRAVINGO</span>
          <span class="cr-footer-brand-tag">Bite Rush</span>
        </div>
      </a>
      <p class="cr-footer-brand-desc">Fast delivery from the best street food stalls, cloud kitchens, and gourmet diners — all in one place. Order now and satisfy every craving.</p>
    </div>

    <!-- Explore -->
    <div>
      <div class="cr-footer-col-title">Explore</div>
      <ul class="cr-footer-links">
        <li><a href="cravingo-index.php">🏠 Home</a></li>
        <li><a href="cravingo-index.php">🍜 Explore Food</a></li>
        <li><a href="cravingo-dining.php">🍽️ Dining</a></li>
        <li><a href="bar/index.php">🍸 Nightlife</a></li>
      </ul>
    </div>

    <!-- Customers -->
    <div>
      <div class="cr-footer-col-title">Customers</div>
      <ul class="cr-footer-links">
        <li><a href="cravingo-account.php">👤 My Account</a></li>
        <li><a href="cravingo-cart.php">🛒 My Cart</a></li>
        <li><a href="cravingo-login.php">🔑 Login</a></li>
      </ul>
    </div>

    <!-- Useful links -->
    <div>
      <div class="cr-footer-col-title">Useful Links</div>
      <ul class="cr-footer-links">
        <li><a href="cravingo-blog.php">📰 Blog</a></li>
        <li><a href="cravingo-dining.php">📅 Book a Table</a></li>
        <li><a href="hotel book/index.php">🏨 Hotel Booking</a></li>
        <li><a href="contact.php">📬 Contact Us</a></li>
      </ul>
    </div>

  </div>

  <hr class="cr-footer-divider">

  <!-- Bottom bar -->
  <div class="cr-footer-bottom">
    <p class="cr-footer-copy">&copy; 2026 <strong>Cravingo Bite Rush</strong>. All rights reserved.</p>
    <p class="cr-footer-tagline">Made with ❤️ for food lovers everywhere.</p>
  </div>

</footer>

<script>
let currentCategory='all';

function getCart(){try{return JSON.parse(localStorage.getItem('cravingo_cart')||localStorage.getItem('zomatoCart')||'[]')}catch(e){return[]}}
function saveCart(cart){localStorage.setItem('cravingo_cart',JSON.stringify(cart));localStorage.setItem('zomatoCart',JSON.stringify(cart));renderCart()}
function addToCart(name,price,restaurant,image='',category=''){
 let cart=getCart(), item=cart.find(i=>i.name===name&&i.restaurant===restaurant);
 if(item)item.quantity=(item.quantity||1)+1;
 else cart.push({id:Date.now(),name,price:Number(price),restaurant,image,img:image,category,quantity:1});
 saveCart(cart);showToast(`✅ "${name}" added to cart!`);
}
function renderCart(){
 let cart=getCart(),count=cart.reduce((s,i)=>s+(i.quantity||1),0);
 document.getElementById('cartCount').textContent=count;
 document.getElementById('sideCartCount').textContent=count+' items';
 let list=document.getElementById('sideCartList'),wrap=document.getElementById('sideCartTotal'),val=document.getElementById('sideTotalVal');
 if(!cart.length){list.innerHTML='<div style="text-align:center;padding:30px 10px;color:#999">🛍️<p>Your cart is empty.<br>Add dishes to start your order!</p></div>';wrap.style.display='none';return}
 let total=0;
 list.innerHTML=cart.map(i=>{let t=Number(i.price)*(i.quantity||1);total+=t;return `<div class="cart-item-row"><div><strong>${escapeHtml(i.name)}</strong><div style="font-size:11px;color:#888">${escapeHtml(i.restaurant||'')}</div></div><div>${i.quantity||1}x<br><strong style="color:#e23744">₹${t}</strong></div></div>`}).join('');
 wrap.style.display='flex';val.textContent='₹'+total;
}
function escapeHtml(v){return String(v??'').replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]))}
function showToast(msg){let t=document.getElementById('toastPop');t.textContent=msg;t.classList.add('show');setTimeout(()=>t.classList.remove('show'),2500)}
function setCategoryFilter(cat,btn){currentCategory=cat;document.querySelectorAll('.pill-btn').forEach(b=>b.classList.remove('active'));if(btn)btn.classList.add('active');filterDishes()}
function filterDishes(){
 let q=(document.getElementById('searchInput').value||'').toLowerCase().trim(),count=0;
 document.querySelectorAll('.dish-card').forEach(card=>{
  let cat=(card.dataset.category||'').toLowerCase(),name=(card.dataset.name||card.querySelector('.dish-name')?.textContent||'').toLowerCase(),vendor=(card.querySelector('.dish-vendor')?.textContent||'').toLowerCase();
  let okCat=currentCategory==='all'||cat===currentCategory.toLowerCase(),okQ=!q||name.includes(q)||cat.includes(q)||vendor.includes(q);
  card.style.display=okCat&&okQ?'flex':'none';if(okCat&&okQ)count++;
 });
 document.getElementById('resultTitle').textContent=`Available Carts & Stalls (${count})`;
}
function initLocation(){
 let l=localStorage.getItem('userLocation');
 if(l)return updateLocationUI(l);
 if(navigator.geolocation)navigator.geolocation.getCurrentPosition(p=>{let l=`Near You (${p.coords.latitude.toFixed(2)}°, ${p.coords.longitude.toFixed(2)}°)`;localStorage.setItem('userLocation',l);updateLocationUI(l)},()=>{let l='Bandra West, Mumbai';localStorage.setItem('userLocation',l);updateLocationUI(l)});
 else updateLocationUI('Bandra West, Mumbai');
}
function updateLocationUI(l){document.getElementById('navLocationText').textContent=l;document.getElementById('activeDeliveryLoc').textContent=l;document.querySelectorAll('.vendor-loc').forEach(e=>e.textContent=l.split(',')[0]||l)}
function openLocationModal(){document.getElementById('locationModal').classList.add('active')}
function closeLocationModal(){document.getElementById('locationModal').classList.remove('active')}
function selectLocation(l){localStorage.setItem('userLocation',l);updateLocationUI(l);closeLocationModal();showToast('📍 Location updated to: '+l)}
function detectGPSLocation(){if(!navigator.geolocation)return alert('Geolocation is not supported');showToast('🎯 Detecting location...');navigator.geolocation.getCurrentPosition(p=>selectLocation(`Live GPS (${p.coords.latitude.toFixed(3)}, ${p.coords.longitude.toFixed(3)})`),()=>selectLocation('Bandra West, Mumbai'))}
document.addEventListener('DOMContentLoaded',()=>{initLocation();renderCart();filterDishes()});
window.setCategoryFilter=setCategoryFilter;window.filterDishes=filterDishes;window.addToCart=addToCart;window.renderCart=renderCart;

/* ════════════════════════════════════════
   DISH CARD MOUSE EFFECTS
   ════════════════════════════════════════ */
function dcInitCard(card){
  /* ── already initialised? skip ── */
  if(card.dataset.dcInit) return;
  card.dataset.dcInit='1';

  const imgBox = card.querySelector('.dish-img-box');
  const addBtn = card.querySelector('.btn-add-cart');

  /* ── 1. Quick-add overlay ── */
  const overlay = document.createElement('div');
  overlay.className = 'dc-quick-overlay';
  const qBtn = document.createElement('button');
  qBtn.className = 'dc-quick-btn';
  qBtn.textContent = '🛒 Quick Add';
  overlay.appendChild(qBtn);
  imgBox && imgBox.appendChild(overlay);

  /* ── 2. Wishlist heart ── */
  const heart = document.createElement('button');
  heart.className = 'dc-heart';
  heart.setAttribute('aria-label','Wishlist');
  heart.innerHTML = '<span class="dc-heart-icon">🤍</span>';
  imgBox && imgBox.appendChild(heart);

  /* ── 3. Heart toggle ── */
  const cardKey = 'dc_wish_' + (card.dataset.name||'').replace(/\s/g,'_');
  if(localStorage.getItem(cardKey)==='1'){
    heart.classList.add('liked');
    heart.querySelector('.dc-heart-icon').textContent='❤️';
  }
  heart.addEventListener('click', e=>{
    e.stopPropagation();
    const liked = heart.classList.toggle('liked');
    heart.querySelector('.dc-heart-icon').textContent = liked ? '❤️' : '🤍';
    localStorage.setItem(cardKey, liked?'1':'0');
    /* tiny bounce */
    heart.style.transform='scale(1.5)';
    setTimeout(()=>heart.style.transform='',200);
  });

  /* ── 4. Quick-add clicks same addToCart ── */
  qBtn.addEventListener('click', e=>{
    e.stopPropagation();
    if(addBtn && !addBtn.disabled) addBtn.click();
  });

  /* ── 5. Ripple on add-to-cart button ── */
  addBtn && addBtn.addEventListener('click', e=>{
    /* ripple */
    const r = document.createElement('span');
    r.className = 'dc-ripple';
    const rect = addBtn.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    r.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX-rect.left-size/2}px;top:${e.clientY-rect.top-size/2}px`;
    addBtn.appendChild(r);
    r.addEventListener('animationend',()=>r.remove());

    /* bounce */
    addBtn.classList.remove('dc-bouncing');
    void addBtn.offsetWidth;
    addBtn.classList.add('dc-bouncing');
    addBtn.addEventListener('animationend',()=>addBtn.classList.remove('dc-bouncing'),{once:true});

    /* floating price pop */
    const priceEl = card.querySelector('.dish-price');
    const priceText = priceEl ? priceEl.textContent.trim() : '';
    if(priceText){
      const pop = document.createElement('div');
      pop.className = 'dc-price-pop';
      pop.textContent = '+' + priceText;
      const br = addBtn.getBoundingClientRect();
      pop.style.left = (br.left + br.width/2 - 28) + 'px';
      pop.style.top  = (br.top + window.scrollY - 10) + 'px';
      document.body.appendChild(pop);
      pop.addEventListener('animationend',()=>pop.remove());
    }
  });

  /* ── 6. 3-D tilt on mouse move ── */
  card.addEventListener('mousemove', e=>{
    const r = card.getBoundingClientRect();
    const x = (e.clientX - r.left) / r.width  - .5;   /* -0.5 … +0.5 */
    const y = (e.clientY - r.top)  / r.height - .5;
    card.style.transform = `translateY(-8px) scale(1.018) rotateY(${x*10}deg) rotateX(${-y*8}deg)`;
  });
  card.addEventListener('mouseleave', ()=>{
    card.style.transform = '';
  });
}

/* initialise all existing cards + watch for Firebase cards added later */
function dcInitAll(){
  document.querySelectorAll('.dish-card').forEach(dcInitCard);
}
dcInitAll();
const _dcObs = new MutationObserver(muts=>{
  muts.forEach(m=>{
    m.addedNodes.forEach(n=>{
      if(n.nodeType===1){
        if(n.classList&&n.classList.contains('dish-card')) dcInitCard(n);
        n.querySelectorAll&&n.querySelectorAll('.dish-card').forEach(dcInitCard);
      }
    });
  });
});
_dcObs.observe(document.getElementById('dishesGrid')||document.body,{childList:true,subtree:true});
</script>

<!-- FIREBASE LIVE RESTAURANT MENU -->
<script type="module">
import{initializeApp}from"https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
import{getDatabase,ref,onValue}from"https://www.gstatic.com/firebasejs/10.8.0/firebase-database.js";

const firebaseConfig={
apiKey:"AIzaSyAbUbJpFJ6rnyLqqnsmNcXFxk7AC0B1YRg",
authDomain:"food-delivery-tracking-bbcd3.firebaseapp.com",
databaseURL:"https://food-delivery-tracking-bbcd3-default-rtdb.asia-southeast1.firebasedatabase.app",
projectId:"food-delivery-tracking-bbcd3",
storageBucket:"food-delivery-tracking-bbcd3.firebasestorage.app",
messagingSenderId:"650295728412",
appId:"1:650295728412:web:62f087fb44e202f0c502d9",
measurementId:"G-4WQHWE7XE1"
};
const app=initializeApp(firebaseConfig),db=getDatabase(app);
const restaurantName=localStorage.getItem('restaurant_name')||localStorage.getItem('restaurantName')||'Pizza Palace';
const restaurantKey=restaurantName.trim().replace(/[.#$[\]\/]/g,'').replace(/\s+/g,'_').replace(/_+/g,'_').replace(/^_+|_+$/g,'');
const menuRef=ref(db,`restaurants/${restaurantKey}/menu`);

onValue(menuRef,snap=>{
 const data=snap.val()||{};

 // Rebuild Firebase cards from the CURRENT database snapshot.
 // If Restaurant Panel deletes an item, it is absent from this
 // snapshot, so its Index card is removed automatically.
 document.querySelectorAll('.firebase-menu-card').forEach(e=>e.remove());

 const items=Object.entries(data)
   .map(([id,x])=>({id,...x}))
   .filter(x=>x && x.available!==false);

 const grid=document.getElementById('dishesGrid');

 items.forEach(item=>{
  const card=document.createElement('div');

  card.className='dish-card firebase-menu-card';
  card.dataset.category=String(item.category||'other').toLowerCase();
  card.dataset.name=item.name||'';

  const img=item.img||item.image||
    'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&q=80';

  const restaurant=
    item.restaurant_name||
    item.restaurant||
    restaurantName;

  card.innerHTML=`
   <div class="dish-img-box">
    <img
      src="${escapeHtml(img)}"
      alt="${escapeHtml(item.name||'Food')}"
      onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700&q=80'"
    >
    <div class="dish-time-badge">⚡ 25-35 min</div>
    <div class="dish-rating-badge">★ 4.5</div>
   </div>

   <div class="dish-info">
    <div class="dish-meta-top">
     <span class="badge-veg-dot"></span>
     <span class="dish-cuisine">
      ${escapeHtml(item.category||'Food')}
     </span>
    </div>

    <div class="dish-name">
     ${escapeHtml(item.name||'Unnamed Food')}
    </div>

    <div class="dish-vendor">
     📍 ${escapeHtml(restaurant)}
     • <span class="vendor-loc">Local Area</span>
    </div>

    <div class="dish-footer">
     <div class="dish-price">
      ₹${Number(item.price)||0}
     </div>
     <button class="btn-add-cart">+ Add</button>
    </div>
   </div>
  `;

  card.querySelector('.btn-add-cart').addEventListener(
   'click',
   ()=>{
    addToCart(
      item.name,
      Number(item.price)||0,
      restaurant,
      img,
      item.category||'other'
    );
   }
  );

  grid.appendChild(card);
 });

 addCategories(items);

 // Re-apply active category/search after every Firebase change.
 filterDishes();

 const badge=document.getElementById('restoStatusBadge');

 if(badge){
  badge.textContent=
   `● ${items.length} Live Menu Item${items.length===1?'':'s'}`;
  badge.style.background='#ecfdf5';
  badge.style.color='#059669';
 }

},err=>{
 console.error('Firebase menu error:',err);

 const badge=document.getElementById('restoStatusBadge');

 if(badge){
  badge.textContent='● Firebase Error';
  badge.style.background='#fff1f2';
  badge.style.color='#e23744';
 }

 showToast('❌ Firebase menu load error');
});
function addCategories(items){
 const box=document.querySelector('.filters-container');
 if(!box)return;

 [...new Set(
   items.map(x=>String(x.category||'other').toLowerCase())
 )].forEach(cat=>{

  const exists=[
   ...box.querySelectorAll('.pill-btn')
  ].some(btn=>{
   const dynamic=String(
    btn.dataset.dynamicCategory||''
   ).toLowerCase();

   const label=String(
    btn.textContent||''
   ).trim().toLowerCase();

   return dynamic===cat ||
          label===cat ||
          label===('🍴 '+cat);
  });

  if(exists)return;

  const b=document.createElement('button');

  b.className='pill-btn';
  b.dataset.dynamicCategory=cat;
  b.textContent=
    '🍴 '+
    cat.charAt(0).toUpperCase()+
    cat.slice(1);

  b.onclick=()=>{
    setCategoryFilter(cat,b);
  };

  box.appendChild(b);
 });
}
function escapeHtml(v){return String(v??'').replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]))}
</script>
</body>
</html>
