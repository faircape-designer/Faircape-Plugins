<?php

function allowed_post_params($allowed_params=[]) {
  $allowed_array = [];
  foreach($allowed_params as $param) {
    if(isset($_POST[$param])) {
      $allowed_array[$param] = $_POST[$param];
    } else {
      $allowed_array[$param] = NULL;
    }
  }
  return $allowed_array;
}

add_action( 'wp_ajax_frogfoot_overlay_query', 'frogfoot_overlay_query' );
add_action( 'wp_ajax_nopriv_frogfoot_overlay_query', 'frogfoot_overlay_query' );
function frogfoot_overlay_query(){
  //check_ajax_referer( 'fibre_map_nonce', 'security' );

  $ch = curl_init();

  curl_setopt($ch, CURLOPT_URL, "https://isp-test.frogfoot.com/frogfoot/rest/api/frogfootftth/isplinkorderftth/v1/getprecincts");
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, "");
  curl_setopt($ch, CURLOPT_POST, 1);

  $headers = array();
  $headers[] = "Content-Type: application/json";
  $headers[] = "Apikey: GVnAaqBFqbU9ncuyLXANl1B0l4bZ4k5ZekXw76yHxCk=";
  $headers[] = "Accountid: 86";
  $headers[] = "Username: amgjtv";
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

  $result = curl_exec($ch);
  if (curl_errno($ch)) {
      echo 'Error:' . curl_error($ch);
  }
  curl_close ($ch);

  echo $result;
  die();
}

function frogfoot_query($lat, $lng){
  $ch = curl_init();

  curl_setopt($ch, CURLOPT_URL, "https://api.frogfoot.com/frogfoot/rest/api/frogfootftth/isplinkorderftth/v1/checkfeasibility");
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, "{\"gpsCoords\":\" ".$lat.",".$lng."\"}");
  curl_setopt($ch, CURLOPT_POST, 1);

  $headers = array();
  $headers[] = "Content-Type: application/json";
  $headers[] = "Apikey: GVnAaqBFqbU9ncuyLXANl1B0l4bZ4k5ZekXw76yHxCk=";
  $headers[] = "Accountid: 86";
  $headers[] = "Username: amgjtv";
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

  //curl_setopt($ch, CURLOPT_TIMEOUT, 10);
  curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);

  $result = curl_exec($ch);
  if (curl_errno($ch)) {
      echo 'Error:' . curl_error($ch);
  }
  curl_close ($ch);

  return $result;
}

function openserve_query($lat, $lng){
  $data = array(
    'LAT' => $lat,
    'LON' => $lng
    );

  $url = 'https://apps.openserve.co.za/gis/apps/api/ucmTechOSFibre';
  $curl = curl_init();

  curl_setopt($curl, CURLOPT_POST, 1);
  $url = sprintf("%s?%s", $url, http_build_query($data));
  curl_setopt($curl, CURLOPT_URL, $url);
  curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
  //åcurl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
  curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 5);
  //curl_setopt($curl, CURLOPT_TIMEOUT, 30);
  //curl_setopt ($curl, CURLOPT_SSLVERSION, 6);
  //curl_setopt ($curl, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);

  $result = curl_exec($curl);
  curl_close($curl);

  return $result;
}

//Faircom provider results
add_action( 'wp_ajax_faircom_provider_results', 'faircom_provider_results' );
add_action( 'wp_ajax_nopriv_faircom_provider_results', 'faircom_provider_results' );

