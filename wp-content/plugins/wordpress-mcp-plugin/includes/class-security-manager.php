<?php

if (!defined('ABSPATH')) {
    exit;
}

class Security_Manager {
    
    private $api_key;
    private $rate_limit_storage = array();
    
    public function __construct() {
        $this->api_key = get_option('claude_wp_mcp_api_key');
    }
    
    /**
     * Validate API request
     */
    public function validate_request($request) {
        // Check API key
        if (!$this->validate_api_key($request)) {
            return new WP_Error('invalid_api_key', 'Invalid API key', array('status' => 401));
        }
        
        // Check rate limiting
        if (!$this->check_rate_limit($request)) {
            return new WP_Error('rate_limit_exceeded', 'Rate limit exceeded', array('status' => 429));
        }
        
        // Check request origin
        if (!$this->validate_request_origin($request)) {
            return new WP_Error('invalid_origin', 'Invalid request origin', array('status' => 403));
        }
        
        // Log the request
        $this->log_api_request($request);
        
        return true;
    }
    
    /**
     * Validate API key
     */
    public function validate_api_key($request) {
        $provided_key = $request->get_header('X-Claude-API-Key');
        
        if (empty($provided_key)) {
            $provided_key = $request->get_param('api_key');
        }
        
        if (empty($provided_key)) {
            return false;
        }
        
        $stored_key = get_option('claude_wp_mcp_api_key');
        
        if (empty($stored_key)) {
            return false;
        }
        
        return hash_equals($stored_key, $provided_key);
    }
    
    /**
     * Check rate limiting
     */
    public function check_rate_limit($request) {
        $client_ip = $this->get_client_ip($request);
        $current_time = time();
        
        // Rate limit: 100 requests per minute per IP
        $rate_limit = 100;
        $time_window = 60; // 1 minute
        
        // Clean up old entries
        if (isset($this->rate_limit_storage[$client_ip])) {
            $this->rate_limit_storage[$client_ip] = array_filter(
                $this->rate_limit_storage[$client_ip],
                function($timestamp) use ($current_time, $time_window) {
                    return ($current_time - $timestamp) < $time_window;
                }
            );
        } else {
            $this->rate_limit_storage[$client_ip] = array();
        }
        
        // Check if rate limit is exceeded
        if (count($this->rate_limit_storage[$client_ip]) >= $rate_limit) {
            return false;
        }
        
        // Add current request timestamp
        $this->rate_limit_storage[$client_ip][] = $current_time;
        
        return true;
    }
    
