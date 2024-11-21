    <script src="{{ asset('frontend/assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/main.js') }}"></script>
    {{-- <script>
        $(document).ready(function () {
            $('#locationSelect').on('change', function () {
                var locationId = $(this).val();

                if (locationId) {
                    $.ajax({
                        url: '/get-product-price',
                        type: 'GET',
                        data: { location_id: locationId },
                        success: function (response) {
                            if (response.success) {
                                $('#productPrice').text('$' + response.price);
                            } else {
                                alert('Price not found for this location.');
                            }
                        },
                        error: function () {
                            alert('Something went wrong. Please try again.');
                        }
                    });
                } else {
                    $('#productPrice').text('$0');
                }
            });
        });
    </script> --}}


    <script>
        $(document).ready(function() {
            $('#locationSelect').change(function() {
                const locationId = $(this).val(); // Get the selected location ID

                $.ajax({
                    url: '{{ route('updateLocation') }}', // Laravel route
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}', // CSRF token for security
                        location_id: locationId
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            location.reload(); // Reload the page to reflect the updated location
                        } else {
                            alert('Failed to update location.');
                        }
                    },
                    error: function(error) {
                        console.error('Error:', error);
                        alert('An error occurred while updating the location.');
                    }
                });
            });
        });
    </script>


    @stack('scripts')
