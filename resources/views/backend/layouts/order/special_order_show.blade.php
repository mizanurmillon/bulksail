@extends('backend.app')
@push('style')
    <style>
        img {
            width: 65%;
            margin: 0 auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, .2);
        }

        .card1 {
            padding: 1.5em .5em .5em;
            background-color: #ffffff;
            border-radius: 1em;
            box-shadow: 0 5px 10px rgba(0, 0, 0, .2);
        }

        .card-title {
            font-weight: 700;
            font-size: 1.5em;
        }

        .btn {
            border-radius: 2em;

            color: #ffffff;
            padding: .5em 1.5em;
        }

        .btn:hover {
            background-color: rgba(0, 128, 128, 0.7);
            color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
    </style>
@endpush

@section('title', 'Customer Page')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 mb-4 order-0">
                <div class="card1">
                    <h2 class="card-title mb-5 text-center" style="color: #0c0d0f">Special Order Details</h2>
                    <div class="row">
                        <div class="col-md-7">
                            <div class="card-body">
                                <h2>All Product
                                    <a href="{{ route('special_products.create') }}" class="btn float-end btn-success">Create Product</a>
                                </h2>
                                <div class="data-table mt-2 mt-lg-5 table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Image</th>
                                                <th>Product Name</th>
                                                <th>Price</th>
                                                <th scope="col">Quantity</th>
                                                @foreach ($groupedAttributes as $attributeName => $attributeValues)
                                                    <th scope="col">{{ $attributeName }}</th>
                                                @endforeach
                                                <th class="text-center" scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($products as $item)
                                                <tr>
                                                    <form method="POST" class="add-to-cart-form">
                                                        @csrf
                                                        <td>
                                                            <div class="table-product-container">
                                                                <div class="cart-table-img">
                                                                    <img src="{{ asset($item->thumbnail ?? '') }}"
                                                                        alt="{{ $item->title ?? '' }}"
                                                                        style="width: 60px; height:60px">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td><a
                                                                href="{{ route('productDetails', $item->slug) }}">{{ $item->title ?? '' }}</a>
                                                        </td>
                                                        <td>${{ $item->customer_price ?? '' }}</td>
                                                        <td>
                                                            <div
                                                                class="product-details-quantity-container d-flex align-items-center gap-3">
                                                                <input class="form-control" style="width:60%" value="1"
                                                                    min="1" type="number" name="quantity">
                                                            </div>
                                                        </td>

                                                        @foreach ($groupedAttributes as $attributeName => $attributeValues)
                                                            <td>
                                                                <select class="form-control" name="value[]">
                                                                    @foreach ($attributeValues as $attributeValue)
                                                                        <option value="{{ $attributeValue['value'] }}">
                                                                            {{ $attributeValue['value'] }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                        @endforeach

                                                        <td>
                                                            <!-- Begin product-specific form -->

                                                            <input type="hidden" name="product_id"
                                                                value="{{ $item->id }}">
                                                            <input type="hidden" name="customer_price"
                                                                value="{{ $item->customer_price }}">
                                                            <input type="hidden" name="special_order_id" value="{{ $specialOrder->id }}">

                                                            <!-- Default quantity -->
                                                            <button type="submit" class="btn btn-primary">Add to Cart</button>

                                                        </td>
                                                    </form>
                                                </tr>
                                            @endforeach
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <h4 class="text-center" style="color: #0c0d0f; margin-bottom: 70px">Cart List
                                <a href="{{ route('special_orders.send.mail', ['id' => $specialOrder->id]) }}" class="btn btn-primary" style="float: right">Send Order</a>
                            </h4>
                            @if ($carts && $carts->count() > 0)
                                <div class="cart-table mt-2 table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Image</th>
                                                <th>Product Name</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>Sub Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $grandTotal = 0; @endphp
                                            @foreach ($carts as $cart)
                                                @foreach ($cart->special_cart_items as $item)
                                                @php
                                                    $itemTotal = $cart->price * $cart->quantity;
                                                    $grandTotal += $itemTotal;
                                                @endphp
                                                    <tr>
                                                        <th><img src="{{ asset($item->product->thumbnail) }}"
                                                                alt="{{ $item->product->title }}" style="width: 2rem; height: 2rem;">
                                                        </th>
                                                        <td>{{ $item->product->title }}</td>
                                                        <td>${{ $cart->price }}</td>
                                                        <td>{{ $cart->quantity }}</td>
                                                        <td>${{ $cart->price * $cart->quantity }}</td>
                                                        <td>
                                                            <form method="POST" action="{{ route('cart.remove') }}">
                                                                @csrf
                                                                <input type="hidden" name="cart_id" value="{{ $cart->id }}">
                                                                <button type="submit" class="btn btn-danger btn-sm" style="border: none"><i class="bx bx-trash"></i></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <br>
                                <hr>
                                <p style="float: right; font-weight: bold; color: #0c0d0f; font-size: 20px;"><strong>Total:
                                    </strong>${{ number_format($grandTotal, 2) }}
                                </p>
                            @else
                                <p>Your cart is empty!</p>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $('.add-to-cart-form').on('submit', function(e) {
            e.preventDefault();
            let formData = $(this).serialize();
            $.ajax({
                url: '{{ route('cart.store') }}',
                method: 'POST',
                data: formData,
                success: function(response) {
                    flasher.success(response.message);
                    setTimeout(()=>{
                        location.reload();
                    }, 1000)
                },
                error: function(error) {
                    flasher.error(error.responseJSON.message);
                }
            });
        });
    </script>
@endpush
