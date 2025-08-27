<?php

if (!defined('ABSPATH')) {
    exit;
}

class Content_Manager {
    
    private $api_key;
    
    public function __construct() {
        $this->api_key = get_option('claude_wp_mcp_api_key');
    }
    
    /**
     * Get all posts with pagination
     */
    public function get_posts($post_type = 'post', $page = 1, $per_page = 20, $status = 'publish') {
        $args = array(
            'post_type' => $post_type,
            'post_status' => $status,
            'posts_per_page' => $per_page,
            'paged' => $page,
            'orderby' => 'date',
            'order' => 'DESC'
        );
        
        $query = new WP_Query($args);
        $posts = array();
        
        foreach ($query->posts as $post) {
            $posts[] = $this->format_post($post);
        }
        
        return array(
            'posts' => $posts,
            'total' => $query->found_posts,
            'pages' => $query->max_num_pages,
            'current_page' => $page,
            'per_page' => $per_page
        );
    }
    
    /**
     * Get single post by ID
     */
    public function get_post($post_id) {
        $post = get_post($post_id);
        
        if (!$post) {
            return new WP_Error('post_not_found', 'Post not found', array('status' => 404));
        }
        
        return $this->format_post($post);
    }
    
    /**
     * Create new post
     */
    public function create_post($post_data) {
        $defaults = array(
            'post_title' => '',
            'post_content' => '',
            'post_excerpt' => '',
            'post_status' => 'draft',
            'post_type' => 'post',
            'post_author' => get_current_user_id(),
            'comment_status' => 'open',
            'ping_status' => 'open',
            'meta_input' => array()
        );
        
        $post_data = wp_parse_args($post_data, $defaults);
        
        // Create the post
        $post_id = wp_insert_post($post_data);
        
        if (is_wp_error($post_id)) {
            return new WP_Error('post_creation_failed', $post_id->get_error_message(), array('status' => 500));
        }
        
        // Set featured image if provided
        if (!empty($post_data['featured_image_url'])) {
            $this->set_featured_image_from_url($post_id, $post_data['featured_image_url']);
        } elseif (!empty($post_data['featured_image_id'])) {
            set_post_thumbnail($post_id, $post_data['featured_image_id']);
        }
        
        // Set categories if provided
        if (!empty($post_data['categories'])) {
            wp_set_post_categories($post_id, $post_data['categories']);
        }
        
        // Set tags if provided
        if (!empty($post_data['tags'])) {
            wp_set_post_tags($post_id, $post_data['tags']);
        }
        
        // Set custom taxonomies if provided
        if (!empty($post_data['taxonomies'])) {
            foreach ($post_data['taxonomies'] as $taxonomy => $terms) {
                wp_set_post_terms($post_id, $terms, $taxonomy);
            }
        }
        
        return array(
            'success' => true,
            'post_id' => $post_id,
            'message' => 'Post created successfully',
            'post' => $this->format_post(get_post($post_id))
        );
    }
    
    /**
     * Update existing post
     */
    public function update_post($post_id, $post_data) {
        $post = get_post($post_id);
        
        if (!$post) {
            return new WP_Error('post_not_found', 'Post not found', array('status' => 404));
        }
        
        $post_data['ID'] = $post_id;
        
        $updated_post = wp_update_post($post_data);
        
        if (is_wp_error($updated_post)) {
            return new WP_Error('post_update_failed', $updated_post->get_error_message(), array('status' => 500));
        }
        
        // Update featured image if provided
        if (isset($post_data['featured_image_url'])) {
            $this->set_featured_image_from_url($post_id, $post_data['featured_image_url']);
        } elseif (isset($post_data['featured_image_id'])) {
            set_post_thumbnail($post_id, $post_data['featured_image_id']);
        }
        
        // Update categories if provided
        if (isset($post_data['categories'])) {
            wp_set_post_categories($post_id, $post_data['categories']);
        }
        
        // Update tags if provided
        if (isset($post_data['tags'])) {
            wp_set_post_tags($post_id, $post_data['tags']);
        }
        
        return array(
            'success' => true,
            'post_id' => $post_id,
            'message' => 'Post updated successfully',
            'post' => $this->format_post(get_post($post_id))
        );
    }
    
    /**
     * Delete post
     */
    public function delete_post($post_id, $force = false) {
        $post = get_post($post_id);
        
        if (!$post) {
            return new WP_Error('post_not_found', 'Post not found', array('status' => 404));
        }
        
        $result = wp_delete_post($post_id, $force);
        
        if (!$result) {
            return new WP_Error('post_deletion_failed', 'Post deletion failed', array('status' => 500));
        }
        
        return array(
            'success' => true,
            'message' => $force ? 'Post permanently deleted' : 'Post moved to trash'
        );
    }
    
    /**
     * Get pages
     */
    public function get_pages($page = 1, $per_page = 20, $status = 'publish') {
        return $this->get_posts('page', $page, $per_page, $status);
    }
    
