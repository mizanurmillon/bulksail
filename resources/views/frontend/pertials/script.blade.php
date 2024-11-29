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
        //Google Translate Js
    <script type="text/javascript">
        function googleTranslateElementInit2() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                autoDisplay: false
            }, 'google_translate_element2');
        }
    </script>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit2"></script>
    <script type="text/javascript">
        /* <![CDATA[ */
        eval(function (p, a, c, k, e, r) {
            e = function (c) {
                return (c < a ? '' : e(parseInt(c / a))) + ((c = c % a) > 35 ? String.fromCharCode(c + 29) : c.toString(36))
            };
            if (!''.replace(/^/, String)) {
                while (c--) r[e(c)] = k[c] || e(c);
                k = [function (e) {
                    return r[e]
                }];
                e = function () {
                    return '\\w+'
                };
                c = 1
            }
            while (c--) if (k[c]) p = p.replace(new RegExp('\\b' + e(c) + '\\b', 'g'), k[c]);
            return p
        }('6 7(a,b){n{4(2.9){3 c=2.9("o");c.p(b,f,f);a.q(c)}g{3 c=2.r();a.s(\'t\'+b,c)}}u(e){}}6 h(a){4(a.8)a=a.8;4(a==\'\')v;3 b=a.w(\'|\')[1];3 c;3 d=2.x(\'y\');z(3 i=0;i<d.5;i++)4(d[i].A==\'B-C-D\')c=d[i];4(2.j(\'k\')==E||2.j(\'k\').l.5==0||c.5==0||c.l.5==0){F(6(){h(a)},G)}g{c.8=b;7(c,\'m\');7(c,\'m\')}}', 43, 43, '||document|var|if|length|function|GTranslateFireEvent|value|createEvent||||||true|else|doGTranslate||getElementById|google_translate_element2|innerHTML|change|try|HTMLEvents|initEvent|dispatchEvent|createEventObject|fireEvent|on|catch|return|split|getElementsByTagName|select|for|className|goog|te|combo|null|setTimeout|500'.split('|'), 0, {}))
        /* ]]> */
    </script>
    @stack('scripts')
