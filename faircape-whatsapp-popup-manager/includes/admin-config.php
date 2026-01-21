<?php
if (!defined('ABSPATH')) exit;

/**
 * Register settings
 */
function fwpm_register_settings() {

    register_setting('fwpm_settings_group', 'fwpm_whatsapp_sales');
    register_setting('fwpm_settings_group', 'fwpm_whatsapp_support');

}
add_action('admin_init', 'fwpm_register_settings');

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
    ?>
    <div class="wrap">
        <h1>Faircape WhatsApp Popup Manager</h1>

        <form method="post" action="options.php">
            <?php settings_fields('fwpm_settings_group'); ?>

            <table class="form-table">
                <tr>
                    <th scope="row">WhatsApp Sales Number</th>
                    <td>
                        <input type="text"
                               name="fwpm_whatsapp_sales"
                               value="<?php echo esc_attr(get_option('fwpm_whatsapp_sales')); ?>"
                               class="regular-text"
                               placeholder="e.g. 27821234567">
                    </td>
                </tr>

                <tr>
                    <th scope="row">WhatsApp Support Number</th>
                    <td>
                        <input type="text"
                               name="fwpm_whatsapp_support"
                               value="<?php echo esc_attr(get_option('fwpm_whatsapp_support')); ?>"
                               class="regular-text"
                               placeholder="e.g. 27829876543">
                    </td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
