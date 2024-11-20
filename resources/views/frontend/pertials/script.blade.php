    <script src="{{ asset('frontend/assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/main.js') }}"></script>
    <script>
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
    </script>
@stack('scripts')
