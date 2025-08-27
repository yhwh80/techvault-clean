<?php
/**
 * Create Authentic Ecom-V2 Webflow Landing Page
 */

require_once('/var/www/html/wp-config.php');

echo "🎨 Creating Authentic Ecom-V2 Webflow Landing Page 🎨\n\n";

$theme_dir = get_stylesheet_directory();

// Create the authentic Ecom-V2 template based on the original Webflow HTML
$authentic_ecom_v2 = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TechHub - Premium Tech Store</title>
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
    :root {
        --primary: #ff4d00;
        --primary-hover: #ff783d;
        --neutral-primary: #fff;
        --neutral-inverse: #000;
        --neutral-secondary: #f8f9fb;
        --text-primary: #333;
        --text-secondary: #666;
        --spacing-1x: 1rem;
        --spacing-2x: 2rem;
        --spacing-3x: 3rem;
        --spacing-4x: 4rem;
        --spacing-5x: 5rem;
        --spacing-6x: 6rem;
        --spacing-7x: 7rem;
        --spacing-8x: 8rem;
        --container-width: 1280px;
        --section-padding: var(--spacing-8x);
        --card-radius: 0.75rem;
        --button-radius: 0.5rem;
        --heading-font: "Lexend", sans-serif;
        --body-font: "Instrument Sans", sans-serif;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: var(--body-font);
        font-size: 1rem;
        line-height: 1.6;
        color: var(--text-primary);
        background: var(--neutral-primary);
        -webkit-font-smoothing: antialiased;
    }

    .w-container {
        max-width: var(--container-width);
        margin: 0 auto;
        padding: 0 var(--spacing-1x);
    }

    /* Navigation */
    .nav {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid #e5e5e5;
        z-index: 1000;
    }

    .nav.is-inverse {
        background: rgba(0, 0, 0, 0.95);
        border-bottom-color: rgba(255, 255, 255, 0.1);
    }

    .nav_container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: var(--spacing-1x) var(--spacing-2x);
        height: 80px;
    }

    .nav_logo {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        color: var(--neutral-inverse);
        font-weight: 600;
    }

    .nav.is-inverse .nav_logo {
        color: var(--neutral-primary);
    }

    .nav_logo-icon {
        width: 32px;
        height: 32px;
        color: var(--primary);
    }

    .paragraph_large {
        font-size: 1.125rem;
        font-weight: 600;
        font-family: var(--heading-font);
    }

    /* Hero Section */
    .hero-section {
        padding: 120px 0 var(--spacing-8x);
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
        color: var(--neutral-primary);
        text-align: center;
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
    }

    .hero-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url("data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Ccircle cx=\"30\" cy=\"30\" r=\"4\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.3;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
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
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: var(--spacing-2x);
    }

    .hero-title {
        font-family: var(--heading-font);
        font-size: clamp(2.5rem, 6vw, 5.65rem);
        font-weight: 500;
        line-height: 1.04em;
        letter-spacing: -0.01em;
        margin-bottom: 0.3em;
    }

    .hero-subtitle {
        font-size: 1.25rem;
        line-height: 1.6em;
        margin-bottom: var(--spacing-3x);
        opacity: 0.9;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* Buttons */
    .button {
        display: inline-block;
        padding: 1em 1.5em;
        border-radius: var(--button-radius);
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
        border: none;
        font-family: var(--body-font);
    }

    .button.is-primary {
        background: var(--neutral-primary);
        color: var(--primary);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .button.is-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }

    .button.is-secondary {
        background: transparent;
        color: var(--neutral-primary);
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .button.is-secondary:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: var(--neutral-primary);
    }

    /* Products Section */
    .products-section {
        padding: var(--section-padding) 0;
        background: var(--neutral-secondary);
    }

    .section-header {
        text-align: center;
        margin-bottom: var(--spacing-6x);
    }

    .section-eyebrow {
        display: inline-block;
        padding: 0.5rem 1rem;
        background: var(--primary);
        color: var(--neutral-primary);
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: var(--spacing-1x);
    }

    .section-title {
        font-family: var(--heading-font);
        font-size: clamp(2rem, 4vw, 2.83rem);
        font-weight: 500;
        line-height: 1.04em;
        letter-spacing: -0.01em;
        margin-bottom: 0.35em;
        color: var(--neutral-inverse);
    }

    .section-subtitle {
        font-size: 1.125rem;
        line-height: 1.6em;
        color: var(--text-secondary);
        max-width: 600px;
        margin: 0 auto;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: var(--spacing-3x);
        margin-top: var(--spacing-4x);
    }

    .product-card {
        background: var(--neutral-primary);
        border-radius: var(--card-radius);
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }

    .product-image {
        width: 100%;
        height: 240px;
        background: var(--neutral-secondary);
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
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.05);
    }

    .product-info {
        padding: var(--spacing-2x);
    }

    .product-category {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--primary);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .product-title {
        font-family: var(--heading-font);
        font-size: 1.25rem;
        font-weight: 500;
        color: var(--neutral-inverse);
        line-height: 1.3em;
        margin-bottom: 0.75rem;
    }

    .product-price {
        font-size: 1.375rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 1rem;
    }

    .product-description {
        color: var(--text-secondary);
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 1.5rem;
    }

    .product-actions {
        display: flex;
        gap: 0.75rem;
        align-items: center;
    }

    .add-to-cart {
        flex: 1;
        background: var(--neutral-inverse);
        color: var(--neutral-primary);
        border: none;
        padding: 0.75rem 1rem;
        border-radius: var(--button-radius);
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .add-to-cart:hover {
        background: var(--primary);
    }

    .wishlist-btn {
        padding: 0.75rem;
        background: var(--neutral-secondary);
        border: none;
        border-radius: var(--button-radius);
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1.2rem;
    }

    .wishlist-btn:hover {
        background: var(--primary);
        color: var(--neutral-primary);
    }

    /* CTA Section */
    .cta-section {
        padding: var(--section-padding) 0;
        background: var(--neutral-inverse);
        color: var(--neutral-primary);
        text-align: center;
    }

    .cta-title {
        font-family: var(--heading-font);
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 500;
        line-height: 1.2;
        margin-bottom: 1.5rem;
    }

    .cta-text {
        font-size: 1.125rem;
        line-height: 1.6;
        opacity: 0.8;
        margin-bottom: 2.5rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Footer */
    .footer {
        background: var(--neutral-inverse);
        color: var(--neutral-primary);
        padding: var(--spacing-6x) 0 var(--spacing-3x);
        text-align: center;
    }

    .footer-logo {
        font-family: var(--heading-font);
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .footer-text {
        opacity: 0.7;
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
        color: var(--neutral-primary);
        text-decoration: none;
        opacity: 0.8;
        transition: all 0.3s ease;
    }

    .footer-link:hover {
        opacity: 1;
        color: var(--primary);
    }

    .footer-bottom {
        padding-top: 2rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        opacity: 0.6;
        font-size: 0.875rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .nav_container { padding: 1rem; }
        .hero-section { padding: 100px 1rem 5rem; }
        .products-section, .cta-section { padding: 5rem 1rem; }
        .hero-buttons { flex-direction: column; align-items: stretch; }
        .products-grid { grid-template-columns: 1fr; }
        .footer-links { flex-direction: column; gap: 1rem; }
    }
    </style>
</head>
<body>
    <!-- Navigation -->
    <div class="nav is-inverse">
        <div class="nav_container">
            <a href="#" class="nav_logo">
                <div class="nav_logo-icon">
                    <svg width="100%" height="100%" viewBox="0 0 33 33" preserveAspectRatio="xMidYMid meet">
                        <path d="M28,0H5C2.24,0,0,2.24,0,5v23c0,2.76,2.24,5,5,5h23c2.76,0,5-2.24,5-5V5c0-2.76-2.24-5-5-5ZM29,17c-6.63,0-12,5.37-12,12h-1c0-6.63-5.37-12-12-12v-1c6.63,0,12-5.37,12,12h1c0,6.63,5.37,12,12,12v1Z" fill="currentColor"></path>
                    </svg>
                </div>
                <div class="paragraph_large">TechHub</div>
            </a>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="w-container">
            <div class="hero-content">
                <div class="hero-badge">
                    ⭐ Rated #1 Tech Store 2025
                </div>
                <h1 class="hero-title">Premium Tech Gadgets for the Modern World</h1>
                <p class="hero-subtitle">
                    Discover cutting-edge technology that enhances your digital lifestyle. 
                    From innovative accessories to powerful devices that shape the future.
                </p>
                <div class="hero-buttons">
                    <a href="#products" class="button is-primary">Shop Collection</a>
                    <a href="#about" class="button is-secondary">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section" id="products">
        <div class="w-container">
            <div class="section-header">
                <div class="section-eyebrow">Featured Products</div>
                <h2 class="section-title">Trending Tech Gadgets</h2>
                <p class="section-subtitle">
                    Explore our handpicked selection of the most popular and innovative 
                    tech products that are making waves in the industry.
                </p>
            </div>
            <div class="products-grid" id="products-container">
                <!-- Products loaded via JavaScript -->
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="w-container">
            <h2 class="cta-title">Ready to Upgrade Your Tech?</h2>
            <p class="cta-text">
                Join thousands of satisfied customers who have transformed their digital 
                experience with our premium tech products and AI-powered automation.
            </p>
            <a href="#products" class="button is-primary">Start Shopping</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="w-container">
            <div class="footer-logo">⚡ TechHub</div>
            <p class="footer-text">Your trusted partner for premium technology solutions.</p>
            <div class="footer-links">
                <a href="#" class="footer-link">About</a>
                <a href="#products" class="footer-link">Products</a>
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
        // Load products from Supabase API
        async function loadProducts() {
            try {
                const response = await fetch("/wp-json/ai-commerce/v1/products");
                const data = await response.json();
                
                if (data.success && data.products) {
                    displayProducts(data.products.slice(0, 6));
                } else {
                    showPlaceholderProducts();
                }
            } catch (error) {
                console.error("Failed to load products:", error);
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
            
            const imageUrl = getProductImage(product.name);
            
            card.innerHTML = `
                <div class="product-image">
                    <img src="${imageUrl}" alt="${product.name}" onerror="this.style.display=\\"none\\"; this.parentNode.innerHTML=\\"📱\\";">
                </div>
                <div class="product-info">
                    <div class="product-category">${product.category || "Electronics"}</div>
                    <h3 class="product-title">${product.name}</h3>
                    <div class="product-price">$${parseFloat(product.price || 0).toFixed(2)}</div>
                    <p class="product-description">
                        ${truncateText(product.description || "Premium tech gadget with advanced features", 100)}
                    </p>
                    <div class="product-actions">
                        <button class="add-to-cart" onclick="addToCart(${product.id})">Add to Cart</button>
                        <button class="wishlist-btn" onclick="toggleWishlist(${product.id})">♡</button>
                    </div>
                </div>
            `;
            
            return card;
        }

        function getProductImage(productName) {
            const baseUrl = "/wp-content/uploads";
            const imageMap = {
                "MacBook": baseUrl + "/2025/08/premium-laptop-stand-1756164256.jpg",
                "iPhone": baseUrl + "/2025/08/anker-737-power-bank-1756164255.jpg",
                "USB": baseUrl + "/2025/08/usb-c-hub-enhanced-1756160714.jpg",
                "Projector": baseUrl + "/2025/08/Portable-Mini-Projector-2.jpg",
                "Charger": baseUrl + "/2025/08/Magnetic-Wireless-Car-Charger-2.jpg"
            };
            
            for (const key in imageMap) {
                if (productName && productName.includes(key)) {
                    return imageMap[key];
                }
            }
            
            return baseUrl + "/woocommerce-placeholder.webp";
        }

        function truncateText(text, maxLength) {
            if (!text || text.length <= maxLength) return text;
            return text.substring(0, maxLength) + "...";
        }

        function showPlaceholderProducts() {
            const placeholders = [
                { id: 1, name: "Premium USB-C Hub", price: "49.99", category: "Accessories", description: "7-in-1 USB-C hub with 4K HDMI output" },
                { id: 2, name: "Wireless Charger", price: "39.99", category: "Charging", description: "Fast wireless charging pad with magnetic alignment" },
                { id: 3, name: "Mini Projector", price: "129.99", category: "Display", description: "Portable HD projector for movies and presentations" },
                { id: 4, name: "Bluetooth Speaker", price: "79.99", category: "Audio", description: "High-quality wireless speaker with premium sound" },
                { id: 5, name: "Smart Watch", price: "199.99", category: "Wearables", description: "Advanced fitness tracking with health monitoring" },
                { id: 6, name: "Laptop Stand", price: "59.99", category: "Accessories", description: "Ergonomic aluminum laptop stand with cooling" }
            ];
            
            displayProducts(placeholders);
        }

        function addToCart(productId) {
            alert("Added to cart! Product ID: " + productId);
        }

        function toggleWishlist(productId) {
            alert("Added to wishlist! Product ID: " + productId);
        }

        // Smooth scroll navigation
        document.querySelectorAll("a[href^=\\"#\\"]").forEach(anchor => {
            anchor.addEventListener("click", function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute("href"));
                if (target) {
                    target.scrollIntoView({ behavior: "smooth", block: "start" });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener("scroll", () => {
            const nav = document.querySelector(".nav");
            if (window.scrollY > 100) {
                nav.style.background = "rgba(0, 0, 0, 0.98)";
            } else {
                nav.style.background = "rgba(0, 0, 0, 0.95)";
            }
        });

        // Load products when page loads
        document.addEventListener("DOMContentLoaded", loadProducts);
    </script>
</body>
</html>';

// Create the template files
file_put_contents($theme_dir . '/front-page.php', $authentic_ecom_v2);
file_put_contents($theme_dir . '/home.php', $authentic_ecom_v2);
file_put_contents($theme_dir . '/index.php', $authentic_ecom_v2);

// Clear caches
wp_cache_flush();

echo "✅ Created authentic Ecom-V2 Webflow landing page!\n";
echo "🎨 Applied exact Webflow CSS variables and styling\n";
echo "📐 Used proper container widths and spacing system\n";
echo "🖼️ Integrated existing product images from uploads\n";
echo "📱 Added responsive design matching Webflow breakpoints\n";
echo "🌐 Visit: http://localhost:8090\n";
echo "🚀 Now displays the authentic Ecom-V2 design!\n";
?>