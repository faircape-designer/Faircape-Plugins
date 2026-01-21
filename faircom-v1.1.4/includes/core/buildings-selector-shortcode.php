<?php

//[faircom_buildings_select]

function faircom_buildings_select($atts){

  $a = shortcode_atts( array(
    'alt_layout' => false,
    'form_page' => get_field('form_page', 'option'),
    'light_signup'=> false,
    'disable_cookie' => false,
    'providers' => null,
  ), $atts );

  $light_signup = '';
  if($a['light_signup'] == true){
    $light_signup = '&light_signup=1';
  }

  $cookie = '';
  if($a['disable_cookie'] == true){
    $cookie = '&disable_cookie=1';
  }


  global $post;
  $args = array(
    'post_type' => 'provider',
    'posts_per_page' => -1,
    'post_status' => 'publish,private',
    'post__in' => $a['providers'],
  );

  $the_query = new WP_Query( $args );
  $select = '';
  if ( $the_query->have_posts() ) :


    $select = '<select id="building_selector">';
    $select .= '<option value="">-- Choose building --</option>';

    $select_array = [];

    while ( $the_query->have_posts() ) : $the_query->the_post();
      if( have_rows('map_markers') ):
        while(  have_rows('map_markers') ): the_row();
          $show_on_map = get_sub_field('show_on_map');
          $building_name = get_sub_field('building_name');
          $marker_info = get_sub_field('marker_location');
          $url = $a['form_page'].'?providers='.get_the_ID().'&building='.urlencode($building_name).'&location='.$marker_info['lat'].','.$marker_info['lng'].$light_signup.$cookie;

          if($building_name == ''){
            $building_name = $marker_info['address'];
          }

          if($show_on_map == true){
            $select .= '<option value="'.$url.'">'.$building_name.'</option>';

            //$select_array[] = [$building_name => '<option value="'.$url.'">'.$building_name.'</option>'];

          }
        endwhile;

      endif;
    endwhile;
    wp_reset_postdata();

    /*
    ksort($select_array, 2);
    foreach ($sorted as $building) {
        $select .= $building[1];
    }*/
    $select .= '</select>';

  endif;
  return $select;
}
add_shortcode( 'faircom_buildings_select', 'faircom_buildings_select' );

