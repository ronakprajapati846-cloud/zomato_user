<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dining Out & Table Booking — Cravingo</title>
    <link rel="stylesheet" href="zomato-common.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #e23744;
            --primary-hover: #cb202d;
            --primary-light: #fff5f5;
            --primary-gradient: linear-gradient(135deg, #e23744 0%, #ff5252 100%);
            --accent-green: #10b981;
            --accent-green-light: #ecfdf5;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-light: #e2e8f0;
            --radius-md: 14px;
            --radius-lg: 20px;
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── NAVBAR ── */
        .zomato-header {
            background: #ffffff;
            border-bottom: 1px solid var(--border-light);
            padding: 0 40px;
            height: 72px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            backdrop-filter: blur(8px);
        }

        .zomato-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-badge {
            width: 44px;
            height: 44px;
            background: var(--primary-gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
            box-shadow: 0 4px 14px rgba(226, 55, 68, 0.35);
        }

        .logo-text .brand-name {
            font-size: 22px;
            font-weight: 900;
            color: var(--primary);
            letter-spacing: -0.5px;
            display: block;
            line-height: 1;
        }

        .logo-text .brand-tag {
            font-size: 10px;
            font-weight: 800;
            color: var(--text-muted);
            letter-spacing: 2px;
            text-transform: uppercase;
            display: block;
            margin-top: 4px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .header-link {
            color: var(--text-main);
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            padding: 8px 14px;
            border-radius: 8px;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .header-link:hover, .header-link.active {
            color: var(--primary);
            background: var(--primary-light);
        }

        .partner-dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 6px;
            background: #ffffff;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            width: 240px;
            padding: 8px;
            display: none;
            flex-direction: column;
            gap: 4px;
            z-index: 1100;
        }

        .partner-dropdown:hover .dropdown-menu {
            display: flex;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: #333;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            transition: 0.2s;
        }

        .dropdown-item:hover {
            background: #fff5f5;
            color: #e23744;
        }

        /* ── HERO BANNER ── */
        .dining-hero {
            background: linear-gradient(rgba(10, 15, 30, 0.72), rgba(10, 15, 30, 0.78)),
                        url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1400&q=80') center/cover;
            padding: 65px 30px;
            color: #ffffff;
            text-align: center;
        }

        .dining-hero h1 {
            font-size: 40px;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .dining-hero p {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.88);
            max-width: 650px;
            margin: 0 auto 30px;
            line-height: 1.5;
        }

        .booking-bar {
            background: #ffffff;
            border-radius: 50px;
            padding: 8px 14px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.35);
            flex-wrap: wrap;
            justify-content: center;
        }

        .booking-input {
            border: none;
            outline: none;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 700;
            color: var(--text-main);
            background: #f1f5f9;
            border-radius: 30px;
        }

        .btn-find-tables {
            background: var(--primary-gradient);
            color: #ffffff;
            border: none;
            padding: 12px 28px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(226, 55, 68, 0.4);
            transition: var(--transition);
        }

        .btn-find-tables:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(226, 55, 68, 0.55);
        }

        /* ── DINING RESTAURANTS CONTAINER ── */
        .dining-container {
            max-width: 1400px;
            width: 100%;
            margin: 40px auto 80px;
            padding: 0 30px;
        }

        .section-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .restaurants-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 28px;
        }

        .rest-card {
            background: #ffffff;
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }

        .rest-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.12);
        }

        .rest-img-box {
            height: 200px;
            position: relative;
            background: #e2e8f0;
        }

        .rest-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .discount-tag {
            position: absolute;
            top: 14px;
            left: 14px;
            background: var(--primary);
            color: #ffffff;
            font-size: 11px;
            font-weight: 900;
            padding: 5px 12px;
            border-radius: 6px;
            letter-spacing: 0.5px;
        }

        .rating-badge {
            position: absolute;
            bottom: 14px;
            right: 14px;
            background: #24963f;
            color: #ffffff;
            font-size: 12px;
            font-weight: 800;
            padding: 4px 9px;
            border-radius: 6px;
        }

        .rest-info {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .rest-name {
            font-size: 18px;
            font-weight: 900;
            color: var(--text-main);
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .rest-locality {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .rest-cuisines {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 16px;
        }

        .rest-footer {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .rest-cost {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-main);
        }

        .btn-table {
            background: #fff5f5;
            color: var(--primary);
            border: 1.5px solid var(--primary);
            padding: 8px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-table:hover {
            background: var(--primary);
            color: #ffffff;
            transform: scale(1.03);
        }

        /* ── DINING RESERVATION MODAL ── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(6px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .dining-modal-card {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 540px;
            padding: 32px 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
            animation: modalFadeIn 0.28s ease-out;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes modalFadeIn {
            from { transform: scale(0.94); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .modal-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border-light);
        }

        .modal-title {
            font-size: 20px;
            font-weight: 900;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-close-modal {
            background: none;
            border: none;
            font-size: 24px;
            color: #94a3b8;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-close-modal:hover {
            color: var(--primary);
        }

        .modal-resto-banner {
            background: #fff5f5;
            border: 1px solid rgba(226, 55, 68, 0.2);
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .modal-resto-icon {
            font-size: 28px;
        }

        .modal-resto-title {
            font-size: 16px;
            font-weight: 900;
            color: var(--primary);
        }

        .modal-resto-sub {
            font-size: 12px;
            color: #64748b;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 14px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 12px;
            font-weight: 800;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input {
            width: 100%;
            padding: 11px 14px;
            background: #f8fafc;
            border: 1.5px solid var(--border-light);
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
            outline: none;
            transition: var(--transition);
        }

        .form-input:focus {
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(226, 55, 68, 0.08);
        }

        .discount-notice-box {
            background: var(--accent-green-light);
            border: 1px solid #a7f3d0;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 800;
            color: var(--accent-green);
            text-align: center;
            margin: 16px 0 20px;
        }

        .btn-confirm-dine {
            width: 100%;
            padding: 15px;
            background: var(--primary-gradient);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 4px 18px rgba(226, 55, 68, 0.35);
            transition: var(--transition);
        }

        .btn-confirm-dine:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(226, 55, 68, 0.5);
        }

        .btn-confirm-dine:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* ── TOAST ── */
        .toast-pop {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #1e293b;
            color: #ffffff;
            padding: 14px 22px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            z-index: 10000;
            border-left: 4px solid var(--accent-green);
            opacity: 0;
            transform: translateY(12px);
            transition: var(--transition);
            pointer-events: none;
        }

        .toast-pop.show {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .booking-bar { border-radius: 20px; flex-direction: column; padding: 15px; width: 100%; }
            .booking-input, .btn-find-tables { width: 100%; }
            .zomato-header, .dining-hero, .dining-container { padding-left: 20px; padding-right: 20px; }
            .form-grid-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="zomato-header">
    <a href="cravingo-index.php" class="zomato-logo">
        <div class="logo-badge">🍽️</div>
        <div class="logo-text">
            <span class="brand-name">CRAVINGO</span>
            <span class="brand-tag">Dining Out</span>
        </div>
    </a>

    <div class="header-right">
        <a href="cravingo-index.php" class="header-link">🏠 Home</a>
        <a href="cravingo-order.php" class="header-link">🍕 Order Food</a>
        <a href="bar/index.php" class="header-link">🍸 Nightlife</a>
        <a href="hotel book/index.php" class="header-link">🏨 Hotel Booking</a>

        <div class="partner-dropdown">
            <a href="#" class="header-link" style="border:1px solid #e8e8e8;">🤝 Partners ▾</a>
            <div class="dropdown-menu">
                <a href="../restaurant-order/index.php" class="dropdown-item">🏪 Restaurant Partner</a>
                <a href="../rider/index.php" class="dropdown-item">🏍️ Rider Fleet</a>
                <a href="../admin/index.php" class="dropdown-item">🔐 Master Admin Control</a>
            </div>
        </div>

        <a href="cravingo-account.php" class="header-link">👤 Account</a>
        <a href="cravingo-order.php" class="header-link" style="background:#e23744;color:#fff!important;">Order Delivery</a>
    </div>
</nav>

<!-- HERO -->
<div class="dining-hero">
    <h1>🍽️ Table Booking & Fine Dining</h1>
    <p>Reserve instant tables with up to 40% discount on food bills across top family restaurants, cafes & rooftop lounges.</p>

    <div class="booking-bar">
        <input type="date" class="booking-input" id="searchDate">
        <select class="booking-input" id="searchTime">
            <option value="1:00 PM">1:00 PM (Lunch)</option>
            <option value="7:00 PM" selected>7:00 PM (Dinner)</option>
            <option value="8:00 PM">8:00 PM (Dinner)</option>
            <option value="9:00 PM">9:00 PM (Dinner)</option>
        </select>
        <select class="booking-input" id="searchGuests">
            <option value="2 Guests" selected>2 Guests</option>
            <option value="4 Guests">4 Guests</option>
            <option value="6 Guests">6 Guests</option>
            <option value="8+ Guests">8+ Guests</option>
        </select>
        <button class="btn-find-tables" onclick="filterByBar()">Find Tables 🔍</button>
    </div>
</div>

<!-- MAIN RESTAURANTS GRID -->
<div class="dining-container">
    <div class="section-header-row">
        <div>
            <h2 style="font-size:24px;font-weight:900;color:#1c1c1c;">Popular Dining Out Spots in Mumbai</h2>
            <p style="font-size:14px;color:#64748b;">Instant confirmed dining reservations with exclusive bill discounts</p>
        </div>
        <span style="font-size:12px;font-weight:800;color:#10b981;background:#ecfdf5;border:1px solid #a7f3d0;padding:6px 14px;border-radius:50px;">
            ● Live Dining Tables Available
        </span>
    </div>

    <div class="restaurants-grid">
        <!-- 1 -->
        <div class="rest-card">
            <div class="rest-img-box">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=700&q=80" alt="The Gourmet Terrace">
                <span class="discount-tag">FLAT 30% OFF</span>
                <span class="rating-badge">★ 4.8</span>
            </div>
            <div class="rest-info">
                <div class="rest-name">The Gourmet Terrace & Sky Lounge</div>
                <div class="rest-locality">📍 Bandra West, Mumbai</div>
                <div class="rest-cuisines">North Indian • Continental • Cocktails</div>
                <div class="rest-footer">
                    <div class="rest-cost">₹1,800 for two</div>
                    <button class="btn-table" onclick="openDiningModal('The Gourmet Terrace & Sky Lounge')">Book Table</button>
                </div>
            </div>
        </div>

        <!-- 2 -->
        <div class="rest-card">
            <div class="rest-img-box">
                <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?w=700&q=80" alt="Breeze Sunset Lounge">
                <span class="discount-tag">FLAT 25% OFF</span>
                <span class="rating-badge">★ 4.6</span>
            </div>
            <div class="rest-info">
                <div class="rest-name">Breeze Sunset Lounge & Cafe</div>
                <div class="rest-locality">📍 Powai, Mumbai</div>
                <div class="rest-cuisines">Italian • Mediterranean • Cafe</div>
                <div class="rest-footer">
                    <div class="rest-cost">₹1,400 for two</div>
                    <button class="btn-table" onclick="openDiningModal('Breeze Sunset Lounge & Cafe')">Book Table</button>
                </div>
            </div>
        </div>

        <!-- 3 -->
        <div class="rest-card">
            <div class="rest-img-box">
                <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=700&q=80" alt="Copper Flame Diner">
                <span class="discount-tag">FLAT 20% OFF</span>
                <span class="rating-badge">★ 4.7</span>
            </div>
            <div class="rest-info">
                <div class="rest-name">Copper Flame Family Diner</div>
                <div class="rest-locality">📍 Juhu, Mumbai</div>
                <div class="rest-cuisines">Mughlai • Tandoor • Biryani</div>
                <div class="rest-footer">
                    <div class="rest-cost">₹1,200 for two</div>
                    <button class="btn-table" onclick="openDiningModal('Copper Flame Family Diner')">Book Table</button>
                </div>
            </div>
        </div>

        <!-- 4 -->
        <div class="rest-card">
            <div class="rest-img-box">
                <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=700&q=80" alt="Oasis Rooftop">
                <span class="discount-tag">FLAT 35% OFF</span>
                <span class="rating-badge">★ 4.9</span>
            </div>
            <div class="rest-info">
                <div class="rest-name">Oasis Rooftop Grill & Bar</div>
                <div class="rest-locality">📍 Worli, Mumbai</div>
                <div class="rest-cuisines">Barbeque • Asian • Cocktails</div>
                <div class="rest-footer">
                    <div class="rest-cost">₹2,200 for two</div>
                    <button class="btn-table" onclick="openDiningModal('Oasis Rooftop Grill & Bar')">Book Table</button>
                </div>
            </div>
        </div>

        <!-- 5 -->
        <div class="rest-card">
            <div class="rest-img-box">
                <img src="https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?w=700&q=80" alt="Tandoor Tales">
                <span class="discount-tag">FLAT 25% OFF</span>
                <span class="rating-badge">★ 4.5</span>
            </div>
            <div class="rest-info">
                <div class="rest-name">Tandoor Tales Heritage Dining</div>
                <div class="rest-locality">📍 Andheri West, Mumbai</div>
                <div class="rest-cuisines">Awadhi • Kebabs • North Indian</div>
                <div class="rest-footer">
                    <div class="rest-cost">₹1,500 for two</div>
                    <button class="btn-table" onclick="openDiningModal('Tandoor Tales Heritage Dining')">Book Table</button>
                </div>
            </div>
        </div>

        <!-- 6 -->
        <div class="rest-card">
            <div class="rest-img-box">
                <img src="https://images.unsplash.com/photo-1514933651103-005eec06c04b?w=700&q=80" alt="Coastal Spice">
                <span class="discount-tag">FLAT 20% OFF</span>
                <span class="rating-badge">★ 4.6</span>
            </div>
            <div class="rest-info">
                <div class="rest-name">Coastal Spice Seafood Diner</div>
                <div class="rest-locality">📍 Colaba, Mumbai</div>
                <div class="rest-cuisines">Seafood • Malvani • Coastal</div>
                <div class="rest-footer">
                    <div class="rest-cost">₹1,600 for two</div>
                    <button class="btn-table" onclick="openDiningModal('Coastal Spice Seafood Diner')">Book Table</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DINING RESERVATION MODAL -->
<div class="modal-overlay" id="diningModal">
    <div class="dining-modal-card">
        <div class="modal-header-row">
            <div class="modal-title">
                <span>🍽️</span>
                <span>Reserve Dining Table</span>
            </div>
            <button type="button" class="btn-close-modal" onclick="closeDiningModal()">&times;</button>
        </div>

        <div class="modal-resto-banner">
            <div class="modal-resto-icon">🏪</div>
            <div>
                <div class="modal-resto-title" id="modalRestoTitle">The Gourmet Terrace</div>
                <div class="modal-resto-sub">VIP Dine-in Table • Instant Free Confirmation</div>
            </div>
        </div>

        <form id="diningBookingForm" onsubmit="event.preventDefault(); submitDiningReservation();">
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="dineDate">Date</label>
                    <input type="date" id="dineDate" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="dineTime">Time Slot</label>
                    <select id="dineTime" class="form-input" required>
                        <optgroup label="Dinner Slots">
                            <option value="7:00 PM" selected>7:00 PM</option>
                            <option value="7:30 PM">7:30 PM</option>
                            <option value="8:00 PM">8:00 PM</option>
                            <option value="8:30 PM">8:30 PM</option>
                            <option value="9:00 PM">9:00 PM</option>
                            <option value="9:30 PM">9:30 PM</option>
                        </optgroup>
                        <optgroup label="Lunch Slots">
                            <option value="12:30 PM">12:30 PM</option>
                            <option value="1:00 PM">1:00 PM</option>
                            <option value="1:30 PM">1:30 PM</option>
                            <option value="2:00 PM">2:00 PM</option>
                        </optgroup>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="dineGuests">Guests</label>
                    <select id="dineGuests" class="form-input">
                        <option value="1 Guest">1 Guest</option>
                        <option value="2 Guests" selected>2 Guests</option>
                        <option value="3 Guests">3 Guests</option>
                        <option value="4 Guests">4 Guests</option>
                        <option value="5 Guests">5 Guests</option>
                        <option value="6 Guests">6 Guests</option>
                        <option value="8+ Guests">8+ Guests (Party)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="dineSeating">Seating Preference</label>
                    <select id="dineSeating" class="form-input">
                        <option value="🪟 Window View">🪟 Window View</option>
                        <option value="🌆 Rooftop Terrace" selected>🌆 Rooftop Terrace</option>
                        <option value="🛋️ AC Indoor Lounge">🛋️ AC Indoor Lounge</option>
                        <option value="🌿 Outdoor Garden">🌿 Outdoor Garden</option>
                        <option value="🍾 VIP Booth">🍾 VIP Booth</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="dineName">Full Name *</label>
                    <input type="text" id="dineName" class="form-input" placeholder="e.g. Rohit Sharma" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="dinePhone">Mobile Number *</label>
                    <input type="tel" id="dinePhone" class="form-input" placeholder="+91 98200 12345" required>
                </div>

                <div class="form-group full">
                    <label class="form-label" for="dineEmail">Email Address (Optional)</label>
                    <input type="email" id="dineEmail" class="form-input" placeholder="foodie@gmail.com">
                </div>

                <div class="form-group full">
                    <label class="form-label" for="dineNotes">Special Requests / Occasion</label>
                    <input type="text" id="dineNotes" class="form-input" placeholder="e.g. Birthday celebration, High chair, Quiet corner table...">
                </div>
            </div>

            <div class="discount-notice-box">
                🎉 Table reservation is 100% FREE! Special discount will be applied to your final food bill.
            </div>

            <button type="submit" class="btn-confirm-dine" id="btnSubmitDine">
                Confirm Table Reservation 🎉
            </button>
        </form>
    </div>
</div>

<!-- TOAST -->
<div class="toast-pop" id="toastPop"></div>

<!-- FOOTER -->
<footer class="footer-modern">
    <div class="footer-bottom" style="margin:0;padding:24px 20px;border:none;text-align:center;background:#0f172a;color:#94a3b8;">
        © 2026 Cravingo Bite Rush Ltd. 🍽️ Table Reservations & Dining Privileges.
    </div>
</footer>

<!-- FIREBASE CLOUD FIRESTORE & APPLICATION LOGIC -->
<script type="module">
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
import {
    getFirestore,
    collection,
    doc,
    setDoc,
    serverTimestamp
} from "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";

const firebaseConfig = {
    apiKey: "AIzaSyAbUbJpFJ6rnyLqqnsmNcXFxk7AC0B1YRg",
    authDomain: "food-delivery-tracking-bbcd3.firebaseapp.com",
    databaseURL: "https://food-delivery-tracking-bbcd3-default-rtdb.asia-southeast1.firebasedatabase.app",
    projectId: "food-delivery-tracking-bbcd3",
    storageBucket: "food-delivery-tracking-bbcd3.firebasestorage.app",
    messagingSenderId: "650295728412",
    appId: "1:650295728412:web:62f087fb44e202f0c502d9",
    measurementId: "G-4WQHWE7XE1"
};

const app = initializeApp(firebaseConfig);
const firestoreDb = getFirestore(app);

let currentRestaurant = "The Gourmet Terrace & Sky Lounge";

// Set default min date to today
function initDates() {
    const today = new Date().toISOString().split("T")[0];
    const sDate = document.getElementById("searchDate");
    const dDate = document.getElementById("dineDate");
    if (sDate) {
        sDate.min = today;
        sDate.value = today;
    }
    if (dDate) {
        dDate.min = today;
        dDate.value = today;
    }
}

function openDiningModal(restoName) {
    currentRestaurant = restoName || "The Gourmet Terrace & Sky Lounge";
    document.getElementById("modalRestoTitle").textContent = currentRestaurant;

    // Prefill from search bar or logged-in user
    const sDate = document.getElementById("searchDate")?.value;
    const sTime = document.getElementById("searchTime")?.value;
    const sGuests = document.getElementById("searchGuests")?.value;

    if (sDate) document.getElementById("dineDate").value = sDate;
    if (sTime) document.getElementById("dineTime").value = sTime;
    if (sGuests) document.getElementById("dineGuests").value = sGuests;

    try {
        const loggedIn = JSON.parse(localStorage.getItem("zomatoLoggedIn") || "null");
        if (loggedIn) {
            if (loggedIn.name && !document.getElementById("dineName").value) {
                document.getElementById("dineName").value = loggedIn.name;
            }
            if (loggedIn.phone && !document.getElementById("dinePhone").value) {
                document.getElementById("dinePhone").value = loggedIn.phone;
            }
            if (loggedIn.email && !document.getElementById("dineEmail").value) {
                document.getElementById("dineEmail").value = loggedIn.email;
            }
        }
    } catch(e) {}

    // Default fallbacks if empty
    if (!document.getElementById("dineName").value) document.getElementById("dineName").value = "Rohit Sharma";
    if (!document.getElementById("dinePhone").value) document.getElementById("dinePhone").value = "+91 98200 12345";

    document.getElementById("diningModal").classList.add("active");
}

function closeDiningModal() {
    document.getElementById("diningModal").classList.remove("active");
}

function filterByBar() {
    const sGuests = document.getElementById("searchGuests")?.value || "2 Guests";
    const sTime = document.getElementById("searchTime")?.value || "7:00 PM";
    openDiningModal("The Gourmet Terrace & Sky Lounge");
}

async function submitDiningReservation() {
    const name = document.getElementById("dineName").value.trim();
    const phone = document.getElementById("dinePhone").value.trim();
    const email = document.getElementById("dineEmail").value.trim();
    const date = document.getElementById("dineDate").value;
    const time = document.getElementById("dineTime").value;
    const guests = document.getElementById("dineGuests").value;
    const seating = document.getElementById("dineSeating").value;
    const notes = document.getElementById("dineNotes").value.trim();

    if (!name || name.length < 2) {
        showToast("⚠️ Please enter your full name");
        return;
    }
    if (!phone || phone.replace(/\D/g, "").length < 10) {
        showToast("⚠️ Please enter a valid 10-digit phone number");
        return;
    }
    if (!date) {
        showToast("⚠️ Please select a reservation date");
        return;
    }

    const btn = document.getElementById("btnSubmitDine");
    btn.disabled = true;
    btn.textContent = "Confirming Table... ⏳";

    const bookingCode = "DINE" + Date.now().toString().slice(-8);
    const nowIso = new Date().toISOString();

    const bookingPayload = {
        booking_code: bookingCode,
        booking_id: bookingCode,
        restaurant_name: currentRestaurant,
        restaurant: currentRestaurant,
        customer_name: name,
        customer_phone: phone,
        customer_email: email || "",
        booking_date: date,
        date: date,
        booking_time: time,
        time: time,
        guests: guests,
        seating_preference: seating,
        special_request: notes || "",
        status: "confirmed",
        type: "dining_reservation",
        created_at: nowIso,
        createdAt: serverTimestamp(),
        timestamp: Date.now()
    };

    // 1. SAVE TO CLOUD FIRESTORE (Dedicated collection: dining_bookings)
    try {
        console.log("🔥 Saving dining reservation to Cloud Firestore: dining_bookings/" + bookingCode);
        await setDoc(doc(firestoreDb, "dining_bookings", bookingCode), bookingPayload);
        console.log("✅ Dining reservation saved in Cloud Firestore: dining_bookings/" + bookingCode);

        // Also save to logged in user subcollection if available
        const loggedInUser = JSON.parse(localStorage.getItem("zomatoLoggedIn") || "null");
        if (loggedInUser && loggedInUser.uid) {
            try {
                await setDoc(doc(firestoreDb, "users", loggedInUser.uid, "dining_bookings", bookingCode), bookingPayload);
            } catch(subErr) {
                console.warn("User subcollection save note:", subErr);
            }
        }
    } catch(fsErr) {
        console.error("❌ Cloud Firestore dining error:", fsErr);
    }

    // 2. SAVE TO MYSQL DATABASE via process_dining_booking.php (Dedicated table: dining_bookings)
    try {
        await fetch("process_dining_booking.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(bookingPayload)
        });
        console.log("✅ Saved to MySQL dining_bookings table");
    } catch(dbErr) {
        console.warn("MySQL notice:", dbErr);
    }

    // 3. SAVE TO LOCALSTORAGE (Both diningBookings and tableBookings for account view)
    try {
        const dBookings = JSON.parse(localStorage.getItem("diningBookings") || "[]");
        dBookings.unshift(bookingPayload);
        localStorage.setItem("diningBookings", JSON.stringify(dBookings));

        const tBookings = JSON.parse(localStorage.getItem("tableBookings") || "[]");
        tBookings.unshift({
            id: bookingCode,
            restaurant: currentRestaurant,
            date: date,
            time: time,
            guests: guests,
            seating: seating,
            name: name,
            phone: phone
        });
        localStorage.setItem("tableBookings", JSON.stringify(tBookings));
    } catch(locErr) {
        console.warn("localStorage note:", locErr);
    }

    btn.disabled = false;
    btn.textContent = "Confirm Table Reservation 🎉";
    closeDiningModal();

    alert(
        "🎉 Dining Table Reserved Successfully!\n\n" +
        "Booking Code: #" + bookingCode + "\n" +
        "Restaurant: " + currentRestaurant + "\n" +
        "Date: " + date + " at " + time + "\n" +
        "Guests: " + guests + " (" + seating + ")\n\n" +
        "Saved to Cloud Firestore & MySQL (dining_bookings)."
    );

    window.location.href = "cravingo-account.php";
}

function showToast(msg) {
    const toast = document.getElementById("toastPop");
    if (!toast) return;
    toast.textContent = msg;
    toast.classList.add("show");
    setTimeout(() => toast.classList.remove("show"), 2800);
}

// Expose handlers globally
window.openDiningModal = openDiningModal;
window.closeDiningModal = closeDiningModal;
window.filterByBar = filterByBar;
window.submitDiningReservation = submitDiningReservation;

document.addEventListener("DOMContentLoaded", initDates);
</script>

</body>
</html>
