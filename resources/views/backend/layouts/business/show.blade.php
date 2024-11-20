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
                <h2 class="card-title mb-4" style="color: #0c0d0f">Business Account Details</h2>
                <div class="row">
                    <div class="col-md-6">
                        <img src="{{ $data->avatar ? asset($data->avatar) : asset('/backend/images/user.png') }}" style="width: 18%; margin-left: 25px;" class="card-img-top" alt="{{ $data->first_name ? $data->first_name : '' }}">
                        <div class="card-body">
                          <h5 class="card-title" style="color: rgb(11 123 247) !important"><span class="fw-bold text-black">Business Name:</span> {{ $data->business_user->business_name ?? '' }}</h5>

                          <p class="card-text p-0 m-0"><span style="color: #0c0d0f">Client Name:</span> {{ $data->first_name ? $data->first_name : '' }} {{ $data->last_name ? $data->last_name : '' }}</p>
                          <p class="card-text p-0 m-0"><span style="color: #0c0d0f">Email:</span> {{ $data->email ? $data->email : '' }}</p>
                          <p class="card-text p-0 m-0"><span style="color: #0c0d0f">Phone:</span> {{ $data->phone ? $data->phone : '' }}</p>
                          <p class="card-text p-0 m-0"><span style="color: #0c0d0f">Address:</span> {{ $data->address? $data->address : '' }}</p>
                          <p class="card-text p-0 m-0"><span style="color: #0c0d0f">Island:</span> {{ $data->island? $data->island : '' }}</p>
                          <p class="card-text p-0 m-0"><span style="color: #0c0d0f">Status:</span>
                            @if ($data->status == 'active')
                                <span class="badge bg-label-success me-1">Approved</span>
                            @else
                                <span class="badge bg-label-danger me-1">Pending</span>
                            @endif
                            </p>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('business.index') }}" class="btn">Back</a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h4>Trade License:</h4>
                        <img src="{{ $data->business_user->trade_license ? asset($data->business_user->trade_license) : '' }}" style="hight: 100%; width: 100%" class="card-img-top" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')

@endpush
