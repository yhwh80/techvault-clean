<?php
/**
 * Template Name: AI Dropshipping Dashboard
 * Description: UK-optimized AI dropshipping control center with tool integrations
 */

if (!is_user_logged_in()) {
    wp_redirect(wp_login_url(get_permalink()));
    exit;
}

$current_user = wp_get_current_user();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Dropshipping Dashboard - <?php echo get_bloginfo('name'); ?></title>
    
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

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, var(--dark-bg) 0%, #1a1a3e 100%);
            color: var(--text-primary);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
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
            padding: 20px;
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

        h1 {
            font-size: 2rem;
            background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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

        .stat-change.negative {
            background: rgba(239, 68, 68, 0.2);
            color: var(--danger);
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
            position: relative;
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
        }

        .section-icon {
            width: 30px;
            height: 30px;
            background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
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
        }

        .supplier-details p {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .supplier-status {
            text-align: right;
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

        .supplier-cost {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .tools-timeline {
            position: relative;
            padding-left: 40px;
        }

        .timeline-line {
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(180deg, var(--primary-purple), transparent);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }

        .timeline-marker {
            position: absolute;
            left: -34px;
            width: 30px;
            height: 30px;
            background: var(--card-bg);
            border: 2px solid var(--primary-purple);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .timeline-marker.active {
            background: var(--primary-purple);
        }

        .timeline-content {
            background: var(--card-bg);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 15px;
        }

        .timeline-content h4 {
            font-size: 0.875rem;
            margin-bottom: 5px;
            color: var(--primary-purple);
        }

        .timeline-content p {
            font-size: 0.813rem;
            color: var(--text-secondary);
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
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
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
            color: white;
        }

        .btn-primary:hover {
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

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--primary-purple);
            border-radius: 12px;
            padding: 15px 20px;
            display: none;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease;
            z-index: 1000;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .chart-container {
            height: 200px;
            margin-top: 20px;
            background: var(--card-bg);
            border-radius: 12px;
            padding: 15px;
            position: relative;
        }

        .loading-skeleton {
            background: linear-gradient(90deg, var(--glass-bg) 0%, var(--card-bg) 50%, var(--glass-bg) 100%);
            background-size: 200% 100%;
            animation: skeleton 1.5s ease-in-out infinite;
            border-radius: 8px;
            height: 20px;
            margin: 10px 0;
        }

        @keyframes skeleton {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="header-title">
                <div class="uk-flag"></div>
                <h1>AI Dropshipping Dashboard</h1>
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
                        <div class="section-icon">🔍</div>
                        AI Product Discovery Hub
                    </div>
                    <button class="btn btn-primary btn-sm">Refresh</button>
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
                            <div class="supplier-cost">Free</div>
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
                            <div class="supplier-cost">£31.99/mo</div>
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
                            <div class="supplier-cost">£6.32/mo</div>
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
                            <div class="supplier-cost">£19.99/mo</div>
                        </div>
                    </div>
                </div>

                <div class="chart-container">
                    <div class="loading-skeleton"></div>
                    <div class="loading-skeleton"></div>
                    <div class="loading-skeleton"></div>
                </div>
            </div>

            <div>
                <div class="section-card" style="margin-bottom: 30px;">
                    <div class="section-header">
                        <div class="section-title">
                            <div class="section-icon">🚀</div>
                            Growth Roadmap
                        </div>
                    </div>
                    
                    <div class="tools-timeline">
                        <div class="timeline-line"></div>
                        
                        <div class="timeline-item">
                            <div class="timeline-marker active">1</div>
                            <div class="timeline-content">
                                <h4>Current: Starter Stack (£42/mo)</h4>
                                <p>CJDropshipping + AutoDS + ChatGPT</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-marker">2</div>
                            <div class="timeline-content">
                                <h4>2-3 Sales/Day (£80/mo)</h4>
                                <p>Add ConvertMate for SEO boost</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-marker">3</div>
                            <div class="timeline-content">
                                <h4>5+ Sales/Day (£150/mo)</h4>
                                <p>Add Jasper AI + Premium AutoDS</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-marker">4</div>
                            <div class="timeline-content">
                                <h4>Scale (£250+/mo)</h4>
                                <p>Multi-supplier redundancy</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-header">
                        <div class="section-title">
                            <div class="section-icon">💡</div>
                            Quick Actions
                        </div>
                    </div>
                    
                    <div class="action-buttons" style="flex-direction: column;">
                        <button class="btn btn-primary" onclick="importProducts()">
                            📦 Import Products from CJ
                        </button>
                        <button class="btn btn-secondary" onclick="generateDescription()">
                            ✍️ Generate Description (ChatGPT)
                        </button>
                        <button class="btn btn-secondary" onclick="checkPrices()">
                            💰 Check Competitor Prices
                        </button>
                        <a href="<?php echo home_url(); ?>" class="btn btn-secondary">
                            🏠 View Landing Page
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-card">
            <div class="section-header">
                <div class="section-title">
                    <div class="section-icon">🤖</div>
                    AI Content Center
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div class="supplier-card">
                    <div class="supplier-info">
                        <div class="supplier-logo">AI</div>
                        <div class="supplier-details">
                            <h3>ChatGPT Plus</h3>
                            <p>Active • £16/month</p>
                        </div>
                    </div>
                </div>
                
                <div class="supplier-card">
                    <div class="supplier-info">
                        <div class="supplier-logo">CM</div>
                        <div class="supplier-details">
                            <h3>ConvertMate</h3>
                            <p>Ready when you are • £15/mo</p>
                        </div>
                    </div>
                </div>
                
                <div class="supplier-card">
                    <div class="supplier-info">
                        <div class="supplier-logo">JP</div>
                        <div class="supplier-details">
                            <h3>Jasper AI</h3>
                            <p>Premium content • £39/mo</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="notification" id="notification">
        <span>✅</span>
        <span id="notification-text">Dashboard loaded successfully!</span>
    </div>

    <script>
        // Show notification on load
        window.addEventListener('load', function() {
            const notification = document.getElementById('notification');
            notification.style.display = 'flex';
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        });

        // Dashboard functions
        function importProducts() {
            showNotification('🔄 Connecting to CJDropshipping...');
            // Integration code would go here
        }

        function generateDescription() {
            showNotification('🤖 Opening ChatGPT integration...');
            // ChatGPT API integration would go here
        }

        function checkPrices() {
            showNotification('💰 Analyzing competitor prices...');
            // Price checking logic would go here
        }

        function showNotification(message) {
            const notification = document.getElementById('notification');
            const text = document.getElementById('notification-text');
            text.textContent = message;
            notification.style.display = 'flex';
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }

        // Simulate real-time updates
        setInterval(() => {
            // This would connect to real APIs in production
            const cards = document.querySelectorAll('.stat-card');
            cards.forEach(card => {
                if (Math.random() > 0.8) {
                    card.style.borderColor = 'var(--primary-purple)';
                    setTimeout(() => {
                        card.style.borderColor = '';
                    }, 500);
                }
            });
        }, 5000);
    </script>
</body>
</html>