    /**
     * Create new page
     */
    public function create_page($page_data) {
        $page_data['post_type'] = 'page';
        return $this->create_post($page_data);
    }
    
    /**
     * Update page
     */
    public function update_page($page_id, $page_data) {
        return $this->update_post($page_id, $page_data);
    }
    
    /**
     * Get categories
     */
    public function get_categories() {
        $categories = get_categories(array(
            'hide_empty' => false
        ));
        
        $formatted_categories = array();
        foreach ($categories as $category) {
            $formatted_categories[] = array(
                'id' => $category->term_id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'parent' => $category->parent,
                'count' => $category->count,
                'link' => get_category_link($category->term_id)
            );
        }
        
        return array(
            'categories' => $formatted_categories,
            'count' => count($formatted_categories)
        );
    }
    
    /**
     * Create category
     */
    public function create_category($category_data) {
        $result = wp_insert_term(
            $category_data['name'],
            'category',
            array(
                'description' => $category_data['description'] ?? '',
                'slug' => $category_data['slug'] ?? '',
                'parent' => $category_data['parent'] ?? 0
            )
        );
        
        if (is_wp_error($result)) {
            return new WP_Error('category_creation_failed', $result->get_error_message(), array('status' => 500));
        }
        
        return array(
            'success' => true,
            'category_id' => $result['term_id'],
            'message' => 'Category created successfully'
        );
    }
    
    /**
     * Get tags
     */
    public function get_tags() {
        $tags = get_tags(array(
            'hide_empty' => false
        ));
        
        $formatted_tags = array();
        foreach ($tags as $tag) {
            $formatted_tags[] = array(
                'id' => $tag->term_id,
                'name' => $tag->name,
                'slug' => $tag->slug,
                'description' => $tag->description,
                'count' => $tag->count,
                'link' => get_tag_link($tag->term_id)
            );
        }
        
        return array(
            'tags' => $formatted_tags,
            'count' => count($formatted_tags)
        );
    }
    
    /**
     * Create tag
     */
    public function create_tag($tag_data) {
        $result = wp_insert_term(
            $tag_data['name'],
            'post_tag',
            array(
                'description' => $tag_data['description'] ?? '',
                'slug' => $tag_data['slug'] ?? ''
            )
        );
        
        if (is_wp_error($result)) {
            return new WP_Error('tag_creation_failed', $result->get_error_message(), array('status' => 500));
        }
        
        return array(
            'success' => true,
            'tag_id' => $result['term_id'],
            'message' => 'Tag created successfully'
        );
    }
    
    /**
     * Search posts
     */
    public function search_posts($search_term, $post_type = 'post', $page = 1, $per_page = 20) {
        $args = array(
            's' => $search_term,
            'post_type' => $post_type,
            'post_status' => 'publish',
            'posts_per_page' => $per_page,
            'paged' => $page
        );
        
        $query = new WP_Query($args);
        $posts = array();
        
        foreach ($query->posts as $post) {
            $posts[] = $this->format_post($post);
        }
        
        return array(
            'posts' => $posts,
            'total' => $query->found_posts,
            'pages' => $query->max_num_pages,
            'current_page' => $page,
            'per_page' => $per_page,
            'search_term' => $search_term
        );
    }
    
    /**
     * Bulk update posts
     */
    public function bulk_update_posts($post_ids, $update_data) {
        $results = array();
        
        foreach ($post_ids as $post_id) {
            $update_data['ID'] = $post_id;
            $result = wp_update_post($update_data);
            
            $results[] = array(
                'post_id' => $post_id,
                'success' => !is_wp_error($result),
                'message' => is_wp_error($result) ? $result->get_error_message() : 'Updated successfully'
            );
        }
        
        return array(
            'results' => $results,
            'total_processed' => count($post_ids)
        );
    }
    
    /**
     * Get post revisions
     */
    public function get_post_revisions($post_id) {
        $revisions = wp_get_post_revisions($post_id);
        $formatted_revisions = array();
        
        foreach ($revisions as $revision) {
            $formatted_revisions[] = array(
                'id' => $revision->ID,
                'date' => $revision->post_date,
                'author' => get_the_author_meta('display_name', $revision->post_author),
                'title' => $revision->post_title,
                'excerpt' => wp_trim_words($revision->post_content, 20)
            );
        }
        
        return array(
            'revisions' => $formatted_revisions,
            'count' => count($formatted_revisions)
        );
    }
    
    /**
     * Restore post revision
     */
    public function restore_post_revision($revision_id) {
        $result = wp_restore_post_revision($revision_id);
        
        if (!$result) {
            return new WP_Error('revision_restore_failed', 'Failed to restore revision', array('status' => 500));
        }
        
        return array(
            'success' => true,
            'post_id' => $result,
            'message' => 'Revision restored successfully'
        );
    }
    
