<?php 

/**
 * Solar Calculator – Admin Configuration
 */

/* =========================
   MENU & SETTINGS
========================= */

// add_action('admin_notices', function () {
//     $kits = get_option('calculator_config_options', []);
//     echo '<pre style="background:#fff;padding:10px;">';
//     foreach ($kits as $i => $kit) {
//         echo "Kit {$i}: " . ($kit['system_type'] ?? 'MISSING') . "\n";
//     }
//     echo '</pre>';
// });


add_action('admin_init', function () {

    $kits = get_option('calculator_config_options', []);
    if (empty($kits)) return;

    $updated = false;

    foreach ($kits as $index => &$kit) {

        // Normalise missing system_type
        if (empty($kit['system_type'])) {
            // Default fallback
            $kit['system_type'] = 'Enhanced Performance Kits';
            $updated = true;
        }

        // Legacy migration
        if ($kit['system_type'] === 'Silver') {
            $kit['system_type'] = 'Enhanced Performance Kits';
            $updated = true;
        }

        if ($kit['system_type'] === 'Gold') {
            $kit['system_type'] = 'Premium Performance Kits';
            $updated = true;
        }
    }

    if ($updated) {
        update_option('calculator_config_options', $kits);
    }
});


add_action('admin_menu', 'calculator_config_menu');
add_action('admin_init', 'calculator_config_settings');

function calculator_config_menu() {
    add_menu_page(
        'Calculator Config',
        'Calculator Config',
        'manage_options',
        'calculator-config',
        'calculator_config_page'
    );
}

add_action('admin_init', 'calculator_config_settings');

function calculator_config_settings() {
    register_setting('calculator_config_options', 'calculator_config_options', 'sanitize_calculator_config_options');
}

function sanitize_calculator_config_options($input) {
    // Sanitize and validate your input here.
    return $input;
}

/* =========================
   ADMIN PAGE
========================= */

