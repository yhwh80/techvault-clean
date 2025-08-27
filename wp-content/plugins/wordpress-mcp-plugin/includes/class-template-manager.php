<?php

if (!defined('ABSPATH')) {
    exit;
}

class Template_Manager {
    
    private $api_key;
    
    public function __construct() {
        $this->api_key = get_option('claude_wp_mcp_api_key');
    }
    
    /**
     * Get all themes
     */
    public function get_themes() {
        $themes = wp_get_themes();
        $formatted_themes = array();
        
        foreach ($themes as $stylesheet => $theme) {
            $formatted_themes[] = array(
                'stylesheet' => $stylesheet,
                'name' => $theme->get('Name'),
                'description' => $theme->get('Description'),
                'author' => $theme->get('Author'),
                'version' => $theme->get('Version'),
                'template' => $theme->get('Template'),
                'status' => $theme->get('Status'),
                'tags' => $theme->get('Tags'),
                'text_domain' => $theme->get('TextDomain'),
                'domain_path' => $theme->get('DomainPath'),
                'screenshot' => $theme->get_screenshot() ? $theme->get_screenshot() : null,
                'active' => ($stylesheet === get_stylesheet()),
                'parent' => $theme->parent() ? $theme->parent()->get('Name') : null
            );
        }
        
        return array(
            'themes' => $formatted_themes,
            'count' => count($formatted_themes),
            'active_theme' => get_stylesheet()
        );
    }
    
    /**
     * Get active theme details
     */
    public function get_active_theme() {
        $theme = wp_get_theme();
        
        return array(
            'stylesheet' => get_stylesheet(),
            'template' => get_template(),
            'name' => $theme->get('Name'),
            'description' => $theme->get('Description'),
            'author' => $theme->get('Author'),
            'version' => $theme->get('Version'),
            'template_directory' => get_template_directory(),
            'stylesheet_directory' => get_stylesheet_directory(),
            'template_directory_uri' => get_template_directory_uri(),
            'stylesheet_directory_uri' => get_stylesheet_directory_uri(),
            'screenshot' => $theme->get_screenshot(),
            'tags' => $theme->get('Tags'),
            'customizer_url' => admin_url('customize.php'),
            'theme_mods' => get_theme_mods(),
            'menu_locations' => get_nav_menu_locations(),
            'sidebars' => $GLOBALS['wp_registered_sidebars'] ?? array()
        );
    }
    
    /**
     * Switch theme
     */
    public function switch_theme($stylesheet) {
        $theme = wp_get_theme($stylesheet);
        
        if (!$theme->exists()) {
            return new WP_Error('theme_not_found', 'Theme not found', array('status' => 404));
        }
        
        $previous_theme = get_stylesheet();
        
        // Switch the theme
        switch_theme($stylesheet);
        
        // Trigger theme switch hooks
        do_action('switch_theme', get_stylesheet(), $theme, $previous_theme);
        
        return array(
            'success' => true,
            'message' => 'Theme switched successfully',
            'previous_theme' => $previous_theme,
            'new_theme' => $stylesheet,
            'theme_name' => $theme->get('Name')
        );
    }
    
    /**
     * Get theme customizer settings
     */
    public function get_theme_customizer_settings() {
        $theme_mods = get_theme_mods();
        $customizer_settings = get_option('theme_mods_' . get_stylesheet(), array());
        
        // Get customizer sections and panels
        $wp_customize = new WP_Customize_Manager();
        $wp_customize->setup_theme();
        
        $sections = array();
        foreach ($wp_customize->sections() as $section_id => $section) {
            $sections[$section_id] = array(
                'title' => $section->title,
                'description' => $section->description,
                'priority' => $section->priority,
                'panel' => $section->panel
            );
        }
        
        $panels = array();
        foreach ($wp_customize->panels() as $panel_id => $panel) {
            $panels[$panel_id] = array(
                'title' => $panel->title,
                'description' => $panel->description,
                'priority' => $panel->priority
            );
        }
        
        return array(
            'theme_mods' => $theme_mods,
            'customizer_settings' => $customizer_settings,
            'sections' => $sections,
            'panels' => $panels,
            'customizer_url' => admin_url('customize.php')
        );
    }
    
    /**
     * Update theme customizer settings
     */
    public function update_theme_customizer_settings($settings) {
        $current_mods = get_theme_mods();
        $updated_mods = array_merge($current_mods, $settings);
        
        // Update theme mods
        foreach ($settings as $setting => $value) {
            set_theme_mod($setting, $value);
        }
        
        return array(
            'success' => true,
            'message' => 'Theme customizer settings updated',
            'updated_settings' => $settings,
            'all_mods' => get_theme_mods()
        );
    }
    
