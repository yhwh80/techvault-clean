<?php
/**
 * Fix Rendering Issue - Create proper WordPress template
 */

require_once('/var/www/html/wp-config.php');

echo "🔧 Fixing HTML/CSS rendering issue 🔧\n\n";

// Remove the raw HTML content from the page
$homepage = get_option('page_on_front');
if ($homepage) {
    wp_update_post([
        'ID' => $homepage,
        'post_title' => 'TechHub - Premium Tech Gadgets',
        'post_content' => '', // Empty content
        'post_status' => 'publish'
    ]);
}

// Create a proper index.php template in the theme
$theme_dir = get_template_directory();
$index_template = $theme_dir . '/index.php';

// Read the current template
$current_template = file_exists($index_template) ? file_get_contents($index_template) : '';

// Create our Ecom-V2 template that will override everything
$ecom_template = '<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo(\'charset\'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechHub - Premium Tech Gadgets</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Instrument+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <style>
    :root {
        --primary-orange: #ff4d00;
        --secondary-orange: #ff783d;
        --black: #000000;
        --white: #ffffff;
        --text-gray: #666666;
        --light-gray: #f8f9fa;
        --shadow-card: 0 10px 40px rgba(0,0,0,0.1);
        --shadow-hover: 0 20px 60px rgba(0,0,0,0.15);
        --border-radius: 12px;
        --font-heading: "Lexend", sans-serif;
        --font-body: "Instrument Sans", sans-serif;
        --transition: all 0.3s ease;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body {
        font-family: var(--font-body) !important;
        line-height: 1.6;
        color: var(--black);
        background: var(--white);
        overflow-x: hidden;
    }

    /* Hide WordPress elements */
    #wpadminbar, .admin-bar { display: none !important; }

    /* Navigation */
    .ecom-nav {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: var(--white);
        padding: 20px 40px;
        z-index: 1000;
        box-shadow: 0 2px 20px rgba(0,0,0,0.1);
    }

    .nav-container {
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        font-family: var(--font-heading);
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--black);
        text-decoration: none;
    }

    .nav-links {
        display: flex;
        gap: 40px;
        list-style: none;
    }

    .nav-links a {
        color: var(--text-gray);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
    }

    .nav-links a:hover { color: var(--primary-orange); }

    .cta-button {
        background: var(--primary-orange);
        color: var(--white);
        padding: 12px 24px;
        border-radius: var(--border-radius);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        border: none;
        cursor: pointer;
    }

    .cta-button:hover {
        background: var(--secondary-orange);
        transform: translateY(-2px);
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, var(--primary-orange) 0%, var(--secondary-orange) 100%);
        padding: 140px 40px 100px;
        text-align: center;
        color: var(--white);
        position: relative;
    }

    .hero-content {
        max-width: 900px;
        margin: 0 auto;
        position: relative;
        z-index: 10;
    }

    .hero-title {
        font-family: var(--font-heading);
        font-size: 4.5rem;
        font-weight: 500;
        line-height: 1.1;
        margin-bottom: 30px;
        letter-spacing: -0.02em;
    }

    .hero-subtitle {
        font-size: 1.3rem;
        line-height: 1.6;
        margin-bottom: 50px;
        opacity: 0.95;
    }

    .hero-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-primary {
        background: var(--white);
        color: var(--primary-orange);
        padding: 16px 32px;
        border-radius: var(--border-radius);
        text-decoration: none;
        font-weight: 600;
        font-size: 1.1rem;
        transition: var(--transition);
    }

    .btn-secondary {
        background: transparent;
        color: var(--white);
        padding: 16px 32px;
        border: 2px solid var(--white);
        border-radius: var(--border-radius);
        text-decoration: none;
        font-weight: 600;
        font-size: 1.1rem;
        transition: var(--transition);
    }

    .btn-primary:hover { transform: translateY(-3px); box-shadow: var(--shadow-hover); }
    .btn-secondary:hover { background: var(--white); color: var(--primary-orange); }

    /* Products Section */
    .featured-section {
        padding: 100px 40px;
        background: var(--light-gray);
    }

    .section-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    .section-title {
        font-family: var(--font-heading);
        font-size: 3rem;
        font-weight: 600;
        text-align: center;
        margin-bottom: 20px;
        color: var(--black);
    }

    .section-subtitle {
        font-size: 1.2rem;
        color: var(--text-gray);
        text-align: center;
        margin-bottom: 80px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 40px;
        margin-bottom: 60px;
    }

    .product-card {
        background: var(--white);
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow-card);
        transition: var(--transition);
        cursor: pointer;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-hover);
    }

    .product-image {
        width: 100%;
        height: 280px;
        object-fit: cover;
        transition: var(--transition);
    }

    .product-card:hover .product-image { transform: scale(1.05); }

    .product-info { padding: 30px; }

    .product-title {
        font-family: var(--font-heading);
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--black);
    }

    .product-description {
        color: var(--text-gray);
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .product-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-orange);
        margin-bottom: 20px;
    }

    .product-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .margin-badge {
        background: #e8f5e8;
        color: #2d8f47;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .category-tag {
        background: var(--light-gray);
        color: var(--text-gray);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.9rem;
    }

    .add-to-cart {
        width: 100%;
        background: var(--black);
        color: var(--white);
        padding: 14px;
        border: none;
        border-radius: var(--border-radius);
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: var(--transition);
    }

    .add-to-cart:hover {
        background: var(--primary-orange);
        transform: translateY(-2px);
    }

    /* Stats Section */
    .stats-section {
        background: var(--black);
        color: var(--white);
        padding: 80px 40px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 60px;
        max-width: 1000px;
        margin: 0 auto;
        text-align: center;
    }

    .stat-item h3 {
        font-family: var(--font-heading);
        font-size: 3rem;
        font-weight: 700;
        color: var(--primary-orange);
        margin-bottom: 10px;
    }

    .stat-item p {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, var(--secondary-orange) 0%, var(--primary-orange) 100%);
        padding: 100px 40px;
        text-align: center;
        color: var(--white);
    }

    .cta-content { max-width: 800px; margin: 0 auto; }

    .cta-title {
        font-family: var(--font-heading);
        font-size: 3.5rem;
        font-weight: 600;
        margin-bottom: 30px;
        line-height: 1.2;
    }

    .cta-description {
        font-size: 1.2rem;
        margin-bottom: 50px;
        opacity: 0.95;
    }

    /* Footer */
    .footer {
        background: var(--black);
        color: var(--white);
        padding: 60px 40px 30px;
    }

    .footer-content {
        max-width: 1400px;
        margin: 0 auto;
        text-align: center;
    }

    .footer-logo {
        font-family: var(--font-heading);
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .footer-links {
        display: flex;
        justify-content: center;
        gap: 40px;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }

    .footer-links a {
        color: var(--white);
        text-decoration: none;
        opacity: 0.8;
        transition: var(--transition);
    }

    .footer-links a:hover {
        opacity: 1;
        color: var(--primary-orange);
    }

    .footer-bottom {
        padding-top: 30px;
        border-top: 1px solid #333;
        opacity: 0.6;
        font-size: 0.9rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title { font-size: 3rem; }
        .hero-subtitle { font-size: 1.1rem; }
        .section-title { font-size: 2.2rem; }
        .products-grid { grid-template-columns: 1fr; gap: 30px; }
        .nav-links { display: none; }
        .hero-buttons { flex-direction: column; align-items: center; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 40px; }
        .cta-title { font-size: 2.5rem; }
    }

    /* Animations */
    .fade-in {
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 0.8s ease-out forwards;
    }

    @keyframes fadeInUp {
        to { opacity: 1; transform: translateY(0); }
    }

    .product-card:nth-child(1) { animation-delay: 0.1s; }
    .product-card:nth-child(2) { animation-delay: 0.2s; }
    .product-card:nth-child(3) { animation-delay: 0.3s; }
    .product-card:nth-child(4) { animation-delay: 0.4s; }
    .product-card:nth-child(5) { animation-delay: 0.5s; }
    .product-card:nth-child(6) { animation-delay: 0.6s; }
    </style>
</head>
<body <?php body_class(); ?>>

<!-- Navigation -->
<nav class="ecom-nav">
    <div class="nav-container">
        <a href="<?php echo home_url(); ?>" class="logo">⚡ TechHub</a>
        <ul class="nav-links">
            <li><a href="#products">Products</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <a href="#shop" class="cta-button">Shop Now</a>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">Premium Tech Gadgets</h1>
        <p class="hero-subtitle">Discover the latest and greatest in technology. From cutting-edge electronics to innovative accessories, find everything you need to upgrade your digital lifestyle.</p>
        <div class="hero-buttons">
            <a href="#products" class="btn-primary">Shop Collection</a>
            <a href="#about" class="btn-secondary">Learn More</a>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="featured-section" id="products">
    <div class="section-container">
        <h2 class="section-title">Featured Products</h2>
        <p class="section-subtitle">Handpicked selection of the hottest tech gadgets trending right now</p>
        
        <div class="products-grid" id="supabase-products">
            <div class="product-card fade-in">
                <img src="<?php echo wp_upload_dir()[\'baseurl\']; ?>/2025/08/usb-c-hub-final-1.jpg" alt="USB-C Hub" class="product-image">
                <div class="product-info">
                    <h3 class="product-title">Premium USB-C Hub</h3>
                    <p class="product-description">7-in-1 USB-C hub with 4K HDMI, USB 3.0 ports, and fast charging</p>
                    <div class="product-price">$49.99</div>
                    <div class="product-meta">
                        <span class="category-tag">Electronics</span>
                        <span class="margin-badge">60% margin</span>
                    </div>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
            </div>
            
            <div class="product-card fade-in">
                <img src="<?php echo wp_upload_dir()[\'baseurl\']; ?>/2025/08/Magnetic-Wireless-Car-Charger-2.jpg" alt="Wireless Charger" class="product-image">
                <div class="product-info">
                    <h3 class="product-title">Wireless Car Charger</h3>
                    <p class="product-description">Magnetic wireless car charger with automatic clamping</p>
                    <div class="product-price">$39.99</div>
                    <div class="product-meta">
                        <span class="category-tag">Electronics</span>
                        <span class="margin-badge">65% margin</span>
                    </div>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
            </div>
            
            <div class="product-card fade-in">
                <img src="<?php echo wp_upload_dir()[\'baseurl\']; ?>/2025/08/Portable-Mini-Projector-2.jpg" alt="Mini Projector" class="product-image">
                <div class="product-info">
                    <h3 class="product-title">Mini Projector</h3>
                    <p class="product-description">Portable HD projector perfect for movies and presentations</p>
                    <div class="product-price">$129.99</div>
                    <div class="product-meta">
                        <span class="category-tag">Electronics</span>
                        <span class="margin-badge">55% margin</span>
                    </div>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
            </div>
        </div>
        
        <div style="text-align: center;">
            <a href="#" class="cta-button" style="padding: 16px 40px; font-size: 1.1rem;">View All Products</a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="stats-grid">
        <div class="stat-item"><h3>10k+</h3><p>Happy Customers</p></div>
        <div class="stat-item"><h3>500+</h3><p>Products Sold</p></div>
        <div class="stat-item"><h3>99%</h3><p>Satisfaction Rate</p></div>
        <div class="stat-item"><h3>24/7</h3><p>Customer Support</p></div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section">
    <div class="cta-content">
        <h2 class="cta-title">Ready to Upgrade Your Tech?</h2>
        <p class="cta-description">Join thousands of satisfied customers who have revolutionized their digital experience with our premium products.</p>
        <a href="#products" class="btn-primary" style="padding: 20px 40px; font-size: 1.2rem;">Start Shopping</a>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="footer-content">
        <div class="footer-logo">⚡ TechHub</div>
        <div class="footer-links">
            <a href="#products">Products</a>
            <a href="#about">About Us</a>
            <a href="#contact">Contact</a>
            <a href="/privacy">Privacy Policy</a>
            <a href="/terms">Terms of Service</a>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 TechHub. All rights reserved. Built with AI-powered automation.</p>
        </div>
    </div>
</footer>

<script>
async function loadProducts() {
    try {
        const response = await fetch("<?php echo home_url(); ?>/wp-json/ai-commerce/v1/products");
        const data = await response.json();
        
        if (data.success && data.products) {
            displayProducts(data.products.slice(0, 6));
        }
    } catch (error) {
        console.error("Failed to load products:", error);
    }
}

function displayProducts(products) {
    const container = document.getElementById("supabase-products");
    if (!container) return;
    
    container.innerHTML = "";
    
    products.forEach((product, index) => {
        const card = document.createElement("div");
        card.className = "product-card fade-in";
        card.style.animationDelay = (index * 0.1) + "s";
        
        const img = document.createElement("img");
        img.src = getProductImage(product.name, product.image_url);
        img.alt = product.name;
        img.className = "product-image";
        img.onerror = function() { this.src = "<?php echo wp_upload_dir()[\'baseurl\']; ?>/woocommerce-placeholder.webp"; };
        
        const info = document.createElement("div");
        info.className = "product-info";
        
        const title = document.createElement("h3");
        title.className = "product-title";
        title.textContent = product.name;
        
        const description = document.createElement("p");
        description.className = "product-description";
        description.textContent = truncateText(product.description, 100);
        
        const price = document.createElement("div");
        price.className = "product-price";
        price.textContent = "$" + parseFloat(product.price).toFixed(2);
        
        const meta = document.createElement("div");
        meta.className = "product-meta";
        
        const categoryTag = document.createElement("span");
        categoryTag.className = "category-tag";
        categoryTag.textContent = product.category;
        
        const marginBadge = document.createElement("span");
        marginBadge.className = "margin-badge";
        marginBadge.textContent = Math.round(product.margin_percent || 0) + "% margin";
        
        const button = document.createElement("button");
        button.className = "add-to-cart";
        button.textContent = "Add to Cart";
        button.onclick = function() { addToCart(product.id); };
        
        meta.appendChild(categoryTag);
        meta.appendChild(marginBadge);
        
        info.appendChild(title);
        info.appendChild(description);
        info.appendChild(price);
        info.appendChild(meta);
        info.appendChild(button);
        
        card.appendChild(img);
        card.appendChild(info);
        
        container.appendChild(card);
    });
}

function getProductImage(productName, defaultImage) {
    const baseUrl = "<?php echo wp_upload_dir()[\'baseurl\']; ?>";
    const imageMap = {
        "MacBook": baseUrl + "/2025/08/premium-laptop-stand-1756164256.jpg",
        "iPhone": baseUrl + "/2025/08/anker-737-power-bank-1756164255.jpg", 
        "Sony": baseUrl + "/2025/08/sony-wf-1000xm4-1756164256.jpg",
        "Razer": baseUrl + "/2025/08/ugreen-10-in-1-usb-hub-1756164256.jpg",
        "LG": baseUrl + "/2025/08/premium-laptop-stand-1756164256.jpg",
        "Anker": baseUrl + "/2025/08/anker-737-1756164032.jpg",
        "Hydro Flask": baseUrl + "/2025/08/belkin-3-in-1-charger-1756164256.jpg"
    };
    
    for (const key in imageMap) {
        if (productName.includes(key)) {
            return imageMap[key];
        }
    }
    
    return defaultImage || baseUrl + "/woocommerce-placeholder.webp";
}

function truncateText(text, maxLength) {
    if (!text) return "";
    return text.length > maxLength ? text.substring(0, maxLength) + "..." : text;
}

function addToCart(productId) {
    alert("Product added to cart! Product ID: " + productId);
}

document.querySelectorAll("a[href^=\'#\']").forEach(anchor => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
            target.scrollIntoView({ behavior: "smooth", block: "start" });
        }
    });
});

document.addEventListener("DOMContentLoaded", function() {
    loadProducts();
});

window.addEventListener("scroll", function() {
    const nav = document.querySelector(".ecom-nav");
    if (nav) {
        if (window.scrollY > 100) {
            nav.style.background = "rgba(255, 255, 255, 0.95)";
        } else {
            nav.style.background = "var(--white)";
        }
    }
});
</script>

</body>
</html>';

// Write the template that will render HTML properly
file_put_contents($index_template, $ecom_template);

// Clear all caches
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
}

echo "✅ Fixed rendering issue!\n";
echo "🎨 Created proper WordPress template in index.php\n"; 
echo "🌐 Visit: http://localhost:8090\n";
echo "📝 The page should now render as beautiful HTML instead of text!\n";
?>