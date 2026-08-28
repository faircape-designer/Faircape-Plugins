<?php




add_action( 'wp_ajax_faircom_enquiry', 'faircom_enquiry' );
add_action( 'wp_ajax_nopriv_faircom_enquiry', 'faircom_enquiry' );
function faircom_enquiry(){
  //check_ajax_referer( 'fibre_nonce', 'security' );
  $data = array();
  parse_str($_POST['data'], $data);
      faircom_submission_email($data);
      hubspot_post($data);
  echo 'true';
  die();
}



function hubspot_post($data){

  if($data['disable_cookie'] == 1){
    $hubspotutk    = ''; //grab the cookie from the visitors browser.
  }
  else{
    $hubspotutk    = $_COOKIE['hubspotutk']; //grab the cookie from the visitors browser.
  }
  $ip_addr         = $_SERVER['REMOTE_ADDR']; //IP address too.
  $hs_context      = array(
      'hutk' => $hubspotutk,
      'ipAddress' => $ip_addr,
      'pageUrl' => $data['form_url'],
      //'pageUrl' => 'https://faircom.co.za/faircom-affordable-high-speed-fibre-internet-order-form',
      'pageName' => 'Fibre enquiry form'
  );
  $hs_context_json = json_encode($hs_context);

  if($data['provider_id']){
    $exclude = array(
    //  'billing_street',
      'bank',
      'branch_code',
      'debit_terms',
      'account_number',
      'payment_method',
      'account_holder',
      'wp_http_referer',
      '_wp_http_referer',
      'fibre_nonce_field',
      'provider_id',
      'show_specials',
      'survey_opt_in',
      'survey_specials_condition',
      'terms_and_conditions',
      'Latlng',
      'latlng',
      'account_type',
      'form_url',
      'extra',
    );

    $filtered_array = [];
    foreach ($data as $key => $value) {
      if(!in_array($key, $exclude)):
        if($key == 'first_name'){
          $filtered_array['firstname'] = $value;
        }
        elseif($key == 'last_name'){
            $filtered_array['lastname'] = $value;
        }
        elseif($key == 'email_address'){
          $filtered_array['email'] = $value;
        }
        elseif($key == 'telephone_number'){
          $filtered_array['phone'] = $value;
        }
        elseif($key == 'cellphone_number'){
          $filtered_array['mobilephone'] = $value;
        }
        elseif($key == 'street_address'){
          $filtered_array['address'] = $value;
        }
        elseif($key == 'referred_by'){
          $filtered_array['referral_building_manager'] = $value;
        }
        elseif($key == 'package'){
          $filtered_array['line_speed'] = $value;
        }
        elseif($key == 'addon_packages'){
          $filtered_array['add_on_packages'] = $value;
        }
        elseif($key == 'billing_street'){
          $filtered_array['billing_street_address'] = $value;
        }
        elseif($key == 'router_option'){
          $filtered_array['router_options'] = $value;
        }
        elseif($key == 'contract_options'){
          $filtered_array['contract_options'] = $value;
        }
        elseif($key == 'homeowner_or_tenant'){
          $filtered_array['homeowner_or_tenant'] = $value;
        }
        elseif($key == 'free_ups_option'){
          $filtered_array['free_ups_option'] = $value;
        }
        elseif($key == 'need_fibre_router'){
          $filtered_array['fibre_router'] = $value;
        }
        elseif($key == 'provider_name'){
          $filtered_array['fibre_provider'] = $value;
        }
        elseif($key == 'home_or_business'){
          $filtered_array[$key] = ucfirst($value);
        }
        else{
          $filtered_array[$key] = $value;
        }
      endif;
    }
    $str_post = http_build_query($filtered_array) . "\n";
 	  $str_post = preg_replace('/%5B[0-9]+%5D/simU', '%5B%5D', $str_post);
    $str_post .= "&hs_context=" . urlencode($hs_context_json);


    //test
    //$endpoint = 'https://forms.hubspot.com/uploads/form/v2/4318850/0e2e0118-5917-41dc-9b4d-ed721026ce31';
    //production
    $endpoint = 'https://forms.hubspot.com/uploads/form/v2/4318850/27231ae2-59d4-4ea3-8804-19b62708f6e7';
  }
  else{
    $str_post = "coverage=" . urlencode($data['coverage'])
    . "&planned_coverage_area=" . urlencode($data['planned_coverage_area'])
    . "&future_providers=" . urlencode($data['future_providers'])
    . "&unit_number=" . urlencode($data['unit_number'])
    . "&building=" . urlencode($data['building'])
    . "&address=" . urlencode($data['street_address'])
    . "&location=" . urlencode($data['location'])
    . "&referral=" . urlencode($data['referral'])
    . "&referral_building_manager=" . urlencode($data['referred_by'])
    . "&referral_other=" . urlencode($data['referral_other'])
    . "&firstname=" . urlencode($data['firstname'])
    . "&lastname=" . urlencode($data['lastname'])
    . "&id_number=" . urlencode($data['id_number'])
    . "&email=" . urlencode($data['emailddress'])
    . "&phone=" . urlencode($data['phone'])
    . "&mobilephone=" . urlencode($data['mobilephone'])
    . "&hs_context=" . urlencode($hs_context_json);

    $endpoint = 'https://forms.hubspot.com/uploads/form/v2/4318850/80eb7134-ec62-4d6f-a5ac-ca0178f1a3bb';
  }

  $ch = curl_init();
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $str_post);
  curl_setopt($ch, CURLOPT_URL, $endpoint);
  curl_setopt($ch, CURLOPT_HTTPHEADER, array(
      'Content-Type: application/x-www-form-urlencoded'
  ));
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $response    = curl_exec($ch); //Log the response from HubSpot as needed.
  $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE); //Log the response status code
  curl_close($ch);


}


