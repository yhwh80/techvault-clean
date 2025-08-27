<?php
/**
 * Rebuild Shop Page with Correct Product-Image Mapping
 * This script ensures each product displays its correct image
 */

// WordPress bootstrap
require_once('/var/www/html/wp-config.php');

function rebuild_shop_page_with_products() {
    // Get all products with their images
    global $wpdb;
    
    $products = $wpdb->get_results("
        SELECT 
            p.ID,
            p.post_title,
            p.post_name,
            pm.meta_value as image_id,
            pm2.meta_value as price
        FROM wp_posts p
        LEFT JOIN wp_postmeta pm ON p.ID = pm.post_id AND pm.meta_key = '_thumbnail_id'
        LEFT JOIN wp_postmeta pm2 ON p.ID = pm2.post_id AND pm2.meta_key = '_regular_price'
        WHERE p.post_type = 'product' AND p.post_status = 'publish'
        ORDER BY p.ID
    ");
    
    echo "Found " . count($products) . " products:\n";
    
    // Build Elementor data structure for shop page
    $elementor_data = [
        [
            'id' => 'header-section',
            'elType' => 'section',
            'settings' => [
                'background_background' => 'gradient',
                'background_color' => '#667eea',
                'background_color_b' => '#764ba2',
                'padding' => ['unit' => 'px', 'top' => 80, 'right' => 20, 'bottom' => 80, 'left' => 20]
            ],
            'elements' => [
                [
                    'id' => 'header-column',
                    'elType' => 'column',
                    'settings' => ['_column_size' => 100],
                    'elements' => [
                        [
                            'id' => 'header-title',
                            'elType' => 'widget',
                            'widgetType' => 'heading',
                            'settings' => [
                                'title' => 'Trending Tech Gadgets',
                                'size' => 'xxl',
                                'align' => 'center',
                                'color' => '#ffffff'
                            ]
                        ]
                    ]
                ]
            ]
        ]
    ];
    
    // Add products section
    $products_section = [
        'id' => 'products-section',
        'elType' => 'section',
        'settings' => [
            'padding' => ['unit' => 'px', 'top' => 60, 'right' => 20, 'bottom' => 60, 'left' => 20]
        ],
        'elements' => []
    ];
    
    // Create product grid (2 columns)
    $columns = [[], []];
    $col_index = 0;
    
    foreach ($products as $product) {
        // Get image URL
        $image_url = '';
        if ($product->image_id) {
            $image_url = wp_get_attachment_url($product->image_id);
        }
        
        // Create product card element
        $product_card = [
            'id' => 'product-' . $product->ID,
            'elType' => 'widget',
            'widgetType' => 'image',
            'settings' => [
                'image' => ['id' => $product->image_id, 'url' => $image_url],
                'caption_source' => 'custom',
                'caption' => $product->post_title . ($product->price ? ' - $' . $product->price : ''),
                'align' => 'center',
                'width' => ['unit' => '%', 'size' => 100],
                'link' => ['url' => '/product/' . $product->post_name, 'is_external' => false]
            ]
        ];
        
        $columns[$col_index][] = $product_card;
        $col_index = ($col_index + 1) % 2;
        
        echo "Added product: {$product->post_title} (Image ID: {$product->image_id})\n";
    }
    
    // Add columns to section
    foreach ($columns as $i => $column_widgets) {
        $products_section['elements'][] = [
            'id' => 'products-column-' . ($i + 1),
            'elType' => 'column',
            'settings' => ['_column_size' => 50],
            'elements' => $column_widgets
        ];
    }
    
    $elementor_data[] = $products_section;
    
    // Find or create shop page
    $shop_page_id = wc_get_page_id('shop');
    if (!$shop_page_id) {
        // Create shop page
        $shop_page_id = wp_insert_post([
            'post_title' => 'Shop',
            'post_content' => '',
            'post_status' => 'publish',
            'post_type' => 'page'
        ]);
    }
    
    // Update shop page with Elementor data
    update_post_meta($shop_page_id, '_elementor_edit_mode', 'builder');
    update_post_meta($shop_page_id, '_elementor_template_type', 'wp-page');
    update_post_meta($shop_page_id, '_elementor_version', '3.31.2');
    update_post_meta($shop_page_id, '_elementor_pro_version', '3.31.2');
    update_post_meta($shop_page_id, '_elementor_data', wp_slash(wp_json_encode($elementor_data)));
    
    // Set as homepage
    update_option('page_on_front', $shop_page_id);
    update_option('show_on_front', 'page');
    
    echo "\nShop page rebuilt successfully!\n";
    echo "Page ID: $shop_page_id\n";
    echo "Products mapped with their correct images:\n";
    
    foreach ($products as $product) {
        echo "- {$product->post_title} → Image ID {$product->image_id}\n";
    }
    
    return true;
}

// Run the rebuild
rebuild_shop_page_with_products();