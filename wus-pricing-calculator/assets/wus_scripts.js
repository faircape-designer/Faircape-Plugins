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