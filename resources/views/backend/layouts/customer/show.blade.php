@extends('backend.app')
@push('style')
<style>
    img{
        width: 65%;
        border-radius: 50%;
        margin: 0 auto;
        box-shadow: 0 0 10px rgba(0,0,0,.2);
    }
    .card1{
        padding: 1.5em .5em .5em;
        background-color: #ffffff;
        border-radius: 1em;
        text-align: center;
        box-shadow: 0 5px 10px rgba(0,0,0,.2);
    }
    .card-title{
        font-weight: 700;
        font-size: 1.5em;
    }
    .btn{
        border-radius:2em;
        background-color: teal;
        color: #ffffff;
        padding: .5em 1.5em;
    }
    .btn:hover {
        background-color: rgba(0, 128, 128, 0.7);
        color: #ffffff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }
</style>
@endpush

@section('title', 'Customer Page')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card1">
                <img src="{{ $customer->avatar ? asset($customer->avatar) : asset('/backend/images/user.png') }}" style="width: 12%;" class="card-img-top" alt="{{ $customer->first_name ? $customer->first_name : '' }}">
                <div class="card-body">
                  <h5 class="card-title" style="color: rgb(11 123 247) !important">{{ $customer->first_name ? $customer->first_name : '' }} {{ $customer->last_name ? $customer->last_name : '' }}</h5>
                  <p class="card-text p-0 m-0">{{ $customer->email ? $customer->email : '' }}</p>
                  <p class="card-text p-0 m-0">{{ $customer->phone ? $customer->phone : '' }}</p>
                  <p class="card-text p-0 m-0">{{ $customer->address? $customer->address : '' }}</p>
                  <p class="card-text p-0 m-0">{{ $customer->island? $customer->island : '' }}</p>
                </div>
            </div>
            <br>
            <div class="card">
                <div class="card-header">
                    <div class="float-start">
                        <h4 class="card-title" style="color: rgb(11 123 247) !important">Order History</h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive mt-4 p-4">
                        <table class="table table-hover table-bordered table-striped" id="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Order ID</th>
                                    <th>Customer Name</th>
                                    <th>Order Date</th>
                                    <th>Payment Type</th>
                                    <th>Payment Status</th>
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
                        url: "{{ route('customer.show', $customer->id) }}",
                        type: "get",
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'order_id',
                            name: 'order_id',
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
                            data: 'payment_type',
                            name: 'payment_type',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'paymentStatus',
                            name: 'paymentStatus',
                            orderable: true,
                            searchable: true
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
                            orderable: true,
                            searchable: true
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
@endpush
