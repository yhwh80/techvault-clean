<?php
/**
 * Fix Template Syntax Error
 */

require_once('/var/www/html/wp-config.php');

echo "🔧 Fixing Template Syntax Error 🔧\n\n";

// Read the template file and fix the escaping issue
$theme_dir = get_template_directory();
$template_file = $theme_dir . '/page-ecom-v2-landing.php';
$content = file_get_contents($template_file);

// Fix the PHP syntax issues in JavaScript
$content = str_replace(
    'this.src=\\\'<?php echo wp_upload_dir()[\"baseurl\"]; ?>/woocommerce-placeholder.webp\\\'',
    'this.src=\'<?php echo wp_upload_dir()[\"baseurl\"]; ?>/woocommerce-placeholder.webp\'',
    $content
);

$content = str_replace(
    'document.querySelectorAll(\\\'a[href^="#"]\\\')',
    'document.querySelectorAll(\'a[href^="#"]\')',
    $content
);

// Write the corrected content
file_put_contents($template_file, $content);

// Also try clearing any cached content
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
}

echo "✅ Fixed template syntax errors!\n";
echo "🌐 Try: http://localhost:8090\n";
?>