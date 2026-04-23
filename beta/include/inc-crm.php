<?php

      /* Totality Integrations */

	$curl = curl_init();
	$first_name = $fname;
	$middle_name = "";
	$last_name = $lname;
	$mobile = $phone;
	$email = $email;
	$c_code = $c_code;
	$note = ""; 
	$tracker_code = isset($_POST["tracker_code"])?$_POST["tracker_code"]:"";
	$lead_secondary_status = "New";
	$note = $siteurl;	
	$lead_source_detail = "";	
	
	
	$project = "Aaradhya Avaan";
    $accesstoken = "652fd916efda386ffc7a770c";
    $accessapikey = "167e2199db63417b57800f2e48d5eacf";
	$gclid = isset($_POST["gclid"])?$_POST["gclid"]:"";

    $lead_secondary_status = "New";
    $note = "Lead received via website";
    $medium = "Google";
    $lead_source = "Media Online";
    $lead_secondary_source = "Website";
    $lead_tertiary_source = "Microsite";
    $lead_source_detail = "";
    $policycode = "P652fe4c8cc994";


	$post_fields = [
		"LeadDetails"=> [
			[
				"Attribute"=> "FirstName",
				"Value"=> $first_name
			],
			[
				"Attribute"=> "LastName",
				"Value"=> $last_name
			],
			[
				"Attribute"=> "LeadStatusSecondary",
				"Value"=> "New"
			],
			[
				"Attribute"=> "Mobile",
				"Value"=> $mobile
			],
			[
				"Attribute"=> "Email",
				"Value"=> $email
			],
			[
				"Attribute"=> "policycode",
				"Value"=> $policycode
			],
			[
				"Attribute"=> "countrycode",
				"Value"=> $c_code
			]
		],
		"ProjectDetails"=> [
			[
				"Attribute"=> "Project",
				"Value"=> $project
			],
			[
				"Attribute"=> "LeadSource",
				"Value"=> $lead_source
			],
			[
				"Attribute"=> "LeadSecondarySource",
				"Value"=> $lead_secondary_source
			],
			[
				"Attribute"=> "LeadTertiarySource",
				"Value"=> $lead_tertiary_source
			],
			[
				"Attribute"=> "Notes",
				"Value"=> $note
			],
			[
				"Attribute"=> "Trackercode",
				"Value"=> $tracker_code
			],
			[
				"Attribute"=> "gclid",
				"Value"=> $gclid
			]
		]
	];

    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://realtyx.totalityre.com/api/leadsapi.php?accesstoken='.$accesstoken.'&accessapikey='.$accessapikey,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>json_encode($post_fields),
        CURLOPT_HTTPHEADER => array(
          'Content-Type: application/json'
        ),
      ));
	  
    $response = curl_exec($curl);
    curl_close($curl);

	/* Generate Third Party API Logs */
	generatelogs("thirdpartyapi", $post_fields, $localpath);
	generatelogs("thirdpartyapi", $response, $localpath);
	 
    //SFDC Integration    
    
    $curl = curl_init();
    
    //$url = 'https://webto.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8&oid=00D5j000004lSjg&retURL=http%3A%2F%2Fgoogle.com&first_name='.urlencode($fname).'&last_name='.urlencode($lname).'&email='.urlencode($email).'&phone=%2b91'.urlencode($phone).'&00N5j00000JJxjQ=MICL%20Group&00N5j00000JJxjX=Aaradhya%20Avaan&00N5j00000JJxiT=&00N5j00000JJxiY=&00N5j00000JJxiU=&00N5j00000JJxj4=&00N5j00000JJxiq=true&00N5j00000JJxjY='.urlencode($utm_source).'&00N5j00000JJxjZ='.urlencode($utm_sub_source).'&00N5j00000JJxjV='.urlencode($utm_medium).'&00N5j00000JJxjN='.urlencode($utm_campaign).'&00N5j00000JJxjL='.urlencode($utm_ad_group).'&00N5j00000JJxjM=&00N5j00000JJxjS=&00N5j00000JJxja=&00N5j00000JJxjW=&00N5j00000JJxjR=&00N5j00000JJxjT=&00N5j00000JJxjU=&00N5j00000JJxjO='.urlencode($utm_channel).'&00N5j00000JJxjJ=La%20Residence%20Digital&00N5j00000JJxjP=&00N5j00000JUZsk=&00N5j00000JUZsa=';
    $url = 'https://webto.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8&oid=00D5j000004lSjg&retURL=http%3A%2F%2Fgoogle.com&first_name='.urlencode($name).'&email='.urlencode($email).'&phone=%2b91'.urlencode($phone).'&00N5j00000JJxjQ=MICL%20Group&00N5j00000JJxjX=Aaradhya%20Avaan&00N5j00000JJxiT=&00N5j00000JJxiY=&00N5j00000JJxiU=&00N5j00000JJxj4=&00N5j00000JJxiq=true&00N5j00000JJxjY='.urlencode($utm_source).'&00N5j00000JJxjZ='.'&00N5j00000JJxjV='.urlencode($utm_medium).'&00N5j00000JJxjN='.urlencode($utm_campaign).'&00N5j00000JJxjL='.'&00N5j00000JJxjM=&00N5j00000JJxjS=&00N5j00000JJxja=&00N5j00000JJxjW=&00N5j00000JJxjR=&00N5j00000JJxjT=&00N5j00000JJxjU=&00N5j00000JJxjO='.'&00N5j00000JJxjJ=La%20Residence%20Digital&00N5j00000JJxjP=&00N5j00000JUZsk=&00N5j00000JUZsa=';
    curl_setopt_array($curl, array(
      CURLOPT_URL => $url,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_HTTPHEADER => array(
        'Cookie: BrowserId=rNFMNkBVEe-AeAk_8oXT0Q'
      ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);

	/* Generate Third Party API Logs */
	generatelogs("thirdpartyapi", $post_fields, $localpath);
	generatelogs("thirdpartyapi", $response, $localpath);
?>