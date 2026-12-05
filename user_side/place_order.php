<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order — Cravingo Bite Rush</title>
    <link rel="stylesheet" href="zomato-common.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        body { background: #f8fafc; color: #1c1c1c; min-height: 100vh; }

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
        .cart-wrap {
            position: relative; display: flex; align-items: center; justify-content: center;
            width: 40px; height: 40px; background: #f8fafc;
            border: 1px solid #e8e8e8; border-radius: 10px;
            text-decoration: none; font-size: 18px; color: #333;
        }
        .cart-badge {
            position: absolute; top: -6px; right: -6px;
            background: #e23744; color: #fff; border-radius: 50%;
            width: 20px; height: 20px; font-size: 11px; font-weight: 800;
            display: flex; align-items: center; justify-content: center; border: 2px solid #fff;
        }

        /* Restaurant Banner */
        .rest-banner {
            background: linear-gradient(90deg, rgba(17,24,39,0.85) 0%, rgba(17,24,39,0.5) 60%, rgba(17,24,39,0.15) 100%),
                        url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1200&q=80') center/cover no-repeat;
            padding: 48px 40px; color: #fff;
        }
        .rest-banner h1 { font-size: 34px; font-weight: 900; margin-bottom: 8px; }
        .rest-meta { display: flex; gap: 20px; flex-wrap: wrap; font-size: 13px; color: rgba(255,255,255,0.8); }
        .rest-meta span { display: flex; align-items: center; gap: 5px; }

        /* Layout */
        .page-wrap {
            max-width: 1300px; margin: 30px auto 80px;
            padding: 0 30px;
            display: grid; grid-template-columns: 1fr 360px; gap: 30px;
        }

        /* Category Tabs */
        .cat-tabs { display: flex; gap: 10px; margin-bottom: 24px; overflow-x: auto; padding-bottom: 4px; }
        .cat-tab {
            background: #fff; border: 1.5px solid #e8e8e8;
            color: #444; padding: 9px 20px; border-radius: 50px;
            font-size: 13px; font-weight: 700; cursor: pointer; white-space: nowrap; transition: 0.2s;
        }
        .cat-tab.active, .cat-tab:hover { background: #fff0f0; border-color: #e23744; color: #e23744; }

        /* Section title */
        .section-title { font-size: 18px; font-weight: 800; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid #f0f0f0; }

        /* Menu Item Row */
        .menu-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 18px 0; border-bottom: 1px solid #f5f5f5; gap: 16px;
        }
        .menu-item:last-child { border-bottom: none; }
        .mi-left { flex: 1; }
        .mi-dot {
            width: 14px; height: 14px; border-radius: 3px; display: inline-block;
            margin-right: 6px; vertical-align: middle;
        }
        .mi-dot.veg   { border: 1.5px solid #24963f; background: #24963f; }
        .mi-dot.nonveg{ border: 1.5px solid #e23744; background: #e23744; }
        .mi-name  { font-size: 16px; font-weight: 800; color: #1c1c1c; }
        .mi-desc  { font-size: 13px; color: #888; margin-top: 3px; line-height: 1.4; }
        .mi-price { font-size: 17px; font-weight: 900; color: #1c1c1c; margin-top: 6px; }
        .mi-right { display: flex; flex-direction: column; align-items: flex-end; gap: 8px; }
        .mi-img {
            width: 90px; height: 70px; border-radius: 10px;
            object-fit: cover; background: #f0f0f0;
        }
        .btn-add {
            background: #fff; color: #e23744; border: 1.5px solid #e23744;
            padding: 6px 18px; border-radius: 8px; font-size: 13px; font-weight: 800;
            cursor: pointer; transition: 0.2s;
        }
        .btn-add:hover { background: #e23744; color: #fff; }
        .qty-ctrl {
            display: flex; align-items: center; gap: 8px;
            background: #fff5f5; border: 1.5px solid rgba(226,55,68,0.25);
            border-radius: 8px; padding: 4px 10px;
        }
        .qty-ctrl button {
            background: none; border: none; color: #e23744;
            font-size: 16px; font-weight: 900; cursor: pointer; width: 22px; height: 22px;
            display: flex; align-items: center; justify-content: center;
        }
        .qty-ctrl span { font-weight: 800; font-size: 14px; min-width: 18px; text-align: center; }

        /* Cart Sidebar */
        .cart-sidebar {
            background: #fff; border: 1px solid #e8e8e8; border-radius: 16px;
            padding: 24px; position: sticky; top: 90px; height: fit-content;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .cart-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 14px; border-bottom: 1px solid #f0f0f0; }
        .cart-head h3 { font-size: 18px; font-weight: 800; }
        .cart-item-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 9px 0; border-bottom: 1px solid #f8f8f8; font-size: 13px; color: #333;
        }
        .cart-empty-msg { text-align: center; padding: 30px 0; color: #aaa; font-size: 14px; }
        .cart-subtotal {
            margin-top: 14px; padding-top: 12px; border-top: 2px dashed #e8e8e8;
            display: flex; justify-content: space-between;
            font-size: 16px; font-weight: 800;
        }
        .btn-checkout {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #e23744, #ff5252);
            color: #fff; border: none; border-radius: 10px;
            font-size: 15px; font-weight: 800; margin-top: 16px;
            cursor: pointer; transition: 0.2s;
            box-shadow: 0 4px 14px rgba(226,55,68,0.35);
        }
        .btn-checkout:hover { background: #c0392b; transform: translateY(-2px); }
        .btn-checkout:disabled { opacity: 0.6; cursor: default; transform: none; }

        /* Toast */
        .toast {
            position: fixed; bottom: 24px; right: 24px;
            background: #1c1c1c; color: #fff; padding: 13px 20px;
            border-radius: 10px; font-size: 14px; font-weight: 600;
            z-index: 9999; opacity: 0; transform: translateY(8px); transition: 0.3s;
            border-left: 4px solid #10b981; pointer-events: none;
        }
        .toast.show { opacity: 1; transform: translateY(0); }

        @media (max-width: 900px) {
            .page-wrap { grid-template-columns: 1fr; }
            .cart-sidebar { display: none; }
            .rest-banner { padding: 32px 20px; }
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
            <span class="brand-tag">Place Order</span>
        </div>
    </a>
    <div style="display:flex;align-items:center;gap:14px;">
        <a href="cravingo-index.php" class="header-link">🏠 Home</a>
        <a href="cravingo-order.php" class="header-link">🍕 All Restaurants</a>
        <a href="cravingo-cart.php" class="cart-wrap" title="View Cart">
            🛒<span class="cart-badge" id="cartCount">0</span>
        </a>
        <a href="cravingo-account.php" class="header-link">👤 Account</a>
    </div>
</nav>

<!-- RESTAURANT BANNER -->
<div class="rest-banner">
    <h1 id="restName">🍕 Pizza Palace</h1>
    <div class="rest-meta">
        <span>⭐ 4.5 (2.3K ratings)</span>
        <span>⚡ 30-40 min delivery</span>
        <span>🏍️ ₹40 delivery fee</span>
        <span>🟢 Open Now</span>
    </div>
</div>

<!-- CATEGORY TABS -->
<div style="max-width:1300px;margin:20px auto 0;padding:0 30px;">
    <div class="cat-tabs" id="catTabs">
        <button class="cat-tab active" onclick="filterCat('all', this)">All Items</button>
        <button class="cat-tab" onclick="filterCat('starters', this)">🥗 Starters</button>
        <button class="cat-tab" onclick="filterCat('main', this)">🍛 Main Course</button>
        <button class="cat-tab" onclick="filterCat('pizza', this)">🍕 Pizza</button>
        <button class="cat-tab" onclick="filterCat('chinese', this)">🍜 Chinese</button>
        <button class="cat-tab" onclick="filterCat('dessert', this)">🍰 Desserts</button>
        <button class="cat-tab" onclick="filterCat('drinks', this)">🥤 Drinks</button>
    </div>
</div>

<!-- MAIN LAYOUT -->
<div class="page-wrap">
    <!-- MENU -->
    <div>
        <div id="menuContainer"></div>
    </div>

    <!-- CART SIDEBAR -->
    <div>
        <div class="cart-sidebar">
            <div class="cart-head">
                <h3>🛒 Your Order</h3>
                <span style="font-size:12px;color:#888;" id="restNameSmall">Pizza Palace</span>
            </div>
            <div id="cartSideItems">
                <div class="cart-empty-msg">🍽️ Add items to get started</div>
            </div>
            <div id="cartSideSummary" style="display:none;">
                <div class="cart-subtotal">
                    <span>Subtotal</span>
                    <span id="sideSubtotal">₹0</span>
                </div>
                <div style="font-size:12px;color:#888;margin-top:6px;">+ ₹40 delivery + 5% tax</div>
                <button class="btn-checkout" id="checkoutBtn" onclick="goToCheckout()">Proceed to Checkout →</button>
            </div>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

<script>
// ── MENU DATA ──────────────────────────────────────────────
const menuData = [
  { cat:'starters', veg:true,  name:'Veg Spring Rolls',       desc:'Crispy golden rolls stuffed with mixed vegetables',         price:150, img:'food-panipuri.png' },
  { cat:'starters', veg:false, name:'Chicken Tikka',           desc:'Juicy marinated chicken pieces grilled in tandoor',          price:280, img:'food-momos.png'  },
  { cat:'starters', veg:true,  name:'Paneer Tikka',            desc:'Soft paneer cubes marinated in spiced yogurt, grilled',       price:260, img:'Butter-Paneer.jpg' },
  { cat:'pizza',    veg:true,  name:'Margherita Pizza',        desc:'Classic tomato sauce, fresh mozzarella, basil',              price:299, img:'food-chole-bhature.png' },
  { cat:'pizza',    veg:false, name:'Chicken BBQ Pizza',       desc:'Smoky BBQ chicken, onions, peppers on crispy base',          price:399, img:'food-dosa.png' },
  { cat:'pizza',    veg:true,  name:'Farmhouse Pizza',         desc:'Onion, capsicum, corn, mushroom, olives',                    price:349, img:'food-panipuri.png' },
  { cat:'main',     veg:true,  name:'Dal Makhani',             desc:'Slow cooked black dal with butter and cream',                price:220, img:'Butter-Paneer.jpg' },
  { cat:'main',     veg:true,  name:'Paneer Butter Masala',    desc:'Rich tomato-cashew gravy with fresh paneer',                 price:260, img:'Butter-Paneer.jpg' },
  { cat:'main',     veg:false, name:'Butter Chicken',          desc:'Tender chicken in a velvety tomato-cream sauce',             price:320, img:'food-momos.png'  },
  { cat:'chinese',  veg:true,  name:'Veg Hakka Noodles',       desc:'Stir fried noodles with vegetables in soy sauce',            price:190, img:'Veg-Hakka-Noodles-2-3.jpg' },
  { cat:'chinese',  veg:false, name:'Chicken Fried Rice',      desc:'Wok tossed rice with eggs and chicken',                     price:230, img:'food-chole-bhature.png' },
  { cat:'dessert',  veg:true,  name:'Gulab Jamun (2 Pcs)',     desc:'Soft khoya dumplings soaked in rose sugar syrup',           price:90,  img:'food-dosa.png' },
  { cat:'dessert',  veg:true,  name:'Chocolate Brownie',       desc:'Warm fudgy brownie with vanilla ice cream scoop',           price:140, img:'food-panipuri.png' },
  { cat:'drinks',   veg:true,  name:'Mango Lassi',             desc:'Thick chilled mango yogurt drink',                          price:80,  img:'food-momos.png'  },
  { cat:'drinks',   veg:true,  name:'Cold Coffee',             desc:'Blended iced coffee with milk and sugar',                    price:100, img:'food-dosa.png' },
];

// Group by category
const catLabels = {
  starters: '🥗 Starters', pizza: '🍕 Pizza', main: '🍛 Main Course',
  chinese: '🍜 Chinese', dessert: '🍰 Desserts', drinks: '🥤 Drinks'
};

let cart = JSON.parse(localStorage.getItem('zomatoCart') || localStorage.getItem('cravingo_cart') || '[]');
let activeFilter = 'all';

// Read restaurant from URL param or default
const urlParams = new URLSearchParams(window.location.search);
const restaurantName = urlParams.get('restaurant') || 'Pizza Palace';
document.getElementById('restName').textContent = '🍕 ' + restaurantName;
document.getElementById('restNameSmall').textContent = restaurantName;

// ── RENDER MENU ────────────────────────────────────────────
function renderMenu() {
    const container = document.getElementById('menuContainer');
    const cats = activeFilter === 'all'
        ? [...new Set(menuData.map(i => i.cat))]
        : [activeFilter];

    const filtered = activeFilter === 'all' ? menuData : menuData.filter(i => i.cat === activeFilter);

    if (filtered.length === 0) {
        container.innerHTML = '<div style="text-align:center;padding:40px;color:#aaa;">No items in this category</div>';
        return;
    }

    container.innerHTML = cats.map(cat => {
        const items = menuData.filter(i => i.cat === cat && (activeFilter === 'all' || activeFilter === cat));
        if (!items.length) return '';
        return `
            <div style="background:#fff;border:1px solid #e8e8e8;border-radius:16px;padding:24px;margin-bottom:20px;box-shadow:0 2px 10px rgba(0,0,0,0.04);">
                <div class="section-title">${catLabels[cat] || cat}</div>
                ${items.map((item, rawIdx) => {
                    const idx = menuData.indexOf(item);
                    const cartItem = cart.find(c => c.name === item.name);
                    const qty = cartItem ? cartItem.quantity : 0;
                    return `
                    <div class="menu-item" id="mi-${idx}">
                        <div class="mi-left">
                            <span class="mi-dot ${item.veg ? 'veg' : 'nonveg'}"></span>
                            <div class="mi-name">${item.name}</div>
                            <div class="mi-desc">${item.desc}</div>
                            <div class="mi-price">₹${item.price}</div>
                        </div>
                        <div class="mi-right">
                            <img class="mi-img" src="${item.img}" alt="${item.name}" onerror="this.src='food-dosa.png'">
                            ${qty === 0
                                ? `<button class="btn-add" onclick="addItem(${idx})">+ Add</button>`
                                : `<div class="qty-ctrl">
                                    <button onclick="removeItem(${idx})">−</button>
                                    <span>${qty}</span>
                                    <button onclick="addItem(${idx})">+</button>
                                   </div>`
                            }
                        </div>
                    </div>`;
                }).join('')}
            </div>`;
    }).join('');
}

// ── CART OPERATIONS ────────────────────────────────────────
function addItem(idx) {
    const item = menuData[idx];
    const existing = cart.find(c => c.name === item.name);
    if (existing) {
        existing.quantity++;
    } else {
        cart.push({ name: item.name, price: item.price, quantity: 1, restaurant: restaurantName });
    }
    saveCart();
    renderMenu();
    renderCartSide();
    showToast('✅ ' + item.name + ' added to cart');
}

function removeItem(idx) {
    const item = menuData[idx];
    const i = cart.findIndex(c => c.name === item.name);
    if (i < 0) return;
    cart[i].quantity--;
    if (cart[i].quantity <= 0) cart.splice(i, 1);
    saveCart();
    renderMenu();
    renderCartSide();
}

function saveCart() {
    localStorage.setItem('zomatoCart', JSON.stringify(cart));
    localStorage.setItem('cravingo_cart', JSON.stringify(cart));
    document.getElementById('cartCount').textContent = cart.reduce((s, i) => s + i.quantity, 0);
}

function renderCartSide() {
    const itemsEl   = document.getElementById('cartSideItems');
    const summaryEl = document.getElementById('cartSideSummary');
    if (cart.length === 0) {
        itemsEl.innerHTML = '<div class="cart-empty-msg">🍽️ Add items to get started</div>';
        summaryEl.style.display = 'none';
        return;
    }
    itemsEl.innerHTML = cart.map(c => `
        <div class="cart-item-row">
            <span>${c.name}</span>
            <span style="font-weight:700;">x${c.quantity} &nbsp; ₹${c.price * c.quantity}</span>
        </div>`).join('');
    const sub = cart.reduce((s, c) => s + c.price * c.quantity, 0);
    document.getElementById('sideSubtotal').textContent = '₹' + sub;
    summaryEl.style.display = 'block';
}

function filterCat(cat, btn) {
    activeFilter = cat;
    document.querySelectorAll('.cat-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    renderMenu();
}

function goToCheckout() {
    if (cart.length === 0) return;
    window.location.href = 'checkout.php';
}

function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2200);
}

// ── INIT ──
document.getElementById('cartCount').textContent = cart.reduce((s, i) => s + i.quantity, 0);
renderMenu();
renderCartSide();
</script>

</body>
</html>
