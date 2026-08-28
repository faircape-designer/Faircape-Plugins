<?php

//add_filter('acf/settings/show_admin', '__return_false');

//Create posts
function faircom_add_custom_post_types() {
    // Check if post type already exists to avoid conflicts
    if (post_type_exists('provider')) {
        return;
    }
    
    register_post_type( 'provider',
        array(
            'labels' => array(
                'name' => __('Fibre Providers', 'faircom-fibre'),
                'singular_name' => __('Provider', 'faircom-fibre')
            ),
            'public' => false,
            'has_archive' => false,
            'publicly_queryable' => true,
            'show_ui' => true,
            'exclude_from_search' => true,
            'show_in_nav_menus' => false,
            'show_in_menu' => true,
            'supports' => array('title', 'custom-fields'),
            'rewrite' => false, // Since public is false, rewrite should be false
            'menu_icon' => 'dashicons-location',
            'capability_type' => 'post',
            'map_meta_cap' => true,
        )
    );
}
add_action('init', 'faircom_add_custom_post_types');

function noindex_for_providers(){
    // Only output if we're in the head and it's a provider post type
    if (is_singular('provider') && !headers_sent()) {
        echo '<meta name="robots" content="noindex, nofollow">' . "\n";
    }
}
add_action('wp_head', 'noindex_for_providers');

function my_acf_google_map_api($api){
    $google_maps_api_key = get_field('google_maps_api_key', 'option');
    
    // Validate API key exists and is not empty
    if (!empty($google_maps_api_key) && is_string($google_maps_api_key)) {
        $api['key'] = sanitize_text_field($google_maps_api_key);
    } else {
        // Log error or handle missing API key
        error_log('Faircom Fibre: Google Maps API key is missing or invalid');
    }
    
    return $api;
}
add_filter('acf/fields/google_map/api', 'my_acf_google_map_api');

function add_upload_mimes($mimes) {
    // Safely add MIME types only if they don't exist
    if (!isset($mimes['kml'])) {
        $mimes['kml'] = 'application/xml';
    }
    if (!isset($mimes['kmz'])) {
        $mimes['kmz'] = 'application/zip';
    }
    return $mimes;
}
add_filter('upload_mimes', 'add_upload_mimes');

// Only proceed if ACF function exists
if (function_exists('acf_add_options_page')) {
    
    // Check if we're in admin to avoid unnecessary processing
    if (is_admin()) {
        
        $option_page = acf_add_options_sub_page(array(
            'parent_slug' => 'edit.php?post_type=provider',
            'page_title' => 'Fibre Map Settings',
            'menu_title' => 'Settings',
            'menu_slug' => 'fibre-map-general-settings',
            'capability' => 'edit_posts',
            'redirect' => false,
            'autoload' => true, // Add autoload for better performance
        ));

        $option_page = acf_add_options_sub_page(array(
            'parent_slug' => 'edit.php?post_type=provider',
            'page_title' => 'Fibre Coupons',
            'menu_title' => 'Coupons',
            'menu_slug' => 'fibre-coupon-settings',
            'capability' => 'edit_posts',
            'redirect' => false,
            'autoload' => true,
        ));
    }
}

// Add cleanup function for deactivation
function faircom_cleanup_post_types() {
    unregister_post_type('provider');
}
register_deactivation_hook(__FILE__, 'faircom_cleanup_post_types');