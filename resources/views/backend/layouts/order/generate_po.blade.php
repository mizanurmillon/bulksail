<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .table th {
            background-color: #f2f2f2;
        }

        .table td {
            text-align: right;
        }

        h2 {
            text-align: center;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
        }

        .supplier-section {
            margin-top: 30px;
        }

        .supplier-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <h2>Purchase Orders</h2>

    <div>
        <strong>Order Date:</strong> {{ now()->format('d/m/Y') }}
    </div>

    @foreach ($order_items as  $item)
        <div class="supplier-section">
            <div class="supplier-name">
                Supplier: {{ $item->supplier->name ?? 'Unknown Supplier' }}
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($item->product as $product)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->total_quantity }}</td>
                            <td>${{ number_format($item->total_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach


    <div class="footer">
        <strong>Generated on:</strong> {{ now()->toDateTimeString() }}
    </div>

</body>

</html>
