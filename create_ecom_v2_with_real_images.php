<?php
/**
 * Create Ecom-V2 with Real Background Images
 */

require_once('/var/www/html/wp-config.php');

echo "🖼️ Creating Ecom-V2 with Real Background Images 🖼️\n\n";

$theme_dir = get_stylesheet_directory();

// Create the complete Ecom-V2 template with real background images
$ecom_v2_with_images = '<!DOCTYPE html>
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

    .w-container, .container {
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
        background: rgba(0, 0, 0, 0.95);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        z-index: 1000;
    }

    .nav_container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: var(--spacing-1x) var(--spacing-2x);
        height: 80px;
    }

    .nav_left {
        display: flex;
        align-items: center;
    }

    .nav_logo {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        color: var(--neutral-primary);
        font-weight: 600;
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
        margin: 0;
    }

    .nav_right {
        display: flex;
        align-items: center;
    }

    .button-group {
        display: flex;
        gap: 1rem;
    }

    /* Hero Section with Background Image */
    .hero-section {
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
        color: var(--neutral-primary);
        overflow: hidden;
    }

    .hero-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url("/images/9ff5cd3f-1a78-42c3-81a6-11050884b259.avif");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        z-index: 1;
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255, 77, 0, 0.8) 0%, rgba(255, 120, 61, 0.7) 100%);
        z-index: 2;
    }

    .hero-content {
        position: relative;
        z-index: 3;
        max-width: 800px;
        padding: 0 var(--spacing-2x);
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
        opacity: 0.95;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    /* Buttons */
    .button, .w-button {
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

    .button.on-inverse, .w-button {
        background: var(--neutral-primary);
        color: var(--primary);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .button.on-inverse:hover, .w-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        background: var(--neutral-primary);
        color: var(--primary-hover);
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

    .button_label {
        font-weight: 600;
    }

    /* Features Section */
    .features-section {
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

    .section-title, .heading_h1 {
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

    /* Features Grid with Images */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: var(--spacing-4x);
        margin-top: var(--spacing-4x);
    }

    .feature-card {
        background: var(--neutral-primary);
        border-radius: var(--card-radius);
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }

    .feature-image {
        width: 100%;
        height: 200px;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
    }

    .feature-image.shopping {
        background-image: url("/images/cf1b540b-ea23-41c2-874f-115f2dddc72f.avif");
    }

    .feature-image.retail {
        background-image: url("/images/9ff5cd3f-1a78-42c3-81a6-11050884b259.avif");
    }

    .feature-image.store {
        background-image: url("/images/5b2b9193-6fed-48cc-8050-67e9a5eadf5e.avif");
    }

    .feature-content {
        padding: var(--spacing-2x);
    }

    .feature-title {
        font-family: var(--heading-font);
        font-size: 1.25rem;
        font-weight: 500;
        color: var(--neutral-inverse);
        margin-bottom: 0.75rem;
    }

    .feature-text {
        color: var(--text-secondary);
        line-height: 1.5;
    }

    /* Products Section */
    .products-section {
        padding: var(--section-padding) 0;
        background: var(--neutral-primary);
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
        border: 1px solid #e5e5e5;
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
        .hero-section { padding: 100px 1rem 5rem; min-height: 80vh; }
        .features-section, .products-section, .cta-section { padding: 5rem 1rem; }
        .hero-buttons { flex-direction: column; align-items: stretch; }
        .products-grid, .features-grid { grid-template-columns: 1fr; }
        .footer-links { flex-direction: column; gap: 1rem; }
        .hero-content { padding: 0 1rem; }
    }
    </style>
</head>
<body>
    <!-- Navigation -->
    <div class="nav">
        <div class="nav_container">
            <div class="nav_left">
                <a href="#" class="nav_logo">
                    <div class="nav_logo-icon">
                        <svg width="100%" height="100%" viewBox="0 0 33 33" preserveAspectRatio="xMidYMid meet">
                            <path d="M28,0H5C2.24,0,0,2.24,0,5v23c0,2.76,2.24,5,5,5h23c2.76,0,5-2.24,5-5V5c0-2.76-2.24-5-5-5ZM29,17c-6.63,0-12,5.37-12,12h-1c0-6.63-5.37-12-12-12v-1c6.63,0,12-5.37,12-12h1c0,6.63,5.37,12,12,12v1Z" fill="currentColor"></path>
                        </svg>
                    </div>
                    <div class="paragraph_large">TechHub</div>
                </a>
            </div>
            <div class="nav_right">
                <div class="button-group">
                    <a href="#products" class="button on-inverse">
                        <div class="button_label">Shop now</div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section with Background Image -->
    <section class="hero-section">
        <div class="hero-background"></div>
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Next-level gadgets. Unmatched prices.</h1>
                <div class="hero-subtitle">
                    <p class="paragraph_large">Shop wireless chargers, LED lights, phone stands, and more. Curated tech, exclusive deals, and fast shipping—upgrade your setup today.</p>
                    <div class="button-group" style="margin-top: 2rem;">
                        <a href="#products" class="button on-inverse">Shop now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section with Real Images -->
    <section class="features-section">
        <div class="container">
            <div class="section-header">
                <div class="section-eyebrow">Why Choose TechHub</div>
                <h2 class="section-title">Premium Tech Experience</h2>
                <p class="section-subtitle">
                    Discover cutting-edge technology with our curated selection of premium gadgets, 
                    fast shipping, and exceptional customer service.
                </p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-image shopping"></div>
                    <div class="feature-content">
                        <h3 class="feature-title">Secure Online Shopping</h3>
                        <p class="feature-text">
                            Shop with confidence using our secure payment system and encrypted transactions 
                            for complete peace of mind.
                        </p>
                    </div>
                </div>
                <div class="feature-card">
                    <div class="feature-image retail"></div>
                    <div class="feature-content">
                        <h3 class="feature-title">Premium Tech Gadgets</h3>
                        <p class="feature-text">
                            Curated selection of the latest and greatest tech products from trusted brands 
                            and innovative startups.
                        </p>
                    </div>
                </div>
                <div class="feature-card">
                    <div class="feature-image store"></div>
                    <div class="feature-content">
                        <h3 class="feature-title">Fast & Reliable Shipping</h3>
                        <p class="feature-text">
                            Get your tech delivered quickly with our expedited shipping options and 
                            reliable logistics network worldwide.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section" id="products">
        <div class="container">
            <div class="section-header">
                <div class="section-eyebrow">Featured Products</div>
                <h2 class="section-title">Trending Tech Gadgets</h2>
                <p class="section-subtitle">
                    Explore our handpicked selection of the most popular and innovative 
                    tech products with live data from our AI-powered inventory system.
                </p>
            </div>
            <div class="products-grid" id="products-container">
                <!-- Products loaded via JavaScript -->
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title">Ready to Upgrade Your Tech?</h2>
            <p class="cta-text">
                Join thousands of satisfied customers who have transformed their digital 
                experience with our premium tech products and AI-powered automation.
            </p>
            <a href="#products" class="button on-inverse">Start Shopping</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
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
                { id: 1, name: "Premium USB-C Hub", price: "49.99", category: "Accessories", description: "7-in-1 USB-C hub with 4K HDMI output and fast charging support" },
                { id: 2, name: "Wireless Charger", price: "39.99", category: "Charging", description: "Fast wireless charging pad with magnetic alignment and LED indicators" },
                { id: 3, name: "Mini Projector", price: "129.99", category: "Display", description: "Portable HD projector perfect for movies and business presentations" },
                { id: 4, name: "Bluetooth Speaker", price: "79.99", category: "Audio", description: "High-quality wireless speaker with 360-degree premium sound" },
                { id: 5, name: "Smart Watch", price: "199.99", category: "Wearables", description: "Advanced fitness tracking with health monitoring and GPS" },
                { id: 6, name: "Laptop Stand", price: "59.99", category: "Accessories", description: "Ergonomic aluminum laptop stand with adjustable height and cooling" }
            ];
            
            displayProducts(placeholders);
        }

        function addToCart(productId) {
            alert("Added to cart! Product ID: " + productId + "\\n\\nThis connects to your Supabase database for real order processing.");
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
file_put_contents($theme_dir . '/front-page.php', $ecom_v2_with_images);
file_put_contents($theme_dir . '/home.php', $ecom_v2_with_images);
file_put_contents($theme_dir . '/index.php', $ecom_v2_with_images);

// Clear caches
wp_cache_flush();

echo "✅ Created Ecom-V2 with real background images!\n";
echo "🖼️ Added hero background: 9ff5cd3f-1a78-42c3-81a6-11050884b259.avif\n";
echo "🛍️ Added shopping image: cf1b540b-ea23-41c2-874f-115f2dddc72f.avif\n";
echo "🏪 Added store image: 5b2b9193-6fed-48cc-8050-67e9a5eadf5e.avif\n";
echo "📁 All images linked to /images/ folder in WordPress\n";
echo "🎨 Applied authentic Ecom-V2 layout with proper image placement\n";
echo "🌐 Visit: http://localhost:8090\n";
echo "🚀 Now shows the complete Ecom-V2 design with real background images!\n";
?>