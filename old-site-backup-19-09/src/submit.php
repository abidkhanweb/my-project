<?php
if (!empty($_POST)) {
    error_reporting(E_ALL);

    // Include database connection
    include "../config/database.php";

    // Initialize current date
    $current_date = date("y-m-d H:i:s");

    // Connect to the database
    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

    if (!$conn) {
        die("Failed to connect to MySQL: " . mysqli_connect_error());
    }

    // Sanitize input to prevent SQL injection
    $name = isset($_POST["name"]) ? htmlspecialchars($_POST["name"]) : '';
    $country_code = '91';
    $email = isset($_POST["email"]) ? htmlspecialchars($_POST["email"]) : '';
    $phone = isset($_POST["mobile"]) ? htmlspecialchars($_POST["mobile"]) : '';
    $utm_source = isset($_POST["utm_source"]) ? htmlspecialchars($_POST["utm_source"]) : '';
    $utm_medium = isset($_POST["utm_medium"]) ? htmlspecialchars($_POST["utm_medium"]) : '';
    $utm_campaign = isset($_POST["utm_campaign"]) ? htmlspecialchars($_POST["utm_campaign"]) : '';
    
    // Check if mandatory fields are filled (optional)
    if (empty($name) || empty($email) || empty($phone)) {
        $res = ["status" => "0", "message" => "Name, email, and phone are required."];
        echo json_encode($res);
        exit;
    }

    // Insert the sanitized data into the database
    try {
        $stmt = $conn->prepare(
            "INSERT INTO `entries` (`name`, `email`, `country_code`, `phone`, `utm_source`, `utm_medium`, `utm_campaign`, `create_date`) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        $stmt->bind_param(
            "ssssssss",
            $name,
            $email,
            $country_code,
            $phone,
            $utm_source,
            $utm_medium,
            $utm_campaign,
            $current_date
        );
        
        $result = $stmt->execute();

        if ($result) {
            $res = ["status" => "1", "message" => "Form submitted successfully"];
            echo json_encode($res);
        } else {
            $res = ["status" => "0", "message" => "Database insertion failed"];
            echo json_encode($res);
        }

        $stmt->close();
    } catch (Exception $e) {
        $res = ["status" => "0", "message" => $e->getMessage()];
        echo json_encode($res);
    }

    // Close the database connection
    mysqli_close($conn);
    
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
            //[
            //    'Attribute'=> 'Trackercode',
            //    'Value'=> $tracker_code
            //],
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
    // echo $response;
}
?>
