@extends('frontend.main')

@section('title', 'Pickup And Locations')

@push('styles')
    <!-- ==== All Css Links ==== -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/plugins/aos.css') }}" />

    <!-- All custom CSS Links -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/helper.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/commons.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/tarek.css') }}" />
@endpush

@section('content')
    <main>
        <section class="pickup-location-section section-padding-x m-top m-bottom">
            <div class="pickup-location-content-wrapper">
                <div class="pickup-location-content-left">
                    <h3 class="pickup-location-heading">{{ $data1->title ?? '' }}</h3>
                    <p class="pickup-location-para common-para">{!! $data1->description ?? '' !!}</p>
                </div>
                <div class="pickup-location-content-right">
                    <div class="pickup-location-content-left-img-area">
                        <div class="pickup-location-content-left-img-area-div">
                            <div class="pickup-location-image-area">
                                <img src="{{ asset(isset($image1->image) ? $image1->image : 'frontend/assets/images/pickup-1.png') }}"
                                    alt="" srcset="">
                            </div>

                            <div class="pickup-location-image-area">
                                <img src="{{ asset(isset($image2->image) ? $image2->image : 'frontend/assets/images/pickup-2.png') }}"
                                    alt="" srcset="">
                            </div>

                        </div>
                        <div class="pickup-location-content-left-img-area-div">
                            <div class="pickup-location-image-area">
                                <img src="{{ asset(isset($image3->image) ? $image3->image : 'frontend/assets/images/pickup-3.png') }}"
                                    alt="" srcset="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- second section / map section start -->
        {{--  <section class="tm-map-section section-padding-x">
      <div class="tm-map-section-content-wrapper">
          <div class="tm-map-location-area d-flex flex-column gap-3">
              <h3 class="common-heading-2">Delivery Details</h3>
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
            <div class="tm-map-area">
              <div style="width: 100%">
                  <iframe
                      width="100%"
                      height="600"
                      frameborder="0"
                      scrolling="no"
                      marginheight="0"
                      marginwidth="0"
                      src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=Sea%20World,%203816%20Crown%20Bay,%2000802+(Sea%20World)&amp;t=k&amp;z=13&amp;ie=UTF8&amp;iwloc=B&amp;output=embed&amp;markers=18.3419,-64.9307">
                  </iframe>
              </div>

            </div>
      </div>
     </section>  --}}
        <section class="tm-map-section section-padding-x">
            <div class="tm-map-section-content-wrapper">
                <div class="tm-map-location-area d-flex flex-column gap-3">
                    <h3 class="common-heading-2">Delivery Details</h3>
                    <div class="tm-input-group">
                        <label for="island">Select Island<span>*</span></label>
                        <select id="island" name="location_id" class="tm-select-island tm-select-island-2">
                            <option selected value="">Select Island</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}">{{ $location->location_name }}</option>
                            @endforeach
                        </select>
                        @error('location_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="tm-special-form-group tm-special-delivery-info">
                        <p class="common-para">Select an island to view delivery details.</p>
                    </div>
                </div>
                <div class="tm-map-area">
                    <div style="width: 100%">
                        <iframe id="mapIframe" width="100%" height="600" frameborder="0" scrolling="no" marginheight="0"
                            marginwidth="0"
                            src="https://maps.google.com/maps?width=100%25&height=600&hl=en&q=&t=k&z=13&output=embed">
                        </iframe>
                    </div>
                </div>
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
    <script>
        $('#island').change(function() {
            var id = $(this).val();
            if (id) {
                $.ajax({
                    url: "{{ url('/get-location/') }}/" + id,
                    type: 'GET',
                    success: function(data) {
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
                                title: `<h4>Change Your Delivery Details and Location</h4>`,
                                text: 'Delivery details have been changed successfully.',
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
                    error: function(xhr, status, error) {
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
        document.getElementById('island').addEventListener('change', function() {
            const selectedIsland = this.options[this.selectedIndex].text;
            if (selectedIsland !== "Select Island") {
                const mapUrl = `https://maps.google.com/maps?q=${encodeURIComponent(selectedIsland)}&output=embed`;
                document.getElementById('mapIframe').src = mapUrl;
            }
        });
    </script>
@endpush
