<?php
include_once("../inc-global.php");


$countryCodes = array( "af" => "+93", "al" => "+355", "dz" => "+213", "ad" => "+376", "ao" => "+244", "ag" => "+1-268", "ar" => "+54", "am" => "+374", "au" => "+61", "at" => "+43", "az" => "+994", "bs" => "+1-242", "bh" => "+973", "bd" => "+880", "bb" => "+1-246", "by" => "+375", "be" => "+32", "bz" => "+501", "bj" => "+229", "bt" => "+975", "bo" => "+591", "ba" => "+387", "bw" => "+267", "br" => "+55", "bn" => "+673", "bg" => "+359", "bf" => "+226", "bi" => "+257", "cv" => "+238", "kh" => "+855", "cm" => "+237", "ca" => "+1", "cf" => "+236", "td" => "+235", "cl" => "+56", "cn" => "+86", "co" => "+57", "km" => "+269", "cg" => "+242", "cr" => "+506", "hr" => "+385", "cu" => "+53", "cy" => "+357", "cz" => "+420", "cd" => "+243", "dk" => "+45", "dj" => "+253", "dm" => "+1-767", "do" => "+1-809", "ec" => "+593", "eg" => "+20", "sv" => "+503", "gq" => "+240", "er" => "+291", "ee" => "+372", "sz" => "+268", "et" => "+251", "fj" => "+679", "ax" => "+358", "fr" => "+33", "ga" => "+241", "gm" => "+220", "ge" => "+995", "de" => "+49", "gh" => "+233", "gr" => "+30", "gd" => "+1-473", "gt" => "+502", "gn" => "+224", "gw" => "+245", "gy" => "+592", "ht" => "+509", "hn" => "+504", "hu" => "+36", "is" => "+354", "in" => "+91", "id" => "+62", "ir" => "+98", "iq" => "+964", "ie" => "+353", "il" => "+972", "it" => "+39", "jm" => "+1-876", "jp" => "+81", "jo" => "+962", "kz" => "+7", "ke" => "+254", "ki" => "+686", "kp" => "+850", "kr" => "+82", "xk" => "+383", "kw" => "+965", "kg" => "+996", "la" => "+856", "lv" => "+371", "lb" => "+961", "ls" => "+266", "lr" => "+231", "ly" => "+218", "li" => "+423", "lt" => "+370", "lu" => "+352", "mg" => "+261", "mw" => "+265", "my" => "+60", "mv" => "+960", "ml" => "+223", "mt" => "+356", "mh" => "+692", "mr" => "+222", "mu" => "+230", "mx" => "+52", "fm" => "+691", "md" => "+373", "mc" => "+377", "mn" => "+976", "me" => "+382", "ma" => "+212", "mz" => "+258", "mm" => "+95", "na" => "+264", "nr" => "+674", "np" => "+977", "nl" => "+31", "nz" => "+64", "ni" => "+505", "ne" => "+227", "ng" => "+234", "mk" => "+389", "no" => "+47", "om" => "+968", "pk" => "+92", "pw" => "+680", "pa" => "+507", "pg" => "+675", "py" => "+595", "pe" => "+51", "ph" => "+63", "pl" => "+48", "pt" => "+351", "qa" => "+974", "ro" => "+40", "ru" => "+7", "rw" => "+250", "kn" => "+1-869", "lc" => "+1-758", "vc" => "+1-784", "ws" => "+685", "sm" => "+378", "st" => "+239", "sa" => "+966", "sn" => "+221", "rs" => "+381", "sc" => "+248", "sl" => "+232", "sg" => "+65", "sk" => "+421", "si" => "+386", "sb" => "+677", "so" => "+252", "za" => "+27", "ss" => "+211", "es" => "+34", "lk" => "+94", "sd" => "+249", "sr" => "+597", "se" => "+46", "ch" => "+41", "sy" => "+963", "tw" => "+886", "tj" => "+992", "tz" => "+255", "th" => "+66", "tg" => "+228", "tk" => "+690", "to" => "+676", "tt" => "+1-868", "tn" => "+216", "tr" => "+90", "ug" => "+256", "ua" => "+380", "ae" => "+971", "gb" => "+44", "us" => "+1", "uy" => "+598", "uz" => "+998", "vu" => "+678", "va" => "+379", "ve" => "+58", "vn" => "+84", "ye" => "+967", "zm" => "+260", "zw" => "+263" );

