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
            color: #333;
        }

        header {
            text-align: center;
            margin-bottom: 40px;
        }

        header h2 {
            margin: 0;
        }

        .supplier-info,
        .po-info {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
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
            text-align: center;
        }

        .table td {
            text-align: center;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #555;
        }

        /* Page break after each supplier's PO */
        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>



    @foreach ($grouped_by_supplier as $supplier_id => $items)
        <header>
            <h2>Purchase Order({{ uniqid('PO-') }})</h2>
            <p><strong>Date:</strong> {{ now()->format('d/m/Y') }}</p>
        </header>
        @php
            $supplier =
                $items->first()->supplier ??
                (object) ['name' => 'Unknown Supplier', 'address' => 'N/A', 'contact' => 'N/A'];
        @endphp
        <!-- Supplier Information -->
        <div class="supplier-info">
            <h3>Supplier Information</h3>
            <p><strong>Name:</strong> {{ $supplier->name }}</p>
            <p><strong>Address:</strong> {{ $supplier->address }}, {{ $supplier->state }}, {{ $supplier->city }}
                {{ $supplier->postal_code }} </p>
            <p><strong>Contact:</strong> {{ $supplier->email }}, {{ $supplier->phone }} </p>
        </div>

        <!-- Purchase Order Details -->
        <div class="po-info">
            <h3>Purchase Order Details</h3>
            <p><strong>PO ID:</strong> {{ uniqid('PO-') }}</p>
        </div>

        <!-- Product List Table -->
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    {{-- <th>Specifications</th> --}}
                    <th>Quantity</th>
                    <th>Price Per Unit</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->product->title }}</td>

                        @php
                            $product_attributes = App\Models\ProductAttributeValue::with('attributeValue')->where('product_id', $item->product->id)->get();
                            // dd($product_attributes[0]->attributeValue);
                        @endphp
                        {{-- <td>
                            Size: {{ $item->product->size ?? 'N/A' }},
                            Color: {{ $item->product->color ?? 'N/A' }}
                        </td> --}}

                        <td>{{ $item->total_quantity }}</td>
                        <td>${{ number_format($item->price, 2) }}</td>
                        <td>${{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total for the Supplier -->
        <div class="footer">
            <strong>Total Amount for {{ $supplier->name }}:</strong>
            ${{ number_format($items->sum('total_price'), 2) }}
        </div>

        <!-- Page Break for the Next Supplier -->
        <div class="page-break"></div>
    @endforeach

</body>

</html>
