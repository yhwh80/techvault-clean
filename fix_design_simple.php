<?php
/**
 * Fix Design - Simple Approach
 */

require_once('/var/www/html/wp-config.php');
require_once(ABSPATH . 'wp-admin/includes/file.php');
require_once(ABSPATH . 'wp-admin/includes/theme.php');

echo "🎨 RECREATING MODERN DESIGN - SIMPLE APPROACH 🎨\n\n";

// 1. Clear corrupted Elementor data
echo "🧹 Clearing corrupted Elementor data...\n";

delete_post_meta(105, '_elementor_data');
delete_post_meta(105, '_elementor_edit_mode');
delete_post_meta(105, '_elementor_template_type');
delete_post_meta(105, '_elementor_version');
delete_post_meta(105, '_elementor_css');

echo "✅ Cleared corrupted data\n";

// 2. Create simple but effective Elementor structure
echo "\n🏗️ Creating Elementor structure from HTML design...\n";

// Create proper Elementor JSON structure
$elementor_data = [
    [
        'id' => 'hero_section',
        'elType' => 'section',
        'settings' => [
            'background_background' => 'gradient',
            'background_color' => '#667eea',
            'background_color_b' => '#764ba2',
            'background_gradient_angle' => [
                'unit' => 'deg',
                'size' => 135,
                'sizes' => []
            ],
            'padding' => [
                'unit' => 'px',
                'top' => '120',
                'right' => '20',
                'bottom' => '80',
                'left' => '20',
                'isLinked' => false
            ]
        ],
        'elements' => [
            [
                'id' => 'hero_column',
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 100,
                    '_inline_size' => null
                ],
                'elements' => [
                    [
                        'id' => 'hero_heading',
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => 'Premium Tech Products',
                            'size' => 'xxl',
                            'align' => 'center',
                            'title_color' => '#ffffff',
                            'typography_typography' => 'custom',
                            'typography_font_size' => [
                                'unit' => 'px',
                                'size' => 56,
                                'sizes' => []
                            ],
                            'typography_font_weight' => '700'
                        ]
                    ],
                    [
                        'id' => 'hero_text',
                        'elType' => 'widget',
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => '<p style="color: #ffffff; font-size: 20px; text-align: center; opacity: 0.95; margin-bottom: 30px;">Discover cutting-edge technology curated for modern lifestyles</p>',
                            'align' => 'center'
                        ]
                    ],
                    [
                        'id' => 'hero_button',
                        'elType' => 'widget',
                        'widgetType' => 'button',
                        'settings' => [
                            'text' => 'Shop Collection',
                            'align' => 'center',
                            'size' => 'lg',
                            'button_background_color' => '#ffffff',
                            'button_text_color' => '#000000',
                            'border_radius' => [
                                'unit' => 'px',
                                'top' => '50',
                                'right' => '50',
                                'bottom' => '50',
                                'left' => '50',
                                'isLinked' => true
                            ]
                        ]
                    ]
                ]
            ]
        ]
    ],
    [
        'id' => 'products_section',
        'elType' => 'section',
        'settings' => [
            'background_background' => 'classic',
            'background_color' => '#ffffff',
            'padding' => [
                'unit' => 'px',
                'top' => '80',
                'right' => '20',
                'bottom' => '80',
                'left' => '20',
                'isLinked' => false
            ]
        ],
        'elements' => [
            [
                'id' => 'products_column',
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 100,
                    '_inline_size' => null
                ],
                'elements' => [
                    [
                        'id' => 'products_heading',
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => 'Featured Products',
                            'size' => 'xl',
                            'align' => 'center',
                            'typography_font_weight' => '700',
                            'margin' => [
                                'unit' => 'px',
                                'bottom' => '16',
                                'isLinked' => false
                            ]
                        ]
                    ],
                    [
                        'id' => 'products_description',
                        'elType' => 'widget',
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => '<p style="color: #666; font-size: 18px; text-align: center; margin-bottom: 50px;">Handpicked technology essentials for the modern world</p>',
                            'align' => 'center'
                        ]
                    ],
                    [
                        'id' => 'woo_products',
                        'elType' => 'widget',
                        'widgetType' => 'woocommerce-products',
                        'settings' => [
                            'columns' => 4,
                            'rows' => 2,
                            'products_per_page' => 5,
                            'orderby' => 'id',
                            'order' => 'ASC',
                            'show_result_count' => '',
                            'show_ordering' => '',
                            'paginate' => ''
                        ]
                    ]
                ]
            ]
        ]
    ],
    [
        'id' => 'features_section',
        'elType' => 'section',
        'settings' => [
            'background_background' => 'classic',
            'background_color' => '#f8f8f8',
            'padding' => [
                'unit' => 'px',
                'top' => '64',
                'right' => '20',
                'bottom' => '64',
                'left' => '20',
                'isLinked' => false
            ]
        ],
        'elements' => [
            [
                'id' => 'feature_col_1',
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 25,
                    '_inline_size' => null
                ],
                'elements' => [
                    [
                        'id' => 'feature_1',
                        'elType' => 'widget',
                        'widgetType' => 'icon-box',
                        'settings' => [
                            'icon' => [
                                'value' => 'fas fa-bolt',
                                'library' => 'fa-solid'
                            ],
                            'title_text' => 'Fast Delivery',
                            'description_text' => '2-day shipping on all orders',
                            'position' => 'top',
                            'icon_size' => [
                                'unit' => 'px',
                                'size' => 40,
                                'sizes' => []
                            ]
                        ]
                    ]
                ]
            ],
            [
                'id' => 'feature_col_2', 
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 25,
                    '_inline_size' => null
                ],
                'elements' => [
                    [
                        'id' => 'feature_2',
                        'elType' => 'widget',
                        'widgetType' => 'icon-box',
                        'settings' => [
                            'icon' => [
                                'value' => 'fas fa-lock',
                                'library' => 'fa-solid'
                            ],
                            'title_text' => 'Secure Payment',
                            'description_text' => 'SSL encrypted checkout',
                            'position' => 'top',
                            'icon_size' => [
                                'unit' => 'px',
                                'size' => 40,
                                'sizes' => []
                            ]
                        ]
                    ]
                ]
            ],
            [
                'id' => 'feature_col_3',
                'elType' => 'column', 
                'settings' => [
                    '_column_size' => 25,
                    '_inline_size' => null
                ],
                'elements' => [
                    [
                        'id' => 'feature_3',
                        'elType' => 'widget',
                        'widgetType' => 'icon-box',
                        'settings' => [
                            'icon' => [
                                'value' => 'fas fa-star',
                                'library' => 'fa-solid'
                            ],
                            'title_text' => 'Premium Quality',
                            'description_text' => 'Carefully selected products',
                            'position' => 'top',
                            'icon_size' => [
                                'unit' => 'px',
                                'size' => 40,
                                'sizes' => []
                            ]
                        ]
                    ]
                ]
            ],
            [
                'id' => 'feature_col_4',
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 25,
                    '_inline_size' => null
                ],
                'elements' => [
                    [
                        'id' => 'feature_4',
                        'elType' => 'widget',
                        'widgetType' => 'icon-box',
                        'settings' => [
                            'icon' => [
                                'value' => 'fas fa-gift',
                                'library' => 'fa-solid'
                            ],
                            'title_text' => 'Best Prices',
                            'description_text' => 'Competitive market pricing',
                            'position' => 'top',
                            'icon_size' => [
                                'unit' => 'px',
                                'size' => 40,
                                'sizes' => []
                            ]
                        ]
                    ]
                ]
            ]
        ]
    ]
];

