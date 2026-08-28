<?php

add_action( 'wp_ajax_coupon_check', 'coupon_check' );
add_action( 'wp_ajax_nopriv_coupon_check', 'coupon_check' );
function coupon_check(){
  //check_ajax_referer( 'fibre_nonce', 'security' );
  $data = array();
  parse_str($_POST['data'], $data);
  $data = filter_var_array($data, FILTER_SANITIZE_STRING);

  $coupon_entered = $data['coupon_code'];
  $package_type = $data['home_or_business'];
  $provider = $data['provider_name'];
  if(strtolower($provider) == 'internect'):
    $is_internect = 1;
  else:
    $is_internect = 0;
  endif;


  $valid = 0;
  $error = 'Sorry, coupon not valid.';
  $success = "Success! Coupon applied.";

  if( have_rows('coupons', 'option') ):
      while ( have_rows('coupons', 'option') ) : the_row();
          $active =  get_sub_field('active');
          $coupon_code =  get_sub_field('coupon_code');
          $expiry =  get_sub_field('expiry_date');
          $internect_only = get_sub_field('internect_only');
          $home_business = get_sub_field('home_business');

          $valid_message = get_sub_field('valid_coupon_message');
          $coupon_type = get_sub_field('type');
          $discount_percentage = get_sub_field('discount_percentage');
          $discount_value = get_sub_field('discount_value');
          $discount_type = get_sub_field('discount_type');


          if($valid_message):
            $success = $valid_message;
          endif;

          $case_sensitive = get_sub_field('case_sensitive');
          if(!$case_sensitive == 1):
            $coupon_entered = strtolower($coupon_entered);
            $coupon_code = strtolower($coupon_code);
          endif;

          if($coupon_entered == $coupon_code && $active == 1):
              $valid = 1;
              $date_now = date("d/m/Y g:i a");
              if ($date_now < $expiry):
                 $valid = 1;
                 if(in_array($package_type, $home_business)):
                   if($internect_only == 1):
                     if($is_internect == 1):
                       $valid = 1;
                     else:
                       $valid = 0;
                       $error = 'Coupon is not valid for this Fibre provider. Coupon is only valid for Internect.';
                     endif;
                   else:
                     $valid = 1;
                   endif;
                 else:
                   $error = 'Coupon is not valid for this package type.';
                   $valid = 0;
                 endif;//package type
              else:
                $valid = 0;
                $error = 'Coupon Expired.';
              endif;//expiry
          else:
              $valid = 0;
              $error = 'Sorry, coupon not valid.';
          endif;//in array and active
      endwhile;
  endif;


  if($valid == 1):
    if($coupon_type == 'discount'):
      //echo 'Discount coupon type. ';
      if($discount_type == 'percentage'):
        //echo 'Percentage discount. ';
        //echo 'Discount amount: '. $discount_percentage.'%. ';
        //echo 'Sub Total: R1000. ';
        if( $discount_percentage > 0):
          //echo 'Total: R'.$price = $price - ($price / 100 * $discount_percentage).'. ';
        else:
          //echo 'Total: R'.$price.'. ';
        endif;
      else:
        //echo 'Rand value discount. ';
        //echo 'Discount amount: R'. $discount_value.'. ';
        //echo 'Sub Total: R1000. ';
        if( $discount_value > 0):
          //echo 'Total: R'.$price = $price - $discount_value.'. ';
        else:
          //echo 'Total: R'.$price.'. ';
        endif;
      endif;

    else:
      //echo 'General coupon type. ';
    endif;
  endif;

  if($valid == 1):
    $message = $success;
  else:
    $message = $error;
  endif;

  $response = array("valid" => $valid, "message" => $message, "type" => $coupon_type, "discount_type" => $discount_type, "discount_value" => $discount_value, "discount_percentage" => $discount_percentage );
  echo json_encode($response);
  die();
}
