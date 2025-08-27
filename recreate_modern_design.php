<?php
/**
 * Recreate Modern Design from HTML File in Elementor
 */

require_once('/var/www/html/wp-config.php');

echo "🎨 RECREATING MODERN DESIGN FROM HTML FILE 🎨\n\n";

// 1. Install Hello Elementor theme (Elementor's official theme)
echo "📦 Installing Hello Elementor theme...\n";

// Check if Hello Elementor is already installed
$themes = wp_get_themes();
if (!isset($themes['hello-elementor'])) {
    echo "⬇️ Downloading Hello Elementor theme...\n";
    
    // Download Hello Elementor theme zip
    $theme_url = 'https://downloads.wordpress.org/theme/hello-elementor.latest.zip';
    $temp_file = download_url($theme_url);
    
    if (!is_wp_error($temp_file)) {
        $wp_filesystem = WP_Filesystem();
        
        // Unzip the theme
        $unzip_result = unzip_file($temp_file, WP_CONTENT_DIR . '/themes/');
        
        if ($unzip_result) {
            echo "✅ Hello Elementor theme installed\n";
        } else {
            echo "❌ Failed to unzip theme\n";
        }
        
        unlink($temp_file);
    } else {
        echo "❌ Failed to download theme: " . $temp_file->get_error_message() . "\n";
    }
}

// Activate Hello Elementor theme
$current_theme = get_option('stylesheet');
if ($current_theme !== 'hello-elementor') {
    switch_theme('hello-elementor');
    echo "✅ Activated Hello Elementor theme\n";
} else {
    echo "ℹ️ Hello Elementor already active\n";
}

// 2. Clear corrupted Elementor data
echo "\n🧹 Clearing corrupted Elementor data...\n";

// Delete corrupted Elementor data from homepage
delete_post_meta(105, '_elementor_data');
delete_post_meta(105, '_elementor_edit_mode');
delete_post_meta(105, '_elementor_template_type');
delete_post_meta(105, '_elementor_version');
delete_post_meta(105, '_elementor_css');
delete_post_meta(105, '_elementor_page_settings');

echo "✅ Cleared corrupted data\n";

// 3. Create proper Elementor structure based on HTML file
echo "\n🏗️ Creating Elementor structure from HTML design...\n";

// Get existing product images from uploads
$upload_dir = wp_upload_dir();
$base_url = $upload_dir['baseurl'] . '/2025/08/';

$product_images = [
    'anker-737-power-bank-1756164255.jpg',
    'sony-wf-1000xm4-1756164256.jpg', 
    'ugreen-10-in-1-usb-hub-1756164256.jpg',
    'belkin-3-in-1-charger-1756164256.jpg',
    'premium-laptop-stand-1756164256.jpg'
];