// Convert to JSON and save to database
$elementor_json = json_encode($elementor_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

// Save to homepage
update_post_meta(105, '_elementor_data', $elementor_json);
update_post_meta(105, '_elementor_edit_mode', 'builder');
update_post_meta(105, '_elementor_template_type', 'wp-page');
update_post_meta(105, '_elementor_version', '3.31.0');

// Clear post content
wp_update_post([
    'ID' => 105,
    'post_content' => ''
]);

echo "✅ Created Elementor structure\n";

// 3. Add custom CSS for styling that matches the HTML file
echo "\n🎨 Adding custom CSS...\n";

$custom_css = '
/* Reset and Base Styles */
.elementor-section.elementor-section-boxed > .elementor-container {
    max-width: 1200px;
}

/* Hero Section Styling */
.elementor-element[data-id="hero_section"] {
    position: relative;
    overflow: hidden;
}

.elementor-element[data-id="hero_section"]::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg viewBox=\"0 0 1200 600\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" stroke=\"rgba(255,255,255,0.1)\" stroke-width=\"2\"%3E%3Ccircle cx=\"100\" cy=\"100\" r=\"50\"/%3E%3Ccircle cx=\"300\" cy=\"200\" r=\"70\"/%3E%3Ccircle cx=\"900\" cy=\"400\" r=\"60\"/%3E%3C/g%3E%3C/svg%3E") no-repeat center center;
    opacity: 0.3;
    pointer-events: none;
}