    /**
     * Get theme templates
     */
    public function get_theme_templates() {
        $theme = wp_get_theme();
        $templates = $theme->get_files('php', 1);
        
        $template_hierarchy = array(
            'index.php' => 'Main Index Template',
            'front-page.php' => 'Front Page Template',
            'home.php' => 'Blog Home Page Template',
            'single.php' => 'Single Post Template',
            'page.php' => 'Page Template',
            'archive.php' => 'Archive Template',
            'search.php' => 'Search Results Template',
            'category.php' => 'Category Archive Template',
            'tag.php' => 'Tag Archive Template',
            'author.php' => 'Author Archive Template',
            'date.php' => 'Date Archive Template',
            '404.php' => '404 Error Template',
            'header.php' => 'Header Template',
            'footer.php' => 'Footer Template',
            'sidebar.php' => 'Sidebar Template',
            'functions.php' => 'Theme Functions',
            'style.css' => 'Main Stylesheet'
        );
        
        $formatted_templates = array();
        
        foreach ($templates as $template => $path) {
            $template_name = basename($template);
            $description = isset($template_hierarchy[$template_name]) 
                ? $template_hierarchy[$template_name] 
                : ucwords(str_replace(array('-', '_', '.php'), array(' ', ' ', ''), $template_name));
            
            $formatted_templates[] = array(
                'file' => $template,
                'name' => $template_name,
                'description' => $description,
                'path' => $path,
                'size' => file_exists($path) ? filesize($path) : 0,
                'modified' => file_exists($path) ? filemtime($path) : 0,
                'editable' => is_writable($path)
            );
        }
        
        return array(
            'templates' => $formatted_templates,
            'count' => count($formatted_templates),
            'theme_directory' => get_stylesheet_directory()
        );
    }
    
    /**
     * Get template content
     */
    public function get_template_content($template_file) {
        $theme_directory = get_stylesheet_directory();
        $template_path = $theme_directory . '/' . ltrim($template_file, '/');
        
        // Security check
        if (!$this->is_template_file_safe($template_path, $theme_directory)) {
            return new WP_Error('invalid_template', 'Invalid template file path', array('status' => 400));
        }
        
        if (!file_exists($template_path)) {
            return new WP_Error('template_not_found', 'Template file not found', array('status' => 404));
        }
        
        $content = file_get_contents($template_path);
        
        return array(
            'file' => $template_file,
            'content' => $content,
            'size' => strlen($content),
            'modified' => filemtime($template_path),
            'editable' => is_writable($template_path)
        );
    }
    
    /**
     * Update template content
     */
    public function update_template_content($template_file, $content) {
        $theme_directory = get_stylesheet_directory();
        $template_path = $theme_directory . '/' . ltrim($template_file, '/');
        
        // Security check
        if (!$this->is_template_file_safe($template_path, $theme_directory)) {
            return new WP_Error('invalid_template', 'Invalid template file path', array('status' => 400));
        }
        
        if (!is_writable($template_path)) {
            return new WP_Error('template_not_writable', 'Template file is not writable', array('status' => 403));
        }
        
        // Backup the original file
        $backup_path = $template_path . '.backup.' . time();
        if (file_exists($template_path)) {
            copy($template_path, $backup_path);
        }
        
        $result = file_put_contents($template_path, $content);
        
        if ($result === false) {
            return new WP_Error('template_update_failed', 'Failed to update template file', array('status' => 500));
        }
        
        return array(
            'success' => true,
            'message' => 'Template updated successfully',
            'file' => $template_file,
            'size' => $result,
            'backup' => basename($backup_path)
        );
    }
    
    /**
     * Create new template file
     */
    public function create_template_file($template_file, $content = '') {
        $theme_directory = get_stylesheet_directory();
        $template_path = $theme_directory . '/' . ltrim($template_file, '/');
        
        // Security check
        if (!$this->is_template_file_safe($template_path, $theme_directory)) {
            return new WP_Error('invalid_template', 'Invalid template file path', array('status' => 400));
        }
        
        if (file_exists($template_path)) {
            return new WP_Error('template_exists', 'Template file already exists', array('status' => 409));
        }
        
        $result = file_put_contents($template_path, $content);
        
        if ($result === false) {
            return new WP_Error('template_creation_failed', 'Failed to create template file', array('status' => 500));
        }
        
        return array(
            'success' => true,
            'message' => 'Template file created successfully',
            'file' => $template_file,
            'size' => $result
        );
    }
    
    /**
     * Get page templates
     */
    public function get_page_templates() {
        $templates = get_page_templates();
        $formatted_templates = array();
        
        foreach ($templates as $name => $file) {
            $formatted_templates[] = array(
                'name' => $name,
                'file' => $file,
                'path' => get_stylesheet_directory() . '/' . $file
            );
        }
        
        return array(
            'page_templates' => $formatted_templates,
            'count' => count($formatted_templates)
        );
    }
    
