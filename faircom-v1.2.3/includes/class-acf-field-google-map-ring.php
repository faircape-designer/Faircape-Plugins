<?php

if( ! class_exists('acf_field_google_map') ) :

class acf_field_google_map_ring extends acf_field {
	
	
	/*
	*  __construct
	*
	*  This function will setup the field type data
	*
	*  @type	function
	*  @date	5/03/2014
	*  @since	5.0.0
	*
	*  @param	n/a
	*  @return	n/a
	*/
	
	function initialize() {
		
		// vars
		$this->name = 'google_map_ring';
		$this->label = __("Google Map Areas",'acf');
		$this->category = 'jquery';
		$this->defaults = array(
			'height'		=> '',
			'center_lat'	=> '',
			'center_lng'	=> '',
			'zoom'			=> '',
			'coords'		=> ''
		);
		$this->default_values = array(
			'height'		=> '400',
			'center_lng'	=> '18.423300',
			'center_lat'	=> '-33.918861',
			'zoom'			=> '11',
			'coords'		=> '18.48974799756345,-33.96435081363978,18.48522667400578,-33.96024828685879,18.47990404822478,-33.95630478255132,18.47356985434555,-33.95373148049362,18.46842287803709,-33.95254315586292,18.46392482649244,-33.95208308393903,18.45563802130994,-33.95249083488606,18.45137758637042,-33.95369085130147,18.44436853911983,-33.95651335395461,18.43969203759116,-33.95964359168714,18.43769058827747,-33.96130752713513,18.43351369385317,-33.96649623630957,18.43174288979192,-33.96938861215337,18.4308665933466,-33.97218491162505,18.43017900032478,-33.97505468667306,18.42997007322152,-33.97747265081034,18.42981559291585,-33.98282403107748,18.43095980518389,-33.98632771242323,18.43271222388626,-33.99038110705271,18.43490708610625,-33.9935706132848,18.43779708372123,-33.99681219805878,18.44022191898631,-33.99887967047845, 18.44431863529068,-34.00162874852834,18.44813379082197,-34.00333208462673,18.45167677016986,-34.00456895455109,18.45682473330703,-34.00582588389619,18.46216836777941,-34.00609541685689,18.46825691688019,-34.00579597712211,18.47483227490228,-34.00405001088715,18.47942175216137,-34.00208495535313,18.48605482428693,-33.99792870149974,18.48948116631382,-33.99390899216284,18.492093854293,-33.98971077904756,18.49409429117388,-33.98596281634288,18.49466024845431,-33.98113035022629,18.49457072879004,-33.97451047021853,18.49264670549316,-33.96926437419674,18.48946533435121,-33.9644950607265,18.46182785393798,-33.97923522607297,18.48974799756345,-33.96435081363978'
		);
	}
	
	
	 /*
	*  input_admin_enqueue_scripts
	*
	*  description
	*
	*  @type	function
	*  @date	16/12/2015
	*  @since	5.3.2
	*
	*  @param	$post_id (int)
	*  @return	$post_id (int)
	*/
	
	function input_admin_enqueue_scripts() {
		
		// localize
		acf_localize_text(array(
			'Sorry, this browser does not support geolocation'	=> __('Sorry, this browser does not support geolocation', 'acf'),
	   	));
	   	
	   	
		// bail ealry if no enqueue
	   	if( !acf_get_setting('enqueue_google_maps') ) {
		   	return;
	   	}
	   	
	   	
	   	// vars
	   	$api = array(
			'key'		=> acf_get_setting('google_api_key'),
			'client'	=> acf_get_setting('google_api_client'),
			'libraries'	=> 'places',
			'ver'		=> 3,
			'callback'	=> '',
			'language'	=> acf_get_locale()
	   	);
	   	
	   	
	   	// filter
	   	$api = apply_filters('acf/fields/google_map/api', $api);
	   	
	   	
	   	// remove empty
	   	if( empty($api['key']) ) unset($api['key']);
	   	if( empty($api['client']) ) unset($api['client']);
	   	
	   	
	   	// construct url
	   	$url = add_query_arg($api, 'https://maps.googleapis.com/maps/api/js');
	   	
	   	
	   	// localize
	   	acf_localize_data(array(
		   	'google_map_api'	=> $url
	   	));
	}
	
	
	/*
	*  render_field()
	*
	*  Create the HTML interface for your field
	*
	*  @param	$field - an array holding all the field's data
	*
	*  @type	action
	*  @since	3.6
	*  @date	23/01/13
	*/
	
