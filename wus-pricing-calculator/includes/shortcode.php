<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function wus_water_calculator_shortcode( $atts ) {

    $atts = shortcode_atts(array(
        // Main Content
        'main_heading' => 'Meter Cost Calculator',
        'meter_qty' => 'Meter Quantity:',
        'meter_content' => '',
        'equipment_installation_cost_heading' => 'Equipment &amp; Installation Cost',
        'management_fee_heading' => 'Recurring Monthly Management Fee',
        'meter_cost_heading' => 'Meter Cost - 20mm',
        'installation_heading' => 'Installation *Including Isolation Valve',
        'monthly_payback_heading' => 'Monthly Meter Payback',
        'total_equipement_cost_heading' => 'Total Cost',
        'total_recurring_monthly_cost_heading' => 'Total Recurring Monthly Cost',
        'communication_infrastructure_heading' => 'Communication Infrastructure',
        
        // Analogue Meter Parameters - Card 1   
        'analogue_meter_title' => 'Analogue Meter',     
        'analogue_meter_cost' => 'R 435.50',
        'analogue_hosting_cost' => 'R 0',
        'analogue_installation_cost' => 'R 1235',
        'analogue_communication_infrastructure_cost' => 'R 0',
        'analogueTotalEquipmentCost' => '',
        'analogueMonthlyTotal' => '',
        'analogueMgmtTotal' => '',
        'analogueMonthlyPayback'=> '',
        'analogueInstallTotal' => '',
        'analogueCostTotal' => '',


        // Smart Meter Parameters - Card 2 
        'smart_meter_heading' => 'Smart Meter',
        'smart_meter_cost' => 'R 2587',
        'card_2_hosting_heading' => '',
        'card_2_hosting_cost' => 'R 10.40',
        'smart_installation_cost' => 'R 1235',
        'smart_communication_infrastructure_cost' => 'R 34,580 ',
        'smartMgmtTotal' => '',
        'smartCostTotal' => '',
        'smartInstallTotal' => '',
        'smartTotalEquipmentCost' => '',  
        'smartCommInfrasctructureCost' => '', 
             

        // Prepaid Meter Parameters - Card 3
        'prepaid_heading' => 'Prepaid Meter',
        'prepaid_meter_cost' => 'R 2535',
        'prepaid_installation_cost' => 'R 1235',
        'card_3_hosting_cost' => 'R 10.40',
        'prepaid_communication_infrastructure_cost' => 'R 8,840 ',
        'prepaidCostTotal' => '',
        'prepaidInstallTotal' => '',
        'prepaidMgmtTotal' => '',
        'prepaidCostUnit' => '',
        'prepaidMonthlyPayback' => '',
        'prepaidTotalEquipmentCost' => '',      
        
    ), $atts);

    ob_start();
    ?>
    <div class="meter-calculator">
        <div class="inputcard">
            <label for="meterQty"><?php echo esc_html($atts['meter_qty']); ?></label>
            <input type="number" id="meterQty" value="10" max="300" min="10" oninput="calculateTotal()">
        </div>
    
        <!-- Card Section -->
        <div class="card-container">
            <!-- Card 1 -->
			<div class="card">	
                <div class="product-image">			
                    <a href="https://staging.waterutilitysolutions.co.za/water-meter-supply-and-installations/analogue-water-meters/">
                        <figure><img src="https://staging.waterutilitysolutions.co.za/wp-content/uploads/2024/10/analogue-png.png"></figure>
                    </a>
                </div>				
            	<h5><?php echo esc_html($atts['analogue_meter_title']); ?></h5>
				<table class="cost-table">
                    <tr><td colspan="2"><hr /></td></tr>
                    <?php if ($atts['equipment_installation_cost_heading'] != '') { ?>
                        <tr>
                            <td colspan="2" class="tableheading"><b><?php echo esc_html($atts['equipment_installation_cost_heading']); ?></b></td>
                        </tr>
                    <?php } ?>
					<?php if ($atts['meter_cost_heading'] != '') { ?>
						<tr>
							<td class="tableheading"><?php echo esc_html($atts['meter_cost_heading']); ?></td>
							<td><span id="analogueCostTotal"><?php echo esc_html($atts['analogueCostTotal']); ?></span></td>
						</tr>
					<?php } ?>
                    <tr>
                        <td class="tableheading"><?php echo esc_html($atts['communication_infrastructure_heading']); ?></td>
                        <td><?php echo esc_html($atts['analogue_communication_infrastructure_cost']); ?></td>
                    </tr>
					<?php if ($atts['installation_heading'] != '') { ?>
						<tr>
							<td class="tableheading"><?php echo esc_html($atts['installation_heading']); ?></td>
							<td><span id="analogueInstallTotal"><?php echo esc_html($atts['analogueInstallTotal']); ?></span></td>
						</tr>
					<?php } ?>                    
                    <?php if ($atts['total_equipement_cost_heading'] != '') { ?>
                        <tr class="bold">
							<td class="tableheading">
								<?php echo esc_html($atts['total_equipement_cost_heading']); ?> 
							</td>
							<td><span id="analogueTotalEquipmentCost"><?php echo esc_html($atts['analogueTotalEquipmentCost']); ?> </span></td>
						</tr>
					<?php } ?>  
                    <tr><td colspan="2"><hr /></td></tr>
                    <?php if ($atts['monthly_payback_heading'] != '') { ?>
						<tr>
							<td class="tableheading"><?php echo esc_html($atts['monthly_payback_heading']); ?> <br /> (Financed over 120 Months)</td>
							<td><span id="analogueMonthlyPayback"><?php echo esc_html($atts['analogueMonthlyPayback']); ?></span></td>
						</tr>
					<?php } ?>
                    <?php if ($atts['management_fee_heading'] != '') { ?>
						<tr>
							<td class="tableheading">
								<?php echo esc_html($atts['management_fee_heading']); ?> 								
							</td>
							<td><span id="analogueMgmtTotal"><?php echo esc_html($atts['analogueMgmtTotal']); ?></span></td>
						</tr>
                        <tr class="bold">
							<td class="tableheading">
								<?php echo esc_html($atts['total_recurring_monthly_cost_heading']); ?> 								
							</td>
							<td><span id="analogueMonthlyTotal"><?php echo esc_html($atts['analogueMonthlyTotal']); ?></span></td>
						</tr>
					<?php } ?> 
                    <tr><td colspan="2" align="center"><small>Costs exluding VAT</small></td></tr> 
				</table>
				<a href="#" class="enquire-btn">Enquire</a>
			</div>
    
            <!-- Card 2 -->
            <div class="card">
                <div class="product-image">
					<a href="https://staging.waterutilitysolutions.co.za/smart-water-meters-3/">
						<figure>
                            <img src="https://staging.waterutilitysolutions.co.za/wp-content/uploads/2024/12/MC21_GB_Front_110mm_XXXXXX660x495XXXXXX-600x450.webp">
                        </figure>
					</a>
				</div>
                <h5><?php echo esc_html($atts['smart_meter_heading']); ?></h5>
                <table class="cost-table">					
                    <tr><td colspan="2"><hr /></td></tr>
                    <?php if ($atts['equipment_installation_cost_heading'] != '') { ?>
                        <tr>
                            <td colspan="2" class="tableheading"><b><?php echo esc_html($atts['equipment_installation_cost_heading']); ?></b></td>
                        </tr>
                    <?php } ?>
					<?php if ($atts['meter_cost_heading'] != '') { ?>
						<tr>
                            <td class="tableheading"><?php echo esc_html($atts['meter_cost_heading']); ?></td>
                            <td><span id="smartCostTotal"><?php echo esc_html($atts['smartCostTotal']); ?></span></td>
                        </tr>
                        <tr>
                            <td class="tableheading"><?php echo esc_html($atts['communication_infrastructure_heading']); ?></td>
                            <td><?php echo esc_html($atts['smart_communication_infrastructure_cost']); ?></td>
                        </tr>                        
					<?php } ?>
					<?php if ($atts['installation_heading'] != '') { ?>
						<tr>
                            <td class="tableheading"><?php echo esc_html($atts['installation_heading']); ?></td>
                            <td><span id="smartInstallTotal"><?php echo esc_html($atts['smartInstallTotal']); ?></span></td>
					    </tr>
					<?php } ?>
                    <?php if ($atts['total_equipement_cost_heading'] != '') { ?>
                        <tr class="bold">
							<td class="tableheading">
								<?php echo esc_html($atts['total_equipement_cost_heading']); ?> 
							</td>
							<td><span id="smartTotalEquipmentCost"><?php echo esc_html($atts['smartTotalEquipmentCost']); ?> </span></td>
						</tr>
					<?php } ?>  
                    <tr><td colspan="2"><hr /></td></tr>
                    <?php if ($atts['monthly_payback_heading'] != '') { ?>
						<tr>
                            <td class="tableheading"><?php echo esc_html($atts['monthly_payback_heading']); ?> <br /> (Financed over 120 Months)</td>
                            <td><span id="smartMonthlyPayback"><?php echo esc_html($atts['smartMonthlyPayback']); ?></span></td>
                        </tr>
					<?php } ?>
					<?php if ($atts['management_fee_heading'] != '') { ?>
						<tr>
                            <td class="tableheading">
                                <?php echo esc_html($atts['management_fee_heading']); ?> 
                            </td>
                            <td><span id="smartMgmtTotal"><?php echo esc_html($atts['smartMgmtTotal']); ?></span></td>
                        </tr>
                        <tr class="bold">
							<td class="tableheading">
								<?php echo esc_html($atts['total_recurring_monthly_cost_heading']); ?> 								
							</td>
							<td><span id="smartMonthlyTotal"><?php echo esc_html($atts['smartMonthlyTotal']); ?></span></td>
						</tr>
					<?php } ?>	
                    <tr><td colspan="2" align="center"><small>Costs exluding VAT</small></td></tr> 		
				</table>               
                <a href="#" class="enquire-btn">Enquire</a>
            </div>
    
            <!-- Card 3 -->
             <div class="card">
                <div class="product-image">
					<a href="https://staging.waterutilitysolutions.co.za/prepaid-water-meter/">
						<figure><img src="https://www.waterutilitysolutions.co.za/wp-content/uploads/2025/09/HXW210B480x589px2.png"></figure>
					</a>
				</div>
                <h5><?php echo esc_html($atts['prepaid_heading']); ?></h5>
                <table class="cost-table">       
                    <tr><td colspan="2"><hr /></td></tr>             
                    <?php if ($atts['equipment_installation_cost_heading'] != '') { ?>
                        <tr>
                            <td colspan="2" class="tableheading"><b><?php echo esc_html($atts['equipment_installation_cost_heading']); ?></b></td>
                        </tr>
                    <?php } ?>
                    <?php if ($atts['meter_cost_heading'] != '') { ?>
                    <tr>
						<td class="tableheading"><?php echo esc_html($atts['meter_cost_heading']); ?></td>
						<td><span id="prepaidCostTotal"><?php echo esc_html($atts['prepaidCostTotal']); ?></span></td>
					</tr>
                    <tr>
                        <td class="tableheading"><?php echo esc_html($atts['communication_infrastructure_heading']); ?></td>
                        <td><?php echo esc_html($atts['prepaid_communication_infrastructure_cost']); ?></td>
                    </tr>  
                    <?php } ?>
                    <?php if ($atts['installation_heading'] != '') { ?>
                    <tr>
						<td class="tableheading"><?php echo esc_html($atts['installation_heading']); ?></td>
						<td><span id="prepaidInstallTotal"><?php echo esc_html($atts['prepaidInstallTotal']); ?></span></td>
					</tr>
                    <?php } ?>  
                    <?php if ($atts['total_equipement_cost_heading'] != '') { ?>
                        <tr class="bold">
							<td class="tableheading">
								<?php echo esc_html($atts['total_equipement_cost_heading']); ?> 
							</td>
							<td><span id="prepaidTotalEquipmentCost"><?php echo esc_html($atts['prepaidTotalEquipmentCost']); ?> </span></td>
						</tr>
					<?php } ?>         
                    <tr><td colspan="2"><hr /></td></tr>
                    <?php if ($atts['monthly_payback_heading'] != '') { ?>
                        <tr>
                            <td class="tableheading"><?php echo esc_html($atts['monthly_payback_heading']); ?> <br /> (Financed over 120 Months)</td>
                            <td><span id="prepaidMonthlyPayback"><?php echo esc_html($atts['prepaidMonthlyPayback']); ?></span></td>
                        </tr>
                    <?php } ?>          
                    <?php if ($atts['management_fee_heading'] != '') { ?>
                        <tr>
                            <td class="tableheading">
                                <?php echo esc_html($atts['management_fee_heading']); ?>
                            </td>
                            <td><span id="prepaidMgmtTotal"><?php echo esc_html($atts['prepaidMgmtTotal']); ?></span></td>
                        </tr>
                        <tr class="bold">
							<td class="tableheading">
								<?php echo esc_html($atts['total_recurring_monthly_cost_heading']); ?> 								
							</td>
							<td><span id="prepaidMonthlyTotal"><?php echo esc_html($atts['prepaidMonthlyTotal']); ?></span></td>
						</tr>
                    <?php } ?>
                    <tr><td colspan="2" align="center"><small>Costs exluding VAT</small></td></tr> 
                </table>
                <a href="#" class="enquire-btn">Enquire</a>
            </div>
        </div>
    </div>  

    <?php
    include_once plugin_dir_path( __FILE__ ) . 'calculation.php';
    return ob_get_clean();
}
add_shortcode( 'wus_water_calculator', 'wus_water_calculator_shortcode' );
