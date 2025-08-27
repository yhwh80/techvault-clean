<?php

if (!defined('ABSPATH')) {
    exit;
}

class Elementor_Bridge {
    
    private $api_key;
    
    public function __construct() {
        $this->api_key = get_option('claude_wp_mcp_api_key');
    }
    
    /**
     * Get all Elementor templates
     */
    public function get_elementor_templates() {
        if (!class_exists('Elementor\Plugin')) {
            return new WP_Error('elementor_not_active', 'Elementor is not active', array('status' => 404));
        }
        
        $templates = \Elementor\Plugin::$instance->templates_manager->get_source('local')->get_items();
        
        $formatted_templates = array();
        foreach ($templates as $template) {
            $formatted_templates[] = array(
                'id' => $template['template_id'],
                'title' => $template['title'],
                'type' => $template['type'],
                'author' => $template['author'],
                'date' => $template['date'],
                'favorite' => $template['favorite'],
                'thumbnail' => $template['thumbnail'],
                'url' => $template['url']
            );
        }
        
        return array(
            'templates' => $formatted_templates,
            'count' => count($formatted_templates)
        );
    }
    
    /**
     * Import Elementor template by ID
     */
    public function import_elementor_template($template_id, $target_page_id = null) {
        if (!class_exists('Elementor\Plugin')) {
            return new WP_Error('elementor_not_active', 'Elementor is not active', array('status' => 404));
        }
        
        try {
            $template_data = \Elementor\Plugin::$instance->templates_manager->get_source('local')->get_data(array(
                'template_id' => $template_id
            ));
            
            if (!$template_data) {
                return new WP_Error('template_not_found', 'Template not found', array('status' => 404));
            }
            
            // If target page ID is provided, import to that page
            if ($target_page_id) {
                $this->import_template_to_page($template_data, $target_page_id);
                
                return array(
                    'success' => true,
                    'message' => 'Template imported to page successfully',
                    'page_id' => $target_page_id,
                    'template_id' => $template_id
                );
            } else {
                // Create new page with template
                $new_page = wp_insert_post(array(
                    'post_title' => 'New Page from Template',
                    'post_type' => 'page',
                    'post_status' => 'draft',
                    'meta_input' => array(
                        '_elementor_edit_mode' => 'builder',
                        '_elementor_template_type' => 'wp-page'
                    )
                ));
                
                if (!is_wp_error($new_page)) {
                    $this->import_template_to_page($template_data, $new_page);
                    
                    return array(
                        'success' => true,
                        'message' => 'New page created with template',
                        'page_id' => $new_page,
                        'template_id' => $template_id
                    );
                } else {
                    return new WP_Error('page_creation_failed', 'Failed to create new page', array('status' => 500));
                }
            }
            
        } catch (Exception $e) {
            return new WP_Error('import_failed', 'Template import failed: ' . $e->getMessage(), array('status' => 500));
        }
    }
    
    /**
     * Import template data to specific page
     */
    private function import_template_to_page($template_data, $page_id) {
        if (isset($template_data['content'])) {
            update_post_meta($page_id, '_elementor_data', $template_data['content']);
            update_post_meta($page_id, '_elementor_edit_mode', 'builder');
            
            // Clear Elementor cache for this page
            if (class_exists('Elementor\Plugin')) {
                \Elementor\Plugin::$instance->files_manager->clear_cache();
            }
        }
    }
    
    /**
     * Get Elementor library templates (remote templates)
     */
    public function get_library_templates($type = 'page') {
        if (!class_exists('Elementor\Plugin')) {
            return new WP_Error('elementor_not_active', 'Elementor is not active', array('status' => 404));
        }
        
        try {
            $library_source = \Elementor\Plugin::$instance->templates_manager->get_source('remote');
            $templates = $library_source->get_library_data(array(
                'type' => $type,
                'page' => 1,
                'per_page' => 20
            ));
            
            return array(
                'templates' => $templates['templates'] ?? array(),
                'count' => count($templates['templates'] ?? array()),
                'type' => $type
            );
            
        } catch (Exception $e) {
            return new WP_Error('library_fetch_failed', 'Failed to fetch library templates: ' . $e->getMessage(), array('status' => 500));
        }
    }
    
