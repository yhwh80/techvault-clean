<?php
require_once('/var/www/html/wp-config.php');

echo "🛍️ Creating simple working shop page...\n";

// Create a simple shop page that actually works
$shop_content = '
<style>
.product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; padding: 20px; }
.product-item { background: white; border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center; }
.product-item img { width: 100%; max-width: 200px; height: 200px; object-fit: cover; border-radius: 5px; }
.product-title { font-size: 1.2em; font-weight: bold; margin: 15px 0; }
.product-price { font-size: 1.3em; color: #0073aa; font-weight: bold; margin: 10px 0; }
.product-btn { background: #0073aa; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; }
.product-btn:hover { background: #005177; color: white; text-decoration: none; }
</style>

<h1 style="text-align: center; color: #333; margin: 30px 0;">Our Products</h1>

<div class="product-grid">';

// Get products and display them simply
$products = wc_get_products(['limit' => -1, 'orderby' => 'date', 'order' => 'DESC']);

foreach ($products as $product) {
    $image_url = get_the_post_thumbnail_url($product->get_id(), 'medium');
    if (!$image_url) {
        $image_url = wc_placeholder_img_src('medium');
    }
    
    $shop_content .= '
    <div class="product-item">
        <img src="' . esc_url($image_url) . '" alt="' . esc_attr($product->get_name()) . '">
        <div class="product-title">' . $product->get_name() . '</div>
        <div class="product-price">$' . $product->get_price() . '</div>
        <p>' . wp_trim_words($product->get_short_description(), 15) . '</p>
        <a href="' . get_permalink($product->get_id()) . '" class="product-btn">View Details</a>
    </div>';
}

$shop_content .= '
</div>

<div style="text-align: center; padding: 40px 20px; background: #f9f9f9; margin-top: 40px;">
    <h2>Why Shop With Us?</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; max-width: 800px; margin: 20px auto;">
        <div><strong>✅ Quality Products</strong><br>Carefully selected items</div>
        <div><strong>🚚 Fast Shipping</strong><br>Quick delivery worldwide</div>
        <div><strong>💝 Best Prices</strong><br>Competitive pricing</div>
        <div><strong>🔒 Secure Payment</strong><br>Safe & encrypted checkout</div>
    </div>
</div>';

// Update the shop page with working content
wp_update_post([
    'ID' => 65,
    'post_content' => $shop_content
]);

echo "✅ Simple working shop page created\n";
echo "🌐 Test: http://localhost:8090/?page_id=65\n";

// Also create a backup products page
$products_page = get_page_by_path('products');
if ($products_page) {
    wp_update_post([
        'ID' => $products_page->ID,
        'post_content' => $shop_content
    ]);
    echo "✅ Products page also updated\n";
}

echo "🛍️ Working shop is ready!\n";
?>
