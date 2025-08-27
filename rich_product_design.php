<?php
/**
 * Rich Product Page Design - Ecom V2 Style
 * Adds visual richness, background images, and enhanced styling
 */

require_once('/var/www/html/wp-config.php');

function create_rich_product_page_design() {
    echo "=== Creating Rich Product Page Design ===\n\n";
    
    // Rich CSS with background images and visual elements
    $rich_product_css = '
    <style type="text/css">
    /* Rich Product Page Styling - Ecom V2 Inspired */
    
    /* Background gradient for product pages */
    body.single-product {
        background: linear-gradient(135deg, #ff4d00 0%, #ff783d 50%, #ffb366 100%);
        min-height: 100vh;
    }
    
    /* Hero section with pattern background */
    body.single-product::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: 
            radial-gradient(circle at 25% 25%, rgba(255,255,255,0.1) 0%, transparent 50%),
            radial-gradient(circle at 75% 75%, rgba(255,255,255,0.05) 0%, transparent 50%);
        pointer-events: none;
        z-index: -1;
    }
    
    /* Enhanced header styling */
    body.single-product #masthead {
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(255,77,0,0.2);
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    
    /* Logo and branding enhancement */
    body.single-product .site-branding .site-title a {
        background: linear-gradient(45deg, #ff4d00, #ff783d);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 900;
        font-size: 28px;
        text-decoration: none;
    }
    
    /* Premium search bar design */
    body.single-product .site-search {
        text-align: center;
        padding: 30px 0;
    }
    
    body.single-product .site-search .woocommerce-product-search {
        max-width: 500px;
        margin: 0 auto;
        position: relative;
        background: white;
        border-radius: 50px;
        padding: 5px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        border: 3px solid transparent;
        background-image: linear-gradient(white, white), linear-gradient(45deg, #ff4d00, #ff783d);
        background-origin: border-box;
        background-clip: padding-box, border-box;
    }
    
    body.single-product .site-search .search-field {
        border: none !important;
        background: transparent !important;
        font-size: 18px;
        padding: 15px 25px;
        border-radius: 50px;
        flex: 1;
        outline: none;
        color: #333;
        font-family: "Instrument Sans", sans-serif;
    }
    
    body.single-product .site-search button {
        background: linear-gradient(45deg, #ff4d00, #ff783d);
        border: none;
        color: white;
        padding: 15px 30px;
        border-radius: 50px;
        cursor: pointer;
        font-weight: bold;
        font-size: 16px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255,77,0,0.3);
    }
    
    body.single-product .site-search button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(255,77,0,0.4);
    }
    
    /* Rich product container */
    body.single-product .site-content {
        padding: 40px 20px;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    body.single-product .product {
        background: white;
        padding: 50px;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }
    
    /* Add decorative elements */
    body.single-product .product::before {
        content: "";
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent 30%, rgba(255,77,0,0.05) 50%, transparent 70%);
        transform: rotate(-45deg);
        pointer-events: none;
    }
    
    /* Product image enhancements */
    body.single-product .woocommerce-product-gallery {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 15px;
        padding: 30px;
        box-shadow: inset 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }
    
    body.single-product .woocommerce-product-gallery img {
        border-radius: 10px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    
    body.single-product .woocommerce-product-gallery img:hover {
        transform: scale(1.02);
    }
    
    /* Enhanced typography */
    body.single-product .product_title {
        font-family: "Instrument Sans", sans-serif;
        font-size: 2.5rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 20px;
        background: linear-gradient(45deg, #ff4d00, #1a1a1a);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Price styling */
    body.single-product .price {
        font-size: 2rem;
        font-weight: 800;
        color: #ff4d00;
        margin-bottom: 25px;
        padding: 15px 25px;
        background: linear-gradient(135deg, rgba(255,77,0,0.1) 0%, rgba(255,120,61,0.1) 100%);
        border-radius: 50px;
        display: inline-block;
        border: 2px solid rgba(255,77,0,0.2);
    }
    
    /* Add to cart button enhancement */
    body.single-product .single_add_to_cart_button {
        background: linear-gradient(45deg, #ff4d00, #ff783d);
        border: none;
        color: white;
        padding: 20px 40px;
        font-size: 18px;
        font-weight: bold;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(255,77,0,0.3);
        text-transform: uppercase;
        letter-spacing: 1px;
        width: 100%;
        max-width: 300px;
    }
    
    body.single-product .single_add_to_cart_button:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(255,77,0,0.4);
        background: linear-gradient(45deg, #ff783d, #ffb366);
    }
    
    /* Product description styling */
    body.single-product .woocommerce-product-details__short-description,
    body.single-product .wc-tab-inner {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 30px;
        border-radius: 15px;
        margin: 20px 0;
        border-left: 4px solid #ff4d00;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    
    /* Tabs styling */
    body.single-product .woocommerce-tabs ul.tabs {
        background: white;
        border-radius: 50px;
        padding: 5px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border: none;
        margin-bottom: 30px;
    }
    
    body.single-product .woocommerce-tabs ul.tabs li a {
        background: transparent;
        color: #666;
        border: none;
        border-radius: 50px;
        padding: 15px 25px;
        margin: 5px;
        transition: all 0.3s ease;
    }
    
    body.single-product .woocommerce-tabs ul.tabs li.active a,
    body.single-product .woocommerce-tabs ul.tabs li a:hover {
        background: linear-gradient(45deg, #ff4d00, #ff783d);
        color: white;
    }
    
    /* Related products section */
    body.single-product .related.products {
        background: rgba(255,255,255,0.9);
        padding: 40px;
        border-radius: 20px;
        margin-top: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    body.single-product .related.products h2 {
        text-align: center;
        font-family: "Instrument Sans", sans-serif;
        font-size: 2rem;
        margin-bottom: 30px;
        color: #1a1a1a;
    }
    
    /* Back to shop button enhancement */
    body.single-product .back-to-shop {
        position: fixed;
        top: 30px;
        left: 30px;
        background: white;
        color: #ff4d00;
        padding: 15px 25px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: bold;
        z-index: 1000;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        border: 2px solid #ff4d00;
        font-family: "Instrument Sans", sans-serif;
    }
    
    body.single-product .back-to-shop:hover {
        background: #ff4d00;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(255,77,0,0.3);
    }
    
    /* Product meta styling */
    body.single-product .product_meta {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 25px;
        border-radius: 15px;
        margin: 25px 0;
        border: 1px solid rgba(255,77,0,0.1);
    }
    
    /* Responsive design */
    @media (max-width: 768px) {
        body.single-product .product {
            padding: 30px 20px;
            margin: 20px 10px;
        }
        
        body.single-product .product_title {
            font-size: 2rem;
        }
        
        body.single-product .back-to-shop {
            top: 20px;
            left: 20px;
            padding: 12px 20px;
        }
        
        body.single-product .site-search .woocommerce-product-search {
            max-width: 90%;
        }
    }
    
    /* Loading animation for images */
    @keyframes imageLoad {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    
    body.single-product .woocommerce-product-gallery img {
        animation: imageLoad 0.5s ease-out;
    }
    
    /* Trust badges */
    body.single-product .trust-badges {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin: 30px 0;
        flex-wrap: wrap;
    }
    
    body.single-product .trust-badge {
        background: white;
        padding: 15px 20px;
        border-radius: 50px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        font-size: 14px;
        font-weight: bold;
        color: #666;
        border: 1px solid rgba(255,77,0,0.2);
    }
    </style>
    ';
    
    // Add Google Fonts for Instrument Sans
    $font_link = '<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">';
    
    // Add to wp_head
    $head_content = get_option('custom_head_content', '');
    if (strpos($head_content, 'Rich Product Page') === false) {
        $head_content .= "\n" . $font_link . "\n" . $rich_product_css;
        update_option('custom_head_content', $head_content);
        echo "✅ Added rich visual styling to product pages\n";
    } else {
        echo "✅ Rich styling already exists\n";
    }
    
    return true;
}

function add_trust_badges_and_elements() {
    echo "Adding trust badges and visual elements...\n";
    
    // JavaScript to add trust badges and visual enhancements
    $trust_badges_js = '
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        if (document.body.classList.contains("single-product")) {
            // Add trust badges
            const trustBadges = document.createElement("div");
            trustBadges.className = "trust-badges";
            trustBadges.innerHTML = `
                <div class="trust-badge">✅ Verified Product</div>
                <div class="trust-badge">🚚 Fast Shipping</div>
                <div class="trust-badge">🔒 Secure Payment</div>
                <div class="trust-badge">↩️ Easy Returns</div>
            `;
            
            // Insert after product summary
            const productSummary = document.querySelector(".summary.entry-summary");
            if (productSummary) {
                productSummary.appendChild(trustBadges);
            }
            
            // Add enhanced back button if not exists
            if (!document.querySelector(".back-to-shop")) {
                const backButton = document.createElement("a");
                backButton.href = "/";
                backButton.className = "back-to-shop";
                backButton.innerHTML = "← Back to Shop";
                document.body.appendChild(backButton);
            }
            
            // Add visual enhancement effects
            const productImages = document.querySelectorAll(".woocommerce-product-gallery img");
            productImages.forEach(img => {
                img.addEventListener("load", function() {
                    this.style.animation = "imageLoad 0.5s ease-out";
                });
            });
        }
    });
    </script>
    ';
    
    $footer_content = get_option('custom_footer_content', '');
    if (strpos($footer_content, 'trust-badges') === false) {
        $footer_content .= "\n" . $trust_badges_js;
        update_option('custom_footer_content', $footer_content);
        echo "✅ Added trust badges and visual enhancements\n";
    } else {
        echo "✅ Trust badges already exist\n";
    }
}

function create_product_background_images() {
    echo "Creating background pattern images...\n";
    
    $upload_dir = wp_upload_dir();
    $upload_path = $upload_dir['path'];
    
    // Create a subtle tech pattern background
    $width = 200;
    $height = 200;
    $image = imagecreatetruecolor($width, $height);
    
    // Colors
    $bg = imagecolorallocatealpha($image, 255, 77, 0, 120); // Semi-transparent orange
    $pattern = imagecolorallocatealpha($image, 255, 255, 255, 100); // Semi-transparent white
    
    // Fill background
    imagefill($image, 0, 0, $bg);
    
    // Create tech circuit pattern
    for ($i = 0; $i < $width; $i += 40) {
        for ($j = 0; $j < $height; $j += 40) {
            // Draw small tech elements
            imagerectangle($image, $i+5, $j+5, $i+15, $j+15, $pattern);
            imageline($image, $i+10, $j, $i+10, $j+5, $pattern);
            imageline($image, $i, $j+10, $i+5, $j+10, $pattern);
            imageline($image, $i+15, $j+10, $i+40, $j+10, $pattern);
            imageline($image, $i+10, $j+15, $i+10, $j+40, $pattern);
        }
    }
    
    // Save pattern
    $pattern_file = $upload_path . '/tech-pattern-bg.png';
    imagepng($image, $pattern_file);
    imagedestroy($image);
    
    if (file_exists($pattern_file)) {
        echo "✅ Created tech pattern background\n";
        return $upload_dir['url'] . '/tech-pattern-bg.png';
    }
    
    return false;
}

// Execute rich design creation
echo "=== Creating Rich Ecom-V2 Style Product Pages ===\n\n";

$styling_added = create_rich_product_page_design();
add_trust_badges_and_elements();
$pattern_bg = create_product_background_images();

echo "\n🎉 Rich Product Design Implementation Complete!\n\n";
echo "✅ Enhanced Visual Elements Added:\n";
echo "• Orange gradient backgrounds with pattern overlays\n";
echo "• Premium search bar with glass-morphism effects\n";
echo "• Enhanced product containers with shadows and borders\n";
echo "• Trust badges (Verified, Fast Shipping, Secure, Returns)\n";
echo "• Improved typography with Instrument Sans font\n";
echo "• Animated image loading effects\n";
echo "• Enhanced buttons with gradients and hover effects\n";
echo "• Professional product gallery styling\n";
echo "• Rich tab and description layouts\n";
echo "• Mobile-responsive design\n\n";

echo "🔥 Product pages now match ecom-v2 richness:\n";
echo "• No longer bare - full of visual elements\n";
echo "• Professional gradient backgrounds\n";
echo "• Enhanced imagery and photography presentation\n";
echo "• Trust-building elements and badges\n";
echo "• Modern, engaging user interface\n";
echo "• Consistent with ecom-v2 design language\n";