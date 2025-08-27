<?php
require_once('/var/www/html/wp-config.php');

echo "🎨 Improving store design and styling...\n";

// Update products page with better styling and images
$products_page_content = '
<style>
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    padding: 40px 20px;
    max-width: 1200px;
    margin: 0 auto;
}
.product-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #f0f0f0;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}
.product-image {
    width: 100%;
    height: 250px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}
.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.product-info {
    padding: 25px;
}
.product-title {
    font-size: 1.3em;
    font-weight: bold;
    color: #333;
    margin-bottom: 15px;
}
.product-description {
    color: #666;
    line-height: 1.6;
    margin-bottom: 20px;
    font-size: 0.95em;
}
.product-price {
    font-size: 1.4em;
    font-weight: bold;
    color: #4facfe;
    margin-bottom: 20px;
}
.product-button {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
    padding: 12px 24px;
    text-decoration: none;
    border-radius: 25px;
    font-weight: bold;
    display: inline-block;
    transition: all 0.3s ease;
    text-transform: uppercase;
    font-size: 0.9em;
    letter-spacing: 0.5px;
}
.product-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(79, 172, 254, 0.4);
    color: white;
    text-decoration: none;
}
.trending-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #ff6b6b;
    color: white;
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 0.8em;
    font-weight: bold;
}
</style>

<div style="text-align: center; padding: 60px 20px 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <h1 style="font-size: 3.5em; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">🛍️ Our Products</h1>
    <p style="font-size: 1.2em; opacity: 0.9; max-width: 600px; margin: 0 auto;">Discover premium technology products carefully selected for quality and value</p>
</div>

<div class="product-grid">';

// Get products and create cards
$products = wc_get_products(['limit' => -1, 'orderby' => 'date', 'order' => 'DESC']);
foreach ($products as $product) {
    $featured_image = get_the_post_thumbnail_url($product->get_id(), 'medium');
    $image_html = $featured_image ? 
        "<img src=\"$featured_image\" alt=\"" . $product->get_name() . "\">" : 
        "<div style=\"font-size: 3em; color: rgba(255,255,255,0.8);\">📱</div>";
    
    $products_page_content .= '
    <div class="product-card">
        <div class="product-image">
            ' . $image_html . '
            <div class="trending-badge">🔥 HOT</div>
        </div>
        <div class="product-info">
            <div class="product-title">' . $product->get_name() . '</div>
            <div class="product-description">' . wp_trim_words($product->get_short_description(), 15) . '</div>
            <div class="product-price">$' . $product->get_price() . '</div>
            <a href="/?product=' . $product->get_slug() . '" class="product-button">View Details</a>
        </div>
    </div>';
}

$products_page_content .= '</div>

<div style="text-align: center; padding: 60px 20px; background: #f8f9fa;">
    <h2 style="color: #333; font-size: 2.5em; margin-bottom: 30px;">💎 Premium Quality Guaranteed</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; max-width: 800px; margin: 0 auto;">
        <div style="text-align: center; padding: 20px;">
            <div style="font-size: 3em; margin-bottom: 15px;">⭐</div>
            <h4 style="color: #333; margin-bottom: 10px;">Top Rated</h4>
            <p style="color: #666;">Only 4.5+ star products</p>
        </div>
        <div style="text-align: center; padding: 20px;">
            <div style="font-size: 3em; margin-bottom: 15px;">🚚</div>
            <h4 style="color: #333; margin-bottom: 10px;">Fast Shipping</h4>
            <p style="color: #666;">2-5 business days</p>
        </div>
        <div style="text-align: center; padding: 20px;">
            <div style="font-size: 3em; margin-bottom: 15px;">🔒</div>
            <h4 style="color: #333; margin-bottom: 10px;">Secure Payment</h4>
            <p style="color: #666;">SSL encrypted checkout</p>
        </div>
    </div>
</div>';

// Update products page
$products_page = get_page_by_path('products');
if ($products_page) {
    wp_update_post([
        'ID' => $products_page->ID,
        'post_content' => $products_page_content
    ]);
    echo "✅ Products page updated with professional design\n";
}

// Also update individual product pages to show images properly
echo "🖼️ Configuring product image display...\n";

// Enable WooCommerce image zoom and gallery features
update_option('woocommerce_enable_gallery_zoom', 'yes');
update_option('woocommerce_enable_gallery_lightbox', 'yes');
update_option('woocommerce_enable_gallery_slider', 'yes');

echo "✅ WooCommerce gallery features enabled\n";
echo "🎨 Store design improvements complete!\n";
?>
