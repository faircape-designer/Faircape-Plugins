<?php

/*if( function_exists('acf_add_local_field_group') ):



acf_add_local_field_group(array (

	'key' => 'group_59ac4500420c4',

	'title' => 'Page Settings',

	'fields' => array (

		array (

			'key' => 'field_59b8f98dd1520',

			'label' => 'Map shortcode',

			'name' => '',

			'type' => 'message',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'message' => 'To create a coverage map, add the following shortcode into a page:



<strong>[faircom_fibre_map]</strong>



Then set the "Map page" to the page containing this shortcode.',

			'new_lines' => 'wpautop',

			'esc_html' => 0,

		),

		array (

			'key' => 'field_59b8f838db368',

			'label' => 'Map page',

			'name' => 'map_page',

			'type' => 'page_link',

			'instructions' => '',

			'required' => 1,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'post_type' => array (

				0 => 'page',

			),

			'taxonomy' => array (

			),

			'allow_null' => 0,

			'allow_archives' => 1,

			'multiple' => 0,

		),

		array (

			'key' => 'field_59b8fb0d2443e',

			'label' => 'Form shortcode',

			'name' => '',

			'type' => 'message',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'message' => 'To create a form page, add the following shortcode into a page:



<strong>[faircom_fibre_enquiry_form]</strong>



Then set the "Form page" to the page containing this shortcode.',

			'new_lines' => 'wpautop',

			'esc_html' => 0,

		),

		array (

			'key' => 'field_59b8f5be1c248',

			'label' => 'Form page',

			'name' => 'form_page',

			'type' => 'page_link',

			'instructions' => '',

			'required' => 1,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'post_type' => array (

				0 => 'page',

			),

			'taxonomy' => array (

			),

			'allow_null' => 0,

			'allow_archives' => 1,

			'multiple' => 0,

		),

		array (

			'key' => 'field_59b8fa9aad922',

			'label' => 'Packages shortcode',

			'name' => '',

			'type' => 'message',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'message' => 'To create a loop of packages, add the following shortcode into a page:



<strong>[faircom_fibre_packages]</strong>



For a specific provider(s), add the provider IDs in comma separated list:

<strong>[faircom_fibre_packages providers="3,1"]</strong>



For a specific package type, add the "home" or "business":

<strong>[faircom_fibre_packages package_type="business"]</strong>



To create a slider/carousel, add "slider="true":

<strong>[faircom_fibre_packages slider="true"]</strong>



To change the slider column count at different responsive breakpoints, add the desired value as small="1" medium="2" large="3". Defaults are 1, 2, 3 respectively:

<strong>[faircom_fibre_packages slider="true" small="1" medium="2" large="3"]</strong>',

			'new_lines' => 'wpautop',

			'esc_html' => 0,

		),

		array (

			'key' => 'field_59deec9820fc8',

			'label' => 'Search widget',

			'name' => '',

			'type' => 'message',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'message' => 'To create a search widget that runs a search and jumps to the map:



<strong>[faircom_fibre_search_field]</strong>',

			'new_lines' => 'wpautop',

			'esc_html' => 0,

		),

		array (

			'key' => 'field_5a12d536a90fd',

			'label' => 'Debit terms page',

			'name' => 'debit_terms_url',

			'type' => 'file',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'return_format' => 'url',

			'library' => 'all',

			'min_size' => '',

			'max_size' => '',

			'mime_types' => '',

		),

		array (

			'key' => 'field_5a12d551a90fe',

			'label' => 'Terms and conditions page',

			'name' => 'terms_and_conditions_url',

			'type' => 'file',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'return_format' => 'url',

			'library' => 'all',

			'min_size' => '',

			'max_size' => '',

			'mime_types' => '',

		),

		array (

			'key' => 'field_5a16bd9a4a701',

			'label' => 'Success page',

			'name' => 'success_page',

			'type' => 'page_link',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'post_type' => array (

				0 => 'page',

			),

			'taxonomy' => array (

			),

			'allow_null' => 0,

			'allow_archives' => 1,

			'multiple' => 0,

		),

	),

	'location' => array (

		array (

			array (

				'param' => 'options_page',

				'operator' => '==',

				'value' => 'fibre-map-general-settings',

			),

		),

	),

	'menu_order' => 0,

	'position' => 'normal',

	'style' => 'default',

	'label_placement' => 'top',

	'instruction_placement' => 'label',

	'hide_on_screen' => '',

	'active' => 1,

	'description' => '',

));



acf_add_local_field_group(array (

	'key' => 'group_59aa6d0501a39',

	'title' => 'Provider details',

	'fields' => array (

		array (

			'key' => 'field_59dcc1164ff9a',

			'label' => 'Provider logo',

			'name' => 'provider_logo',

			'type' => 'image',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'return_format' => 'url',

			'preview_size' => 'thumbnail',

			'library' => 'all',

			'min_width' => '',

			'min_height' => '',

			'min_size' => '',

			'max_width' => '',

			'max_height' => '',

			'max_size' => '',

			'mime_types' => '',

		),

		array (

			'key' => 'field_59bbf6056ed2b',

			'label' => 'KML files (coverage map)',

			'name' => 'kml_files',

			'type' => 'repeater',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => array (

				array (

					array (

						'field' => 'field_59f591e069674',

						'operator' => '!=',

						'value' => '1',

					),

				),

			),

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'collapsed' => '',

			'min' => 0,

			'max' => 0,

			'layout' => 'table',

			'button_label' => 'Add KML file',

			'sub_fields' => array (

				array (

					'key' => 'field_59bbf61c6ed2c',

					'label' => 'KML file',

					'name' => 'kml_file',

					'type' => 'file',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'return_format' => 'url',

					'library' => 'all',

					'min_size' => '',

					'max_size' => '',

					'mime_types' => '',

				),

			),

		),

		array (

			'key' => 'field_59f591e069674',

			'label' => 'Openserve API',

			'name' => 'openserve_api',

			'type' => 'true_false',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'message' => '',

			'default_value' => 0,

			'ui' => 1,

			'ui_on_text' => '',

			'ui_off_text' => '',

		),

		array (

			'key' => 'field_5aa64b406e6f8',

			'label' => 'Frogfoot API',

			'name' => 'frogfoot_api',

			'type' => 'true_false',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'message' => '',

			'default_value' => 0,

			'ui' => 1,

			'ui_on_text' => '',

			'ui_off_text' => '',

		),

		array (

			'key' => 'field_5acf1fabe9113',

			'label' => 'Wireless Provider',

			'name' => 'wireless_provider',

			'type' => 'true_false',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'message' => '',

			'default_value' => 0,

			'ui' => 1,

			'ui_on_text' => '',

			'ui_off_text' => '',

		),

		array (

			'key' => 'field_5a018212554ab',

			'label' => 'Map Markers',

			'name' => 'map_markers',

			'type' => 'repeater',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'collapsed' => 'field_5a01822d554ac',

			'min' => 0,

			'max' => 0,

			'layout' => 'block',

			'button_label' => 'Add marker',

			'sub_fields' => array (

				array (

					'key' => 'field_5a01822d554ac',

					'label' => 'Marker location',

					'name' => 'marker_location',

					'type' => 'google_map',

					'instructions' => '',

					'required' => 1,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'center_lat' => '-33.9434753',

					'center_lng' => '18.4541519',

					'zoom' => 11,

					'height' => 150,

				),

				array (

					'key' => 'field_5a0189f9f6953',

					'label' => 'Marker Title',

					'name' => 'marker_title',

					'type' => 'text',

					'instructions' => '',

					'required' => 1,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => '',

					'append' => '',

					'maxlength' => '',

				),

				array (

					'key' => 'field_5a0b4802da4cf',

					'label' => 'Building name',

					'name' => 'building_name',

					'type' => 'text',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => '',

					'append' => '',

					'maxlength' => '',

				),

				array (

					'key' => 'field_5a3124c282e21',

					'label' => 'Show on map',

					'name' => 'show_on_map',

					'type' => 'true_false',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'message' => '',

					'default_value' => 1,

					'ui' => 1,

					'ui_on_text' => '',

					'ui_off_text' => '',

				),

				array (

					'key' => 'field_5a31241c19c1c',

					'label' => 'Fibre Package Discount',

					'name' => 'fibre_package_discount',

					'type' => 'repeater',

					'instructions' => 'Enter the unique ID of the package to be discounted.',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'collapsed' => '',

					'min' => 0,

					'max' => 0,

					'layout' => 'block',

					'button_label' => 'Add discount',

					'sub_fields' => array (

						array (

							'key' => 'field_5a31243d19c1d',

							'label' => 'Package ID',

							'name' => 'package_id',

							'type' => 'text',

							'instructions' => '',

							'required' => 1,

							'conditional_logic' => 0,

							'wrapper' => array (

								'width' => '',

								'class' => '',

								'id' => '',

							),

							'default_value' => '',

							'placeholder' => '',

							'prepend' => '',

							'append' => '',

							'maxlength' => '',

						),

						array (

							'key' => 'field_5a31244f19c1e',

							'label' => 'Discount value',

							'name' => 'discount_value',

							'type' => 'number',

							'instructions' => 'Enter the amount to be deducted from the package total.',

							'required' => 1,

							'conditional_logic' => 0,

							'wrapper' => array (

								'width' => '',

								'class' => '',

								'id' => '',

							),

							'default_value' => 0,

							'placeholder' => '',

							'prepend' => 'R',

							'append' => '',

							'min' => '',

							'max' => '',

							'step' => '',

						),

					),

				),

				array (

					'key' => 'field_5a312213f039a',

					'label' => 'Addon packages',

					'name' => 'addon_packages',

					'type' => 'repeater',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'collapsed' => '',

					'min' => 0,

					'max' => 0,

					'layout' => 'block',

					'button_label' => 'Add package',

					'sub_fields' => array (

						array (

							'key' => 'field_5a31235bf039b',

							'label' => 'Package Name',

							'name' => 'package_name',

							'type' => 'text',

							'instructions' => '',

							'required' => 1,

							'conditional_logic' => 0,

							'wrapper' => array (

								'width' => '',

								'class' => '',

								'id' => '',

							),

							'default_value' => '',

							'placeholder' => '',

							'prepend' => '',

							'append' => '',

							'maxlength' => '',

						),

						array (

							'key' => 'field_5a312387f039c',

							'label' => 'Package price',

							'name' => 'package_price',

							'type' => 'number',

							'instructions' => '',

							'required' => 1,

							'conditional_logic' => 0,

							'wrapper' => array (

								'width' => '',

								'class' => '',

								'id' => '',

							),

							'default_value' => '',

							'placeholder' => '',

							'prepend' => 'R',

							'append' => '',

							'min' => '',

							'max' => '',

							'step' => '',

						),

						array (

							'key' => 'field_5a3123b2f039d',

							'label' => 'Terms',

							'name' => 'terms',

							'type' => 'radio',

							'instructions' => '',

							'required' => 1,

							'conditional_logic' => 0,

							'wrapper' => array (

								'width' => '',

								'class' => '',

								'id' => '',

							),

							'choices' => array (

								'monthly' => 'Monthly',

								'once-off' => 'Once-off',

							),

							'allow_null' => 1,

							'other_choice' => 0,

							'save_other_choice' => 0,

							'default_value' => 'monthly',

							'layout' => 'vertical',

							'return_format' => 'value',

						),

					),

				),

			),

		),

	),

	'location' => array (

		array (

			array (

				'param' => 'post_type',

				'operator' => '==',

				'value' => 'provider',

			),

		),

	),

	'menu_order' => 0,

	'position' => 'normal',

	'style' => 'default',

	'label_placement' => 'top',

	'instruction_placement' => 'label',

	'hide_on_screen' => '',

	'active' => 1,

	'description' => '',

));



acf_add_local_field_group(array (

	'key' => 'group_59ddc0602bb23',

	'title' => 'Router options',

	'fields' => array (

		array (

			'key' => 'field_59b8f6fe44fbd',

			'label' => 'Installation fee',

			'name' => 'installation_fee',

			'type' => 'number',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => '',

			'placeholder' => '',

			'prepend' => 'R',

			'append' => '',

			'min' => '',

			'max' => '',

			'step' => '0.01',

		),

		array (

			'key' => 'field_59b8f6fe46fbd',

			'label' => 'Installation monthly fee',

			'name' => 'installation_monthly_fee',

			'type' => 'number',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => '',

			'placeholder' => '',

			'prepend' => 'R',

			'append' => '',

			'min' => '',

			'max' => '',

			'step' => '0.01',

		),

		array (

			'key' => 'field_59fac8fbf87e5',

			'label' => 'Low-speed Router options < 100mbps',

			'name' => 'low_speed_router_options',

			'type' => 'repeater',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'collapsed' => '',

			'min' => 0,

			'max' => 0,

			'layout' => 'table',

			'button_label' => 'Add router',

			'sub_fields' => array (

				array (

					'key' => 'field_59facb81f87e6',

					'label' => 'Once off router fee',

					'name' => 'once_off_router_fee',

					'type' => 'number',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => 'R',

					'append' => '',

					'min' => 0,

					'max' => '',

					'step' => '0.01',

				),

				array (

					'key' => 'field_59facbcbf87e7',

					'label' => 'Monthly router fee',

					'name' => 'monthly_router_fee',

					'type' => 'number',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => 'R',

					'append' => '',

					'min' => 0,

					'max' => '',

					'step' => '0.01',

				),

				array (

					'key' => 'field_59facd65f87e8',

					'label' => 'Number of months',

					'name' => 'number_of_months',

					'type' => 'number',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => '',

					'append' => '',

					'min' => 0,

					'max' => '',

					'step' => '',

				),

			),

		),

		array (

			'key' => 'field_59fae6453f8e6',

			'label' => 'High-speed Router options > 100mbps (copy)',

			'name' => 'high_speed_router_options',

			'type' => 'repeater',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'collapsed' => '',

			'min' => 0,

			'max' => 0,

			'layout' => 'table',

			'button_label' => 'Add router',

			'sub_fields' => array (

				array (

					'key' => 'field_59fae6453f8e7',

					'label' => 'Once off router fee',

					'name' => 'once_off_router_fee',

					'type' => 'number',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => 'R',

					'append' => '',

					'min' => 0,

					'max' => '',

					'step' => '0.01',

				),

				array (

					'key' => 'field_59fae6453f8e8',

					'label' => 'Monthly router fee',

					'name' => 'monthly_router_fee',

					'type' => 'number',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => 'R',

					'append' => '',

					'min' => 0,

					'max' => '',

					'step' => '0.01',

				),

				array (

					'key' => 'field_59fae6453f8e9',

					'label' => 'Number of months',

					'name' => 'number_of_months',

					'type' => 'number',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => '',

					'append' => '',

					'min' => 0,

					'max' => '',

					'step' => '',

				),

			),

		),

	),

	'location' => array (

		array (

			array (

				'param' => 'post_type',

				'operator' => '==',

				'value' => 'provider',

			),

		),

	),

	'menu_order' => 1,

	'position' => 'normal',

	'style' => 'default',

	'label_placement' => 'top',

	'instruction_placement' => 'label',

	'hide_on_screen' => '',

	'active' => 1,

	'description' => '',

));



acf_add_local_field_group(array (

	'key' => 'group_59dcc946a2845',

	'title' => 'Fiber Packages (home)',

	'fields' => array (

		array (

			'key' => 'field_59aa6d6043a0e',

			'label' => 'Fibre Packages',

			'name' => 'fibre_package',

			'type' => 'repeater',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'collapsed' => '',

			'min' => 0,

			'max' => 0,

			'layout' => 'row',

			'button_label' => 'Add package',

			'sub_fields' => array (

				array (

					'key' => 'field_59aa6d9643a0f',

					'label' => 'Title',

					'name' => 'title',

					'type' => 'text',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => '',

					'append' => '',

					'maxlength' => '',

				),

				array (

					'key' => 'field_59b694fe29476',

					'label' => 'Line speed',

					'name' => 'line_speed',

					'type' => 'text',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => '',

					'append' => '',

					'maxlength' => '',

				),

				array (

					'key' => 'field_59fae7a5e366c',

					'label' => 'Router requirements',

					'name' => 'router_requirements',

					'type' => 'select',

					'instructions' => '',

					'required' => 1,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'choices' => array (

						'low' => 'Low-speed < 100mbps',

						'high' => 'High-speed > 100mbps',

					),

					'default_value' => array (

						0 => 'low',

					),

					'allow_null' => 0,

					'multiple' => 0,

					'ui' => 0,

					'ajax' => 0,

					'return_format' => 'value',

					'placeholder' => '',

				),

				array (

					'key' => 'field_59b65e66a933e',

					'label' => 'ID',

					'name' => 'package_id',

					'type' => 'unique_id',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

				),

				array (

					'key' => 'field_59aa6da743a10',

					'label' => 'Price',

					'name' => 'price',

					'type' => 'number',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => 'R',

					'append' => '',

					'min' => '',

					'max' => '',

					'step' => '0.01',

				),

				array (

					'key' => 'field_59aa6de743a11',

					'label' => 'Features',

					'name' => 'package_feature',

					'type' => 'repeater',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'collapsed' => '',

					'min' => 0,

					'max' => 0,

					'layout' => 'table',

					'button_label' => 'Add feature',

					'sub_fields' => array (

						array (

							'key' => 'field_59aa6e1d43a12',

							'label' => 'Feature',

							'name' => 'feature',

							'type' => 'text',

							'instructions' => '',

							'required' => 0,

							'conditional_logic' => 0,

							'wrapper' => array (

								'width' => '',

								'class' => '',

								'id' => '',

							),

							'default_value' => '',

							'placeholder' => '',

							'prepend' => '',

							'append' => '',

							'maxlength' => '',

						),

					),

				),

			),

		),

	),

	'location' => array (

		array (

			array (

				'param' => 'post_type',

				'operator' => '==',

				'value' => 'provider',

			),

		),

	),

	'menu_order' => 2,

	'position' => 'normal',

	'style' => 'default',

	'label_placement' => 'top',

	'instruction_placement' => 'label',

	'hide_on_screen' => '',

	'active' => 1,

	'description' => '',

));



acf_add_local_field_group(array (

	'key' => 'group_59b8fb7b29146',

	'title' => 'Form settings',

	'fields' => array (

		array (

			'key' => 'field_59ad7d7faab52',

			'label' => 'Enquiry email address',

			'name' => 'enquiry_email_address',

			'type' => 'email',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => '',

			'placeholder' => '',

			'prepend' => '',

			'append' => '',

		),

		array (

			'key' => 'field_59ba58589b0fa',

			'label' => 'Email logo',

			'name' => 'email_logo',

			'type' => 'image',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'return_format' => 'url',

			'preview_size' => 'thumbnail',

			'library' => 'all',

			'min_width' => '',

			'min_height' => '',

			'min_size' => '',

			'max_width' => '',

			'max_height' => '',

			'max_size' => '',

			'mime_types' => '',

		),

		array (

			'key' => 'field_5a8ec95239d42',

			'label' => 'Referral',

			'name' => 'referral',

			'type' => 'repeater',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'collapsed' => '',

			'min' => 0,

			'max' => 0,

			'layout' => 'table',

			'button_label' => '',

			'sub_fields' => array (

				array (

					'key' => 'field_5a8ec96639d43',

					'label' => 'Option',

					'name' => 'option',

					'type' => 'text',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => '',

					'append' => '',

					'maxlength' => '',

				),

			),

		),

	),

	'location' => array (

		array (

			array (

				'param' => 'options_page',

				'operator' => '==',

				'value' => 'fibre-map-general-settings',

			),

		),

	),

	'menu_order' => 2,

	'position' => 'normal',

	'style' => 'default',

	'label_placement' => 'top',

	'instruction_placement' => 'label',

	'hide_on_screen' => '',

	'active' => 1,

	'description' => '',

));



acf_add_local_field_group(array (

	'key' => 'group_59df4c59cf3e3',

	'title' => 'Fibre Packages (Commercial)',

	'fields' => array (

		array (

			'key' => 'field_59dccdfee1414',

			'label' => 'Fibre Packages',

			'name' => 'fibre_package_commercial',

			'type' => 'repeater',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'collapsed' => '',

			'min' => 0,

			'max' => 0,

			'layout' => 'row',

			'button_label' => 'Add package',

			'sub_fields' => array (

				array (

					'key' => 'field_59dccdfee1415',

					'label' => 'Title',

					'name' => 'title',

					'type' => 'text',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => '',

					'append' => '',

					'maxlength' => '',

				),

				array (

					'key' => 'field_59dccdfee1416',

					'label' => 'Line speed',

					'name' => 'line_speed',

					'type' => 'text',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => '',

					'append' => '',

					'maxlength' => '',

				),

				array (

					'key' => 'field_59fae92aa07ce',

					'label' => 'Router requirements',

					'name' => 'router_requirements',

					'type' => 'select',

					'instructions' => '',

					'required' => 1,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'choices' => array (

						'low' => 'Low-speed < 100mbps',

						'high' => 'High-speed > 100mbps',

					),

					'default_value' => array (

						0 => 'low',

					),

					'allow_null' => 0,

					'multiple' => 0,

					'ui' => 0,

					'ajax' => 0,

					'return_format' => 'value',

					'placeholder' => '',

				),

				array (

					'key' => 'field_59dccdfee1417',

					'label' => 'ID',

					'name' => 'package_id',

					'type' => 'unique_id',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

				),

				array (

					'key' => 'field_59dccdfee1418',

					'label' => 'Price',

					'name' => 'price',

					'type' => 'number',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'default_value' => '',

					'placeholder' => '',

					'prepend' => 'R',

					'append' => '',

					'min' => 0,

					'max' => '',

					'step' => '0.01',

				),

				array (

					'key' => 'field_59dccdfee1419',

					'label' => 'Features',

					'name' => 'package_feature',

					'type' => 'repeater',

					'instructions' => '',

					'required' => 0,

					'conditional_logic' => 0,

					'wrapper' => array (

						'width' => '',

						'class' => '',

						'id' => '',

					),

					'collapsed' => '',

					'min' => 0,

					'max' => 0,

					'layout' => 'table',

					'button_label' => 'Add feature',

					'sub_fields' => array (

						array (

							'key' => 'field_59dccdfee141a',

							'label' => 'Feature',

							'name' => 'feature',

							'type' => 'text',

							'instructions' => '',

							'required' => 0,

							'conditional_logic' => 0,

							'wrapper' => array (

								'width' => '',

								'class' => '',

								'id' => '',

							),

							'default_value' => '',

							'placeholder' => '',

							'prepend' => '',

							'append' => '',

							'maxlength' => '',

						),

					),

				),

			),

		),

	),

	'location' => array (

		array (

			array (

				'param' => 'post_type',

				'operator' => '==',

				'value' => 'provider',

			),

		),

	),

	'menu_order' => 3,

	'position' => 'normal',

	'style' => 'default',

	'label_placement' => 'top',

	'instruction_placement' => 'label',

	'hide_on_screen' => '',

	'active' => 1,

	'description' => '',

));



acf_add_local_field_group(array (

	'key' => 'group_59ae5979038ec',

	'title' => 'Map settings',

	'fields' => array (

		array (

			'key' => 'field_5a02bf4bffb91',

			'label' => 'Google Maps API Key',

			'name' => 'google_maps_api_key',

			'type' => 'text',

			'instructions' => '',

			'required' => 1,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => 'AIzaSyDoK0j77LxrMkc8xtLWj2Sa1mWqbHEi6X0',

			'placeholder' => '',

			'prepend' => '',

			'append' => '',

			'maxlength' => '',

		),

		array (

			'key' => 'field_59ac451af053c',

			'label' => 'Map height',

			'name' => 'map_height',

			'type' => 'text',

			'instructions' => 'Enter height in px or vh units, eg. 500px',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => '500px',

			'placeholder' => '',

			'prepend' => '',

			'append' => '',

			'maxlength' => '',

		),

		array (

			'key' => 'field_59ae5988b9746',

			'label' => 'Fill colour',

			'name' => 'fill_color',

			'type' => 'color_picker',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => '#C64F9B',

		),

		array (

			'key' => 'field_59ae5ba9b9749',

			'label' => 'Fill opacity',

			'name' => 'fill_opacity',

			'type' => 'select',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'choices' => array (

				1 => '1',

				'0.9' => '0.9',

				'0.8' => '0.8',

				'0.7' => '0.7',

				'0.6' => '0.6',

				'0.5' => '0.5',

				'0.4' => '0.4',

				'0.3' => '0.3',

				'0.2' => '0.2',

				'0.1' => '0.1',

			),

			'default_value' => array (

				0 => '0.3',

			),

			'allow_null' => 0,

			'multiple' => 0,

			'ui' => 0,

			'ajax' => 0,

			'return_format' => 'value',

			'placeholder' => '',

		),

		array (

			'key' => 'field_59ae5bc1b974a',

			'label' => 'Stroke weight',

			'name' => 'stroke_weight',

			'type' => 'select',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'choices' => array (

				3 => '3',

				'2.5' => '2.5',

				2 => '2',

				'1.5' => '1.5',

				1 => '1',

				'0.5' => '0.5',

			),

			'default_value' => array (

				0 => 1,

			),

			'allow_null' => 0,

			'multiple' => 0,

			'ui' => 0,

			'ajax' => 0,

			'return_format' => 'value',

			'placeholder' => '',

		),

		array (

			'key' => 'field_59ae5b11b9747',

			'label' => 'Stroke colour',

			'name' => 'stroke_color',

			'type' => 'color_picker',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => '#C64F9B',

		),

		array (

			'key' => 'field_59ae5b4ab9748',

			'label' => 'Stroke opacity',

			'name' => 'stroke_opacity',

			'type' => 'select',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'choices' => array (

				1 => '1',

				'0.9' => '0.9',

				'0.8' => '0.8',

				'0.7' => '0.7',

				'0.6' => '0.6',

				'0.5' => '0.5',

				'0.4' => '0.4',

				'0.3' => '0.3',

				'0.2' => '0.2',

				'0.1' => '0.1',

			),

			'default_value' => array (

				0 => '0.5',

			),

			'allow_null' => 0,

			'multiple' => 0,

			'ui' => 0,

			'ajax' => 0,

			'return_format' => 'value',

			'placeholder' => '',

		),

		array (

			'key' => 'field_59ae43874112c',

			'label' => 'Provider button',

			'name' => 'provider_button',

			'type' => 'text',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => 'Order now',

			'placeholder' => '',

			'prepend' => '',

			'append' => '',

			'maxlength' => '',

		),

		array (

			'key' => 'field_59e5d76f4c244',

			'label' => 'Static provider',

			'name' => 'static_provider',

			'type' => 'post_object',

			'instructions' => 'Set this to include a static provider in the map search results (eg Internect). This provider will be visible, yet greyed out and disabled when the user searches in an area where this provider is not present.',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'post_type' => array (

				0 => 'provider',

			),

			'taxonomy' => array (

			),

			'allow_null' => 0,

			'multiple' => 0,

			'return_format' => 'id',

			'ui' => 1,

		),

		array (

			'key' => 'field_5a3238eb229d5',

			'label' => 'Show static provider when unavailable',

			'name' => 'show_static_provider_when_unavailable',

			'type' => 'true_false',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'message' => '',

			'default_value' => 1,

			'ui' => 1,

			'ui_on_text' => '',

			'ui_off_text' => '',

		),

		array (

			'key' => 'field_59dcf4263d701',

			'label' => 'No coverage button',

			'name' => 'no_coverage_button',

			'type' => 'text',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => 'Order now',

			'placeholder' => '',

			'prepend' => '',

			'append' => '',

			'maxlength' => '',

		),

		array (

			'key' => 'field_59adaa51fcf6f',

			'label' => 'Coverage available message',

			'name' => 'coverage_message',

			'type' => 'wysiwyg',

			'instructions' => 'Message to display when there is fibre coverage in a selected location.',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => 'Congrats! there is fibre coverage in your area. Choose a provider to continue.',

			'tabs' => 'all',

			'toolbar' => 'full',

			'media_upload' => 0,

			'delay' => 0,

		),

		array (

			'key' => 'field_59ada9c9fcf6e',

			'label' => 'No coverage message',

			'name' => 'no_coverage_message',

			'type' => 'wysiwyg',

			'instructions' => 'Message to display when there is no fibre coverage in a selected location.',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => 'Sorry, there does not appear to be coverage in your area yet. Click here to enquire and get notified when there is coverage in your area.',

			'tabs' => 'all',

			'toolbar' => 'full',

			'media_upload' => 0,

			'delay' => 0,

		),

		array (

			'key' => 'field_5aa68250b101c',

			'label' => 'Coming soon message',

			'name' => 'planned_coverage_message',

			'type' => 'wysiwyg',

			'instructions' => 'Message to display when fibre coverage will soon be available in a selected location.',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => 'Good news! Fibre coverage is coming to your area soon. Enquire now and get notified as soon as fibre is in your area.',

			'tabs' => 'all',

			'toolbar' => 'full',

			'media_upload' => 1,

			'delay' => 0,

		),

		array (

			'key' => 'field_5aa68271b101d',

			'label' => 'Coming soon button',

			'name' => 'planned_coverage_button',

			'type' => 'text',

			'instructions' => '',

			'required' => 0,

			'conditional_logic' => 0,

			'wrapper' => array (

				'width' => '',

				'class' => '',

				'id' => '',

			),

			'default_value' => 'Enquire now',

			'placeholder' => '',

			'prepend' => '',

			'append' => '',

			'maxlength' => '',

		),

	),

	'location' => array (

		array (

			array (

				'param' => 'options_page',

				'operator' => '==',

				'value' => 'fibre-map-general-settings',

			),

		),

	),

	'menu_order' => 3,

	'position' => 'normal',

	'style' => 'default',

	'label_placement' => 'top',

	'instruction_placement' => 'label',

	'hide_on_screen' => '',

	'active' => 1,

	'description' => '',

));



endif;*/

