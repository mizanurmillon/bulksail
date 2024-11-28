    <script src="{{ asset('frontend/assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugins.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap JS (include Popper.js as well) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            let selectedLocationId = null;

            $('#locationSelect').change(function() {
                selectedLocationId = $(this).val(); // Get selected location ID
                const selectedOption = $(this).find('option:selected').text(); // Get selected location name

                // SweetAlert2 Confirmation Modal
                Swal.fire({
                    title: 'After Location Change Product price will change',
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
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('Success!', response.message, 'success');
                                    setTimeout(() => location.reload(), 1000);
                                } else {
                                    Swal.fire('Error!', response.message, 'error');
                                }
                            },
                            error: function(error) {
                                console.error('Error:', error);
                                Swal.fire('Error!', 'Failed to update location.',
                                    'error');
                            },
                        });
                    } else {
                        // Reset the select box to the previous value if canceled
                        $('#locationSelect').val($('#locationSelect').data('previous'));
                    }
                });
            });

            // Save the previous value of the select box
            $('#locationSelect').focus(function() {
                $(this).data('previous', $(this).val());
            });

        });
        // Search Products Function
        $(document).ready(function() {
            $('.GettingSearchValue1').on('keyup', function() {
                searchProducts(this)
            });
            $('#search-button1').on('click', function() {
                searchProducts($('.GettingSearchValue1'));

            });
            function searchProducts(input) {
                const value = $(input).val().trim();
                if (value !== '') {
                    $.ajax({
                        url: "{{ route('searchProducts') }}",
                        type: 'GET',
                        data: {
                            search_value: value
                        },
                        success: function(data) {
                            $('.product-search').html(data);
                        },
                        error: function() {
                            $('.product-search').html(
                                '<div class="text-center">An error occurred while searching.</div>'
                            );
                        }
                    });
                } else {
                    $('.product-search').html('');
                }
            }
            $(document).on('click', '.list-group-item', function() {
                let selectedText = $(this).text().trim();
                $('.GettingSearchValue1').val(selectedText);
                $('.product-search').html('');
            });
        });

    </script>
    @stack('scripts')
