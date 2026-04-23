<?php if (!empty($_POST)) {
    // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    include "../config/database.php";
    $privatekey = CAPTCHA_PRIVATE_KEY;
    
    $current_date = date("y-m-d H:i:s");
    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

    // Google Captcha
    function google_recaptch_validations( $g_response,$privatekey)
	{	
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
		curl_setopt($ch, CURLOPT_HEADER, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, [
			'secret' => $privatekey,
			'response' => $g_response,
		]);

		$resp = json_decode(curl_exec($ch));
		curl_close($ch);

		if ($resp->success) {
			return true;
		} else {
			return false;
		}
	}

    /*formanalytica starts*/
    function submit_lead_on_formanalytica($data)
    {        
        $url = "https://formanalytica.com/api/v1/user/business_user/submit_lead/";

        // Request headers
        $headers = array(
            'dmtpv-id:aaradhya_avaan_lp_reg_2023'
        );
        // Initialize cURL
        $ch = curl_init();

        // Set the cURL options
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        // Execute the cURL request
        $response = curl_exec($ch);
        // Check for errors
        if (curl_errno($ch)) {
            //$error = curl_error($ch);
            return false;
        }

        // Close cURL
        curl_close($ch);
        $response=json_decode($response,true);
        if ($response['id'] ) {
            return true;
        } else {
            return false;
        }
    }
    /*formanalytica ends*/

    if (isset($_POST["name"])) {
        $name = htmlspecialchars($_POST["name"]);
    }
    if (isset($_POST["country_code"])) {
        $country_code = htmlspecialchars($_POST["country_code"]);
    }
    if (isset($_POST["email"])) {
        $email = htmlspecialchars($_POST["email"]);
    }

    if (isset($_POST["mobile"])) {
        $phone = htmlspecialchars($_POST["mobile"]);
    }
    
    if (isset($_POST["tracker_code"])) {
        $tracker_code = htmlspecialchars($_POST["tracker_code"]);
    }
    
    if (isset($_POST["gclid"])) {
        $gclid = htmlspecialchars($_POST["gclid"]);
    }

    $utm_source = "";
    if (isset($_POST["utm_source"])) {
        $utm_source = htmlspecialchars($_POST["utm_source"]);
    }
    $utm_medium = "";
    if (isset($_POST["utm_medium"])) {
        $utm_medium = htmlspecialchars($_POST["utm_medium"]);
    }
    $utm_campaign = "";
    if (isset($_POST["utm_campaign"])) {
        $utm_campaign = htmlspecialchars($_POST["utm_campaign"]);
    }


    

    // Google captcha
    /*$g_response = $_POST['g_res'];
    if (!google_recaptch_validations( $g_response,$privatekey)) {
        $res = ["status" => "0"];
        echo json_encode($res);
    }
    else{*/
        /*formanalytica starts*/
        $formanalytica_data = [
            "first_name" => $name,
            "email" => $email,
            "phone" => $phone,
            "pin_code" => "",
            "country_code" => $country_code,
            "utm_source" => $utm_source,
            "utm_medium" => $utm_medium,
            "utm_campaign" => $utm_campaign,
        ];
        submit_lead_on_formanalytica($formanalytica_data);
        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
        } else {
            try {
                $stmt = $conn->prepare("INSERT INTO `entries` (`name`,`email`,`country_code`,`phone`,`pincode`,`utm_source`,`utm_medium`,`utm_campaign`,`create_date`)
            VALUES (?,?,?,?,?,?,?,?,?)");
                $stmt->bind_param(
                    "sssssssss",
                    $name,
                    $email,
                    $country_code,
                    $phone,
                    $pincode,
                    $utm_source,
                    $utm_medium,
                    $utm_campaign,
                    $current_date
                );

                $result = $stmt->execute();

                if ($result) {
                    $res = ["status" => "1"];
                    echo json_encode($res);
                } else {
                    $res = ["status" => "0"];
                    echo json_encode($res);
                }
            } catch (Exception $e) {
                echo "Message: " . $e->getMessage();
            }
        }
    /*}*/
    
    
    
        /* function for generating logs */
        $localpath = "https://aaradhyaavaan.com/";
	function generatelogs($filename, $message, $localpath){
		$filename = $localpath."logs/".$filename.".txt";
		$fp = fopen($filename, "a");//opens file in append mode
		fwrite($fp, "\n\nType : ".$filename);		
		fwrite($fp, "\nMessage : ".json_encode($message));
		fwrite($fp, "\nlogged at : ".date("Y-m-d H:i:s")."\n");
		fwrite($fp, "=======================================================");
		fclose($fp);  
	}
	
    $curl = curl_init();
    $project = "Aaradhya Avaan";
    $accesstoken = "652fd916efda386ffc7a770c";
    $accessapikey = "167e2199db63417b57800f2e48d5eacf";
    // $tracker_code = isset($_POST["tracker_code"]) ? $_POST["tracker_code"] : "";
    $lead_secondary_status = "New";
    $note = "Lead received via website";
    $medium = "Google";
    $lead_source = "Media Online";
    $lead_secondary_source = "Website";
    $lead_tertiary_source = "Microsite";
    $lead_source_detail = "";
    // $name = "place name variable";
    // $phone = "place mobile number variable";
    // $email = "place email variable";
    $policy = "P652fe4c8cc994";
    
    $post_fields =[
        'LeadDetails'=> [
            [
                'Attribute'=> 'FirstName',
                'Value'=> $name
            ],
            [
                'Attribute'=> 'MiddleName',
                'Value'=> ''
            ],
            [
                'Attribute'=> 'LastName',
                'Value'=> ''
            ],
            [
                'Attribute'=> 'LeadStatusSecondary',
                'Value'=> $lead_secondary_status
            ],
            [
                'Attribute'=> 'Mobile',
                'Value'=> $phone
            ],
            [
                'Attribute'=> 'WhatsAppnumber',
                'Value'=> 'No'
            ],
            [
                'Attribute'=> 'mobileverify',
                'Value'=> '0'
            ],
            [
                'Attribute'=> 'Email',
                'Value'=> $email
            ],
            [
                'Attribute'=> 'EmailType',
                'Value'=> 'Personal'
            ],
            [
                'Attribute'=> 'policycode',
                'Value'=> $policy
            ]
        ],
        'ProjectDetails'=> [
            [
                'Attribute'=> 'Project',
                'Value'=> $project
            ],
            [
                'Attribute'=> 'LeadSource',
                'Value'=> $lead_source
            ],
            [
                'Attribute'=> 'LeadSecondarySource',
                'Value'=> $lead_secondary_source
            ],
            [
                'Attribute'=> 'LeadTertiarySource',
                'Value'=> $lead_tertiary_source
            ],
            [
                'Attribute'=> 'SourceDetail',
                'Value'=> $lead_source_detail
            ],
            [
                'Attribute'=> 'Notes',
                'Value'=> $note
            ],
            [
                'Attribute'=> 'Trackercode',
                'Value'=> $tracker_code
            ],
            [
                'Attribute'=> 'Medium',
                'Value'=> $medium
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
    // error_reporting(1);
    // echo $response;
    
}
