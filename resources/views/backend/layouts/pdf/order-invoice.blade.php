<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            margin: 0px auto;
            max-width: 800px;
            width: 100%;
            padding: 10px;
        }
        .top-right-text img {
            margin: 0;
            padding: 0;
        }
        .top-left-text, .footer, .date-info {
            margin-bottom: 20px;
        }
        .top-left-text {
            display: flex;
            justify-content: flex-end;
            float: right;
        }
        .header {
            margin-bottom: 20px;
            text-align: center;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .top-right-text{
            float: left;
        }
        .top-right-text img {
            max-width: 100px;
            height: auto;
        }
        .header h2 {
            margin-top: 100px;
            text-align: center;
        }
        .date-info p, .footer p {
            margin: 0;
        }
        .invoice-info {
            margin-top: 20px;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .invoice-table th, .invoice-table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
        }
        .description {
            margin-top: 20px;
            display: flex;
            align-items: center;
            margin: 50px auto;
        }
        .description p {
            margin: 0;
            padding-right: 20px;
            float: left;
        }
        .description h2 {
            margin: 0 0;
        }
        .total {
            font-weight: bold;
        }
        .footer {
            margin-top: 100px;
            display: flex;
            justify-content: space-between;
        }
        .footer div {
            flex: 1;
        }
        .footer .left {
            float: left;
        }
        .footer .mid {
            float: left;
            margin-left: 60px;
        }
        .footer .right {
            float: right;
        }
        .text-white {
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity));
        }
        .py-1 {
            padding-top: 0.25rem;
            padding-bottom: 0.25rem;
        }
        .px-3 {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
        .rounded {
            border-radius: 0.25rem;
        }
        .bg-green-600 {
            --tw-bg-opacity: 1;
            background-color: rgb(5 122 85 / var(--tw-bg-opacity));
        }
        .bg-red-500{
            --tw-bg-opacity: 1;
            background-color: rgb(220 38 38 / var(--tw-bg-opacity));
        }
        .bg-yellow-500{
            --tw-bg-opacity: 1;
            background-color: rgb(234 179 8 / var(--tw-bg-opacity));
        }
    </style>
</head>
<body>
<div class="container">
    <div class="">
        <div class="top-right-text">
            <img src="{{ !empty($systemSetting->logo) ? public_path($systemSetting->logo) : public_path('frontend/assets/images/bulksail-01.png')  }}" alt="Company Logo">
        </div>
        <div class="top-left-text">
            Invoice ID: #{{$order->order_number}} from {{$order->created_at}}
        </div>

    </div>
    <div class="header">
        <h2>{{  !empty($systemSetting->system_name) ? $systemSetting->system_name : 'Bulksail' }}</h2>
    </div>
    <div class="date-info">
        <p>Invoice ID: {{$order->order_number}}</p>
        <p>Issue Date:{{$order->created_at}}</p>
    </div>
    <div class="invoice-info">
        <table class="invoice-table">
            <thead>
            <tr>
                <th style="width: 48%">From</th>
                <th>For</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>
                    <p>{{ !empty($systemSetting->system_name) ? $systemSetting->system_name : 'Bulksail' }}</p>
                    <p>{{ !empty($systemSetting->contact_number) ? $systemSetting->contact_number : 'N/A' }}</p>
                    <p>{{ !empty($systemSetting->email) ? $systemSetting->email : 'N/A' }}</p>
                    <p>{{ !empty($systemSetting->address) ? $systemSetting->address : 'N/A' }}</p>
                </td>
                <td>
                    <p>{{ $order->user->first_name }} {{ $order->user->last_name }}</p>
                    <p>{{ $order->user->email }}</p>
                    <p>{{ $order->user->phone ?? 'N/A' }}</p>
                    <p>{{ $order->user->island ?? 'N/A' }}</p>
                    <p>{{ $order->user->address ?? 'N/A' }}</p>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="description">
        <p class="mb-2">Description: <span style="font-weight: 700; font-size: 20px">Invoice</span></p>

        <p style="float: right">Payment Status:
            @if($order->payment?->status == 'paid')
                <span class="badge badge-success bg-success">Paid</span>
            @elseif($order->payment?->status == 'unpaid')
                <span class="badge badge-danger bg-danger">Unpaid</span>
            @elseif($order->payment?->status == 'pending')
                <span class="baged badge-warning bg-warning">Pending</span>
            @elseif($order->payment?->status == 'refunded')
                <span class="badge badge-danger bg-danger">Refunded</span>
            @endif
        </p>
    </div>

    <table class="invoice-table">
        <thead>
        <tr>
            <th>No.</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Unit net price</th>
            <th>Total Amount</th>
        </tr>
        </thead>
        <tbody>
        @foreach($order->orderItems as $key => $orderItem)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ $orderItem->product?->title }}</td>
            <td>{{ $orderItem->quantity }}</td>
            <td>{{ ($orderItem->price) }}</td>
            <td>${{ $orderItem->price * $orderItem->quantity}}</td>
        </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <td colspan="4" class="total">Total</td>
            <td class="total">${{ $order->total_amount }}</td>
        </tr>
        </tfoot>
    </table>
    <div class="footer">
        <div class="left">
            <p>Owner: {{ !empty($systemSetting->system_name) ? $systemSetting->system_name : 'Bulksail' }}</p>
        </div>
        <div class="right">
            <p>Name: {{ !empty($systemSetting->system_name) ? $systemSetting->system_name : 'Bulksail' }}</p>
            <p>Postal Adresse: {{ !empty($systemSetting->address) ? $systemSetting->address : 'N/A' }} </p>
            <p>E-Mail: {{ !empty($systemSetting->email) ? $systemSetting->email : 'N/A' }}</p>
            <p>Tel: {{ !empty($systemSetting->contact_number) ? $systemSetting->contact_number : 'N/A' }}</p>
        </div>
    </div>
</div>
</body>
</html>
