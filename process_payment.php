<?php
// Database configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'srms';

// Connect to MySQL database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input
    $fullname = $conn->real_escape_string(trim($_POST['fullname']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $phone = $conn->real_escape_string(trim($_POST['phone']));
    $payment_method = $conn->real_escape_string($_POST['payment_method']);
    $notes = $conn->real_escape_string(trim($_POST['notes']));
    
    // Course details (would normally come from database)
    $course_name = "Advanced Web Development";
    $course_price = 199.00;
    $transaction_id = uniqid('TXN', true);
    $payment_status = ($payment_method === 'qr_code') ? 'pending' : 'completed';
    
    // Insert enrollment into database
    $sql = "INSERT INTO enrollments (
        fullname, 
        email, 
        phone, 
        course_name, 
        course_price, 
        payment_method, 
        transaction_id, 
        payment_status, 
        notes, 
        created_at
    ) VALUES (
        '$fullname', 
        '$email', 
        '$phone', 
        '$course_name', 
        $course_price, 
        '$payment_method', 
        '$transaction_id', 
        '$payment_status', 
        '$notes', 
        NOW()
    )";
    
    if ($conn->query($sql) {
        // Send confirmation email (simplified example)
        $to = $email;
        $subject = "Course Enrollment Confirmation";
        $message = "Dear $fullname,\n\n";
        $message .= "Thank you for enrolling in $course_name!\n";
        $message .= "Transaction ID: $transaction_id\n";
        $message .= "Amount Paid: \$$course_price\n";
        $message .= "Payment Method: " . ucfirst(str_replace('_', ' ', $payment_method)) . "\n\n";
        
        if ($payment_method === 'qr_code') {
            $message .= "Please complete your payment by scanning the QR code we provided.\n";
            $message .= "You'll receive course access details once payment is confirmed.\n";
        } else {
            $message .= "Your payment has been processed successfully.\n";
            $message .= "Course access details will be sent separately.\n";
        }
        
        $headers = "From: enrollments@yourdomain.com";
        
        // In production, use a proper mailer library
        mail($to, $subject, $message, $headers);
        
        // Redirect to thank you page
        header("Location: thank_you.php?txn_id=$transaction_id");
        exit;
    } else {
        die("Error: " . $sql . "<br>" . $conn->error);
    }
}

$conn->close();
?>