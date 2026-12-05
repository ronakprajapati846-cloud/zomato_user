<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Marketing - Cravingo Bite Rush</title>
    <link rel="stylesheet" href="zomato-common.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f8f8; color: #1c1c1c; }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #e23744 0%, #ff6b6b 100%);
            padding: 80px 20px;
            text-align: center;
            color: white;
        }
        .hero h1 { font-size: 48px; margin-bottom: 15px; }
        .hero p { font-size: 20px; opacity: 0.9; }

        .container { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }

        /* Feature Cards */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .feature-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            text-align: center;
            transition: 0.3s;
        }
        .feature-card:hover { transform: translateY(-5px); box-shadow: 0 8px 30px rgba(0,0,0,0.1); }
        .feature-icon { font-size: 50px; margin-bottom: 20px; display: block; }
        .feature-card h3 { font-size: 22px; margin-bottom: 15px; color: #1c1c1c; }
        .feature-card p { color: #666; line-height: 1.6; font-size: 16px; }

        /* Content Section */
        .content-section {
            background: white;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            margin-bottom: 40px;
        }
        .content-section h2 { font-size: 32px; margin-bottom: 25px; color: #1c1c1c; }
        .content-section p { font-size: 18px; line-height: 1.8; color: #555; }

        /* Strategy List */
        .strategy-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            padding: 25px;
            background: #fdfdfd;
            border-left: 5px solid #e23744;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }
        .strategy-info h4 { font-size: 20px; margin-bottom: 8px; color: #1c1c1c; }
        .strategy-info p { color: #666; font-size: 15px; line-height: 1.6; }

        /* CTA Section */
        .cta-box {
            background: linear-gradient(135deg, #e23744 0%, #ff6b6b 100%);
            padding: 60px;
            text-align: center;
            color: white;
            border-radius: 20px;
            margin: 60px 0;
        }
        .cta-box h2 { font-size: 36px; margin-bottom: 20px; }
        .cta-box p { font-size: 18px; margin-bottom: 30px; opacity: 0.9; }
        .cta-buttons { display: flex; justify-content: center; gap: 20px; }
        .btn-white { background: white; color: #e23744; padding: 15px 40px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 18px; transition: 0.3s; }
        .btn-outline { border: 2px solid white; color: white; padding: 15px 40px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 18px; transition: 0.3s; }
        .btn-white:hover { background: #f0f0f0; transform: scale(1.05); }
        .btn-outline:hover { background: rgba(255,255,255,0.1); transform: scale(1.05); }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            text-align: center;
            margin-top: 50px;
        }
        .stat-item h3 { font-size: 48px; color: #e23744; margin-bottom: 5px; }
        .stat-item p { color: #666; font-size: 18px; font-weight: 500; }

        @media (max-width: 768px) {
            .hero h1 { font-size: 32px; }
            .cta-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>

    <nav class="zomato-header">
        <a href="cravingo-index.php" class="zomato-logo">Cravingo Bite Rush</a>
        <div class="header-right">
            <a href="cravingo-index.php" class="header-link">Home</a>
            <a href="cravingo-order.php" class="header-link">Order</a>
            <a href="cravingo-dining.php" class="header-link">Dining</a>
            <a href="cravingo-email-marketing.php" class="header-link">Marketing</a>
            <a href="cravingo-account.php" class="header-link header-btn">👤 My Account</a>
        </div>
    </nav>

    <section class="hero">
        <h1>Mobile Marketing for Restaurants</h1>
        <p>Engage with your customers on the go with Cravingo's mobile-first solutions</p>
    </section>

    <div class="container">
        
        <div class="content-section">
            <h2>Why Mobile Marketing for Food?</h2>
            <p>
                In today's fast-paced world, hunger strikes anytime, anywhere. Mobile marketing allows your restaurant 
                to be present right at the moment of decision. Whether it's a push notification about a lunch special 
                or an SMS with a discount code, mobile marketing brings customers to your doorstep (or app) instantly.
            </p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <span class="feature-icon">📱</span>
                <h3>Direct Reach</h3>
                <p>98% of mobile messages are read, compared to just 20% for emails. Reach your audience where they are most active.</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">📍</span>
                <h3>Hyper-Local</h3>
                <p>Target customers based on their real-time location. Geo-fencing helps you capture nearby hungry diners.</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">⚡</span>
                <h3>Instant Orders</h3>
                <p>One-tap ordering from notifications makes it incredibly easy for customers to order from your restaurant.</p>
            </div>
        </div>

        <div style="margin-top: 80px;">
            <h2 style="text-align: center; font-size: 32px; margin-bottom: 40px;">Our Mobile Solutions</h2>
            
            <div class="strategy-item">
                <span style="font-size: 30px;">📲</span>
                <div class="strategy-info">
                    <h4>Smart SMS Campaigns</h4>
                    <p>Send personalized offers, festival greetings, and order updates directly to customers' mobile numbers.</p>
                </div>
            </div>

            <div class="strategy-item">
                <span style="font-size: 30px;">🔔</span>
                <div class="strategy-info">
                    <h4>Push Notifications</h4>
                    <p>Remind your app users about their favorite dishes and special weekend discounts to drive repeat orders.</p>
                </div>
            </div>

            <div class="strategy-item">
                <span style="font-size: 30px;">🏷️</span>
                <div class="strategy-info">
                    <h4>In-App Promotions</h4>
                    <p>Boost your restaurant's visibility within the Cravingo app search results and collection pages.</p>
                </div>
            </div>

            <div class="strategy-item">
                <span style="font-size: 30px;">🎁</span>
                <div class="strategy-info">
                    <h4>Digital Loyalty Cards</h4>
                    <p>Replace physical cards with mobile-based reward systems that keep customers coming back for more.</p>
                </div>
            </div>
        </div>

        <div class="cta-box">
            <h2>Grow Your Restaurant Today</h2>
            <p>Join over 50,000 restaurants using Cravingo's mobile marketing to scale their business.</p>
            <div class="cta-buttons">
                <a href="#" class="btn-white">Get Started</a>
                <a href="cravingo-email-marketing.php#contact" class="btn-outline">Contact Us</a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-item">
                <h3>92%</h3>
                <p>Smartphone Users</p>
            </div>
            <div class="stat-item">
                <h3>4.5x</h3>
                <p>Higher CTR</p>
            </div>
            <div class="stat-item">
                <h3>60%</h3>
                <p>Repeat Orders</p>
            </div>
        </div>

    </div>

    <footer class="zomato-footer">
        <p>© 2026 Cravingo Marketing Solutions. All rights reserved.</p>
    </footer>

    <script src="zomato-common.js"></script>
</body>
</html>
