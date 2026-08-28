<?php
//Hide ACF field group menu item
//add_filter('acf/settings/show_admin', '__return_false');

//ACF local JSON backup / sync
add_filter('acf/settings/save_json', 'faircom_map_acf_json_save_point');
function faircom_map_acf_json_save_point( $path ) {
    $path = plugin_dir_path( __DIR__ ) . '/acf-json';
    return $path;
}
//New added hook
/*add_filter('aljm_save_json', function($folders) {
  $folders['foundation-ui-builder'] = plugin_dir_path( __DIR__ ) . '/acf-json';
  return $folders;
});*/



add_filter('acf/settings/load_json', 'my_acf_json_load_point');
function my_acf_json_load_point( $paths ) {
    // remove original path (optional)
    //unset($paths[0]);
    // append path
    $paths[] = plugin_dir_path( __DIR__ ) . '/acf-json';
    // return
    return $paths;
}
