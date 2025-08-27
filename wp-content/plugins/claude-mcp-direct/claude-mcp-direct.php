<?php
/**
 * Plugin Name: Claude MCP Direct Access
 * Description: Direct API access to WordPress, Elementor, and WooCommerce for Claude
 * Version: 1.0.0
 * Author: Universal App Builder
 */

if (!defined('ABSPATH')) exit;

// Simple test to ensure plugin loads
add_action('admin_menu', 'claude_mcp_add_admin_menu');
add_action('rest_api_init', 'claude_mcp_register_routes');

function claude_mcp_add_admin_menu() {
    add_options_page(
        'Claude MCP Direct', 
        'Claude MCP Direct', 
        'manage_options', 
        'claude-mcp-direct', 
        'claude_mcp_settings_page'
    );
}

function claude_mcp_settings_page() {
    ?>
    <div class="wrap">
        <h1>Claude MCP Direct Access</h1>
        <p>Plugin is active and working!</p>
        <h2>API Endpoints Available:</h2>
        <ul>
            <li><code>/wp-json/claude-mcp/v1/test</code> - Test endpoint</li>
            <li><code>/wp-json/claude-mcp/v1/site-info</code> - Get site information</li>
        </ul>
    </div>
    <?php
}

function claude_mcp_register_routes() {
    register_rest_route('claude-mcp/v1', '/test', array(
        'methods' => 'GET',
        'callback' => function() {
            return array('status' => 'success', 'message' => 'Claude MCP is working!');
        },
        'permission_callback' => '__return_true'
    ));
    
    register_rest_route('claude-mcp/v1', '/site-info', array(
        'methods' => 'GET',
        'callback' => function() {
            return array(
                'site_name' => get_bloginfo('name'),
                'site_url' => get_site_url(),
                'wordpress_version' => get_bloginfo('version'),
                'active_theme' => get_stylesheet(),
                'elementor_active' => class_exists('Elementor\Plugin'),
                'woocommerce_active' => class_exists('WooCommerce')
            );
        },
        'permission_callback' => '__return_true'
    ));
    
    // Elementor endpoints
    register_rest_route('claude-mcp/v1', '/elementor/status', array(
        'methods' => 'GET',
        'callback' => function() {
            if (!class_exists('Elementor\Plugin')) {
                return array('error' => 'Elementor is not active');
            }
            return array(
                'status' => 'active',
                'version' => ELEMENTOR_VERSION,
                'pro_active' => defined('ELEMENTOR_PRO_VERSION')
            );
        },
        'permission_callback' => function() {
            // Allow access if user is admin or if called internally
            return current_user_can('manage_options') || defined('DOING_AJAX') || wp_doing_cron();
        }
    ));
    
    // WooCommerce endpoints
    register_rest_route('claude-mcp/v1', '/woocommerce/products', array(
        'methods' => 'GET',
        'callback' => function() {
            if (!class_exists('WooCommerce')) {
                return array('error' => 'WooCommerce is not active');
            }
            
            $products = wc_get_products(array('limit' => 10));
            $product_data = array();
            
            foreach ($products as $product) {
                $product_data[] = array(
                    'id' => $product->get_id(),
                    'name' => $product->get_name(),
                    'price' => $product->get_price(),
                    'stock_status' => $product->get_stock_status()
                );
            }
            
            return array(
                'products' => $product_data,
                'count' => count($product_data)
            );
        },
        'permission_callback' => function() {
            // Allow access if user is admin or if called internally
            return current_user_can('manage_options') || defined('DOING_AJAX') || wp_doing_cron();
        }
    ));
    
    // Create page endpoint
    register_rest_route('claude-mcp/v1', '/pages', array(
        'methods' => 'POST',
        'callback' => function($request) {
            $params = $request->get_params();
            
            $page_id = wp_insert_post(array(
                'post_title' => $params['title'] ?? 'New Page',
                'post_content' => $params['content'] ?? '',
                'post_status' => $params['status'] ?? 'draft',
                'post_type' => 'page'
            ));
            
            if (is_wp_error($page_id)) {
                return array('error' => $page_id->get_error_message());
            }
            
            return array(
                'success' => true,
                'page_id' => $page_id,
                'url' => get_permalink($page_id)
            );
        },
        'permission_callback' => function() {
            // Allow access if user is admin or if called internally
            return current_user_can('manage_options') || defined('DOING_AJAX') || wp_doing_cron();
        }
    ));
    
    // ============= WRITE ENDPOINTS FOR AI COMMERCE HUB =============
    
    // Update site settings
    register_rest_route('claude-mcp/v1', '/site/update', array(
        'methods' => 'POST',
        'callback' => function($request) {
            $params = $request->get_params();
            $results = array();
            
            if (isset($params['site_name'])) {
                update_option('blogname', $params['site_name']);
                $results['site_name'] = 'updated';
            }
            
            if (isset($params['tagline'])) {
                update_option('blogdescription', $params['tagline']);
                $results['tagline'] = 'updated';
            }
            
            if (isset($params['homepage_id'])) {
                update_option('show_on_front', 'page');
                update_option('page_on_front', $params['homepage_id']);
                $results['homepage'] = 'set';
            }
            
            return array(
                'success' => true,
                'updated' => $results
            );
        },
        'permission_callback' => function() {
            // Allow access if user is admin or if called internally
            return current_user_can('manage_options') || defined('DOING_AJAX') || wp_doing_cron();
        }
    ));
    
    // Create/Update pages with content
    register_rest_route('claude-mcp/v1', '/pages/create-or-update', array(
        'methods' => 'POST',
        'callback' => function($request) {
            $params = $request->get_params();
            
            // Check if page exists
            $existing_page = get_page_by_title($params['title'] ?? 'New Page');
            
            $page_data = array(
                'post_title' => $params['title'] ?? 'AI Commerce Hub',
                'post_content' => $params['content'] ?? '',
                'post_status' => $params['status'] ?? 'publish',
                'post_type' => 'page',
                'meta_input' => array(
                    '_elementor_edit_mode' => 'builder',
                    '_elementor_template_type' => 'wp-page'
                )
            );
            
            if ($existing_page) {
                $page_data['ID'] = $existing_page->ID;
                $page_id = wp_update_post($page_data);
                $action = 'updated';
            } else {
                $page_id = wp_insert_post($page_data);
                $action = 'created';
            }
            
            if (is_wp_error($page_id)) {
                return array('error' => $page_id->get_error_message());
            }
            
            return array(
                'success' => true,
                'action' => $action,
                'page_id' => $page_id,
                'url' => get_permalink($page_id),
                'edit_url' => admin_url('post.php?post=' . $page_id . '&action=elementor')
            );
        },
        'permission_callback' => function() {
            // Allow access if user is admin or if called internally
            return current_user_can('manage_options') || defined('DOING_AJAX') || wp_doing_cron();
        }
    ));
    
    // Add custom CSS
    register_rest_route('claude-mcp/v1', '/site/css', array(
        'methods' => 'POST',
        'callback' => function($request) {
            $params = $request->get_params();
            $css = $params['css'] ?? '';
            
            // Save CSS to uploads directory
            $upload_dir = wp_upload_dir();
            $css_file = $upload_dir['basedir'] . '/ai-commerce-hub.css';
            
            $result = file_put_contents($css_file, $css);
            
            if ($result !== false) {
                // Also add as inline CSS to theme
                $theme_css = get_theme_mod('custom_css_post_id');
                if (!$theme_css) {
                    // Create custom CSS post
                    $css_post = wp_insert_post(array(
                        'post_title' => 'AI Commerce Hub Custom CSS',
                        'post_content' => $css,
                        'post_status' => 'publish',
                        'post_type' => 'custom_css'
                    ));
                    set_theme_mod('custom_css_post_id', $css_post);
                }
                
                return array(
                    'success' => true,
                    'css_file' => $upload_dir['baseurl'] . '/ai-commerce-hub.css',
                    'message' => 'CSS added successfully'
                );
            } else {
                return array('error' => 'Failed to save CSS file');
            }
        },
        'permission_callback' => function() {
            // Allow access if user is admin or if called internally
            return current_user_can('manage_options') || defined('DOING_AJAX') || wp_doing_cron();
        }
    ));
    
    // Elementor page design endpoint
    register_rest_route('claude-mcp/v1', '/elementor/design', array(
        'methods' => 'POST',
        'callback' => function($request) {
            if (!class_exists('Elementor\Plugin')) {
                return array('error' => 'Elementor is not active');
            }
            
            $params = $request->get_params();
            $page_id = $params['page_id'] ?? 0;
            $design_data = $params['design_data'] ?? array();
            
            if (!$page_id) {
                return array('error' => 'Page ID is required');
            }
            
            try {
                // Update Elementor page data
                update_post_meta($page_id, '_elementor_data', wp_json_encode($design_data));
                update_post_meta($page_id, '_elementor_edit_mode', 'builder');
                
                // Clear Elementor cache
                if (method_exists('\Elementor\Plugin', 'instance')) {
                    \Elementor\Plugin::$instance->files_manager->clear_cache();
                }
                
                return array(
                    'success' => true,
                    'page_id' => $page_id,
                    'message' => 'Elementor design updated successfully',
                    'preview_url' => get_permalink($page_id),
                    'edit_url' => admin_url('post.php?post=' . $page_id . '&action=elementor')
                );
            } catch (Exception $e) {
                return array('error' => 'Failed to update design: ' . $e->getMessage());
            }
        },
        'permission_callback' => function() {
            // Allow access if user is admin or if called internally
            return current_user_can('manage_options') || defined('DOING_AJAX') || wp_doing_cron();
        }
    ));
    
    // Quick AI Commerce Hub setup endpoint
    register_rest_route('claude-mcp/v1', '/ai-commerce-hub/setup', array(
        'methods' => 'POST',
        'callback' => function($request) {
            $results = array();
            
            // 1. Update site settings
            update_option('blogname', 'AI Commerce Hub');
            update_option('blogdescription', 'AI-Powered E-commerce Empire Builder');
            $results['site_settings'] = 'updated';
            
            // 2. Create homepage with AI Commerce content
            $homepage_content = '[
                {
                    "id": "hero-section",
                    "elType": "section",
                    "settings": {
                        "background_background": "gradient",
                        "background_color": "#0f0f0f",
                        "background_color_b": "#1a1a1a",
                        "padding": {
                            "unit": "px",
                            "top": "120",
                            "bottom": "80"
                        }
                    },
                    "elements": [
                        {
                            "id": "hero-column",
                            "elType": "column",
                            "settings": {
                                "width": "100%"
                            },
                            "elements": [
                                {
                                    "id": "hero-title",
                                    "elType": "widget",
                                    "widgetType": "heading",
                                    "settings": {
                                        "title": "AI-Powered E-commerce Empire Builder",
                                        "size": "xxl",
                                        "color": "#ffffff",
                                        "typography_typography": "custom",
                                        "typography_font_size": {
                                            "unit": "px",
                                            "size": 48
                                        }
                                    }
                                },
                                {
                                    "id": "hero-subtitle",
                                    "elType": "widget",
                                    "widgetType": "text-editor",
                                    "settings": {
                                        "editor": "Find trending products, create stores, generate content, and launch ads automatically. The $6 trillion e-commerce market powered by artificial intelligence.",
                                        "color": "#cccccc",
                                        "typography_typography": "custom",
                                        "typography_font_size": {
                                            "unit": "px",
                                            "size": 20
                                        }
                                    }
                                }
                            ]
                        }
                    ]
                }
            ]';
            
            $homepage_id = wp_insert_post(array(
                'post_title' => 'AI Commerce Hub',
                'post_content' => '',
                'post_status' => 'publish',
                'post_type' => 'page',
                'meta_input' => array(
                    '_elementor_edit_mode' => 'builder',
                    '_elementor_template_type' => 'wp-page',
                    '_elementor_data' => $homepage_content
                )
            ));
            
            if (!is_wp_error($homepage_id)) {
                // Set as front page
                update_option('show_on_front', 'page');
                update_option('page_on_front', $homepage_id);
                $results['homepage'] = array(
                    'created' => true,
                    'id' => $homepage_id,
                    'url' => get_permalink($homepage_id)
                );
            }
            
            // 3. Add AI Commerce CSS
            $ai_css = '
            :root {
                --ai-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                --ai-accent: #00d4ff;
                --ai-dark: #0f0f0f;
                --ai-light: #ffffff;
            }
            
            body {
                background: var(--ai-dark);
                color: var(--ai-light);
                font-family: "Inter", -apple-system, sans-serif;
            }
            
            .elementor-heading-title {
                background: linear-gradient(135deg, #ffffff 0%, #667eea 50%, #764ba2 100%);
                background-clip: text;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                text-align: center;
            }
            ';
            
            $upload_dir = wp_upload_dir();
            file_put_contents($upload_dir['basedir'] . '/ai-commerce-hub.css', $ai_css);
            $results['css'] = 'created';
            
            return array(
                'success' => true,
                'message' => 'AI Commerce Hub setup completed!',
                'results' => $results,
                'next_steps' => array(
                    'Visit homepage: ' . get_permalink($homepage_id),
                    'Edit with Elementor: ' . admin_url('post.php?post=' . $homepage_id . '&action=elementor'),
                    'WordPress Admin: ' . admin_url()
                )
            );
        },
        'permission_callback' => function() {
            // Allow access if user is admin or if called internally
            return current_user_can('manage_options') || defined('DOING_AJAX') || wp_doing_cron();
        }
    ));
}