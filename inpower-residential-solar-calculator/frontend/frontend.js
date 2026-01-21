jQuery(document).ready(function($) {
	function updateKitLayout() {
		$('.kits-pricing-table').each(function() {
			const kitTable = $(this);
			const visibleKits = kitTable.find('.kit-table:visible').length;

			if (visibleKits % 4 === 0 && visibleKits !== 0) {
				kitTable.addClass('justify-space-between');
			} else {
				kitTable.removeClass('justify-space-between');
			}
		});
	}

	function calculateBestOption() {
    $('.kits-pricing-table').each(function() {
        const kitTable = $(this);
        const visibleKits = kitTable.find('.kit-table:visible');

        visibleKits.removeClass('best-option');

        let bestKit = null;
        let lowestPayback = Infinity;

        visibleKits.each(function() {
            const kit = $(this);
            const paybackText = kit.find('.period-value').text();

            if (!paybackText || paybackText === 'N/A') return;

            const payback = parseFloat(paybackText);

            if (!isNaN(payback) && payback < lowestPayback) {
                lowestPayback = payback;
                bestKit = kit;
            }
        });

        if (bestKit) {
            bestKit.addClass('best-option');
        }
    });
}


	// Default tab
	$('.kits-tabs .tabs a:first').addClass('active');
	$('.kits-tabs .tab-content:first').addClass('active');

	// Tab switching
	$('.kits-tabs .tabs a').on('click', function(e) {
		e.preventDefault();

		const target = $(this).attr('href');

		$('.kits-tabs .tabs a').removeClass('active');
		$(this).addClass('active');

		$('.kits-tabs .tab-content').removeClass('active');
		$(target).addClass('active');
		
		// 🔥 NEW: re-run calculations for newly visible kits
		const spendValueZAR = $('.spendslider input').val();
		const formSpend = parseFloat(
			(spendValueZAR || '').replace(/[^0-9.-]+/g, '')
		);

		recalculateVisibleKits(formSpend);
	});

	// Initial check to update layout
	updateKitLayout();
	calculateBestOption();

	function formatNumberWithCommas(number) {
		return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
	}
	
	function recalculateVisibleKits(formSpend) {
		if (!formSpend || formSpend <= 0) return;

		$('.tab-content.active .kit-table').each(function() {
			const kit = $(this);

			let bestMatchAmount = 0;
			let savings = null;
			let period = null;

			kit.find('.monthly-electricity-spend-amount').each(function(i) {
				const amount = parseFloat($(this).val());
				const rowSavings = parseFloat(
					kit.find('.monthly-electricity-spend-savings').eq(i).val()
				);
				const rowPeriod = parseFloat(
					kit.find('.monthly-electricity-spend-period').eq(i).val()
				);

				if (amount <= formSpend && amount > bestMatchAmount) {
					bestMatchAmount = amount;
					savings = rowSavings;
					period = rowPeriod;
				}
			});

			if (!savings || savings <= 0) {
				kit.find('.savings-value-month').text('N/A');
				kit.find('.savings-value-year').text('N/A');
				kit.find('.period-value').text('N/A');
				return;
			}

			const monthlySavings = savings;
			const annualSavings = savings * 12;

			kit.find('.savings-value-month')
				.text('R' + monthlySavings.toLocaleString());

			kit.find('.savings-value-year')
				.text('R' + annualSavings.toLocaleString());

			kit.find('.period-value')
				.text(period.toFixed(1) + ' years');
		});
	}

	$('.spendslider input').on('input change', function() {
		const spendValueZAR = $(this).val();
		const formSpend = parseFloat(spendValueZAR.replace(/[^0-9.-]+/g, ""));

		recalculateVisibleKits(formSpend);
		calculateBestOption();

	});


	// Handle the Inquire button click
	$(document).on('click', '.inquire-button', function() {
		const kit = $(this).closest('.kit-table');
		const kitName = kit.find('.kit-name').text();
		const totalCost = kit.find('.total-val').text();

		$('#input_1_9').val(1).change(); // Change the value of #input_1_9 to 1
		$('#input_1_7').val(`${kitName}, ${totalCost}`).change(); // Populate #input_1_7 with kit name and total cost

		$('.kit-table, #field_1_1, .kits-tabs').hide(); // Hide all cards
		$('html, body').animate({
			scrollTop: $(".gform-body").offset().top
		}, 1000);

		updateKitLayout(); // Update the layout based on visible kits
	});
});