<?php
/*
Template Name: CJ Key Addition
*/

require_once(ABSPATH . 'wp-content/plugins/ai-dashboard-settings/supabase-connector.php');

echo "<h1>Adding CJ API Key</h1>";

$supabase = get_supabase();
$cj_key = 'a1ae7879a787427280aebaac4bc900e3';

echo "<p>Testing CJ API key: " . substr($cj_key, 0, 8) . "...</p>";

// Save the key
$save_result = $supabase->storeApiKey(1, 'cjdropshipping', $cj_key);

if ($save_result) {
    echo "<h2 style='color: green;'>✅ CJ API Key added to dashboard!</h2>";
} else {
    echo "<h2 style='color: red;'>❌ Failed to save key</h2>";
}

// Test the API endpoint issue
echo "<h3>Testing CJ API Endpoint:</h3>";
$test_result = $supabase->testApiKey('cjdropshipping', $cj_key);
echo "<p><strong>Result:</strong> " . ($test_result['success'] ? 'SUCCESS' : 'FAILED') . "</p>";
echo "<p><strong>Message:</strong> " . $test_result['message'] . "</p>";

// Show all keys
$existing_keys = $supabase->getUserApiKeys(1);
echo "<h3>All API Keys:</h3>";
foreach ($existing_keys as $service => $data) {
    echo "<p><strong>" . ucfirst($service) . ":</strong> ✅ Configured</p>";
}

echo "<p><a href='/dashboard/'>View Dashboard</a></p>";
?>