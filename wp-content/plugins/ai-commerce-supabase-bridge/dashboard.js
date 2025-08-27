/**
 * AI Commerce Dashboard JavaScript
 * Real-time updates and interaction with Supabase
 */

(function($) {
    'use strict';
    
    const AIDashboard = {
        
        // Initialize dashboard
        init: function() {
            console.log('🤖 AI Dashboard initializing...');
            
            // Load initial data
            this.loadDashboardStats();
            this.loadProducts();
            this.loadCampaigns();
            
            // Set up auto-refresh
            setInterval(() => {
                this.loadDashboardStats();
                this.loadPerformanceData();
            }, 30000); // Refresh every 30 seconds
            
            // Bind button events
            this.bindEvents();
            
            // Initialize Supabase realtime (if needed)
            this.initSupabaseRealtime();
        },
        
        // Bind UI events
        bindEvents: function() {
            // Product research button
            $(document).on('click', '#btn-product-research, button:contains("Find New Products")', function(e) {
                e.preventDefault();
                AIDashboard.runProductResearch();
            });
            
            // Filter buttons
            $('.filter-btn').on('click', function() {
                $('.filter-btn').removeClass('active');
                $(this).addClass('active');
                AIDashboard.loadPerformanceData($(this).data('filter'));
            });
            
            // Scale product button
            $(document).on('click', 'button:contains("Scale Up")', function(e) {
                e.preventDefault();
                const campaignId = $(this).closest('.performance-card').data('campaign-id');
                AIDashboard.scaleProduct(campaignId);
            });
            
            // Create campaign button
            $(document).on('click', 'button:contains("Create Campaign")', function(e) {
                e.preventDefault();
                AIDashboard.createCampaign();
            });
            
            // Quick action buttons
            $('button:contains("View Reports")').on('click', function() {
                AIDashboard.viewReports();
            });
            
            $('button:contains("Manage Products")').on('click', function() {
                AIDashboard.manageProducts();
            });
        },
        
        // Load dashboard statistics
        loadDashboardStats: function() {
            $.ajax({
                url: aiDashboard.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'get_dashboard_stats',
                    nonce: aiDashboard.nonce
                },
                success: function(response) {
                    // Update stat cards
                    $('#active-products').text(response.active_products || 0);
                    $('#todays-revenue').text('$' + (response.todays_revenue || 0).toFixed(2));
                    $('#campaign-roas').text((response.avg_roas || 0).toFixed(2) + 'x');
                    
                    console.log('📊 Stats updated:', response);
                }
            });
        },
        
        // Load products from Supabase
        loadProducts: function() {
            $.get(aiDashboard.apiUrl + '/products', function(response) {
                if (response.success && response.products) {
                    AIDashboard.displayProducts(response.products);
                }
            });
        },
        
        // Display products in grid
        displayProducts: function(products) {
            const container = $('#discovered-products');
            container.empty();
            
            if (!products || products.length === 0) {
                container.html(`
                    <div class="product-discovery-card">
                        <div class="discovery-icon">📦</div>
                        <p>No products discovered yet</p>
                        <small>Click "Find New Products" to start AI research</small>
                    </div>
                `);
                return;
            }
            
            products.forEach(product => {
                const card = $(`
                    <div class="product-discovery-card" data-product-id="${product.id}">
                        <div class="discovery-icon">${this.getCategoryEmoji(product.category)}</div>
                        <h4>${product.name}</h4>
                        <p class="product-price">$${product.price}</p>
                        <div class="product-meta">
                            <span class="meta-item">📍 ${product.category || "Multi-platform"}</span>
                            <span class="meta-item">💰 ${(product.margin_percent || 0).toFixed(0)}% margin</span>
                        </div>
                        <button class="btn-sm btn-launch" onclick="AIDashboard.launchProduct(${product.id})">
                            🚀 Launch Campaign
                        </button>
                    </div>
                `);
                container.append(card);
            });
        },
        
        // Get emoji for product category
        getCategoryEmoji: function(category) {
            const emojis = {
                'Electronics': '📱',
                'tech': '📱',
                'home': '🏠',
                'beauty': '💄',
                'fitness': '💪',
                'pet': '🐾',
                'Kitchen': '🍳',
                'kitchen': '🍳',
                'Drinkware': '🥤',
                'Apparel': '👕',
                'fashion': '👕',
                'toys': '🎮',
                'outdoor': '🏕️',
                'office': '💼'
            };
            return emojis[category] || '📦';
        },
        
        // Load campaigns
        loadCampaigns: function() {
            $.ajax({
                url: aiDashboard.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'get_campaigns',
                    nonce: aiDashboard.nonce
                },
                success: function(response) {
                    if (response.success && response.campaigns) {
                        AIDashboard.displayCampaigns(response.campaigns);
                    }
                }
            });
        },
        
        // Display campaigns
        displayCampaigns: function(campaigns) {
            const container = $('#active-campaigns');
            container.empty();
            
            if (!campaigns || campaigns.length === 0) {
                container.html(`
                    <div class="campaign-card">
                        <p>No active campaigns yet</p>
                    </div>
                `);
                return;
            }
            
            campaigns.forEach(campaign => {
                const statusClass = campaign.status === 'active' ? 'status-live' : 'status-' + campaign.status;
                const statusIcon = campaign.status === 'active' ? '🟢 LIVE' : 
                                  campaign.status === 'scaling' ? '📈 SCALING' :
                                  campaign.status === 'testing' ? '🧪 TESTING' : '⏸️ PAUSED';
                
                const card = $(`
                    <div class="campaign-card" data-campaign-id="${campaign.id}">
                        <div class="campaign-header">
                            <h4>${campaign.product_name}</h4>
                            <span class="${statusClass}">${statusIcon}</span>
                        </div>
                        <div class="campaign-metrics">
                            <div class="metric-row">
                                <span>Spend: <strong>$${campaign.current_spend || 0}</strong></span>
                                <span>Revenue: <strong>$${campaign.current_revenue || 0}</strong></span>
                            </div>
                            <div class="metric-row">
                                <span>ROAS: <strong>${(campaign.current_roas || 0).toFixed(2)}x</strong></span>
                                <span>Profit: <strong>$${((campaign.current_revenue || 0) - (campaign.current_spend || 0)).toFixed(2)}</strong></span>
                            </div>
                        </div>
                        <div class="campaign-actions">
                            ${campaign.status === 'active' ? '<button class="btn-sm" onclick="AIDashboard.pauseCampaign(' + campaign.id + ')">Pause</button>' : ''}
                            <button class="btn-sm" onclick="AIDashboard.viewCampaignDetails(${campaign.id})">Details</button>
                            ${campaign.current_roas > 2 ? '<button class="btn-sm success" onclick="AIDashboard.scaleProduct(' + campaign.id + ')">Scale</button>' : ''}
                        </div>
                    </div>
                `);
                container.append(card);
            });
        },
        
        // Load performance data
        loadPerformanceData: function(filter = 'all') {
            $.ajax({
                url: aiDashboard.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'get_performance_data',
                    filter: filter,
                    nonce: aiDashboard.nonce
                },
                success: function(response) {
                    if (response.success && response.campaigns) {
                        AIDashboard.displayPerformanceData(response.campaigns);
                    }
                }
            });
        },
        
        // Display performance data
        displayPerformanceData: function(campaigns) {
            const container = $('#performance-data');
            container.empty();
            
            campaigns.forEach(campaign => {
                const statusBadge = campaign.current_roas > 2 ? '<div class="status-badge winner">🏆 SCALING</div>' :
                                   campaign.current_roas < 0.5 ? '<div class="status-badge loser">💀 KILLED</div>' :
                                   '<div class="status-badge testing">🧪 TESTING</div>';
                
                const card = $(`
                    <div class="performance-card" data-campaign-id="${campaign.id}">
                        <div class="product-image">${this.getCategoryEmoji(campaign.category)}</div>
                        <div class="product-details">
                            <h3>${campaign.product_name}</h3>
                            <div class="metrics">
                                <span class="metric">ROAS: <strong>${campaign.current_roas.toFixed(2)}x</strong></span>
                                <span class="metric">Revenue: <strong>$${campaign.current_revenue}</strong></span>
                                <span class="metric">Profit: <strong>$${(campaign.current_revenue - campaign.current_spend).toFixed(2)}</strong></span>
                            </div>
                            ${statusBadge}
                        </div>
                        <div class="actions">
                            ${campaign.current_roas > 2 ? '<button class="btn-sm" onclick="AIDashboard.scaleProduct(' + campaign.id + ')">Scale Up</button>' : ''}
                            <button class="btn-sm" onclick="AIDashboard.viewAd(${campaign.id})">View Ad</button>
                        </div>
                    </div>
                `);
                container.append(card);
            });
        },
        
        // Run product research
        runProductResearch: function() {
            const button = $('button:contains("Find New Products")');
            const originalText = button.text();
            button.text('🔍 Researching...').prop('disabled', true);
            
            $.ajax({
                url: aiDashboard.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'run_product_research',
                    nonce: aiDashboard.nonce
                },
                success: function(response) {
                    button.text(originalText).prop('disabled', false);
                    
                    if (response.success) {
                        AIDashboard.showNotification('✅ Product research completed! Finding trending products...', 'success');
                        // Reload products after a delay
                        setTimeout(() => {
                            AIDashboard.loadProducts();
                        }, 3000);
                    } else {
                        AIDashboard.showNotification('❌ Error running product research', 'error');
                    }
                },
                error: function() {
                    button.text(originalText).prop('disabled', false);
                    AIDashboard.showNotification('❌ Failed to start product research', 'error');
                }
            });
        },
        
        // Launch product campaign
        launchProduct: function(productId) {
            if (!confirm('Launch Facebook ad campaign for this product?')) return;
            
            $.ajax({
                url: aiDashboard.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'create_campaign',
                    product_id: productId,
                    nonce: aiDashboard.nonce
                },
                success: function(response) {
                    if (response.success) {
                        AIDashboard.showNotification('🚀 Campaign launched successfully!', 'success');
                        AIDashboard.loadCampaigns();
                    }
                }
            });
        },
        
        // Scale product
        scaleProduct: function(campaignId) {
            if (!confirm('Scale this campaign? Budget will be increased to $100/day.')) return;
            
            $.ajax({
                url: aiDashboard.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'scale_product',
                    campaign_id: campaignId,
                    nonce: aiDashboard.nonce
                },
                success: function(response) {
                    if (response.success) {
                        AIDashboard.showNotification('📈 Campaign scaled successfully!', 'success');
                        AIDashboard.loadCampaigns();
                        AIDashboard.loadPerformanceData();
                    }
                }
            });
        },
        
        // Show notification
        showNotification: function(message, type = 'info') {
            const notification = $(`
                <div class="dashboard-notification ${type}">
                    ${message}
                </div>
            `);
            
            $('body').append(notification);
            
            setTimeout(() => {
                notification.addClass('show');
            }, 100);
            
            setTimeout(() => {
                notification.removeClass('show');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        },
        
        // Initialize Supabase realtime subscriptions
        initSupabaseRealtime: function() {
            // This would connect to Supabase realtime for live updates
            // For now, we're using polling instead
            console.log('📡 Realtime updates via polling active');
        },
        
        // View reports
        viewReports: function() {
            window.open(aiDashboard.supabaseUrl + '/dashboard', '_blank');
        },
        
        // Manage products
        manageProducts: function() {
            window.location.href = '/wp-admin/edit.php?post_type=product';
        },
        
        // Create campaign
        createCampaign: function() {
            AIDashboard.showNotification('Select a product to create a campaign', 'info');
            $('html, body').animate({
                scrollTop: $('#discovered-products').offset().top - 100
            }, 500);
        },
        
        // View campaign details
        viewCampaignDetails: function(campaignId) {
            window.open(aiDashboard.supabaseUrl + '/dashboard/campaigns/' + campaignId, '_blank');
        },
        
        // View ad
        viewAd: function(campaignId) {
            window.open('https://facebook.com/ads/manager/campaigns/' + campaignId, '_blank');
        },
        
        // Pause campaign
        pauseCampaign: function(campaignId) {
            if (!confirm('Pause this campaign?')) return;
            
            $.ajax({
                url: aiDashboard.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'pause_campaign',
                    campaign_id: campaignId,
                    nonce: aiDashboard.nonce
                },
                success: function(response) {
                    if (response.success) {
                        AIDashboard.showNotification('⏸️ Campaign paused', 'success');
                        AIDashboard.loadCampaigns();
                    }
                }
            });
        }
    };
    
    // Initialize when document is ready
    $(document).ready(function() {
        if ($('.ai-dashboard-header').length > 0) {
            AIDashboard.init();
        }
    });
    
    // Expose globally for onclick handlers
    window.AIDashboard = AIDashboard;
    
})(jQuery);

// Add notification styles
if (!document.getElementById('dashboard-notification-styles')) {
    const style = document.createElement('style');
    style.id = 'dashboard-notification-styles';
    style.textContent = `
        .dashboard-notification {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #667eea;
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 9999;
            font-weight: 600;
        }
        .dashboard-notification.show {
            transform: translateX(0);
        }
        .dashboard-notification.success {
            background: #10b981;
        }
        .dashboard-notification.error {
            background: #ef4444;
        }
        .dashboard-notification.info {
            background: #667eea;
        }
    `;
    document.head.appendChild(style);
}