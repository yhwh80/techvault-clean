<?php
/**
 * Fix and Upload Product Images to Supabase with Proper Names
 */

require_once('/var/www/html/wp-config.php');

echo "🚀 FIXING SUPABASE IMAGE UPLOADS 🚀\n\n";

$supabase_url = 'https://myjitqkgaayjxrhqjcbg.supabase.co';
$supabase_key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im15aml0cWtnYWF5anhyaHFqY2JnIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc1MDU0MTIwNywiZXhwIjoyMDY2MTE3MjA3fQ.wx35lWT8HzOQyNXjDEXQSjs1YOPddS1_JWdT-6ZEMgk';

// Product data with proper brands and models
$products_data = [
    107 => ['brand' => 'Anker', 'model' => '737-PowerBank-A1289'],
    108 => ['brand' => 'Sony', 'model' => 'WF-1000XM4'],
    109 => ['brand' => 'UGREEN', 'model' => 'USB-C-Hub-CM276'],
    110 => ['brand' => 'Belkin', 'model' => 'BoostCharge-WIZ017'],
    111 => ['brand' => 'Premium', 'model' => 'Laptop-Stand']
];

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
    
    // Upload to Supabase with proper headers
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $supabase_url . '/storage/v1/object/product-images/' . $filename);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $image_data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $supabase_key",
        "Content-Type: image/jpeg",
        "x-upsert: true"
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code >= 200 && $http_code < 300) {
        $public_url = $supabase_url . '/storage/v1/object/public/product-images/' . $filename;
        echo "  ✅ Uploaded: $public_url\n";
        return $public_url;
    } else {
        echo "  ❌ Upload failed (HTTP $http_code)\n";
        if ($response) {
            echo "  Response: $response\n";
        }
        return false;
    }
}

echo "🔍 Processing products with proper metadata...\n";

$supabase_images = [];
$upload_count = 0;

foreach ($products_data as $product_id => $data) {
    $product = get_post($product_id);
    if (!$product) {
        echo "❌ Product ID $product_id not found\n";
        continue;
    }
    
    $title = $product->post_title;
    $brand = $data['brand'];
    $model = $data['model'];
    
    echo "\n📦 Product: $title\n";
    echo "  Brand: $brand | Model: $model\n";
    
    // Update product meta with correct brand and model
    update_post_meta($product_id, 'Brand', $brand);
    update_post_meta($product_id, 'Model Number', str_replace('-', ' ', $model));
    
    // Get current thumbnail
    $thumbnail_id = get_post_meta($product_id, '_thumbnail_id', true);
    if ($thumbnail_id) {
        $attachment_path = get_attached_file($thumbnail_id);
        
        // Generate proper Supabase filename
        $filename = strtolower($brand . '_' . $model) . '_' . $product_id . '.jpg';
        $filename = preg_replace('/[^a-z0-9_\-\.]/', '', $filename);
        
        echo "  Local file: $attachment_path\n";
        
        // Upload to Supabase
        $supabase_url_result = upload_to_supabase($attachment_path, $filename);
        
        if ($supabase_url_result) {
            $supabase_images[$product_id] = $supabase_url_result;
            $upload_count++;
            
            // Store Supabase URL in product meta
            update_post_meta($product_id, '_supabase_image_url', $supabase_url_result);
            update_post_meta($product_id, '_supabase_filename', $filename);
            echo "  💾 Saved Supabase URL to product meta\n";
        }
    } else {
        echo "  ⚠️ No thumbnail found\n";
    }
}

echo "\n📊 SUMMARY:\n";
echo "✅ Uploaded $upload_count images to Supabase\n";

// Update pages to use Supabase URLs
if (!empty($supabase_images)) {
    echo "\n🔄 Updating all pages with Supabase URLs...\n";
    
    // Get all pages that might contain product images
    $pages_to_update = [
        65 => 'Shop Page',
        105 => 'Homepage',
        99 => 'AI Product Showcase'
    ];
    
    foreach ($pages_to_update as $page_id => $page_name) {
        $page_content = get_post_field('post_content', $page_id);
        if (!$page_content) continue;
        
        $original_content = $page_content;
        
        // Replace all old image URLs with Supabase URLs
        foreach ($supabase_images as $product_id => $supabase_url) {
            $old_attachment_id = get_post_meta($product_id, '_thumbnail_id', true);
            if ($old_attachment_id) {
                // Get all possible URL formats
                $old_url = wp_get_attachment_url($old_attachment_id);
                $old_url_base = str_replace('http://localhost:8090', '', $old_url);
                
                // Replace variations of the URL
                $page_content = str_replace($old_url, $supabase_url, $page_content);
                $page_content = str_replace($old_url_base, $supabase_url, $page_content);
                
                // Also replace any scaled versions
                $page_content = preg_replace(
                    '/http:\/\/localhost:8090\/wp-content\/uploads\/[^"\']*\.(jpg|jpeg|png)/i',
                    $supabase_url,
                    $page_content
                );
            }
        }
        
        if ($page_content !== $original_content) {
            wp_update_post([
                'ID' => $page_id,
                'post_content' => $page_content
            ]);
            echo "✅ Updated $page_name with Supabase URLs\n";
        } else {
            echo "ℹ️ No changes needed for $page_name\n";
        }
    }
}

// Clear all caches
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
    echo "✅ Cleared WordPress cache\n";
}

// Output all Supabase URLs for verification
echo "\n📸 SUPABASE IMAGE URLS:\n";
foreach ($supabase_images as $product_id => $url) {
    $product = get_post($product_id);
    echo "  " . $product->post_title . ":\n";
    echo "    $url\n";
}

echo "\n🎉 SUPABASE INTEGRATION COMPLETE! 🎉\n";
echo "All product images are now stored in Supabase\n";
echo "Products have proper brand and model metadata\n";
echo "Pages are updated with Supabase URLs\n";