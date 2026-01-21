<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://www.designbureau.agency
 * @since      1.1.4
 *
 * @package    Faircom
 * @subpackage Faircom/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Faircom
 * @subpackage Faircom/public
 * @author     Design Bureau <info@designbureau.agency>
 */
class Faircom_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.1.4
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.1.4
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.1.4
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.1.4
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Faircom_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Faircom_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( 'ionicons', 'https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css', array(), '2.0.1', 'all' );
		wp_enqueue_style( 'jquery-ui', 'https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css', array(), $this->version, 'all' );
		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/faircom-public.css', array(), time(), 'all' );
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.1.4
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Faircom_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Faircom_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		$google_maps_api_key = get_field('google_maps_api_key', 'option');
		if (!is_admin())
		{
			wp_enqueue_script( 'google-maps', 'https://maps.googleapis.com/maps/api/js?key='.$google_maps_api_key.'&libraries=places', array( 'jquery' ), $this->version, false );
		}

		wp_enqueue_script('jquery-ui-autocomplete');
		wp_enqueue_script( 'jquery-migrate-3-0', plugin_dir_url( __FILE__ ) . 'js/jquery-migrate-3.0.0.min.js', array('jquery'), '3.0.0', false );

    	// Deregister the jquery version bundled with WordPress.
		//wp_deregister_script( 'jquery' );

		// CDN hosted jQuery placed in the header, as some plugins require that jQuery is loaded in the header.
		wp_enqueue_script( 'jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js', array(), '3.2.1', false );
		wp_enqueue_script( 'togeojson', plugin_dir_url( __FILE__ ) . 'js/togeojson.js', array( 'jquery' ), $this->version, false );
		wp_enqueue_script( 'jquery-validate', 'https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js', array( 'jquery'), '1.16.0', false );
		wp_enqueue_script( 'jquery-validate-additional-methods', 'https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/additional-methods.min.js', array( 'jquery'), '1.16.0', false );
		wp_enqueue_script( 'jquery-steps', plugin_dir_url( __FILE__ ) . 'js/jquery.steps.min.js', array( 'jquery'), '1.1.0', false );
		wp_enqueue_script( 'faircom-slider', plugin_dir_url( __FILE__ ) . 'js/slick.js', array( 'jquery' ), '1.8.0', false );
		wp_enqueue_script( 'faircom-input-mask', plugin_dir_url( __FILE__ ) . 'js/jquery.mask.min.js', array( 'jquery' ), '1.14.15', false );
		wp_enqueue_script(  $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/faircom-fibre.js', array( 'jquery' ), time(), false );
		wp_localize_script( $this->plugin_name, 'ajax_object', array('ajaxurl' => admin_url( 'admin-ajax.php' )) );
	}
}
