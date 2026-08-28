<?php

//[provider_dropdown]
function faircom_provider_dropdown( $atts){

    global $post;

    $a = shortcode_atts( array(
        'providers' => null,
        'package_type' => 'home,business',
    ), $atts );

    if($a['providers'] !== null){
      $providers = explode(',', $a['providers']);
    }

    $args = array(
        'post_type' => 'provider',
        'post__in' => $providers,
        'orderby' => 'post__in',
        'posts_per_page' => -1,
    );
    $the_query = new WP_Query( $args );

    $dropdown = '';
    if ( $the_query->have_posts() ) :
        $dropdown .= '<div class="faircom-map-plugin" id="provider_selector">';
            $dropdown .= '<form id="provider_selector_form">';
                $dropdown .= '<input type="hidden" id="package_type" name="package_type" value="'.$a['package_type'].'"/>';
                $dropdown .= '<select name="provider_dropdown" id="provider_dropdown">';
                    $dropdown .= '<option value="" default selected>-- Choose Provider --</option>';
                    while ( $the_query->have_posts() ) : $the_query->the_post(); 
                        $dropdown .= '<option value="'.get_the_ID().'">'.get_the_title().'</option>';
                    endwhile; 
                    wp_reset_postdata();
                $dropdown .= '</select>';
            $dropdown .= '</form>';
            $dropdown .= '<div id="provider_selector_detail"></div>';
        $dropdown .= '</div>';
    endif;
    return $dropdown;
}
add_shortcode( 'provider_dropdown', 'faircom_provider_dropdown' );





add_action( 'wp_ajax_faircom_provider_dropdown_handler', 'faircom_provider_dropdown_handler' );
add_action( 'wp_ajax_nopriv_faircom_provider_dropdown_handler', 'faircom_provider_dropdown_handler' );
function faircom_provider_dropdown_handler(){
    $provider_id = $_POST['provider'];
    $package_type = $_POST['package'];

    $package_type = explode(",",$package_type);

    //echo $package_type;

    global $post;
    $args = array(
        'post_type' => 'provider',
        'post__in' => array($provider_id),
    );
    $the_query = new WP_Query( $args );

    $provider = '';
    $package_features = '';
    $line_speed = '';
    $price = '';
    $home_business = '';

    if ( $the_query->have_posts() ) :
        $provider .= '<div class="faircom-map-plugin" id="provider_speed_selector">';
            while ( $the_query->have_posts() ) : $the_query->the_post(); 

                if( have_rows('package_feature') ):
                    $package_features .= '<ul class="provider-package-features">';
                        while( have_rows('package_feature') ): the_row();
                            $tooltip = '';
                            if(get_sub_field('tooltip')):
                              $tooltip = '<span class="tooltip"><span class="tooltiptext tooltip-right">'.get_sub_field('tooltip').'</span></span>';
                            endif;
                            $package_features .= '<li>'.get_sub_field('feature').' '.$tooltip.'</li>';
                        endwhile;
                    $package_features .= '</ul>';
                endif;
                if( in_array('home', $package_type) && have_rows('fibre_package') ):
                    $line_speed .= '<select id="line_speed_home" class="provider_line_speed">';
                    //$line_speed .= '<option value="" default selected>-- Choose Line Speed --</option>';
                    while(  have_rows('fibre_package') ): the_row();
                        $line_speed .= '<option value="'.get_sub_field('price').'">'.get_sub_field('line_speed').'</option>';
                    endwhile;
                    $line_speed .= '</select>';
                endif;

                if( in_array('business', $package_type) && have_rows('fibre_package_commercial') ):
                    $line_speed .= '<select id="line_speed_business" class="provider_line_speed hide">';
                    //$line_speed .= '<option value="" default selected>-- Choose Line Speed --</option>';
                    while(  have_rows('fibre_package_commercial') ): the_row();
                        $line_speed .= '<option value="'.get_sub_field('price').'">'.get_sub_field('line_speed').'</option>';
                    endwhile;
                    $line_speed .= '</select>';
                endif;

                if( in_array('home', $package_type) && in_array('business', $package_type) && have_rows('fibre_package_commercial') && have_rows('fibre_package') ):
                    $home_business .= '<select id="home_business_selector">';
                        $home_business .= '<option value="home">Home</option>';
                        $home_business .= '<option value="business">Business</option>';
                    $home_business .= '</select>';
                endif;


            endwhile; 
            wp_reset_postdata();
        $provider .= '<div id="home_business_selector_wrapper">'.$home_business.'</div>';
        $provider .= '<div id="provider_speed_detail">'.$line_speed.'</div>';
        $provider .= '<div id="provider_speed_price">R<span id="line_speed_price"></span><span class="per-month">&nbsp;per month</span></div>';
        $provider .= '<div id="provider_features">'.$package_features.'</div>';
        $provider .= '</div>';
    endif;

    echo $provider;


  die();
}