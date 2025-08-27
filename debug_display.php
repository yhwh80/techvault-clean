<?php
require_once('/var/www/html/wp-config.php');

echo "🔍 Debugging display issues...\n";

// Check active theme
$theme = wp_get_theme();
echo "Active theme: " . $theme->get('Name') . " v" . $theme->get('Version') . "\n";

// Check if images exist in database
$products = wc_get_products(['limit' => -1]);
foreach ($products as $product) {
    echo "\nProduct: " . $product->get_name() . "\n";
    
    // Check featured image
    $featured_id = get_post_thumbnail_id($product->get_id());
    if ($featured_id) {
        $featured_url = wp_get_attachment_url($featured_id);
        echo "  Featured image: $featured_url\n";
        
        // Check if file exists
        $file_path = str_replace(site_url(), '/var/www/html', $featured_url);
        if (file_exists($file_path)) {
            echo "  ✅ File exists on disk\n";
        } else {
            echo "  ❌ File missing: $file_path\n";
        }
    } else {
        echo "  ❌ No featured image set\n";
    }
    
    // Check gallery
    $gallery = get_post_meta($product->get_id(), '_product_image_gallery', true);
    if ($gallery) {
        $gallery_ids = explode(',', $gallery);
        echo "  Gallery images: " . count($gallery_ids) . "\n";
    } else {
        echo "  ❌ No gallery images\n";
    }
}

// Check WooCommerce settings
echo "\nWooCommerce image settings:\n";
echo "Gallery zoom: " . get_option('woocommerce_enable_gallery_zoom') . "\n";
echo "Gallery lightbox: " . get_option('woocommerce_enable_gallery_lightbox') . "\n";
echo "Gallery slider: " . get_option('woocommerce_enable_gallery_slider') . "\n";

// Check if theme supports WooCommerce
if (current_theme_supports('woocommerce')) {
    echo "✅ Theme supports WooCommerce\n";
} else {
    echo "❌ Theme does not support WooCommerce\n";
}

echo "\n🔧 Theme and image status checked!\n";
?>
