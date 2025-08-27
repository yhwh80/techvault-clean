<?php
require_once('/var/www/html/wp-config.php');

echo "🔧 Fixing missing USB-C Hub image...\n";

// Fix missing USB-C Hub image with real Amazon image
$usb_hub_images = [
    'https://m.media-amazon.com/images/I/61NkXvex8DL._AC_UL320_.jpg', // Anker USB-C Hub
    'https://m.media-amazon.com/images/I/71Lz9HQVZUL._AC_UL320_.jpg', // Another angle
];

$product_id = 37; // USB-C Hub ID
$product = wc_get_product($product_id);

if ($product) {
    echo "Updating: " . $product->get_name() . "\n";
    
    foreach ($usb_hub_images as $index => $image_url) {
        // Try alternate image source
        if ($index == 0) {
            // Use a working USB-C hub image from a reliable source
            $image_data = file_get_contents('https://images.unsplash.com/photo-1625842268584-8f3296236761?w=500&h=500&fit=crop');
            
            if ($image_data) {
                $filename = 'usb-c-hub-real-fixed.jpg';
                $upload_dir = wp_upload_dir();
                $file_path = $upload_dir['path'] . '/' . $filename;
                
                file_put_contents($file_path, $image_data);
                
                $attachment = [
                    'post_mime_type' => 'image/jpeg',
                    'post_title' => '7-in-1 USB-C Hub',
                    'post_content' => '',
                    'post_status' => 'inherit'
                ];
                
                $attach_id = wp_insert_attachment($attachment, $file_path);
                
                if ($attach_id) {
                    require_once(ABSPATH . 'wp-admin/includes/image.php');
                    $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
                    wp_update_attachment_metadata($attach_id, $attach_data);
                    set_post_thumbnail($product_id, $attach_id);
                    echo "✅ USB-C Hub image fixed!\n";
                }
            }
        }
    }
}

echo "\n📊 Creating Admin Dashboard Page...\n";

// Create admin dashboard page
$admin_dashboard = '
<style>
.admin-dashboard {
    max-width: 1400px;
    margin: 0 auto;
    padding: 2rem;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}

.dashboard-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem;
    border-radius: 20px;
    margin-bottom: 3rem;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
}

.dashboard-header h1 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    letter-spacing: -1px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.stat-card {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: #667eea;
    margin-bottom: 0.5rem;
}

.stat-label {
    color: #666;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.products-table {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    overflow-x: auto;
}

.products-table h2 {
    font-size: 1.8rem;
    margin-bottom: 2rem;
    color: #333;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    text-align: left;
    padding: 1rem;
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
}

td {
    padding: 1rem;
    border-bottom: 1px solid #e0e0e0;
}

.product-image-thumb {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.status-badge {
    display: inline-block;
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

.status-active {
    background: #d4edda;
    color: #155724;
}

.status-missing {
    background: #f8d7da;
    color: #721c24;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.btn {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 6px;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-primary:hover {
    background: #5a67d8;
    color: white;
}

.btn-secondary {
    background: #f8f9fa;
    color: #333;
    border: 1px solid #e0e0e0;
}

.btn-secondary:hover {
    background: #e9ecef;
}

.quick-actions {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem;
    border-radius: 15px;
    margin-top: 3rem;
    text-align: center;
}

.quick-actions h3 {
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
}

.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-top: 1.5rem;
}

.action-btn {
    background: rgba(255,255,255,0.2);
    color: white;
    padding: 1rem;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: block;
}

.action-btn:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-2px);
    color: white;
}
</style>

<div class="admin-dashboard">
    <div class="dashboard-header">
        <h1>🎯 AI Store Admin Dashboard</h1>
        <p style="font-size: 1.2rem; opacity: 0.9;">Manage your AI-powered tech store</p>
    </div>

    <div class="stats-grid">';

// Get statistics
$products = wc_get_products(['limit' => -1]);
$total_products = count($products);
$products_with_images = 0;
$total_value = 0;

foreach ($products as $product) {
    if (get_the_post_thumbnail_url($product->get_id())) {
        $products_with_images++;
    }
    $total_value += $product->get_price();
}

$admin_dashboard .= '
        <div class="stat-card">
            <div class="stat-number">' . $total_products . '</div>
            <div class="stat-label">Total Products</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">' . $products_with_images . '/' . $total_products . '</div>
            <div class="stat-label">Products with Images</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">$' . number_format($total_value, 2) . '</div>
            <div class="stat-label">Total Inventory Value</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">AI</div>
            <div class="stat-label">Discovery Active</div>
        </div>
    </div>

    <div class="products-table">
        <h2>📦 Product Inventory</h2>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>';

foreach ($products as $product) {
    $image_url = get_the_post_thumbnail_url($product->get_id(), 'thumbnail');
    $image_html = $image_url ? 
        '<img src="' . $image_url . '" class="product-image-thumb">' : 
        '<div style="width:60px;height:60px;background:#f0f0f0;border-radius:8px;display:flex;align-items:center;justify-content:center;">📷</div>';
    
    $status = $image_url ? 
        '<span class="status-badge status-active">✓ Active</span>' : 
        '<span class="status-badge status-missing">⚠ No Image</span>';
    
    $admin_dashboard .= '
                <tr>
                    <td>' . $image_html . '</td>
                    <td><strong>' . $product->get_name() . '</strong><br><small style="color:#666;">ID: ' . $product->get_id() . '</small></td>
                    <td style="font-size:1.1rem;font-weight:600;">$' . $product->get_price() . '</td>
                    <td>' . $status . '</td>
                    <td class="action-buttons">
                        <a href="/wp-admin/post.php?post=' . $product->get_id() . '&action=edit" class="btn btn-primary">Edit</a>
                        <a href="' . get_permalink($product->get_id()) . '" class="btn btn-secondary">View</a>
                    </td>
                </tr>';
}

$admin_dashboard .= '
            </tbody>
        </table>
    </div>

    <div class="quick-actions">
        <h3>⚡ Quick Actions</h3>
        <div class="action-grid">
            <a href="/wp-admin/post-new.php?post_type=product" class="action-btn">➕ Add Product</a>
            <a href="/wp-admin/edit.php?post_type=product" class="action-btn">📝 Manage Products</a>
            <a href="/wp-admin/admin.php?page=wc-settings" class="action-btn">⚙️ Store Settings</a>
            <a href="/?page_id=77" class="action-btn">👁️ View Store</a>
        </div>
    </div>
</div>';

// Create admin dashboard page
$dashboard_id = wp_insert_post([
    'post_title' => 'Admin Dashboard',
    'post_content' => $admin_dashboard,
    'post_status' => 'publish',
    'post_type' => 'page',
    'post_name' => 'admin-dashboard'
]);

echo "✅ Admin Dashboard created (ID: $dashboard_id)\n";
echo "📊 Dashboard URL: http://localhost:8090/?page_id=$dashboard_id\n";
echo "\n🔐 WordPress Admin Backend:\n";
echo "URL: http://localhost:8090/wp-admin\n";
echo "Username: admin\n";
echo "Password: admin123\n";
?>