if (isset($_POST) && !empty($_POST) && $_POST['contact'] == "" && $_POST['site_url'] == $url) {

	require $utm;
	require $browserfunction;

	$fname = (isset($_POST['fname'])) ? mysqli_real_escape_string($connection, $_POST['fname']) : '';
	$lname = (isset($_POST['lname'])) ? mysqli_real_escape_string($connection, $_POST['lname']) : '';
	$email = (isset($_POST['email'])) ? mysqli_real_escape_string($connection, $_POST['email']) : '';
// 	$cc = (isset($_POST['cc'])) ? mysqli_real_escape_string($connection, $_POST['cc']) : '';
	
	
	$phone = (isset($_POST['phone'])) ? mysqli_real_escape_string($connection, str_replace(" ", "", $_POST['phone'])) : '';
	$phone_full = (isset($_POST['phone_full'])) ? mysqli_real_escape_string($connection, str_replace(" ", "", $_POST['phone_full'])) : '';
	$message = (isset($_POST['message'])) ? mysqli_real_escape_string($connection, $_POST['message']) : '';
	$formtype = (isset($_POST['formtype'])) ? mysqli_real_escape_string($connection, $_POST['formtype']) : '';
	$random_val = (isset($_POST['random_val'])) ? mysqli_real_escape_string($connection, $_POST['random_val']) : '';
	$name = $fname . ' ' . $lname;
	// $countryCodes = str_replace(" ", "", $phone);
	$mobilenum = str_replace(" ", "", $phone);
	$country_code = (isset($_POST['country_code'])) ? mysqli_real_escape_string($connection, $_POST['country_code']) : '';
	$c_code = $countryCodes[$country_code];
// 	$cc = "+91";
// 	$fullmobile = '+'."". $cc . $phone;
$cc = $_REQUEST['cc'];
// $fullmobile = '+91'.$phone;
$fullmobile = urlencode('+91' . $phone); 


	
	$phone_full = $c_code.$phone;
	
	/* Generate Logs */
	$leadslogs = $_POST;	
	// echo $phone_full;
	// echo $c_code;
	// print_r($leadslogs);
	// exit;

	$leadslogs['utm_source'] = $utm_source;
	$leadslogs['utm_medium'] = $utm_medium;
	$leadslogs['utm_campaign'] = $utm_campaign;
	$leadslogs['utm_content'] = $utm_content;
	$leadslogs['utm_term'] = $utm_term;
	$leadslogs['utm_isource'] = $utm_isource;
	$leadslogs['utm_imedium'] = $utm_imedium;
	$leadslogs['utm_icampaign'] = $utm_icampaign;
	$leadslogs['utm_icontent'] = $utm_icontent;
	$leadslogs['utm_iterm'] = $utm_iterm;
	$leadslogs['utm_initial_referrer'] = $utm_initial_referrer;
	$leadslogs['utm_last_referrer'] = $utm_last_referrer;
	$leadslogs['utm_landing_page'] = $utm_landing_page;
	$leadslogs['utm_visits'] = $utm_visits;
	$leadslogs['browser_name'] = $browser_name;
	$leadslogs['browser_version'] = $browser_version;
	$leadslogs['browser_platform'] = $browser_platform;
	$leadslogs['ip_address'] = $ip_address;
	$leadslogs['utm_placement'] = $utm_placement;
	$leadslogs['gclid'] = $gclid;
	$leadslogs['utm_subsource'] = $utm_subsource;
	$leadslogs['utm_channel'] = $utm_channel;
	$leadslogs['utm_ad_group'] = $utm_ad_group;
	$leadslogs['utm_ad'] = $utm_ad;
	
	
	 $UTM_Source = $_COOKIE['UTM_Source'];
        $UTM_Medium = $_COOKIE['UTM_Medium'];
        $UTM_Campaign = $_COOKIE['UTM_Campaign'];
        $UTM_Term = $_COOKIE['UTM_Term'];
        $UTM_Ad_Group = $_COOKIE['UTM_Ad_Group'];
        $UTM_Placement = $_COOKIE['UTM_Placement'];
        $UTM_Device = $_COOKIE['UTM_Device'];
        $UTM_GCLID = $_COOKIE['gclid'];
        $UTM_Ad = $_COOKIE['UTM_Ad'];
        $UTM_Location = $_COOKIE['UTM_Location'];
        $UTM_Subsource = $_COOKIE['UTM_Subsource'];
        $UTM_Channel = $_COOKIE['UTM_Channel'];
        $UTM_Content = $_COOKIE['UTM_Content'];
        $campaign_code = $_COOKIE['campaign_code'];
        $utm_source = $_COOKIE['utm_source'];
        
        
        

	generatelogs("leads", $leadslogs, $localpath);

	// print_r($_REQUEST);exit;
	//Validation begins
	$errorStatus = 0;
	$errmsg = '';
	if ($name == "") {
		$errorStatus = 1;
		$errmsg .= 'Full Name is required.';
	} else if (!preg_match("/^[A-Za-z\-'., ]+$/", $name)) {
		$errorStatus = 1;
		$errmsg .= 'Enter a valid Name. Only Alphabets accepted. ';
	}

	/*If site accepts Only India phone Number phone*/
	// if ($phone == "") {
	// 	$errorStatus = 1;
	// 	$errmsg .= 'Mobile Number is required. ';
	// } else if (!ctype_digit($phone)) {
	// 	$errorStatus = 1;
	// 	$errmsg .= 'Mobile Number should be numberic. ';
	// } else if (strlen($phone) != 10) {
	// 	$errorStatus = 1;
	// 	$errmsg .= 'Mobile Number should contain 10 digits. ';
	// } else if (!preg_match("/^[0]?[6789]\d{9}$/", $phone)) {
	// 	$errorStatus = 1;
	// 	$errmsg .= 'Provide proper mobile number. ';
	// }
	/*Duplicate entry check on mobile number start*/
	/*/else {
			$mSql = "SELECT * FROM contact WHERE phone = '".$phone."' and utm_source like '".$utm_source."' and date(created_at) = CURDATE()";
			$result = $connection->query($mSql);
			$fech = $result->fetch_assoc();
			if (count($fech) > 0) {
				$errorStatus = 1;
				$errmsg .= "Mobile Number Alredy Available";
			}
		}/*/
	/*Duplicate entry check on mobile number end*/
	if ($email == "") {
		$errorStatus = 1;
		$errmsg .= 'Email Address is required.';
	} else if (!preg_match("/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/", $email)) {
		$errorStatus = 1;
		$errmsg .= 'Enter a valid Email Address.';
	}

	if ($errorStatus == 0) {
	    
	    
	    // google sheet
	
		$postFields = "entry.449648499=" . $name;
		$postFields .= "&entry.1379833540=" . $email;
		$postFields .= "&entry.758332158=" . $fullmobile;
		$postFields .= "&entry.1693361781=" . $formtype;


		$postFields .= '&entry.1830911442=' . $UTM_Campaign;
		$postFields .= '&entry.939490048=' . $UTM_Source;
		$postFields .= '&entry.729166844=' . $UTM_Term;
		$postFields .= '&entry.1549783753=' . $UTM_Placement;
// 		$postFields .= '&entry.839903606=' . $utm_isource;
		$postFields .= '&entry.2003337495=' . $UTM_Device;
		$postFields .= '&entry.1851394513=' . $UTM_Ad;
		
		

		$postFields .= '&entry.399907321=' . $UTM_Medium;
		$postFields .= '&entry.1966964226=' . $utm_icampaign;
		$postFields .= '&entry.2132069230=' . $ip_address;
		$postFields .= '&entry.1966964226=' . $gclid;

		$ch3 = curl_init();
		curl_setopt($ch3, CURLOPT_URL, "https://docs.google.com/forms/u/0/d/e/1FAIpQLSfmWnIgh8_s6pcumwpo9AJ6wuIxGKLkDW36TT2p5ypxI8tMqg/formResponse");
		curl_setopt($ch3, CURLOPT_POST, 1);
		curl_setopt($ch3, CURLOPT_POSTFIELDS, $postFields);
		curl_setopt($ch3, CURLOPT_HEADER, 0);
		curl_setopt($ch3, CURLOPT_RETURNTRANSFER, true);
		$result3 = curl_exec($ch3);
		
		
		//prduction sfdc 
		//Production SFDC Integration------------

             //Production SFDC Integration------------

        if ($UTM_Source == '' || $UTM_Source == null) {
            $UTM_Source = 'Project_Website';
        }
        if ($UTM_Subsource == '' || $UTM_Subsource == null) {
            $UTM_Subsource = 'Project_Website';
        }
        if ($UTM_Campaign == '' || $UTM_Campaign == null) {
            $UTM_Campaign = 'Project_Website';
        }

        $sfdc_input = "oid=00D5j000004lSjg";
        $sfdc_input .= "&retURL=" . urlencode('');
        $sfdc_input .= "&first_name=" . urlencode($fname);
        $sfdc_input .= "&last_name=" . urlencode($lname);//require
        $sfdc_input .= "&email=" . urlencode($email);
        $sfdc_input .= "&phone=" . $fullmobile;

        $sfdc_input .= "&00N5j00000JJxjX=" . urlencode('Aaradhya Avaan');//utm project
        $sfdc_input .= "&00N5j00000JJxjQ=".urlencode('MICL Group');//utm developer
        $sfdc_input .= "&00N5j00000JJxjY=" . urlencode($UTM_Source); // utm source
        $sfdc_input .= "&00N5j00000JJxjZ=" . urlencode($UTM_Subsource); // utm subsource
        $sfdc_input .= "&00N5j00000JJxjV=" . urlencode($UTM_Medium); // utm medium
        $sfdc_input .= "&00N5j00000JJxjN=" . urlencode($UTM_Campaign); // utm_campaign
        $sfdc_input .= "&00N5j00000JJxjL=" . urlencode($UTM_Ad_Group); //UTM_Ad_Group
        $sfdc_input .= "&00N5j00000JJxjM=" . urlencode($UTM_Ad); //UTM_Ad
        $sfdc_input .= "&00N5j00000JJxja=" . urlencode($UTM_Term); //utm_term
        $sfdc_input .= "&00N5j00000JJxjW=" . urlencode($UTM_Placement); //UTM_Placement
        $sfdc_input .= "&00N5j00000JJxjR=" . urlencode($UTM_Device); //UTM_Device
        $sfdc_input .= "&00N5j00000JJxjT=" . urlencode($gclid); //utm GCLID
        $sfdc_input .= "&00N5j00000JJxjU=" . urlencode($UTM_Location); //UTM_Location
        $sfdc_input .= "&00N5j00000JJxiT="; //Area_sq_ft
        $sfdc_input .= "&00N5j00000JJxiY="; //Configuration
        $sfdc_input .= "&00N5j00000JJxiU="; //Budget
        $sfdc_input .= "&00N5j00000JJxj4="; //Passcode
        $sfdc_input .= "&00N5j00000JJxiq=true"; //Is Web leads
        $sfdc_input .= "&00N5j00000JJxjO=" . urlencode($UTM_Channel); //UTM_Channel
        $sfdc_input .= "&00N5j00000JJxjJ=" . urlencode('The Private Realm Digital'); //utm_Title
        $sfdc_input .= "&00N5j00000JJxjP=" . urlencode($UTM_Content); //UTM_Content
        $sfdc_input .= "&00N5j00000JJxjS=" . urlencode($source); //UTM Form Source


        $curl = curl_init();

        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => "https://webto.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => $sfdc_input,
                CURLOPT_HTTPHEADER => array(
                    "cache-control: no-cache",
                    "content-type: application/x-www-form-urlencoded"
                ),
            )
        );

        $response = curl_exec($curl);
