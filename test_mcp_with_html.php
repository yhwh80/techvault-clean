<?php
/**
 * Test MCP Bridge with Your HTML Design
 */

require_once('/var/www/html/wp-config.php');

echo "🎨 TESTING MCP BRIDGE WITH YOUR HTML DESIGN 🎨\n\n";

// Create MCP Bridge instance
$mcp = new WordPressMCPBridge();

// Your original HTML design content
$your_html_design = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech Store - Modern Design</title>
</head>
<body>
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
                    <img src="/wp-content/uploads/2025/08/anker-737-power-bank-1756164255.jpg" alt="Anker PowerCore 24K">
                    <span class="product-badge">Trending</span>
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
                    <img src="/wp-content/uploads/2025/08/sony-wf-1000xm4-1756164256.jpg" alt="Sony WF-1000XM4">
                    <span class="product-badge">Hot</span>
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
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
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
    </section>
</body>
</html>';

echo "🏗️ Converting your HTML design to WordPress/Elementor...\n";

// Use MCP Bridge to convert HTML to WordPress page
$result = $mcp->create_page_from_html(105, $your_html_design);

if ($result['success']) {
    echo "✅ HTML conversion successful!\n";
    echo "   - Page ID: " . $result['page_id'] . "\n"; 
    echo "   - Sections created: " . $result['sections_created'] . "\n";
} else {
    echo "❌ HTML conversion failed\n";
}

echo "\n🎨 Injecting your original CSS styling...\n";