//Application received
function faircom_submission_email($data) {
	
  // Include TCPDF library
  require_once(dirname(__FILE__) . '/../tcpdf/tcpdf.php');

  // Create a PDF instance
  $pdf = new TCPDF();

  $notification_email = get_field('enquiry_email_address', 'option');
  $admin_email = get_option('admin_email');

  if ($notification_email !== '') {
    $to = $notification_email;
  } else {
    $to = $admin_email;
  }

  $data_output = '';

  $ignore = array('form_url', '_wp_http_referer', 'business_telephone', 'fibre_nonce_field', 'provider_id', 'latlng', 'package_id', 'full_signup', 'disable_cookie');
	
	$debit_order = "<b>Authority and electronic mandate payment instruction</b><br /><br />
	<table style=\"width: 100%\">
	<tr>
	<td>Given by (name of account holder)</td>
	<td>" . $data['first_name'] . " " . $data['last_name'] . "</td>
	</tr>
	<tr>
	<td>Physical address</td>
	<td>" . $data['street_address'] . "</td>
	</tr>
	<tr>
	<td>Bank</td>
	<td>" . $data['bank'] . "</td>
	</tr>
	<tr>
	<td>Branch code</td>
	<td>" . $data['branch_code'] . "</td>
	</tr>
	<tr>
	<td>Account Number</td>
	<td>" . $data['account_number'] . "</td>
	</tr>
	<tr>
	<td>Type of Account</td>
	<td>" . $data['account_type'] . "</td>
	</tr>
	<tr>
	<td>Amount</td>
	<td>" . $data['package'] . "</td>
	</tr>
	<tr>
	<td>Date</td>
	<td>" . $data['submission_timestamp'] . "</td>
	</tr>
	<tr>
	<td>Contact Number</td>
	<td>" . $data['telephone_number'] . "</td>
	</tr>
	<tr>
	<td>To (name of beneficiary)</td>
	<td>Faircape Communications CC t/a Faircom</td>
	</tr>
	<tr>
	<td>Physical address</td>
	<td>5th Floor, The Terraces, 25 Protea Road, Claremont</td>
	</tr>
	<tr>
	<td>Bank statement reference</td>
	<td>FAIRCOM</td>
	</tr>
	</table>
	
	<p>I hereby authorise Faircape Communications CC t/a Faircom to debit my account in advance on the 1st or 5th of each month with the total amount payable on my monthly account.</p>
	
	<p>Abbreviated Shortname to be used: FAIRCOM</p>
	
	<p>Contract Reference Number: ____________ (\"Agreement\")</p>
	
	<p>I hereby authorise Netcash (Pty) Ltd to issue and deliver payment instructions to your banker for collection against my above-mentioned account at my above-mentioned bank on condition that the sum of such payment instructions will not differ from my obligations as agreed to in the Agreement. The individual payment instructions so authorised must be issued and delivered on the date when the obligation in terms of the Agreement is due and the amount of each individual payment instruction may not differ as agreed to in terms of the Agreement. The payment instructions so authorised to be issued must carry reference to the Agreement and/or the Contract Reference Number, included in the said payment instructions, and must be provided to identify the specific contract. The said Agreement and/or Contract Reference Number should be added to this form before the issuing of any payment instruction and communicated directly after having been completed.</p>
	
	<p>I agree that the first payment instruction will be issued and delivered on a date in accordance with the Agreement and thereafter regularly on the 1st of each month. If however, the date of the payment instruction falls on a non-processing day (weekend or public holiday) I agree that the payment instruction may be debited against my account on the following business day. Subsequent payment instructions will continue to be delivered in terms of this authority until the obligations in terms of the Agreement have been paid or until this authority is cancelled by me by giving you notice in writing in accordance with the Agreement.</p>
	
	<b>MANDATE</b>
	<p>I acknowledge that all payment instructions issued by you will be treated by my above mentioned bank as if the instructions had been issued by me personally.</p>
	
	<b>CANCELLATION</b>
	<p>I agree that although this authority and mandate may be cancelled by me, such cancellation will not cancel the Agreement. I also understand that I cannot reclaim amounts, which have been withdrawn from my account (paid) in terms of this authority and mandate if such amounts were legally owing to you.</p>
	
	<b>ASSIGNMENT</b>
	<p>I acknowledge that this authority may be ceded or assigned to a third party if the Agreement is also ceded or assigned to that third party.</p>
	
	<b>Electronic signature</b><br /><br />
	<table style=\"width: 100%\">
	<tr>
	<td>Process initiated:</td>
	<td>" . $data['submission_timestamp'] . " via Device IP address " . $data['submission_ip'] . "</td>
	</tr>
	<tr>
	<td>Identified by:</td>
	<td>" . $data['first_name'] . " " . $data['last_name'] . " - " . $data['email_address'] . "</td>
	</tr>
	<tr>
	<td>Mandate accepted:</td>
	<td>" . $data['payment_method'] . " - " . $data['submission_timestamp'] . "</td>
	</tr>
	<tr>
	<td>Mandate authorised:</td>
	<td>" . $data['emt_terms'] . " - " . $data['submission_timestamp'] . "</td>
	</tr>
  
	</table>";

  $id_file = "";
  $bank_file = "";
  $address_file = "";

  foreach ($data as $key => $value) {
    if (!in_array($key, $ignore)){

      //$key = strip_tags($key);
      $key = filter_var($key, FILTER_SANITIZE_STRING);
      //$value = strip_tags($value);
      $value = filter_var($value, FILTER_SANITIZE_STRING);

      if($key == 'coverage'){
        $data_output .= '<h3>Location</h3><table>';
      }
      if($key == 'provider_name'){
        $data_output .= '<h3>Package Details</h3><table>';
      }
      if($key == 'first_name'){
        $data_output .= '<h3>Personal Details</h3>';
      }
      if($key == 'billing_street'){
        $data_output .= '<h3>Billing Address</h3>';
      }
      if($key == 'account_holder'){
        $data_output .= '<h3>Payment Details</h3>';
      }
      if($key == 'payment_method'){
        $data_output .= '<h3>Accepted terms and conditions</h3>';
      }

      if ($key == 'need_fibre_router') {
        $data_output .= '<strong>Need fibre router:</strong> <span>' . ($value === 'yes' ? 'Yes' : 'No') . '</span><br/>';
      }
      elseif ($key == 'poram_terms') {
        $data_output .= '<strong>I agree to the Privately Owned Router Acknowledgement mandate:</strong> <span>' . ($value === 'yes' ? 'Yes' : 'No') . '</span><br/>';
      }
      else {
        $formatted_key = ucwords($key);
        $formatted_key = str_replace('_', ' ', $formatted_key);
        $data_output .= '<strong>'.$formatted_key.': </strong><span>' . $value . '</span><br/>';
      }

      if($key == 'terms_and_conditions'){
        $data_output .= '';
      }

    }
  }


  $email_logo = get_field('email_logo', 'option');

  $subject = 'New enquiry received';
  $headers = array('Content-Type: text/html; charset=UTF-8');

  if($email_logo){
    $message .= '<table align="center" bgcolor="#EEF1F5" border="0" cellpadding="30" cellspacing="0" width="600" style="text-align:center"><tr><td>';
    $message .= "<img src=".$email_logo." style='margin-top:10px;width:140px;'>";
    $message .= "</td></tr></table>";
  }
  $message .= "<p>There has been a new enquiry on ".site_url()."</p>";
  $message .= $data_output . '<br /><br />' . $debit_order;
	
  // Set document information
  $pdf->SetCreator(PDF_CREATOR);
  $pdf->SetAuthor('Faircom');
  $pdf->SetTitle('Enquiry PDF: ' . date());
  $pdf->SetSubject('Enquiry Details');
  $pdf->SetKeywords('Enquiry, Details, PDF');

  // Add a page
  $pdf->AddPage();

  // Set font
  $pdf->SetFont('helvetica', '', 12);
	
  // Add content to the PDF (same as $message)
  $pdf->writeHTML($debit_order, true, false, true, false, '');

  // Save the PDF to a temporary file
  $pdfFilePath = sys_get_temp_dir() . '/enquiry_pdf_' . uniqid() . '.pdf';
  $pdf->Output($pdfFilePath, 'F');

  // Attach the PDF to the email
  $attachments = array($pdfFilePath);

  // Send the email with attachment
  wp_mail($to, $subject, $message, $headers, $attachments);

  // Clean up: delete the temporary PDF file
  unlink($pdfFilePath);
  //die();

}