//         var_dump($response);
// 		die;
		
		

		/* code for avoid lead duplication start */
		// $mSql = "SELECT * FROM leads WHERE phone = '" . $phone . "' and utm_source = '" . $utm_source . "' and date(created_at) = '" . date("Y-m-d") . "' and HOUR(created_at) = '" . date("H") . "'";
		// $result = $connection->query($mSql);
		// if ($result->num_rows > 0) {
		// 	$fech = $result->fetch_assoc();
		// 	if (count($fech) > 0) {
		// 		if ($mode != 'test') {
		// 			echo '<script>window.location="' . $thankyou . '?reg=success&type=leadalreadycaptured"</script>';
		// 		}
		// 	}
		// } else {

		/* code for avoid lead duplication end*/


		if (in_array($random_val, $a)) {
			$sql = "INSERT INTO leads (fname,lname,email,phone,formtype,message,random_val,utm_source,utm_medium,utm_campaign,utm_content,utm_term,utm_isource,utm_imedium,utm_icampaign,utm_icontent,utm_iterm,utm_initial_referrer,utm_last_referrer,utm_landing_page,utm_visits,browser_name,browser_version,browser_platform,ip_address,created_at)
				values('$fname','$lname','$email','$phone_full','$formtype','$message','$random_val','$utm_source','$utm_medium','$utm_campaign','$utm_content','$utm_term','$utm_isource','$utm_imedium','$utm_icampaign','$utm_icontent','$utm_iterm','$utm_initial_referrer','$utm_last_referrer','$utm_landing_page','$utm_visits','$browser_name','$browser_version','$browser_platform','$ip_address','$currentimestamp')";
		} else {
			$sql = "INSERT INTO junkleads (fname,lname,email,phone,formtype,message,random_val,utm_source,utm_medium,utm_campaign,utm_content,utm_term,utm_isource,utm_imedium,utm_icampaign,utm_icontent,utm_iterm,utm_initial_referrer,utm_last_referrer,utm_landing_page,utm_visits,browser_name,browser_version,browser_platform,ip_address,created_at)
				values('$fname','$lname','$email','$phone_full','$formtype','$message','$random_val','$utm_source','$utm_medium','$utm_campaign','$utm_content','$utm_term','$utm_isource','$utm_imedium','$utm_icampaign','$utm_icontent','$utm_iterm','$utm_initial_referrer','$utm_last_referrer','$utm_landing_page','$utm_visits','$browser_name','$browser_version','$browser_platform','$ip_address','$currentimestamp')";
		}

		// $sql = "INSERT INTO leads (fname,lname,email,phone,formtype,utm_source,utm_medium,utm_campaign,utm_content,utm_term,utm_isource,utm_imedium,utm_icampaign,utm_icontent,utm_iterm,utm_initial_referrer,utm_last_referrer,utm_landing_page,utm_visits,browser_name,browser_version,browser_platform,ip_address,created_at)
		// 	values('$fname','$lname','$email','$phone','$formtype','$utm_source','$utm_medium','$utm_campaign','$utm_content','$utm_term','$utm_isource','$utm_imedium','$utm_icampaign','$utm_icontent','$utm_iterm','$utm_initial_referrer','$utm_last_referrer','$utm_landing_page','$utm_visits','$browser_name','$browser_version','$browser_platform','$ip_address','$currentimestamp')";

		if ($connection->query($sql)) {

			/* Generate Success DB Logs */
			generatelogs("dbtransaction", $_POST, $localpath);
			require $crmleadsintegrate;

			$sendEmail = true;
			if ($sendEmail == true) {
				if ($mode != 'test') {
					echo '<script>window.location="' . $thankyou . '?reg=success&name=' . $name . '&phone=' . $phone . '&email=' . $email . '&formtype=' . $formtype . '"</script>';
				} else {
					require $leadsendmail;
					echo 'Success<br/><br/>'; /*Success Message*/
					echo $subject . '<br/><br/>'; /*Output Subject*/
					echo $body; /*Output Whole MailBody*/
				}
			} else {
				if ($mode != 'test') {
					echo '<script>window.location="' . $siteurl . '?reg=email-error"</script>';
				} else {
					require $leadsendmail;
					echo 'Email Fails<br/><br/>';
					echo $mail->ErrorInfo . '<br/><br/>';
					echo $subject . '<br/><br/>'; /*Output Subject*/
					echo $body; /*Output Whole MailBody*/
				}
			}
		} else {

			if ($mode != 'test') {
				echo '<script>window.location="' . $siteurl . '?reg=data-insertion-error"</script>';
			} else {
				echo 'Data fails to insert into DB<br/><br/>';
				echo $connection->error . "<br/><br/>";
				/*/echo $subject.'<br/><br/>'; /*Output Subject*/
				/*/echo $body; /*Output Whole MailBody*/
			}

			/* Generate Failed DB Logs */
			generatelogs("dbtransaction", $sql . "->" . $connection->error, $localpath);
		}

		/* code for avoid lead duplication comma */
		// }
		/* code for avoid lead duplication comma*/
	} else {
		if ($mode != 'test') {
			echo '<script>window.location="' . $siteurl . '?reg=validation-error"</script>';
		} else {
			// echo 'Validation fails<br/><br/>' . $errmsg;
			echo '<script>window.location="' . $siteurl . '?reg=' . $errmsg . '"</script>';
			/*/ echo $subject . '<br/><br/>'; /*Output Subject*/
			/*/ echo $body; /*Output Whole MailBody*/
		}
	}
} else {

	generatelogs("leads", "Attack: " . json_encode($_POST), $localpath);

	reportSpamAttach(json_encode($_POST));

	if ($mode != 'test') {
		echo '<script>window.location="' . $siteurl . '?reg=fail"</script>';
	} else {
		echo 'Fails totally<br/><br/>';
		/*/ echo $subject . '<br/><br/>'; /*Output Subject*/
		/*/ echo $body; /*Output Whole MailBody*/
	}
}
