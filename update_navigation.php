<?php
require_once('/var/www/html/wp-config.php');

echo "Updating navigation menu...\n";

// Get the primary menu
$menu_name = 'primary';
$locations = get_theme_mod('nav_menu_locations');
if ($locations && array_key_exists($menu_name, $locations)) {
    $menu_id = $locations[$menu_name];
} else {
    // Create a new menu if none exists
    $menu_id = wp_create_nav_menu('Primary Menu');
    $locations[$menu_name] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}

// Clear existing menu items
$menu_items = wp_get_nav_menu_items($menu_id);
foreach ($menu_items as $item) {
    wp_delete_post($item->ID, true);
}

echo "Cleared existing menu items\n";

// Add new menu items
$menu_items = [
    ['title' => 'Home', 'url' => home_url('/')],
    ['title' => 'Products', 'url' => home_url('/?pagename=products')],
    ['title' => 'About', 'url' => home_url('/?pagename=about-us')],
    ['title' => 'Contact', 'url' => home_url('/?pagename=contact')],
    ['title' => 'Cart', 'url' => home_url('/?pagename=cart')]
];

foreach ($menu_items as $index => $item) {
    wp_update_nav_menu_item($menu_id, 0, [
        'menu-item-title' => $item['title'],
        'menu-item-url' => $item['url'],
        'menu-item-status' => 'publish',
        'menu-item-type' => 'custom',
        'menu-item-position' => $index + 1
    ]);
    echo "Added menu item: {$item['title']}\n";
}

echo "Navigation menu updated successfully!\n";

// Update homepage to include products link
$homepage_content = '
<div style="text-align: center; padding: 40px 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-bottom: 30px;">
    <h1 style="font-size: 3em; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Trending Tech Gadgets</h1>
    <p style="font-size: 1.3em; margin-bottom: 30px; opacity: 0.9;">Discover the latest technology accessories that enhance your digital lifestyle</p>
    <a href="/?pagename=products" style="background: #ff6b6b; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-size: 1.1em; display: inline-block; box-shadow: 0 4px 15px rgba(0,0,0,0.2); transition: all 0.3s ease;">🛍️ Shop Now</a>
</div>

<div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
    <div style="text-align: center; margin-bottom: 40px;">
        <h2 style="color: #333; font-size: 2.5em; margin-bottom: 15px;">Why Choose Our Tech Gadgets?</h2>
        <p style="color: #666; font-size: 1.1em; max-width: 600px; margin: 0 auto;">We curate the most innovative and practical technology accessories to keep you connected, productive, and entertained.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 50px;">
        <div style="text-align: center; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
            <div style="background: #4facfe; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.5em;">⚡</div>
            <h3 style="color: #333; margin-bottom: 15px;">Premium Quality</h3>
            <p style="color: #666; line-height: 1.6;">Only the highest quality products from trusted manufacturers make it to our store.</p>
        </div>
        <div style="text-align: center; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
            <div style="background: #43e97b; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.5em;">🚚</div>
            <h3 style="color: #333; margin-bottom: 15px;">Fast Shipping</h3>
            <p style="color: #666; line-height: 1.6;">Get your tech gadgets delivered quickly with our reliable shipping partners.</p>
        </div>
        <div style="text-align: center; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
            <div style="background: #fa709a; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.5em;">💝</div>
            <h3 style="color: #333; margin-bottom: 15px;">Great Prices</h3>
            <p style="color: #666; line-height: 1.6;">Competitive pricing on all products with regular sales and special offers.</p>
        </div>
    </div>

    <div style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 10px; margin-bottom: 30px;">
        <h2 style="color: #333; margin-bottom: 20px;">Featured Products</h2>
        <p style="color: #666; margin-bottom: 30px;">Check out our most popular tech accessories</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h4 style="color: #333; margin-bottom: 10px;">Wireless Charging Pad</h4>
                <p style="color: #666; margin-bottom: 15px;">Fast wireless charging for all compatible devices</p>
                <div style="font-size: 1.2em; font-weight: bold; color: #4facfe; margin-bottom: 15px;">$29.99</div>
                <a href="/?product=wireless-charging-pad" style="background: #4facfe; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px;">View Product</a>
            </div>
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h4 style="color: #333; margin-bottom: 10px;">Bluetooth Earbuds Pro</h4>
                <p style="color: #666; margin-bottom: 15px;">Premium wireless earbuds with noise cancellation</p>
                <div style="font-size: 1.2em; font-weight: bold; color: #4facfe; margin-bottom: 15px;">$79.99</div>
                <a href="/?product=bluetooth-earbuds-pro" style="background: #4facfe; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px;">View Product</a>
            </div>
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h4 style="color: #333; margin-bottom: 10px;">Phone Camera Lens Kit</h4>
                <p style="color: #666; margin-bottom: 15px;">Professional photography lenses for smartphones</p>
                <div style="font-size: 1.2em; font-weight: bold; color: #4facfe; margin-bottom: 15px;">$49.99</div>
                <a href="/?product=phone-camera-lens-kit" style="background: #4facfe; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px;">View Product</a>
            </div>
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h4 style="color: #333; margin-bottom: 10px;">Portable Power Bank</h4>
                <p style="color: #666; margin-bottom: 15px;">High-capacity 20000mAh power bank</p>
                <div style="font-size: 1.2em; font-weight: bold; color: #4facfe; margin-bottom: 15px;">$39.99</div>
                <a href="/?product=portable-power-bank-20000mah" style="background: #4facfe; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px;">View Product</a>
            </div>
        </div>
        <div style="margin-top: 30px;">
            <a href="/?pagename=products" style="background: #ff6b6b; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-size: 1.1em;">View All Products →</a>
        </div>
    </div>
</div>';

wp_update_post([
    'ID' => 5,
    'post_content' => $homepage_content
]);

echo "Homepage updated with improved design and navigation!\n";
?>
