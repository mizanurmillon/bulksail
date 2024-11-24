<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Art Work Enquire</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
        }
        .header-image {
            width: 100%;
            height: auto;
        }
        .content {
            padding: 20px;
        }
        .content h2 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #111;
        }
        .content p {
            font-size: 16px;
            line-height: 1.6;
        }
        .news-images img {
            width: 100%;
            margin-top: 10px;
            border-radius: 8px;
        }
        .cta-button {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 24px;
            background-color: #111;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .footer {
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #777;
            margin-top: 40px;
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- News Content -->
    <div class="content">
        <h2 class="text-lg font-semibold mb-4">Hi {{ $data->first_name ?? '' }} {{ $data->last_name ?? '' }}</h2>
        <h2 class="text-lg font-semibold mb-4 text-center">Your order has been approved.</h2>
        <p>please checkout your order now - {{ $data->email }}</p>
        <br>
        <a href="{{ route('special_order.cart', ['id' => $data->id]) }}" style="background-color: #0ca95a ; color: #fff; padding: 12px 24px; text-decoration: none; border-radius: 5px; align-items: center;">Checkout</a>
    </div>

    <!-- Footer Section -->
    <div class="footer">
        <p>Powered by Dh Chalak</p>
        <p>© 2024 Dh Chalak. All rights reserved.</p>
    </div>
</div>
</body>
</html>
