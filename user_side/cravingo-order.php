<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Food Online — Cravingo Bite Rush</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: #1c1c1c;
            min-height: 100vh;
        }

        .zomato-header {
            background: #ffffff;
            border-bottom: 1px solid #e8e8e8;
            padding: 0 40px;
            height: 72px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .zomato-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-badge {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #e23744, #ff5252);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
        }

        .logo-text .brand-name {
            font-size: 22px;
            font-weight: 900;
            color: #e23744;
            letter-spacing: -0.5px;
            display: block;
            line-height: 1;
        }

        .logo-text .brand-tag {
            font-size: 10px;
            font-weight: 700;
            color: #696969;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: block;
            margin-top: 3px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .cart-wrap {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #f8fafc;
            border: 1px solid #e8e8e8;
            border-radius: 10px;
            text-decoration: none;
            font-size: 18px;
            color: #333;
        }

        .cart-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #e23744;
            color: #ffffff;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 11px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header-btn {
            background: linear-gradient(135deg, #e23744, #ff5252);
            color: #ffffff !important;
            padding: 9px 20px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
        }

        /* FILTERS */
        .filters-container {
            max-width: 1200px;
            margin: 22px auto 0;
            padding: 0 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .pill-btn {
            background: #ffffff;
            border: 1px solid #e8e8e8;
            color: #444;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .pill-btn.active, .pill-btn:hover {
            background: #fff0f0;
            border-color: #e23744;
            color: #e23744;
        }

        /* LAYOUT */
        .order-layout {
            max-width: 1200px;
            margin: 28px auto 70px;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 25px;
        }

        .dishes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 22px;
        }

        .dish-card {
            background: #ffffff;
            border: 1px solid #e8e8e8;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .dish-info {
            padding: 16px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .dish-name {
            font-size: 16px;
            font-weight: 800;
            color: #1c1c1c;
        }

        .dish-vendor {
            font-size: 12px;
            color: #696969;
            margin-bottom: 12px;
        }

        .dish-footer {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dish-price {
            font-size: 16px;
            font-weight: 900;
        }

        .btn-add-cart {
            background: #ffffff;
            color: #e23744;
            border: 1.5px solid #e23744;
            padding: 6px 14px;
            border-radius: 8px;
            font-weight: 800;
            cursor: pointer;
        }

        .btn-add-cart:hover {
            background: #e23744;
            color: #fff;
        }

        /* SIDEBAR CART */
        .cart-sidebar-card {
            background: #ffffff;
            border: 1px solid #e8e8e8;
            border-radius: 16px;
            padding: 20px;
            height: fit-content;
        }

        .toast-pop {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #1c1c1c;
            color: #fff;
            padding: 12px 20px;
            border-radius: 8px;
            display: none;
            z-index: 9999;
        }
        .toast-pop.show { display: block; }

        .dish-image-wrap {
            width: 100%;
            height: 235px;
            background: #f1f3f5;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .dish-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .dish-card:hover .dish-image {
            transform: scale(1.08);
        }
        .dish-desc {
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.45;
            margin: 4px 0 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .dish-rating-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #24963f;
            color: #fff;
            font-size: 13px;
            font-weight: 850;
            padding: 4px 10px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            z-index: 2;
        }
        .dish-time-badge {
            position: absolute;
            bottom: 12px;
            right: 12px;
            background: rgba(0,0,0,0.78);
            backdrop-filter: blur(4px);
            color: #fff;
            font-size: 12px;
            font-weight: 750;
            padding: 5px 11px;
            border-radius: 20px;
            z-index: 2;
        }
        .dish-placeholder {
            font-size: 55px;
        }
        .loading-box, .empty-box {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 16px;
            padding: 35px 20px;
            text-align: center;
            color: #777;
            grid-column: 1 / -1;
        }

    </style>
</head>
<body>

<nav class="zomato-header">
    <a href="#" class="zomato-logo">
        <div class="logo-badge">🍽️</div>
        <div class="logo-text">
            <span class="brand-name">CRAVINGO</span>
            <span class="brand-tag">Order Online</span>
        </div>
    </a>

    <div class="header-right">
        <a href="cravingo-cart.php" class="cart-wrap">
            🛒<span class="cart-badge" id="cartCount">0</span>
        </a>
        <a href="cravingo-cart.php" class="header-btn">Go to Cart</a>
    </div>
</nav>

<div class="filters-container" id="categoryFilters">
    <button class="pill-btn active" onclick="filterCategory('all', this)">🍽️ All</button>
</div>

<div class="order-layout">
    <div>
        <h2 style="margin-bottom:15px;" id="resultTitle">Available Dishes</h2>
        <div class="dishes-grid" id="dishesGrid">
            <div class="loading-box">
                <div style="font-size:30px; margin-bottom:10px;">🍽️</div>
                Loading restaurant menu...
            </div>
        </div>
    </div>

    <div class="cart-sidebar-card">
        <h3>🛒 Quick Cart</h3>
        <hr style="margin: 10px 0;">
        <div id="sideCartList">Your cart is empty.</div>
        <hr style="margin: 10px 0;">
        <div style="display:flex; justify-content:space-between; font-weight:800;">
            <span>Subtotal:</span>
            <span id="sideTotalVal">₹0</span>
        </div>
        <a href="cravingo-cart.php" class="header-btn" style="display:block; text-align:center; margin-top:15px;">Proceed to Checkout →</a>
    </div>
</div>

<div id="toastPop" class="toast-pop"></div>

<script>
    // Restaurant name used by the restaurant panel
    const RESTAURANT_NAME =
        localStorage.getItem("restaurant_name") ||
        localStorage.getItem("restaurantName") ||
        "Pizza Palace";

    let allDishes = [];
    let selectedCategory = "all";

    // ================= CART =================
    function getCart() {
        try {
            return JSON.parse(localStorage.getItem('cravingo_cart') || '[]');
        } catch(e) {
            return [];
        }
    }

    function saveCart(cart) {
        localStorage.setItem('cravingo_cart', JSON.stringify(cart));
        localStorage.setItem('zomatoCart', JSON.stringify(cart));
        renderCart();
    }

    window.addToCart = function(name, price, restaurant, image = "", category = "") {
        let cart = getCart();

        let item = cart.find(i =>
            i.name === name &&
            i.restaurant === restaurant
        );

        if (item) {
            item.quantity = (item.quantity || 1) + 1;
        } else {
            cart.push({
                id: Date.now() + Math.floor(Math.random() * 1000),
                name: name,
                price: Number(price) || 0,
                restaurant: restaurant,
                image: image,
                img: image,
                category: category,
                quantity: 1
            });
        }

        saveCart(cart);
        showToast(`✅ Added ${name} to Cart!`);
    };

    function renderCart() {
        let cart = getCart();
        let totalCount = cart.reduce((sum, i) => sum + (Number(i.quantity) || 1), 0);

        const cartCount = document.getElementById('cartCount');
        if (cartCount) cartCount.textContent = totalCount;

        let list = document.getElementById('sideCartList');
        let totalVal = document.getElementById('sideTotalVal');

        if (!list || !totalVal) return;

        if (cart.length === 0) {
            list.innerHTML = `<p style="color:#888; font-size:13px;">Your cart is empty.</p>`;
            totalVal.textContent = '₹0';
        } else {
            let total = 0;

            list.innerHTML = cart.map(i => {
                let rowTot = (Number(i.price) || 0) * (Number(i.quantity) || 1);
                total += rowTot;

                return `<div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:8px; gap:10px;">
                    <span>${escapeHtml(i.name)} (${Number(i.quantity) || 1}x)</span>
                    <strong>₹${rowTot}</strong>
                </div>`;
            }).join('');

            totalVal.textContent = '₹' + total;
        }
    }

    // ================= MENU LOADER =================
    function loadMenu() {
        allDishes = [];
        const savedDishes = JSON.parse(localStorage.getItem('cravingo_menu_items') || '[]');
        if (savedDishes.length > 0) {
            allDishes = savedDishes;
        } else {
            allDishes = [
                { id: "d1", name: "Farmhouse Deluxe Pizza", price: 349, category: "pizza", img: "https://images.unsplash.com/photo-1513104890138-7c749659a591?w=500&q=80", description: "Fresh dough topped with mozzarella, crisp bell peppers, sweet corn, mushrooms, and black olives.", available: true, restaurant: RESTAURANT_NAME },
                { id: "d2", name: "Paneer Butter Masala", price: 289, category: "paneer", img: "https://images.unsplash.com/photo-1631452180519-c014fe946bc7?w=500&q=80", description: "Cottage cheese cubes simmered in a rich, buttery, spiced tomato cashew gravy with fresh cream.", available: true, restaurant: RESTAURANT_NAME },
                { id: "d3", name: "Crispy Veg Supreme Burger", price: 149, category: "burger", img: "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=500&q=80", description: "Golden fried crispy patty topped with melted cheese slice, crisp lettuce, jalapeños, and tangy sauce.", available: true, restaurant: RESTAURANT_NAME },
                { id: "d4", name: "Hyderabadi Dum Biryani", price: 319, category: "biryani", img: "https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=500&q=80", description: "Aromatic long-grain basmati rice cooked on slow dum with fragrant spices, herbs, and served with raita.", available: true, restaurant: RESTAURANT_NAME },
                { id: "d5", name: "Cheesy Garlic Bread", price: 179, category: "pizza", img: "https://images.unsplash.com/photo-1573140247632-f8fd74997d5c?w=500&q=80", description: "Freshly baked artisan baguette brushed with garlic herb butter and generously topped with melted mozzarella.", available: true, restaurant: RESTAURANT_NAME },
                { id: "d6", name: "Chocolate Lava Cake", price: 129, category: "dessert", img: "https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=500&q=80", description: "Warm moist chocolate cake with a gooey, molten chocolate center that oozes with every bite.", available: true, restaurant: RESTAURANT_NAME }
            ];
        }
        renderCategories();
        renderDishes();
    }
    loadMenu();

    function renderCategories() {
        const container = document.getElementById("categoryFilters");

        const categories = [...new Set(
            allDishes
                .filter(d => d.available)
                .map(d => d.category)
                .filter(Boolean)
        )];

        let html = `<button class="pill-btn ${selectedCategory === 'all' ? 'active' : ''}"
            onclick="filterCategory('all', this)">🍽️ All</button>`;

        categories.forEach(category => {
            const label = category.charAt(0).toUpperCase() + category.slice(1);

            html += `<button class="pill-btn ${selectedCategory === category ? 'active' : ''}"
                onclick="filterCategory('${escapeAttr(category)}', this)">
                🍴 ${escapeHtml(label)}
            </button>`;
        });

        container.innerHTML = html;
    }

    function renderDishes() {
        const grid = document.getElementById("dishesGrid");

        const dishes = allDishes.filter(d =>
            d.available &&
            (selectedCategory === "all" || d.category === selectedCategory)
        );

        document.getElementById("resultTitle").textContent =
            dishes.length ? `${dishes.length} Available Dish${dishes.length > 1 ? 'es' : ''}` : "Available Dishes";

        if (dishes.length === 0) {
            grid.innerHTML = `
                <div class="empty-box">
                    <div style="font-size:45px;">🍽️</div>
                    <h3 style="margin:10px 0 6px;">No food available</h3>
                    <p style="font-size:13px;">Restaurant panel se menu item add karo.</p>
                </div>
            `;
            return;
        }

        grid.innerHTML = dishes.map(dish => {
            const image = dish.img || dish.image || "";
            const imageHtml = image
                ? `<img class="dish-image" src="${escapeAttr(image)}" alt="${escapeAttr(dish.name)}"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                   <div class="dish-image-wrap dish-fallback" style="display:none;">
                       <div class="dish-placeholder">🍽️</div>
                   </div>`
                : `<div class="dish-image-wrap"><div class="dish-placeholder">🍽️</div></div>`;

            return `
                <div class="dish-card" data-category="${escapeAttr(dish.category)}">
                    <div class="dish-image-wrap">
                        ${imageHtml}
                        <div class="dish-rating-badge">★ 4.5</div>
                        <div class="dish-time-badge">⚡ 25-35 min</div>
                    </div>

                    <div class="dish-info">
                        <div class="dish-name">${escapeHtml(dish.name)}</div>
                        ${dish.description ? `<div class="dish-desc">${escapeHtml(dish.description)}</div>` : ''}
                        <div class="dish-vendor">📍 ${escapeHtml(dish.restaurant)}</div>

                        <div class="dish-footer">
                            <div class="dish-price">₹${dish.price}</div>

                            <button class="btn-add-cart"
                                onclick='addToCart(
                                    ${JSON.stringify(dish.name)},
                                    ${Number(dish.price)},
                                    ${JSON.stringify(dish.restaurant)},
                                    ${JSON.stringify(image)},
                                    ${JSON.stringify(dish.category)}
                                )'>
                                + Add
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.filterCategory = function(cat, btn) {
        selectedCategory = cat;

        document.querySelectorAll('.pill-btn').forEach(b =>
            b.classList.remove('active')
        );

        if (btn) btn.classList.add('active');

        renderDishes();
    };

    function escapeHtml(value) {
        return String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function escapeAttr(value) {
        return escapeHtml(value);
    }

    function showToast(msg) {
        let t = document.getElementById('toastPop');
        t.textContent = msg;
        t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 2000);
    }

    document.addEventListener('DOMContentLoaded', renderCart);
</script>

</body>
</html>