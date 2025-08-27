<?php
/**
 * Fix Dashboard JS Field Mappings
 * Update field names to match actual Supabase database schema
 */

// Read the current dashboard JS file
$js_file = '/var/www/html/wp-content/plugins/ai-commerce-supabase-bridge/dashboard.js';
$content = file_get_contents($js_file);

// Fix field mappings to match your database schema
$content = str_replace(
    '${product.trending_platform}',
    '${product.category || "Multi-platform"}',
    $content
);

$content = str_replace(
    '${(product.profit_margin * 100).toFixed(0)}% margin',
    '${(product.margin_percent || 0).toFixed(0)}% margin',
    $content
);

// Also fix category emoji mapping for your actual categories
$content = str_replace(
    "'tech': '📱',",
    "'Electronics': '📱',\n                'tech': '📱',",
    $content
);

$content = str_replace(
    "'kitchen': '🍳',",
    "'Kitchen': '🍳',\n                'kitchen': '🍳',\n                'Drinkware': '🥤',\n                'Apparel': '👕',",
    $content
);

// Write the fixed content back
file_put_contents($js_file, $content);

echo "✅ Fixed dashboard JavaScript field mappings\n";
?>