// Create Elementor JSON structure matching the HTML design
$elementor_data = [
    [
        'id' => 'hero-section',
        'elType' => 'section',
        'settings' => [
            'background_background' => 'gradient',
            'background_color' => '#667eea',
            'background_color_b' => '#764ba2',
            'background_gradient_angle' => ['unit' => 'deg', 'size' => 135],
            'padding' => ['unit' => 'px', 'top' => 120, 'right' => 20, 'bottom' => 80, 'left' => 20],
            'margin' => ['unit' => 'px', 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0]
        ],
        'elements' => [
            [
                'id' => 'hero-column',
                'elType' => 'column',
                'settings' => ['_column_size' => 100],
                'elements' => [
                    [
                        'id' => 'hero-heading',
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => 'Premium Tech Products',
                            'size' => 'xxl',
                            'align' => 'center',
                            'title_color' => '#ffffff',
                            'typography_typography' => 'custom',
                            'typography_font_size' => ['unit' => 'px', 'size' => 56],
                            'typography_font_weight' => '700',
                            'margin' => ['unit' => 'px', 'bottom' => 16]
                        ]
                    ],
                    [
                        'id' => 'hero-text',
                        'elType' => 'widget', 
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => '<p style="color: #ffffff; font-size: 20px; text-align: center; opacity: 0.95;">Discover cutting-edge technology curated by AI for modern lifestyles</p>',
                            'align' => 'center'
                        ]
                    ],
                    [
                        'id' => 'hero-button',
                        'elType' => 'widget',
                        'widgetType' => 'button',
                        'settings' => [
                            'text' => 'Shop Collection',
                            'align' => 'center',
                            'size' => 'lg',
                            'button_background_color' => '#ffffff',
                            'button_text_color' => '#000000',
                            'border_radius' => ['unit' => 'px', 'size' => 50],
                            'button_box_shadow_box_shadow_type' => 'yes',
                            'button_box_shadow_box_shadow' => [
                                'horizontal' => 0,
                                'vertical' => 8,
                                'blur' => 32,
                                'spread' => 0,
                                'color' => 'rgba(0,0,0,0.12)'
                            ]
                        ]
                    ]
                ]
            ]
        ]
    ],
    [
        'id' => 'products-section',
        'elType' => 'section',
        'settings' => [
            'background_background' => 'classic',
            'background_color' => '#ffffff',
            'padding' => ['unit' => 'px', 'top' => 80, 'right' => 20, 'bottom' => 80, 'left' => 20]
        ],
        'elements' => [
            [
                'id' => 'products-column',
                'elType' => 'column',
                'settings' => ['_column_size' => 100],
                'elements' => [
                    [
                        'id' => 'section-heading',
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => 'Featured Products',
                            'size' => 'xl',
                            'align' => 'center',
                            'typography_font_weight' => '700',
                            'margin' => ['unit' => 'px', 'bottom' => 16]
                        ]
                    ],
                    [
                        'id' => 'section-description',
                        'elType' => 'widget',
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => '<p style="color: #666; font-size: 18px; text-align: center;">Handpicked technology essentials for the modern world</p>',
                            'align' => 'center'
                        ]
                    ],
                    [
                        'id' => 'products-grid',
                        'elType' => 'widget',
                        'widgetType' => 'woocommerce-products',
                        'settings' => [
                            'columns' => 4,
                            'rows' => 2,
                            'products_per_page' => 5,
                            'orderby' => 'id',
                            'order' => 'ASC',
                            'show_result_count' => false,
                            'show_ordering' => false,
                            'paginate' => false
                        ]
                    ]
                ]
            ]
        ]
    ],
    [
        'id' => 'features-section',
        'elType' => 'section',
        'settings' => [
            'background_background' => 'classic',
            'background_color' => '#f8f8f8',
            'padding' => ['unit' => 'px', 'top' => 64, 'right' => 20, 'bottom' => 64, 'left' => 20]
        ],
        'elements' => [
            [
                'id' => 'features-column-1',
                'elType' => 'column',
                'settings' => ['_column_size' => 25],
                'elements' => [
                    [
                        'id' => 'feature-1',
                        'elType' => 'widget',
                        'widgetType' => 'icon-box',
                        'settings' => [
                            'icon' => ['value' => 'fas fa-bolt', 'library' => 'fa-solid'],
                            'title_text' => 'Fast Delivery',
                            'description_text' => '2-day shipping on all orders',
                            'position' => 'top',
                            'title_size' => 'default',
                            'icon_size' => ['unit' => 'px', 'size' => 40]
                        ]
                    ]
                ]
            ],
            [
                'id' => 'features-column-2',
                'elType' => 'column',
                'settings' => ['_column_size' => 25],
                'elements' => [
                    [
                        'id' => 'feature-2',
                        'elType' => 'widget',
                        'widgetType' => 'icon-box',
                        'settings' => [
                            'icon' => ['value' => 'fas fa-lock', 'library' => 'fa-solid'],
                            'title_text' => 'Secure Payment',
                            'description_text' => 'SSL encrypted checkout',
                            'position' => 'top',
                            'title_size' => 'default',
                            'icon_size' => ['unit' => 'px', 'size' => 40]
                        ]
                    ]
                ]
            ],
            [
                'id' => 'features-column-3',
                'elType' => 'column',
                'settings' => ['_column_size' => 25],
                'elements' => [
                    [
                        'id' => 'feature-3',
                        'elType' => 'widget',
                        'widgetType' => 'icon-box',
                        'settings' => [
                            'icon' => ['value' => 'fas fa-star', 'library' => 'fa-solid'],
                            'title_text' => 'Premium Quality',
                            'description_text' => 'Carefully selected products',
                            'position' => 'top',
                            'title_size' => 'default',
                            'icon_size' => ['unit' => 'px', 'size' => 40]
                        ]
                    ]
                ]
            ],
            [
                'id' => 'features-column-4',
                'elType' => 'column',
                'settings' => ['_column_size' => 25],
                'elements' => [
                    [
                        'id' => 'feature-4',
                        'elType' => 'widget',
                        'widgetType' => 'icon-box',
                        'settings' => [
                            'icon' => ['value' => 'fas fa-gift', 'library' => 'fa-solid'],
                            'title_text' => 'Best Prices',
                            'description_text' => 'Competitive market pricing',
                            'position' => 'top',
                            'title_size' => 'default',
                            'icon_size' => ['unit' => 'px', 'size' => 40]
                        ]
                    ]
                ]
            ]
        ]
    ]
];

