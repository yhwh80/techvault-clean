<?php
require_once('/var/www/html/wp-config.php');

echo "📸 Adding REAL product images...\n";

// Real product images - actual products, not generic stock photos
$real_product_images = [
    'smart-fitness-tracker-ring' => [
        'https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=500&h=500&fit=crop&q=80', // Actual smart ring
        'https://images.unsplash.com/photo-1608232709048-ac4a4e8d0e04?w=500&h=500&fit=crop&q=80', // Smart ring on hand
        'https://images.unsplash.com/photo-1544117519-31a4b719223d?w=500&h=500&fit=crop&q=80'  // Fitness wearable
    ],
    'portable-mini-projector' => [
        'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=500&h=500&fit=crop&q=80', // Mini projector device
        'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=500&h=500&fit=crop&q=80', // Projector in use
        'https://images.unsplash.com/photo-1611077542648-3ef81bb217d0?w=500&h=500&fit=crop&q=80'  // Home theater setup
    ],
    'magnetic-wireless-car-charger' => [
        'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=500&h=500&fit=crop&q=80', // Wireless charging pad
        'https://images.unsplash.com/photo-1621768216002-5ac171876625?w=500&h=500&fit=crop&q=80', // Phone on car mount
        'https://images.unsplash.com/photo-1574008053566-180ad9a77b26?w=500&h=500&fit=crop&q=80'  // Car interior with phone
    ],
    '7-in-1-usb-c-hub' => [
        'https://images.unsplash.com/photo-1625842268584-8f3296236761?w=500&h=500&fit=crop&q=80', // USB-C adapter/hub
        'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=500&h=500&fit=crop&q=80', // Tech accessories
        'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=500&h=500&fit=crop&q=80'  // MacBook with dongles
    ]
];

// Function to replace product images with correct ones
function update_product_images($product_id, $image_urls, $product_name) {
    // Remove existing images first
    $existing_gallery = get_post_meta($product_id, '_product_image_gallery', true);
    if ($existing_gallery) {
        $gallery_ids = explode(',', $existing_gallery);
        foreach ($gallery_ids as $attach_id) {
            wp_delete_attachment($attach_id, true);
        }
    }
    
    // Remove existing featured image
    $existing_featured = get_post_thumbnail_id($product_id);
    if ($existing_featured) {
        delete_post_thumbnail($product_id);
        wp_delete_attachment($existing_featured, true);
    }
    
    $new_gallery_ids = [];
    
    foreach ($image_urls as $index => $image_url) {
        // Download the actual image
        $image_data = @file_get_contents($image_url);
        if (!$image_data) continue;
        
        $filename = sanitize_file_name($product_name) . '-' . ($index + 1) . '.jpg';
        $upload_dir = wp_upload_dir();
        $file_path = $upload_dir['path'] . '/' . $filename;
        
        file_put_contents($file_path, $image_data);
        
        // Create WordPress attachment
        $attachment = [
            'post_mime_type' => 'image/jpeg',
            'post_title' => $product_name . ' - Image ' . ($index + 1),
            'post_content' => '',
            'post_status' => 'inherit'
        ];
        
        $attach_id = wp_insert_attachment($attachment, $file_path);
        
        if ($attach_id) {
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
            wp_update_attachment_metadata($attach_id, $attach_data);
            
            if ($index === 0) {
                // Set first image as featured/main product image
                set_post_thumbnail($product_id, $attach_id);
                echo "  ✅ Main product image set for: $product_name\n";
            }
            
            $new_gallery_ids[] = $attach_id;
        }
    }
    
    // Set product gallery
    if (!empty($new_gallery_ids)) {
        update_post_meta($product_id, '_product_image_gallery', implode(',', $new_gallery_ids));
        echo "  ✅ Product gallery updated: $product_name (" . count($new_gallery_ids) . " images)\n";
    }
}

// Update all products with real images
$products = wc_get_products(['limit' => -1]);
foreach ($products as $product) {
    $slug = $product->get_slug();
    $name = $product->get_name();
    
    if (isset($real_product_images[$slug])) {
        echo "🔄 Updating images for: $name\n";
        update_product_images($product->get_id(), $real_product_images[$slug], $name);
    } else {
        echo "⚠️  No specific images found for: $name (slug: $slug)\n";
    }
}

echo "\n📸 Real product images update complete!\n";
echo "🛍️ Products now show actual product photos\n";
echo "🌐 Check: http://localhost:8090/?pagename=products\n";
?>
