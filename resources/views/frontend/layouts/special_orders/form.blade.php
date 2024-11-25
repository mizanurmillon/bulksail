@extends('frontend.main')

@section('title', 'Special Order Form')

@push('styles')
    <!-- ==== All Css Links ==== -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/plugins/aos.css') }}" />

    <!-- All custom CSS Links -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/helper.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/tarek.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/responsive.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.7.0/build/css/intlTelInput.css">
@endpush

@section('content')
    <main>
        <section class="section-padding-x ">
            <div class="login-container  m-top m-bottom">
                <h3 class=" special-form-heading">Special Order Request Form</h3>
                <form class="login-form special-form" action="{{ route('special_orders.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="tm-form-main-input-wrapper">
                        <!-- First and Last Name -->
                        <div class="tm-input-group">
                            <label for="firstName">First
                                Name<span>*</span></label>
                            <input type="text" id="firstName" placeholder="First Name" name="first_name" class="{{$errors->has('first_name') ? 'form-control is-invalid' : ''}}">
                            @error('first_name')
                            <div class="invalid-feedback d-block">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="tm-input-group">
                            <label for="lastName">Last
                                Name<span>*</span></label>
                            <input type="text" id="lastName" placeholder="Last Name" name="last_name" class="{{$errors->has('last_name') ? 'form-control is-invalid' : ''}}">
                            @error('last_name')
                            <div class="invalid-feedback d-block">{{$message}}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="tm-input-group">
                            <label for="email">Email<span>*</span></label>
                            <input type="email" id="email" placeholder="Enter your email" name="email" class="{{$errors->has('email') ? 'form-control is-invalid' : ''}}">
                            @error('email')
                            <div class="invalid-feedback d-block">{{$message}}</div>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div class="tm-input-group">
                            <label for="phone">Phone
                                Number<span>*</span></label>
                            <input type="text" id="phone" placeholder="Enter your phone number" name="phone" class="{{$errors->has('phone') ? 'form-control is-invalid' : ''}}">
                            @error('phone')
                            <div class="invalid-feedback d-block">{{$message}}</div>
                            @enderror
                        </div>

                        <!-- Order Details Section -->
                        <div class="tm-special-form-section">
                            <h3>Order Details</h3>

                            <div class="food-service-quantity-wrapper d-flex justify-content-between">
                                <div class="tm-input-group w-50 pr_10">
                                    <label for="productCategory">Product
                                        Category<span>*</span></label>
                                    <select id="productCategory" name="category_id" class="tm-select-island tm-select-island-2 @error('category_id') is-invalid @enderror">
                                        <option selected value="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="text-danger d-block">{{$message}}</div>
                                    @enderror
                                </div>
                                <div class="tm-input-group w-50 pl_10">
                                    <label for="quantity">Quantity
                                        Needed<span>*</span></label>
                                    <input class="quantity-special {{$errors->has('quantity') ? 'form-control is-invalid' : ''}}" type="text" id="quantity" placeholder="Quantity" name="quantity">
                                    @error('quantity')
                                        <div class="invalid-feedback d-block">{{$message}}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="tm-input-group ">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" class="{{$errors->has('description') ? 'form-control is-invalid' : ''}}" placeholder="Product Description"></textarea>
                                @error('description')
                                    <div class="invalid-feedback d-block">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="tm-input-group ">
                                <label for="additionalInstructions">Additional
                                    Instructions</label>
                                <textarea id="additionalInstructions" name="additional_instructions" placeholder="Instructions"></textarea>
                            </div>
                        </div>
                        <!-- Upload Business License (conditionally displayed for business accounts) -->
                        <div class="row business-fields">
                            <div class="form-group col tm-input-group">
                                <label class="img-video-label" for="profile">Upload Product Image or Specification Sheet
                                    (Optional)
                                    License* </label>
                                <div class="file-upload-space" id="upload-area">
                                    <span id="upload-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24"
                                            viewBox="0 0 25 24" fill="none">
                                            <path
                                                d="M19.5 15V17C19.5 18.1046 18.6046 19 17.5 19H7.5C6.39543 19 5.5 18.1046 5.5 17V15M12.5 15L12.5 5M12.5 5L14.5 7M12.5 5L10.5 7"
                                                stroke="#344051" stroke-width="1.67" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <p id="upload-text">Upload file</p>
                                    <input type="file" name="image_url" class="file-input {{$errors->has('image_url') ? 'form-control is-invalid' : ''}}" id="profile"
                                        accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.txt,.rtf,.odt,.xls,.xlsx,.ppt,.pptx"
                                        style="display: none;">
                                </div>
                                @error('image_url')
                                    <div class="invalid-feedback d-block">{{$message}}</div>
                                @enderror

                                <!-- Area to show file preview -->
                            </div>
                        </div>

                        <!-- Delivery Details Section -->
                        <div class="tm-special-form-section-2 d-flex flex-column gap-3">
                            <h3>Delivery Details</h3>
                            <div class="tm-input-group">
                                <label for="island">Select
                                    Island<span>*</span></label>
                                <select id="island" name="location_id" class="tm-select-island tm-select-island-2 {{$errors->has('location_id') ? 'form-control is-invalid' : ''}}">
                                    <option selected value="">Select Island</option>
                                    @foreach ($locations as $location)
                                    <option value="{{ $location->id }}">{{ $location->location_name }}</option>
                                    @endforeach
                                </select>
                                @error('location_id')
                                    <div class="invalid-feedback d-block">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="tm-special-form-group tm-special-delivery-info">
                                <p class="common-para">Select an island to view delivery details.</p>
                            </div>
                        </div>

                    </div>
                    <button type="submit" class="common-btn-2 w-100" id="submitBtn">Submit Request</button>
                </form>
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
        //ajax request send for collect location
       /*$('#island').change(function() {
            var id = $(this).val();
            if (id) {
                $.ajax({
                    url: "{{ url('/get-location/') }}/" + id,
                    type: 'GET',
                    success: function(data) {
                        // Clear and update the details dynamically
                        if (data) {
                            $('.tm-special-delivery-info').html(`
                                <h4>${data.location_name}</h4>
                                <p class="common-para">Order Deadline: <span>${data.order_deadline}</span></p>
                                <p class="common-para">Pickup Day: <span>${data.pickup_day}</span></p>
                                <p class="common-para">Pickup Location: <span>${data.location_address}</span></p>
                                <p class="common-para">Contact Info: <span>${data.contact_info}</span></p>
                            `);
                        } else {
                            // Fallback for no data
                            $('.tm-special-delivery-info').html('<p class="common-para">No details available for this location.</p>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching location details:', error);
                        $('.tm-special-delivery-info').html('<p class="common-para">Error fetching details. Please try again later.</p>');
                    }
                });
            } else {
                // Reset the delivery info if no island is selected
                $('.tm-special-delivery-info').html('<p class="common-para">Select an island to view delivery details.</p>');
            }
        });*/
        $('#island').change(function () {
            var id = $(this).val();
            if (id) {
                $.ajax({
                    url: "{{ url('/get-location/') }}/" + id,
                    type: 'GET',
                    success: function (data) {
                        if (data) {
                            $('.tm-special-delivery-info').html(`
                                <h4>${data.location_name}</h4>
                                <p class="common-para">Order Deadline: <span>${data.order_deadline}</span></p>
                                <p class="common-para">Pickup Day: <span>${data.pickup_day}</span></p>
                                <p class="common-para">Pickup Location: <span>${data.location_address}</span></p>
                                <p class="common-para">Contact Info: <span>${data.contact_info}</span></p>
                            `);
                            // Display the details in a SweetAlert modal
                            Swal.fire({
                                title: `<h4>${data.location_name}</h4>`,
                                html: `
                                    <p class="common-para">Order Deadline: <span>${data.order_deadline}</span></p>
                                    <p class="common-para">Pickup Day: <span>${data.pickup_day}</span></p>
                                    <p class="common-para">Pickup Location: <span>${data.location_address}</span></p>
                                    <p class="common-para">Contact Info: <span>${data.contact_info}</span></p>
                                `,
                                icon: 'success',
                                confirmButtonText: 'Close',
                                customClass: {
                                    popup: 'tm-swal-popup',
                                },
                            });
                        } else {
                            Swal.fire({
                                title: 'No Details Available',
                                text: 'No details are available for the selected location.',
                                icon: 'warning',
                                confirmButtonText: 'Close',
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching location details:', error);
                        Swal.fire({
                            title: 'Error',
                            text: 'Error fetching details. Please try again later.',
                            icon: 'error',
                            confirmButtonText: 'Close',
                        });
                    },
                });
            } else {
                Swal.fire({
                    title: 'No Island Selected',
                    text: 'Please select an island to view delivery details.',
                    icon: 'info',
                    confirmButtonText: 'OK',
                });
            }
        });

    </script>

@endpush
