<?php

//add_filter('acf/settings/show_admin', '__return_false');

//Create posts
function faircom_add_custom_post_types() {
  register_post_type( 'provider',
      array(
          'labels' => array(
              'name' => __( 'Fibre Providers' ),
              'singular_name' => __( 'Provider' )
          ),
          'public' => false,
          'has_archive' => false,
          'public' => false,  // it's not public, it shouldn't have it's own permalink, and so on
          'publicly_queryable' => true,  // you should be able to query it
          'show_ui' => true,  // you should be able to edit it in wp-admin
          'exclude_from_search' => true,  // you should exclude it from search results
          'show_in_nav_menus' => false,  // you shouldn't be able to add it to menus
          'supports'  => array( 'title', 'custom-fields' ),
          'rewrite' => array('slug' => 'provider'),
          'menu_icon'  => 'dashicons-location',
      )
  );
}
add_action('init', 'faircom_add_custom_post_types');

function noindex_for_providers(){
    if ( is_singular( 'provider' ) ) {
        echo '<meta name="robots" content="noindex, nofollow">';
    }
}
add_action('wp_head', 'noindex_for_providers');

function my_acf_google_map_api( $api ){
  $google_maps_api_key = get_field('google_maps_api_key', 'option');

  $api['key'] = $google_maps_api_key;
  return $api;
}
add_filter('acf/fields/google_map/api', 'my_acf_google_map_api');

function add_upload_mimes($mimes) {
  $mimes['kml'] = 'application/xml';
  $mimes['kmz'] = 'application/zip';
  return $mimes;
}
add_filter('upload_mimes', 'add_upload_mimes');

if( function_exists('acf_add_options_page') ) {

	$option_page = acf_add_options_sub_page(array(
		'parent_slug'    => 'edit.php?post_type=provider',
    'page_title' 	=> 'Fibre Map Settings',
		'menu_title' 	=> 'Settings',
		'menu_slug' 	=> 'fibre-map-general-settings',
		//'icon_url'  => 'dashicons-location',
		'capability' 	=> 'edit_posts',
		//'position' => 10.5,
		'redirect' 	=> false
	));

  $option_page = acf_add_options_sub_page(array(
		'parent_slug'    => 'edit.php?post_type=provider',
    'page_title' 	=> 'Fibre Coupons',
		'menu_title' 	=> 'Coupons',
		'menu_slug' 	=> 'fibre-coupon-settings',
		//'icon_url'  => 'dashicons-location',
		'capability' 	=> 'edit_posts',
		'redirect' 	=> false
	));
}

