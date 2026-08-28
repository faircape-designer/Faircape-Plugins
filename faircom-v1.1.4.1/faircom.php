<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              http://www.designbureau.agency
 * @since             1.2.0
 * @package           Faircom
 *
 * @wordpress-plugin
 * Plugin Name:       Faircom Map
 * Plugin URI:        
 * Description:       Faircom interactive fibre coverage map and enquiry form plugin.
 * Version:           1.2.0
 * Author:            Faircape | Design Bureau
 * Author URI:        http://www.designbureau.agency
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       faircom
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-faircom-activator.php
 */
function activate_faircom() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-faircom-activator.php';
	Faircom_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-faircom-deactivator.php
 */
function deactivate_faircom() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-faircom-deactivator.php';
	Faircom_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_faircom' );
register_deactivation_hook( __FILE__, 'deactivate_faircom' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-faircom.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_faircom() {

	$plugin = new Faircom();
	$plugin->run();

}
run_faircom();
