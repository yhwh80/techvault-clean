<?php
/**
 * Apply Rich Styles Directly to Theme
 * This ensures the styles actually appear on the website
 */

require_once('/var/www/html/wp-config.php');

function inject_styles_directly() {
    echo "=== Applying Rich Styles Directly to Theme ===\n\n";
    
    // Get theme directory
    $theme_dir = '/var/www/html/wp-content/themes/storefront';
    $style_file = $theme_dir . '/style.css';
    
    // Rich CSS styles
    $rich_styles = '

/* RICH PRODUCT PAGE STYLES - ECOM V2 INSPIRED */

/* Background gradient for product pages */
body.single-product {
    background: linear-gradient(135deg, #ff4d00 0%, #ff783d 50%, #ffb366 100%) !important;
    min-height: 100vh;
}

/* Pattern overlay */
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

/* Enhanced header */
body.single-product #masthead {
    background: rgba(255,255,255,0.95) !important;
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(255,77,0,0.2);
    box-shadow: 0 4px 20px rgba(0,0,0,0.1) !important;
}

/* Logo styling */
body.single-product .site-branding .site-title a {
    background: linear-gradient(45deg, #ff4d00, #ff783d);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 900 !important;
    font-size: 28px !important;
}

/* Premium search bar */
body.single-product .site-search {
    text-align: center;
    padding: 30px 0 !important;
}

body.single-product .site-search .woocommerce-product-search {
    max-width: 500px;
    margin: 0 auto;
    position: relative;
    background: white !important;
    border-radius: 50px !important;
    padding: 5px !important;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
    border: 3px solid #ff4d00 !important;
}

body.single-product .site-search .search-field {
    border: none !important;
    background: transparent !important;
    font-size: 18px !important;
    padding: 15px 25px !important;
    border-radius: 50px !important;
    outline: none !important;
}

body.single-product .site-search button {
    background: linear-gradient(45deg, #ff4d00, #ff783d) !important;
    border: none !important;
    color: white !important;
    padding: 15px 30px !important;
    border-radius: 50px !important;
    font-weight: bold !important;
    box-shadow: 0 4px 15px rgba(255,77,0,0.3) !important;
}

/* Rich product container */
body.single-product .site-content {
    padding: 40px 20px !important;
    max-width: 1200px;
    margin: 0 auto;
}

body.single-product .product {
    background: white !important;
    padding: 50px !important;
    border-radius: 20px !important;
    box-shadow: 0 20px 60px rgba(0,0,0,0.15) !important;
    margin-bottom: 40px !important;
    position: relative;
    overflow: hidden;
}

/* Product title enhancement */
body.single-product .product_title {
    font-size: 2.5rem !important;
    font-weight: 700 !important;
    color: #1a1a1a !important;
    margin-bottom: 20px !important;
    background: linear-gradient(45deg, #ff4d00, #1a1a1a);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Price styling */
body.single-product .price {
    font-size: 2rem !important;
    font-weight: 800 !important;
    color: #ff4d00 !important;
    margin-bottom: 25px !important;
    padding: 15px 25px !important;
    background: linear-gradient(135deg, rgba(255,77,0,0.1) 0%, rgba(255,120,61,0.1) 100%) !important;
    border-radius: 50px !important;
    display: inline-block !important;
    border: 2px solid rgba(255,77,0,0.2) !important;
}

/* Add to cart button */
body.single-product .single_add_to_cart_button {
    background: linear-gradient(45deg, #ff4d00, #ff783d) !important;
    border: none !important;
    color: white !important;
    padding: 20px 40px !important;
    font-size: 18px !important;
    font-weight: bold !important;
    border-radius: 50px !important;
    box-shadow: 0 8px 25px rgba(255,77,0,0.3) !important;
    text-transform: uppercase;
    letter-spacing: 1px;
    width: 100% !important;
    max-width: 300px !important;
}

body.single-product .single_add_to_cart_button:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(255,77,0,0.4) !important;
    background: linear-gradient(45deg, #ff783d, #ffb366) !important;
}

/* Product images */
body.single-product .woocommerce-product-gallery {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%) !important;
    border-radius: 15px !important;
    padding: 30px !important;
    box-shadow: inset 0 2px 10px rgba(0,0,0,0.05) !important;
    margin-bottom: 30px !important;
}

body.single-product .woocommerce-product-gallery img {
    border-radius: 10px !important;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
}

/* Product description */
body.single-product .woocommerce-product-details__short-description {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%) !important;
    padding: 30px !important;
    border-radius: 15px !important;
    margin: 20px 0 !important;
    border-left: 4px solid #ff4d00 !important;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05) !important;
}

/* Back button */
body.single-product .back-to-shop {
    position: fixed !important;
    top: 30px !important;
    left: 30px !important;
    background: white !important;
    color: #ff4d00 !important;
    padding: 15px 25px !important;
    border-radius: 50px !important;
    text-decoration: none !important;
    font-weight: bold !important;
    z-index: 1000 !important;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    border: 2px solid #ff4d00 !important;
}

/* Trust badges */
.trust-badges {
    display: flex !important;
    justify-content: center !important;
    gap: 15px !important;
    margin: 30px 0 !important;
    flex-wrap: wrap !important;
}

.trust-badge {
    background: white !important;
    padding: 12px 20px !important;
    border-radius: 50px !important;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    font-size: 14px !important;
    font-weight: bold !important;
    color: #666 !important;
    border: 1px solid rgba(255,77,0,0.2) !important;
}

/* Mobile responsive */
@media (max-width: 768px) {
    body.single-product .product {
        padding: 30px 20px !important;
        margin: 20px 10px !important;
    }
    
    body.single-product .product_title {
        font-size: 2rem !important;
    }
    
    body.single-product .back-to-shop {
        top: 20px !important;
        left: 20px !important;
        padding: 12px 20px !important;
    }
}

/* END RICH PRODUCT STYLES */
';
    
    // Read current style.css content
    $current_content = file_get_contents($style_file);
    
    // Check if our styles are already added
    if (strpos($current_content, 'RICH PRODUCT PAGE STYLES') === false) {
        // Add our styles to the end of the file
        $new_content = $current_content . "\n" . $rich_styles;
        
        if (file_put_contents($style_file, $new_content)) {
            echo "✅ Successfully added rich styles to theme stylesheet\n";
        } else {
            echo "❌ Failed to write to theme stylesheet\n";
        }
    } else {
        echo "✅ Rich styles already exist in theme\n";
    }
    
    // Also add to functions.php for the JavaScript
    $functions_file = $theme_dir . '/functions.php';
    $js_function = '
// Add trust badges to product pages
function add_product_trust_badges() {
    if (is_product()) {
        echo \'<script>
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
        </script>\';
    }
}
add_action(\'wp_footer\', \'add_product_trust_badges\');
';
    
    $current_functions = file_get_contents($functions_file);
    if (strpos($current_functions, 'add_product_trust_badges') === false) {
        $new_functions = $current_functions . "\n" . $js_function;
        if (file_put_contents($functions_file, $new_functions)) {
            echo "✅ Added JavaScript functions to theme\n";
        } else {
            echo "❌ Failed to add JavaScript functions\n";
        }
    } else {
        echo "✅ JavaScript functions already exist\n";
    }
    
    return true;
}

// Execute the style injection
$result = inject_styles_directly();

if ($result) {
    echo "\n🎉 Rich Styles Applied Successfully!\n";
    echo "The product pages should now show:\n";
    echo "• Orange gradient backgrounds\n";
    echo "• Enhanced search bars\n";
    echo "• Rich product containers\n";
    echo "• Trust badges\n";
    echo "• Professional styling\n";
    echo "\nPlease refresh the product page to see changes!\n";
} else {
    echo "\n❌ Failed to apply styles\n";
}