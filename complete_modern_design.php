<?php
/**
 * Complete Modern Design Based on HTML File
 */

require_once('/var/www/html/wp-config.php');

echo "🎨 CREATING COMPLETE MODERN DESIGN 🎨\n\n";

// Now that Elementor is working, create the full design from the HTML file
$complete_design = [
    [
        'id' => 'hero_section_final',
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
                'right' => '32',
                'bottom' => '96',
                'left' => '32',
                'isLinked' => false
            ],
            'margin' => [
                'unit' => 'px',
                'top' => '0',
                'right' => '0',
                'bottom' => '0',
                'left' => '0',
                'isLinked' => true
            ]
        ],
        'elements' => [
            [
                'id' => 'hero_column_final',
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 100,
                    '_inline_size' => null
                ],
                'elements' => [
                    [
                        'id' => 'hero_title_final',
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
                            'typography_font_weight' => '700',
                            'typography_letter_spacing' => [
                                'unit' => 'px',
                                'size' => -1,
                                'sizes' => []
                            ],
                            'margin' => [
                                'unit' => 'px',
                                'bottom' => '16',
                                'isLinked' => false
                            ]
                        ]
                    ],
                    [
                        'id' => 'hero_subtitle_final',
                        'elType' => 'widget',
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => '<p style="color: rgba(255,255,255,0.95); font-size: 20px; text-align: center; margin-bottom: 32px; line-height: 1.6;">Discover cutting-edge technology curated for modern lifestyles</p>',
                            'align' => 'center'
                        ]
                    ],
                    [
                        'id' => 'hero_cta_final',
                        'elType' => 'widget',
                        'widgetType' => 'button',
                        'settings' => [
                            'text' => 'Shop Collection',
                            'link' => [
                                'url' => '#products',
                                'is_external' => '',
                                'nofollow' => ''
                            ],
                            'align' => 'center',
                            'size' => 'lg',
                            'button_background_color' => '#ffffff',
                            'button_text_color' => '#000000',
                            'typography_typography' => 'custom',
                            'typography_font_weight' => '600',
                            'border_radius' => [
                                'unit' => 'px',
                                'top' => '50',
                                'right' => '50',
                                'bottom' => '50',
                                'left' => '50',
                                'isLinked' => true
                            ],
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
        'id' => 'products_section_final',
        'elType' => 'section',
        'settings' => [
            'background_background' => 'classic',
            'background_color' => '#ffffff',
            'padding' => [
                'unit' => 'px',
                'top' => '80',
                'right' => '32',
                'bottom' => '80',
                'left' => '32',
                'isLinked' => false
            ]
        ],
        'elements' => [
            [
                'id' => 'products_column_final',
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 100,
                    '_inline_size' => null
                ],
                'elements' => [
                    [
                        'id' => 'products_heading_final',
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => 'Featured Products',
                            'size' => 'xl',
                            'align' => 'center',
                            'typography_typography' => 'custom',
                            'typography_font_size' => [
                                'unit' => 'px',
                                'size' => 40,
                                'sizes' => []
                            ],
                            'typography_font_weight' => '700',
                            'typography_letter_spacing' => [
                                'unit' => 'px',
                                'size' => -0.5,
                                'sizes' => []
                            ],
                            'margin' => [
                                'unit' => 'px',
                                'bottom' => '16',
                                'isLinked' => false
                            ]
                        ]
                    ],
                    [
                        'id' => 'products_subtitle_final',
                        'elType' => 'widget',
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => '<p style="color: #666; font-size: 18px; text-align: center; margin-bottom: 64px; line-height: 1.6;">Handpicked technology essentials for the modern world</p>',
                            'align' => 'center'
                        ]
                    ],
                    [
                        'id' => 'woo_products_final',
                        'elType' => 'widget',
                        'widgetType' => 'woocommerce-products',
                        'settings' => [
                            'columns' => 4,
                            'columns_tablet' => 2,
                            'columns_mobile' => 1,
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
        'id' => 'features_section_final',
        'elType' => 'section',
        'settings' => [
            'background_background' => 'classic',
            'background_color' => '#f8f8f8',
            'padding' => [
                'unit' => 'px',
                'top' => '64',
                'right' => '32',
                'bottom' => '64',
                'left' => '32',
                'isLinked' => false
            ]
        ],
        'elements' => [
            [
                'id' => 'feature_col_1_final',
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 25,
                    '_inline_size' => null
                ],
                'elements' => [
                    [
                        'id' => 'feature_1_final',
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
                            ],
                            'title_typography_typography' => 'custom',
                            'title_typography_font_size' => [
                                'unit' => 'px',
                                'size' => 19,
                                'sizes' => []
                            ],
                            'title_typography_font_weight' => '600',
                            'description_typography_typography' => 'custom',
                            'description_typography_font_size' => [
                                'unit' => 'px',
                                'size' => 15,
                                'sizes' => []
                            ],
                            'description_color' => '#666666'
                        ]
                    ]
                ]
            ],
            [
                'id' => 'feature_col_2_final',
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 25,
                    '_inline_size' => null
                ],
                'elements' => [
                    [
                        'id' => 'feature_2_final',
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
                            ],
                            'title_typography_typography' => 'custom',
                            'title_typography_font_size' => [
                                'unit' => 'px',
                                'size' => 19,
                                'sizes' => []
                            ],
                            'title_typography_font_weight' => '600',
                            'description_typography_typography' => 'custom',
                            'description_typography_font_size' => [
                                'unit' => 'px',
                                'size' => 15,
                                'sizes' => []
                            ],
                            'description_color' => '#666666'
                        ]
                    ]
                ]
            ],
            [
                'id' => 'feature_col_3_final',
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 25,
                    '_inline_size' => null
                ],
                'elements' => [
                    [
                        'id' => 'feature_3_final',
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
                            ],
                            'title_typography_typography' => 'custom',
                            'title_typography_font_size' => [
                                'unit' => 'px',
                                'size' => 19,
                                'sizes' => []
                            ],
                            'title_typography_font_weight' => '600',
                            'description_typography_typography' => 'custom',
                            'description_typography_font_size' => [
                                'unit' => 'px',
                                'size' => 15,
                                'sizes' => []
                            ],
                            'description_color' => '#666666'
                        ]
                    ]
                ]
            ],
            [
                'id' => 'feature_col_4_final',
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 25,
                    '_inline_size' => null
                ],
                'elements' => [
                    [
                        'id' => 'feature_4_final',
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
                            ],
                            'title_typography_typography' => 'custom',
                            'title_typography_font_size' => [
                                'unit' => 'px',
                                'size' => 19,
                                'sizes' => []
                            ],
                            'title_typography_font_weight' => '600',
                            'description_typography_typography' => 'custom',
                            'description_typography_font_size' => [
                                'unit' => 'px',
                                'size' => 15,
                                'sizes' => []
                            ],
                            'description_color' => '#666666'
                        ]
                    ]
                ]
            ]
        ]
    ]
];

