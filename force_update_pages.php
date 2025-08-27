<?php
/**
 * Force Update All Pages with Supabase URLs
 */

require_once('/var/www/html/wp-config.php');

echo "🔄 FORCE UPDATING ALL PAGES WITH SUPABASE URLS 🔄\n\n";

// Supabase image URLs for each product
$supabase_images = [
    107 => 'https://myjitqkgaayjxrhqjcbg.supabase.co/storage/v1/object/public/product-images/anker_737-powerbank-a1289_107.jpg',
    108 => 'https://myjitqkgaayjxrhqjcbg.supabase.co/storage/v1/object/public/product-images/sony_wf-1000xm4_108.jpg',
    109 => 'https://myjitqkgaayjxrhqjcbg.supabase.co/storage/v1/object/public/product-images/ugreen_usb-c-hub-cm276_109.jpg',
    110 => 'https://myjitqkgaayjxrhqjcbg.supabase.co/storage/v1/object/public/product-images/belkin_boostcharge-wiz017_110.jpg',
    111 => 'https://myjitqkgaayjxrhqjcbg.supabase.co/storage/v1/object/public/product-images/premium_laptop-stand_111.jpg'
];

// Get products to build new content
$products = [];
foreach ($supabase_images as $product_id => $image_url) {
    $product = get_post($product_id);
    if ($product) {
        $products[] = [
            'id' => $product_id,
            'title' => $product->post_title,
            'url' => get_permalink($product_id),
            'image' => $image_url,
            'brand' => get_post_meta($product_id, 'Brand', true),
            'model' => get_post_meta($product_id, 'Model Number', true),
            'description' => get_post_meta($product_id, 'Short Description', true),
            'price' => get_post_meta($product_id, '_regular_price', true)
        ];
    }
}

echo "Found " . count($products) . " products with Supabase images\n\n";

// 1. UPDATE SHOP PAGE (ID: 65)
echo "📝 Updating Shop Page...\n";

