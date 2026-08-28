<?php

//[faircom_fibre_search_field]
function faircom_fibre_search_field( $atts ){
  $input = '<div class="faircom-map-plugin"><div class="map-search"><input data-url="'.get_field('map_page', 'option').'" id="map-location-input-shortcode" class="controls" type="text" placeholder="Enter your address..."><i class="fa fa-search" aria-hidden="true"></i></div></div>';
  return $input;
}
add_shortcode( 'faircom_fibre_search_field', 'faircom_fibre_search_field' );

