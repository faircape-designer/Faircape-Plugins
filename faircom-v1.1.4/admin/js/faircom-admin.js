(function( $ ) {
	'use strict';

	/**
	 * All of the code for your admin-facing JavaScript source
	 * should reside in this file.
	 *
	 * Note: It has been assumed you will write jQuery code here, so the
	 * $ function reference has been prepared for usage within the scope
	 * of this function.
	 *
	 * This enables you to define handlers, for when the DOM is ready:
	 *
	 * $(function() {
	 *
	 * });
	 *
	 * When the window is loaded:
	 *
	 * $( window ).load(function() {
	 *
	 * });
	 *
	 * ...and/or other possibilities.
	 *
	 * Ideally, it is not considered best practise to attach more than a
	 * single DOM-ready or window-load handler for a particular page.
	 * Although scripts in the WordPress core, Plugins and Themes may be
	 * practising this, we should strive to set a better example in our own work.
	 * 
	 */

	$(document).on('click', '#refresh-button-container button', function(){
		$.ajax({
			url: ajax_object.ajaxurl,
			data : {
				action: 'verify_map_kml',
				post_id : getUrlParameter('post'), 
			},			
			success: function(result){
			if (result == 'false'){ 
				$('<div style="color:red">You need to have at least one kml file loaded. Please load your map file and then press update</div>').appendTo('#refresh-button-container');
			}
			else {
				$('<div style="color:green">KML file found, reloading page.</div>').appendTo('#refresh-button-container');
				location.reload();
			}
		  	},
			error: function(er) {
				alert('There was a problem, please try again later. For more information ,please check the console.');
				console.error(er);

			}
		});

		
	})
	var timeout = 3000;
	setTimeout(function(){
		if ($('body').hasClass("post-type-provider")) {
	
			$('.pac-target-input').each( function(){
				$(this).trigger('click');
				$(this).prev('.acf-actions').find('.-search').trigger('click');
			})
		}
	}, timeout);
	if ($('div[data-name="package_id"]'))
	{
		setTimeout(function(){
		// $('#acf-group_5c78f02bdc9e4 div[data-name="package_id"] input').each(function(){
		
		// 	console.log('in each')
		// 	var val_of_select = $(this).closest('.acf-fields').find('div[data-name="package_select"] select').val();
		// 	$(this).val(val_of_select);
		// })
	},timeout);
	$('.acf-field-5a31241c19c1c div[data-event="add-row"]').on('click', function(){
		console.log('in click')
		var val_of_select = $(this).parents('.acf-fields').find('div[data-name="package_select"] select').val();
		//$(this).val(val_of_select);

	})
	}
	$(document).on('change', 'div[data-name="package_select"] select',function(){
		var value_select = $(this).val();
		console.log(value_select);
		$(this).closest('.acf-fields').find('div[data-name="package_id"] input').val(value_select);
	})

})( jQuery );

var getUrlParameter = function getUrlParameter(sParam) {
    var sPageURL = window.location.search.substring(1),
        sURLVariables = sPageURL.split('&'),
        sParameterName,
        i;

    for (i = 0; i < sURLVariables.length; i++) {
        sParameterName = sURLVariables[i].split('=');

        if (sParameterName[0] === sParam) {
            return typeof sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
        }
    }
    return false;
};
