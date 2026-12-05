<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Cravingo Bite Rush</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f4f4; padding: 20px; }
        .email-container { max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header { background: #e23744; padding: 30px; text-align: center; color: white; }
        .header h1 { font-size: 28px; letter-spacing: 2px; }
        .content { padding: 40px; }
        .success-icon { font-size: 50px; text-align: center; margin-bottom: 20px; color: #48c479; }
        .order-status { text-align: center; font-size: 24px; color: #1c1c1c; font-weight: 800; margin-bottom: 30px; }
        .order-details { background: #fafafa; border-radius: 12px; padding: 25px; border: 1px solid #eee; margin-bottom: 30px; }
        .order-id { font-size: 14px; color: #999; margin-bottom: 20px; text-transform: uppercase; border-bottom: 1px dashed #ddd; padding-bottom: 10px; }
        .item-list { margin-bottom: 20px; }
        .item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; color: #4f4f4f; }
        .item:last-child { border-bottom: none; }
        .total-box { display: flex; justify-content: space-between; padding-top: 20px; margin-top: 10px; border-top: 2px solid #eee; font-size: 18px; font-weight: bold; color: #1c1c1c; }
        .cta-btn { display: block; background: #e23744; color: white; padding: 18px 0; text-decoration: none; border-radius: 30px; font-weight: bold; font-size: 18px; text-align: center; transition: 0.3s; margin-top: 20px; }
        .cta-btn:hover { background: #c0392b; }
        .footer { padding: 30px; text-align: center; color: #999; font-size: 12px; background: #f9f9f9; }
    </style>
</head>
<body style="display: flex; flex-direction: column; align-items: center; min-height: 100vh; background-color: #f4f4f4; margin: 0; padding: 0;">
    <!-- Back Button -->
    <div style="width: 100%; max-width: 1200px; padding: 20px; text-align: right; box-sizing: border-box;">
        <a href="cravingo-email-types.php" style="text-decoration: none; color: #e23744; font-weight: bold; display: inline-flex; align-items: center; gap: 8px; background: white; padding: 10px 25px; border-radius: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transition: 0.3s;">
            Back to Email Types →
        </a>
    </div>
    <div class="email-container">
        <div class="header">
            <h1>Cravingo Bite Rush</h1>
        </div>
        <div class="content">
            <div class="success-icon">✅</div>
            <h2 class="order-status">Your order has been placed!</h2>
            <p style="text-align: center; color: #666; margin-bottom: 30px; font-size: 16px;">We've received your order and the restaurant is starting to prepare it. Your meal will be at your doorstep in about 30 minutes!</p>
            <div class="order-details">
                <p class="order-id">Order ID: #ZMT839210492</p>
                <div class="item-list">
                    <div class="item">
                        <span>1 x Chicken Biryani</span>
                        <span>₹350.00</span>
                    </div>
                    <div class="item">
                        <span>1 x Garlic Naan</span>
                        <span>₹60.00</span>
                    </div>
                    <div class="item">
                        <span>1 x Coke (500ml)</span>
                        <span>₹40.00</span>
                    </div>
                </div>
                <div class="total-box">
                    <span>Total Paid</span>
                    <span>₹450.00</span>
                </div>
            </div>
            <a href="../rider/dashboard.php" class="cta-btn">Track Order Live</a>
        </div>
        <div class="footer">
            <p>If you have any questions, our 24/7 support is here for you.</p>
            <p style="margin-top: 10px;">© 2026 Cravingo Ltd. Ground Floor, 12A, 91 Springboard, Mumbai.</p>
        </div>
    </div>
</body>
</html>
