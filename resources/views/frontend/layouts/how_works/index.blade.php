@extends('frontend.main')

@section('title', 'Special Orders')

@push('styles')
    <!-- ==== All Css Links ==== -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/plugins/aos.css') }}" />

    <!-- All custom CSS Links -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/helper.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/tarek.css') }}" />
@endpush

@section('content')
    <main>
        <section class="special-order-section m-top m-bottom">
            <div class="section-padding-x">
                <div class="special-order-content">
                    <div class="common-heading-wrapper">
                        <h2 class="common-heading text-center mb_15">
                            {{ $dataStatic2->title ?? '' }}
                        </h2>
                        <p class="common-para-2 text-center">
                            {{ $dataStatic2->short_description ?? '' }}
                        </p>
                        <div class="how-it-works-item-wrapper">
                            <!-- item-1 -->
                            <div class="how-it-works-item d-flex">
                                <div class="how-item-card-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 22 22" fill="none">
                                        <circle cx="11" cy="11" r="11" fill="#D9D9D9" />
                                    </svg>
                                    <span class="line-span-design">

                                    </span>
                                </div>
                                <div class="how-item-card-right">
                                    <div class="how-item-card-right-img-area">
                                        <img src="{{ asset($howWorksStatic1->image ?? '') }}" alt srcset>
                                    </div>
                                    <h3 class="common-heading-2">
                                        {{ $howWorksStatic1->title ?? '' }}
                                    </h3>

                                        <div class="how-item-card-inner-content-wrapper d-flex">
                                            @foreach ($howWorksDynamic1 as $howWork)
                                            <div class="how-item-card-inner-item">
                                                <h4 class="how-it-works-h4">
                                                    {{ $howWork->sub_title ?? '' }}
                                                </h4>
                                                <p class="common-para">
                                                    {!! $howWork->description ?? '' !!}
                                                </p>
                                            </div>
                                            @endforeach
                                        </div>

                                    <a href="{{ route('products') }}" class="common-btn d-flex mx-auto">Browse Products</a>
                                    <p class="abosulte-text">Step 1</p>
                                </div>
                            </div>
                            <!-- item-2 -->
                            <div class="how-it-works-item d-flex">
                                <div class="how-item-card-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 22 22" fill="none">
                                        <circle cx="11" cy="11" r="11" fill="#D9D9D9" />
                                    </svg>
                                    <span class="line-span-design">

                                    </span>
                                </div>
                                <div class="how-item-card-right">
                                    <div class="how-item-card-right-img-area">
                                        <img src="{{ asset($howWorksStatic2->image ?? '') }}" alt srcset>
                                    </div>
                                    <h3 class="common-heading-2">
                                        {{ $howWorksStatic2->title ?? '' }}
                                    </h3>
                                    <div class="how-item-card-inner-content-wrapper d-flex">
                                        @foreach ($howWorksDynamic2 as $howWork)
                                        <div class="how-item-card-inner-item">
                                            <h4 class="how-it-works-h4">
                                                {{ $howWork->sub_title ?? '' }}
                                            </h4>
                                            <p class="common-para">
                                                {!! $howWork->description ?? '' !!}
                                            </p>
                                        </div>
                                        @endforeach
                                    </div>
                                    @auth
                                    <a href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('dashboard') : route('profile')) : route('profile') }}" class="common-btn d-flex mx-auto">{{ auth()->user()->role === 'admin' ? 'Dashboard' : 'Profile' }}</a>
                                    @else
                                    <a href="{{ route('register') }}" class="common-btn d-flex mx-auto">Create Account</a>
                                    @endauth

                                    <p class="abosulte-text">Step 2</p>
                                </div>
                            </div>
                            <!-- item-3 -->
                            <div class="how-it-works-item d-flex">
                                <div class="how-item-card-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 22 22" fill="none">
                                        <circle cx="11" cy="11" r="11" fill="#D9D9D9" />
                                    </svg>
                                    <span class="line-span-design">

                                    </span>
                                </div>
                                <div class="how-item-card-right">
                                    <div class="how-item-card-right-img-area">
                                        <img src="{{ asset($howWorksStatic3->image ?? '') }}" alt srcset>
                                    </div>
                                    <h3 class="common-heading-2">
                                        {{ $howWorksStatic3->title ?? '' }}
                                    </h3>
                                    <div class="how-item-card-inner-content-wrapper d-flex">
                                        @foreach ($howWorksDynamic3 as $howWork)
                                        <div class="how-item-card-inner-item">
                                            <h4 class="how-it-works-h4">
                                                {{ $howWork->sub_title ?? '' }}
                                            </h4>
                                            <p class="common-para">
                                                {!! $howWork->description ?? '' !!}
                                            </p>
                                        </div>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('deliveryDetails') }}" class="common-btn d-flex mx-auto">Delivery
                                        Schedule</a>
                                    <p class="abosulte-text">Step 3</p>
                                </div>
                            </div>
                            <!-- item-4 -->
                            <div class="how-it-works-item d-flex">
                                <div class="how-item-card-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 22 22" fill="none">
                                        <circle cx="11" cy="11" r="11" fill="#D9D9D9" />
                                    </svg>
                                    <span class="line-span-design">

                                    </span>
                                </div>
                                <div class="how-item-card-right">
                                    <div class="how-item-card-right-img-area">
                                        <img src="{{ asset($howWorksStatic4->image ?? '') }}" alt srcset>
                                    </div>
                                    <h3 class="common-heading-2">
                                        {{ $howWorksStatic4->title ?? '' }}
                                    </h3>
                                    <div class="how-item-card-inner-content-wrapper d-flex">
                                        @foreach ($howWorksDynamic4 as $howWork)
                                        <div class="how-item-card-inner-item">
                                            <h4 class="how-it-works-h4">
                                                {{ $howWork->sub_title ?? '' }}
                                            </h4>
                                            <p class="common-para">
                                                {!! $howWork->description ?? '' !!}
                                            </p>
                                        </div>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('pickupLocations') }}" class="common-btn d-flex mx-auto">Pickup Instruction
                                        & Locations</a>
                                    <p class="abosulte-text">Step 4</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
        </section>
        <section class="why-choose-section mb_100">
            <h2 class="common-heading text-center mb_60">
                {{ $dataStatic->title ?? '' }}
            </h2>
            <div class="section-padding-x tm-why-choss-div">
                <div class="why-choose-bulksail-content-wrapper">
                    @foreach($dataDynamic as $item)
                    <div class="why-choose-item">
                        <h4>{{ $item->sub_title ?? '' }}</h4>
                        <p class="common-para">{!! $item->description ?? '' !!}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

</main>
@endsection

@push('scripts')
    <!-- ==== All Js Links ==== -->
    <script src="{{ asset('frontend/assets/js/tarek.js') }}"></script>
@endpush
