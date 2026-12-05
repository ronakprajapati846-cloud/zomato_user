<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nightlife & Clubs — Cravingo Bite Rush</title>
    <link rel="stylesheet" href="zomato-common.css">
    <style>
        body {
            background-color: var(--bg-dark);
            color: #fff;
        }

        .nightlife-hero {
            background: 
                radial-gradient(ellipse at 50% 0%, rgba(139, 92, 246, 0.35) 0%, transparent 70%),
                radial-gradient(ellipse at 80% 50%, rgba(226, 55, 68, 0.25) 0%, transparent 60%),
                #07090e;
            padding: 80px 40px 50px;
            text-align: center;
            border-bottom: 1px solid var(--surface-dark-border);
        }

        .nightlife-hero h1 {
            font-family: var(--font-display);
            font-size: 48px;
            font-weight: 900;
            margin-bottom: 10px;
        }
        .nightlife-hero h1 span {
            background: linear-gradient(135deg, #a78bfa, #f43f5e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .nightlife-hero p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 16px;
            max-width: 600px;
            margin: 0 auto 30px;
        }

        .nightlife-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            max-width: 1240px;
            margin: 40px auto 80px;
            padding: 0 40px;
        }

        .club-card {
            background: var(--surface-dark);
            border: 1px solid var(--surface-dark-border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: all 0.35s ease;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        .club-card:hover {
            transform: translateY(-8px);
            border-color: rgba(167, 139, 250, 0.6);
            box-shadow: 0 16px 36px rgba(139, 92, 246, 0.25);
        }

        .club-card-img {
            height: 220px;
            position: relative;
            overflow: hidden;
        }
        .club-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .club-card:hover .club-card-img img {
            transform: scale(1.08);
        }

        .club-rating {
            position: absolute;
            bottom: 14px;
            right: 14px;
            background: #24963f;
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .club-tag {
            position: absolute;
            top: 14px;
            left: 14px;
            background: rgba(139, 92, 246, 0.9);
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: var(--radius-full);
            backdrop-filter: blur(8px);
        }

        .club-body {
            padding: 22px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .club-body h3 {
            font-family: var(--font-display);
            font-size: 21px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 6px;
        }
        .club-cuisine {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            margin-bottom: 8px;
        }
        .club-price {
            font-weight: 700;
            font-size: 15px;
            color: #a78bfa;
            margin-bottom: 16px;
        }

        .club-footer {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-book-club {
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
            color: #fff;
            font-weight: 800;
            padding: 10px 22px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            transition: var(--transition-smooth);
            border: none;
            cursor: pointer;
        }
        .btn-book-club:hover {
            transform: scale(1.04);
            box-shadow: 0 4px 16px rgba(139, 92, 246, 0.5);
        }

        @media (max-width: 768px) {
            .nightlife-grid { grid-template-columns: 1fr; padding: 0 20px; }
            .nightlife-hero { padding: 50px 20px 30px; }
            .nightlife-hero h1 { font-size: 32px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="zomato-header">
    <a href="cravingo-index.php" class="zomato-logo">
        <div class="logo-badge" style="background:linear-gradient(135deg,#8b5cf6,#ec4899);">🍸</div>
        <div class="logo-text">
            <span class="brand-name">CRAVINGO</span>
            <span class="brand-tag" style="color:#a78bfa;">Nightlife & Clubs</span>
        </div>
    </a>

    <div class="header-right">
        <a href="cravingo-index.php" class="header-link">🏠 Home</a>
        <a href="cravingo-order.php" class="header-link">🍕 Order Online</a>
        <a href="cravingo-dining.php" class="header-link">🍽️ Dining Out</a>
        <a href="bar/index.php" class="header-link">🍻 Bars & Pubs</a>
        <a href="hotel book/index.php" class="header-link">🏨 Hotel Booking</a>
        <a href="cravingo-account.php" class="header-link">👤 Account</a>
        <a href="bar/party.php" class="header-btn" style="background:linear-gradient(135deg,#8b5cf6,#ec4899)!important;">Plan a Party 🎉</a>
    </div>
</nav>

<!-- HERO -->
<div class="nightlife-hero">
    <h1>Electrifying <span>Nightlife & Clubs</span></h1>
    <p>Explore high-energy dance clubs, craft microbreweries, rooftop cocktail bars and VIP lounge parties in Mumbai.</p>
    <a href="bar/index.php" class="btn" style="background:linear-gradient(135deg,#8b5cf6,#ec4899);color:#fff;font-weight:800;border-radius:var(--radius-full);padding:12px 28px;">
        Browse All Nightlife Lounges →
    </a>
</div>

<!-- VENUES -->
<div class="nightlife-grid">

    <!-- 1 -->
    <div class="club-card">
        <div class="club-card-img">
            <img src="https://images.unsplash.com/photo-1566417713940-fe7c737a9ef2?w=600" alt="Sky Lounge">
            <span class="club-tag">🌆 Rooftop Lounge</span>
            <span class="club-rating">★ 4.6</span>
        </div>
        <div class="club-body">
            <h3>Sky Lounge & Club</h3>
            <p class="club-cuisine">Craft Cocktails, Finger Food, Continental</p>
            <p class="club-price">₹2,000 for two</p>
            <div style="font-size:13px;color:#a78bfa;margin-bottom:15px;">🎵 Live DJ • Sunset Terrace Seating</div>
            <div class="club-footer">
                <span style="color:rgba(255,255,255,0.6);font-size:13px;">📍 Bandra Skyway</span>
                <a href="bar/index.php" class="btn-book-club">Book Entry / Table</a>
            </div>
        </div>
    </div>

    <!-- 2 -->
    <div class="club-card">
        <div class="club-card-img">
            <img src="https://images.unsplash.com/photo-1543007630-9710e4a00a20?w=600" alt="The Vault Club">
            <span class="club-tag">💃 EDM Nightclub</span>
            <span class="club-rating">★ 4.4</span>
        </div>
        <div class="club-body">
            <h3>The Vault Nightclub</h3>
            <p class="club-cuisine">Dance Floor, VIP Tables, Mixology Bar</p>
            <p class="club-price">₹1,500 for two</p>
            <div style="font-size:13px;color:#a78bfa;margin-bottom:15px;">🎧 Top 40 DJs • Neon Visuals</div>
            <div class="club-footer">
                <span style="color:rgba(255,255,255,0.6);font-size:13px;">📍 Lower Parel</span>
                <a href="bar/index.php" class="btn-book-club">Book Entry / Table</a>
            </div>
        </div>
    </div>

    <!-- 3 -->
    <div class="club-card">
        <div class="club-card-img">
            <img src="https://images.unsplash.com/photo-1514933651103-005eec06c04b?w=600" alt="Brew House">
            <span class="club-tag">🍻 Microbrewery</span>
            <span class="club-rating">★ 4.5</span>
        </div>
        <div class="club-body">
            <h3>The Belgian Brew House</h3>
            <p class="club-cuisine">Craft Beers on Tap, BBQ & Steaks</p>
            <p class="club-price">₹1,800 for two</p>
            <div style="font-size:13px;color:#a78bfa;margin-bottom:15px;">🍺 8 Fresh Brews • Live Sports Screen</div>
            <div class="club-footer">
                <span style="color:rgba(255,255,255,0.6);font-size:13px;">📍 Powai</span>
                <a href="bar/index.php" class="btn-book-club">Book Entry / Table</a>
            </div>
        </div>
    </div>

</div>

<footer class="footer-modern">
    <div class="footer-bottom" style="margin:0;padding:0;border:none;justify-content:center;">
        © 2026 Cravingo Bite Rush Ltd. 🍸 Nightlife, Clubs & VIP Table Reservations.
    </div>
</footer>

</body>
</html>
