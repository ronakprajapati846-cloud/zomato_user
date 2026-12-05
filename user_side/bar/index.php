<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bar & Nightlife — Cravingo Bite Rush</title>
    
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
            --accent-green-light: #ecfdf5;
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
        .nightlife-hero-wrap {
            max-width: 1520px;
            width: 100%;
            margin: 22px auto 0;
            padding: 0 30px;
        }

        .nightlife-hero {
            position: relative;
            background: linear-gradient(90deg, rgba(15, 23, 42, 0.92) 0%, rgba(15, 23, 42, 0.75) 55%, rgba(15, 23, 42, 0.35) 100%),
                        url('https://images.unsplash.com/photo-1514933651103-005eec06c04b?w=1400&q=80') center/cover no-repeat;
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

        /* ── PARTY PROMO BANNER ── */
        .party-promo-card {
            background: linear-gradient(135deg, #1e1b4b 0%, #311042 50%, #4c0519 100%);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 18px;
            padding: 24px 30px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            margin-top: 25px;
            cursor: pointer;
            transition: var(--transition);
        }

        .party-promo-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 35px rgba(226, 55, 68, 0.2);
            border-color: rgba(226, 55, 68, 0.4);
        }

        .party-promo-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .party-promo-icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            flex-shrink: 0;
            box-shadow: 0 6px 18px rgba(226, 55, 68, 0.4);
        }

        .party-promo-title {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .party-promo-sub {
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.8);
            margin-top: 3px;
        }

        .party-promo-btn {
            background: #fff;
            color: var(--primary);
            font-size: 13.5px;
            font-weight: 800;
            padding: 10px 22px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.15);
        }

        /* ── FILTERS & SEARCH ── */
        .filters-container {
            max-width: 1520px;
            width: 100%;
            margin: 28px auto 0;
            padding: 0 30px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-box-wrapper {
            position: relative;
            flex: 1;
            min-width: 320px;
        }

        .search-box-wrapper span {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
        }

        .search-box-input {
            width: 100%;
            background: #fff;
            border: 1.5px solid var(--border-light);
            border-radius: 50px;
            padding: 12px 20px 12px 45px;
            font-size: 14px;
            outline: none;
            transition: var(--transition);
        }

        .search-box-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(226, 55, 68, 0.1);
        }

        .pill-btn {
            background: #fff;
            border: 1.5px solid var(--border-light);
            color: #475569;
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pill-btn:hover, .pill-btn.active {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary);
        }

        /* ── BARS GRID ── */
        .bars-section {
            max-width: 1520px;
            width: 100%;
            margin: 28px auto 70px;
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

        .bars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 24px;
        }

        /* ── BAR CARD (MATCHES WEBSITE CARD STYLE) ── */
        .bar-card {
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

        .bar-card:hover {
            transform: translateY(-7px) scale(1.015);
            box-shadow: 0 16px 35px rgba(226, 55, 68, 0.14), 0 4px 12px rgba(0,0,0,0.06);
            border-color: var(--primary);
        }

        .bar-img-box {
            height: 220px;
            position: relative;
            overflow: hidden;
            background: #e2e8f0;
            border-radius: 14px 14px 0 0;
        }

        .bar-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .bar-card:hover .bar-img-box img {
            transform: scale(1.08);
        }

        .bar-rating-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #16a34a;
            color: #fff;
            font-size: 13px;
            font-weight: 850;
            padding: 4px 10px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            z-index: 2;
        }

        .bar-time-badge {
            position: absolute;
            bottom: 12px;
            right: 12px;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(4px);
            color: #fff;
            font-size: 12px;
            font-weight: 750;
            padding: 5px 11px;
            border-radius: 20px;
            z-index: 2;
        }

        .bar-tag-badge {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(226, 55, 68, 0.95);
            color: #fff;
            font-size: 11px;
            font-weight: 850;
            padding: 4px 10px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 2;
        }

        .bar-info {
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .bar-name {
            font-size: 18px;
            font-weight: 900;
            color: #1c1c1c;
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .bar-vendor {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .bar-desc {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 16px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .bar-footer {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .bar-price {
            font-size: 15px;
            font-weight: 900;
            color: var(--primary);
        }

        .bar-price-sub {
            font-size: 11.5px;
            color: #94a3b8;
            font-weight: 600;
            display: block;
        }

        .btn-book-bar {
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

        .btn-book-bar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(226, 55, 68, 0.45);
        }

        /* ── MODAL STYLES (MATCHES WEBSITE MODALS) ── */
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

        /* ── FOOTER (MATCHES CRAVINGO COMMON FOOTER) ── */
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
            .nightlife-hero-wrap, .filters-container, .bars-section { padding-left: 20px; padding-right: 20px; }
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
    <div class="nightlife-hero-wrap">
        <div class="nightlife-hero">
            <div class="hero-left-content">
                <span class="hero-badge-tag">🍸 Cravingo Nightlife & Lounges</span>
                <h1 class="hero-main-title">Unleash the Night 🍸</h1>
                <p class="hero-subtext">Discover top-rated bars, rooftop lounges, craft breweries & EDM clubs near you. Reserve your table or VIP pass in seconds.</p>
                <div class="hero-action-row">
                    <a href="party.php" class="hero-cta-btn">🎉 Explore Parties & Events →</a>
                    <a href="#barsGrid" class="hero-sec-btn">Explore Popular Bars ▾</a>
                </div>
            </div>
        </div>

        <!-- ── PARTY PROMO BANNER ── -->
        <div class="party-promo-card" onclick="location.href='party.php'">
            <div class="party-promo-left">
                <div class="party-promo-icon">🎉</div>
                <div>
                    <div class="party-promo-title">Nightlife Parties & DJ Events Tonight!</div>
                    <div class="party-promo-sub">Neon glow nights, EDM pulse, and rooftop gigs happening right now in your city.</div>
                </div>
            </div>
            <div class="party-promo-btn">View Parties & VIP Passes →</div>
        </div>
    </div>

    <!-- ── SEARCH & FILTERS ── -->
    <div class="filters-container">
        <div class="search-box-wrapper">
            <span>🔍</span>
            <input type="text" id="searchInput" class="search-box-input" placeholder="Search bars by name, location, or vibes..." oninput="filterBars()">
        </div>
        <button class="pill-btn active" onclick="setCategoryFilter('all', this)">🍸 All Bars</button>
        <button class="pill-btn" onclick="setCategoryFilter('rooftop', this)">🌆 Rooftop Lounges</button>
        <button class="pill-btn" onclick="setCategoryFilter('craft_beer', this)">🍺 Craft Breweries</button>
        <button class="pill-btn" onclick="setCategoryFilter('edm_dj', this)">🎵 EDM & DJ Clubs</button>
        <button class="pill-btn" onclick="setCategoryFilter('speakeasy', this)">🥃 Speakeasy & Whiskey</button>
    </div>

    <!-- ── BARS GRID ── -->
    <div class="bars-section">
        <div class="section-header">
            <h2 class="section-title" id="barsResultCount">Popular Bars & Lounges</h2>
        </div>

        <div class="bars-grid" id="barsGrid">

            <!-- Bar 1 -->
            <div class="bar-card" data-category="craft_beer" data-name="The Iron Horse" onclick="openBooking('The Iron Horse', '₹1,500 for two', 'Lower Parel, Mumbai')">
                <div class="bar-img-box">
                    <img src="https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=800&q=80" alt="The Iron Horse" onerror="this.src='https://images.unsplash.com/photo-1572116469696-31de0f17cc34?w=800&q=80'">
                    <span class="bar-tag-badge">Craft Beer</span>
                    <span class="bar-rating-badge">★ 4.5</span>
                    <span class="bar-time-badge">⚡ Open till 3 AM</span>
                </div>
                <div class="bar-info">
                    <div class="bar-name">The Iron Horse</div>
                    <div class="bar-vendor">📍 Lower Parel, Mumbai • Industrial Vibes</div>
                    <div class="bar-desc">Artisan craft beers on tap, signature wood-fired snacks, and high-energy industrial rock ambiance. Perfect for Friday nights.</div>
                    <div class="bar-footer">
                        <div>
                            <div class="bar-price">₹1,500</div>
                            <span class="bar-price-sub">cost for two</span>
                        </div>
                        <button class="btn-book-bar" type="button" onclick="event.stopPropagation(); openBooking('The Iron Horse', '₹1,500 for two', 'Lower Parel, Mumbai')">Book Table 🥂</button>
                    </div>
                </div>
            </div>

            <!-- Bar 2 -->
            <div class="bar-card" data-category="edm_dj" data-name="Neon Dreams" onclick="openBooking('Neon Dreams', '₹2,000 for two', 'Andheri West, Mumbai')">
                <div class="bar-img-box">
                    <img src="https://images.unsplash.com/photo-1574391884720-bbc3740c59d1?auto=format&fit=crop&w=800&q=80" alt="Neon Dreams" onerror="this.src='https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=800&q=80'">
                    <span class="bar-tag-badge">EDM & DJ</span>
                    <span class="bar-rating-badge">★ 4.2</span>
                    <span class="bar-time-badge">⚡ Open till 4 AM</span>
                </div>
                <div class="bar-info">
                    <div class="bar-name">Neon Dreams</div>
                    <div class="bar-vendor">📍 Andheri West, Mumbai • Neon Dance Club</div>
                    <div class="bar-desc">Retro synthwave neon lights, top electronic music DJs in town, glowing cocktails, and an electric dance floor.</div>
                    <div class="bar-footer">
                        <div>
                            <div class="bar-price">₹2,000</div>
                            <span class="bar-price-sub">cost for two</span>
                        </div>
                        <button class="btn-book-bar" type="button" onclick="event.stopPropagation(); openBooking('Neon Dreams', '₹2,000 for two', 'Andheri West, Mumbai')">Book Table 🥂</button>
                    </div>
                </div>
            </div>

            <!-- Bar 3 -->
            <div class="bar-card" data-category="rooftop" data-name="Skyline Lounge" onclick="openBooking('Skyline Lounge', '₹3,500 for two', 'Bandra West, Mumbai')">
                <div class="bar-img-box">
                    <img src="https://images.unsplash.com/photo-1538488881038-e252a119ace7?auto=format&fit=crop&w=800&q=80" alt="Skyline Lounge" onerror="this.src='https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800&q=80'">
                    <span class="bar-tag-badge">Rooftop</span>
                    <span class="bar-rating-badge">★ 4.8</span>
                    <span class="bar-time-badge">⚡ Open till 2:30 AM</span>
                </div>
                <div class="bar-info">
                    <div class="bar-name">Skyline Lounge</div>
                    <div class="bar-vendor">📍 Bandra West, Mumbai • Rooftop & Cocktails</div>
                    <div class="bar-desc">Panoramic 360-degree city views, world-class mixologist cocktails, imported champagnes, and deep house sunset sessions.</div>
                    <div class="bar-footer">
                        <div>
                            <div class="bar-price">₹3,500</div>
                            <span class="bar-price-sub">cost for two</span>
                        </div>
                        <button class="btn-book-bar" type="button" onclick="event.stopPropagation(); openBooking('Skyline Lounge', '₹3,500 for two', 'Bandra West, Mumbai')">Book Table 🥂</button>
                    </div>
                </div>
            </div>

            <!-- Bar 4 -->
            <div class="bar-card" data-category="speakeasy" data-name="The Basement" onclick="openBooking('The Basement', '₹1,200 for two', 'Powai, Mumbai')">
                <div class="bar-img-box">
                    <img src="https://images.unsplash.com/photo-1516997121675-4c2d1684aa3e?auto=format&fit=crop&w=800&q=80" alt="The Basement" onerror="this.src='https://images.unsplash.com/photo-1543007630-9710e4a00a20?w=800&q=80'">
                    <span class="bar-tag-badge">Speakeasy</span>
                    <span class="bar-rating-badge">★ 4.0</span>
                    <span class="bar-time-badge">⚡ Open till 3 AM</span>
                </div>
                <div class="bar-info">
                    <div class="bar-name">The Basement</div>
                    <div class="bar-vendor">📍 Powai, Mumbai • Underground Indie</div>
                    <div class="bar-desc">Cozy hidden speakeasy with underground indie beats, craft infusions, acoustic live sets, and leather booth seating.</div>
                    <div class="bar-footer">
                        <div>
                            <div class="bar-price">₹1,200</div>
                            <span class="bar-price-sub">cost for two</span>
                        </div>
                        <button class="btn-book-bar" type="button" onclick="event.stopPropagation(); openBooking('The Basement', '₹1,200 for two', 'Powai, Mumbai')">Book Table 🥂</button>
                    </div>
                </div>
            </div>

            <!-- Bar 5 -->
            <div class="bar-card" data-category="speakeasy" data-name="Whiskey Bar & Cigar Lounge" onclick="openBooking('Whiskey Bar & Cigar Lounge', '₹2,500 for two', 'Colaba, Mumbai')">
                <div class="bar-img-box">
                    <img src="https://images.unsplash.com/photo-1527061011665-3652c757a4d4?auto=format&fit=crop&w=800&q=80" alt="Whiskey Bar" onerror="this.src='https://images.unsplash.com/photo-1563245372-f21724e3856d?w=800&q=80'">
                    <span class="bar-tag-badge">Whiskey & Lounge</span>
                    <span class="bar-rating-badge">★ 4.7</span>
                    <span class="bar-time-badge">⚡ Open till 2 AM</span>
                </div>
                <div class="bar-info">
                    <div class="bar-name">Whiskey Bar & Cigar Lounge</div>
                    <div class="bar-vendor">📍 Colaba, Mumbai • Luxury Heritage</div>
                    <div class="bar-desc">Over 200 rare single malts, aged Scotches, private vintage lockers, and plush velvet seating with jazz accompaniment.</div>
                    <div class="bar-footer">
                        <div>
                            <div class="bar-price">₹2,500</div>
                            <span class="bar-price-sub">cost for two</span>
                        </div>
                        <button class="btn-book-bar" type="button" onclick="event.stopPropagation(); openBooking('Whiskey Bar & Cigar Lounge', '₹2,500 for two', 'Colaba, Mumbai')">Book Table 🥂</button>
                    </div>
                </div>
            </div>

            <!-- Bar 6 -->
            <div class="bar-card" data-category="rooftop" data-name="Coastal Breeze Beach Club" onclick="openBooking('Coastal Breeze Beach Club', '₹1,400 for two', 'Juhu Beach, Mumbai')">
                <div class="bar-img-box">
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80" alt="Beach Club" onerror="this.src='https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?w=800&q=80'">
                    <span class="bar-tag-badge">Beach Club</span>
                    <span class="bar-rating-badge">★ 4.2</span>
                    <span class="bar-time-badge">⚡ Open till 3:30 AM</span>
                </div>
                <div class="bar-info">
                    <div class="bar-name">Coastal Breeze Beach Club</div>
                    <div class="bar-vendor">📍 Juhu Beach, Mumbai • Sunset & Beach</div>
                    <div class="bar-desc">Tropical tiki cocktails, fresh grilled seafood, beachside cabanas, soothing ocean waves, and energetic summer beats.</div>
                    <div class="bar-footer">
                        <div>
                            <div class="bar-price">₹1,400</div>
                            <span class="bar-price-sub">cost for two</span>
                        </div>
                        <button class="btn-book-bar" type="button" onclick="event.stopPropagation(); openBooking('Coastal Breeze Beach Club', '₹1,400 for two', 'Juhu Beach, Mumbai')">Book Table 🥂</button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ── TABLE BOOKING MODAL ── -->
    <div class="modal-overlay" id="bookingModal">
        <div class="modal-card">
            <button class="modal-close-btn" onclick="closeModal()">&times;</button>
            
            <div id="bookingFormSection">
                <div class="modal-head-title" id="modalTitle">Book Table at Bar</div>
                <div class="modal-head-sub" id="modalSub">Instant reservation with QR entry pass for seamless entry.</div>

                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" id="userName" class="form-control" placeholder="Enter guest name">
                </div>

                <div class="form-group">
                    <label>Contact Phone Number *</label>
                    <input type="tel" id="userPhone" class="form-control" placeholder="Enter 10-digit mobile number">
                </div>

                <div class="form-group">
                    <label>Reservation Date *</label>
                    <input type="date" id="bookDate" class="form-control">
                </div>

                <div class="form-group">
                    <label>Number of Guests *</label>
                    <select id="guestCount" class="form-control">
                        <option value="2">2 Guests (Couple Table)</option>
                        <option value="4">4 Guests (Standard Booth)</option>
                        <option value="6">6 Guests (Lounge Table)</option>
                        <option value="8+">8+ Guests (VIP Section / Party Group)</option>
                    </select>
                </div>

                <button class="btn-confirm-booking" onclick="confirmBooking()">Confirm Table Reservation 🎉</button>
            </div>

            <!-- ── SUCCESS PASS TICKET ── -->
            <div id="successMsgSection" style="display:none; text-align:center;">
                <div style="font-size:42px; margin-bottom:8px;">✅</div>
                <div class="modal-head-title" style="color:#16a34a;">Reservation Confirmed!</div>
                <p style="font-size:13.5px; color:#64748b;">Your digital VIP entry pass has been generated.</p>

                <div class="ticket-box">
                    <div class="ticket-row"><span>Bar / Lounge:</span> <strong id="ticketBarName">Bar Name</strong></div>
                    <div class="ticket-row"><span>Guest Name:</span> <strong id="ticketUserName">User</strong></div>
                    <div class="ticket-row"><span>Phone:</span> <strong id="ticketPhone">N/A</strong></div>
                    <div class="ticket-row"><span>Date:</span> <strong id="ticketDate">Date</strong></div>
                    <div class="ticket-row"><span>Guests:</span> <strong id="ticketGuests">2</strong></div>
                    <div class="ticket-row"><span>Pass ID:</span> <strong id="ticketID" style="color:var(--primary);">#ID</strong></div>

                    <div style="margin-top:16px; padding-top:12px; border-top:1px dashed #cbd5e1; display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:11px; color:#94a3b8; text-align:left;">Show this digital QR pass<br>at the reception for direct entry.</span>
                        <img id="qrCodeImg" src="" alt="QR Code" style="width:75px; height:75px; border-radius:6px; background:#f1f5f9; display:block;" />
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
                🍸 Looking for the Ultimate Weekend Vibes?
                <span>Discover premium bars, lounges, and VIP nightlife events near you.</span>
            </div>
            <a href="party.php" class="cr-footer-cta-btn">Explore Party Passes →</a>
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
        let selectedCategory = 'all';
        let currentBar = '';

        // Pre-fill today's date
        document.addEventListener('DOMContentLoaded', () => {
            const today = new Date().toISOString().split('T')[0];
            const dateInput = document.getElementById('bookDate');
            if (dateInput) {
                dateInput.value = today;
                dateInput.min = today;
            }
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

        function setCategoryFilter(category, btn) {
            selectedCategory = category;
            document.querySelectorAll('.pill-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
            filterBars();
        }

        function filterBars() {
            const query = (document.getElementById('searchInput').value || '').trim().toLowerCase();
            const cards = document.querySelectorAll('.bar-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const cat = card.dataset.category || '';
                const name = (card.dataset.name || '').toLowerCase();
                const text = card.textContent.toLowerCase();

                const matchesCat = selectedCategory === 'all' || cat === selectedCategory;
                const matchesQuery = !query || name.includes(query) || text.includes(query);

                if (matchesCat && matchesQuery) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const countEl = document.getElementById('barsResultCount');
            if (countEl) {
                countEl.textContent = visibleCount ? `${visibleCount} Popular Bars & Lounges` : 'No Bars Found';
            }
        }

        window.openBooking = function(barName, price, location) {
            currentBar = barName;
            document.getElementById('modalTitle').textContent = 'Book Table at ' + barName;
            document.getElementById('modalSub').textContent = `📍 ${location || 'Mumbai'} • ${price || 'Standard Cover'}`;
            document.getElementById('bookingFormSection').style.display = 'block';
            document.getElementById('successMsgSection').style.display = 'none';
            document.getElementById('bookingModal').classList.add('active');

            // Try auto-filling user info if in localStorage
            try {
                const userName = localStorage.getItem('user_name') || localStorage.getItem('userName');
                const userPhone = localStorage.getItem('user_phone') || localStorage.getItem('userPhone');
                if (userName && !document.getElementById('userName').value) document.getElementById('userName').value = userName;
                if (userPhone && !document.getElementById('userPhone').value) document.getElementById('userPhone').value = userPhone;
            } catch (e) {}
        };

        window.closeModal = function() {
            document.getElementById('bookingModal').classList.remove('active');
        };

        window.confirmBooking = async function() {
            const name = document.getElementById('userName').value.trim();
            const phone = document.getElementById('userPhone').value.trim();
            const date = document.getElementById('bookDate').value;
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
            if (!date) {
                showToast('⚠️ Please select a reservation date');
                return;
            }

            const guestNumber = guests === '8+' ? 8 : Number(guests);
            const bookingID = 'ZBN' + Date.now().toString().slice(-8);

            // 1. Sync to Backend Database (Supabase + MySQL + local JSON via save_table_booking.php)
            try {
                fetch('../save_table_booking.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        id: bookingID,
                        booking_id: bookingID,
                        booking_type: 'nightlife',
                        restaurant: currentBar,
                        restaurant_name: currentBar,
                        name: name,
                        customer_name: name,
                        phone: phone,
                        customer_phone: phone,
                        date: date,
                        booking_date: date,
                        time: 'Nightlife (20:00)',
                        booking_time: '20:00',
                        guests: String(guestNumber),
                        guest_count: guestNumber,
                        table: 'Bar Table',
                        table_type: 'Bar Table'
                    })
                }).catch(e => console.warn('Booking sync note:', e));
            } catch (e) {}

            // 2. Save in localStorage
            try {
                const bookings = JSON.parse(localStorage.getItem('barBookings') || '[]');
                bookings.unshift({
                    id: bookingID,
                    bar: currentBar,
                    name: name,
                    phone: phone,
                    date: date,
                    guests: guestNumber,
                    status: 'confirmed',
                    created_at: new Date().toISOString()
                });
                localStorage.setItem('barBookings', JSON.stringify(bookings));

                // Also update generic tableBookings for Cravingo account screen
                const allBookings = JSON.parse(localStorage.getItem('tableBookings') || '[]');
                allBookings.unshift({
                    id: bookingID,
                    restaurant: currentBar,
                    name: name,
                    phone: phone,
                    date: date,
                    time: 'Nightlife (20:00)',
                    guests: String(guestNumber),
                    seating: 'Bar Table'
                });
                localStorage.setItem('tableBookings', JSON.stringify(allBookings));
            } catch (e) {}

            // 3. Render Digital QR Pass
            document.getElementById('ticketBarName').textContent = currentBar;
            document.getElementById('ticketUserName').textContent = name;
            document.getElementById('ticketPhone').textContent = phone;
            document.getElementById('ticketDate').textContent = date;
            document.getElementById('ticketGuests').textContent = guestNumber + ' Person(s)';
            document.getElementById('ticketID').textContent = '#' + bookingID;

            const qrData = `CRAVINGO NIGHTLIFE PASS\nPass: ${bookingID}\nBar: ${currentBar}\nGuest: ${name}\nPhone: ${phone}\nDate: ${date}\nGuests: ${guestNumber}`;
            const qrImg = document.getElementById('qrCodeImg');
            if (qrImg) {
                qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' + encodeURIComponent(qrData);
            }

            document.getElementById('bookingFormSection').style.display = 'none';
            document.getElementById('successMsgSection').style.display = 'block';
            showToast('🎉 Table Reserved Successfully!');
        };

        // Close modal when clicking outside
        window.addEventListener('click', (e) => {
            const modal = document.getElementById('bookingModal');
            if (e.target === modal) closeModal();
        });
    </script>
</body>
</html>
