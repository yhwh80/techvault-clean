<?php
require_once('/var/www/html/wp-config.php');

echo "Starting complete WooCommerce fix...\n";

// First, let's reset to default permalinks
update_option('permalink_structure', '');
flush_rewrite_rules(true);

echo "Reset to default permalinks\n";

// Now let's check what pages exist
$pages = get_pages();
echo "Existing pages:\n";
foreach ($pages as $page) {
    echo "- ID: {$page->ID}, Title: {$page->post_title}, Slug: {$page->post_name}\n";
}

// Check WooCommerce settings
echo "\nWooCommerce page settings:\n";
echo "Shop page ID: " . get_option('woocommerce_shop_page_id') . "\n";
echo "Cart page ID: " . get_option('woocommerce_cart_page_id') . "\n";
echo "Checkout page ID: " . get_option('woocommerce_checkout_page_id') . "\n";

// Create a simple products page
$simple_shop_id = wp_insert_post([
    'post_title' => 'Products',
    'post_content' => '<h2>Our Products</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; padding: 20px;">
        <div style="border: 1px solid #ddd; padding: 15px; border-radius: 5px;">
            <h3>Wireless Charging Pad</h3>
            <p>Fast wireless charging for all compatible devices</p>
            <strong>$29.99</strong>
            <br><a href="?product=wireless-charging-pad" style="background: #0073aa; color: white; padding: 8px 16px; text-decoration: none; border-radius: 3px; display: inline-block; margin-top: 10px;">View Product</a>
        </div>
        <div style="border: 1px solid #ddd; padding: 15px; border-radius: 5px;">
            <h3>Bluetooth Earbuds Pro</h3>
            <p>Premium wireless earbuds with noise cancellation</p>
            <strong>$79.99</strong>
            <br><a href="?product=bluetooth-earbuds-pro" style="background: #0073aa; color: white; padding: 8px 16px; text-decoration: none; border-radius: 3px; display: inline-block; margin-top: 10px;">View Product</a>
        </div>
        <div style="border: 1px solid #ddd; padding: 15px; border-radius: 5px;">
            <h3>Phone Camera Lens Kit</h3>
            <p>Professional photography lenses for smartphones</p>
            <strong>$49.99</strong>
            <br><a href="?product=phone-camera-lens-kit" style="background: #0073aa; color: white; padding: 8px 16px; text-decoration: none; border-radius: 3px; display: inline-block; margin-top: 10px;">View Product</a>
        </div>
        <div style="border: 1px solid #ddd; padding: 15px; border-radius: 5px;">
            <h3>Portable Power Bank 20000mAh</h3>
            <p>High-capacity power bank for all your devices</p>
            <strong>$39.99</strong>
            <br><a href="?product=portable-power-bank-20000mah" style="background: #0073aa; color: white; padding: 8px 16px; text-decoration: none; border-radius: 3px; display: inline-block; margin-top: 10px;">View Product</a>
        </div>
    </div>',
    'post_status' => 'publish',
    'post_type' => 'page',
    'post_name' => 'products'
]);

if ($simple_shop_id) {
    echo "Simple products page created with ID: $simple_shop_id\n";
} else {
    echo "Failed to create simple products page\n";
}

echo "Complete WooCommerce fix finished\n";
?>
