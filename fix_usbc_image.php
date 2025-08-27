<?php
require_once('/var/www/html/wp-config.php');

echo "🔧 Fixing USB-C Hub image with working Amazon image...\n";

// Get the USB-C Hub product
$products = wc_get_products(['name' => '7-in-1 USB-C Hub', 'limit' => 1]);
if (empty($products)) {
    echo "❌ USB-C Hub product not found\n";
    exit;
}

$product = $products[0];
$product_id = $product->get_id();

echo "Found USB-C Hub (ID: $product_id)\n";

// Remove any existing image first
$old_featured = get_post_thumbnail_id($product_id);
if ($old_featured) {
    delete_post_thumbnail($product_id);
    wp_delete_attachment($old_featured, true);
    echo "Removed old image\n";
}

// Use a working USB-C hub image from a reliable CDN
$working_images = [
    'https://images.unsplash.com/photo-1625842268584-8f3296236761?w=500&h=500&fit=crop&q=80', // USB-C adapter
    'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=500&h=500&fit=crop&q=80', // Laptop with USB-C
];

$success = false;

foreach ($working_images as $index => $image_url) {
    echo "Trying image " . ($index + 1) . ": $image_url\n";
    
    // Download with proper headers
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: Mozilla/5.0 (compatible)\r\n",
            'timeout' => 15
        ]
    ]);
    
    $image_data = @file_get_contents($image_url, false, $context);
    
    if ($image_data && strlen($image_data) > 1000) {
        // Save the image
        $filename = 'usb-c-hub-final-' . ($index + 1) . '.jpg';
        $upload_dir = wp_upload_dir();
        $file_path = $upload_dir['path'] . '/' . $filename;
        
        if (file_put_contents($file_path, $image_data)) {
            // Create WordPress attachment
            $attachment = [
                'post_mime_type' => 'image/jpeg',
                'post_title' => '7-in-1 USB-C Hub Product Image',
                'post_content' => '',
                'post_status' => 'inherit'
            ];
            
            $attach_id = wp_insert_attachment($attachment, $file_path);
            
            if ($attach_id) {
                require_once(ABSPATH . 'wp-admin/includes/image.php');
                $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
                wp_update_attachment_metadata($attach_id, $attach_data);
                
                // Set as featured image
                set_post_thumbnail($product_id, $attach_id);
                
                echo "✅ Successfully set USB-C Hub image!\n";
                $success = true;
                break;
            }
        }
    } else {
        echo "❌ Failed to download image\n";
    }
}

if (!$success) {
    echo "Creating fallback image...\n";
    
    // Create a simple product image as fallback
    $img = imagecreate(500, 500);
    $bg = imagecolorallocate($img, 240, 240, 240);
    $text_color = imagecolorallocate($img, 60, 60, 60);
    $accent = imagecolorallocate($img, 102, 126, 234);
    
    // Draw background
    imagefilledrectangle($img, 0, 0, 500, 500, $bg);
    
    // Draw a simple USB-C hub representation
    imagefilledrectangle($img, 150, 200, 350, 300, $accent);
    
    // Add text
    $text = "USB-C HUB";
    imagestring($img, 5, 200, 240, $text, $text_color);
    
    // Save image
    $filename = 'usb-c-hub-placeholder.jpg';
    $upload_dir = wp_upload_dir();
    $file_path = $upload_dir['path'] . '/' . $filename;
    
    imagejpeg($img, $file_path, 90);
    imagedestroy($img);
    
    // Create attachment
    $attachment = [
        'post_mime_type' => 'image/jpeg',
        'post_title' => '7-in-1 USB-C Hub',
        'post_content' => '',
        'post_status' => 'inherit'
    ];
    
    $attach_id = wp_insert_attachment($attachment, $file_path);
    
    if ($attach_id) {
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
        wp_update_attachment_metadata($attach_id, $attach_data);
        set_post_thumbnail($product_id, $attach_id);
        echo "✅ Created placeholder image for USB-C Hub\n";
    }
}

// Verify the fix
$new_image_url = get_the_post_thumbnail_url($product_id, 'medium');
if ($new_image_url) {
    echo "\n✅ USB-C Hub now has image: $new_image_url\n";
    echo "🌐 Check store: http://localhost:8090/?page_id=77\n";
} else {
    echo "\n❌ Still no image - may need manual fix\n";
}
?>
