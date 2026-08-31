<?php
if (!defined('ABSPATH')) exit;

/**
 * Register settings
 */
function fwpm_register_settings() {
    register_setting(
        'fwpm_settings_group',
        'fwpm_whatsapp_number',
        [
            'type'              => 'string',
            'sanitize_callback' => 'fwpm_sanitize_whatsapp_number',
            'default'           => '',
        ]
    );
}
add_action('admin_init', 'fwpm_register_settings');

/**
 * Store the number in the digits-only format required by wa.me links.
 */
function fwpm_sanitize_whatsapp_number($number) {
    return preg_replace('/\D+/', '', (string) $number);
}

/**
 * Settings page
 */
function fwpm_add_settings_page() {

    add_options_page(
        'Faircape WhatsApp Popup Manager',
        'WhatsApp Popup',
        'manage_options',
        'fwpm-settings',
        'fwpm_render_settings_page'
    );

}
add_action('admin_menu', 'fwpm_add_settings_page');

/**
 * Render settings page
 */
function fwpm_render_settings_page() {
    $number = get_option('fwpm_whatsapp_number', '');

    // Preserve a previously configured number when upgrading from version 1.1.7.
    if (empty($number)) {
        $number = get_option('fwpm_whatsapp_sales', get_option('fwpm_whatsapp_support', ''));
    }
    ?>
    <div class="wrap">
        <h1>Faircape WhatsApp Popup Manager</h1>

        <form method="post" action="options.php">
            <?php settings_fields('fwpm_settings_group'); ?>

            <table class="form-table">
                <tr>
                    <th scope="row"><label for="fwpm_whatsapp_number">WhatsApp Number</label></th>
                    <td>
                        <input type="text"
                               id="fwpm_whatsapp_number"
                               name="fwpm_whatsapp_number"
                               value="<?php echo esc_attr($number); ?>"
                               class="regular-text"
                               placeholder="e.g. 27821234567">
                        <p class="description">Enter the full international number using digits only, without a plus sign or spaces.</p>
                    </td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
