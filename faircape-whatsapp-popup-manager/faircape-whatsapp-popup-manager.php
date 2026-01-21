<?php
/**
 * Plugin Name: Faircape WhatsApp Popup Manager
 * Plugin URI: https://faircape.co.za
 * Description: Display multiple WhatsApp numbers in a smart popup for sales and support.
 * Version: 1.0.0
 * Author: Faircape
 * Author URI: https://faircape.co.za
 * Text Domain: faircape-whatsapp-popup-manager
 */

if (!defined('ABSPATH')) exit;

define('FWPM_PATH', plugin_dir_path(__FILE__));
define('FWPM_URL', plugin_dir_url(__FILE__));

require_once FWPM_PATH . 'includes/admin-config.php';
require_once FWPM_PATH . 'includes/frontend.php';

/**
 * Enqueue Frontend Assets
 */
function fwpm_enqueue_assets() {

    wp_enqueue_style(
        'fwpm-main-css',
        FWPM_URL . 'assets/dist/css/main.min.css',
        [],
        '1.0.0'
    );

    wp_enqueue_script(
        'fwpm-frontend-js',
        FWPM_URL . 'assets/dist/js/frontend.min.js',
        ['jquery'],
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'fwpm_enqueue_assets');

/**
 * Enqueue Admin Assets
 */
function fwpm_admin_assets($hook) {

    if ($hook !== 'settings_page_fwpm-settings') return;

    wp_enqueue_script(
        'fwpm-admin-js',
        FWPM_URL . 'assets/dist/js/admin.min.js',
        ['jquery'],
        '1.0.0',
        true
    );
}
add_action('admin_enqueue_scripts', 'fwpm_admin_assets');

/**
 * Enqueue Font Awesome (Frontend)
 */
function fwpm_enqueue_fontawesome() {

    if (
        empty(get_option('fwpm_whatsapp_sales')) &&
        empty(get_option('fwpm_whatsapp_support'))
    ) {
        return;
    }

    wp_enqueue_style(
        'fwpm-fontawesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        [],
        '6.5.1'
    );
}
add_action('wp_enqueue_scripts', 'fwpm_enqueue_fontawesome');