    /**
     * Get post meta
     */
    public function get_post_meta($post_id, $meta_key = '') {
        if (empty($meta_key)) {
            $meta = get_post_meta($post_id);
            
            // Unserialize single values
            foreach ($meta as $key => $values) {
                if (count($values) === 1) {
                    $meta[$key] = maybe_unserialize($values[0]);
                }
            }
            
            return array(
                'post_id' => $post_id,
                'meta' => $meta
            );
        } else {
            $meta_value = get_post_meta($post_id, $meta_key, true);
            
            return array(
                'post_id' => $post_id,
                'meta_key' => $meta_key,
                'meta_value' => $meta_value
            );
        }
    }
    
    /**
     * Update post meta
     */
    public function update_post_meta($post_id, $meta_key, $meta_value) {
        $result = update_post_meta($post_id, $meta_key, $meta_value);
        
        return array(
            'success' => $result !== false,
            'post_id' => $post_id,
            'meta_key' => $meta_key,
            'message' => $result !== false ? 'Meta updated successfully' : 'Meta update failed'
        );
    }
    
    /**
     * Delete post meta
     */
    public function delete_post_meta($post_id, $meta_key, $meta_value = '') {
        $result = delete_post_meta($post_id, $meta_key, $meta_value);
        
        return array(
            'success' => $result,
            'post_id' => $post_id,
            'meta_key' => $meta_key,
            'message' => $result ? 'Meta deleted successfully' : 'Meta deletion failed'
        );
    }
    
    /**
     * Format post object for API response
     */
    private function format_post($post) {
        $author = get_userdata($post->post_author);
        
        return array(
            'id' => $post->ID,
            'title' => $post->post_title,
            'content' => $post->post_content,
            'excerpt' => $post->post_excerpt,
            'status' => $post->post_status,
            'type' => $post->post_type,
            'slug' => $post->post_name,
            'date' => $post->post_date,
            'date_gmt' => $post->post_date_gmt,
            'modified' => $post->post_modified,
            'modified_gmt' => $post->post_modified_gmt,
            'author' => array(
                'id' => $post->post_author,
                'name' => $author ? $author->display_name : 'Unknown',
                'email' => $author ? $author->user_email : ''
            ),
            'parent' => $post->post_parent,
            'menu_order' => $post->menu_order,
            'comment_status' => $post->comment_status,
            'ping_status' => $post->ping_status,
            'featured_image' => $this->get_featured_image_data($post->ID),
            'categories' => $this->get_post_categories($post->ID),
            'tags' => $this->get_post_tags($post->ID),
            'permalink' => get_permalink($post->ID),
            'edit_link' => get_edit_post_link($post->ID),
            'meta' => get_post_meta($post->ID)
        );
    }
    
    /**
     * Get featured image data
     */
    private function get_featured_image_data($post_id) {
        $featured_image_id = get_post_thumbnail_id($post_id);
        
        if (!$featured_image_id) {
            return null;
        }
        
        return array(
            'id' => $featured_image_id,
            'url' => wp_get_attachment_image_url($featured_image_id, 'full'),
            'thumbnail' => wp_get_attachment_image_url($featured_image_id, 'thumbnail'),
            'alt' => get_post_meta($featured_image_id, '_wp_attachment_image_alt', true),
            'caption' => wp_get_attachment_caption($featured_image_id)
        );
    }
    
    /**
     * Get post categories
     */
    private function get_post_categories($post_id) {
        $categories = wp_get_post_categories($post_id);
        $formatted_categories = array();
        
        foreach ($categories as $cat_id) {
            $category = get_category($cat_id);
            $formatted_categories[] = array(
                'id' => $category->term_id,
                'name' => $category->name,
                'slug' => $category->slug
            );
        }
        
        return $formatted_categories;
    }
    
    /**
     * Get post tags
     */
    private function get_post_tags($post_id) {
        $tags = wp_get_post_tags($post_id);
        $formatted_tags = array();
        
        foreach ($tags as $tag) {
            $formatted_tags[] = array(
                'id' => $tag->term_id,
                'name' => $tag->name,
                'slug' => $tag->slug
            );
        }
        
        return $formatted_tags;
    }
    
    /**
     * Set featured image from URL
     */
    private function set_featured_image_from_url($post_id, $image_url) {
        if (!function_exists('media_handle_upload')) {
            require_once(ABSPATH . 'wp-admin/includes/media.php');
            require_once(ABSPATH . 'wp-admin/includes/file.php');
            require_once(ABSPATH . 'wp-admin/includes/image.php');
        }
        
        $tmp = download_url($image_url);
        
        if (is_wp_error($tmp)) {
            return false;
        }
        
        $file_array = array(
            'name' => basename($image_url),
            'tmp_name' => $tmp
        );
        
        $attachment_id = media_handle_sideload($file_array, $post_id);
        
        if (is_wp_error($attachment_id)) {
            @unlink($file_array['tmp_name']);
            return false;
        }
        
        set_post_thumbnail($post_id, $attachment_id);
        return $attachment_id;
    }
}