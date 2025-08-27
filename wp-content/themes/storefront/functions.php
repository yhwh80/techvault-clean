<?php
/**
 * Storefront engine room
 *
 * @package storefront
 */

/**
 * Assign the Storefront version to a var
 */
$theme              = wp_get_theme( 'storefront' );
$storefront_version = $theme['Version'];

/**
 * Set the content width based on the theme's design and stylesheet.
 */
if ( ! isset( $content_width ) ) {
	$content_width = 980; /* pixels */
}

$storefront = (object) array(
	'version'    => $storefront_version,

	/**
	 * Initialize all the things.
	 */
	'main'       => require 'inc/class-storefront.php',
	'customizer' => require 'inc/customizer/class-storefront-customizer.php',
);

require 'inc/storefront-functions.php';
require 'inc/storefront-template-hooks.php';
require 'inc/storefront-template-functions.php';
require 'inc/wordpress-shims.php';

if ( class_exists( 'Jetpack' ) ) {
	$storefront->jetpack = require 'inc/jetpack/class-storefront-jetpack.php';
}

if ( storefront_is_woocommerce_activated() ) {
	$storefront->woocommerce            = require 'inc/woocommerce/class-storefront-woocommerce.php';
	$storefront->woocommerce_customizer = require 'inc/woocommerce/class-storefront-woocommerce-customizer.php';

	require 'inc/woocommerce/class-storefront-woocommerce-adjacent-products.php';

	require 'inc/woocommerce/storefront-woocommerce-template-hooks.php';
	require 'inc/woocommerce/storefront-woocommerce-template-functions.php';
	require 'inc/woocommerce/storefront-woocommerce-functions.php';
}

if ( is_admin() ) {
	$storefront->admin = require 'inc/admin/class-storefront-admin.php';

	require 'inc/admin/class-storefront-plugin-install.php';
}

/**
 * NUX
 * Only load if wp version is 4.7.3 or above because of this issue;
 * https://core.trac.wordpress.org/ticket/39610?cversion=1&cnum_hist=2
 */
if ( version_compare( get_bloginfo( 'version' ), '4.7.3', '>=' ) && ( is_admin() || is_customize_preview() ) ) {
	require 'inc/nux/class-storefront-nux-admin.php';
	require 'inc/nux/class-storefront-nux-guided-tour.php';
	require 'inc/nux/class-storefront-nux-starter-content.php';
}

/**
 * Note: Do not add any custom code here. Please use a custom plugin so that your customizations aren't lost during updates.
 * https://github.com/woocommerce/theme-customisations
 */








add_shortcode('supabase_products_clean', function($atts) {
    $atts = shortcode_atts([
        'limit' => 9,
        'order' => 'ai_score'
    ], $atts);
    
    $supabase_url = 'https://myjitqkgaayjxrhqjcbg.supabase.co';
    $supabase_key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im15aml0cWtnYWF5anhyaHFqY2JnIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc1MDU0MTIwNywiZXhwIjoyMDY2MTE3MjA3fQ.wx35lWT8HzOQyNXjDEXQSjs1YOPddS1_JWdT-6ZEMgk';
    
    $url = $supabase_url . '/rest/v1/products?select=*&order=' . $atts['order'] . '.desc.nullslast&limit=' . $atts['limit'];
    
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => [
                "apikey: $supabase_key",
                "Authorization: Bearer $supabase_key",
                "Content-Type: application/json"
            ]
        ]
    ]);
    
    $result = file_get_contents($url, false, $context);
    $products = $result ? json_decode($result, true) : [];
    
    if (empty($products)) {
        return '<p>No products found.</p>';
    }
    
    ob_start();
    ?>
    <style>
    .clean-products {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin: 2rem 0;
        padding: 0 1rem;
    }
    .clean-product-card {
        background: #fff;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid #e0e0e0;
        overflow: hidden;
    }
    .clean-product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.12);
        border-color: #667eea;
    }
    .clean-product-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        background: #f8f9fa;
        transition: all 0.3s ease;
    }
    .clean-product-card:hover .clean-product-image {
        transform: scale(1.02);
    }
    .clean-product-title {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #333;
        line-height: 1.3;
    }
    .clean-product-description {
        color: #666;
        font-size: 1rem;
        margin-bottom: 1.5rem;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .clean-product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .clean-product-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: #667eea;
    }
    .clean-buy-button {
        background: #667eea;
        color: white;
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    .clean-buy-button:hover {
        background: #5a67d8;
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
    }
    .clean-category-tag {
        background: #f0f0f0;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
        color: #666;
        margin-bottom: 1rem;
        display: inline-block;
    }
    @media (max-width: 768px) {
        .clean-products {
            grid-template-columns: 1fr;
        }
    }
    </style>
    
    <div class="clean-products">
    <?php foreach ($products as $product): ?>
        <div class="clean-product-card">
            <?php if ($product['image_url'] && !empty($product['image_url'])): ?>
                <img src="<?= esc_url($product['image_url']) ?>" 
                     alt="<?= esc_attr($product['name']) ?>" 
                     class="clean-product-image" 
                     loading="lazy">
            <?php endif; ?>
            
            <?php if ($product['category']): ?>
                <span class="clean-category-tag"><?= esc_html($product['category']) ?></span>
            <?php endif; ?>
            
            <h3 class="clean-product-title"><?= esc_html($product['name']) ?></h3>
            <p class="clean-product-description"><?= esc_html($product['description']) ?></p>
            
            <div class="clean-product-footer">
                <span class="clean-product-price">$<?= number_format($product['price'], 2) ?></span>
                <a href="#" class="clean-buy-button">Add to Cart</a>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
});


