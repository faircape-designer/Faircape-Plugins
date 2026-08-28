<?php
/*
Plugin Name: Faircape Group Cookie Consent
Description: Lightweight cookie consent banner with Google Consent Mode v2 and Google Tag Manager support.
Version: 1.1.6
Author: Faircape Group
*/

if (!defined('ABSPATH')) exit;


/*--------------------------------------------------------------
REGISTER SETTINGS
--------------------------------------------------------------*/

function faircape_register_settings() {

    register_setting(
        'faircape_cookie_settings_group',
        'faircape_google_tag_id',
        ['sanitize_callback' => 'sanitize_text_field']
    );

    register_setting(
        'faircape_cookie_settings_group',
        'faircape_cookie_duration',
        [
        'sanitize_callback' => 'absint',
        'default' => 365
        ]
    );

    register_setting(
        'faircape_cookie_settings_group',
        'faircape_button_color',
        [
        'sanitize_callback' => 'sanitize_hex_color',
        'default' => '#4CAF50'
        ]
    );

    register_setting(
        'faircape_cookie_settings_group',
        'faircape_text_color',
        [
        'sanitize_callback' => 'sanitize_hex_color',
        'default' => '#ffffff'
        ]
    );

}

add_action('admin_init','faircape_register_settings');


/*--------------------------------------------------------------
SETTINGS PAGE
--------------------------------------------------------------*/

function faircape_add_settings_page(){

add_options_page(
    'Faircape Cookie Consent',
    'Faircape Cookie Consent',
    'manage_options',
    'faircape-cookie-consent',
    'faircape_render_settings_page'
    );
}

add_action('admin_menu','faircape_add_settings_page');


function faircape_render_settings_page(){ ?>

<div class="wrap">

<h1>Faircape Cookie Consent</h1>

<form method="post" action="options.php">

<?php settings_fields('faircape_cookie_settings_group'); ?>

<table class="form-table">

    <tr>
    <th>Google Tag / GTM ID</th>
    <td>

    <input type="text"
    name="faircape_google_tag_id"
    value="<?php echo esc_attr(get_option('faircape_google_tag_id')); ?>"
    placeholder="G-XXXXXXXXXX or GTM-XXXXXXX"
    style="width:320px;">

    <p class="description">
    Supports GA4, Google Tag and Google Tag Manager
    </p>

    </td>
    </tr>

    <tr>
    <th>Cookie Duration (days)</th>
    <td>

    <input type="number"
    name="faircape_cookie_duration"
    value="<?php echo esc_attr(get_option('faircape_cookie_duration',365)); ?>"
    min="1"
    style="width:100px;">

    </td>
    </tr>

    <tr>
    <th>Text Colour</th>
    <td>

    <input type="color"
    name="faircape_text_color"
    value="<?php echo esc_attr(get_option('faircape_text_color','#ffffff')); ?>">

    <p class="description">
    Select the banner text colour.
    </p>

    </td>
    </tr>

    <tr>
    <th>Button Colour</th>
    <td>

    <input type="color"
    name="faircape_button_color"
    value="<?php echo esc_attr(get_option('faircape_button_color','#4CAF50')); ?>">

    <p class="description">
    Select the colour of the Accept button.
    </p>

    </td>
    </tr>

</table>

<?php submit_button(); ?>

</form>

</div>

<?php }



/*--------------------------------------------------------------
ENQUEUE ASSETS
--------------------------------------------------------------*/

function faircape_enqueue_assets(){

if(is_admin()) return;

wp_enqueue_style(
    'faircape-banner-style',
    plugin_dir_url(__FILE__).'assets/css/banner.css',
    [],
    '2.2'
);

wp_enqueue_script(
    'faircape-banner-script',
    plugin_dir_url(__FILE__).'assets/js/banner.js',
    [],
    '2.2',
    true
);

wp_localize_script(
    'faircape-banner-script',
    'faircapeData',
    [
    'tagID' => get_option('faircape_google_tag_id'),
    'cookieDuration' => get_option('faircape_cookie_duration',365),
    'buttonColor' => get_option('faircape_button_color','#4CAF50'),
    'textColor' => get_option('faircape_text_color','#ffffff')
    ]
);

}

add_action('wp_enqueue_scripts','faircape_enqueue_assets');


/*--------------------------------------------------------------
COOKIE BANNER HTML (FRONTEND)
--------------------------------------------------------------*/

function faircape_cookie_banner_html(){ ?>
    <div id="faircape-cookie-banner">
        <div class="faircape-cookie-content">
            <h3>Our site uses cookies</h3>
            <p>To provide the best experiences, we use technologies like cookies to store and/or access device information. Consenting to these technologies will allow us to process data such as browsing behavior or unique IDs on this site.</p>
            <button id="faircape-accept">Accept All</button>
        </div>
    </div>
<?php }

add_action('wp_footer','faircape_cookie_banner_html');


/*--------------------------------------------------------------
LOAD GOOGLE TAG / GTM
--------------------------------------------------------------*/

function faircape_load_google_tag(){

$tag_id=get_option('faircape_google_tag_id');

if(empty($tag_id)) return;


/* GTM */

if(strpos($tag_id,'GTM-')===0){ ?>

<!-- Google Tag Manager -->

<script>

window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}

gtag('consent','default',{
  analytics_storage:'denied',
  ad_storage:'denied',
  ad_user_data:'denied',
  ad_personalization:'denied',
  functionality_storage:'granted',
  personalization_storage:'denied',
  security_storage:'granted',
  region: ['AT','BE','BG','HR','CY','CZ','DK','EE','FI','FR','DE','GR','HU','IS','IE','IT','LV','LI','LT','LU','MT','NL','NO','PL','PT','RO','SK','SI','ES','SE'],
  wait_for_update: 500
});

(function(w,d,s,l,i){

w[l]=w[l]||[];

w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});

var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';

j.async=true;

j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;

f.parentNode.insertBefore(j,f);

})(window,document,'script','dataLayer','<?php echo esc_attr($tag_id); ?>');

</script>

<?php } else { ?>

<!-- Google Tag -->

<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr($tag_id); ?>"></script>

<script>

window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}

gtag('js', new Date());

gtag('consent','default',{
  analytics_storage:'denied',
  ad_storage:'denied',
  ad_user_data:'denied',
  ad_personalization:'denied',
  functionality_storage:'granted',
  personalization_storage:'denied',
  security_storage:'granted',
  region: ['AT','BE','BG','HR','CY','CZ','DK','EE','FI','FR','DE','GR','HU','IS','IE','IT','LV','LI','LT','LU','MT','NL','NO','PL','PT','RO','SK','SI','ES','SE'],
  wait_for_update: 500
});

gtag('config','<?php echo esc_attr($tag_id); ?>');

</script>

<?php }

}

add_action('wp_head','faircape_load_google_tag', 1);