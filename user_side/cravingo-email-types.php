<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Marketing Types - Cravingo Bite Rush</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f8f8f8; color: #1c1c1c; }
        
        /* Navbar */
        nav {
            background: #ffffff;
            padding: 15px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        nav h1 { color: #e23744; font-size: 28px; cursor: pointer; font-weight: 800; }
        .nav-links a { color: #1c1c1c; text-decoration: none; margin-left: 25px; font-weight: 500; font-size: 15px; }

        /* Hero Section */
        .hero {
            padding: 80px 8%;
            text-align: center;
            background: white;
            border-bottom: 1px solid #eee;
        }
        .hero h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            margin-bottom: 20px;
            color: #1c1c1c;
        }
        .hero p {
            font-size: 1.1rem;
            color: #666;
            max-width: 700px;
            margin: 0 auto;
        }

        /* Email Types Grid */
        .container { padding: 80px 8%; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
        }
        .card {
            background: #ffffff;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid #eee;
        }
        .card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.1);
        }
        .card-img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-bottom: 5px solid #e23744;
        }
        .card-body { padding: 35px; }
        .card-body h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: #e23744;
        }
        .card-body p {
            color: #4f4f4f;
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 25px;
        }
        .btn-view {
            color: #e23744;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .btn-view:hover { gap: 12px; }

        footer { text-align: center; padding: 50px; color: #999; font-size: 14px; background: white; border-top: 1px solid #eee; }

        @media (max-width: 768px) {
            .hero h2 { font-size: 2.5rem; }
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <nav>
        <h1 onclick="location.href='cravingo-index.php'">Cravingo Bite Rush</h1>
        <div class="nav-links">
            <a href="cravingo-email-marketing.php">Marketing Home</a>
            <a href="cravingo-index.php">Main Website</a>
        </div>
    </nav>

    <div class="hero">
        <h2>Email Marketing Types</h2>
        <p>Explore how Cravingo Bite Rush uses different email formats to engage with foodies across India.</p>
    </div>

    <div class="container">
        <div class="grid">
            
            <!-- Card 1: Newsletter -->
            <div class="card">
                <img src="professional-email-marketing-campaign-design-with-modern-engaging-email-template-illustration_1198884-35112.jpg" alt="Newsletter" class="card-img">
                <div class="card-body">
                    <h3>Weekly Newsletters</h3>
                    <p>Stay updated with our weekly Cravingo Food Digest. From India's food revolution to authentic street food going digital, we bring you curated stories, trending dishes, and top food news right to your inbox. It's your weekly dose of everything delicious!</p>
                    <a href="cravingo-newsletter.php" class="btn-view">View Sample Newsletter →</a>
                </div>
            </div>

            <!-- Card 2: Promotional -->
            <div class="card">
                <img src="photo-1504674900247-0877df9cc836.jpeg" alt="Promotional" class="card-img">
                <div class="card-body">
                    <h3>Promotional Campaigns</h3>
                    <p>Unlock massive savings with our exclusive offers. Get personalized discounts, Cravingo Gold perks, and seasonal festive deals designed to give you the best value for your favorite meals. Never miss a chance to save on your cravings.</p>
                    <a href="cravingo-promotional.php" class="btn-view">View Offers →</a>
                </div>
            </div>

            <!-- Card 3: Transactional -->
            <div class="card">
                <img src="photo-1555939594-58d7cb561ad1.jpeg" alt="Transactional" class="card-img">
                <div class="card-body">
                    <h3>Transactional Updates</h3>
                    <p>Reliable and instant updates for your food journey. From order confirmations and digital receipts to real-time delivery tracking, our transactional emails keep you informed at every step until your meal reaches your doorstep.</p>
                    <a href="cravingo-transactional.php" class="btn-view">Track Order Sample →</a>
                </div>
            </div>

        </div>
    </div>

    <footer>
        <p>© 2026 Cravingo Bite Rush. All rights reserved.</p>
    </footer>

</body>
</html>
