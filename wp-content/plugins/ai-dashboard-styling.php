<?php
/*
Plugin Name: AI Commerce Dashboard Styling
Description: Custom CSS for personal AI dropshipping dashboard
*/

add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('ai-dashboard', 'http://localhost:8090/wp-content/uploads/ai-dashboard.css', array(), '1.0.0');
});
