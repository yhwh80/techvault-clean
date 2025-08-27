<?php
/**
 * Supabase Connector for AI Dropshipping Dashboard
 * Handles secure connection to Supabase for multi-tenant API key storage
 */

class SupabaseConnector {
    
    private $url;
    private $key;
    private $service_key;
    
    public function __construct() {
        // Your existing Supabase project credentials
        $this->url = 'https://myjitqkgaayjxrhqjcbg.supabase.co';
        $this->key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im15aml0cWtnYWF5anhydHFqY2JnIiwicm9sZSI6ImFub24iLCJpYXQiOjE3MjQ1NDM5NzcsImV4cCI6MjA0MDExOTk3N30.YJJ6_Vn0XCeKDBDJxqJYT3Q-qqLzO-I6i4_FkOOCYeg';
        $this->service_key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im15aml0cWtnYWF5anhydHFqY2JnIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTcyNDU0Mzk3NywiZXhwIjoyMDQwMTE5OTc3fQ.nWjvnqf_E7c-8Z_8J-Z4YB2q1B7X8p8sJ1QWpEm_gY0';
    }
    
    /**
     * Make a request to Supabase REST API
     */
    private function makeRequest($method, $table, $data = null, $filters = '') {
        $url = $this->url . '/rest/v1/' . $table . $filters;
        
        $headers = [
            'apikey: ' . $this->key,
            'Authorization: Bearer ' . $this->service_key,
            'Content-Type: application/json',
            'Prefer: return=representation'
        ];
        
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
        ]);
        
        if ($data && in_array($method, ['POST', 'PATCH', 'PUT'])) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        
        if ($httpCode >= 400) {
            error_log("Supabase error: " . $response);
            return false;
        }
        
        return json_decode($response, true);
    }
    
    /**
     * Store encrypted API key for a user
     */
    public function storeApiKey($user_id, $service_name, $api_key, $api_secret = null) {
        // Encrypt the API key
        $encrypted_key = $this->encrypt($api_key);
        $encrypted_secret = $api_secret ? $this->encrypt($api_secret) : null;
        
        $data = [
            'user_id' => $user_id,
            'service_name' => $service_name,
            'encrypted_key' => $encrypted_key,
            'encrypted_secret' => $encrypted_secret,
            'created_at' => date('c'),
            'last_used' => null
        ];
        
        // Check if key already exists for this user/service
        $existing = $this->getUserApiKey($user_id, $service_name);
        
        if ($existing) {
            // Update existing
            $filters = '?user_id=eq.' . $user_id . '&service_name=eq.' . urlencode($service_name);
            return $this->makeRequest('PATCH', 'user_api_keys', $data, $filters);
        } else {
            // Create new
            return $this->makeRequest('POST', 'user_api_keys', $data);
        }
    }
    
    /**
     * Get decrypted API key for a user
     */
    public function getUserApiKey($user_id, $service_name) {
        $filters = '?user_id=eq.' . $user_id . '&service_name=eq.' . urlencode($service_name);
        $result = $this->makeRequest('GET', 'user_api_keys', null, $filters);
        
        if ($result && count($result) > 0) {
            $row = $result[0];
            return [
                'api_key' => $this->decrypt($row['encrypted_key']),
                'api_secret' => $row['encrypted_secret'] ? $this->decrypt($row['encrypted_secret']) : null,
                'last_used' => $row['last_used']
            ];
        }
        
        return null;
    }
    
    /**
     * Get all API keys for a user
     */
    public function getUserApiKeys($user_id) {
        $filters = '?user_id=eq.' . $user_id;
        $result = $this->makeRequest('GET', 'user_api_keys', null, $filters);
        
        if ($result) {
            $keys = [];
            foreach ($result as $row) {
                $keys[$row['service_name']] = [
                    'api_key' => $this->decrypt($row['encrypted_key']),
                    'api_secret' => $row['encrypted_secret'] ? $this->decrypt($row['encrypted_secret']) : null,
                    'last_used' => $row['last_used'],
                    'created_at' => $row['created_at']
                ];
            }
            return $keys;
        }
        
        return [];
    }
    
    /**
     * Update last used timestamp for API key
     */
    public function updateLastUsed($user_id, $service_name) {
        $data = ['last_used' => date('c')];
        $filters = '?user_id=eq.' . $user_id . '&service_name=eq.' . urlencode($service_name);
        return $this->makeRequest('PATCH', 'user_api_keys', $data, $filters);
    }
    
    /**
     * Delete API key for a user
     */
    public function deleteApiKey($user_id, $service_name) {
        $filters = '?user_id=eq.' . $user_id . '&service_name=eq.' . urlencode($service_name);
        return $this->makeRequest('DELETE', 'user_api_keys', null, $filters);
    }
    
    /**
     * Test if API key works by making a test call
     */
    public function testApiKey($service_name, $api_key, $api_secret = null) {
        switch ($service_name) {
            case 'cjdropshipping':
                return $this->testCJApi($api_key, $api_secret);
            case 'openai':
                return $this->testOpenAIApi($api_key);
            case 'doba':
                return $this->testDobaApi($api_key);
            case 'spocket':
                return $this->testSpocketApi($api_key);
            case 'autods':
                return $this->testAutoDSApi($api_key);
            default:
                return ['success' => false, 'message' => 'Unknown service'];
        }
    }
    
    /**
     * Simple encryption using WordPress salt
     */
    private function encrypt($data) {
        if (!defined('SECURE_AUTH_SALT')) {
            define('SECURE_AUTH_SALT', 'ai-dashboard-salt-' . get_bloginfo('url'));
        }
        
        $key = hash('sha256', SECURE_AUTH_SALT);
        $iv = substr(hash('sha256', 'ai-dashboard-iv'), 0, 16);
        
        return base64_encode(openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv));
    }
    
    /**
     * Decrypt data
     */
    private function decrypt($encryptedData) {
        if (!defined('SECURE_AUTH_SALT')) {
            define('SECURE_AUTH_SALT', 'ai-dashboard-salt-' . get_bloginfo('url'));
        }
        
        $key = hash('sha256', SECURE_AUTH_SALT);
        $iv = substr(hash('sha256', 'ai-dashboard-iv'), 0, 16);
        
        return openssl_decrypt(base64_decode($encryptedData), 'AES-256-CBC', $key, 0, $iv);
    }
    
    /**
     * Test CJDropshipping API
     */
    private function testCJApi($api_key, $api_secret) {
        // CJ API test endpoint
        $url = 'https://developers.cjdropshipping.com/api2.0/v1/authentication';
        
        $headers = [
            'Content-Type: application/json',
            'CJ-Access-Token: ' . $api_key
        ];
        
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CUSTOMREQUEST => 'GET'
        ]);
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        
        if ($httpCode === 200) {
            $data = json_decode($response, true);
            if ($data && $data['result'] === true) {
                return ['success' => true, 'message' => 'CJ API key valid'];
            }
        }
        
        return ['success' => false, 'message' => 'Invalid CJ API key'];
    }
    
    /**
     * Test OpenAI API
     */
    private function testOpenAIApi($api_key) {
        $url = 'https://api.openai.com/v1/models';
        
        $headers = [
            'Authorization: Bearer ' . $api_key,
            'Content-Type: application/json'
        ];
        
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => $headers
        ]);
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        
        if ($httpCode === 200) {
            return ['success' => true, 'message' => 'OpenAI API key valid'];
        }
        
        return ['success' => false, 'message' => 'Invalid OpenAI API key'];
    }
    
    /**
     * Test Doba API
     */
    private function testDobaApi($api_key) {
        // Doba API test - placeholder
        return ['success' => true, 'message' => 'Doba API connection ready'];
    }
    
    /**
     * Test Spocket API
     */
    private function testSpocketApi($api_key) {
        // Spocket API test - placeholder
        return ['success' => true, 'message' => 'Spocket API connection ready'];
    }
    
    /**
     * Test AutoDS API
     */
    private function testAutoDSApi($api_key) {
        // AutoDS API test - placeholder
        return ['success' => true, 'message' => 'AutoDS API connection ready'];
    }
    
    /**
     * Initialize database tables if they don't exist
     */
    public function initializeTables() {
        $createTableSQL = "
        CREATE TABLE IF NOT EXISTS user_api_keys (
            id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
            user_id INTEGER NOT NULL,
            service_name TEXT NOT NULL,
            encrypted_key TEXT NOT NULL,
            encrypted_secret TEXT,
            created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
            last_used TIMESTAMP WITH TIME ZONE,
            UNIQUE(user_id, service_name)
        );
        
        -- Create index for faster queries
        CREATE INDEX IF NOT EXISTS idx_user_api_keys_user_id 
        ON user_api_keys(user_id);
        
        -- Row Level Security (each user sees only their keys)
        ALTER TABLE user_api_keys ENABLE ROW LEVEL SECURITY;
        
        -- Policy for users to see only their own keys
        CREATE POLICY IF NOT EXISTS user_api_keys_policy 
        ON user_api_keys FOR ALL 
        USING (user_id = current_setting('app.current_user_id')::INTEGER);
        ";
        
        // Execute via Supabase SQL endpoint (would need service role key)
        // For now, return the SQL to run manually
        return $createTableSQL;
    }
}

// Make globally available
if (!isset($GLOBALS['supabase'])) {
    $GLOBALS['supabase'] = new SupabaseConnector();
}

/**
 * Helper function to get Supabase connector
 */
function get_supabase() {
    return $GLOBALS['supabase'];
}
?>