<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Special Order Mail</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background-color: #f2f2f2;
        }
        .email-container {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background-color: #6C63FF;
            padding: 20px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            font-size: 24px;
            margin: 0;
        }
        .body {
            padding: 20px;
            color: #333;
            line-height: 1.6;
        }
        .body p {
            margin: 10px 0;
        }
        .order-details {
            margin: 20px 0;
            border-collapse: collapse;
            width: 100%;
        }
        .order-details th, .order-details td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .order-details th {
            background-color: #f7f7f7;
            color: #555;
        }
        .footer {
            background-color: #6C63FF;
            text-align: center;
            color: #ffffff;
            padding: 15px;
            font-size: 14px;
        }
        .footer a {
            color: #FFD700;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>🎉 Special Order Confirmation</h1>
        </div>

        <!-- Body -->
        <div class="body">
            <p>Dear <strong>Customer Name</strong>,</p>
            <p>Thank you for placing a special order with us! Here are the details:</p>

            <!-- Order Details -->
            <table class="order-details">
                <tr>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Price</th>
                </tr>
                @php $grandTotal = 0; @endphp
                @foreach($carts as $cart)
                    @foreach ($cart->special_cart_items as $item)
                    @php
                        $itemTotal = $cart->price * $cart->quantity;
                        $grandTotal += $itemTotal;
                    @endphp
                    <tr>
                        <td>{{ $item->product->title }}</td>
                        <td>{{ $cart->quantity }}</td>
                        <td>${{ $cart->price * $cart->quantity }}</td>
                    </tr>
                    @endforeach
                @endforeach
            </table>
            <p style="font-weight: bold; color: #0c0d0f; font-size: 20px; text-align: right" ><strong>Total Amount:</strong> ${{ $grandTotal }}</p>
            <a href="{{ route('special_order.cart', ['id' => $data->id]) }}" style="background-color: #0ca95a ; color: #fff; padding: 12px 24px; text-decoration: none; border-radius: 5px; align-items: center;">Checkout</a>
            <p>We appreciate your trust in us and are working hard to deliver your order promptly. Feel free to contact us if you have any questions.</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Need help? Contact us at <a href="mailto:{{ !empty($systemSetting->email) ? $systemSetting->email : 'N/A' }}">{{ !empty($systemSetting->email) ? $systemSetting->email : 'N/A' }}</a></p>
            <p>&copy; 2024 {{ !empty($systemSetting->system_name) ? $systemSetting->system_name : 'Bulksail' }}. All Rights Reserved.</p>
        </div>
    </div>
</body>
</html>
