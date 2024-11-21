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
            background-color: teal;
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
                                            @if ($products->count() > 0)
                                                @foreach ($products as $item)
                                                    <tr>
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
                                                                class="product-details-quantity-container d-flex align-items-center gap-3 ">
                                                                <div class="product-details-quantity">
                                                                    <input class="form-control" style="width:60%"
                                                                        value="1" min="1" type="number">
                                                                </div>
                                                            </div>
                                                        </td>


                                                        @foreach ($groupedAttributes as $attributeName => $attributeValues)
                                                            <td>
                                                                <select class="form-control" name="value" id="">
                                                                    @foreach ($attributeValues as $attributeValue)
                                                                        <option value="{{ $attributeValue['value_id'] }}">{{ $attributeValue['value'] }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                        @endforeach



                                                        <td>
                                                            <a href="#" class="btn btn-info">Add to Cart</a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <h4>Cart</h4>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
@endpush
