<?php

//[faircom_fibre_packages]
function faircom_fibre_packages( $atts){

  $a = shortcode_atts( array(
     'providers' => null,
     'one_each' => false,
     'package_type' => 'home,business',
     'show_package_title' => false,
     'slider' => false,
     'small' => 1,
     'medium' => 2,
     'large' => 3,
     'show_label' => false,
     'show_line_speed' => false
   ), $atts );


 $slider_class = '';
 $show_label = '';
 if($a['providers'] !== null){
   $providers = explode(',', $a['providers']);
 }
 if($a['package_type'] !== null){
   $package_type = explode(',', $a['package_type']);
 }

 if($a['slider'] !== false){
   $slider_class = 'is-slider';
 }
 if($a['show_label'] !== false){
   $show_label = 'show-label';
 }





 $map_page = get_field('map_page', 'option'). '#map';
 $check_coverage = '<a class="button check-coverage package-shortcode-cta" href="'.$map_page.'">Check availability</a>';
 //$signup = '<a class="button signup package-shortcode-cta" href="'.$map_page.'">Sign Up</a>';
 $signup = '';

 //$location = [];
 //$providers = [];
 if(isset($_GET['providers'])){
   $providers = $_GET['providers'];
   $providers = explode(',', $providers);
   $providers = array_unique($providers);
   $providersString = implode(',', $providers);
 }
 if(isset($_GET['location'])){
   $location = $_GET['location'];
   $location = explode(',', $location);
   $locationString = implode(',', $location);
   $locationString = '&location='.$locationString;
 }

 global $post;
   $args = array(
     'post_type' => 'provider',
     'post__in' => $providers,
     'orderby' => 'post__in',
     'posts_per_page' => -1,
   );
 $the_query = new WP_Query( $args );


 $packages = '';
 $package_title = '';
 $line_speed = '';


 if ( $the_query->have_posts() ) :
   $packages .= '<div class="faircom-map-plugin">';
   $packages .= '<div class="faircom-packages-wrapper">';

   $packages .= '<ul class="faircom-packages '.$slider_class.' '.$show_label.'" data-small='.$a['small'].' data-medium='.$a['medium'].' data-large='.$a['large'].' >';
   while ( $the_query->have_posts() ) : $the_query->the_post(); //Query
     $povider_logo = '';
     $provider_name = get_the_title();
     $is_internect = '';
     if($provider_name == "internect" || $provider_name == "Internect"){
       $is_internect = 'is-internect';
     }

     $logo = get_field('provider_logo');
     if($logo){
       $povider_logo = '<img src="'.$logo.'"/>';
     }

     $package_features = '';
     if( have_rows('package_feature') ):
      //$package_features .= '<ul class="package-features">';
      while( have_rows('package_feature') ): the_row();
        $package_features .= '<li>'.get_sub_field('feature').'</li>';
       endwhile;
      //$package_features .= '</ul>';
    endif;


     if(in_array('home', $package_type) || $package_type == ''):


       if( have_rows('fibre_package') ):
           $i = 0;
           while(  have_rows('fibre_package') ): the_row();
             if($i == 1 && $a['one_each'] == true): break; endif;
             if($a['show_package_title'] == true){
               $package_title = '<h3>'.get_sub_field('title').'</h3>';
             }
             if($a['show_line_speed'] == true){
               $line_speed = '<li>Line speed: '.get_sub_field('line_speed').'</li>';
             }
             if(isset($_GET['location'])){
               $signup = '<a class="button signup enquiry" href="'.get_field('form_page', 'option').'?providers='.get_the_id().'&location='.$locationString.'&package_type=home&package_id='.get_sub_field('package_id').'">Choose package</a>';
               $check_coverage = '';
             }
             $packages .= '<li class="faircom-package home-package '.$is_internect.'">
               <div class="package-wrapper">
                 <div class="package-header">
                   <div class="provider-logo">'.$povider_logo.'</div>
                   '.$package_title.'
                  
                 </div>';
                 $packages .= '<div class="package-price">
                   <p>Priced from</p><h3>R'.get_sub_field('price').'</h3><p>per month</p>
                   '.$signup.$check_coverage.'
                   </div>';

                  $packages .= '<ul class="package-features">';
                  $packages .=  $line_speed;
                  $packages .= $package_features;
                  $packages .= '</ul>';

                 $packages .= '</div>
             </li>';
             $i++;
           endwhile;
           unset($i);
       endif;
     endif;

     if(in_array('business', $package_type)|| $package_type == ''):
       if( have_rows('fibre_package_commercial') ):
           $i = 0;
           while(  have_rows('fibre_package_commercial') ): the_row();
             if($i == 1 && $a['one_each'] == true): break; endif;
             if($a['show_package_title'] == true){
               $package_title = '<h3>'.get_sub_field('title').'</h3>';
             }
             if($a['show_line_speed'] == true){
             $line_speed = '<li>Line speed: '.get_sub_field('line_speed').'</li>';
             }
             if(isset($_GET['location'])){
               $signup = '<a class="button signup enquiry" href="'.get_field('form_page', 'option').'?providers='.get_the_id().'&location='.$locationString.'&package_type=business&package_id='.get_sub_field('package_id').'#form">Choose package</a>';
               $check_coverage = '';
             }
             //Temporary map workaround
             //$check_coverage = '';
             //$signup = '<a class="button signup enquiry" href="'.get_field('form_page', 'option').'?no_coverage=true#form">Enquire</a>';
             $packages .= '<li class="faircom-package commercial-package '.$is_internect.'">
               <div class="package-wrapper">
                 <div class="package-header">
                   <div class="provider-logo">'.$povider_logo.'</div>
                   '.$package_title.'
                   '.$line_speed.'
                 </div>';
                 $packages .= '<div class="package-price"><p>Priced from</p><h3>R'.get_sub_field('price').'</h3><p>per month</p>
                 '.$check_coverage.$signup.'
                 </div>';

                 $packages .= '<ul class="package-features">';
                 $packages .=  $line_speed;
                 $packages .= $package_features;
                 $packages .= '</ul>';

                 $packages .= '</div>
             </li>';
             $i++;
           endwhile;
           unset($i);
       endif;
     endif;

   endwhile; //Query
   $packages .='</ul>';
   $packages .= '</div>';
   $packages .= '</div>';
   wp_reset_postdata();
 endif;

 return $packages;
}
add_shortcode( 'faircom_fibre_packages', 'faircom_fibre_packages' );

