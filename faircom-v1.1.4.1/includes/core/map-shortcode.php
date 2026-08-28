<?php

//[faircom_fibre_map]
function faircom_fibre_map( $atts ){

  $a = shortcode_atts( array(
     'alt_layout' => false,
     'form_page' => get_field('form_page', 'option'),
     'show_private' => false,
     'light_signup' => false,
   ), $atts );
  
   $light_signup = $a['light_signup'];
  
  if($a['show_private'] === false ){
     $post_status = 'publish';
  }
  else{
     $post_status = 'publish,private';
  }
 
 global $post;
 $args = array(
     'post_type' => 'provider',
     'posts_per_page' => -1,
     'post_status' => $post_status
   );
 
 $provider_data = '';
 $marker_data = ''; 
   $the_query = new WP_Query( $args );
   $markers = [];
   if ( $the_query->have_posts() ) :
     while ( $the_query->have_posts() ) : $the_query->the_post();
     if( have_rows('map_markers') ):
      while(  have_rows('map_markers') ): the_row();
        $markers[] = get_sub_field('marker_title');
     endwhile;
    endif;
       if( have_rows('kml_files') ):
           while(  have_rows('kml_files') ): the_row();
             $provider_data .= '<div class="provider-data" data-id="'.get_the_ID().'" data-name="'.get_the_title().'" data-kml="'.get_sub_field('kml_file').'"></div>';
            endwhile;
       endif;
       if(get_field('openserve_api') == 1):
         $provider_data .= '<div class="openserve" data-id="'.get_the_ID().'" data-name="'.get_the_title().'" data-openserve="true"></div>';
       endif;
        if(get_field('frogfoot_api') == 1):
         $provider_data .= '<div class="frogfoot" data-id="'.get_the_ID().'" data-name="'.get_the_title().'" data-frogfoot="true"></div>';
       endif;
 
       if( have_rows('map_markers') ):
         while(  have_rows('map_markers') ): the_row();
 
           $show_on_map = get_sub_field('show_on_map');
           $building_name = get_sub_field('building_name');
           $marker_info = get_sub_field('marker_location');
           $marker_area_name = get_sub_field('marker_title');
           $marker_type = get_sub_field('marker_type');
           
          $marker_area = '';
           if ($marker_type !== 'Marker')
           {
             $marker_area = 'marker-area';
           }
           //log_it('marker: ' . $marker_area);
        
           $location = 'data-area="'. $marker_area_name.'"';
           
          if ($marker_info === false)
          {
            $marker_info['address'] = '';
            $marker_info['lat'] = '';
            $marker_info['lng'] = '';
          }
           if($show_on_map == true){
             $marker_data .= '<div class="map-marker '.$marker_area.'" data-name="'.get_the_title().'" data-id="'.get_the_ID().'" data-title="'.get_sub_field('marker_title').'" data-building="'.$building_name.'" data-address="'.$marker_info['address'].'" '.$location.'  data-lat="'.$marker_info['lat'].'" data-lng="'.$marker_info['lng'].'"></div>';
           } 
         endwhile;
       endif; 
     endwhile;
     wp_reset_postdata();
   endif;
 
 $default_marker = plugins_url() . '/faircom/public/images/marker_new.svg';
 $marker = the_field('marker_icon', 'option');
 if($marker == ''){
   $marker = $default_marker;
 }
 
 $default_active_marker = plugins_url() . '/faircom/public/images/marker_active_new.svg';
 $active_marker = the_field('marker_active_icon', 'option');
 if($active_marker == ''){
   $active_marker = $default_active_marker;
 } 
 
 $session_vars = '';
 if(isset($_SESSION["providers"])){
   $session_vars = '<div id="session_vars" data-provider="'.$_SESSION["providers"].'" data-location="'.$_SESSION["location"].'" data-building="'.$_SESSION["building"].'" data-area="'.$_SESSION["area"].'"></div>';
 }

 $close = '';
 if (is_front_page()) {
  // $close = '<div class="close"><i class="ion-close-round"></i> Close</div>';
 }
 //$nonce = wp_nonce_field('fibre_map_nonce', 'fibre_map_nonce_field');
 return  $close . '<div class="faircom-map-plugin">
   
   <input type="hidden" id="light_signup" name="light_signup" value="'.$light_signup.'">
   '.$provider_data . $marker_data.'
   '.$session_vars.'
   <div id="static_provider" data-id="'.get_field('static_provider', 'option').'"></div>
   <div id="marker_icon" data-icon="'.$marker.'"></div>
   <div id="marker_active_icon" data-icon="'.$active_marker.'"></div>
   <div id="map_overlay_styles" data-strokeweight="'.get_field('stroke_weight', 'option').'" data-strokeopacity="'.get_field('stroke_opacity', 'option').'"  data-fillopacity="'.get_field('fill_opacity', 'option').'" data-fillcolor="'.get_field('fill_color', 'option').'" data-strokecolor="'.get_field('stroke_color', 'option').'"></div>
   <div id="provider_button" data-button="'.get_field('provider_button', 'option').'"></div>
   <div id="no_coverage_button" data-button="'.get_field('no_coverage_button', 'option').'"></div>
   <div id="planned_coverage_button" data-button="'.get_field('planned_coverage_button', 'option').'"></div>
   <div id="map_page" data-url="'.get_field('map_page', 'option').'"></div>
   <div id="form_page" data-url="'.$a['form_page'].'"></div>
   <div id="package_results_header" style="display:none;">'.get_field('package_results_header', 'option').'</div>
   <!--<div id="coverage_message" style="display:none;">'.get_field('coverage_message', 'option').'</div>-->
   <div id="no_coverage_message" style="display:none;">'.get_field('no_coverage_message', 'option').'</div>
   <div id="planned_coverage_message" style="display:none;">'.get_field('planned_coverage_message', 'option').'</div>
   <div id="map-message-top"></div>
   <div id="faircom-map-wrapper" style="min-height: '.get_field('map_height', 'option').'">
     <div id="map-search">
     <input id="map-location-input" class="controls" type="text" placeholder="Enter your address..."><i class="ion-ios-search" aria-hidden="true"></i></div>
     <div id="faircom_coverage_map" style="min-height: '.get_field('map_height', 'option').';width: 100%;"></div>
       <div class="faircape-loader-big hide"></div>
       <div id="faircom-provider-results"></div>
   </div>
   <div id="map-message-bottom" style="text-align:center;"></div>
   <style type="text/css">.ui-widget.ui-widget-content {
   padding: 5px;
   line-height: 1.2;
   max-width: 500px !important;
   border:1px solid #f4f5f6;
   box-shadow:1px 5px 10px rgba(0, 0, 0, 0.15);
   border-radius:5px;
   margin-top:-5px;
   font-weight: normal; }</style>
 </div>';
 
 }
 add_shortcode( 'faircom_fibre_map', 'faircom_fibre_map' );


 //[faircom_fibre_map_searchbox]
