<?php
/**
 * Template Name: AI Dashboard Connected
 * Description: UK-optimized AI dropshipping dashboard with Supabase API integration
 */

get_header();

// Include Supabase connector
require_once(ABSPATH . 'wp-content/plugins/ai-dashboard-settings/supabase-connector.php');

// Get API keys from Supabase
$supabase = get_supabase();
$user_id = 1; // Single user for now
$api_keys = $supabase->getUserApiKeys($user_id);

// Calculate active tools and costs
$active_tools = 0;
$monthly_cost = 0;
$tool_costs = [
    'cjdropshipping' => 0,    // Free
    'openai' => 16,           // £16/month
    'doba' => 19.99,          // £19.99/month
    'spocket' => 31.99,       // £31.99/month
    'autods' => 6.32          // £6.32/month
];

foreach ($api_keys as $service => $key_data) {
    if (!empty($key_data['api_key']) && $key_data['api_key'] !== 'placeholder_encrypted_key') {
        $active_tools++;
        $monthly_cost += $tool_costs[$service] ?? 0;
    }
}

$net_profit = 0 - $monthly_cost; // Assuming no revenue yet
?>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --primary-purple: #8b5cf6;
    --secondary-purple: #a78bfa;
    --dark-bg: #0f0f23;
    --card-bg: rgba(30, 30, 60, 0.6);
    --glass-bg: rgba(255, 255, 255, 0.05);
    --glass-border: rgba(255, 255, 255, 0.1);
    --text-primary: #ffffff;
    --text-secondary: #a0a0b8;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
}

.dashboard-wrapper {
    background: linear-gradient(135deg, var(--dark-bg) 0%, #1a1a3e 100%);
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
}

.dashboard-wrapper::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 50%, rgba(139, 92, 246, 0.3) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(167, 139, 250, 0.2) 0%, transparent 50%),
        radial-gradient(circle at 40% 20%, rgba(139, 92, 246, 0.2) 0%, transparent 50%);
    pointer-events: none;
    z-index: 0;
}

.dashboard-container {
    position: relative;
    z-index: 1;
    max-width: 1400px;
    margin: 0 auto;
    padding: 40px 20px;
}

.dashboard-header {
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    border: 1px solid var(--glass-border);
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.header-title {
    display: flex;
    align-items: center;
    gap: 15px;
}

.uk-flag {
    width: 30px;
    height: 20px;
    background: 
        linear-gradient(135deg, #012169 0%, #012169 20%, transparent 20%, transparent 25%, #012169 25%, #012169 45%, transparent 45%, transparent 50%, #012169 50%, #012169 55%, transparent 55%, transparent 60%, #012169 60%, #012169 80%, transparent 80%, transparent 100%),
        linear-gradient(45deg, white 0%, white 20%, #cf142b 20%, #cf142b 25%, white 25%, white 45%, #cf142b 45%, #cf142b 50%, white 50%, white 55%, #cf142b 55%, #cf142b 60%, white 60%, white 80%, #cf142b 80%, #cf142b 100%);
    border-radius: 3px;
    border: 1px solid rgba(255,255,255,0.2);
}

.dashboard-title {
    font-size: 2rem;
    background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: bold;
}

.header-stats {
    display: flex;
    gap: 30px;
    align-items: center;
}

.header-stat {
    text-align: center;
}

.header-stat-value {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary-purple);
}

.header-stat-label {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-top: 5px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    border: 1px solid var(--glass-border);
    border-radius: 15px;
    padding: 20px;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(139, 92, 246, 0.3);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--primary-purple), var(--secondary-purple));
}

.stat-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    font-size: 1.5rem;
}

.stat-value {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 5px;
    color: var(--text-primary);
}

.stat-label {
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.stat-change {
    display: inline-block;
    margin-top: 10px;
    padding: 4px 8px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.stat-change.positive {
    background: rgba(16, 185, 129, 0.2);
    color: var(--success);
}

.main-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    margin-bottom: 30px;
}

@media (max-width: 968px) {
    .main-grid {
        grid-template-columns: 1fr;
    }
}

.section-card {
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    border: 1px solid var(--glass-border);
    border-radius: 20px;
    padding: 30px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--glass-border);
}

.section-title {
    font-size: 1.25rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--text-primary);
}

.supplier-grid {
    display: grid;
    gap: 15px;
}

.supplier-card {
    background: var(--card-bg);
    border: 1px solid var(--glass-border);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
}

.supplier-card:hover {
    transform: translateX(5px);
    border-color: var(--primary-purple);
}

.supplier-card.active {
    border-color: var(--success);
    box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
}

.supplier-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.supplier-logo {
    width: 50px;
    height: 50px;
    background: var(--glass-bg);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: var(--primary-purple);
}

