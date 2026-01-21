<?php
/**
 * Plugin Name: Residential Solar Calculator
 * Description: Residential solar system calculator with savings, payback and kit comparison.
 * Version: 1.0
 * Author: Faircape Group
 * Developer: Brent Birch
 */

if (!defined('ABSPATH')) exit;

/* =========================
   CONSTANTS
========================= */

define('RSC_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('RSC_PLUGIN_URL', plugin_dir_url(__FILE__));

/* =========================
   INCLUDES
========================= */

// Admin
if (is_admin()) {
    require_once RSC_PLUGIN_PATH . 'admin/admin-config.php';
}

// Frontend
require_once RSC_PLUGIN_PATH . 'frontend/frontend-display.php';

/* =========================
   ASSETS
========================= */

function rsc_enqueue_assets() {

    // Frontend CSS
    wp_enqueue_style(
        'rsc-frontend-css',
        RSC_PLUGIN_URL . 'frontend/frontend.min.css',
        [],
        '1.0'
    );

    // Frontend JS
    wp_enqueue_script(
        'rsc-frontend-js',
        RSC_PLUGIN_URL . 'frontend/frontend.js',
        ['jquery'],
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'rsc_enqueue_assets');

function rsc_enqueue_admin_assets() {
    
    // Admin CSS and JS
    wp_enqueue_style(
        'rsc-admin-css',
        RSC_PLUGIN_URL . 'admin/admin.min.css',
        [],
        '1.0'
    );

    wp_enqueue_script(
        'rsc-admin-js',
        RSC_PLUGIN_URL . 'admin/admin.js',
        ['jquery'],
        '1.0',
        true
    );
}
add_action('admin_enqueue_scripts', 'rsc_enqueue_admin_assets');
