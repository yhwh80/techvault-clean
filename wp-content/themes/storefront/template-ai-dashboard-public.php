<?php
/**
 * Template Name: AI Dashboard Public
 * Description: UK-optimized AI dropshipping control center - Public version
 */

get_header();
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
    --uk-blue: #012169;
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
    background: linear-gradient(to bottom, 
        var(--uk-blue) 0%, var(--uk-blue) 33%, 
        white 33%, white 66%, 
        #cf142b 66%, #cf142b 100%);
    border-radius: 3px;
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

/* Hide default WordPress elements for this page */
.site-header,
.site-footer {
    display: none !important;
}
</style>

<div class="dashboard-wrapper">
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
                    <div class="header-stat-value">£42</div>
                    <div class="header-stat-label">Tool Costs</div>
                </div>
                <div class="header-stat">
                    <div class="header-stat-value">-£42</div>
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
                <div class="stat-value">3</div>
                <div class="stat-label">AI Tools Active</div>
                <span class="stat-change positive">£42/month</span>
            </div>
        </div>

        <div class="main-grid">
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        🔍 AI Product Discovery Hub
                    </div>
                    <button class="btn">Refresh</button>
                </div>
                
                <div class="supplier-grid">
                    <div class="supplier-card">
                        <div class="supplier-info">
                            <div class="supplier-logo">CJ</div>
                            <div class="supplier-details">
                                <h3>CJDropshipping</h3>
                                <p>UK Warehouse • Free tier</p>
                            </div>
                        </div>
                        <div class="supplier-status">
                            <span class="status-badge active">Active</span>
                            <div style="color: var(--text-secondary); font-size: 0.875rem;">Free</div>
                        </div>
                    </div>

                    <div class="supplier-card">
                        <div class="supplier-info">
                            <div class="supplier-logo">SP</div>
                            <div class="supplier-details">
                                <h3>Spocket</h3>
                                <p>UK/EU Suppliers • Fast shipping</p>
                            </div>
                        </div>
                        <div class="supplier-status">
                            <span class="status-badge pending">Trial Available</span>
                            <div style="color: var(--text-secondary); font-size: 0.875rem;">£31.99/mo</div>
                        </div>
                    </div>

                    <div class="supplier-card">
                        <div class="supplier-info">
                            <div class="supplier-logo">AD</div>
                            <div class="supplier-details">
                                <h3>AutoDS</h3>
                                <p>Automation • UK suppliers</p>
                            </div>
                        </div>
                        <div class="supplier-status">
                            <span class="status-badge active">Active</span>
                            <div style="color: var(--text-secondary); font-size: 0.875rem;">£6.32/mo</div>
                        </div>
                    </div>

                    <div class="supplier-card">
                        <div class="supplier-info">
                            <div class="supplier-logo">DB</div>
                            <div class="supplier-details">
                                <h3>Doba AI</h3>
                                <p>US Inventory • AI selection</p>
                            </div>
                        </div>
                        <div class="supplier-status">
                            <span class="status-badge inactive">Not Active</span>
                            <div style="color: var(--text-secondary); font-size: 0.875rem;">£19.99/mo</div>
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
                    <div style="margin-bottom: 20px; padding: 15px; background: var(--card-bg); border-radius: 10px; border-left: 3px solid var(--primary-purple);">
                        <h4 style="color: var(--primary-purple); margin-bottom: 5px;">Current: £42/mo</h4>
                        <p style="color: var(--text-secondary); font-size: 0.875rem;">CJ + AutoDS + ChatGPT</p>
                    </div>
                    
                    <div style="margin-bottom: 20px; padding: 15px; background: var(--card-bg); border-radius: 10px; opacity: 0.7;">
                        <h4 style="color: var(--text-secondary); margin-bottom: 5px;">Next: £80/mo</h4>
                        <p style="color: var(--text-secondary); font-size: 0.875rem;">Add ConvertMate SEO</p>
                    </div>
                    
                    <div style="padding: 15px; background: var(--card-bg); border-radius: 10px; opacity: 0.5;">
                        <h4 style="color: var(--text-secondary); margin-bottom: 5px;">Scale: £150/mo</h4>
                        <p style="color: var(--text-secondary); font-size: 0.875rem;">Premium tools suite</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Add some interactivity
document.addEventListener('DOMContentLoaded', function() {
    // Animate stat cards on hover
    const cards = document.querySelectorAll('.stat-card, .supplier-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    });
    
    // Pulse effect on stat values
    setInterval(() => {
        const randomCard = cards[Math.floor(Math.random() * cards.length)];
        randomCard.style.borderColor = 'var(--primary-purple)';
        setTimeout(() => {
            randomCard.style.borderColor = '';
        }, 500);
    }, 3000);
});
</script>

<?php get_footer(); ?>