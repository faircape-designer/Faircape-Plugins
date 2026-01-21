<?php
/**
 * Plugin Name: WUS Water Pricing Calculator
 * Plugin URI: https://waterutilitysolutions.co.za
 * Description: A shortcode-based water pricing calculator. Use [wus_water_calculator] to display the calculator.
 * Version: 1.0
 * Author: Water Utility Solutions
 * Author URI: https://waterutilitysolutions.co.za
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

// Define constants
define( 'WUS_WPC_PATH', plugin_dir_path( __FILE__ ) );
define( 'WUS_WPC_URL', plugin_dir_url( __FILE__ ) );

// Include shortcode logic
require_once WUS_WPC_PATH . 'includes/shortcode.php';

// Enqueue styles & scripts
function wus_wpc_enqueue_assets() {
    // Font Awesome
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css', array(), '4.7.0' );

    // Custom Styles & Scripts
    wp_enqueue_style( 'wus-wpc-style', WUS_WPC_URL . 'dist/css/wus_calculator.min.css', array(), '1.0' );
    wp_enqueue_script( 'wus-wpc-script', WUS_WPC_URL . 'dist/js/wus_scripts.min.js', array('jquery'), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'wus_wpc_enqueue_assets' );