	function render_field( $field ) {
		
		// Apply defaults.
		foreach( $this->default_values as $k => $v ) {
			if( !$field[ $k ] ) {
				$field[ $k ] = $v;
			}	
		}
		
		// Attrs.
		$attrs = array(
			'id'			=> $field['id'],
			'class'			=> "acf-google-map {$field['class']}",
			'data-lat'		=> $field['center_lat'],
			'data-lng'		=> $field['center_lng'],
			'data-zoom'		=> $field['zoom'],
			'data-coords'		=> $field['coords'],
		);
		
		$search = '';
		if( $field['value'] ) {
			$attrs['class'] .= ' -value';
			$search = $field['value']['address'];
		} else {
			$field['value'] = '';
		}
		
?>
<div <?php acf_esc_attr_e($attrs); ?>>
	
	<?php acf_hidden_input( array('name' => $field['name'], 'value' => $field['value']) ); ?>
	
	<div class="title">
		
		<div class="acf-actions -hover">
			<!-- <a href="#" data-name="search" class="acf-icon -search grey" title="<?php _e("Search", 'acf'); ?>"></a> -->
			<a href="#" data-name="clear" class="acf-icon -cancel grey" title="<?php _e("Clear location", 'acf'); ?>"></a>
			<!-- <a href="#" data-name="locate" class="acf-icon -location grey" title="<?php _e("Find current location", 'acf'); ?>"></a> -->
		</div>
		
		<!-- <input class="search" type="text" placeholder="<?php _e("Search for address...",'acf'); ?>" value="<?php echo esc_attr( $search ); ?>" /> -->
		<i class="acf-loading"></i>
				
	</div>
	
	<div class="canvas" style="<?php echo esc_attr('height: '.$field['height'].'px'); ?>"></div>
	
</div>
<?php
		
	}
	
		
	/*
	*  render_field_settings()
	*
	*  Create extra options for your field. This is rendered when editing a field.
	*  The value of $field['name'] can be used (like bellow) to save extra data to the $field
	*
	*  @type	action
	*  @since	3.6
	*  @date	23/01/13
	*
	*  @param	$field	- an array holding all the field's data
	*/
	
	function render_field_settings( $field ) {
		
		// center_lat
		acf_render_field_setting( $field, array(
			'label'			=> __('Center','acf'),
			'instructions'	=> __('Center the initial map','acf'),
			'type'			=> 'text',
			'name'			=> 'center_lat',
			'prepend'		=> 'lat',
			'placeholder'	=> $this->default_values['center_lat']
		));
		
		
		// center_lng
		acf_render_field_setting( $field, array(
			'label'			=> __('Center','acf'),
			'instructions'	=> __('Center the initial map','acf'),
			'type'			=> 'text',
			'name'			=> 'center_lng',
			'prepend'		=> 'lng',
			'placeholder'	=> $this->default_values['center_lng'],
			'_append' 		=> 'center_lat'
		));
		acf_render_field_setting( $field, array(
			'label'			=> __('Polygons coordinates','acf'),
			'instructions'	=> __('Coordinates for polygons','acf'),
			'type'			=> 'text',
			'name'			=> 'coords',
			'prepend'		=> 'coords',
			'placeholder'	=> $this->default_values['coords'],
			//'_append' 		=> ''
		));
		
		// zoom
		acf_render_field_setting( $field, array(
			'label'			=> __('Zoom','acf'),
			'instructions'	=> __('Set the initial zoom level','acf'),
			'type'			=> 'text',
			'name'			=> 'zoom',
			'placeholder'	=> $this->default_values['zoom']
		));
		
		
		// allow_null
		acf_render_field_setting( $field, array(
			'label'			=> __('Height','acf'),
			'instructions'	=> __('Customize the map height','acf'),
			'type'			=> 'text',
			'name'			=> 'height',
			'append'		=> 'px',
			'placeholder'	=> $this->default_values['height']
		));
		
	}
	
	/**
	 * load_value
	 *
	 * Filters the value loaded from the database.
	 *
	 * @date	16/10/19
	 * @since	5.8.1
	 *
	 * @param	mixed $value The value loaded from the database.
	 * @param	mixed $post_id The post ID where the value is saved.
	 * @param	array $field The field settings array.
	 * @return	(array|false)
	 */
	 function load_value( $value, $post_id, $field ) {
		
		// Ensure value is an array.
		if( $value ) {
			return wp_parse_args($value, array(
				'address'	=> '',
				'lat'		=> 0,
				'lng'		=> 0,
				'coords'    => 0,
			));
		}
		
		// Return default.
		return false;
	}
	
	
	/*
	*  update_value()
	*
	*  This filter is appied to the $value before it is updated in the db
	*
	*  @type	filter
	*  @since	3.6
	*  @date	23/01/13
	*
	*  @param	$value - the value which will be saved in the database
	*  @param	$post_id - the $post_id of which the value will be saved
	*  @param	$field - the field array holding all the field options
	*
	*  @return	$value - the modified value
	*/
	function update_value( $value, $post_id, $field ) {
		
		// decode JSON string.
		if( is_string($value) ) {
			$value = json_decode( wp_unslash($value), true );
		}
		
		// Ensure value is an array.
		if( $value ) {
			return (array) $value;
		}
		
		// Return default.
		return false;
	}
}


// initialize
acf_register_field_type( 'acf_field_google_map_ring' );

endif; // class_exists check

?>