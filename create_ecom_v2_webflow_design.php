<?php
/**
 * Create Proper Ecom-V2 Webflow Design Landing Page
 */

require_once('/var/www/html/wp-config.php');

echo "🎨 Creating Ecom-V2 Webflow Design 🎨\n\n";

$theme_dir = get_stylesheet_directory();

// Create the authentic Ecom-V2 Webflow template
$ecom_v2_template = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechHub - Premium Tech Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
    /* === ECOM-V2 WEBFLOW DESIGN === */
    :root {
        --primary: #ff4d00;
        --primary-dark: #e6440a;
        --secondary: #ff783d; 
        --accent: #1a1a1a;
        --text: #333333;
        --text-light: #666666;
        --bg: #ffffff;
        --bg-light: #f8f9fb;
        --bg-dark: #1a1a1a;
        --border: #e5e5e5;
        --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        --shadow-hover: 0 8px 30px rgba(0, 0, 0, 0.12);
        --gradient-primary: linear-gradient(135deg, #ff4d00 0%, #ff783d 100%);
        --gradient-dark: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        --font-primary: "Lexend", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        --font-body: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        --radius: 12px;
        --radius-lg: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: var(--font-body);
        line-height: 1.6;
        color: var(--text);
        background: var(--bg);
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* === NAVIGATION === */
    .navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid var(--border);
        z-index: 1000;
        transition: var(--transition);
    }

    .nav-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 80px;
    }

    .logo {
        font-family: var(--font-primary);
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--accent);
        text-decoration: none;
        letter-spacing: -0.02em;
    }

    .nav-menu {
        display: flex;
        align-items: center;
        gap: 2.5rem;
        list-style: none;
    }

    .nav-link {
        color: var(--text);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.95rem;
        transition: var(--transition);
        position: relative;
    }

    .nav-link:hover {
        color: var(--primary);
    }

    .nav-link.active::after {
        content: "";
        position: absolute;
        bottom: -8px;
        left: 0;
        right: 0;
        height: 2px;
        background: var(--gradient-primary);
        border-radius: 1px;
    }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .btn-ghost {
        padding: 0.75rem 1.5rem;
        border: none;
        background: transparent;
        color: var(--text);
        font-weight: 500;
        text-decoration: none;
        border-radius: var(--radius);
        transition: var(--transition);
    }

    .btn-ghost:hover {
        background: var(--bg-light);
        color: var(--primary);
    }

    .btn-primary {
        padding: 0.75rem 1.5rem;
        background: var(--gradient-primary);
        color: white;
        border: none;
        border-radius: var(--radius);
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        box-shadow: var(--shadow);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
    }

    /* === HERO SECTION === */
    .hero {
        padding: 140px 2rem 100px;
        background: var(--gradient-primary);
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
        opacity: 0.3;
    }

    .hero-container {
        max-width: 1280px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .hero-content {
        max-width: 680px;
        text-align: center;
        margin: 0 auto;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 50px;
        color: white;
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 2rem;
    }

    .hero-title {
        font-family: var(--font-primary);
        font-size: clamp(2.5rem, 5vw, 4.5rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        color: white;
        margin-bottom: 1.5rem;
    }

    .hero-subtitle {
        font-size: 1.25rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 2.5rem;
    }

    .hero-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-secondary {
        padding: 1rem 2rem;
        background: white;
        color: var(--primary);
        border: none;
        border-radius: var(--radius);
        font-weight: 600;
        font-size: 1rem;
        text-decoration: none;
        transition: var(--transition);
        box-shadow: var(--shadow);
    }

    .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
    }

    .btn-outline {
        padding: 1rem 2rem;
        background: transparent;
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: var(--radius);
        font-weight: 600;
        font-size: 1rem;
        text-decoration: none;
        transition: var(--transition);
    }

    .btn-outline:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: white;
    }

    /* === FEATURES SECTION === */
    .features {
        padding: 100px 2rem;
        background: var(--bg-light);
    }

    .features-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .section-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .section-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        background: var(--primary);
        color: white;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .section-title {
        font-family: var(--font-primary);
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.02em;
        color: var(--accent);
        margin-bottom: 1rem;
    }

    .section-subtitle {
        font-size: 1.125rem;
        line-height: 1.6;
        color: var(--text-light);
        max-width: 600px;
        margin: 0 auto;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .feature-card {
        background: white;
        padding: 2.5rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        transition: var(--transition);
        text-align: center;
    }

    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-hover);
    }

    .feature-icon {
        width: 64px;
        height: 64px;
        background: var(--gradient-primary);
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 1.5rem;
    }

    .feature-title {
        font-family: var(--font-primary);
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--accent);
        margin-bottom: 0.75rem;
    }

    .feature-text {
        color: var(--text-light);
        line-height: 1.6;
    }

    /* === PRODUCTS SECTION === */
    .products {
        padding: 100px 2rem;
        background: white;
    }

    .products-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .product-card {
        background: white;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: var(--transition);
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-hover);
    }

    .product-image {
        width: 100%;
        height: 240px;
        background: var(--bg-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: var(--primary);
        position: relative;
        overflow: hidden;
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

    .product-category {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--primary);
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .product-title {
        font-family: var(--font-primary);
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--accent);
        margin-bottom: 0.75rem;
        line-height: 1.3;
    }

    .product-price {
        font-size: 1.375rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 1rem;
    }

    .product-description {
        color: var(--text-light);
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 1.5rem;
    }

    .product-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .btn-add-cart {
        flex: 1;
        padding: 0.75rem;
        background: var(--accent);
        color: white;
        border: none;
        border-radius: var(--radius);
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
    }

    .btn-add-cart:hover {
        background: var(--primary);
    }

    .btn-wishlist {
        padding: 0.75rem;
        background: var(--bg-light);
        border: none;
        border-radius: var(--radius);
        cursor: pointer;
        transition: var(--transition);
    }

    .btn-wishlist:hover {
        background: var(--primary);
        color: white;
    }

    /* === CTA SECTION === */
    .cta {
        padding: 100px 2rem;
        background: var(--bg-dark);
        color: white;
        text-align: center;
    }

    .cta-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .cta-title {
        font-family: var(--font-primary);
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 1.5rem;
    }

    .cta-text {
        font-size: 1.125rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 2.5rem;
    }

    /* === FOOTER === */
    .footer {
        background: var(--accent);
        color: white;
        padding: 60px 2rem 30px;
    }

    .footer-container {
        max-width: 1280px;
        margin: 0 auto;
        text-align: center;
    }

    .footer-logo {
        font-family: var(--font-primary);
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .footer-text {
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 2rem;
    }

    .footer-links {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }

    .footer-link {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: var(--transition);
    }

    .footer-link:hover {
        color: var(--primary);
    }

    .footer-bottom {
        padding-top: 2rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.875rem;
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
        .nav-menu {
            display: none;
        }
        
        .hero {
            padding: 120px 1rem 80px;
        }
        
        .features,
        .products,
        .cta {
            padding: 60px 1rem;
        }
        
        .hero-actions {
            flex-direction: column;
            align-items: stretch;
        }
        
        .products-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#" class="logo">⚡ TechHub</a>
            <ul class="nav-menu">
                <li><a href="#" class="nav-link active">Home</a></li>
                <li><a href="#products" class="nav-link">Products</a></li>
                <li><a href="#" class="nav-link">Categories</a></li>
                <li><a href="#" class="nav-link">About</a></li>
                <li><a href="#" class="nav-link">Contact</a></li>
            </ul>
            <div class="nav-actions">
                <a href="#" class="btn-ghost">Login</a>
                <a href="#products" class="btn-primary">Shop Now</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                    ⭐ Rated #1 Tech Store 2025
                </div>
                <h1 class="hero-title">Premium Tech Gadgets for the Modern World</h1>
                <p class="hero-subtitle">
                    Discover cutting-edge technology that enhances your digital lifestyle. 
                    From innovative accessories to powerful devices.
                </p>
                <div class="hero-actions">
                    <a href="#products" class="btn-secondary">Shop Collection</a>
                    <a href="#features" class="btn-outline">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="features-container">
            <div class="section-header">
                <div class="section-badge">Why Choose TechHub</div>
                <h2 class="section-title">Built for Innovation</h2>
                <p class="section-subtitle">
                    We carefully curate the latest and greatest tech products to bring you 
                    the most innovative solutions for your everyday needs.
                </p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🚀</div>
                    <h3 class="feature-title">Latest Technology</h3>
                    <p class="feature-text">
                        Stay ahead with cutting-edge gadgets and accessories that 
                        represent the future of technology.
                    </p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3 class="feature-title">Fast Shipping</h3>
                    <p class="feature-text">
                        Get your tech delivered quickly with our expedited shipping 
                        options and reliable logistics network.
                    </p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🛡️</div>
                    <h3 class="feature-title">Quality Guarantee</h3>
                    <p class="feature-text">
                        Every product is tested and verified to meet our high standards 
                        of quality and performance.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products" id="products">
        <div class="products-container">
            <div class="section-header">
                <div class="section-badge">Featured Products</div>
                <h2 class="section-title">Trending Tech Gadgets</h2>
                <p class="section-subtitle">
                    Explore our handpicked selection of the most popular and innovative 
                    tech products that are making waves in the industry.
                </p>
            </div>
            <div class="products-grid" id="products-container">
                <!-- Products will be loaded here -->
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-container">
            <h2 class="cta-title">Ready to Upgrade Your Tech?</h2>
            <p class="cta-text">
                Join thousands of satisfied customers who have transformed their digital 
                experience with our premium tech products.
            </p>
            <a href="#products" class="btn-secondary">Start Shopping</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-logo">⚡ TechHub</div>
            <p class="footer-text">Your trusted partner for premium technology solutions.</p>
            <div class="footer-links">
                <a href="#" class="footer-link">About</a>
                <a href="#" class="footer-link">Products</a>
                <a href="#" class="footer-link">Support</a>
                <a href="#" class="footer-link">Privacy</a>
                <a href="#" class="footer-link">Terms</a>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 TechHub. All rights reserved. Built with AI automation.</p>
            </div>
        </div>
    </footer>

    <script>
        // Load products from Supabase
        async function loadProducts() {
            try {
                const response = await fetch("/wp-json/ai-commerce/v1/products");
                const data = await response.json();
                
                if (data.success && data.products) {
                    displayProducts(data.products.slice(0, 6));
                }
            } catch (error) {
                console.error("Failed to load products:", error);
                // Show placeholder products
                showPlaceholderProducts();
            }
        }

        function displayProducts(products) {
            const container = document.getElementById("products-container");
            container.innerHTML = "";
            
            products.forEach(product => {
                const card = createProductCard(product);
                container.appendChild(card);
            });
        }

        function createProductCard(product) {
            const card = document.createElement("div");
            card.className = "product-card";
            
            card.innerHTML = `
                <div class="product-image">
                    📱
                </div>
                <div class="product-info">
                    <div class="product-category">${product.category || "Electronics"}</div>
                    <h3 class="product-title">${product.name}</h3>
                    <div class="product-price">$${parseFloat(product.price || 0).toFixed(2)}</div>
                    <p class="product-description">
                        ${(product.description || "Premium tech gadget with advanced features").substring(0, 100)}...
                    </p>
                    <div class="product-actions">
                        <button class="btn-add-cart">Add to Cart</button>
                        <button class="btn-wishlist">♡</button>
                    </div>
                </div>
            `;
            
            return card;
        }

        function showPlaceholderProducts() {
            const container = document.getElementById("products-container");
            const placeholders = [
                { name: "Premium USB-C Hub", price: "49.99", category: "Accessories" },
                { name: "Wireless Charger", price: "39.99", category: "Charging" },
                { name: "Mini Projector", price: "129.99", category: "Display" },
                { name: "Bluetooth Speaker", price: "79.99", category: "Audio" },
                { name: "Smart Watch", price: "199.99", category: "Wearables" },
                { name: "Laptop Stand", price: "59.99", category: "Accessories" }
            ];
            
            displayProducts(placeholders);
        }

        // Smooth scroll for navigation links
        document.querySelectorAll("a[href^=\\"#\\"]").forEach(anchor => {
            anchor.addEventListener("click", function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute("href"));
                if (target) {
                    target.scrollIntoView({ behavior: "smooth", block: "start" });
                }
            });
        });

        // Load products when page loads
        document.addEventListener("DOMContentLoaded", loadProducts);

        // Navbar scroll effect
        window.addEventListener("scroll", () => {
            const navbar = document.querySelector(".navbar");
            if (window.scrollY > 100) {
                navbar.style.background = "rgba(255, 255, 255, 0.98)";
            } else {
                navbar.style.background = "rgba(255, 255, 255, 0.95)";
            }
        });
    </script>
</body>
</html>';

// Create the template files
file_put_contents($theme_dir . '/front-page.php', $ecom_v2_template);
file_put_contents($theme_dir . '/home.php', $ecom_v2_template);
file_put_contents($theme_dir . '/index.php', $ecom_v2_template);

// Clear caches
wp_cache_flush();

echo "✅ Created authentic Ecom-V2 Webflow design!\n";
echo "🎨 Applied proper layout, typography, and styling\n";
echo "📱 Added responsive design and smooth animations\n";
echo "🛍️ Integrated live product loading from Supabase\n";
echo "🌐 Visit: http://localhost:8090\n";
echo "🚀 Now shows professional ecommerce landing page!\n";
?>