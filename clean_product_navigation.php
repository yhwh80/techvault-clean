<?php
/**
 * Clean Product Page Navigation
 * Hides navigation menu and other elements below search on product pages
 */

require_once('/var/www/html/wp-config.php');

function add_clean_product_page_styles() {
    echo "=== Adding Clean Product Page Styles ===\n\n";
    
    // CSS to hide navigation and other elements on product pages
    $clean_product_css = '
    <style type="text/css">
    /* Hide navigation menu on product pages */
    body.single-product .storefront-primary-navigation,
    body.single-product .main-navigation,
    body.single-product .menu {
        display: none !important;
    }
    
    /* Hide page menu items on product pages */
    body.single-product .page_item,
    body.single-product .menu-item {
        display: none !important;
    }
    
    /* Keep only essential header elements on product pages */
    body.single-product #masthead {
        padding-bottom: 0 !important;
    }
    
    body.single-product .site-branding {
        display: block !important;
    }
    
    body.single-product .site-search {
        display: block !important;
        margin-bottom: 20px;
    }
    
    body.single-product #site-header-cart {
        display: block !important;
    }
    
    /* Clean up product page layout */
    body.single-product .site-content {
        padding-top: 20px !important;
    }
    
    /* Hide breadcrumbs on product pages for cleaner look */
    body.single-product .woocommerce-breadcrumb {
        display: none !important;
    }
    
    /* Style the product page for better focus */
    body.single-product .product {
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    
    /* Clean search bar styling */
    body.single-product .site-search .woocommerce-product-search {
        max-width: 400px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        background: white;
        border: 2px solid #ff4d00;
        border-radius: 25px;
        padding: 8px 15px;
    }
    
    body.single-product .site-search .search-field {
        border: none !important;
        background: transparent !important;
        font-size: 16px;
        flex: 1;
        outline: none;
    }
    
    body.single-product .site-search button {
        background: #ff4d00;
        border: none;
        color: white;
        padding: 8px 15px;
        border-radius: 15px;
        cursor: pointer;
        font-weight: bold;
    }
    
    body.single-product .site-search button:hover {
        background: #ff783d;
    }
    
    /* Add back to shop button */
    body.single-product .back-to-shop {
        position: fixed;
        top: 20px;
        left: 20px;
        background: #ff4d00;
        color: white;
        padding: 10px 20px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: bold;
        z-index: 1000;
        transition: all 0.3s ease;
    }
    
    body.single-product .back-to-shop:hover {
        background: #ff783d;
        color: white;
        text-decoration: none;
        transform: scale(1.05);
    }
    </style>
    ';
    
    // Insert into wp_head
    $head_content = get_option('custom_head_content', '');
    $head_content .= $clean_product_css;
    update_option('custom_head_content', $head_content);
    
    echo "✅ Added clean product page styles\n";
    
    return $clean_product_css;
}

function add_back_to_shop_button() {
    echo "Adding back to shop functionality...\n";
    
    // JavaScript to add back button dynamically
    $back_button_js = "
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if (document.body.classList.contains('single-product')) {
            // Create back to shop button
            var backButton = document.createElement('a');
            backButton.href = '/';
            backButton.className = 'back-to-shop';
            backButton.innerHTML = '← Back to Shop';
            backButton.style.cssText = `
                position: fixed;
                top: 20px;
                left: 20px;
                background: #ff4d00;
                color: white;
                padding: 10px 20px;
                border-radius: 20px;
                text-decoration: none;
                font-weight: bold;
                z-index: 1000;
                transition: all 0.3s ease;
            `;
            
            backButton.addEventListener('mouseover', function() {
                this.style.background = '#ff783d';
                this.style.transform = 'scale(1.05)';
            });
            
            backButton.addEventListener('mouseout', function() {
                this.style.background = '#ff4d00';
                this.style.transform = 'scale(1)';
            });
            
            document.body.appendChild(backButton);
        }
    });
    </script>
    ";
    
    $footer_content = get_option('custom_footer_content', '');
    $footer_content .= $back_button_js;
    update_option('custom_footer_content', $footer_content);
    
    echo "✅ Added back to shop button functionality\n";
    
    return $back_button_js;
}

function inject_styles_into_theme() {
    echo "Injecting styles into active theme...\n";
    
    // Get current theme directory
    $theme_dir = get_template_directory();
    $functions_file = $theme_dir . '/functions.php';
    
    // Custom function to add to functions.php
    $custom_function = '
// Clean Product Page Navigation
function add_clean_product_styles() {
    if (is_product()) {
        echo \'<style>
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
        </style>\';
    }
}
add_action(\'wp_head\', \'add_clean_product_styles\');

// Add back to shop button
function add_back_to_shop_button() {
    if (is_product()) {
        echo \'<a href="/\' . \'" class="back-to-shop" style="position:fixed;top:20px;left:20px;background:#ff4d00;color:white;padding:10px 20px;border-radius:20px;text-decoration:none;font-weight:bold;z-index:1000;">← Back to Shop</a>\';
    }
}
add_action(\'wp_body_open\', \'add_back_to_shop_button\');
';
    
    // Check if we can modify functions.php
    if (is_writable($functions_file)) {
        $current_content = file_get_contents($functions_file);
        
        // Only add if not already present
        if (strpos($current_content, 'add_clean_product_styles') === false) {
            $new_content = $current_content . "\n" . $custom_function;
            file_put_contents($functions_file, $new_content);
            echo "✅ Added custom functions to theme\n";
        } else {
            echo "✅ Custom functions already exist in theme\n";
        }
    } else {
        echo "⚠️ Could not write to functions.php, using alternative method\n";
        
        // Alternative: Add to WordPress customizer
        $custom_css = '
        .single-product .storefront-primary-navigation,
        .single-product .main-navigation,
        .single-product .menu { 
            display: none !important; 
        }
        
        .single-product .site-search {
            text-align: center;
            padding: 20px 0;
        }
        
        .single-product .woocommerce-breadcrumb { 
            display: none !important; 
        }
        ';
        
        $existing_css = get_theme_mod('custom_css', '');
        $new_css = $existing_css . "\n" . $custom_css;
        set_theme_mod('custom_css', $new_css);
        
        echo "✅ Added styles via WordPress customizer\n";
    }
}

// Execute the clean navigation setup
echo "=== Setting Up Clean Product Page Navigation ===\n\n";

$styles = add_clean_product_page_styles();
$button_js = add_back_to_shop_button();
inject_styles_into_theme();

echo "\n🎉 Clean Product Navigation Setup Complete!\n";
echo "Changes made:\n";
echo "✓ Hidden navigation menu on product pages\n";
echo "✓ Hidden page menu items on product pages\n"; 
echo "✓ Kept search bar visible and styled\n";
echo "✓ Added back to shop button\n";
echo "✓ Cleaned up product page layout\n";
echo "✓ Hidden breadcrumbs for cleaner look\n";

echo "\nNow when users click product items:\n";
echo "→ Navigation menu disappears\n";
echo "→ Only search bar and cart remain visible\n";
echo "→ Clean product focus with back button\n";
echo "→ Professional, distraction-free layout\n";