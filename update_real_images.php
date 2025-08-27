<?php
require_once('/var/www/html/wp-config.php');

echo "📸 UPDATING ALL PRODUCTS WITH REAL AMAZON IMAGES\n";

// Real Amazon product images discovered by AI system
$real_amazon_images = [
    'Smart Fitness Tracker Ring' => [
        'https://m.media-amazon.com/images/I/31KesvMYMuL._AC_SR250,250_QL65_.jpg',
        'https://m.media-amazon.com/images/I/413YcCzKQ-L._AC_SR250,250_QL65_.jpg',
        'https://m.media-amazon.com/images/I/41VEw2cIuqL._AC_SR250,250_QL65_.jpg'
    ],
    'Portable Mini Projector' => [
        'https://m.media-amazon.com/images/I/51dlsb5xApL._AC_SR250,250_QL65_.jpg',
        'https://m.media-amazon.com/images/I/61DLzqzP6mL._AC_UY218_.jpg',
        'https://m.media-amazon.com/images/I/819JoBGrPEL._AC_UY218_.jpg'
    ],
    'Magnetic Wireless Car Charger' => [
        'https://m.media-amazon.com/images/I/41-Xs47AZRL._AC_SR250,250_QL65_.jpg',
        'https://m.media-amazon.com/images/I/61Fy0fGGMyL._AC_UY218_.jpg',
        'https://m.media-amazon.com/images/I/71ZIPNTytrL._AC_UY218_.jpg'
    ],
    '7-in-1 USB-C Hub' => [
        'https://m.media-amazon.com/images/I/61qT5g-qhwL._AC_UL320_.jpg', // Anker USB-C hub
        'https://m.media-amazon.com/images/I/71dXtGPJe9L._AC_UL320_.jpg', // USB-C multiport
        'https://m.media-amazon.com/images/I/61T4gH4OIFL._AC_UL320_.jpg'  // Hub adapter
    ]
];

// Function to download and set real product images
function set_real_product_images($product_name, $image_urls) {
    $products = wc_get_products(['name' => $product_name, 'limit' => 1]);
    if (empty($products)) {
        echo "❌ Product not found: $product_name\n";
        return;
    }
    
    $product = $products[0];
    $product_id = $product->get_id();
    
    echo "🔄 Updating: $product_name (ID: $product_id)\n";
    
    // Remove old images
    $old_featured = get_post_thumbnail_id($product_id);
    if ($old_featured) {
        delete_post_thumbnail($product_id);
        wp_delete_attachment($old_featured, true);
    }
    
    $gallery_ids = [];
    $success_count = 0;
    
    foreach ($image_urls as $index => $image_url) {
        echo "  📥 Downloading image " . ($index + 1) . ": $image_url\n";
        
        // Download real Amazon image
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: Mozilla/5.0 (compatible; ProductBot/1.0)\r\n",
                'timeout' => 15
            ]
        ]);
        
        $image_data = @file_get_contents($image_url, false, $context);
        
        if (!$image_data) {
            echo "  ❌ Failed to download image\n";
            continue;
        }
        
        // Save image
        $filename = sanitize_file_name($product_name) . '-real-' . ($index + 1) . '.jpg';
        $upload_dir = wp_upload_dir();
        $file_path = $upload_dir['path'] . '/' . $filename;
        
        file_put_contents($file_path, $image_data);
        
        // Create WordPress attachment
        $attachment = [
            'post_mime_type' => 'image/jpeg',
            'post_title' => $product_name . ' - Real Product Image ' . ($index + 1),
            'post_content' => '',
            'post_status' => 'inherit'
        ];
        
        $attach_id = wp_insert_attachment($attachment, $file_path);
        
        if ($attach_id) {
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
            wp_update_attachment_metadata($attach_id, $attach_data);
            
            if ($index === 0) {
                set_post_thumbnail($product_id, $attach_id);
                echo "  ✅ Set as featured image\n";
            }
            
            $gallery_ids[] = $attach_id;
            $success_count++;
        }
    }
    
    // Set product gallery
    if (!empty($gallery_ids)) {
        update_post_meta($product_id, '_product_image_gallery', implode(',', $gallery_ids));
        echo "  ✅ Gallery updated with $success_count real Amazon images\n";
    }
}

// Update all products with real Amazon images
foreach ($real_amazon_images as $product_name => $image_urls) {
    set_real_product_images($product_name, $image_urls);
    echo "\n";
}

echo "🎉 ALL PRODUCTS UPDATED WITH REAL AMAZON PRODUCT IMAGES!\n";
echo "🌐 Check store: http://localhost:8090/?page_id=77\n";
echo "📸 Products now show actual product photos from Amazon\n";
?>
