<?php
require_once('/var/www/html/wp-config.php');

echo "🔒 Removing AI discovery details from homepage...\n";

// Create customer-facing homepage without revealing AI methods
$professional_homepage = '
<div style="text-align: center; padding: 60px 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-bottom: 40px;">
    <h1 style="font-size: 4em; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Trending Tech Store</h1>
    <p style="font-size: 1.4em; margin-bottom: 25px; opacity: 0.95;">Discover the Latest Technology Products • Best Prices • Fast Shipping</p>
    <a href="/?pagename=products" style="background: #ff6b6b; color: white; padding: 18px 40px; text-decoration: none; border-radius: 30px; font-size: 1.3em; display: inline-block; box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: all 0.3s ease; text-transform: uppercase; font-weight: bold;">🛍️ Shop Now</a>
</div>

<div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
    <div style="text-align: center; margin-bottom: 50px;">
        <h2 style="color: #333; font-size: 3em; margin-bottom: 20px;">Why Choose Our Store?</h2>
        <p style="color: #666; font-size: 1.3em; max-width: 800px; margin: 0 auto; line-height: 1.6;">We curate the best technology products at competitive prices with fast, reliable shipping.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 60px;">
        <div style="background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); text-align: center; border-top: 4px solid #4facfe;">
            <div style="background: #4facfe; color: white; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; font-size: 2em;">⚡</div>
            <h3 style="color: #333; margin-bottom: 20px; font-size: 1.4em;">Premium Quality</h3>
            <p style="color: #666; line-height: 1.7;">Only the highest quality products from trusted manufacturers make it to our store.</p>
        </div>
        <div style="background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); text-align: center; border-top: 4px solid #43e97b;">
            <div style="background: #43e97b; color: white; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; font-size: 2em;">🚚</div>
            <h3 style="color: #333; margin-bottom: 20px; font-size: 1.4em;">Fast Shipping</h3>
            <p style="color: #666; line-height: 1.7;">Get your tech products delivered quickly with our reliable shipping partners worldwide.</p>
        </div>
        <div style="background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); text-align: center; border-top: 4px solid #fa709a;">
            <div style="background: #fa709a; color: white; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; font-size: 2em;">💰</div>
            <h3 style="color: #333; margin-bottom: 20px; font-size: 1.4em;">Best Prices</h3>
            <p style="color: #666; line-height: 1.7;">Competitive pricing on all products with regular sales and exclusive member discounts.</p>
        </div>
    </div>

    <div style="text-align: center; padding: 50px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 20px; margin-bottom: 50px; color: white;">
        <h2 style="margin-bottom: 30px; font-size: 2.5em;">🔥 Featured Products</h2>
        <p style="font-size: 1.2em; opacity: 0.95; margin-bottom: 40px;">Check out our most popular tech products</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; margin-top: 40px;">';

// Add product cards without revealing AI discovery
$latest_products = wc_get_products(['limit' => 4, 'orderby' => 'date', 'order' => 'DESC']);
foreach ($latest_products as $product) {
    $professional_homepage .= '
        <div style="background: rgba(255,255,255,0.95); border-radius: 15px; padding: 25px; text-align: center; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
            <div style="background: linear-gradient(45deg, #667eea, #764ba2); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.5em;">📱</div>
            <h4 style="color: #333; margin-bottom: 15px; font-size: 1.2em;">' . $product->get_name() . '</h4>
            <p style="color: #666; font-size: 0.95em; margin-bottom: 20px;">' . substr(strip_tags($product->get_short_description()), 0, 80) . '...</p>
            <div style="font-size: 1.4em; font-weight: bold; color: #f5576c; margin-bottom: 20px;">$' . $product->get_price() . '</div>
            <a href="/?product=' . $product->get_slug() . '" style="background: #667eea; color: white; padding: 12px 24px; text-decoration: none; border-radius: 25px; font-weight: bold; font-size: 0.95em;">View Details →</a>
        </div>';
}

$professional_homepage .= '
        </div>
        <div style="margin-top: 50px;">
            <a href="/?pagename=products" style="background: rgba(255,255,255,0.9); color: #f5576c; padding: 18px 35px; text-decoration: none; border-radius: 30px; font-size: 1.2em; font-weight: bold; box-shadow: 0 8px 25px rgba(0,0,0,0.2);">Shop All Products →</a>
        </div>
    </div>
    
    <div style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 15px;">
        <h2 style="color: #333; margin-bottom: 20px;">🎯 Why Customers Love Us</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-top: 30px;">
            <div style="text-align: center;">
                <div style="font-size: 2.5em; color: #4facfe; margin-bottom: 10px;">⭐⭐⭐⭐⭐</div>
                <p style="color: #666;">Excellent customer reviews</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 2.5em; color: #43e97b; margin-bottom: 10px;">🔒</div>
                <p style="color: #666;">Secure payment processing</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 2.5em; color: #fa709a; margin-bottom: 10px;">📞</div>
                <p style="color: #666;">24/7 customer support</p>
            </div>
        </div>
    </div>
</div>';

wp_update_post([
    'ID' => 5,
    'post_content' => $professional_homepage
]);

echo "✅ Homepage updated - AI discovery details removed\n";
echo "🔒 Customer-facing homepage now looks like normal store\n";
?>
