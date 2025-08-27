<?php
/*
Template Name: Test Page
*/
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Page - Working!</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: linear-gradient(45deg, #ff4d00, #ff783d); color: white; }
        h1 { font-size: 3rem; text-align: center; }
        .container { max-width: 800px; margin: 0 auto; text-align: center; }
        .success { background: rgba(255,255,255,0.2); padding: 20px; border-radius: 10px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎉 WordPress is Working!</h1>
        <div class="success">
            <p>✅ PHP is executing properly</p>
            <p>✅ WordPress is loaded</p>
            <p>✅ Template system is working</p>
            <p>✅ Your Ecom-V2 design will work!</p>
        </div>
        <p><strong>Time:</strong> <?php echo date("Y-m-d H:i:s"); ?></p>
        <p><strong>Site URL:</strong> <?php echo home_url(); ?></p>
    </div>
</body>
</html>