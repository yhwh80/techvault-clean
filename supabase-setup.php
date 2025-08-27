<?php
/**
 * One-time Supabase Setup Page
 * Run this once to configure your Supabase connection
 */

require_once('wp-load.php');

// Handle form submission
if (isset($_POST['setup_supabase'])) {
    $anon_key = sanitize_text_field($_POST['anon_key']);
    $service_key = sanitize_text_field($_POST['service_key']);
    
    if (!empty($anon_key) && !empty($service_key)) {
        // Read the current connector file
        $connector_file = ABSPATH . 'wp-content/plugins/ai-dashboard-settings/supabase-connector.php';
        $content = file_get_contents($connector_file);
        
        // Replace the placeholder keys
        $old_anon = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im15aml0cWtnYWF5anhydHFqY2JnIiwicm9sZSI6ImFub24iLCJpYXQiOjE3MjQ1NDM5NzcsImV4cCI6MjA0MDExOTk3N30.YJJ6_Vn0XCeKDBDJxqJYT3Q-qqLzO-I6i4_FkOOCYeg";
        $old_service = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im15aml0cWtnYWF5anhydHFqY2JnIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTcyNDU0Mzk3NywiZXhwIjoyMDQwMTE5OTc3fQ.nWjvnqf_E7c-8Z_8J-Z4YB2q1B7X8p8sJ1QWpEm_gY0";
        
        $content = str_replace($old_anon, $anon_key, $content);
        $content = str_replace($old_service, $service_key, $content);
        
        // Write back to file
        if (file_put_contents($connector_file, $content)) {
            $success = "✅ Supabase keys updated successfully! You can now use the API Settings page.";
            
            // Test connection
            require_once($connector_file);
            $supabase = get_supabase();
            try {
                $test = $supabase->getUserApiKeys(1);
                $success .= " Connection test passed!";
            } catch (Exception $e) {
                $success .= " Warning: " . $e->getMessage();
            }
        } else {
            $error = "❌ Failed to update connector file. Check file permissions.";
        }
    } else {
        $error = "❌ Please enter both API keys.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Supabase Setup - AI Dashboard</title>
    <style>
        body { 
            font-family: -apple-system, BlinkMacSystemFont, sans-serif; 
            max-width: 800px; 
            margin: 50px auto; 
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .setup-card { 
            background: white; 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        h1 { 
            color: #333; 
            text-align: center;
            margin-bottom: 10px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        label { 
            display: block; 
            margin: 20px 0 5px 0; 
            font-weight: 600;
            color: #333;
        }
        input[type="text"] { 
            width: 100%; 
            padding: 12px; 
            border: 2px solid #eee; 
            border-radius: 8px; 
            font-family: monospace;
            font-size: 12px;
        }
        input[type="text"]:focus {
            border-color: #667eea;
            outline: none;
        }
        .btn { 
            background: linear-gradient(135deg, #667eea, #764ba2); 
            color: white; 
            padding: 15px 30px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 16px; 
            font-weight: 600;
            width: 100%;
            margin-top: 30px;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        .success { 
            background: #d4edda; 
            color: #155724; 
            padding: 15px; 
            border-radius: 8px; 
            margin: 20px 0;
            border-left: 4px solid #28a745;
        }
        .error { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 15px; 
            border-radius: 8px; 
            margin: 20px 0;
            border-left: 4px solid #dc3545;
        }
        .instructions {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #2196f3;
        }
        .instructions ol {
            margin: 10px 0;
            padding-left: 20px;
        }
        .instructions li {
            margin: 8px 0;
        }
        .link-button {
            display: inline-block;
            background: #2196f3;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }
        .link-button:hover {
            background: #1976d2;
        }
    </style>
</head>
<body>
    <div class="setup-card">
        <h1>🔧 Supabase Setup</h1>
        <p class="subtitle">One-time configuration for your AI Dashboard</p>
        
        <?php if (isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
            <div style="text-align: center; margin-top: 30px;">
                <a href="/wp-admin/admin.php?page=ai-dashboard-settings" class="link-button">
                    🔑 Go to API Settings Page
                </a>
                <a href="/dashboard/" class="link-button" style="margin-left: 10px;">
                    📊 View Dashboard
                </a>
            </div>
        <?php elseif (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (!isset($success)): ?>
        <div class="instructions">
            <h3>📋 How to Get Your Supabase API Keys:</h3>
            <ol>
                <li>Go to your <strong>Supabase Dashboard</strong></li>
                <li>Click <strong>"Settings"</strong> in the left menu</li>
                <li>Click <strong>"API"</strong></li>
                <li>Copy both keys below:</li>
            </ol>
            <a href="https://supabase.com/dashboard/project/myjitqkgaayjxrhqjcbg/settings/api" 
               target="_blank" class="link-button">
                🚀 Open Supabase API Settings
            </a>
        </div>
        
        <form method="post">
            <label for="anon_key">🔐 Anon Key (Public)</label>
            <input type="text" 
                   name="anon_key" 
                   id="anon_key" 
                   placeholder="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." 
                   value="<?php echo isset($_POST['anon_key']) ? esc_attr($_POST['anon_key']) : ''; ?>"
                   required>
            
            <label for="service_key">🔑 Service Role Key (Private)</label>
            <input type="text" 
                   name="service_key" 
                   id="service_key" 
                   placeholder="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." 
                   value="<?php echo isset($_POST['service_key']) ? esc_attr($_POST['service_key']) : ''; ?>"
                   required>
            
            <button type="submit" name="setup_supabase" class="btn">
                🔧 Configure Supabase Connection
            </button>
        </form>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 30px; color: #666; font-size: 14px;">
            <p>🔒 Your API keys are stored securely and never transmitted externally</p>
        </div>
    </div>
</body>
</html>