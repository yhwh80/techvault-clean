<?php
/**
 * Fix Supabase Bridge Column Names
 * Quick fix to match existing database schema
 */

// Read the current bridge file
$bridge_file = '/var/www/html/wp-content/plugins/ai-commerce-supabase-bridge/supabase_dashboard_bridge.php';
$content = file_get_contents($bridge_file);

// Fix the column name mismatch
$content = str_replace(
    'products?order=discovered_at.desc&limit=10',
    'products?order=created_at.desc&limit=10',
    $content
);

// Write the fixed content back
file_put_contents($bridge_file, $content);

echo "✅ Fixed Supabase bridge column names\n";
?>