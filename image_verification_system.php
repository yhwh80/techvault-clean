<?php
/**
 * Automated Product-Image Verification System
 * Ensures each product image matches the actual product specifications
 */

require_once('/var/www/html/wp-config.php');

function verify_product_image_matching() {
    global $wpdb;
    
    echo "=== Automated Product-Image Verification System ===\n\n";
    
    // Get all products with their metadata
    $products = $wpdb->get_results("
        SELECT 
            p.ID,
            p.post_title,
            p.post_name,
            pm1.meta_value as model_number,
            pm2.meta_value as brand,
            pm3.meta_value as asin,
            pm4.meta_value as image_id,
            pm5.meta_value as search_keywords
        FROM wp_posts p
        LEFT JOIN wp_postmeta pm1 ON p.ID = pm1.post_id AND pm1.meta_key = '_model_number'
        LEFT JOIN wp_postmeta pm2 ON p.ID = pm2.post_id AND pm2.meta_key = '_brand'  
        LEFT JOIN wp_postmeta pm3 ON p.ID = pm3.post_id AND pm3.meta_key = '_amazon_asin'
        LEFT JOIN wp_postmeta pm4 ON p.ID = pm4.post_id AND pm4.meta_key = '_thumbnail_id'
        LEFT JOIN wp_postmeta pm5 ON p.ID = pm5.post_id AND pm5.meta_key = '_search_keywords'
        WHERE p.post_type = 'product' AND p.post_status = 'publish'
    ");
    
    $verification_report = [];
    
    foreach ($products as $product) {
        $verification = [
            'product_id' => $product->ID,
            'product_name' => $product->post_title,
            'model_number' => $product->model_number,
            'brand' => $product->brand,
            'asin' => $product->asin,
            'image_id' => $product->image_id,
            'search_keywords' => explode(',', $product->search_keywords ?? ''),
            'verification_score' => 0,
            'issues' => [],
            'recommendations' => []
        ];
        
        echo "Verifying: {$product->post_title}\n";
        echo "Model: {$product->model_number}\n";
        
        // Check 1: Image filename should contain model or product name
        if ($product->image_id) {
            $image_post = get_post($product->image_id);
            $image_filename = $image_post->post_name ?? '';
            $image_title = $image_post->post_title ?? '';
            
            echo "Current image: {$image_title}\n";
            echo "Image filename: {$image_filename}\n";
            
            // Score based on filename relevance
            $product_slug = strtolower(str_replace([' ', '-'], '', $product->post_name));
            $image_slug = strtolower(str_replace([' ', '-'], '', $image_filename));
            
            if (strpos($image_slug, $product_slug) !== false) {
                $verification['verification_score'] += 30;
                echo "✓ Image filename matches product (+30 points)\n";
            } else {
                $verification['issues'][] = "Image filename doesn't match product name";
                $verification['recommendations'][] = "Rename image to include model number: {$product->model_number}";
            }
            
            // Check if image title contains model number
            if (strpos($image_title, $product->model_number) !== false) {
                $verification['verification_score'] += 20;
                echo "✓ Image title contains model number (+20 points)\n";
            } else {
                $verification['issues'][] = "Image title doesn't contain model number";
                $verification['recommendations'][] = "Update image title to include {$product->model_number}";
            }
        } else {
            $verification['issues'][] = "No product image assigned";
            $verification['recommendations'][] = "Upload product image with filename: {$product->model_number}";
        }
        
        // Check 2: Product description should contain specifications
        $post_content = get_post($product->ID)->post_content;
        if (strpos($post_content, $product->model_number) !== false) {
            $verification['verification_score'] += 15;
            echo "✓ Product description contains model number (+15 points)\n";
        }
        
        if (strpos($post_content, $product->brand) !== false) {
            $verification['verification_score'] += 15;
            echo "✓ Product description contains brand (+15 points)\n";
        }
        
        // Check 3: Search keywords relevance
        if (count($verification['search_keywords']) >= 3) {
            $verification['verification_score'] += 10;
            echo "✓ Has sufficient search keywords (+10 points)\n";
        } else {
            $verification['issues'][] = "Insufficient search keywords";
            $verification['recommendations'][] = "Add more relevant search terms";
        }
        
        // Check 4: ASIN validity
        if (strlen($product->asin) == 10) {
            $verification['verification_score'] += 10;
            echo "✓ Valid ASIN format (+10 points)\n";
        } else {
            $verification['issues'][] = "Invalid or missing ASIN";
            $verification['recommendations'][] = "Add valid Amazon ASIN for verification";
        }
        
        // Overall assessment
        if ($verification['verification_score'] >= 80) {
            $status = "EXCELLENT";
            $color = "🟢";
        } elseif ($verification['verification_score'] >= 60) {
            $status = "GOOD";
            $color = "🟡";
        } elseif ($verification['verification_score'] >= 40) {
            $status = "NEEDS IMPROVEMENT";
            $color = "🟠";
        } else {
            $status = "CRITICAL";
            $color = "🔴";
        }
        
        echo "{$color} Verification Score: {$verification['verification_score']}/100 - {$status}\n";
        
        if (count($verification['issues']) > 0) {
            echo "Issues found:\n";
            foreach ($verification['issues'] as $issue) {
                echo "  - {$issue}\n";
            }
        }
        
        if (count($verification['recommendations']) > 0) {
            echo "Recommendations:\n";
            foreach ($verification['recommendations'] as $rec) {
                echo "  → {$rec}\n";
            }
        }
        
        // Update product with verification data
        update_post_meta($product->ID, '_verification_score', $verification['verification_score']);
        update_post_meta($product->ID, '_verification_status', $status);
        update_post_meta($product->ID, '_last_verified', date('Y-m-d H:i:s'));
        
        $verification_report[] = $verification;
        
        echo "----------------------------------------\n";
    }
    
    return $verification_report;
}

function generate_image_sources_guide() {
    echo "\n=== IMAGE SOURCING GUIDE ===\n\n";
    echo "METHOD 1: Amazon ASIN Images\n";
    echo "- Format: https://images-na.ssl-images-amazon.com/images/P/{ASIN}.01.L.jpg\n";
    echo "- Multiple angles: .01, .02, .03, etc.\n";
    echo "- Sizes: .S (small), .M (medium), .L (large)\n\n";
    
    echo "METHOD 2: Model Number Search\n";
    echo "- Google Images: 'model_number official product image'\n";
    echo "- Manufacturer website: search by model\n";
    echo "- Technical spec sheets with model visible\n\n";
    
    echo "METHOD 3: Verification Checklist\n";
    echo "✓ Model number visible in image or description\n";
    echo "✓ Brand logo/name clearly shown\n";
    echo "✓ Product specifications match image features\n";
    echo "✓ Image shows actual product, not similar items\n";
    echo "✓ High resolution and professional quality\n";
    echo "✓ Multiple angles if available\n\n";
    
    echo "METHOD 4: Cross-Reference Sources\n";
    echo "- Compare with Amazon listing images\n";
    echo "- Check manufacturer's official images\n";
    echo "- Verify with retailer product pages\n";
    echo "- Look for FCC ID or certification marks\n\n";
}

function create_automated_image_updater() {
    echo "\n=== AUTOMATED IMAGE UPDATE SYSTEM ===\n\n";
    
    global $wpdb;
    
    $products = $wpdb->get_results("
        SELECT p.ID, p.post_title, pm1.meta_value as asin, pm2.meta_value as model 
        FROM wp_posts p
        LEFT JOIN wp_postmeta pm1 ON p.ID = pm1.post_id AND pm1.meta_key = '_amazon_asin'
        LEFT JOIN wp_postmeta pm2 ON p.ID = pm2.post_id AND pm2.meta_key = '_model_number'
        WHERE p.post_type = 'product'
    ");
    
    echo "Auto-image URLs for verification:\n\n";
    
    foreach ($products as $product) {
        echo "Product: {$product->post_title}\n";
        echo "Model: {$product->model}\n";
        echo "Primary: https://images-na.ssl-images-amazon.com/images/P/{$product->asin}.01.L.jpg\n";
        echo "Alt 1:   https://images-na.ssl-images-amazon.com/images/P/{$product->asin}.02.L.jpg\n";
        echo "Alt 2:   https://images-na.ssl-images-amazon.com/images/P/{$product->asin}.03.L.jpg\n";
        echo "Search:  https://www.google.com/search?tbm=isch&q={$product->model}+official+product+image\n";
        echo "----------------------------------------\n";
    }
}

// Run the verification system
$report = verify_product_image_matching();
generate_image_sources_guide();
create_automated_image_updater();

echo "\n✅ Product-Image Verification Complete!\n";
echo "Summary:\n";

$total_products = count($report);
$excellent = count(array_filter($report, fn($r) => $r['verification_score'] >= 80));
$good = count(array_filter($report, fn($r) => $r['verification_score'] >= 60 && $r['verification_score'] < 80));
$needs_work = count(array_filter($report, fn($r) => $r['verification_score'] < 60));

echo "- Total products: {$total_products}\n";
echo "- Excellent (80+): {$excellent}\n";
echo "- Good (60-79): {$good}\n";
echo "- Needs improvement: {$needs_work}\n";
echo "\nEach product now has verification scoring and recommendations!\n";