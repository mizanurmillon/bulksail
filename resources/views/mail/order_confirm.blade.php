<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #eaf2f8;
            color: #333333;
        }
        .email-container {
            max-width: 700px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            text-align: center;
            padding: 30px 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
        }
        .header p {
            font-size: 16px;
            margin: 10px 0 0;
        }
        .content {
            padding: 20px;
            line-height: 1.8;
        }
        .content h2 {
            font-size: 22px;
            color: #6a11cb;
        }
        .order-summary {
            margin: 20px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }
        .order-summary table {
            width: 100%;
            border-collapse: collapse;
        }
        .order-summary th, .order-summary td {
            padding: 12px 15px;
            text-align: left;
        }
        .order-summary thead {
            background-color: #f7f7f7;
        }
        .order-summary tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total {
            text-align: right;
            padding: 20px;
            font-size: 18px;
            font-weight: bold;
        }
        .cta {
            text-align: center;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .cta a {
            display: inline-block;
            padding: 12px 30px;
            margin: 10px;
            text-decoration: none;
            font-size: 16px;
            border-radius: 25px;
            transition: background 0.3s;
        }
        .cta .confirm-btn {
            background: linear-gradient(135deg, #4CAF50, #81C784);
            color: white;
        }
        .cta .confirm-btn:hover {
            background: linear-gradient(135deg, #388E3C, #66BB6A);
        }
        .cta .cancel-btn {
            background: linear-gradient(135deg, #FF5252, #FF8A80);
            color: white;
        }
        .cta .cancel-btn:hover {
            background: linear-gradient(135deg, #D32F2F, #FF5252);
        }
        .footer {
            text-align: center;
            padding: 15px;
            background-color: #2c3e50;
            color: white;
            font-size: 14px;
        }
        .footer a {
            color: #1abc9c;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Order Confirmed 🎉</h1>
            <p>Thank you for shopping with us, {{ $data->name }}</p>
        </div>
        <div class="footer">
            <p>© 2024 {{ !empty($systemSetting->system_name) ? $systemSetting->system_name : 'Bulksail' }}. All rights reserved.</p>
            <p>Visit us at <a href="mailto:{{ !empty($systemSetting->email) ? $systemSetting->email : '' }}">{{ !empty($systemSetting->email) ? $systemSetting->email : '' }}</a></p>
        </div>
    </div>
</body>
</html>
