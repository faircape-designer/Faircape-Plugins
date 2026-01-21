<?php
/**
 * Solar Calculator – Frontend Display
 */

function display_kits_pricing_table() {

    $kits = get_option('calculator_config_options', []);

    if (empty($kits)) {
        return '<p>No kits found.</p>';
    }

    /* -------------------------
       TAB DEFINITIONS
    -------------------------- */
    $tabs = [
        'all'       => 'All Kits',
        'entry'     => 'Entry-Level Kits',
        'enhanced'  => 'Enhanced Performance Kits',
        'premium'   => 'Premium Performance Kits',
    ];

    $systemTypeMap = [
        'Entry-Level Kits'            => 'entry',
        'Enhanced Performance Kits'   => 'enhanced',
        'Premium Performance Kits'    => 'premium',
    ];

    $kitsByTab = [
        'all' => [],
        'entry' => [],
        'enhanced' => [],
        'premium' => [],
    ];

    foreach ($kits as $kit) {
        $kitsByTab['all'][] = $kit;

        if (!empty($kit['system_type']) && isset($systemTypeMap[$kit['system_type']])) {
            $kitsByTab[$systemTypeMap[$kit['system_type']]][] = $kit;
        }
    }

    foreach ($kitsByTab as &$tabKits) {
        usort($tabKits, function ($a, $b) {
            return ($a['total_cost'] ?? 0) <=> ($b['total_cost'] ?? 0);
        });
    }
    unset($tabKits);

    /* -------------------------
       OUTPUT
    -------------------------- */
    $output = '<div class="kits-tabs">';

    /* TAB HEADERS */
    $output .= '<ul class="tabs" style="justify-content:center">';
    foreach ($tabs as $key => $label) {
        $output .= '<li><a href="#tab-' . esc_attr($key) . '">' . esc_html($label) . '</a></li>';
    }
    $output .= '</ul>';

    /* TAB CONTENT */
    foreach ($tabs as $tabKey => $tabLabel) {

        $output .= '<div id="tab-' . esc_attr($tabKey) . '" class="tab-content">';
        $output .= '<div class="kits-pricing-table">';

        if (!empty($kitsByTab[$tabKey])) {

            foreach ($kitsByTab[$tabKey] as $kit) {

                /* -------------------------
                   MIN REPAYMENT CALC
                -------------------------- */
                $minRepayment = null;
                $minTerm = null;

                if (!empty($kit['monthly_repayment']) && is_array($kit['monthly_repayment'])) {
                    foreach ($kit['monthly_repayment'] as $repayment) {
                        if (
                            isset($repayment['amount'], $repayment['term']) &&
                            ($minRepayment === null || $repayment['amount'] < $minRepayment)
                        ) {
                            $minRepayment = floatval($repayment['amount']);
                            $minTerm = intval($repayment['term']);
                        }
                    }
                }

                $output .= '<div class="kit-table">';
                $output .= '<h3 class="kit-name">' . esc_html($kit['kit_name']) . '</h3>';

                /* PRICE */
                if (!empty($kit['total_cost'])) {
                    $formattedTotalCost = 'R' . number_format($kit['total_cost'], 0, '.', ',');
                    $output .= '
                        <div class="kit-total-cost">
                            <div class="blocktext">Starting From</div>
                            <div class="price-value">
                                <span class="total-val">' . esc_html($formattedTotalCost) . '</span>
                                <span class="pertext">/once-off</span>
                            </div>
                        </div>';
                }

                /* MONTHLY FINANCE */
                if ($minRepayment !== null) {
                    $formattedAmount = 'R' . number_format($minRepayment, 0, '.', ',');
                    $output .= '
                        <div class="period-display">
                            <p class="blocktext">Monthly Finance Amount</p>
                            <p class="lowest-value">
                                ' . esc_html($formattedAmount) . '/month
                                (' . esc_html($minTerm) . ' Months, 10% Deposit)
                            </p>
                        </div>';
                }

                /* SAVINGS PLACEHOLDERS */
                $output .= '
                    <div class="kit-additional">
                        <div>
                            <p class="blocktext">Monthly Savings</p>
                            <p class="savings-value-month">N/A</p>
                        </div>
                        <div class="divider"></div>
                        <div>
                            <p class="blocktext">Annual Savings</p>
                            <p class="savings-value-year">N/A</p>
                        </div>
                    </div>

                    <div class="period-display">
                        <p class="blocktext">Payback Period</p>
                        <p class="period-value">N/A</p>
                    </div>';

                /* ADDITIONAL FINANCE + AFTER PAYOFF */
                if (!empty($kit['additional'])) {
                    $output .= '
                        <div class="kit-additional-finance">
                            <p class="blocktext">' . esc_html($kit['additional']) . '</p>
                            <p class="additional-finance">N/A</p>
                        </div>

                        <div class="kit-monthly-electric-amount">
                            <p class="blocktext">
                                * Monthly Electricity Amount (After System is paid off)
                            </p>
                            <p class="after">N/A</p>
                        </div>';
                }

                /* COMPONENTS */
                if (!empty($kit['component'])) {
                    $output .= '<ul class="components-checklist">';
                    foreach ($kit['component'] as $component) {
                        $qty = intval($component['quantity']);
                        $qtyText = $qty > 1 ? $qty . ' x ' : '';
                        $output .= '<li>&#10003; ' . esc_html($qtyText . $component['name']) . '</li>';
                    }
                    $output .= '</ul>';
                }

                /* HIDDEN DATA FOR JS */
                if (!empty($kit['monthly_electricity_spend'])) {
                    foreach ($kit['monthly_electricity_spend'] as $spend) {
                        $output .= '<input type="hidden" class="monthly-electricity-spend-amount" value="' . esc_attr($spend['amount']) . '">';
                        $output .= '<input type="hidden" class="monthly-electricity-spend-period" value="' . esc_attr($spend['period']) . '">';
                        $output .= '<input type="hidden" class="monthly-electricity-spend-savings" value="' . esc_attr($spend['savings']) . '">';
                    }
                }

                if ($minRepayment !== null) {
                    $output .= '<input type="hidden" class="lowest-repayment-amount" value="' . esc_attr($minRepayment) . '">';
                }

                $output .= '<button class="inquire-button">Enquire</button>';
                $output .= '</div>'; // kit-table
            }

        } else {
            $output .= '<p>No kits available.</p>';
        }

        $output .= '</div>'; // kits-pricing-table
        $output .= '</div>'; // tab-content
    }

    $output .= '</div>'; // kits-tabs

    return $output;
}

add_shortcode('display_kits', 'display_kits_pricing_table');