function faircom_provider_results(){
  //check_ajax_referer( 'fibre_map_nonce', 'security' );

  //log_it('running init');
  $post_params = allowed_post_params(['form_page', 'providers', 'location', 'building','area', 'frogfoot_id', 'openserve_id', 'light_signup']);

  $providers = $post_params['providers'];
  $form_page = strip_tags($post_params['form_page']);

  $light_signup = $post_params['light_signup'];

  if($light_signup == true){
    $light_signup = '&light_signup=true';
  }
  else{
    $light_signup == '';
  }

  if(!array_filter($providers, 'is_numeric') && $providers != ''){
    die;
  }

  $location = strip_tags($post_params['location']);

  //$area = '';
  //$area = implode(',', $post_params['area']);
  $area = implode(',', (array) $post_params['area']);
  $area = urlencode($area);
  if (is_array($area))
  {
    foreach ($area as $single_area):
      log_it('area in array' . $single_area);
    endforeach;
  }
  else {
    log_it('area: ' . $area);
  }

  $building = '';
  $building_name = strip_tags($post_params['building']);
  $building_name = urlencode($building_name);
  if($building_name){
    $building = '&building='.$building_name;
  }

  session_start();
  $_SESSION["providers"] = $providers;
  $_SESSION["location"] = $location;
  $_SESSION["building"] = $building_name;
  $_SESSION["area"] = $area;
   //log_it('running session');

  //$location = $_POST['location'];
  $location = explode(',', $location);
  $lat  = floatval( filter_var($location[0], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION ));
  $lng = floatval( filter_var( $location[1], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION));

  $openserve = openserve_query($lat, $lng);
  $frogfoot = frogfoot_query($lat, $lng);

  //$openserve = '';
  //$frogfoot = '';

  $openserve_id = strip_tags($post_params['openserve_id']);
  $frogfoot_id = strip_tags($post_params['frogfoot_id']);

  //echo $openserve;
  //echo $frogfoot;

  $openserve_response = json_decode($openserve, true);
  $frogfoot_response = json_decode($frogfoot, true);

  //var_dump($openserve);

  if($openserve_response['FTTH_Status'] == 'Working'){
    $providers[] = $openserve_id;
  }
  //Future

  //var_dump($frogfoot_response);
  //echo $frogfoot_response['precinct-status'];

if (isset($frogfoot_response['result'])):
  if($frogfoot_response['result'] == 'Ok'){
    if($frogfoot_response['precinct-status'] == 'Live'){
      $providers[] = $frogfoot_id;
    }
  }
endif;

  //og_it('got data from apis');
  $static_provider = get_field('static_provider', 'option');

  //$static_providers = get_field('static_providers', 'option');
  //$intersect = array_intersect($static_providers, $providers);

  if(in_array($static_provider, $providers)){
    $static_disabled = '';
    $disabled_text = '';
  }

  $show_static_provider_when_unavailable = get_field('show_static_provider_when_unavailable', 'option');

  if($show_static_provider_when_unavailable == true){
    if(!in_array($static_provider, $providers)){
      $static_disabled = 'disabled';
      array_push($providers, $static_provider);
      $disabled_text = '<p style="margin-bottom:0;margin-top:15px;line-height:1.2;"><small><strong>*Sorry, Internect is not available in your area. Please select an available provider.</strong></small></p>';
    }
  }

  global $post;
    $args = array(
      'post_type' => 'provider',
      'post__in' => $providers,
      'posts_per_page' => -1,
    );
  $the_query = new WP_Query( $args );

  $provider_results = [];
  $provider_results['status'] = 'none';
  $provider_results['results'] = '';
  //$provider_results_header = get_field('provider_results_header', 'option');
  $provider_results_header = get_field('coverage_message', 'option');


  if ( $the_query->have_posts() && !empty($providers)){
    $provider_results['status'] = 'live';
    $provider_results['results'] .= '<div id="results_header">'.$provider_results_header.'</div>';
    $provider_results['results'] .= '<a id="results_close" href="#">Clear search <span>×</span></a>';
    $provider_results['results'] .= '<div class="faircom-packages-wrapper">';
    while ( $the_query->have_posts() ) { $the_query->the_post();

      $povider_logo = '';
      $logo = get_field('provider_logo');
      if($logo){
        $povider_logo = '<img src="'.$logo.'"/>';
      }

      $disabled_class = '';
      $disabled_note = '';


      if( get_the_id() == $static_provider){
        $disabled_class = $static_disabled;
        $disabled_note = $disabled_text;
      }

      $packages = array();
      $price_from = '';
      $speed_from = '';
     // log_it('fibre packages');
     // log_it(get_field('fibre_package'));

      $all_packages = array(
        'fibre_package_specials_home',
        //'fibre_package', 
        'fibre_packages',
        'fibre_package_specials_commercial',
        'fibre_package_commercial'
    );
    foreach ($all_packages as $package):
      $type_package = get_field($package);
      if (!empty($type_package))
      {
        foreach ($type_package as $single_package):
          // log_it('single_package');
          // log_it($single_package);
          $packages[] = $single_package;
        endforeach;
      }
       
    endforeach;
    $locations_arr = explode(',',urldecode($area));
    if (have_rows('map_markers')): while (have_rows('map_markers')): the_row(); 
      $area_title = get_sub_field('marker_title');
      if (have_rows('fibre_package_discount')): while (have_rows('fibre_package_discount')): the_row(); 
       
        if (in_array($area_title, $locations_arr))
        {
          $packages[] = array(
            'title' => $area_title,
            'price'=> get_sub_field('discount_value'), 
            'package_id'=> get_sub_field('package_id'), 
          );
        }     
        
      endwhile;endif;
    endwhile;endif;
      if(get_field('fibre_package')):
        
        //$packages = get_field('fibre_package');
        //$area = get_sub_field('marker_title');
        $line_speed_arr = array_column($packages, 'line_speed');
        
        foreach ($line_speed_arr as $single_line_speed):
          $comp_line_speed[] = intval(substr($single_line_speed, 0, strpos($single_line_speed,"M")));
        endforeach;

        $price_from = min(array_column($packages, 'price'));
        $min = array_keys($comp_line_speed, min($comp_line_speed))[0];
        $speed_from = $packages[$min]['line_speed'];
  // $speed_from = implode(array_column($packages, 'line_speed'));
      else:
       
        //$packages = get_field('fibre_package_commercial');
      // $area = get_sub_field('marker_title');
      $line_speed_arr = array_column($packages, 'line_speed');
        
      foreach ($line_speed_arr as $single_line_speed):
        $comp_line_speed[] = intval(substr($single_line_speed, 0, strpos($single_line_speed,"M")));
      endforeach;

      $price_from = min(array_column($packages, 'price'));
      $min = array_keys($comp_line_speed, min($comp_line_speed))[0];
      $speed_from = $packages[$min]['line_speed'];
        //$speed_from = min($comp_line_speed);
        
      endif;
      //log_it('end fiber packages');
      $package_id = $packages[0]['package_id'];
      $discount_amount = 0;
      foreach ($discounts_array as $key => $value) {
        if($package_id === $key){
          $discount_amount = $value;
        }
      }
      if ($is_discounted_building === true){
        $total_package_price = intval($packages[0]['price']) - intval($discount_amount);
      }
      else{
        log_it('////////////////////////////////////////////////////////////// packages');
        log_it($packages);
        $total_package_price =  min(array_column($packages, 'price'));
        log_it($total_package_price);
        
        log_it('////////////////////////////////////////////////////////////// end packages');
       // $total_package_price = $packages[0]['price'];
      }

        $titles_and_ids = [];
        foreach ($packages as $package):
          $titles_and_ids[] = array('title' => $package['title'], 'price'=> $package['price'], 'id' => $package['package_id']);
        endforeach;
        $package_features = '';
        if( have_rows('package_feature') ):
          $package_features .= '<ul class="package-features">';
          $package_features .= '<li>Line speeds from: '.$speed_from.'</li>';
          while( have_rows('package_feature') ): the_row();
            $package_features .= '<li>'.get_sub_field('feature').'</li>';
          endwhile;
          $package_features .= '</ul>';
        endif;
            

        $is_discounted_building = false;

        $discounts_array = [];
     
        log_it($locations_arr);

        if( have_rows('map_markers') ):
          while(  have_rows('map_markers') ): the_row();
           
          $discount_building_name = get_sub_field('building_name');
          $mod_location = get_sub_field('marker_title');
            if (in_array($mod_location, $locations_arr)) :
           
            if( have_rows('fibre_package_discount') ):
           

              while(  have_rows('fibre_package_discount') ): the_row();
                if (have_rows('package_features')): 
                  
                  $package_features = '';
                  $package_features .= '<ul class="package-features">';
                  while (have_rows('package_features')): the_row();
                    $package_features .= '<li class="test">'.get_sub_field('feature').'</li>';
                  endwhile;
                  $package_features .= '</ul>';
                endif;
                if(strip_tags($post_params['building']) == $discount_building_name){
                  $discounts = '';
                  $is_discounted_building = true;
                  $discount_package_id = get_sub_field('package_id');
                  $discount_value = get_sub_field('discount_value');
                  $discounts_array[$discount_package_id] = $discount_value;
               }
            endwhile;
          endif;
        endif;
          endwhile;
        endif;

        $is_internect = '';
        if(get_the_title() == 'Internect' || get_the_title() == 'internect' || get_field('internect_provider') == true){
          $is_internect = 'is-internect';
        }

        $provider_results['results'] .= '
          <div class="provider '.$disabled_class.'">
            <div class="package-wrapper '.$is_internect.'">
              <div class="package-header">
                <div class="provider-logo">'.$povider_logo.'</div>
                <div class="provider-title text-center mt-3"><strong>'.get_the_title().'</strong></div>
                <div class="provider_card__selector">
            <label>Choose your fibre package</label>
                                <select class="provider_line_speed_selector">
                ';
                foreach ($titles_and_ids as $item) :
                  $provider_results['results'] .= '<option value="'.$item["price"].'" data-id="'.$item['id'].'">'.$item['title'].'</option>';
                endforeach;
                $provider_results['results'] .= '
                </select></div>
              </div>
                
              <div class="package-price">
                <p class="priced-from">Priced from</p>
                <h2>R'.$total_package_price.'</h2>
                <p class="per-month">First month</p>
                <a class="button" href="'.$form_page.'?providers='.get_the_id().$building.'&location='.$lat.','.$lng.$light_signup.'&package_id='. $package_id.'&area='.$area.'#form">'.get_field('provider_button', 'option').'</a>
                '.$disabled_note.'
              </div>
              '.$package_features.'
            </div>
          </div>
        ';
      //}
     }
    wp_reset_postdata();
    $provider_results['results'] .= '</div>';
  }


  if(empty($providers)){
    $provider_results= [];
    if($openserve_response['FTTH_Status'] == 'Future'){
      $provider_results['status'] = 'planned';
      $provider_results['future_providers'][] = 'Openserve';
    }
    if($frogfoot_response['precinct-status'] == 'WIP' || $frogfoot_response['precinct-status'] == 'Planned'){
      $provider_results['status'] = 'planned';
      $provider_results['future_providers'][] = 'Frogfoot';
    }
  }

  $provider_results = json_encode($provider_results);

  echo $provider_results;
  die();
}

