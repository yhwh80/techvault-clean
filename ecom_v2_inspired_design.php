<?php
/**
 * Ecom-V2 Inspired Modern Website Design
 * Creates a sleek, modern e-commerce layout based on ecom-v2.webflow design
 */

require_once('/var/www/html/wp-config.php');

function create_ecom_v2_inspired_homepage() {
    echo "=== Creating Ecom-V2 Inspired Homepage ===\n\n";
    
    // Key design elements from ecom-v2:
    // - Clean navigation with mega menu
    // - Hero section with gradient background  
    // - Grid-based product layout
    // - Modern typography (Lexend, Instrument Sans)
    // - Card-based design system
    // - Orange accent color (#ff4d00)
    
    $elementor_data = [
        // Navigation/Header Section
        [
            'id' => 'nav-section',
            'elType' => 'section',
            'settings' => [
                'layout' => 'boxed',
                'background_background' => 'classic',
                'background_color' => '#000000',
                'padding' => ['unit' => 'px', 'top' => 20, 'right' => 40, 'bottom' => 20, 'left' => 40],
                'margin' => ['unit' => 'px', 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0]
            ],
            'elements' => [
                [
                    'id' => 'nav-column',
                    'elType' => 'column',
                    'settings' => ['_column_size' => 100],
                    'elements' => [
                        [
                            'id' => 'site-logo-heading',
                            'elType' => 'widget',
                            'widgetType' => 'heading',
                            'settings' => [
                                'title' => '⚡ Trending Tech Gadgets',
                                'size' => 'large',
                                'align' => 'center',
                                'color' => '#ffffff',
                                'typography_typography' => 'custom',
                                'typography_font_family' => 'Lexend',
                                'typography_font_size' => ['unit' => 'rem', 'size' => 2],
                                'typography_font_weight' => '500'
                            ]
                        ]
                    ]
                ]
            ]
        ],
        
        // Hero Section with Gradient
        [
            'id' => 'hero-section',
            'elType' => 'section',
            'settings' => [
                'background_background' => 'gradient',
                'background_color' => '#ff4d00',
                'background_color_b' => '#ff783d',
                'background_gradient_angle' => ['unit' => 'deg', 'size' => 135],
                'padding' => ['unit' => 'px', 'top' => 120, 'right' => 40, 'bottom' => 120, 'left' => 40],
                'margin' => ['unit' => 'px', 'top' => 0, 'right' => 0, 'bottom' => 60, 'left' => 0]
            ],
            'elements' => [
                [
                    'id' => 'hero-column',
                    'elType' => 'column',
                    'settings' => ['_column_size' => 100, '_background_background' => 'classic'],
                    'elements' => [
                        [
                            'id' => 'hero-title',
                            'elType' => 'widget',
                            'widgetType' => 'heading',
                            'settings' => [
                                'title' => 'Premium Tech, Unbeatable Prices',
                                'size' => 'xxl',
                                'align' => 'center',
                                'color' => '#ffffff',
                                'typography_typography' => 'custom',
                                'typography_font_family' => 'Lexend',
                                'typography_font_size' => ['unit' => 'rem', 'size' => 5.65],
                                'typography_font_weight' => '500',
                                'typography_line_height' => ['unit' => 'em', 'size' => 1.04],
                                'margin' => ['unit' => 'px', 'bottom' => 30]
                            ]
                        ],
                        [
                            'id' => 'hero-subtitle',
                            'elType' => 'widget',
                            'widgetType' => 'text-editor',
                            'settings' => [
                                'editor' => 'Shop the latest gadgets, score exclusive deals, and upgrade your setup with top-rated electronics.',
                                'align' => 'center',
                                'text_color' => '#ffffff',
                                'typography_typography' => 'custom',
                                'typography_font_family' => 'Instrument Sans',
                                'typography_font_size' => ['unit' => 'rem', 'size' => 1.13],
                                'typography_line_height' => ['unit' => 'em', 'size' => 1.6],
                                'margin' => ['unit' => 'px', 'bottom' => 50]
                            ]
                        ],
                        [
                            'id' => 'hero-cta-button',
                            'elType' => 'widget',
                            'widgetType' => 'button',
                            'settings' => [
                                'text' => 'Shop Now →',
                                'align' => 'center',
                                'button_type' => 'primary',
                                'background_color' => '#ffffff',
                                'color' => '#ff4d00',
                                'typography_typography' => 'custom',
                                'typography_font_family' => 'Instrument Sans',
                                'typography_font_size' => ['unit' => 'rem', 'size' => 1],
                                'typography_font_weight' => '600',
                                'border_radius' => ['unit' => 'px', 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8],
                                'button_text_padding' => ['unit' => 'px', 'top' => 16, 'right' => 32, 'bottom' => 16, 'left' => 32],
                                'hover_color' => '#ff4d00',
                                'button_background_hover_color' => '#f0f0f0'
                            ]
                        ]
                    ]
                ]
            ]
        ],
        
        // Products Grid Section
        [
            'id' => 'products-section',
            'elType' => 'section',
            'settings' => [
                'background_background' => 'classic',
                'background_color' => '#ffffff',
                'padding' => ['unit' => 'px', 'top' => 80, 'right' => 40, 'bottom' => 80, 'left' => 40]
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
                                'color' => '#000000',
                                'typography_typography' => 'custom',
                                'typography_font_family' => 'Lexend',
                                'typography_font_size' => ['unit' => 'rem', 'size' => 2.83],
                                'typography_font_weight' => '500',
                                'margin' => ['unit' => 'px', 'bottom' => 60]
                            ]
                        ]
                    ]
                ]
            ]
        ]
    ];
    
    // Add Product Grid (2x2 layout like ecom-v2)
    $products_grid_section = [
        'id' => 'products-grid-section',
        'elType' => 'section',
        'settings' => [
            'background_background' => 'classic',
            'background_color' => '#ffffff',
            'padding' => ['unit' => 'px', 'top' => 0, 'right' => 40, 'bottom' => 80, 'left' => 40],
            'layout' => 'boxed'
        ],
        'elements' => []
    ];
    
    // Get products from database
    global $wpdb;
    $products = $wpdb->get_results("
        SELECT 
            p.ID,
            p.post_title,
            p.post_name,
            pm1.meta_value as image_id,
            pm2.meta_value as price,
            pm3.meta_value as model_number
        FROM wp_posts p
        LEFT JOIN wp_postmeta pm1 ON p.ID = pm1.post_id AND pm1.meta_key = '_thumbnail_id'
        LEFT JOIN wp_postmeta pm2 ON p.ID = pm2.post_id AND pm2.meta_key = '_regular_price'
        LEFT JOIN wp_postmeta pm3 ON p.ID = pm3.post_id AND pm3.meta_key = '_model_number'
        WHERE p.post_type = 'product' AND p.post_status = 'publish'
        ORDER BY p.ID
        LIMIT 4
    ");
    
    // Create 2x2 grid
    $row_1_products = array_slice($products, 0, 2);
    $row_2_products = array_slice($products, 2, 2);
    
    // First row
    if ($row_1_products) {
        $row1_elements = [];
        foreach ($row_1_products as $product) {
            $image_url = wp_get_attachment_url($product->image_id);
            $row1_elements[] = [
                'id' => 'product-column-' . $product->ID,
                'elType' => 'column',
                'settings' => ['_column_size' => 50, '_background_background' => 'classic'],
                'elements' => [
                    [
                        'id' => 'product-card-' . $product->ID,
                        'elType' => 'widget',
                        'widgetType' => 'image-box',
                        'settings' => [
                            'image' => ['id' => $product->image_id, 'url' => $image_url],
                            'title_text' => $product->post_title,
                            'description_text' => 'Model: ' . $product->model_number . ($product->price ? ' | $' . $product->price : ''),
                            'title_size' => 'medium',
                            'position' => 'bottom',
                            'title_color' => '#000000',
                            'description_color' => '#666666',
                            'link' => ['url' => '/product/' . $product->post_name, 'is_external' => false],
                            'image_border_radius' => ['unit' => 'px', 'top' => 12, 'right' => 12, 'bottom' => 12, 'left' => 12],
                            'box_shadow_box_shadow_type' => 'yes',
                            'box_shadow_box_shadow' => [
                                'horizontal' => 0,
                                'vertical' => 4,
                                'blur' => 20,
                                'spread' => 0,
                                'color' => 'rgba(0,0,0,0.1)'
                            ],
                            'hover_animation' => 'grow',
                            'title_typography_typography' => 'custom',
                            'title_typography_font_family' => 'Lexend',
                            'title_typography_font_weight' => '500',
                            'description_typography_typography' => 'custom',
                            'description_typography_font_family' => 'Instrument Sans',
                            'description_typography_font_size' => ['unit' => 'rem', 'size' => 0.88]
                        ]
                    ]
                ]
            ];
        }
        
        $products_grid_section['elements'][] = [
            'id' => 'products-row-1',
            'elType' => 'section',
            'settings' => [
                'background_background' => 'classic',
                'background_color' => 'transparent',
                'padding' => ['unit' => 'px', 'top' => 0, 'right' => 0, 'bottom' => 40, 'left' => 0],
                'gap' => 'extended'
            ],
            'elements' => $row1_elements
        ];
    }
    
    // Second row
    if ($row_2_products) {
        $row2_elements = [];
        foreach ($row_2_products as $product) {
            $image_url = wp_get_attachment_url($product->image_id);
            $row2_elements[] = [
                'id' => 'product-column-' . $product->ID,
                'elType' => 'column', 
                'settings' => ['_column_size' => 50, '_background_background' => 'classic'],
                'elements' => [
                    [
                        'id' => 'product-card-' . $product->ID,
                        'elType' => 'widget',
                        'widgetType' => 'image-box',
                        'settings' => [
                            'image' => ['id' => $product->image_id, 'url' => $image_url],
                            'title_text' => $product->post_title,
                            'description_text' => 'Model: ' . $product->model_number . ($product->price ? ' | $' . $product->price : ''),
                            'title_size' => 'medium',
                            'position' => 'bottom',
                            'title_color' => '#000000',
                            'description_color' => '#666666',
                            'link' => ['url' => '/product/' . $product->post_name, 'is_external' => false],
                            'image_border_radius' => ['unit' => 'px', 'top' => 12, 'right' => 12, 'bottom' => 12, 'left' => 12],
                            'box_shadow_box_shadow_type' => 'yes',
                            'box_shadow_box_shadow' => [
                                'horizontal' => 0,
                                'vertical' => 4,
                                'blur' => 20,
                                'spread' => 0,
                                'color' => 'rgba(0,0,0,0.1)'
                            ],
                            'hover_animation' => 'grow',
                            'title_typography_typography' => 'custom',
                            'title_typography_font_family' => 'Lexend',
                            'title_typography_font_weight' => '500',
                            'description_typography_typography' => 'custom',
                            'description_typography_font_family' => 'Instrument Sans',
                            'description_typography_font_size' => ['unit' => 'rem', 'size' => 0.88]
                        ]
                    ]
                ]
            ];
        }
        
        $products_grid_section['elements'][] = [
            'id' => 'products-row-2',
            'elType' => 'section',
            'settings' => [
                'background_background' => 'classic',
                'background_color' => 'transparent',
                'padding' => ['unit' => 'px', 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0],
                'gap' => 'extended'
            ],
            'elements' => $row2_elements
        ];
    }
    
    $elementor_data[] = $products_grid_section;
    
    // Footer CTA Section
    $elementor_data[] = [
        'id' => 'footer-cta-section',
        'elType' => 'section',
        'settings' => [
            'background_background' => 'gradient',
            'background_color' => '#000000',
            'background_color_b' => '#333333',
            'background_gradient_angle' => ['unit' => 'deg', 'size' => 135],
            'padding' => ['unit' => 'px', 'top' => 80, 'right' => 40, 'bottom' => 80, 'left' => 40]
        ],
        'elements' => [
            [
                'id' => 'footer-cta-column',
                'elType' => 'column',
                'settings' => ['_column_size' => 100],
                'elements' => [
                    [
                        'id' => 'footer-cta-heading',
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => 'Ready to Upgrade Your Tech?',
                            'size' => 'xl',
                            'align' => 'center',
                            'color' => '#ffffff',
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Lexend',
                            'typography_font_size' => ['unit' => 'rem', 'size' => 2.83],
                            'typography_font_weight' => '500',
                            'margin' => ['unit' => 'px', 'bottom' => 30]
                        ]
                    ],
                    [
                        'id' => 'footer-cta-text',
                        'elType' => 'widget',
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => 'Browse our complete collection of verified tech gadgets with model numbers and specifications.',
                            'align' => 'center',
                            'text_color' => '#cccccc',
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Instrument Sans',
                            'typography_font_size' => ['unit' => 'rem', 'size' => 1.13],
                            'margin' => ['unit' => 'px', 'bottom' => 40]
                        ]
                    ],
                    [
                        'id' => 'footer-cta-button',
                        'elType' => 'widget',
                        'widgetType' => 'button',
                        'settings' => [
                            'text' => 'View All Products',
                            'align' => 'center',
                            'button_type' => 'primary',
                            'background_color' => '#ff4d00',
                            'color' => '#ffffff',
                            'typography_typography' => 'custom',
                            'typography_font_family' => 'Instrument Sans',
                            'typography_font_weight' => '600',
                            'border_radius' => ['unit' => 'px', 'top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8],
                            'button_text_padding' => ['unit' => 'px', 'top' => 16, 'right' => 32, 'bottom' => 16, 'left' => 32],
                            'hover_color' => '#ffffff',
                            'button_background_hover_color' => '#ff783d',
                            'link' => ['url' => '/shop/', 'is_external' => false]
                        ]
                    ]
                ]
            ]
        ]
    ];
    
    return $elementor_data;
}

