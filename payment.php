<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Enrollment Payment</title>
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
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }
        
        .course-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        
        .payment-options {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .payment-method {
            flex: 1;
            min-width: 250px;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .payment-method:hover {
            border-color: #3498db;
            box-shadow: 0 0 10px rgba(52, 152, 219, 0.2);
        }
        
        .payment-method.selected {
            border-color: #3498db;
            background-color: #f0f8ff;
        }
        
        .payment-method h3 {
            margin-top: 0;
            color: #2c3e50;
        }
        
        .qr-code-container {
            text-align: center;
            margin: 20px 0;
        }
        
        .qr-code {
            width: 200px;
            height: 200px;
            margin: 0 auto;
            background-color: #fff;
            padding: 10px;
            border: 1px solid #ddd;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }
        
        button:hover {
            background-color: #2980b9;
        }
        
        .hidden {
            display: none;
        }
        
        .instructions {
            background: #e8f4f8;
            padding: 15px;
            border-left: 4px solid #3498db;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Course Enrollment Payment</h1>
        
        <div class="course-info">
            <h2>Advanced Web Development</h2>
            <p><strong>Duration:</strong> 12 weeks</p>
            <p><strong>Price:</strong> $199.00</p>
            <p><strong>Instructor:</strong> Jane Smith</p>
        </div>
        
        <form id="enrollmentForm" action="process_payment.php" method="POST">
            <h2>Student Information</h2>
            
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            
            <h2>Payment Method</h2>
            
            <div class="payment-options">
                <div class="payment-method" onclick="selectPaymentMethod('credit_card')">
                    <h3>Credit/Debit Card</h3>
                    <p>Pay securely with your Visa, Mastercard, or other cards</p>
                    <input type="radio" name="payment_method" value="credit_card" id="credit_card" checked class="hidden">
                </div>
                
                <div class="payment-method" onclick="selectPaymentMethod('qr_code')">
                    <h3>QR Code Payment</h3>
                    <p>Scan the QR code to pay via mobile banking</p>
                    <input type="radio" name="payment_method" value="qr_code" id="qr_code" class="hidden">
                </div>
            </div>
            
            <div id="creditCardDetails">
                <div class="form-group">
                    <label for="card_number">Card Number</label>
                    <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456">
                </div>
                
                <div class="form-group">
                    <label for="card_expiry">Expiry Date</label>
                    <input type="text" id="card_expiry" name="card_expiry" placeholder="MM/YY">
                </div>
                
                <div class="form-group">
                    <label for="card_cvv">CVV</label>
                    <input type="text" id="card_cvv" name="card_cvv" placeholder="123">
                </div>
            </div>
            
            <div id="qrCodeDetails" class="hidden">
                <div class="instructions">
                    <p>Please scan the QR code below using your mobile banking app to complete the payment.</p>
                    <p>After payment, you'll receive a confirmation email with course access details.</p>
                </div>
                
                <div class="qr-code-container">
                    <div class="qr-code">
                        <!-- QR Code will be generated here -->
                        <img src="generate_qr.php?amount=199&course=Advanced Web Development" alt="Payment QR Code">
                    </div>
                    <p>Amount: $199.00</p>
                </div>
            </div>
            
            <div class="form-group">
                <label for="notes">Additional Notes (Optional)</label>
                <textarea id="notes" name="notes" rows="3"></textarea>
            </div>
            
            <button type="submit" id="submitBtn">Complete Enrollment & Pay $199.00</button>
        </form>
    </div>

    <script>
        function selectPaymentMethod(method) {
            // Update radio button selection
            document.getElementById(method).checked = true;
            
            // Update UI for selected method
            const paymentMethods = document.querySelectorAll('.payment-method');
            paymentMethods.forEach(pm => pm.classList.remove('selected'));
            event.currentTarget.classList.add('selected');
            
            // Show/hide appropriate payment details
            if (method === 'credit_card') {
                document.getElementById('creditCardDetails').style.display = 'block';
                document.getElementById('qrCodeDetails').style.display = 'none';
                document.getElementById('submitBtn').textContent = 'Complete Enrollment & Pay $199.00';
            } else if (method === 'qr_code') {
                document.getElementById('creditCardDetails').style.display = 'none';
                document.getElementById('qrCodeDetails').style.display = 'block';
                document.getElementById('submitBtn').textContent = 'Complete Enrollment (Payment via QR Code)';
            }
        }
        
        // Initialize with credit card selected
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.payment-method').classList.add('selected');
        });
    </script>
</body>
</html>