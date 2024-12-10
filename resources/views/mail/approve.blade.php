<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmation</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            color: #ffffff;
        }
        .header {
            text-align: center;
            padding: 30px 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }
        .header p {
            font-size: 16px;
            margin: 10px 0 0;
        }
        .content {
            background-color: #ffffff;
            color: #333333;
            border-radius: 10px 10px 0 0;
            padding: 20px;
            font-size: 16px;
        }
        .content p {
            margin: 0 0 20px;
            line-height: 1.6;
        }
        .content .btn {
            display: block;
            width: fit-content;
            margin: 20px auto;
            background: linear-gradient(135deg, #2575fc, #6a11cb);
            color: #ffffff;
            padding: 12px 25px;
            font-size: 16px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        .content .btn:hover {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.3);
        }
        .footer {
            text-align: center;
            padding: 15px;
            font-size: 14px;
            background-color: #f3f4f6;
            color: #666666;
        }
        .footer a {
            color: #2575fc;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Welcome to Bulksail!</h1>
            <p>Your journey starts here 🚀</p>
        </div>
        <div class="content">
            <p>Hi {{ $data->first_name ?? '' }} {{ $data->last_name ?? '' }},</p>
            <p>We’re excited to have you with us! Please confirm your email address to start exploring all the amazing features we’ve prepared for you.</p>
            <a href="{{ route('login') }}" class="btn">Login</a>
            <p>If you didn’t sign up, no worries – just ignore this email.</p>
        </div>
        <div class="footer">
            <p>© 2024 {{ !empty($systemSetting->system_name) ? $systemSetting->system_name : 'Bulksail' }} | All rights reserved</p>
        </div>
    </div>
</body>
</html>
