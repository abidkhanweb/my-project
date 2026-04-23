<?php
// Include your database connection file
include 'database.php'; // Update with your actual database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input data
    $name = filter_var(trim($_POST['name']), FILTER_SANITIZE_STRING);
    $mobile = filter_var(trim($_POST['mobile']), FILTER_SANITIZE_STRING);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $tracker_code = filter_var(trim($_POST['tracker_code']), FILTER_SANITIZE_STRING);
    $gclid = filter_var(trim($_POST['gclid']), FILTER_SANITIZE_STRING);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }
    
    // Validate mobile number (optional, adjust as needed)
    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        die("Invalid mobile number format");
    }
    
    // Insert data into the database
    $query = "INSERT INTO 	entries (name, mobile, email, tracker_code, gclid) VALUES (?, ?, ?, ?, ?)";
    
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("sssss", $name, $mobile, $email, $tracker_code, $gclid);
        if ($stmt->execute()) {
            echo "Data submitted successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error: " . $conn->error;
    }
    
    // Close database connection
    $conn->close();
}
?>