add_shortcode('supabase_products_admin', function($atts) {
    // Check if user is admin
    if (!current_user_can('administrator')) {
        return '<p>Access denied.</p>';
    }
    
    $atts = shortcode_atts([
        'limit' => 12,
        'order' => 'ai_score'
    ], $atts);
    
    $supabase_url = 'https://myjitqkgaayjxrhqjcbg.supabase.co';
    $supabase_key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im15aml0cWtnYWF5anhyaHFqY2JnIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc1MDU0MTIwNywiZXhwIjoyMDY2MTE3MjA3fQ.wx35lWT8HzOQyNXjDEXQSjs1YOPddS1_JWdT-6ZEMgk';
    
    $url = $supabase_url . '/rest/v1/products?select=*&order=' . $atts['order'] . '.desc.nullslast&limit=' . $atts['limit'];
    
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => [
                "apikey: $supabase_key",
                "Authorization: Bearer $supabase_key",
                "Content-Type: application/json"
            ]
        ]
    ]);
    
    $result = file_get_contents($url, false, $context);
    $products = $result ? json_decode($result, true) : [];
    
    if (empty($products)) {
        return '<p>No products found.</p>';
    }
    
    $output = '<div class="admin-products"><h2>🔐 Admin View - Internal Data</h2>';
    $output .= '<table style="width:100%; border-collapse:collapse; margin:2rem 0;">';
    $output .= '<tr style="background:#f8f9fa;"><th style="padding:1rem; border:1px solid #ddd;">Product</th><th style="padding:1rem; border:1px solid #ddd;">Price</th><th style="padding:1rem; border:1px solid #ddd;">Cost</th><th style="padding:1rem; border:1px solid #ddd;">Margin %</th><th style="padding:1rem; border:1px solid #ddd;">AI Score</th></tr>';
    
    foreach ($products as $product) {
        $margin = $product['margin_percent'] ?: 'N/A';
        $ai_score = $product['ai_score'] ?: 'N/A';
        $cost = $product['cost'] ?: 'N/A';
        
        $output .= '<tr>';
        $output .= '<td style="padding:1rem; border:1px solid #ddd;">' . esc_html($product['name']) . '</td>';
        $output .= '<td style="padding:1rem; border:1px solid #ddd;">$' . number_format($product['price'], 2) . '</td>';
        $output .= '<td style="padding:1rem; border:1px solid #ddd;">' . ($cost !== 'N/A' ? '$' . number_format($cost, 2) : 'N/A') . '</td>';
        $output .= '<td style="padding:1rem; border:1px solid #ddd; font-weight:600; color:#28a745;">' . ($margin !== 'N/A' ? number_format($margin, 1) . '%' : 'N/A') . '</td>';
        $output .= '<td style="padding:1rem; border:1px solid #ddd; font-weight:600; color:#667eea;">' . ($ai_score !== 'N/A' ? number_format($ai_score, 2) : 'N/A') . '</td>';
        $output .= '</tr>';
    }
    
    $output .= '</table></div>';
    return $output;
});


