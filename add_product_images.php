<?php
require_once('/var/www/html/wp-config.php');

echo "📸 Adding product images to store...\n";

// Real product images from Unsplash (free stock photos)
$product_images = [
    'smart-fitness-tracker-ring' => [
        'https://images.unsplash.com/photo-1544117519-31a4b719223d?w=500&h=500&fit=crop',
        'https://images.unsplash.com/photo-1575311373937-040b8e1fd5b6?w=500&h=500&fit=crop',
        'https://images.unsplash.com/photo-1434494878577-86c23bcb06b9?w=500&h=500&fit=crop'
    ],
    'portable-mini-projector' => [
        'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=500&h=500&fit=crop',
        'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=500&h=500&fit=crop'
    ],
    'magnetic-wireless-car-charger' => [
        'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=500&h=500&fit=crop',
        'https://images.unsplash.com/photo-1621768216002-5ac171876625?w=500&h=500&fit=crop'
    ],
    '7-in-1-usb-c-hub' => [
        'https://images.unsplash.com/photo-1625842268584-8f3296236761?w=500&h=500&fit=crop',
        'https://images.unsplash.com/photo-1609592806519-cb5c3b1d0f00?w=500&h=500&fit=crop'
    ]
];

// Function to download and set product images
function set_product_image($product_id, $image_url, $alt_text) {
    // Download image
    $image_data = file_get_contents($image_url);
    if (!$image_data) return false;
    
    $filename = basename(parse_url($image_url, PHP_URL_PATH)) . '.jpg';
    $upload_dir = wp_upload_dir();
    $file_path = $upload_dir['path'] . '/' . $filename;
    
    file_put_contents($file_path, $image_data);
    
    // Create attachment
    $attachment = [
        'post_mime_type' => 'image/jpeg',
        'post_title' => $alt_text,
        'post_content' => '',
        'post_status' => 'inherit'
    ];
    
    $attach_id = wp_insert_attachment($attachment, $file_path);
    require_once(ABSPATH . 'wp-admin/includes/image.php');
    $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
    wp_update_attachment_metadata($attach_id, $attach_data);
    
    return $attach_id;
}

// Add images to products
$products = wc_get_products(['limit' => -1]);
foreach ($products as $product) {
    $slug = $product->get_slug();
    
    if (isset($product_images[$slug])) {
        echo "Adding images for: " . $product->get_name() . "\n";
        
        $images = $product_images[$slug];
        $gallery_ids = [];
        
        foreach ($images as $index => $image_url) {
            $attachment_id = set_product_image(
                $product->get_id(), 
                $image_url, 
                $product->get_name() . " - Image " . ($index + 1)
            );
            
            if ($attachment_id) {
                if ($index === 0) {
                    // Set as featured image
                    set_post_thumbnail($product->get_id(), $attachment_id);
                    echo "  ✅ Featured image set\n";
                }
                $gallery_ids[] = $attachment_id;
            }
        }
        
        // Set gallery images
        if (!empty($gallery_ids)) {
            update_post_meta($product->get_id(), '_product_image_gallery', implode(',', $gallery_ids));
            echo "  ✅ Gallery images added\n";
        }
    }
}

echo "📸 Product images added successfully!\n";
?>
