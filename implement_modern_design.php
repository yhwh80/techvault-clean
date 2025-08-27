<?php
require_once('/var/www/html/wp-config.php');

echo "🎨 Implementing modern professional design...\n";

// Modern store page with professional design
$modern_store = '
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

:root {
    --primary: #000;
    --accent: #ff6b6b;
    --text-dark: #222;
    --text-light: #666;
    --bg-light: #f8f8f8;
    --border: #e0e0e0;
    --white: #fff;
    --shadow-sm: 0 2px 8px rgba(0,0,0,0.06);
    --shadow-md: 0 4px 16px rgba(0,0,0,0.08);
    --shadow-lg: 0 8px 32px rgba(0,0,0,0.12);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.modern-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 6rem 2rem 4rem;
    text-align: center;
    color: var(--white);
    margin: -20px -20px 60px -20px;
    position: relative;
    overflow: hidden;
}

.modern-hero::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 0%, transparent 50%);
}

.hero-content {
    position: relative;
    max-width: 800px;
    margin: 0 auto;
}

.modern-hero h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1rem;
    letter-spacing: -1px;
    text-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

.modern-hero p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    opacity: 0.95;
}

.cta-button {
    display: inline-block;
    padding: 1rem 2.5rem;
    background: var(--white);
    color: var(--primary);
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    transition: var(--transition);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.cta-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.3);
    text-decoration: none;
    color: var(--primary);
}

.section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.section-header h2 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: var(--text-dark);
    letter-spacing: -0.5px;
}

.section-header p {
    color: var(--text-light);
    font-size: 1.1rem;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
    padding: 0 1rem;
    margin-bottom: 60px;
}

.product-card {
    background: var(--white);
    border-radius: 16px;
    overflow: hidden;
    transition: var(--transition);
    cursor: pointer;
    position: relative;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-lg);
    border-color: transparent;
}

.product-image {
    position: relative;
    overflow: hidden;
    height: 280px;
    background: var(--bg-light);
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.product-card:hover .product-image img {
    transform: scale(1.08);
}

.product-badge {
    position: absolute;
    top: 1rem;
    left: 1rem;
    background: var(--accent);
    color: var(--white);
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    z-index: 1;
}

.quick-view {
    position: absolute;
    bottom: 1rem;
    left: 50%;
    transform: translateX(-50%) translateY(60px);
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    padding: 0.6rem 1.2rem;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.85rem;
    opacity: 0;
    transition: var(--transition);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    color: var(--text-dark);
    text-decoration: none;
}

.product-card:hover .quick-view {
    transform: translateX(-50%) translateY(0);
    opacity: 1;
}

.product-info {
    padding: 1.5rem;
}

.product-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: var(--text-dark);
    line-height: 1.3;
}

.product-description {
    color: var(--text-light);
    font-size: 0.9rem;
    margin-bottom: 1rem;
    line-height: 1.5;
}

.product-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.product-price {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--primary);
}

.add-to-cart {
    background: var(--primary);
    color: var(--white);
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
    display: inline-block;
}

.add-to-cart:hover {
    background: var(--accent);
    transform: translateY(-2px);
    color: var(--white);
    text-decoration: none;
}

.features-section {
    background: var(--bg-light);
    padding: 4rem 2rem;
    margin: 0 -20px -20px -20px;
}

.features-grid {
    max-width: 1000px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 2rem;
    text-align: center;
}

.feature {
    padding: 1.5rem;
}

.feature-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.feature h3 {
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--text-dark);
}

.feature p {
    color: var(--text-light);
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .modern-hero h1 { font-size: 2rem; }
    .product-grid { grid-template-columns: 1fr; }
}
</style>

<div class="modern-hero">
    <div class="hero-content">
        <h1>Premium Tech Products</h1>
        <p>Discover cutting-edge technology curated by AI for modern lifestyles</p>
        <a href="#products" class="cta-button">Shop Collection</a>
    </div>
</div>

<div class="section-header">
    <h2>Featured Products</h2>
    <p>Handpicked technology essentials for the modern world</p>
</div>

<div class="product-grid" id="products">';

// Get products and display with modern design
$products = wc_get_products(['limit' => -1, 'orderby' => 'date', 'order' => 'DESC']);
$badges = ['Trending', 'Hot', 'New', 'Essential'];
$i = 0;