.elementor-element[data-id="hero_button"] .elementor-button {
    box-shadow: 0 8px 32px rgba(0,0,0,0.12) !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

.elementor-element[data-id="hero_button"] .elementor-button:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 12px 40px rgba(0,0,0,0.15) !important;
}

/* Product Grid Styling */
.woocommerce ul.products li.product {
    background: #ffffff !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    border: 1px solid #e0e0e0 !important;
    position: relative !important;
    margin-bottom: 2rem !important;
}

.woocommerce ul.products li.product:hover {
    transform: translateY(-8px) !important;
    box-shadow: 0 8px 32px rgba(0,0,0,0.12) !important;
    border-color: transparent !important;
}

.woocommerce ul.products li.product a img {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    height: 280px !important;
    object-fit: cover !important;
    background: #f8f8f8 !important;
}

.woocommerce ul.products li.product:hover a img {
    transform: scale(1.05) !important;
}

.woocommerce ul.products li.product h2 {
    font-size: 1.1rem !important;
    font-weight: 600 !important;
    margin: 1.5rem 0 0.5rem 0 !important;
    color: #222 !important;
    line-height: 1.3 !important;
}

.woocommerce ul.products li.product .price {
    font-size: 1.25rem !important;
    font-weight: 700 !important;
    color: #000 !important;
    margin: 1rem 0 !important;
}

.woocommerce ul.products li.product .button {
    background: #000 !important;
    color: #fff !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    transition: all 0.3s ease !important;
    border: none !important;
    padding: 0.5rem 1rem !important;
    width: auto !important;
    display: inline-block !important;
}

.woocommerce ul.products li.product .button:hover {
    background: #ff6b6b !important;
    transform: translateY(-2px) !important;
    color: #fff !important;
}

/* Features Section */
.elementor-element[data-id="features_section"] .elementor-icon-box-wrapper {
    text-align: center !important;
    padding: 2rem !important;
}

.elementor-element[data-id="features_section"] .elementor-icon-box-icon {
    margin-bottom: 1rem !important;
}

.elementor-element[data-id="features_section"] .elementor-icon-box-title {
    font-size: 1.2rem !important;
    font-weight: 600 !important;
    margin-bottom: 0.5rem !important;
}

.elementor-element[data-id="features_section"] .elementor-icon-box-description {
    color: #666 !important;
    font-size: 0.95rem !important;
}

/* Responsive */
@media (max-width: 768px) {
    .elementor-element[data-id="hero_heading"] h1 {
        font-size: 2.5rem !important;
    }
    
    .woocommerce ul.products {
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)) !important;
        gap: 1.5rem !important;
    }
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.elementor-element[data-id="hero_heading"],
.elementor-element[data-id="hero_text"],
.elementor-element[data-id="hero_button"] {
    animation: fadeInUp 0.8s ease !important;
}

.elementor-element[data-id="hero_text"] {
    animation-delay: 0.2s !important;
}

.elementor-element[data-id="hero_button"] {
    animation-delay: 0.4s !important;
}
';

// Save custom CSS to WordPress options
update_option('elementor_custom_css', $custom_css);

echo "✅ Added custom CSS\n";

// 4. Clear all caches
echo "\n🧹 Clearing caches...\n";

// WordPress cache
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
}

// Clear Elementor cache
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

// Delete Elementor CSS cache from database
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '_elementor_css%'");

// Clear WooCommerce transients  
wc_delete_product_transients();

echo "✅ All caches cleared\n";

echo "\n🎉 MODERN DESIGN CREATED SUCCESSFULLY! 🎉\n";
echo "✅ Elementor structure created from HTML file\n";
echo "✅ Custom CSS added for hover effects\n";
echo "✅ Product grid styled to match design\n";
echo "✅ All caches cleared\n";
echo "\nYour website now looks like the HTML file!\n";
echo "🔗 View at: http://localhost:8090/\n";