add_action( 'wp_ajax_verify_map_kml', 'faircom_import_locations' );
add_action( 'wp_ajax_nopriv_verify_map_kml', 'faircom_import_locations' );

function faircom_import_locations(){
  $post_id = $_GET['post_id'];
  $result = false;
  if (have_rows('kml_files', $post_id))
  {
    $result = true;
  }
  echo json_encode($result);
  wp_die();
}

add_action( 'wp_ajax_get_fair_features', 'faircom_get_features' );
add_action( 'wp_ajax_nopriv_get_fair_features', 'faircom_get_features' );
function faircom_get_features(){
  $name = $_POST['prov_name'];
  $id = $_POST['id'];
  // log_it($id);
  // log_it($name);
  $args = array('s' => $name, 'post_type' => 'provider' );
  $locations_arr = $_POST['areas'];
  log_it($locations_arr);
  $query = new WP_Query($args);
  $package_features = '<li>Not Found</li>';
  $orig_package_features = '<li>Line speeds from: '.$speed_from.'</li>';
$speed_from = '10mbps';
  if ($query->have_posts()) : while ($query->have_posts()): $query->the_post();
    if( have_rows('package_feature', get_the_ID()) ):  
      $package_features = '<li>Line speeds from: '.$speed_from.'</li>';
      while( have_rows('package_feature') ): the_row();
        $orig_package_features .= '<li>'.get_sub_field('feature').'</li>';
        $package_features .= '<li>'.get_sub_field('feature').'</li>';
      endwhile;
      if( have_rows('map_markers') ):
       
        while(  have_rows('map_markers') ): the_row();
       
          $mod_location = get_sub_field('marker_title');

          if (in_array($mod_location, $locations_arr)) :
            if( have_rows('fibre_package_discount') ):
              while(  have_rows('fibre_package_discount') ): the_row();
              
                if (get_sub_field('package_id') == $id && have_rows('package_features')  ): 
                  $package_features = '';
                  // $package_features .= '<ul class="package-features">';
                    
                  while (have_rows('package_features')): the_row();
                    $package_features .= '<li class="test">'.get_sub_field('feature').'</li>';
                  endwhile;
                    
                  // $package_features .= '</ul>';
                  break;
              
                else :
                  $package_features = $orig_package_features;
                endif; 
              endwhile;
            endif;           
          endif;
        endwhile;
      endif;
    endif;
  endwhile;
  endif;
  echo json_encode($package_features);
  wp_die();
}