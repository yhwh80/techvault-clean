<?php
/**
 * Create Simple Page Without Elementor
 */

require_once('/var/www/html/wp-config.php');

echo "🎨 CREATING SIMPLE PAGE WITH DIRECT HTML 🎨\n\n";

// Read the modern design HTML content
$html_content = file_get_contents('/var/www/html/modern_design.html');

// Extract just the body content and inline CSS
$modern_page_content = '
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background: var(--white);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 8rem 2rem 6rem;
            text-align: center;
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            letter-spacing: -1px;
        }

        .hero p {
            font-size: 1.25rem;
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
            box-shadow: var(--shadow-lg);
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }

        /* Product Grid */
        .products {
            padding: 5rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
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
        }

        /* Product Card */
        .product-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            transition: var(--transition);
            cursor: pointer;
            position: relative;
            border: 1px solid var(--border);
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
            transform: scale(1.05);
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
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
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
        }

        .add-to-cart {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .add-to-cart:hover {
            background: var(--accent);
            transform: translateY(-2px);
        }
</style>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Premium Tech Products</h1>
        <p>Discover cutting-edge technology curated by AI for modern lifestyles</p>
        <a href="#products" class="cta-button">Shop Collection</a>
    </div>
</section>

<!-- Products Section -->
<section class="products" id="products">
    <div class="section-header">
        <h2>Featured Products</h2>
        <p>Handpicked technology essentials for the modern world</p>
    </div>
    
    <div class="product-grid">
        <!-- Product Card 1 -->
        <div class="product-card">
            <div class="product-image">
                <img src="' . site_url() . '/wp-content/uploads/2025/08/anker-737-power-bank-1756164255.jpg" alt="Anker PowerCore 24K">
            </div>
            <div class="product-info">
                <h3 class="product-title">Anker PowerCore 24K</h3>
                <p class="product-description">Ultra-high capacity portable charger with fast charging technology</p>
                <div class="product-footer">
                    <span class="product-price">$89.99</span>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Product Card 2 -->
        <div class="product-card">
            <div class="product-image">
                <img src="' . site_url() . '/wp-content/uploads/2025/08/sony-wf-1000xm4-1756164256.jpg" alt="Sony WF-1000XM4">
            </div>
            <div class="product-info">
                <h3 class="product-title">Sony WF-1000XM4</h3>
                <p class="product-description">Industry-leading noise canceling truly wireless earbuds</p>
                <div class="product-footer">
                    <span class="product-price">$279.99</span>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Product Card 3 -->
        <div class="product-card">
            <div class="product-image">
                <img src="' . site_url() . '/wp-content/uploads/2025/08/ugreen-10-in-1-usb-hub-1756164256.jpg" alt="UGREEN 10-in-1 USB Hub">
            </div>
            <div class="product-info">
                <h3 class="product-title">UGREEN 10-in-1 USB Hub</h3>
                <p class="product-description">Complete connectivity solution for modern laptops and devices</p>
                <div class="product-footer">
                    <span class="product-price">$69.99</span>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Product Card 4 -->
        <div class="product-card">
            <div class="product-image">
                <img src="' . site_url() . '/wp-content/uploads/2025/08/belkin-3-in-1-charger-1756164256.jpg" alt="Belkin 3-in-1 Wireless Charger">
            </div>
            <div class="product-info">
                <h3 class="product-title">Belkin 3-in-1 Wireless Charger</h3>
                <p class="product-description">Charge iPhone, AirPods, and Apple Watch simultaneously</p>
                <div class="product-footer">
                    <span class="product-price">$149.99</span>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Add to cart animation
document.querySelectorAll(".add-to-cart").forEach(button => {
    button.addEventListener("click", function(e) {
        e.preventDefault();
        this.textContent = "✓ Added";
        this.style.background = "#4CAF50";
        setTimeout(() => {
            this.textContent = "Add to Cart";
            this.style.background = "";
        }, 2000);
    });
});
</script>
';

// Remove Elementor entirely and use direct HTML content
delete_post_meta(105, '_elementor_data');
delete_post_meta(105, '_elementor_edit_mode');
delete_post_meta(105, '_elementor_template_type');
delete_post_meta(105, '_elementor_version');

// Update the page with direct HTML content
wp_update_post([
    'ID' => 105,
    'post_content' => $modern_page_content
]);

echo "✅ Created simple HTML page with modern design\n";

// Switch to a clean theme
switch_theme('twentytwentyfour');
echo "✅ Using Twenty Twenty-Four theme\n";

// Clear all caches
wp_cache_flush();

echo "\n🎉 SIMPLE MODERN PAGE CREATED! 🎉\n";
echo "✅ Direct HTML with modern design applied\n";
echo "✅ Using existing product images\n";
echo "✅ All styling inline for reliability\n";
echo "🔗 Check: http://localhost:8090/\n";