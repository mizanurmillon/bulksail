@extends('frontend.main')

@section('title', 'Delivery Schedule')

@push('styles')
    <!-- ==== All Css Links ==== -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.7.0/build/css/intlTelInput.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/plugins/aos.css') }}" />
    <!-- All custom CSS Links -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/helper.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/tarek.css') }}" />
@endpush

@section('content')
    <main>
        <section class=" checkout-section common-container log-in-section">
            <div class="tm-heading-back-btn d-flex align-items-center justify-content-between mb-5">
                <h1 class="common-heading">Checkout</h1>
                <a href="{{ route('cart.index') }}"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="16"
                        viewBox="0 0 20 16" fill="none">
                        <path d="M8 15L1 8M1 8L8 1M1 8H19" stroke="#3F3F46" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg></a>
            </div>
            <div class="checkout-section-content-wrapper">

                <!-- billing address area -->
                <div class="checkout-address">
                    <div class="login-heading-para-wrapper-2">
                        <h2 class="common-heading-2">
                            Billing Address
                        </h2>
                    </div>

                    <form class="login-form tm-checkout-form" action="{{ route('checkout.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="special_order" value="{{ request('special_order') }}" id="special_order" >
                        <!-- Full Name -->


                        <div class="tm-input-group">
                            <label for="fullName">Full Name<span>*</span></label>
                            <input type="text" id="name" placeholder="Adam Smith" name="name"
                                value="{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}"
                                class="@error('name') is-invalid @enderror">
                        </div>

                        <!-- Island Selection -->
                        <div class="tm-input-group">
                            <label for="island">Select your Island<span>*</span></label>
                            <select id="island" class="tm-select-island" name="location_id"
                                class="@error('location_id') is-invalid @enderror)">
                                <option value="">Your Island</option>
                                @foreach ($location as $location)
                                    <option value="{{ $location->id }}">{{ $location->location_name }}</option>
                                @endforeach
                            </select>
                            @error('location_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Country (Dropdown) -->
                        <div class="tm-input-group">
                            <label for="country">Country<span>*</span></label>
                            <select id="country" class="tm-select-island @error('country_id') is-invalid @enderror"
                                name="country_id">
                            </select>
                            @error('country_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- State/Province (Dropdown) -->
                        <div class="tm-input-group">
                            <label for="state">State<span>*</span></label>
                            <select id="state" class="tm-select-island @error('state_id') is-invalid @enderror"
                                name="state_id">
                            </select>
                            @error('state_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- City (Dropdown) -->
                        <div class="tm-input-group">
                            <label for="city_id">City<span>*</span></label>
                            <select id="city_id" class="tm-select-island @error('city_id') is-invalid @enderror"
                                name="city_id">
                            </select>
                            @error('city_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        <!-- Postal Code -->
                        <div class="tm-input-group">
                            <label for="postalCode">Postal Code<span>*</span></label>
                            <input type="text" name="postal_code" id="postalCode" placeholder="12345"
                                class="@error('postal_code') is-invalid @enderror">
                            @error('postal_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Street Address -->
                        <div class="tm-input-group">
                            <label for="streetAddress">Street Address<span>*</span></label>
                            <input type="text" name="address" id="streetAddress" placeholder="34 street House no.4"
                                class="@error('address') is-invalid @enderror">
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Phone Number -->
                        <div class="tm-input-group">
                            <label for="phone">Phone Number<span>*</span></label>
                            <input type="tel" name="phone" id="phone"
                                class="@error('phone') is-invalid @enderror">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="tm-input-group">
                            <label for="email">Email<span>*</span></label>
                            <input type="email" name="email" id="email" placeholder="adam_smith@email.com"
                                value="{{ Auth::user()->email }}">
                        </div>

                        <!-- Payment Section -->
                        <div class="payment-card-info-div">
                            <div class="tm-input-group">
                                <h2 class="common-heading-2">Payment</h2>
                                <div class="d-flex align-items-center justify-content-between">
                                    <p>All transections are secure and encrypted</p>
                                    <div
                                        class="payment-card-img-wrapper d-flex align-items-center justify-content-between gap-3">
                                        <img src="{{ asset('frontend/assets/images/mastercard.svg') }}" alt=""
                                            srcset="">
                                        <img src="{{ asset('frontend/assets/images/Payment method icon.svg') }}"
                                            alt="" srcset="">
                                    </div>
                                </div>

                            </div>


                            <div class="tm-input-group">
                                <label for="card_holder_name"
                                    class="col-form-label text-md-right">{{ __('Card Holder Name') }}</label>

                                <input id="card_holder_name" type="text"
                                    class="form-control @error('card_holder_name') is-invalid @enderror"
                                    name="card_holder_name" required autocomplete="off" placeholder="Enter Name">

                                @error('card_holder_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                            </div>

                            <div class="tm-input-group">
                                <label for="card_number"
                                    class="col-form-label text-md-right">{{ __('Card Number') }}</label>

                                <input id="card_number" type="text"
                                    class="form-control @error('card_number') is-invalid @enderror" name="card_number"
                                    required autocomplete="off" maxlength="16" placeholder="Card Number">

                                @error('card_number')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                            </div>


                            <div class="row">
                                <div class="col-md-6 tm-input-group">
                                    <label for="expiration_date"
                                        class="col-form-label text-md-right">{{ __('Expiration Date (MM/YY)') }}</label>

                                    <input id="expiration_date" type="text"
                                        class="form-control @error('expiration_date') is-invalid @enderror"
                                        name="expiration_date" required autocomplete="off" maxlength="5"
                                        placeholder="12/27">

                                    @error('expiration_date')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror

                                </div>

                                <div class="col-md-6 tm-input-group">
                                    <label for="cvv"
                                        class="col-form-label text-md-right">{{ __('CVV') }}</label>

                                    <input id="cvv" type="text"
                                        class="form-control @error('cvv') is-invalid @enderror" name="cvv" required
                                        autocomplete="off" maxlength="4" placeholder="1234" maxlength="4">

                                    @error('cvv')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror

                                </div>
                            </div>
                        </div>

                        <button type="submit" class="common-btn-2 w-100" id="submitBtn">Pay Now</button>
                    </form>
                </div>

                <!-- cart area -->

            </div>
        </section>


    </main>
@endsection

@push('scripts')
    <!-- ==== All Js Links ==== -->
    <script src="{{ asset('frontend/assets/js/tarek.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.7.0/build/js/intlTelInput.min.js"></script>
    <script>
        const input = document.querySelector("#phone");
        window.intlTelInput(input, {
            initialCountry: "us",
            loadUtilsOnInit: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.7.0/build/js/utils.js",
        });
        document.querySelector("form").addEventListener("submit", function(e) {
            if (!iti.isValidNumber()) {
                e.preventDefault();
                alert("Please enter a valid phone number.");
            } else {
                const phoneNumber = iti.getNumber(); // International format (+1 555-555-5555)
                console.log("Valid phone number:", phoneNumber);
            }
        });
        //For Card Number formatted input
        var cardNum = document.getElementById('cr_no');
        cardNum.onkeyup = function(e) {
            if (this.value == this.lastValue) return;
            var caretPosition = this.selectionStart;
            var sanitizedValue = this.value.replace(/[^0-9]/gi, '');
            var parts = [];

            for (var i = 0, len = sanitizedValue.length; i < len; i += 4) {
                parts.push(sanitizedValue.substring(i, i + 4));
            }

            for (var i = caretPosition - 1; i >= 0; i--) {
                var c = this.value[i];
                if (c < '0' || c > '9') {
                    caretPosition--;
                }
            }
            caretPosition += Math.floor(caretPosition / 4);

            this.value = this.lastValue = parts.join(' ');
            this.selectionStart = this.selectionEnd = caretPosition;
        }
        //For Date formatted input
        var expDate = document.getElementById('exp');
        expDate.onkeyup = function(e) {
            if (this.value == this.lastValue) return;
            var caretPosition = this.selectionStart;
            var sanitizedValue = this.value.replace(/[^0-9]/gi, '');
            var parts = [];

            for (var i = 0, len = sanitizedValue.length; i < len; i += 2) {
                parts.push(sanitizedValue.substring(i, i + 2));
            }

            for (var i = caretPosition - 1; i >= 0; i--) {
                var c = this.value[i];
                if (c < '0' || c > '9') {
                    caretPosition--;
                }
            }
            caretPosition += Math.floor(caretPosition / 2);

            this.value = this.lastValue = parts.join('/');
            this.selectionStart = this.selectionEnd = caretPosition;
        }
    </script>

    <script>
        $(document).ready(function() {
            // Handle Island change
            $('#island').change(function() {
                let id = $(this).val();
                if (id) {
                    $.ajax({
                        url: "{{ url('/get-country/') }}/" + encodeURIComponent(id),
                        type: 'GET',
                        success: function(data) {
                            $('select[name="country_id"]').empty().append(
                                '<option value="">Select Country</option>');
                            $.each(data, function(key, country) {
                                $('select[name="country_id"]').append('<option value="' +
                                    country.id + '">' + country.name + '</option>');
                            });
                        },
                        error: function(xhr) {
                            console.error("Error fetching countries:", xhr.responseText);
                        }
                    });
                } else {
                    $('select[name="country_id"]').empty().append('<option value="">Select Country</option>');
                }
            });

            // Handle Country change
            $('#country').change(function() {
                let id = $(this).val();
                if (id) {
                    $.ajax({
                        url: "{{ url('/get-state/') }}/" + encodeURIComponent(id),
                        type: 'GET',
                        success: function(data) {
                            $('select[name="state_id"]').empty().append(
                                '<option value="">Select State</option>');
                            $.each(data, function(key, state) {
                                $('select[name="state_id"]').append('<option value="' +
                                    state.id + '">' + state.name + '</option>');
                            });
                        },
                        error: function(xhr) {
                            console.error("Error fetching states:", xhr.responseText);
                        }
                    });
                } else {
                    $('select[name="state_id"]').empty().append('<option value="">Select State</option>');
                }
            });
            // Handle City change
            $('#state').change(function() {
                let id = $(this).val();
                if (id) {
                    $.ajax({
                        url: "{{ url('/get-city/') }}/" + encodeURIComponent(id),
                        type: 'GET',
                        success: function(data) {
                            $('select[name="city_id"]').empty().append('<option value="">Select City</option>');
                            $.each(data, function(key, city) {
                                $('select[name="city_id"]').append('<option value="' +
                                    city.id + '">' + city.name + '</option>');
                            });
                            if (data.length > 0) {
                                $('input[name="postal_code"]').val(data[0].code); // Set the first city's postal code
                            } else {
                                $('input[name="postal_code"]').val(''); // Clear the postal code if no cities
                            }
                        },
                        error: function(xhr) {
                            console.error("Error fetching city:", xhr.responseText);
                        }
                    });
                } else {
                    $('select[name="city_id"]').empty().append('<option value="">Select City</option>');
                    $('input[name="postal_code"]').val(''); // Clear the postal code when state is unselected
                }
            });


        });
    </script>
@endpush
