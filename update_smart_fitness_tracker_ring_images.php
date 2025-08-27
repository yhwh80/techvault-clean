<?php
require_once('/var/www/html/wp-config.php');

echo "📸 Updating Smart Fitness Tracker Ring with real images...\n";

// Find product by name
\$products = wc_get_products(['name' => 'Smart Fitness Tracker Ring', 'limit' => 1]);
if (empty(\$products)) {
    echo "❌ Product not found: Smart Fitness Tracker Ring\n";
    exit;
}

\$product = \$products[0];
\$product_id = \$product->get_id();

echo "Found product ID: \$product_id\n";

// Image URLs from Python
\$image_urls = ["https://m.media-amazon.com/images/I/31KesvMYMuL._AC_SR250,250_QL65_.jpg", "https://m.media-amazon.com/images/I/413YcCzKQ-L._AC_SR250,250_QL65_.jpg", "https://m.media-amazon.com/images/I/41VEw2cIuqL._AC_SR250,250_QL65_.jpg"];

// Remove old images
\$old_featured = get_post_thumbnail_id(\$product_id);
if (\$old_featured) {
    delete_post_thumbnail(\$product_id);
    wp_delete_attachment(\$old_featured, true);
}

// Download and set new images
\$gallery_ids = [];

foreach (\$image_urls as \$index => \$image_url) {
    // Download image
    \$image_data = @file_get_contents(\$image_url);
    if (!\$image_data) {
        echo "❌ Failed to download: \$image_url\n";
        continue;
    }
    
    \$filename = sanitize_file_name('Smart Fitness Tracker Ring') . '-' . (\$index + 1) . '.jpg';
    \$upload_dir = wp_upload_dir();
    \$file_path = \$upload_dir['path'] . '/' . \$filename;
    
    file_put_contents(\$file_path, \$image_data);
    
    // Create WordPress attachment
    \$attachment = [
        'post_mime_type' => 'image/jpeg',
        'post_title' => 'Smart Fitness Tracker Ring - Image ' . (\$index + 1),
        'post_content' => '',
        'post_status' => 'inherit'
    ];
    
    \$attach_id = wp_insert_attachment(\$attachment, \$file_path);
    
    if (\$attach_id) {
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        \$attach_data = wp_generate_attachment_metadata(\$attach_id, \$file_path);
        wp_update_attachment_metadata(\$attach_id, \$attach_data);
        
        if (\$index === 0) {
            set_post_thumbnail(\$product_id, \$attach_id);
            echo "✅ Set featured image: \$image_url\n";
        }
        
        \$gallery_ids[] = \$attach_id;
    }
}

// Set gallery
if (!empty(\$gallery_ids)) {
    update_post_meta(\$product_id, '_product_image_gallery', implode(',', \$gallery_ids));
    echo "✅ Gallery updated with " . count(\$gallery_ids) . " images\n";
}

echo "🎉 Smart Fitness Tracker Ring images updated successfully!\n";
?>