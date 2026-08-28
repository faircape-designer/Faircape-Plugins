<?php

//[faircom_fibre_enquiry_form]
function faircom_fibre_enquiry_form( $atts ){

 $a = shortcode_atts( array(
    'layout' => 'steps',
    'map_page' => get_field('map_page', 'option'),
    'show_private' => false
  ), $atts );

  // Initialize all variables to prevent undefined variable warnings
  $terms = '';
  $area_arr = [];
  $building_name = '';
  $no_coverage = '';
  $no_coverage_hide = '';
  $no_coverage_disable = '';
  $provider_id = '';
  $future_provider_names = '';
  $is_internect = false;
  $show_survey = 0;
  $show_specials = 0;
  $show_specials_after_survey = 0;

  $path = parse_url($_SERVER["REQUEST_URI"] ?? '', PHP_URL_PATH);
  $form_url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://".($_SERVER['HTTP_HOST'] ?? '').($path ?? '');

  $query = $_SERVER['QUERY_STRING'] ?? '';
  $location = [];
  $providers = [];
  $provider_name = '';
  $package_type = '';
  $chosen_package = '';

  $home_hide = '';
  $home_disable = '';
  $business_hide = 'hide';
  $business_disable = 'disabled';
  $home_selected = '';
  $business_selected = '';

  $debit_terms_url = get_field('debit_terms_url', 'option');
  $terms_and_conditions_url = get_field('terms_and_conditions_url', 'option');
  $ftth_sla_page = get_field('ftth_sla_page', 'option');

  $referral = '';

  if( have_rows('referral', 'option') ):
    $referral .= '<label style="line-height:1.2;padding-right:10px;">How did you hear about Faircom?</label><select name="referral" class="required"><option disabled selected value> -- select an option -- </option>';
    while( have_rows('referral', 'option') ): the_row();
      $referral .='<option value="'.esc_attr(get_sub_field('option')).'">'.esc_html(get_sub_field('option')).'</option>';
    endwhile;
    $referral .= '</select>';
    $referral .= '<div class="hide" id="referral_other"><label>Other</label><input type="text" name="referral_other"/></div>';
    $referral .= '<div class="hide" id="manager_name"><label>Manager name</label><input type="text" name="referred_by"/></div>';
  endif;

  // Secure input validation
  if(isset($_GET['providers'])){
    $providers = array_map('intval', (array)$_GET['providers']);
    $provider_id = intval($_GET['providers']);
    $provider_name = get_the_title($provider_id);
  }
  
  if(isset($_GET['location'])){
    $location = sanitize_text_field($_GET['location']);
  }
  else{
    $location = '';
  }

  if(isset($_GET['package_id'])){
    $chosen_package = sanitize_text_field($_GET['package_id']);
  }

  if(isset($_GET['package_type'])){
    $package_type = sanitize_text_field($_GET['package_type']);

    if($package_type == 'home'){
      $home_hide = '';
      $home_disable = '';
      $business_hide = 'hide';
      $business_disable = 'disabled';
      $home_selected = 'selected="selected"';

    }
    else{
      $home_hide = 'hide';
      $home_disable = 'disabled';
      $business_hide = '';
      $business_disable = '';
      $business_selected = 'selected="selected"';
    }
  }

  if(isset($_GET['no_coverage'])){
    $no_coverage = sanitize_text_field($_GET['no_coverage']);
    $no_coverage_hide = 'hide';
    $no_coverage_disable = 'disabled';
  }

  if(isset($_GET['building'])){
    $building_name = sanitize_textarea_field(wp_unslash(urldecode($_GET['building'])));
  }

  $planned_coverage = '';
  if(isset($_GET['planned']) && sanitize_text_field($_GET['planned']) == true ){
    $planned_coverage = '<input type="hidden" name="planned_coverage_area" value="Yes"/>';
  }

  $future_providers = '';
  if(isset($_GET['future_providers']) && sanitize_text_field($_GET['future_providers']) == true ){
    $future_provider_names = sanitize_textarea_field(wp_unslash(urldecode($_GET['future_providers'])));
    $future_providers = '<input type="hidden" name="future_providers" value="'.esc_attr($future_provider_names).'"/>';
  }

  global $post;
  $args = array(
      'post_type' => 'provider',
      'post_status' => 'publish,private',
      'posts_per_page' => -1,
      'post__in' => $providers,
    );

  $package_details = '';
  $package_details_commercial = '';
  $package_details_specials = '';
  $package_details_commercial_specials = '';
  $router_options = '';
  $installation_fee = '';
  $home_or_business_select = '';
  $free_router_message = '';

  if(  isset($_GET['show_specials']) && sanitize_text_field($_GET['show_specials']) == 1){
    $show_specials = 1;
  }

  if(isset($_GET['area'])){
    $area_arr = array_map('sanitize_text_field', explode(',', urldecode($_GET['area'])));
  }
  
  $the_query = new WP_Query( $args );
  if ( $the_query->have_posts() ) {

    while ( $the_query->have_posts() ) {
      $the_query->the_post();

      $discount_package_id = '';
      $discount_value = '';
      $discount_building_name = '';
      $marker_location2 = '';
      $discounts = 'no discounts for this building';

      if(get_the_title() == 'Internect' || get_the_title() == 'internect' || get_field('internect_provider') == 1){
        $is_internect = true;
      }

      $specials_conditions = get_field('specials_conditions');

      if(get_field('show_survey') == 1){
        $show_survey = true;
      }
      if( $specials_conditions['survey_completion'] == 1){
        $show_specials_after_survey = 1;
        $show_specials = 0;
      }

      if($specials_conditions['always_show'] == 1){
        $show_specials = 1;
      }

      if( have_rows('low_speed_router_options') ):
        $router_options .= '<div class="low-speed-router-options hide">';
        $router_options .= '<label>Router options</label>';
        $router_options .= '<select name="router_option" disabled required class="required">';
          while ( have_rows('low_speed_router_options') ) : the_row();
              if(get_sub_field('once_off_router_fee')){
                $router_options .='<option disabled selected value> -- select an option -- </option>';
              }
              if(get_sub_field('free_to_use')==1){
                $router_options .='<option data-price="0" name="free_to_use">Free-to-use</option>';
              }
              if(get_sub_field('once_off_router_fee')){
                $router_options .='<option data-duration="0" name="once_off_router_fee" data-price='.esc_attr(get_sub_field('once_off_router_fee')).' value="R'.esc_attr(get_sub_field('once_off_router_fee')).' once-off">R'.esc_html(get_sub_field('once_off_router_fee')).' once-off</option>';
              }
              if(get_sub_field('monthly_router_fee')){
                $router_options .='<option data-duration='.esc_attr(get_sub_field('number_of_months')).' data-price='.esc_attr(get_sub_field('monthly_router_fee')).' value="R'.esc_attr(get_sub_field('monthly_router_fee')).' per month">R'.esc_html(get_sub_field('monthly_router_fee')).' per month x'.esc_html(get_sub_field('number_of_months')).' </option>';
              }
              if((get_sub_field('once_off_router_fee') == '' && get_sub_field('monthly_router_fee') == '') || (get_sub_field('once_off_router_fee') == 0 && get_sub_field('monthly_router_fee' ) == 0)) {
              }
          endwhile;
        $router_options .='</select>';
        $router_options .='</div>';
      endif;


      if( have_rows('high_speed_router_options') ):
        $router_options .= '<div class="high-speed-router-options hide">';
        $router_options .= '<label>Router options</label>';
        $router_options .= '<select name="router_option" disabled required class="required">';
          while ( have_rows('high_speed_router_options') ) : the_row();
              if(get_sub_field('once_off_router_fee')){
                $router_options .='<option disabled selected value> -- select an option -- </option>';
              }              
              if(get_sub_field('free_to_use')==1){
                $router_options .='<option data-price="0" name="free_to_use">Free-to-use</option>';
              }
              if(get_sub_field('once_off_router_fee')){
                $router_options .='<option data-duration="0" data-price='.esc_attr(get_sub_field('once_off_router_fee')).' value="R'.esc_attr(get_sub_field('once_off_router_fee')).' once-off">R'.esc_html(get_sub_field('once_off_router_fee')).' once-off</option>';
              }
              if(get_sub_field('monthly_router_fee')){
                $router_options .='<option data-duration='.esc_attr(get_sub_field('number_of_months')).' data-price='.esc_attr(get_sub_field('monthly_router_fee')).' value="R'.esc_attr(get_sub_field('monthly_router_fee')).' per month">R'.esc_html(get_sub_field('monthly_router_fee')).' per month x'.esc_html(get_sub_field('number_of_months')).' </option>';
              }
              if((get_sub_field('once_off_router_fee') == '' && get_sub_field('monthly_router_fee') == '') || (get_sub_field('once_off_router_fee') == 0 && get_sub_field('monthly_router_fee' ) == 0)) {
              }
          endwhile;
        $router_options .='</select>';
        $router_options .='</div>';
      endif;

      if(get_field('installation_fee')){
        $installation_fee = '<p>*Either a once-off installation fee of R'.esc_html(get_field('installation_fee')).' or a monthly installation fee of R'.esc_html(get_field('installation_monthly_fee')).' per month (over 12 months) is applicable</p>';
      }
      
      $discounts_array = [];
      $addon_package_select = '';
      if( have_rows('map_markers') ):
        while(  have_rows('map_markers') ): the_row();
          $discount_building_name = get_sub_field('building_name');
          $discount_name = get_sub_field('marker_title');
         // if($building_name == $discount_building_name){
            $discounts = '';
            if( have_rows('fibre_package_discount') ):
              while(  have_rows('fibre_package_discount') ): the_row();
                $discount_package_id = get_sub_field('package_id');
                $discount_value = get_sub_field('discount_value');
                
               // $discounts_array[$discount_package_id] = array('name' => $discount_name , 'amount' => $discount_value);
               if (in_array( $discount_name, $area_arr)) {
               $discounts_array[$discount_package_id] = $discount_value;
            }
              endwhile;
            endif;

            if( have_rows('addon_packages') ):
              $addon_package_select .= '<label>Add-on package</label><select name="addon_packages">';
              $addon_package_select .= '<option data-price="0" data-term="" value="none">-- Select option --</option>';
              while(  have_rows('addon_packages') ): the_row();
                $addon_package_name = get_sub_field('package_name');
                $addon_package_price = get_sub_field('package_price');
                $addon_package_terms = get_sub_field('terms');
                $addon_package_select .= '<option data-term='.esc_attr($addon_package_terms).' data-price='.esc_attr($addon_package_price).' value="'.esc_attr($addon_package_name).' @ R'.esc_attr($addon_package_price).' '.esc_attr($addon_package_terms).'">'.esc_html($addon_package_name).' @ R'.esc_html($addon_package_price).' '.esc_html($addon_package_terms).'</option>';
              endwhile;
              $addon_package_select .= '</select>';
            endif;
         // }
        endwhile;
      endif;

      // Remove or replace log_it calls with proper error logging
      // log_it('////////////////////////////////////////////////////// discount arrray');
      // log_it($discounts_array);
      // log_it('////////////////////////////////////////////////////// end discount arrray');
      
      if(  have_rows('fibre_packages') || have_rows('fibre_package_specials_home') ):
        $home_or_business_select .= '<option value="home" '.$home_selected.'>Home</option>';
        // This is where we edit the "Line Speed" Drop Down in the Form:
        $package_details.= '<div class="home_packages" class="'.$home_hide.'"><label>Line speed</label>';
        $package_details.= '<select name="package" '.$home_disable.'>';
        $terms = ' <label class="checkbox full" style="margin-bottom: 40px;">
      <input type="checkbox" name="ftth_sla" class="required" value="yes">
      Yes, I agree to the FTTH SLA available here: <a href="' . esc_url($ftth_sla_page) . '" target="_blank">FTTH SLA</a>
      </label>';

        while(  have_rows('fibre_package', get_the_ID()) ): the_row();
            $selected_class = '';
            $package_id = get_sub_field('package_id');
            if($package_id === $chosen_package && $chosen_package !== ''){
              $selected_class = 'selected="selected"';
            }
            $discount_amount = 0;
           foreach ($discounts_array as $key => $value) {
              if($package_id === $key){
                $discount_amount = $value;
              }
            }
           $total_package_price = intval(get_sub_field('price'));
        if (intval($discount_amount) > 0) {
            $total_package_price = intval($discount_amount);
          }
          //$package_details .='<option value="'.get_sub_field('title').'" '.$selected_class.'>'.get_sub_field('title').': '.get_sub_field('line_speed').' @ '.get_sub_field('price').'</option>';
          $extra_detail = get_sub_field('extra_detail');
          if($extra_detail){
            $extra_detail_append = ' - '.$extra_detail;
          }
          //$package_details .='<option data-router="'.get_sub_field('router_requirements').'" data-price="'. $total_package_price.'" value="'.get_sub_field('line_speed').' @ R' . $total_package_price. 'p/m" '.$selected_class.'>'.get_sub_field('line_speed').' @ R' . $total_package_price. 'p/m'.$extra_detail_append.'</option>';
        endwhile;
         while(  have_rows('fibre_packages') ): the_row();
            $selected_class = '';
            $package_id = get_sub_field('package_id');
            if($package_id === $chosen_package && $chosen_package !== ''){
              $selected_class = 'selected="selected"';
            }
            $discount_amount = 0;
            foreach ($discounts_array as $key => $value) {
              if($package_id === $key){
                $discount_amount = $value;
              }
            }

          $total_package_price = intval(get_sub_field('price'));
        if (intval($discount_amount) > 0) {
          $total_package_price = intval($discount_amount);
          }
          //$package_details .='<option value="'.get_sub_field('title').'" '.$selected_class.'>'.get_sub_field('title').': '.get_sub_field('line_speed').' @ '.get_sub_field('price').'</option>';
          $extra_detail = get_sub_field('extra_detail');
          if($extra_detail){
            $extra_detail_append = ' - '.$extra_detail;
          }
          $package_details .='<option data-router="'.esc_attr(get_sub_field('router_requirements')).'" data-extra="'.esc_attr($extra_detail).'" data-price="'. esc_attr($total_package_price).'" value="'.esc_attr(get_sub_field('line_speed')).' @ R' . esc_attr($total_package_price). 'p/m" '.$selected_class.'>'.esc_html(get_sub_field('line_speed')).' @ R' . esc_html($total_package_price). 'p/m'.esc_html($extra_detail_append).'</option>';

        endwhile;
        while(  have_rows('fibre_package_specials_home') ): the_row();
        $selected_class = '';
            $package_id = get_sub_field('package_id');
            if($package_id === $chosen_package && $chosen_package !== ''){
              $selected_class = 'selected="selected"';
            }
            $discount_amount = 0;
            foreach ($discounts_array as $key => $value) {
              if($package_id === $key){
                $discount_amount = $value;
              }
            }

          $total_package_price = intval(get_sub_field('price'));
        if (intval($discount_amount) > 0) {
          $total_package_price = intval($discount_amount);
          }
          //$package_details .='<option value="'.get_sub_field('title').'" '.$selected_class.'>'.get_sub_field('title').': '.get_sub_field('line_speed').' @ '.get_sub_field('price').'</option>';
          $extra_detail = get_sub_field('extra_detail');
          if($extra_detail){
            $extra_detail_append = ' - '.$extra_detail;
          }
          //$package_details .='<option data-router="'.get_sub_field('router_requirements').'" data-price="'. $total_package_price.'" value="'.get_sub_field('line_speed').' @ R' . $total_package_price. 'p/m" '.$selected_class.'>'.get_sub_field('line_speed').' @ R' . $total_package_price. 'p/m'.$extra_detail_append.'</option>';
      endwhile;
        $package_details .='</select></div>';
      else:
        //$home_or_business_select .= '<option value="home" '.$home_selected.' disabled>Home</option>';
      endif;

      if( have_rows('fibre_package_commercial') ):
        $home_or_business_select .= '<option value="business" '.$business_selected.'>Business</option>';
        $package_details_commercial.= '<div class="commercial_packages" class="'.$business_hide.'"><label>Line speed</label>';
        $package_details_commercial.= '<select name="package" '.$business_disable.'>';
        $terms = ' <label class="checkbox full" style="margin-bottom: 40px;">
      <input type="checkbox" name="ftth_sla" class="required" value="yes">
      Yes, I agree to the FTTB SLA available here: <a href="https://faircom.co.za/wp-content/uploads/2024/06/Faircom-Commerical-Fibre-SLA.pdf" target="_blank">FTTB SLA</a>
      </label>';


        while(  have_rows('fibre_package_commercial') ): the_row();
            $commercial_selected_class = '';
            $package_id = get_sub_field('package_id');
            if($package_id === $chosen_package && $chosen_package !== ''){
              $commercial_selected_class = 'selected="selected"';
            }
            $discount_amount = 0;
            foreach ($discounts_array as $key => $value) {
              if($package_id === $key){
                $discount_amount = $value;
              }
            }
          $total_package_price = intval(get_sub_field('price'));
        if (intval($discount_amount) > 0) {
         $total_package_price = intval($discount_amount);
                    }
          //$package_details_commercial .='<option value="'.get_sub_field('title').'" '.$selected_class.'>'.get_sub_field('title').': '.get_sub_field('line_speed').' @ '.get_sub_field('price').'</option>';
          $extra_detail = get_sub_field('extra_detail');
          if($extra_detail){
            $extra_detail_append = ' - '.$extra_detail;
          }
          $package_details_commercial .='<option data-router="'.esc_attr(get_sub_field('router_requirements')).'" data-price="'.esc_attr($total_package_price).'" value="'.esc_attr(get_sub_field('line_speed')).' @ R' . esc_attr($total_package_price). 'p/m" '.$commercial_selected_class.'>'.esc_html(get_sub_field('line_speed')).' @ R' . esc_html($total_package_price). 'p/m'.esc_html($extra_detail_append).'</option>';
        endwhile;
        $package_details_commercial .='</select></div>';
      else:
        //$home_or_business_select .= '<option value="business" '.$business_selected.' disabled>Business</option>';
      endif;

      if( have_rows('fibre_package_specials_home') ):
      //  $home_or_business_select .= '<option value="home" '.$home_selected.'>Home</option>';
        $package_details_specials.= '<div class="home_packages" class="'.$home_hide.'"><label>Line speed</label>';
        $package_details_specials.= '<select name="package" '.$home_disable.'>';

        while(  have_rows('fibre_package_specials_home') ): the_row();
            $selected_class = '';
            $package_id = get_sub_field('package_id');
            if($package_id === $chosen_package && $chosen_package !== ''){
              $selected_class = 'selected="selected"';
            }
            $discount_amount = 0;
            foreach ($discounts_array as $key => $value) {
              if($package_id === $key){
                $discount_amount = $value;
              }
            }

        $total_package_price = intval(get_sub_field('price'));
        if (intval($discount_amount) > 0) {
            $total_package_price =intval($discount_amount);
          }
          //$package_details .='<option value="'.get_sub_field('title').'" '.$selected_class.'>'.get_sub_field('title').': '.get_sub_field('line_speed').' @ '.get_sub_field('price').'</option>';
          $extra_detail = get_sub_field('extra_detail');
          if($extra_detail){
            $extra_detail_append = ' - '.$extra_detail;
          }
          $package_details_specials .='<option data-router="'.esc_attr(get_sub_field('router_requirements')).'" data-price="'. esc_attr($total_package_price).'" value="'.esc_attr(get_sub_field('line_speed')).' @ R' . esc_attr($total_package_price). 'p/m" '.$selected_class.'>'.esc_html(get_sub_field('line_speed')).' @ R' . esc_html($total_package_price). 'p/m'.esc_html($extra_detail_append).'</option>';

        endwhile;
        $package_details_specials .='</select></div>';
      else:
        //$home_or_business_select .= '<option value="home" '.$home_selected.' disabled>Home</option>';
      endif;


      if( have_rows('fibre_package_specials_commercial') ):
        //$home_or_business_select .= '<option value="business" '.$business_selected.'>Business</option>';
        $package_details_commercial_specials.= '<div class="commercial_packages" class="'.$business_hide.'"><label>Line speed</label>';
        $package_details_commercial_specials.= '<select name="package" '.$business_disable.'>';

        while(  have_rows('fibre_package_specials_commercial') ): the_row();
            $commercial_selected_class = '';
            $package_id = get_sub_field('package_id');
            if($package_id === $chosen_package && $chosen_package !== ''){
              $commercial_selected_class = 'selected="selected"';
            }
            $discount_amount = 0;
            foreach ($discounts_array as $key => $value) {
              if($package_id === $key){
                $discount_amount = $value;
              }
            }
        $total_package_price = intval(get_sub_field('price'));
        if (intval($discount_amount) > 0) {
            $total_package_price = intval($discount_amount);
          }
         // $total_package_price = intval($discount_amount);
          //$package_details_commercial .='<option value="'.get_sub_field('title').'" '.$selected_class.'>'.get_sub_field('title').': '.get_sub_field('line_speed').' @ '.get_sub_field('price').'</option>';
          $extra_detail = get_sub_field('extra_detail');
          if($extra_detail){
            $extra_detail_append = ' - '.$extra_detail;
          }
          $package_details_commercial_specials .='<option data-router="'.esc_attr(get_sub_field('router_requirements')).'" data-price="'.esc_attr($total_package_price).'" value="'.esc_attr(get_sub_field('line_speed')).' @ R' . esc_attr($total_package_price). 'p/m" '.$commercial_selected_class.'>'.esc_html(get_sub_field('line_speed')).' @ R' . esc_html($total_package_price). 'p/m'.esc_html($extra_detail_append).'</option>';
        endwhile;
        $package_details_commercial_specials .='</select></div>';
      else:
        //$home_or_business_select .= '<option value="business" '.$business_selected.' disabled>Business</option>';
      endif;
    }

    wp_reset_postdata();
  }

  

  $form = '';
  $admin_class = '';

  $current_user = wp_get_current_user();
  if (in_array('administrator', $current_user->roles)) {
    $admin_class = 'is-admin';
  }

$survey = '';
//$show_survey = false;

if(  (isset($_GET['show_survey']) && sanitize_text_field($_GET['show_survey']) == true) || $show_survey == 1){
  $show_survey = true;
}

$disable_cookie = 0;

if(isset($_GET['disable_cookie'])){
  if($_GET['disable_cookie'] == 1){
    $disable_cookie = 1;
  }
}

$coupon_form = '';

if( have_rows('coupons', 'option') ):
$coupon_form = '<div id="coupon_form">
                  <label>Coupon code</label>
                  <div class="input-group">
                    <input class="input-group-field" type="text" id="coupon_code" name="coupon_code"/>
                    <input type="hidden" id="coupon_type" name="coupon_type" />
                    <input type="hidden" id="coupon_discount_type" name="coupon_discount_type" />
                    <input type="hidden" id="coupon_discount_value" name="coupon_discount_value" />
                    <input type="hidden" id="coupon_discount_percentage" name="coupon_discount_percentage" />
                    <input type="hidden" id="discounted_price" name="discounted_price" />
                    <div class="input-group-button">
                    <input id="coupon_submit" type="submit" class="button" value="Submit">
                    </div>
                  </div>
                  <div id="coupon_message" class="panel hide"></div>
                </div>';
endif;

if($show_survey == true){

  $survey_text = get_field('survey_text', 'option');

  $survey .= '<h3>Survey</h3>
    <section>
      <fieldset id="survey">
        '.wp_kses_post($survey_text).'
        <div class="clearfix" style="margin-top:20px;">
          <input type="hidden" name="survey_specials_condition" value="'.esc_attr($show_specials_after_survey).'"/>
          <label style="line-height:inherit;">Interested?</label>
          <label class="checkbox" style="margin-top:2px;"><input type="radio" name="survey_opt_in" value="1" class="required"/>Yes</label>
          <label class="checkbox"><input type="radio" name="survey_opt_in" value="0"/>No</label>
        </div>
        <div id="survey_questions" class="hide">
          <input type="hidden" name="faircom_customer_profiling_form" value="true"/>

          <div class="clearfix">
            <label style="line-height:inherit;">Number of internet users in your household?</label>
            <select name="number_of_people_in_your_household" class="required">
              <option value="1">1 user</option>
              <option value="2">2 users</option>
              <option value="3">3 users</option>
              <option value="4">4 users</option>
              <option value="5">5 users</option>
              <option value="5+">5+ users</option>
            </select>
          </div>

          <div class="option-group">
            <div class="clearfix">
            <label style="line-height:inherit;">How do you use fibre?</label>
            <label class="checkbox"><input type="checkbox" name="how_do_you_use_fibre[]" value="Streaming" class="required">Streaming</label>
            <label class="checkbox"><input type="checkbox" name="how_do_you_use_fibre[]" value="Gaming">Gaming</label>
            <label class="checkbox"><input type="checkbox" name="how_do_you_use_fibre[]" value="Browsing">Browsing</label>
            <label class="checkbox"><input type="checkbox" name="how_do_you_use_fibre[]" value="Working from home">Working from home</label>
            <label class="checkbox"><input type="checkbox" name="how_do_you_use_fibre[]" value="Downloading">Downloading</label>
            <label class="checkbox"><input type="checkbox" name="how_do_you_use_fibre[]" value="Telephone calls over the internet, i.e. VoIP">Telephone calls over the internet, i.e. VoIP</label>
            <label class="checkbox"><input type="checkbox" name="how_do_you_use_fibre[]" value="Other" class="other-option-toggle">Other</label>
            </div>
            <div class="hide clearfix other-conditional-field">
              <label style="line-height:inherit;">I use fibre to</label>
              <input type="text" class="required"  name="i_use_fibre_to"/>
            </div>
          </div>

          <div class="option-group">
            <div class="clearfix">
              <label style="line-height:inherit;">Do you own any of the following devices?</label>
              <label class="checkbox"><input type="checkbox" name="do_you_own_any_of_the_following_devices_test_clone_[]" value="Smart TV" class="required">Smart TV</label>
              <label class="checkbox"><input type="checkbox" name="do_you_own_any_of_the_following_devices_test_clone_[]" value="Chromecast">Chromecast</label>
              <label class="checkbox"><input type="checkbox" name="do_you_own_any_of_the_following_devices_test_clone_[]" value="Mi Box">Mi Box</label>
              <label class="checkbox"><input type="checkbox" name="do_you_own_any_of_the_following_devices_test_clone_[]" value="VoIP phone">VoIP phone</label>
              <label class="checkbox"><input type="checkbox" name="do_you_own_any_of_the_following_devices_test_clone_[]" value="Other" class="other-option-toggle">Other</label>
            </div>
            <div class="hide clearfix other-conditional-field">
              <label style="line-height:inherit;">I own this device you may be interested to know</label>
              <input type="text" class="required" name="i_own_this_device_you_may_be_interested_to_know"/>
            </div>
          </div>

          <div class="option-group">
            <div class="clearfix">
              <label style="line-height:inherit;">Are you subscribed to any of the following services?</label>
              <label class="checkbox"><input type="checkbox" name="are_you_subscribed_to_any_of_the_following_services[]" value="Netflix" class="required">Netflix</label>
              <label class="checkbox"><input type="checkbox" name="are_you_subscribed_to_any_of_the_following_services[]" value="Showmax">Showmax</label>
              <label class="checkbox"><input type="checkbox" name="are_you_subscribed_to_any_of_the_following_services[]" value="DStv">DStv</label>
              <label class="checkbox"><input type="checkbox" name="are_you_subscribed_to_any_of_the_following_services[]" value="DStv Now">DStv Now</label>
              <label class="checkbox"><input type="checkbox" name="are_you_subscribed_to_any_of_the_following_services[]" value="Amazon Prime">Amazon Prime</label>
              <label class="checkbox"><input type="checkbox" name="are_you_subscribed_to_any_of_the_following_services[]" value="Other" class="other-option-toggle">Other</label>
            </div>
            <div class="hide clearfix other-conditional-field">
              <label style="line-height:inherit;">I subscribe to another service you may be interested to know</label>
              <input type="text" class="required" name="i_subscribe_to_another_service_you_may_be_interested_to_know"/>
            </div>
          </div>

          <div class="clearfix">
            <label style="line-height:inherit;">Any questions / comments?</label>
            <textarea name="any_questions_comments_"></textarea>
          </div>
        </div>
      </fieldset>
    </section>';
}


  $provider_field = ''; 
  
  if($is_internect != true):
    $provider_field =   '<label>Fibre Provider</label>
    <input type="text" disabled value="'.esc_attr(get_the_title($provider_id)).'" >
    <a href="'.esc_url(get_field('map_page', 'option')).'#faircom-map-wrapper"  class="change-map-variable hide">Change provider</a>';
  endif;
  
  if(isset($_GET['no_coverage'])){

    $location_fields = '';
    $location_param = '';
    $coverage_param = 'No coverage';
    $building_name = '';

    if(isset($_GET['location'])){
      $location_fields = '<input type="hidden" name="street_address" id="street_address">
          <textarea type="text" id="location" name="location" disabled="disabled"></textarea>
          <a href="'.esc_url(get_field('map_page', 'option')).'" class="" id="change-location">Change location</a>';
    }
    else{
      $location_param = 'no-location';
      $coverage_param = 'Unknown';
      $location_fields = ' <textarea type="text" id="street_address" name="street_address"></textarea>';
    }

    $form = '<div class="faircom-map-plugin">
      <div id="success_page" data-url="'.esc_url(get_field('success_page', 'option')).'"></div>
      <div id="faircom-submit-success" class="hide">Thank you. Your submission was successful.</div>
      <div id="faircom-submit-error" class="hide">Sorry, something went wrong. Please try again.</div>
      <form id="faircom-package-form-no-coverage" class="'.esc_attr($location_param).'" enctype="multipart/form-data">
        '.wp_nonce_field('fibre_nonce', 'fibre_nonce_field', true, false).'
        <!--<input type="text" name="business_telephone" autocomplete="off">-->
        <input type="hidden" name="form_url" value="'.esc_url($form_url).'">
        <input type="hidden" id="latlng" name="latlng" value="'.esc_attr($location).'">
        <input type="hidden" name="coverage" value="'.esc_attr($coverage_param).'">
		<!-- Hidden fields for timestamp and IP address -->
		<input type="hidden" name="submission_timestamp" value="'. esc_attr(date('j F Y - g:i a', current_time('timestamp'))) .'">
		<input type="hidden" name="submission_ip" value="'. esc_attr($_SERVER['REMOTE_ADDR'] ?? '') .'">
        <input type="hidden" name="faircom_sign_up_form" value="true"/>
        '.$planned_coverage.'
        '.$future_providers.'
        <div class="clearfix">
        <fieldset>
          <legend>Location</legend>
          <label>Unit No</label><input type="text" name="unit_number">
          <label>Building</label><input type="text" name="building">
          <label>Street address</label>
          '.$location_fields.'
          '.$referral.'
        </fieldset>
        <fieldset>
          <legend>Personal details</legend>
          <label>First name</label>
          <input type="text" name="first_name" class="required">
          <label>Last name</label>
          <input type="text" name="last_name" class="required">
          <label>Email address</label>
          <input type="email" name="email_address" class="required">
          <label>Telephone</label>
          <input type="tel" name="telephone_number" class="required" placeholder="eg. (021) 786 1228">
          <label>Mobile</label>
          <input type="tel" name="cellphone_number" class="required" placeholder="eg. (082) 123 4567">
        </fieldset>
      </div>
        <div class="form-actions">
          <div class="faircape-loader-big hide"></div>
          <input type="submit" name="submit" class="button" value="Submit">
        </div>
      </form>
    </div>';

  }
  elseif($a['layout'] == 'columns'){
    $form = '<div class="faircom-map-plugin">

      <div id="success_page" data-url="'.esc_url(get_field('success_page', 'option')).'"></div>
      <div id="map_page" data-url="'.esc_url($a['map_page']).'"></div>
      <div id="faircom-submit-success" class="hide">Thank you. Your submission was successful.</div>
      <div id="faircom-submit-error" class="hide">Sorry, something went wrong. Please try again.</div>
      <form id="faircom-package-form-columns" class="'.esc_attr($admin_class).'" enctype="multipart/form-data">
        '.wp_nonce_field('fibre_nonce', 'fibre_nonce_field', true, false).'
        <input type="hidden" name="form_url" value="'.esc_url($form_url).'">
        <input type="hidden" name="provider_id" value="'.esc_attr($provider_id).'">
        <input type="hidden" id="latlng" name="latlng" value="'.esc_attr($location).'">
        <input type="hidden" name="package_id" value="'.esc_attr($chosen_package).'">
        <input type="hidden" name="provider_name" value="'.esc_attr($provider_name).'">
        <input type="hidden" name="show_specials" value="'.esc_attr($show_specials).'">
        <input type="hidden" name="disable_cookie" value="'.esc_attr($disable_cookie).'">
        <input type="hidden" name="faircom_sign_up_form" value="true"/>
		<!-- Hidden fields for timestamp and IP address -->
		<input type="hidden" name="submission_timestamp" value="'. esc_attr(date('j F Y - g:i a', current_time('timestamp'))) .'">
		<input type="hidden" name="submission_ip" value="'. esc_attr($_SERVER['REMOTE_ADDR'] ?? '') .'">
        <div class="grid-container">
          <div class="grid-x grid-margin-x grid-margin-y">
            <fieldset class="cell medium-4">
            <legend>Personal Details</legend>
              <label>First name</label>
              <input type="text" name="first_name" class="required">
              <label>Last name</label>
              <input type="text" name="last_name" class="required">
              <label>Email address</label>
              <input type="email" name="email_address" class="required">
              <!--<label>Telephone</label>
              <input type="tel" name="telephone_number" placeholder="eg. (021) 786 1228">-->
              <label>Mobile</label>
              <input type="tel" name="cellphone_number" class="required" placeholder="eg. (082) 123 4567">
              <label>ID / Passport No</label>
              <input type="text" name="id_number" class="required">

              <label>Fibre Provider</label>
              <input type="text" disabled value="'.esc_attr(get_the_title($provider_id)).'" >
              <a href="'.esc_url($a['map_page']).'#faircom-map-wrapper"  class="change-map-variable hide">Change provider</a>
              <label>Home or Business.</label>

              <select id="home_or_business" name="home_or_business">
                '.$home_or_business_select.'
              </select>

              <div id="standard_packages" class="package-option">
              '.$package_details.'
              </div>
              <div id="standard_packages_commercial" class="package-option">
              '.$package_details_commercial.'
              </div>

              <div id="specials_packages" class="hide package-option">
              '.$package_details_specials.'
              </div>
              <div id="specials_packages_commercial" class="hide package-option">
              '.$package_details_commercial_specials.'
              </div>

              <div class="router-section">
              <label>Fibre router</label>
              <label class="checkbox"><input type="radio" name="need_fibre_router" value="yes" class="required">I need a router</label>
              <label class="checkbox"><input type="radio" name="need_fibre_router" value="no">I have a router</label>
              <div class="router-options hide">
                '.$router_options.'
                <!--<p>**T&C\'s apply. If you cancel within 12 months you are liable for the full amount for the free-to-use router.</p>-->
              </div>
              <p id="no_router_message" class="hide">**Kindly note that we are unable to offer you any support & troubleshooting for your router, the router must be configured by yourself and ensure that your router has a WAN port.</p>
            </div>
            <div id="no_router_mandate" class="hide">
                <label class="checkbox full">
                  <input type="checkbox" name="poram_terms" class="required" value="yes">
                  Yes, I agree to the Privately owned <a href="https://faircom.co.za/wp-content/uploads/2026/05/Faircom-Privately-Owned-Router-Acknowledgement-and-Consent-v3-0526.docx" target="_blank">Router Acknowledgement mandate</a>.
                </label>
              </div>
            <p class="commercial-router-text hide">Commercial Router will be quoted on once required specs are received.</p>
              '.$installation_fee.'
              '.$addon_package_select.'
              '.$coupon_form.'
              <div id="what-you-pay"></div>
            </fieldset>

            <fieldset class="cell medium-4">
                <legend>Installation Address</legend>

                <label>Unit No</label><input type="text" name="unit_number">
                <label>Building</label><input type="text" name="building" value="'.esc_attr($building_name).'">
                <label>Street address</label>
                <input type="hidden" name="street_address" id="street_address">
                <textarea type="text" id="location" name="location" disabled="disabled" rows="2"></textarea>
                <a href="'.esc_url($a['map_page']).'" class="change-map-variable">Change location</a>
                <!--<a href="#map" class="change-map-variable">Change location</a>-->
            </fieldset>

            <fieldset class="cell medium-4">
                <legend>Direct Debit Setup</legend>
                <!--<label>Account Holder</label>
                <input type="text" name="account_holder" class="required">-->
                <label>Bank</label>
                <input type="text" name="bank" class="required">
                <label>Account Number</label>
                <input type="number" name="account_number" class="required">
                <label>Branch Code</label>
                <input type="number" name="branch_code" class="required">
                <label>Account Type</label>
                <select name="account_type" class="required">
                  <option value="" disabled selected>-- Choose account type --</option>
                  <option value="Cheque">Cheque</option>
                  <option value="Savings">Savings</option>
                  <option value="Current">Current</option>
                </select>

                <section>
          <fieldset>
           <!-- UPLOAD SECTION--><BR><BR>
                <label>Copy of ID</label>
                <input type="file" name="ID" id="ID" accept="application/pdf" >
                <BR><BR>
                <label>bank Statements</label>
                <input type="file" name="Bank" id="Bank" accept="application/pdf" >
                <BR><BR>
                <label>Latest Payslip</label>
                <input type="file" name="Payslip" id="Payslip" accept="application/pdf" >
                <BR><BR>
                <!-- COMPLETE UPLOAD SECTION-->
                </select>
          </fieldset>

                <label class="checkbox full">
            <input type="checkbox" name="payment_method" class="required" value="yes">
            Yes, I authorise Faircape Communications CC t/a Faircom to debit my account in advance on the 1st or 28th day of each month.
          </label>
		  <label class="checkbox full">
		  <input type="checkbox" name="emt_terms" class="required" value="yes">
          Yes, I agree to the Electronic Mandate terms listed below
          </label>
		  <p>I hereby authorise Faircape Communications CC t/a Faircom to debit my account in advance on the 1st, 7th or 28th of each month with the total amount payable on my monthly account. Abbreviated Shortname to be used: FAIRCOM Contract Reference Number: ____________ ("Agreement") I hereby authorise Netcash (Pty) Ltd to issue and deliver payment instructions to your banker for collection against my above-mentioned account at my above-mentioned bank on condition that the sum of such payment instructions will not differ from my obligations as agreed to in the Agreement. The individual payment instructions so authorised must be issued and delivered on the date when the obligation in terms of the Agreement is due and the amount of each individual payment instruction may not differ as agreed to in terms of the Agreement. The payment instructions so authorised to be issued must carry reference to the Agreement and/or the Contract Reference Number, included in the said payment instructions, and must be provided to identify the specific contract. The said Agreement and/or Contract Reference Number should be added to this form before the issuing of any payment instruction and communicated directly after having been completed. I agree that the first payment instruction will be issued and delivered on a date in accordance with the Agreement and thereafter regularly on the 1st, or 28th of each month. If however, the date of the payment instruction falls on a non-processing day (weekend or public holiday) I agree that the payment instruction may be debited against my account on the following business day. Subsequent payment instructions will continue to be delivered in terms of this authority until the obligations in terms of the Agreement have been paid or until this authority is cancelled by me by giving you notice in writing in accordance with the Agreement. MANDATE I acknowledge that all payment instructions issued by you will be treated by my above mentioned bank as if the instructions had been issued by me personally. CANCELLATION I agree that although this authority and mandate may be cancelled by me, such cancellation will not cancel the Agreement. I also understand that I cannot reclaim amounts, which have been withdrawn from my account (paid) in terms of this authority and mandate if such amounts were legally owing to you. ASSIGNMENT: I acknowledge that this authority may be ceded or assigned to a third party if the Agreement is also ceded or assigned to that third party.</p>
		  <label class="checkbox full">
		  <input type="checkbox" name="general_terms" class="required" value="yes">
		  Yes, I agree to Faircom\'s General Terms and Conditions available here: <a href="' . esc_url($terms_and_conditions_url) . '">General Terms and Conditions</a>
		  </label>
		    <div id="terms">
                '.$terms.'
              </div>
            </fieldset>
          </div>
        </div>

        <div class="cell medium-12 form-actions text-center">
          <div class="faircape-loader-big hide"></div>
          <input type="submit" name="submit" class="button" value="Submit" style="padding: 15px;line-height: 1.5;min-width: 160px;margin-bottom:60px;">
        </div>
      </form>
    </div>';
  }

  elseif(isset($_GET['light_signup'])){

    $form = '<div class="faircom-map-plugin">
      <div id="map_page" data-url="'.esc_url(get_field('map_page', 'option')).'"></div>
      <div id="faircom-submit-success" class="hide">Thank you. Your submission was successful. <br/>This page will automatically reload in 5 seconds.</div>
      <div id="faircom-submit-error" class="hide">Sorry, something went wrong. Please try again.</div>

      <form id="faircom-package-form" class="'.esc_attr($admin_class).'" enctype="multipart/form-data">
        '.wp_nonce_field('fibre_nonce', 'fibre_nonce_field', true, false).'
        <input type="hidden" name="form_url" value="'.esc_url($form_url).'">
        <input type="hidden" name="provider_id" value="'.esc_attr($provider_id).'">
        <input type="hidden" id="latlng" name="latlng" value="'.esc_attr($location).'">
        <input type="hidden" name="package_id" value="'.esc_attr($chosen_package).'">
        <input type="hidden" name="provider_name" value="'.esc_attr($provider_name).'">
        <input type="hidden" name="show_specials" value="'.esc_attr($show_specials).'">
        <input type="hidden" name="disable_cookie" value="'.esc_attr($disable_cookie).'">
        <input type="hidden" name="faircom_sign_up_form" value="true"/>
		<!-- Hidden fields for timestamp and IP address -->
		<input type="hidden" name="submission_timestamp" value="'. esc_attr(date('j F Y - g:i a', current_time('timestamp'))) .'">
		<input type="hidden" name="submission_ip" value="'. esc_attr($_SERVER['REMOTE_ADDR'] ?? '') .'">
        <h3>Signup type</h3>
        <section>
          <fieldset>
          <p>Would you like to sign up for fibre now or enquire for more info?</p>
          <label class="checkbox full-width"><input type="radio" name="full_signup" value="1" class="required">Sign up now</label>
          <label class="checkbox full-width"><input type="radio" name="full_signup" value="0">Enquire</label>
          </fieldset>
        </section>

        <h3>Personal details</h3>
        <section>
          <fieldset>
            <legend>Personal details</legend>
            <label>First name</label>
            <input type="text" name="first_name" class="required">
            <label>Last name</label>
            <input type="text" name="last_name" class="required">
            <label>Email address</label>
            <input type="email" name="email_address" class="required">
            <label>Telephone</label>
            <input type="tel" name="telephone_number" placeholder="eg. (021) 786 1228">
            <label>Mobile</label>
            <input type="tel" name="cellphone_number" class="required" placeholder="eg. (082) 123 4567">
            <div id="id_container" class="hide">
              <label>ID / Passport No</label>
              <input type="text" name="id_number" class="required">
            </div>
          </fieldset>
        </section>
      </form>

      <div class="hide" id="package_details_container">
        <h3>Package details</h3>
        <section>
          <fieldset>
            <legend>Package details</legend>
            <label>Fibre Provider</label>
            <input type="text" disabled value="'.esc_attr(get_the_title($provider_id)).'" >
            <a href="'.esc_url(get_field('map_page', 'option')).'#faircom-map-wrapper"  class="change-map-variable hide">Change provider</a>
            <label>Home or Business</label>
            <select id="home_or_business" name="home_or_business">
              '.$home_or_business_select.'
            </select>

            <div id="standard_packages" class="package-option">
            '.$package_details.'
            </div>
            <div id="standard_packages_commercial" class="package-option">
            '.$package_details_commercial.'
            </div>

            <div id="specials_packages" class="hide package-option">
            '.$package_details_specials.'
            </div>
            <div id="specials_packages_commercial" class="hide package-option">
            '.$package_details_commercial_specials.'
            </div>

            <div class="">
              <label>Fibre router</label>
              <label class="checkbox"><input type="radio" name="need_fibre_router" value="yes" class="required">I need a router</label>
              <label class="checkbox"><input type="radio" name="need_fibre_router" value="no">I have a router</label>
              <div class="router-options hide">
                '.$router_options.'
                <!--<p>**T&C\'s apply. If you cancel within 12 months you are liable for the full amount for the free-to-use router.</p>-->
              </div>
              <p id="no_router_message" class="hide">**Kindly note that we are unable to offer you any support & troubleshooting for your router, the router must be configured by yourself and ensure that your router has a WAN port.</p>
            </div>           
            <div id="no_router_mandate" class="hide">
                <label class="checkbox full">
                  <input type="checkbox" name="poram_terms" class="required" value="yes">
                  Yes, I agree to the Privately owned <a href="https://faircom.co.za/wp-content/uploads/2026/05/Faircom-Privately-Owned-Router-Acknowledgement-and-Consent-v3-0526.docx" target="_blank">Router Acknowledgement mandate</a>.
                </label>
              </div> 
            <p class="commercial-router-text hide">Commercial Router will be quoted on once required specs are received.</p>
            '.$installation_fee.'
            '.$addon_package_select.'
            <label>Unit No</label><input type="text" name="unit_number">
            <label>Building</label><input type="text" name="building" value="'.esc_attr($building_name).'">
            <label>Street address</label>
            <input type="hidden" name="street_address" id="street_address">
            <textarea type="text" id="location" name="location" disabled="disabled"></textarea>
            <a href="'.esc_url(get_field('map_page', 'option')).'#faircom-map-wrapper" class="change-map-variable">Change location</a>
            <!--<a href="#map" class="change-map-variable">Change location</a>-->
            '.$referral.'
            '.$coupon_form.'
            <div id="what-you-pay"></div>
          </fieldset>
        </section>
      </div>
      <div class="hide" id="survey_container">
      '.$survey.'
      </div>

      <div class="hide" id="billing_details_container">
        <h3>Billing address</h3>
        <section>
          <fieldset>
            <legend>Billing Address</legend>
            <label>Street</label>
            <input type="text" name="billing_street" class="required">
            <label>Suburb</label>
            <input type="text" name="billing_suburb" class="required">
            <label>City</label>
            <input type="text" name="billing_city" class="required">
            <label>Province/Region</label>
            <input type="text" name="billing_province" class="required">
            <label>Postal Code</label>
            <input type="text" name="billing_postal_code" class="width-50 required">
            <label>Country</label>
            <select name="billing_country">
              <option value="South Africa">South Africa</option>
              <option value="Other">Other</option>
            </select>
          </fieldset>
        </section>
      </div>

      <div class="hide" id="payment_details_container">
        <h3>Payment details</h3>
        <section>
          <fieldset>
            <legend>Payment details</legend>
            <label>Account Holder</label>
            <input type="text" name="account_holder" class="required">
            <label>Bank</label>
            <input type="text" name="bank" class="required">
            <label>Account Number</label>
            <input type="number" name="account_number" class="required">
            <label>Branch Code</label>
            <input type="number" name="branch_code" class="required">
            <label>Account Type</label>
            <select name="account_type" class="required">
              <option value="" disabled selected>-- Choose account type --</option>
              <option value="Cheque">Cheque</option>
              <option value="Savings">Savings</option>
              <option value="Current">Current</option>
            </select>
		  </fieldset>

        <section>
          <fieldset>
           <!-- UPLOAD SECTION--><BR><BR>
                <label>Copy of ID</label>
                <input type="file" name="ID" id="ID" accept="application/pdf" >
                <BR><BR>
                <label>bank Statements</label>
                <input type="file" name="Bank" id="Bank" accept="application/pdf" >
                <BR><BR>
                <label>Latest Payslip</label>
                <input type="file" name="Payslip" id="Payslip" accept="application/pdf" >
                <BR><BR>
                <!-- COMPLETE UPLOAD SECTION-->
                </select>
          </fieldset>


          <label class="checkbox full">
            <input type="checkbox" name="payment_method" class="required" value="yes">
            Yes, I authorise Faircape Communications CC t/a Faircom to debit my account in advance on the 1st or 28th day of each month.
          </label>
		  <label class="checkbox full">
		  <input type="checkbox" name="emt_terms" class="required" value="yes">
          Yes, I agree to the Electronic Mandate terms listed below
          </label>
		  <p>I hereby authorise Faircape Communications CC t/a Faircom to debit my account in advance on the 1st, 7h or 28th of each month with the total amount payable on my monthly account. Abbreviated Shortname to be used: FAIRCOM Contract Reference Number: ____________ ("Agreement") I hereby authorise Netcash (Pty) Ltd to issue and deliver payment instructions to your banker for collection against my above-mentioned account at my above-mentioned bank on condition that the sum of such payment instructions will not differ from my obligations as agreed to in the Agreement. The individual payment instructions so authorised must be issued and delivered on the date when the obligation in terms of the Agreement is due and the amount of each individual payment instruction may not differ as agreed to in terms of the Agreement. The payment instructions so authorised to be issued must carry reference to the Agreement and/or the Contract Reference Number, included in the said payment instructions, and must be provided to identify the specific contract. The said Agreement and/or Contract Reference Number should be added to this form before the issuing of any payment instruction and communicated directly after having been completed. I agree that the first payment instruction will be issued and delivered on a date in accordance with the Agreement and thereafter regularly on the 1st, 5th or 28th of each month. If however, the date of the payment instruction falls on a non-processing day (weekend or public holiday) I agree that the payment instruction may be debited against my account on the following business day. Subsequent payment instructions will continue to be delivered in terms of this authority until the obligations in terms of the Agreement have been paid or until this authority is cancelled by me by giving you notice in writing in accordance with the Agreement. MANDATE I acknowledge that all payment instructions issued by you will be treated by my above mentioned bank as if the instructions had been issued by me personally. CANCELLATION I agree that although this authority and mandate may be cancelled by me, such cancellation will not cancel the Agreement. I also understand that I cannot reclaim amounts, which have been withdrawn from my account (paid) in terms of this authority and mandate if such amounts were legally owing to you. ASSIGNMENT: I acknowledge that this authority may be ceded or assigned to a third party if the Agreement is also ceded or assigned to that third party.</p>
		  <label class="checkbox full">
		  <input type="checkbox" name="general_terms" class="required" value="yes">
		  Yes, I agree to Faircom\'s General Terms and Conditions available here: <a href="' . esc_url($terms_and_conditions_url) . '">General Terms and Conditions</a>
		  </label>
		    <div id="terms">
                '.$terms.'
              </div>
        </section>
      </div>

      <div class="faircape-loader-big hide"></div>
    </div>';
  }

  else{
    // this is the form that is being used
    $form = '<div class="faircom-map-plugin">
      <div id="success_page" data-url="'.esc_url(get_field('success_page', 'option')).'"></div>
      <div id="map_page" data-url="'.esc_url(get_field('map_page', 'option')).'"></div>
      <div id="faircom-submit-success" class="hide">Thank you. Your submission was successful.</div>
      <div id="faircom-submit-error" class="hide">Sorry, something went wrong. Please try again.</div>

      <form id="faircom-package-form" class="'.esc_attr($admin_class).'"  data-show_survey="'.esc_attr($show_survey).'" enctype="multipart/form-data">
        '.wp_nonce_field('fibre_nonce', 'fibre_nonce_field', true, false).'
        <input type="hidden" name="form_url" value="'.esc_url($form_url).'">
        <input type="hidden" name="provider_id" value="'.esc_attr($provider_id).'">
        <input type="hidden" id="latlng" name="latlng" value="'.esc_attr($location).'">
        <input type="hidden" name="package_id" value="'.esc_attr($chosen_package).'">
        <input type="hidden" name="provider_name" value="'.esc_attr($provider_name).'">
        <input type="hidden" name="show_specials" value="'.esc_attr($show_specials).'">
        <input type="hidden" name="disable_cookie" value="'.esc_attr($disable_cookie).'">
		<!-- Hidden fields for timestamp and IP address -->
 		<input type="hidden" name="submission_timestamp" value="'. esc_attr(date('j F Y - g:i a', current_time('timestamp'))) .'">
		<input type="hidden" name="submission_ip" value="'. esc_attr($_SERVER['REMOTE_ADDR'] ?? '') .'">
        <input type="hidden" name="faircom_sign_up_form" value="true"/>
        '.$survey.'


        <h3>Package details</h3>
        <section>
        <!--<input type="text" name="business_telephone" autocomplete="off">-->
          <fieldset>
            <legend>Package details</legend>
            
            '.$provider_field.'  
            
            <label>Home or Business</label>

            <select id="home_or_business" name="home_or_business">
              '.$home_or_business_select.'
            </select>

            <div id="standard_packages" class="package-option">
            '.$package_details.'
            </div>
            <div id="standard_packages_commercial" class="package-option">
            '.$package_details_commercial.'
            </div>

            <div id="specials_packages" class="hide package-option">
            '.$package_details_specials.'
            </div>
            <div id="specials_packages_commercial" class="hide package-option">
            '.$package_details_commercial_specials.'
            </div>


            <div class="router-section">
              <label>Fibre router</label>
              <label class="checkbox"><input type="radio" name="need_fibre_router" value="yes" class="required">I need a router</label>
              <label class="checkbox"><input type="radio" name="need_fibre_router" value="no">I have a router</label>
              <div class="router-options hide">
                '.$router_options.'
                <!--<p>**T&C\'s apply. If you cancel within 12 months you are liable for the full amount for the free-to-use router.</p>-->
             
                <label style="line-height:1.5">Would you like to collect the router or have it delivered?</label>
                <label class="checkbox"><input type="radio" name="deliver_router" value="yes" class="required">Deliver to me (R200.00 delivery fee)</label>
                <label class="checkbox"><input type="radio" name="deliver_router" value="no">I\'ll collect</label>
            
                </div>
                
              <p id="no_router_message" class="hide">**Kindly note that we are unable to offer you any support & troubleshooting for your router, the router must be configured by yourself and ensure that your router has a WAN port.</p>
              <div id="no_router_mandate" class="hide">
                <label class="checkbox full">
                  <input type="checkbox" name="poram_terms" class="required" value="yes">
                  Yes, I agree to the Privately owned <a href="https://faircom.co.za/wp-content/uploads/2026/06/Faircom-Privately-Owned-Router-Acknowledgement-and-Consent-v3-0526.pdf" target="_blank">Router Acknowledgement mandate</a>.
                  <b>Please download the mandate and submit it on the Payments tab when uploading all your documents.</b>
                </label>
              </div>
            <div class="contract-options-section hide">
              <label>Contract Options</label>
              <select name="contract_options">
                <option value="Choose an option" selected>Choose an option</option>
                <option value="Month to Month Contract">Month-to-Month</option>
                <option value="Twelve Month Contract">Twelve Month Contract</option>
              </select>
              <div class="contract-options hide">
                <p id="twelve_month_contract_message" class="notice-message hide">**Get the first month free when selecting a 12 Month contract</p>
              </div>
            </div>

            <div class="homeowner-tenant-options-section hide">
              <label>Occupancy Type</label>
              <select name="homeowner_or_tenant">
                <option value="Choose an option" selected>Choose an option</option>
                <option value="Tenant">Tenant</option>
                <option value="Home Owner">Home Owner</option>
              </select>
              <div class="free-ups-options hide">
                <label>Would you like a free-to-use UPS?</label>
                <select name="free_ups_option">
                  <option value="Choose an option" selected>Choose an option</option>
                  <option value="Yes">Yes</option>
                  <option value="No">No</option>
                </select>
              </div>
            </div>

            <p class="commercial-router-text hide">Commercial Router will be quoted on once required specs are received.</p>
            '.$installation_fee.'
            '.$addon_package_select.'

       
            <label>Unit No</label><input type="text" name="unit_number">
            <label>Building</label><input type="text" name="building" value="'.esc_attr($building_name).'">
            <label>Street address</label>
            <input type="hidden" name="street_address" id="street_address">
            <textarea type="text" id="location" name="location" disabled="disabled"></textarea>
            <a href="'.esc_url(get_field('map_page', 'option')).'#faircom-map-wrapper" class="change-map-variable">Change location</a>
            <!-- <a href="#map" class="change-map-variable">Change location</a>-->
            '.$referral.'
            '.$coupon_form.'

            <div id="what-you-pay"></div>
          </fieldset>
        </section>

        <h3>Personal details</h3>
        <section>
          <fieldset>
            <legend>Personal details</legend>
            <label>First name</label>
            <input type="text" name="first_name" class="required">
            <label>Last name</label>
            <input type="text" name="last_name" class="required">
            <label>Email address</label>
            <input type="email" name="email_address" class="required">
            <label>Telephone</label>
            <input type="tel" name="telephone_number" placeholder="eg. (021) 786 1228">
            <label>Mobile</label>
            <input type="tel" name="cellphone_number" class="required" placeholder="eg. (082) 123 4567">
            <label>ID / Passport No</label>
            <input type="text" name="id_number">
          </fieldset>
        </section>

        <h3>Billing address</h3>
        <section>
          <fieldset>
            <legend>Billing Address</legend>
            <label>Street</label>
            <input type="text" name="billing_street" class="required">
            <label>Suburb</label>
            <input type="text" name="billing_suburb" class="required">
            <label>City</label>
            <input type="text" name="billing_city" class="required">
            <label>Province/Region</label>
            <input type="text" name="billing_province" class="required">
            <label>Postal Code</label>
            <input type="text" name="billing_postal_code" class="width-50 required">
            <label>Country</label>
            <select name="billing_country">
              <option value="South Africa">South Africa</option>
              <option value="Other">Other</option>
            </select>
          </fieldset>
          </section>

          <h3>Payment details</h3>
          <section>
          <fieldset>
            <legend>Payment details</legend>
            <label>Account Holder</label>
            <input type="text" name="account_holder" class="required">
            <label>Bank</label>
            <input type="text" name="bank" class="required">
            <label>Account Number</label>
            <input type="number" name="account_number" class="required">
            <label>Branch Code</label>
            <input type="number" name="branch_code" class="required">
            <label>Account Type</label>
            <select name="account_type" class="required">
              <option value="" disabled selected>-- Choose account type --</option>
              <option value="Cheque">Cheque</option>
              <option value="Savings">Savings</option>
              <option value="Current">Current</option>
            </select>
          </fieldset>
          <section>
          <fieldset>
           
                <label>⁠ID/Passport</label>
                <input type="file" name="ID" id="ID" accept="application/pdf" >
                <BR><BR>
                <label>Proof of Bank account</label>
                <input type="file" name="Bank" id="Bank" accept="application/pdf" >
                <BR><BR>
				<label>Proof of Address</label>
                <input type="file" name="Address" id="Address" accept="application/pdf" >
                <BR><BR>
				<label>Router Acknowledgement Mandate</label>
                <input type="file" name="RouterMandate" id="RouterMandate" accept="application/pdf" >
                <BR><BR>
                <input type="hidden" name="id_file_url" id="id_file_url" value="">
                <input type="hidden" name="bank_file_url" id="bank_file_url" value="">
				<input type="hidden" name="address_file_url" id="address_file_url" value="">
				<input type="hidden" name="router_acknowledgement_mandate_file_url" id="router_acknowledgement_mandate_file_url" value="">
          </fieldset>

		  <label class="checkbox full">
            <input type="checkbox" name="payment_method" class="required" value="yes">
            Yes, I authorise Faircape Communications CC t/a Faircom to debit my account in advance on the 1st or 28th day of each month.
          </label>
		  <label class="checkbox full">
		  <input type="checkbox" name="emt_terms" class="required" value="yes">
          Yes, I agree to the Electronic Mandate terms listed below
          </label>
		  <p>I hereby authorise Faircape Communications CC t/a Faircom to debit my account in advance on the 1st, 7th or 28th of each month with the total amount payable on my monthly account. Abbreviated Shortname to be used: FAIRCOM Contract Reference Number: ____________ ("Agreement") I hereby authorise Netcash (Pty) Ltd to issue and deliver payment instructions to your banker for collection against my above-mentioned account at my above-mentioned bank on condition that the sum of such payment instructions will not differ from my obligations as agreed to in the Agreement. The individual payment instructions so authorised must be issued and delivered on the date when the obligation in terms of the Agreement is due and the amount of each individual payment instruction may not differ as agreed to in terms of the Agreement. The payment instructions so authorised to be issued must carry reference to the Agreement and/or the Contract Reference Number, included in the said payment instructions, and must be provided to identify the specific contract. The said Agreement and/or Contract Reference Number should be added to this form before the issuing of any payment instruction and communicated directly after having been completed. I agree that the first payment instruction will be issued and delivered on a date in accordance with the Agreement and thereafter regularly on the  1st or 28th  of each month. If however, the date of the payment instruction falls on a non-processing day (weekend or public holiday) I agree that the payment instruction may be debited against my account on the following business day. Subsequent payment instructions will continue to be delivered in terms of this authority until the obligations in terms of the Agreement have been paid or until this authority is cancelled by me by giving you notice in writing in accordance with the Agreement. MANDATE I acknowledge that all payment instructions issued by you will be treated by my above mentioned bank as if the instructions had been issued by me personally. CANCELLATION I agree that although this authority and mandate may be cancelled by me, such cancellation will not cancel the Agreement. I also understand that I cannot reclaim amounts, which have been withdrawn from my account (paid) in terms of this authority and mandate if such amounts were legally owing to you. ASSIGNMENT: I acknowledge that this authority may be ceded or assigned to a third party if the Agreement is also ceded or assigned to that third party.</p>
		  <label class="checkbox full">
		  <input type="checkbox" name="general_terms" class="required" value="yes">
		  Yes, I agree to Faircom\'s General Terms and Conditions available here: <a href="' . esc_url($terms_and_conditions_url) . '">General Terms and Conditions</a>
		  </label>
		   <div id="terms">
                '.$terms.'
              </div>
        </section>
      </form>
      <div class="faircape-loader-big hide"></div>
    </div>';

    $form = $form."
    <script>
    jQuery(document).ready(function() {
    // Function to handle file upload on change
    jQuery('#Bank').on('change', function() {
        var formData = new FormData();
        var fileInput = this;

        // Append the selected file to the FormData object
        var formData = new FormData();
        formData.append('file', fileInput.files[0]); // Append your file
        formData.append('security', ajax_object.ajax_nonce); // Append the nonce
        formData.append('action', 'handle_file_upload'); // The action hook

        jQuery.ajax({
            url: ajax_object.ajaxurl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    console.log('File uploaded successfully:', response.data);
                    jQuery('#bank_file_url').val(response.data.file_url);
                } else {
                    console.log('File upload failed:', response.data);
                }
            },
            error: function(error) {
                console.log('AJAX error:', error);
            }
        });
    });
	
	jQuery('#Address').on('change', function() {
        var formData = new FormData();
        var fileInput = this;

        // Append the selected file to the FormData object
        var formData = new FormData();
        formData.append('file', fileInput.files[0]); // Append your file
        formData.append('security', ajax_object.ajax_nonce); // Append the nonce
        formData.append('action', 'handle_file_upload'); // The action hook

        jQuery.ajax({
            url: ajax_object.ajaxurl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    console.log('File uploaded successfully:', response.data);
                    jQuery('#address_file_url').val(response.data.file_url);
                } else {
                    console.log('File upload failed:', response.data);
                }
            },
            error: function(error) {
                console.log('AJAX error:', error);
            }
        });
    });

    jQuery('#ID').on('change', function() {
        var formData = new FormData();
        var fileInput = this;

        // Append the selected file to the FormData object
        var formData = new FormData();
        formData.append('file', fileInput.files[0]); // Append your file
        formData.append('security', ajax_object.ajax_nonce); // Append the nonce
        formData.append('action', 'handle_file_upload'); // The action hook

        jQuery.ajax({
            url: ajax_object.ajaxurl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    console.log('File uploaded successfully:', response.data);
                    jQuery('#id_file_url').val(response.data.file_url);
                } else {
                    console.log('File upload failed:', response.data);
                }
            },
            error: function(error) {
                console.log('AJAX error:', error);
            }
        });
    });
    
    jQuery('#RouterMandate').on('change', function() {
        var formData = new FormData();
        var fileInput = this;

        // Append the selected file to the FormData object
        var formData = new FormData();
        formData.append('file', fileInput.files[0]); // Append your file
        formData.append('security', ajax_object.ajax_nonce); // Append the nonce
        formData.append('action', 'handle_file_upload'); // The action hook

        jQuery.ajax({
            url: ajax_object.ajaxurl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    console.log('File uploaded successfully:', response.data);
                    jQuery('#router_acknowledgement_mandate_file_url').val(response.data.file_url);
                } else {
                    console.log('File upload failed:', response.data);
                }
            },
            error: function(error) {
                console.log('AJAX error:', error);
            }
        });
    });
});
</script>
";
  }

  return $form;

}
add_shortcode( 'faircom_fibre_enquiry_form', 'faircom_fibre_enquiry_form' );

