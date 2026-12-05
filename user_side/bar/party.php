<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nightlife Parties & Events — Cravingo Bite Rush</title>
    
    <!-- Google Fonts & Common Design System -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../zomato-common.css">

    <style>
        :root {
            --primary: #e23744;
            --primary-hover: #cb202d;
            --primary-light: #fff5f5;
            --primary-gradient: linear-gradient(135deg, #e23744 0%, #ff5252 100%);
            --accent-green: #10b981;
            --text-main: #1c1c1c;
            --text-muted: #64748b;
            --border-light: #e8e8e8;
            --radius-md: 12px;
            --radius-lg: 18px;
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

        /* ── NAVBAR (MATCHES CRAVINGO NAVBAR) ── */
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
            background: var(--primary-gradient);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
            box-shadow: 0 4px 10px rgba(226, 55, 68, 0.3);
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
            font-weight: 700;
            color: var(--text-muted);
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

        .header-link {
            color: #333;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: var(--transition);
        }

        .header-link:hover, .header-link.active {
            color: var(--primary);
            background: var(--primary-light);
        }

        .cart-wrap {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #f8fafc;
            border: 1px solid var(--border-light);
            border-radius: 10px;
            text-decoration: none;
            font-size: 18px;
            color: #333;
            transition: var(--transition);
        }

        .cart-wrap:hover {
            background: var(--primary-light);
            border-color: rgba(226, 55, 68, 0.3);
        }

        .cart-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: var(--primary);
            color: #fff;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 11px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
        }

        /* ── HERO BANNER ── */
        .party-hero-wrap {
            max-width: 1520px;
            width: 100%;
            margin: 22px auto 0;
            padding: 0 30px;
        }

        .party-hero {
            position: relative;
            background: linear-gradient(90deg, rgba(15, 23, 42, 0.94) 0%, rgba(30, 27, 75, 0.85) 50%, rgba(15, 23, 42, 0.4) 100%),
                        url('https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=1400&q=80') center/cover no-repeat;
            border-radius: 20px;
            padding: 45px 40px;
            color: #fff;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 25px;
        }

        .hero-left-content {
            max-width: 650px;
        }

        .hero-badge-tag {
            background: var(--primary-gradient);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            padding: 6px 14px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 14px;
            box-shadow: 0 4px 12px rgba(226, 55, 68, 0.3);
        }

        .hero-main-title {
            font-size: 38px;
            font-weight: 900;
            line-height: 1.2;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .hero-subtext {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.5;
            margin-bottom: 22px;
        }

        .hero-action-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .hero-cta-btn {
            background: var(--primary-gradient);
            color: #fff;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(226, 55, 68, 0.4);
            transition: var(--transition);
        }

        .hero-cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(226, 55, 68, 0.55);
        }

        .hero-sec-btn {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
        }

        .hero-sec-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }

        /* ── EVENTS CONTAINER ── */
        .events-section {
            max-width: 1520px;
            width: 100%;
            margin: 35px auto 70px;
            padding: 0 30px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 900;
            color: #1e293b;
            letter-spacing: -0.4px;
        }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }

        /* ── PARTY EVENT CARD ── */
        .party-card {
            background: #fff;
            border: 1.5px solid var(--border-light);
            border-radius: 16px;
            overflow: hidden;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            cursor: pointer;
        }

        .party-card:hover {
            transform: translateY(-7px) scale(1.015);
            box-shadow: 0 16px 35px rgba(226, 55, 68, 0.14), 0 4px 12px rgba(0,0,0,0.06);
            border-color: var(--primary);
        }

        .party-img-box {
            height: 220px;
            position: relative;
            overflow: hidden;
            background: #e2e8f0;
            border-radius: 14px 14px 0 0;
        }

        .party-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .party-card:hover .party-img-box img {
            transform: scale(1.08);
        }

        .party-date-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: var(--primary-gradient);
            color: #fff;
            padding: 8px 14px;
            border-radius: 12px;
            text-align: center;
            font-weight: 900;
            box-shadow: 0 4px 12px rgba(226, 55, 68, 0.35);
            z-index: 2;
        }

        .party-date-badge .day {
            font-size: 20px;
            display: block;
            line-height: 1;
        }

        .party-date-badge .month {
            font-size: 10.5px;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: block;
            margin-top: 2px;
        }

        .party-genre-badge {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(4px);
            color: #fff;
            font-size: 11.5px;
            font-weight: 750;
            padding: 4px 10px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 2;
        }

        .party-info {
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .party-name {
            font-size: 18px;
            font-weight: 900;
            color: #1c1c1c;
            margin-bottom: 6px;
            line-height: 1.3;
        }

        .party-meta-row {
            display: flex;
            gap: 12px;
            color: #64748b;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .party-meta-tag {
            background: #f1f5f9;
            padding: 3px 8px;
            border-radius: 6px;
        }

        .party-desc {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 16px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .party-footer {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .party-price {
            font-size: 15px;
            font-weight: 900;
            color: var(--primary);
        }

        .party-price-sub {
            font-size: 11.5px;
            color: #94a3b8;
            font-weight: 600;
            display: block;
        }

        .btn-book-pass {
            background: var(--primary-gradient);
            color: #fff;
            border: none;
            padding: 9px 20px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(226, 55, 68, 0.3);
            transition: var(--transition);
        }

        .btn-book-pass:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(226, 55, 68, 0.45);
        }

        /* ── MODAL STYLES ── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(5px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 32px 30px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            position: relative;
            animation: modalPop 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes modalPop {
            from { transform: scale(0.92); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .modal-close-btn {
            position: absolute;
            right: 20px;
            top: 20px;
            background: #f1f5f9;
            border: none;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            font-size: 20px;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .modal-close-btn:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .modal-head-title {
            font-size: 22px;
            font-weight: 900;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .modal-head-sub {
            font-size: 13.5px;
            color: #64748b;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--border-light);
            border-radius: 10px;
            font-size: 14px;
            color: #1e293b;
            outline: none;
            transition: var(--transition);
            background: #f8fafc;
        }

        .form-control:focus {
            background: #fff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(226, 55, 68, 0.1);
        }

        .btn-confirm-booking {
            width: 100%;
            padding: 14px;
            background: var(--primary-gradient);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(226, 55, 68, 0.35);
            transition: var(--transition);
        }

        .btn-confirm-booking:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(226, 55, 68, 0.5);
        }

        /* ── PASS PREVIEW TICKET ── */
        .ticket-box {
            background: #ffffff;
            border: 1.5px dashed #cbd5e1;
            border-radius: 16px;
            padding: 24px;
            margin: 20px 0;
            position: relative;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            border-left: 6px solid var(--primary);
        }

        .ticket-row {
            display: flex;
            justify-content: space-between;
            font-size: 13.5px;
            margin-bottom: 8px;
            color: #475569;
        }

        .ticket-row strong {
            color: #1e293b;
        }

        /* ── FOOTER ── */
        .cr-footer {
            background: #17191F;
            color: #c9cdd4;
            margin-top: auto;
        }

        .cr-footer * {
            box-sizing: border-box;
        }

        .cr-footer-cta {
            background: linear-gradient(90deg, #c0202e, #e23744 60%, #ff5252);
            padding: 28px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .cr-footer-cta-text {
            font-size: 20px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.3px;
        }

        .cr-footer-cta-text span {
            opacity: 0.88;
            font-weight: 400;
            font-size: 15px;
            display: block;
            margin-top: 3px;
        }

        .cr-footer-cta-btn {
            background: #fff;
            color: #e23744;
            font-size: 14px;
            font-weight: 800;
            padding: 12px 28px;
            border-radius: 10px;
            text-decoration: none;
            white-space: nowrap;
            transition: var(--transition);
            box-shadow: 0 4px 14px rgba(0,0,0,0.15);
        }

        .cr-footer-cta-btn:hover {
            background: #e23744;
            color: #fff;
            box-shadow: 0 6px 18px rgba(226, 55, 68, 0.45);
        }

        .cr-footer-main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 48px 40px 36px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 36px;
        }

        .cr-footer-brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            text-decoration: none;
        }

        .cr-footer-logo-badge {
            width: 40px;
            height: 40px;
            background: var(--primary-gradient);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .cr-footer-brand-name {
            font-size: 20px;
            font-weight: 900;
            color: #fff;
            letter-spacing: -0.4px;
            display: block;
            line-height: 1;
        }

        .cr-footer-brand-tag {
            font-size: 10px;
            font-weight: 700;
            color: #696969;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: block;
            margin-top: 3px;
        }

        .cr-footer-brand-desc {
            font-size: 13.5px;
            line-height: 1.7;
            color: #9299a4;
            max-width: 280px;
        }

        .cr-footer-col-title {
            font-size: 12px;
            font-weight: 800;
            color: #fff;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 16px;
            position: relative;
            padding-bottom: 10px;
        }

        .cr-footer-col-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 28px;
            height: 2px;
            background: #e23744;
            border-radius: 2px;
        }

        .cr-footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .cr-footer-links a {
            color: #9299a4;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: var(--transition);
            display: inline-block;
        }

        .cr-footer-links a:hover {
            color: #e23744;
            padding-left: 4px;
        }

        .cr-footer-divider {
            border: none;
            border-top: 1px solid #2a2d36;
            margin: 0 40px;
        }

        .cr-footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .cr-footer-copy {
            font-size: 13px;
            color: #6b7280;
        }

        .cr-footer-copy strong {
            color: #9299a4;
            font-weight: 600;
        }

        .cr-footer-tagline {
            font-size: 12px;
            color: #4b5563;
            font-weight: 500;
        }

        /* Toast */
        .toast-pop {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #1c1c1c;
            color: #fff;
            padding: 14px 22px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            z-index: 10000;
            opacity: 0;
            transform: translateY(10px);
            transition: var(--transition);
            pointer-events: none;
            border-left: 4px solid var(--accent-green);
        }

        .toast-pop.show {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 900px) {
            .zomato-header { padding: 0 20px; }
            .party-hero-wrap, .events-section { padding-left: 20px; padding-right: 20px; }
            .hero-main-title { font-size: 28px; }
            .cr-footer-main { grid-template-columns: 1fr 1fr; padding: 36px 20px; }
        }

        @media (max-width: 600px) {
            .header-link:not(.header-btn) { display: none; }
            .cr-footer-main { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- ── CRAVINGO COMMON HEADER ── -->
    <nav class="zomato-header">
        <a href="../cravingo-index.php" class="zomato-logo">
            <div class="logo-badge">🍽️</div>
            <div class="logo-text">
                <span class="brand-name">CRAVINGO</span>
                <span class="brand-tag">Bite Rush</span>
            </div>
        </a>
        <div class="header-right">
            <a href="../cravingo-index.php" class="header-link">🏠 Home</a>
            <a href="../cravingo-dining.php" class="header-link">🍽️ Dining</a>
            <a href="index.php" class="header-link active">🍸 Nightlife</a>
            <a href="../hotel book/index.php" class="header-link">🏨 Hotel Booking</a>
            <a href="../cravingo-cart.php" class="cart-wrap">🛒<span class="cart-badge" id="cartCount">0</span></a>
            <a href="../cravingo-account.php" class="header-link">👤 Account</a>
        </div>
    </nav>

    <!-- ── HERO SECTION ── -->
    <div class="party-hero-wrap">
        <div class="party-hero">
            <div class="hero-left-content">
                <span class="hero-badge-tag">🎉 Cravingo VIP Party Events</span>
                <h1 class="hero-main-title">The Party Never Stops 🔥</h1>
                <p class="hero-subtext">Book exclusive VIP passes for top DJ gigs, techno pulses, neon glow nights, and rooftop parties across the city.</p>
                <div class="hero-action-row">
                    <a href="index.php" class="hero-sec-btn">← Back to All Bars</a>
                    <a href="#eventsGrid" class="hero-cta-btn">View Upcoming Parties ▾</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ── EVENTS GRID ── -->
    <div class="events-section" id="eventsGrid">
        <div class="section-header">
            <h2 class="section-title">Upcoming VIP Parties & DJ Gigs</h2>
        </div>

        <div class="events-grid">
            
            <!-- Event 1 -->
            <div class="party-card" onclick="openBooking('Neon Glow Night — Sky Lounge', '₹1,500 VIP Cover', 'Bandra West')">
                <div class="party-img-box">
                    <img src="https://images.unsplash.com/photo-1543007630-9710e4a00a20?auto=format&fit=crop&w=800&q=80" alt="Neon Glow Night" onerror="this.src='https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&q=80'">
                    <div class="party-date-badge"><span class="day">28</span><span class="month">MAR</span></div>
                    <span class="party-genre-badge">Neon & EDM</span>
                </div>
                <div class="party-info">
                    <div class="party-name">Neon Glow Night — Sky Lounge</div>
                    <div class="party-meta-row">
                        <span class="party-meta-tag">🕒 9 PM - 4 AM</span>
                        <span class="party-meta-tag">📍 Bandra West, Mumbai</span>
                    </div>
                    <div class="party-desc">Ultimate neon glow party with international guest DJs, glowing signature cocktails, UV face painting, and complimentary glow sticks for everyone.</div>
                    <div class="party-footer">
                        <div>
                            <div class="party-price">₹1,500</div>
                            <span class="party-price-sub">per person cover</span>
                        </div>
                        <button class="btn-book-pass" type="button" onclick="event.stopPropagation(); openBooking('Neon Glow Night — Sky Lounge', '₹1,500 VIP Cover', 'Bandra West')">Book VIP Pass 🎟️</button>
                    </div>
                </div>
            </div>

            <!-- Event 2 -->
            <div class="party-card" onclick="openBooking('Electronic Pulse — The Basement', '₹1,800 VIP Cover', 'Andheri West')">
                <div class="party-img-box">
                    <img src="https://images.unsplash.com/photo-1571266028243-1c8d4a8f56c8?auto=format&fit=crop&w=800&q=80" alt="Electronic Pulse" onerror="this.src='https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=800&q=80'">
                    <div class="party-date-badge"><span class="day">29</span><span class="month">MAR</span></div>
                    <span class="party-genre-badge">Techno & House</span>
                </div>
                <div class="party-info">
                    <div class="party-name">Electronic Pulse — The Basement</div>
                    <div class="party-meta-row">
                        <span class="party-meta-tag">🕒 10 PM - 5 AM</span>
                        <span class="party-meta-tag">📍 Andheri West, Mumbai</span>
                    </div>
                    <div class="party-desc">Deep underground melodic techno, massive laser projections, and heavy bass lines through the city's finest sound system all night long.</div>
                    <div class="party-footer">
                        <div>
                            <div class="party-price">₹1,800</div>
                            <span class="party-price-sub">per person cover</span>
                        </div>
                        <button class="btn-book-pass" type="button" onclick="event.stopPropagation(); openBooking('Electronic Pulse — The Basement', '₹1,800 VIP Cover', 'Andheri West')">Book VIP Pass 🎟️</button>
                    </div>
                </div>
            </div>

            <!-- Event 3 -->
            <div class="party-card" onclick="openBooking('Rooftop Reggae & Cocktails — Skyline Lounge', '₹2,000 VIP Cover', 'Powai')">
                <div class="party-img-box">
                    <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=800&q=80" alt="Rooftop Reggae" onerror="this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80'">
                    <div class="party-date-badge"><span class="day">30</span><span class="month">MAR</span></div>
                    <span class="party-genre-badge">Rooftop Reggae</span>
                </div>
                <div class="party-info">
                    <div class="party-name">Rooftop Reggae — Skyline Lounge</div>
                    <div class="party-meta-row">
                        <span class="party-meta-tag">🕒 8 PM - 2 AM</span>
                        <span class="party-meta-tag">📍 Powai, Mumbai</span>
                    </div>
                    <div class="party-desc">Chilled sunset vibes, stunning lake views, smooth acoustic reggae rhythms, and gourmet tropical cocktail pitchers under open skies.</div>
                    <div class="party-footer">
                        <div>
                            <div class="party-price">₹2,000</div>
                            <span class="party-price-sub">per person cover</span>
                        </div>
                        <button class="btn-book-pass" type="button" onclick="event.stopPropagation(); openBooking('Rooftop Reggae & Cocktails — Skyline Lounge', '₹2,000 VIP Cover', 'Powai')">Book VIP Pass 🎟️</button>
                    </div>
                </div>
            </div>

            <!-- Event 4 -->
            <div class="party-card" onclick="openBooking('Retro Rewind 90s — The Iron Horse', '₹1,200 VIP Cover', 'Lower Parel')">
                <div class="party-img-box">
                    <img src="https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?auto=format&fit=crop&w=800&q=80" alt="Retro Rewind" onerror="this.src='https://images.unsplash.com/photo-1514933651103-005eec06c04b?w=800&q=80'">
                    <div class="party-date-badge"><span class="day">01</span><span class="month">APR</span></div>
                    <span class="party-genre-badge">Retro & Rock</span>
                </div>
                <div class="party-info">
                    <div class="party-name">Retro Rewind 90s — The Iron Horse</div>
                    <div class="party-meta-row">
                        <span class="party-meta-tag">🕒 9 PM - 3 AM</span>
                        <span class="party-meta-tag">📍 Lower Parel, Mumbai</span>
                    </div>
                    <div class="party-desc">Step back in time with legendary rock and pop anthems from the 80s and 90s. Unlimited craft beer pitchers and vinyl DJ sets.</div>
                    <div class="party-footer">
                        <div>
                            <div class="party-price">₹1,200</div>
                            <span class="party-price-sub">per person cover</span>
                        </div>
                        <button class="btn-book-pass" type="button" onclick="event.stopPropagation(); openBooking('Retro Rewind 90s — The Iron Horse', '₹1,200 VIP Cover', 'Lower Parel')">Book VIP Pass 🎟️</button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ── PARTY PASS BOOKING MODAL ── -->
    <div class="modal-overlay" id="partyModal">
        <div class="modal-card">
            <button class="modal-close-btn" onclick="closeModal()">&times;</button>
            
            <div id="bookingFormSection">
                <div class="modal-head-title">Book VIP Party Pass</div>
                <div class="modal-head-sub" id="selectedPartyName" style="color:var(--primary); font-weight:700;">Party Event</div>

                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" id="userName" class="form-control" placeholder="Enter attendee name">
                </div>

                <div class="form-group">
                    <label>Contact Phone Number *</label>
                    <input type="tel" id="userPhone" class="form-control" placeholder="Enter 10-digit mobile number">
                </div>

                <div class="form-group">
                    <label>Number of VIP Passes *</label>
                    <select id="guestCount" class="form-control">
                        <option value="1">1 Person (Solo VIP Pass)</option>
                        <option value="2">2 Persons (Couple VIP Entry)</option>
                        <option value="3">3 Persons</option>
                        <option value="4">4 Persons (Squad Pass)</option>
                        <option value="5+">5+ Group Passes</option>
                    </select>
                </div>

                <button class="btn-confirm-booking" onclick="confirmPartyBooking()">Confirm VIP Booking 🎉</button>
            </div>

            <!-- ── SUCCESS PASS TICKET ── -->
            <div id="successMsgSection" style="display:none; text-align:center;">
                <div style="font-size:42px; margin-bottom:8px;">🎟️</div>
                <div class="modal-head-title" style="color:#16a34a;">VIP Pass Confirmed!</div>
                <p style="font-size:13.5px; color:#64748b;">Instant access entry QR has been generated.</p>

                <div class="ticket-box">
                    <div class="ticket-row"><span>Event:</span> <strong id="ticketParty">Event</strong></div>
                    <div class="ticket-row"><span>Guest Name:</span> <strong id="ticketName">User</strong></div>
                    <div class="ticket-row"><span>Phone:</span> <strong id="ticketPhone">N/A</strong></div>
                    <div class="ticket-row"><span>Passes:</span> <strong id="ticketGuests">1 Person</strong></div>
                    <div class="ticket-row"><span>Booking ID:</span> <strong id="ticketID" style="color:var(--primary);">#ID</strong></div>

                    <div style="margin-top:16px; padding-top:12px; border-top:1px dashed #cbd5e1; display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:11px; color:#94a3b8; text-align:left;">Show this QR at VIP Gate<br>Valid for tonight's event.</span>
                        <img id="partyQrImg" src="" alt="VIP QR Code" style="width:75px; height:75px; border-radius:6px; background:#f1f5f9; display:block;" />
                    </div>
                </div>

                <div style="display:flex; gap:10px;">
                    <button class="btn-confirm-booking" style="background:#1e293b; margin-top:0;" onclick="closeModal()">Done</button>
                    <button class="btn-confirm-booking" style="margin-top:0;" onclick="location.href='../cravingo-account.php'">View in Account</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ── TOAST POPUP ── -->
    <div class="toast-pop" id="toastPop"></div>

    <!-- ── CRAVINGO COMMON FOOTER ── -->
    <footer class="cr-footer">
        <div class="cr-footer-cta">
            <div class="cr-footer-cta-text">
                🍸 Check Out Top Bars & Rooftop Lounges
                <span>Reserve cozy tables and craft cocktail lounges for tonight.</span>
            </div>
            <a href="index.php" class="cr-footer-cta-btn">Explore All Bars →</a>
        </div>

        <div class="cr-footer-main">
            <div>
                <a href="../cravingo-index.php" class="cr-footer-brand-logo">
                    <div class="cr-footer-logo-badge">🍽️</div>
                    <div>
                        <span class="cr-footer-brand-name">CRAVINGO</span>
                        <span class="cr-footer-brand-tag">Bite Rush</span>
                    </div>
                </a>
                <p class="cr-footer-brand-desc">Your ultimate food, dining, and nightlife companion. Handcrafted culinary experiences, instant reservations, and VIP party entries in your city.</p>
            </div>

            <div>
                <div class="cr-footer-col-title">Navigation</div>
                <ul class="cr-footer-links">
                    <li><a href="../cravingo-index.php">🏠 Home</a></li>
                    <li><a href="../cravingo-index.php">🍜 Explore Food</a></li>
                    <li><a href="../cravingo-dining.php">🍽️ Dining</a></li>
                    <li><a href="index.php">🍸 Nightlife</a></li>
                    <li><a href="../hotel book/index.php">🏨 Hotel Booking</a></li>
                </ul>
            </div>

            <div>
                <div class="cr-footer-col-title">Nightlife</div>
                <ul class="cr-footer-links">
                    <li><a href="index.php">🍸 Popular Bars</a></li>
                    <li><a href="party.php">🎉 Live Parties & DJs</a></li>
                    <li><a href="../cravingo-account.php">🎟️ My Passes</a></li>
                    <li><a href="../cravingo-dining.php">🥂 Table Booking</a></li>
                </ul>
            </div>

            <div>
                <div class="cr-footer-col-title">Account</div>
                <ul class="cr-footer-links">
                    <li><a href="../cravingo-account.php">👤 Profile</a></li>
                    <li><a href="../cravingo-cart.php">🛒 Cart</a></li>
                    <li><a href="../cravingo-account.php">📦 Orders & Bookings</a></li>
                </ul>
            </div>
        </div>

        <hr class="cr-footer-divider">

        <div class="cr-footer-bottom">
            <p class="cr-footer-copy">© 2026 <strong>Cravingo Bite Rush</strong>. All rights reserved.</p>
            <p class="cr-footer-tagline">Made with ❤️ for nightlife & food lovers everywhere.</p>
        </div>
    </footer>

    <!-- ── SCRIPTS ── -->
    <script>
        let currentParty = '';

        document.addEventListener('DOMContentLoaded', () => {
            updateCartCounter();
        });

        function updateCartCounter() {
            try {
                const cart = JSON.parse(localStorage.getItem('cravingo_cart') || localStorage.getItem('zomatoCart') || '[]');
                const count = cart.reduce((s, i) => s + (Number(i.quantity) || 1), 0);
                const badge = document.getElementById('cartCount');
                if (badge) badge.textContent = count;
            } catch (e) {}
        }

        function showToast(msg) {
            const t = document.getElementById('toastPop');
            if (!t) return;
            t.textContent = msg;
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 2800);
        }

        window.openBooking = function(partyName, price, loc) {
            currentParty = partyName;
            document.getElementById('selectedPartyName').textContent = partyName + (price ? ` • ${price}` : '');
            document.getElementById('bookingFormSection').style.display = 'block';
            document.getElementById('successMsgSection').style.display = 'none';
            document.getElementById('partyModal').classList.add('active');

            try {
                const userName = localStorage.getItem('user_name') || localStorage.getItem('userName');
                const userPhone = localStorage.getItem('user_phone') || localStorage.getItem('userPhone');
                if (userName && !document.getElementById('userName').value) document.getElementById('userName').value = userName;
                if (userPhone && !document.getElementById('userPhone').value) document.getElementById('userPhone').value = userPhone;
            } catch (e) {}
        };

        window.closeModal = function() {
            document.getElementById('partyModal').classList.remove('active');
        };

        window.confirmPartyBooking = async function() {
            const name = document.getElementById('userName').value.trim();
            const phone = document.getElementById('userPhone').value.trim();
            const guests = document.getElementById('guestCount').value;

            if (!name) {
                showToast('⚠️ Please enter your full name');
                document.getElementById('userName').focus();
                return;
            }
            if (!phone || phone.length < 10) {
                showToast('⚠️ Please enter a valid 10-digit phone number');
                document.getElementById('userPhone').focus();
                return;
            }

            const guestNumber = guests === '5+' ? 5 : Number(guests);
            const bookingId = 'ZPT' + Date.now().toString().slice(-8);
            const today = new Date().toISOString().split('T')[0];

            // 1. Sync to Database via save_table_booking.php
            try {
                fetch('../save_table_booking.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        id: bookingId,
                        booking_id: bookingId,
                        booking_type: 'nightlife_party',
                        restaurant: currentParty,
                        restaurant_name: currentParty,
                        name: name,
                        customer_name: name,
                        phone: phone,
                        customer_phone: phone,
                        date: today,
                        booking_date: today,
                        time: 'Night Party (21:00)',
                        booking_time: '21:00',
                        guests: String(guestNumber),
                        guest_count: guestNumber,
                        table: 'VIP Party Pass',
                        table_type: 'VIP Party Pass'
                    })
                }).catch(e => console.warn('Party sync note:', e));
            } catch (e) {}

            // 2. Save in localStorage
            try {
                const bookings = JSON.parse(localStorage.getItem('partyBookings') || '[]');
                bookings.unshift({
                    bookingId: bookingId,
                    party: currentParty,
                    name: name,
                    phone: phone,
                    guests: guestNumber,
                    date: today,
                    status: 'confirmed'
                });
                localStorage.setItem('partyBookings', JSON.stringify(bookings));

                // Also update generic tableBookings for Cravingo account screen
                const allBookings = JSON.parse(localStorage.getItem('tableBookings') || '[]');
                allBookings.unshift({
                    id: bookingId,
                    restaurant: currentParty,
                    name: name,
                    phone: phone,
                    date: today,
                    time: 'Night Party (21:00)',
                    guests: String(guestNumber),
                    seating: 'VIP Party Pass'
                });
                localStorage.setItem('tableBookings', JSON.stringify(allBookings));
            } catch (e) {}

            // 3. Render Digital VIP QR Pass
            document.getElementById('ticketParty').textContent = currentParty;
            document.getElementById('ticketName').textContent = name;
            document.getElementById('ticketPhone').textContent = phone;
            document.getElementById('ticketGuests').textContent = guestNumber + ' Person(s)';
            document.getElementById('ticketID').textContent = '#' + bookingId;

            const qrData = `CRAVINGO VIP PARTY PASS\nBooking: ${bookingId}\nEvent: ${currentParty}\nGuest: ${name}\nPhone: ${phone}\nGuests: ${guestNumber}\nDate: ${today}`;
            const qrImg = document.getElementById('partyQrImg');
            if (qrImg) {
                qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' + encodeURIComponent(qrData);
            }

            document.getElementById('bookingFormSection').style.display = 'none';
            document.getElementById('successMsgSection').style.display = 'block';
            showToast('🎉 VIP Party Entry Pass Booked!');
        };

        // Close modal when clicking outside
        window.addEventListener('click', (e) => {
            const modal = document.getElementById('partyModal');
            if (e.target === modal) closeModal();
        });
    </script>
</body>
</html>