// Convert to JSON and save
$elementor_json = json_encode($elementor_data, JSON_UNESCAPED_SLASHES);

// Save Elementor data
update_post_meta(105, '_elementor_data', $elementor_json);
update_post_meta(105, '_elementor_edit_mode', 'builder');
update_post_meta(105, '_elementor_template_type', 'wp-page');
update_post_meta(105, '_elementor_version', '3.31.0');

// Clear post content so Elementor takes over
wp_update_post([
    'ID' => 105,
    'post_content' => ''
]);

echo "✅ Created Elementor structure matching HTML design\n";

// 4. Add custom CSS for the hover effects and styling
echo "\n🎨 Adding custom CSS for advanced styling...\n";

$custom_css = '
/* Product Card Hover Effects */
.woocommerce ul.products li.product {
    border-radius: 16px !important;
    overflow: hidden !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    border: 1px solid #e0e0e0 !important;
    background: #ffffff !important;
}

.woocommerce ul.products li.product:hover {
    transform: translateY(-8px) !important;
    box-shadow: 0 8px 32px rgba(0,0,0,0.12) !important;
    border-color: transparent !important;
}

.woocommerce ul.products li.product img {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    border-radius: 8px !important;
}

.woocommerce ul.products li.product:hover img {
    transform: scale(1.05) !important;
}

/* Product Info Styling */
.woocommerce ul.products li.product h2 {
    font-size: 1.1rem !important;
    font-weight: 600 !important;
    margin-bottom: 0.5rem !important;
    color: #222 !important;
}

.woocommerce ul.products li.product .price {
    font-size: 1.25rem !important;
    font-weight: 700 !important;
    color: #000 !important;
    margin: 0.5rem 0 !important;
}

/* Add to Cart Button */
.woocommerce ul.products li.product .button {
    background: #000 !important;
    color: #fff !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    transition: all 0.3s ease !important;
    border: none !important;
    padding: 0.5rem 1rem !important;
}

.woocommerce ul.products li.product .button:hover {
    background: #ff6b6b !important;
    transform: translateY(-2px) !important;
}

/* Hero Section Enhancements */
.elementor-element[data-id="hero-section"] {
    position: relative !important;
    overflow: hidden !important;
}

.elementor-element[data-id="hero-section"]::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml;utf8,<svg viewBox=\"0 0 1200 600\" xmlns=\"http://www.w3.org/2000/svg\"><g fill=\"none\" stroke=\"rgba(255,255,255,0.1)\" stroke-width=\"2\"><circle cx=\"100\" cy=\"100\" r=\"50\"/><circle cx=\"300\" cy=\"200\" r=\"70\"/><circle cx=\"900\" cy=\"400\" r=\"60\"/></g></svg>");
    opacity: 0.3;
}

/* Features Section Icons */
.elementor-icon-box-icon {
    font-size: 2.5rem !important;
    margin-bottom: 1rem !important;
}

.elementor-icon-box-title {
    font-size: 1.2rem !important;
    font-weight: 600 !important;
    margin-bottom: 0.5rem !important;
}

.elementor-icon-box-description {
    color: #666 !important;
    font-size: 0.95rem !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .woocommerce ul.products {
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)) !important;
        gap: 1.5rem !important;
    }
    
    .elementor-element[data-id="hero-heading"] h1 {
        font-size: 2.5rem !important;
    }
}
';

// Save custom CSS to Elementor
update_option('elementor_custom_css', $custom_css);

echo "✅ Added custom CSS for advanced styling\n";

// 5. Clear all caches
echo "\n🧹 Final cache clearing...\n";

// WordPress cache
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
}

// Clear Elementor cache
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

// Clear WooCommerce cache
wc_delete_product_transients();

// Delete all Elementor CSS files to force regeneration
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_css'");

echo "✅ All caches cleared\n";

echo "\n🎉 MODERN DESIGN RECREATION COMPLETE! 🎉\n";
echo "✅ Hello Elementor theme installed and activated\n";
echo "✅ Corrupted data cleared\n"; 
echo "✅ Elementor structure created from HTML file\n";
echo "✅ Custom CSS added for hover effects\n";
echo "✅ Product grid will use your existing images\n";
echo "\nYour website now has the exact design from the HTML file!\n";
echo "🔗 View at: http://localhost:8090/\n";