.supplier-details h3 {
    font-size: 1rem;
    margin-bottom: 5px;
    color: var(--text-primary);
}

.supplier-details p {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 5px;
}

.status-badge.active {
    background: rgba(16, 185, 129, 0.2);
    color: var(--success);
}

.status-badge.pending {
    background: rgba(245, 158, 11, 0.2);
    color: var(--warning);
}

.status-badge.inactive {
    background: rgba(107, 114, 128, 0.2);
    color: #6b7280;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
    color: white;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(139, 92, 246, 0.4);
}

.btn-secondary {
    background: var(--glass-bg);
    color: var(--text-primary);
    border: 1px solid var(--glass-border);
}

.btn-secondary:hover {
    background: var(--card-bg);
    border-color: var(--primary-purple);
}

.settings-link {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1000;
}

/* Hide default WordPress elements for this page */
.site-header,
.site-footer {
    display: none !important;
}
</style>

<div class="dashboard-wrapper">
    <div class="settings-link">
        <a href="<?php echo admin_url('admin.php?page=ai-dashboard-settings'); ?>" class="btn btn-secondary">
            ⚙️ API Settings
        </a>
    </div>
    
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="header-title">
                <div class="uk-flag"></div>
                <h1 class="dashboard-title">AI Dropshipping Dashboard</h1>
            </div>
            <div class="header-stats">
                <div class="header-stat">
                    <div class="header-stat-value">£0</div>
                    <div class="header-stat-label">Monthly Revenue</div>
                </div>
                <div class="header-stat">
                    <div class="header-stat-value">£<?php echo number_format($monthly_cost, 2); ?></div>
                    <div class="header-stat-label">Tool Costs</div>
                </div>
                <div class="header-stat">
                    <div class="header-stat-value">£<?php echo number_format($net_profit, 2); ?></div>
                    <div class="header-stat-label">Net Profit</div>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="stat-value">0</div>
                <div class="stat-label">Active Products</div>
                <span class="stat-change positive">Ready to import</span>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🛍️</div>
                <div class="stat-value">0</div>
                <div class="stat-label">Orders Today</div>
                <span class="stat-change positive">+0% from yesterday</span>
            </div>
            <div class="stat-card">
                <div class="stat-icon">💷</div>
                <div class="stat-value">£0</div>
                <div class="stat-label">Avg Order Value</div>
                <span class="stat-change positive">Target: £35</span>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📈</div>
                <div class="stat-value">0%</div>
                <div class="stat-label">Conversion Rate</div>
                <span class="stat-change positive">Industry avg: 2.5%</span>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🚚</div>
                <div class="stat-value">2-5</div>
                <div class="stat-label">UK Delivery Days</div>
                <span class="stat-change positive">Fast shipping</span>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🤖</div>
                <div class="stat-value"><?php echo $active_tools; ?></div>
                <div class="stat-label">AI Tools Active</div>
                <span class="stat-change positive">£<?php echo number_format($monthly_cost, 2); ?>/month</span>
            </div>
        </div>

        <div class="main-grid">
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        🔍 AI Product Discovery Hub
                    </div>
                    <button class="btn" onclick="refreshData()">Refresh</button>
                </div>
                
                <div class="supplier-grid">
                    <!-- CJDropshipping -->
                    <div class="supplier-card <?php echo isset($api_keys['cjdropshipping']) && !empty($api_keys['cjdropshipping']['api_key']) && $api_keys['cjdropshipping']['api_key'] !== 'placeholder_encrypted_key' ? 'active' : ''; ?>">
                        <div class="supplier-info">
                            <div class="supplier-logo">CJ</div>
                            <div class="supplier-details">
                                <h3>CJDropshipping</h3>
                                <p>UK Warehouse • Free tier</p>
                                <?php if (isset($api_keys['cjdropshipping']) && $api_keys['cjdropshipping']['last_used']): ?>
                                <p><small>Last used: <?php echo date('M j, H:i', strtotime($api_keys['cjdropshipping']['last_used'])); ?></small></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="supplier-status">
                            <?php if (isset($api_keys['cjdropshipping']) && !empty($api_keys['cjdropshipping']['api_key']) && $api_keys['cjdropshipping']['api_key'] !== 'placeholder_encrypted_key'): ?>
                                <span class="status-badge active">✅ Connected</span>
                                <div style="color: var(--text-secondary); font-size: 0.875rem;">Free</div>
                            <?php else: ?>
                                <span class="status-badge inactive">⚠️ Setup Required</span>
                                <div style="color: var(--text-secondary); font-size: 0.875rem;">Free</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- OpenAI -->
                    <div class="supplier-card <?php echo isset($api_keys['openai']) && !empty($api_keys['openai']['api_key']) && $api_keys['openai']['api_key'] !== 'placeholder_encrypted_key' ? 'active' : ''; ?>">
                        <div class="supplier-info">
                            <div class="supplier-logo">AI</div>
                            <div class="supplier-details">
                                <h3>OpenAI ChatGPT</h3>
                                <p>Content generation • Descriptions</p>
                                <?php if (isset($api_keys['openai']) && $api_keys['openai']['last_used']): ?>
                                <p><small>Last used: <?php echo date('M j, H:i', strtotime($api_keys['openai']['last_used'])); ?></small></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="supplier-status">
                            <?php if (isset($api_keys['openai']) && !empty($api_keys['openai']['api_key']) && $api_keys['openai']['api_key'] !== 'placeholder_encrypted_key'): ?>
                                <span class="status-badge active">✅ Connected</span>
                                <div style="color: var(--text-secondary); font-size: 0.875rem;">£16/mo</div>
                            <?php else: ?>
                                <span class="status-badge inactive">⚠️ Setup Required</span>
                                <div style="color: var(--text-secondary); font-size: 0.875rem;">£16/mo</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Spocket -->
                    <div class="supplier-card <?php echo isset($api_keys['spocket']) && !empty($api_keys['spocket']['api_key']) && $api_keys['spocket']['api_key'] !== 'placeholder_encrypted_key' ? 'active' : ''; ?>">
                        <div class="supplier-info">
                            <div class="supplier-logo">SP</div>
                            <div class="supplier-details">
                                <h3>Spocket</h3>
                                <p>UK/EU Suppliers • Fast shipping</p>
                                <?php if (isset($api_keys['spocket']) && $api_keys['spocket']['last_used']): ?>
                                <p><small>Last used: <?php echo date('M j, H:i', strtotime($api_keys['spocket']['last_used'])); ?></small></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="supplier-status">
                            <?php if (isset($api_keys['spocket']) && !empty($api_keys['spocket']['api_key']) && $api_keys['spocket']['api_key'] !== 'placeholder_encrypted_key'): ?>
                                <span class="status-badge active">✅ Connected</span>
                                <div style="color: var(--text-secondary); font-size: 0.875rem;">£31.99/mo</div>
                            <?php else: ?>
                                <span class="status-badge pending">🆓 Trial Available</span>
                                <div style="color: var(--text-secondary); font-size: 0.875rem;">£31.99/mo</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- AutoDS -->
                    <div class="supplier-card <?php echo isset($api_keys['autods']) && !empty($api_keys['autods']['api_key']) && $api_keys['autods']['api_key'] !== 'placeholder_encrypted_key' ? 'active' : ''; ?>">
                        <div class="supplier-info">
                            <div class="supplier-logo">AD</div>
                            <div class="supplier-details">
                                <h3>AutoDS</h3>
                                <p>Automation • UK suppliers</p>
                                <?php if (isset($api_keys['autods']) && $api_keys['autods']['last_used']): ?>
                                <p><small>Last used: <?php echo date('M j, H:i', strtotime($api_keys['autods']['last_used'])); ?></small></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="supplier-status">
                            <?php if (isset($api_keys['autods']) && !empty($api_keys['autods']['api_key']) && $api_keys['autods']['api_key'] !== 'placeholder_encrypted_key'): ?>
                                <span class="status-badge active">✅ Connected</span>
                                <div style="color: var(--text-secondary); font-size: 0.875rem;">£6.32/mo</div>
                            <?php else: ?>
                                <span class="status-badge pending">£1 Trial</span>
                                <div style="color: var(--text-secondary); font-size: 0.875rem;">£6.32/mo</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Doba -->
                    <div class="supplier-card <?php echo isset($api_keys['doba']) && !empty($api_keys['doba']['api_key']) && $api_keys['doba']['api_key'] !== 'placeholder_encrypted_key' ? 'active' : ''; ?>">
                        <div class="supplier-info">
                            <div class="supplier-logo">DB</div>
                            <div class="supplier-details">
                                <h3>Doba AI</h3>
                                <p>US Inventory • AI selection</p>
                                <?php if (isset($api_keys['doba']) && $api_keys['doba']['last_used']): ?>
                                <p><small>Last used: <?php echo date('M j, H:i', strtotime($api_keys['doba']['last_used'])); ?></small></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="supplier-status">
                            <?php if (isset($api_keys['doba']) && !empty($api_keys['doba']['api_key']) && $api_keys['doba']['api_key'] !== 'placeholder_encrypted_key'): ?>
                                <span class="status-badge active">✅ Connected</span>
                                <div style="color: var(--text-secondary); font-size: 0.875rem;">£19.99/mo</div>
                            <?php else: ?>
                                <span class="status-badge pending">£0.79 Trial</span>
                                <div style="color: var(--text-secondary); font-size: 0.875rem;">£19.99/mo</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        🚀 Growth Roadmap
                    </div>
                </div>
                
                <div style="padding: 20px;">
                    <div style="margin-bottom: 20px; padding: 15px; background: var(--card-bg); border-radius: 10px; border-left: 3px solid var(--success);">
                        <h4 style="color: var(--success); margin-bottom: 5px;">✅ Current: £<?php echo number_format($monthly_cost, 2); ?>/mo</h4>
                        <p style="color: var(--text-secondary); font-size: 0.875rem;"><?php echo $active_tools; ?> tools active</p>
                    </div>
                    
                    <?php if ($monthly_cost < 50): ?>
                    <div style="margin-bottom: 20px; padding: 15px; background: var(--card-bg); border-radius: 10px; border-left: 3px solid var(--warning);">
                        <h4 style="color: var(--warning); margin-bottom: 5px;">🎯 Next: Add More Tools</h4>
                        <p style="color: var(--text-secondary); font-size: 0.875rem;">Complete your supplier stack</p>
                    </div>
                    <?php endif; ?>
                    
                    <div style="padding: 15px; background: var(--card-bg); border-radius: 10px; border-left: 3px solid var(--primary-purple);">
                        <h4 style="color: var(--primary-purple); margin-bottom: 5px;">🚀 Goal: £500+ Revenue</h4>
                        <p style="color: var(--text-secondary); font-size: 0.875rem;">ROI positive operation</p>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <a href="<?php echo admin_url('admin.php?page=ai-dashboard-settings'); ?>" class="btn">
                            ⚙️ Manage API Keys
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="section-card">
            <div class="section-header">
                <div class="section-title">
                    ⚡ Quick Actions
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <button class="btn" onclick="testApiConnection('cjdropshipping')" <?php echo !isset($api_keys['cjdropshipping']) || empty($api_keys['cjdropshipping']['api_key']) || $api_keys['cjdropshipping']['api_key'] === 'placeholder_encrypted_key' ? 'disabled' : ''; ?>>
                    📦 Import from CJ
                </button>
                <button class="btn" onclick="generateContent()" <?php echo !isset($api_keys['openai']) || empty($api_keys['openai']['api_key']) || $api_keys['openai']['api_key'] === 'placeholder_encrypted_key' ? 'disabled' : ''; ?>>
                    ✍️ Generate Content
                </button>
                <button class="btn" onclick="checkPrices()" <?php echo !isset($api_keys['autods']) || empty($api_keys['autods']['api_key']) || $api_keys['autods']['api_key'] === 'placeholder_encrypted_key' ? 'disabled' : ''; ?>>
                    💰 Check Prices
                </button>
                <a href="<?php echo home_url(); ?>" class="btn btn-secondary">
                    🏠 View Landing Page
                </a>
            </div>
            
            <?php if ($active_tools === 0): ?>
            <div style="margin-top: 20px; padding: 20px; background: rgba(245, 158, 11, 0.1); border-radius: 10px; border-left: 3px solid var(--warning);">
                <h4 style="color: var(--warning); margin-bottom: 10px;">⚠️ No API Keys Configured</h4>
                <p style="color: var(--text-secondary); margin-bottom: 15px;">Add your API keys to unlock the full power of your dashboard!</p>
                <a href="<?php echo admin_url('admin.php?page=ai-dashboard-settings'); ?>" class="btn">
                    🔑 Add API Keys Now
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Dashboard functionality
document.addEventListener('DOMContentLoaded', function() {
    // Add pulse effect to active suppliers
    const activeCards = document.querySelectorAll('.supplier-card.active');
    setInterval(() => {
        activeCards.forEach(card => {
            card.style.boxShadow = '0 0 30px rgba(16, 185, 129, 0.4)';
            setTimeout(() => {
                card.style.boxShadow = '0 0 20px rgba(16, 185, 129, 0.2)';
            }, 1000);
        });
    }, 3000);
});

function refreshData() {
    location.reload();
}

function testApiConnection(service) {
    alert('Testing connection to ' + service + '...\nThis would make a real API call to verify connectivity.');
}

function generateContent() {
    alert('🤖 Opening ChatGPT integration...\nThis would generate product descriptions using your OpenAI API key.');
}

function checkPrices() {
    alert('💰 Checking competitor prices...\nThis would analyze market pricing using AutoDS.');
}

// Show notification for users without API keys
<?php if ($active_tools === 0): ?>
setTimeout(() => {
    if (confirm('🔑 No API keys detected!\n\nWould you like to set up your API keys now to unlock dashboard functionality?')) {
        window.location.href = '<?php echo admin_url('admin.php?page=ai-dashboard-settings'); ?>';
    }
}, 2000);
<?php endif; ?>
</script>

<?php get_footer(); ?>