function faircom_fibre_map_searchbox( $atts ){
  $a = shortcode_atts( array(
    'alt_layout' => false,
    'form_page' => get_field('form_page', 'option'),
    'show_private' => false,
    'light_signup' => false,
  ), $atts );


  $light_signup = $a['light_signup'];


  if($a['show_private'] === false ){
    $post_status = 'publish';
  }
  else{
    $post_status = 'publish,private';
  }

  global $post;
  $args = array(
    'post_type' => 'provider',
    'posts_per_page' => -1,
    'post_status' => $post_status
  );

  $provider_data = '';
  $marker_data = '';  
    $the_query = new WP_Query( $args );
    $markers = [];
    if ( $the_query->have_posts() ) :
      while ( $the_query->have_posts() ) : $the_query->the_post();
      if( have_rows('map_markers') ):
       while(  have_rows('map_markers') ): the_row();
         $markers[] = get_sub_field('marker_title');
      endwhile;
     endif;
        if( have_rows('kml_files') ):
            while(  have_rows('kml_files') ): the_row();
              $provider_data .= '<div class="provider-data" data-id="'.get_the_ID().'" data-name="'.get_the_title().'" data-kml="'.get_sub_field('kml_file').'"></div>';
             endwhile;
        endif;
        if(get_field('openserve_api') == 1):
          $provider_data .= '<div class="openserve" data-id="'.get_the_ID().'" data-name="'.get_the_title().'" data-openserve="true"></div>';
        endif;
         if(get_field('frogfoot_api') == 1):
          $provider_data .= '<div class="frogfoot" data-id="'.get_the_ID().'" data-name="'.get_the_title().'" data-frogfoot="true"></div>';
        endif;
  
        if( have_rows('map_markers') ):
          while(  have_rows('map_markers') ): the_row();
  
            $show_on_map = get_sub_field('show_on_map');
            $building_name = get_sub_field('building_name');
            $marker_info = get_sub_field('marker_location');
            $marker_area_name = get_sub_field('marker_title');
            $marker_type = get_sub_field('marker_type');
            
           $marker_area = '';
            if ($marker_type !== 'Marker'){
              $marker_area = 'marker-area';
            }
            //log_it('marker: ' . $marker_area);
         
            $location = 'data-area="'. $marker_area_name.'"';
            
           if ($marker_info === false){
             $marker_info['address'] = '';
             $marker_info['lat'] = '';
             $marker_info['lng'] = ''; 
           }
            if($show_on_map == true){
              $marker_data .= '<div class="map-marker '.$marker_area.'" data-name="'.get_the_title().'" data-id="'.get_the_ID().'" data-title="'.get_sub_field('marker_title').'" data-building="'.$building_name.'" data-address="'.$marker_info['address'].'" '.$location.'  data-lat="'.$marker_info['lat'].'" data-lng="'.$marker_info['lng'].'"></div>';
            }
          endwhile;
        endif; 
      endwhile;
      wp_reset_postdata();
    endif;
  
  $default_marker = plugins_url() . '/faircom/public/images/marker_new.svg';
  $marker = the_field('marker_icon', 'option');
  if($marker == ''){
    $marker = $default_marker;
  }
  
  $default_active_marker = plugins_url() . '/faircom/public/images/marker_active_new.svg';
  $active_marker = the_field('marker_active_icon', 'option');
  if($active_marker == ''){
    $active_marker = $default_active_marker;
  }
  
  $session_vars = '';
  if(isset($_SESSION["providers"])){
    $session_vars = '<div id="session_vars" data-provider="'.$_SESSION["providers"].'" data-location="'.$_SESSION["location"].'" data-building="'.$_SESSION["building"].'" data-area="'.$_SESSION["area"].'"></div>';
  }
 
  $close = '';
  if (is_front_page()) {
   // $close = '<div class="close"><i class="ion-close-round"></i> Close</div>';
  }
  //$nonce = wp_nonce_field('fibre_map_nonce', 'fibre_map_nonce_field');
  return  $close . '<div class="faircom-map-plugin">
    
    <input type="hidden" id="light_signup" name="light_signup" value="'.$light_signup.'">
    '.$provider_data . $marker_data.'
    '.$session_vars.'
    <div id="static_provider" data-id="'.get_field('static_provider', 'option').'"></div>
    
    <div id="provider_button" data-button="'.get_field('provider_button', 'option').'"></div>
    <div id="no_coverage_button" data-button="'.get_field('no_coverage_button', 'option').'"></div>
    <div id="planned_coverage_button" data-button="'.get_field('planned_coverage_button', 'option').'"></div>
    
    <div id="form_page" data-url="'.$a['form_page'].'"></div>
    <div id="package_results_header" style="display:none;">'.get_field('package_results_header', 'option').'</div>
    <!--<div id="coverage_message" style="display:none;">'.get_field('coverage_message', 'option').'</div>-->
    <div id="no_coverage_message" style="display:none;">'.get_field('no_coverage_message', 'option').'</div>
    <div id="planned_coverage_message" style="display:none;">'.get_field('planned_coverage_message', 'option').'</div>
    <div id="map-message-top"></div>
    
    <div id="faircom-map-wrapper">
      <div id="map-search">
        <input id="map-location-input" class="controls" type="text" placeholder="Enter your address..."><i class="ion-ios-search" aria-hidden="true"></i></div>
        <div class="map-hidden" id="faircom_coverage_map"></div>
        <div class="faircape-loader-big hide"></div>
      </div>
      <div id="faircom-provider-results"><div class="faircom-provider-results-overlay"></div></div>
      <div id="map-message-bottom" style="text-align:center;"></div>
      <style type="text/css">.ui-widget.ui-widget-content {
      padding: 5px;
      line-height: 1.2;
      max-width: 500px !important;
      border:1px solid #f4f5f6;
      box-shadow:1px 5px 10px rgba(0, 0, 0, 0.15);
      border-radius:5px;
      margin-top:-5px;
      font-weight: normal; }</style>
    </div>';
}
add_shortcode( 'faircom_fibre_map_searchbox', 'faircom_fibre_map_searchbox' );