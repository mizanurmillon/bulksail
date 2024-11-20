@extends('backend.app')
@push('style')
@endpush

@section('title', 'Order Page')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 mb-4 order-0">
                <div class="card">
                    <div class="card-header">

                        <div class="float-start">
                            <h2>Order List</h2>
                        </div>

                        <div class="float-end">
                            <button type="button" class="btn btn-primary btn-sm ml-2" target="_blank" id="generate-po-btn">
                                Generate PO
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive mt-4 p-4">
                            <table class="table table-hover table-striped table-bordered" id="data-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>OrderID</th>
                                        <th>Customer Name</th>
                                        <th>Order Date</th>
                                        <th>Quantity</th>
                                        <th>Total Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('backend/js/datatables/data-tables.min.js') }}"></script>
    <!--buttons dataTables-->
    <script src="{{ asset('backend/js/datatables/datatables.buttons.min.js') }}"></script>
    <script src="{{ asset('backend/js/datatables/jszip.min.js') }}"></script>
    <script src="{{ asset('backend/js/datatables/pdfmake.min.js') }}"></script>
    <script src="{{ asset('backend/js/datatables/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('backend/js/datatables/buttons.print.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            var searchable = [];
            var selectable = [];
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                }
            });
            if (!$.fn.DataTable.isDataTable('#data-table')) {
                let dTable = $('#data-table').DataTable({
                    order: [],
                    lengthMenu: [
                        [25, 50, 100, 200, 500, -1],
                        [25, 50, 100, 200, 500, "All"]
                    ],
                    processing: true,
                    responsive: true,
                    serverSide: true,

                    language: {
                        processing: `<div class="text-center">
                        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                      </div>
                        </div>`
                    },

                    scroller: {
                        loadingIndicator: false
                    },
                    pagingType: "full_numbers",
                    dom: "<'row justify-content-between table-topbar'<'col-md-2 col-sm-4 px-0'l><'col-md-2 col-sm-4 px-0'f>>tipr",
                    ajax: {
                        url: "{{ route('orders.index', ['status' => request('status')]) }}",
                        type: "get",
                    },

                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'order_number',
                            name: 'order_number',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'customer_name',
                            name: 'customer_name',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'created_at',
                            name: 'created_at',
                            orderable: false,
                            searchable: false,
                        },

                        {
                            data: 'quantity',
                            name: 'quantity',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'total_amount',
                            name: 'total_amount',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'status',
                            name: 'status',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        },

                    ],
                });

                dTable.buttons().container().appendTo('#file_exports');

                new DataTable('#example', {
                    responsive: true
                });
            }
        });
    </script>
    <script>
        $('#generate-po-btn').on('click', function() {
            var selectedOrders = [];
            $('input.order-checkbox:checked').each(function() {
                selectedOrders.push($(this).val());
            });

            if (selectedOrders.length > 0) {
                $.ajax({
                    url: "{{ route('generatePO') }}",
                    method: 'POST',
                    xhrFields: {
                        responseType: 'blob'
                    },
                    data: {
                        order_ids: selectedOrders,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        var blob = new Blob([response], {
                            type: 'application/pdf'
                        });
                        var url = window.URL.createObjectURL(blob);
                        window.open(url, '_blank');
                    },
                    error: function(error) {
                        toastr.error('Error generating PO');
                    }
                });
            } else {
                Swal.fire({
                    title: 'No orders selected',
                    text: 'Please select at least one order to generate a PO.',
                    icon: 'warning'
                });
            }
        });
    </script>
    <script>
        function changeStatus(id,element){
            let url = '{{ route('orders.status', ':id') }}';
            let csrfToken = '{{ csrf_token() }}';
            let val = $(element).val()
            $.ajax({
                type: "POST",
                url: url.replace(':id', id),
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data:{
                    'status':  val
                },
                success: function(resp) {
                    $('#data-table').DataTable().ajax.reload();
                    flasher.success(resp.message);
                },
                error: function(error) {
                    if(error.responseJSON?.message){
                        flasher.error(error.responseJSON?.message);
                    }else {
                        flasher.error('Something went wrong. Please try again later.');
                    }
                }
            });
        }
    </script>
@endpush
