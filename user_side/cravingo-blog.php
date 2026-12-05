<!DOCTYPE html>
<html>
<head>
    <title>Food Blog - Cravingo Bite Rush</title>
</head>
<body style="margin:0; font-family:Arial, sans-serif; background-color:#f8f8f8;">

    <!-- Header -->
    <div style="background:white; padding:15px 50px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 2px 5px rgba(0,0,0,0.1); position:sticky; top:0; z-index:100;">
        <a href="cravingo-index.php" style="text-decoration:none;">
            <h1 style="margin:0; font-size:30px; color:#e23744;">Cravingo Bite Rush</h1>
        </a>
        <div style="display:flex; align-items:center; gap:20px;">
            <a href="cravingo-index.php" style="color:#1c1c1c; text-decoration:none; font-size:16px;">Home</a>
            <a href="cravingo-order.php" style="color:#1c1c1c; text-decoration:none; font-size:16px;">Order</a>
            <a href="cravingo-login.php" style="color:#1c1c1c; text-decoration:none; font-size:16px;">Login</a>
        </div>
    </div>

    <!-- Hero Section -->
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                padding:80px 50px; 
                text-align:center; 
                color:white;">
        <h1 style="font-size:50px; margin:0;">Food Stories & Reviews</h1>
        <p style="font-size:22px; margin-top:15px;">Discover culinary adventures and food experiences</p>
    </div>

    <!-- Featured Post -->
    <div style="padding:60px 50px; max-width:1200px; margin:auto;">
        <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.1); margin-bottom:50px;">
            <img src="367600844-morimoto-streetfood-4-1000x835-1.jpg" 
                 style="width:100%; height:400px; object-fit:cover;">
            <div style="padding:40px;">
                <div style="color:#e23744; font-size:14px; font-weight:bold; margin-bottom:15px;">FEATURED POST</div>
                <h2 style="font-size:36px; color:#1c1c1c; margin:0 0 20px 0;">The Ultimate Guide to Mumbai Street Food</h2>
                <div style="display:flex; align-items:center; gap:20px; margin-bottom:20px; color:#9c9c9c; font-size:14px;">
                    <span>📅 March 1, 2026</span>
                    <span>👤 By Chef Rajesh Kumar</span>
                    <span>⏱️ 8 min read</span>
                    <span>❤️ 2.5k likes</span>
                </div>
                <p style="color:#666; line-height:1.8; font-size:18px; margin-bottom:25px;">
                    Mumbai's street food scene is legendary, offering an incredible variety of flavors that tell the story 
                    of the city's diverse culture. From the iconic <a href="cravingo-blog-vadapav.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:2px solid #e23744;">vada pav</a> to the mouth-watering <a href="cravingo-blog-panipuri.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:2px solid #e23744;">pani puri</a>, every corner 
                    has something delicious to offer. Join us as we explore the best <a href="zomato-blog-streetfood.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:2px solid #e23744;">street food</a> destinations...
                </p>
                <button style="padding:15px 30px; background:#e23744; color:white; border:none; cursor:pointer; font-size:16px; border-radius:8px; font-weight:bold;">
                    Read Full Article
                </button>
            </div>
        </div>

        <!-- Blog Categories -->
        <div style="margin-bottom:50px;">
            <h2 style="text-align:center; font-size:35px; color:#1c1c1c; margin-bottom:40px;">Browse by Category</h2>
            
            <div style="display:flex; justify-content:center; gap:20px; flex-wrap:wrap; margin-bottom:40px;">
                <button style="padding:12px 25px; background:#e23744; color:white; border:none; cursor:pointer; font-size:14px; border-radius:25px; font-weight:bold;">All Posts</button>
                <button style="padding:12px 25px; background:white; color:#666; border:1px solid #ddd; cursor:pointer; font-size:14px; border-radius:25px;">Restaurant Reviews</button>
                <button style="padding:12px 25px; background:white; color:#666; border:1px solid #ddd; cursor:pointer; font-size:14px; border-radius:25px;">Street Food</button>
                <button style="padding:12px 25px; background:white; color:#666; border:1px solid #ddd; cursor:pointer; font-size:14px; border-radius:25px;">Recipes</button>
                <button style="padding:12px 25px; background:white; color:#666; border:1px solid #ddd; cursor:pointer; font-size:14px; border-radius:25px;">Food Culture</button>
                <button style="padding:12px 25px; background:white; color:#666; border:1px solid #ddd; cursor:pointer; font-size:14px; border-radius:25px;">Chef Interviews</button>
            </div>
        </div>

        <!-- Blog Posts Grid -->
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(350px, 1fr)); gap:30px; margin-bottom:50px;">

            <!-- Blog Post 1 -->
            <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:transform 0.3s; cursor:pointer;">
                <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591" 
                     style="width:100%; height:250px; object-fit:cover;">
                <div style="padding:25px;">
                    <div style="color:#e23744; font-size:12px; font-weight:bold; margin-bottom:10px;">RESTAURANT REVIEW</div>
                    <h3 style="color:#1c1c1c; margin:0 0 15px 0; font-size:22px; line-height:1.3;">Best Pizza Places in Delhi: A Foodie's Paradise</h3>
                    <p style="color:#666; line-height:1.6; margin-bottom:15px; font-size:15px;">
                        Discover the most authentic and delicious <a href="cravingo-blog-pizza.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">pizza joints</a> in Delhi that will satisfy your <a href="zomato-blog-italian.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">Italian cravings</a>...
                    </p>
                    <div style="display:flex; justify-content:space-between; align-items:center; color:#9c9c9c; font-size:13px; margin-bottom:15px;">
                        <span>📅 Feb 28, 2026</span>
                        <span>👤 Priya Sharma</span>
                        <span>⏱️ 5 min read</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div style="display:flex; gap:10px;">
                            <span style="background:#f0f0f0; padding:5px 12px; border-radius:15px; font-size:12px; color:#666;">Pizza</span>
                            <span style="background:#f0f0f0; padding:5px 12px; border-radius:15px; font-size:12px; color:#666;">Delhi</span>
                        </div>
                        <span style="color:#e23744; font-size:13px;">❤️ 1.2k</span>
                    </div>
                </div>
            </div>

            <!-- Blog Post 2 -->
            <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:transform 0.3s; cursor:pointer;">
                <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1" 
                     style="width:100%; height:250px; object-fit:cover;">
                <div style="padding:25px;">
                    <div style="color:#e23744; font-size:12px; font-weight:bold; margin-bottom:10px;">RECIPE</div>
                    <h3 style="color:#1c1c1c; margin:0 0 15px 0; font-size:22px; line-height:1.3;">Homemade Biryani: Secret Family Recipe</h3>
                    <p style="color:#666; line-height:1.6; margin-bottom:15px; font-size:15px;">
                        Learn to make authentic <a href="zomato-blog-hyderabadi.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">Hyderabadi biryani</a> at home with this traditional <a href="zomato-blog-recipes.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">family recipe</a> passed down through generations...
                    </p>
                    <div style="display:flex; justify-content:space-between; align-items:center; color:#9c9c9c; font-size:13px; margin-bottom:15px;">
                        <span>📅 Feb 25, 2026</span>
                        <span>👤 Chef Arjun</span>
                        <span>⏱️ 12 min read</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div style="display:flex; gap:10px;">
                            <span style="background:#f0f0f0; padding:5px 12px; border-radius:15px; font-size:12px; color:#666;">Biryani</span>
                            <span style="background:#f0f0f0; padding:5px 12px; border-radius:15px; font-size:12px; color:#666;">Recipe</span>
                        </div>
                        <span style="color:#e23744; font-size:13px;">❤️ 3.1k</span>
                    </div>
                </div>
            </div>

            <!-- Blog Post 3 -->
            <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:transform 0.3s; cursor:pointer;">
                <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445" 
                     style="width:100%; height:250px; object-fit:cover;">
                <div style="padding:25px;">
                    <div style="color:#e23744; font-size:12px; font-weight:bold; margin-bottom:10px;">FOOD CULTURE</div>
                    <h3 style="color:#1c1c1c; margin:0 0 15px 0; font-size:22px; line-height:1.3;">The Art of South Indian Breakfast</h3>
                    <p style="color:#666; line-height:1.6; margin-bottom:15px; font-size:15px;">
                        Explore the rich tradition of <a href="zomato-blog-southindian.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">South Indian breakfast</a> culture, from crispy <a href="zomato-blog-dosa.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">dosas</a> to fluffy <a href="zomato-blog-idli.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">idlis</a>...
                    </p>
                    <div style="display:flex; justify-content:space-between; align-items:center; color:#9c9c9c; font-size:13px; margin-bottom:15px;">
                        <span>📅 Feb 22, 2026</span>
                        <span>👤 Meera Nair</span>
                        <span>⏱️ 7 min read</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div style="display:flex; gap:10px;">
                            <span style="background:#f0f0f0; padding:5px 12px; border-radius:15px; font-size:12px; color:#666;">South Indian</span>
                            <span style="background:#f0f0f0; padding:5px 12px; border-radius:15px; font-size:12px; color:#666;">Breakfast</span>
                        </div>
                        <span style="color:#e23744; font-size:13px;">❤️ 890</span>
                    </div>
                </div>
            </div>

            <!-- Blog Post 4 -->
            <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:transform 0.3s; cursor:pointer;">
                <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c" 
                     style="width:100%; height:250px; object-fit:cover;">
                <div style="padding:25px;">
                    <div style="color:#e23744; font-size:12px; font-weight:bold; margin-bottom:10px;">CHEF INTERVIEW</div>
                    <h3 style="color:#1c1c1c; margin:0 0 15px 0; font-size:22px; line-height:1.3;">Meet Chef Vikram: Master of Modern Indian Cuisine</h3>
                    <p style="color:#666; line-height:1.6; margin-bottom:15px; font-size:15px;">
                        An exclusive interview with renowned <a href="zomato-blog-chefvikram.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">chef Vikram</a> about his journey and innovative approach to <a href="zomato-blog-moderncooking.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">Indian cooking</a>...
                    </p>
                    <div style="display:flex; justify-content:space-between; align-items:center; color:#9c9c9c; font-size:13px; margin-bottom:15px;">
                        <span>📅 Feb 20, 2026</span>
                        <span>👤 Food Editor</span>
                        <span>⏱️ 10 min read</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div style="display:flex; gap:10px;">
                            <span style="background:#f0f0f0; padding:5px 12px; border-radius:15px; font-size:12px; color:#666;">Interview</span>
                            <span style="background:#f0f0f0; padding:5px 12px; border-radius:15px; font-size:12px; color:#666;">Chef</span>
                        </div>
                        <span style="color:#e23744; font-size:13px;">❤️ 1.8k</span>
                    </div>
                </div>
            </div>

            <!-- Blog Post 5 -->
            <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:transform 0.3s; cursor:pointer;">
                <img src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8" 
                     style="width:100%; height:250px; object-fit:cover;">
                <div style="padding:25px;">
                    <div style="color:#e23744; font-size:12px; font-weight:bold; margin-bottom:10px;">STREET FOOD</div>
                    <h3 style="color:#1c1c1c; margin:0 0 15px 0; font-size:22px; line-height:1.3;">Hidden Gems: Best Chaat Corners in Bangalore</h3>
                    <p style="color:#666; line-height:1.6; margin-bottom:15px; font-size:15px;">
                        Discover the most authentic <a href="zomato-blog-chaat.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">chaat vendors</a> in Bangalore that locals swear by but <a href="zomato-blog-hiddengems.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">tourists rarely find</a>...
                    </p>
                    <div style="display:flex; justify-content:space-between; align-items:center; color:#9c9c9c; font-size:13px; margin-bottom:15px;">
                        <span>📅 Feb 18, 2026</span>
                        <span>👤 Ravi Kumar</span>
                        <span>⏱️ 6 min read</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div style="display:flex; gap:10px;">
                            <span style="background:#f0f0f0; padding:5px 12px; border-radius:15px; font-size:12px; color:#666;">Chaat</span>
                            <span style="background:#f0f0f0; padding:5px 12px; border-radius:15px; font-size:12px; color:#666;">Bangalore</span>
                        </div>
                        <span style="color:#e23744; font-size:13px;">❤️ 1.5k</span>
                    </div>
                </div>
            </div>

            <!-- Blog Post 6 -->
            <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:transform 0.3s; cursor:pointer;">
                <img src="https://images.unsplash.com/photo-1574484284002-952d92456975" 
                     style="width:100%; height:250px; object-fit:cover;">
                <div style="padding:25px;">
                    <div style="color:#e23744; font-size:12px; font-weight:bold; margin-bottom:10px;">RESTAURANT REVIEW</div>
                    <h3 style="color:#1c1c1c; margin:0 0 15px 0; font-size:22px; line-height:1.3;">Sushi Revolution: Top Japanese Restaurants in Mumbai</h3>
                    <p style="color:#666; line-height:1.6; margin-bottom:15px; font-size:15px;">
                        Experience authentic <a href="zomato-blog-japanese.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">Japanese flavors</a> at these premium <a href="cravingo-blog-sushi.php" style="color:#e23744; text-decoration:none; font-weight:bold; border-bottom:1px solid #e23744;">sushi restaurants</a> that bring Tokyo to Mumbai...
                    </p>
                    <div style="display:flex; justify-content:space-between; align-items:center; color:#9c9c9c; font-size:13px; margin-bottom:15px;">
                        <span>📅 Feb 15, 2026</span>
                        <span>👤 Sakura Tanaka</span>
                        <span>⏱️ 8 min read</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div style="display:flex; gap:10px;">
                            <span style="background:#f0f0f0; padding:5px 12px; border-radius:15px; font-size:12px; color:#666;">Sushi</span>
                            <span style="background:#f0f0f0; padding:5px 12px; border-radius:15px; font-size:12px; color:#666;">Japanese</span>
                        </div>
                        <span style="color:#e23744; font-size:13px;">❤️ 2.2k</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Load More Button -->
        <div style="text-align:center; margin-bottom:50px;">
            <a href="  https://www.blogger.com/blog/post/edit/2153999202106937119/7346645412309301586">
                <button style="padding:15px 40px; background:white; color:#e23744; border:2px solid #e23744; cursor:pointer; font-size:16px; border-radius:8px; font-weight:bold;">
                    Load More Posts
                </button>
            </a>
        </div>

        <!-- Newsletter Subscription -->
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                    padding:60px; 
                    text-align:center; 
                    color:white; 
                    border-radius:15px; 
                    margin-bottom:50px;">
            <h2 style="font-size:40px; margin-top:0;">Subscribe to Our Food Newsletter</h2>
            <p style="font-size:20px; margin-bottom:40px;">
                Get the latest food stories, recipes, and restaurant reviews delivered to your inbox!
            </p>
            <div style="display:flex; justify-content:center; gap:15px; flex-wrap:wrap; max-width:600px; margin:auto;">
                <input type="email" placeholder="Enter your email address" 
                       style="flex:1; min-width:300px; padding:18px; border:none; border-radius:8px; font-size:16px;">
                <button style="padding:18px 40px; background:white; color:#667eea; border:none; cursor:pointer; font-size:16px; border-radius:8px; font-weight:bold;">
                    Subscribe Now
                </button>
            </div>
        </div>

        <!-- Popular Tags -->
        <div style="background:white; padding:40px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1);">
            <h3 style="color:#1c1c1c; margin-top:0; font-size:24px; text-align:center;">Popular Tags</h3>
            <div style="display:flex; flex-wrap:wrap; gap:15px; justify-content:center; margin-top:30px;">
                <span style="background:#f0f0f0; padding:10px 20px; border-radius:25px; font-size:14px; color:#666; cursor:pointer;">#StreetFood</span>
                <span style="background:#f0f0f0; padding:10px 20px; border-radius:25px; font-size:14px; color:#666; cursor:pointer;">#IndianCuisine</span>
                <span style="background:#f0f0f0; padding:10px 20px; border-radius:25px; font-size:14px; color:#666; cursor:pointer;">#FoodReview</span>
                <span style="background:#f0f0f0; padding:10px 20px; border-radius:25px; font-size:14px; color:#666; cursor:pointer;">#Recipe</span>
                <span style="background:#f0f0f0; padding:10px 20px; border-radius:25px; font-size:14px; color:#666; cursor:pointer;">#ChefInterview</span>
                <span style="background:#f0f0f0; padding:10px 20px; border-radius:25px; font-size:14px; color:#666; cursor:pointer;">#FoodCulture</span>
                <span style="background:#f0f0f0; padding:10px 20px; border-radius:25px; font-size:14px; color:#666; cursor:pointer;">#RestaurantReview</span>
                <span style="background:#f0f0f0; padding:10px 20px; border-radius:25px; font-size:14px; color:#666; cursor:pointer;">#FoodieTips</span>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div style="background:white; padding:40px 50px; margin-top:60px; text-align:center; border-top:1px solid #e8e8e8;">
        <p style="color:#9c9c9c; margin:0;">© 2026 Cravingo Food Blog. All rights reserved.</p>
    </div>

</body>
</html>