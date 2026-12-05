<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Marketing - Cravingo Bite Rush</title>
    <link rel="stylesheet" href="zomato-common.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Navigation */
        nav.custom-nav {
            background-color: #fff;
            padding: 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .nav-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
        }

        .logo-nav {
            font-size: 26px;
            font-weight: 800;
            color: #e23744;
            text-decoration: none;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 5px;
            margin: 0;
        }

        .nav-menu a {
            text-decoration: none;
            color: #333;
            font-size: 15px;
            font-weight: 500;
            padding: 10px 18px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background-color: #fff0f0;
            color: #e23744;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #e23744 0%, #ff6b6b 100%);
            padding: 80px 20px;
            text-align: center;
            color: #fff;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 20px;
            opacity: 0.9;
        }

        /* Sections */
        .section {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .section img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .content {
            padding: 20px;
        }

        .content h2 {
            font-size: 32px;
            color: #1a1a1a;
            margin-bottom: 20px;
        }

        .content p {
            font-size: 16px;
            color: #666;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #e23744 0%, #ff6b6b 100%);
            color: #fff;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 15px;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(226, 55, 68, 0.4);
        }

        /* Contact Section */
        .contact-section {
            padding: 60px 0;
            background-color: #fff;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .contact-header h1 {
            font-size: 42px;
            color: #1a1a1a;
            margin-bottom: 15px;
        }

        .contact-header p {
            font-size: 18px;
            color: #666;
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 60px;
        }

        .contact-info {
            background-color: #f9f9f9;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .contact-info h2 {
            font-size: 28px;
            color: #1a1a1a;
            margin-bottom: 30px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #e23744 0%, #ff6b6b 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            flex-shrink: 0;
        }

        .info-details h3 {
            font-size: 18px;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        .info-details p {
            font-size: 15px;
            color: #666;
            line-height: 1.6;
        }

        .info-details a {
            color: #e23744;
            text-decoration: none;
        }

        .info-details a:hover {
            text-decoration: underline;
        }

        .contact-form-container {
            background-color: #f9f9f9;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .contact-form-container h2 {
            font-size: 28px;
            color: #1a1a1a;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #e23744;
            box-shadow: 0 0 0 3px rgba(226, 55, 68, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #e23744 0%, #ff6b6b 100%);
            color: #fff;
            border: none;
            padding: 16px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(226, 55, 68, 0.4);
        }

        /* Footer */
        .zomato-footer {
            background-color: #1c1c1c;
            color: #fff;
            padding: 40px 0;
            text-align: center;
        }

        .footer-content p {
            color: #999;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 16px;
            }

            .section {
                grid-template-columns: 1fr;
                gap: 30px;
                margin: 40px auto;
            }

            .section img {
                height: 300px;
            }

            .content h2 {
                font-size: 24px;
            }

            .contact-content {
                grid-template-columns: 1fr;
            }

            .contact-header h1 {
                font-size: 32px;
            }

            .nav-menu {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <nav class="custom-nav">
        <div class="container">
            <div class="nav-wrapper">
                <a href="cravingo-index.php" class="logo-nav">Cravingo Bite Rush</a>
                <ul class="nav-menu">
                    <li><a href="cravingo-index.php">Home</a></li>
                    <li><a href="cravingo-order.php">Order Online</a></li>
                    <li><a href="cravingo-dining.php">Dining</a></li>
                    <li><a href="bar/index.php">Nightlife</a></li>
                    <li><a href="cravingo-video-marketing.php">Videos</a></li>
                    <li><a href="cravingo-mobile-marketing.php">Mobile</a></li>
                    <li><a href="cravingo-email-marketing.php" class="active">Email</a></li>
                    <li><a href="cravingo-email-types.php">Email Types</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <h1>Email Marketing for Restaurants</h1>
            <p>Boost your sales with smart email strategies & data-driven insights</p>
        </div>
    </section>

    <!-- BLOG 1 -->
    <section class="section">
        <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216" alt="Transactional Emails">
        <div class="content">
            <h2>Transactional Emails</h2>
            <p>Transactional emails are automatic emails sent after a customer action. Examples include order confirmation, payment receipt, shipping updates, and password reset emails.</p>
            <p>These emails build trust and improve customer experience in food delivery and restaurant booking platforms.</p>
            <a href="cravingo-transactional.php" class="btn">View Sample</a>
        </div>
    </section>

    <!-- BLOG 2 -->
    <section class="section">
        <div class="content">
            <h2>Newsletter Emails</h2>
            <p>Newsletter emails keep customers updated about new restaurant openings, food festivals, trending dishes, and store updates.</p>
            <p>Sending regular newsletters increases brand engagement and keeps your restaurant top-of-mind for the next meal.</p>
            <a href="cravingo-newsletter.php" class="btn">Read Newsletter</a>
        </div>
        <img src="https://images.unsplash.com/photo-1492724441997-5dc865305da7" alt="Newsletter Emails">
    </section>

    <!-- BLOG 3 -->
    <section class="section">
        <img src="https://images.unsplash.com/photo-1509395176047-4a66953fd231" alt="Promotional Emails">
        <div class="content">
            <h2>Promotional Emails</h2>
            <p>Promotional emails are designed to increase sales by offering exclusive discounts, weekend offers, and new gadget launches.</p>
            <p>These emails help food businesses generate more revenue and attract new customers with irresistible deals.</p>
            <a href="cravingo-promotional.php" class="btn">Explore Offers</a>
        </div>
    </section>

    <section class="contact-section" id="contact">
        <div class="container">
            <div class="contact-header">
                <h1>Get In Touch</h1>
                <p>Have questions about restaurant marketing? We'd love to hear from you. Send us a message.</p>
            </div>

            <div class="contact-content">
                <div class="contact-info">
                    <h2>Contact Information</h2>
                     
                    <div class="info-item">
                        <div class="info-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                        </div>
                        <div class="info-details">
                            <h3>Corporate Office</h3>
                            <p>Cravingo Tower, DLF Phase V<br>Gurugram, Haryana 122002<br>India</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <div class="info-details">
                            <h3>Partner Support</h3>
                            <p><a href="tel:+911234567890">+91 (123) 456-7890</a><br>
                            <a href="tel:+911234567891">+91 (123) 456-7891</a></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <div class="info-details">
                            <h3>Business Email</h3>
                            <p><a href="mailto:business@zomato.com">business@zomato.com</a><br>
                            <a href="mailto:marketing@zomato.com">marketing@zomato.com</a></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div class="info-details">
                            <h3>Business Hours</h3>
                            <p>Monday - Friday: 10:00 AM - 7:00 PM<br>
                            Saturday: 11:00 AM - 5:00 PM<br>
                            Sunday: Closed</p>
                        </div>
                    </div>
                </div>

                <div class="contact-form-container">
                    <h2>Partner with Us</h2>
                    <form onsubmit="handleContact(event)">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" placeholder="Enter your name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Business Email</label>
                            <input type="email" id="email" name="email" placeholder="Enter your business email" required>
                        </div>
                        <div class="form-group">
                            <label for="subject">Restaurant Name</label>
                            <input type="text" id="subject" name="subject" placeholder="Enter your restaurant name" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" placeholder="How can we help you grow your business?" required></textarea>
                        </div>
                        <button type="submit" class="submit-btn">Send Inquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer class="zomato-footer">
        <div class="container">
            <div class="footer-content">
                <p>&copy; 2026 Cravingo Marketing Solutions. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="zomato-common.js"></script>
    <script>
        function handleContact(e) {
            e.preventDefault();
            showToast('Thank you! Our marketing team will contact you soon.', 'success');
            e.target.reset();
        }
    </script>
</body>
</html>
