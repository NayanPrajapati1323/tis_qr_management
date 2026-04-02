
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login OTP Verification</title>
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            padding: 0;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border: 2px solid #ddd; /* Light border color */
            overflow: hidden;
        }
        .header, .footer {
            background: #f1f1f1; /* Light gray for header & footer */
            color: #333;
            font-size: 20px;
            font-weight: bold;
            padding: 15px;
            text-align: center;
        }
        .content {
            padding: 20px;
            text-align: left;
        }
        h2 {
            color: #333;
            font-size: 22px;
            margin: 20px 0 10px;
            text-align: center;
        }
        p {
            font-size: 16px;
            color: #333;
            margin: 10px 0;
        }
        .otp {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            background: #f8f8f8;
            padding: 15px 30px;
            display: block;
            text-align: center;
            border-radius: 5px;
            margin: 15px auto;
            width: fit-content;
            border: 2px solid #ddd; /* Light border around OTP */
        }
        .footer {
            font-size: 14px;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">Login OTP Verification</div>

        <div class="content">
            <h2>Your One-Time Password (OTP)</h2>
            <p>Dear Consumer,</p>
            <p>We have sent an OTP for login verification. Please use the One-Time Password (OTP) below to complete the process:</p>
            
            <p class="otp">{{ $otp }}</p>
            
            <p>This OTP is valid for the next <strong>10 minutes</strong>. For your security, do not share this code with anyone.</p>
            <p>Thank you,<br><strong>CSRDIGI</strong></p>
        </div>

        <!-- Footer -->
        <div class="footer">
            This is an automated email. Please do not reply directly to this message.
        </div>
    </div>
</body>
</html>
