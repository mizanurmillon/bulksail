    <script src="{{ asset('frontend/assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/main.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#locationSelect').change(function() {
                const locationId = $(this).val();

                $.ajax({
                    url: '{{ route('updateLocation') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        location_id: locationId
                    },
                    success: function(response) {
                        if (response.success) {
                           //alert(response.message);
                            flasher.success(response.message);
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            flasher.error(response.message);
                        }
                    },
                    error: function(error) {
                        console.error('Error:', error);
                        flasher.error('Failed to update location.');
                    }
                });
            });
        });
    </script>


    @stack('scripts')
