<?php
/**
 * Fix Elementor with Clean, Simple Structure
 */

require_once('/var/www/html/wp-config.php');

echo "🔧 FIXING ELEMENTOR WITH CLEAN STRUCTURE 🔧\n\n";

// 1. Clear all corrupted data
echo "🧹 Clearing corrupted data...\n";
delete_post_meta(105, '_elementor_data');
delete_post_meta(105, '_elementor_edit_mode');
delete_post_meta(105, '_elementor_template_type');
delete_post_meta(105, '_elementor_version');
delete_post_meta(105, '_elementor_css');

// 2. Create simple, working Elementor structure
echo "🏗️ Creating clean Elementor structure...\n";

$clean_elementor_data = [
    [
        'id' => 'hero',
        'elType' => 'section',
        'settings' => [
            'background_background' => 'gradient',
            'background_color' => '#667eea',
            'background_color_b' => '#764ba2',
            'padding' => [
                'unit' => 'px',
                'top' => 100,
                'right' => 20,
                'bottom' => 80,
                'left' => 20
            ]
        ],
        'elements' => [
            [
                'id' => 'hero_col',
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 100
                ],
                'elements' => [
                    [
                        'id' => 'hero_title',
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => 'Premium Tech Products',
                            'size' => 'xxl',
                            'align' => 'center',
                            'title_color' => '#ffffff'
                        ]
                    ],
                    [
                        'id' => 'hero_desc',
                        'elType' => 'widget',
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => '<p style="text-align: center; color: #ffffff; font-size: 18px;">Discover cutting-edge technology curated by AI for modern lifestyles</p>'
                        ]
                    ],
                    [
                        'id' => 'hero_btn',
                        'elType' => 'widget',
                        'widgetType' => 'button',
                        'settings' => [
                            'text' => 'Shop Collection',
                            'align' => 'center',
                            'button_background_color' => '#ffffff',
                            'button_text_color' => '#000000'
                        ]
                    ]
                ]
            ]
        ]
    ],
    [
        'id' => 'products',
        'elType' => 'section',
        'settings' => [
            'background_color' => '#ffffff',
            'padding' => [
                'unit' => 'px',
                'top' => 60,
                'right' => 20,
                'bottom' => 60,
                'left' => 20
            ]
        ],
        'elements' => [
            [
                'id' => 'products_col',
                'elType' => 'column',
                'settings' => [
                    '_column_size' => 100
                ],
                'elements' => [
                    [
                        'id' => 'products_title',
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => [
                            'title' => 'Featured Products',
                            'size' => 'xl',
                            'align' => 'center'
                        ]
                    ],
                    [
                        'id' => 'products_desc',
                        'elType' => 'widget',
                        'widgetType' => 'text-editor',
                        'settings' => [
                            'editor' => '<p style="text-align: center; color: #666;">Handpicked technology essentials for the modern world</p>'
                        ]
                    ]
                ]
            ]
        ]
    ]
];

// Convert to clean JSON
$clean_json = json_encode($clean_elementor_data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// Validate JSON before saving
$test_decode = json_decode($clean_json, true);
if ($test_decode) {
    echo "✅ JSON is valid\n";
    
    // Save clean Elementor data
    update_post_meta(105, '_elementor_data', $clean_json);
    update_post_meta(105, '_elementor_edit_mode', 'builder');
    update_post_meta(105, '_elementor_template_type', 'wp-page');
    update_post_meta(105, '_elementor_version', '3.31.0');
    
    // Clear post content
    wp_update_post([
        'ID' => 105,
        'post_content' => ''
    ]);
    
    echo "✅ Clean Elementor structure saved\n";
} else {
    echo "❌ JSON validation failed: " . json_last_error_msg() . "\n";
}

// 3. Clear all caches
echo "\n🧹 Clearing caches...\n";
wp_cache_flush();
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

// 4. Force regenerate CSS
if (class_exists('\Elementor\Plugin')) {
    $post_css = new \Elementor\Core\Files\CSS\Post(105);
    $post_css->update();
    echo "✅ CSS regenerated\n";
}

echo "\n🎉 ELEMENTOR FIXED WITH CLEAN STRUCTURE! 🎉\n";
echo "🔗 Check: http://localhost:8090/\n";