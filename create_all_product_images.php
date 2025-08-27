<?php
/**
 * Create Product Images for All Products
 */

require_once('/var/www/html/wp-config.php');

function create_product_image($product_id, $brand, $model, $features) {
    echo "Creating image for product ID: {$product_id} - {$brand} {$model}...\n";
    
    $width = 800;
    $height = 600;
    $image = imagecreatetruecolor($width, $height);
    
    // Colors
    $white = imagecolorallocate($image, 255, 255, 255);
    $brand_color = imagecolorallocate($image, 255, 77, 0); // Orange theme
    $dark_gray = imagecolorallocate($image, 45, 45, 45);
    $light_gray = imagecolorallocate($image, 180, 180, 180);
    $black = imagecolorallocate($image, 0, 0, 0);
    
    // Fill background
    imagefill($image, 0, 0, $white);
    
    // Draw main product rectangle
    $product_x = 200;
    $product_y = 150;
    $product_width = 400;
    $product_height = 200;
    
    imagefilledrectangle($image, $product_x, $product_y, 
                        $product_x + $product_width, $product_y + $product_height, 
                        $light_gray);
    imagerectangle($image, $product_x, $product_y, 
                  $product_x + $product_width, $product_y + $product_height, 
                  $dark_gray);
    
    // Add brand name
    imagestring($image, 5, $product_x + 50, $product_y + 30, $brand, $brand_color);
    
    // Add model name
    imagestring($image, 4, $product_x + 50, $product_y + 60, $model, $black);
    
    // Add some visual elements based on product type
    if (strpos($model, 'Power Bank') !== false) {
        // Draw ports
        imagefilledrectangle($image, $product_x + 50, $product_y + 120, $product_x + 70, $product_y + 130, $black);
        imagefilledrectangle($image, $product_x + 80, $product_y + 120, $product_x + 100, $product_y + 130, $black);
        imagestring($image, 2, $product_x + 50, $product_y + 140, 'USB-C', $dark_gray);
        
        // Add LED indicators
        for ($i = 0; $i < 4; $i++) {
            imagefilledellipse($image, $product_x + 150 + ($i * 15), $product_y + 100, 8, 8, $brand_color);
        }
    } elseif (strpos($model, 'Earbuds') !== false) {
        // Draw earbuds
        imagefilledellipse($image, $product_x + 100, $product_y + 120, 30, 35, $black);
        imagefilledellipse($image, $product_x + 200, $product_y + 120, 30, 35, $black);
    } elseif (strpos($model, 'Hub') !== false) {
        // Draw hub with ports
        for ($i = 0; $i < 6; $i++) {
            imagefilledrectangle($image, $product_x + 50 + ($i * 30), $product_y + 140, 
                               $product_x + 65 + ($i * 30), $product_y + 150, $black);
        }
    } elseif (strpos($model, 'Charger') !== false) {
        // Draw charging pad
        imagefilledellipse($image, $product_x + 150, $product_y + 120, 80, 80, $light_gray);
        imagefilledellipse($image, $product_x + 150, $product_y + 120, 60, 60, $white);
    } elseif (strpos($model, 'Stand') !== false) {
        // Draw laptop stand triangle
        $points = [
            $product_x + 100, $product_y + 160,
            $product_x + 200, $product_y + 160,
            $product_x + 150, $product_y + 100
        ];
        imagefilledpolygon($image, $points, 3, $light_gray);
    }
    
    // Add product title
    imagestring($image, 5, 50, 50, $brand . ' ' . $model, $black);
    
    // Add features
    $y_pos = 420;
    foreach ($features as $feature) {
        imagestring($image, 3, 50, $y_pos, '• ' . $feature, $dark_gray);
        $y_pos += 25;
    }
    
    // Save image
    $upload_dir = wp_upload_dir();
    $filename = strtolower(str_replace(' ', '-', $brand . '-' . $model)) . '-' . time() . '.jpg';
    $file_path = $upload_dir['path'] . '/' . $filename;
    
    if (imagejpeg($image, $file_path, 90)) {
        imagedestroy($image);
        
        // Create WordPress attachment
        $attachment_data = [
            'post_title' => $brand . ' ' . $model . ' Product Image',
            'post_content' => 'Professional product image for ' . $brand . ' ' . $model,
            'post_status' => 'inherit',
            'post_mime_type' => 'image/jpeg'
        ];
        
        $attachment_id = wp_insert_attachment($attachment_data, $file_path);
        
        if ($attachment_id) {
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            $attachment_metadata = wp_generate_attachment_metadata($attachment_id, $file_path);
            wp_update_attachment_metadata($attachment_id, $attachment_metadata);
            
            // Set as product thumbnail
            update_post_meta($product_id, '_thumbnail_id', $attachment_id);
            
            echo "✅ Created and assigned image (Attachment ID: {$attachment_id})\n";
            return $attachment_id;
        }
    }
    
    imagedestroy($image);
    echo "❌ Failed to create image\n";
    return false;
}

// Create images for all products
echo "🎨 CREATING IMAGES FOR ALL PRODUCTS 🎨\n\n";

// Product data
$products_data = [
    [
        'id' => 107,
        'brand' => 'Anker',
        'model' => '737 Power Bank',
        'features' => ['140W Power Delivery 3.1', '24,000mAh Capacity', 'Model: A1289']
    ],
    [
        'id' => 108,
        'brand' => 'Sony',
        'model' => 'WF-1000XM4',
        'features' => ['Noise Canceling Earbuds', '24h Battery Life', 'Model: WF-1000XM4']
    ],
    [
        'id' => 109,
        'brand' => 'UGREEN',
        'model' => '10-in-1 USB Hub',
        'features' => ['4K HDMI + VGA Ports', '100W Power Delivery', 'Model: CM276']
    ],
    [
        'id' => 110,
        'brand' => 'Belkin',
        'model' => '3-in-1 Charger',
        'features' => ['MagSafe Compatible', 'Apple Watch + AirPods', 'Model: WIZ017']
    ],
    [
        'id' => 111,
        'brand' => 'Premium',
        'model' => 'Laptop Stand',
        'features' => ['Adjustable Height', 'Aluminum Construction', 'Ergonomic Design']
    ]
];

$success_count = 0;
foreach ($products_data as $product) {
    $result = create_product_image($product['id'], $product['brand'], $product['model'], $product['features']);
    if ($result) {
        $success_count++;
    }
    echo "\n";
}

echo "📊 SUMMARY:\n";
echo "Successfully created images: {$success_count}/5\n";

// Clear any caches
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
    echo "✅ Cleared WordPress cache\n";
}

echo "\n🎯 All products should now have images!\n";