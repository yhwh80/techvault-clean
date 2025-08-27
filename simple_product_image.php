<?php
/**
 * Create Simple Product Image for Anker Power Bank
 */

require_once('/var/www/html/wp-config.php');

function create_simple_anker_image() {
    echo "Creating Anker 737 Power Bank image...\n";
    
    $width = 800;
    $height = 600;
    $image = imagecreatetruecolor($width, $height);
    
    // Colors
    $white = imagecolorallocate($image, 255, 255, 255);
    $anker_blue = imagecolorallocate($image, 0, 157, 224);
    $dark_gray = imagecolorallocate($image, 45, 45, 45);
    $black = imagecolorallocate($image, 0, 0, 0);
    
    // Fill background
    imagefill($image, 0, 0, $white);
    
    // Draw power bank
    $bank_x = 250;
    $bank_y = 200;
    $bank_width = 300;
    $bank_height = 100;
    
    imagefilledrectangle($image, $bank_x, $bank_y, $bank_x + $bank_width, $bank_y + $bank_height, $dark_gray);
    
    // Add Anker branding
    imagestring($image, 5, $bank_x + 50, $bank_y + 20, 'ANKER', $anker_blue);
    imagestring($image, 4, $bank_x + 50, $bank_y + 45, 'PowerCore 737', $white);
    
    // Add title
    imagestring($image, 5, 50, 50, 'Anker 737 Power Bank - Model A1289', $black);
    imagestring($image, 3, 50, 350, '140W Power Delivery - 24,000mAh Capacity', $dark_gray);
    
    // Save image
    $upload_dir = wp_upload_dir();
    $filename = 'anker-737-' . time() . '.jpg';
    $file_path = $upload_dir['path'] . '/' . $filename;
    
    if (imagejpeg($image, $file_path, 90)) {
        imagedestroy($image);
        
        // Create attachment
        $attachment_data = [
            'post_title' => 'Anker 737 Power Bank Product Image',
            'post_status' => 'inherit',
            'post_mime_type' => 'image/jpeg'
        ];
        
        $attachment_id = wp_insert_attachment($attachment_data, $file_path);
        
        if ($attachment_id) {
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            wp_generate_attachment_metadata($attachment_id, $file_path);
            
            // Set as thumbnail for product ID 107
            update_post_meta(107, '_thumbnail_id', $attachment_id);
            
            echo "✅ Created image and set as thumbnail for product 107\n";
            return true;
        }
    }
    
    imagedestroy($image);
    return false;
}

// Execute
echo "Creating Anker Power Bank image...\n";
create_simple_anker_image();
echo "Done!\n";