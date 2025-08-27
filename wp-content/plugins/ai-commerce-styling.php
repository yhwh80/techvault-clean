<?php
/*
Plugin Name: AI Commerce Hub Styling
Description: Custom CSS for AI Commerce Hub
*/

add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('ai-commerce-hub', 'http://localhost:8090/wp-content/uploads/ai-commerce-hub.css', array(), '1.0.0');
});
