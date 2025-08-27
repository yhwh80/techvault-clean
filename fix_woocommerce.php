<?php
// WordPress configuration
require_once('/var/www/html/wp-config.php');

echo "Fixing WooCommerce configuration...\n";

// Update permalinks to work with WooCommerce
update_option('permalink_structure', '/%postname%/');

// Flush rewrite rules
flush_rewrite_rules(true);

// Create shop page if it doesn't exist
$shop_page = get_page_by_path('shop');
if (!$shop_page) {
    $shop_page_id = wp_insert_post([
        'post_title' => 'Shop',
        'post_content' => '[woocommerce_shop_page]',
        'post_status' => 'publish',
        'post_type' => 'page',
        'post_name' => 'shop'
    ]);
    
    if ($shop_page_id) {
        update_option('woocommerce_shop_page_id', $shop_page_id);
        echo "Shop page created with ID: $shop_page_id\n";
    }
} else {
    update_option('woocommerce_shop_page_id', $shop_page->ID);
    echo "Shop page already exists with ID: " . $shop_page->ID . "\n";
}

// Create cart page if it doesn't exist
$cart_page = get_page_by_path('cart');
if (!$cart_page) {
    $cart_page_id = wp_insert_post([
        'post_title' => 'Cart',
        'post_content' => '[woocommerce_cart]',
        'post_status' => 'publish',
        'post_type' => 'page',
        'post_name' => 'cart'
    ]);
    
    if ($cart_page_id) {
        update_option('woocommerce_cart_page_id', $cart_page_id);
        echo "Cart page created with ID: $cart_page_id\n";
    }
}

// Create checkout page if it doesn't exist
$checkout_page = get_page_by_path('checkout');
if (!$checkout_page) {
    $checkout_page_id = wp_insert_post([
        'post_title' => 'Checkout',
        'post_content' => '[woocommerce_checkout]',
        'post_status' => 'publish',
        'post_type' => 'page',
        'post_name' => 'checkout'
    ]);
    
    if ($checkout_page_id) {
        update_option('woocommerce_checkout_page_id', $checkout_page_id);
        echo "Checkout page created with ID: $checkout_page_id\n";
    }
}

// Create my account page if it doesn't exist
$account_page = get_page_by_path('my-account');
if (!$account_page) {
    $account_page_id = wp_insert_post([
        'post_title' => 'My Account',
        'post_content' => '[woocommerce_my_account]',
        'post_status' => 'publish',
        'post_type' => 'page',
        'post_name' => 'my-account'
    ]);
    
    if ($account_page_id) {
        update_option('woocommerce_myaccount_page_id', $account_page_id);
        echo "My Account page created with ID: $account_page_id\n";
    }
}

// Set WooCommerce as initialized
update_option('woocommerce_setup_complete', true);

// Force regenerate WooCommerce permalinks
WC_Install::create_pages();
flush_rewrite_rules(true);

echo "WooCommerce configuration completed successfully!\n";
echo "Shop page should now be accessible at: http://localhost:8090/shop\n";
?>