    /**
     * Validate request origin
     */
    public function validate_request_origin($request) {
        $allowed_origins = get_option('claude_wp_mcp_allowed_origins', array('localhost', '127.0.0.1'));
        $request_origin = $request->get_header('Origin');
        
        // If no origin header, check if it's a local request
        if (empty($request_origin)) {
            $client_ip = $this->get_client_ip($request);
            return in_array($client_ip, array('127.0.0.1', '::1')) || 
                   strpos($client_ip, '192.168.') === 0 || 
                   strpos($client_ip, '10.') === 0;
        }
        
        $parsed_origin = parse_url($request_origin);
        $origin_host = $parsed_origin['host'] ?? '';
        
        foreach ($allowed_origins as $allowed_origin) {
            if ($origin_host === $allowed_origin || 
                fnmatch($allowed_origin, $origin_host)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Log API request
     */
    public function log_api_request($request) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'claude_mcp_logs';
        
        $log_data = array(
            'endpoint' => $request->get_route(),
            'method' => $request->get_method(),
            'ip_address' => $this->get_client_ip($request),
            'user_agent' => $request->get_header('User-Agent'),
            'parameters' => wp_json_encode($request->get_params()),
            'timestamp' => current_time('mysql'),
            'status' => 'success'
        );
        
        $wpdb->insert($table_name, $log_data);
    }
    
    /**
     * Log API error
     */
    public function log_api_error($request, $error) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'claude_mcp_logs';
        
        $log_data = array(
            'endpoint' => $request->get_route(),
            'method' => $request->get_method(),
            'ip_address' => $this->get_client_ip($request),
            'user_agent' => $request->get_header('User-Agent'),
            'parameters' => wp_json_encode($request->get_params()),
            'error_message' => is_wp_error($error) ? $error->get_error_message() : (string)$error,
            'timestamp' => current_time('mysql'),
            'status' => 'error'
        );
        
        $wpdb->insert($table_name, $log_data);
    }
    
    /**
     * Get client IP address
     */
    private function get_client_ip($request) {
        $ip_headers = array(
            'HTTP_CF_CONNECTING_IP',
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        );
        
        foreach ($ip_headers as $header) {
            if (!empty($_SERVER[$header])) {
                $ips = explode(',', $_SERVER[$header]);
                return trim($ips[0]);
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
    
    /**
     * Sanitize input data
     */
    public function sanitize_input($data, $type = 'text') {
        switch ($type) {
            case 'email':
                return sanitize_email($data);
            
            case 'url':
                return esc_url_raw($data);
            
            case 'html':
                return wp_kses_post($data);
            
            case 'textarea':
                return sanitize_textarea_field($data);
            
            case 'key':
                return sanitize_key($data);
            
            case 'slug':
                return sanitize_title($data);
            
            case 'int':
                return intval($data);
            
            case 'float':
                return floatval($data);
            
            case 'bool':
                return (bool)$data;
            
            case 'array':
                if (is_array($data)) {
                    return array_map(array($this, 'sanitize_input'), $data);
                }
                return array();
            
            case 'json':
                if (is_string($data)) {
                    $decoded = json_decode($data, true);
                    return is_array($decoded) ? $decoded : array();
                }
                return is_array($data) ? $data : array();
            
            case 'text':
            default:
                return sanitize_text_field($data);
        }
    }
    
    /**
     * Validate user permissions
     */
    public function validate_user_permissions($capability = 'manage_options') {
        if (!is_user_logged_in()) {
            return new WP_Error('not_authenticated', 'User not authenticated', array('status' => 401));
        }
        
        if (!current_user_can($capability)) {
            return new WP_Error('insufficient_permissions', 'Insufficient permissions', array('status' => 403));
        }
        
        return true;
    }
    
    /**
     * Check WordPress nonce
     */
    public function check_nonce($request, $action = 'claude_mcp_nonce') {
        $nonce = $request->get_header('X-WP-Nonce');
        
        if (empty($nonce)) {
            $nonce = $request->get_param('_wpnonce');
        }
        
        if (empty($nonce) || !wp_verify_nonce($nonce, $action)) {
            return new WP_Error('invalid_nonce', 'Invalid nonce', array('status' => 403));
        }
        
        return true;
    }
    
    /**
     * Generate secure API key
     */
    public function generate_api_key($length = 64) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $key = '';
        
        for ($i = 0; $i < $length; $i++) {
            $key .= $characters[wp_rand(0, strlen($characters) - 1)];
        }
        
        return $key;
    }
    
    /**
     * Encrypt sensitive data
     */
    public function encrypt_data($data, $key = null) {
        if ($key === null) {
            $key = wp_salt('secure_auth');
        }
        
        $iv = openssl_random_pseudo_bytes(16);
        $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
        
        return base64_encode($iv . $encrypted);
    }
    
    /**
     * Decrypt sensitive data
     */
    public function decrypt_data($encrypted_data, $key = null) {
        if ($key === null) {
            $key = wp_salt('secure_auth');
        }
        
        $data = base64_decode($encrypted_data);
        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);
        
        return openssl_decrypt($encrypted, 'AES-256-CBC', $key, 0, $iv);
    }
    
    /**
     * Hash password securely
     */
    public function hash_password($password) {
        return wp_hash_password($password);
    }
    
    /**
     * Verify password against hash
     */
    public function verify_password($password, $hash) {
        return wp_check_password($password, $hash);
    }
    
    /**
     * Clean up old logs
     */
    public function cleanup_old_logs($days_to_keep = 30) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'claude_mcp_logs';
        $cutoff_date = date('Y-m-d H:i:s', strtotime("-{$days_to_keep} days"));
        
        $deleted = $wpdb->query($wpdb->prepare(
            "DELETE FROM {$table_name} WHERE timestamp < %s",
            $cutoff_date
        ));
        
        return array(
            'success' => true,
            'deleted_records' => $deleted,
            'cutoff_date' => $cutoff_date
        );
    }
    
    /**
     * Get security logs
     */
    public function get_security_logs($limit = 100, $offset = 0, $status = '') {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'claude_mcp_logs';
        
        $where_clause = '';
        $prepare_params = array();
        
        if (!empty($status)) {
            $where_clause = 'WHERE status = %s';
            $prepare_params[] = $status;
        }
        
        $prepare_params[] = $offset;
        $prepare_params[] = $limit;
        
        $query = "SELECT * FROM {$table_name} {$where_clause} ORDER BY timestamp DESC LIMIT %d, %d";
        
        $results = $wpdb->get_results($wpdb->prepare($query, $prepare_params), ARRAY_A);
        
        // Get total count
        $count_query = "SELECT COUNT(*) FROM {$table_name} {$where_clause}";
        $total = $wpdb->get_var($wpdb->prepare($count_query, array_slice($prepare_params, 0, -2)));
        
        return array(
            'logs' => $results,
            'total' => (int)$total,
            'limit' => $limit,
            'offset' => $offset
        );
    }
    
    /**
     * Block suspicious IP addresses
     */
    public function block_ip($ip_address, $reason = '', $duration = 3600) {
        $blocked_ips = get_option('claude_wp_mcp_blocked_ips', array());
        
        $blocked_ips[$ip_address] = array(
            'blocked_at' => time(),
            'expires_at' => time() + $duration,
            'reason' => $reason
        );
        
        update_option('claude_wp_mcp_blocked_ips', $blocked_ips);
        
        return array(
            'success' => true,
            'message' => 'IP address blocked successfully',
            'ip' => $ip_address,
            'expires_at' => date('Y-m-d H:i:s', time() + $duration)
        );
    }
    
    /**
     * Check if IP is blocked
     */
    public function is_ip_blocked($ip_address) {
        $blocked_ips = get_option('claude_wp_mcp_blocked_ips', array());
        
        if (!isset($blocked_ips[$ip_address])) {
            return false;
        }
        
        $block_info = $blocked_ips[$ip_address];
        
        // Check if block has expired
        if (time() > $block_info['expires_at']) {
            unset($blocked_ips[$ip_address]);
            update_option('claude_wp_mcp_blocked_ips', $blocked_ips);
            return false;
        }
        
        return true;
    }
    
    /**
     * Unblock IP address
     */
    public function unblock_ip($ip_address) {
        $blocked_ips = get_option('claude_wp_mcp_blocked_ips', array());
        
        if (!isset($blocked_ips[$ip_address])) {
            return new WP_Error('ip_not_blocked', 'IP address is not blocked', array('status' => 404));
        }
        
        unset($blocked_ips[$ip_address]);
        update_option('claude_wp_mcp_blocked_ips', $blocked_ips);
        
        return array(
            'success' => true,
            'message' => 'IP address unblocked successfully',
            'ip' => $ip_address
        );
    }
    
    /**
     * Get blocked IP addresses
     */
    public function get_blocked_ips() {
        $blocked_ips = get_option('claude_wp_mcp_blocked_ips', array());
        $current_time = time();
        
        $formatted_blocks = array();
        
        foreach ($blocked_ips as $ip => $block_info) {
            $formatted_blocks[] = array(
                'ip' => $ip,
                'blocked_at' => date('Y-m-d H:i:s', $block_info['blocked_at']),
                'expires_at' => date('Y-m-d H:i:s', $block_info['expires_at']),
                'reason' => $block_info['reason'],
                'is_expired' => $current_time > $block_info['expires_at']
            );
        }
        
        return array(
            'blocked_ips' => $formatted_blocks,
            'count' => count($formatted_blocks)
        );
    }
    
    /**
     * Update allowed origins
     */
    public function update_allowed_origins($origins) {
        if (!is_array($origins)) {
            return new WP_Error('invalid_origins', 'Origins must be an array', array('status' => 400));
        }
        
        // Sanitize origins
        $sanitized_origins = array();
        foreach ($origins as $origin) {
            $sanitized_origins[] = sanitize_text_field($origin);
        }
        
        update_option('claude_wp_mcp_allowed_origins', $sanitized_origins);
        
        return array(
            'success' => true,
            'message' => 'Allowed origins updated successfully',
            'origins' => $sanitized_origins
        );
    }
    
    /**
     * Get security settings
     */
    public function get_security_settings() {
        return array(
            'api_key_exists' => !empty(get_option('claude_wp_mcp_api_key')),
            'allowed_origins' => get_option('claude_wp_mcp_allowed_origins', array('localhost', '127.0.0.1')),
            'blocked_ips_count' => count(get_option('claude_wp_mcp_blocked_ips', array())),
            'log_retention_days' => get_option('claude_wp_mcp_log_retention_days', 30),
            'rate_limit_enabled' => true,
            'rate_limit_per_minute' => 100
        );
    }
}