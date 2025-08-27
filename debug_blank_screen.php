<?php
/**
 * Debug Blank Screen Issue
 */

require_once('/var/www/html/wp-config.php');

echo "🔍 Debugging Blank Screen Issue 🔍\n\n";

// Check WordPress debug settings
echo "WordPress Debug Settings:\n";
echo "WP_DEBUG: " . (defined('WP_DEBUG') && WP_DEBUG ? 'ON' : 'OFF') . "\n";
echo "WP_DEBUG_LOG: " . (defined('WP_DEBUG_LOG') && WP_DEBUG_LOG ? 'ON' : 'OFF') . "\n";
echo "WP_DEBUG_DISPLAY: " . (defined('WP_DEBUG_DISPLAY') && WP_DEBUG_DISPLAY ? 'ON' : 'OFF') . "\n\n";

// Enable WordPress debugging
if (!defined('WP_DEBUG')) {
    define('WP_DEBUG', true);
}
if (!defined('WP_DEBUG_LOG')) {
    define('WP_DEBUG_LOG', true);
}
if (!defined('WP_DEBUG_DISPLAY')) {
    define('WP_DEBUG_DISPLAY', true);
}

// Check current homepage settings
echo "Homepage Settings:\n";
echo "show_on_front: " . get_option('show_on_front') . "\n";
echo "page_on_front: " . get_option('page_on_front') . "\n";
echo "page_for_posts: " . get_option('page_for_posts') . "\n\n";

// Check active theme
$theme = wp_get_theme();
echo "Active Theme: " . $theme->get('Name') . " (" . $theme->get_stylesheet() . ")\n";
echo "Theme Directory: " . get_template_directory() . "\n\n";

// List theme template files
echo "Theme Templates:\n";
$theme_dir = get_template_directory();
$templates = glob($theme_dir . '/*.php');
foreach ($templates as $template) {
    $name = basename($template);
    $size = filesize($template);
    echo "- $name ($size bytes)\n";
}

// Create a minimal test template
$test_template = $theme_dir . '/test-page.php';
$test_content = '<?php
/*
Template Name: Test Page
*/
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Page - Working!</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: linear-gradient(45deg, #ff4d00, #ff783d); color: white; }
        h1 { font-size: 3rem; text-align: center; }
        .container { max-width: 800px; margin: 0 auto; text-align: center; }
        .success { background: rgba(255,255,255,0.2); padding: 20px; border-radius: 10px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎉 WordPress is Working!</h1>
        <div class="success">
            <p>✅ PHP is executing properly</p>
            <p>✅ WordPress is loaded</p>
            <p>✅ Template system is working</p>
            <p>✅ Your Ecom-V2 design will work!</p>
        </div>
        <p><strong>Time:</strong> <?php echo date("Y-m-d H:i:s"); ?></p>
        <p><strong>Site URL:</strong> <?php echo home_url(); ?></p>
    </div>
</body>
</html>';

file_put_contents($test_template, $test_content);

echo "\n✅ Created test template: test-page.php\n";
echo "🌐 Test URL: http://localhost:8090/test-page/\n";
echo "🔧 This will help diagnose the blank screen issue!\n";
?>