foreach ($products as $product) {
    $image_url = get_the_post_thumbnail_url($product->get_id(), 'medium');
    if (!$image_url) {
        $image_url = '/wp-content/uploads/woocommerce-placeholder.webp';
    }
    
    $badge = $badges[$i % 4];
    $product_link = get_permalink($product->get_id());
    
    $modern_store .= '
    <div class="product-card">
        <div class="product-image">
            <img src="' . esc_url($image_url) . '" alt="' . esc_attr($product->get_name()) . '">
            <span class="product-badge">' . $badge . '</span>
            <a href="' . $product_link . '" class="quick-view">Quick View</a>
        </div>
        <div class="product-info">
            <h3 class="product-title">' . $product->get_name() . '</h3>
            <p class="product-description">' . wp_trim_words($product->get_short_description(), 12) . '</p>
            <div class="product-footer">
                <span class="product-price">$' . $product->get_price() . '</span>
                <a href="' . $product_link . '" class="add-to-cart">Add to Cart</a>
            </div>
        </div>
    </div>';
    
    $i++;
}

$modern_store .= '</div>

<div class="features-section">
    <div class="features-grid">
        <div class="feature">
            <div class="feature-icon">⚡</div>
            <h3>Fast Delivery</h3>
            <p>2-day shipping on all orders</p>
        </div>
        <div class="feature">
            <div class="feature-icon">🔒</div>
            <h3>Secure Payment</h3>
            <p>SSL encrypted checkout</p>
        </div>
        <div class="feature">
            <div class="feature-icon">⭐</div>
            <h3>Premium Quality</h3>
            <p>Carefully selected products</p>
        </div>
        <div class="feature">
            <div class="feature-icon">💝</div>
            <h3>Best Prices</h3>
            <p>Competitive market pricing</p>
        </div>
    </div>
</div>

<script>
// Add smooth animations
document.addEventListener("DOMContentLoaded", function() {
    // Fade in animation
    const cards = document.querySelectorAll(".product-card");
    cards.forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transform = "translateY(20px)";
        setTimeout(() => {
            card.style.transition = "all 0.5s ease";
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
        }, index * 100);
    });
    
    // Add to cart interaction
    document.querySelectorAll(".add-to-cart").forEach(button => {
        button.addEventListener("click", function(e) {
            if (this.getAttribute("href") === "#") {
                e.preventDefault();
                const originalText = this.textContent;
                this.textContent = "✓ Added";
                this.style.background = "#4CAF50";
                setTimeout(() => {
                    this.textContent = originalText;
                    this.style.background = "";
                }, 2000);
            }
        });
    });
});
</script>';

// Update store page
wp_update_post([
    'ID' => 77,
    'post_content' => $modern_store
]);

echo "✅ Modern professional design implemented!\n";

// Also update homepage with modern design
$modern_homepage = '
<style>
.home-hero {
    background: linear-gradient(135deg, #000 0%, #333 100%);
    padding: 8rem 2rem 6rem;
    text-align: center;
    color: #fff;
    margin: -20px -20px 60px -20px;
}

.home-hero h1 {
    font-size: 4rem;
    font-weight: 700;
    margin-bottom: 1rem;
    letter-spacing: -2px;
}

.home-hero p {
    font-size: 1.3rem;
    margin-bottom: 2rem;
    opacity: 0.9;
}

.hero-cta {
    display: inline-block;
    padding: 1.2rem 3rem;
    background: #ff6b6b;
    color: #fff;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(255,107,107,0.3);
}

.hero-cta:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(255,107,107,0.4);
    text-decoration: none;
    color: #fff;
}

.home-products {
    padding: 4rem 2rem;
    text-align: center;
}

.home-products h2 {
    font-size: 3rem;
    margin-bottom: 3rem;
    color: #222;
    letter-spacing: -1px;
}

@media (max-width: 768px) {
    .home-hero h1 { font-size: 2.5rem; }
}
</style>

<div class="home-hero">
    <h1>Next-Gen Tech Store</h1>
    <p>AI-Powered Product Discovery • Real Amazon Products • Instant Delivery</p>
    <a href="/?page_id=77" class="hero-cta">Explore Products →</a>
</div>

<div class="home-products">
    <h2>Shop Our Collection</h2>
    <p style="font-size: 1.2rem; color: #666; margin-bottom: 2rem;">Premium technology products with real product images</p>
    <a href="/?page_id=77" style="display: inline-block; padding: 1rem 2rem; background: #000; color: #fff; text-decoration: none; border-radius: 8px; font-weight: 600;">View All Products</a>
</div>';

wp_update_post([
    'ID' => 5,
    'post_content' => $modern_homepage
]);

echo "✅ Homepage updated with modern design!\n";
echo "🎨 Professional design complete!\n";
echo "🌐 Check store: http://localhost:8090/?page_id=77\n";
?>