add_shortcode('supabase_products_carousel', function($atts) {
    $atts = shortcode_atts([
        'limit' => 12,
        'order' => 'ai_score'
    ], $atts);
    
    $supabase_url = 'https://myjitqkgaayjxrhqjcbg.supabase.co';
    $supabase_key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im15aml0cWtnYWF5anhyaHFqY2JnIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc1MDU0MTIwNywiZXhwIjoyMDY2MTE3MjA3fQ.wx35lWT8HzOQyNXjDEXQSjs1YOPddS1_JWdT-6ZEMgk';
    
    // Get products
    $products_url = $supabase_url . '/rest/v1/products?select=*&order=' . $atts['order'] . '.desc.nullslast&limit=' . $atts['limit'];
    
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => [
                "apikey: $supabase_key",
                "Authorization: Bearer $supabase_key",
                "Content-Type: application/json"
            ]
        ]
    ]);
    
    $result = file_get_contents($products_url, false, $context);
    $products = $result ? json_decode($result, true) : [];
    
    if (empty($products)) {
        return '<p>No products found.</p>';
    }
    
    // Get images for all products in one query
    $product_ids = array_column($products, 'id');
    $images_url = $supabase_url . '/rest/v1/product_images?product_id=in.(' . implode(',', $product_ids) . ')&order=display_order.asc';
    
    $images_result = file_get_contents($images_url, false, $context);
    $all_images = $images_result ? json_decode($images_result, true) : [];
    
    // Group images by product_id
    $product_images = [];
    foreach ($all_images as $image) {
        $product_images[$image['product_id']][] = $image;
    }
    
    ob_start();
    ?>
    <style>
    .carousel-products {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2.5rem;
        margin: 2rem 0;
        padding: 0 1rem;
    }
    .carousel-product-card {
        background: #fff;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #f0f0f0;
        overflow: hidden;
        position: relative;
    }
    .carousel-product-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.15);
        border-color: #667eea;
    }
    
    /* Image Carousel Styles */
    .product-carousel {
        position: relative;
        width: 100%;
        height: 280px;
        overflow: hidden;
        border-radius: 16px;
        margin-bottom: 1.5rem;
        background: #f8f9fa;
    }
    .carousel-images {
        display: flex;
        transition: transform 0.5s ease;
        height: 100%;
    }
    .carousel-image {
        flex: 0 0 100%;
        width: 100%;
        height: 100%;
        object-fit: cover;
        cursor: pointer;
    }
    .carousel-nav {
        position: absolute;
        bottom: 15px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 8px;
        background: rgba(0,0,0,0.7);
        padding: 8px 12px;
        border-radius: 20px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .carousel-product-card:hover .carousel-nav {
        opacity: 1;
    }
    .carousel-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(255,255,255,0.5);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .carousel-dot.active,
    .carousel-dot:hover {
        background: #fff;
        transform: scale(1.2);
    }
    .carousel-arrows {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255,255,255,0.9);
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 18px;
        font-weight: bold;
        color: #333;
        opacity: 0;
        transition: all 0.3s ease;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .carousel-product-card:hover .carousel-arrows {
        opacity: 1;
    }
    .carousel-arrows:hover {
        background: #fff;
        transform: translateY(-50%) scale(1.1);
    }
    .carousel-prev {
        left: 10px;
    }
    .carousel-next {
        right: 10px;
    }
    .single-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 16px;
    }
    
    /* Product Info Styles */
    .carousel-product-title {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #333;
        line-height: 1.3;
    }
    .carousel-product-description {
        color: #666;
        font-size: 1rem;
        margin-bottom: 1.5rem;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .carousel-product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .carousel-product-price {
        font-size: 1.6rem;
        font-weight: 700;
        color: #667eea;
    }
    .carousel-buy-button {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.8rem 1.8rem;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        font-size: 0.95rem;
    }
    .carousel-buy-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }
    .carousel-category-tag {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 1rem;
        display: inline-block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    @media (max-width: 768px) {
        .carousel-products {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        .product-carousel {
            height: 250px;
        }
    }
    </style>
    
    <script>
    function initProductCarousels() {
        document.querySelectorAll('.product-carousel').forEach(carousel => {
            const images = carousel.querySelectorAll('.carousel-image');
            const dots = carousel.querySelectorAll('.carousel-dot');
            const prevBtn = carousel.querySelector('.carousel-prev');
            const nextBtn = carousel.querySelector('.carousel-next');
            const imagesContainer = carousel.querySelector('.carousel-images');
            
            let currentIndex = 0;
            
            function updateCarousel() {
                const translateX = -currentIndex * 100;
                imagesContainer.style.transform = `translateX(${translateX}%)`;
                
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentIndex);
                });
            }
            
            function nextImage() {
                currentIndex = (currentIndex + 1) % images.length;
                updateCarousel();
            }
            
            function prevImage() {
                currentIndex = (currentIndex - 1 + images.length) % images.length;
                updateCarousel();
            }
            
            // Event listeners
            if (nextBtn) nextBtn.addEventListener('click', nextImage);
            if (prevBtn) prevBtn.addEventListener('click', prevImage);
            
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    currentIndex = index;
                    updateCarousel();
                });
            });
            
            // Auto-play (optional)
            if (images.length > 1) {
                setInterval(() => {
                    if (!carousel.matches(':hover')) {
                        nextImage();
                    }
                }, 4000);
            }
        });
    }
    
    // Initialize when DOM is loaded
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initProductCarousels);
    } else {
        initProductCarousels();
    }
    </script>
    
    <div class="carousel-products">
    <?php foreach ($products as $product): ?>
        <?php 
        $images = isset($product_images[$product['id']]) ? $product_images[$product['id']] : [];
        $hasImages = !empty($images);
        ?>
        <div class="carousel-product-card">
            <?php if ($hasImages && count($images) > 1): ?>
                <!-- Multi-image carousel -->
                <div class="product-carousel">
                    <div class="carousel-images">
                        <?php foreach ($images as $image): ?>
                            <img src="<?= esc_url($image['image_url']) ?>" 
                                 alt="<?= esc_attr($image['alt_text'] ?: $product['name']) ?>" 
                                 class="carousel-image" 
                                 loading="lazy">
                        <?php endforeach; ?>
                    </div>
                    
                    <button class="carousel-arrows carousel-prev">‹</button>
                    <button class="carousel-arrows carousel-next">›</button>
                    
                    <div class="carousel-nav">
                        <?php foreach ($images as $index => $image): ?>
                            <div class="carousel-dot <?= $index === 0 ? 'active' : '' ?>"></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php elseif ($hasImages): ?>
                <!-- Single image -->
                <div class="product-carousel">
                    <img src="<?= esc_url($images[0]['image_url']) ?>" 
                         alt="<?= esc_attr($images[0]['alt_text'] ?: $product['name']) ?>" 
                         class="single-image" 
                         loading="lazy">
                </div>
            <?php else: ?>
                <!-- Fallback image -->
                <div class="product-carousel">
                    <div style="width:100%;height:100%;background:linear-gradient(135deg, #667eea, #764ba2);display:flex;align-items:center;justify-content:center;color:white;font-size:3rem;border-radius:16px;">📦</div>
                </div>
            <?php endif; ?>
            
            <?php if ($product['category']): ?>
                <span class="carousel-category-tag"><?= esc_html($product['category']) ?></span>
            <?php endif; ?>
            
            <h3 class="carousel-product-title"><?= esc_html($product['name']) ?></h3>
            <p class="carousel-product-description"><?= esc_html($product['description']) ?></p>
            
            <div class="carousel-product-footer">
                <span class="carousel-product-price">$<?= number_format($product['price'], 2) ?></span>
                <a href="#" class="carousel-buy-button">Add to Cart</a>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
});


