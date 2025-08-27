<?php
/**
 * Supabase Dashboard Bridge
 * Connects WordPress dashboard to Supabase database and AI automation scripts
 */

// WordPress plugin header
/*
Plugin Name: AI Commerce Supabase Bridge
Description: Real-time connection between dashboard and Supabase database
Version: 1.0.0
*/

if (!defined('ABSPATH')) exit;

class AICommerceSupabaseBridge {
    
    private $supabase_url;
    private $supabase_key;
    private $wp_ajax_actions = array();
    
    public function __construct() {
        // Load Supabase configuration
        $this->supabase_url = 'https://myjitqkgaayjxrhqjcbg.supabase.co';
        $this->supabase_key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im15aml0cWtnYWF5anhyaHFqY2JnIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc1MDU0MTIwNywiZXhwIjoyMDY2MTE3MjA3fQ.wx35lWT8HzOQyNXjDEXQSjs1YOPddS1_JWdT-6ZEMgk';
        
        // Initialize hooks
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('rest_api_init', array($this, 'register_api_endpoints'));
        
        // Register AJAX handlers
        add_action('wp_ajax_get_dashboard_stats', array($this, 'get_dashboard_stats'));
        add_action('wp_ajax_nopriv_get_dashboard_stats', array($this, 'get_dashboard_stats'));
        
        add_action('wp_ajax_run_product_research', array($this, 'run_product_research'));
        add_action('wp_ajax_get_performance_data', array($this, 'get_performance_data'));
        add_action('wp_ajax_get_campaigns', array($this, 'get_campaigns'));
        add_action('wp_ajax_scale_product', array($this, 'scale_product'));
        add_action('wp_ajax_create_campaign', array($this, 'create_campaign'));
    }
    
    public function init() {
        // Any initialization code
    }
    
    /**
     * Enqueue dashboard JavaScript
     */
    public function enqueue_scripts() {
        if (is_page() && get_the_title() == 'AI Dropshipping Dashboard') {
            wp_enqueue_script(
                'ai-dashboard-js',
                plugin_dir_url(__FILE__) . 'dashboard.js',
                array('jquery'),
                '1.0.0',
                true
            );
            
            // Pass data to JavaScript
            wp_localize_script('ai-dashboard-js', 'aiDashboard', array(
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'apiUrl' => home_url('/wp-json/ai-commerce/v1'),
                'supabaseUrl' => $this->supabase_url,
                'nonce' => wp_create_nonce('ai_dashboard_nonce')
            ));
        }
    }
    
    /**
     * Register REST API endpoints
     */
    public function register_api_endpoints() {
        // Dashboard stats endpoint
        register_rest_route('ai-commerce/v1', '/stats', array(
            'methods' => 'GET',
            'callback' => array($this, 'api_get_stats'),
            'permission_callback' => '__return_true'
        ));
        
        // Products endpoint
        register_rest_route('ai-commerce/v1', '/products', array(
            'methods' => 'GET',
            'callback' => array($this, 'api_get_products'),
            'permission_callback' => '__return_true'
        ));
        
        // Campaigns endpoint
        register_rest_route('ai-commerce/v1', '/campaigns', array(
            'methods' => 'GET',
            'callback' => array($this, 'api_get_campaigns'),
            'permission_callback' => '__return_true'
        ));
        
        // Automation trigger endpoint
        register_rest_route('ai-commerce/v1', '/automation/trigger', array(
            'methods' => 'POST',
            'callback' => array($this, 'api_trigger_automation'),
            'permission_callback' => '__return_true'
        ));
    }
    
    /**
     * Make Supabase API call
     */
    private function supabase_query($endpoint, $method = 'GET', $data = null) {
        $url = $this->supabase_url . '/rest/v1/' . $endpoint;
        
        $headers = array(
            'apikey' => $this->supabase_key,
            'Authorization' => 'Bearer ' . $this->supabase_key,
            'Content-Type' => 'application/json',
            'Prefer' => 'return=representation'
        );
        
        $args = array(
            'headers' => $headers,
            'method' => $method,
            'timeout' => 30
        );
        
        if ($data) {
            $args['body'] = json_encode($data);
        }
        
        $response = wp_remote_request($url, $args);
        
        if (is_wp_error($response)) {
            return array('error' => $response->get_error_message());
        }
        
        $body = wp_remote_retrieve_body($response);
        return json_decode($body, true);
    }
    
    /**
     * Get dashboard statistics from Supabase
     */
    public function api_get_stats() {
        // Get today's stats
        $today = date('Y-m-d');
        
        // Active products count
        $products = $this->supabase_query('products?status=eq.active&select=count');
        
        // Today's revenue from campaigns
        $revenue = $this->supabase_query("campaigns?select=current_revenue&created_at=gte.$today");
        
        // Average ROAS
        $campaigns = $this->supabase_query('campaigns?status=eq.active&select=current_roas');
        
        $total_revenue = 0;
        if (is_array($revenue)) {
            foreach ($revenue as $r) {
                $total_revenue += floatval($r['current_revenue']);
            }
        }
        
        $avg_roas = 0;
        if (is_array($campaigns) && count($campaigns) > 0) {
            $total_roas = array_sum(array_column($campaigns, 'current_roas'));
            $avg_roas = $total_roas / count($campaigns);
        }
        
        return array(
            'active_products' => is_array($products) ? count($products) : 0,
            'todays_revenue' => $total_revenue,
            'avg_roas' => round($avg_roas, 2)
        );
    }
    