    /**
     * Get menus
     */
    public function get_menus() {
        $menus = wp_get_nav_menus();
        $menu_locations = get_nav_menu_locations();
        $registered_menus = get_registered_nav_menus();
        
        $formatted_menus = array();
        
        foreach ($menus as $menu) {
            $menu_items = wp_get_nav_menu_items($menu->term_id);
            
            $formatted_items = array();
            foreach ($menu_items as $item) {
                $formatted_items[] = array(
                    'id' => $item->ID,
                    'title' => $item->title,
                    'url' => $item->url,
                    'target' => $item->target,
                    'classes' => $item->classes,
                    'parent' => $item->menu_item_parent,
                    'order' => $item->menu_order,
                    'type' => $item->type,
                    'type_label' => $item->type_label,
                    'object' => $item->object,
                    'object_id' => $item->object_id
                );
            }
            
            $formatted_menus[] = array(
                'id' => $menu->term_id,
                'name' => $menu->name,
                'slug' => $menu->slug,
                'description' => $menu->description,
                'count' => $menu->count,
                'items' => $formatted_items,
                'locations' => array_keys($menu_locations, $menu->term_id)
            );
        }
        
        return array(
            'menus' => $formatted_menus,
            'menu_locations' => $menu_locations,
            'registered_menus' => $registered_menus,
            'count' => count($formatted_menus)
        );
    }
    
    /**
     * Get widgets and sidebars
     */
    public function get_widgets_and_sidebars() {
        global $wp_registered_sidebars, $wp_registered_widgets, $wp_registered_widget_controls;
        
        $sidebars_widgets = wp_get_sidebars_widgets();
        $formatted_sidebars = array();
        
        foreach ($wp_registered_sidebars as $sidebar_id => $sidebar) {
            $widgets_in_sidebar = isset($sidebars_widgets[$sidebar_id]) ? $sidebars_widgets[$sidebar_id] : array();
            
            $formatted_widgets = array();
            foreach ($widgets_in_sidebar as $widget_id) {
                if (isset($wp_registered_widgets[$widget_id])) {
                    $widget = $wp_registered_widgets[$widget_id];
                    $formatted_widgets[] = array(
                        'id' => $widget_id,
                        'name' => $widget['name'],
                        'callback' => is_array($widget['callback']) ? get_class($widget['callback'][0]) : $widget['callback']
                    );
                }
            }
            
            $formatted_sidebars[] = array(
                'id' => $sidebar_id,
                'name' => $sidebar['name'],
                'description' => $sidebar['description'],
                'class' => $sidebar['class'],
                'before_widget' => $sidebar['before_widget'],
                'after_widget' => $sidebar['after_widget'],
                'before_title' => $sidebar['before_title'],
                'after_title' => $sidebar['after_title'],
                'widgets' => $formatted_widgets
            );
        }
        
        // Format available widgets
        $available_widgets = array();
        foreach ($wp_registered_widgets as $widget_id => $widget) {
            $available_widgets[] = array(
                'id' => $widget_id,
                'name' => $widget['name'],
                'description' => isset($widget['description']) ? $widget['description'] : ''
            );
        }
        
        return array(
            'sidebars' => $formatted_sidebars,
            'available_widgets' => $available_widgets,
            'sidebar_count' => count($formatted_sidebars),
            'widget_count' => count($available_widgets)
        );
    }
    
    /**
     * Check if template file path is safe
     */
    private function is_template_file_safe($template_path, $theme_directory) {
        // Normalize paths
        $template_path = wp_normalize_path($template_path);
        $theme_directory = wp_normalize_path($theme_directory);
        
        // Check if the file is within the theme directory
        if (strpos($template_path, $theme_directory) !== 0) {
            return false;
        }
        
        // Check for directory traversal
        if (strpos($template_path, '..') !== false) {
            return false;
        }
        
        // Only allow certain file extensions
        $allowed_extensions = array('php', 'css', 'js', 'txt');
        $file_extension = pathinfo($template_path, PATHINFO_EXTENSION);
        
        if (!in_array(strtolower($file_extension), $allowed_extensions)) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Get theme options and settings
     */
    public function get_theme_options() {
        $theme_slug = get_stylesheet();
        $theme_options = array();
        
        // Get theme-specific options
        $theme_options['theme_mods'] = get_theme_mods();
        $theme_options['custom_css'] = wp_get_custom_css();
        $theme_options['custom_logo'] = get_theme_mod('custom_logo');
        $theme_options['site_icon'] = get_option('site_icon');
        
        // Get common theme settings
        $common_settings = array(
            'blogname' => get_option('blogname'),
            'blogdescription' => get_option('blogdescription'),
            'show_on_front' => get_option('show_on_front'),
            'page_on_front' => get_option('page_on_front'),
            'page_for_posts' => get_option('page_for_posts'),
            'posts_per_page' => get_option('posts_per_page'),
            'date_format' => get_option('date_format'),
            'time_format' => get_option('time_format'),
            'start_of_week' => get_option('start_of_week')
        );
        
        $theme_options['site_settings'] = $common_settings;
        
        return $theme_options;
    }
    
    /**
     * Update theme options
     */
    public function update_theme_options($options) {
        $updated = array();
        
        foreach ($options as $option => $value) {
            if ($option === 'theme_mods') {
                foreach ($value as $mod => $mod_value) {
                    set_theme_mod($mod, $mod_value);
                    $updated['theme_mods'][$mod] = $mod_value;
                }
            } elseif ($option === 'custom_css') {
                wp_update_custom_css_post($value);
                $updated['custom_css'] = $value;
            } else {
                update_option($option, $value);
                $updated[$option] = $value;
            }
        }
        
        return array(
            'success' => true,
            'message' => 'Theme options updated successfully',
            'updated_options' => $updated
        );
    }
}