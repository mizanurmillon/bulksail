    <script src="{{ asset('frontend/assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/main.js') }}"></script>
<!-- SweetAlert2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<!-- SweetAlert2 JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- <script>
        let selectedLocationId = null;

        $(document).ready(function() {
            // Handle location select change
            $('#locationSelect').change(function() {
                selectedLocationId = $(this).val(); // Get the selected location ID
                const selectedOption = $(this).find('option:selected')
            .text(); // Get the selected location name

                // Update modal content with selected location name
                $('#selectedLocationName').text(selectedOption);

                // Show the confirmation modal
                $('#confirmModal').modal('show');
            });

            // Handle modal "Yes" button click
            $('#confirmChange').click(function() {
                // Proceed with AJAX call after confirmation
                $.ajax({
                    url: '{{ route('updateLocation') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        location_id: selectedLocationId
                    },
                    success: function(response) {
                        if (response.success) {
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

                // Hide the modal after the action
                $('#confirmModal').modal('hide');
            });

            // Handle modal "No" button click or modal close
            $('#confirmModal').on('hidden.bs.modal', function() {
                // Reset select box to the previous value
                $('#locationSelect').val($('#locationSelect').data('previous'));
            });

            // Save the previous value of the select box
            $('#locationSelect').focus(function() {
                $(this).data('previous', $(this).val());
            });
        });
    </script> --}}
    <script>
        $(document).ready(function () {
            let selectedLocationId = null;

            $('#locationSelect').change(function () {
                selectedLocationId = $(this).val(); // Get selected location ID
                const selectedOption = $(this).find('option:selected').text(); // Get selected location name

                // SweetAlert2 Confirmation Modal
                Swal.fire({
                    title: 'Confirm Location Change',
                    text: `Are you sure you want to change the location to "${selectedOption}"?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, Change It!',
                    cancelButtonText: 'No, Cancel',
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Proceed with AJAX call if confirmed
                        $.ajax({
                            url: '{{ route('updateLocation') }}',
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                location_id: selectedLocationId,
                            },
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire('Success!', response.message, 'success');
                                    setTimeout(() => location.reload(), 1000);
                                } else {
                                    Swal.fire('Error!', response.message, 'error');
                                }
                            },
                            error: function (error) {
                                console.error('Error:', error);
                                Swal.fire('Error!', 'Failed to update location.', 'error');
                            },
                        });
                    } else {
                        // Reset the select box to the previous value if canceled
                        $('#locationSelect').val($('#locationSelect').data('previous'));
                    }
                });
            });

            // Save the previous value of the select box
            $('#locationSelect').focus(function () {
                $(this).data('previous', $(this).val());
            });
        });
    </script>



    @stack('scripts')