add_action('wp_ajax_handle_file_upload', 'handle_file_upload');
add_action('wp_ajax_nopriv_handle_file_upload', 'handle_file_upload');

function handle_file_upload() {
    // Verify the nonce
    if (!wp_verify_nonce($_POST['security'] ?? '', 'file_upload_nonce')) {
        wp_send_json_error('Nonce verification failed.');
    }

    if (empty($_FILES['file'])) {
        wp_send_json_error('No file was uploaded.');
    }

    // Handle the file upload with security measures
    $file = $_FILES['file'];
    
    // Check file size (5MB limit)
    $max_size = 5 * 1024 * 1024;
    if ($file['size'] > $max_size) {
        wp_send_json_error('File size exceeds maximum allowed size of 5MB.');
    }
    
    // Check file type
    $file_type = wp_check_filetype($file['name']);
    if ($file_type['ext'] !== 'pdf') {
        wp_send_json_error('Only PDF files are allowed.');
    }

    $upload = wp_handle_upload($file, array(
        'test_form' => false,
        'test_type' => true,
        'mimes' => array('pdf' => 'application/pdf')
    ));

    if ($upload && !isset($upload['error'])) {
        wp_send_json_success(array('file_url' => $upload['url']));
    } else {
        wp_send_json_error('File upload error: ' . ($upload['error'] ?? 'Unknown error'));
    }
}

function enqueue_my_script() {
    wp_enqueue_script('my-upload-script', get_template_directory_uri() . '/js/upload.js', array('jquery'), null, true);

    // Generate and pass the nonce to the script
    wp_localize_script('my-upload-script', 'ajax_object', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'ajax_nonce' => wp_create_nonce('file_upload_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'enqueue_my_script');