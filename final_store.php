<?php
require_once('/var/www/html/wp-config.php');

echo "🛍️ Creating final working store...\n";

$store_content = '<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">

<div style="text-align: center; margin-bottom: 40px;">
    <h1 style="color: #333; font-size: 2.5em; margin-bottom: 10px;">🛍️ Tech Products Store</h1>
    <p style="color: #666; font-size: 1.1em;">Discover premium technology products with fast shipping</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 40px;">';

// Get all products
$products = wc_get_products(['limit' => -1]);

foreach ($products as $product) {
    $image_url = get_the_post_thumbnail_url($product->get_id(), 'medium');
    if (!$image_url) {
        $image_url = '/wp-content/uploads/woocommerce-placeholder-300x300.webp';
    }
    
    $store_content .= '
    <div style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
        <div style="height: 250px; overflow: hidden;">
            <img src="' . $image_url . '" alt="' . esc_attr($product->get_name()) . '" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <div style="padding: 20px;">
            <h3 style="color: #333; margin: 0 0 10px 0; font-size: 1.2em;">' . $product->get_name() . '</h3>
            <p style="color: #666; font-size: 0.9em; line-height: 1.4; margin-bottom: 15px;">' . wp_trim_words($product->get_short_description(), 12) . '</p>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 1.3em; font-weight: bold; color: #0073aa;">$' . $product->get_price() . '</span>
                <a href="' . get_permalink($product->get_id()) . '" style="background: #0073aa; color: white; padding: 8px 16px; text-decoration: none; border-radius: 5px; font-size: 0.9em;">View Product</a>
            </div>
        </div>
    </div>';
}

$store_content .= '</div>

<div style="background: #f8f9fa; padding: 40px 20px; border-radius: 10px; text-align: center;">
    <h2 style="color: #333; margin-bottom: 30px;">Why Choose Our Store?</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div style="padding: 20px;">
            <div style="font-size: 2em; margin-bottom: 10px;">⚡</div>
            <h4 style="color: #333; margin-bottom: 8px;">Fast Delivery</h4>
            <p style="color: #666; font-size: 0.9em;">Quick shipping worldwide</p>
        </div>
        <div style="padding: 20px;">
            <div style="font-size: 2em; margin-bottom: 10px;">🔒</div>
            <h4 style="color: #333; margin-bottom: 8px;">Secure Payment</h4>
            <p style="color: #666; font-size: 0.9em;">Safe checkout process</p>
        </div>
        <div style="padding: 20px;">
            <div style="font-size: 2em; margin-bottom: 10px;">⭐</div>
            <h4 style="color: #333; margin-bottom: 8px;">Top Quality</h4>
            <p style="color: #666; font-size: 0.9em;">Premium products only</p>
        </div>
        <div style="padding: 20px;">
            <div style="font-size: 2em; margin-bottom: 10px;">💝</div>
            <h4 style="color: #333; margin-bottom: 8px;">Best Prices</h4>
            <p style="color: #666; font-size: 0.9em;">Competitive pricing</p>
        </div>
    </div>
</div>

</div>';

// Update store page
wp_update_post([
    'ID' => 77,
    'post_content' => $store_content
]);

echo "✅ Store page updated with products\n";
echo "🌐 Working store: http://localhost:8090/?page_id=77\n";

// Update navigation menu
$menu_name = 'primary';
$locations = get_theme_mod('nav_menu_locations');
if ($locations && array_key_exists($menu_name, $locations)) {
    $menu_id = $locations[$menu_name];
    
    // Update shop link to point to working store
    $menu_items = wp_get_nav_menu_items($menu_id);
    foreach ($menu_items as $item) {
        if ($item->title == 'Shop') {
            wp_update_nav_menu_item($menu_id, $item->ID, [
                'menu-item-title' => 'Shop',
                'menu-item-url' => home_url('/?page_id=77'),
                'menu-item-status' => 'publish'
            ]);
            echo "✅ Navigation updated to working store\n";
            break;
        }
    }
}

// Update homepage link
$homepage_content = get_post_field('post_content', 5);
$updated_homepage = str_replace('/?pagename=products', '/?page_id=77', $homepage_content);
$updated_homepage = str_replace('/?page_id=24', '/?page_id=77', $updated_homepage);

wp_update_post([
    'ID' => 5,
    'post_content' => $updated_homepage
]);

echo "✅ Homepage links updated\n";
echo "🎉 WORKING STORE IS READY!\n";
?>
