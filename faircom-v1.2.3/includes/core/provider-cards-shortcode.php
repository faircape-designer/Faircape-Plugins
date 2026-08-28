<?php

//[provider_cards]
function faircom_provider_cards( $atts){

    global $post;

    $a = shortcode_atts( array(
        'providers' => null,
        'package_type' => 'home,business',
    ), $atts );

    if($a['providers'] !== null){
      $providers = explode(',', $a['providers']);
    }
    if($a['package_type'] !== null){
      $package_type = explode(',', $a['package_type']);
    }

    ob_start();?>

<?php $args = array(
        'post_type' => 'provider',
        'post__in' => $providers,
        'orderby' => 'post__in',
        'posts_per_page' => -1,
    );
    $the_query = new WP_Query( $args );

   
   if ( $the_query->have_posts() ) : ?>
   
   
      <div class="faircom-map-plugin">
        <div class="provider_cards">
        <?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>

          <div class="provider_card">
            <div class="provider_card__header">
              <?php $provider_logo = get_field('provider_logo');
              if($provider_logo):?>
                <img src="<?php echo $provider_logo;?>">
              <?php endif; ?>
              <h4><?php the_title();?></h4>
            </div>
            <div class="provider_card__selector">
            <label>Choose your fibre package</label>
              <?php if( in_array('home', $package_type) && have_rows('fibre_packages') ):?>
                  <select class="provider_line_speed_selector">
                  <?php while(  have_rows('fibre_packages') ): the_row();?>
                      <option value="<?php the_sub_field('price');?> "><?php the_sub_field('line_speed'); ?></option>
                  <?php endwhile;?>
                  </select>
              <?php endif;?>
              <?php if( in_array('business', $package_type) && have_rows('fibre_package_commercial') ):?>
                  <select class="provider_line_speed_selector">
                  <?php while(  have_rows('fibre_package_commercial') ): the_row();?>
                      <option value="<?php the_sub_field('price');?> "><?php the_sub_field('line_speed'); ?></option>
                  <?php endwhile;?>
                  </select>
              <?php endif;?>
            </div>
            <div class="provider_card__cta">
              <div class="provider_card__price">R<span class="per_month"></span></div>
                <a href="<?php the_field('map_page', 'option');?>#faircom-map-wrapper" class="button">Check Availability</a>
            </div>
            <div class="provider_card__features">
              <?php if( have_rows('package_feature') ):?>
                <ul class="package-features">
                <?php while( have_rows('package_feature') ): the_row();?>
                  <?php $tooltip = '';
                    if(get_sub_field('tooltip')):
                      $tooltip = '<span class="tooltip"><span class="tooltiptext tooltip-right">'.get_sub_field('tooltip').'</span></span>';
                    endif;
                  ?>
                  <li><?php the_sub_field('feature');?><?php echo $tooltip;?></li>
                <?php endwhile;?>
                </ul>
              <?php endif;?>
            </div>
          </div>


        <?php endwhile; wp_reset_postdata(); ?>
        </div>    
      </div>

    <?php endif;
 
      return ob_get_clean();

}
add_shortcode( 'provider_cards', 'faircom_provider_cards' );


