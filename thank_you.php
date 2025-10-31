<?php
// Database configuration (same as above)
$db_host = 'localhost';
$db_username = 'your_username';
$db_password = 'your_password';
$db_name = 'course_enrollment';

// Connect to MySQL database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get transaction ID from URL
$transaction_id = isset($_GET['txn_id']) ? $conn->real_escape_string($_GET['txn_id']) : '';

// Fetch enrollment details
$enrollment = null;
if ($transaction_id) {
    $sql = "SELECT * FROM enrollments WHERE transaction_id = '$transaction_id'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $enrollment = $result->fetch_assoc();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Your Enrollment</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        h1 {
            color: #27ae60;
            margin-bottom: 20px;
        }
        
        .confirmation-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 30px 0;
            text-align: left;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 10px;
        }
        
        .detail-label {
            font-weight: 600;
            width: 150px;
        }
        
        .next-steps {
            margin-top: 30px;
            text-align: left;
        }
        
        .next-steps h3 {
            color: #2c3e50;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
        .next-steps ul {
            padding-left: 20px;
        }
        
        .next-steps li {
            margin-bottom: 10px;
        }
        
        .btn {
            display: inline-block;
            background-color: #3498db;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Thank You for Your Enrollment!</h1>
        <p>We've received your enrollment details and payment information.</p>
        
        <?php if ($enrollment): ?>
        <div class="confirmation-details">
            <h3>Enrollment Details</h3>
            <div class="detail-row">
                <div class="detail-label">Transaction ID:</div>
                <div><?php echo htmlspecialchars($enrollment['transaction_id']); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Course:</div>
                <div><?php echo htmlspecialchars($enrollment['course_name']); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Amount Paid:</div>
                <div>$<?php echo number_format($enrollment['course_price'], 2); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Payment Method:</div>
                <div><?php echo ucfirst(str_replace('_', ' ', $enrollment['payment_method'])); ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Payment Status:</div>
                <div><?php echo ucfirst($enrollment['payment_status']); ?></div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="next-steps">
            <h3>What Happens Next?</h3>
            <ul>
                <?php if ($enrollment && $enrollment['payment_method'] === 'qr_code' && $enrollment['payment_status'] === 'pending'): ?>
                <li>Please complete your payment by scanning the QR code from the previous page.</li>
                <li>Once we confirm your payment, we'll send you course access instructions.</li>
                <?php else: ?>
                <li>We're processing your enrollment and will send you course access instructions shortly.</li>
                <?php endif; ?>
                <li>Check your email (including spam folder) for our confirmation message.</li>
                <li>If you have any questions, please contact our support team.</li>
            </ul>
        </div>
        
        <a href="index.html" class="btn">Return to Homepage</a>
    </div>
</body>
</html>