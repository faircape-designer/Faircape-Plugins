<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       http://www.designbureau.agency
 * @since      1.1.4
 *
 * @package    Faircom
 * @subpackage Faircom/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.1.4
 * @package    Faircom
 * @subpackage Faircom/includes
 * @author     Design Bureau <info@designbureau.agency>
 */
class Faircom_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.1.4
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'faircom',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
