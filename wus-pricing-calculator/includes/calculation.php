<script>
    function formatCurrency(value) {
        return value.toLocaleString('en-ZA', { style: 'currency', currency: 'ZAR', minimumFractionDigits: 0, maximumFractionDigits: 0 });
    }

    function calculateTotal() {
        var qty = parseFloat(document.getElementById('meterQty').value) || 0;

        var adminRateFee = 550;
        var meterReaderFee = 250;
        var adminTime = 60;
        var readingTime = 34;
        var processingTime = 101; 

        if (qty < 30) {
            technicalAssistanceTime = qty * 5;
        } else if (qty < 50) {
            technicalAssistanceTime = qty * 4;
        } else if (qty < 100) {
            technicalAssistanceTime = qty * 3;
        } else if (qty > 100) {
            technicalAssistanceTime = qty * 1;
        } else {
            technicalAssistanceTime = qty * 2; // default for 50–100
        }

        var meterReadingTotal = (meterReaderFee / adminRateFee / adminTime) * readingTime * qty;

        // Management Fee Total Calculations
        var analogueMgmtTotal = ( meterReadingTotal + processingTime + technicalAssistanceTime * (adminRateFee / 60)); 
        var smartMgmtTotal = ((15 * qty + 788.33) * 1.3);           
        var prepaidMgmtTotal = ((10 * qty + 500 + 10 * qty + 1450) * 1.3225);

        // Management Fee Unit Cost Calculations
        var analogueMgmtUnitCost = analogueMgmtTotal / qty;
        var smartMgmtUnitCost = smartMgmtTotal / qty;
        var prepaidMgmtUnitCost = prepaidMgmtTotal / qty;           
        
        // Meter Cost Unit Costs
        var analogueCostUnit = parseFloat('<?php echo preg_replace("/[^0-9.]/", "", $atts['analogue_meter_cost']); ?>');
        var smartCostUnit = parseFloat('<?php echo preg_replace("/[^0-9.]/", "", $atts['smart_meter_cost']); ?>');
        var prepaidCostUnit = parseFloat('<?php echo preg_replace("/[^0-9.]/", "", $atts['prepaid_meter_cost']); ?>');          
        
        // Meter Hosting Costs
        var analogueHostingCost = parseFloat('<?php echo preg_replace("/[^0-9.]/", "", $atts['analogue_hosting_cost']); ?>');
        var analogueHostingTotal = qty * analogueHostingCost;

        // Infrastructure Communication Costs
        var smartInfrastureCommCost = parseFloat('<?php echo preg_replace("/[^0-9.]/", "", $atts['smart_communication_infrastructure_cost']); ?>');
        var prepaidInfrastureCommCost = parseFloat('<?php echo preg_replace("/[^0-9.]/", "", $atts['prepaid_communication_infrastructure_cost']); ?>');

        // Meter Cost Total Calculations
        var analogueCostTotal = qty * analogueCostUnit;
        var smartCostTotal = qty * smartCostUnit;
        var prepaidCostTotal = qty * prepaidCostUnit;
        
        // Correct Excel-like PMT implementation (annual rate converted to monthly)
        function calculatePMT(annualRate, nper, pv) {
            var rate = annualRate / 12; // Monthly rate
            var fv = 0; // Future value (0 for loans)
            var type = 0; // Payments at end of period (0 for ordinary annuity)
            
            if (rate === 0) {
                return -(pv + fv) / nper;
            }
            
            var pmt = -(rate * (pv * Math.pow(1 + rate, nper) + fv)) / 
                       (Math.pow(1 + rate, nper) - 1);
            
            if (type === 0) {
                return pmt;
            } else {
                return pmt / (1 + rate);
            }
        }

        // Installation Total Calculations
        var analogueinstallUnitCost = parseFloat('<?php echo preg_replace("/[^0-9.]/", "", $atts['analogue_installation_cost']); ?>');            
        var smartinstallUnitCost = parseFloat('<?php echo preg_replace("/[^0-9.]/", "", $atts['smart_installation_cost']); ?>');
        var prepaidinstallUnitCost = parseFloat('<?php echo preg_replace("/[^0-9.]/", "", $atts['prepaid_installation_cost']); ?>');
        
        var analogueInstallTotal = qty * analogueinstallUnitCost;
        var smartInstallTotal = qty * smartinstallUnitCost;            
        var prepaidInstallTotal = qty * prepaidinstallUnitCost;

        // Monthly Payback Calculation using fixed PMT
        var annualRate = 0.00833; // 10% annual
        var periods = 120;
        var analogueMonthlyPayback = calculatePMT(annualRate, periods, (analogueCostTotal + analogueInstallTotal));
        var smartMonthlyPayback = calculatePMT(annualRate, periods, (smartCostTotal + smartInstallTotal + smartInfrastureCommCost));            
        var prepaidMonthlyPayback = calculatePMT(annualRate, periods, (prepaidCostTotal + prepaidInstallTotal + prepaidInfrastureCommCost));

        // Total Equipment Cost Calculation
        var analogueTotalEquipmentCost = analogueCostTotal + analogueInstallTotal;
        var smartTotalEquipmentCost = smartCostTotal + smartInstallTotal + smartInfrastureCommCost;
        var prepaidTotalEquipmentCost = prepaidCostTotal + prepaidInstallTotal + prepaidInfrastureCommCost;   
        
        // Total Monthly Cost Calculation
        var analogueMonthlyTotal = analogueMonthlyPayback + analogueMgmtTotal;
        var smartMonthlyTotal = smartMonthlyPayback + smartMgmtTotal;
        var prepaidMonthlyTotal = prepaidMonthlyPayback + prepaidMgmtTotal;   
        
        console.log("Analogue PMT Test (10% annual, 120 months, pv=16700):", calculatePMT(0.10, 120, 16700));

        // Update UI
        //Analogue Meter UI            
        <?php if ($atts['monthly_payback_heading'] != '') { ?>
        document.getElementById('analogueMonthlyPayback').innerHTML = formatCurrency(analogueMonthlyPayback);
        <?php } ?>
         <?php if ($atts['meter_cost_heading'] != '') { ?>
        document.getElementById('analogueCostTotal').innerHTML = formatCurrency(analogueCostTotal);
        <?php } ?>            
        <?php if ($atts['installation_heading'] != '') { ?>
        document.getElementById('analogueInstallTotal').innerHTML = formatCurrency(analogueInstallTotal);
        <?php } ?>      
        <?php if ($atts['total_equipement_cost_heading'] != '') { ?>
        document.getElementById('analogueTotalEquipmentCost').innerHTML = formatCurrency(analogueTotalEquipmentCost);
        <?php } ?>     
        <?php if ($atts['management_fee_heading'] != '') { ?>
        document.getElementById('analogueMgmtTotal').innerHTML = formatCurrency(analogueMgmtTotal);
        <?php } ?>
        <?php if ($atts['total_recurring_monthly_cost_heading'] != '') { ?>
        document.getElementById('analogueMonthlyTotal').innerHTML = formatCurrency(analogueMonthlyTotal);
        <?php } ?>

        //Smart Meter UI
        <?php if ($atts['monthly_payback_heading'] != '') { ?>
        document.getElementById('smartMonthlyPayback').innerHTML = formatCurrency(smartMonthlyPayback);
        <?php } ?>
        <?php if ($atts['meter_cost_heading'] != '') { ?>
        document.getElementById('smartCostTotal').innerHTML = formatCurrency(smartCostTotal);
        <?php } ?>
        <?php if ($atts['installation_heading'] != '') { ?>
        document.getElementById('smartInstallTotal').innerHTML = formatCurrency(smartInstallTotal);
        <?php } ?>               
        <?php if ($atts['total_equipement_cost_heading'] != '') { ?>
        document.getElementById('smartTotalEquipmentCost').innerHTML = formatCurrency(smartTotalEquipmentCost);
        <?php } ?>  <?php if ($atts['management_fee_heading'] != '') { ?>
        document.getElementById('smartMgmtTotal').innerHTML = formatCurrency(smartMgmtTotal);
        <?php } ?>   
        <?php if ($atts['total_recurring_monthly_cost_heading'] != '') { ?>
        document.getElementById('smartMonthlyTotal').innerHTML = formatCurrency(smartMonthlyTotal);
        <?php } ?>              

        //Prepaid Meter UI
        <?php if ($atts['monthly_payback_heading'] != '') { ?>
        document.getElementById('prepaidMonthlyPayback').innerHTML = formatCurrency(prepaidMonthlyPayback);
        <?php } ?>
        <?php if ($atts['meter_cost_heading'] != '') { ?>
        document.getElementById('prepaidCostTotal').innerHTML = formatCurrency(prepaidCostTotal);
        <?php } ?> 
        <?php if ($atts['installation_heading'] != '') { ?>
        document.getElementById('prepaidInstallTotal').innerHTML = formatCurrency(prepaidInstallTotal);
        <?php } ?>            
        <?php if ($atts['total_equipement_cost_heading'] != '') { ?>
        document.getElementById('prepaidTotalEquipmentCost').innerHTML = formatCurrency(prepaidTotalEquipmentCost);
        <?php } ?> 
        <?php if ($atts['management_fee_heading'] != '') { ?>
        document.getElementById('prepaidMgmtTotal').innerHTML = formatCurrency(prepaidMgmtTotal);
        <?php } ?>   
        <?php if ($atts['total_recurring_monthly_cost_heading'] != '') { ?>
        document.getElementById('prepaidMonthlyTotal').innerHTML = formatCurrency(prepaidMonthlyTotal);
        <?php } ?>       
    }
        
    function toggleAccordion(element) {
        element.classList.toggle("accordion-active");
    }
        
    jQuery(document).ready(function($) {
        // Initially hide the form
        $('#gform_1').hide();
    
        // Handle click event for .enquire-btn
        $('.enquire-btn').click(function() {
            // Hide .meter-calculator and show #gform_1
            $('.meter-calculator').hide();
            $('#gform_1').show();
    
            // Find the closest .card and get the value of the h5 element
            var card = $(this).closest('.card');
            var headingText = card.find('h5').text();
    
            // Get the value of #meterQty
            var meterQty = $('#meterQty').val();
    
            // Format the text for #input_1_7
            var formattedText = headingText + ' - Qty: ' + meterQty;
    
            // Populate #input_1_7 with the formatted text
            $('#input_1_7').val(formattedText);
        });
    }); 

    calculateTotal();
</script>