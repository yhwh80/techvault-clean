<?php
/**
 * Plugin Name: Claude WordPress MCP Bridge
 * Plugin URI: https://github.com/universal-wp-builder/claude-wp-mcp
 * Description: MCP server bridge that gives Claude direct access to WordPress, Elementor, and WooCommerce functionality
 * Version: 1.0.0
 * Author: Universal App Builder
 * License: GPL v2 or later
 * Requires at least: 6.0
 * Tested up to: 6.4
 * Requires PHP: 8.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('CLAUDE_WP_MCP_VERSION', '1.0.0');
define('CLAUDE_WP_MCP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CLAUDE_WP_MCP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CLAUDE_WP_MCP_API_NAMESPACE', 'claude-wp-mcp/v1');

class ClaudeWPMCP {
    
    private static $instance = null;
    
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new ClaudeWPMCP();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('init', array($this, 'init'));
        add_action('rest_api_init', array($this, 'register_rest_routes'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        
        // Activation and deactivation hooks
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    public function init() {
        // Initialize plugin functionality
        $this->load_dependencies();
        $this->setup_capabilities();
    }
    
    private function load_dependencies() {
        // Load required files
        require_once CLAUDE_WP_MCP_PLUGIN_DIR . 'includes/class-elementor-bridge.php';
        require_once CLAUDE_WP_MCP_PLUGIN_DIR . 'includes/class-woocommerce-bridge.php';
        require_once CLAUDE_WP_MCP_PLUGIN_DIR . 'includes/class-content-manager.php';
        require_once CLAUDE_WP_MCP_PLUGIN_DIR . 'includes/class-template-manager.php';
        require_once CLAUDE_WP_MCP_PLUGIN_DIR . 'includes/class-security-manager.php';
    }
    
    private function setup_capabilities() {
        // Add custom capabilities for Claude MCP access
        $role = get_role('administrator');
        if ($role) {
            $role->add_cap('claude_mcp_access');
            $role->add_cap('claude_mcp_elementor_control');
            $role->add_cap('claude_mcp_woocommerce_control');
        }
    }
    
    public function register_rest_routes() {
        // WordPress Core Routes
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/site-info', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_site_info'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/pages', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_pages'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/pages', array(
            'methods' => 'POST',
            'callback' => array($this, 'create_page'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/pages/(?P<id>\d+)', array(
            'methods' => 'PUT',
            'callback' => array($this, 'update_page'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        // Elementor Routes
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/elementor/templates', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_elementor_templates'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/elementor/import-template', array(
            'methods' => 'POST',
            'callback' => array($this, 'import_elementor_template'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/elementor/page-content/(?P<id>\d+)', array(
            'methods' => 'PUT',
            'callback' => array($this, 'update_elementor_content'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        // WooCommerce Routes
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/woocommerce/products', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_wc_products'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/woocommerce/products', array(
            'methods' => 'POST',
            'callback' => array($this, 'create_wc_product'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/woocommerce/categories', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_wc_categories'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        // Media Routes
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/media/upload', array(
            'methods' => 'POST',
            'callback' => array($this, 'upload_media'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        // Plugin Management Routes
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/plugins', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_plugins'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/plugins/activate', array(
            'methods' => 'POST',
            'callback' => array($this, 'activate_plugin'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        // Theme Routes
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/themes', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_themes'),
            'permission_callback' => array($this, 'check_permissions')
        ));
        
        register_rest_route(CLAUDE_WP_MCP_API_NAMESPACE, '/themes/switch', array(
            'methods' => 'POST',
            'callback' => array($this, 'switch_theme'),
            'permission_callback' => array($this, 'check_permissions')
        ));
    }
    
    public function check_permissions() {
        // Check if user has Claude MCP access capability
        return current_user_can('claude_mcp_access');
    }
    
    // Site Information
    public function get_site_info($request) {
        return new WP_REST_Response(array(
            'site_name' => get_bloginfo('name'),
            'site_url' => get_site_url(),
            'admin_email' => get_bloginfo('admin_email'),
            'wordpress_version' => get_bloginfo('version'),
            'active_theme' => wp_get_theme()->get('Name'),
            'active_plugins' => get_option('active_plugins'),
            'elementor_active' => is_plugin_active('elementor/elementor.php'),
            'woocommerce_active' => is_plugin_active('woocommerce/woocommerce.php'),
            'total_pages' => wp_count_posts('page')->publish,
            'total_products' => wp_count_posts('product')->publish ?? 0
        ), 200);
    }
    
    // Pages Management
    public function get_pages($request) {
        $pages = get_pages(array(
            'post_status' => 'publish,draft'
        ));
        
        $formatted_pages = array();
        foreach ($pages as $page) {
            $formatted_pages[] = array(
                'id' => $page->ID,
                'title' => $page->post_title,
                'slug' => $page->post_name,
                'status' => $page->post_status,
                'url' => get_permalink($page->ID),
                'edit_url' => get_edit_post_link($page->ID),
                'elementor_data' => get_post_meta($page->ID, '_elementor_data', true)
            );
        }
        
        return new WP_REST_Response($formatted_pages, 200);
    }
    
    public function create_page($request) {
        $params = $request->get_json_params();
        
        $page_data = array(
            'post_title' => sanitize_text_field($params['title']),
            'post_content' => wp_kses_post($params['content'] ?? ''),
            'post_status' => sanitize_text_field($params['status'] ?? 'draft'),
            'post_type' => 'page'
        );
        
        $page_id = wp_insert_post($page_data);
        
        if (is_wp_error($page_id)) {
            return new WP_REST_Response(array('error' => $page_id->get_error_message()), 400);
        }
        
        // If Elementor data provided, save it
        if (isset($params['elementor_data'])) {
            update_post_meta($page_id, '_elementor_data', $params['elementor_data']);
            update_post_meta($page_id, '_elementor_edit_mode', 'builder');
        }
        
        return new WP_REST_Response(array(
            'id' => $page_id,
            'title' => get_the_title($page_id),
            'url' => get_permalink($page_id),
            'edit_url' => get_edit_post_link($page_id)
        ), 201);
    }
    
    public function update_page($request) {
        $page_id = $request->get_param('id');
        $params = $request->get_json_params();
        
        $page_data = array(
            'ID' => $page_id
        );
        
        if (isset($params['title'])) {
            $page_data['post_title'] = sanitize_text_field($params['title']);
        }
        
        if (isset($params['content'])) {
            $page_data['post_content'] = wp_kses_post($params['content']);
        }
        
        if (isset($params['status'])) {
            $page_data['post_status'] = sanitize_text_field($params['status']);
        }
        
        $result = wp_update_post($page_data);
        
        if (is_wp_error($result)) {
            return new WP_REST_Response(array('error' => $result->get_error_message()), 400);
        }
        
        // Update Elementor data if provided
        if (isset($params['elementor_data'])) {
            update_post_meta($page_id, '_elementor_data', $params['elementor_data']);
        }
        
        return new WP_REST_Response(array('success' => true, 'id' => $page_id), 200);
    }
    
    // Elementor Integration
    public function get_elementor_templates($request) {
        if (!is_plugin_active('elementor/elementor.php')) {
            return new WP_REST_Response(array('error' => 'Elementor not active'), 400);
        }
        
        // Get Elementor templates
        $templates = get_posts(array(
            'post_type' => 'elementor_library',
            'numberposts' => -1,
            'post_status' => 'publish'
        ));
        
        $formatted_templates = array();
        foreach ($templates as $template) {
            $template_type = get_post_meta($template->ID, '_elementor_template_type', true);
            $formatted_templates[] = array(
                'id' => $template->ID,
                'title' => $template->post_title,
                'type' => $template_type,
                'url' => get_permalink($template->ID),
                'thumbnail' => get_the_post_thumbnail_url($template->ID, 'medium')
            );
        }
        
        return new WP_REST_Response($formatted_templates, 200);
    }
    
    public function import_elementor_template($request) {
        $params = $request->get_json_params();
        $template_id = $params['template_id'];
        $page_id = $params['page_id'];
        
        if (!is_plugin_active('elementor/elementor.php')) {
            return new WP_REST_Response(array('error' => 'Elementor not active'), 400);
        }
        
        // Get template data
        $template_data = get_post_meta($template_id, '_elementor_data', true);
        
        if (empty($template_data)) {
            return new WP_REST_Response(array('error' => 'Template data not found'), 404);
        }
        
        // Apply template to page
        update_post_meta($page_id, '_elementor_data', $template_data);
        update_post_meta($page_id, '_elementor_edit_mode', 'builder');
        
        // Clear Elementor cache
        if (class_exists('\Elementor\Plugin')) {
            \Elementor\Plugin::$instance->files_manager->clear_cache();
        }
        
        return new WP_REST_Response(array(
            'success' => true,
            'message' => 'Template imported successfully',
            'page_url' => get_permalink($page_id)
        ), 200);
    }
    
    public function update_elementor_content($request) {
        $page_id = $request->get_param('id');
        $params = $request->get_json_params();
        
        if (!isset($params['elementor_data'])) {
            return new WP_REST_Response(array('error' => 'Elementor data required'), 400);
        }
        
        update_post_meta($page_id, '_elementor_data', $params['elementor_data']);
        update_post_meta($page_id, '_elementor_edit_mode', 'builder');
        
        // Clear cache
        if (class_exists('\Elementor\Plugin')) {
            \Elementor\Plugin::$instance->files_manager->clear_cache();
        }
        
        return new WP_REST_Response(array('success' => true), 200);
    }
    
    // WooCommerce Integration
    public function get_wc_products($request) {
        if (!is_plugin_active('woocommerce/woocommerce.php')) {
            return new WP_REST_Response(array('error' => 'WooCommerce not active'), 400);
        }
        
        $products = wc_get_products(array(
            'limit' => -1,
            'status' => 'publish'
        ));
        
        $formatted_products = array();
        foreach ($products as $product) {
            $formatted_products[] = array(
                'id' => $product->get_id(),
                'name' => $product->get_name(),
                'price' => $product->get_price(),
                'regular_price' => $product->get_regular_price(),
                'sale_price' => $product->get_sale_price(),
                'sku' => $product->get_sku(),
                'stock_status' => $product->get_stock_status(),
                'image_url' => wp_get_attachment_image_url($product->get_image_id(), 'full'),
                'categories' => wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'names')),
                'url' => get_permalink($product->get_id())
            );
        }
        
        return new WP_REST_Response($formatted_products, 200);
    }
    
    public function create_wc_product($request) {
        if (!is_plugin_active('woocommerce/woocommerce.php')) {
            return new WP_REST_Response(array('error' => 'WooCommerce not active'), 400);
        }
        
        $params = $request->get_json_params();
        
        $product = new WC_Product_Simple();
        $product->set_name(sanitize_text_field($params['name']));
        $product->set_description(wp_kses_post($params['description'] ?? ''));
        $product->set_short_description(wp_kses_post($params['short_description'] ?? ''));
        $product->set_price($params['price'] ?? 0);
        $product->set_regular_price($params['regular_price'] ?? $params['price'] ?? 0);
        
        if (isset($params['sale_price'])) {
            $product->set_sale_price($params['sale_price']);
        }
        
        if (isset($params['sku'])) {
            $product->set_sku(sanitize_text_field($params['sku']));
        }
        
        $product->set_catalog_visibility('visible');
        $product->set_status('publish');
        
        $product_id = $product->save();
        
        // Set categories if provided
        if (isset($params['categories'])) {
            wp_set_object_terms($product_id, $params['categories'], 'product_cat');
        }
        
        // Set image if provided
        if (isset($params['image_id'])) {
            $product->set_image_id($params['image_id']);
            $product->save();
        }
        
        return new WP_REST_Response(array(
            'id' => $product_id,
            'name' => $product->get_name(),
            'url' => get_permalink($product_id)
        ), 201);
    }
    
    public function get_wc_categories($request) {
        if (!is_plugin_active('woocommerce/woocommerce.php')) {
            return new WP_REST_Response(array('error' => 'WooCommerce not active'), 400);
        }
        
        $categories = get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => false
        ));
        
        $formatted_categories = array();
        foreach ($categories as $category) {
            $formatted_categories[] = array(
                'id' => $category->term_id,
                'name' => $category->name,
                'slug' => $category->slug,
                'count' => $category->count,
                'image_url' => wp_get_attachment_image_url(get_term_meta($category->term_id, 'thumbnail_id', true), 'full')
            );
        }
        
        return new WP_REST_Response($formatted_categories, 200);
    }
    
    // Media Management
    public function upload_media($request) {
        $files = $request->get_file_params();
        
        if (empty($files['file'])) {
            return new WP_REST_Response(array('error' => 'No file provided'), 400);
        }
        
        $file = $files['file'];
        
        // Handle the upload
        $upload = wp_handle_upload($file, array('test_form' => false));
        
        if (isset($upload['error'])) {
            return new WP_REST_Response(array('error' => $upload['error']), 400);
        }
        
        // Create attachment
        $attachment = array(
            'post_mime_type' => $upload['type'],
            'post_title' => sanitize_file_name(pathinfo($upload['file'], PATHINFO_FILENAME)),
            'post_content' => '',
            'post_status' => 'inherit'
        );
        
        $attachment_id = wp_insert_attachment($attachment, $upload['file']);
        
        if (is_wp_error($attachment_id)) {
            return new WP_REST_Response(array('error' => $attachment_id->get_error_message()), 400);
        }
        
        // Generate metadata
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attachment_data = wp_generate_attachment_metadata($attachment_id, $upload['file']);
        wp_update_attachment_metadata($attachment_id, $attachment_data);
        
        return new WP_REST_Response(array(
            'id' => $attachment_id,
            'url' => wp_get_attachment_url($attachment_id),
            'title' => get_the_title($attachment_id)
        ), 201);
    }
    
    // Plugin Management
    public function get_plugins($request) {
        $all_plugins = get_plugins();
        $active_plugins = get_option('active_plugins', array());
        
        $formatted_plugins = array();
        foreach ($all_plugins as $plugin_path => $plugin_data) {
            $formatted_plugins[] = array(
                'path' => $plugin_path,
                'name' => $plugin_data['Name'],
                'version' => $plugin_data['Version'],
                'description' => $plugin_data['Description'],
                'author' => $plugin_data['Author'],
                'active' => in_array($plugin_path, $active_plugins)
            );
        }
        
        return new WP_REST_Response($formatted_plugins, 200);
    }
    
    public function activate_plugin($request) {
        $params = $request->get_json_params();
        $plugin_path = sanitize_text_field($params['plugin_path']);
        
        $result = activate_plugin($plugin_path);
        
        if (is_wp_error($result)) {
            return new WP_REST_Response(array('error' => $result->get_error_message()), 400);
        }
        
        return new WP_REST_Response(array('success' => true, 'message' => 'Plugin activated'), 200);
    }
    
    // Theme Management
    public function get_themes($request) {
        $all_themes = wp_get_themes();
        $current_theme = get_stylesheet();
        
        $formatted_themes = array();
        foreach ($all_themes as $theme_slug => $theme_data) {
            $formatted_themes[] = array(
                'slug' => $theme_slug,
                'name' => $theme_data->get('Name'),
                'version' => $theme_data->get('Version'),
                'description' => $theme_data->get('Description'),
                'author' => $theme_data->get('Author'),
                'screenshot' => $theme_data->get_screenshot(),
                'active' => $theme_slug === $current_theme
            );
        }
        
        return new WP_REST_Response($formatted_themes, 200);
    }
    
    public function switch_theme($request) {
        $params = $request->get_json_params();
        $theme_slug = sanitize_text_field($params['theme_slug']);
        
        $theme = wp_get_theme($theme_slug);
        if (!$theme->exists()) {
            return new WP_REST_Response(array('error' => 'Theme does not exist'), 404);
        }
        
        switch_theme($theme_slug);
        
        return new WP_REST_Response(array(
            'success' => true,
            'message' => 'Theme switched successfully',
            'active_theme' => $theme->get('Name')
        ), 200);
    }
    
    public function enqueue_scripts() {
        wp_enqueue_script(
            'claude-wp-mcp-frontend',
            CLAUDE_WP_MCP_PLUGIN_URL . 'assets/js/frontend.js',
            array('jquery'),
            CLAUDE_WP_MCP_VERSION,
            true
        );
    }
    
    public function enqueue_admin_scripts($hook) {
        wp_enqueue_script(
            'claude-wp-mcp-admin',
            CLAUDE_WP_MCP_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            CLAUDE_WP_MCP_VERSION,
            true
        );
        
        wp_localize_script('claude-wp-mcp-admin', 'claude_wp_mcp_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'rest_url' => rest_url(CLAUDE_WP_MCP_API_NAMESPACE),
            'nonce' => wp_create_nonce('wp_rest')
        ));
    }
    
    public function activate() {
        // Create database tables if needed
        $this->create_tables();
        
        // Set default options
        add_option('claude_wp_mcp_version', CLAUDE_WP_MCP_VERSION);
        add_option('claude_wp_mcp_api_key', $this->generate_api_key());
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    public function deactivate() {
        // Clean up if needed
        flush_rewrite_rules();
    }
    
    private function create_tables() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'claude_mcp_logs';
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            time datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            action varchar(255) NOT NULL,
            user_id bigint(20) NOT NULL,
            data longtext,
            PRIMARY KEY  (id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
    
    private function generate_api_key() {
        return bin2hex(random_bytes(32));
    }
}

// Initialize the plugin
ClaudeWPMCP::getInstance();
?>