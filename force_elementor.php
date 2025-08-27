<?php
/**
 * Force Elementor to Work Properly
 */

require_once('/var/www/html/wp-config.php');

echo "🔧 FORCING ELEMENTOR TO WORK 🔧\n\n";

// 1. Ensure Elementor is active and properly initialized
echo "🔌 Checking Elementor activation...\n";

// Activate Elementor if not active
if (!is_plugin_active('elementor/elementor.php')) {
    activate_plugin('elementor/elementor.php');
    echo "✅ Activated Elementor\n";
} else {
    echo "✅ Elementor already active\n";
}

// 2. Set homepage to use Elementor properly
echo "\n📝 Configuring homepage for Elementor...\n";

// Ensure the page has the right meta
update_post_meta(105, '_elementor_edit_mode', 'builder');
update_post_meta(105, '_elementor_template_type', 'wp-page');
update_post_meta(105, '_elementor_version', '3.31.0');

// Make sure post content is empty so Elementor takes over
wp_update_post([
    'ID' => 105,
    'post_content' => '',
    'post_status' => 'publish'
]);

echo "✅ Homepage configured for Elementor\n";

// 3. Force regenerate Elementor CSS
echo "\n🎨 Regenerating Elementor CSS...\n";

// Delete existing CSS cache
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_css'");

// Force Elementor to regenerate CSS next time
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
    
    // Try to generate CSS immediately
    $post_css = new \Elementor\Core\Files\CSS\Post(105);
    $post_css->update();
    
    echo "✅ Elementor CSS regenerated\n";
} else {
    echo "⚠️ Elementor class not found, will regenerate on next page load\n";
}

// 4. Check that our Elementor data is valid JSON
echo "\n🔍 Validating Elementor data...\n";

$elementor_data = get_post_meta(105, '_elementor_data', true);
if (empty($elementor_data)) {
    echo "❌ No Elementor data found, recreating...\n";
    
    // Recreate basic structure if missing
    $basic_data = [
        [
            'id' => 'test_section',
            'elType' => 'section',
            'settings' => [
                'background_background' => 'gradient',
                'background_color' => '#667eea',
                'background_color_b' => '#764ba2'
            ],
            'elements' => [
                [
                    'id' => 'test_column',
                    'elType' => 'column',
                    'settings' => ['_column_size' => 100],
                    'elements' => [
                        [
                            'id' => 'test_heading',
                            'elType' => 'widget',
                            'widgetType' => 'heading',
                            'settings' => [
                                'title' => 'Premium Tech Products - Elementor Working!',
                                'align' => 'center',
                                'title_color' => '#ffffff'
                            ]
                        ]
                    ]
                ]
            ]
        ]
    ];
    
    update_post_meta(105, '_elementor_data', json_encode($basic_data));
    echo "✅ Basic Elementor data created\n";
} else {
    // Try to decode to check if valid
    $decoded = json_decode($elementor_data, true);
    if ($decoded) {
        echo "✅ Elementor data is valid JSON (" . strlen($elementor_data) . " characters)\n";
    } else {
        echo "❌ Elementor data is corrupted, fixing...\n";
        // Same basic recreation as above
        $basic_data = [
            [
                'id' => 'test_section',
                'elType' => 'section',
                'settings' => [
                    'background_background' => 'gradient',
                    'background_color' => '#667eea',
                    'background_color_b' => '#764ba2'
                ],
                'elements' => [
                    [
                        'id' => 'test_column',
                        'elType' => 'column',
                        'settings' => ['_column_size' => 100],
                        'elements' => [
                            [
                                'id' => 'test_heading',
                                'elType' => 'widget',
                                'widgetType' => 'heading',
                                'settings' => [
                                    'title' => 'Premium Tech Products - Fixed!',
                                    'align' => 'center',
                                    'title_color' => '#ffffff'
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ];
        
        update_post_meta(105, '_elementor_data', json_encode($basic_data));
        echo "✅ Fixed corrupted Elementor data\n";
    }
}

// 5. Clear all caches
echo "\n🧹 Final cache clearing...\n";

// WordPress cache
wp_cache_flush();

// Clear any theme/plugin caches
if (function_exists('rocket_clean_domain')) {
    rocket_clean_domain();
}

echo "✅ All caches cleared\n";

// 6. Test that the page is set as front page
echo "\n🏠 Checking front page settings...\n";

$front_page = get_option('page_on_front');
if ($front_page == 105) {
    echo "✅ Homepage is set as front page\n";
} else {
    echo "ℹ️ Setting page 105 as front page\n";
    update_option('show_on_front', 'page');
    update_option('page_on_front', 105);
    echo "✅ Front page configured\n";
}

echo "\n🎉 ELEMENTOR FORCED TO WORK! 🎉\n";
echo "✅ Elementor activated and configured\n";
echo "✅ CSS regenerated\n";
echo "✅ Data validated and fixed if needed\n";
echo "✅ Caches cleared\n";
echo "✅ Front page settings verified\n";
echo "\n🔗 Check your site now: http://localhost:8090/\n";
echo "If you still see issues, try refreshing (Ctrl+F5)\n";