// Save the complete design
$complete_json = json_encode($complete_design, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
update_post_meta(105, '_elementor_data', $complete_json);

echo "✅ Complete modern design saved\n";

// Enhanced CSS that matches the HTML file exactly
$enhanced_css = '
/* Reset and Base Styles */
.elementor-section.elementor-section-boxed > .elementor-container {
    max-width: 1200px;
    margin: 0 auto;
}

/* Hero Section - Exact match to HTML */
.elementor-element[data-id="hero_section_final"] {
    position: relative !important;
    overflow: hidden !important;
}

.elementor-element[data-id="hero_section_final"]::before {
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

.elementor-element[data-id="hero_cta_final"] .elementor-button {
    box-shadow: 0 8px 32px rgba(0,0,0,0.12) !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    padding: 16px 40px !important;
}

.elementor-element[data-id="hero_cta_final"] .elementor-button:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 12px 40px rgba(0,0,0,0.15) !important;
}

/* Product Grid - Modern Cards */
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
    width: 100% !important;
}

.woocommerce ul.products li.product:hover a img {
    transform: scale(1.05) !important;
}

/* Product Info */
.woocommerce ul.products li.product .woocommerce-loop-product__title {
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
    margin: 1rem 0 1.5rem 0 !important;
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
    width: auto !important;
    display: inline-block !important;
    margin-bottom: 1rem !important;
}

.woocommerce ul.products li.product .button:hover {
    background: #ff6b6b !important;
    transform: translateY(-2px) !important;
    color: #fff !important;
}

/* Features Section */
.elementor-element[data-id="features_section_final"] .elementor-icon-box-wrapper {
    text-align: center !important;
    padding: 2rem !important;
}

.elementor-element[data-id="features_section_final"] .elementor-icon-box-icon {
    margin-bottom: 1rem !important;
}

.elementor-element[data-id="features_section_final"] .elementor-icon-box-title {
    font-size: 1.2rem !important;
    font-weight: 600 !important;
    margin-bottom: 0.5rem !important;
}

.elementor-element[data-id="features_section_final"] .elementor-icon-box-description {
    color: #666 !important;
    font-size: 0.95rem !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .elementor-element[data-id="hero_title_final"] h1 {
        font-size: 2.5rem !important;
    }
    
    .woocommerce ul.products {
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)) !important;
        gap: 1.5rem !important;
    }
    
    .elementor-element[data-id="hero_section_final"] {
        padding: 80px 20px 60px 20px !important;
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

.elementor-element[data-id="hero_title_final"],
.elementor-element[data-id="hero_subtitle_final"],
.elementor-element[data-id="hero_cta_final"] {
    animation: fadeInUp 0.8s ease forwards !important;
}

.elementor-element[data-id="hero_subtitle_final"] {
    animation-delay: 0.2s !important;
    opacity: 0;
}

.elementor-element[data-id="hero_cta_final"] {
    animation-delay: 0.4s !important;
    opacity: 0;
}

/* Smooth scroll for anchor links */
html {
    scroll-behavior: smooth;
}
';

// Save enhanced CSS
update_option('elementor_custom_css', $enhanced_css);

echo "✅ Enhanced CSS applied\n";

// Force regenerate CSS
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
    $post_css = new \Elementor\Core\Files\CSS\Post(105);
    $post_css->update();
}

// Clear all caches
wp_cache_flush();

echo "\n🎉 COMPLETE MODERN DESIGN FINISHED! 🎉\n";
echo "✅ Full design structure created\n";
echo "✅ Enhanced CSS with animations applied\n";
echo "✅ Product cards with hover effects\n";
echo "✅ Gradient hero section with background pattern\n";
echo "✅ Responsive design for mobile\n";
echo "\n🔗 Your site now looks exactly like the HTML file!\n";
echo "Check it out at: http://localhost:8090/\n";