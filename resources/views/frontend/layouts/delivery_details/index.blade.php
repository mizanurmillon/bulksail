@extends('frontend.main')

@section('title', 'Delivery Schedule')

@push('styles')
    <!-- ==== All Css Links ==== -->

    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/plugins/aos.css') }}" />

    <!-- All custom CSS Links -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/helper.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/tarek.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/responsive.css') }}" />
@endpush

@section('content')
    <main>
        <section class="pickup-location-section section-padding-x m-top m-bottom">
            <div class="pickup-location-content-wrapper">
                <div class="pickup-location-content-left">
                    <h3 class="pickup-location-heading">{{ $data1->title ?? '' }}</h3>
                    <p class="pickup-location-para common-para">{!! $data1->description ?? '' !!}</p>
                    {{--  <div class="pickup-location-content-right-wrapper" style="margin-top: 20px;">
                        <p class="common-para"> <span class="mr_5"><svg xmlns="http://www.w3.org/2000/svg" width="10"
                                    height="10" viewBox="0 0 10 10" fill="none">
                                    <circle cx="5" cy="5" r="5" fill="#4D4D4D" />
                                </svg></span> Each island has a specific
                            order and delivery schedule.
                        </p>
                        <p class="common-para"> <span class="mr_5"><svg xmlns="http://www.w3.org/2000/svg" width="10"
                                    height="10" viewBox="0 0 10 10" fill="none">
                                    <circle cx="5" cy="5" r="5" fill="#4D4D4D" />
                                </svg></span> You will receive a
                            notification once your order arrives and clears
                            customs.
                        </p>
                        <p class="common-para"> <span class="mr_5"><svg xmlns="http://www.w3.org/2000/svg" width="10"
                                    height="10" viewBox="0 0 10 10" fill="none">
                                    <circle cx="5" cy="5" r="5" fill="#4D4D4D" />
                                </svg></span> Pickup is available from the
                            dispatch warehouse during regular business hours
                        </p>
                    </div>  --}}
                </div>
                <div class="pickup-location-content-right">
                    <div class="pickup-location-content-left-img-area">
                        <div class="pickup-location-content-left-img-area-div">
                            <div class="pickup-location-image-area">
                                <img src="{{ asset(isset($image1->image) ? $image1->image : 'frontend/assets/images/delivery-img-1.png') }}" alt="Dekivery Img" srcset>
                            </div>

                            <div class="pickup-location-image-area">
                                <img src="{{ asset(isset($image2->image) ? $image2->image : 'frontend/assets/images/delivery-img-2.png') }}" alt="Dekivery Img" srcset>
                            </div>

                        </div>
                        <div class="pickup-location-content-left-img-area-div">
                            <div class="pickup-location-image-area">
                                <img src="{{ asset(isset($image3->image) ? $image3->image : 'frontend/assets/images/delivery-img-3.png') }}" alt="Dekivery Img" srcset>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- second section / map section start -->
        <section class="delivery-schedule-section section-padding-x ">
            <h3 class="common-heading-2">Delivery Details</h3>
            <div class="delivery-schedule-content-wrapper">
                <!-- item--1 -->
                @if($locations->count() > 0)
                @foreach($locations as $location)
                <div class=" delivery-schedule-content-item">
                    <h4>{{ $location->location_name }}</h4>
                    <p class="common-para">Order Deadline: <span>{{ $location->order_deadline }}</span></p>
                    <p class="common-para">Pickup Day: <span>{{ $location->pickup_day }}</span></p>
                    <p class="common-para">Pickup Location: <span>{{ $location->location_address }}</span></p>
                    <p class="common-para">Contact Info: <span>{{ $location->location_phone }}</span></p>
                </div>
                @endforeach
                @else
                <div class="delivery-schedule-content-item">
                    <p class="common-para">No details available for this location.</p>
                </div>
                @endif

            </div>
        </section>
        <!-- second section / map section end -->


        <!-- newsletter start -->
        @include('frontend.pertials.newsletter')
        <!-- newsletter end -->

    </main>
@endsection

@push('scripts')
    <!-- ==== All Js Links ==== -->
    <script src="{{ asset('frontend/assets/js/tarek.js') }}"></script>
@endpush
