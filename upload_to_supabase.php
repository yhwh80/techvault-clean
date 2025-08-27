<?php
/**
 * Upload Current Product Images to Supabase Storage
 */

require_once('/var/www/html/wp-config.php');

echo "🚀 UPLOADING PRODUCT IMAGES TO SUPABASE 🚀\n\n";

$supabase_url = 'https://myjitqkgaayjxrhqjcbg.supabase.co';
$supabase_key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im15aml0cWtnYWF5anhyaHFqY2JnIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc1MDU0MTIwNywiZXhwIjoyMDY2MTE3MjA3fQ.wx35lWT8HzOQyNXjDEXQSjs1YOPddS1_JWdT-6ZEMgk';

// First, ensure the bucket exists
function ensure_bucket_exists() {
    global $supabase_url, $supabase_key;
    
    echo "📁 Checking Supabase storage bucket...\n";
    
    // Check if bucket exists
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => [
                "Authorization: Bearer $supabase_key",
                "Content-Type: application/json"
            ]
        ]
    ]);
    
    $buckets = @file_get_contents($supabase_url . '/storage/v1/bucket', false, $context);
    if (!$buckets) {
        echo "❌ Could not connect to Supabase\n";
        return false;
    }
    
    $buckets = json_decode($buckets, true);
    $bucket_exists = false;
    
    foreach ($buckets as $bucket) {
        if ($bucket['name'] === 'product-images') {
            $bucket_exists = true;
            echo "✅ Bucket 'product-images' exists\n";
            break;
        }
    }
    
    if (!$bucket_exists) {
        echo "📦 Creating 'product-images' bucket...\n";
        
        $create_context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => [
                    "Authorization: Bearer $supabase_key",
                    "Content-Type: application/json"
                ],
                'content' => json_encode([
                    'id' => 'product-images',
                    'name' => 'product-images',
                    'public' => true
                ])
            ]
        ]);
        
        $result = @file_get_contents($supabase_url . '/storage/v1/bucket', false, $create_context);
        if ($result) {
            echo "✅ Bucket created successfully\n";
        } else {
            echo "❌ Failed to create bucket\n";
            return false;
        }
    }
    
    return true;
}

// Upload image to Supabase
function upload_to_supabase($local_path, $filename) {
    global $supabase_url, $supabase_key;
    
    if (!file_exists($local_path)) {
        echo "  ❌ File not found: $local_path\n";
        return false;
    }
    
    $image_data = file_get_contents($local_path);
    if (!$image_data) {
        echo "  ❌ Could not read file\n";
        return false;
    }
    
    echo "  📤 Uploading $filename (" . number_format(strlen($image_data)) . " bytes)...\n";
    
    // Upload to Supabase
    $upload_context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => [
                "Authorization: Bearer $supabase_key",
                "Content-Type: image/jpeg",
                "x-upsert: true"
            ],
            'content' => $image_data
        ]
    ]);
    
    $upload_url = $supabase_url . '/storage/v1/object/product-images/' . $filename;
    $result = @file_get_contents($upload_url, false, $upload_context);
    
    if ($result !== false) {
        $public_url = $supabase_url . '/storage/v1/object/public/product-images/' . $filename;
        echo "  ✅ Uploaded: $public_url\n";
        return $public_url;
    } else {
        echo "  ❌ Upload failed\n";
        return false;
    }
}

// Main process
if (!ensure_bucket_exists()) {
    echo "❌ Cannot proceed without storage bucket\n";
    exit(1);
}

echo "\n🔍 Finding product images...\n";

// Get all products
$products = get_posts([
    'post_type' => 'product',
    'post_status' => 'publish',
    'numberposts' => -1
]);

$supabase_images = [];
$upload_count = 0;

foreach ($products as $product) {
    $product_id = $product->ID;
    $title = $product->post_title;
    $brand = get_post_meta($product_id, 'Brand', true);
    $model = get_post_meta($product_id, 'Model Number', true);
    
    echo "\n📦 Product: $title\n";
    echo "  Brand: $brand | Model: $model\n";
    
    // Get current thumbnail
    $thumbnail_id = get_post_meta($product_id, '_thumbnail_id', true);
    if ($thumbnail_id) {
        $attachment_path = get_attached_file($thumbnail_id);
        $attachment_url = wp_get_attachment_url($thumbnail_id);
        
        echo "  Current image: $attachment_url\n";
        
        // Generate Supabase filename
        $filename = strtolower(str_replace([' ', '-'], '_', $brand . '_' . $model)) . '_' . time() . '.jpg';
        $filename = preg_replace('/[^a-z0-9_\.]/', '', $filename);
        
        // Upload to Supabase
        $supabase_url = upload_to_supabase($attachment_path, $filename);
        
        if ($supabase_url) {
            $supabase_images[$product_id] = $supabase_url;
            $upload_count++;
            
            // Store Supabase URL in product meta
            update_post_meta($product_id, '_supabase_image_url', $supabase_url);
            echo "  💾 Saved Supabase URL to product meta\n";
        }
    } else {
        echo "  ⚠️ No thumbnail found\n";
    }
}

echo "\n📊 SUMMARY:\n";
echo "✅ Uploaded $upload_count images to Supabase\n";

// Now update the pages to use Supabase URLs
if (!empty($supabase_images)) {
    echo "\n🔄 Updating pages with Supabase URLs...\n";
    
    // Update shop page
    $shop_page_id = 65;
    $shop_content = get_post_field('post_content', $shop_page_id);
    
    foreach ($supabase_images as $product_id => $supabase_url) {
        $old_attachment_id = get_post_meta($product_id, '_thumbnail_id', true);
        if ($old_attachment_id) {
            $old_url = wp_get_attachment_url($old_attachment_id);
            $shop_content = str_replace($old_url, $supabase_url, $shop_content);
        }
    }
    
    wp_update_post([
        'ID' => $shop_page_id,
        'post_content' => $shop_content
    ]);
    echo "✅ Updated shop page with Supabase URLs\n";
    
    // Update homepage
    $homepage_id = 105;
    $home_content = get_post_field('post_content', $homepage_id);
    
    foreach ($supabase_images as $product_id => $supabase_url) {
        $old_attachment_id = get_post_meta($product_id, '_thumbnail_id', true);
        if ($old_attachment_id) {
            $old_url = wp_get_attachment_url($old_attachment_id);
            $home_content = str_replace($old_url, $supabase_url, $home_content);
        }
    }
    
    wp_update_post([
        'ID' => $homepage_id,
        'post_content' => $home_content
    ]);
    echo "✅ Updated homepage with Supabase URLs\n";
}

// Clear caches
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
    echo "✅ Cleared WordPress cache\n";
}

echo "\n🎉 SUPABASE UPLOAD COMPLETE! 🎉\n";
echo "All product images are now stored in Supabase storage\n";
echo "Public URLs are accessible at: https://myjitqkgaayjxrhqjcbg.supabase.co/storage/v1/object/public/product-images/\n";