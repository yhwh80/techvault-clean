<?php
require_once('/var/www/html/wp-config.php');

echo "🛍️ Setting up proper WooCommerce shop with images...\n";

// Update WooCommerce shop page settings
update_option('woocommerce_shop_page_display', ''); // Show products
update_option('woocommerce_category_archive_display', ''); // Show products
update_option('woocommerce_default_catalog_orderby', 'menu_order'); // Default sorting

// Ensure shop page exists and is set correctly
$shop_page = get_page_by_path('shop');
if ($shop_page) {
    update_option('woocommerce_shop_page_id', $shop_page->ID);
    
    // Update shop page content to use WooCommerce shortcode
    wp_update_post([
        'ID' => $shop_page->ID,
        'post_content' => '[woocommerce_shop_page]'
    ]);
    echo "✅ Shop page configured with WooCommerce shortcode\n";
} else {
    echo "❌ Shop page not found\n";
}

// Update permalinks to support WooCommerce properly
update_option('permalink_structure', '/%postname%/');
flush_rewrite_rules();

// Set WooCommerce catalog settings for better image display
update_option('woocommerce_thumbnail_image_width', 300);
update_option('woocommerce_thumbnail_image_height', 300);
update_option('woocommerce_thumbnail_cropping', '1:1');

// Enable product gallery features
update_option('woocommerce_enable_gallery_zoom', 'yes');
update_option('woocommerce_enable_gallery_lightbox', 'yes');
update_option('woocommerce_enable_gallery_slider', 'yes');

// Update navigation menu to include proper shop link
$menu_name = 'primary';
$locations = get_theme_mod('nav_menu_locations');
if ($locations && array_key_exists($menu_name, $locations)) {
    $menu_id = $locations[$menu_name];
    
    // Clear existing menu
    $menu_items = wp_get_nav_menu_items($menu_id);
    foreach ($menu_items as $item) {
        wp_delete_post($item->ID, true);
    }
    
    // Add proper menu items
    $menu_items_data = [
        ['title' => 'Home', 'url' => home_url('/')],
        ['title' => 'Shop', 'url' => wc_get_page_permalink('shop')], // Use WooCommerce shop URL
        ['title' => 'About', 'url' => home_url('/?pagename=about-us')],
        ['title' => 'Contact', 'url' => home_url('/?pagename=contact')],
        ['title' => 'Cart', 'url' => wc_get_cart_url()]
    ];
    
    foreach ($menu_items_data as $index => $item) {
        wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-title' => $item['title'],
            'menu-item-url' => $item['url'],
            'menu-item-status' => 'publish',
            'menu-item-type' => 'custom',
            'menu-item-position' => $index + 1
        ]);
    }
    echo "✅ Navigation menu updated with proper shop link\n";
}

// Update homepage to link to proper shop page
$homepage_content = '
<div style="text-align: center; padding: 60px 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-bottom: 40px;">
    <h1 style="font-size: 4em; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Trending Tech Store</h1>
    <p style="font-size: 1.4em; margin-bottom: 25px; opacity: 0.95;">Discover the Latest Technology Products • Best Prices • Fast Shipping</p>
    <a href="' . wc_get_page_permalink('shop') . '" style="background: #ff6b6b; color: white; padding: 18px 40px; text-decoration: none; border-radius: 30px; font-size: 1.3em; display: inline-block; box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: all 0.3s ease; text-transform: uppercase; font-weight: bold;">🛍️ Shop Now</a>
</div>

<div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
    <div style="text-align: center; margin-bottom: 50px;">
        <h2 style="color: #333; font-size: 3em; margin-bottom: 20px;">Featured Products</h2>
        <p style="color: #666; font-size: 1.3em; max-width: 800px; margin: 0 auto; line-height: 1.6;">Premium technology products with real customer reviews and fast shipping.</p>
    </div>

    <div style="text-align: center; padding: 50px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 20px; margin-bottom: 50px; color: white;">
        <h2 style="margin-bottom: 30px; font-size: 2.5em;">🔥 Hot Products</h2>
        <p style="font-size: 1.2em; opacity: 0.95; margin-bottom: 40px;">Check out our most popular tech products with real product images</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; margin-top: 40px;">';

// Add product cards with actual WooCommerce data
$latest_products = wc_get_products(['limit' => 4, 'orderby' => 'date', 'order' => 'DESC']);
foreach ($latest_products as $product) {
    $image_url = get_the_post_thumbnail_url($product->get_id(), 'medium');
    $image_html = $image_url ? 
        '<img src="' . $image_url . '" alt="' . $product->get_name() . '" style="width: 80px; height: 80px; border-radius: 10px; object-fit: cover;">' : 
        '<div style="width: 80px; height: 80px; background: rgba(255,255,255,0.3); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5em;">📱</div>';
    
    $homepage_content .= '
        <div style="background: rgba(255,255,255,0.95); border-radius: 15px; padding: 25px; text-align: center; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
            <div style="margin: 0 auto 20px;">' . $image_html . '</div>
            <h4 style="color: #333; margin-bottom: 15px; font-size: 1.2em;">' . $product->get_name() . '</h4>
            <div style="font-size: 1.4em; font-weight: bold; color: #f5576c; margin-bottom: 20px;">$' . $product->get_price() . '</div>
            <a href="' . $product->get_permalink() . '" style="background: #667eea; color: white; padding: 12px 24px; text-decoration: none; border-radius: 25px; font-weight: bold; font-size: 0.95em;">View Product →</a>
        </div>';
}

$homepage_content .= '
        </div>
        <div style="margin-top: 50px;">
            <a href="' . wc_get_page_permalink('shop') . '" style="background: rgba(255,255,255,0.9); color: #f5576c; padding: 18px 35px; text-decoration: none; border-radius: 30px; font-size: 1.2em; font-weight: bold; box-shadow: 0 8px 25px rgba(0,0,0,0.2);">Shop All Products →</a>
        </div>
    </div>
</div>';

wp_update_post([
    'ID' => 5,
    'post_content' => $homepage_content
]);

echo "✅ Homepage updated with product images and proper shop links\n";
echo "🛍️ WooCommerce shop setup complete!\n";
echo "🌐 Shop URL: " . wc_get_page_permalink('shop') . "\n";
?>