    /**
     * Import template from Elementor library
     */
    public function import_library_template($template_id, $target_page_id = null) {
        if (!class_exists('Elementor\Plugin')) {
            return new WP_Error('elementor_not_active', 'Elementor is not active', array('status' => 404));
        }
        
        try {
            $library_source = \Elementor\Plugin::$instance->templates_manager->get_source('remote');
            $template_data = $library_source->get_data(array(
                'template_id' => $template_id
            ));
            
            if (!$template_data) {
                return new WP_Error('template_not_found', 'Library template not found', array('status' => 404));
            }
            
            // If target page ID is provided, import to that page
            if ($target_page_id) {
                $this->import_template_to_page($template_data, $target_page_id);
                
                return array(
                    'success' => true,
                    'message' => 'Library template imported to page successfully',
                    'page_id' => $target_page_id,
                    'template_id' => $template_id
                );
            } else {
                // Create new page with template
                $new_page = wp_insert_post(array(
                    'post_title' => 'New Page from Library Template',
                    'post_type' => 'page',
                    'post_status' => 'draft',
                    'meta_input' => array(
                        '_elementor_edit_mode' => 'builder',
                        '_elementor_template_type' => 'wp-page'
                    )
                ));
                
                if (!is_wp_error($new_page)) {
                    $this->import_template_to_page($template_data, $new_page);
                    
                    return array(
                        'success' => true,
                        'message' => 'New page created with library template',
                        'page_id' => $new_page,
                        'template_id' => $template_id
                    );
                } else {
                    return new WP_Error('page_creation_failed', 'Failed to create new page', array('status' => 500));
                }
            }
            
        } catch (Exception $e) {
            return new WP_Error('import_failed', 'Library template import failed: ' . $e->getMessage(), array('status' => 500));
        }
    }
    
    /**
     * Get page Elementor data for editing
     */
    public function get_page_elementor_data($page_id) {
        if (!class_exists('Elementor\Plugin')) {
            return new WP_Error('elementor_not_active', 'Elementor is not active', array('status' => 404));
        }
        
        $elementor_data = get_post_meta($page_id, '_elementor_data', true);
        $edit_mode = get_post_meta($page_id, '_elementor_edit_mode', true);
        
        return array(
            'page_id' => $page_id,
            'elementor_data' => $elementor_data,
            'edit_mode' => $edit_mode,
            'is_built_with_elementor' => !empty($edit_mode)
        );
    }
    
    /**
     * Update page Elementor data
     */
    public function update_page_elementor_data($page_id, $elementor_data) {
        if (!class_exists('Elementor\Plugin')) {
            return new WP_Error('elementor_not_active', 'Elementor is not active', array('status' => 404));
        }
        
        try {
            // Validate and sanitize the Elementor data
            if (is_string($elementor_data)) {
                $elementor_data = json_decode($elementor_data, true);
            }
            
            if (!is_array($elementor_data)) {
                return new WP_Error('invalid_data', 'Invalid Elementor data format', array('status' => 400));
            }
            
            update_post_meta($page_id, '_elementor_data', $elementor_data);
            update_post_meta($page_id, '_elementor_edit_mode', 'builder');
            
            // Clear Elementor cache
            \Elementor\Plugin::$instance->files_manager->clear_cache();
            
            return array(
                'success' => true,
                'message' => 'Page Elementor data updated successfully',
                'page_id' => $page_id
            );
            
        } catch (Exception $e) {
            return new WP_Error('update_failed', 'Failed to update Elementor data: ' . $e->getMessage(), array('status' => 500));
        }
    }
    
    /**
     * Convert page to Elementor
     */
    public function convert_page_to_elementor($page_id) {
        if (!class_exists('Elementor\Plugin')) {
            return new WP_Error('elementor_not_active', 'Elementor is not active', array('status' => 404));
        }
        
        // Get current page content
        $post = get_post($page_id);
        if (!$post) {
            return new WP_Error('page_not_found', 'Page not found', array('status' => 404));
        }
        
        // Convert content to Elementor format (basic text widget)
        $elementor_data = array(
            array(
                'id' => \Elementor\Utils::generate_random_string(),
                'elType' => 'section',
                'elements' => array(
                    array(
                        'id' => \Elementor\Utils::generate_random_string(),
                        'elType' => 'column',
                        'elements' => array(
                            array(
                                'id' => \Elementor\Utils::generate_random_string(),
                                'elType' => 'widget',
                                'widgetType' => 'text-editor',
                                'settings' => array(
                                    'editor' => $post->post_content
                                )
                            )
                        )
                    )
                )
            )
        );
        
        update_post_meta($page_id, '_elementor_data', $elementor_data);
        update_post_meta($page_id, '_elementor_edit_mode', 'builder');
        
        return array(
            'success' => true,
            'message' => 'Page converted to Elementor successfully',
            'page_id' => $page_id
        );
    }
    
    /**
     * Get available Elementor widgets
     */
    public function get_available_widgets() {
        if (!class_exists('Elementor\Plugin')) {
            return new WP_Error('elementor_not_active', 'Elementor is not active', array('status' => 404));
        }
        
        $widgets_manager = \Elementor\Plugin::$instance->widgets_manager;
        $widget_types = $widgets_manager->get_widget_types();
        
        $widgets = array();
        foreach ($widget_types as $widget_type => $widget_class) {
            $widgets[] = array(
                'name' => $widget_type,
                'title' => $widget_class->get_title(),
                'icon' => $widget_class->get_icon(),
                'categories' => $widget_class->get_categories(),
                'keywords' => $widget_class->get_keywords()
            );
        }
        
        return array(
            'widgets' => $widgets,
            'count' => count($widgets)
        );
    }
}