<?php
if (!defined('ABSPATH')) exit;

/**
 * Get the configured WhatsApp number.
 */
function fwpm_get_whatsapp_number() {
    $number = get_option('fwpm_whatsapp_number', '');

    // Backward-compatible fallback for upgrades from version 1.1.7.
    if (empty($number)) {
        $number = get_option('fwpm_whatsapp_sales', get_option('fwpm_whatsapp_support', ''));
    }

    return preg_replace('/\D+/', '', (string) $number);
}

function fwpm_is_within_business_hours(): bool {

    // Use WP timezone, fallback to SA timezone if needed
    $tz = function_exists('wp_timezone')
        ? wp_timezone()
        : new DateTimeZone(get_option('timezone_string') ?: 'Africa/Johannesburg');

    $now  = new DateTimeImmutable('now', $tz);

    $day  = (int) $now->format('N'); // 1=Mon ... 7=Sun
    $time = $now->format('H:i');

    // Weekdays (Mon–Fri)
    if ($day >= 1 && $day <= 5) {
        return ($time >= '08:00' && $time <= '17:00');
    }

    // Weekends (Sat–Sun)
    return ($time >= '09:00' && $time <= '15:00');
}

/**
 * Render WhatsApp Popup Button
 */
function fwpm_render_whatsapp_popup() {
    $number = fwpm_get_whatsapp_number();

    if (empty($number)) {
        return;
    }
    ?>
    <div class="fwpm-popup">
        <a href="<?php echo esc_url('https://wa.me/' . $number); ?>"
           target="_blank"
           rel="noopener noreferrer"
           class="fwpm-button"
           aria-label="<?php echo esc_attr__('Open WhatsApp', 'faircape-whatsapp-popup-manager'); ?>">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
        </a>
    </div>
    <?php
}

/**
 * Hook popup into footer
 */
add_action('wp_footer', 'fwpm_render_whatsapp_popup');