function update_homepage_with_ecom_v2_design() {
    echo "Creating ecom-v2 inspired homepage design...\n\n";
    
    $elementor_data = create_ecom_v2_inspired_homepage();
    
    // Find homepage
    $homepage_id = get_option('page_on_front');
    if (!$homepage_id) {
        // Create new homepage
        $homepage_id = wp_insert_post([
            'post_title' => 'Home',
            'post_content' => '',
            'post_status' => 'publish',
            'post_type' => 'page'
        ]);
    }
    
    // Update with Elementor data
    update_post_meta($homepage_id, '_elementor_edit_mode', 'builder');
    update_post_meta($homepage_id, '_elementor_template_type', 'wp-page');
    update_post_meta($homepage_id, '_elementor_version', '3.31.2');
    update_post_meta($homepage_id, '_elementor_pro_version', '3.31.2');
    update_post_meta($homepage_id, '_elementor_data', wp_slash(wp_json_encode($elementor_data)));
    
    // Set as homepage
    update_option('page_on_front', $homepage_id);
    update_option('show_on_front', 'page');
    
    echo "✅ Ecom-V2 inspired homepage created!\n";
    echo "Features implemented:\n";
    echo "- Clean black navigation header\n";
    echo "- Orange gradient hero section (#ff4d00)\n";
    echo "- Modern typography (Lexend + Instrument Sans)\n";
    echo "- Card-based product grid (2x2 layout)\n";
    echo "- Product model numbers displayed\n";
    echo "- Hover animations and shadows\n";
    echo "- CTA section with gradient background\n";
    echo "- Mobile responsive design\n";
    
    return $homepage_id;
}

// Run the update
$homepage_id = update_homepage_with_ecom_v2_design();

echo "\n=== DESIGN SYSTEM SUMMARY ===\n";
echo "Primary Color: #ff4d00 (Orange)\n";
echo "Accent Color: #ff783d (Light Orange)\n";
echo "Text Colors: #000000 (Primary), #ffffff (Inverse)\n";
echo "Fonts: Lexend (Headings), Instrument Sans (Body)\n";
echo "Layout: Boxed, Card-based, Grid system\n";
echo "Spacing: Consistent 40px padding, 80px section spacing\n";
echo "Border Radius: 12px for cards, 8px for buttons\n";
echo "Shadows: Subtle box shadows for depth\n\n";

echo "Homepage ID: {$homepage_id}\n";
echo "Visit: http://localhost:8090\n";