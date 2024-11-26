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
            <div class="tm-heading-back-btn d-flex align-items-center justify-content-between">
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
                            <select id="island" class="tm-select-island" name="island"
                                class="@error('island') is-invalid @enderror)">
                                <option value="ST Thomas">ST Thomas</option>
                                <option value="Tortola">Tortola 1</option>
                                <option value="St Maarten">St. Maarten 2</option>
                                <option value="St Croix">St. Croix 2</option>
                            </select>
                            @error('island')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Country (Dropdown) -->
                        <div class="tm-input-group">
                            <label for="country">Country<span>*</span></label>
                            <select id="country" class="tm-select-island @error('country') is-invalid @enderror"
                                name="country">
                                <option value="">Select Country</option> <!-- Default option -->
                            </select>
                            @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- State/Province (Dropdown) -->
                        <div class="tm-input-group">
                            <label for="state">State/Province<span>*</span></label>
                            <input type="text" name="state" id="state" placeholder="State/Province" class="@error('state') is-invalid @enderror">
                            @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- City (Dropdown) -->
                        <div class="tm-input-group">
                            <label for="city">City<span>*</span></label>
                            <input type="text" name="city" id="city" placeholder="City" class="@error('city') is-invalid @enderror">
                            @error('city')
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
        document.querySelector("form").addEventListener("submit", function (e) {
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
        $(document).ready(function () {
            const preselectedCountry = "United States";
            $.ajax({
                url: 'https://restcountries.com/v3.1/all',
                type: 'GET',
                success: function (data) {
                    $('#country').empty();
                    $('#country').append('<option value="">Select Country</option>');
                    $.each(data, function (key, country) {
                        const isSelected = country.name.common === preselectedCountry ? 'selected' : '';
                        $('#country').append(
                            '<option value="' + country.name.common + '" ' + isSelected + '>' +
                            country.name.common +
                            '</option>'
                        );
                    });
                },
                error: function () {
                    console.error("Failed to fetch countries.");
                }
            });
        });

    </script>
@endpush