    /**
     * Get products from Supabase
     */
    public function api_get_products() {
        $products = $this->supabase_query('products?order=created_at.desc&limit=10');
        
        if (is_array($products)) {
            return array(
                'success' => true,
                'products' => $products
            );
        }
        
        return array('error' => 'Failed to fetch products');
    }
    
    /**
     * Get campaigns from Supabase
     */
    public function api_get_campaigns() {
        $campaigns = $this->supabase_query('campaigns?order=created_at.desc&limit=10');
        
        if (is_array($campaigns)) {
            return array(
                'success' => true,
                'campaigns' => $campaigns
            );
        }
        
        return array('error' => 'Failed to fetch campaigns');
    }
    
    /**
     * Trigger AI automation script
     */
    public function api_trigger_automation($request) {
        $action = $request->get_param('action');
        
        // Path to your AI automation scripts
        $ai_scripts_path = '/Users/devadmin/WordPress/universal-wp-builder/ai-commerce-hub/';
        
        switch ($action) {
            case 'product_research':
                // Run product research script
                $command = "cd $ai_scripts_path && python3 product_researcher.py 2>&1";
                $output = shell_exec($command);
                
                // Log to Supabase
                $this->supabase_query('automation_logs', 'POST', array(
                    'action' => 'product_research',
                    'output' => $output,
                    'status' => 'completed',
                    'timestamp' => date('c')
                ));
                
                return array(
                    'success' => true,
                    'message' => 'Product research started',
                    'output' => $output
                );
                break;
                
            case 'create_campaign':
                $product_id = $request->get_param('product_id');
                
                // Run campaign creation script
                $command = "cd $ai_scripts_path && python3 ad_campaign_manager.py create $product_id 2>&1";
                $output = shell_exec($command);
                
                return array(
                    'success' => true,
                    'message' => 'Campaign creation started',
                    'output' => $output
                );
                break;
                
            default:
                return array('error' => 'Unknown automation action');
        }
    }
    
    /**
     * AJAX handler for dashboard stats
     */
    public function get_dashboard_stats() {
        $stats = $this->api_get_stats();
        wp_send_json($stats);
    }
    
    /**
     * AJAX handler for product research
     */
    public function run_product_research() {
        $result = $this->api_trigger_automation(new WP_REST_Request('POST', '', array(
            'action' => 'product_research'
        )));
        wp_send_json($result);
    }
    
    /**
     * AJAX handler for performance data
     */
    public function get_performance_data() {
        $filter = $_POST['filter'] ?? 'all';
        
        // Query campaigns based on filter
        $query = 'campaigns?select=*';
        if ($filter == 'winners') {
            $query .= '&current_roas=gte.2.0';
        } elseif ($filter == 'losers') {
            $query .= '&current_roas=lt.0.5';
        } elseif ($filter == 'testing') {
            $query .= '&status=eq.testing';
        }
        
        $campaigns = $this->supabase_query($query);
        wp_send_json(array(
            'success' => true,
            'campaigns' => $campaigns
        ));
    }
    
    /**
     * AJAX handler for getting campaigns
     */
    public function get_campaigns() {
        $campaigns = $this->api_get_campaigns();
        wp_send_json($campaigns);
    }
    
    /**
     * AJAX handler for scaling product
     */
    public function scale_product() {
        $campaign_id = $_POST['campaign_id'] ?? 0;
        
        if (!$campaign_id) {
            wp_send_json_error('Campaign ID required');
            return;
        }
        
        // Update campaign in Supabase
        $result = $this->supabase_query("campaigns?id=eq.$campaign_id", 'PATCH', array(
            'status' => 'scaling',
            'current_budget' => 100, // Increase budget
            'scaled_at' => date('c'),
            'scale_reason' => 'Manual scale via dashboard'
        ));
        
        wp_send_json(array(
            'success' => true,
            'message' => 'Product scaled successfully'
        ));
    }
    
    /**
     * AJAX handler for creating campaign
     */
    public function create_campaign() {
        $product_id = $_POST['product_id'] ?? 0;
        
        if (!$product_id) {
            wp_send_json_error('Product ID required');
            return;
        }
        
        $result = $this->api_trigger_automation(new WP_REST_Request('POST', '', array(
            'action' => 'create_campaign',
            'product_id' => $product_id
        )));
        
        wp_send_json($result);
    }
}

// Initialize the plugin
new AICommerceSupabaseBridge();
?>