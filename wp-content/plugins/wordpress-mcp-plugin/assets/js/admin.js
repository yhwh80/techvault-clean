/**
 * Claude WordPress MCP Plugin - Admin JavaScript
 * Handles admin panel interactions and AJAX requests
 */

(function($) {
    'use strict';

    var ClaudeMCPAdmin = {
        
        init: function() {
            this.bindEvents();
            this.initComponents();
        },
        
        bindEvents: function() {
            // API Key Generation
            $('#generate-api-key').on('click', this.generateApiKey);
            
            // Test API Connection
            $('#test-api-connection').on('click', this.testApiConnection);
            
            // Save Settings
            $('#claude-mcp-settings-form').on('submit', this.saveSettings);
            
            // Clear Logs
            $('#clear-logs').on('click', this.clearLogs);
            
            // Block IP
            $('#block-ip-form').on('submit', this.blockIp);
            
            // Unblock IP
            $(document).on('click', '.unblock-ip', this.unblockIp);
            
            // Refresh logs
            $('#refresh-logs').on('click', this.refreshLogs);
            
            // Test Elementor Integration
            $('#test-elementor').on('click', this.testElementorIntegration);
            
            // Test WooCommerce Integration
            $('#test-woocommerce').on('click', this.testWooCommerceIntegration);
        },
        
        initComponents: function() {
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
            
            // Initialize tabs
            $('.nav-tab').on('click', function(e) {
                e.preventDefault();
                var target = $(this).attr('href');
                
                $('.nav-tab').removeClass('nav-tab-active');
                $(this).addClass('nav-tab-active');
                
                $('.tab-content').hide();
                $(target).show();
            });
            
            // Auto-refresh logs every 30 seconds
            if ($('#claude-mcp-logs').length) {
                setInterval(this.refreshLogs, 30000);
            }
        },
        
        generateApiKey: function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var originalText = $button.text();
            
            $button.text('Generating...').prop('disabled', true);
            
            $.ajax({
                url: claudeMcpAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'claude_mcp_generate_api_key',
                    nonce: claudeMcpAdmin.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $('#claude-mcp-api-key').val(response.data.api_key);
                        ClaudeMCPAdmin.showNotice('API key generated successfully!', 'success');
                    } else {
                        ClaudeMCPAdmin.showNotice('Failed to generate API key: ' + response.data, 'error');
                    }
                },
                error: function() {
                    ClaudeMCPAdmin.showNotice('An error occurred while generating the API key.', 'error');
                },
                complete: function() {
                    $button.text(originalText).prop('disabled', false);
                }
            });
        },
        
        testApiConnection: function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var originalText = $button.text();
            var apiKey = $('#claude-mcp-api-key').val();
            
            if (!apiKey) {
                ClaudeMCPAdmin.showNotice('Please enter an API key first.', 'error');
                return;
            }
            
            $button.text('Testing...').prop('disabled', true);
            
            $.ajax({
                url: claudeMcpAdmin.restUrl + 'claude-wp-mcp/v1/site-info',
                type: 'GET',
                headers: {
                    'X-Claude-API-Key': apiKey
                },
                success: function(response) {
                    if (response.site_name) {
                        ClaudeMCPAdmin.showNotice('API connection successful!', 'success');
                        $('#connection-status').html('<span class="status-indicator success"></span> Connected');
                    } else {
                        ClaudeMCPAdmin.showNotice('API connection failed.', 'error');
                        $('#connection-status').html('<span class="status-indicator error"></span> Disconnected');
                    }
                },
                error: function(xhr) {
                    var errorMsg = 'API connection failed';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg += ': ' + xhr.responseJSON.message;
                    }
                    ClaudeMCPAdmin.showNotice(errorMsg, 'error');
                    $('#connection-status').html('<span class="status-indicator error"></span> Error');
                },
                complete: function() {
                    $button.text(originalText).prop('disabled', false);
                }
            });
        },
        
        saveSettings: function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $submitButton = $form.find('input[type="submit"]');
            var originalText = $submitButton.val();
            
            $submitButton.val('Saving...').prop('disabled', true);
            
            var formData = $form.serializeArray();
            var data = {
                action: 'claude_mcp_save_settings',
                nonce: claudeMcpAdmin.nonce
            };
            
            // Convert form data to object
            $.each(formData, function(i, field) {
                if (field.name.indexOf('[]') !== -1) {
                    var name = field.name.replace('[]', '');
                    if (!data[name]) {
                        data[name] = [];
                    }
                    data[name].push(field.value);
                } else {
                    data[field.name] = field.value;
                }
            });
            
            $.ajax({
                url: claudeMcpAdmin.ajaxUrl,
                type: 'POST',
                data: data,
                success: function(response) {
                    if (response.success) {
                        ClaudeMCPAdmin.showNotice('Settings saved successfully!', 'success');
                    } else {
                        ClaudeMCPAdmin.showNotice('Failed to save settings: ' + response.data, 'error');
                    }
                },
                error: function() {
                    ClaudeMCPAdmin.showNotice('An error occurred while saving settings.', 'error');
                },
                complete: function() {
                    $submitButton.val(originalText).prop('disabled', false);
                }
            });
        },
        
        clearLogs: function(e) {
            e.preventDefault();
            
            if (!confirm('Are you sure you want to clear all logs?')) {
                return;
            }
            
            var $button = $(this);
            var originalText = $button.text();
            
            $button.text('Clearing...').prop('disabled', true);
            
            $.ajax({
                url: claudeMcpAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'claude_mcp_clear_logs',
                    nonce: claudeMcpAdmin.nonce
                },
                success: function(response) {
                    if (response.success) {
                        ClaudeMCPAdmin.showNotice('Logs cleared successfully!', 'success');
                        ClaudeMCPAdmin.refreshLogs();
                    } else {
                        ClaudeMCPAdmin.showNotice('Failed to clear logs: ' + response.data, 'error');
                    }
                },
                error: function() {
                    ClaudeMCPAdmin.showNotice('An error occurred while clearing logs.', 'error');
                },
                complete: function() {
                    $button.text(originalText).prop('disabled', false);
                }
            });
        },
        
        blockIp: function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var ipAddress = $form.find('#ip-address').val();
            var reason = $form.find('#block-reason').val();
            var duration = $form.find('#block-duration').val();
            
            if (!ipAddress) {
                ClaudeMCPAdmin.showNotice('Please enter an IP address.', 'error');
                return;
            }
            
            $.ajax({
                url: claudeMcpAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'claude_mcp_block_ip',
                    nonce: claudeMcpAdmin.nonce,
                    ip_address: ipAddress,
                    reason: reason,
                    duration: duration
                },
                success: function(response) {
                    if (response.success) {
                        ClaudeMCPAdmin.showNotice('IP address blocked successfully!', 'success');
                        $form[0].reset();
                        ClaudeMCPAdmin.refreshBlockedIps();
                    } else {
                        ClaudeMCPAdmin.showNotice('Failed to block IP: ' + response.data, 'error');
                    }
                },
                error: function() {
                    ClaudeMCPAdmin.showNotice('An error occurred while blocking IP.', 'error');
                }
            });
        },
        
        unblockIp: function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var ipAddress = $button.data('ip');
            
            if (!confirm('Are you sure you want to unblock this IP address?')) {
                return;
            }
            
            $button.text('Unblocking...').prop('disabled', true);
            
            $.ajax({
                url: claudeMcpAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'claude_mcp_unblock_ip',
                    nonce: claudeMcpAdmin.nonce,
                    ip_address: ipAddress
                },
                success: function(response) {
                    if (response.success) {
                        ClaudeMCPAdmin.showNotice('IP address unblocked successfully!', 'success');
                        $button.closest('tr').fadeOut();
                    } else {
                        ClaudeMCPAdmin.showNotice('Failed to unblock IP: ' + response.data, 'error');
                    }
                },
                error: function() {
                    ClaudeMCPAdmin.showNotice('An error occurred while unblocking IP.', 'error');
                },
                complete: function() {
                    $button.text('Unblock').prop('disabled', false);
                }
            });
        },
        
        refreshLogs: function() {
            var $logsTable = $('#logs-table-body');
            
            if (!$logsTable.length) {
                return;
            }
            
            $.ajax({
                url: claudeMcpAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'claude_mcp_get_logs',
                    nonce: claudeMcpAdmin.nonce,
                    limit: 50
                },
                success: function(response) {
                    if (response.success && response.data.logs) {
                        var html = '';
                        
                        $.each(response.data.logs, function(i, log) {
                            var statusClass = log.status === 'error' ? 'error' : 'success';
                            
                            html += '<tr class="log-entry-' + statusClass + '">';
                            html += '<td>' + log.timestamp + '</td>';
                            html += '<td>' + log.method + '</td>';
                            html += '<td>' + log.endpoint + '</td>';
                            html += '<td>' + log.ip_address + '</td>';
                            html += '<td><span class="status-' + log.status + '">' + log.status + '</span></td>';
                            html += '<td>' + (log.error_message || '-') + '</td>';
                            html += '</tr>';
                        });
                        
                        $logsTable.html(html);
                        
                        // Update stats
                        $('#total-requests').text(response.data.total || 0);
                    }
                }
            });
        },
        
        refreshBlockedIps: function() {
            var $blockedIpsTable = $('#blocked-ips-table-body');
            
            if (!$blockedIpsTable.length) {
                return;
            }
            
            $.ajax({
                url: claudeMcpAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'claude_mcp_get_blocked_ips',
                    nonce: claudeMcpAdmin.nonce
                },
                success: function(response) {
                    if (response.success && response.data.blocked_ips) {
                        var html = '';
                        
                        $.each(response.data.blocked_ips, function(i, block) {
                            var expiredClass = block.is_expired ? 'expired' : '';
                            
                            html += '<tr class="' + expiredClass + '">';
                            html += '<td>' + block.ip + '</td>';
                            html += '<td>' + block.blocked_at + '</td>';
                            html += '<td>' + block.expires_at + '</td>';
                            html += '<td>' + block.reason + '</td>';
                            html += '<td>';
                            
                            if (!block.is_expired) {
                                html += '<button class="button button-small unblock-ip" data-ip="' + block.ip + '">Unblock</button>';
                            } else {
                                html += '<span class="status-expired">Expired</span>';
                            }
                            
                            html += '</td>';
                            html += '</tr>';
                        });
                        
                        $blockedIpsTable.html(html);
                    }
                }
            });
        },
        
        testElementorIntegration: function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var originalText = $button.text();
            var apiKey = $('#claude-mcp-api-key').val();
            
            $button.text('Testing...').prop('disabled', true);
            
            $.ajax({
                url: claudeMcpAdmin.restUrl + 'claude-wp-mcp/v1/elementor/templates',
                type: 'GET',
                headers: {
                    'X-Claude-API-Key': apiKey
                },
                success: function(response) {
                    if (response.templates) {
                        ClaudeMCPAdmin.showNotice('Elementor integration is working! Found ' + response.templates.length + ' templates.', 'success');
                    } else {
                        ClaudeMCPAdmin.showNotice('Elementor integration test failed.', 'error');
                    }
                },
                error: function(xhr) {
                    var errorMsg = 'Elementor integration test failed';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg += ': ' + xhr.responseJSON.message;
                    }
                    ClaudeMCPAdmin.showNotice(errorMsg, 'error');
                },
                complete: function() {
                    $button.text(originalText).prop('disabled', false);
                }
            });
        },
        
        testWooCommerceIntegration: function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var originalText = $button.text();
            var apiKey = $('#claude-mcp-api-key').val();
            
            $button.text('Testing...').prop('disabled', true);
            
            $.ajax({
                url: claudeMcpAdmin.restUrl + 'claude-wp-mcp/v1/woocommerce/products',
                type: 'GET',
                headers: {
                    'X-Claude-API-Key': apiKey
                },
                success: function(response) {
                    if (response.products) {
                        ClaudeMCPAdmin.showNotice('WooCommerce integration is working! Found ' + response.products.length + ' products.', 'success');
                    } else {
                        ClaudeMCPAdmin.showNotice('WooCommerce integration test failed.', 'error');
                    }
                },
                error: function(xhr) {
                    var errorMsg = 'WooCommerce integration test failed';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg += ': ' + xhr.responseJSON.message;
                    }
                    ClaudeMCPAdmin.showNotice(errorMsg, 'error');
                },
                complete: function() {
                    $button.text(originalText).prop('disabled', false);
                }
            });
        },
        
        showNotice: function(message, type) {
            var noticeClass = 'notice-' + (type === 'error' ? 'error' : 'success');
            var notice = '<div class="notice ' + noticeClass + ' is-dismissible"><p>' + message + '</p></div>';
            
            // Remove existing notices
            $('.notice').remove();
            
            // Add new notice
            $('.wrap h1').after(notice);
            
            // Auto-dismiss after 5 seconds
            setTimeout(function() {
                $('.notice').fadeOut();
            }, 5000);
        }
    };
    
    // Initialize when document is ready
    $(document).ready(function() {
        ClaudeMCPAdmin.init();
    });

})(jQuery);