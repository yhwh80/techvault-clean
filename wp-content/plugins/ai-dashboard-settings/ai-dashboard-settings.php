<?php
/**
 * Plugin Name: AI Dashboard Settings
 * Description: Secure API key management for AI Dropshipping Dashboard
 * Version: 1.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Include the Supabase connector
require_once('supabase-connector.php');

class AIDashboardSettings {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'handle_form_submission'));
        add_action('wp_ajax_test_api_key', array($this, 'test_api_key'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_scripts'));
    }
    
    /**
     * Enqueue scripts and localize AJAX
     */
    public function enqueue_scripts($hook) {
        if ($hook != 'toplevel_page_ai-dashboard-settings') {
            return;
        }
        
        wp_enqueue_script('jquery');
        wp_localize_script('jquery', 'ai_dashboard_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ai_dashboard_nonce')
        ));
    }
    
    /**
     * Add admin menu item
     */
    public function add_admin_menu() {
        add_menu_page(
            'AI Dashboard Settings',
            'API Keys',
            'manage_options',
            'ai-dashboard-settings',
            array($this, 'admin_page'),
            'dashicons-admin-network',
            30
        );
    }
    
    /**
     * Handle form submission
     */
    public function handle_form_submission() {
        if (isset($_POST['save_api_keys']) && check_admin_referer('ai_dashboard_nonce')) {
            $supabase = get_supabase();
            $user_id = 1; // For single user setup
            $success_count = 0;
            $messages = [];
            
            // Services to save
            $services = [
                'cjdropshipping' => [
                    'key_field' => 'cj_api_key',
                    'secret_field' => 'cj_secret_key'
                ],
                'openai' => [
                    'key_field' => 'openai_api_key'
                ],
                'doba' => [
                    'key_field' => 'doba_api_key'
                ],
                'spocket' => [
                    'key_field' => 'spocket_api_key'
                ],
                'autods' => [
                    'key_field' => 'autods_api_key'
                ]
            ];
            
            foreach ($services as $service => $fields) {
                if (!empty($_POST[$fields['key_field']])) {
                    $api_key = sanitize_text_field($_POST[$fields['key_field']]);
                    $api_secret = isset($fields['secret_field']) && !empty($_POST[$fields['secret_field']]) 
                        ? sanitize_text_field($_POST[$fields['secret_field']]) 
                        : null;
                    
                    $result = $supabase->storeApiKey($user_id, $service, $api_key, $api_secret);
                    
                    if ($result) {
                        $success_count++;
                        $messages[] = ucfirst($service) . ' API key saved successfully';
                    } else {
                        $messages[] = 'Error saving ' . ucfirst($service) . ' API key';
                    }
                }
            }
            
            // Store messages for display
            set_transient('ai_dashboard_messages', $messages, 30);
            
            // Redirect to prevent resubmission
            wp_redirect(admin_url('admin.php?page=ai-dashboard-settings&updated=1'));
            exit;
        }
    }
    
    /**
     * AJAX handler for testing API keys
     */
    public function test_api_key() {
        if (!check_ajax_referer('ai_dashboard_nonce', 'nonce', false)) {
            wp_die('Security check failed');
        }
        
        $service = sanitize_text_field($_POST['service']);
        $api_key = sanitize_text_field($_POST['api_key']);
        $api_secret = !empty($_POST['api_secret']) ? sanitize_text_field($_POST['api_secret']) : null;
        
        $supabase = get_supabase();
        $result = $supabase->testApiKey($service, $api_key, $api_secret);
        
        wp_send_json($result);
    }
    
    /**
     * Admin page content
     */
    public function admin_page() {
        $supabase = get_supabase();
        $user_id = 1;
        
        // Get existing API keys
        $existing_keys = $supabase->getUserApiKeys($user_id);
        
        // Get messages
        $messages = get_transient('ai_dashboard_messages');
        if ($messages) {
            delete_transient('ai_dashboard_messages');
        }
        
        ?>
        <div class="wrap">
            <h1>🔑 AI Dashboard API Settings</h1>
            
            <?php if ($messages): ?>
                <div class="notice notice-success is-dismissible">
                    <?php foreach ($messages as $message): ?>
                        <p><?php echo esc_html($message); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <div class="ai-dashboard-settings">
                <div class="postbox" style="margin-top: 20px;">
                    <div class="postbox-header">
                        <h2>🇬🇧 UK Dropshipping API Configuration</h2>
                    </div>
                    <div class="inside">
                        <p><strong>Secure Setup:</strong> Your API keys are encrypted before storage in Supabase. Enter your keys below to activate your dropshipping tools.</p>
                        
                        <form method="post" action="" id="api-keys-form">
                            <?php wp_nonce_field('ai_dashboard_nonce'); ?>
                            
                            <table class="form-table">
                                <!-- CJDropshipping -->
                                <tr>
                                    <th scope="row">
                                        <label for="cj_api_key">🏭 CJDropshipping</label>
                                        <p class="description">Free tier • UK warehouse</p>
                                    </th>
                                    <td>
                                        <input type="password" name="cj_api_key" id="cj_api_key" 
                                               class="regular-text" 
                                               placeholder="Enter CJ API key"
                                               value="<?php echo isset($existing_keys['cjdropshipping']) ? '••••••••••••••••' : ''; ?>">
                                        <br><br>
                                        <input type="password" name="cj_secret_key" id="cj_secret_key" 
                                               class="regular-text" 
                                               placeholder="Enter CJ secret key (optional)"
                                               value="<?php echo isset($existing_keys['cjdropshipping']) && $existing_keys['cjdropshipping']['api_secret'] ? '••••••••••••••••' : ''; ?>">
                                        <button type="button" class="button test-api-key" data-service="cjdropshipping">Test Connection</button>
                                        <span class="api-status" id="cjdropshipping-status">
                                            <?php echo isset($existing_keys['cjdropshipping']) ? '<span style="color: green;">✅ Configured</span>' : '<span style="color: orange;">⚠️ Not set</span>'; ?>
                                        </span>
                                    </td>
                                </tr>
                                
                                <!-- OpenAI -->
                                <tr>
                                    <th scope="row">
                                        <label for="openai_api_key">🤖 OpenAI (ChatGPT)</label>
                                        <p class="description">£16/month • Content generation</p>
                                    </th>
                                    <td>
                                        <input type="password" name="openai_api_key" id="openai_api_key" 
                                               class="regular-text" 
                                               placeholder="sk-..."
                                               value="<?php echo isset($existing_keys['openai']) ? '••••••••••••••••' : ''; ?>">
                                        <button type="button" class="button test-api-key" data-service="openai">Test Connection</button>
                                        <span class="api-status" id="openai-status">
                                            <?php echo isset($existing_keys['openai']) ? '<span style="color: green;">✅ Configured</span>' : '<span style="color: orange;">⚠️ Not set</span>'; ?>
                                        </span>
                                        <p class="description">Get your key from <a href="https://platform.openai.com/api-keys" target="_blank">OpenAI Platform</a></p>
                                    </td>
                                </tr>
                                
                                <!-- Doba AI -->
                                <tr>
                                    <th scope="row">
                                        <label for="doba_api_key">🇺🇸 Doba AI</label>
                                        <p class="description">£19.99/month • US inventory</p>
                                    </th>
                                    <td>
                                        <input type="password" name="doba_api_key" id="doba_api_key" 
                                               class="regular-text" 
                                               placeholder="Enter Doba API key"
                                               value="<?php echo isset($existing_keys['doba']) ? '••••••••••••••••' : ''; ?>">
                                        <button type="button" class="button test-api-key" data-service="doba">Test Connection</button>
                                        <span class="api-status" id="doba-status">
                                            <?php echo isset($existing_keys['doba']) ? '<span style="color: green;">✅ Configured</span>' : '<span style="color: orange;">⚠️ Not set</span>'; ?>
                                        </span>
                                        <p class="description">Start with <a href="https://doba.com" target="_blank">14-day trial for £0.79</a></p>
                                    </td>
                                </tr>
                                
                                <!-- Spocket -->
                                <tr>
                                    <th scope="row">
                                        <label for="spocket_api_key">🇪🇺 Spocket</label>
                                        <p class="description">£31.99/month • EU suppliers</p>
                                    </th>
                                    <td>
                                        <input type="password" name="spocket_api_key" id="spocket_api_key" 
                                               class="regular-text" 
                                               placeholder="Enter Spocket API key"
                                               value="<?php echo isset($existing_keys['spocket']) ? '••••••••••••••••' : ''; ?>">
                                        <button type="button" class="button test-api-key" data-service="spocket">Test Connection</button>
                                        <span class="api-status" id="spocket-status">
                                            <?php echo isset($existing_keys['spocket']) ? '<span style="color: green;">✅ Configured</span>' : '<span style="color: orange;">⚠️ Not set</span>'; ?>
                                        </span>
                                        <p class="description">Start with <a href="https://spocket.co" target="_blank">14-day free trial</a></p>
                                    </td>
                                </tr>
                                
                                <!-- AutoDS -->
                                <tr>
                                    <th scope="row">
                                        <label for="autods_api_key">⚡ AutoDS</label>
                                        <p class="description">£6.32/month • Automation</p>
                                    </th>
                                    <td>
                                        <input type="password" name="autods_api_key" id="autods_api_key" 
                                               class="regular-text" 
                                               placeholder="Enter AutoDS API key"
                                               value="<?php echo isset($existing_keys['autods']) ? '••••••••••••••••' : ''; ?>">
                                        <button type="button" class="button test-api-key" data-service="autods">Test Connection</button>
                                        <span class="api-status" id="autods-status">
                                            <?php echo isset($existing_keys['autods']) ? '<span style="color: green;">✅ Configured</span>' : '<span style="color: orange;">⚠️ Not set</span>'; ?>
                                        </span>
                                        <p class="description">Start with <a href="https://autods.com" target="_blank">30-day trial for £1</a></p>
                                    </td>
                                </tr>
                            </table>
                            
                            <div style="margin-top: 30px; padding: 20px; background: #f0f0f1; border-radius: 5px;">
                                <h3>💰 Current Monthly Cost</h3>
                                <p><strong>Active Tools:</strong> 
                                    <?php 
                                    $active_count = count($existing_keys);
                                    echo $active_count . ' of 5 configured';
                                    ?>
                                </p>
                                <p><strong>Estimated Cost:</strong> £0 - £58/month (depending on which tools you activate)</p>
                                <p><em>You only pay for the tools you actually use. Start with free trials!</em></p>
                            </div>
                            
                            <p class="submit">
                                <input type="submit" name="save_api_keys" class="button-primary" value="🔒 Save Encrypted Keys">
                                <a href="<?php echo admin_url('admin.php?page=ai-dashboard-settings'); ?>" class="button">🔄 Refresh Status</a>
                                <a href="<?php echo home_url('/dashboard/'); ?>" class="button" target="_blank">📊 View Dashboard</a>
                            </p>
                        </form>
                    </div>
                </div>
                
                <div class="postbox" style="margin-top: 20px;">
                    <div class="postbox-header">
                        <h2>🔒 Security Information</h2>
                    </div>
                    <div class="inside">
                        <ul>
                            <li>✅ All API keys are encrypted using AES-256 before storage</li>
                            <li>✅ Keys are stored securely in your Supabase database</li>
                            <li>✅ No keys are stored in WordPress files or logs</li>
                            <li>✅ Each service has connection testing to verify keys work</li>
                            <li>✅ You can update or remove keys at any time</li>
                        </ul>
                        <p><strong>Database:</strong> <?php echo esc_html($supabase->url); ?></p>
                        <p><em>Your API keys never leave your secure environment.</em></p>
                    </div>
                </div>
            </div>
        </div>
        
        <style>
        .ai-dashboard-settings .form-table th {
            width: 200px;
            padding: 20px 10px;
            vertical-align: top;
        }
        .ai-dashboard-settings .form-table td {
            padding: 20px 10px;
        }
        .test-api-key {
            margin-left: 10px;
            vertical-align: top;
        }
        .api-status {
            margin-left: 10px;
            font-weight: bold;
        }
        .ai-dashboard-settings input[type="password"] {
            font-family: monospace;
        }
        </style>
        
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            // Test API key functionality
            $('.test-api-key').click(function() {
                var button = $(this);
                var service = button.data('service');
                var keyField = service === 'cjdropshipping' ? '#cj_api_key' : '#' + service + '_api_key';
                var secretField = service === 'cjdropshipping' ? '#cj_secret_key' : null;
                var statusField = '#' + service + '-status';
                
                var apiKey = $(keyField).val();
                if (!apiKey || apiKey === '••••••••••••••••') {
                    alert('Please enter an API key first');
                    return;
                }
                
                var apiSecret = secretField ? $(secretField).val() : '';
                if (apiSecret === '••••••••••••••••') {
                    apiSecret = '';
                }
                
                button.prop('disabled', true).text('Testing...');
                $(statusField).html('<span style="color: orange;">🔄 Testing...</span>');
                
                $.post(ai_dashboard_ajax.ajax_url, {
                    action: 'test_api_key',
                    service: service,
                    api_key: apiKey,
                    api_secret: apiSecret,
                    nonce: ai_dashboard_ajax.nonce
                }, function(response) {
                    button.prop('disabled', false).text('Test Connection');
                    
                    if (response.success) {
                        $(statusField).html('<span style="color: green;">✅ ' + response.message + '</span>');
                    } else {
                        $(statusField).html('<span style="color: red;">❌ ' + response.message + '</span>');
                    }
                }).fail(function() {
                    button.prop('disabled', false).text('Test Connection');
                    $(statusField).html('<span style="color: red;">❌ Test failed</span>');
                });
            });
            
            // Show/hide password functionality
            $('input[type="password"]').after('<button type="button" class="button show-password" style="margin-left: 5px;">👁️</button>');
            
            $('.show-password').click(function() {
                var input = $(this).prev('input');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    $(this).text('🙈');
                } else {
                    input.attr('type', 'password');
                    $(this).text('👁️');
                }
            });
        });
        </script>
        <?php
    }
}

// Initialize the plugin
new AIDashboardSettings();
?>