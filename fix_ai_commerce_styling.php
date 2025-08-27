<?php
/**
 * Fix AI Commerce Hub styling by adding proper CSS
 */

// Load WordPress
define('WP_USE_THEMES', false);
require_once('/var/www/html/wp-load.php');

echo "🎨 Fixing AI Commerce Hub styling...\n";

// 1. Add proper CSS to theme customizer
$ai_commerce_css = '
/* AI Commerce Hub 2025 Theme */
:root {
    --ai-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --ai-accent: #00d4ff;
    --ai-dark: #0f0f0f;
    --ai-light: #ffffff;
}

body {
    background: var(--ai-dark) !important;
    color: var(--ai-light) !important;
    font-family: "Inter", -apple-system, sans-serif !important;
}

.ai-hero {
    background: var(--ai-primary);
    padding: 120px 40px;
    text-align: center;
    color: white;
    margin: 0 -40px;
}

.ai-hero h1 {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 24px;
    background: linear-gradient(135deg, #ffffff 0%, #667eea 50%, #764ba2 100%);
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.ai-hero p {
    font-size: 1.25rem;
    margin-bottom: 40px;
    opacity: 0.9;
}

.ai-cta {
    display: inline-block;
    padding: 16px 40px;
    background: white;
    color: #667eea;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 18px;
    transition: all 0.3s ease;
}

.ai-cta:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 40px rgba(255,255,255,0.2);
}

.ai-features {
    background: var(--ai-dark);
    padding: 80px 40px;
    margin: 0 -40px;
}

.ai-features h2 {
    text-align: center;
    font-size: 2.5rem;
    margin-bottom: 60px;
    color: white;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 40px;
    max-width: 1200px;
    margin: 0 auto;
}

.feature-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 40px;
    text-align: center;
    transition: all 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-10px);
    border-color: #667eea;
    box-shadow: 0 30px 60px rgba(102, 126, 234, 0.1);
}

.feature-icon {
    font-size: 3rem;
    margin-bottom: 24px;
}

.feature-card h3 {
    font-size: 1.5rem;
    margin-bottom: 16px;
    color: white;
}

.feature-card p {
    color: rgba(255,255,255,0.7);
    line-height: 1.6;
}
';

// 2. Save CSS to uploads directory for direct linking
$upload_dir = wp_upload_dir();
$css_file = $upload_dir['basedir'] . '/ai-commerce-hub.css';
file_put_contents($css_file, $ai_commerce_css);

// 3. Also add to WordPress customizer
wp_update_custom_css_post($ai_commerce_css);

echo "✅ CSS saved to: " . $upload_dir['baseurl'] . '/ai-commerce-hub.css' . "\n";

// 4. Update homepage content without CSS (since it will be linked separately)
$homepage = get_option('page_on_front');
if ($homepage) {
    $clean_content = '
    <div class="ai-hero">
        <h1>AI-Powered E-commerce Empire Builder</h1>
        <p>Find trending products, create stores, generate content, and launch ads automatically. The $6 trillion e-commerce market powered by artificial intelligence.</p>
        <a href="/wp-admin" class="ai-cta">🚀 Launch Your Empire</a>
    </div>
    
    <div class="ai-features">
        <h2>AI Commerce Automation</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🔍</div>
                <h3>AI Product Discovery</h3>
                <p>GPT-4 powered system finds 10-20 trending products daily from TikTok Shop, analyzing pain points, profit margins, and viral potential automatically.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🏪</div>
                <h3>Automated Store Creation</h3>
                <p>Creates complete WooCommerce listings with AI-generated descriptions, pricing, and branding in minutes via your MCP plugin integration.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🎨</div>
                <h3>AI Content Generation</h3>
                <p>Hyper-realistic product images, UGC-style videos with AI avatars, and conversion-optimized landing pages created automatically.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>Facebook Ads Automation</h3>
                <p>Creates, launches, and optimizes Facebook ad campaigns with smart budgeting, scaling winners and killing losers automatically.</p>
            </div>
        </div>
    </div>
    ';
    
    wp_update_post(array(
        'ID' => $homepage,
        'post_content' => $clean_content
    ));
    
    echo "✅ Homepage content cleaned up\n";
}

// 5. Create a simple hook to enqueue the CSS
$hook_code = "
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('ai-commerce-hub', '" . $upload_dir['baseurl'] . "/ai-commerce-hub.css', array(), '1.0.0');
});
";

// Write to theme functions.php or create a simple plugin
$plugin_content = "<?php
/*
Plugin Name: AI Commerce Hub Styling
Description: Custom CSS for AI Commerce Hub
*/

add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('ai-commerce-hub', '" . $upload_dir['baseurl'] . "/ai-commerce-hub.css', array(), '1.0.0');
});
";

file_put_contents(WP_CONTENT_DIR . '/plugins/ai-commerce-styling.php', $plugin_content);
activate_plugin('ai-commerce-styling.php');

echo "✅ CSS plugin created and activated\n";
echo "\n🎉 Styling fix complete!\n";
echo "Visit: http://localhost:8090\n";
?>