function calculator_config_page() {
    $options = get_option('calculator_config_options', array());
    if (isset($_POST['upload_csv'])) {
        handle_csv_upload();
        $options = get_option('calculator_config_options', array());
    }
    ?>
    <div class="wrap">
        <h1>Upload Kits Via CSV</h1>
        <form method="post" enctype="multipart/form-data">
                <input type="file" name="kits_csv" accept=".csv">
                <button type="submit" name="upload_csv" class="button button-primary">Upload CSV</button>
        </form>
        <h1>Calculator Config</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('calculator_config_options');
            do_settings_sections('calculator_config_options');
            ?>
            <div id="repeater-container">
                <?php if (!empty($options)) : ?>
                    <?php foreach ($options as $index => $kit) : ?>
                        <div class="kit" data-index="<?php echo $index; ?>">
                            <h3>Kit</h3>
                            <input type="text" name="calculator_config_options[<?php echo $index; ?>][kit_name]" value="<?php echo esc_attr($kit['kit_name']); ?>" placeholder="Kit Name">
                            
                            <h4>Monthly Electricity Spend</h4>
                            <div class="monthly-electricity-spend">
                                <?php if (!empty($kit['monthly_electricity_spend'])) : ?>
                                    <?php foreach ($kit['monthly_electricity_spend'] as $spend_index => $spend) : ?>
                                        <div class="spend">
                                            <input type="number" name="calculator_config_options[<?php echo $index; ?>][monthly_electricity_spend][<?php echo $spend_index; ?>][amount]" value="<?php echo esc_attr($spend['amount']); ?>" placeholder="Amount" step="0.01">
                                            <input type="number" name="calculator_config_options[<?php echo $index; ?>][monthly_electricity_spend][<?php echo $spend_index; ?>][period]" value="<?php echo esc_attr($spend['period']); ?>" placeholder="Period" step="0.01">
                                            <input type="number" name="calculator_config_options[<?php echo $index; ?>][monthly_electricity_spend][<?php echo $spend_index; ?>][savings]" value="<?php echo esc_attr($spend['savings']); ?>" placeholder="Savings" step="0.01">
                                            <button type="button" class="remove-field button button-secondary">-</button>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                <button type="button" class="add-spend button button-primary">+</button>
                            </div>
                            
                            <h4>Monthly Repayment</h4>
                            <div class="monthly-repayment">
                                <?php if (!empty($kit['monthly_repayment'])) : ?>
                                    <?php foreach ($kit['monthly_repayment'] as $repayment_index => $repayment) : ?>
                                        <div class="repayment">
                                            <input type="number" name="calculator_config_options[<?php echo $index; ?>][monthly_repayment][<?php echo $repayment_index; ?>][term]" value="<?php echo esc_attr($repayment['term']); ?>" placeholder="Term">
                                            <input type="number" name="calculator_config_options[<?php echo $index; ?>][monthly_repayment][<?php echo $repayment_index; ?>][amount]" value="<?php echo esc_attr($repayment['amount']); ?>" placeholder="Amount" step="0.01">
                                            <button type="button" class="remove-field button button-secondary">-</button>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                <button type="button" class="add-repayment button button-primary">+</button>
                            </div>
                            
                            <h4>Component</h4>
                            <div class="component">
                                <?php if (!empty($kit['component'])) : ?>
                                    <?php foreach ($kit['component'] as $component_index => $component) : ?>
                                        <div class="component-field">
                                            <input type="text" name="calculator_config_options[<?php echo $index; ?>][component][<?php echo $component_index; ?>][name]" value="<?php echo esc_attr($component['name']); ?>" placeholder="Name">
                                            <input type="number" name="calculator_config_options[<?php echo $index; ?>][component][<?php echo $component_index; ?>][quantity]" value="<?php echo esc_attr($component['quantity']); ?>" placeholder="Quantity">
                                            <button type="button" class="remove-field button button-secondary">-</button>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                <button type="button" class="add-component button button-primary">+</button>
                            </div>
                            <div class="lastfields">
                            <div class="additional">
                            <!-- Additional Text Field -->
                            <h4>Additional Text</h4>
                            <input type="text" name="calculator_config_options[<?php echo $index; ?>][additional]" value="<?php echo isset($kit['additional']) ? esc_attr($kit['additional']) : ''; ?>" placeholder="Additional Text">
                            </div>
                            <div class="totalcost">
                            <!-- Total Cost Field -->
                            <h4>Total Cost</h4>
                            <input type="number" name="calculator_config_options[<?php echo $index; ?>][total_cost]" value="<?php echo isset($kit['total_cost']) ? esc_attr($kit['total_cost']) : ''; ?>" placeholder="Total Cost" step="0.01">
                            </div>
                            <div class="system">
                            <!-- System Type Field -->
                            <h4>System Type</h4>
                            <select name="calculator_config_options[<?php echo $index; ?>][system_type]">
                               	<option value="">--</option>
								<option value="Entry-Level Kits" <?php selected($kit['system_type'], 'Entry-Level Kits'); ?>>
									Entry-Level Kits
								</option>
								<option value="Enhanced Performance Kits" <?php selected($kit['system_type'], 'Enhanced Performance Kits'); ?>>
									Enhanced Performance Kits
								</option>
								<option value="Premium Performance Kits" <?php selected($kit['system_type'], 'Premium Performance Kits'); ?>>
									Premium Performance Kits
								</option>
                            </select>
                            </div>
                            </div>
                            <button type="button" class="remove-kit button button-secondary">Remove Kit</button>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="addsubmit">
                <button type="button" id="add-kit" class="button button-primary">Add Kit</button>
                <?php submit_button(); ?>
            </div>
        </form>
    </div>
<?php

}

    /* =========================
    CSV HANDLING (UNCHANGED)
    ========================= */


    function handle_csv_upload() {
        if (!isset($_FILES['kits_csv']) || $_FILES['kits_csv']['error'] != UPLOAD_ERR_OK) {
            return;
        }

        $csv_file = $_FILES['kits_csv']['tmp_name'];
        $csv_data = array_map('str_getcsv', file($csv_file));
        $headers = array_shift($csv_data);

        $new_kits = [];
        foreach ($csv_data as $row) {
            $kit = [];
            foreach ($headers as $index => $header) {
                if (strpos($header, 'monthly_electricity_spend') !== false) {
                    $kit['monthly_electricity_spend'] = parse_repeated_field($headers, $row, 'monthly_electricity_spend');
                } elseif (strpos($header, 'monthly_repayment') !== false) {
                    $kit['monthly_repayment'] = parse_repeated_field($headers, $row, 'monthly_repayment');
                } elseif (strpos($header, 'component') !== false) {
                    $kit['component'] = parse_repeated_field($headers, $row, 'component');
                } else {
                    $kit[$header] = $row[$index];
                }
            }
            $new_kits[] = $kit;
        }

        update_option('calculator_config_options', $new_kits);
    }

    function parse_repeated_field($headers, $row, $base_header) {
        $field_map = [
            'monthly_electricity_spend' => ['amount', 'period', 'savings'],
            'monthly_repayment' => ['term', 'amount'],
            'component' => ['name', 'quantity']
        ];

        $parsed_fields = [];
        $field_headers = $field_map[$base_header];
        $field_values = [];

        foreach ($field_headers as $header) {
            $field_values[$header] = [];
            foreach ($headers as $index => $field_name) {
                if ($field_name === $base_header . '_' . $header) {
                    $field_values[$header] = explode('|', $row[$index]);
                }
            }
        }

        if (!empty($field_values)) {
            $max_items = max(array_map('count', $field_values));
            for ($i = 0; $i < $max_items; $i++) {
                $item = [];
                foreach ($field_headers as $header) {
                    $item[$header] = $field_values[$header][$i] ?? '';
                }
                $parsed_fields[] = $item;
            }
        }

        return $parsed_fields;
    }

?>