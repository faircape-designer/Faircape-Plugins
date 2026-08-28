<?php
if (!defined('ABSPATH')) exit;

/**
 * Get WhatsApp numbers
 */
function fwpm_get_whatsapp_numbers() {
    return [
        'sales'   => get_option('fwpm_whatsapp_sales'),
        'support' => get_option('fwpm_whatsapp_support'),
    ];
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

    $numbers = fwpm_get_whatsapp_numbers();

    if (empty($numbers['sales']) && empty($numbers['support'])) {
        return;
    }
    ?>
    <div class="fwpm-popup">

        <!-- Toggle Button -->
        <button class="fwpm-button"><i class="fa-brands fa-whatsapp"></i></button>

        <!-- Popup Panel -->
        <div class="fwpm-panel">

            <?php if (!empty($numbers['sales'])) : ?>
                <a href="https://wa.me/<?php echo esc_attr($numbers['sales']); ?>"
                   target="_blank"
                   rel="noopener"
                   class="fwpm-link fwpm-sales">
                    <i class="fa-brands fa-whatsapp"></i> Sales Team
                </a>
            <?php endif; ?>

            <?php if (!empty($numbers['support'])) : ?>
                <a href="https://wa.me/<?php echo esc_attr($numbers['support']); ?>"
                   target="_blank"
                   rel="noopener"
                   class="fwpm-link fwpm-support">
                    <i class="fa-brands fa-whatsapp"></i> Support Team
                </a>
            <?php endif; ?>

        </div>
    </div>
    <?php
}

/**
 * Hook popup into footer
 */
add_action('wp_footer', 'fwpm_render_whatsapp_popup');