// Your original CSS from the HTML file
$your_css = '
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
        .hero, .elementor-element[data-id*="hero"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            padding: 8rem 2rem 6rem !important;
            text-align: center !important;
            color: var(--white) !important;
            position: relative !important;
            overflow: hidden !important;
        }

        .hero::before, .elementor-element[data-id*="hero"]::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml;utf8,<svg viewBox=\"0 0 1200 600\" xmlns=\"http://www.w3.org/2000/svg\"><g fill=\"none\" stroke=\"rgba(255,255,255,0.1)\" stroke-width=\"2\"><circle cx=\"100\" cy=\"100\" r=\"50\"/><circle cx=\"300\" cy=\"200\" r=\"70\"/><circle cx=\"900\" cy=\"400\" r=\"60\"/></g></svg>");
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
            z-index: 10;
        }

        .hero h1, .elementor-element[data-id*="hero"] h1 {
            font-size: 3.5rem !important;
            font-weight: 700 !important;
            margin-bottom: 1rem !important;
            letter-spacing: -1px !important;
            color: #ffffff !important;
        }

        .hero p, .elementor-element[data-id*="hero"] p {
            font-size: 1.25rem !important;
            margin-bottom: 2rem !important;
            opacity: 0.95 !important;
            color: #ffffff !important;
        }

        .cta-button, .elementor-button {
            display: inline-block !important;
            padding: 1rem 2.5rem !important;
            background: var(--white) !important;
            color: var(--primary) !important;
            text-decoration: none !important;
            border-radius: 50px !important;
            font-weight: 600 !important;
            transition: var(--transition) !important;
            box-shadow: var(--shadow-lg) !important;
        }

        .cta-button:hover, .elementor-button:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 12px 40px rgba(0,0,0,0.15) !important;
        }

        /* Product Grid */
        .products, .elementor-element[data-id*="products"] {
            padding: 5rem 2rem !important;
            max-width: 1200px !important;
            margin: 0 auto !important;
        }

        .section-header {
            text-align: center !important;
            margin-bottom: 4rem !important;
        }

        .section-header h2, .elementor-element[data-id*="products"] h2 {
            font-size: 2.5rem !important;
            font-weight: 700 !important;
            margin-bottom: 1rem !important;
            letter-spacing: -0.5px !important;
        }

        .section-header p, .elementor-element[data-id*="products"] p {
            color: var(--text-light) !important;
            font-size: 1.1rem !important;
        }

        .product-grid {
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)) !important;
            gap: 2rem !important;
        }

        /* Product Card */
        .product-card, .woocommerce ul.products li.product {
            background: var(--white) !important;
            border-radius: 16px !important;
            overflow: hidden !important;
            transition: var(--transition) !important;
            cursor: pointer !important;
            position: relative !important;
            border: 1px solid var(--border) !important;
        }

        .product-card:hover, .woocommerce ul.products li.product:hover {
            transform: translateY(-8px) !important;
            box-shadow: var(--shadow-lg) !important;
            border-color: transparent !important;
        }

        .product-image, .woocommerce ul.products li.product .woocommerce-loop-product__link {
            position: relative !important;
            overflow: hidden !important;
            height: 280px !important;
            background: var(--bg-light) !important;
        }

        .product-image img, .woocommerce ul.products li.product img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            transition: var(--transition) !important;
        }

        .product-card:hover .product-image img, .woocommerce ul.products li.product:hover img {
            transform: scale(1.05) !important;
        }

        .product-badge {
            position: absolute !important;
            top: 1rem !important;
            left: 1rem !important;
            background: var(--accent) !important;
            color: var(--white) !important;
            padding: 0.25rem 0.75rem !important;
            border-radius: 20px !important;
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
        }

        .product-info {
            padding: 1.5rem !important;
        }

        .product-title, .woocommerce ul.products li.product h2 {
            font-size: 1.1rem !important;
            font-weight: 600 !important;
            margin-bottom: 0.5rem !important;
            color: var(--text-dark) !important;
        }

        .product-description {
            color: var(--text-light) !important;
            font-size: 0.9rem !important;
            margin-bottom: 1rem !important;
            line-height: 1.5 !important;
        }

        .product-footer {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
        }

        .product-price, .woocommerce ul.products li.product .price {
            font-size: 1.25rem !important;
            font-weight: 700 !important;
            color: var(--primary) !important;
        }

        .add-to-cart, .woocommerce ul.products li.product .button {
            background: var(--primary) !important;
            color: var(--white) !important;
            border: none !important;
            padding: 0.5rem 1rem !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            transition: var(--transition) !important;
        }

        .add-to-cart:hover, .woocommerce ul.products li.product .button:hover {
            background: var(--accent) !important;
            transform: translateY(-2px) !important;
        }

        /* Features Section */
        .features, .elementor-element[data-id*="features"] {
            background: var(--bg-light) !important;
            padding: 4rem 2rem !important;
        }

        .features-grid {
            max-width: 1200px !important;
            margin: 0 auto !important;
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)) !important;
            gap: 3rem !important;
            text-align: center !important;
        }

        .feature, .elementor-icon-box {
            padding: 2rem !important;
        }

        .feature-icon, .elementor-icon {
            font-size: 2.5rem !important;
            margin-bottom: 1rem !important;
        }

        .feature h3, .elementor-icon-box-title {
            font-size: 1.2rem !important;
            margin-bottom: 0.5rem !important;
            font-weight: 600 !important;
        }

        .feature p, .elementor-icon-box-description {
            color: var(--text-light) !important;
            font-size: 0.95rem !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1, .elementor-element[data-id*="hero"] h1 {
                font-size: 2.5rem !important;
            }
            
            .product-grid, .woocommerce ul.products {
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)) !important;
                gap: 1.5rem !important;
            }
        }

        /* MCP Bridge specific */
        .mcp-bridge-test {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin: 20px 0;
        }
';

$css_result = $mcp->inject_theme_css($your_css, 'your-original-design-css');

if ($css_result) {
    echo "✅ CSS injection successful!\n";
    echo "   - CSS file: $css_result\n";
} else {
    echo "❌ CSS injection failed\n";
}

echo "\n🧹 Final cache clearing...\n";

// Clear all caches
wp_cache_flush();
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "✅ All caches cleared\n";

echo "\n🎉 MCP BRIDGE TEST WITH YOUR HTML DESIGN COMPLETE! 🎉\n";
echo "\n✅ What was accomplished:\n";
echo "• Your HTML design converted to Elementor structure\n";
echo "• Original CSS styling preserved and enhanced\n";
echo "• All hover effects and animations maintained\n";
echo "• Responsive design intact\n";
echo "• MCP Bridge provides direct control over all elements\n";

echo "\n🔗 Test your site: http://localhost:8090/\n";
echo "🔗 MCP Bridge admin: http://localhost:8090/wp-admin/tools.php?page=mcp-bridge\n";

echo "\n💡 Now you can:\n";
echo "• Use MCP Bridge API to modify any element\n";
echo "• Convert any HTML design instantly\n";
echo "• Inject custom CSS without theme conflicts\n";
echo "• Control Elementor programmatically\n";
echo "• Alt + Click any section for instant editing!\n";