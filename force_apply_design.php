<?php
/**
 * Force Apply Ecom-V2 Design to New Homepage
 */

require_once('/var/www/html/wp-config.php');

// Create minimal, clean ecom-v2 design
$elementor_data = [
    [
        'id' => 'hero-section',
        'elType' => 'section',
        'settings' => [
            'background_background' => 'gradient',
            'background_color' => '#ff4d00',
            'background_color_b' => '#ff783d',
            'background_gradient_angle' => ['unit' => 'deg', 'size' => 135],
            'padding' => ['unit' => 'px', 'top' => 100, 'right' => 20, 'bottom' => 100, 'left' => 20]
        ],
        'elements' => [
            [
                'id' => 'hero-column',
                'elType' => 'column',
                'settings' => ['_column_size' => 100],
                'elements' => [
                    [
                        'id' => 'hero-title',
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => '⚡ Trending Tech Gadgets',
                            'size' => 'xxl',
                            'align' => 'center',
                            'color' => '#ffffff',
                            'margin' => ['unit' => 'px', 'bottom' => 20]
                        ]
                    ],
                    [
                        'id' => 'hero-subtitle',
                        'elType' => 'widget',
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => 'Premium tech, unbeatable prices. Shop verified products with model numbers.',
                            'align' => 'center',
                            'text_color' => '#ffffff'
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
            'padding' => ['unit' => 'px', 'top' => 60, 'right' => 20, 'bottom' => 60, 'left' => 20]
        ],
        'elements' => [
            [
                'id' => 'products-column',
                'elType' => 'column',
                'settings' => ['_column_size' => 100],
                'elements' => [
                    [
                        'id' => 'products-heading',
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => 'Featured Products',
                            'size' => 'xl',
                            'align' => 'center',
                            'color' => '#000000'
                        ]
                    ],
                    [
                        'id' => 'products-grid',
                        'elType' => 'widget',
                        'widgetType' => 'woocommerce-products',
                        'settings' => [
                            'columns' => 2,
                            'rows' => 2,
                            'products_per_page' => 4,
                            'order_by' => 'id',
                            'order' => 'ASC'
                        ]
                    ]
                ]
            ]
        ]
    ]
];

// Apply to page 105
update_post_meta(105, '_elementor_edit_mode', 'builder');
update_post_meta(105, '_elementor_template_type', 'wp-page');
update_post_meta(105, '_elementor_version', '3.31.2');
update_post_meta(105, '_elementor_pro_version', '3.31.2');
update_post_meta(105, '_elementor_data', wp_slash(wp_json_encode($elementor_data)));

// Set as homepage
update_option('page_on_front', 105);
update_option('show_on_front', 'page');

echo "✅ New homepage created with Ecom-V2 design!\n";
echo "Page ID: 105\n";
echo "Features:\n";
echo "- Orange gradient hero section\n";
echo "- Clean product grid\n";
echo "- Modern typography\n";
echo "\nVisit http://localhost:8090 to see changes\n";