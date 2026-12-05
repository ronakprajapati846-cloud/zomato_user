<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cravingo Bite Rush Newsletter</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{background:#d0d0d0;font-family:'Georgia',serif;display:flex;justify-content:center;padding:40px 20px;}

.newspaper{background:#e8e8e8;width:750px;padding:35px 40px;box-shadow:0 10px 40px rgba(0,0,0,0.3);}

/* Header */
.paper-header{border-bottom:3px solid #1c1c1c;padding-bottom:10px;margin-bottom:6px;}
.paper-title{font-size:80px;font-weight:900;letter-spacing:6px;color:#1c1c1c;line-height:1;text-transform:uppercase;font-family:'Arial Black',sans-serif;}
.paper-meta{display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-top:1px solid #1c1c1c;border-bottom:1px solid #1c1c1c;margin-bottom:18px;}
.paper-meta span{font-size:13px;color:#333;font-style:italic;font-family:Arial,sans-serif;}

/* Layout */
.paper-body{display:grid;grid-template-columns:220px 1fr;gap:22px;}

/* Left Column */
.left-col{}
.section-box{background:#1c1c1c;color:white;padding:8px 12px;font-size:13px;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;font-family:Arial,sans-serif;}
.news-item{margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #bbb;}
.news-item:last-child{border-bottom:none;}
.news-item h4{font-size:13px;font-weight:700;color:#1c1c1c;margin-bottom:6px;line-height:1.4;font-family:Arial,sans-serif;}
.news-item p{font-size:11.5px;color:#444;line-height:1.7;text-align:justify;}
.news-item .bar{width:3px;height:100%;background:#e23744;float:left;margin-right:8px;}
.news-item-wrap{display:flex;gap:8px;}
.red-bar{width:3px;background:#e23744;flex-shrink:0;border-radius:2px;}

.lead-box{margin-top:18px;}
.lead-box h3{font-size:14px;font-weight:900;color:#1c1c1c;text-transform:uppercase;line-height:1.4;margin-bottom:10px;font-family:Arial,sans-serif;}
.lead-box p{font-size:11.5px;color:#444;line-height:1.7;text-align:justify;margin-bottom:12px;}
.lead-img{width:100%;height:130px;object-fit:cover;border-radius:4px;margin-top:8px;}

/* Right Column */
.right-col{}
.main-tag{font-size:12px;color:#555;font-style:italic;font-family:Arial,sans-serif;margin-bottom:4px;}
.main-tag span{color:#e23744;font-weight:700;}
.main-headline{font-size:38px;font-weight:900;color:#1c1c1c;line-height:1.1;text-transform:uppercase;font-family:'Arial Black',sans-serif;margin-bottom:14px;border-bottom:2px solid #e23744;padding-bottom:12px;}
.main-img{width:100%;height:220px;object-fit:cover;border-radius:4px;margin-bottom:14px;}
.two-col-text{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;}
.two-col-text p{font-size:12px;color:#444;line-height:1.8;text-align:justify;}

.featured-dish{background:#1c1c1c;color:white;padding:16px;border-radius:4px;margin-bottom:16px;display:flex;gap:14px;align-items:center;}
.featured-dish .dish-icon{font-size:40px;}
.featured-dish h4{font-size:14px;font-weight:700;margin-bottom:4px;}
.featured-dish p{font-size:11px;opacity:0.8;line-height:1.6;}
.featured-dish .price{font-size:18px;font-weight:900;color:#e23744;margin-top:4px;}

.offer-strip{background:#e23744;color:white;padding:12px 16px;border-radius:4px;display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;}
.offer-strip .offer-text{font-size:13px;font-weight:700;}
.offer-strip .coupon{background:white;color:#e23744;padding:5px 14px;border-radius:20px;font-size:13px;font-weight:900;letter-spacing:2px;}

/* Footer */
.paper-footer{border-top:3px solid #1c1c1c;margin-top:20px;padding-top:10px;display:flex;justify-content:space-between;align-items:center;}
.paper-footer .website{font-size:16px;font-weight:700;color:#1c1c1c;font-family:Arial,sans-serif;}
.paper-footer .tagline{font-size:12px;color:#555;font-style:italic;}

@media(max-width:600px){
  .paper-body{grid-template-columns:1fr;}
  .paper-title{font-size:48px;}
  .two-col-text{grid-template-columns:1fr;}
}
</style>
</head>
<body style="background-color: #f0f2f5; margin: 0; padding: 0; display: flex; flex-direction: column; align-items: center; min-height: 100vh;">
    <!-- Back Button -->
    <div style="width: 100%; max-width: 1200px; padding: 20px; text-align: right; box-sizing: border-box;">
        <a href="cravingo-email-types.php" style="text-decoration: none; color: #e23744; font-weight: bold; font-family: 'Poppins', sans-serif; display: inline-flex; align-items: center; gap: 8px; background: white; padding: 10px 25px; border-radius: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transition: 0.3s;">
            Back to Email Types →
        </a>
    </div>

<div class="newspaper">

  <!-- Header -->
  <div class="paper-header">
    <div class="paper-title">Newsletter</div>
  </div>
  <div class="paper-meta">
    <span>Monday 23rd March, 2026</span>
    <span style="color:#e23744;font-weight:700;font-style:normal;font-size:14px;">Cravingo Food Digest</span>
    <span>Vol. 12</span>
  </div>

  <!-- Body -->
  <div class="paper-body">

    <!-- Left Column -->
    <div class="left-col">
      <div class="section-box">Top Food News</div>

      <div class="news-item">
        <div class="news-item-wrap">
          <div class="red-bar"></div>
          <div>
            <h4>Cravingo Crosses 10 Million Daily Orders</h4>
            <p>Cravingo Bite Rush has achieved a new milestone, crossing 10 million daily orders across 500+ cities in India, driven by growing demand for quick delivery.</p>
          </div>
        </div>
      </div>

      <div class="news-item">
        <div class="news-item-wrap">
          <div class="red-bar"></div>
          <div>
            <h4>Cloud Kitchens Rise in Metro Cities</h4>
            <p>Delivery-only cloud kitchens are growing rapidly in Mumbai, Delhi and Bangalore, offering diverse cuisines at affordable prices.</p>
          </div>
        </div>
      </div>

      <div class="news-item">
        <div class="news-item-wrap">
          <div class="red-bar"></div>
          <div>
            <h4>Healthy Food Orders Up by 40%</h4>
            <p>Post-pandemic, customers are increasingly ordering salads, juices and low-calorie meals, reshaping restaurant menus across India.</p>
          </div>
        </div>
      </div>

      <div class="lead-box">
        <div class="section-box">Chef's Corner</div>
        <h3>Authentic Street Food Goes Digital</h3>
        <p>India's beloved street food — from pani puri to vada pav — is now available on Cravingo Bite Rush, bringing the taste of local stalls directly to your doorstep with hygiene guaranteed.</p>
        <p>Restaurants are partnering with local street food vendors to recreate authentic flavors in a delivery-friendly format, making it easier than ever to enjoy your favorites.</p>
        <img src="photo-1546069901-ba9599a7e63c.jpeg" alt="Street Food" class="lead-img">
      </div>
    </div>

    <!-- Right Column -->
    <div class="right-col">
      <div class="main-tag">This Week's Feature: <span>Food & Lifestyle</span></div>
      <div class="main-headline">India's Food<br>Revolution<br>Is Here</div>

      <img src="photo-1466978913421-dad2ebd01d17.jpeg" alt="Food" class="main-img">

      <div class="two-col-text">
        <p>From humble dhabas to five-star restaurants, Cravingo Bite Rush has transformed how India eats. With over 5 lakh restaurant partners and 3 lakh delivery riders, the platform connects millions of hungry customers with their favorite meals every single day across the country.</p>
        <p>The rise of food delivery has not only changed consumer habits but also empowered thousands of home chefs and small restaurant owners to reach a wider audience, grow their business, and build loyal customer bases without heavy investment in physical infrastructure.</p>
      </div>

      <div class="featured-dish">
        <div class="dish-icon">🍕</div>
        <div>
          <h4>Dish of the Week</h4>
          <p>Pepperoni Pizza — crispy crust, loaded toppings, delivered hot in 30 mins</p>
          <div class="price">₹349 <span style="font-size:12px;font-weight:400;opacity:0.7;text-decoration:line-through;">₹499</span></div>
        </div>
      </div>

      <div class="offer-strip">
        <span class="offer-text">🎁 This Week's Exclusive Offer — 40% OFF on first order!</span>
        <span class="coupon">CRAVINGO40</span>
      </div>

      <div class="two-col-text">
        <p>Cravingo's loyalty program, Cravingo Gold, now offers members unlimited free deliveries, priority customer support, and exclusive restaurant discounts — making it the most rewarding food subscription in India today.</p>
        <p>With AI-powered recommendations, Cravingo Bite Rush now suggests meals based on your past orders, time of day, and even the weather — ensuring you always find exactly what you're craving, faster than ever before.</p>
      </div>
    </div>

  </div>

  <!-- Footer -->
  <div class="paper-footer">
    <span class="tagline">Delivering Happiness, One Meal at a Time</span>
    <span class="website">www.cravingo.com</span>
  </div>

</div>

</body>
</html>