// Clean Product Page Navigation
function add_clean_product_styles() {
    if (is_product()) {
        echo '<style>
        .storefront-primary-navigation,
        .main-navigation,
        .menu { display: none !important; }
        
        .site-search {
            text-align: center;
            padding: 20px 0;
        }
        
        .site-search .woocommerce-product-search {
            max-width: 400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            background: white;
            border: 2px solid #ff4d00;
            border-radius: 25px;
            padding: 8px 15px;
        }
        
        .site-search .search-field {
            border: none !important;
            background: transparent !important;
            font-size: 16px;
            flex: 1;
            outline: none;
        }
        
        .site-search button {
            background: #ff4d00;
            border: none;
            color: white;
            padding: 8px 15px;
            border-radius: 15px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .woocommerce-breadcrumb { display: none !important; }
        
        .product {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        </style>';
    }
}
add_action('wp_head', 'add_clean_product_styles');

// Add back to shop button
function add_back_to_shop_button() {
    if (is_product()) {
        echo '<a href="/' . '" class="back-to-shop" style="position:fixed;top:20px;left:20px;background:#ff4d00;color:white;padding:10px 20px;border-radius:20px;text-decoration:none;font-weight:bold;z-index:1000;">← Back to Shop</a>';
    }
}
add_action('wp_body_open', 'add_back_to_shop_button');


// Add trust badges to product pages
function add_product_trust_badges() {
    if (is_product()) {
        echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            // Add trust badges
            const trustBadges = document.createElement("div");
            trustBadges.className = "trust-badges";
            trustBadges.innerHTML = `
                <div class="trust-badge">✅ Verified Product</div>
                <div class="trust-badge">🚚 Fast Shipping</div>
                <div class="trust-badge">🔒 Secure Payment</div>
                <div class="trust-badge">↩️ Easy Returns</div>
            `;
            
            const productSummary = document.querySelector(".summary.entry-summary");
            if (productSummary) {
                productSummary.appendChild(trustBadges);
            }
            
            // Add back button
            const backButton = document.createElement("a");
            backButton.href = "/";
            backButton.className = "back-to-shop";
            backButton.innerHTML = "← Back to Shop";
            document.body.appendChild(backButton);
        });
        </script>';
    }
}
add_action('wp_footer', 'add_product_trust_badges');
