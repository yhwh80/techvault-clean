<?php

if (!defined('ABSPATH')) {
    exit;
}

class WooCommerce_Bridge {
    
    private $api_key;
    
    public function __construct() {
        $this->api_key = get_option('claude_wp_mcp_api_key');
    }
    
    /**
     * Check if WooCommerce is active
     */
    private function is_woocommerce_active() {
        return class_exists('WooCommerce');
    }
    
    /**
     * Get all products with pagination
     */
    public function get_products($page = 1, $per_page = 20, $search = '', $category = '') {
        if (!$this->is_woocommerce_active()) {
            return new WP_Error('woocommerce_not_active', 'WooCommerce is not active', array('status' => 404));
        }
        
        $args = array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => $per_page,
            'paged' => $page,
            'meta_query' => array(
                array(
                    'key' => '_visibility',
                    'value' => array('hidden'),
                    'compare' => 'NOT IN'
                )
            )
        );
        
        if (!empty($search)) {
            $args['s'] = $search;
        }
        
        if (!empty($category)) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'slug',
                    'terms' => $category
                )
            );
        }
        
        $products_query = new WP_Query($args);
        $products = array();
        
        foreach ($products_query->posts as $product_post) {
            $product = wc_get_product($product_post->ID);
            
            $products[] = array(
                'id' => $product->get_id(),
                'name' => $product->get_name(),
                'slug' => $product->get_slug(),
                'status' => $product->get_status(),
                'featured' => $product->get_featured(),
                'catalog_visibility' => $product->get_catalog_visibility(),
                'description' => $product->get_description(),
                'short_description' => $product->get_short_description(),
                'sku' => $product->get_sku(),
                'price' => $product->get_price(),
                'regular_price' => $product->get_regular_price(),
                'sale_price' => $product->get_sale_price(),
                'date_on_sale_from' => $product->get_date_on_sale_from(),
                'date_on_sale_to' => $product->get_date_on_sale_to(),
                'total_sales' => $product->get_total_sales(),
                'manage_stock' => $product->get_manage_stock(),
                'stock_quantity' => $product->get_stock_quantity(),
                'stock_status' => $product->get_stock_status(),
                'backorders' => $product->get_backorders(),
                'weight' => $product->get_weight(),
                'dimensions' => $product->get_dimensions(false),
                'reviews_allowed' => $product->get_reviews_allowed(),
                'average_rating' => $product->get_average_rating(),
                'rating_count' => $product->get_rating_count(),
                'categories' => wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'names')),
                'tags' => wp_get_post_terms($product->get_id(), 'product_tag', array('fields' => 'names')),
                'images' => $this->get_product_images($product),
                'attributes' => $this->get_product_attributes($product),
                'download_expiry' => $product->get_download_expiry(),
                'download_limit' => $product->get_download_limit(),
                'downloadable' => $product->get_downloadable(),
                'virtual' => $product->get_virtual()
            );
        }
        
        return array(
            'products' => $products,
            'total' => $products_query->found_posts,
            'pages' => $products_query->max_num_pages,
            'current_page' => $page,
            'per_page' => $per_page
        );
    }
    
    /**
     * Get product by ID
     */
    public function get_product($product_id) {
        if (!$this->is_woocommerce_active()) {
            return new WP_Error('woocommerce_not_active', 'WooCommerce is not active', array('status' => 404));
        }
        
        $product = wc_get_product($product_id);
        
        if (!$product) {
            return new WP_Error('product_not_found', 'Product not found', array('status' => 404));
        }
        
        return array(
            'id' => $product->get_id(),
            'name' => $product->get_name(),
            'slug' => $product->get_slug(),
            'status' => $product->get_status(),
            'featured' => $product->get_featured(),
            'catalog_visibility' => $product->get_catalog_visibility(),
            'description' => $product->get_description(),
            'short_description' => $product->get_short_description(),
            'sku' => $product->get_sku(),
            'price' => $product->get_price(),
            'regular_price' => $product->get_regular_price(),
            'sale_price' => $product->get_sale_price(),
            'date_on_sale_from' => $product->get_date_on_sale_from(),
            'date_on_sale_to' => $product->get_date_on_sale_to(),
            'total_sales' => $product->get_total_sales(),
            'manage_stock' => $product->get_manage_stock(),
            'stock_quantity' => $product->get_stock_quantity(),
            'stock_status' => $product->get_stock_status(),
            'backorders' => $product->get_backorders(),
            'weight' => $product->get_weight(),
            'dimensions' => $product->get_dimensions(false),
            'reviews_allowed' => $product->get_reviews_allowed(),
            'average_rating' => $product->get_average_rating(),
            'rating_count' => $product->get_rating_count(),
            'categories' => wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'names')),
            'tags' => wp_get_post_terms($product->get_id(), 'product_tag', array('fields' => 'names')),
            'images' => $this->get_product_images($product),
            'attributes' => $this->get_product_attributes($product),
            'download_expiry' => $product->get_download_expiry(),
            'download_limit' => $product->get_download_limit(),
            'downloadable' => $product->get_downloadable(),
            'virtual' => $product->get_virtual(),
            'variations' => $this->get_product_variations($product)
        );
    }
    
    /**
     * Create a new product
     */
    public function create_product($product_data) {
        if (!$this->is_woocommerce_active()) {
            return new WP_Error('woocommerce_not_active', 'WooCommerce is not active', array('status' => 404));
        }
        
        try {
            $product = new WC_Product();
            
            // Set basic product data
            $product->set_name($product_data['name'] ?? '');
            $product->set_slug($product_data['slug'] ?? '');
            $product->set_status($product_data['status'] ?? 'publish');
            $product->set_featured($product_data['featured'] ?? false);
            $product->set_catalog_visibility($product_data['catalog_visibility'] ?? 'visible');
            $product->set_description($product_data['description'] ?? '');
            $product->set_short_description($product_data['short_description'] ?? '');
            $product->set_sku($product_data['sku'] ?? '');
            $product->set_price($product_data['price'] ?? '');
            $product->set_regular_price($product_data['regular_price'] ?? '');
            $product->set_sale_price($product_data['sale_price'] ?? '');
            
            // Stock management
            $product->set_manage_stock($product_data['manage_stock'] ?? false);
            $product->set_stock_quantity($product_data['stock_quantity'] ?? null);
            $product->set_stock_status($product_data['stock_status'] ?? 'instock');
            $product->set_backorders($product_data['backorders'] ?? 'no');
            
            // Physical properties
            $product->set_weight($product_data['weight'] ?? '');
            if (!empty($product_data['dimensions'])) {
                $product->set_length($product_data['dimensions']['length'] ?? '');
                $product->set_width($product_data['dimensions']['width'] ?? '');
                $product->set_height($product_data['dimensions']['height'] ?? '');
            }
            
            // Reviews and downloads
            $product->set_reviews_allowed($product_data['reviews_allowed'] ?? true);
            $product->set_downloadable($product_data['downloadable'] ?? false);
            $product->set_virtual($product_data['virtual'] ?? false);
            
            if ($product->get_downloadable()) {
                $product->set_download_expiry($product_data['download_expiry'] ?? -1);
                $product->set_download_limit($product_data['download_limit'] ?? -1);
            }
            
            $product_id = $product->save();
            
            // Set categories if provided
            if (!empty($product_data['categories'])) {
                wp_set_post_terms($product_id, $product_data['categories'], 'product_cat');
            }
            
            // Set tags if provided
            if (!empty($product_data['tags'])) {
                wp_set_post_terms($product_id, $product_data['tags'], 'product_tag');
            }
            
            // Set images if provided
            if (!empty($product_data['images'])) {
                $this->set_product_images($product_id, $product_data['images']);
            }
            
            return array(
                'success' => true,
                'product_id' => $product_id,
                'message' => 'Product created successfully'
            );
            
        } catch (Exception $e) {
            return new WP_Error('product_creation_failed', 'Product creation failed: ' . $e->getMessage(), array('status' => 500));
        }
    }
    
    /**
     * Update product by ID
     */
    public function update_product($product_id, $product_data) {
        if (!$this->is_woocommerce_active()) {
            return new WP_Error('woocommerce_not_active', 'WooCommerce is not active', array('status' => 404));
        }
        
        $product = wc_get_product($product_id);
        
        if (!$product) {
            return new WP_Error('product_not_found', 'Product not found', array('status' => 404));
        }
        
        try {
            // Update product fields if provided
            foreach ($product_data as $key => $value) {
                switch ($key) {
                    case 'name':
                        $product->set_name($value);
                        break;
                    case 'description':
                        $product->set_description($value);
                        break;
                    case 'short_description':
                        $product->set_short_description($value);
                        break;
                    case 'price':
                        $product->set_price($value);
                        break;
                    case 'regular_price':
                        $product->set_regular_price($value);
                        break;
                    case 'sale_price':
                        $product->set_sale_price($value);
                        break;
                    case 'stock_quantity':
                        $product->set_stock_quantity($value);
                        break;
                    case 'stock_status':
                        $product->set_stock_status($value);
                        break;
                    case 'featured':
                        $product->set_featured($value);
                        break;
                    case 'status':
                        $product->set_status($value);
                        break;
                }
            }
            
            $product->save();
            
            // Update categories if provided
            if (isset($product_data['categories'])) {
                wp_set_post_terms($product_id, $product_data['categories'], 'product_cat');
            }
            
            // Update tags if provided
            if (isset($product_data['tags'])) {
                wp_set_post_terms($product_id, $product_data['tags'], 'product_tag');
            }
            
            return array(
                'success' => true,
                'product_id' => $product_id,
                'message' => 'Product updated successfully'
            );
            
        } catch (Exception $e) {
            return new WP_Error('product_update_failed', 'Product update failed: ' . $e->getMessage(), array('status' => 500));
        }
    }
    
    /**
     * Delete product by ID
     */
    public function delete_product($product_id, $force = false) {
        if (!$this->is_woocommerce_active()) {
            return new WP_Error('woocommerce_not_active', 'WooCommerce is not active', array('status' => 404));
        }
        
        $product = wc_get_product($product_id);
        
        if (!$product) {
            return new WP_Error('product_not_found', 'Product not found', array('status' => 404));
        }
        
        $result = $product->delete($force);
        
        if ($result) {
            return array(
                'success' => true,
                'message' => $force ? 'Product permanently deleted' : 'Product moved to trash'
            );
        } else {
            return new WP_Error('product_deletion_failed', 'Product deletion failed', array('status' => 500));
        }
    }
    
    /**
     * Get product categories
     */
    public function get_product_categories() {
        if (!$this->is_woocommerce_active()) {
            return new WP_Error('woocommerce_not_active', 'WooCommerce is not active', array('status' => 404));
        }
        
        $categories = get_terms(array(
            'taxonomy' => 'product_cat',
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
                'count' => $category->count
            );
        }
        
        return array(
            'categories' => $formatted_categories,
            'count' => count($formatted_categories)
        );
    }
    
    /**
     * Create product category
     */
    public function create_product_category($category_data) {
        if (!$this->is_woocommerce_active()) {
            return new WP_Error('woocommerce_not_active', 'WooCommerce is not active', array('status' => 404));
        }
        
        $result = wp_insert_term(
            $category_data['name'],
            'product_cat',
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
            'message' => 'Product category created successfully'
        );
    }
    
    /**
     * Get orders with pagination
     */
    public function get_orders($page = 1, $per_page = 20, $status = '') {
        if (!$this->is_woocommerce_active()) {
            return new WP_Error('woocommerce_not_active', 'WooCommerce is not active', array('status' => 404));
        }
        
        $args = array(
            'limit' => $per_page,
            'offset' => ($page - 1) * $per_page,
            'return' => 'objects'
        );
        
        if (!empty($status)) {
            $args['status'] = $status;
        }
        
        $orders = wc_get_orders($args);
        $formatted_orders = array();
        
        foreach ($orders as $order) {
            $formatted_orders[] = array(
                'id' => $order->get_id(),
                'status' => $order->get_status(),
                'currency' => $order->get_currency(),
                'total' => $order->get_total(),
                'date_created' => $order->get_date_created()->date('Y-m-d H:i:s'),
                'billing' => $order->get_billing(),
                'shipping' => $order->get_shipping(),
                'customer_id' => $order->get_customer_id(),
                'order_key' => $order->get_order_key(),
                'payment_method' => $order->get_payment_method(),
                'payment_method_title' => $order->get_payment_method_title(),
                'items_count' => $order->get_item_count(),
                'download_permissions' => $order->has_downloadable_item(),
                'needs_shipping_address' => $order->needs_shipping_address()
            );
        }
        
        // Get total count
        $total_orders = wc_get_orders(array(
            'return' => 'ids',
            'limit' => -1,
            'status' => $status ?: 'any'
        ));
        
        return array(
            'orders' => $formatted_orders,
            'total' => count($total_orders),
            'current_page' => $page,
            'per_page' => $per_page
        );
    }
    
    /**
     * Get product images
     */
    private function get_product_images($product) {
        $images = array();
        
        // Featured image
        $featured_image_id = $product->get_image_id();
        if ($featured_image_id) {
            $images[] = array(
                'id' => $featured_image_id,
                'url' => wp_get_attachment_image_url($featured_image_id, 'full'),
                'thumbnail' => wp_get_attachment_image_url($featured_image_id, 'thumbnail'),
                'alt' => get_post_meta($featured_image_id, '_wp_attachment_image_alt', true),
                'featured' => true
            );
        }
        
        // Gallery images
        $gallery_image_ids = $product->get_gallery_image_ids();
        foreach ($gallery_image_ids as $image_id) {
            $images[] = array(
                'id' => $image_id,
                'url' => wp_get_attachment_image_url($image_id, 'full'),
                'thumbnail' => wp_get_attachment_image_url($image_id, 'thumbnail'),
                'alt' => get_post_meta($image_id, '_wp_attachment_image_alt', true),
                'featured' => false
            );
        }
        
        return $images;
    }
    
    /**
     * Get product attributes
     */
    private function get_product_attributes($product) {
        $attributes = array();
        
        foreach ($product->get_attributes() as $attribute_name => $attribute) {
            $attributes[] = array(
                'name' => $attribute_name,
                'options' => $attribute->get_options(),
                'visible' => $attribute->get_visible(),
                'variation' => $attribute->get_variation()
            );
        }
        
        return $attributes;
    }
    
    /**
     * Get product variations (for variable products)
     */
    private function get_product_variations($product) {
        if ($product->get_type() !== 'variable') {
            return array();
        }
        
        $variations = array();
        $variation_ids = $product->get_children();
        
        foreach ($variation_ids as $variation_id) {
            $variation = wc_get_product($variation_id);
            
            $variations[] = array(
                'id' => $variation->get_id(),
                'sku' => $variation->get_sku(),
                'price' => $variation->get_price(),
                'regular_price' => $variation->get_regular_price(),
                'sale_price' => $variation->get_sale_price(),
                'stock_quantity' => $variation->get_stock_quantity(),
                'attributes' => $variation->get_attributes(),
                'image_id' => $variation->get_image_id()
            );
        }
        
        return $variations;
    }
    
    /**
     * Set product images
     */
    private function set_product_images($product_id, $image_data) {
        $gallery_ids = array();
        $featured_set = false;
        
        foreach ($image_data as $image) {
            $attachment_id = null;
            
            if (isset($image['url'])) {
                $attachment_id = $this->upload_image_from_url($image['url'], $product_id);
            } elseif (isset($image['id'])) {
                $attachment_id = $image['id'];
            }
            
            if ($attachment_id) {
                if (!$featured_set && (isset($image['featured']) && $image['featured'])) {
                    set_post_thumbnail($product_id, $attachment_id);
                    $featured_set = true;
                } else {
                    $gallery_ids[] = $attachment_id;
                }
            }
        }
        
        if (!empty($gallery_ids)) {
            update_post_meta($product_id, '_product_image_gallery', implode(',', $gallery_ids));
        }
    }
    
    /**
     * Upload image from URL
     */
    private function upload_image_from_url($image_url, $post_id = 0) {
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
        
        return $attachment_id;
    }
}