$shop_content = '
<style>
.product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; padding: 20px; }
.product-item { background: white; border: 1px solid #ddd; border-radius: 12px; padding: 25px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.3s ease; }
.product-item:hover { transform: translateY(-5px); box-shadow: 0 4px 15px rgba(0,0,0,0.15); }
.product-item img { width: 100%; max-width: 250px; height: 200px; object-fit: contain; border-radius: 8px; margin-bottom: 15px; background: #f8f9fa; }
.product-title { font-size: 1.3em; font-weight: bold; margin: 15px 0; color: #333; line-height: 1.3; }
.product-price { font-size: 1.5em; color: #ff4d00; font-weight: bold; margin: 15px 0; }
.product-brand { background: #e8f4f8; color: #0073aa; padding: 8px 15px; border-radius: 20px; font-size: 0.9em; margin: 10px 0; display: inline-block; font-weight: 600; }
.product-btn { background: linear-gradient(135deg, #ff4d00, #ff6b35); color: white; padding: 12px 25px; text-decoration: none; border-radius: 25px; display: inline-block; font-weight: bold; transition: all 0.3s ease; }
.product-btn:hover { background: linear-gradient(135deg, #e63946, #ff4d00); color: white; text-decoration: none; transform: scale(1.05); }
</style>

<h1 style="text-align: center;color: #333;margin: 40px 0;font-size: 2.5em">🔥 Trending Tech Gadgets</h1>
<p style="text-align: center;color: #666;font-size: 1.2em;margin-bottom: 40px">Authentic Products with Verified Specifications - Images Powered by Supabase</p>

<div class="product-grid">';

foreach ($products as $product) {
    // Set price
    $price = $product['price'] ?: '99.99';
    if (strpos($product['title'], 'Power Bank') !== false) $price = '149.99';
    elseif (strpos($product['title'], 'Earbuds') !== false) $price = '229.99';
    elseif (strpos($product['title'], 'Hub') !== false) $price = '79.99';
    elseif (strpos($product['title'], 'Charger') !== false) $price = '139.99';
    elseif (strpos($product['title'], 'Stand') !== false) $price = '89.99';
    
    $shop_content .= '
    <div class="product-item">
        <img src="' . $product['image'] . '" alt="' . esc_attr($product['title']) . '" loading="lazy">
        <div class="product-brand">' . ($product['brand'] ?: 'Premium') . '</div>
        <div class="product-title">' . esc_html($product['title']) . '</div>
        <div class="product-price">$' . $price . '</div>
        <a href="' . $product['url'] . '" class="product-btn">View Details</a>
    </div>';
}

$shop_content .= '
</div>

<div style="text-align: center;padding: 50px 20px;background: linear-gradient(135deg, #f8f9fa, #e9ecef);margin-top: 50px;border-radius: 15px">
    <h2>Why Shop With Us?</h2>
    <p>✅ Real Products | 🔍 Verified Specs | 🚚 Fast Shipping | 🔒 Secure Checkout</p>
</div>';

$shop_update = wp_update_post([
    'ID' => 65,
    'post_content' => $shop_content,
    'post_modified' => current_time('mysql'),
    'post_modified_gmt' => current_time('mysql', 1)
]);

if ($shop_update) {
    echo "✅ Shop page updated with Supabase images\n";
} else {
    echo "❌ Failed to update shop page\n";
}

// 2. UPDATE HOMEPAGE (ID: 105)
echo "📝 Updating Homepage...\n";

$homepage_content = '
<style>
.hero-section { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-align: center; padding: 100px 20px; margin-bottom: 60px; }
.hero-title { font-size: 3.5em; font-weight: 800; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
.hero-subtitle { font-size: 1.3em; margin-bottom: 30px; opacity: 0.9; }
.hero-cta { background: #ff4d00; color: white; padding: 15px 40px; font-size: 1.2em; text-decoration: none; border-radius: 30px; font-weight: bold; display: inline-block; transition: all 0.3s ease; }
.hero-cta:hover { background: #e63946; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }

.featured-section { padding: 60px 20px; background: #f8f9fa; }
.section-title { text-align: center; font-size: 2.5em; color: #333; margin-bottom: 20px; font-weight: 700; }
.product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 40px; max-width: 1200px; margin: 0 auto; }
.product-card { background: white; border-radius: 15px; padding: 30px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.1); transition: all 0.3s ease; }
.product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.15); }
.product-image { width: 100%; max-width: 280px; height: 220px; object-fit: contain; border-radius: 10px; margin-bottom: 20px; background: #f8f9fa; padding: 10px; }
.product-name { font-size: 1.4em; font-weight: 700; margin: 20px 0; color: #333; }
.product-price { font-size: 1.8em; color: #ff4d00; font-weight: 800; margin: 20px 0; }
.product-button { background: linear-gradient(135deg, #ff4d00, #ff6b35); color: white; padding: 15px 30px; text-decoration: none; border-radius: 25px; font-weight: bold; display: inline-block; transition: all 0.3s ease; }
.product-button:hover { background: linear-gradient(135deg, #e63946, #ff4d00); transform: scale(1.05); }
</style>

<!-- Hero Section -->
<div class="hero-section">
    <h1 class="hero-title">🔥 Trending Tech Gadgets</h1>
    <p class="hero-subtitle">Authentic Products • Real Specifications • Supabase Powered</p>
    <a href="/shop/" class="hero-cta">Shop Now →</a>
</div>

<!-- Featured Products -->
<div class="featured-section">
    <h2 class="section-title">Featured Products</h2>
    <div class="product-grid">';

// Show first 3 products on homepage
foreach (array_slice($products, 0, 3) as $product) {
    $price = '99.99';
    if (strpos($product['title'], 'Power Bank') !== false) $price = '149.99';
    elseif (strpos($product['title'], 'Earbuds') !== false) $price = '229.99';
    elseif (strpos($product['title'], 'Hub') !== false) $price = '79.99';
    
    $homepage_content .= '
        <div class="product-card">
            <img src="' . $product['image'] . '" alt="' . esc_attr($product['title']) . '" class="product-image" loading="lazy">
            <div class="product-name">' . esc_html($product['title']) . '</div>
            <div class="product-price">$' . $price . '</div>
            <a href="' . $product['url'] . '" class="product-button">View Details</a>
        </div>';
}

$homepage_content .= '
    </div>
</div>

<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-align: center; padding: 60px 20px;">
    <h2 style="font-size: 2.5em; margin-bottom: 20px;">Ready to Shop?</h2>
    <a href="/shop/" style="background: #ff4d00; color: white; padding: 15px 40px; font-size: 1.2em; text-decoration: none; border-radius: 30px; font-weight: bold; display: inline-block;">View All Products →</a>
</div>';

$home_update = wp_update_post([
    'ID' => 105,
    'post_content' => $homepage_content,
    'post_modified' => current_time('mysql'),
    'post_modified_gmt' => current_time('mysql', 1)
]);

if ($home_update) {
    echo "✅ Homepage updated with Supabase images\n";
} else {
    echo "❌ Failed to update homepage\n";
}

// 3. Clear ALL caches
echo "\n🧹 Clearing all caches...\n";

// WordPress object cache
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
    echo "✅ WordPress object cache cleared\n";
}

// Clear transients
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%'");
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_site_transient_%'");
echo "✅ Transients cleared\n";

// Clear Elementor cache if it exists
if (defined('ELEMENTOR_VERSION')) {
    if (class_exists('\Elementor\Plugin')) {
        \Elementor\Plugin::$instance->files_manager->clear_cache();
        echo "✅ Elementor cache cleared\n";
    }
}

// Clear WP Super Cache if it exists
if (function_exists('wp_cache_clear_cache')) {
    wp_cache_clear_cache();
    echo "✅ WP Super Cache cleared\n";
}

// Output the actual URLs being used
echo "\n📸 SUPABASE URLS NOW IN USE:\n";
foreach ($products as $product) {
    echo "  " . $product['title'] . ":\n";
    echo "    " . $product['image'] . "\n";
}

echo "\n🎉 FORCE UPDATE COMPLETE! 🎉\n";
echo "All pages have been completely rebuilt with Supabase URLs\n";
echo "Please refresh your browser (Ctrl+F5) to see the changes\n";