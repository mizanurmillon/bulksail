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
                        <div class="col-md-6">
                            <div class="card-body">
                                <h2>All Product</h2>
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
                                                                        style="width: 70px; height:70px">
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
                                                                <select class="form-control" name="value">
                                                                    @foreach ($attributeValues as $attributeValue)
                                                                        <option value="{{ $attributeValue['value_id'] }}">
                                                                            {{ $attributeValue['value'] }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                        @endforeach

                                                        <td>
                                                            <!-- Begin product-specific form -->

                                                            <input type="hidden" name="product_id"
                                                                value="{{ $item->id }}">
                                                            <input type="hidden" name="title"
                                                                value="{{ $item->title }}">
                                                            <input type="hidden" name="thumbnail"
                                                                value="{{ $item->thumbnail }}">
                                                            <input type="hidden" name="customer_price"
                                                                value="{{ $item->customer_price }}">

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
                        <div class="col-md-6">
                            <h4 class="text-center" style="color: #0c0d0f; margin-bottom: 50px">Cart List</h4>
                            @if (session('cart') && count(session('cart')) > 0)
                                <div class="cart-table mt-2 table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Image</th>
                                                <th>Product Name</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach (session('cart') as $productId => $item)
                                                <tr>
                                                    <th><img src="{{ asset($item['thumbnail']) }}"
                                                            alt="{{ $item['title'] }}" style="width: 2rem; height: 2rem;">
                                                    </th>
                                                    <td>{{ $item['title'] }}</td>
                                                    <td>${{ $item['customer_price'] }}</td>
                                                    <td>{{ $item['quantity'] }}</td>
                                                    <td>${{ $item['customer_price'] * $item['quantity'] }}</td>
                                                    <td>
                                                        <form method="POST" action="{{ route('cart.remove') }}">
                                                            @csrf
                                                            <input type="hidden" name="product_id"
                                                                value="{{ $productId }}">
                                                            <button type="submit" class="btn btn-danger"
                                                                style="border: none">Remove</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <p style="float: right; font-weight: bold; padding-right: 50px"><strong>Total:
                                    </strong>${{ array_reduce(
                                        session('cart'),
                                        function ($carry, $item) {
                                            return $carry + $item['customer_price'] * $item['quantity'];
                                        },
                                        0,
                                    ) }}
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
                    console.log(response.cart);
                },
                error: function(error) {
                    alert('Failed to add product to cart.');
                }
            });
        });
    </script>
@endpush
