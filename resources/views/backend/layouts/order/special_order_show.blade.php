@extends('backend.app')
@push('style')
<style>
    img{
        width: 65%;
        margin: 0 auto;
        box-shadow: 0 0 10px rgba(0,0,0,.2);
    }
    .card1{
        padding: 1.5em .5em .5em;
        background-color: #ffffff;
        border-radius: 1em;
        box-shadow: 0 5px 10px rgba(0,0,0,.2);
    }
    .card-title{
        font-weight: 700;
        font-size: 1.5em;
    }
    .btn{
        border-radius:2em;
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
                    <div class="col-md-6">
                        <div class="card-body">
                            <h2>Customer Details</h2>
                            <hr>
                          <h5 class="card-title" style="color: rgb(11 123 247) !important"><span class="fw-bold text-black">Customer Name:</span> {{ $specialOrder->first_name ? $specialOrder->first_name : '' }} {{ $specialOrder->last_name ? $specialOrder->last_name : '' ?? '' }}</h5>
                          <p class="card-text p-0 m-0"><span style="color: #0c0d0f">Email:</span> {{ $specialOrder->email ? $specialOrder->email : '' }}</p>
                          <p class="card-text p-0 m-0"><span style="color: #0c0d0f">Phone:</span> {{ $specialOrder->phone ? $specialOrder->phone : '' }}</p>
                          <p class="card-text p-0 m-0"><span style="color: #0c0d0f">Island:</span> {{ $specialOrder->location?->location_name ? $specialOrder->location?->location_name : '' }}</p>
                          <p class="card-text p-0 m-0"><span style="color: #0c0d0f">Address:</span> {{ $specialOrder->location?->location_address ? $specialOrder->location?->location_address : '' }}</p>
                          <hr>

                          <h2>Order Details:</h2>
                            <p class="card-text p-0 m-0"><span style="color: #0c0d0f">Category:</span> {{ $specialOrder->category?->name ?? '' }}</p>
                            <p class="card-text p-0 m-0"><span style="color: #0c0d0f">Quantity:</span> {{ $specialOrder->quantity ?? '' }}</p>
                            <hr>
                            <h4>Product Description:</h4>
                            <p class="card-text p-0 m-0">{{ $specialOrder->description ?? '' }}</p>
                            <hr>
                            <h4>Product Additional Instructions:</h4>
                            <p class="card-text p-0 m-0">{{ $specialOrder->additional_instructions ?? '' }}</p>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('special_orders.index') }}" class="btn">Back</a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h4>Product Image:</h4>
                        <img src="{{ $specialOrder->image_url ? asset($specialOrder->image_url) : '' }}" style="hight: 100%; width: 100%" class="card-img-top" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')

@endpush
