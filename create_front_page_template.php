<?php
/**
 * Create Front Page Template - Final Fix
 */

require_once('/var/www/html/wp-config.php');

echo "🎯 Creating Front Page Template 🎯\n\n";

// Get theme directory
$theme_dir = get_template_directory();

// Read the complete Ecom-V2 template from index.php
$template_content = file_get_contents($theme_dir . '/index.php');

// Create front-page.php (highest priority for homepage)
$front_page_file = $theme_dir . '/front-page.php';
file_put_contents($front_page_file, $template_content);

// Also create home.php as fallback
$home_file = $theme_dir . '/home.php';
file_put_contents($home_file, $template_content);

// Set WordPress to show posts on homepage instead of static page
update_option('show_on_front', 'posts');

// Clear all caches
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
}

// Clear any object cache
wp_cache_delete_multiple(array('alloptions'), 'options');

echo "✅ Created front-page.php and home.php templates!\n";
echo "✅ Set homepage to show posts instead of static page!\n";
echo "🌐 Visit: http://localhost:8090\n";
echo "🎨 Should now display the beautiful Ecom-V2 design!\n";
?>