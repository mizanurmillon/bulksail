<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Password Reset</title>
  <style>
    /* General Styles */
    body {
      font-family: 'Arial', sans-serif;
      background: linear-gradient(135deg, #f9f9f9, #eef2f7);
      margin: 0;
      padding: 0;
      color: #333;
    }

    .email-container {
      max-width: 600px;
      margin: 50px auto;
      background: #ffffff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
      border: 1px solid #e4e4e4;
    }

    /* Header Section */
    .header {
      background: linear-gradient(135deg, #00c6ff, #0072ff);
      color: #ffffff;
      text-align: center;
      padding: 30px;
    }

    .header h1 {
      font-size: 28px;
      margin: 0;
      font-weight: bold;
      letter-spacing: 1.2px;
    }

    .header span {
      font-size: 14px;
      opacity: 0.9;
    }

    /* Content Section */
    .content {
      padding: 20px 30px;
      text-align: center;
    }

    .content h2 {
      font-size: 22px;
      margin-bottom: 10px;
      color: #222;
      font-weight: 600;
    }

    .content p {
      font-size: 16px;
      line-height: 1.6;
      margin-bottom: 30px;
      color: #555;
    }

    .cta-button {
      background: linear-gradient(135deg, #00c6ff, #0072ff);
      color: #ffffff;
      text-decoration: none;
      padding: 14px 30px;
      border-radius: 50px;
      font-size: 16px;
      font-weight: bold;
      display: inline-block;
      transition: background 0.3s ease, transform 0.2s;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .cta-button:hover {
      transform: scale(1.05);
      background: linear-gradient(135deg, #0072ff, #00c6ff);
    }

    /* Footer Section */
    .footer {
      background: #f4f4f4;
      text-align: center;
      padding: 20px;
      font-size: 12px;
      color: #777;
      border-top: 1px solid #e4e4e4;
    }

    .footer a {
      color: #0072ff;
      text-decoration: none;
      font-weight: bold;
    }

    /* Responsive */
    @media (max-width: 600px) {
      .content p {
        font-size: 14px;
      }

      .cta-button {
        padding: 12px 20px;
        font-size: 14px;
      }
    }
  </style>
</head>
<body>
  <div class="email-container">
    <!-- Header -->
    <div class="header">
      <h1>Password Reset</h1>
      <span>Secure your account</span>
    </div>

    <!-- Content -->
    <div class="content">
      <h2>Hello,</h2>
      <p>We received a request to reset your password. Click the button below to reset it and regain access to your account:</p>
      <a href="{{ route('password.reset.from', $data->token) }}" class="cta-button">Reset Password</a>
      <p>If you did not request a password reset, please ignore this email or contact our support team for assistance.</p>
    </div>

    <!-- Footer -->
    <div class="footer">
      <p>If the button above doesn’t work, copy and paste the following link into your browser:</p>
      <p>&copy; 2024 {{ !empty($systemSetting->system_name) ? $systemSetting->system_name : 'Bulksail' }}. All rights reserved.</p>
    </div>
  </div>
</body>
</html>
